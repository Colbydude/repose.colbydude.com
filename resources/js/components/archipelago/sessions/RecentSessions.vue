<script setup lang="ts" generic="TSlot extends { id: number; status: string }">
import { Link } from '@inertiajs/vue3';
import { CalendarDays } from '@lucide/vue';
import type { VNode } from 'vue';

import { Badge } from '@/components/ui/badge';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { formatDate } from '@/lib/utils';
import { show as showSession } from '@/routes/archipelago/sessions';
import type { RecentSession } from '@/types';

defineProps<{ sessions: RecentSession<TSlot>[] }>();
defineSlots<{ default(props: { slot: TSlot }): VNode[] }>();
</script>

<template>
    <section aria-labelledby="sessions-title">
        <Card class="bg-transparent text-inherit">
            <CardHeader>
                <div class="flex items-center justify-between gap-4">
                    <CardTitle id="sessions-title" class="text-xl">Recent Sessions</CardTitle>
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
                                <slot :slot="slot" />
                                <span class="text-muted-foreground">{{ slot.status }}</span>
                            </li>
                        </ul>
                    </li>
                </ul>
            </CardContent>
        </Card>
    </section>
</template>
