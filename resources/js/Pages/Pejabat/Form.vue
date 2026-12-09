<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import Icon from '@/Components/Icon.vue';

defineOptions({ layout: AppLayout });

const props = defineProps({ pejabat: Object, urutanBerikutnya: Number });

const editing = !!props.pejabat;

const form = useForm({
    nama: props.pejabat?.nama ?? '',
    jabatan: props.pejabat?.jabatan ?? '',
    urutan: props.urutanBerikutnya,
    aktif: props.pejabat ? !!props.pejabat.aktif : true,
});

const simpan = () => {
    if (editing) form.put(route('pejabat.update', props.pejabat.id));
    else form.post(route('pejabat.store'));
};
</script>

<template>
    <Head :title="editing ? 'Edit Pegawai' : 'Tambah Pegawai'" />

    <nav class="crumbs" aria-label="Jejak halaman">
        <Link :href="route('pejabat.index')"><Icon name="pegawai" :size="14" /> Pegawai</Link>
        <Icon name="right" :size="14" />
        <strong>{{ editing ? pejabat.nama : 'Tambah Baru' }}</strong>
    </nav>

    <form class="card flush" @submit.prevent="simpan">
        <div class="banner" :class="{ edit: editing }">
            <span class="banner-icon">
                <template v-if="editing">{{ pejabat.nama.trim()[0]?.toUpperCase() }}</template>
                <Icon v-else name="person" :size="24" />
            </span>
            <div>
                <h2>{{ editing ? pejabat.nama : 'Data Pegawai' }}</h2>
                <p>{{ editing ? 'Ada yang berubah? Perbarui data pegawainya di sini.' : 'Dipakai sebagai daftar pegawai yang agendanya dipantau.' }}</p>
            </div>
        </div>

        <div class="form-body">
            <div class="form-section"><span class="section-icon"><Icon name="person" :size="14" /></span> Data utama</div>
            <div class="grid-2">
                <div class="field">
                    <label for="nama">Nama <span class="req">*</span></label>
                    <input id="nama" v-model="form.nama" class="input" required maxlength="120" placeholder="Contoh: Achmad Murman" autofocus>
                    <p v-if="form.errors.nama" class="error-text">{{ form.errors.nama }}</p>
                </div>
                <div class="field">
                    <label for="jabatan">Jabatan <span class="req">*</span></label>
                    <input id="jabatan" v-model="form.jabatan" class="input" required maxlength="120" placeholder="Contoh: Kepala Biro Perencanaan">
                    <p v-if="form.errors.jabatan" class="error-text">{{ form.errors.jabatan }}</p>
                </div>
            </div>

            <hr class="divider">

            <div class="form-section"><span class="section-icon"><Icon name="shield" :size="14" /></span> Tampilan di agenda</div>
            <div class="grid-2">
                <div class="field">
                    <label for="urutan">Urutan tampil <span class="req">*</span></label>
                    <input id="urutan" v-model="form.urutan" class="input" type="number" min="0" max="999" required>
                    <p v-if="form.errors.urutan" class="error-text">{{ form.errors.urutan }}</p>
                </div>
                <div class="field">
                    <label for="aktif">Status <span class="req">*</span></label>
                    <select id="aktif" v-model="form.aktif" class="input">
                        <option :value="true">Tampil</option>
                        <option :value="false">Disembunyikan</option>
                    </select>
                    <p v-if="form.errors.aktif" class="error-text">{{ form.errors.aktif }}</p>
                </div>
            </div>

            <p class="info-box">
                <Icon name="info" :size="14" />
                <span><b>Urutan tampil</b> mengatur susunan pegawai di filter dan ringkasan agenda, angka kecil tampil lebih dulu. Pegawai yang <b>Disembunyikan</b> tidak muncul di daftar agenda, tetapi datanya tetap tersimpan.</span>
            </p>

            <div class="form-actions ruled">
                <Link v-if="editing" class="btn btn-ghost" :href="route('pejabat.index')">Batal</Link>
                <Link v-else class="back" :href="route('pejabat.index')">&larr; Batal</Link>
                <button class="btn" :class="{ 'btn-amber': editing }" type="submit" :disabled="form.processing">
                    <Icon :name="editing ? 'check' : 'plus'" :size="16" /> {{ editing ? 'Simpan Perubahan' : 'Simpan Pegawai' }}
                </button>
            </div>
        </div>
    </form>

    <p class="foot-note">{{ editing ? 'Pastikan nama dan jabatan sesuai sebelum menyimpan.' : 'Sebelum simpan, pastikan nama dan jabatan sudah benar, ya.' }}</p>
</template>
