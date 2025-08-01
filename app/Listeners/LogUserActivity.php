<?php

namespace App\Listeners;

use App\Models\ActivityLog;
use App\Models\UsersAdmin;
use Illuminate\Auth\Events\Authenticated;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class LogUserActivity
{
    /**
     * Create the event listener.
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     */
    public function handle(Authenticated $event): void
    {
        $user = $event->user;

        // Update status
        if ($user instanceof UsersAdmin) {
            UsersAdmin::where('id', $user->id)->update([
                'last_activity' => now(),
                'online_status' => 'online',
            ]);

            // Optional: Simpan log kunjungan
            $request = request();

            $recent = ActivityLog::where('user_id', $user->id)
                ->where('page_visited', $request->path())
                ->where('timestamp', '>=', now()->subMinutes(1))
                ->exists();

            if (!$recent) {
                ActivityLog::create([
                    'user_id' => $user->id,
                    'username' => $user->username,
                    'role' => $user->role,
                    'page_visited' => $request->path(),
                    'ip_address' => $request->ip(),
                    'timestamp' => now(),
                ]);
            }
        }
    }
}
