<script setup>
import { ref, watch } from 'vue';
import { router } from '@inertiajs/vue3';

const props = defineProps({ show: Boolean, paket: Object });
const emit = defineEmits(['close']);

const checked = ref(false);
const loading = ref(false);

watch(() => props.show, (val) => { if (!val) checked.value = false; });

function confirmBeli() {
    if (!checked.value || !props.paket) return;
    loading.value = true;

    router.post('/pembelian', { paket_id: props.paket.id }, {
        onSuccess: (page) => {
            const waUrl = page.props.flash?.redirect_wa;
            if (waUrl) window.location.href = waUrl;
        },
        onFinish: () => { loading.value = false; },
    });
}
</script>

<template>
    <div v-if="show" class="modal-overlay" @click.self="emit('close')">
        <div class="modal-box">
            <h3 class="font-display text-lg font-semibold text-emerald-900">
                Konfirmasi Pembelian
            </h3>
            <p class="mt-2 text-sm text-charcoal-soft">
                Yakin ingin membeli paket <strong>{{ paket?.nama_paket }}</strong>
                seharga <strong>{{ paket?.deskripsi }}</strong>?
            </p>

            <label class="mt-4 flex items-start gap-2 text-sm text-charcoal-soft">
                <input v-model="checked" type="checkbox" class="mt-0.5 h-4 w-4 rounded border-emerald-900/30 text-emerald-900">
                Saya yakin dengan pilihan ini
            </label>

            <div class="mt-6 flex gap-3">
                <button @click="emit('close')" class="btn-outline flex-1 !py-2">Tidak</button>
                <button
                    :disabled="!checked || loading"
                    @click="confirmBeli"
                    class="btn-primary flex-1 !py-2 disabled:cursor-not-allowed disabled:opacity-40"
                >
                    {{ loading ? 'Memproses...' : 'Ya, Lanjutkan' }}
                </button>
            </div>
        </div>
    </div>
</template>
