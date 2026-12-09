<script setup>
import { Head } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import Icon from '@/Components/Icon.vue';
import Modal from '@/Components/Modal.vue';
import { useCrudModal } from '@/Composables/useCrudModal';

defineOptions({ layout: AppLayout });
defineProps({ users: Array, pejabat: Array });

const roles = [
    { value: 'admin', label: 'Admin (input semua agenda)' },
    { value: 'sekretaris', label: 'Sekretaris (input agenda satu pejabat)' },
    { value: 'pimpinan', label: 'Pimpinan (hanya melihat)' },
];
const roleLabel = (r) => ({ admin: 'Admin', sekretaris: 'Sekretaris', pimpinan: 'Pimpinan' })[r];

const { open, editingId, form, buka, simpan, hapus } = useCrudModal((u) => ({
    name: u?.name ?? '', email: u?.email ?? '', password: '',
    role: u?.role ?? 'sekretaris', pejabat_id: u?.pejabat_id ?? '',
}), 'pengguna');
</script>

<template>
    <Head title="Pengguna" />

    <div class="page-head">
        <p>Akun admin, sekretaris, dan pimpinan.</p>
        <button class="btn" type="button" @click="buka()"><Icon name="plus" :size="16" /> Tambah pengguna</button>
    </div>

    <div class="table-wrap">
        <table class="table">
            <thead><tr><th>Nama</th><th>Email</th><th>Peran</th><th>Mengisi agenda</th><th></th></tr></thead>
            <tbody>
                <tr v-for="u in users" :key="u.id">
                    <td><strong>{{ u.name }}</strong></td>
                    <td>{{ u.email }}</td>
                    <td>{{ roleLabel(u.role) }}</td>
                    <td>{{ u.role === 'admin' ? 'Semua pejabat' : u.pejabat?.nama ?? '-' }}</td>
                    <td class="actions">
                        <button class="btn btn-ghost btn-icon" type="button" :aria-label="`Ubah ${u.name}`" @click="buka(u)"><Icon name="edit" :size="16" /></button>
                        <button class="btn btn-danger btn-icon" type="button" :aria-label="`Hapus ${u.name}`" @click="hapus(u, `Hapus akun ${u.name}?`)"><Icon name="trash" :size="16" /></button>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

    <Modal v-if="open" @close="open = false">
        <h2>{{ editingId ? 'Ubah pengguna' : 'Tambah pengguna' }}</h2>
        <form style="display:grid;gap:16px" @submit.prevent="simpan">
            <div class="field">
                <label for="name">Nama</label>
                <input id="name" v-model="form.name" class="input" required autofocus>
                <p v-if="form.errors.name" class="error-text">{{ form.errors.name }}</p>
            </div>
            <div class="field">
                <label for="email">Email</label>
                <input id="email" v-model="form.email" class="input" type="email" required>
                <p v-if="form.errors.email" class="error-text">{{ form.errors.email }}</p>
            </div>
            <div class="field">
                <label for="password">{{ editingId ? 'Kata sandi baru (kosongkan jika tidak diganti)' : 'Kata sandi' }}</label>
                <input id="password" v-model="form.password" class="input" type="password" :required="!editingId" minlength="8" autocomplete="new-password">
                <p v-if="form.errors.password" class="error-text">{{ form.errors.password }}</p>
            </div>
            <div class="field">
                <label for="role">Peran</label>
                <select id="role" v-model="form.role" class="input">
                    <option v-for="r in roles" :key="r.value" :value="r.value">{{ r.label }}</option>
                </select>
            </div>
            <div v-if="form.role === 'sekretaris'" class="field">
                <label for="pejabat_id">Mengisi agenda untuk</label>
                <select id="pejabat_id" v-model="form.pejabat_id" class="input" required>
                    <option value="" disabled>Pilih pejabat</option>
                    <option v-for="p in pejabat" :key="p.id" :value="p.id">{{ p.nama }}</option>
                </select>
                <p v-if="form.errors.pejabat_id" class="error-text">{{ form.errors.pejabat_id }}</p>
            </div>
            <div class="modal-actions">
                <button class="btn btn-ghost" type="button" @click="open = false">Batal</button>
                <button class="btn" type="submit" :disabled="form.processing">Simpan pengguna</button>
            </div>
        </form>
    </Modal>
</template>
