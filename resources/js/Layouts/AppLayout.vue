<script setup>
import { computed, ref, watch } from 'vue';
import { Link, router, usePage } from '@inertiajs/vue3';
import Icon from '@/Components/Icon.vue';

const page = usePage();
const user = computed(() => page.props.auth.user);
const isAdmin = computed(() => user.value.role === 'admin');
const roleLabel = computed(() => ({ admin: 'Admin', sekretaris: 'Sekretaris', pimpinan: 'Pimpinan' })[user.value.role]);

const menu = computed(() => [
    { label: 'Agenda', section: 'agenda', icon: 'calendar', show: true },
    { label: 'Pejabat', section: 'pejabat', icon: 'person', show: isAdmin.value },
    { label: 'Pengguna', section: 'pengguna', icon: 'people', show: isAdmin.value },
].filter((item) => item.show));

// Bagian aktif diambil dari URL, mis. "/agenda?tanggal=..." menjadi "agenda".
const section = computed(() => page.url.split('?')[0].split('/')[1]);
const judul = computed(() => menu.value.find((item) => item.section === section.value)?.label);

// Sidebar: tutup/buka di desktop (diingat), laci geser di layar kecil.
const readCollapsed = () => {
    try { return localStorage.getItem('sidebar-collapsed') === '1'; } catch { return false; }
};
const collapsed = ref(readCollapsed());
const drawerOpen = ref(false);

const toggle = () => {
    if (window.matchMedia('(min-width: 1024px)').matches) {
        collapsed.value = !collapsed.value;
        try { localStorage.setItem('sidebar-collapsed', collapsed.value ? '1' : '0'); } catch { /* abaikan */ }
    } else {
        drawerOpen.value = !drawerOpen.value;
    }
};

router.on('navigate', () => { drawerOpen.value = false; });

const toast = ref('');
let toastTimer;
watch(() => page.props.flash, (message) => {
    if (!message) return;
    toast.value = message;
    clearTimeout(toastTimer);
    toastTimer = setTimeout(() => { toast.value = ''; }, 3000);
}, { immediate: true });

const logout = () => router.post(route('logout'));
</script>

<template>
    <div class="shell" :class="{ 'is-collapsed': collapsed, 'drawer-open': drawerOpen }">
        <aside class="sidebar" aria-label="Menu utama">
            <div class="sidebar-head">
                <img class="brand-mark" src="/icons/icon-192.png" alt="">
                <span class="brand-name">Agenda Pimpinan</span>
            </div>

            <nav class="nav">
                <Link v-for="item in menu" :key="item.section" :href="route(`${item.section}.index`)"
                      class="nav-link" :class="{ active: section === item.section }"
                      :title="item.label">
                    <Icon :name="item.icon" />
                    <span class="nav-label">{{ item.label }}</span>
                </Link>
            </nav>

            <div class="sidebar-foot">
                <div class="user-box">
                    <div class="user-name">{{ user.name }}</div>
                    <div class="user-role">{{ roleLabel }}</div>
                </div>
                <button class="nav-link" type="button" title="Keluar" @click="logout">
                    <Icon name="logout" />
                    <span class="nav-label">Keluar</span>
                </button>
            </div>
        </aside>
        <div class="backdrop" @click="drawerOpen = false"></div>

        <div class="main">
            <header class="topbar">
                <button class="toggle-btn" type="button" aria-label="Buka atau tutup menu" @click="toggle">
                    <Icon name="menu" />
                </button>
                <h1>{{ judul }}</h1>
            </header>
            <main class="content">
                <slot />
            </main>
        </div>

        <div v-if="toast" class="toast" role="status">{{ toast }}</div>
    </div>
</template>
