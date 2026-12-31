<script setup>
import { Form, Link, usePage } from '@inertiajs/vue3';
import { computed, ref } from 'vue';
import { getInitials } from '@/composables/useInitials';
import { logout } from '@/routes';
import { index as chat } from '@/routes/chat';
import { edit as instructions } from '@/routes/assistant-instructions';
import { edit as profile } from '@/routes/profile';
import { edit as appearance } from '@/routes/appearance';
import { edit as language } from '@/routes/language';
import { edit as security } from '@/routes/security';

const page = usePage();
const user = computed(() => page.props.auth?.user);
const menu = ref(null);
const currentPath = computed(() => page.url.split('?')[0]);

function closeMenu() {
    if (menu.value) {
        menu.value.open = false;
    }
}
</script>

<template>
    <header
        class="yoru-header relative z-50 flex h-16 shrink-0 items-center justify-between gap-2 border-b border-[#2A1F42] bg-[#07080F] px-3 text-[#F4F6FF] sm:gap-4 sm:px-6"
    >
        <div class="flex min-w-0 items-center gap-5">
            <slot />
            <Link
                :href="chat()"
                class="flex items-center gap-2 font-semibold tracking-wider uppercase"
            >
                <span class="text-xl text-[#9B7EDE]" aria-hidden="true"
                    >✦</span
                > <span class="hidden sm:inline">Yoru</span>
            </Link>
        </div>
        <div class="flex items-center gap-3 sm:gap-5">
            <nav
                aria-label="Navigation principale"
                class="flex items-center gap-3 text-sm sm:gap-5"
            >
                <Link
                    :href="chat()"
                    :class="
                        currentPath.startsWith('/chat')
                            ? 'text-[#9B7EDE]'
                            : 'text-[#F4F6FF]/70'
                    "
                    >Assistant</Link
                >
                <Link
                    :href="instructions()"
                    :class="
                        currentPath === instructions.url()
                            ? 'text-[#9B7EDE]'
                            : 'text-[#F4F6FF]/70'
                    "
                    >Mes instructions</Link
                >
            </nav>
            <details
                v-if="user"
                ref="menu"
                class="relative"
                @keydown.esc="closeMenu"
            >
                <summary
                    class="flex cursor-pointer list-none items-center gap-2 rounded-lg p-1.5 hover:bg-[#111629]"
                    aria-label="Menu du compte"
                >
                    <img
                        v-if="user.avatar"
                        :src="user.avatar"
                        alt=""
                        class="h-9 w-9 rounded-full object-cover"
                    />
                    <span
                        v-else
                        class="flex h-9 w-9 items-center justify-center rounded-full bg-[#2A1F42] text-sm font-semibold text-[#9B7EDE]"
                        >{{ getInitials(user.name) }}</span
                    >
                    <span class="hidden text-xs sm:inline" aria-hidden="true"
                        >⌄</span
                    >
                </summary>
                <div
                    class="absolute right-0 mt-2 w-56 space-y-1 rounded-xl border border-[#2A1F42] bg-[#111629] p-2 text-sm shadow-xl"
                >
                    <div class="border-b border-[#2A1F42] px-3 py-2">
                        <p class="font-semibold">{{ user.name }}</p>
                        <p class="truncate text-xs text-[#F4F6FF]/60">
                            {{ user.email }}
                        </p>
                    </div>
                    <p class="px-3 pt-2 text-xs font-semibold text-[#9B7EDE]">
                        Paramètres
                    </p>
                    <Link
                        :href="profile()"
                        class="block rounded-lg px-3 py-2 hover:bg-[#2A1F42]"
                        @click="closeMenu"
                        >Informations du compte</Link
                    >
                    <Link
                        :href="language()"
                        class="block rounded-lg px-3 py-2 hover:bg-[#2A1F42]"
                        @click="closeMenu"
                        >Langue</Link
                    >
                    <Link
                        :href="appearance()"
                        class="block rounded-lg px-3 py-2 hover:bg-[#2A1F42]"
                        @click="closeMenu"
                        >Thème</Link
                    >
                    <Link
                        :href="instructions()"
                        class="block rounded-lg px-3 py-2 hover:bg-[#2A1F42]"
                        @click="closeMenu"
                        >Mes instructions</Link
                    >
                    <Form
                        v-bind="logout.form()"
                        class="border-t border-[#2A1F42] pt-1"
                    >
                        <button
                            class="w-full rounded-lg px-3 py-2 text-left hover:bg-[#2A1F42]"
                            type="submit"
                        >
                            <Link
                                :href="security()"
                                class="block rounded-lg px-3 py-2 hover:bg-[#2A1F42]"
                                @click="closeMenu"
                                >Sécurité et mot de passe</Link
                            >
                            Déconnexion
                        </button>
                    </Form>
                </div>
            </details>
        </div>
    </header>
</template>
