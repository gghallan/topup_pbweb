<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Transaction;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class TransactionController extends Controller
{
    /**
     * POST /api/transactions
     * Buat transaksi baru. Total SELALU diambil dari harga product di database.
     */
    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'product_id'   => ['required', 'integer', 'exists:products,id'],
            'game_user_id' => ['required', 'string', 'max:100'],
            'server'       => ['nullable', 'string', 'max:50'],
            // sengaja TIDAK ada 'total' — kalau user kirim total, diabaikan
        ]);

        $product = Product::findOrFail($data['product_id']);

        $transaction = Transaction::create([
            'user_id'      => $request->user()->id,
            'product_id'   => $product->id,
            'game_user_id' => $data['game_user_id'],
            'server'       => $data['server'] ?? null,
            'total'        => $product->price,          // dari DB, bukan dari request
            'status'       => Transaction::STATUS_PENDING,
            'code'         => $this->generateCode(),
        ]);

        return response()->json([
            'message' => 'Transaksi berhasil dibuat',
            'data'    => $transaction->load('product'),
        ], 201);
    }

    /**
     * GET /api/transactions/me
     * Daftar transaksi milik user yang login.
     */
    public function mine(Request $request): JsonResponse
    {
        $transactions = Transaction::with(['product', 'payments.paymentMethod'])
            ->where('user_id', $request->user()->id)
            ->latest()
            ->get();

        return response()->json(['data' => $transactions]);
    }

    /**
     * GET /api/transactions/{id}
     * Detail transaksi. User biasa cuma boleh lihat miliknya sendiri, admin boleh semua.
     */
    public function show(Request $request, int $id): JsonResponse
    {
        $transaction = Transaction::with(['product', 'payments.paymentMethod'])->findOrFail($id);

        $user = $request->user();
        if ($transaction->user_id !== $user->id && $user->role !== 'admin') {
            return response()->json(['message' => 'Transaksi tidak ditemukan'], 404);
        }

        return response()->json(['data' => $transaction]);
    }

    /**
     * POST /api/admin/transactions/{id}/verify
     * Admin menandai transaksi yang sudah dibayar jadi completed.
     */
    public function verify(Request $request, int $id): JsonResponse
    {
        if ($request->user()->role !== 'admin') {
            return response()->json(['message' => 'Hanya admin yang boleh verifikasi'], 403);
        }

        $transaction = Transaction::findOrFail($id);

        if ($transaction->status !== Transaction::STATUS_PAID) {
            return response()->json([
                'message' => "Transaksi harus berstatus 'paid' untuk diverifikasi (sekarang: {$transaction->status})",
            ], 422);
        }

        $transaction->update(['status' => Transaction::STATUS_COMPLETED]);

        return response()->json([
            'message' => 'Transaksi selesai',
            'data'    => $transaction->load(['product', 'payments.paymentMethod']),
        ]);
    }

    private function generateCode(): string
    {
        do {
            $code = 'TRX-' . now()->format('Ymd') . '-' . strtoupper(Str::random(6));
        } while (Transaction::where('code', $code)->exists());

        return $code;
    }
}
