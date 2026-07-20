<?php

namespace Database\Seeders;

use App\Models\Extracurricular;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $activities = [
            [
                'name' => 'Pramuka',
                'category' => 'Kenegaraan',
                'description' => 'Kembangkan jiwa kepemimpinan, kemandirian, dan cinta alam melalui kegiatan kepramukaan yang seru dan mendidik.',
                'schedule' => 'Sabtu, 07:00-12:00',
                'total_slots' => 40,
                'filled_slots' => 0,
                'image_url' => null,
                'is_open' => true,
            ],
            [
                'name' => 'Paskibra',
                'category' => 'Kenegaraan',
                'description' => 'Latihan baris-berbaris, disiplin, dan pembentukan karakter untuk menjadi pasukan pengibar bendera yang tangguh.',
                'schedule' => 'Rabu & Jumat, 15:30-17:30',
                'total_slots' => 30,
                'filled_slots' => 0,
                'image_url' => null,
                'is_open' => true,
            ],
            [
                'name' => 'Jurnalistik',
                'category' => 'Seni',
                'description' => 'Pelajari teknik menulis berita, fotografi, dan produksi media cetak maupun digital untuk majalah sekolah.',
                'schedule' => 'Selasa & Kamis, 15:00-17:00',
                'total_slots' => 20,
                'filled_slots' => 0,
                'image_url' => null, // ?journalism,writing',
                'is_open' => true,
            ],
            [
                'name' => 'English Club',
                'category' => 'Kebahasaan',
                'description' => 'Tingkatkan kemampuan berbahasa Inggris melalui diskusi, debat, dan presentasi dalam lingkungan yang menyenangkan.',
                'schedule' => 'Senin & Rabu, 15:00-16:30',
                'total_slots' => 25,
                'filled_slots' => 0,
                'image_url' => null, // ?english,language',
                'is_open' => true,
            ],
            [
                'name' => 'English Debate',
                'category' => 'Kebahasaan',
                'description' => 'Asah kemampuan argumentasi dan public speaking dalam bahasa Inggris melalui latihan debat kompetitif.',
                'schedule' => 'Kamis, 15:00-17:00',
                'total_slots' => 16,
                'filled_slots' => 0,
                'image_url' => null, // ?debate,speaking',
                'is_open' => true,
            ],
            [
                'name' => 'Basket',
                'category' => 'Olahraga',
                'description' => 'Latihan basket kompetitif yang berfokus pada kelincahan, kerjasama tim, dan teknik permainan.',
                'schedule' => 'Selasa & Kamis, 16:00-18:00',
                'total_slots' => 20,
                'filled_slots' => 0,
                'image_url' => null, // ?basketball,sport',
                'is_open' => true,
            ],
            [
                'name' => 'Futsal',
                'category' => 'Olahraga',
                'description' => 'Olahraga futsal dengan pelatihan teknik dribbling, passing, dan strategi pertandingan.',
                'schedule' => 'Senin & Rabu, 16:00-18:00',
                'total_slots' => 22,
                'filled_slots' => 0,
                'image_url' => null, // ?futsal,football',
                'is_open' => true,
            ],
            [
                'name' => 'Seni Musik',
                'category' => 'Seni',
                'description' => 'Eksplorasi alat musik, vokal, dan paduan suara untuk mengembangkan bakat seni musik siswa.',
                'schedule' => 'Selasa & Kamis, 14:00-16:00',
                'total_slots' => 30,
                'filled_slots' => 0,
                'image_url' => null, // ?music,band',
                'is_open' => true,
            ],
            [
                'name' => 'PMR',
                'category' => 'Kesehatan',
                'description' => 'Palang Merah Remaja: belajar pertolongan pertama, kesehatan remaja, dan aksi sosial kemanusiaan.',
                'schedule' => 'Rabu, 15:00-17:00',
                'total_slots' => 25,
                'filled_slots' => 0,
                'image_url' => null, // ?medical,health',
                'is_open' => true,
            ],
        ];

        foreach ($activities as $data) {
            Extracurricular::create($data);
        }

        $this->call([
            AdminSeeder::class,
            StudentSeeder::class,
        ]);

        $this->call(RegistrationSeeder::class);
    }
}
