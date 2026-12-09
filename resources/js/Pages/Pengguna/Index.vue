<script setup>
import { computed, ref } from 'vue';
import { Head, Link, router, usePage } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import Icon from '@/Components/Icon.vue';

defineOptions({ layout: AppLayout });
const props = defineProps({ users: Array });

const meId = usePage().props.auth.user.id;

const roles = [
    { value: 'admin', label: 'Admin', icon: 'shield' },
    { value: 'sekretaris', label: 'Sekretaris', icon: 'person' },
    { value: 'pimpinan', label: 'Pimpinan', icon: 'person' },
];
const roleOf = (value) => roles.find((r) => r.value === value);

const hapus = (user) => {
    if (confirm(`Hapus akun ${user.name}?`)) router.delete(route('pengguna.destroy', user.id), { preserveScroll: true });
};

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
            <Link class="btn push" :href="route('pengguna.create')"><Icon name="plus" :size="16" /> Tambah User</Link>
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
                                <Link class="btn btn-ghost btn-sm" :href="route('pengguna.edit', u.id)"><Icon class="ic-edit" name="edit" :size="14" /> Ubah</Link>
                                <button v-if="u.id !== meId" class="btn btn-danger btn-sm" type="button" @click="hapus(u)"><Icon name="trash" :size="14" /> Hapus</button>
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
</template>
