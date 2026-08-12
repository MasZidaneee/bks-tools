<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Response;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class DownloadController extends Controller
{
    /**
     * Mendekripsi konten file terenkripsi (.aes)
     */
    private function decryptFileContent(string $pathEncrypted): ?string
    {
        if (!file_exists($pathEncrypted)) {
            return null;
        }

        try {
            $encryptedContent = file_get_contents($pathEncrypted);
            return Crypt::decryptString($encryptedContent);

        } catch (\Exception $e) {
            Log::error("Gagal melakukan Dekripsi AES: " . $e->getMessage());
            return null;
        }
    }

    /**
     * Menangani permintaan unduhan file terenkripsi (.aes) atau file asli (.pdf jika enkripsi gagal).
     */
    public function downloadFile(Request $request, $filename)
    {
        // Direktori tempat semua file hasil split disimpan
        $baseDir = storage_path('app/public/split_results/');
        $path = $baseDir . $filename;

        if (strpos($filename, '.aes') !== false) {
            // Jika file terenkripsi (.aes)

            $decryptedContent = $this->decryptFileContent($path);
            
            if ($decryptedContent) {
                $downloadFilename = str_replace('.aes', '.pdf', $filename);
                
                // Kirimkan konten yang sudah didekripsi ke browser sebagai PDF
                return Response::make($decryptedContent, 200, [
                    'Content-Type'        => 'application/pdf',
                    'Content-Disposition' => 'attachment; filename="' . $downloadFilename . '"',
                    'Content-Length'      => strlen($decryptedContent),
                ]);
            }
            
            // Jika dekripsi gagal
            return response()->json(['error' => 'File tidak dapat didekripsi.'], 404);

        } else if (file_exists($path)) {
            // Jika file yang diminta adalah file .pdf (kemungkinan karena enkripsi gagal)
            
            // Kirim file .pdf tanpa dekripsi
            return new BinaryFileResponse($path, 200, [
                'Content-Type'        => 'application/pdf',
                'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            ]);
        }

        return response()->json(['error' => 'File tidak ditemukan.'], 404);
    }
}