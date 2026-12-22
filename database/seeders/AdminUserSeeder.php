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
        // Create Admin User
        $admin = User::firstOrNew([
            'email' => 'admin@gmail.com',
        ]);

        $admin->name = 'Eventify Admin';
        $admin->is_admin = 1;

        if (!$admin->exists) {
            $admin->password = Hash::make('123456789');
        }

        $admin->save();


        // Create Dummy Customer User
        $customer = User::firstOrNew([
            'email' => 'customer@gmail.com',
        ]);

        $customer->name = 'Demo Customer';
        $customer->is_admin = 0;

        if (!$customer->exists) {
            $customer->password = Hash::make('123456789');
        }

        $customer->save();


        $this->command->info('Admin user created successfully!');
        $this->command->info('Demo customer created successfully!');
    }
}
