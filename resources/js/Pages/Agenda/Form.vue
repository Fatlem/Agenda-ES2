<script setup>
import { computed, ref } from 'vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import Icon from '@/Components/Icon.vue';

defineOptions({ layout: AppLayout });

const props = defineProps({
    tanggal: String,
    agenda: Object,
    diKantor: Boolean,
    pegawai: Array,
});

const editing = !!props.agenda;
const jam = (t) => (t ? t.slice(0, 5) : '');

const form = useForm({
    pejabat_ids: editing ? [props.agenda.pejabat_id] : (props.pegawai.length === 1 ? [props.pegawai[0].id] : []),
    tanggal: props.tanggal,
    jam_mulai: jam(props.agenda?.jam_mulai) || '08:00',
    jam_selesai: jam(props.agenda?.jam_selesai),
    kegiatan: props.agenda?.kegiatan ?? '',
    lokasi: props.agenda?.lokasi ?? '',
    di_kantor: props.diKantor,
}).transform((data) => ({
    ...data,
    jam_selesai: data.jam_selesai || null,
    lokasi: data.lokasi || null,
    ...(editing ? { pejabat_id: data.pejabat_ids[0] } : {}),
}));

// ---------- Peserta ----------
const cari = ref('');
const tersaring = computed(() => {
    const kata = cari.value.trim().toLowerCase();
    return props.pegawai.filter((p) => `${p.nama} ${p.jabatan}`.toLowerCase().includes(kata));
});
const terpilih = (id) => form.pejabat_ids.includes(id);
const semuaTerpilih = computed(() => tersaring.value.length > 0 && tersaring.value.every((p) => terpilih(p.id)));

const pilih = (id, centang) => {
    if (editing) form.pejabat_ids = [id]; // ubah agenda hanya untuk satu pegawai
    else form.pejabat_ids = centang ? [...form.pejabat_ids, id] : form.pejabat_ids.filter((x) => x !== id);
};
const pilihSemua = (centang) => {
    const idTersaring = tersaring.value.map((p) => p.id);
    const lain = form.pejabat_ids.filter((id) => !idTersaring.includes(id));
    form.pejabat_ids = centang ? [...lain, ...idTersaring] : lain;
};

const simpan = () => {
    if (editing) form.put(route('agenda.update', props.agenda.id));
    else form.post(route('agenda.store'));
};
</script>

<template>
    <Head :title="editing ? 'Ubah Agenda' : 'Buat Agenda Baru'" />

    <form @submit.prevent="simpan">
        <div class="form-grid">
            <section class="card">
                <div class="panel-head">
                    <span class="panel-icon"><Icon name="pegawai" /></span>
                    <h2 class="panel-title">Peserta</h2>
                    <span class="count-pill">{{ form.pejabat_ids.length }} dipilih</span>
                </div>

                <input v-model="cari" class="input" type="search" placeholder="Cari nama..." aria-label="Cari nama pegawai">

                <div v-if="!editing && pegawai.length > 1" class="people-tools">
                    <span>Satu agenda bisa dibuat untuk beberapa pegawai sekaligus.</span>
                    <label>
                        <input type="checkbox" :checked="semuaTerpilih" @change="pilihSemua($event.target.checked)"> Pilih semua
                    </label>
                </div>

                <div class="people-list">
                    <label v-for="p in tersaring" :key="p.id" class="person">
                        <input :type="editing ? 'radio' : 'checkbox'" name="peserta" :checked="terpilih(p.id)"
                               @change="pilih(p.id, $event.target.checked)">
                        <div><strong>{{ p.nama }}</strong><span>{{ p.jabatan }}</span></div>
                    </label>
                    <p v-if="!tersaring.length" class="empty-row">Tidak ada pegawai yang cocok.</p>
                </div>
                <p v-if="form.errors.pejabat_ids || form.errors.pejabat_id" class="error-text">
                    {{ form.errors.pejabat_ids || form.errors.pejabat_id }}
                </p>
            </section>

            <section class="card">
                <div class="panel-head">
                    <span class="panel-icon"><Icon name="calendar" /></span>
                    <div>
                        <h2 class="panel-title">Informasi Agenda</h2>
                        <p class="panel-sub">Isi kegiatan, waktu, dan lokasinya supaya posisi pegawai terlihat jelas.</p>
                    </div>
                </div>

                <div class="form-stack">
                    <div class="field">
                        <span class="label">Jenis agenda *</span>
                        <div class="option-grid">
                            <label class="option-card">
                                <input v-model="form.di_kantor" type="radio" name="jenis" :value="true">
                                <div><strong>Di Kantor</strong><span>Kegiatan di lingkungan kantor.</span></div>
                            </label>
                            <label class="option-card">
                                <input v-model="form.di_kantor" type="radio" name="jenis" :value="false">
                                <div><strong>Luar Kantor</strong><span>Kegiatan di luar kantor, lokasi wajib diisi.</span></div>
                            </label>
                        </div>
                    </div>

                    <div class="field">
                        <label for="kegiatan">Uraian Kegiatan *</label>
                        <input id="kegiatan" v-model="form.kegiatan" class="input" required maxlength="200" placeholder="Rapat koordinasi program tahunan" autofocus>
                        <p v-if="form.errors.kegiatan" class="error-text">{{ form.errors.kegiatan }}</p>
                    </div>

                    <div class="grid-3">
                        <div class="field">
                            <label for="tanggal">Tanggal *</label>
                            <input id="tanggal" v-model="form.tanggal" class="input" type="date" required>
                            <p v-if="form.errors.tanggal" class="error-text">{{ form.errors.tanggal }}</p>
                        </div>
                        <div class="field">
                            <label for="mulai">Jam Mulai *</label>
                            <input id="mulai" v-model="form.jam_mulai" class="input" type="time" required>
                            <p v-if="form.errors.jam_mulai" class="error-text">{{ form.errors.jam_mulai }}</p>
                        </div>
                        <div class="field">
                            <label for="selesai">Jam Selesai</label>
                            <input id="selesai" v-model="form.jam_selesai" class="input" type="time">
                            <p v-if="form.errors.jam_selesai" class="error-text">{{ form.errors.jam_selesai }}</p>
                        </div>
                    </div>

                    <div class="field">
                        <label for="lokasi">{{ form.di_kantor ? 'Lokasi (opsional)' : 'Lokasi *' }}</label>
                        <input id="lokasi" v-model="form.lokasi" class="input" maxlength="150" :required="!form.di_kantor"
                               :placeholder="form.di_kantor ? 'Mis. Ruang rapat lantai 3' : 'Mis. Kementerian Keuangan, Jakarta'">
                        <p v-if="form.errors.lokasi" class="error-text">{{ form.errors.lokasi }}</p>
                    </div>
                </div>
            </section>
        </div>

        <div class="form-actions">
            <Link class="back" :href="route('agenda.index', { tanggal })">&larr; Batal</Link>
            <button class="btn" type="submit" :disabled="form.processing">
                {{ editing ? 'Simpan Perubahan' : 'Simpan Agenda' }} <Icon name="right" :size="16" />
            </button>
        </div>
    </form>
</template>
