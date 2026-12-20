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
        class="border-l-4 px-4 py-2 transition"
        :class="
            active
                ? 'border-indigo-500 bg-indigo-50 text-indigo-700 dark:bg-indigo-500/10 dark:text-indigo-400'
                : 'border-transparent text-slate-700 hover:border-slate-400 hover:bg-slate-100 hover:text-slate-950 dark:text-slate-300 dark:hover:border-slate-600 dark:hover:bg-white/10 dark:hover:text-white'
        "
        :aria-current="active ? current : undefined"
    >
        <slot />
    </component>
</template>
