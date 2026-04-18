<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\Api\V1\MekanikResource;
use App\Models\Mekanik;
use Illuminate\Http\JsonResponse;

class MekanikController extends Controller
{
    public function index(): JsonResponse
    {
        $mekaniks = Mekanik::all();

        return response()->json([
            'success' => true,
            'message' => 'Berhasil mengambil semua data mekanik',
            'data' => [
                'mekanik' => MekanikResource::collection($mekaniks),
            ],
        ]);
    }

    public function show(Mekanik $mekanik): JsonResponse
    {
        return response()->json([
            'success' => true,
            'message' => 'Berhasil mengambil detail data mekanik',
            'data' => [
                'mekanik' => new MekanikResource($mekanik),
            ],
        ]);
    }
}
