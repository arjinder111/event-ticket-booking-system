<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::firstOrNew([
            'email' => 'admin@gmail.com',
        ]);

        $admin->name = 'Eventify Admin';
        $admin->is_admin = 1;

        // Set password only when creating a new admin.
        if (!$admin->exists) {
            $admin->password = Hash::make('123456789');
        }

        $admin->save();

        $this->command->info('Admin user created successfully!');
    }
}
