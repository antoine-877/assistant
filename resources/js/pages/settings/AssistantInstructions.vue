<script setup>
import { Form, Head } from '@inertiajs/vue3';
import { ref } from 'vue';
import { update } from '@/routes/assistant-instructions';

const props = defineProps({ instructions: { type: String, default: '' } });
const text = ref(props.instructions);
</script>

<template>
    <Head title="Mes instructions" />
    <section class="space-y-5">
        <div>
            <h1 class="text-xl font-semibold">Mes instructions</h1>
            <p class="mt-2 text-sm text-muted-foreground">
                Ces instructions s’ajoutent à la personnalité de Yoru dans
                toutes tes conversations.
            </p>
        </div>
        <Form
            v-bind="update.form()"
            v-slot="{ errors, processing, recentlySuccessful }"
            class="space-y-3"
        >
            <label for="assistant-instructions" class="text-sm font-medium"
                >Instructions personnelles</label
            >
            <textarea
                id="assistant-instructions"
                v-model="text"
                name="assistant_instructions"
                maxlength="500"
                rows="7"
                class="block w-full rounded-lg border border-input bg-background p-3 text-foreground"
                placeholder="Par exemple, explique les concepts avec des exemples courts."
            />
            <p class="text-xs text-muted-foreground">
                {{ Array.from(text).length }} / 500 caractères
            </p>
            <p
                v-if="errors.assistant_instructions"
                class="text-sm text-destructive"
            >
                {{ errors.assistant_instructions }}
            </p>
            <button
                type="submit"
                :disabled="processing"
                class="rounded-lg bg-primary px-4 py-2 text-sm font-medium text-primary-foreground disabled:opacity-50"
            >
                Enregistrer
            </button>
            <span
                v-if="recentlySuccessful"
                class="ml-3 text-sm text-muted-foreground"
                >Instructions enregistrées.</span
            >
        </Form>
    </section>
</template>
