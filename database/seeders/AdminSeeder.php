<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::firstOrCreate(
            ['email' => 'admin@gmail.com'],
            [
                'name' => 'Admin Ekskulin',
                'username' => 'admin',
                'password' => Hash::make('Admin12345'),
            ]
        );

        DB::table('user_roles')->updateOrInsert(
            [
                'user_id' => $admin->id,
                'role' => 'admin',
            ],
            [
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );
    }
}
