<?php

namespace App\Http\Controllers\Api\V1;

use App\Enums\JadwalPerbaikanStatus;
use App\Http\Controllers\Controller;
use App\Models\JadwalPerbaikan;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class JadwalPerbaikanController extends Controller
{
    public function melanjutkan(JadwalPerbaikan $jadwalPerbaikan): JsonResponse
    {
        $jadwalPerbaikan->update(['status' => JadwalPerbaikanStatus::MelanjutkanPerbaikan]);

        return response()->json([
            'success' => true,
            'message' => 'Berhasil melanjutkan jadwal perbaikan',
            'data' => [
                'jadwal_perbaikan' => $jadwalPerbaikan,
            ],
        ]);
    }

    public function tidakMelanjutkan(JadwalPerbaikan $jadwalPerbaikan): JsonResponse
    {
        $jadwalPerbaikan->update(['status' => JadwalPerbaikanStatus::TidakMelanjutkanPerbaikan]);

        return response()->json([
            'success' => true,
            'message' => 'Berhasil tidak melanjutkan jadwal perbaikan',
            'data' => [
                'jadwal_perbaikan' => $jadwalPerbaikan,
            ],
        ]);
    }

    public function selesaiPembayaran(JadwalPerbaikan $jadwalPerbaikan): JsonResponse
    {
        if ($jadwalPerbaikan->status !== JadwalPerbaikanStatus::MenungguPembayaran) {
            return response()->json([
                'success' => false,
                'message' => "Aksi tidak diizinkan. Status harus 'Menunggu Pembayaran'.",
            ], 403);
        }


        $jadwalPerbaikan->update(['status' => JadwalPerbaikanStatus::Selesai]);

        return response()->json([
            'success' => true,
            'message' => 'Pembayaran berhasil dikonfirmasi. Status jadwal perbaikan telah diselesaikan.',
            'data' => [
                'jadwal_perbaikan' => $jadwalPerbaikan,
            ],
        ]);
    }
}
