<script setup lang="ts">
import type { HTMLAttributes } from 'vue';
import { cn } from '@/lib/utils';

const props = defineProps<{
    class?: HTMLAttributes['class'];
}>();
</script>

<template>
    <div :class="cn('mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-8 lg:py-12', props.class)">
        <slot />
    </div>
</template>
