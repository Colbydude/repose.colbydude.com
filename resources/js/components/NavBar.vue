<script setup lang="ts">
import { Link, usePage } from '@inertiajs/vue3';
import { Menu, X } from '@lucide/vue';
import { computed, ref, watch } from 'vue';

import { Collapsible, CollapsibleContent, CollapsibleTrigger } from '@/components/ui/collapsible';
import { login, logout } from '@/routes';
import { edit as settings } from '@/routes/appearance';
import { profile } from '@/routes/archipelago';
import { index as gamesIndex } from '@/routes/archipelago/games';

import MobileNavLink from './MobileNavLink.vue';
import NavLink from './NavLink.vue';
import NavUser from './NavUser.vue';
import SubNavLink from './SubNavLink.vue';
import UserInfo from './UserInfo.vue';
import Separator from './ui/separator/Separator.vue';

const page = usePage();
const user = computed(() => page.props.auth.user);
const path = computed(() => page.url.split(/[?#]/, 1)[0]);
const isHome = computed(() => path.value === '/');
const isArchipelago = computed(
    () => path.value === '/archipelago' || path.value.startsWith('/archipelago/'),
);
const isProfile = computed(
    () =>
        /^\/archipelago\/profile(\/|$)/.test(path.value) ||
        (/^\/archipelago\/players\/[^/]+(\/|$)/.test(path.value) &&
            page.props.isOwnProfile === true),
);
const isGames = computed(() => /^\/archipelago\/games(\/|$)/.test(path.value));
const isSettings = computed(() => /^\/settings(\/|$)/.test(path.value));
const menuOpen = ref(false);

watch(
    () => page.url,
    () => {
        menuOpen.value = false;
    },
);
</script>

<template>
    <header
        class="border-b border-slate-200 bg-white text-slate-900 dark:border-white/10 dark:bg-slate-950 dark:text-slate-100"
    >
        <Collapsible v-model:open="menuOpen" class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="flex items-center gap-10 py-4">
                <a href="/" class="font-semibold tracking-tight">
                    <span
                        >Colbydude's
                        <span class="text-slate-500 dark:text-slate-400"> Repose</span></span
                    >
                </a>
                <nav
                    aria-label="Navigation"
                    class="hidden gap-6 self-stretch text-sm font-medium sm:flex"
                >
                    <NavLink href="/" :inertia="false" :active="isHome" current="page">
                        Home
                    </NavLink>
                    <NavLink v-if="user" :href="profile().url" :active="isArchipelago">
                        Archipelago
                    </NavLink>
                </nav>

                <NavUser />

                <CollapsibleTrigger as-child>
                    <button
                        type="button"
                        class="ml-auto rounded-md p-2 text-slate-600 hover:bg-slate-100 hover:text-slate-950 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-500 sm:hidden dark:text-slate-300 dark:hover:bg-white/10 dark:hover:text-white dark:focus-visible:outline-indigo-400"
                        :aria-label="menuOpen ? 'Close navigation menu' : 'Open navigation menu'"
                    >
                        <X v-if="menuOpen" class="size-5" aria-hidden="true" />
                        <Menu v-else class="size-5" aria-hidden="true" />
                    </button>
                </CollapsibleTrigger>
            </div>
            <CollapsibleContent class="pb-4 sm:hidden">
                <nav
                    aria-label="Mobile Navigation"
                    class="-mx-4 flex flex-col gap-1 text-sm font-medium"
                >
                    <MobileNavLink href="/" :inertia="false" :active="isHome" current="page"
                        >Home</MobileNavLink
                    >
                    <template v-if="user">
                        <MobileNavLink
                            :href="profile().url"
                            :active="isArchipelago"
                            @click="menuOpen = false"
                            >Archipelago</MobileNavLink
                        >
                        <Separator class="my-4 bg-slate-200 dark:bg-white/10" />
                        <div class="flex items-center gap-2 px-4 py-1.5 text-left text-sm">
                            <UserInfo :user="user" :show-email="true" />
                        </div>
                        <MobileNavLink
                            :href="settings().url"
                            :active="isSettings"
                            @click="menuOpen = false"
                            >Account Settings</MobileNavLink
                        >
                        <Link
                            :href="logout().url"
                            method="post"
                            as="button"
                            class="border-l-4 border-transparent px-4 py-2 text-left text-slate-700 hover:border-slate-400 hover:bg-slate-100 hover:text-slate-950 dark:text-slate-300 dark:hover:border-slate-600 dark:hover:bg-white/10 dark:hover:text-white"
                            >Logout</Link
                        >
                    </template>
                    <a
                        v-else
                        :href="login().url"
                        class="border-l-4 border-transparent px-4 py-2 text-slate-700 hover:border-slate-400 hover:bg-slate-100 hover:text-slate-950 dark:text-slate-300 dark:hover:border-slate-600 dark:hover:bg-white/10 dark:hover:text-white"
                        >Login</a
                    >
                </nav>
            </CollapsibleContent>
        </Collapsible>
        <nav
            v-if="user && isArchipelago"
            aria-label="Archipelago navigation"
            class="border-t border-slate-200 bg-slate-100 dark:border-white/10 dark:bg-slate-900"
        >
            <div class="mx-auto flex max-w-7xl gap-2 px-4 py-2 text-sm font-medium sm:px-6 lg:px-8">
                <SubNavLink :href="profile().url" :active="isProfile"> Profile </SubNavLink>
                <SubNavLink :href="gamesIndex().url" :active="isGames"> Games </SubNavLink>
            </div>
        </nav>
    </header>
</template>
