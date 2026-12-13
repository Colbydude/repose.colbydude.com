<script setup lang="ts">
import { Search } from '@lucide/vue';

import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Spinner } from '@/components/ui/spinner';

defineProps<{
    modelValue: string;
    searching: boolean;
    disabled?: boolean;
}>();

const emit = defineEmits<{
    'update:modelValue': [value: string];
    submit: [];
}>();
</script>

<template>
    <form class="flex flex-col gap-3 sm:flex-row" @submit.prevent="emit('submit')">
        <label class="sr-only" for="steamgrid-query">Search SteamGridDB</label>
        <div class="relative min-w-0 flex-1">
            <Search
                class="pointer-events-none absolute top-1/2 left-3 size-4 -translate-y-1/2 text-muted-foreground"
                aria-hidden="true"
            />
            <Input
                id="steamgrid-query"
                type="search"
                :model-value="modelValue"
                maxlength="255"
                autocomplete="off"
                placeholder="Search by game title"
                class="h-11 pl-9"
                :disabled="searching || disabled"
                @update:model-value="emit('update:modelValue', String($event))"
            />
        </div>
        <Button
            type="submit"
            class="h-11 shrink-0"
            :disabled="searching || disabled || !modelValue.trim()"
        >
            <Spinner v-if="searching" />
            <Search v-else class="size-4" aria-hidden="true" />
            {{ searching ? 'Searching' : 'Search' }}
        </Button>
    </form>
</template>
