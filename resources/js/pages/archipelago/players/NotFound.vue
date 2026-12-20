<script setup lang="ts">
import { Head } from '@inertiajs/vue3';

import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import ArchipelagoLayout from '@/layouts/ArchipelagoLayout.vue';
</script>

<template>
    <Head title="Archipelago Profile" />
    <ArchipelagoLayout>
        <div class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
            <Card class="mx-auto max-w-xl">
                <CardHeader>
                    <CardTitle>No Archipelago Profile yet</CardTitle>
                    <CardDescription>
                        There isn't an Archipelago Player associated with your Discord account yet.
                    </CardDescription>
                </CardHeader>
                <CardContent>
                    <a
                        href="/"
                        class="text-sm font-medium text-primary underline underline-offset-4"
                    >
                        Return Home
                    </a>
                </CardContent>
            </Card>
        </div>
    </ArchipelagoLayout>
</template>
