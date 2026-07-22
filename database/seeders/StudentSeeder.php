<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class StudentSeeder extends Seeder
{
    public function run(): void
    {
        $students = [
            ['name' => 'Alex Johnson',       'email' => 'alex@example.com',       'password' => 'password'],
            ['name' => 'Bella Putri',         'email' => 'bella@example.com',     'password' => 'password'],
            ['name' => 'Chandra Wijaya',      'email' => 'chandra@example.com',   'password' => 'password'],
            ['name' => 'Diana Kurniawati',    'email' => 'diana@example.com',     'password' => 'password'],
            ['name' => 'Eko Prasetyo',        'email' => 'eko@example.com',       'password' => 'password'],
            ['name' => 'Fitriani Hasanah',    'email' => 'fitri@example.com',     'password' => 'password'],
            ['name' => 'Gilang Ramadhan',     'email' => 'gilang@example.com',    'password' => 'password'],
            ['name' => 'Hana Safira',         'email' => 'hana@example.com',      'password' => 'password'],
            ['name' => 'Irfan Maulana',       'email' => 'irfan@example.com',     'password' => 'password'],
            ['name' => 'Jessica Taroreh',     'email' => 'jessica@example.com',   'password' => 'password'],
            ['name' => 'Kevin Susanto',       'email' => 'kevin@example.com',     'password' => 'password'],
            ['name' => 'Lisa Anggraini',      'email' => 'lisa@example.com',      'password' => 'password'],
            ['name' => 'M. Rizky Fadhilah',   'email' => 'rizky@example.com',     'password' => 'password'],
            ['name' => 'Nadia Oktaviani',     'email' => 'nadia@example.com',     'password' => 'password'],
            ['name' => 'Oscar Tanniawan',     'email' => 'oscar@example.com',     'password' => 'password'],
        ];

        foreach ($students as $s) {
            User::create([
                'name' => $s['name'],
                'email' => $s['email'],
                'password' => bcrypt($s['password']),
                'role' => 'student',
            ]);
        }
    }
}
