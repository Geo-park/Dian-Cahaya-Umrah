<script setup>
import AppHeader from '../Components/AppHeader.vue';
import AppFooter from '../Components/AppFooter.vue';
import FloatingContact from '../Components/FloatingContact.vue';
</script>

<template>
    <div class="flex min-h-screen flex-col bg-[#F7F3EA]">
        <AppHeader />
        <main class="flex-1">
            <slot />
        </main>
        <AppFooter />
        <FloatingContact />
    </div>
</template>
