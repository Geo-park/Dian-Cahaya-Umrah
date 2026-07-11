<script setup>
import { Head } from '@inertiajs/vue3';
import AdminLayout from '../../Layouts/AdminLayout.vue';

defineProps({
    totalUser: Number,
    klikPerPaket: Array,
    logs: Array,
});
</script>

<template>
    <Head>
        <title>Dashboard Admin</title>
        <meta name="robots" content="noindex" />
    </Head>

    <AdminLayout>
        <h1 class="font-display text-2xl font-semibold text-emerald-900">Dashboard</h1>

        <div class="mt-6 grid gap-4 sm:grid-cols-2">
            <div class="card p-5">
                <p class="text-xs text-muted">Total User Terdaftar</p>
                <p class="mt-1 text-3xl font-semibold text-emerald-900">{{ totalUser }}</p>
            </div>
        </div>

        <div class="mt-8">
            <h2 class="font-display text-lg font-semibold text-emerald-900">Klik per Paket</h2>
            <div class="card mt-3 overflow-hidden">
                <table class="w-full text-sm">
                    <thead class="bg-ivory-dark text-left text-charcoal-soft">
                        <tr>
                            <th class="px-4 py-2">Nama Paket</th>
                            <th class="px-4 py-2">Total Klik</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="(p, i) in klikPerPaket" :key="i" class="border-t border-emerald-900/10">
                            <td class="px-4 py-2">{{ p.nama_paket }}</td>
                            <td class="px-4 py-2">{{ p.total_klik }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="mt-8">
            <h2 class="font-display text-lg font-semibold text-emerald-900">Log Pembelian Terbaru</h2>
            <div class="card mt-3 overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-ivory-dark text-left text-charcoal-soft">
                        <tr>
                            <th class="px-4 py-2">Email</th>
                            <th class="px-4 py-2">No. HP</th>
                            <th class="px-4 py-2">Paket</th>
                            <th class="px-4 py-2">Waktu</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="log in logs" :key="log.id" class="border-t border-emerald-900/10">
                            <td class="px-4 py-2">{{ log.email }}</td>
                            <td class="px-4 py-2">{{ log.no_hp }}</td>
                            <td class="px-4 py-2">{{ log.nama_paket }}</td>
                            <td class="px-4 py-2">{{ log.waktu_klik }}</td>
                        </tr>
                        <tr v-if="!logs.length">
                            <td colspan="4" class="px-4 py-6 text-center text-muted">
                                Belum ada aktivitas.
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </AdminLayout>
</template>
