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
                'flex flex-col gap-6 rounded-xl bg-card py-6 text-card-foreground shadow-sm dark:shadow-none dark:outline-1 dark:-outline-offset-1 dark:outline-white/10',
                props.class,
            )
        "
    >
        <slot />
    </div>
</template>
