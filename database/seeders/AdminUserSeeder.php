<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run()
    {
        if (!User::where('email', 'admin@formsystem.com')->exists()) {
            User::create([
                'name' => 'System Admin',
                'email' => 'admin@formsystem.com',
                'password' => Hash::make('password'), // This is for the user record, not the login password
            ]);
            $this->command->info('Admin user created successfully!');
        }
    }
}