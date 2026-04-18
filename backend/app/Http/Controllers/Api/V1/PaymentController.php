<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\JadwalPerbaikan;
use Illuminate\Http\Request;
use Midtrans\Config;
use Midtrans\Snap;

class PaymentController extends Controller
{
    public function __construct()
    {
        // GANTI DENGAN KUNCI SERVER ANDA
        Config::$serverKey = env('MIDTRANS_SERVER_KEY', 'SB-Mid-server-xxxxxxxxxxxxxx');
        Config::$isProduction = env('MIDTRANS_IS_PRODUCTION', false);
        Config::$isSanitized = true;
        Config::$is3ds = true;
    }

    public function createTransaction(Request $request)
    {
        // 1. Validasi Input dari Flutter
        $request->validate([
            'amount' => 'required|integer', // Total amount dari Flutter
            'user_name' => 'required|string',
            'user_email' => 'required|email',
            'jadwal_id' => 'required|integer',
            'type' => 'required|string|in:inspection_cancellation,repair_payment',
        ]);

        $jadwalId = $request->jadwal_id;
        $type = $request->type;
        $grossAmount = $request->amount; // Kita percayai hitungan dari Flutter

        $orderIdPrefix = ($type === 'repair_payment') ? 'TRANS-REPAIR-' : 'TRANS-INSP-';
        $orderId = $orderIdPrefix . $jadwalId . '-' . time();

        // PENTING: Jika Anda ingin memvalidasi dan menghitung ulang total di server:
        /*
        if ($type === 'repair_payment') {
            $jadwal = JadwalPerbaikan::with('hasilInspeksi')->findOrFail($jadwalId);
            // Anda harus memastikan `estimasi_biaya` mencakup biaya jasa dan sparepart total.
            $totalPerbaikan = $jadwal->hasilInspeksi->estimasi_biaya + 200000;
            if ($grossAmount !== $totalPerbaikan) {
                 // throw error jika total yang dikirim Flutter tidak cocok
            }
        }
        */

        $transactionDetails = [
            'order_id' => $orderId,
            'gross_amount' => $grossAmount,
        ];

        $customerDetails = [
            'first_name' => $request->user_name,
            'email' => $request->user_email,
            // Asumsi user sudah login, atau ambil nomor telepon dari data lain
            'phone' => auth()->check() ? auth()->user()->telepon : '080000000000',
        ];

        // PASTIKAN DOMAIN INI SAMA DENGAN YANG DISET DI FLUTTER
        $callbackDomain = 'https://your-app-callback.com';

        $params = [
            'transaction_details' => $transactionDetails,
            'customer_details' => $customerDetails,
            'metadata' => [
                'jadwal_perbaikan_id' => $jadwalId,
                'transaction_type' => $type,
            ],

            // Callback URL untuk intercept di Flutter WebView
            'callbacks' => [
                'finish' => $callbackDomain . '/payment/success?jadwal_id=' . $jadwalId,
                'unfinish' => $callbackDomain . '/payment/pending?jadwal_id=' . $jadwalId,
                'error' => $callbackDomain . '/payment/error?jadwal_id=' . $jadwalId,
            ],
        ];

        try {
            $snapToken = Snap::getSnapToken($params);

            $paymentUrl = (Config::$isProduction ? 'https://app.midtrans.com' : 'https://app.sandbox.midtrans.com') . '/snap/v3/redirection/' . $snapToken;

            return response()->json([
                'success' => true,
                'message' => 'Inisiasi pembayaran sukses',
                'payment_url' => $paymentUrl,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal membuat transaksi Midtrans: ' . $e->getMessage(),
            ], 500);
        }
    }
}
