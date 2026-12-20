<script setup lang="ts">
import Container from '@/components/ui/container/Container.vue';
</script>

<template>
    <div
        class="border-b border-indigo-400/10 bg-linear-to-br from-slate-100 via-slate-200 to-indigo-200 text-inherit dark:from-slate-950 dark:via-slate-900 dark:to-indigo-950"
    >
        <Container class="pt-10 pb-10 sm:pb-12">
            <slot name="header" />
        </Container>
    </div>
    <Container class="grid gap-6 lg:grid-cols-[minmax(0,2fr)_minmax(16rem,1fr)]">
        <slot />
    </Container>
</template>
