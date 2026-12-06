<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';

interface Recommendation {
    id: number;
    workout_program_id: number;
    recommendation: string;
    created_at: string;
    workout_program: {
        id: number;
        name: string;
    } | null;
}

defineProps<{
    recommendations: Recommendation[];
}>();
</script>

<template>
    <Head title="AI Recommendation History" />

    <div class="min-h-full space-y-6 p-4 sm:p-6 lg:p-8">
        <header>
            <p
                class="text-xs font-bold tracking-[0.2em] text-lime-400 uppercase"
            >
                Premium Feature
            </p>

            <h1 class="mt-3 text-3xl font-black text-white">
                AI Recommendation History
            </h1>

            <p class="mt-2 text-sm text-gray-400">
                Lihat kembali seluruh rekomendasi AI yang pernah dibuat.
            </p>
        </header>

        <div class="rounded-2xl border border-white/10 bg-[#111611] p-5">
            <p class="text-sm text-gray-400">Total Rekomendasi AI</p>

            <p class="mt-2 text-4xl font-black text-lime-300">
                {{ recommendations.length }}
            </p>
        </div>

        <section v-if="recommendations.length > 0" class="space-y-4">
            <article
                v-for="item in recommendations"
                :key="item.id"
                class="rounded-2xl border border-white/10 bg-[#111611] p-6"
            >
                <div class="flex flex-col justify-between gap-3 sm:flex-row">
                    <div>
                        <h2 class="text-lg font-bold text-white">
                            {{
                                item.workout_program?.name ||
                                'Program telah dihapus'
                            }}
                        </h2>

                        <p class="mt-2 text-xs text-gray-500">
                            {{
                                new Date(item.created_at).toLocaleString(
                                    'id-ID',
                                )
                            }}
                        </p>
                    </div>

                    <span
                        class="h-fit rounded-full bg-lime-300/10 px-3 py-1 text-xs font-bold text-lime-300"
                    >
                        AI Analysis
                    </span>
                </div>

                <div class="mt-5 border-t border-white/10 pt-5">
                    <h3 class="mb-3 font-bold text-lime-300">
                        Hasil Rekomendasi
                    </h3>

                    <div
                        class="text-sm leading-7 whitespace-pre-wrap text-gray-300"
                    >
                        {{ item.recommendation }}
                    </div>
                </div>
            </article>
        </section>

        <section
            v-else
            class="rounded-2xl border border-dashed border-white/15 bg-[#111611] px-6 py-14 text-center"
        >
            <h2 class="text-lg font-bold text-white">Belum Ada Riwayat AI</h2>

            <p class="mt-2 text-sm text-gray-400">
                Generate rekomendasi AI dari program latihanmu untuk melihat
                riwayat di sini.
            </p>

            <Link
                href="/workout-programs"
                class="mt-6 inline-flex rounded-full bg-lime-300 px-6 py-3 text-sm font-bold text-black transition hover:bg-lime-200"
            >
                Lihat Program Latihan
            </Link>
        </section>
    </div>
</template>
