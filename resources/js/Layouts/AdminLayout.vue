<script setup>
import { Link } from '@inertiajs/vue3';

const navLinks = [
    { label: 'Dashboard', href: '/admin/dashboard' },
    { label: 'Kelola Paket', href: '/admin/paket' },
];
</script>

<template>
    <div class="flex min-h-screen bg-[#F7F3EA]">
        <aside class="w-56 shrink-0 border-r border-[#0B3D2E]/10 bg-[#0B3D2E] px-4 py-6 text-[#F7F3EA]">
            <h2 class="px-2 font-serif text-lg font-semibold">Admin Panel</h2>
            <p class="px-2 text-xs text-[#F7F3EA]/50">Dian Cahaya Travel</p>

            <nav class="mt-8 flex flex-col gap-1">
                <Link
                    v-for="link in navLinks"
                    :key="link.href"
                    :href="link.href"
                    class="rounded-lg px-3 py-2 text-sm text-[#F7F3EA]/80 transition hover:bg-white/10"
                >
                    {{ link.label }}
                </Link>
            </nav>

            <Link
                href="/admin/logout"
                method="post"
                as="button"
                class="mt-8 w-full rounded-lg px-3 py-2 text-left text-sm text-[#F7F3EA]/60 transition hover:bg-white/10"
            >
                Logout
            </Link>
        </aside>

        <main class="flex-1 p-8">
            <slot />
        </main>
    </div>
</template>
