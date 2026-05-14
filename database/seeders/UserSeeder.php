<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         User::create([
            'name' => 'mostafa',
            'email' => 'mostafa@gmail.com',
            'password' => bcrypt('password'),
        ]);

        User::create([
            'name' => 'Mohamed',
            'email' => 'mohamed@gmail.com',
            'password' => bcrypt('password'),
        ]);

        User::create([
            'name' => 'Ali',
            'email' => 'ali@gmail.com',
            'password' => bcrypt('password'),
        ]);

        User::factory(10)->create();
    }
}
