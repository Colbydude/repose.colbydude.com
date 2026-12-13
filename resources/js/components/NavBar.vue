<script setup lang="ts">
import { Link, usePage } from '@inertiajs/vue3';
import { Menu, X } from '@lucide/vue';
import { computed, ref, watch } from 'vue';

import { Collapsible, CollapsibleContent, CollapsibleTrigger } from '@/components/ui/collapsible';

import { login, logout } from '@/routes';
import { edit as settings } from '@/routes/appearance';
import { profile } from '@/routes/archipelago';

import NavUser from './NavUser.vue';
import UserInfo from './UserInfo.vue';
import Separator from './ui/separator/Separator.vue';

const page = usePage();
const user = computed(() => page.props.auth.user);
const menuOpen = ref(false);

watch(
    () => page.url,
    () => {
        menuOpen.value = false;
    },
);
</script>

<template>
    <header class="border-b border-white/10 bg-slate-950 text-slate-100">
        <Collapsible v-model:open="menuOpen" class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="flex items-center gap-10 py-4">
                <a href="/" class="font-semibold tracking-tight">
                    <span>Colbydude's <span class="text-slate-400"> Repose</span></span>
                </a>
                <nav
                    aria-label="Navigation"
                    class="hidden items-center gap-6 text-sm font-medium sm:flex"
                >
                    <a href="/" class="text-slate-300 transition hover:text-white">Home</a>
                    <Link
                        v-if="user"
                        :href="profile().url"
                        class="text-slate-300 transition hover:text-white"
                    >
                        Archipelago
                    </Link>
                </nav>

                <NavUser />

                <CollapsibleTrigger as-child>
                    <button
                        type="button"
                        class="ml-auto rounded-md p-2 text-slate-300 hover:bg-white/10 hover:text-white focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-400 sm:hidden"
                        :aria-label="menuOpen ? 'Close navigation menu' : 'Open navigation menu'"
                    >
                        <X v-if="menuOpen" class="size-5" aria-hidden="true" />
                        <Menu v-else class="size-5" aria-hidden="true" />
                    </button>
                </CollapsibleTrigger>
            </div>
            <CollapsibleContent class="pb-4 sm:hidden">
                <nav aria-label="Mobile Navigation" class="flex flex-col gap-1 text-sm font-medium">
                    <a
                        href="/"
                        class="rounded-md px-3 py-2 text-slate-300 hover:bg-white/10 hover:text-white"
                        >Home</a
                    >
                    <template v-if="user">
                        <Link
                            :href="profile().url"
                            class="rounded-md px-3 py-2 text-slate-300 hover:bg-white/10 hover:text-white"
                            @click="menuOpen = false"
                            >Archipelago</Link
                        >
                        <Separator class="my-4 bg-white/10" />
                        <div class="flex items-center gap-2 px-1 py-1.5 text-left text-sm">
                            <UserInfo :user="user" :show-email="true" />
                        </div>
                        <Link
                            :href="settings().url"
                            class="rounded-md px-3 py-2 text-slate-300 hover:bg-white/10 hover:text-white"
                            @click="menuOpen = false"
                            >Account Settings</Link
                        >
                        <Link
                            :href="logout().url"
                            method="post"
                            as="button"
                            class="rounded-md px-3 py-2 text-left text-slate-300 hover:bg-white/10 hover:text-white"
                            >Logout</Link
                        >
                    </template>
                    <a
                        v-else
                        :href="login().url"
                        class="rounded-md px-3 py-2 text-slate-300 hover:bg-white/10 hover:text-white"
                        >Login</a
                    >
                </nav>
            </CollapsibleContent>
        </Collapsible>
    </header>
</template>
