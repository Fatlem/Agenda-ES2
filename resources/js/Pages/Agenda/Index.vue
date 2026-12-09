<script setup>
import { computed, ref } from 'vue';
import { Head, router, useForm } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import Icon from '@/Components/Icon.vue';
import Modal from '@/Components/Modal.vue';

defineOptions({ layout: AppLayout });

const props = defineProps({
    tanggal: String,
    pejabat: Array,
    editableIds: Array,
});

const toIso = (d) => `${d.getFullYear()}-${String(d.getMonth() + 1).padStart(2, '0')}-${String(d.getDate()).padStart(2, '0')}`;
const dateObj = computed(() => new Date(`${props.tanggal}T00:00:00`));
const judulTanggal = computed(() => dateObj.value.toLocaleDateString('id-ID', { weekday: 'long', day: 'numeric', month: 'long', year: 'numeric' }));
const isToday = computed(() => props.tanggal === toIso(new Date()));

const pergi = (tanggal) => router.get(route('agenda.index'), { tanggal }, {
    preserveScroll: true, preserveState: true, only: ['tanggal', 'pejabat'],
});
const geser = (hari) => {
    const d = new Date(dateObj.value);
    d.setDate(d.getDate() + hari);
    pergi(toIso(d));
};

const jam = (t) => (t ? t.slice(0, 5) : '');
const status = (p) => (!p.agendas.length ? 'kosong' : p.agendas.some((a) => !a.di_kantor) ? 'luar' : 'dalam');
const statusLabel = { dalam: 'Di kantor', luar: 'Ada agenda luar kantor', kosong: 'Belum ada agenda' };
const hitung = (s) => props.pejabat.filter((p) => status(p) === s).length;

const bisaEdit = (id) => props.editableIds.includes(id);
const pejabatEditable = computed(() => props.pejabat.filter((p) => bisaEdit(p.id)));

// Form tambah/ubah agenda
const open = ref(false);
const form = useForm({
    id: null, pejabat_id: '', tanggal: '', jam_mulai: '', jam_selesai: '',
    kegiatan: '', lokasi: '', di_kantor: true,
}).transform(({ id, ...data }) => ({
    ...data, jam_selesai: data.jam_selesai || null, lokasi: data.lokasi || null,
}));

const buka = (pejabatId, agenda = null) => {
    form.clearErrors();
    form.defaults({
        id: agenda?.id ?? null,
        pejabat_id: pejabatId,
        tanggal: props.tanggal,
        jam_mulai: jam(agenda?.jam_mulai) || '08:00',
        jam_selesai: jam(agenda?.jam_selesai),
        kegiatan: agenda?.kegiatan ?? '',
        lokasi: agenda?.lokasi ?? '',
        di_kantor: agenda ? !!agenda.di_kantor : true,
    }).reset();
    open.value = true;
};

const simpan = () => {
    const options = { preserveScroll: true, onSuccess: () => { open.value = false; } };
    if (form.id) form.put(route('agenda.update', form.id), options);
    else form.post(route('agenda.store'), options);
};

const hapus = (agenda) => {
    if (confirm(`Hapus agenda "${agenda.kegiatan}"?`)) {
        router.delete(route('agenda.destroy', agenda.id), { preserveScroll: true });
    }
};
</script>

<template>
    <Head title="Agenda" />

    <div class="date-bar">
        <button class="btn btn-ghost btn-icon" type="button" aria-label="Hari sebelumnya" @click="geser(-1)"><Icon name="left" /></button>
        <input class="input" type="date" :value="tanggal" aria-label="Pilih tanggal" @change="pergi($event.target.value)">
        <button class="btn btn-ghost btn-icon" type="button" aria-label="Hari berikutnya" @click="geser(1)"><Icon name="right" /></button>
        <button v-if="!isToday" class="btn btn-ghost" type="button" @click="pergi(toIso(new Date()))">Hari ini</button>
    </div>

    <p class="date-title">{{ judulTanggal }}</p>
    <div class="summary">
        <span class="chip chip-dalam">{{ hitung('dalam') }} di kantor</span>
        <span class="chip chip-luar">{{ hitung('luar') }} ada agenda luar kantor</span>
        <span class="chip chip-kosong">{{ hitung('kosong') }} belum ada agenda</span>
    </div>

    <div class="board">
        <div v-for="p in pejabat" :key="p.id" class="row">
            <div class="row-who">
                <div>
                    <div class="nama">{{ p.nama }}</div>
                    <div class="jabatan">{{ p.jabatan }}</div>
                </div>
                <span class="chip" :class="`chip-${status(p)}`">{{ statusLabel[status(p)] }}</span>
                <button v-if="bisaEdit(p.id)" class="btn btn-ghost btn-sm" type="button" @click="buka(p.id)">
                    <Icon name="plus" :size="16" /> Tambah agenda
                </button>
            </div>

            <div class="row-agenda">
                <p v-if="!p.agendas.length" class="empty-row">Belum ada agenda pada hari ini.</p>
                <div v-for="a in p.agendas" :key="a.id" class="agenda-item">
                    <div class="agenda-time">{{ jam(a.jam_mulai) }}<template v-if="a.jam_selesai"> - {{ jam(a.jam_selesai) }}</template></div>
                    <div>
                        <div class="agenda-title">{{ a.kegiatan }}</div>
                        <div class="agenda-place" :class="{ luar: !a.di_kantor }">
                            {{ a.di_kantor ? 'Di kantor' : 'Luar kantor' }}<template v-if="a.lokasi">, {{ a.lokasi }}</template>
                        </div>
                    </div>
                    <div v-if="bisaEdit(p.id)" class="agenda-actions">
                        <button class="btn btn-ghost btn-icon" type="button" :aria-label="`Ubah ${a.kegiatan}`" @click="buka(p.id, a)"><Icon name="edit" :size="16" /></button>
                        <button class="btn btn-danger btn-icon" type="button" :aria-label="`Hapus ${a.kegiatan}`" @click="hapus(a)"><Icon name="trash" :size="16" /></button>
                    </div>
                </div>
            </div>
        </div>
        <p v-if="!pejabat.length" class="empty-row" style="padding:20px">Belum ada pejabat. Admin bisa menambahkannya di menu Pejabat.</p>
    </div>

    <Modal v-if="open" @close="open = false">
        <h2>{{ form.id ? 'Ubah agenda' : 'Tambah agenda' }}</h2>
        <form style="display:grid;gap:16px" @submit.prevent="simpan">
            <div class="field">
                <label for="pejabat">Pejabat</label>
                <select id="pejabat" v-model="form.pejabat_id" class="input" required>
                    <option v-for="p in pejabatEditable" :key="p.id" :value="p.id">{{ p.nama }}</option>
                </select>
                <p v-if="form.errors.pejabat_id" class="error-text">{{ form.errors.pejabat_id }}</p>
            </div>

            <div class="field">
                <label for="kegiatan">Kegiatan</label>
                <input id="kegiatan" v-model="form.kegiatan" class="input" required maxlength="200" autofocus>
                <p v-if="form.errors.kegiatan" class="error-text">{{ form.errors.kegiatan }}</p>
            </div>

            <div class="row-2">
                <div class="field">
                    <label for="mulai">Mulai</label>
                    <input id="mulai" v-model="form.jam_mulai" class="input" type="time" required>
                    <p v-if="form.errors.jam_mulai" class="error-text">{{ form.errors.jam_mulai }}</p>
                </div>
                <div class="field">
                    <label for="selesai">Selesai (opsional)</label>
                    <input id="selesai" v-model="form.jam_selesai" class="input" type="time">
                    <p v-if="form.errors.jam_selesai" class="error-text">{{ form.errors.jam_selesai }}</p>
                </div>
            </div>

            <div class="field">
                <span class="label">Posisi</span>
                <div class="segmented">
                    <label><input v-model="form.di_kantor" type="radio" :value="true"><span>Di kantor</span></label>
                    <label><input v-model="form.di_kantor" class="luar" type="radio" :value="false"><span>Luar kantor</span></label>
                </div>
            </div>

            <div class="field">
                <label for="lokasi">Lokasi (opsional)</label>
                <input id="lokasi" v-model="form.lokasi" class="input" maxlength="150">
                <p v-if="form.errors.lokasi" class="error-text">{{ form.errors.lokasi }}</p>
            </div>

            <div class="modal-actions">
                <button class="btn btn-ghost" type="button" @click="open = false">Batal</button>
                <button class="btn" type="submit" :disabled="form.processing">Simpan agenda</button>
            </div>
        </form>
    </Modal>
</template>
