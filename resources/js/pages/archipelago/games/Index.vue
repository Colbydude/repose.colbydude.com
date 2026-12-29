<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';

import GameBoxart from '@/components/archipelago/games/GameBoxart.vue';
import { buttonVariants } from '@/components/ui/button';
import Container from '@/components/ui/container/Container.vue';
import ArchipelagoLayout from '@/layouts/ArchipelagoLayout.vue';
import { associate, show as showGame } from '@/routes/archipelago/games';
import { show as showPlayer } from '@/routes/archipelago/players';

defineProps<{
    player: { id: number; name: string } | null;
    canAssociateGames: boolean;
    games: { id: number; name: string; boxartUrl: string | null }[];
}>();
</script>

<template>
    <Head :title="player ? `${player.name}'s Archipelago Games` : 'Archipelago Games'" />
    <ArchipelagoLayout>
        <Container>
            <header class="mb-8 border-b border-gray-200 pb-7 dark:border-white/10">
                <h1 class="mt-2 text-3xl font-semibold tracking-tight sm:text-4xl">
                    {{ player ? `${player.name}'s Games` : 'Games' }}
                </h1>
                <Link
                    v-if="player"
                    :href="showPlayer(player.id).url"
                    class="mt-3 inline-block text-sm text-muted-foreground hover:underline"
                >
                    Back to {{ player.name }}'s profile
                </Link>
                <Link
                    v-if="canAssociateGames"
                    :href="associate().url"
                    :class="buttonVariants({ variant: 'outline', size: 'sm', class: 'mt-4' })"
                >
                    Associate games
                </Link>
            </header>

            <p v-if="games.length === 0" class="text-sm text-muted-foreground">
                {{ player ? 'No games played yet.' : 'No games available yet.' }}
            </p>
            <ul v-else class="grid grid-cols-3 gap-6 sm:grid-cols-4 lg:grid-cols-5">
                <li v-for="game in games" :key="game.id" class="min-w-0">
                    <Link :href="showGame(game.id).url" class="group block">
                        <GameBoxart :src="game.boxartUrl" class="aspect-2/3 w-full" />
                        <span
                            class="mt-3 block font-semibold wrap-break-word group-hover:underline"
                        >
                            {{ game.name }}
                        </span>
                    </Link>
                </li>
            </ul>
        </Container>
    </ArchipelagoLayout>
</template>
