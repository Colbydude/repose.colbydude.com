<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { Gamepad2 } from '@lucide/vue';

import GameBoxart from '@/components/archipelago/games/GameBoxart.vue';
import { buttonVariants } from '@/components/ui/button';
import { Card, CardContent, CardFooter, CardHeader, CardTitle } from '@/components/ui/card';
import { formatDate } from '@/lib/utils';
import { show as showGame } from '@/routes/archipelago/games';
import { index as playerGames } from '@/routes/archipelago/players/games';
import type { RecentGame } from '@/types';

defineProps<{ player: { id: number; name: string }; games: RecentGame[] }>();
</script>

<template>
    <section aria-labelledby="games-title">
        <Card>
            <CardHeader>
                <div class="flex items-center justify-between gap-4">
                    <div>
                        <CardTitle id="games-title">Recent Games</CardTitle>
                    </div>
                    <Gamepad2 class="size-5 shrink-0 text-muted-foreground" aria-hidden="true" />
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
            <CardFooter class="justify-end">
                <Link
                    :href="playerGames(player.id).url"
                    :class="buttonVariants({ variant: 'outline', size: 'sm' })"
                    :aria-label="`See all games played by ${player.name}`"
                >
                    See All
                </Link>
            </CardFooter>
        </Card>
    </section>
</template>
