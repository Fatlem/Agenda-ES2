<script setup>
import { ref } from 'vue';
import { Head, useForm } from '@inertiajs/vue3';

defineProps({ status: String });

const showPassword = ref(false);

const form = useForm({
    email: '',
    password: '',
    remember: false,
});

const submit = () => form.post(route('login'), {
    onFinish: () => form.reset('password'),
});
</script>

<template>
    <Head title="Login" />

    <div class="login-scene">
        <!-- Kubah latar belakang biru muda lebar -->
        <div class="login-dome" aria-hidden="true"></div>

        <!-- Konten utama di tengah -->
        <div class="login-center">
            <header class="login-brand">
                <img src="/images/logoheader.png" alt="Kementerian Koordinator Bidang Pangan Republik Indonesia">
            </header>

            <main class="login-card">
                <h1>Login</h1>
                <p class="login-sub">Masukkan email dan password Anda</p>

                <p v-if="status" class="chip chip-dalam" style="margin: 0 auto 14px;">{{ status }}</p>

                <form class="login-fields" @submit.prevent="submit">
                    <div class="field">
                        <label for="email">Email</label>
                        <div class="input-wrap">
                            <span class="input-icon" aria-hidden="true">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2" />
                                    <circle cx="12" cy="7" r="4" />
                                </svg>
                            </span>
                            <input
                                id="email"
                                v-model="form.email"
                                class="input-box"
                                type="email"
                                placeholder="Masukkan email"
                                required
                                autofocus
                                autocomplete="username"
                            >
                        </div>
                        <p v-if="form.errors.email" class="error-text">{{ form.errors.email }}</p>
                    </div>

                    <div class="field">
                        <label for="password">Password</label>
                        <div class="input-wrap">
                            <span class="input-icon" aria-hidden="true">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <rect width="18" height="11" x="3" y="11" rx="2" ry="2" />
                                    <path d="M7 11V7a5 5 0 0 1 10 0v4" />
                                </svg>
                            </span>
                            <input
                                id="password"
                                v-model="form.password"
                                class="input-box has-trailing"
                                :type="showPassword ? 'text' : 'password'"
                                placeholder="Masukkan password"
                                required
                                autocomplete="current-password"
                            >
                            <button
                                class="eye-btn"
                                type="button"
                                :aria-label="showPassword ? 'Sembunyikan password' : 'Lihat password'"
                                @click="showPassword = !showPassword"
                            >
                                <svg v-if="!showPassword" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M2.062 12.348a1 1 0 0 1 0-.696 10.75 10.75 0 0 1 19.876 0 1 1 0 0 1 0 .696 10.75 10.75 0 0 1-19.876 0" />
                                    <circle cx="12" cy="12" r="3" />
                                </svg>
                                <svg v-else width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M10.733 5.076a10.744 10.744 0 0 1 11.205 6.575 1 1 0 0 1 0 .696 10.747 10.747 0 0 1-1.444 2.49" />
                                    <path d="M14.084 14.158a3 3 0 0 1-4.242-4.242" />
                                    <path d="M17.479 17.499a10.75 10.75 0 0 1-15.417-5.151 1 1 0 0 1 0-.696 10.75 10.75 0 0 1 4.446-5.143" />
                                    <path d="m2 2 20 20" />
                                </svg>
                            </button>
                        </div>
                        <p v-if="form.errors.password" class="error-text">{{ form.errors.password }}</p>
                    </div>

                    <button class="login-submit" type="submit" :disabled="form.processing">
                        {{ form.processing ? 'Memproses...' : 'Log in' }}
                    </button>
                </form>
            </main>
        </div>

        <!-- Ilustrasi gedung kota & awan -->
        <svg class="login-skyline" viewBox="0 0 1440 560" preserveAspectRatio="xMidYMax slice" aria-hidden="true">
            <defs>
                <linearGradient id="glass-grad" x1="0" y1="0" x2="0" y2="1">
                    <stop offset="0%" stop-color="#A8C5FF" />
                    <stop offset="100%" stop-color="#5B7CFA" />
                </linearGradient>
                <linearGradient id="glass-soft" x1="0" y1="0" x2="0" y2="1">
                    <stop offset="0%" stop-color="#DCE8FF" />
                    <stop offset="100%" stop-color="#9BB8FF" />
                </linearGradient>
            </defs>

            <!-- Awan kiri atas (di area putih luar kubah) -->
            <g stroke="#1E293B" stroke-width="1.5" fill="#FFFFFF" stroke-linecap="round" stroke-linejoin="round">
                <path d="M62 136 H154 A16 16 0 0 0 142 112 A22 22 0 0 0 98 108 A15 15 0 0 0 62 136 Z" />
                <line x1="40" y1="136" x2="52" y2="136" />
                <line x1="162" y1="136" x2="174" y2="136" />
            </g>

            <!-- Awan kiri tengah -->
            <g stroke="#1E293B" stroke-width="1.5" fill="#FFFFFF" stroke-linecap="round" stroke-linejoin="round">
                <path d="M242 238 H310 A12 12 0 0 0 301 220 A16 16 0 0 0 268 217 A11 11 0 0 0 242 238 Z" />
                <line x1="318" y1="238" x2="330" y2="238" />
            </g>

            <!-- Awan kanan atas (di area putih luar kubah) -->
            <g stroke="#1E293B" stroke-width="1.5" fill="#FFFFFF" stroke-linecap="round" stroke-linejoin="round">
                <path d="M1268 148 H1346 A13 13 0 0 0 1336 128 A18 18 0 0 0 1300 125 A12 12 0 0 0 1268 148 Z" />
                <line x1="1250" y1="148" x2="1260" y2="148" />
                <line x1="1354" y1="148" x2="1364" y2="148" />
            </g>

            <!-- Awan kanan tengah -->
            <g stroke="#1E293B" stroke-width="1.5" fill="#FFFFFF" stroke-linecap="round" stroke-linejoin="round">
                <path d="M1104 252 H1176 A12 12 0 0 0 1167 234 A16 16 0 0 0 1134 231 A11 11 0 0 0 1104 252 Z" />
                <line x1="1090" y1="252" x2="1098" y2="252" />
                <line x1="1182" y1="252" x2="1192" y2="252" />
            </g>

            <!-- Gedung 1 (ujung kiri tinggi) -->
            <g stroke="#1E293B" stroke-width="1.75" stroke-linejoin="round">
                <rect x="-12" y="186" width="114" height="354" fill="#FFFFFF" />
                <line x1="70" y1="186" x2="70" y2="152" />
                <line x1="80" y1="186" x2="80" y2="164" />
                <rect x="6" y="204" width="38" height="292" fill="url(#glass-soft)" />
                <rect x="54" y="204" width="34" height="292" fill="url(#glass-grad)" />
                <g stroke="#1E293B" stroke-width="1.5">
                    <line x1="6" y1="240" x2="88" y2="240" />
                    <line x1="6" y1="276" x2="88" y2="276" />
                    <line x1="6" y1="312" x2="88" y2="312" />
                    <line x1="6" y1="348" x2="88" y2="348" />
                    <line x1="6" y1="384" x2="88" y2="384" />
                    <line x1="6" y1="420" x2="88" y2="420" />
                    <line x1="6" y1="456" x2="88" y2="456" />
                </g>
                <rect x="6" y="504" width="22" height="36" fill="#FFFFFF" />
                <rect x="34" y="504" width="22" height="36" fill="#FFFFFF" />
                <rect x="66" y="514" width="26" height="26" fill="url(#glass-grad)" />
            </g>

            <!-- Gedung 2 (atap miring kaca gradien biru) -->
            <g stroke="#1E293B" stroke-width="1.75" stroke-linejoin="round">
                <polygon points="128,312 396,442 396,540 128,540" fill="#FFFFFF" />
                <rect x="142" y="276" width="36" height="36" fill="#FFFFFF" />
                <circle cx="160" cy="294" r="8" fill="#819FF9" />
                <circle cx="160" cy="294" r="3" fill="#FFFFFF" />
                <polygon points="142,334 380,450 380,502 142,502" fill="url(#glass-grad)" />
                <g stroke="#1E293B" stroke-width="1.5">
                    <line x1="186" y1="355" x2="186" y2="502" />
                    <line x1="230" y1="377" x2="230" y2="502" />
                    <line x1="274" y1="398" x2="274" y2="502" />
                    <line x1="318" y1="420" x2="318" y2="502" />
                    <line x1="354" y1="437" x2="354" y2="502" />
                    <line x1="142" y1="378" x2="232" y2="378" />
                    <line x1="142" y1="420" x2="318" y2="420" />
                    <line x1="142" y1="462" x2="380" y2="462" />
                </g>
                <rect x="208" y="510" width="54" height="30" fill="#DBEAFE" />
                <line x1="235" y1="510" x2="235" y2="540" />
            </g>

            <!-- Gedung 3 (tengah kiri jendela kotak-kotak biru) -->
            <g stroke="#1E293B" stroke-width="1.75" stroke-linejoin="round">
                <rect x="336" y="330" width="132" height="210" fill="#FFFFFF" />
                <line x1="348" y1="330" x2="348" y2="320" />
                <line x1="360" y1="330" x2="360" y2="320" />
                <line x1="372" y1="330" x2="372" y2="320" />
                <line x1="384" y1="330" x2="384" y2="320" />
                <line x1="396" y1="330" x2="396" y2="320" />
                <line x1="408" y1="330" x2="408" y2="320" />
                <line x1="420" y1="330" x2="420" y2="320" />
                <line x1="432" y1="330" x2="432" y2="320" />
                <line x1="444" y1="330" x2="444" y2="320" />
                <line x1="456" y1="330" x2="456" y2="320" />

                <!-- Grid jendela 3 kolom -->
                <rect x="352" y="346" width="28" height="26" fill="url(#glass-grad)" />
                <rect x="388" y="346" width="28" height="26" fill="url(#glass-grad)" />
                <rect x="424" y="346" width="28" height="26" fill="url(#glass-grad)" />
                <rect x="352" y="382" width="28" height="26" fill="url(#glass-grad)" />
                <rect x="388" y="382" width="28" height="26" fill="url(#glass-grad)" />
                <rect x="424" y="382" width="28" height="26" fill="url(#glass-grad)" />
                <rect x="352" y="418" width="28" height="26" fill="url(#glass-grad)" />
                <rect x="388" y="418" width="28" height="26" fill="url(#glass-grad)" />
                <rect x="352" y="454" width="28" height="26" fill="url(#glass-grad)" />
                <rect x="388" y="454" width="28" height="26" fill="url(#glass-grad)" />

                <!-- Gedung depan dengan emblem bulat -->
                <rect x="484" y="366" width="38" height="36" fill="#FFFFFF" />
                <circle cx="503" cy="384" r="8" fill="#819FF9" />
                <circle cx="503" cy="384" r="3" fill="#FFFFFF" />
                <rect x="454" y="402" width="98" height="138" fill="#FFFFFF" />
                <rect x="468" y="418" width="70" height="14" fill="url(#glass-soft)" />
                <rect x="468" y="440" width="70" height="14" fill="url(#glass-soft)" />
                <rect x="468" y="462" width="70" height="14" fill="url(#glass-soft)" />
                <rect x="468" y="484" width="70" height="14" fill="url(#glass-soft)" />
                <rect x="488" y="510" width="38" height="30" fill="url(#glass-grad)" />
            </g>

            <!-- Gedung 4 (kubah kanan) -->
            <g stroke="#1E293B" stroke-width="1.75" stroke-linejoin="round">
                <rect x="954" y="392" width="76" height="32" fill="#FFFFFF" />
                <circle cx="992" cy="408" r="8" fill="#819FF9" />
                <circle cx="992" cy="408" r="3" fill="#FFFFFF" />
                <path d="M912 454 C912 422, 1072 422, 1072 454 Z" fill="url(#glass-soft)" />
                <rect x="906" y="454" width="172" height="10" fill="#FFFFFF" />
                <rect x="918" y="464" width="148" height="76" fill="#FFFFFF" />
                <rect x="932" y="476" width="84" height="24" fill="url(#glass-soft)" />
                <rect x="1028" y="476" width="24" height="64" fill="#FFFFFF" />
                <rect x="958" y="508" width="38" height="32" fill="#DBEAFE" />
                <line x1="977" y1="508" x2="977" y2="540" />
            </g>

            <!-- Gedung 5 (rumah atap segitiga) -->
            <g stroke="#1E293B" stroke-width="1.75" stroke-linejoin="round">
                <polygon points="1082,412 1144,348 1206,412" fill="#FFFFFF" />
                <circle cx="1144" cy="390" r="12" fill="#DBEAFE" />
                <line x1="1144" y1="378" x2="1144" y2="402" />
                <line x1="1132" y1="390" x2="1156" y2="390" />
                <rect x="1096" y="412" width="96" height="128" fill="#FFFFFF" />
                <rect x="1112" y="426" width="26" height="26" fill="url(#glass-soft)" />
                <rect x="1150" y="426" width="26" height="26" fill="url(#glass-soft)" />
                <rect x="1112" y="462" width="26" height="26" fill="url(#glass-soft)" />
                <rect x="1150" y="462" width="26" height="26" fill="url(#glass-soft)" />
                <rect x="1130" y="502" width="28" height="38" fill="url(#glass-grad)" />
            </g>

            <!-- Gedung 6 (menara kaca bertingkat kanan) -->
            <g stroke="#1E293B" stroke-width="1.75" stroke-linejoin="round">
                <rect x="1194" y="316" width="132" height="224" fill="#FFFFFF" />
                <line x1="1282" y1="316" x2="1282" y2="294" />
                <line x1="1272" y1="304" x2="1292" y2="304" />
                <rect x="1208" y="334" width="44" height="58" fill="url(#glass-grad)" />
                <rect x="1264" y="334" width="44" height="58" fill="url(#glass-grad)" />
                <rect x="1208" y="406" width="44" height="58" fill="url(#glass-grad)" />
                <rect x="1264" y="406" width="44" height="58" fill="url(#glass-grad)" />
                <rect x="1236" y="498" width="38" height="42" fill="#DBEAFE" />
                <line x1="1255" y1="498" x2="1255" y2="540" />
            </g>

            <!-- Gedung 7 (ujung kanan tinggi) -->
            <g stroke="#1E293B" stroke-width="1.75" stroke-linejoin="round">
                <rect x="1338" y="216" width="114" height="324" fill="#FFFFFF" />
                <line x1="1364" y1="216" x2="1364" y2="202" />
                <line x1="1356" y1="202" x2="1372" y2="202" />
                <rect x="1394" y="182" width="58" height="34" fill="#FFFFFF" />
                <rect x="1408" y="192" width="30" height="24" fill="url(#glass-soft)" />
                <rect x="1354" y="246" width="34" height="36" fill="url(#glass-grad)" />
                <rect x="1398" y="246" width="34" height="36" fill="url(#glass-grad)" />
                <rect x="1354" y="294" width="34" height="36" fill="url(#glass-grad)" />
                <rect x="1398" y="294" width="34" height="36" fill="url(#glass-grad)" />
                <rect x="1354" y="342" width="34" height="36" fill="url(#glass-grad)" />
                <rect x="1398" y="342" width="34" height="36" fill="url(#glass-grad)" />
                <rect x="1354" y="390" width="34" height="36" fill="url(#glass-grad)" />
                <rect x="1398" y="390" width="34" height="36" fill="url(#glass-grad)" />
                <rect x="1354" y="438" width="34" height="36" fill="url(#glass-grad)" />
                <rect x="1398" y="438" width="34" height="36" fill="url(#glass-grad)" />
                <rect x="1378" y="502" width="36" height="38" fill="#DBEAFE" />
            </g>

            <!-- Pohon cemara, lampu jalan, dan sepeda -->
            <g stroke="#1E293B" stroke-width="1.6" stroke-linejoin="round" stroke-linecap="round">
                <!-- Pohon kiri -->
                <line x1="136" y1="518" x2="136" y2="540" />
                <polygon points="136,464 123,492 149,492" fill="#DBEAFE" />
                <polygon points="136,482 119,518 153,518" fill="url(#glass-soft)" />

                <!-- Lampu jalan kiri -->
                <line x1="422" y1="502" x2="422" y2="540" />
                <circle cx="422" cy="500" r="3" fill="#FFFFFF" />
                <line x1="436" y1="502" x2="436" y2="540" />
                <circle cx="436" cy="500" r="3" fill="#FFFFFF" />

                <!-- Pohon & lampu tengah kiri -->
                <line x1="564" y1="518" x2="564" y2="540" />
                <polygon points="564,464 551,492 577,492" fill="#DBEAFE" />
                <polygon points="564,482 547,518 581,518" fill="url(#glass-soft)" />

                <line x1="636" y1="502" x2="636" y2="540" />
                <circle cx="636" cy="500" r="3" fill="#FFFFFF" />
                <line x1="806" y1="502" x2="806" y2="540" />
                <circle cx="806" cy="500" r="3" fill="#FFFFFF" />

                <!-- Sepeda -->
                <circle cx="842" cy="530" r="9" fill="#FFFFFF" />
                <circle cx="872" cy="530" r="9" fill="#FFFFFF" />
                <polyline points="842,530 854,516 866,516 872,530" fill="none" />
                <line x1="854" y1="516" x2="856" y2="530" />
                <line x1="866" y1="516" x2="864" y2="510" />

                <!-- Pohon tengah kanan -->
                <line x1="888" y1="518" x2="888" y2="540" />
                <polygon points="888,464 875,492 901,492" fill="#DBEAFE" />
                <polygon points="888,482 871,518 905,518" fill="url(#glass-soft)" />

                <!-- Lampu kanan -->
                <line x1="1090" y1="502" x2="1090" y2="540" />
                <circle cx="1090" cy="500" r="3" fill="#FFFFFF" />

                <!-- Pohon kanan -->
                <line x1="1276" y1="518" x2="1276" y2="540" />
                <polygon points="1276,464 1263,492 1289,492" fill="#DBEAFE" />
                <polygon points="1276,482 1259,518 1293,518" fill="url(#glass-soft)" />
            </g>

            <!-- Garis tanah -->
            <line x1="0" y1="540" x2="1440" y2="540" stroke="#1E293B" stroke-width="2" />
        </svg>

        <!-- Footer -->
        <footer class="login-foot">
            ©2026 Deputi Bidang Koordinasi Usaha Pangan dan Pertanian
        </footer>
    </div>
</template>