<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SparepartSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $sparepartData = [
            [
                'kode' => 'FLT001',
                'nama' => 'Filter Oli Mesin',
                'merek' => 'Denso',
                'model_kendaraan' => 'Kijang Innova / Fortuner Diesel',
                'tahun_kendaraan' => '2005-2015',
                'material' => 'Kertas Filter dan Baja',
                'ukuran' => 'Standard',
                'nomor_part_oe' => '90915-YZZD2',
                'nomor_part_alternatif' => 'DSO-OF202',
                'deskripsi' => 'Filter oli mesin original yang sangat efektif menyaring kotoran dari oli.',
                'harga_beli' => 65000.00,
                'harga_jual' => 75000.00,
                'stok' => 150,
            ],
            [
                'kode' => 'FLT002',
                'nama' => 'Filter Solar (Fuel Filter) 2.5L',
                'merek' => 'Original Equipment Manufacturer (OEM)',
                'model_kendaraan' => 'Kijang Innova Diesel',
                'tahun_kendaraan' => '2005-2015',
                'material' => 'Elemen kertas dan Plastik',
                'ukuran' => 'Standard',
                'nomor_part_oe' => '23390-0L041',
                'nomor_part_alternatif' => 'OEM-FS25L',
                'deskripsi' => 'Saringan bahan bakar untuk menjaga sistem injeksi dari kontaminan air dan kotoran.',
                'harga_beli' => 120000.00,
                'harga_jual' => 140000.00,
                'stok' => 85,
            ],
            [
                'kode' => 'BELT003',
                'nama' => 'V-Belt / Tali Kipas (AC/Alternator)',
                'merek' => 'Bando',
                'model_kendaraan' => 'Mitsubishi Colt Diesel PS110',
                'tahun_kendaraan' => 'Semua Tahun',
                'material' => 'Karet Sintetis Diperkuat',
                'ukuran' => 'AVX13-1150',
                'nomor_part_oe' => 'ME994112',
                'nomor_part_alternatif' => 'BND-AVX13-1150',
                'deskripsi' => 'Tali kipas untuk menggerakkan kompresor AC dan alternator.',
                'harga_beli' => 85000.00,
                'harga_jual' => 90000.00,
                'stok' => 40,
            ],
            [
                'kode' => 'PAD004',
                'nama' => 'Kampas Rem Depan Set',
                'merek' => 'Akebono',
                'model_kendaraan' => 'Kijang Innova/Fortuner Diesel',
                'tahun_kendaraan' => '2016-Sekarang',
                'material' => 'Non-Asbestos Organic (NAO)',
                'ukuran' => 'Set Depan 4 Pcs',
                'nomor_part_oe' => '04465-0K380',
                'nomor_part_alternatif' => 'AKB-DP0K380',
                'deskripsi' => 'Satu set kampas rem depan untuk pengereman yang optimal dan minim bunyi.',
                'harga_beli' => 380000.00,
                'harga_jual' => 400000.00,
                'stok' => 60,
            ],
            [
                'kode' => 'CLCH005',
                'nama' => 'Kampas Kopling Set (Plat Kopling)',
                'merek' => 'Exedy',
                'model_kendaraan' => 'Isuzu Panther 2.5',
                'tahun_kendaraan' => 'Semua Tahun',
                'material' => 'Bahan Gesek High-Carbon',
                'ukuran' => 'Standard 240mm',
                'nomor_part_oe' => '8-97940-023-0',
                'nomor_part_alternatif' => 'EXY-ISC600',
                'deskripsi' => 'Plat kopling kualitas tinggi untuk transfer daya yang efisien pada transmisi manual.',
                'harga_beli' => 750000.00,
                'harga_jual' => 800000.00,
                'stok' => 25,
            ],
            [
                'kode' => 'GLW006',
                'nama' => 'Glow Plug (Busi Pijar)',
                'merek' => 'NGK',
                'model_kendaraan' => 'Kijang Innova/Fortuner Diesel',
                'tahun_kendaraan' => '2005-Sekarang',
                'material' => 'Keramik dan Logam',
                'ukuran' => 'Standard',
                'nomor_part_oe' => '19850-0L010',
                'nomor_part_alternatif' => 'NGK-DGP110',
                'deskripsi' => 'Pemanas ruang bakar untuk membantu start mesin diesel saat kondisi dingin.',
                'harga_beli' => 150000.00,
                'harga_jual' => 200000.00,
                'stok' => 100,
            ],
        ];

        // 3. Masukkan data
        foreach ($sparepartData as $data) {
            DB::table('spareparts')->insert($data + [
                'created_at' => now(),
                'updated_at' => now(),
                'foto_url' => 'placeholder_'.$data['kode'].'.jpg', // Menambahkan placeholder URL
            ]);
        }
    }
}
