<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';
import AppLayout from '../../Layouts/AppLayout.vue';
import PpiuBadge from '../../Components/PpiuBadge.vue';

const form = useForm({
    email: '',
    no_hp: '',
    alamat: '',
    password: '',
    password_confirmation: '',
});

function submit() {
    form.post('/register', {
        onFinish: () => form.reset('password', 'password_confirmation'),
    });
}
</script>

<template>
    <Head>
        <title>Daftar Akun — Dian Cahaya Travel</title>
        <meta name="robots" content="noindex" />
    </Head>

    <AppLayout>
        <section class="px-6 py-20">
            <div class="mx-auto max-w-sm animate-fade-up">
                <h1 class="text-center font-display text-3xl font-semibold text-emerald-900">
                    Daftar Akun
                </h1>
                <p class="mt-2 text-center text-xs text-muted">
                    Data Anda hanya digunakan untuk proses pendaftaran & komunikasi.
                </p>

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
                        <label class="form-label">No. HP / WhatsApp</label>
                        <input
                            v-model="form.no_hp"
                            type="text"
                            class="form-input"
                            :class="{ error: form.errors.no_hp }"
                        >
                        <p v-if="form.errors.no_hp" class="form-error">{{ form.errors.no_hp }}</p>
                    </div>

                    <div>
                        <label class="form-label">Alamat</label>
                        <textarea
                            v-model="form.alamat"
                            rows="2"
                            class="form-input"
                            :class="{ error: form.errors.alamat }"
                        ></textarea>
                        <p v-if="form.errors.alamat" class="form-error">{{ form.errors.alamat }}</p>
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

                    <div>
                        <label class="form-label">Konfirmasi Password</label>
                        <input
                            v-model="form.password_confirmation"
                            type="password"
                            class="form-input"
                        >
                    </div>

                    <button type="submit" :disabled="form.processing" class="btn-primary w-full">
                        Daftar
                    </button>
                </form>

                <p class="mt-6 text-center text-sm text-muted">
                    Sudah punya akun?
                    <Link href="/login" class="font-medium text-emerald-900 hover:underline">
                        Masuk di sini
                    </Link>
                </p>

                <div class="mt-8 flex justify-center">
                    <PpiuBadge variant="dark" />
                </div>
            </div>
        </section>
    </AppLayout>
</template>
