<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { useCurrentUrl } from '@/composables/useCurrentUrl';
import { edit as appearance } from '@/routes/appearance';
import { edit as instructions } from '@/routes/assistant-instructions';
import { edit as language } from '@/routes/language';
import { edit as profile } from '@/routes/profile';
import { edit as security } from '@/routes/security';

const items = [
    { title: 'Compte', href: profile() },
    { title: 'Sécurité', href: security() },
    { title: 'Langue', href: language() },
    { title: 'Thème', href: appearance() },
    { title: 'Mes instructions', href: instructions() },
];

const { isCurrentOrParentUrl } = useCurrentUrl();
</script>

<template>
    <div class="mx-auto max-w-4xl px-4 py-8 sm:px-6">
        <h1 class="text-2xl font-semibold">Paramètres</h1>
        <nav
            aria-label="Paramètres"
            class="my-5 flex flex-wrap gap-2 border-b border-border pb-4"
        >
            <Link
                v-for="item in items"
                :key="item.title"
                :href="item.href"
                :class="
                    isCurrentOrParentUrl(item.href)
                        ? 'bg-muted font-semibold'
                        : 'hover:bg-muted'
                "
                class="rounded-lg px-3 py-2 text-sm"
                >{{ item.title }}</Link
            >
        </nav>
        <main class="max-w-xl space-y-6"><slot /></main>
    </div>
</template>
