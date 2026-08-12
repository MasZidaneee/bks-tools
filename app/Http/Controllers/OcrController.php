<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

class OcrController extends Controller
{
    private $cmdTimeout = 25;

    public function detectPages(Request $request)
    {
        $request->validate([
            'pdf' => 'required|mimes:pdf|max:60000',
        ]);

        $pdfFile = $request->file('pdf');
        $pdfPath = $pdfFile->storeAs('uploads', uniqid('pdf_') . '.pdf', 'local');
        $fullPdf = storage_path('app/' . $pdfPath);

        $tmpDir     = storage_path('app/tmp_images');
        $logDir     = storage_path('logs');
        $outputDir  = storage_path('app/public/split_results');

        @mkdir($tmpDir, 0777, true);
        @mkdir($logDir, 0777, true);
        @mkdir($outputDir, 0777, true);

        /* ======================================================
         * Hitung jumlah halaman
         * ====================================================== */
        $identifyCmd = 'magick identify -format "%p\n" ' . escapeshellarg($fullPdf) . ' 2>&1';
        $identifyOutput = $this->runCommandWithTimeout($identifyCmd, $this->cmdTimeout);
        preg_match_all('/\d+/', (string)$identifyOutput, $matches);

        $pageCount = count($matches[0]);
        if ($pageCount <= 0) {
            return response()->json(['error' => 'Gagal membaca PDF'], 500);
        }

        /* ======================================================
         * Keyword
         * ====================================================== */
        $keywordsIA = [
            'form pelaksanaan kerjasama',
            'implementation arrangement',
            'form ia'
        ];

        $keywordsLaporan = [
            'laporan pelaksanaan kerjasama',
        ];

        $keywordsTtd = ['nip', 'nidn', 'ditandatangani', 'mengetahui', 'disetujui'];
        $stopWords = ['lampiran', 'sertifikat', 'berkas pendukung'];

        $pdftotextAvailable = $this->isCommandAvailable('pdftotext');

        $texts = [];
        $rawTexts = [];
        $pageMeta = [];

        /* ======================================================
         * OPTIMASI #1: Batch Convert SEMUA halaman sekaligus
         * Hemat 50-60% waktu convert image
         * ====================================================== */
        $this->batchConvertPdfToImages($fullPdf, $tmpDir, $pageCount);

        /* ======================================================
         * OCR per halaman (OPTIMIZED)
         * ====================================================== */
        for ($i = 1; $i <= $pageCount; $i++) {

            $pageRaw = '';
            $pageTxt = '';
            $meta = [
                'orientation' => 'unknown',
                'num_numbers' => 0,
                'num_lines' => 0,
                'avg_line_len' => 0,
                'is_table_like' => false
            ];

            /* ------------------------------------------------------
             * OPTIMASI #2: Prioritas pdftotext (skip OCR jika bisa)
             * ------------------------------------------------------ */
            if ($pdftotextAvailable) {

                $tmpTxt = tempnam(sys_get_temp_dir(), 'pdftxt_') . '.txt';

                $cmd = sprintf(
                    'pdftotext -layout -f %d -l %d %s %s 2>&1',
                    $i, $i,
                    escapeshellarg($fullPdf),
                    escapeshellarg($tmpTxt)
                );

                $this->runCommandWithTimeout($cmd, $this->cmdTimeout);

                if (file_exists($tmpTxt)) {
                    $raw = trim(preg_replace('/\x{FEFF}/u', '', file_get_contents($tmpTxt)));
                    unlink($tmpTxt);

                    if (strlen($raw) >= 10) {

                        file_put_contents($logDir . "/ocr_page_{$i}.txt", "[PDF-Digital]\n{$raw}");

                        $pageRaw = $raw;
                        $pageTxt = $this->cleanTextForMatching($raw);

                        $lines = preg_split('/\r\n|\r|\n/', $raw);
                        $meta['num_lines'] = count($lines);
                        $lens = array_map('strlen', $lines);
                        $meta['avg_line_len'] = $meta['num_lines'] ? array_sum($lens) / $meta['num_lines'] : 0;

                        preg_match_all('/\d+/', $raw, $m);
                        $meta['num_numbers'] = count($m[0]);
                        $meta['is_table_like'] = ($meta['num_numbers'] > 10);

                        $texts[$i] = $pageTxt;
                        $rawTexts[$i] = $pageRaw;
                        $pageMeta[$i] = $meta;

                        continue;
                    }
                }
            }

            /* ------------------------------------------------------
             * OCR (jika digital text gagal)
             * Image sudah di-convert sebelumnya (batch)
             * ------------------------------------------------------ */
            $img = sprintf('%s/page_%04d.jpg', $tmpDir, $i - 1);

            if (!file_exists($img)) {
                file_put_contents($logDir . "/ocr_page_{$i}.txt", "[FAILED - Image not found]");
                $texts[$i] = '';
                continue;
            }

            $size = @getimagesize($img);
            if ($size && $size[0] > $size[1]) {
                $meta['orientation'] = 'landscape';
                
                $this->runCommandWithTimeout(
                    sprintf('magick %s -rotate 90 %s', escapeshellarg($img), escapeshellarg($img)),
                    $this->cmdTimeout
                );
                
                $this->runCommandWithTimeout(
                    sprintf('magick %s -deskew 40%% %s', escapeshellarg($img), escapeshellarg($img)),
                    $this->cmdTimeout
                );
            } else {
                $meta['orientation'] = 'portrait';
            }

            $raw = $this->runTesseractOptimized($img, $this->cmdTimeout);

            $pageRaw = trim($raw);
            $pageTxt = $this->cleanTextForMatching($raw);

            $lines = preg_split('/\r\n|\r|\n/', $pageRaw);
            $meta['num_lines'] = count($lines);
            $lens = array_map('strlen', $lines);
            $meta['avg_line_len'] = $meta['num_lines'] ? array_sum($lens) / $meta['num_lines'] : 0;

            preg_match_all('/\d+/', $pageRaw, $m);
            $meta['num_numbers'] = count($m[0]);

            $meta['is_table_like'] = ($meta['num_numbers'] > 10)
                || ($meta['num_lines'] > 5 && $meta['avg_line_len'] > 15);

            $texts[$i] = $pageTxt;
            $rawTexts[$i] = $pageRaw;
            $pageMeta[$i] = $meta;

            file_put_contents($logDir . "/ocr_page_{$i}.txt", "[OCR]\n" . $pageRaw);
        }

        $this->cleanupTempImages($tmpDir, $pageCount);

        /* ======================================================
         * DETEKSI IA & LAPORAN (LOGIC TETAP SAMA)
         * ====================================================== */
        $foundIA = [];
        $foundLaporan = [];
        $links = [];
        $encryptionStatus = true;

        for ($i = 1; $i <= $pageCount; $i++) {

            $txt = $texts[$i] ?? '';
            $meta = $pageMeta[$i] ?? [];

            /* ---------------- IA ---------------- */
            if ($this->containsAny($txt, $keywordsIA)) {

                $start = $i;
                $end = $i;

                for ($j = $i + 1; $j <= $pageCount; $j++) {

                    $t = $texts[$j] ?? '';

                    if ($this->containsAny($t, $keywordsIA)) break;
                    if ($this->containsAny($t, $keywordsLaporan)) break;

                    if ($this->containsAny($t, $keywordsTtd)) {
                        $end = $j;
                        break;
                    }

                    if (strlen($t) < 20) break;

                    $end = $j;
                }

                $fileOriginal = "IA_Form_{$start}_to_{$end}.pdf";
                $this->splitPdf($fullPdf, $start, $end, $outputDir, $fileOriginal);
                
                $fileEncrypted = $this->encryptAndReplaceFile($outputDir, $fileOriginal);
                
                if ($fileEncrypted === $fileOriginal) {
                    $encryptionStatus = false;
                }
                
                $links[] = route('download', ['file' => $fileEncrypted]);
                $foundIA[] = $i;

                $i = $end;
                continue;
            }

            /* ---------------- LAPORAN ---------------- */
            $topArea = substr($txt, 0, 1000); 
            $pattern = '/laporan\s+pelaksanaan\s+kerja\s+sama/i'; 

            if (preg_match($pattern, $topArea)) {
                $start = $i;
                $end = $i;

                for ($j = $i + 1; $j <= $pageCount; $j++) {
                    $t = $texts[$j] ?? '';
                    $m = $pageMeta[$j] ?? [];

                    $nextTop = substr($t, 0, 1000);
                    if (preg_match($pattern, $nextTop)) break;
                    if ($this->containsAny(strtolower($nextTop), $keywordsIA)) break;

                    $isHalamanPendukung = ($m['is_table_like'] ?? false) 
                                        || ($m['orientation'] === 'landscape')
                                        || (strlen($t) > 50);

                    if ($isHalamanPendukung) {
                        $end = $j;
                    } else {
                        break;
                    }
                }

                $fileOriginal = "Laporan_Form_{$start}_to_{$end}.pdf";
                $this->splitPdf($fullPdf, $start, $end, $outputDir, $fileOriginal);
                
                $fileEncrypted = $this->encryptAndReplaceFile($outputDir, $fileOriginal);
                
                if ($fileEncrypted === $fileOriginal) {
                    $encryptionStatus = false;
                }
                
                $links[] = route('download', ['file' => $fileEncrypted]);
                $foundLaporan[] = $start;

                $i = $end; 
                continue;
            }
        }

        if (!empty($links)) {
    
            Log::info('💾 Menyimpan ke database', [
                'user_id' => auth()->id(),
                'filename' => $pdfFile->getClientOriginalName(),
                'total_files' => count($links),
                'ia_pages' => $foundIA,
                'laporan_pages' => $foundLaporan,
            ]);

            try {
                $historyId = DB::table('histories')->insertGetId([
                    'user_id'       => auth()->id(),
                    'filename'      => $pdfFile->getClientOriginalName(),
                    'ia_pages'      => json_encode($foundIA),
                    'laporan_pages' => json_encode($foundLaporan),
                    'result_files'  => json_encode($links),
                    'is_encrypted'  => $encryptionStatus,
                    'created_at'    => now(),
                    'updated_at'    => now(),
                ]);

                Log::info('✅ Berhasil disimpan!', [
                    'history_id' => $historyId,
                ]);

            } catch (\Exception $e) {
                Log::error('❌ Gagal menyimpan!', [
                    'error' => $e->getMessage(),
                ]);
            }
            
        } else {
            Log::warning('⚠️ Tidak ada file terdeteksi', [
                'ia_pages' => $foundIA,
                'laporan_pages' => $foundLaporan,
            ]);
        }

        return response()->json([
            'found_ia' => $foundIA,
            'found_laporan' => $foundLaporan,
            'download_links' => $links,
            'message' => 'OK'
        ]);
    }

    /* ============================================================
     * OPTIMASI BARU: Batch Convert Images
     * ============================================================ */

    private function batchConvertPdfToImages(string $pdfPath, string $outputDir, int $pageCount)
    {
        $cmd = sprintf(
            'magick -density 150 %s -background white -alpha remove -strip -resize 1200x -quality 85 %s/page_%%04d.jpg 2>&1',
            escapeshellarg($pdfPath),
            $outputDir
        );

        $timeout = max(60, $pageCount * 2);
        $this->runCommandWithTimeout($cmd, $timeout);
    }

    private function cleanupTempImages(string $tmpDir, int $pageCount)
    {
        for ($i = 0; $i < $pageCount; $i++) {
            $img = sprintf('%s/page_%04d.jpg', $tmpDir, $i);
            if (file_exists($img)) {
                @unlink($img);
            }
        }
    }

    private function runTesseractOptimized(string $img, int $timeout)
    {
        if (!file_exists($img)) return '';

        $tmp = tempnam(sys_get_temp_dir(), 'tess_');
        @unlink($tmp);

        $cmd = sprintf(
            'tesseract %s %s -l eng+ind --oem 1 --psm 3 -c tessedit_do_invert=0 2>&1',
            escapeshellarg($img),
            escapeshellarg($tmp)
        );

        $this->runCommandWithTimeout($cmd, $timeout);

        $txtFile = $tmp . '.txt';
        $txt = file_exists($txtFile) ? file_get_contents($txtFile) : '';

        @unlink($txtFile);
        @unlink($tmp);

        return trim($txt);
    }

    /* ============================================================
     * ENKRIPSI AES
     * ============================================================ */
    
    private function encryptAndReplaceFile(string $dir, string $filename): string
    {
        $pathOriginal = $dir . '/' . $filename;
        if (!file_exists($pathOriginal)) {
            Log::warning("File PDF original tidak ditemukan untuk dienkripsi: {$pathOriginal}");
            return $filename; 
        }

        try {
            $content = file_get_contents($pathOriginal);
            $encryptedContent = Crypt::encryptString($content);

            $encryptedFilename = str_replace('.pdf', '.aes', $filename);
            $pathEncrypted = $dir . '/' . $encryptedFilename;

            file_put_contents($pathEncrypted, $encryptedContent);
            @unlink($pathOriginal);
            
            return $encryptedFilename;

        } catch (\Exception $e) {
            Log::error("Gagal melakukan Enkripsi AES untuk file {$filename}: " . $e->getMessage());
            return $filename; 
        }
    }

    /* ============================================================
     * UTILITIES
     * ============================================================ */
     
    private function isCommandAvailable(string $cmdName): bool
    {
        $out = $this->runCommandWithTimeout(sprintf('%s --version 2>&1', escapeshellarg($cmdName)), 5);
        return (bool)$out;
    }

    private function cleanTextForMatching(string $text): string
    {
        $t = strtolower(trim($text));
        $t = preg_replace('/[^a-z0-9\s]/i', ' ', $t);
        return preg_replace('/\s+/', ' ', $t);
    }

    private function runCommandWithTimeout(string $cmd, int $timeout)
    {
        $des = [
            0 => ['pipe', 'r'],
            1 => ['pipe', 'w'],
            2 => ['pipe', 'w'],
        ];

        $proc = proc_open($cmd, $des, $pipes);
        if (!is_resource($proc)) return null;

        $start = time();
        $out = '';

        stream_set_blocking($pipes[1], false);
        stream_set_blocking($pipes[2], false);

        while (true) {

            $status = proc_get_status($proc);

            $stdout = stream_get_contents($pipes[1]);
            $stderr = stream_get_contents($pipes[2]);

            if ($stdout) $out .= $stdout;
            if ($stderr) $out .= $stderr;

            if (!$status['running']) break;

            if (time() - $start > $timeout) {
                proc_terminate($proc, 9);
                break;
            }

            usleep(100000);
        }

        foreach ($pipes as $p) @fclose($p);
        proc_close($proc);

        return $out;
    }

    private function containsAny(string $text, array $keys): bool
    {
        $l = strtolower($text);
        foreach ($keys as $k) {
            if (strpos($l, strtolower($k)) !== false) return true;
        }
        return false;
    }

    private function splitPdf($src, $start, $end, $dir, $name)
    {
        @mkdir($dir, 0777, true);

        $cmd = sprintf(
            'magick "%s[%d-%d]" "%s" 2>&1',
            $src,
            $start - 1,
            $end - 1,
            $dir . '/' . $name
        );

        $this->runCommandWithTimeout($cmd, $this->cmdTimeout);
    }
}