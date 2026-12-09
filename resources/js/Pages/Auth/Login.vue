<script setup>
import { Head, useForm } from '@inertiajs/vue3';

defineProps({ status: String });

const form = useForm({ email: '', password: '', remember: false });

const submit = () => form.post(route('login'), { onFinish: () => form.reset('password') });
</script>

<template>
    <Head title="Masuk" />

    <div class="login">
        <section class="login-side">
            <div style="display:flex;align-items:center;gap:12px">
                <img class="brand-mark" src="/icons/icon-192.png" alt="">
                <strong>Agenda Pimpinan</strong>
            </div>
            <div>
                <h1>Siapa di kantor, siapa di luar.</h1>
                <p>Agenda harian Karo dan Inspektur dalam satu layar, diisi oleh sekretaris masing-masing.</p>
            </div>
        </section>

        <section class="login-main">
            <form class="login-form" @submit.prevent="submit">
                <h2>Masuk</h2>
                <p class="sub">Gunakan akun yang diberikan admin.</p>

                <p v-if="status" class="chip chip-dalam">{{ status }}</p>

                <div class="field">
                    <label for="email">Email</label>
                    <input id="email" v-model="form.email" class="input" type="email" required autofocus autocomplete="username">
                    <p v-if="form.errors.email" class="error-text">{{ form.errors.email }}</p>
                </div>

                <div class="field">
                    <label for="password">Kata sandi</label>
                    <input id="password" v-model="form.password" class="input" type="password" required autocomplete="current-password">
                    <p v-if="form.errors.password" class="error-text">{{ form.errors.password }}</p>
                </div>

                <label class="check">
                    <input v-model="form.remember" type="checkbox"> Tetap masuk di perangkat ini
                </label>

                <button class="btn" type="submit" :disabled="form.processing">Masuk</button>
            </form>
        </section>
    </div>
</template>
