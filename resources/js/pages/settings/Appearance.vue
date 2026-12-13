<script setup lang="ts">
import { Head } from '@inertiajs/vue3';

import Container from '@/components/ui/container/Container.vue';
import AppearanceTabs from '@/components/AppearanceTabs.vue';
import Heading from '@/components/Heading.vue';
import ArchipelagoLayout from '@/layouts/ArchipelagoLayout.vue';
</script>

<template>
    <Head title="Appearance settings" />
    <ArchipelagoLayout>
        <Container>
            <header
                class="mb-8 flex flex-col gap-5 border-b border-gray-200 pb-7 sm:flex-row sm:items-end sm:justify-between dark:border-white/10"
            >
                <div>
                    <h1 class="text-3xl font-semibold tracking-tight sm:text-4xl">
                        Appearance Settings
                    </h1>
                    <p class="mt-2 max-w-2xl text-muted-foreground">
                        Update the appearance settings for your account.
                    </p>
                </div>
            </header>

            <div class="space-y-6">
                <AppearanceTabs />
            </div>
        </Container>
    </ArchipelagoLayout>
</template>
