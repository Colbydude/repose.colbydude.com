<script setup lang="ts">
import type { HTMLAttributes } from 'vue';
import { cn } from '@/lib/utils';

const props = defineProps<{
    class?: HTMLAttributes['class'];
}>();
</script>

<template>
    <div
        data-slot="card"
        :class="
            cn(
                'bg-card text-card-foreground flex flex-col gap-6 rounded-xl py-6 shadow-sm dark:shadow-none dark:outline-1 dark:-outline-offset-1 dark:outline-white/10',
                props.class,
            )
        "
    >
        <slot />
    </div>
</template>
