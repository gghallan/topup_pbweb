<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\PaymentMethod;
use App\Models\Transaction;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PaymentController extends Controller
{
    /**
     * GET /api/payment-methods
     * Daftar metode pembayaran yang aktif (publik, tanpa login).
     */
    public function methods(): JsonResponse
    {
        return response()->json([
            'data' => PaymentMethod::where('is_active', true)->get(['id', 'name', 'code']),
        ]);
    }

    /**
     * POST /api/transactions/{id}/pay
     * Bayar transaksi: buat payment (paid) dan ubah transaksi pending -> paid.
     */
    public function pay(Request $request, int $id): JsonResponse
    {
        $data = $request->validate([
            'payment_method_id' => ['required', 'integer', 'exists:payment_methods,id'],
        ]);

        $method = PaymentMethod::findOrFail($data['payment_method_id']);
        if (! $method->is_active) {
            return response()->json(['message' => 'Metode pembayaran tidak aktif'], 422);
        }

        return DB::transaction(function () use ($request, $id, $method) {
            // lockForUpdate biar nggak bisa dibayar dua kali kalau request masuk bersamaan
            $transaction = Transaction::lockForUpdate()->findOrFail($id);

            if ($transaction->user_id !== $request->user()->id) {
                return response()->json(['message' => 'Transaksi tidak ditemukan'], 404);
            }

            if ($transaction->status !== Transaction::STATUS_PENDING) {
                return response()->json([
                    'message' => "Transaksi sudah tidak bisa dibayar (status: {$transaction->status})",
                ], 422);
            }

            $payment = Payment::create([
                'transaction_id'    => $transaction->id,
                'payment_method_id' => $method->id,
                'amount'            => $transaction->total,   // dari transaksi, bukan dari request
                'status'            => Payment::STATUS_PAID,
                'paid_at'           => now(),
            ]);

            $transaction->update(['status' => Transaction::STATUS_PAID]);

            return response()->json([
                'message' => 'Pembayaran berhasil',
                'data'    => [
                    'transaction' => $transaction->fresh(['product']),
                    'payment'     => $payment->load('paymentMethod'),
                ],
            ]);
        });
    }
}
