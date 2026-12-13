<script setup lang="ts">
import { Link } from '@inertiajs/vue3';

import { profile } from '@/routes/archipelago';
</script>

<template>
    <div class="min-h-screen bg-background">
        <header class="border-b border-white/10 bg-slate-950 text-slate-100">
            <div
                class="mx-auto flex max-w-7xl flex-wrap items-center gap-x-10 gap-y-3 px-4 py-4 sm:px-6 lg:px-8"
            >
                <a href="/" class="flex items-center gap-3 font-semibold tracking-tight">
                    <span>Colbydude's <span class="text-slate-400"> Repose</span></span>
                </a>
                <nav aria-label="Navigation" class="flex items-center gap-6 text-sm font-medium">
                    <a href="/" class="text-slate-300 transition hover:text-white">Home</a>
                    <Link :href="profile().url" class="text-slate-300 transition hover:text-white">
                        My Profile
                    </Link>
                </nav>
            </div>
        </header>
        <main>
            <slot />
        </main>
    </div>
</template>
