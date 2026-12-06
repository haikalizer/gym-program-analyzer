<script setup lang="ts">
import { Head, Link, useForm } from '@inertiajs/vue3';

interface Payment {
    id: number;
    transaction_code: string;
    amount: number;
    status: string;
    created_at: string;
}

const props = defineProps<{
    payment: Payment;
}>();

const form = useForm({
    outcome: 'success',
});

function simulatePayment(outcome: 'success' | 'failed' | 'cancelled') {
    form.outcome = outcome;

    form.post(`/payments/${props.payment.id}/simulate`);
}
</script>

<template>
    <Head title="Payment Checkout" />

    <div
        class="flex min-h-screen items-center justify-center bg-[#0b0d0c] px-4 py-10 text-white"
    >
        <div
            class="w-full max-w-xl rounded-3xl border border-white/10 bg-[#111611] p-6 sm:p-10"
        >
            <Link
                href="/premium"
                class="text-sm text-lime-400 hover:text-lime-300"
            >
                ← Kembali ke Premium
            </Link>

            <div class="mt-8 text-center">
                <p
                    class="text-xs font-bold tracking-[0.3em] text-lime-400 uppercase"
                >
                    Payment Sandbox
                </p>

                <h1 class="mt-3 text-3xl font-black">Checkout Premium</h1>

                <p class="mt-2 text-sm text-gray-400">
                    Ini merupakan simulasi pembayaran untuk pengujian aplikasi.
                    Tidak ada uang sungguhan yang ditransfer.
                </p>
            </div>

            <div class="mt-8 rounded-2xl bg-[#0b0d0c] p-5">
                <p class="text-sm text-gray-400">Kode Transaksi</p>
                <p class="mt-1 font-bold">
                    {{ payment.transaction_code }}
                </p>

                <div class="my-5 border-t border-white/10"></div>

                <p class="text-sm text-gray-400">Total Pembayaran</p>
                <p class="mt-2 text-3xl font-black text-lime-300">
                    Rp{{ Number(payment.amount).toLocaleString('id-ID') }}
                </p>

                <p class="mt-3 text-xs text-gray-500">
                    Status: {{ payment.status }}
                </p>
            </div>

            <div class="mt-8 space-y-3">
                <p class="text-sm font-semibold">
                    Pilih hasil simulasi pembayaran:
                </p>

                <button
                    @click="simulatePayment('success')"
                    :disabled="form.processing || payment.status !== 'pending'"
                    class="w-full rounded-xl bg-lime-300 px-5 py-4 font-bold text-black transition hover:bg-lime-200 disabled:opacity-50"
                >
                    {{
                        form.processing
                            ? 'Memproses...'
                            : 'Simulasikan Pembayaran Berhasil'
                    }}
                </button>

                <button
                    @click="simulatePayment('failed')"
                    :disabled="form.processing || payment.status !== 'pending'"
                    class="w-full rounded-xl border border-red-400/40 px-5 py-4 font-bold text-red-400 transition hover:bg-red-400/10 disabled:opacity-50"
                >
                    Simulasikan Pembayaran Gagal
                </button>

                <button
                    @click="simulatePayment('cancelled')"
                    :disabled="form.processing || payment.status !== 'pending'"
                    class="w-full rounded-xl border border-white/10 px-5 py-4 font-bold text-gray-300 transition hover:bg-white/5 disabled:opacity-50"
                >
                    Batalkan Pembayaran
                </button>
            </div>

            <p class="mt-6 text-center text-xs text-gray-500">
                Mode Sandbox · Gym Program Analyzer
            </p>
        </div>
    </div>
</template>
