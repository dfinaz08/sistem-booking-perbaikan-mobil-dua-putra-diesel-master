<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class JasaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $jasaData = [
            [
                'kode' => 'SVRD001',
                'nama' => 'Servis Rutin Diesel (Ringan)',
                'foto_url' => 'foto-jasa.jpg',
                'deskripsi' => 'Penggantian oli mesin, filter oli, dan filter udara. Pemeriksaan umum 15 poin.',
                'durasi_pengerjaan' => 3, // 3 jam
                'biaya' => 250000.00,
                'garansi' => '30 hari kerja',
            ],
            [
                'kode' => 'SBR002',
                'nama' => 'Spooring dan Balancing Roda',
                'foto_url' => 'foto-jasa.jpg',
                'deskripsi' => 'Pengaturan ulang sudut roda (spooring) dan penyesuaian keseimbangan roda (balancing).',
                'durasi_pengerjaan' => 2, // 2 jam
                'biaya' => 180000.00,
                'garansi' => 'Tidak ada (Jasa)',
            ],
            [
                'kode' => 'GFS003',
                'nama' => 'Penggantian Filter Solar',
                'foto_url' => 'foto-jasa.jpg',
                'deskripsi' => 'Penggantian filter bahan bakar solar untuk menjaga kebersihan sistem injeksi.',
                'durasi_pengerjaan' => 1, // 1 jam
                'biaya' => 75000.00,
                'garansi' => '14 hari kerja',
            ],
            [
                'kode' => 'KGAR004',
                'nama' => 'Kuras dan Ganti Air Radiator',
                'foto_url' => 'foto-jasa.jpg',
                'deskripsi' => 'Pembersihan sistem pendingin dan penggantian cairan pendingin baru (Coolant).',
                'durasi_pengerjaan' => 2, // 2 jam
                'biaya' => 150000.00,
                'garansi' => '30 hari kerja',
            ],
            [
                'kode' => 'OPID005',
                'nama' => 'Overhaul Pompa Injeksi Diesel',
                'foto_url' => 'foto-jasa.jpg',
                'deskripsi' => 'Pembongkaran, pembersihan, penggantian seal, dan penyetelan ulang pompa injeksi.',
                'durasi_pengerjaan' => 16, // 16 jam (estimasi 2 hari kerja)
                'biaya' => 1500000.00,
                'garansi' => '90 hari kerja',
            ],
            [
                'kode' => 'PMBC006',
                'nama' => 'Pembersihan Turbocharger',
                'foto_url' => 'foto-jasa.jpg',
                'deskripsi' => 'Pembongkaran, pembersihan kerak, dan pemasangan kembali unit turbocharger.',
                'durasi_pengerjaan' => 8, // 8 jam (estimasi 1 hari kerja)
                'biaya' => 750000.00,
                'garansi' => '60 hari kerja',
            ],
            [
                'kode' => 'PPRD007',
                'nama' => 'Pemeriksaan dan Perbaikan Rem Depan',
                'foto_url' => 'foto-jasa.jpg',
                'deskripsi' => 'Pengecekan ketebalan kampas rem, disc brake, dan pengerjaan rem (termasuk bleeding minyak rem).',
                'durasi_pengerjaan' => 2, // 2 jam
                'biaya' => 120000.00,
                'garansi' => '30 hari kerja',
            ],
        ];

        foreach ($jasaData as $data) {
            DB::table('jasas')->insert($data + [
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
