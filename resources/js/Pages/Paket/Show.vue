<script setup>
import { Head, Link } from '@inertiajs/vue3';
import { ref } from 'vue';
import AppLayout from '../../Layouts/AppLayout.vue';
import ConfirmModal from '../../Components/ConfirmModal.vue';

const props = defineProps({ paket: { type: Object, required: true } });
const modalShow = ref(false);
</script>

<template>
    <Head>
        <title>{{ paket.nama_paket }} — Dian Cahaya Travel</title>
        <meta name="description" :content="`Paket ${paket.nama_paket} mulai ${paket.deskripsi}. Berangkat bersama Dian Cahaya Travel, PPIU resmi Kementerian Agama RI.`" />
        <meta property="og:title" :content="`${paket.nama_paket} — Dian Cahaya Travel`" />
        <meta property="og:description" :content="`Paket ${paket.nama_paket} mulai ${paket.deskripsi}.`" />
    </Head>

    <AppLayout>
        <section class="px-6 py-20">
            <div class="mx-auto max-w-3xl">
                <Link href="/paket" class="text-sm text-muted hover:text-emerald-900">
                    ← Kembali ke semua paket
                </Link>

                <div class="card arch-card mt-6">
                    <div class="flex h-48 items-center justify-center bg-emerald-900">
                        <svg class="h-24 w-24 text-gold-400/70" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                            <path d="M4 20V11a8 8 0 0 1 16 0v9" stroke-linecap="round" />
                            <line x1="4" y1="20" x2="20" y2="20" stroke-linecap="round" />
                        </svg>
                    </div>

                    <div class="p-8">
                        <h1 class="font-display text-3xl font-semibold text-emerald-900">
                            {{ paket.nama_paket }}
                        </h1>
                        <p class="text-shimmer mt-2 text-2xl font-semibold">
                            {{ paket.deskripsi }}
                        </p>

                        <div class="mt-6 rounded-xl bg-ivory-dark p-4 text-sm text-charcoal-soft">
                            Untuk detail lengkap fasilitas, jadwal keberangkatan, dan
                            ketersediaan cicilan/dana talangan, tim kami akan menjelaskan
                            langsung melalui WhatsApp setelah Anda menekan tombol Beli.
                        </div>

                        <button @click="modalShow = true" class="btn-primary mt-8 w-full">
                            Beli Paket Ini
                        </button>
                    </div>
                </div>
            </div>
        </section>

        <ConfirmModal :show="modalShow" :paket="paket" @close="modalShow = false" />
    </AppLayout>
</template>
