<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\{User, Tugas};
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Buat akun Admin
        $admin = User::create([
            'name'     => 'Super Admin',
            'email'    => 'admin@taskmanager.com',
            'password' => Hash::make('password'),
            'role'     => 'admin',
            'status'   => 'aktif',
        ]);

        // Buat beberapa Teknisi
        $teknisi1 = User::create([
            'name'     => 'Budi Santoso',
            'email'    => 'budi@taskmanager.com',
            'password' => Hash::make('password'),
            'role'     => 'teknisi',
            'status'   => 'aktif',
            'phone'    => '081234567890',
            'keahlian' => 'Jaringan & Server',
        ]);

        $teknisi2 = User::create([
            'name'     => 'Siti Rahma',
            'email'    => 'siti@taskmanager.com',
            'password' => Hash::make('password'),
            'role'     => 'teknisi',
            'status'   => 'aktif',
            'phone'    => '081298765432',
            'keahlian' => 'Hardware & Maintenance',
        ]);

        // Buat sample tugas
        $tugasData = [
            [
                'judul'      => 'Perbaikan Server Database',
                'deskripsi'  => 'Server database mengalami error dan perlu segera diperbaiki.',
                'lokasi'     => 'Ruang Server Lt. 2',
                'prioritas'  => 'urgent',
                'status'     => 'in_progress',
                'teknisi_id' => $teknisi1->id,
                'deadline'   => now()->addDays(1),
                'mulai_at'   => now()->subHours(2),
            ],
            [
                'judul'      => 'Instalasi Printer Kantor',
                'deskripsi'  => 'Install dan konfigurasi printer baru di ruang administrasi.',
                'lokasi'     => 'Ruang Administrasi',
                'prioritas'  => 'sedang',
                'status'     => 'pending',
                'teknisi_id' => $teknisi2->id,
                'deadline'   => now()->addDays(3),
            ],
            [
                'judul'      => 'Maintenance Komputer Lab',
                'deskripsi'  => 'Perawatan rutin komputer di lab komputer.',
                'lokasi'     => 'Lab Komputer',
                'prioritas'  => 'rendah',
                'status'     => 'selesai',
                'teknisi_id' => $teknisi1->id,
                'deadline'   => now()->subDays(2),
                'mulai_at'   => now()->subDays(3),
                'selesai_at' => now()->subDays(2),
            ],
        ];

        foreach ($tugasData as $data) {
            Tugas::create(array_merge($data, ['admin_id' => $admin->id]));
        }
    }
}
