<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UsersTableSeeder extends Seeder
{
    public function run()
    {
        $user = new User();
        $user->fname = 'Edwin';
        $user->lname = 'Abril';
        $user->profile = 'profile.jpg';
        $user->username = 'Administrator';
        $user->password = Hash::make('123');
        $user->role = 'Administrator';
        $user->remember_token = Str::random(10);
        $user->save();
    }
}
