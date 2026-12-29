<script setup lang="ts">
import { Head, Link, useForm, useHttp } from '@inertiajs/vue3';
import { onMounted, ref } from 'vue';

import { Alert, AlertDescription, AlertTitle } from '@/components/ui/alert';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import Container from '@/components/ui/container/Container.vue';
import { Spinner } from '@/components/ui/spinner';
import ArchipelagoLayout from '@/layouts/ArchipelagoLayout.vue';
import { show as showGame } from '@/routes/archipelago/games';
import {
    results as artworkResults,
    update as updateArtwork,
} from '@/routes/archipelago/games/artwork';

type ArtworkType = 'boxart' | 'logo' | 'icon';
type Artwork = { id: number; url: string };
type Results = { results: Artwork[]; hasMore: boolean };

const props = defineProps<{
    game: {
        id: number;
        name: string;
        associated: boolean;
        overrides: Record<ArtworkType, number | null>;
    };
    status?: string | null;
}>();

const types: { value: ArtworkType; label: string }[] = [
    { value: 'boxart', label: 'Boxart' },
    { value: 'logo', label: 'Logo' },
    { value: 'icon', label: 'Icon' },
];
const selectedType = ref<ArtworkType>('boxart');
const page = ref(0);
const artwork = ref<Artwork[]>([]);
const hasMore = ref(false);
const loaded = ref(false);
const error = ref('');
const savingId = ref<number | null>(null);
const request = useHttp<{ type: ArtworkType; page: number }, Results>({ type: 'boxart', page: 0 });
const form = useForm<{ type: ArtworkType; artwork_id: number | null; page: number }>({
    type: 'boxart',
    artwork_id: null,
    page: 0,
});

async function load(): Promise<void> {
    error.value = '';
    loaded.value = false;
    artwork.value = [];
    request.type = selectedType.value;
    request.page = page.value;

    try {
        const response = await request.get(artworkResults(props.game.id).url);
        artwork.value = response.results;
        hasMore.value = response.hasMore;
        loaded.value = true;
    } catch (reason: unknown) {
        error.value =
            reason instanceof Error ? reason.message : 'Could not load artwork from SteamGridDB.';
    }
}

function chooseType(type: ArtworkType): void {
    selectedType.value = type;
    page.value = 0;
    form.clearErrors();
    void load();
}

function changePage(nextPage: number): void {
    page.value = nextPage;
    void load();
}

function save(id: number | null): void {
    savingId.value = id;
    form.type = selectedType.value;
    form.artwork_id = id;
    form.page = page.value;
    form.post(updateArtwork(props.game.id).url, {
        preserveScroll: true,
        onFinish: () => {
            savingId.value = null;
        },
    });
}

onMounted(() => {
    if (props.game.associated) void load();
});
</script>

<template>
    <Head :title="`Edit ${game.name} artwork`" />
    <ArchipelagoLayout>
        <Container>
            <header class="mb-8 border-b border-gray-200 pb-7 dark:border-white/10">
                <Link
                    :href="showGame(game.id).url"
                    class="text-sm text-muted-foreground hover:underline"
                >
                    &larr; Back to {{ game.name }}
                </Link>
                <h1 class="mt-4 text-3xl font-semibold tracking-tight sm:text-4xl">Edit artwork</h1>
                <p class="mt-2 text-muted-foreground">
                    Choose SteamGridDB artwork for {{ game.name }}, or restore the default.
                </p>
            </header>

            <Alert v-if="status" class="mb-6" role="status">
                <AlertDescription>{{ status }}</AlertDescription>
            </Alert>
            <Card v-if="!game.associated">
                <CardHeader>
                    <CardTitle>No SteamGridDB association</CardTitle>
                    <CardDescription
                        >Associate this game with SteamGridDB before choosing
                        artwork.</CardDescription
                    >
                </CardHeader>
            </Card>
            <template v-else>
                <div class="mb-6 flex flex-wrap gap-2" aria-label="Artwork type">
                    <Button
                        v-for="type in types"
                        :key="type.value"
                        :variant="selectedType === type.value ? 'default' : 'outline'"
                        :aria-pressed="selectedType === type.value"
                        :disabled="request.processing || form.processing"
                        @click="chooseType(type.value)"
                    >
                        {{ type.label }}
                    </Button>
                </div>
                <Card>
                    <CardHeader>
                        <div class="flex flex-wrap items-start justify-between gap-4">
                            <div>
                                <CardTitle class="capitalize">{{ selectedType }} artwork</CardTitle>
                                <CardDescription class="mt-1"
                                    >Select an image to save it immediately.</CardDescription
                                >
                            </div>
                            <Button
                                variant="outline"
                                :disabled="
                                    game.overrides[selectedType] == null ||
                                    form.processing ||
                                    request.processing
                                "
                                @click="save(null)"
                                >Use default</Button
                            >
                        </div>
                    </CardHeader>
                    <CardContent>
                        <Alert v-if="error || form.hasErrors" variant="destructive" class="mb-5">
                            <AlertTitle>Could not complete the request</AlertTitle>
                            <AlertDescription>{{
                                error || Object.values(form.errors).join(' ')
                            }}</AlertDescription>
                        </Alert>
                        <div
                            v-if="request.processing"
                            class="flex items-center gap-2 py-8 text-muted-foreground"
                            role="status"
                        >
                            <Spinner /> Loading artwork...
                        </div>
                        <div v-else-if="error" class="py-4">
                            <Button variant="outline" @click="load">Try again</Button>
                        </div>
                        <p
                            v-else-if="loaded && artwork.length === 0"
                            class="py-8 text-sm text-muted-foreground"
                        >
                            No artwork found on this page.
                        </p>
                        <ul v-else class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
                            <li v-for="item in artwork" :key="item.id">
                                <Card class="h-full gap-0 overflow-hidden py-0">
                                    <div
                                        class="flex aspect-square items-center justify-center bg-muted p-3"
                                    >
                                        <img
                                            :src="item.url"
                                            :alt="`${selectedType} artwork ${item.id}`"
                                            class="max-h-full max-w-full object-contain"
                                            loading="lazy"
                                        />
                                    </div>
                                    <CardContent class="space-y-3 p-4">
                                        <Badge variant="outline">SteamGridDB #{{ item.id }}</Badge>
                                        <Button
                                            class="w-full"
                                            variant="outline"
                                            :disabled="
                                                form.processing ||
                                                game.overrides[selectedType] === item.id
                                            "
                                            @click="save(item.id)"
                                        >
                                            <Spinner
                                                v-if="form.processing && savingId === item.id"
                                            />
                                            <span
                                                v-else-if="game.overrides[selectedType] === item.id"
                                                >Selected</span
                                            >
                                            <span v-else>Use this artwork</span>
                                        </Button>
                                    </CardContent>
                                </Card>
                            </li>
                        </ul>
                        <div
                            v-if="page > 0 || hasMore"
                            class="mt-6 flex items-center justify-between gap-4"
                        >
                            <Button
                                variant="outline"
                                :disabled="page === 0 || request.processing || form.processing"
                                @click="changePage(page - 1)"
                                >Previous</Button
                            >
                            <span class="text-sm text-muted-foreground">Page {{ page + 1 }}</span>
                            <Button
                                variant="outline"
                                :disabled="!hasMore || request.processing || form.processing"
                                @click="changePage(page + 1)"
                                >Next</Button
                            >
                        </div>
                    </CardContent>
                </Card>
            </template>
        </Container>
    </ArchipelagoLayout>
</template>
