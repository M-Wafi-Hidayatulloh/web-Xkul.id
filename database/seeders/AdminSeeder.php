<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $exkuls = \App\Models\Extracurricular::all();

        $adminNames = [
            'Admin Pramuka', 'Admin Paskibra', 'Admin Jurnalistik',
            'Admin English Club', 'Admin English Debate', 'Admin Basket',
            'Admin Futsal', 'Admin Seni Musik', 'Admin PMR',
        ];

        User::create([
            'name' => 'Super Admin',
            'email' => 'admin@xkul.id',
            'password' => 'admin123',
            'role' => 'admin',
            'extracurricular_id' => null,
        ]);

        foreach ($exkuls as $i => $ex) {
            $name = $adminNames[$i] ?? "Admin {$ex->name}";
            $email = 'admin.' . strtolower(str_replace(' ', '', $ex->name)) . '@xkul.id';
            User::create([
                'name' => $name,
                'email' => $email,
                'password' => 'admin123',
                'role' => 'admin',
                'extracurricular_id' => $ex->id,
            ]);
        }

        User::create([
            'name' => 'Super Pembina',
            'email' => 'super.pembina@xkul.id',
            'password' => 'pembina123',
            'role' => 'pembina',
            'extracurricular_id' => null,
        ]);

        $pembinaNames = [
            'Pembina Pramuka', 'Pembina Paskibra', 'Pembina Jurnalistik',
            'Pembina English', 'Pembina Debat', 'Pembina Basket',
            'Pembina Futsal', 'Pembina Musik', 'Pembina PMR',
        ];
        foreach ($exkuls as $i => $ex) {
            $name = $pembinaNames[$i] ?? "Pembina {$ex->name}";
            $email = strtolower(str_replace(' ', '', $ex->name)) . '@xkul.id';
            User::create([
                'name' => $name,
                'email' => $email,
                'password' => 'pembina123',
                'role' => 'pembina',
                'extracurricular_id' => $ex->id,
            ]);
        }
    }
}
