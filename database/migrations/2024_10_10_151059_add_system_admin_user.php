<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AddSystemAdminUser extends Migration
{
    public function up()
    {
        User::create([
            'name' => 'System Admin',
            'email' => 'systemadmin@gmail.com',
            'password' => Hash::make('system@123'),
            'role' => 'system_admin', // Adjust based on your role setup
        ]);
    }

    public function down()
    {
        // Optionally, you can remove the user here
        User::where('email', 'systemadmin@gmail.com')->delete();
    }
}

