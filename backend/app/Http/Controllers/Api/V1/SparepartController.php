<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\Api\V1\SparepartResource;
use App\Models\Sparepart;
use Illuminate\Http\JsonResponse;

class SparepartController extends Controller
{
    public function index(): JsonResponse
    {
        $spareparts = Sparepart::all();

        return response()->json([
            'success' => true,
            'message' => 'Berhasil mengambil semua data sparepart',
            'data' => [
                'sparepart' => SparepartResource::collection($spareparts),
            ],
        ]);
    }

    public function show(Sparepart $sparepart): JsonResponse
    {
        return response()->json([
            'success' => true,
            'message' => 'Berhasil mengambil detail data sparepart',
            'data' => [
                'sparepart' => new SparepartResource($sparepart),
            ],
        ]);
    }
}
