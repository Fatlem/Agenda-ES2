<script setup>
import { computed, onMounted, onUnmounted, reactive, ref, watch } from 'vue';
import { Link, router, usePage } from '@inertiajs/vue3';
import Icon from '@/Components/Icon.vue';

const page = usePage();
const user = computed(() => page.props.auth.user);
const initials = computed(() => user.value.name.split(' ').slice(0, 2).map((w) => w[0]).join('').toUpperCase());
const roleLabel = computed(() => ({ admin: 'Admin', sekretaris: 'Sekretaris', pimpinan: 'Pimpinan' })[user.value.role]);

const sections = computed(() => [
    {
        key: 'jadwal', title: 'Jadwal',
        items: [{ label: 'Agenda', path: 'agenda', icon: 'calendar', titles: { index: 'Daftar Agenda Harian', create: 'Buat Agenda Baru', edit: 'Ubah Agenda' } }],
    },
    {
        key: 'master', title: 'Master data', show: user.value.role === 'admin',
        items: [
            { label: 'Pegawai', path: 'pejabat', icon: 'pegawai', titles: { index: 'Daftar Pegawai', create: 'Tambah Pegawai', edit: 'Edit Pegawai' } },
            { label: 'User Manajemen', path: 'pengguna', icon: 'shield', titles: { index: 'Daftar User Manajemen', create: 'Tambah User Baru', edit: 'Edit Data User' } },
        ],
    },
].filter((s) => s.show !== false));

// Bagian aktif diambil dari URL, mis. "/agenda?tanggal=..." menjadi "agenda".
const current = computed(() => page.url.split('?')[0].split('/')[1]);
const judul = computed(() => {
    const path = page.url.split('?')[0];
    const halaman = path.endsWith('/create') ? 'create' : path.endsWith('/edit') ? 'edit' : 'index';
    const item = sections.value.flatMap((s) => s.items).find((i) => i.path === current.value);
    return item?.titles[halaman];
});

const closed = reactive({});

// Sidebar: tombol bulat di tepi menutup/membuka (diingat), hamburger membuka laci di layar kecil.
const readCollapsed = () => {
    try { return localStorage.getItem('sidebar-collapsed') === '1'; } catch { return false; }
};
const collapsed = ref(readCollapsed());
const drawerOpen = ref(false);

const toggleCollapsed = () => {
    collapsed.value = !collapsed.value;
    try { localStorage.setItem('sidebar-collapsed', collapsed.value ? '1' : '0'); } catch { /* abaikan */ }
};
router.on('navigate', () => { drawerOpen.value = false; });

// Tawarkan pasang aplikasi (PWA) bila browser mendukung.
const installEvent = ref(null);
const onInstallable = (e) => { e.preventDefault(); installEvent.value = e; };
onMounted(() => window.addEventListener('beforeinstallprompt', onInstallable));
onUnmounted(() => window.removeEventListener('beforeinstallprompt', onInstallable));
const pasang = async () => {
    await installEvent.value.prompt();
    installEvent.value = null;
};

// Notifikasi hasil tambah, ubah, dan hapus. Setiap pesan dari server membawa id unik.
const toast = ref(null);
let toastTimer;
watch(() => page.props.flash?.id, () => {
    if (!page.props.flash) return;
    toast.value = page.props.flash;
    clearTimeout(toastTimer);
    toastTimer = setTimeout(() => { toast.value = null; }, 4000);
}, { immediate: true });

const logout = () => router.post(route('logout'));
</script>

<template>
    <div class="shell" :class="{ 'is-collapsed': collapsed, 'drawer-open': drawerOpen }">
        <aside class="sidebar" aria-label="Menu utama">
            <button class="edge-toggle" type="button" aria-label="Buka atau tutup sidebar" @click="toggleCollapsed">
                <Icon name="left" :size="16" />
            </button>

            <div class="sidebar-scroll">
                <div class="profile-card">
                    <div class="avatar">{{ initials }}</div>
                    <div class="profile-text">
                        <div class="profile-name">{{ user.name }}</div>
                        <div class="profile-role">{{ roleLabel }}</div>
                    </div>
                </div>


                <nav v-for="section in sections" :key="section.key" class="nav-section">
                    <button class="section-toggle" :class="{ closed: closed[section.key] }" type="button"
                            @click="closed[section.key] = !closed[section.key]">
                        <span>{{ section.title }}</span><span class="section-line"></span><Icon name="down" :size="16" />
                    </button>
                    <template v-if="!closed[section.key]">
                        <Link v-for="item in section.items" :key="item.path" :href="route(`${item.path}.index`)"
                              class="nav-link" :class="{ active: current === item.path }" :title="item.label">
                            <span class="nav-icon"><Icon :name="item.icon" :size="18" /></span>
                            <span class="nav-label">{{ item.label }}</span>
                        </Link>
                    </template>
                </nav>
            </div>

            <div class="sidebar-foot">
                <button class="nav-link" type="button" title="Keluar" @click="logout">
                    <span class="nav-icon"><Icon name="logout" :size="18" /></span>
                    <span class="nav-label">Keluar</span>
                </button>
            </div>
        </aside>
        <div class="backdrop" @click="drawerOpen = false"></div>

        <div class="main">
            <header class="topbar">
                <button class="toggle-btn" type="button" aria-label="Buka menu" @click="drawerOpen = !drawerOpen">
                    <Icon name="menu" />
                </button>
                <div class="brand">
                    <img class="brand-mark" src="/images/logoheader.png" alt="Logo">
                </div>
                <button v-if="installEvent" class="pill-btn" type="button" @click="pasang">
                    <Icon name="install" :size="14" /> Pasang
                </button>
            </header>
            <div class="title-bar"><h1>{{ judul }}</h1></div>
            <main class="content">
                <slot />
            </main>
        </div>

        <Transition name="toast">
            <div v-if="toast" class="toast" :class="`toast-${toast.type}`" role="status" aria-live="polite">
                <span class="toast-icon"><Icon :name="toast.type === 'error' ? 'alert' : 'check'" :size="16" /></span>
                <div class="toast-body">
                    <strong>{{ toast.type === 'error' ? 'Gagal' : 'Berhasil' }}</strong>
                    <p>{{ toast.message }}</p>
                </div>
                <button class="toast-close" type="button" aria-label="Tutup notifikasi" @click="toast = null"><Icon name="close" :size="14" /></button>
            </div>
        </Transition>
    </div>
</template>
