<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { computed } from 'vue';
import { dashboard } from '@/routes';

const props = defineProps<{
    job: {
        id: number;
        title: string;
        company_name: string;
        location: string;
        salary: string | null;
        schedule_type: string | null;
        description: string | null;
        source_board: string | null;
        apply_options?: Array<{ title?: string; link?: string }> | null;
        posted_at_text: string | null;
        category: string | null;
        thumbnail: string | null;
    };
}>();

const applyOptions = computed(() => props.job.apply_options ?? []);
const descriptionLines = computed(() => {
    if (!props.job.description) {
        return ['No description provided yet.'];
    }

    return props.job.description
        .split(/\n+/)
        .map((line) => line.trim())
        .filter(Boolean);
});
</script>

<template>
    <Head :title="`${job.title} @ ${job.company_name}`" />

    <div class="mx-auto flex min-h-screen max-w-6xl flex-col gap-6 px-4 py-8 sm:px-6 lg:px-8">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <p class="text-sm font-medium uppercase tracking-[0.24em] text-indigo-500">
                    Job opportunity
                </p>
                <h1 class="text-3xl font-semibold text-slate-900 dark:text-white">
                    {{ job.title }}
                </h1>
                <p class="mt-1 text-lg text-slate-600 dark:text-slate-300">
                    {{ job.company_name }} · {{ job.location || 'Remote' }}
                </p>
            </div>

            <Link
                :href="dashboard()"
                class="inline-flex items-center rounded-full border border-slate-200 px-4 py-2 text-sm font-medium text-slate-700 transition hover:border-indigo-400 hover:text-indigo-600 dark:border-slate-700 dark:text-slate-200"
            >
                Back to dashboard
            </Link>
        </div>

        <div class="grid gap-6 lg:grid-cols-[1.5fr_0.9fr]">
            <section class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">
                <div class="flex flex-wrap items-center gap-3">
                    <span
                        v-if="job.category"
                        class="rounded-full bg-indigo-50 px-3 py-1 text-sm font-medium text-indigo-700 dark:bg-indigo-500/10 dark:text-indigo-300"
                    >
                        {{ job.category }}
                    </span>
                    <span
                        v-if="job.schedule_type"
                        class="rounded-full bg-emerald-50 px-3 py-1 text-sm font-medium text-emerald-700 dark:bg-emerald-500/10 dark:text-emerald-300"
                    >
                        {{ job.schedule_type }}
                    </span>
                    <span
                        v-if="job.posted_at_text"
                        class="rounded-full bg-slate-100 px-3 py-1 text-sm text-slate-600 dark:bg-slate-800 dark:text-slate-300"
                    >
                        Posted {{ job.posted_at_text }}
                    </span>
                </div>

                <div class="mt-6 space-y-5">
                    <div>
                        <h2 class="text-lg font-semibold text-slate-900 dark:text-white">
                            About this role
                        </h2>
                        <p class="mt-2 whitespace-pre-line text-sm leading-7 text-slate-600 dark:text-slate-300">
                            {{ descriptionLines.join('\n') }}
                        </p>
                    </div>

                    <div class="grid gap-4 sm:grid-cols-2">
                        <div class="rounded-2xl bg-slate-50 p-4 dark:bg-slate-800/70">
                            <p class="text-sm font-medium text-slate-500 dark:text-slate-400">
                                Salary
                            </p>
                            <p class="mt-1 text-base font-semibold text-slate-900 dark:text-white">
                                {{ job.salary || 'Negotiable' }}
                            </p>
                        </div>
                        <div class="rounded-2xl bg-slate-50 p-4 dark:bg-slate-800/70">
                            <p class="text-sm font-medium text-slate-500 dark:text-slate-400">
                                Source
                            </p>
                            <p class="mt-1 text-base font-semibold text-slate-900 dark:text-white">
                                {{ job.source_board || 'Unknown' }}
                            </p>
                        </div>
                    </div>
                </div>
            </section>

            <aside class="space-y-6">
                <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">
                    <h2 class="text-lg font-semibold text-slate-900 dark:text-white">
                        Quick actions
                    </h2>
                    <div class="mt-4 space-y-3">
                        <a
                            v-for="(option, index) in applyOptions"
                            :key="`${option.title}-${index}`"
                            :href="option.link || '#'
"
                            target="_blank"
                            rel="noreferrer"
                            class="flex items-center justify-between rounded-2xl border border-slate-200 px-4 py-3 text-sm font-medium text-slate-700 transition hover:border-indigo-400 hover:text-indigo-600 dark:border-slate-700 dark:text-slate-200"
                        >
                            <span>{{ option.title || 'Apply now' }}</span>
                            <span>↗</span>
                        </a>
                        <p v-if="!applyOptions.length" class="text-sm text-slate-500 dark:text-slate-400">
                            No direct application links were provided for this listing.
                        </p>
                    </div>
                </div>

                <div class="rounded-3xl border border-slate-200 bg-gradient-to-br from-indigo-500 to-violet-600 p-6 text-white shadow-sm">
                    <p class="text-sm font-medium uppercase tracking-[0.24em] text-indigo-100">
                        Preview
                    </p>
                    <h3 class="mt-2 text-xl font-semibold">
                        {{ job.company_name }} is hiring
                    </h3>
                    <p class="mt-2 text-sm leading-6 text-indigo-50">
                        Explore the details above, then open the application link when you’re ready.
                    </p>
                </div>
            </aside>
        </div>
    </div>
</template>
