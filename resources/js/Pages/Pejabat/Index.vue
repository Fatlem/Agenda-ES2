<script setup>
import { computed, ref } from 'vue';
import { Head } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import Icon from '@/Components/Icon.vue';
import Modal from '@/Components/Modal.vue';
import { useCrudModal } from '@/Composables/useCrudModal';

defineOptions({ layout: AppLayout });
const props = defineProps({ pejabat: Array });

const { open, editingId, form, buka, simpan, hapus } = useCrudModal((p) => ({
    nama: p?.nama ?? '', jabatan: p?.jabatan ?? '', urutan: p?.urutan ?? 0, aktif: p ? !!p.aktif : true,
}), 'pejabat');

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
            <button class="btn push" type="button" @click="buka()"><Icon name="plus" :size="16" /> Pegawai Baru</button>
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
                                <button class="btn btn-ghost btn-sm" type="button" @click="buka(p)"><Icon class="ic-edit" name="edit" :size="14" /> Ubah</button>
                                <button class="btn btn-danger btn-sm" type="button" @click="hapus(p, `Hapus ${p.nama}? Semua agendanya ikut terhapus.`)"><Icon name="trash" :size="14" /> Hapus</button>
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

    <Modal v-if="open" @close="open = false">
        <h2>{{ editingId ? 'Ubah pegawai' : 'Pegawai baru' }}</h2>
        <form style="display:grid;gap:16px" @submit.prevent="simpan">
            <div class="field">
                <label for="nama">Nama</label>
                <input id="nama" v-model="form.nama" class="input" required autofocus>
                <p v-if="form.errors.nama" class="error-text">{{ form.errors.nama }}</p>
            </div>
            <div class="field">
                <label for="jbt">Jabatan</label>
                <input id="jbt" v-model="form.jabatan" class="input" required>
                <p v-if="form.errors.jabatan" class="error-text">{{ form.errors.jabatan }}</p>
            </div>
            <div class="field">
                <label for="urutan">Urutan tampil</label>
                <input id="urutan" v-model="form.urutan" class="input" type="number" min="0" required>
                <p v-if="form.errors.urutan" class="error-text">{{ form.errors.urutan }}</p>
            </div>
            <label class="check"><input v-model="form.aktif" type="checkbox"> Tampilkan di daftar agenda</label>
            <div class="modal-actions">
                <button class="btn btn-ghost" type="button" @click="open = false">Batal</button>
                <button class="btn" type="submit" :disabled="form.processing">Simpan pegawai</button>
            </div>
        </form>
    </Modal>
</template>
