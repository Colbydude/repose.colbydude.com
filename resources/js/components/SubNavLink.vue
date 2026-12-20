<script setup lang="ts">
import { Link } from '@inertiajs/vue3';

defineProps<{ href: string; active: boolean }>();
</script>

<template>
    <Link
        :href="href"
        class="rounded-md px-3 py-2 transition hover:bg-white hover:text-slate-950 dark:hover:bg-slate-950/60 dark:hover:text-white"
        :class="
            active
                ? 'bg-white text-slate-950 shadow-sm dark:bg-slate-950 dark:text-white dark:shadow-none'
                : 'text-slate-700 dark:text-slate-300'
        "
        :aria-current="active ? 'location' : undefined"
    >
        <slot />
    </Link>
</template>
