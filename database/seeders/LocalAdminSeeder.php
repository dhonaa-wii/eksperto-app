<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use RuntimeException;

class LocalAdminSeeder extends Seeder
{
    public function run(): void
    {
        $password = config('app.local_admin_seed_password');

        if (! app()->environment('local') || ! is_string($password) || $password === '') {
            return;
        }

        $admin = User::firstOrCreate(['email' => 'admin@example.test'], [
            'name' => 'admin',
            'password' => $password,
            'email_verified_at' => now(),
            'is_admin' => true,
        ]);

        if (! $admin->is_admin) {
            throw new RuntimeException('The seed email already belongs to a non-admin account.');
        }
    }
}
