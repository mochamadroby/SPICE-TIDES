<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $password = config('spice.admin_password');

        if (blank($password)) {
            throw new \RuntimeException('Set SPICE_ADMIN_PASSWORD in .env before seeding.');
        }

        $admin = User::firstOrNew(['email' => config('spice.admin_email')]);

        if (! $admin->exists) {
            $admin->fill(['name' => 'Syahbandar (Admin)', 'password' => $password]);
            $admin->role = UserRole::Admin;
            $admin->save();
        }
    }
}
