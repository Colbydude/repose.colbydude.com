<script setup lang="ts">
import { Link, usePage } from '@inertiajs/vue3';
import { ChevronDown, LogOut, Settings } from '@lucide/vue';
import { computed } from 'vue';

import {
    DropdownMenu,
    DropdownMenuContent,
    DropdownMenuItem,
    DropdownMenuLabel,
    DropdownMenuSeparator,
    DropdownMenuTrigger,
} from '@/components/ui/dropdown-menu';
import { login, logout } from '@/routes';
import { edit as settings } from '@/routes/appearance';

import UserInfo from './UserInfo.vue';

const page = usePage();
const user = computed(() => page.props.auth.user);
</script>

<template>
    <div class="ml-auto hidden sm:block">
        <DropdownMenu v-if="user">
            <DropdownMenuTrigger as-child>
                <button
                    type="button"
                    class="flex items-center gap-2 rounded-md text-sm font-medium text-slate-700 transition hover:text-slate-950 focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-indigo-500 dark:text-slate-300 dark:hover:text-white dark:focus-visible:outline-indigo-400"
                    aria-label="Open user menu"
                >
                    <UserInfo :user="user" />
                    <ChevronDown class="size-4" aria-hidden="true" />
                </button>
            </DropdownMenuTrigger>
            <DropdownMenuContent align="end" class="w-52">
                <DropdownMenuLabel class="p-0 font-normal">
                    <div class="flex items-center gap-2 px-1 py-1.5 text-left text-sm">
                        <UserInfo :user="user" :show-email="true" />
                    </div>
                </DropdownMenuLabel>
                <DropdownMenuSeparator />
                <DropdownMenuItem as-child>
                    <Link :href="settings().url">
                        <Settings aria-hidden="true" />
                        Account Settings
                    </Link>
                </DropdownMenuItem>
                <DropdownMenuItem as-child>
                    <Link :href="logout().url" method="post" as="button" class="w-full">
                        <LogOut aria-hidden="true" />
                        Logout
                    </Link>
                </DropdownMenuItem>
            </DropdownMenuContent>
        </DropdownMenu>
        <a
            v-else
            :href="login().url"
            class="text-sm font-medium text-slate-700 hover:text-slate-950 dark:text-slate-300 dark:hover:text-white"
            >Login</a
        >
    </div>
</template>
