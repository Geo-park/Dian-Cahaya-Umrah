<script setup>
import PpiuBadge from './PpiuBadge.vue';
const year = new Date().getFullYear();
</script>

<template>
    <footer class="bg-emerald-900 px-6 py-12 text-ivory">
        <div class="mx-auto flex max-w-6xl flex-col gap-8 md:flex-row md:justify-between">
            <div class="max-w-sm">
                <h3 class="font-display text-lg font-semibold">Dian Cahaya Travel</h3>
                <p class="mt-2 text-sm text-ivory/70">
                    Jl. HR Rasuna Said Kav.22, Kuningan Timur, Jakarta Selatan
                </p>
                <div class="mt-4">
                    <PpiuBadge variant="light" />
                </div>
            </div>

            <div class="flex flex-col gap-2 text-sm text-ivory/70">
                <span class="font-medium text-ivory">Kontak</span>
                <a href="https://instagram.com/diancahaya.travel" target="_blank" rel="noopener" class="hover:text-gold-500">
                    @diancahaya.travel
                </a>
            </div>
        </div>

        <div class="mx-auto mt-10 max-w-6xl border-t border-ivory/10 pt-6 text-xs text-ivory/50">
            © {{ year }} Dian Cahaya Travel. PPIU No. 16052300088930002.
        </div>
    </footer>
</template>
