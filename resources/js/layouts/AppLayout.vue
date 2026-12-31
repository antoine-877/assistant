<script setup lang="ts">
import YoruHeader from '@/components/YoruHeader.vue';
import { Toaster } from '@/components/ui/sonner';
import type { BreadcrumbItem } from '@/types';

defineProps<{
    breadcrumbs?: BreadcrumbItem[];
}>();
</script>

<template>
    <div class="min-h-dvh bg-background text-foreground">
        <YoruHeader />
        <slot />
        <Toaster />
    </div>
</template>
