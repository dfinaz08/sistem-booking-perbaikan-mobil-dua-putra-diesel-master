<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ChecklistInspeksiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $jenisInspeksiData = [
            // urutan diatur dari 1 ke atas
            ['kode' => 'OL', 'nama' => 'Sistem Pelumasan (Oli)', 'deskripsi' => 'Pengecekan level dan kondisi oli mesin.', 'urutan' => 1],
            ['kode' => 'RD', 'nama' => 'Sistem Pendingin', 'deskripsi' => 'Pengecekan level air radiator.', 'urutan' => 2],
            ['kode' => 'EL', 'nama' => 'Sistem Kelistrikan & Lampu', 'deskripsi' => 'Pengecekan level air accu dan fungsi lampu.', 'urutan' => 3],
            ['kode' => 'RM', 'nama' => 'Sistem Rem', 'deskripsi' => 'Pengecekan minyak dan kondisi rem.', 'urutan' => 4],
            ['kode' => 'KL', 'nama' => 'Sistem Kopling', 'deskripsi' => 'Pengecekan kondisi kopling.', 'urutan' => 5],
            ['kode' => 'UD', 'nama' => 'Filter Udara & Bahan Bakar', 'deskripsi' => 'Pengecekan saringan udara dan level BBM.', 'urutan' => 6],
            ['kode' => 'WP', 'nama' => 'Wiper', 'deskripsi' => 'Pengecekan fungsi dan air wiper.', 'urutan' => 7],
            ['kode' => 'KF', 'nama' => 'Kaki-kaki & Kipas', 'deskripsi' => 'Pengecekan roda kemudi, ban, dan tali kipas.', 'urutan' => 8],
            ['kode' => 'UM', 'nama' => 'Umum & Indikator', 'deskripsi' => 'Pengecekan AC, meter, pembersihan, dan pemanasan.', 'urutan' => 9],
        ];

        // Masukkan data Jenis Inspeksi dan ambil ID-nya
        $jenisInspeksiMap = [];
        $i = 0;
        foreach ($jenisInspeksiData as $data) {
            $i++;
            $data['urutan'] = $i; // Memastikan urutan unik
            $id = DB::table('jenis_inspeksis')->insertGetId($data + ['created_at' => now(), 'updated_at' => now()]);
            $jenisInspeksiMap[$data['kode']] = $id;
        }

        // Helper untuk mendapatkan ID Jenis Inspeksi
        $getId = function ($code) use ($jenisInspeksiMap) {
            return $jenisInspeksiMap[$code] ?? null;
        };

        $checklistItems = [
            // Oli (OL)
            [
                'jenis_inspeksi_id' => $getId('OL'),
                'kode' => 'CL001',
                'nama' => 'Pengecekan level oli mesin',
                'metode' => 'Periksa ketinggian oli pada dipstick. Kriteria: R (batas normal) / S (< dari batas).',
                'keterangan' => 'Level oli harus berada di antara batas normal.',
                'urutan' => 1,
            ],
            [
                'jenis_inspeksi_id' => $getId('OL'),
                'kode' => 'CL002',
                'nama' => 'Pengecekan kekentalan oli mesin',
                'metode' => 'Amati kekentalan oli secara visual. Kriteria: R (kental) / S (encer).',
                'urutan' => 2,
            ],
            [
                'jenis_inspeksi_id' => $getId('OL'),
                'kode' => 'CL003',
                'nama' => 'Pengecekan saringan oli mesin',
                'metode' => 'Periksa kondisi saringan oli (visual). Kriteria: R (bersih) / S (kotor).',
                'urutan' => 3,
            ],

            // Sistem Pendingin (RD)
            [
                'jenis_inspeksi_id' => $getId('RD'),
                'kode' => 'CL004',
                'nama' => 'Pengecekan level air radiator',
                'metode' => 'Periksa ketinggian air pada tangki reservoir. Kriteria: R (batas normal) / S (< dari batas).',
                'urutan' => 1,
            ],

            // Sistem Kelistrikan & Lampu (EL)
            [
                'jenis_inspeksi_id' => $getId('EL'),
                'kode' => 'CL005',
                'nama' => 'Pengecekan level air accu',
                'metode' => 'Periksa ketinggian air aki (untuk aki basah). Kriteria: R (batas normal) / S (< dari batas).',
                'urutan' => 1,
            ],
            [
                'jenis_inspeksi_id' => $getId('EL'),
                'kode' => 'CL006',
                'nama' => 'Pengecekan lampu',
                'metode' => 'Uji semua lampu (depan, belakang, rem, sein). Kriteria: R (normal) / S (mati/redup).',
                'urutan' => 2,
            ],

            // Sistem Rem (RM)
            [
                'jenis_inspeksi_id' => $getId('RM'),
                'kode' => 'CL007',
                'nama' => 'Pengecekan minyak rem',
                'metode' => 'Periksa ketinggian minyak rem. Kriteria: R (batas normal) / S (< dari batas).',
                'urutan' => 1,
            ],
            [
                'jenis_inspeksi_id' => $getId('RM'),
                'kode' => 'CL008',
                'nama' => 'Pengecekan kondisi rem',
                'metode' => 'Uji fungsi pengereman (cek jarak pengereman dan bunyi). Kriteria: R (normal) / S (< dari batas).',
                'urutan' => 2,
            ],

            // Sistem Kopling (KL)
            [
                'jenis_inspeksi_id' => $getId('KL'),
                'kode' => 'CL009',
                'nama' => 'Pengecekan kondisi kopling',
                'metode' => 'Uji fungsi kopling (transmisi manual). Kriteria: R (normal) / S (< dari batas).',
                'urutan' => 1,
            ],

            // Filter Udara & Bahan Bakar (UD)
            [
                'jenis_inspeksi_id' => $getId('UD'),
                'kode' => 'CL010',
                'nama' => 'Pengecekan saringan angin (filter udara)',
                'metode' => 'Periksa kondisi fisik saringan udara. Kriteria: R (bersih) / S (kotor).',
                'urutan' => 1,
            ],
            [
                'jenis_inspeksi_id' => $getId('UD'),
                'kode' => 'CL011',
                'nama' => 'Pengecekan Bahan Bakar Minyak (BBM)',
                'metode' => 'Periksa indikator level BBM. Kriteria: R (>= setengah) / S (< dari setengah).',
                'urutan' => 2,
                'wajib_diisi' => false, // Tidak wajib diisi jika hanya untuk informasi level BBM
            ],

            // Wiper (WP)
            [
                'jenis_inspeksi_id' => $getId('WP'),
                'kode' => 'CL012',
                'nama' => 'Pengecekan kondisi wiper',
                'metode' => 'Uji fungsi dan kondisi karet wiper. Kriteria: R (normal) / S (rusak).',
                'urutan' => 1,
            ],
            [
                'jenis_inspeksi_id' => $getId('WP'),
                'kode' => 'CL013',
                'nama' => 'Pengecekan air wiper',
                'metode' => 'Periksa level air pada tangki wiper. Kriteria: R (normal) / S (< dari batas).',
                'urutan' => 2,
            ],

            // Kaki-kaki & Kipas (KF)
            [
                'jenis_inspeksi_id' => $getId('KF'),
                'kode' => 'CL014',
                'nama' => 'Pengecekan spelling roda kemudi',
                'metode' => 'Periksa gerak bebas (spelling) roda kemudi. Kriteria: R (= 5 mm) / S (> 5 mm).',
                'urutan' => 1,
            ],
            [
                'jenis_inspeksi_id' => $getId('KF'),
                'kode' => 'CL015',
                'nama' => 'Pengecekan kekencangan tali kipas',
                'metode' => 'Periksa ketegangan tali kipas (fan belt). Kriteria: R (normal) / S (kendor).',
                'urutan' => 2,
            ],
            [
                'jenis_inspeksi_id' => $getId('KF'),
                'kode' => 'CL016',
                'nama' => 'Pengecekan tekanan angin dan ban cadangan',
                'metode' => 'Ukur tekanan angin pada semua ban, termasuk ban cadangan. Kriteria: R (= 30 psi) / S (< 30 psi).',
                'alat' => 'Tire pressure gauge',
                'urutan' => 3,
            ],

            // Umum & Indikator (UM)
            [
                'jenis_inspeksi_id' => $getId('UM'),
                'kode' => 'CL017',
                'nama' => 'Pengecekan Air Conditioner (AC)',
                'metode' => 'Uji fungsi pendinginan AC. Kriteria: R (baik) / S (rusak).',
                'urutan' => 1,
            ],
            [
                'jenis_inspeksi_id' => $getId('UM'),
                'kode' => 'CL018',
                'nama' => 'Pengecekan indikator dan meter',
                'metode' => 'Periksa fungsi semua indikator pada dashboard (speedometer, odometer, dsb). Kriteria: R (normal) / S (rusak).',
                'urutan' => 2,
            ],
            [
                'jenis_inspeksi_id' => $getId('UM'),
                'kode' => 'CL019',
                'nama' => 'Pembersihan',
                'metode' => 'Pembersihan kabin dan eksterior mobil. Kriteria: R (dilaksanakan) / S (tidak).',
                'urutan' => 3,
                'wajib_diisi' => false,
            ],
            [
                'jenis_inspeksi_id' => $getId('UM'),
                'kode' => 'CL020',
                'nama' => 'Pemanasan Mesin',
                'metode' => 'Lakukan pemanasan mesin sebelum dioperasikan. Kriteria: R (dilaksanakan) / S (tidak).',
                'urutan' => 4,
                'wajib_diisi' => false,
            ],
        ];

        // Masukkan data Checklist Items
        foreach ($checklistItems as $item) {
            // Pastikan tidak ada kategori yang null
            if ($item['jenis_inspeksi_id']) {
                DB::table('checklist_items')->insert($item + [
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }
}
