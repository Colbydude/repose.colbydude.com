<script setup lang="ts">
import type { HTMLAttributes } from 'vue';

import { Avatar, AvatarFallback, AvatarImage } from '@/components/ui/avatar';

defineProps<{
    name: string;
    src: string | null;
    fallbackClass?: HTMLAttributes['class'];
}>();
</script>

<template>
    <Avatar>
        <AvatarImage v-if="src" :src="src" :alt="name" />
        <AvatarFallback :class="fallbackClass">{{ name.slice(0, 1).toUpperCase() }}</AvatarFallback>
    </Avatar>
</template>
