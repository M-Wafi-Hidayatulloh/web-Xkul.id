<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Extracurricular;
use App\Models\Registration;
use Illuminate\Database\Seeder;

class RegistrationSeeder extends Seeder
{
    public function run(): void
    {
        $students = User::where('role', 'student')->get();
        $exkuls = Extracurricular::all();

        if ($students->isEmpty() || $exkuls->isEmpty()) return;

        $registrations = [
            ['student' => 0, 'exkul' => 0],
            ['student' => 0, 'exkul' => 2],
            ['student' => 1, 'exkul' => 1],
            ['student' => 1, 'exkul' => 4],
            ['student' => 2, 'exkul' => 0],
            ['student' => 2, 'exkul' => 3],
            ['student' => 2, 'exkul' => 5],
            ['student' => 3, 'exkul' => 2],
            ['student' => 3, 'exkul' => 4],
            ['student' => 4, 'exkul' => 1],
            ['student' => 4, 'exkul' => 5],
            ['student' => 5, 'exkul' => 0],
            ['student' => 5, 'exkul' => 3],
            ['student' => 6, 'exkul' => 1],
            ['student' => 6, 'exkul' => 2],
            ['student' => 7, 'exkul' => 4],
            ['student' => 7, 'exkul' => 5],
            ['student' => 8, 'exkul' => 0],
            ['student' => 8, 'exkul' => 3],
            ['student' => 9, 'exkul' => 1],
            ['student' => 9, 'exkul' => 2],
            ['student' => 10, 'exkul' => 4],
            ['student' => 10, 'exkul' => 5],
            ['student' => 11, 'exkul' => 0],
            ['student' => 11, 'exkul' => 1],
            ['student' => 12, 'exkul' => 3],
            ['student' => 12, 'exkul' => 4],
            ['student' => 13, 'exkul' => 2],
            ['student' => 13, 'exkul' => 5],
            ['student' => 14, 'exkul' => 0],
        ];

        foreach ($registrations as $reg) {
            $student = $students[$reg['student']] ?? null;
            $exkul = $exkuls[$reg['exkul']] ?? null;
            if (!$student || !$exkul) continue;

            Registration::create([
                'user_id' => $student->id,
                'extracurricular_id' => $exkul->id,
                'status' => 'active',
                'registered_at' => now()->subDays(rand(1, 30)),
            ]);

            $exkul->increment('filled_slots');
        }
    }
}
