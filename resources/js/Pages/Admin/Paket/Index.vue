<script setup>
import { Head, Link, usePage } from '@inertiajs/vue3';
import AdminLayout from '../../../Layouts/AdminLayout.vue';

defineProps({ paket: Array });
const page = usePage();
</script>

<template>
    <Head>
        <title>Kelola Paket — Admin</title>
        <meta name="robots" content="noindex" />
    </Head>

    <AdminLayout>
        <div class="flex items-center justify-between">
            <h1 class="font-display text-2xl font-semibold text-emerald-900">Kelola Paket</h1>
            <Link href="/admin/paket/create" class="btn-primary !px-4 !py-2 !text-sm">
                + Tambah Paket
            </Link>
        </div>

        <div v-if="page.props.flash?.success" class="mt-4 rounded-lg bg-emerald-50 px-4 py-2 text-sm text-emerald-700">
            {{ page.props.flash.success }}
        </div>

        <div class="card mt-6 overflow-hidden">
            <table class="w-full text-sm">
                <thead class="bg-ivory-dark text-left text-charcoal-soft">
                    <tr>
                        <th class="px-4 py-2">Nama Paket</th>
                        <th class="px-4 py-2">Harga</th>
                        <th class="px-4 py-2"></th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="item in paket" :key="item.id" class="border-t border-emerald-900/10">
                        <td class="px-4 py-2">{{ item.nama_paket }}</td>
                        <td class="px-4 py-2">{{ item.deskripsi }}</td>
                        <td class="px-4 py-2 text-right">
                            <Link :href="`/admin/paket/${item.id}/edit`" class="text-sm text-emerald-900 hover:underline">
                                Edit
                            </Link>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </AdminLayout>
</template>
