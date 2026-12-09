import { ref } from 'vue';
import { router, useForm } from '@inertiajs/vue3';

/**
 * Pola modal tambah/ubah/hapus yang dipakai halaman Pejabat dan Pengguna.
 * `fields(item)` mengembalikan nilai awal form (item kosong = tambah baru).
 * `resource` adalah awalan nama route, mis. "pejabat" untuk pejabat.store/update/destroy.
 */
export function useCrudModal(fields, resource) {
    const open = ref(false);
    const editingId = ref(null);
    const form = useForm(fields());

    const buka = (item = null) => {
        form.clearErrors();
        form.defaults(fields(item)).reset();
        editingId.value = item?.id ?? null;
        open.value = true;
    };

    const simpan = () => {
        const options = { preserveScroll: true, onSuccess: () => { open.value = false; } };
        if (editingId.value) form.put(route(`${resource}.update`, editingId.value), options);
        else form.post(route(`${resource}.store`), options);
    };

    const hapus = (item, pertanyaan) => {
        if (confirm(pertanyaan)) router.delete(route(`${resource}.destroy`, item.id), { preserveScroll: true });
    };

    return { open, editingId, form, buka, simpan, hapus };
}
