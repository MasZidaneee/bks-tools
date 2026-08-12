<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class DashboardController extends Controller
{
    /**
     * Dashboard utama
     */
    public function index()
    {
        // 1. Ambil data user yang sedang login
        $user = auth()->user();

        // 2. Logika Hitung Statistik (Dinamis Berdasarkan Role)
        if ($user->role === 'kabag') {
            // Kabag melihat total keseluruhan berkas di database
            $totalDocs = DB::table('histories')->count();
            $iaCount   = DB::table('histories')->where('ia_pages', '!=', '[]')->count();
            $lapCount  = DB::table('histories')->where('laporan_pages', '!=', '[]')->count();
            
            // Mengambil rekam pemrosesan terbaru dari SEMUA STAF
            $recent = DB::table('histories')
                ->orderBy('created_at', 'desc')
                ->take(5)
                ->get();
        } else {
            // Staf hanya melihat statistik dokumen miliknya sendiri
            $totalDocs = DB::table('histories')->where('user_id', $user->id)->count();
            $iaCount   = DB::table('histories')->where('user_id', $user->id)->where('ia_pages', '!=', '[]')->count();
            $lapCount  = DB::table('histories')->where('user_id', $user->id)->where('laporan_pages', '!=', '[]')->count();
            
            // Mengambil rekam pemrosesan terbaru milik STAF ini saja
            $recent = DB::table('histories')
                ->where('user_id', $user->id)
                ->orderBy('created_at', 'desc')
                ->take(5)
                ->get();
        }

        $stats = [
            'total_docs' => $totalDocs,
            'ia_count'   => $iaCount,
            'lap_count'  => $lapCount,
            'avg_time'   => 2 // Nilai statis bawaan Anda sebelumnya
        ];

        return view('dashboard', compact('stats', 'recent'));
    }
    /**
     * Halaman Upload
     */
    public function upload()
    {
        return view('upload');
    }

    /**
     * Halaman Histori dengan Filter & Pagination
     */
    public function history()
    {
        $user = auth()->user();

        if ($user->role === 'kabag') {
            // Kabag berhak melihat seluruh histori pemrosesan dokumen dari semua staf
            $histories = DB::table('histories')
                ->orderBy('created_at', 'desc')
                ->paginate(10);
        } else {
            // Staf biasa hanya bisa melihat histori dokumen yang dia proses sendiri
            $histories = DB::table('histories')
                ->where('user_id', $user->id)
                ->orderBy('created_at', 'desc')
                ->paginate(10);
        }

        return view('history', compact('histories'));
    }

    /**
     * Halaman Profil
     */
    public function profile()
    {
        $user = Auth::user();
        return view('profile', compact('user'));
    }

    /**
     * Update Profil
     */
    public function updateProfile(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . Auth::id(),
        ]);

        $user = Auth::user();
        $user->name = $request->name;
        $user->email = $request->email;
        
        if ($request->filled('password')) {
            $request->validate([
                'password' => 'min:8|confirmed',
            ]);
            $user->password = bcrypt($request->password);
        }

        $user->save();

        return redirect()->back()->with('success', 'Profil berhasil diperbarui!');
    }

    /**
     * Hapus History (Optional - untuk fitur delete)
     */
    public function deleteHistory($id)
    {
        // 1. Cari data histori yang mau dihapus untuk diambil nama filenya
        $history = DB::table('histories')->where('id', $id)->first();

        if (!$history) {
            return redirect()->back()->with('error', 'Data dokumen tidak ditemukan.');
        }

        try {
            // 2. OTOMATISASI AUDIT TRAIL: Catat aksi hapus ke tabel audit_logs untuk Kabag
            DB::table('audit_logs')->insert([
                'user_id'     => auth()->id(), // ID Staf yang menghapus
                'activity'    => 'DELETE_HISTORY',
                'description' => 'Menghapus permanen riwayat dokumen hasil split: ' . ($history->filename ?? 'Dokumen Tanpa Nama'),
                'ip_address'  => request()->ip(), // Mengambil IP Address perangkat staf
                'user_agent'  => request()->header('User-Agent'), // Mengambil info browser staf
                'created_at'  => now(),
                'updated_at'  => now(),
            ]);

            // 3. Hapus file fisik dari storage jika diperlukan (opsional, sesuaikan kode lama Anda)
            // Jika ada kode hapus file fisik (unlink/Storage::delete) di kode lama Anda, taruh di sini.

            // 4. Hapus data dari tabel histories
            DB::table('histories')->where('id', $id)->delete();

            return redirect()->back()->with('success', 'Riwayat dokumen berhasil dihapus permanen dari sistem.');

        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal menghapus dokumen: ' . $e->getMessage());
        }
    }
}