<script setup>
import { Link } from '@inertiajs/vue3';

defineProps({ paket: { type: Object, required: true } });
const emit = defineEmits(['beli']);
</script>

<template>
    <div class="card arch-card animate-fade-up">
        <div class="flex h-32 items-center justify-center bg-emerald-900">
            <svg class="h-16 w-16 text-gold-400/70" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                <path d="M4 20V11a8 8 0 0 1 16 0v9" stroke-linecap="round" />
                <line x1="4" y1="20" x2="20" y2="20" stroke-linecap="round" />
            </svg>
        </div>

        <div class="p-6">
            <h3 class="font-display text-lg font-semibold text-emerald-900">
                {{ paket.nama_paket }}
            </h3>
            <p class="text-shimmer mt-1 text-xl font-semibold">
                {{ paket.deskripsi }}
            </p>

            <div class="mt-5 flex gap-3">
                <Link :href="`/paket/${paket.slug}`" class="btn-outline flex-1 !px-4 !py-2 !text-sm">
                    Detail
                </Link>
                <button @click="emit('beli', paket)" class="btn-primary flex-1 !px-4 !py-2 !text-sm">
                    Beli
                </button>
            </div>
        </div>
    </div>
</template>
