<script setup>
import { computed, nextTick, onMounted, ref, watch } from 'vue';
import { Form, Head, Link, router } from '@inertiajs/vue3';
import YoruHeader from '@/components/YoruHeader.vue';
import { destroy, show } from '@/routes/chat';
import { renderSafeMarkdown } from '@/lib/markdown';
import { messageBubbleStyle } from '@/lib/messageColors';

const props = defineProps({
    models: { type: Object, default: () => ({}) },
    defaultModel: { type: String, default: 'openai/gpt-6-luna' },
    messageColor: { type: String, default: 'violet' },
    conversations: { type: Array, default: () => [] },
    conversation: { type: Object, default: null },
    messages: { type: Array, default: () => [] },
});

const bubbleStyle = computed(() => messageBubbleStyle(props.messageColor));

const question = ref('');
const selectedModel = ref(props.defaultModel);
const localMessages = ref(props.messages.map((message) => ({ ...message })));
const streamingContent = ref('');
const streamingReasoning = ref('');
const generating = ref(false);
const errorMessage = ref('');
const sidebarOpen = ref(false);
const conversationScroll = ref(null);
const startedConversationId = ref(props.conversation?.id ?? null);
const totalCost = ref(props.conversation?.total_cost ?? 0);

function formatCost(cost) {
    return `${Number(cost).toFixed(6)} $`;
}

function confirmDeletion(event) {
    if (
        !window.confirm(
            'Supprimer définitivement cette conversation et ses messages ?',
        )
    ) {
        event.preventDefault();
    }
}

const streamUrl = computed(() =>
    props.conversation?.id
        ? `/chat/conversations/${props.conversation.id}/messages`
        : '/chat/messages',
);

async function receiveResponse(text, model) {
    const csrfCookie = document.cookie
        .split('; ')
        .find((cookie) => cookie.startsWith('XSRF-TOKEN='));
    const response = await fetch(streamUrl.value, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            Accept: 'application/json',
            'X-Requested-With': 'XMLHttpRequest',
            'X-XSRF-TOKEN': csrfCookie
                ? decodeURIComponent(csrfCookie.slice(11))
                : '',
        },
        body: JSON.stringify({ question: text, model }),
    });

    if (!response.ok || !response.body) {
        throw new Error('Impossible d’envoyer la question à Yoru.');
    }

    const conversationId = response.headers.get('X-Conversation-Id');
    if (conversationId) {
        startedConversationId.value = Number(conversationId);
    }

    const reader = response.body.getReader();
    const decoder = new TextDecoder();
    let buffer = '';
    let completed = false;
    let usage = null;

    while (true) {
        const { value, done } = await reader.read();
        buffer += decoder.decode(value, { stream: !done });
        const frames = buffer.split('\n\n');
        buffer = frames.pop();

        for (const frame of frames) {
            if (!frame.startsWith('data: ')) {
                continue;
            }
            const event = JSON.parse(frame.slice(6));
            if (event.type === 'text') {
                streamingContent.value += event.delta;
            } else if (event.type === 'reasoning') {
                streamingReasoning.value += event.delta;
            } else if (event.type === 'done') {
                completed = true;
                usage = event;
            } else if (event.type === 'error') {
                throw new Error('Yoru n’a pas pu terminer sa réponse.');
            }
            scrollToBottom();
        }
        if (done) {
            break;
        }
    }

    if (!completed) {
        throw new Error('Yoru n’a pas pu terminer sa réponse.');
    }

    return usage;
}

watch(
    () => props.messages,
    (messages) => {
        localMessages.value = messages.map((message) => ({ ...message }));
    },
);

watch(
    () => props.conversation,
    (conversation) => {
        totalCost.value = conversation?.total_cost ?? 0;
    },
);

async function scrollToBottom() {
    await nextTick();
    if (conversationScroll.value) {
        conversationScroll.value.scrollTop =
            conversationScroll.value.scrollHeight;
    }
}

async function submitQuestion() {
    const text = question.value.trim();

    if (!text || generating.value || text.length > 4000) {
        if (text.length > 4000) {
            errorMessage.value =
                'La question ne peut pas dépasser 4000 caractères.';
        }
        return;
    }

    errorMessage.value = '';
    localMessages.value.push({
        id: `user-${Date.now()}`,
        role: 'user',
        content: text,
    });
    streamingContent.value = '';
    streamingReasoning.value = '';
    question.value = '';
    const model = selectedModel.value;
    generating.value = true;
    scrollToBottom();
    try {
        const usage = await receiveResponse(text, model);
        totalCost.value = usage.total_cost;
        localMessages.value.push({
            id: `assistant-${Date.now()}`,
            role: 'assistant',
            content: streamingContent.value,
            reasoning: streamingReasoning.value,
            model: usage.model,
            input_tokens: usage.input_tokens,
            output_tokens: usage.output_tokens,
            cost: usage.cost,
        });
        if (!props.conversation && startedConversationId.value) {
            router.visit(`/chat/conversations/${startedConversationId.value}`);
        }
    } catch (error) {
        errorMessage.value = error.message || 'Impossible de joindre Yoru.';
    } finally {
        generating.value = false;
        streamingContent.value = '';
        streamingReasoning.value = '';
    }
}

function safeMessage(content) {
    return renderSafeMarkdown(content);
}

onMounted(scrollToBottom);
</script>

<template>
    <Head title="Assistant" />

    <div
        class="yoru-chat flex h-dvh flex-col overflow-hidden bg-[#07080F] text-[#F4F6FF] antialiased selection:bg-[#9B7EDE]/30"
    >
        <YoruHeader>
            <button
                type="button"
                class="rounded-lg p-2 lg:hidden"
                aria-label="Ouvrir les discussions"
                @click="sidebarOpen = true"
            >
                ☰
            </button>
        </YoruHeader>
        <div class="flex min-h-0 flex-1">
            <button
                v-if="sidebarOpen"
                type="button"
                class="fixed inset-0 z-30 bg-[#07080F]/75 lg:hidden"
                aria-label="Fermer le menu"
                @click="sidebarOpen = false"
            />

            <aside
                :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
                class="fixed inset-y-0 left-0 z-40 flex w-72 shrink-0 flex-col border-r border-[#2A1F42] bg-[#111629] transition-transform duration-200 lg:static lg:translate-x-0"
            >
                <div
                    class="flex h-16 items-center justify-between border-b border-[#2A1F42] px-5"
                >
                    <Link
                        href="/chat"
                        class="rounded-lg border border-[#9B7EDE]/50 px-3 py-2 text-sm"
                        @click="sidebarOpen = false"
                        >+ Nouvelle discussion</Link
                    >
                    <button
                        type="button"
                        class="rounded-lg p-1.5 text-white/70 hover:bg-[#2A1F42] lg:hidden"
                        aria-label="Fermer le menu"
                        @click="sidebarOpen = false"
                    >
                        ×
                    </button>
                </div>

                <div class="flex-1 space-y-6 overflow-y-auto px-3 py-4">
                    <div>
                        <div
                            class="px-3 pb-2 text-[11px] font-semibold tracking-wider text-[#9B7EDE]/80 uppercase"
                        >
                            Conversations récentes
                        </div>
                        <div class="space-y-1 text-sm">
                            <div
                                v-for="item in conversations"
                                :key="item.id"
                                class="flex items-center gap-1"
                            >
                                <Link
                                    :href="show(item.id)"
                                    :class="
                                        conversation?.id === item.id
                                            ? 'bg-[#2A1F42]/70 text-[#F4F6FF]'
                                            : 'text-[#F4F6FF]/65 hover:bg-[#2A1F42]/45 hover:text-[#F4F6FF]'
                                    "
                                    class="block min-w-0 flex-1 truncate rounded-lg px-3 py-2"
                                    @click="sidebarOpen = false"
                                >
                                    {{ item.title }}
                                </Link>
                                <Form
                                    v-bind="destroy.form(item.id)"
                                    v-slot="{ processing }"
                                >
                                    <input
                                        type="hidden"
                                        name="current_conversation_id"
                                        :value="conversation?.id ?? ''"
                                    />
                                    <button
                                        type="submit"
                                        :disabled="processing"
                                        class="rounded-lg p-2 text-[#9B7EDE] hover:bg-[#2A1F42]"
                                        :aria-label="`Supprimer ${item.title}`"
                                        @click="confirmDeletion"
                                    >
                                        ×
                                    </button>
                                </Form>
                            </div>
                            <p
                                v-if="conversations.length === 0"
                                class="px-3 py-2 text-xs text-[#F4F6FF]/45"
                            >
                                Tes prochaines discussions apparaîtront ici.
                            </p>
                        </div>
                    </div>
                </div>
            </aside>

            <div class="flex min-w-0 flex-1 flex-col bg-[#07080F]">
                <header
                    class="flex h-16 shrink-0 items-center justify-between gap-3 border-b border-[#2A1F42] bg-[#07080F]/90 px-4 backdrop-blur sm:px-6"
                >
                    <div class="min-w-0">
                        <h1 class="truncate text-sm font-semibold">
                            {{ conversation?.title || 'Nouvelle conversation' }}
                        </h1>
                        <p class="text-[11px] text-[#9B7EDE]">
                            Coût total : {{ formatCost(totalCost) }}
                        </p>
                    </div>
                    <div class="flex shrink-0 items-center gap-2">
                        <label for="model-select" class="text-xs text-[#9B7EDE]"
                            >Modèle</label
                        >
                        <select
                            id="model-select"
                            v-model="selectedModel"
                            :disabled="generating"
                            class="rounded-lg border border-[#2A1F42] bg-[#111629] px-2 py-2 text-xs"
                        >
                            <option
                                v-for="(name, id) in models"
                                :key="id"
                                :value="id"
                            >
                                {{ name }}
                            </option>
                        </select>
                    </div>
                </header>

                <main
                    ref="conversationScroll"
                    class="flex-1 overflow-y-auto px-4 py-6 sm:px-8"
                >
                    <div
                        class="mx-auto flex min-h-full w-full max-w-3xl flex-col justify-end gap-5"
                    >
                        <div
                            v-if="localMessages.length === 0 && !generating"
                            class="mx-auto my-auto max-w-md text-center"
                        >
                            <div
                                class="mx-auto mb-4 flex h-14 w-14 items-center justify-center rounded-full border border-[#9B7EDE]/40 bg-[#111629] text-2xl text-[#9B7EDE]"
                            >
                                ✦
                            </div>
                            <h2 class="text-xl font-semibold">
                                Que veux-tu découvrir ?
                            </h2>
                            <p class="mt-2 text-sm text-[#F4F6FF]/55">
                                Pose une question ou demande à Yoru de retrouver
                                une information.
                            </p>
                        </div>

                        <article
                            v-for="message in localMessages"
                            :key="message.id"
                            :class="
                                message.role === 'user'
                                    ? 'ml-auto max-w-[82%] rounded-2xl rounded-br-md px-4 py-3'
                                    : 'mr-auto max-w-[88%] border-b border-[#2A1F42]/50 pb-4'
                            "
                            :style="
                                message.role === 'user'
                                    ? bubbleStyle
                                    : undefined
                            "
                            class="text-sm leading-7"
                        >
                            <p
                                v-if="message.role === 'user'"
                                class="whitespace-pre-wrap"
                            >
                                {{ message.content }}
                            </p>
                            <template v-else>
                                <details
                                    v-if="message.reasoning"
                                    class="mb-3 rounded-xl border border-[#2A1F42] bg-[#111629] p-3"
                                >
                                    <summary
                                        class="cursor-pointer text-xs font-semibold text-[#9B7EDE]"
                                    >
                                        Réflexion
                                    </summary>
                                    <p class="mt-2 text-xs whitespace-pre-wrap">
                                        {{ message.reasoning }}
                                    </p>
                                </details>
                                <div
                                    class="markdown-content"
                                    v-html="safeMessage(message.content)"
                                />
                                <p
                                    v-if="message.cost != null"
                                    class="mt-2 text-xs text-[#9B7EDE]"
                                >
                                    {{ models[message.model] || message.model }}
                                    · Entrée {{ message.input_tokens }} · Sortie
                                    {{ message.output_tokens }} ·
                                    {{ formatCost(message.cost) }}
                                </p>
                                <p v-else class="mt-2 text-xs text-[#9B7EDE]">
                                    Coût indisponible
                                </p>
                            </template>
                        </article>

                        <article
                            v-if="streamingContent || streamingReasoning"
                            class="mr-auto max-w-[88%] border-b border-[#2A1F42]/50 pb-4 text-sm leading-7"
                        >
                            <details
                                v-if="streamingReasoning"
                                class="mb-3 rounded-xl border border-[#2A1F42] bg-[#111629] p-3"
                            >
                                <summary
                                    class="cursor-pointer text-xs font-semibold text-[#9B7EDE]"
                                >
                                    Réflexion
                                </summary>
                                <p class="mt-2 text-xs whitespace-pre-wrap">
                                    {{ streamingReasoning }}
                                </p>
                            </details>
                            <div
                                class="markdown-content"
                                v-html="safeMessage(streamingContent)"
                            />
                        </article>

                        <p
                            v-if="generating && !streamingContent"
                            class="mr-auto text-xs text-[#9B7EDE]"
                        >
                            Yoru réfléchit…
                        </p>
                        <p
                            v-if="errorMessage"
                            class="rounded-xl border border-red-400/30 bg-red-400/10 px-4 py-3 text-sm text-red-200"
                        >
                            {{ errorMessage }}
                        </p>
                    </div>
                </main>

                <footer
                    class="shrink-0 border-t border-[#2A1F42] bg-[#07080F] px-4 py-4 sm:px-6"
                >
                    <form
                        class="mx-auto max-w-3xl"
                        @submit.prevent="submitQuestion"
                    >
                        <div
                            class="flex items-end gap-2 rounded-2xl border border-[#2A1F42] bg-[#111629] p-2 focus-within:border-[#9B7EDE]/70"
                        >
                            <textarea
                                v-model="question"
                                rows="1"
                                maxlength="4000"
                                :disabled="generating"
                                placeholder="Écris à Yoru…"
                                class="max-h-32 min-h-11 flex-1 resize-none bg-transparent px-3 py-2 text-sm outline-none placeholder:text-[#F4F6FF]/35 disabled:opacity-60"
                                @keydown.enter.exact.prevent="submitQuestion"
                            />
                            <button
                                type="submit"
                                :disabled="generating || !question.trim()"
                                class="mb-1 flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-[#F4F6FF] text-[#07080F] disabled:cursor-not-allowed disabled:opacity-40"
                                aria-label="Envoyer"
                            >
                                ↑
                            </button>
                        </div>
                    </form>
                </footer>
            </div>
        </div>
    </div>
</template>

<style>
html:not(.dark) .yoru-chat,
html:not(.dark) .yoru-chat [class*='bg-[#07080F]'] {
    background-color: #f8f6ff;
    color: #242039;
}
html:not(.dark) .yoru-chat [class*='bg-[#111629]'] {
    background-color: #eeebf8;
}
html:not(.dark) .yoru-chat [class*='bg-[#2A1F42]'] {
    background-color: #e2daf4;
}
html:not(.dark) .yoru-chat [class*='text-[#F4F6FF]'] {
    color: #302748;
}
html:not(.dark) .yoru-chat [class*='text-[#9B7EDE]'] {
    color: #6543a7;
}
html:not(.dark) .yoru-chat [class*='border-[#2A1F42]'] {
    border-color: #d3cae5;
}
html:not(.dark) .yoru-header,
html:not(.dark) .yoru-header details > div {
    background-color: #f8f6ff;
    color: #302748;
    border-color: #d3cae5;
}
html:not(.dark) .yoru-header [class*='text-[#F4F6FF]'] {
    color: #302748;
}
html:not(.dark) .yoru-header [class*='text-[#9B7EDE]'] {
    color: #6543a7;
}
.markdown-content h1,
.markdown-content h2,
.markdown-content h3 {
    margin-top: 0.75rem;
    margin-bottom: 0.35rem;
    font-weight: 700;
}
.markdown-content p {
    margin: 0.35rem 0;
}
.markdown-content ul,
.markdown-content ol {
    margin: 0.35rem 0;
    padding-left: 1.25rem;
}
.markdown-content ul {
    list-style: disc;
}
.markdown-content ol {
    list-style: decimal;
}
.markdown-content pre {
    overflow-x: auto;
    border: 1px solid #2a1f42;
    border-radius: 0.75rem;
    background: #111629;
    padding: 0.75rem;
}
.markdown-content code {
    font-family: ui-monospace, monospace;
}
.markdown-content table {
    width: 100%;
    border-collapse: collapse;
    margin: 0.5rem 0;
}
.markdown-content th,
.markdown-content td {
    border: 1px solid #2a1f42;
    padding: 0.35rem 0.5rem;
}
.markdown-content a {
    color: #9b7ede;
    text-decoration: underline;
}
</style>
