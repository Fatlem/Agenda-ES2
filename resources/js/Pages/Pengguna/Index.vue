<script setup>
import { computed, ref } from 'vue';
import { Head, usePage } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import Icon from '@/Components/Icon.vue';
import Modal from '@/Components/Modal.vue';
import { useCrudModal } from '@/Composables/useCrudModal';

defineOptions({ layout: AppLayout });
const props = defineProps({ users: Array, pejabat: Array });

const meId = usePage().props.auth.user.id;

const roles = [
    { value: 'admin', label: 'Admin', desc: 'Admin (input semua agenda)', icon: 'shield' },
    { value: 'sekretaris', label: 'Sekretaris', desc: 'Sekretaris (input agenda satu pegawai)', icon: 'person' },
    { value: 'pimpinan', label: 'Pimpinan', desc: 'Pimpinan (hanya melihat)', icon: 'person' },
];
const roleOf = (value) => roles.find((r) => r.value === value);

const { open, editingId, form, buka, simpan, hapus } = useCrudModal((u) => ({
    name: u?.name ?? '', email: u?.email ?? '', password: '',
    role: u?.role ?? 'sekretaris', pejabat_id: u?.pejabat_id ?? '',
}), 'pengguna');

// ---------- Ringkasan & filter ----------
const jumlahRole = (role) => props.users.filter((u) => u.role === role).length;

const cari = ref('');
const role = ref('');
const tersaring = computed(() => {
    const kata = cari.value.trim().toLowerCase();
    return props.users.filter((u) => (
        (!role.value || u.role === role.value)
        && `${u.name} ${u.email} ${u.pejabat?.nama ?? ''}`.toLowerCase().includes(kata)
    ));
});
const reset = () => { cari.value = ''; role.value = ''; };

// ---------- Tampilan ----------
const inisial = (nama) => nama.trim()[0]?.toUpperCase() ?? '?';
const tanggal = (iso) => {
    const d = new Date(iso);
    const hari = d.toLocaleDateString('id-ID', { day: '2-digit', month: 'short', year: 'numeric' });
    const jam = d.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit', hour12: false }).replace('.', ':');
    return `${hari}, ${jam}`;
};
</script>

<template>
    <Head title="User Manajemen" />

    <section class="card">
        <div class="card-head">
            <div>
                <h2 class="card-title">User Manajemen</h2>
                <p class="card-sub">Atur akun pengguna dan hak aksesnya: admin, sekretaris, sampai pimpinan.</p>
            </div>
            <span class="count-pill">{{ tersaring.length }} dari {{ users.length }} user</span>
        </div>

        <div class="stats">
            <div class="stat"><span>Total user</span><strong>{{ users.length }}</strong></div>
            <div class="stat admin"><span>Admin</span><strong>{{ jumlahRole('admin') }}</strong></div>
            <div class="stat sekretaris"><span>Sekretaris</span><strong>{{ jumlahRole('sekretaris') }}</strong></div>
            <div class="stat pimpinan"><span>Pimpinan</span><strong>{{ jumlahRole('pimpinan') }}</strong></div>
        </div>

        <div class="filters">
            <div class="field">
                <label for="cari">Cari</label>
                <input id="cari" v-model="cari" class="input" placeholder="Nama, email, atau pegawai...">
            </div>
            <div class="field">
                <label for="filter-role">Role</label>
                <select id="filter-role" v-model="role" class="input">
                    <option value="">Semua role</option>
                    <option v-for="r in roles" :key="r.value" :value="r.value">{{ r.label }}</option>
                </select>
            </div>
            <button class="link-btn" type="button" @click="reset">Reset</button>
            <button class="btn push" type="button" @click="buka()"><Icon name="plus" :size="16" /> Tambah User</button>
        </div>

        <div class="list-wrap">
            <table class="list">
                <thead>
                    <tr><th>User</th><th>Email</th><th>Role</th><th>Pegawai</th><th>Dibuat</th><th class="right">Aksi</th></tr>
                </thead>
                <tbody>
                    <tr v-for="u in tersaring" :key="u.id">
                        <td>
                            <div class="user-cell">
                                <span class="avatar sm">{{ inisial(u.name) }}</span>
                                <span>{{ u.name }}<span v-if="u.id === meId" class="badge-you">Anda</span></span>
                            </div>
                        </td>
                        <td>{{ u.email }}</td>
                        <td>
                            <span class="role-chip" :class="`role-${u.role}`"><Icon :name="roleOf(u.role).icon" :size="13" /> {{ roleOf(u.role).label }}</span>
                        </td>
                        <td>{{ u.role === 'admin' ? 'Semua pegawai' : u.pejabat?.nama ?? '-' }}</td>
                        <td class="sub">{{ tanggal(u.created_at) }}</td>
                        <td>
                            <div class="aksi-row">
                                <button class="btn btn-ghost btn-sm" type="button" @click="buka(u)"><Icon class="ic-edit" name="edit" :size="14" /> Ubah</button>
                                <button v-if="u.id !== meId" class="btn btn-danger btn-sm" type="button" @click="hapus(u, `Hapus akun ${u.name}?`)"><Icon name="trash" :size="14" /> Hapus</button>
                            </div>
                        </td>
                    </tr>
                    <tr v-if="!tersaring.length">
                        <td colspan="6" class="empty-row">Tidak ada user yang cocok dengan filter.</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </section>

    <Modal v-if="open" @close="open = false">
        <h2>{{ editingId ? 'Ubah user' : 'Tambah user' }}</h2>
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
                <label for="role">Role</label>
                <select id="role" v-model="form.role" class="input">
                    <option v-for="r in roles" :key="r.value" :value="r.value">{{ r.desc }}</option>
                </select>
            </div>
            <div v-if="form.role === 'sekretaris'" class="field">
                <label for="pejabat_id">Mengisi agenda untuk pegawai</label>
                <select id="pejabat_id" v-model="form.pejabat_id" class="input" required>
                    <option value="" disabled>Pilih pegawai</option>
                    <option v-for="p in pejabat" :key="p.id" :value="p.id">{{ p.nama }}</option>
                </select>
                <p v-if="form.errors.pejabat_id" class="error-text">{{ form.errors.pejabat_id }}</p>
            </div>
            <div class="modal-actions">
                <button class="btn btn-ghost" type="button" @click="open = false">Batal</button>
                <button class="btn" type="submit" :disabled="form.processing">Simpan user</button>
            </div>
        </form>
    </Modal>
</template>
