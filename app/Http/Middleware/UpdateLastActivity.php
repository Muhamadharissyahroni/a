<?php

namespace App\Http\Middleware;

use App\Models\UsersAdminsAdmin;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;
use App\Models\ActivityLog;
use App\Models\UsersAdmin;

class UpdateLastActivity
{
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::guard('admin')->check()) {
            $user = Auth::guard('admin')->user();

            // Update kolom last_activity dan online_status
            UsersAdmin::where('id', $user->id)->update([
                'last_activity' => now(),
                'online_status' => 'online',
            ]);

            $recent = ActivityLog::where('user_id', $user->id)
                ->where('page_visited', $request->path())
                ->where('timestamp', '>=', now()->subMinutes(1))
                ->exists();

            // Simpan ke tabel activity_log
            if (! $recent) {
                ActivityLog::create([
                    'user_id' => $user->id,
                    'username' => $user->username,
                    'role' => $user->role,
                    'page_visited' => $request->path(), // atau ->fullUrl()
                    'ip_address' => $request->ip(),
                    'timestamp' => now(),
                ]);
            }
        }

        return $next($request);
    }
}
