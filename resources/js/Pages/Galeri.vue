<script setup>
import { Head } from '@inertiajs/vue3';
import AppLayout from '../Layouts/AppLayout.vue';

const photos = [
    'https://images.unsplash.com/photo-1591604677041-a2ef0e5e3d97?w=800',
    'https://images.unsplash.com/photo-1519817650390-64a93db51149?w=800',
    'https://images.unsplash.com/photo-1591873783221-a12a5e56d3fd?w=800',
    'https://images.unsplash.com/photo-1604580864964-0462f5d5b1a8?w=800',
    'https://images.unsplash.com/photo-1537444120942-6ba9e7e6f0a3?w=800',
    'https://images.unsplash.com/photo-1519025631127-d4b56be7d2c1?w=800',
];
</script>

<template>
    <Head>
        <title>Galeri — Dian Cahaya Travel</title>
        <meta name="description" content="Galeri dokumentasi perjalanan umroh bersama Dian Cahaya Travel." />
        <meta property="og:title" content="Galeri — Dian Cahaya Travel" />
    </Head>

    <AppLayout>
        <section class="px-6 py-20">
            <div class="mx-auto max-w-6xl">
                <div class="text-center">
                    <span class="text-xs font-medium uppercase tracking-widest text-gold-600">
                        Galeri
                    </span>
                    <h1 class="mt-2 font-display text-4xl font-semibold text-emerald-900">
                        Dokumentasi Perjalanan
                    </h1>
                </div>

                <div class="mt-12 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                    <img
                        v-for="(src, i) in photos"
                        :key="i"
                        :src="src"
                        :alt="`Dokumentasi perjalanan umroh Dian Cahaya Travel ${i + 1}`"
                        class="h-64 w-full rounded-2xl object-cover shadow-sm"
                        loading="lazy"
                    >
                </div>
            </div>
        </section>
    </AppLayout>
</template>
