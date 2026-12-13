<script setup lang="ts">
import { ImageOff } from '@lucide/vue';
import { ref } from 'vue';

import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { Card, CardContent } from '@/components/ui/card';
import { Spinner } from '@/components/ui/spinner';
import type { SteamGridCandidate } from '@/types';

defineProps<{
    candidate: SteamGridCandidate;
    saving: boolean;
    disabled?: boolean;
}>();

const emit = defineEmits<{
    choose: [candidate: SteamGridCandidate];
}>();

const imageFailed = ref(false);
</script>

<template>
    <Card class="gap-0 overflow-hidden py-0">
        <div class="relative aspect-2/3 bg-muted">
            <img
                v-if="candidate.boxartUrl && !imageFailed"
                :src="candidate.boxartUrl"
                :alt="`Boxart for ${candidate.name}`"
                class="size-full object-cover"
                loading="lazy"
                @error="imageFailed = true"
            />
            <div
                v-else
                class="flex size-full flex-col items-center justify-center gap-2 px-4 text-center text-sm text-muted-foreground"
            >
                <ImageOff class="size-6" aria-hidden="true" />
                No boxart preview available
            </div>
        </div>
        <CardContent class="flex flex-col gap-3 p-4">
            <div class="min-h-14">
                <h3 class="line-clamp-2 leading-5 font-medium">
                    {{ candidate.name }}
                </h3>
                <Badge variant="outline" class="mt-2">SteamGridDB #{{ candidate.id }}</Badge>
            </div>
            <Button
                variant="outline"
                class="w-full"
                :disabled="disabled"
                @click="emit('choose', candidate)"
            >
                <Spinner v-if="saving" />
                <span v-else>Use this match</span>
                <span v-if="saving" class="sr-only">Associating {{ candidate.name }}</span>
            </Button>
        </CardContent>
    </Card>
</template>
