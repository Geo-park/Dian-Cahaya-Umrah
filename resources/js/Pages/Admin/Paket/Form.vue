<script setup>
import { Head, useForm } from '@inertiajs/vue3';
import AdminLayout from '../../../Layouts/AdminLayout.vue';

const props = defineProps({
    paket: { type: Object, default: null },
});

const isEdit = !!props.paket;

const form = useForm({
    nama_paket: props.paket?.nama_paket ?? '',
    deskripsi: props.paket?.deskripsi ?? '',
});

function submit() {
    if (isEdit) {
        form.put(`/admin/paket/${props.paket.id}`);
    } else {
        form.post('/admin/paket');
    }
}
</script>

<template>
    <Head>
        <title>{{ isEdit ? 'Edit Paket' : 'Tambah Paket' }} — Admin</title>
        <meta name="robots" content="noindex" />
    </Head>

    <AdminLayout>
        <h1 class="font-display text-2xl font-semibold text-emerald-900">
            {{ isEdit ? 'Edit Paket' : 'Tambah Paket' }}
        </h1>

        <form @submit.prevent="submit" class="mt-6 max-w-md space-y-4">
            <div>
                <label class="form-label">Nama Paket</label>
                <input
                    v-model="form.nama_paket"
                    type="text"
                    class="form-input"
                    :class="{ error: form.errors.nama_paket }"
                >
                <p v-if="form.errors.nama_paket" class="form-error">{{ form.errors.nama_paket }}</p>
            </div>

            <div>
                <label class="form-label">Harga (deskripsi)</label>
                <input
                    v-model="form.deskripsi"
                    type="text"
                    placeholder="Rp 37,5 juta"
                    class="form-input"
                    :class="{ error: form.errors.deskripsi }"
                >
                <p v-if="form.errors.deskripsi" class="form-error">{{ form.errors.deskripsi }}</p>
            </div>

            <button type="submit" :disabled="form.processing" class="btn-primary">
                {{ isEdit ? 'Simpan Perubahan' : 'Tambah Paket' }}
            </button>
        </form>
    </AdminLayout>
</template>
