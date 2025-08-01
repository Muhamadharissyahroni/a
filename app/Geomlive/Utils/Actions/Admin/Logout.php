<?php

namespace App\Geomlive\Utils\Actions\Admin;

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
            UsersAdmin::find(Auth::guard('admin')->user()->id)->update([
                'online_status' => 'offline',
            ]);
        }
        Auth::guard('admin')->logout();

        Session::invalidate();
        Session::regenerateToken();
    }
}
