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
        $users = ['superadmin', 'administrator', 'student'];
        $administrators = ['admin1', 'admin2', 'admin3'];
        $students = ['student1', 'student2', 'student3', 'student4', 'student5'];

        $default = [
            'password' => bcrypt('password'),
            'email_verified_at' => now(),
            'remember_token' => Str::random(10),
        ];
        foreach ($users as $user) {
            User::create([...$default, ...[
                'name' => $faker->name,
                'username' => $user,
                'email' => $user . '@umsu.ac.id',
                'is_active' => true
            ]])->assignRole($user);
        }

        foreach ($administrators as $administrators) {
            User::create([...$default, ...[
                'name' => $faker->name,
                'username' => $administrators,
                'email' => $administrators . '@umsu.ac.id',
                'is_active' => true
            ]])->assignRole('administrator');
        }

        foreach ($students as $student) {
            User::create([...$default, ...[
                'name' => $faker->name,
                'username' => $student,
                'email' => $student . '@umsu.ac.id',
                'is_active' => true
            ]])->assignRole('student');
        }
    }
}
