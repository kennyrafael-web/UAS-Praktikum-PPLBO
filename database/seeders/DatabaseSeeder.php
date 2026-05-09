<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Member;
use App\Models\Trainer;
use App\Models\KelasGym;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Seed Trainers
        $trainers = [
            ['trainer_id' => 'T001', 'nama' => 'Coach Andi', 'spesialisasi' => 'Yoga & Mindfulness'],
            ['trainer_id' => 'T002', 'nama' => 'Coach Sari', 'spesialisasi' => 'Strength Training'],
            ['trainer_id' => 'T003', 'nama' => 'Coach Riko', 'spesialisasi' => 'Cardio & HIIT'],
            ['trainer_id' => 'T004', 'nama' => 'Coach Dina', 'spesialisasi' => 'Pilates'],
        ];
        
        foreach ($trainers as $trainer) {
            Trainer::create($trainer);
        }

        // Seed Members
        Member::create([
            'member_id' => 'M001',
            'email' => 'kenny@gym.com',
            'password' => Hash::make('1234'),
            'nama' => 'Kenny',
            'nomor_telepon' => '08123456789',
            'alamat' => 'Jakarta',
            'jenis_membership' => 'Premium',
            'status' => 'Aktif'
        ]);
        
        Member::create([
            'member_id' => 'M002',
            'email' => 'budi@gym.com',
            'password' => Hash::make('1234'),
            'nama' => 'Budi',
            'nomor_telepon' => '08987654321',
            'alamat' => 'Bandung',
            'jenis_membership' => 'Basic',
            'status' => 'Aktif'
        ]);

        // Seed Kelas Gym
        $kelasList = [
            ['kelas_id' => 'K001', 'nama_kelas' => 'Yoga Morning', 'jadwal' => 'Senin & Rabu, 06:00 - 07:00', 'trainer_id' => 1, 'kapasitas' => 15],
            ['kelas_id' => 'K002', 'nama_kelas' => 'Strength Training', 'jadwal' => 'Selasa & Kamis, 07:00 - 08:30', 'trainer_id' => 2, 'kapasitas' => 10],
            ['kelas_id' => 'K003', 'nama_kelas' => 'HIIT Cardio', 'jadwal' => 'Senin, Rabu, Jumat, 17:00 - 18:00', 'trainer_id' => 3, 'kapasitas' => 20],
            ['kelas_id' => 'K004', 'nama_kelas' => 'Pilates', 'jadwal' => 'Selasa & Sabtu, 09:00 - 10:00', 'trainer_id' => 4, 'kapasitas' => 12],
            ['kelas_id' => 'K005', 'nama_kelas' => 'Boxing Fit', 'jadwal' => 'Rabu & Jumat, 18:00 - 19:30', 'trainer_id' => 3, 'kapasitas' => 8],
        ];

        foreach ($kelasList as $kelas) {
            KelasGym::create($kelas);
        }
    }
}