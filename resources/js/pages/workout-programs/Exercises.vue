<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';
import { computed } from 'vue';

interface Exercise {
    id: number;
    workout_day: string | null;
    session_name: string | null;
    name: string;
    muscle_group: string;
    sets: number;
    reps: number;
    weight: string | number;
}

interface WorkoutProgram {
    id: number;
    name: string;
    description: string | null;
    exercises: Exercise[];
}

const props = defineProps<{
    program: WorkoutProgram;
}>();

const dayOrder = [
    'Monday',
    'Tuesday',
    'Wednesday',
    'Thursday',
    'Friday',
    'Saturday',
    'Sunday',
];

const groupedExercises = computed(() => {
    const dayGroups: Record<string, Record<string, Exercise[]>> = {};

    props.program.exercises.forEach((exercise) => {
        const day = exercise.workout_day?.trim() || 'Hari Belum Ditentukan';
        const session =
            exercise.session_name?.trim() || 'Sesi Belum Ditentukan';

        if (!dayGroups[day]) {
            dayGroups[day] = {};
        }

        if (!dayGroups[day][session]) {
            dayGroups[day][session] = [];
        }

        dayGroups[day][session].push(exercise);
    });

    return Object.entries(dayGroups)
        .sort(([dayA], [dayB]) => {
            const indexA = dayOrder.indexOf(dayA);
            const indexB = dayOrder.indexOf(dayB);

            if (indexA === -1) return 1;
            if (indexB === -1) return -1;

            return indexA - indexB;
        })
        .map(([day, sessions]) => ({
            day,
            sessions: Object.entries(sessions).map(
                ([sessionName, exercises]) => ({
                    sessionName,
                    exercises,
                    totalSets: exercises.reduce(
                        (total, exercise) => total + Number(exercise.sets),
                        0,
                    ),
                }),
            ),
            totalExercises: Object.values(sessions).reduce(
                (total, exercises) => total + exercises.length,
                0,
            ),
            totalSets: Object.values(sessions).reduce(
                (total, exercises) =>
                    total +
                    exercises.reduce(
                        (sum, exercise) => sum + Number(exercise.sets),
                        0,
                    ),
                0,
            ),
        }));
});

const totalSets = computed(() =>
    props.program.exercises.reduce(
        (total, exercise) => total + Number(exercise.sets),
        0,
    ),
);

const totalMuscleGroups = computed(
    () =>
        new Set(
            props.program.exercises.map((exercise) => exercise.muscle_group),
        ).size,
);

function deleteExercise(programId: number, exerciseId: number) {
    if (!confirm('Yakin ingin menghapus latihan ini?')) {
        return;
    }

    router.delete(`/workout-programs/${programId}/exercises/${exerciseId}`);
}
</script>

<template>
    <Head :title="program.name" />

    <div class="min-h-full space-y-6 p-4 sm:p-6 lg:p-8">
        <header
            class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center"
        >
            <div>
                <Link
                    href="/workout-programs"
                    class="text-sm text-lime-400 hover:text-lime-300"
                >
                    ← Kembali ke My Programs
                </Link>

                <p
                    class="mt-5 text-xs font-bold tracking-[0.2em] text-lime-400 uppercase"
                >
                    Training Workspace
                </p>

                <h1 class="mt-3 text-3xl font-black text-white">
                    {{ program.name }}
                </h1>

                <p class="mt-2 text-sm text-gray-400">
                    {{ program.description || 'Tidak ada deskripsi program.' }}
                </p>
            </div>

            <Link
                :href="`/workout-programs/${program.id}/exercises/create`"
                class="inline-flex items-center justify-center gap-2 self-start rounded-full bg-lime-300 px-5 py-3 text-sm font-bold text-black transition hover:bg-lime-200"
            >
                <span class="text-lg">+</span>
                Tambah Latihan
            </Link>
        </header>

        <!-- Summary -->
        <section class="grid gap-4 sm:grid-cols-3">
            <div class="rounded-2xl border border-white/10 bg-[#111611] p-5">
                <p class="text-sm text-gray-400">Total Latihan</p>
                <p class="mt-2 text-3xl font-black text-lime-300">
                    {{ program.exercises.length }}
                </p>
            </div>

            <div class="rounded-2xl border border-white/10 bg-[#111611] p-5">
                <p class="text-sm text-gray-400">Total Set</p>
                <p class="mt-2 text-3xl font-black text-lime-300">
                    {{ totalSets }}
                </p>
            </div>

            <div class="rounded-2xl border border-white/10 bg-[#111611] p-5">
                <p class="text-sm text-gray-400">Kelompok Otot</p>
                <p class="mt-2 text-3xl font-black text-lime-300">
                    {{ totalMuscleGroups }}
                </p>
            </div>
        </section>

        <!-- Grouped Exercises -->
        <section v-if="program.exercises.length > 0" class="space-y-6">
            <h2 class="text-lg font-bold text-white">
                Jadwal dan Daftar Latihan
            </h2>

            <!-- Workout Day -->
            <div
                v-for="dayGroup in groupedExercises"
                :key="dayGroup.day"
                class="space-y-4"
            >
                <div
                    class="flex flex-col justify-between gap-3 rounded-xl border border-lime-300/20 bg-lime-300/5 p-4 sm:flex-row sm:items-center"
                >
                    <div>
                        <p
                            class="text-xs font-bold tracking-wider text-lime-400 uppercase"
                        >
                            Workout Day
                        </p>

                        <h3 class="mt-1 text-lg font-bold text-white">
                            {{ dayGroup.day }}
                        </h3>
                    </div>

                    <div class="flex flex-wrap items-center gap-3">
                        <div class="flex gap-4 text-sm text-gray-400">
                            <span>{{ dayGroup.totalExercises }} latihan</span>
                            <span>{{ dayGroup.totalSets }} total set</span>
                        </div>

                        <Link
                            :href="`/workout-programs/${program.id}/exercises/create?day=${encodeURIComponent(dayGroup.day)}`"
                            class="inline-flex items-center justify-center gap-1 rounded-full bg-lime-300 px-4 py-2 text-xs font-bold text-black transition hover:bg-lime-200"
                        >
                            <span class="text-base">+</span>
                            Tambah Latihan
                        </Link>
                    </div>
                </div>

                <!-- Session -->
                <div
                    v-for="session in dayGroup.sessions"
                    :key="session.sessionName"
                    class="ml-2 space-y-3 border-l-2 border-white/10 pl-4 sm:ml-4 sm:pl-6"
                >
                    <div
                        class="flex flex-col justify-between gap-2 sm:flex-row sm:items-center"
                    >
                        <div>
                            <p
                                class="text-xs font-semibold tracking-wider text-gray-500 uppercase"
                            >
                                Training Session
                            </p>

                            <h4 class="mt-1 text-base font-bold text-lime-300">
                                {{ session.sessionName }}
                            </h4>
                        </div>

                        <p class="text-xs text-gray-400">
                            {{ session.exercises.length }} latihan ·
                            {{ session.totalSets }} total set
                        </p>
                    </div>

                    <!-- Exercise Cards -->
                    <article
                        v-for="(exercise, index) in session.exercises"
                        :key="exercise.id"
                        class="rounded-2xl border border-white/10 bg-[#111611] p-5 sm:p-6"
                    >
                        <div
                            class="flex flex-col justify-between gap-4 lg:flex-row lg:items-center"
                        >
                            <div>
                                <p class="text-xs font-semibold text-lime-400">
                                    LATIHAN {{ index + 1 }}
                                </p>

                                <h5 class="mt-2 text-xl font-bold text-white">
                                    {{ exercise.name }}
                                </h5>

                                <span
                                    class="mt-3 inline-flex rounded-full bg-lime-300/10 px-3 py-1 text-xs font-semibold text-lime-300"
                                >
                                    {{ exercise.muscle_group }}
                                </span>
                            </div>

                            <div
                                class="grid grid-cols-3 gap-3 lg:min-w-[360px]"
                            >
                                <div
                                    class="rounded-xl bg-[#0b0d0c] p-3 text-center"
                                >
                                    <p class="text-xs text-gray-500">Set</p>
                                    <p class="mt-1 font-bold text-white">
                                        {{ exercise.sets }}
                                    </p>
                                </div>

                                <div
                                    class="rounded-xl bg-[#0b0d0c] p-3 text-center"
                                >
                                    <p class="text-xs text-gray-500">
                                        Repetisi
                                    </p>
                                    <p class="mt-1 font-bold text-white">
                                        {{ exercise.reps }}
                                    </p>
                                </div>

                                <div
                                    class="rounded-xl bg-[#0b0d0c] p-3 text-center"
                                >
                                    <p class="text-xs text-gray-500">Beban</p>
                                    <p class="mt-1 font-bold text-white">
                                        {{ exercise.weight }} kg
                                    </p>
                                </div>
                            </div>

                            <div class="flex gap-2">
                                <Link
                                    :href="`/workout-programs/${program.id}/exercises/${exercise.id}/edit`"
                                    class="rounded-full bg-lime-300 px-4 py-2 text-sm font-bold text-black transition hover:bg-lime-200"
                                >
                                    Edit
                                </Link>

                                <button
                                    @click="
                                        deleteExercise(program.id, exercise.id)
                                    "
                                    class="rounded-full bg-red-500 px-4 py-2 text-sm font-bold text-white transition hover:bg-red-400"
                                >
                                    Hapus
                                </button>
                            </div>
                        </div>
                    </article>
                </div>
            </div>
        </section>

        <!-- Empty State -->
        <section
            v-else
            class="rounded-2xl border border-dashed border-white/15 bg-[#111611] px-6 py-14 text-center"
        >
            <div
                class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-lime-300/10 text-3xl text-lime-300"
            >
                +
            </div>

            <h2 class="mt-5 text-lg font-bold text-white">Belum Ada Latihan</h2>

            <p class="mx-auto mt-2 max-w-md text-sm leading-6 text-gray-400">
                Tambahkan latihan seperti Bench Press, Squat, atau Lat Pulldown
                ke dalam program ini.
            </p>

            <Link
                :href="`/workout-programs/${program.id}/exercises/create`"
                class="mt-6 inline-flex rounded-full bg-lime-300 px-6 py-3 text-sm font-bold text-black transition hover:bg-lime-200"
            >
                Tambah Latihan Pertama
            </Link>
        </section>
    </div>
</template>
