<?php

namespace App\Http\Controllers\Api\V1;

use App\Enums\BookingInspeksiStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\StoreBookingInspeksiRequest;
use App\Http\Resources\Api\V1\BookingInspeksiResource;
use App\Models\BookingInspeksi;
use App\Models\Kendaraan;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class BookingInspeksiController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $bookingInspeksis = $request->user()
            ->pelanggan
            ->bookingInspeksis()
            ->with([
                'kendaraan',
                'hasilInspeksi.hasilChecklists.checklistItem.jenisInspeksi',
                'hasilInspeksi.jadwalPerbaikan.mekanik'
            ])
            ->get();

        return response()->json([
            'success' => true,
            'message' => 'Berhasil mengambil semua data booking inspeksi',
            'data' => [
                'booking_inspeksi' => BookingInspeksiResource::collection($bookingInspeksis),
            ],
        ]);
    }

    public function bookingTerkaitKendaraan(Kendaraan $kendaraan): JsonResponse
    {
        $bookingInspeksis = $kendaraan->bookingInspeksis;

        return response()->json([
            'success' => true,
            'message' => 'Berhasil mengambil semua data booking inspeksi terkait kendaraan',
            'data' => [
                'booking_inspeksi' => BookingInspeksiResource::collection($bookingInspeksis),
            ],
        ]);
    }

    public function ambilWaktuDibooking(Request $request): JsonResponse
    {
        $dataValid = $request->validate([
            'tanggal' => ['sometimes', 'date'],
        ]);

        $tanggalFilter = $dataValid['tanggal'] ?? today()->toDateString();

        $waktuDibooking = BookingInspeksi::query()
            ->whereDate('jadwal_inspeksi', $tanggalFilter)
            ->whereNot('status', BookingInspeksiStatus::Dibatalkan)
            ->pluck('jadwal_inspeksi')
            ->map(fn($jadwalInspeksi) => Carbon::parse($jadwalInspeksi)->hour)
            ->unique()
            ->sort()
            ->values()
            ->toArray();

        return response()->json([
            'success' => true,
            'message' => 'Berhasil mengambil semua data jam dibooking',
            'data' => [
                'waktu_dibooking' => $waktuDibooking,
            ],
        ]);
    }

    public function store(StoreBookingInspeksiRequest $request): JsonResponse
    {
        $dataValid = $request->validated();

        if (
            BookingInspeksi::query()
                ->where('jadwal_inspeksi', $dataValid['jadwal_inspeksi'])
                ->whereNot('status', BookingInspeksiStatus::Dibatalkan)
                ->exists()
        ) {
            throw ValidationException::withMessages(['jadwal_inspeksi' => 'Jam inspeksi telah ada di booking lain']);
        }

        try {
            $bookingInspeksiBaru = DB::transaction(function () use ($dataValid, $request) {
                $bookingInspeksi = $request->user()
                    ->pelanggan
                    ->bookingInspeksis()
                    ->create($dataValid);

                return $bookingInspeksi;
            });

            return response()->json([
                'success' => true,
                'message' => 'Berhasil membuat data booking inspeksi',
                'data' => [
                    'booking_inspeksi' => new BookingInspeksiResource($bookingInspeksiBaru),
                ],
            ], 201);
        } catch (\Throwable $th) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal memproses booking inspeksi',
                'error_detail' => $th->getMessage(),
            ]);
        }
    }

    public function show(BookingInspeksi $bookingInspeksi): JsonResponse
    {
        $bookingInspeksi->load([
            'kendaraan',
            'hasilInspeksi.hasilChecklists.checklistItem.jenisInspeksi',
            'hasilInspeksi.hasilChecklists',
            'hasilInspeksi.jadwalPerbaikan.mekanik',
            'hasilInspeksi.jadwalPerbaikan.perbaikanJasa.jasa',
            'hasilInspeksi.jadwalPerbaikan.perbaikanJasa.perbaikanJasaSpareparts.sparepart',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Berhasil mengambil detail data booking inspeksi',
            'data' => [
                'booking_inspeksi' => new BookingInspeksiResource($bookingInspeksi),
            ],
        ]);
    }
}
