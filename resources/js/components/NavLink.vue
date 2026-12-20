<script setup lang="ts">
import { Link } from '@inertiajs/vue3';

withDefaults(
    defineProps<{
        href: string;
        active: boolean;
        inertia?: boolean;
        current?: 'page' | 'location';
    }>(),
    { inertia: true, current: 'location' },
);
</script>

<template>
    <component
        :is="inertia ? Link : 'a'"
        :href="href"
        class="relative flex items-center transition hover:text-slate-950 dark:hover:text-white"
        :class="
            active
                ? 'text-slate-950 after:absolute after:inset-x-0 after:-bottom-4 after:h-0.5 after:bg-indigo-500 dark:text-white'
                : 'text-slate-600 dark:text-slate-400'
        "
        :aria-current="active ? current : undefined"
    >
        <slot />
    </component>
</template>
