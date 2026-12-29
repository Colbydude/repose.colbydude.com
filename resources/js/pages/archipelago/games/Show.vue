<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { Rocket, Users } from '@lucide/vue';

import ArchipelagoPageShell from '@/components/archipelago/ArchipelagoPageShell.vue';
import GameBoxart from '@/components/archipelago/games/GameBoxart.vue';
import PlayerAvatar from '@/components/archipelago/players/PlayerAvatar.vue';
import CompletionTime from '@/components/archipelago/sessions/CompletionTime.vue';
import RecentSessions from '@/components/archipelago/sessions/RecentSessions.vue';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { buttonVariants } from '@/components/ui/button';
import ArchipelagoLayout from '@/layouts/ArchipelagoLayout.vue';
import { edit as editArtwork } from '@/routes/archipelago/games/artwork';
import { show as showPlayer } from '@/routes/archipelago/players';
import type { RecentSession } from '@/types';

defineProps<{
    game: { id: number; name: string; boxartUrl: string | null; logoUrl: string | null };
    playerCount: number;
    canEditArtwork: boolean;
    sessions: RecentSession<{
        id: number;
        name: string;
        status: string;
        playerId: number;
        playerName: string;
        playerAvatar: string | null;
        finishedAt: string | null;
        elapsedTime: string | null;
    }>[];
    topPlayers: { id: number; name: string; avatar: string | null; sessionCount: number }[];
}>();
</script>

<template>
    <Head :title="`${game.name} Archipelago Game`" />
    <ArchipelagoLayout>
        <ArchipelagoPageShell>
            <template #header>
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
                        <Link
                            v-if="canEditArtwork"
                            :href="editArtwork(game.id).url"
                            :class="
                                buttonVariants({ variant: 'outline', size: 'sm', class: 'mt-4' })
                            "
                        >
                            Edit artwork
                        </Link>
                    </div>
                </div>
            </template>
            <RecentSessions :sessions="sessions">
                <template #default="{ slot }">
                    <div class="flex min-w-0 items-center gap-3">
                        <PlayerAvatar
                            :name="slot.playerName"
                            :src="slot.playerAvatar"
                            class="size-10"
                        />
                        <div class="min-w-0">
                            <Link
                                :href="showPlayer(slot.playerId).url"
                                class="font-medium wrap-break-word hover:underline"
                                >{{ slot.playerName }}</Link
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
                                    <PlayerAvatar
                                        :name="player.name"
                                        :src="player.avatar"
                                        class="size-10"
                                    />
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
        </ArchipelagoPageShell>
    </ArchipelagoLayout>
</template>
