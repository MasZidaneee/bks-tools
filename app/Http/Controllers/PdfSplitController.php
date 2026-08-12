<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Ilovepdf\SplitTask;
use Illuminate\Support\Str;

class PdfSplitController extends Controller
{
    public function index()
    {
        return view('split');
    }

    public function split(Request $request)
    {
        $request->validate([
            'pdf' => 'required|mimes:pdf|max:20480',
            'ranges' => 'required|string'
        ]);

        $file = $request->file('pdf');
        $fileName = Str::uuid().".".$file->getClientOriginalExtension();
        Storage::disk('local')->putFileAs('uploads', $file, $fileName);

        if (!file_exists(storage_path('app/uploads/'.$fileName))) {
            return back()->with('error', 'File belum masuk ke storage, upload gagal.');
        }

        // Buat folder results jika belum ada
        if (!Storage::exists('results')) {
            Storage::makeDirectory('results');
        }

        $task = new \Ilovepdf\SplitTask(
            env('ILOVEPDF_PUBLIC_KEY'),
            env('ILOVEPDF_SECRET_KEY')
        );

        $task->addFile(storage_path("app/uploads/".$fileName));
        $task->setRanges($request->ranges);
        $task->execute();

        // Download ke folder results
        $downloadPath = storage_path('app/results');
        $task->download($downloadPath);

        // Ambil nama file hasil yang baru di-download
        $files = scandir($downloadPath);
        $latestFile = collect($files)
            ->filter(fn($f) => $f != '.' && $f != '..')
            ->sortByDesc(fn($f) => filemtime($downloadPath.'/'.$f))
            ->first();

        // Rename file output jadi UUID.zip
        $resultName = Str::uuid() . ".zip";
        rename($downloadPath.'/'.$latestFile, $downloadPath.'/'.$resultName);

        return response()->json([
            'status' => 'success',
            'file' => $resultName
        ]);
    }

    public function download($file)
    {
        $path = storage_path("app/public/split_results/" . $file);

        if (!file_exists($path)) {
            abort(404, "File tidak ditemukan");
        }

        return response()->download($path);
    }
}