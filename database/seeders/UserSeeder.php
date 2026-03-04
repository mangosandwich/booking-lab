<?php

namespace Database\Seeders;

use App\Models\User;
use Faker\Factory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faker = Factory::create();
        $users=['lecturer', 'assessment', 'administrator', 'superadmin'];

        $default=[
            'password' => bcrypt('password'),
                'email_verified_at' => now(),
                'remember_token' => Str::random(10),
            ];
        foreach ($users as $user) {
            User::create([...$default,...[
                'name' => $faker->name,
                'username' => $user,
                'email' => $user . '@gmail.com',
                'is_active' => true
            ]])->assignRole($user);
        }
    }
}

