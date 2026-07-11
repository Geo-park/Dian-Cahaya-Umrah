<script setup>
import { Head } from '@inertiajs/vue3';
import { ref } from 'vue';
import AppLayout from '../../Layouts/AppLayout.vue';
import PaketCard from '../../Components/PaketCard.vue';
import ConfirmModal from '../../Components/ConfirmModal.vue';

defineProps({ paket: { type: Array, default: () => [] } });

const modalShow = ref(false);
const selectedPaket = ref(null);

function openBeli(item) {
    selectedPaket.value = item;
    modalShow.value = true;
}
</script>

<template>
    <Head>
        <title>Paket Umroh — Dian Cahaya Travel</title>
        <meta name="description" content="Pilihan lengkap paket umroh Dian Cahaya Travel: reguler, Ramadhan, hingga musim September-November." />
        <meta property="og:title" content="Paket Umroh — Dian Cahaya Travel" />
        <meta property="og:description" content="Pilihan lengkap paket umroh Dian Cahaya Travel, PPIU resmi Kementerian Agama RI." />
    </Head>

    <AppLayout>
        <section class="px-6 py-20">
            <div class="mx-auto max-w-6xl">
                <div class="text-center">
                    <span class="text-xs font-medium uppercase tracking-widest text-gold-600">
                        Semua Paket
                    </span>
                    <h1 class="mt-2 font-display text-4xl font-semibold text-emerald-900">
                        Paket Umroh Dian Cahaya
                    </h1>
                    <p class="mx-auto mt-3 max-w-xl text-sm text-muted">
                        Pilih paket yang sesuai dengan kebutuhan dan jadwal keberangkatan Anda.
                    </p>
                </div>

                <div class="mt-12 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    <PaketCard v-for="item in paket" :key="item.id" :paket="item" @beli="openBeli" />
                </div>
            </div>
        </section>

        <ConfirmModal :show="modalShow" :paket="selectedPaket" @close="modalShow = false" />
    </AppLayout>
</template>
