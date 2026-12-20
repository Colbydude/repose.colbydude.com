<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { CalendarDays, Rocket, Users } from '@lucide/vue';

import GameBoxart from '@/components/archipelago/games/GameBoxart.vue';
import CompletionTime from '@/components/archipelago/sessions/CompletionTime.vue';
import { Avatar, AvatarFallback, AvatarImage } from '@/components/ui/avatar';
import { Badge } from '@/components/ui/badge';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import Container from '@/components/ui/container/Container.vue';
import ArchipelagoLayout from '@/layouts/ArchipelagoLayout.vue';
import { formatDate, formatDateTime } from '@/lib/utils';
import { show as showGame } from '@/routes/archipelago/games';
import { show as showPlayer } from '@/routes/archipelago/players';

defineProps<{
    session: {
        id: string;
        season: number | null;
        createdAt: string | null;
        finishedAt: string | null;
        elapsedTime: string | null;
        startedBy: { id: number; name: string } | null;
    };
    playerCount: number;
    gameCount: number;
    finishedCount: number;
    slots: {
        id: number;
        name: string;
        status: string;
        finishedAt: string | null;
        elapsedTime: string | null;
        player: { id: number; name: string; avatar: string | null };
        game: { id: number; name: string; boxartUrl: string | null };
    }[];
}>();
</script>

<template>
    <Head title="Archipelago Session" />
    <ArchipelagoLayout>
        <div
            class="border-b border-indigo-400/10 bg-linear-to-br from-slate-100 via-slate-200 to-indigo-200 text-inherit dark:from-slate-950 dark:via-slate-900 dark:to-indigo-950"
        >
            <Container class="pt-10 pb-10 sm:pb-12">
                <p
                    class="text-xs font-bold tracking-[0.18em] text-indigo-700 uppercase dark:text-indigo-300"
                >
                    Archipelago Session
                </p>
                <div class="mt-4 flex flex-wrap items-center gap-3">
                    <h1 class="text-3xl font-bold tracking-tight sm:text-4xl">
                        {{
                            session.season !== null
                                ? `Season ${session.season}`
                                : 'Unranked Session'
                        }}
                        &middot; {{ formatDate(session.createdAt) }}
                    </h1>
                    <Badge variant="outline">{{
                        session.finishedAt ? 'Finished' : 'In Progress'
                    }}</Badge>
                </div>
                <p class="mt-3 text-sm text-muted-foreground">{{ session.id }}</p>
                <p v-if="session.startedBy" class="mt-1 text-sm text-muted-foreground">
                    Started by
                    <Link
                        :href="showPlayer(session.startedBy.id).url"
                        class="font-medium text-foreground hover:underline"
                        >{{ session.startedBy.name }}</Link
                    >
                </p>
            </Container>
        </div>

        <Container class="grid gap-6 lg:grid-cols-[minmax(0,2fr)_minmax(16rem,1fr)]">
            <section aria-labelledby="players-title">
                <Card class="bg-transparent text-inherit">
                    <CardHeader>
                        <div class="flex items-center justify-between gap-4">
                            <CardTitle id="players-title" class="text-xl">Players</CardTitle>
                            <Users
                                class="size-5 shrink-0 text-muted-foreground"
                                aria-hidden="true"
                            />
                        </div>
                    </CardHeader>
                    <CardContent>
                        <p
                            v-if="slots.length === 0"
                            class="rounded-lg border border-dashed p-6 text-sm text-muted-foreground"
                        >
                            No players in this session yet.
                        </p>
                        <ul v-else class="divide-y divide-gray-200 dark:divide-white/10">
                            <li
                                v-for="slot in slots"
                                :key="slot.id"
                                class="flex items-start gap-4 py-5 first:pt-0 last:pb-0"
                            >
                                <Link
                                    :href="showGame(slot.game.id).url"
                                    :aria-label="slot.game.name"
                                >
                                    <GameBoxart :src="slot.game.boxartUrl" class="h-24 w-16" />
                                </Link>
                                <div class="min-w-0 flex-1">
                                    <div class="flex flex-wrap items-start justify-between gap-2">
                                        <Link
                                            :href="showGame(slot.game.id).url"
                                            class="font-semibold wrap-break-word hover:underline"
                                        >
                                            {{ slot.game.name }}
                                        </Link>
                                        <Badge variant="outline">{{ slot.status }}</Badge>
                                    </div>
                                    <div class="mt-3 flex items-center gap-2">
                                        <Avatar class="size-8">
                                            <AvatarImage
                                                v-if="slot.player.avatar"
                                                :src="slot.player.avatar"
                                                :alt="slot.player.name"
                                            />
                                            <AvatarFallback>{{
                                                slot.player.name.slice(0, 1).toUpperCase()
                                            }}</AvatarFallback>
                                        </Avatar>
                                        <div class="min-w-0 text-sm">
                                            <Link
                                                :href="showPlayer(slot.player.id).url"
                                                class="font-medium wrap-break-word hover:underline"
                                                >{{ slot.player.name }}</Link
                                            >
                                            <span class="text-muted-foreground">
                                                · {{ slot.name }}</span
                                            >
                                        </div>
                                    </div>
                                    <CompletionTime
                                        class="mt-2"
                                        :status="slot.status"
                                        :finished-at="slot.finishedAt"
                                        :elapsed-time="slot.elapsedTime"
                                    />
                                </div>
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
                        <CardContent class="grid grid-cols-2 gap-4">
                            <div>
                                <p class="text-2xl font-semibold">{{ playerCount }}</p>
                                <p class="mt-1 text-sm text-muted-foreground">Players</p>
                            </div>
                            <div>
                                <p class="text-2xl font-semibold">{{ gameCount }}</p>
                                <p class="mt-1 text-sm text-muted-foreground">Games</p>
                            </div>
                            <div>
                                <p class="text-2xl font-semibold">
                                    {{ finishedCount }} / {{ slots.length }}
                                </p>
                                <p class="mt-1 text-sm text-muted-foreground">Finished Slots</p>
                            </div>
                        </CardContent>
                    </Card>
                </section>
                <section aria-labelledby="dates-title">
                    <Card>
                        <CardHeader>
                            <div class="flex items-center justify-between gap-4">
                                <CardTitle id="dates-title"> Timeline </CardTitle>
                                <CalendarDays
                                    class="size-5 shrink-0 text-muted-foreground"
                                    aria-hidden="true"
                                />
                            </div>
                        </CardHeader>
                        <CardContent class="space-y-4 text-sm">
                            <div v-if="session.elapsedTime">
                                <p class="text-muted-foreground">Duration</p>
                                <p class="mt-1 font-medium">{{ session.elapsedTime }}</p>
                            </div>
                            <div>
                                <p class="text-muted-foreground">Created</p>
                                <p class="mt-1 font-medium">
                                    {{ formatDateTime(session.createdAt) }}
                                </p>
                            </div>
                            <div v-if="session.finishedAt">
                                <p class="text-muted-foreground">Finished</p>
                                <p class="mt-1 font-medium">
                                    {{ formatDateTime(session.finishedAt) }}
                                </p>
                            </div>
                        </CardContent>
                    </Card>
                </section>
            </div>
        </Container>
    </ArchipelagoLayout>
</template>
