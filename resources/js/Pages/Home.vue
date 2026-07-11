<script setup>
import { Head, Link } from '@inertiajs/vue3';
import { ref } from 'vue';
import AppLayout from '../Layouts/AppLayout.vue';
import PpiuBadge from '../Components/PpiuBadge.vue';
import PaketCard from '../Components/PaketCard.vue';
import ConfirmModal from '../Components/ConfirmModal.vue';

defineProps({
    paketUnggulan: { type: Array, default: () => [] },
});

const modalShow = ref(false);
const selectedPaket = ref(null);

function openBeli(paket) {
    selectedPaket.value = paket;
    modalShow.value = true;
}

const faqs = [
    { q: 'Kenapa saya harus daftar akun dulu?', a: 'Agar tim kami bisa menghubungi dan follow up dengan tepat.' },
    { q: 'Setelah klik Beli, saya diarahkan ke mana?', a: 'Anda akan diarahkan ke WhatsApp admin resmi kami untuk proses lebih lanjut.' },
    { q: 'Apakah pembayaran dilakukan di website ini?', a: 'Tidak. Seluruh proses pembayaran dilakukan melalui admin kami secara langsung.' },
    { q: 'Data saya aman?', a: 'Data Anda hanya digunakan untuk proses pendaftaran dan komunikasi terkait keberangkatan umroh.' },
];

const keunggulan = [
    'Resmi berizin Kementerian Agama RI (PPIU aktif)',
    'Partner maskapai Garuda, Qatar Airways, dan Lion Premium',
    'Tersedia dana talangan / cicilan',
    'Handling bandara dan manasik termasuk di setiap paket',
];
</script>

<template>
    <Head>
        <title>Dian Cahaya Travel — Umroh Terpercaya, Berizin Resmi</title>
        <meta name="description" content="Wujudkan perjalanan umroh Anda bersama Dian Cahaya Travel, PPIU resmi Kementerian Agama RI. Paket umroh reguler & Ramadhan dengan pelayanan menyeluruh." />
        <meta property="og:title" content="Dian Cahaya Travel — Umroh Terpercaya, Berizin Resmi" />
        <meta property="og:description" content="Paket umroh reguler & Ramadhan dari Dian Cahaya Travel, PPIU resmi Kementerian Agama RI." />
    </Head>

    <AppLayout>
        <section class="relative overflow-hidden bg-emerald-900 px-6 py-24 text-center text-ivory">
            <div class="mx-auto max-w-2xl animate-fade-up">
                <div class="flex justify-center">
                    <PpiuBadge variant="light" />
                </div>
                <h1 class="mt-6 font-display text-4xl font-semibold leading-tight md:text-5xl">
                    Menuju Baitullah,<br />Bersama Dian Cahaya
                </h1>
                <p class="mt-4 text-ivory/80">
                    Perjalanan spiritual Anda, kami dampingi dengan pelayanan penuh amanah
                    dari awal keberangkatan hingga kembali ke tanah air.
                </p>
                <Link href="/paket" class="btn-gold mt-8 inline-flex">
                    Lihat Paket Umroh
                </Link>
            </div>
        </section>

        <div class="divider-arch"></div>

        <section class="px-6 py-20">
            <div class="mx-auto max-w-6xl">
                <div class="text-center">
                    <span class="text-xs font-medium uppercase tracking-widest text-gold-600">
                        Paket Pilihan
                    </span>
                    <h2 class="mt-2 font-display text-3xl font-semibold text-emerald-900">
                        Paket Umroh Unggulan
                    </h2>
                </div>

                <div class="mt-12 grid gap-6 md:grid-cols-3">
                    <PaketCard
                        v-for="paket in paketUnggulan"
                        :key="paket.id"
                        :paket="paket"
                        @beli="openBeli"
                    />
                </div>

                <div class="mt-10 text-center">
                    <Link href="/paket" class="text-sm font-medium text-emerald-900 hover:underline">
                        Lihat semua paket →
                    </Link>
                </div>
            </div>
        </section>

        <section class="bg-white px-6 py-20">
            <div class="mx-auto max-w-4xl">
                <h2 class="text-center font-display text-3xl font-semibold text-emerald-900">
                    Kenapa Dian Cahaya
                </h2>
                <ul class="mt-10 grid gap-4 md:grid-cols-2">
                    <li
                        v-for="(item, i) in keunggulan"
                        :key="i"
                        class="card flex items-start gap-3 p-4"
                    >
                        <svg class="mt-0.5 h-5 w-5 shrink-0 text-gold-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M5 12l5 5L20 7" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                        <span class="text-sm text-charcoal-soft">{{ item }}</span>
                    </li>
                </ul>
            </div>
        </section>

        <section class="px-6 py-20">
            <div class="mx-auto max-w-3xl">
                <h2 class="text-center font-display text-3xl font-semibold text-emerald-900">
                    Pertanyaan Umum
                </h2>
                <div class="mt-10 space-y-4">
                    <details v-for="(faq, i) in faqs" :key="i" class="card p-4">
                        <summary class="cursor-pointer font-medium text-emerald-900">
                            {{ faq.q }}
                        </summary>
                        <p class="mt-2 text-sm text-muted">{{ faq.a }}</p>
                    </details>
                </div>
            </div>
        </section>

        <ConfirmModal :show="modalShow" :paket="selectedPaket" @close="modalShow = false" />
    </AppLayout>
</template>
