<script setup>
import { Head } from '@inertiajs/vue3';
import AppLayout from '../Layouts/AppLayout.vue';
import PpiuBadge from '../Components/PpiuBadge.vue';
</script>

<template>
    <Head>
        <title>Tentang Kami — Dian Cahaya Travel</title>
        <meta name="description" content="Dian Cahaya Travel, PPIU resmi Kementerian Agama RI No. 16052300088930002, berlokasi di Jakarta Selatan." />
        <meta property="og:title" content="Tentang Kami — Dian Cahaya Travel" />
    </Head>

    <AppLayout>
        <section class="px-6 py-20">
            <div class="mx-auto max-w-2xl text-center">
                <span class="text-xs font-medium uppercase tracking-widest text-gold-600">
                    Tentang Kami
                </span>
                <h1 class="mt-2 font-display text-4xl font-semibold text-emerald-900">
                    Dian Cahaya Travel
                </h1>
                <div class="mt-6 flex justify-center">
                    <PpiuBadge variant="dark" />
                </div>
                <p class="mt-6 text-sm leading-relaxed text-charcoal-soft">
                    Dian Cahaya Travel adalah penyelenggara perjalanan ibadah umroh yang
                    berkomitmen mendampingi jamaah dengan pelayanan penuh amanah, mulai dari
                    persiapan keberangkatan hingga kembali ke tanah air. Kami bekerja sama
                    dengan maskapai terpercaya seperti Garuda Indonesia, Qatar Airways, dan
                    Lion Premium untuk memastikan perjalanan Anda nyaman dan lancar.
                </p>

                <div class="card mt-10 p-6 text-left">
                    <h2 class="font-display text-lg font-semibold text-emerald-900">
                        Kantor Operasional
                    </h2>
                    <p class="mt-2 text-sm text-muted">
                        Jl. HR Rasuna Said Kav.22, RT.2/RW.5, Kuningan Timur,
                        Kec. Setiabudi, Kota Jakarta Selatan, DKI Jakarta 12940
                    </p>
                </div>
            </div>
        </section>
    </AppLayout>
</template>
