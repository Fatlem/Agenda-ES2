<script setup>
import { onMounted, onUnmounted } from 'vue';

const emit = defineEmits(['close']);
const onKey = (e) => e.key === 'Escape' && emit('close');

onMounted(() => document.addEventListener('keydown', onKey));
onUnmounted(() => document.removeEventListener('keydown', onKey));
</script>

<template>
    <div class="modal-wrap" @mousedown.self="emit('close')">
        <div class="modal" role="dialog" aria-modal="true">
            <slot />
        </div>
    </div>
</template>
