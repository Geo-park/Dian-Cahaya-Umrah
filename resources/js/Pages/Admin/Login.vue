<script setup>
import { Head, useForm } from '@inertiajs/vue3';

const form = useForm({
    email: '',
    password: '',
});

function submit() {
    form.post('/admin/login', {
        onFinish: () => form.reset('password'),
    });
}
</script>

<template>
    <Head>
        <title>Admin Login — Dian Cahaya Travel</title>
        <meta name="robots" content="noindex" />
    </Head>

    <div class="flex min-h-screen items-center justify-center bg-emerald-900 px-6">
        <div class="modal-box animate-fade-up">
            <h1 class="text-center font-display text-2xl font-semibold text-emerald-900">
                Admin Login
            </h1>

            <form @submit.prevent="submit" class="mt-6 space-y-4">
                <div>
                    <label class="form-label">Email</label>
                    <input
                        v-model="form.email"
                        type="email"
                        class="form-input"
                        :class="{ error: form.errors.email }"
                    >
                    <p v-if="form.errors.email" class="form-error">{{ form.errors.email }}</p>
                </div>

                <div>
                    <label class="form-label">Password</label>
                    <input
                        v-model="form.password"
                        type="password"
                        class="form-input"
                        :class="{ error: form.errors.password }"
                    >
                </div>

                <button type="submit" :disabled="form.processing" class="btn-primary w-full">
                    Masuk sebagai Admin
                </button>
            </form>
        </div>
    </div>
</template>
