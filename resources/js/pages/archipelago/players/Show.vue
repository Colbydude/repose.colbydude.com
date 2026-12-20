<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { CalendarDays, Gamepad2, Rocket } from '@lucide/vue';

import GameBoxart from '@/components/archipelago/games/GameBoxart.vue';
import CompletionTime from '@/components/archipelago/sessions/CompletionTime.vue';
import { Avatar, AvatarFallback, AvatarImage } from '@/components/ui/avatar';
import { Badge } from '@/components/ui/badge';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import ArchipelagoLayout from '@/layouts/ArchipelagoLayout.vue';
import { formatDate } from '@/lib/utils';
import Container from '@/components/ui/container/Container.vue';
import { show as showGame } from '@/routes/archipelago/games';
import { show as showSession } from '@/routes/archipelago/sessions';

defineProps<{
    player: { id: number; name: string; avatar: string | null };
    sessionCount: number;
    gameCount: number;
    sessions: {
        id: string;
        season: number | null;
        startedAt: string | null;
        finished: boolean;
        slots: {
            id: number;
            name: string;
            status: string;
            gameId: number;
            game: string;
            boxartUrl: string | null;
            finishedAt: string | null;
            elapsedTime: string | null;
        }[];
    }[];
    games: { id: number; name: string; boxartUrl: string | null; lastPlayedAt: string | null }[];
    topGames: { id: number; name: string; boxartUrl: string | null; sessionCount: number }[];
}>();
</script>

<template>
    <Head :title="`${player.name} Archipelago Profile`" />
    <ArchipelagoLayout>
        <div
            class="border-b border-indigo-400/10 bg-linear-to-br from-slate-100 via-slate-200 to-indigo-200 text-inherit dark:from-slate-950 dark:via-slate-900 dark:to-indigo-950"
        >
            <Container class="pt-10 pb-10 sm:pb-12">
                <p
                    class="text-xs font-bold tracking-[0.18em] text-indigo-700 uppercase dark:text-indigo-300"
                >
                    Archipelago Player Profile
                </p>
                <div class="mt-6 flex flex-col gap-8 lg:flex-row lg:items-start lg:justify-between">
                    <div class="flex items-center gap-5">
                        <Avatar class="size-20 border-2 border-white/20 shadow-xl sm:size-24">
                            <AvatarImage
                                v-if="player.avatar"
                                :src="player.avatar"
                                :alt="player.name"
                            />
                            <AvatarFallback
                                class="bg-indigo-500 text-3xl font-semibold text-black dark:text-white"
                            >
                                {{ player.name.slice(0, 1).toUpperCase() }}
                            </AvatarFallback>
                        </Avatar>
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
            </Container>
        </div>

        <Container class="grid gap-6 lg:grid-cols-[minmax(0,2fr)_minmax(16rem,1fr)]">
            <section aria-labelledby="sessions-title">
                <Card class="bg-transparent text-inherit">
                    <CardHeader>
                        <div class="flex items-center justify-between gap-4">
                            <div>
                                <CardTitle id="sessions-title" class="text-xl"
                                    >Recent Sessions</CardTitle
                                >
                            </div>
                            <CalendarDays
                                class="size-5 shrink-0 text-muted-foreground"
                                aria-hidden="true"
                            />
                        </div>
                    </CardHeader>
                    <CardContent>
                        <p
                            v-if="sessions.length === 0"
                            class="rounded-lg border border-dashed p-6 text-sm text-muted-foreground"
                        >
                            No sessions played yet.
                        </p>
                        <ul v-else class="divide-y divide-gray-200 dark:divide-white/10">
                            <li
                                v-for="session in sessions"
                                :key="session.id"
                                class="py-5 first:pt-0 last:pb-0"
                            >
                                <div class="flex flex-wrap items-center justify-between gap-2">
                                    <div>
                                        <Link
                                            :href="showSession(session.id).url"
                                            class="font-semibold hover:underline"
                                        >
                                            {{
                                                session.season !== null
                                                    ? `Season ${session.season}`
                                                    : 'Unranked Session'
                                            }}
                                        </Link>
                                        <p class="mt-1 text-sm text-muted-foreground">
                                            {{ formatDate(session.startedAt) }}
                                        </p>
                                    </div>
                                    <Badge variant="outline">{{
                                        session.finished ? 'Finished' : 'In Progress'
                                    }}</Badge>
                                </div>
                                <ul class="mt-4 space-y-2">
                                    <li
                                        v-for="slot in session.slots"
                                        :key="slot.id"
                                        class="flex flex-wrap items-center justify-between gap-x-4 gap-y-1 rounded-lg bg-card px-3 py-2 text-sm text-card-foreground"
                                    >
                                        <div class="flex min-w-0 items-center gap-3">
                                            <Link
                                                :href="showGame(slot.gameId).url"
                                                :aria-label="slot.game"
                                            >
                                                <GameBoxart
                                                    :src="slot.boxartUrl"
                                                    class="h-12 w-8"
                                                />
                                            </Link>
                                            <div class="min-w-0">
                                                <Link
                                                    :href="showGame(slot.gameId).url"
                                                    class="font-medium wrap-break-word hover:underline"
                                                    >{{ slot.game }}</Link
                                                >
                                                <span class="text-muted-foreground">
                                                    · {{ slot.name }}</span
                                                >
                                                <CompletionTime
                                                    class="mt-1"
                                                    :status="slot.status"
                                                    :finished-at="slot.finishedAt"
                                                    :elapsed-time="slot.elapsedTime"
                                                />
                                            </div>
                                        </div>
                                        <span class="text-muted-foreground">{{ slot.status }}</span>
                                    </li>
                                </ul>
                            </li>
                        </ul>
                    </CardContent>
                </Card>
            </section>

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
        </Container>
    </ArchipelagoLayout>
</template>
