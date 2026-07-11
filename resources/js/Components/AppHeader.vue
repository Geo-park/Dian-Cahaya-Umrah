<script setup>
import { Link, usePage } from '@inertiajs/vue3';
import { ref } from 'vue';

const page = usePage();
const mobileOpen = ref(false);

const navLinks = [
    { label: 'Beranda', href: '/' },
    { label: 'Paket', href: '/paket' },
    { label: 'Tentang', href: '/tentang' },
    { label: 'Galeri', href: '/galeri' },
];
</script>

<template>
    <header class="sticky top-0 z-40 border-b border-emerald-900/10 bg-ivory/95 backdrop-blur">
        <div class="mx-auto flex max-w-6xl items-center justify-between px-6 py-4">
            <Link href="/" class="font-display text-lg font-semibold text-emerald-900">
                Dian Cahaya Travel
            </Link>

            <nav class="hidden items-center gap-8 md:flex">
                <Link
                    v-for="link in navLinks"
                    :key="link.href"
                    :href="link.href"
                    class="text-sm text-charcoal-soft transition hover:text-emerald-900"
                >
                    {{ link.label }}
                </Link>
            </nav>

            <div class="hidden items-center gap-3 md:flex">
                <template v-if="page.props.auth?.user">
                    <span class="text-sm text-muted">{{ page.props.auth.user.email }}</span>
                    <Link href="/logout" method="post" as="button" class="btn-outline !px-4 !py-1.5 !text-sm">
                        Logout
                    </Link>
                </template>
                <template v-else>
                    <Link href="/login" class="text-sm text-charcoal-soft hover:text-emerald-900">
                        Masuk
                    </Link>
                    <Link href="/register" class="btn-primary !px-4 !py-1.5 !text-sm">
                        Daftar
                    </Link>
                </template>
            </div>

            <button class="md:hidden" @click="mobileOpen = !mobileOpen" aria-label="Buka menu">
                <svg class="h-6 w-6 text-emerald-900" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" d="M4 6h16M4 12h16M4 18h16" />
                </svg>
            </button>
        </div>

        <div v-if="mobileOpen" class="border-t border-emerald-900/10 px-6 py-4 md:hidden">
            <nav class="flex flex-col gap-3">
                <Link
                    v-for="link in navLinks"
                    :key="link.href"
                    :href="link.href"
                    class="text-sm text-charcoal-soft"
                    @click="mobileOpen = false"
                >
                    {{ link.label }}
                </Link>
                <hr class="border-emerald-900/10" />
                <template v-if="page.props.auth?.user">
                    <Link href="/logout" method="post" as="button" class="text-left text-sm text-muted">
                        Logout
                    </Link>
                </template>
                <template v-else>
                    <Link href="/login" class="text-sm text-charcoal-soft">Masuk</Link>
                    <Link href="/register" class="text-sm font-medium text-emerald-900">Daftar</Link>
                </template>
            </nav>
        </div>
    </header>
</template>
