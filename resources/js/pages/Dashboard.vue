<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { onMounted, ref } from 'vue';

defineOptions({
    layout: {
        breadcrumbs: [
            {
                title: 'Dashboard',
                href: '/dashboard',
            },
        ],
    },
});

interface JobListingItem {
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
}

interface PaginationMeta {
    current_page: number;
    last_page: number;
    per_page: number;
    total: number;
}

const jobs = ref<JobListingItem[]>([]);
const isLoading = ref(false);
const currentPage = ref(1);
const pagination = ref<PaginationMeta | null>(null);
const visiblePages = ref<number[]>([]);

const loadJobs = async (page = currentPage.value) => {
    isLoading.value = true;
    currentPage.value = page;

    try {
        const response = await fetch(`/jobs?query=Developer&page=${page}&per_page=6`, {
            headers: {
                Accept: 'application/json',
            },
        });

        if (!response.ok) {
            throw new Error('Unable to load jobs');
        }

        const data = await response.json();
        jobs.value = data.jobs ?? [];
        pagination.value = data.pagination ?? null;
        updateVisiblePages();
    } catch (error) {
        console.error(error);
    } finally {
        isLoading.value = false;
    }
};

const updateVisiblePages = () => {
    const lastPage = pagination.value?.last_page ?? 1;
    const start = Math.max(1, Math.min(currentPage.value - 2, lastPage - 4));
    const end = Math.min(lastPage, start + 4);

    visiblePages.value = Array.from({ length: end - start + 1 }, (_, index) => start + index);
};

const goToPage = (page: number) => {
    if (page < 1 || page > (pagination.value?.last_page ?? 1)) {
        return;
    }

    loadJobs(page);
};

onMounted(() => {
    loadJobs();
});
</script>

<template>
    <Head title="Dashboard" />

    <div class="flex h-full flex-1 flex-col gap-6 overflow-x-auto rounded-xl p-4">
        <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div>
                    <p class="text-sm font-semibold uppercase tracking-[0.24em] text-indigo-500">
                        Job board
                    </p>
                    <h1 class="mt-1 text-2xl font-semibold text-slate-900 dark:text-white">
                        Discover fresh opportunities
                    </h1>
                </div>
                <button
                    type="button"
                    class="rounded-full border border-slate-200 px-4 py-2 text-sm font-medium text-slate-700 transition hover:border-indigo-400 hover:text-indigo-600 dark:border-slate-700 dark:text-slate-200"
                    @click="loadJobs"
                >
                    Refresh
                </button>
            </div>

            <div class="mt-6 grid gap-4 lg:grid-cols-2">
                <div
                    v-if="isLoading"
                    class="rounded-2xl border border-dashed border-slate-300 p-6 text-sm text-slate-500 dark:border-slate-700 dark:text-slate-400"
                >
                    Loading job listings...
                </div>

                <div
                    v-else
                    v-for="job in jobs"
                    :key="job.id"
                    class="rounded-2xl border border-slate-200 bg-slate-50 p-5 transition hover:-translate-y-0.5 hover:shadow-md dark:border-slate-800 dark:bg-slate-800/70"
                >
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <h2 class="text-lg font-semibold text-slate-900 dark:text-white">
                                {{ job.title }}
                            </h2>
                            <p class="mt-1 text-sm text-slate-600 dark:text-slate-300">
                                {{ job.company_name }} · {{ job.location || 'Remote' }}
                            </p>
                        </div>
                        <span
                            v-if="job.schedule_type"
                            class="rounded-full bg-emerald-50 px-3 py-1 text-xs font-medium text-emerald-700 dark:bg-emerald-500/10 dark:text-emerald-300"
                        >
                            {{ job.schedule_type }}
                        </span>
                    </div>

                    <div class="mt-4 flex flex-wrap gap-2 text-xs text-slate-500 dark:text-slate-400">
                        <span v-if="job.category" class="rounded-full bg-indigo-50 px-2.5 py-1 dark:bg-indigo-500/10">
                            {{ job.category }}
                        </span>
                        <span v-if="job.salary" class="rounded-full bg-slate-100 px-2.5 py-1 dark:bg-slate-700">
                            {{ job.salary }}
                        </span>
                        <span v-if="job.posted_at_text" class="rounded-full bg-slate-100 px-2.5 py-1 dark:bg-slate-700">
                            {{ job.posted_at_text }}
                        </span>
                    </div>

                    <div class="mt-5 flex items-center justify-between">
                        <p class="text-sm text-slate-500 dark:text-slate-400">
                            {{ job.source_board || 'Source available' }}
                        </p>
                        <Link
                            :href="`/jobs/${job.id}`"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="rounded-full bg-slate-900 px-4 py-2 text-sm font-medium text-white transition hover:bg-indigo-600 dark:bg-indigo-500 dark:hover:bg-indigo-400"
                        >
                            View details
                        </Link>
                    </div>
                </div>
            </div>

            <div v-if="pagination && pagination.last_page > 1" class="mt-6 flex flex-wrap items-center justify-between gap-3 border-t border-slate-200 pt-4 dark:border-slate-800">
                <p class="text-sm text-slate-500 dark:text-slate-400">
                    Showing {{ jobs.length }} of {{ pagination.total }} jobs
                </p>
                <div class="flex items-center gap-2">
                    <button
                        type="button"
                        class="rounded-full border border-slate-200 px-3 py-1.5 text-sm font-medium text-slate-700 transition hover:border-indigo-400 hover:text-indigo-600 disabled:cursor-not-allowed disabled:opacity-50 dark:border-slate-700 dark:text-slate-200"
                        :disabled="currentPage === 1"
                        @click="goToPage(currentPage - 1)"
                    >
                        Previous
                    </button>
                    <button
                        v-for="page in visiblePages"
                        :key="page"
                        type="button"
                        class="rounded-full px-3 py-1.5 text-sm font-medium transition"
                        :class="page === currentPage ? 'bg-slate-900 text-white dark:bg-indigo-500' : 'border border-slate-200 text-slate-700 hover:border-indigo-400 hover:text-indigo-600 dark:border-slate-700 dark:text-slate-200'"
                        @click="goToPage(page)"
                    >
                        {{ page }}
                    </button>
                    <button
                        type="button"
                        class="rounded-full border border-slate-200 px-3 py-1.5 text-sm font-medium text-slate-700 transition hover:border-indigo-400 hover:text-indigo-600 disabled:cursor-not-allowed disabled:opacity-50 dark:border-slate-700 dark:text-slate-200"
                        :disabled="currentPage === pagination.last_page"
                        @click="goToPage(currentPage + 1)"
                    >
                        Next
                    </button>
                </div>
            </div>
        </div>

    </div>
</template>
