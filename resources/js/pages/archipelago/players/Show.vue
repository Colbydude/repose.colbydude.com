<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { Gamepad2, Rocket } from '@lucide/vue';

import ArchipelagoPageShell from '@/components/archipelago/ArchipelagoPageShell.vue';
import GameBoxart from '@/components/archipelago/games/GameBoxart.vue';
import PlayerAvatar from '@/components/archipelago/players/PlayerAvatar.vue';
import CompletionTime from '@/components/archipelago/sessions/CompletionTime.vue';
import RecentSessions from '@/components/archipelago/sessions/RecentSessions.vue';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import ArchipelagoLayout from '@/layouts/ArchipelagoLayout.vue';
import { formatDate } from '@/lib/utils';
import { show as showGame } from '@/routes/archipelago/games';
import type { RecentSession } from '@/types';

defineProps<{
    player: { id: number; name: string; avatar: string | null };
    sessionCount: number;
    gameCount: number;
    sessions: RecentSession<{
        id: number;
        name: string;
        status: string;
        gameId: number;
        game: string;
        boxartUrl: string | null;
        finishedAt: string | null;
        elapsedTime: string | null;
    }>[];
    games: { id: number; name: string; boxartUrl: string | null; lastPlayedAt: string | null }[];
    topGames: { id: number; name: string; boxartUrl: string | null; sessionCount: number }[];
}>();
</script>

<template>
    <Head :title="`${player.name} Archipelago Profile`" />
    <ArchipelagoLayout>
        <ArchipelagoPageShell>
            <template #header>
                <p
                    class="text-xs font-bold tracking-[0.18em] text-indigo-700 uppercase dark:text-indigo-300"
                >
                    Archipelago Player Profile
                </p>
                <div class="mt-6 flex flex-col gap-8 lg:flex-row lg:items-start lg:justify-between">
                    <div class="flex items-center gap-5">
                        <PlayerAvatar
                            :name="player.name"
                            :src="player.avatar"
                            class="size-20 border-2 border-white/20 shadow-xl sm:size-24"
                            fallback-class="bg-indigo-500 text-3xl font-semibold text-black dark:text-white"
                        />
                        <div class="min-w-0">
                            <h1
                                class="mt-1 text-3xl font-bold tracking-tight wrap-break-word sm:text-4xl"
                            >
                                {{ player.name }}
                            </h1>
                        </div>
                    </div>
                    <section aria-labelledby="top-games-title" class="w-full max-w-md">
                        <h2 id="top-games-title" class="text-sm font-semibold">Top 3 Games</h2>
                        <p v-if="topGames.length === 0" class="mt-4 text-sm text-muted-foreground">
                            No games played yet.
                        </p>
                        <ol v-else class="mt-4 grid grid-cols-3 gap-3">
                            <li
                                v-for="game in topGames"
                                :key="game.id"
                                class="flex min-w-0 flex-col items-start gap-2 sm:flex-row"
                            >
                                <Link :href="showGame(game.id).url" :aria-label="game.name">
                                    <GameBoxart
                                        :src="game.boxartUrl"
                                        class="aspect-2/3 w-12 sm:w-16"
                                    />
                                </Link>
                                <div class="min-w-0">
                                    <Link
                                        :href="showGame(game.id).url"
                                        class="text-sm font-semibold wrap-break-word hover:underline"
                                    >
                                        {{ game.name }}
                                    </Link>
                                    <p class="mt-1 text-xs text-muted-foreground">
                                        {{ game.sessionCount }}
                                        {{ game.sessionCount === 1 ? 'session' : 'sessions' }}
                                    </p>
                                </div>
                            </li>
                        </ol>
                    </section>
                </div>
            </template>
            <RecentSessions :sessions="sessions">
                <template #default="{ slot }">
                    <div class="flex min-w-0 items-center gap-3">
                        <Link :href="showGame(slot.gameId).url" :aria-label="slot.game">
                            <GameBoxart :src="slot.boxartUrl" class="h-12 w-8" />
                        </Link>
                        <div class="min-w-0">
                            <Link
                                :href="showGame(slot.gameId).url"
                                class="font-medium wrap-break-word hover:underline"
                                >{{ slot.game }}</Link
                            >
                            <span class="text-muted-foreground"> · {{ slot.name }}</span>
                            <CompletionTime
                                class="mt-1"
                                :status="slot.status"
                                :finished-at="slot.finishedAt"
                                :elapsed-time="slot.elapsedTime"
                            />
                        </div>
                    </div>
                </template>
            </RecentSessions>

            <div class="space-y-6">
                <section aria-labelledby="overview-title">
                    <Card>
                        <CardHeader>
                            <div class="flex items-center justify-between gap-4">
                                <div>
                                    <CardTitle id="overview-title" class="text-xl"
                                        >Overview</CardTitle
                                    >
                                </div>
                                <Rocket
                                    class="size-5 shrink-0 text-muted-foreground"
                                    aria-hidden="true"
                                />
                            </div>
                        </CardHeader>
                        <CardContent class="grid grid-cols-2 gap-4">
                            <div>
                                <p class="text-2xl font-semibold">{{ sessionCount }}</p>
                                <p class="mt-1 text-sm text-muted-foreground">Sessions</p>
                            </div>
                            <div>
                                <p class="text-2xl font-semibold">{{ gameCount }}</p>
                                <p class="mt-1 text-sm text-muted-foreground">Games</p>
                            </div>
                        </CardContent>
                    </Card>
                </section>

                <section aria-labelledby="games-title">
                    <Card>
                        <CardHeader>
                            <div class="flex items-center justify-between gap-4">
                                <div>
                                    <CardTitle id="games-title">Recent Games</CardTitle>
                                </div>
                                <Gamepad2
                                    class="size-5 shrink-0 text-muted-foreground"
                                    aria-hidden="true"
                                />
                            </div>
                        </CardHeader>
                        <CardContent>
                            <p v-if="games.length === 0" class="text-sm text-muted-foreground">
                                No games played yet.
                            </p>
                            <ul v-else class="divide-y divide-gray-200 dark:divide-white/10">
                                <li
                                    v-for="game in games"
                                    :key="game.id"
                                    class="flex items-start gap-3 py-4 first:pt-0 last:pb-0"
                                >
                                    <Link :href="showGame(game.id).url" :aria-label="game.name">
                                        <GameBoxart :src="game.boxartUrl" class="h-15 w-10" />
                                    </Link>
                                    <div class="min-w-0">
                                        <Link
                                            :href="showGame(game.id).url"
                                            class="text-sm font-semibold wrap-break-word hover:underline"
                                        >
                                            {{ game.name }}
                                        </Link>
                                        <p class="mt-1 text-xs text-muted-foreground">
                                            Played {{ formatDate(game.lastPlayedAt) }}
                                        </p>
                                    </div>
                                </li>
                            </ul>
                        </CardContent>
                    </Card>
                </section>
            </div>
        </ArchipelagoPageShell>
    </ArchipelagoLayout>
</template>
