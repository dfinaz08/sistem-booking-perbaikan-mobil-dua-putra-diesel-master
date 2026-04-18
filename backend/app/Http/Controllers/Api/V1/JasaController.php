<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\Api\V1\JasaResource;
use App\Models\Jasa;
use Illuminate\Http\JsonResponse;

class JasaController extends Controller
{
    public function index(): JsonResponse
    {
        $jasas = Jasa::all();

        return response()->json([
            'success' => true,
            'message' => 'Berhasil mengambil semua data jasa',
            'data' => [
                'jasa' => JasaResource::collection($jasas),
            ],
        ]);
    }

    public function show(Jasa $jasa): JsonResponse
    {
        return response()->json([
            'success' => true,
            'message' => 'Berhasil mengambil detail data jasa',
            'data' => [
                'jasa' => new JasaResource($jasa),
            ],
        ]);
    }
}
