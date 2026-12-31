<script setup>
import { Form, Head } from '@inertiajs/vue3';
import { ref } from 'vue';
import { useAppearance } from '@/composables/useAppearance';
import { messageColors } from '@/lib/messageColors';
import { update } from '@/routes/appearance';

const props = defineProps({
    nickname: { type: String, default: '' },
    messageColor: { type: String, default: 'violet' },
});

const selectedColor = ref(props.messageColor);

const { appearance, updateAppearance } = useAppearance();
const themes = [
    { value: 'system', label: 'Selon le navigateur' },
    { value: 'light', label: 'Clair' },
    { value: 'dark', label: 'Sombre' },
];
</script>

<template>
    <Head title="Thème" />
    <section class="space-y-4">
        <h2 class="text-xl font-semibold">Thème</h2>
        <p class="text-sm text-muted-foreground">
            Choisis l’apparence de Yoru sur cet appareil.
        </p>
        <fieldset class="flex flex-wrap gap-3">
            <legend class="sr-only">Apparence</legend>
            <label
                v-for="theme in themes"
                :key="theme.value"
                class="flex cursor-pointer items-center gap-2 rounded-lg border border-border px-3 py-2 text-sm"
            >
                <input
                    type="radio"
                    name="theme"
                    :value="theme.value"
                    :checked="appearance === theme.value"
                    @change="updateAppearance(theme.value)"
                />
                {{ theme.label }}
            </label>
        </fieldset>
        <Form
            v-bind="update.form()"
            v-slot="{ errors, processing, recentlySuccessful }"
            class="space-y-5 border-t border-border pt-5"
        >
            <div class="space-y-2">
                <label for="nickname" class="block text-sm font-medium"
                    >Pseudo</label
                >
                <p class="text-sm text-muted-foreground">
                    Le nom que Yoru utilisera pour s’adresser à toi.
                </p>
                <input
                    id="nickname"
                    name="nickname"
                    :value="nickname"
                    maxlength="40"
                    class="w-full rounded-lg border border-input bg-background px-3 py-2"
                />
                <p v-if="errors.nickname" class="text-sm text-destructive">
                    {{ errors.nickname }}
                </p>
            </div>
            <fieldset class="space-y-2">
                <legend class="text-sm font-medium">
                    Couleur de tes messages
                </legend>
                <div class="flex flex-wrap gap-3">
                    <label
                        v-for="color in messageColors"
                        :key="color.value"
                        class="flex cursor-pointer items-center gap-2 rounded-lg border border-border px-3 py-2 text-sm"
                    >
                        <input
                            v-model="selectedColor"
                            type="radio"
                            name="message_color"
                            :value="color.value"
                        />
                        <span
                            class="h-5 w-5 rounded-full border border-black/15"
                            :style="{ backgroundColor: color.background }"
                        />
                        {{ color.label }}
                    </label>
                </div>
                <p v-if="errors.message_color" class="text-sm text-destructive">
                    {{ errors.message_color }}
                </p>
            </fieldset>
            <button
                type="submit"
                :disabled="processing"
                class="rounded-lg bg-primary px-4 py-2 text-sm font-medium text-primary-foreground disabled:opacity-50"
            >
                Enregistrer
            </button>
            <span
                v-if="recentlySuccessful"
                class="text-sm text-muted-foreground"
                >Préférences enregistrées.</span
            >
        </Form>
    </section>
</template>
