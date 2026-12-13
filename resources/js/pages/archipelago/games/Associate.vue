<script setup lang="ts">
import { useForm, useHttp } from '@inertiajs/vue3';
import { computed, ref, watch } from 'vue';

import {
    associate as associateGame,
    search as searchGame,
} from '@/actions/App/Http/Controllers/ArchipelagoGameAssociationController';
import AssociateGameSelect from '@/components/archipelago/games/AssociateGameSelect.vue';
import SteamGridSearchForm from '@/components/archipelago/games/SteamGridSearchForm.vue';
import SteamGridSearchResults from '@/components/archipelago/games/SteamGridSearchResults.vue';
import { Alert, AlertDescription } from '@/components/ui/alert';
import { Badge } from '@/components/ui/badge';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import Container from '@/components/ui/container/Container.vue';
import ArchipelagoLayout from '@/layouts/ArchipelagoLayout.vue';
import type { ArchipelagoGameOption, SteamGridCandidate } from '@/types';

type PageProps = {
    games: ArchipelagoGameOption[];
    status?: string | null;
};

type SearchResponse = {
    results: SteamGridCandidate[];
};

const props = defineProps<PageProps>();

const selectedGameId = ref<string | null>(null);
const searchQuery = ref('');
const results = ref<SteamGridCandidate[]>([]);
const hasSearched = ref(false);
const searchError = ref('');
const associatingId = ref<string | null>(null);

const searchRequest = useHttp<{ searchTerm: string }, SearchResponse>({
    searchTerm: '',
}).transform((data) => ({ query: data.searchTerm }));
const associationForm = useForm({
    steamgrid_id: '',
    official_name: '',
});

const selectedGame = computed(
    () => props.games.find((game) => String(game.id) === selectedGameId.value) ?? null,
);
const resultError = computed(
    () =>
        searchError.value ||
        associationForm.errors.steamgrid_id ||
        associationForm.errors.official_name ||
        '',
);

watch(selectedGameId, () => {
    searchQuery.value = selectedGame.value?.name ?? '';
    results.value = [];
    hasSearched.value = false;
    searchError.value = '';
    searchRequest.clearErrors();
    associationForm.clearErrors();

    if (selectedGame.value) {
        searchGames();
    }
});

async function searchGames(): Promise<void> {
    const game = selectedGame.value;
    const query = searchQuery.value.trim();

    if (!game || !query || searchRequest.processing) {
        return;
    }

    hasSearched.value = false;
    searchError.value = '';
    results.value = [];

    try {
        searchRequest.searchTerm = query;
        const response = await searchRequest.get(searchGame().url);

        results.value = response.results;
        hasSearched.value = true;
    } catch (error: unknown) {
        if (!searchError.value) {
            searchError.value =
                error instanceof Error ? error.message : 'The SteamGridDB search failed.';
        }
    }
}

function associate(candidate: SteamGridCandidate): void {
    const game = selectedGame.value;

    if (!game || associationForm.processing) {
        return;
    }

    associatingId.value = candidate.id;
    associationForm.steamgrid_id = candidate.id;
    associationForm.official_name = candidate.name;
    associationForm.post(associateGame({ game }).url, {
        onSuccess: () => {
            selectedGameId.value = null;
            results.value = [];
        },
        onFinish: () => {
            associatingId.value = null;
        },
    });
}
</script>

<template>
    <ArchipelagoLayout>
        <Container class="py-8 lg:py-12">
            <header
                class="mb-8 flex flex-col gap-5 border-b border-gray-200 dark:border-white/10 pb-7 sm:flex-row sm:items-end sm:justify-between"
            >
                <div>
                    <h1 class="text-3xl font-semibold tracking-tight sm:text-4xl">
                        Associate Games
                    </h1>
                    <p class="mt-2 max-w-2xl text-muted-foreground">
                        Match an Archipelago game with its SteamGridDB entry and preview artwork
                        before saving.
                    </p>
                </div>
                <Badge variant="outline" class="w-fit px-3 py-2 text-sm">
                    {{ games.length }}
                    {{ games.length === 1 ? 'game to match' : 'games to match' }}
                </Badge>
            </header>

            <Alert v-if="status" class="mb-6" role="status">
                <AlertDescription>{{ status }}</AlertDescription>
            </Alert>

            <Card v-if="games.length === 0">
                <CardHeader>
                    <CardTitle>Everything is up to date</CardTitle>
                    <CardDescription>
                        All Archipelago games have a SteamGridDB association.
                    </CardDescription>
                </CardHeader>
            </Card>

            <div v-else class="grid gap-6 lg:grid-cols-[minmax(17rem,0.75fr)_minmax(0,1.75fr)]">
                <section aria-labelledby="game-select-title">
                    <Card>
                        <CardHeader>
                            <CardTitle id="game-select-title">Choose a game</CardTitle>
                            <CardDescription>
                                Select an unlinked title to find its match.
                            </CardDescription>
                        </CardHeader>
                        <CardContent>
                            <AssociateGameSelect
                                v-model="selectedGameId"
                                :games="games"
                                :disabled="searchRequest.processing || associationForm.processing"
                            />
                        </CardContent>
                    </Card>
                </section>

                <section aria-labelledby="steamgrid-search-title">
                    <Card>
                        <CardHeader>
                            <CardTitle id="steamgrid-search-title">Search SteamGridDB</CardTitle>
                            <CardDescription>
                                Compare candidate titles and boxart before choosing the right match.
                            </CardDescription>
                        </CardHeader>
                        <CardContent>
                            <SteamGridSearchForm
                                v-if="selectedGame"
                                v-model="searchQuery"
                                :searching="searchRequest.processing"
                                :disabled="associationForm.processing"
                                @submit="searchGames"
                            />
                            <SteamGridSearchResults
                                :selected="selectedGame !== null"
                                :searching="searchRequest.processing"
                                :has-searched="hasSearched"
                                :results="results"
                                :error="resultError"
                                :saving-candidate-id="associatingId"
                                :association-processing="associationForm.processing"
                                @choose="associate"
                            />
                        </CardContent>
                    </Card>
                </section>
            </div>
        </Container>
    </ArchipelagoLayout>
</template>
