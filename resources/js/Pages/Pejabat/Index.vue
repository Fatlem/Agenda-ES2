<script setup>
import { computed, ref } from 'vue';
import { Head, Link, router } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import Icon from '@/Components/Icon.vue';

defineOptions({ layout: AppLayout });
const props = defineProps({ pejabat: Array });

const hapus = (p) => {
    if (confirm(`Hapus ${p.nama}? Semua agendanya ikut terhapus.`)) {
        router.delete(route('pejabat.destroy', p.id), { preserveScroll: true });
    }
};

// ---------- Filter ----------
const cari = ref('');
const jabatan = ref('');
const status = ref('');

const tersaring = computed(() => {
    const nama = cari.value.trim().toLowerCase();
    const jbt = jabatan.value.trim().toLowerCase();
    return props.pejabat.filter((p) => (
        p.nama.toLowerCase().includes(nama)
        && p.jabatan.toLowerCase().includes(jbt)
        && (!status.value || (status.value === 'tampil') === !!p.aktif)
    ));
});
const jumlah = computed(() => (
    tersaring.value.length === props.pejabat.length
        ? `${props.pejabat.length} pegawai`
        : `${tersaring.value.length} dari ${props.pejabat.length} pegawai`
));
const reset = () => { cari.value = ''; jabatan.value = ''; status.value = ''; };
</script>

<template>
    <Head title="Pegawai" />

    <section class="card">
        <div class="card-head">
            <div>
                <h2 class="card-title">Pegawai</h2>
                <p class="card-sub">Karo dan Inspektur yang agendanya dipantau. Urutan tampil mengatur susunan di papan agenda.</p>
            </div>
            <span class="count-pill">{{ jumlah }}</span>
        </div>

        <div class="filters">
            <div class="field">
                <label for="cari">Nama</label>
                <input id="cari" v-model="cari" class="input" placeholder="Cari nama...">
            </div>
            <div class="field">
                <label for="jabatan">Jabatan</label>
                <input id="jabatan" v-model="jabatan" class="input" placeholder="Ketik jabatan...">
            </div>
            <div class="field">
                <label for="status">Status</label>
                <select id="status" v-model="status" class="input">
                    <option value="">Semua status</option>
                    <option value="tampil">Tampil</option>
                    <option value="sembunyi">Disembunyikan</option>
                </select>
            </div>
            <button class="link-btn" type="button" @click="reset">Reset</button>
            <Link class="btn push" :href="route('pejabat.create')"><Icon name="plus" :size="16" /> Pegawai Baru</Link>
        </div>

        <div class="list-wrap">
            <table class="list">
                <thead>
                    <tr><th>No</th><th>Nama</th><th>Jabatan</th><th>Status</th><th class="right">Aksi</th></tr>
                </thead>
                <tbody>
                    <tr v-for="(p, i) in tersaring" :key="p.id">
                        <td class="no">{{ i + 1 }}</td>
                        <td class="judul">{{ p.nama }}</td>
                        <td>{{ p.jabatan }}</td>
                        <td><span class="chip" :class="p.aktif ? 'chip-dalam' : 'chip-kosong'">{{ p.aktif ? 'Tampil' : 'Disembunyikan' }}</span></td>
                        <td>
                            <div class="aksi-row">
                                <Link class="btn btn-ghost btn-sm" :href="route('pejabat.edit', p.id)"><Icon class="ic-edit" name="edit" :size="14" /> Ubah</Link>
                                <button class="btn btn-danger btn-sm" type="button" @click="hapus(p)"><Icon name="trash" :size="14" /> Hapus</button>
                            </div>
                        </td>
                    </tr>
                    <tr v-if="!tersaring.length">
                        <td colspan="5" class="empty-row">{{ pejabat.length ? 'Tidak ada pegawai yang cocok dengan filter.' : 'Belum ada pegawai.' }}</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </section>
</template>
