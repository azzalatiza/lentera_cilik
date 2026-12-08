<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ActivityLogController extends Controller
{
    /**
     * Tampilkan audit trail aktivitas sistem (Admin).
     */
    public function index(Request $request): View
    {
        // Query ambil log aktivitas terbaru beserta relasi user (tabel activity_logs JOIN users)
        $query = ActivityLog::with('user')->orderBy('created_at', 'desc');

        // Filter berdasarkan nama modul (auth, balita, pemeriksaan, dll)
        if ($request->filled('module')) {
            $query->where('module', $request->input('module'));
        }

        // Pencarian berdasarkan deskripsi atau jenis aksi
        if ($request->filled('q')) {
            $search = $request->input('q');
            $query->where(function ($q) use ($search) {
                $q->where('description', 'like', "%{$search}%")
                  ->orWhere('action', 'like', "%{$search}%");
            });
        }

        // Batasi 20 data per halaman (pagination)
        $logs = $query->paginate(20)->withQueryString();

        return view('activity_logs.index', compact('logs'));
    }
}
