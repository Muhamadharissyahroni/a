<?php

namespace App\Geomlive\Utils\Actions\WaliSiswa;

use App\Models\UsersAdmin;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class Logout
{
    /**
     * Log the current user out of the application.
     */
    public function __invoke(): void
    {
        if (Auth::guard('admin')->check()) {
            UsersAdmin::where('id', Auth::guarad('admin')->id())->update([
                'online_status' => 'offline',
            ]);
        }
        Auth::guard('admin')->logout();

        Session::invalidate();
        Session::regenerateToken();
    }
}
