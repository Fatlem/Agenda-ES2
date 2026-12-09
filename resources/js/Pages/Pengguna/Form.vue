<script setup>
import { Head, Link, useForm, usePage } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import Icon from '@/Components/Icon.vue';

defineOptions({ layout: AppLayout });

const props = defineProps({ user: Object, pejabat: Array });

const editing = !!props.user;
const isSelf = props.user?.id === usePage().props.auth.user.id;

const roles = [
    {
        value: 'sekretaris', title: 'Sekretaris', desc: 'Mengisi agenda untuk satu pegawai.',
        izin: [[true, 'Lihat semua agenda'], [true, 'Tambah, ubah, hapus agenda pegawainya'], [false, 'Agenda pegawai lain'], [false, 'Menu Pegawai dan User Manajemen']],
    },
    {
        value: 'pimpinan', title: 'Pimpinan', desc: 'Pimpinan: hanya memantau.',
        izin: [[true, 'Lihat semua agenda'], [false, 'Tambah, ubah, hapus agenda'], [false, 'Menu Pegawai dan User Manajemen']],
    },
    {
        value: 'admin', title: 'Admin', desc: 'Pengelola sistem dan seluruh agenda.',
        izin: [[true, 'Lihat semua agenda'], [true, 'Kelola agenda semua pegawai'], [true, 'Kelola menu Pegawai'], [true, 'Kelola menu User Manajemen']],
    },
];

const form = useForm({
    name: props.user?.name ?? '',
    email: props.user?.email ?? '',
    role: props.user?.role ?? 'sekretaris',
    pejabat_id: props.user?.pejabat_id ?? '',
    password: '',
    password_confirmation: '',
}).transform((data) => ({ ...data, pejabat_id: data.role === 'sekretaris' ? data.pejabat_id : null }));

const simpan = () => {
    if (editing) form.put(route('pengguna.update', props.user.id));
    else form.post(route('pengguna.store'));
};
</script>

<template>
    <Head :title="editing ? 'Edit Data User' : 'Tambah User Baru'" />

    <p class="page-lead">
        {{ editing ? 'Ubah profil, email, role, atau password user di sini.' : 'Buat akun pengguna baru dan tentukan hak akses perannya (role).' }}
    </p>

    <form class="card roomy" @submit.prevent="simpan">
        <div class="grid-2">
            <div class="field">
                <label for="name">Nama Lengkap <span class="req">*</span></label>
                <input id="name" v-model="form.name" class="input" required maxlength="120" placeholder="Contoh: Ahmad Subagja" autofocus>
                <p v-if="form.errors.name" class="error-text">{{ form.errors.name }}</p>
            </div>
            <div class="field">
                <label for="email">Alamat Email <span class="req">*</span></label>
                <input id="email" v-model="form.email" class="input" type="email" required placeholder="user@instansi.go.id" autocomplete="off">
                <p class="hint">Dipakai untuk masuk ke aplikasi.</p>
                <p v-if="form.errors.email" class="error-text">{{ form.errors.email }}</p>
            </div>
        </div>

        <div class="field" style="margin-top:20px">
            <label for="pejabat">Pegawai yang diisi agendanya <span v-if="form.role === 'sekretaris'" class="req">*</span></label>
            <select id="pejabat" v-model="form.pejabat_id" class="input" :disabled="form.role !== 'sekretaris'" :required="form.role === 'sekretaris'">
                <option value="">-- Pilih pegawai --</option>
                <option v-for="p in pejabat" :key="p.id" :value="p.id">{{ p.nama }}</option>
            </select>
            <p class="hint">Wajib untuk Sekretaris, karena ini yang menentukan agenda siapa yang bisa diisinya. Role lain dikosongkan.</p>
            <p v-if="form.errors.pejabat_id" class="error-text">{{ form.errors.pejabat_id }}</p>
        </div>

        <div class="field" style="margin-top:20px">
            <span class="label">Hak Akses / Role <span class="req">*</span></span>
            <div class="role-grid">
                <label v-for="r in roles" :key="r.value" class="role-card">
                    <div class="role-top">
                        <input v-model="form.role" type="radio" name="role" :value="r.value" :disabled="isSelf">
                        <strong>{{ r.title }}</strong>
                        <span class="role-chip" :class="`role-${r.value}`">{{ r.title }}</span>
                    </div>
                    <p class="role-desc">{{ r.desc }}</p>
                    <ul class="perm">
                        <li v-for="[boleh, teks] in r.izin" :key="teks" :class="{ off: !boleh }">
                            <Icon :class="boleh ? 'yes' : 'no'" :name="boleh ? 'check' : 'close'" :size="14" /> {{ teks }}
                        </li>
                    </ul>
                </label>
            </div>
            <p v-if="isSelf" class="hint">Role akun yang sedang dipakai tidak bisa diubah.</p>
            <p v-if="form.errors.role" class="error-text">{{ form.errors.role }}</p>
        </div>

        <hr class="divider">

        <template v-if="editing">
            <h2 class="section-title">Ubah Password</h2>
            <p class="hint" style="margin-bottom:16px">Kosongkan saja kalau password-nya tidak mau diubah.</p>
        </template>
        <div class="grid-2">
            <div class="field">
                <label for="password">{{ editing ? 'Password Baru' : 'Password' }} <span v-if="!editing" class="req">*</span></label>
                <input id="password" v-model="form.password" class="input" type="password" :required="!editing" minlength="8" autocomplete="new-password"
                       :placeholder="editing ? 'Kosongkan jika tidak diubah' : 'Minimal 8 karakter'">
                <p v-if="form.errors.password" class="error-text">{{ form.errors.password }}</p>
            </div>
            <div class="field">
                <label for="konfirmasi">{{ editing ? 'Konfirmasi Password Baru' : 'Konfirmasi Password' }} <span v-if="!editing" class="req">*</span></label>
                <input id="konfirmasi" v-model="form.password_confirmation" class="input" type="password" :required="!editing" autocomplete="new-password"
                       :placeholder="editing ? 'Ulangi password baru' : 'Ulangi password'">
            </div>
        </div>

        <div class="form-actions end">
            <Link class="back" :href="route('pengguna.index')">Batal</Link>
            <button class="btn" type="submit" :disabled="form.processing">{{ editing ? 'Simpan Perubahan' : 'Simpan User Baru' }}</button>
        </div>
    </form>
</template>
