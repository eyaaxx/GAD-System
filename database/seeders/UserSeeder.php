<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'user_id' => Str::uuid(),
            'role_id' => 'a41cee08-4468-470a-92a4-bed9cb95b311',
            'email' => 'admin@email.com',
            'password' => Hash::make('admin123'),
            'firstname' => 'Default',
            'lastname' => 'Admin',
            'contact' => '09999999999',
            'gender' => 'Male',
            'status' => 'Active',
            'email_verified_at' => now(),
            'built_in' => true,
        ]);
    }
}
