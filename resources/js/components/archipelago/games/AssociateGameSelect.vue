<script setup lang="ts">
import type { AcceptableValue } from 'reka-ui';

import {
    Select,
    SelectContent,
    SelectItem,
    SelectTrigger,
    SelectValue,
} from '@/components/ui/select';
import type { ArchipelagoGameOption } from '@/types';

defineProps<{
    games: ArchipelagoGameOption[];
    modelValue: string | null;
    disabled?: boolean;
}>();

const emit = defineEmits<{
    'update:modelValue': [value: string | null];
}>();

function updateSelectedGame(value: AcceptableValue): void {
    emit(
        'update:modelValue',
        typeof value === 'string' || typeof value === 'number' || typeof value === 'bigint'
            ? String(value)
            : null,
    );
}
</script>

<template>
    <Select :model-value="modelValue" :disabled="disabled" @update:model-value="updateSelectedGame">
        <SelectTrigger class="w-full" aria-label="Select an unlinked Archipelago game">
            <SelectValue placeholder="Choose a game..." />
        </SelectTrigger>
        <SelectContent>
            <SelectItem v-for="game in games" :key="game.id" :value="String(game.id)">
                {{ game.name }}
            </SelectItem>
        </SelectContent>
    </Select>
</template>
