<script setup lang="ts">
import { Search } from '@lucide/vue';

import { Alert, AlertDescription, AlertTitle } from '@/components/ui/alert';
import { Skeleton } from '@/components/ui/skeleton';
import { Card, CardContent } from '@/components/ui/card';
import type { SteamGridCandidate } from '@/types';

import SteamGridCandidateCard from './SteamGridCandidateCard.vue';

defineProps<{
    selected: boolean;
    searching: boolean;
    hasSearched: boolean;
    results: SteamGridCandidate[];
    error: string;
    savingCandidateId: string | null;
    associationProcessing: boolean;
}>();

const emit = defineEmits<{
    choose: [candidate: SteamGridCandidate];
}>();
</script>

<template>
    <Alert v-if="error" variant="destructive" class="mt-5">
        <AlertTitle>Could not complete the request</AlertTitle>
        <AlertDescription>{{ error }}</AlertDescription>
    </Alert>

    <div
        v-if="!selected"
        class="mt-6 rounded-lg border border-dashed border-border px-5 py-12 text-center"
    >
        <p class="text-sm font-medium">Choose a game</p>
        <p class="mt-1 text-sm text-muted-foreground">
            Search results and boxart previews will appear here.
        </p>
    </div>

    <div
        v-else-if="searching"
        class="mt-6 grid gap-4 sm:grid-cols-2 xl:grid-cols-3"
        aria-live="polite"
    >
        <Card v-for="item in 3" :key="item" class="gap-0 overflow-hidden py-0" aria-hidden="true">
            <Skeleton class="aspect-2/3 rounded-none" />
            <CardContent class="space-y-3 p-4">
                <Skeleton class="h-4 w-3/4" />
                <Skeleton class="h-4 w-1/2" />
                <Skeleton class="h-9 w-full" />
            </CardContent>
        </Card>
    </div>

    <div
        v-else-if="hasSearched && results.length === 0 && !error"
        class="mt-6 flex flex-col items-center rounded-lg border border-dashed border-border px-5 py-12 text-center"
    >
        <Search class="size-6 text-muted-foreground" aria-hidden="true" />
        <p class="mt-3 text-sm font-medium">No matching games found</p>
        <p class="mt-1 text-sm text-muted-foreground">Try a different title or spelling.</p>
    </div>

    <div v-else-if="!hasSearched && !error" class="mt-5 text-sm text-muted-foreground">
        Search to see matching games and boxart previews.
    </div>

    <ul v-else-if="results.length > 0" class="mt-6 grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
        <li v-for="candidate in results" :key="candidate.id">
            <SteamGridCandidateCard
                :candidate="candidate"
                :saving="savingCandidateId === candidate.id"
                :disabled="associationProcessing"
                @choose="emit('choose', $event)"
            />
        </li>
    </ul>
</template>
