<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { type BreadcrumbItem } from '@/types';
import { Head, Link, useForm } from '@inertiajs/vue3';
import { defineProps, ref } from 'vue';
import { Button } from '@/components/ui/button';
import {
  Dialog,
  DialogContent,
  DialogDescription,
  DialogFooter,
  DialogHeader,
  DialogTitle,
  DialogTrigger,
} from '@/components/ui/dialog'
import { Input } from '@/components/ui/input'
import { Label } from '@/components/ui/label'

const props = defineProps<{
    ownedWorkspaces: Array<{ id: number; name: string; personal_team: boolean }>;
    memberWorkspaces: Array<{ id: number; name: string; personal_team: boolean }>;
}>();

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Dashboard',
        href: '/dashboard',
    },
];

const gradients = [
    'from-pink-500 via-red-500 to-yellow-500',
    'from-blue-400 via-indigo-500 to-purple-500',
    'from-green-400 via-teal-500 to-blue-500',
    'from-indigo-400 via-purple-500 to-pink-500',
];

function getGradient(id: number) {
    return gradients[id % gradients.length];
}

const form = useForm({
    name: '',
});

const isDialogOpen = ref(false);

function createWorkspace() {
    form.post('/workspace', {
        onSuccess: () => {
            form.reset();
            isDialogOpen.value = false;
        },
    });
}
</script>

<template>
    <Head title="Dashboard" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="flex h-full flex-1 flex-col gap-8 p-4 md:p-8">
            <!-- Hero Section -->
            <div class="rounded-3xl bg-gradient-to-r from-gray-900 via-gray-800 to-gray-900 p-8 text-white shadow-2xl relative overflow-hidden">
                <div class="absolute inset-0 bg-[url('https://grainy-gradients.vercel.app/noise.svg')] opacity-20"></div>
                <div class="relative z-10">
                    <h1 class="text-4xl font-bold tracking-tight">Welcome back!</h1>
                    <p class="mt-2 text-gray-400 text-lg">Manage your workspaces and projects from here.</p>
                    
                    <Dialog v-model:open="isDialogOpen">
                        <DialogTrigger as-child>
                            <button class="mt-6 inline-flex items-center gap-2 rounded-full bg-white px-6 py-3 text-sm font-semibold text-gray-900 transition hover:bg-gray-100 hover:scale-105 active:scale-95 shadow-lg shadow-white/10">
                                <span class="text-xl">+</span> Create New Workspace
                            </button>
                        </DialogTrigger>
                        <DialogContent class="sm:max-w-[425px]">
                            <DialogHeader>
                                <DialogTitle>Create Workspace</DialogTitle>
                                <DialogDescription>
                                    Create a new workspace to organize your projects and team.
                                </DialogDescription>
                            </DialogHeader>
                            <form @submit.prevent="createWorkspace">
                                <div class="grid gap-4 py-4">
                                    <div class="grid grid-cols-4 items-center gap-4">
                                        <Label for="name" class="text-right">
                                            Name
                                        </Label>
                                        <Input
                                            id="name"
                                            v-model="form.name"
                                            class="col-span-3"
                                            placeholder="My Awesome Workspace"
                                            required
                                        />
                                    </div>
                                </div>
                                <DialogFooter>
                                    <Button type="submit" :disabled="form.processing">
                                        Create Workspace
                                    </Button>
                                </DialogFooter>
                            </form>
                        </DialogContent>
                    </Dialog>
                </div>
            </div>

            <!-- Workspaces Grid -->
            <div>
                <h2 class="mb-4 text-xl font-semibold text-gray-900 dark:text-white flex items-center gap-2">
                    <span>🏢</span> Your Workspaces
                </h2>
                
                <div v-if="ownedWorkspaces.length === 0 && memberWorkspaces.length === 0" class="flex flex-col items-center justify-center rounded-2xl border-2 border-dashed border-gray-300 bg-gray-50/50 py-16 text-center dark:border-gray-700 dark:bg-gray-800/30">
                    <div class="text-4xl mb-2">🚀</div>
                    <h3 class="text-lg font-medium text-gray-900 dark:text-white">No workspaces yet</h3>
                    <p class="mt-1 text-gray-500 dark:text-gray-400">Get started by creating your first workspace.</p>
                </div>

                <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                    <!-- Owned Workspaces -->
                    <Link
                        v-for="workspace in ownedWorkspaces"
                        :key="workspace.id"
                        :href="`/workspace/${workspace.id}`"
                        class="group relative overflow-hidden rounded-2xl border border-gray-200 bg-white p-6 shadow-sm transition hover:shadow-xl hover:-translate-y-1 dark:border-gray-700 dark:bg-gray-800"
                    >
                        <div class="absolute inset-0 h-1 bg-gradient-to-r" :class="getGradient(workspace.id)"></div>
                        <div class="flex items-start justify-between">
                            <div>
                                <h3 class="font-bold text-lg text-gray-900 dark:text-white group-hover:text-transparent group-hover:bg-clip-text group-hover:bg-gradient-to-r" :class="getGradient(workspace.id)">
                                    {{ workspace.name }}
                                </h3>
                                <p class="text-xs font-medium uppercase tracking-wider text-gray-500 mt-1">Owner</p>
                            </div>
                            <div class="h-8 w-8 rounded-full bg-gray-100 flex items-center justify-center text-sm font-bold text-gray-600 dark:bg-gray-700 dark:text-gray-300">
                                {{ workspace.name.charAt(0) }}
                            </div>
                        </div>
                    </Link>

                     <!-- Member Workspaces -->
                     <Link
                        v-for="workspace in memberWorkspaces"
                        :key="workspace.id"
                        :href="`/workspace/${workspace.id}`"
                        class="group relative overflow-hidden rounded-2xl border border-dashed border-gray-300 bg-gray-50 p-6 shadow-sm transition hover:bg-white hover:shadow-xl hover:-translate-y-1 dark:border-gray-700 dark:bg-gray-800/50"
                    >
                        <div class="flex items-start justify-between">
                            <div>
                                <h3 class="font-bold text-lg text-gray-700 dark:text-gray-300">
                                    {{ workspace.name }}
                                </h3>
                                <p class="text-xs font-medium uppercase tracking-wider text-gray-500 mt-1">Member</p>
                            </div>
                        </div>
                    </Link>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
