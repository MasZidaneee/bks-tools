<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class KabagController extends Controller
{
    /**
     * Menampilkan Halaman Log Audit Khusus Kabag
     */
    public function auditLog()
    {
        // Mengambil semua log audit, digabung dengan nama staf dari tabel users
        // FIX: Mengubah audit_logs::user_id menjadi audit_logs.user_id
        $logs = DB::table('audit_logs')
            ->join('users', 'audit_logs.user_id', '=', 'users.id')
            ->select('audit_logs.*', 'users.name as staff_name')
            ->orderBy('audit_logs.created_at', 'desc')
            ->paginate(15); 

        return view('kabag.audit_log', compact('logs'));
    }
}