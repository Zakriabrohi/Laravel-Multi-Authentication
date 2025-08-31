<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class Authseeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // User::updateOrCreate([
        //     'name' => 'zakria' ,
        //     'email' => 'zakria@gmail.com',
        //     'password' => Hash::make('123456'),
        //     'role' => 'admin'
        // ]);

        DB::table('users')->insert([
            'name' => 'zaki',
            'email' => 'zaki@gmail.com',
            'password' => Hash::make('123456'),
            'role' => 'user'
        ]);
    }
}
