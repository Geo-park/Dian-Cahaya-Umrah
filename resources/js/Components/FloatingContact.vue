<script setup>
import { ref } from 'vue';

const open = ref(false);

const contacts = [
    { label: 'WhatsApp', href: 'https://wa.me/6281234567890' },
    { label: 'Instagram', href: 'https://instagram.com/diancahaya.travel' },
    { label: 'TikTok', href: 'https://tiktok.com/@dian.cahaya.travel' },
];
</script>

<template>
    <div class="fab">
        <div v-if="open" class="fab-menu">
            <a
                v-for="c in contacts"
                :key="c.label"
                :href="c.href"
                target="_blank"
                rel="noopener"
                class="fab-item"
            >
                {{ c.label }}
            </a>
        </div>

        <button class="fab-main" @click="open = !open" :aria-label="open ? 'Tutup kontak' : 'Buka kontak'">
            {{ open ? '✕' : '💬' }}
        </button>
    </div>
</template>
