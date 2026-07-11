<script setup>
defineProps({
    variant: { type: String, default: 'light' },
});
</script>

<template>
    <div class="ppiu-badge" :class="variant === 'light' ? '!bg-white/10 !text-ivory !border-gold-400' : ''">
        <svg class="h-3.5 w-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M9 12l2 2 4-4" stroke-linecap="round" stroke-linejoin="round" />
            <circle cx="12" cy="12" r="9" />
        </svg>
        <span>PPIU No. 16052300088930002</span>
    </div>
</template>
