<script setup lang="ts">
import { Gamepad2 } from '@lucide/vue';
import { ref, watch } from 'vue';

const props = defineProps<{ src: string | null }>();
const failed = ref(false);

watch(
    () => props.src,
    () => {
        failed.value = false;
    },
);
</script>

<template>
    <span class="relative block shrink-0 overflow-hidden rounded-md bg-slate-500/15">
        <img
            v-if="src && !failed"
            :src="src"
            alt=""
            class="absolute inset-0 size-full object-cover"
            @error="failed = true"
        />
        <span v-else class="absolute inset-0 flex items-center justify-center text-slate-400">
            <Gamepad2 class="size-5" aria-hidden="true" />
        </span>
    </span>
</template>
