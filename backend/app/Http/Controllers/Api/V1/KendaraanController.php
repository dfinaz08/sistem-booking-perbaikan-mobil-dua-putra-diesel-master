<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\StoreKendaraanRequest;
use App\Http\Resources\Api\V1\KendaraanResource;
use App\Models\Kendaraan;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class KendaraanController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $kendaraans = $request->user()
            ->pelanggan
            ->kendaraans;

        return response()->json([
            'success' => true,
            'message' => 'Berhasil mengambil semua data kendaraan',
            'data' => [
                'kendaraan' => KendaraanResource::collection($kendaraans),
            ],
        ]);
    }

    public function store(StoreKendaraanRequest $request): JsonResponse
    {
        $dataValid = $request->validated();

        if ($request->hasFile('foto_url')) {
            $dataValid['foto_url'] = $request->file('foto_url')
                ->store('foto-kendaraan', 'public');
        }

        $kendaraan = $request->user()
            ->pelanggan
            ->kendaraans()
            ->create($dataValid);

        return response()->json([
            'success' => true,
            'message' => 'Berhasil membuat data kendaraan',
            'data' => [
                'kendaraan' => new KendaraanResource($kendaraan),
            ],
        ]);
    }

    public function show(Kendaraan $kendaraan): JsonResponse
    {
        return response()->json([
            'success' => true,
            'message' => 'Berhasil mengambil detail data kendaraan',
            'data' => [
                'kendaraan' => new KendaraanResource($kendaraan),
            ],
        ]);
    }
}
