<?php

namespace Database\Seeders;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'name' => 'Abdul Ghafoor',
            'email' => 'ghafoor@gmail.com',
            'password' => Hash::make('ghafoor2002'),
            'role' => 'system_admin', // assuming you have a role column or similar
            // any additional attributes needed
        ]);
    }
}
