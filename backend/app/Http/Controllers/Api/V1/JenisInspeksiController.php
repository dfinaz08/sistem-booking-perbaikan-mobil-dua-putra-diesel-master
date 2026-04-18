<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\Api\V1\JenisInspeksiResource;
use App\Models\JenisInspeksi;
use Illuminate\Http\JsonResponse;

class JenisInspeksiController extends Controller
{
    public function index(): JsonResponse
    {
        $jenisInspeksis = JenisInspeksi::with('checklistItems')->get();

        return response()->json([
            'success' => true,
            'message' => 'Berhasil mengambil semua data jenis inspeksi',
            'data' => [
                'jenis_inspeksi' => JenisInspeksiResource::collection($jenisInspeksis),
            ],
        ]);
    }

    public function show(JenisInspeksi $jenisInspeksi): JsonResponse
    {
        return response()->json([
            'success' => true,
            'message' => 'Berhasil mengambil detail data jenis inspeksi',
            'data' => [
                'jenis_inspeksi' => new JenisInspeksiResource($jenisInspeksi->load('checklistItems')),
            ],
        ]);
    }
}
