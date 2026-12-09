<script setup>
import { computed, ref } from 'vue';
import { Head, router } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import Icon from '@/Components/Icon.vue';

defineOptions({ layout: AppLayout });

const props = defineProps({
    tanggal: String,
    agendas: Array,
    pejabat: Array,
    editableIds: Array,
});

// ---------- Tanggal ----------
const toIso = (d) => `${d.getFullYear()}-${String(d.getMonth() + 1).padStart(2, '0')}-${String(d.getDate()).padStart(2, '0')}`;
const dateObj = computed(() => new Date(`${props.tanggal}T00:00:00`));
const judulTanggal = computed(() => dateObj.value.toLocaleDateString('id-ID', { weekday: 'long', day: 'numeric', month: 'long', year: 'numeric' }));

const pergi = (tanggal) => router.get(route('agenda.index'), { tanggal }, {
    preserveScroll: true, preserveState: true, only: ['tanggal', 'agendas'],
});
const geser = (hari) => {
    const d = new Date(dateObj.value);
    d.setDate(d.getDate() + hari);
    pergi(toIso(d));
};

// ---------- Filter (di sisi browser, karena data satu hari kecil) ----------
const cari = ref('');
const pegawaiId = ref('');

const tersaring = computed(() => {
    const kata = cari.value.trim().toLowerCase();
    return props.agendas.filter((a) => (
        (!pegawaiId.value || a.pejabat_id === pegawaiId.value)
        && `${a.kegiatan} ${a.lokasi ?? ''}`.toLowerCase().includes(kata)
    ));
});

const reset = () => {
    cari.value = '';
    pegawaiId.value = '';
    if (props.tanggal !== toIso(new Date())) pergi(toIso(new Date()));
};

// ---------- Ringkasan posisi pegawai pada tanggal ini ----------
const statusPegawai = (id) => {
    const milik = props.agendas.filter((a) => a.pejabat_id === id);
    if (!milik.length) return 'kosong';
    return milik.some((a) => !a.di_kantor) ? 'luar' : 'dalam';
};
const hitung = (status) => props.pejabat.filter((p) => statusPegawai(p.id) === status).length;

const jam = (t) => (t ? t.slice(0, 5) : '');
const bisaEdit = (pejabatId) => props.editableIds.includes(pejabatId);
const pegawaiEditable = computed(() => props.pejabat.filter((p) => bisaEdit(p.id)));

// ---------- Tambah/ubah (halaman Agenda/Form) ----------
const menuBaru = ref(false);
const baru = (posisi) => router.get(route('agenda.create'), { tanggal: props.tanggal, posisi });
const ubah = (agenda) => router.get(route('agenda.edit', agenda.id));

const hapus = (agenda) => {
    if (confirm(`Hapus agenda "${agenda.kegiatan}"?`)) {
        router.delete(route('agenda.destroy', agenda.id), { preserveScroll: true });
    }
};
</script>

<template>
    <Head title="Agenda" />

    <section class="card">
        <div class="card-head">
            <div>
                <h2 class="card-title">Agenda</h2>
                <p class="card-sub">{{ judulTanggal }}. Siapa di kantor dan siapa di luar kantor, lengkap dengan kegiatannya.</p>
            </div>
            <span class="count-pill">{{ tersaring.length }} dari {{ agendas.length }} agenda</span>
        </div>

        <div class="summary">
            <span class="chip chip-dalam">{{ hitung('dalam') }} pegawai di kantor</span>
            <span class="chip chip-luar">{{ hitung('luar') }} ada agenda luar kantor</span>
            <span class="chip chip-kosong">{{ hitung('kosong') }} belum ada agenda</span>
        </div>

        <div class="filters">
            <div class="field">
                <label for="cari">Uraian kegiatan</label>
                <input id="cari" v-model="cari" class="input" placeholder="Ketik uraian kegiatan...">
            </div>
            <div class="field">
                <label for="filter-pegawai">Pegawai</label>
                <select id="filter-pegawai" v-model="pegawaiId" class="input">
                    <option value="">Semua pegawai</option>
                    <option v-for="p in pejabat" :key="p.id" :value="p.id">{{ p.nama }}</option>
                </select>
            </div>
            <div class="field">
                <label for="tanggal">Tanggal</label>
                <div class="date-field">
                    <button class="btn btn-ghost btn-icon" type="button" aria-label="Hari sebelumnya" @click="geser(-1)"><Icon name="left" :size="18" /></button>
                    <input id="tanggal" class="input" type="date" :value="tanggal" @change="$event.target.value && pergi($event.target.value)">
                    <button class="btn btn-ghost btn-icon" type="button" aria-label="Hari berikutnya" @click="geser(1)"><Icon name="right" :size="18" /></button>
                </div>
            </div>
            <button class="link-btn" type="button" @click="reset">Reset</button>

            <div v-if="pegawaiEditable.length" class="menu-wrap">
                <button class="btn" type="button" :aria-expanded="menuBaru" @click="menuBaru = !menuBaru">
                    <Icon name="plus" :size="16" /> Agenda Baru <Icon name="down" :size="16" />
                </button>
                <template v-if="menuBaru">
                    <div class="menu-overlay" @click="menuBaru = false"></div>
                    <div class="menu">
                        <button type="button" @click="baru('kantor')">
                            <strong>Di Kantor</strong><span>Kegiatan di lingkungan kantor</span>
                        </button>
                        <button type="button" @click="baru('luar')">
                            <strong>Luar Kantor</strong><span>Kegiatan di luar kantor, lokasi wajib diisi</span>
                        </button>
                    </div>
                </template>
            </div>
        </div>

        <div class="list-wrap">
            <table class="list">
                <thead>
                    <tr><th>No</th><th>Uraian kegiatan</th><th>Pegawai</th><th>Waktu</th><th>Lokasi</th><th>Posisi</th><th v-if="pegawaiEditable.length">Aksi</th></tr>
                </thead>
                <tbody>
                    <tr v-for="(a, i) in tersaring" :key="a.id">
                        <td class="no">{{ i + 1 }}</td>
                        <td class="judul">{{ a.kegiatan }}</td>
                        <td><div class="judul">{{ a.pejabat.nama }}</div><div class="sub">{{ a.pejabat.jabatan }}</div></td>
                        <td class="waktu">{{ jam(a.jam_mulai) }}<template v-if="a.jam_selesai"> - {{ jam(a.jam_selesai) }}</template></td>
                        <td>{{ a.lokasi || '-' }}</td>
                        <td><span class="chip" :class="a.di_kantor ? 'chip-dalam' : 'chip-luar'">{{ a.di_kantor ? 'Di kantor' : 'Luar kantor' }}</span></td>
                        <td v-if="pegawaiEditable.length" class="aksi">
                            <div v-if="bisaEdit(a.pejabat_id)" class="aksi-stack">
                                <button class="btn btn-ghost btn-sm" type="button" @click="ubah(a)"><Icon class="ic-edit" name="edit" :size="14" /> Ubah</button>
                                <button class="btn btn-danger btn-sm" type="button" @click="hapus(a)"><Icon name="trash" :size="14" /> Hapus</button>
                            </div>
                        </td>
                    </tr>
                    <tr v-if="!tersaring.length">
                        <td :colspan="pegawaiEditable.length ? 7 : 6" class="empty-row">
                            {{ agendas.length ? 'Tidak ada agenda yang cocok dengan filter.' : 'Belum ada agenda pada tanggal ini.' }}
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </section>
</template>
