<?php

namespace App\Http\Controllers;

use App\Models\Pembayaran;
use App\Models\Pesanan;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Midtrans\Config;
use Midtrans\Snap;
use Midtrans\Transaction;

class PaymentController extends Controller
{
    private function configureMidtrans(): void
    {
        Config::$serverKey    = config('services.midtrans.server_key');
        Config::$isProduction = config('services.midtrans.is_production');
        Config::$isSanitized  = config('services.midtrans.is_sanitized');
        Config::$is3ds        = config('services.midtrans.is_3ds');
    }

    public function pay(Pesanan $pesanan): JsonResponse
    {
        abort_if($pesanan->user_id !== Auth::guard('web')->id(), 403);

        if ($pesanan->status_pesanan !== 'menunggu_pembayaran') {
            return response()->json([
                'message' => 'Pesanan ini tidak lagi menunggu pembayaran.',
            ], 422);
        }

        $pembayaran = Pembayaran::firstOrCreate(
            ['pesanan_id' => $pesanan->id],
            ['status_pembayaran' => 'pending']
        );

        if ($pembayaran->snap_token) {
            return response()->json([
                'snap_token' => $pembayaran->snap_token,
            ]);
        }

        $this->configureMidtrans();

        $params = [
            'transaction_details' => [
                'order_id'     => $pesanan->kode_pesanan,
                'gross_amount' => (int) $pesanan->total_harga,
            ],
            'customer_details' => [
                'first_name' => $pesanan->nama_penerima,
                'email'      => Auth::guard('web')->user()->email,
                'phone'      => $pesanan->no_hp_penerima,
            ],
            'callbacks' => [
                'finish' => route('pesanan.show', $pesanan->id),
            ],
        ];

        $snapToken = Snap::getSnapToken($params);

        $pembayaran->update(['snap_token' => $snapToken]);

        return response()->json([
            'snap_token' => $snapToken,
        ]);
    }

    public function checkStatus(Pesanan $pesanan): void
    {
        if ($pesanan->status_pesanan !== 'menunggu_pembayaran') {
            return;
        }

        $this->configureMidtrans();

        try {
            $status = Transaction::status($pesanan->kode_pesanan);
            $transactionStatus = $status->transaction_status ?? null;
            $fraudStatus = $status->fraud_status ?? null;

            $statusPembayaran = $this->mapStatus($transactionStatus, $fraudStatus);
            $this->syncStatus($pesanan, $statusPembayaran);
        } catch (\Throwable $e) {
            Log::warning('Gagal cek status Midtrans', [
                'kode_pesanan' => $pesanan->kode_pesanan,
                'error'        => $e->getMessage(),
            ]);
        }
    }

    public function callback(Request $request): JsonResponse
    {
        $serverKey = config('services.midtrans.server_key');

        $expectedSignature = hash(
            'sha512',
            $request->input('order_id') .
                $request->input('status_code') .
                $request->input('gross_amount') .
                $serverKey
        );

        if (! hash_equals($expectedSignature, (string) $request->input('signature_key'))) {
            return response()->json(['message' => 'Invalid signature'], 403);
        }

        $pesanan = Pesanan::where('kode_pesanan', $request->input('order_id'))->first();
        if (! $pesanan) {
            return response()->json(['message' => 'Pesanan tidak ditemukan'], 404);
        }

        $statusPembayaran = $this->mapStatus(
            $request->input('transaction_status'),
            $request->input('fraud_status')
        );

        $this->syncStatus($pesanan, $statusPembayaran);

        return response()->json(['message' => 'OK']);
    }

    private function mapStatus(?string $transactionStatus, ?string $fraudStatus = null): string
    {
        return match ($transactionStatus) {
            'capture'    => $fraudStatus === 'challenge' ? 'pending' : 'settlement',
            'settlement' => 'settlement',
            'pending'    => 'pending',
            'deny'       => 'deny',
            'expire'     => 'expire',
            'cancel'     => 'cancel',
            default      => 'pending',
        };
    }

    private function syncStatus(Pesanan $pesanan, string $statusPembayaran): void
    {
        if ($pesanan->status_pesanan !== 'menunggu_pembayaran') {
            return;
        }

        Pembayaran::updateOrCreate(
            ['pesanan_id' => $pesanan->id],
            ['status_pembayaran' => $statusPembayaran]
        );

        if ($statusPembayaran === 'settlement') {
            $pesanan->update(['status_pesanan' => 'diproses']);
        } elseif (in_array($statusPembayaran, ['expire', 'cancel', 'deny'], true)) {
            $pesanan->update(['status_pesanan' => 'dibatalkan']);
        }
    }
}