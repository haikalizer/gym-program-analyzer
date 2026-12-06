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
    isPremium: boolean;
    payments: Payment[];
}>();

const form = useForm({});

function checkout() {
    form.post('/premium/checkout');
}
</script>

<template>
    <Head title="Premium Membership" />

    <div class="min-h-screen bg-[#0b0d0c] px-4 py-10 text-white sm:px-8">
        <div class="mx-auto max-w-5xl">
            <Link
                href="/workout-programs"
                class="text-sm text-lime-400 hover:text-lime-300"
            >
                ← Kembali ke My Programs
            </Link>

            <div class="mt-8 text-center">
                <p
                    class="text-xs font-bold tracking-[0.3em] text-lime-400 uppercase"
                >
                    Gym Program Analyzer
                </p>

                <h1 class="mt-3 text-4xl font-black">Premium Membership</h1>

                <p class="mt-3 text-gray-400">
                    Tingkatkan pengalaman analisis program latihanmu.
                </p>
            </div>

            <div
                class="mx-auto mt-10 max-w-2xl rounded-3xl border border-lime-300/30 bg-[#111611] p-6 sm:p-10"
            >
                <div class="text-center">
                    <span
                        class="rounded-full bg-lime-300/10 px-4 py-2 text-xs font-bold text-lime-300"
                    >
                        {{
                            props.isPremium
                                ? 'PREMIUM MEMBER'
                                : 'FREE MEMBERSHIP'
                        }}
                    </span>

                    <h2 class="mt-6 text-2xl font-black">
                        {{
                            props.isPremium
                                ? 'Kamu sudah Premium!'
                                : 'Unlock Premium Features'
                        }}
                    </h2>

                    <p class="mt-3 text-gray-400">
                        Akses fitur eksklusif untuk membantu menganalisis dan
                        mengembangkan program latihan.
                    </p>
                </div>

                <div class="my-8 text-center">
                    <p class="text-sm text-gray-400">Harga Membership</p>
                    <p class="mt-2 text-5xl font-black text-lime-300">
                        Rp49.000
                    </p>
                    <p class="mt-2 text-xs text-gray-500">
                        Simulasi pembayaran satu kali
                    </p>
                </div>

                <div class="space-y-4">
                    <div class="flex gap-3">
                        <span class="text-lime-300">✓</span>
                        <div>
                            <p class="font-semibold">
                                Unlimited AI Recommendation
                            </p>
                            <p class="text-sm text-gray-400">
                                Akses rekomendasi AI tanpa batas penggunaan
                                aplikasi.
                            </p>
                        </div>
                    </div>

                    <div class="flex gap-3">
                        <span class="text-lime-300">✓</span>
                        <div>
                            <p class="font-semibold">
                                AI Recommendation History
                            </p>
                            <p class="text-sm text-gray-400">
                                Fitur riwayat rekomendasi AI akan tersedia
                                sebagai fitur Premium.
                            </p>
                        </div>
                    </div>

                    <div class="flex gap-3">
                        <span class="text-lime-300">✓</span>
                        <div>
                            <p class="font-semibold">
                                Advanced Muscle Analysis
                            </p>
                            <p class="text-sm text-gray-400">
                                Analisis lanjutan distribusi volume latihan.
                            </p>
                        </div>
                    </div>
                </div>

                <button
                    v-if="!props.isPremium"
                    @click="checkout"
                    :disabled="form.processing"
                    class="mt-10 w-full rounded-full bg-lime-300 px-6 py-4 font-bold text-black transition hover:bg-lime-200 disabled:opacity-50"
                >
                    {{
                        form.processing ? 'Memproses...' : 'Upgrade ke Premium'
                    }}
                </button>

                <div
                    v-else
                    class="mt-10 rounded-xl bg-lime-300/10 p-4 text-center font-semibold text-lime-300"
                >
                    Membership Premium aktif.
                </div>
            </div>

            <section class="mx-auto mt-12 max-w-2xl">
                <h2 class="text-xl font-bold">Riwayat Pembayaran</h2>

                <div
                    v-if="props.payments.length === 0"
                    class="mt-4 rounded-xl border border-white/10 p-5 text-center text-sm text-gray-400"
                >
                    Belum ada transaksi pembayaran.
                </div>

                <div
                    v-for="payment in props.payments"
                    :key="payment.id"
                    class="mt-4 flex flex-col justify-between gap-3 rounded-xl border border-white/10 bg-[#111611] p-5 sm:flex-row sm:items-center"
                >
                    <div>
                        <p class="font-semibold">
                            {{ payment.transaction_code }}
                        </p>
                        <p class="mt-1 text-sm text-gray-400">
                            Rp{{
                                Number(payment.amount).toLocaleString('id-ID')
                            }}
                        </p>
                    </div>

                    <span
                        class="text-sm font-bold uppercase"
                        :class="
                            payment.status === 'paid'
                                ? 'text-lime-300'
                                : 'text-yellow-400'
                        "
                    >
                        {{ payment.status }}
                    </span>
                </div>
            </section>
        </div>
    </div>
</template>
