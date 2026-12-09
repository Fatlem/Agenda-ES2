<script setup>
import { Head } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import Icon from '@/Components/Icon.vue';
import Modal from '@/Components/Modal.vue';
import { useCrudModal } from '@/Composables/useCrudModal';

defineOptions({ layout: AppLayout });
defineProps({ pejabat: Array });

const { open, editingId, form, buka, simpan, hapus } = useCrudModal((p) => ({
    nama: p?.nama ?? '', jabatan: p?.jabatan ?? '', urutan: p?.urutan ?? 0, aktif: p ? !!p.aktif : true,
}), 'pejabat');
</script>

<template>
    <Head title="Pejabat" />

    <div class="page-head">
        <p>Karo dan Inspektur yang agendanya dipantau.</p>
        <button class="btn" type="button" @click="buka()"><Icon name="plus" :size="16" /> Tambah pejabat</button>
    </div>

    <div class="table-wrap">
        <table class="table">
            <thead><tr><th>Urutan</th><th>Nama</th><th>Jabatan</th><th>Status</th><th></th></tr></thead>
            <tbody>
                <tr v-for="p in pejabat" :key="p.id">
                    <td>{{ p.urutan }}</td>
                    <td><strong>{{ p.nama }}</strong></td>
                    <td>{{ p.jabatan }}</td>
                    <td><span class="chip" :class="p.aktif ? 'chip-dalam' : 'chip-kosong'">{{ p.aktif ? 'Tampil' : 'Disembunyikan' }}</span></td>
                    <td class="actions">
                        <button class="btn btn-ghost btn-icon" type="button" :aria-label="`Ubah ${p.nama}`" @click="buka(p)"><Icon name="edit" :size="16" /></button>
                        <button class="btn btn-danger btn-icon" type="button" :aria-label="`Hapus ${p.nama}`" @click="hapus(p, `Hapus ${p.nama}? Semua agendanya ikut terhapus.`)"><Icon name="trash" :size="16" /></button>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

    <Modal v-if="open" @close="open = false">
        <h2>{{ editingId ? 'Ubah pejabat' : 'Tambah pejabat' }}</h2>
        <form style="display:grid;gap:16px" @submit.prevent="simpan">
            <div class="field">
                <label for="nama">Nama</label>
                <input id="nama" v-model="form.nama" class="input" required autofocus>
                <p v-if="form.errors.nama" class="error-text">{{ form.errors.nama }}</p>
            </div>
            <div class="field">
                <label for="jabatan">Jabatan</label>
                <input id="jabatan" v-model="form.jabatan" class="input" required>
                <p v-if="form.errors.jabatan" class="error-text">{{ form.errors.jabatan }}</p>
            </div>
            <div class="field">
                <label for="urutan">Urutan tampil</label>
                <input id="urutan" v-model="form.urutan" class="input" type="number" min="0" required>
                <p v-if="form.errors.urutan" class="error-text">{{ form.errors.urutan }}</p>
            </div>
            <label class="check"><input v-model="form.aktif" type="checkbox"> Tampilkan di papan agenda</label>
            <div class="modal-actions">
                <button class="btn btn-ghost" type="button" @click="open = false">Batal</button>
                <button class="btn" type="submit" :disabled="form.processing">Simpan pejabat</button>
            </div>
        </form>
    </Modal>
</template>
