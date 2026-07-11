<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';
import AppLayout from '../../Layouts/AppLayout.vue';
import PpiuBadge from '../../Components/PpiuBadge.vue';

const form = useForm({
    email: '',
    password: '',
    remember: false,
});

function submit() {
    form.post('/login', {
        onFinish: () => form.reset('password'),
    });
}
</script>

<template>
    <Head>
        <title>Masuk — Dian Cahaya Travel</title>
        <meta name="robots" content="noindex" />
    </Head>

    <AppLayout>
        <section class="px-6 py-20">
            <div class="mx-auto max-w-sm animate-fade-up">
                <h1 class="text-center font-display text-3xl font-semibold text-emerald-900">
                    Masuk
                </h1>

                <form @submit.prevent="submit" class="mt-8 space-y-4">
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
                        <p v-if="form.errors.password" class="form-error">{{ form.errors.password }}</p>
                    </div>

                    <button type="submit" :disabled="form.processing" class="btn-primary w-full">
                        Masuk
                    </button>
                </form>

                <p class="mt-6 text-center text-sm text-muted">
                    Belum punya akun?
                    <Link href="/register" class="font-medium text-emerald-900 hover:underline">
                        Daftar di sini
                    </Link>
                </p>

                <div class="mt-8 flex justify-center">
                    <PpiuBadge variant="dark" />
                </div>
            </div>
        </section>
    </AppLayout>
</template>
