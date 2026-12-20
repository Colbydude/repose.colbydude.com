<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { CalendarDays, Rocket, Users } from '@lucide/vue';
import { ref, watch } from 'vue';

import GameBoxart from '@/components/archipelago/games/GameBoxart.vue';
import CompletionTime from '@/components/archipelago/sessions/CompletionTime.vue';
import { Avatar, AvatarFallback, AvatarImage } from '@/components/ui/avatar';
import { Badge } from '@/components/ui/badge';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import Container from '@/components/ui/container/Container.vue';
import ArchipelagoLayout from '@/layouts/ArchipelagoLayout.vue';
import { formatDate } from '@/lib/utils';
import { show as showPlayer } from '@/routes/archipelago/players';
import { show as showSession } from '@/routes/archipelago/sessions';

const props = defineProps<{
    game: { id: number; name: string; boxartUrl: string | null; logoUrl: string | null };
    playerCount: number;
    sessions: {
        id: string;
        season: number | null;
        startedAt: string | null;
        finished: boolean;
        slots: {
            id: number;
            name: string;
            status: string;
            playerId: number;
            playerName: string;
            playerAvatar: string | null;
            finishedAt: string | null;
            elapsedTime: string | null;
        }[];
    }[];
    topPlayers: { id: number; name: string; avatar: string | null; sessionCount: number }[];
}>();
</script>

<template>
    <Head :title="`${game.name} Archipelago Game`" />
    <ArchipelagoLayout>
        <div
            class="border-b border-indigo-400/10 bg-linear-to-br from-slate-100 via-slate-200 to-indigo-200 text-inherit dark:from-slate-950 dark:via-slate-900 dark:to-indigo-950"
        >
            <Container class="pt-10 pb-10 sm:pb-12">
                <p
                    class="text-xs font-bold tracking-[0.18em] text-indigo-700 uppercase dark:text-indigo-300"
                >
                    Archipelago Game
                </p>
                <div class="mt-6 flex items-center gap-5">
                    <GameBoxart :src="game.boxartUrl" class="aspect-2/3 w-24 shadow-xl sm:w-32" />
                    <div class="min-w-0">
                        <h1 class="text-3xl font-bold tracking-tight wrap-break-word sm:text-4xl">
                            {{ game.name }}
                        </h1>
                    </div>
                </div>
            </Container>
        </div>

        <Container class="grid gap-6 lg:grid-cols-[minmax(0,2fr)_minmax(16rem,1fr)]">
            <section aria-labelledby="sessions-title">
                <Card class="bg-transparent text-inherit">
                    <CardHeader>
                        <div class="flex items-center justify-between gap-4">
                            <CardTitle id="sessions-title" class="text-xl"
                                >Recent Sessions</CardTitle
                            >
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
                                            <Avatar class="size-10">
                                                <AvatarImage
                                                    v-if="slot.playerAvatar"
                                                    :src="slot.playerAvatar"
                                                    :alt="slot.playerName"
                                                />
                                                <AvatarFallback>{{
                                                    slot.playerName.slice(0, 1).toUpperCase()
                                                }}</AvatarFallback>
                                            </Avatar>
                                            <div class="min-w-0">
                                                <Link
                                                    :href="showPlayer(slot.playerId).url"
                                                    class="font-medium wrap-break-word hover:underline"
                                                    >{{ slot.playerName }}</Link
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
                                <CardTitle id="overview-title" class="text-xl">Overview</CardTitle>
                                <Rocket
                                    class="size-5 shrink-0 text-muted-foreground"
                                    aria-hidden="true"
                                />
                            </div>
                        </CardHeader>
                        <CardContent>
                            <p class="text-2xl font-semibold">{{ playerCount }}</p>
                            <p class="mt-1 text-sm text-muted-foreground">Unique Players</p>
                        </CardContent>
                    </Card>
                </section>

                <section aria-labelledby="players-title">
                    <Card>
                        <CardHeader>
                            <div class="flex items-center justify-between gap-4">
                                <CardTitle id="players-title">Top Players</CardTitle>
                                <Users
                                    class="size-5 shrink-0 text-muted-foreground"
                                    aria-hidden="true"
                                />
                            </div>
                        </CardHeader>
                        <CardContent>
                            <p v-if="topPlayers.length === 0" class="text-sm text-muted-foreground">
                                No players yet.
                            </p>
                            <ol v-else class="divide-y divide-gray-200 dark:divide-white/10">
                                <li
                                    v-for="player in topPlayers"
                                    :key="player.id"
                                    class="flex items-center gap-3 py-4 first:pt-0 last:pb-0"
                                >
                                    <Avatar class="size-10">
                                        <AvatarImage
                                            v-if="player.avatar"
                                            :src="player.avatar"
                                            :alt="player.name"
                                        />
                                        <AvatarFallback>{{
                                            player.name.slice(0, 1).toUpperCase()
                                        }}</AvatarFallback>
                                    </Avatar>
                                    <div class="min-w-0">
                                        <Link
                                            :href="showPlayer(player.id).url"
                                            class="text-sm font-semibold wrap-break-word hover:underline"
                                            >{{ player.name }}</Link
                                        >
                                        <p class="mt-1 text-xs text-muted-foreground">
                                            {{ player.sessionCount }}
                                            {{ player.sessionCount === 1 ? 'session' : 'sessions' }}
                                        </p>
                                    </div>
                                </li>
                            </ol>
                        </CardContent>
                    </Card>
                </section>
            </div>
        </Container>
    </ArchipelagoLayout>
</template>
