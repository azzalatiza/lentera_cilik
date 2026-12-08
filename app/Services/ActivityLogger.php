<?php

namespace App\Services;

use App\Models\ActivityLog;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Request;

class ActivityLogger
{
    /**
     * Catat aktivitas pengguna ke dalam activity_logs.
     */
    public static function log(string $action, string $module, string $description, ?array $changes = null, ?int $userId = null): ActivityLog
    {
        // Query INSERT ke tabel activity_logs untuk mencatat riwayat aksi (login, tambah, ubah, hapus, ekspor)
        return ActivityLog::create([
            'user_id' => $userId ?? Auth::id(),
            'action' => $action,
            'module' => $module,
            'description' => $description,
            'ip_address' => Request::ip(),
            'user_agent' => Request::userAgent(),
            'changes' => $changes,
            'created_at' => now(),
        ]);
    }
}
