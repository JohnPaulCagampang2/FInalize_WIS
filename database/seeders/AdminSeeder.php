<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run()
    {
        User::create([
            'full_name' => 'Admin Head',
            'username' => 'adminHead',
            'password' => Hash::make('ARVCLB'),
            'role' => 'admin',
            'purok' => null,
        ]);

        $this->command->info('Default admin account created!');
        $this->command->info('Username: adminHead');
        $this->command->info('Password: ARVCLB');
    }
}