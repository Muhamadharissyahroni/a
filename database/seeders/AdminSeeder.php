<?php

namespace Database\Seeders;

use App\Models\UsersAdmin;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $user = [
            [
                "username" => "angeom21",
                "password" => bcrypt("Angeom@313212"),
                "role" => "superadmin",
                "created_at" => now(),
                "last_activity" => now(),
                "full_name" => "Fahmi Idris Anjounghan",
                "profile_picture_url" => NULL,
                "online_status" => "offline"
            ],
        ];

        UsersAdmin::insert($user);
    }
}
