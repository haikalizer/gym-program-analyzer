<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Inertia\Inertia;

class PaymentController extends Controller
{
    // Menampilkan halaman Premium
    public function index()
    {
        $user = auth()->user();

        return Inertia::render('Premium/Index', [
            'isPremium' => $user->is_premium,
            'payments' => $user->payments()
                ->latest()
                ->get(),
        ]);
    }

    // Membuat transaksi pembayaran
    public function checkout()
    {
        $user = auth()->user();

        // Jika sudah Premium, kembali ke halaman Premium
        if ($user->is_premium) {
            return redirect()->route('premium.index');
        }

        // Cari transaksi pending yang masih aktif
        $payment = $user->payments()
            ->where('status', 'pending')
            ->latest()
            ->first();

        // Jika belum ada transaksi pending, buat transaksi baru
        if (!$payment) {
            $payment = $user->payments()->create([
                'transaction_code' => 'GPA-' . Str::upper(Str::random(10)),
                'amount' => 49000,
                'payment_method' => 'sandbox',
                'status' => 'pending',
            ]);
        }

        return redirect()->route('payments.show', $payment->id);
    }

    // Menampilkan halaman pembayaran
    public function show(Payment $payment)
    {
        abort_unless($payment->user_id === auth()->id(), 403);

        return Inertia::render('Premium/Checkout', [
            'payment' => $payment,
        ]);
    }

    // Simulasi hasil pembayaran
    public function simulate(Request $request, Payment $payment)
    {
        abort_unless($payment->user_id === auth()->id(), 403);

        $validated = $request->validate([
            'outcome' => 'required|in:success,failed,cancelled',
        ]);

        if ($payment->status !== 'pending') {
            return redirect()->route('premium.index');
        }

        DB::transaction(function () use ($payment, $validated) {
            if ($validated['outcome'] === 'success') {
                $payment->update([
                    'status' => 'paid',
                    'paid_at' => now(),
                ]);

                $payment->user()->update([
                    'is_premium' => true,
                ]);
            } else {
                $payment->update([
                    'status' => $validated['outcome'],
                ]);
            }
        });

        return redirect()->route('premium.index');
    }
}
