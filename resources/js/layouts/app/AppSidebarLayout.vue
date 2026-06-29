<script setup lang="ts">
import { Toaster } from '@/components/ui/sonner';
</script>

<template>
    <div class="min-h-screen bg-slate-50 dark:bg-slate-950">
        <slot />
        <Toaster />
    </div>
</template>
