<script setup lang="ts">
import { Tooltip, TooltipContent, TooltipProvider, TooltipTrigger } from '@/components/ui/tooltip';
import { formatDateTime } from '@/lib/utils';

defineProps<{
    status: string;
    finishedAt: string | null;
    elapsedTime: string | null;
}>();

function completionLabel(status: string): string {
    return ['release', 'released'].includes(status.trim().toLowerCase()) ? 'Released' : 'Finished';
}
</script>

<template>
    <p v-if="finishedAt" class="text-xs text-muted-foreground">
        {{ completionLabel(status) }}
        <TooltipProvider v-if="elapsedTime">
            <Tooltip>
                <TooltipTrigger as-child>
                    <button
                        type="button"
                        class="underline decoration-dotted underline-offset-2 focus-visible:outline-2 focus-visible:outline-offset-2"
                    >
                        in {{ elapsedTime }}
                    </button>
                </TooltipTrigger>
                <TooltipContent>
                    {{ completionLabel(status) }} {{ formatDateTime(finishedAt) }}
                </TooltipContent>
            </Tooltip>
        </TooltipProvider>
        <template v-else>{{ formatDateTime(finishedAt) }}</template>
    </p>
</template>
