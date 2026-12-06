<script setup lang="ts">
import { Head, Link, useForm } from '@inertiajs/vue3';
import { ref } from 'vue';

interface WorkoutProgram {
    id: number;
    name: string;
}

interface Exercise {
    id: number;
    workout_day: string | null;
    session_name: string | null;
    name: string;
    muscle_group: string;
    sets: number;
    reps: number;
    weight: number | string;
}

const props = defineProps<{
    program: WorkoutProgram;
    exercise: Exercise;
}>();

const days = [
    'Monday',
    'Tuesday',
    'Wednesday',
    'Thursday',
    'Friday',
    'Saturday',
    'Sunday',
];

const sessionOptions = [
    'Chest Day',
    'Back Day',
    'Shoulder Day',
    'Arm Day',
    'Leg Day',
    'Push Day',
    'Pull Day',
    'Upper Body',
    'Lower Body',
    'Full Body',
];

const muscleGroups = [
    { label: 'Chest (Dada)', value: 'Chest' },
    { label: 'Back (Punggung)', value: 'Back' },
    { label: 'Shoulders (Bahu)', value: 'Shoulders' },
    { label: 'Biceps', value: 'Biceps' },
    { label: 'Triceps', value: 'Triceps' },
    { label: 'Quadriceps (Paha Depan)', value: 'Quadriceps' },
    { label: 'Hamstrings (Paha Belakang)', value: 'Hamstrings' },
    { label: 'Glutes (Bokong)', value: 'Glutes' },
    { label: 'Calves (Betis)', value: 'Calves' },
    { label: 'Abs (Perut)', value: 'Abs' },
    { label: 'Forearms (Lengan Bawah)', value: 'Forearms' },
];

const existingSession = props.exercise.session_name ?? '';

const selectedSession = ref(
    sessionOptions.includes(existingSession) ? existingSession : 'Custom',
);

const customSession = ref(
    sessionOptions.includes(existingSession) ? '' : existingSession,
);

const existingMuscleGroup = props.exercise.muscle_group;

const selectedMuscleGroup = ref(
    muscleGroups.some((group) => group.value === existingMuscleGroup)
        ? existingMuscleGroup
        : 'Custom',
);

const customMuscleGroup = ref(
    muscleGroups.some((group) => group.value === existingMuscleGroup)
        ? ''
        : existingMuscleGroup,
);

const form = useForm({
    workout_day: props.exercise.workout_day ?? 'Monday',
    session_name: existingSession,
    name: props.exercise.name,
    muscle_group: props.exercise.muscle_group,
    sets: props.exercise.sets,
    reps: props.exercise.reps,
    weight: Number(props.exercise.weight),
});

function submit() {
    form.session_name =
        selectedSession.value === 'Custom'
            ? customSession.value.trim()
            : selectedSession.value;

    form.muscle_group =
        selectedMuscleGroup.value === 'Custom'
            ? customMuscleGroup.value.trim()
            : selectedMuscleGroup.value;

    if (!form.session_name || !form.muscle_group) {
        return;
    }

    form.put(
        `/workout-programs/${props.program.id}/exercises/${props.exercise.id}`,
    );
}
</script>

<template>
    <Head title="Edit Latihan" />

    <div class="min-h-full space-y-6 p-4 sm:p-6 lg:p-8">
        <header>
            <Link
                :href="`/workout-programs/${program.id}/exercises`"
                class="text-sm text-lime-400 hover:text-lime-300"
            >
                ← Kembali ke Program
            </Link>

            <p
                class="mt-5 text-xs font-bold tracking-[0.2em] text-lime-400 uppercase"
            >
                Training Workspace
            </p>

            <h1 class="mt-3 text-3xl font-black text-white">Edit Latihan</h1>

            <p class="mt-2 text-sm text-gray-400">
                Program: {{ program.name }}
            </p>
        </header>

        <form
            @submit.prevent="submit"
            class="max-w-2xl space-y-6 rounded-2xl border border-white/10 bg-[#111611] p-6 sm:p-8"
        >
            <!-- Workout Day -->
            <div>
                <label
                    for="workout_day"
                    class="mb-2 block text-sm font-semibold text-white"
                >
                    Hari Latihan
                </label>

                <select
                    id="workout_day"
                    v-model="form.workout_day"
                    required
                    class="w-full rounded-xl border border-white/10 bg-[#0b0d0c] px-4 py-3 text-white outline-none focus:border-lime-300"
                >
                    <option v-for="day in days" :key="day" :value="day">
                        {{ day }}
                    </option>
                </select>

                <p
                    v-if="form.errors.workout_day"
                    class="mt-2 text-sm text-red-400"
                >
                    {{ form.errors.workout_day }}
                </p>
            </div>

            <!-- Session Name -->
            <div>
                <label
                    for="session_name"
                    class="mb-2 block text-sm font-semibold text-white"
                >
                    Nama Sesi Latihan
                </label>

                <select
                    id="session_name"
                    v-model="selectedSession"
                    required
                    class="w-full rounded-xl border border-white/10 bg-[#0b0d0c] px-4 py-3 text-white outline-none focus:border-lime-300"
                >
                    <option
                        v-for="session in sessionOptions"
                        :key="session"
                        :value="session"
                    >
                        {{ session }}
                    </option>

                    <option value="Custom">Custom / Lainnya</option>
                </select>

                <div v-if="selectedSession === 'Custom'" class="mt-3">
                    <label
                        for="custom_session"
                        class="mb-2 block text-sm font-semibold text-white"
                    >
                        Nama Sesi Custom
                    </label>

                    <input
                        id="custom_session"
                        v-model="customSession"
                        type="text"
                        maxlength="100"
                        required
                        placeholder="Contoh: Arnold Split"
                        class="w-full rounded-xl border border-white/10 bg-[#0b0d0c] px-4 py-3 text-white outline-none placeholder:text-gray-600 focus:border-lime-300"
                    />
                </div>

                <p
                    v-if="form.errors.session_name"
                    class="mt-2 text-sm text-red-400"
                >
                    {{ form.errors.session_name }}
                </p>
            </div>

            <!-- Exercise Name -->
            <div>
                <label
                    for="name"
                    class="mb-2 block text-sm font-semibold text-white"
                >
                    Nama Latihan
                </label>

                <input
                    id="name"
                    v-model="form.name"
                    type="text"
                    maxlength="100"
                    required
                    class="w-full rounded-xl border border-white/10 bg-[#0b0d0c] px-4 py-3 text-white outline-none focus:border-lime-300"
                />

                <p v-if="form.errors.name" class="mt-2 text-sm text-red-400">
                    {{ form.errors.name }}
                </p>
            </div>

            <!-- Muscle Group -->
            <div>
                <label
                    for="muscle_group"
                    class="mb-2 block text-sm font-semibold text-white"
                >
                    Kelompok Otot
                </label>

                <select
                    id="muscle_group"
                    v-model="selectedMuscleGroup"
                    required
                    class="w-full rounded-xl border border-white/10 bg-[#0b0d0c] px-4 py-3 text-white outline-none focus:border-lime-300"
                >
                    <option
                        v-for="group in muscleGroups"
                        :key="group.value"
                        :value="group.value"
                    >
                        {{ group.label }}
                    </option>

                    <option value="Custom">Custom / Lainnya</option>
                </select>

                <div v-if="selectedMuscleGroup === 'Custom'" class="mt-3">
                    <label
                        for="custom_muscle_group"
                        class="mb-2 block text-sm font-semibold text-white"
                    >
                        Nama Kelompok Otot
                    </label>

                    <input
                        id="custom_muscle_group"
                        v-model="customMuscleGroup"
                        type="text"
                        maxlength="100"
                        required
                        placeholder="Contoh: Traps, Neck, Adductors"
                        class="w-full rounded-xl border border-white/10 bg-[#0b0d0c] px-4 py-3 text-white outline-none placeholder:text-gray-600 focus:border-lime-300"
                    />
                </div>

                <p
                    v-if="form.errors.muscle_group"
                    class="mt-2 text-sm text-red-400"
                >
                    {{ form.errors.muscle_group }}
                </p>
            </div>

            <!-- Sets and Reps -->
            <div class="grid gap-5 sm:grid-cols-2">
                <div>
                    <label
                        for="sets"
                        class="mb-2 block text-sm font-semibold text-white"
                    >
                        Jumlah Set
                    </label>

                    <input
                        id="sets"
                        v-model.number="form.sets"
                        type="number"
                        min="1"
                        max="100"
                        required
                        class="w-full rounded-xl border border-white/10 bg-[#0b0d0c] px-4 py-3 text-white outline-none focus:border-lime-300"
                    />

                    <p
                        v-if="form.errors.sets"
                        class="mt-2 text-sm text-red-400"
                    >
                        {{ form.errors.sets }}
                    </p>
                </div>

                <div>
                    <label
                        for="reps"
                        class="mb-2 block text-sm font-semibold text-white"
                    >
                        Repetisi per Set
                    </label>

                    <input
                        id="reps"
                        v-model.number="form.reps"
                        type="number"
                        min="1"
                        max="1000"
                        required
                        class="w-full rounded-xl border border-white/10 bg-[#0b0d0c] px-4 py-3 text-white outline-none focus:border-lime-300"
                    />

                    <p
                        v-if="form.errors.reps"
                        class="mt-2 text-sm text-red-400"
                    >
                        {{ form.errors.reps }}
                    </p>
                </div>
            </div>

            <!-- Weight -->
            <div>
                <label
                    for="weight"
                    class="mb-2 block text-sm font-semibold text-white"
                >
                    Beban (kg)
                </label>

                <input
                    id="weight"
                    v-model.number="form.weight"
                    type="number"
                    min="0"
                    max="99999.99"
                    step="0.01"
                    required
                    class="w-full rounded-xl border border-white/10 bg-[#0b0d0c] px-4 py-3 text-white outline-none focus:border-lime-300"
                />

                <p v-if="form.errors.weight" class="mt-2 text-sm text-red-400">
                    {{ form.errors.weight }}
                </p>
            </div>

            <!-- Buttons -->
            <div class="flex flex-wrap gap-3 border-t border-white/10 pt-5">
                <button
                    type="submit"
                    :disabled="form.processing"
                    class="rounded-full bg-lime-300 px-6 py-3 text-sm font-bold text-black transition hover:bg-lime-200 disabled:opacity-50"
                >
                    {{ form.processing ? 'Menyimpan...' : 'Simpan Perubahan' }}
                </button>

                <Link
                    :href="`/workout-programs/${program.id}/exercises`"
                    class="rounded-full border border-white/15 px-6 py-3 text-sm font-semibold text-white transition hover:border-white/30"
                >
                    Batal
                </Link>
            </div>
        </form>
    </div>
</template>
