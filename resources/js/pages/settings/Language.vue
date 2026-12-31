<script setup>
import { Head } from '@inertiajs/vue3';
</script>

<template>
    <Head title="Langue" />
    <section class="space-y-3">
        <h1 class="text-xl font-semibold">Langue</h1>
        <p class="text-sm text-muted-foreground">
            La langue actuellement disponible dans Yoru est le français.
        </p>
        <label for="language" class="block text-sm font-medium"
            >Langue de l’interface</label
        >
        <select
            id="language"
            class="rounded-lg border border-input bg-background px-3 py-2"
        >
            <option value="fr">Français</option>
        </select>
    </section>
</template>
