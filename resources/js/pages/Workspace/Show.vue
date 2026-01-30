<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { Button } from '@/components/ui/button';
import { Head, Link, useForm, router, usePage } from '@inertiajs/vue3';
import { Plus, UserPlus, Settings, Trash2 } from 'lucide-vue-next';
import { ref } from 'vue';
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
import {
  DropdownMenu,
  DropdownMenuContent,
  DropdownMenuItem,
  DropdownMenuTrigger,
} from '@/components/ui/dropdown-menu'

interface Workspace {
    id: number;
    name: string;
    user_id: number;
}

interface Project {
    id: number;
    name: string;
    description: string;
    active_members: User[];
}

interface User {
    id: number;
    name: string;
    email: string;
}

const props = defineProps<{
    workspace: Workspace;
    projects: Project[];
    members: User[];
}>();

import { computed } from 'vue';

const owner = computed(() => props.members.find(m => m.id === props.workspace.user_id));
const otherMembers = computed(() => props.members.filter(m => m.id !== props.workspace.user_id));

const form = useForm({
    name: '',
    description: '',
});

const inviteForm = useForm({
    email: '',
});

const isDialogOpen = ref(false);
const isInviteDialogOpen = ref(false);
const searchQuery = ref('');
const searchResults = ref<User[]>([]);
const isLoading = ref(false);
let debounceTimeout: ReturnType<typeof setTimeout>;

function createProject() {
    form.post(`/workspace/${props.workspace.id}/projects`, {
        onSuccess: () => {
            form.reset();
            isDialogOpen.value = false;
        },
    });
}

function inviteMember() {
    inviteForm.post(`/workspace/${props.workspace.id}/members`, {
        onSuccess: () => {
             inviteForm.reset();
             isInviteDialogOpen.value = false;
        }
    });
}



function onSearchInput() {
    clearTimeout(debounceTimeout);
    if (searchQuery.value.length < 2) {
        searchResults.value = [];
        isLoading.value = false;
        return;
    }
    
    isLoading.value = true;
    debounceTimeout = setTimeout(async () => {

        try {
            const response = await fetch(`/users/search?query=${encodeURIComponent(searchQuery.value)}`, {
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                }
            });
            if (response.ok) {
                searchResults.value = await response.json();
            }
        } catch (e) {
            console.error(e);
        } finally {
            isLoading.value = false;
        }
    }, 300);
}

function selectUser(user: User) {
    inviteForm.email = user.email;
    searchQuery.value = '';
    searchResults.value = [];
    isLoading.value = false;
}

function clearSelection() {
    inviteForm.email = '';
}

function removeMember(member: User, isSelf: boolean) {
    const message = isSelf 
        ? `Are you sure you want to leave this workspace?`
        : `Are you sure you want to remove ${member.name}?`;
        
    if (!confirm(message)) return;
    

    router.delete(`/workspace/${props.workspace.id}/members/${member.id}`, {
        onSuccess: () => {
             if (isSelf) {
                 router.visit('/dashboard');
             }
        }
    });
}


function deleteWorkspace() {
    if (!confirm('Are you sure you want to delete this workspace? This action cannot be undone and will delete all projects and tasks within it.')) return;

    router.delete(`/workspace/${props.workspace.id}`, {
        onSuccess: () => {
             // Redirect handled by backend (to dashboard)
        }
    });
}
</script>

<template>
    <Head :title="workspace.name" />

    <AppLayout :breadcrumbs="[{ title: 'Dashboard', href: '/dashboard' }, { title: workspace.name, href: '' }]">
        <div class="flex h-full flex-col p-6 gap-8">
            <!-- Header -->
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold tracking-tight text-gray-900 dark:text-white">{{ workspace.name }}</h1>
                    <p class="text-gray-500 dark:text-gray-400 mt-1">Manage projects and tasks.</p>
                </div>
                <div class="flex gap-3">
                    <DropdownMenu v-if="$page.props.auth.user.id === workspace.user_id">
                        <DropdownMenuTrigger as-child>
                             <Button variant="outline" size="icon">
                                <Settings class="h-4 w-4" />
                            </Button>
                        </DropdownMenuTrigger>
                        <DropdownMenuContent align="end">
                            <DropdownMenuItem @click="deleteWorkspace" class="text-red-600 focus:text-red-600">
                                <Trash2 class="mr-2 h-4 w-4" /> Delete Workspace
                            </DropdownMenuItem>
                        </DropdownMenuContent>
                    </DropdownMenu>
                    <Dialog v-model:open="isInviteDialogOpen">
                        <DialogTrigger as-child>
                             <Button variant="outline">
                                <UserPlus class="mr-2 h-4 w-4" /> Invite Member
                            </Button>
                        </DialogTrigger>
                        <DialogContent>
                             <DialogHeader>
                                <DialogTitle>Invite Member</DialogTitle>
                                <DialogDescription>Search for a user to add to this workspace.</DialogDescription>
                            </DialogHeader>
                            <form @submit.prevent="inviteMember">
                                <div class="grid gap-4 py-4">
                                    <div class="grid gap-2 relative">
                                        <Label for="search">Search User</Label>
                                        <Input 
                                            id="search" 
                                            v-model="searchQuery" 
                                            @input="onSearchInput"
                                            placeholder="Type name or email..." 
                                            autocomplete="off"
                                        />
                                        
                                        <div v-if="searchQuery.length > 1" class="absolute top-full z-10 mt-1 w-full rounded-md border border-gray-200 bg-white shadow-lg dark:border-gray-700 dark:bg-gray-800">
                                            <div v-if="isLoading" class="p-4 text-center text-sm text-gray-500">
                                                Loading...
                                            </div>
                                            <div v-else-if="searchResults.length === 0" class="p-4 text-center text-sm text-gray-500">
                                                No users found.
                                            </div>
                                            <ul v-else class="max-h-60 overflow-auto py-1">
                                                <li 
                                                    v-for="user in searchResults" 
                                                    :key="user.id"
                                                    @click="selectUser(user)"
                                                    class="cursor-pointer px-4 py-2 hover:bg-gray-100 dark:hover:bg-gray-700 text-sm"
                                                >
                                                    <div class="font-medium text-gray-900 dark:text-white">{{ user.name }}</div>
                                                    <div class="text-xs text-gray-500">{{ user.email }}</div>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>

                                    <div v-if="inviteForm.email" class="rounded-md bg-indigo-50 p-3 text-sm text-indigo-700 dark:bg-indigo-900/20 dark:text-indigo-300">
                                        Inviting: <strong>{{ inviteForm.email }}</strong>
                                        <button type="button" @click="clearSelection" class="ml-2 text-indigo-500 hover:text-indigo-700">Remove</button>
                                    </div>

                                    <p v-if="inviteForm.errors.email" class="text-xs text-red-500">{{ inviteForm.errors.email }}</p>
                                </div>
                                <DialogFooter>
                                    <Button type="submit" :disabled="inviteForm.processing || !inviteForm.email">Send Invite</Button>
                                </DialogFooter>
                            </form>
                        </DialogContent>
                    </Dialog>

                    <Dialog v-model:open="isDialogOpen">
                        <DialogTrigger as-child>
                            <Button class="bg-indigo-600 hover:bg-indigo-700 text-white">
                                <Plus class="mr-2 h-4 w-4" /> New Project
                            </Button>
                        </DialogTrigger>
                        <DialogContent class="sm:max-w-[425px]">
                             <DialogHeader>
                                <DialogTitle>Create Project</DialogTitle>
                                <DialogDescription>
                                    Add a new project to this workspace.
                                </DialogDescription>
                            </DialogHeader>
                            <form @submit.prevent="createProject">
                                <div class="grid gap-4 py-4">
                                    <div class="grid grid-cols-4 items-center gap-4">
                                        <Label for="name" class="text-right">
                                            Name
                                        </Label>
                                        <Input
                                            id="name"
                                            v-model="form.name"
                                            class="col-span-3"
                                            placeholder="Website Redesign"
                                            required
                                        />
                                    </div>
                                    <div class="grid grid-cols-4 items-center gap-4">
                                        <Label for="description" class="text-right">
                                            Description
                                        </Label>
                                        <Input
                                            id="description"
                                            v-model="form.description"
                                            class="col-span-3"
                                            placeholder="Brief details..."
                                        />
                                    </div>
                                </div>
                                <DialogFooter>
                                    <Button type="submit" :disabled="form.processing">
                                        Create Project
                                    </Button>
                                </DialogFooter>
                            </form>
                        </DialogContent>
                    </Dialog>
                </div>
            </div>



            <div>
                 <h2 class="mb-4 text-xl font-semibold text-gray-900 dark:text-white flex items-center gap-2">Projects</h2>
                <div v-if="projects.length === 0" class="flex flex-col items-center justify-center rounded-2xl border-2 border-dashed border-gray-300 bg-gray-50/50 p-12 text-center dark:border-gray-700 dark:bg-gray-800/30">
                    <div class="text-4xl mb-4">📂</div>
                    <h3 class="text-lg font-medium text-gray-900 dark:text-white">No projects yet</h3>
                    <p class="mt-2 text-gray-500 max-w-sm">Projects are where tasks live. Create your first project to get started.</p>
                    <Button class="mt-6 bg-indigo-600 hover:bg-indigo-700 text-white" @click="isDialogOpen = true">
                        Create Project
                    </Button>
                </div>

                <div v-else class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                    <Link
                        v-for="project in projects"
                        :key="project.id"
                        :href="`/projects/${project.id}`"
                        class="group relative flex flex-col justify-between overflow-hidden rounded-xl border border-gray-200 bg-white p-6 shadow-sm transition hover:shadow-md hover:border-indigo-500/50 dark:border-gray-700 dark:bg-gray-800"
                    >
                        <div>
                            <div class="flex items-center justify-between mb-4">
                                <div class="h-10 w-10 rounded-lg bg-indigo-50 flex items-center justify-center text-indigo-600 dark:bg-indigo-900/20 dark:text-indigo-400">
                                    📂
                                </div>
                                <span class="text-xs font-semibold text-gray-400 uppercase tracking-widest">Project</span>
                            </div>
                            <h3 class="font-bold text-xl text-gray-900 dark:text-white mb-2 group-hover:text-indigo-600 transition-colors">
                                {{ project.name }}
                            </h3>
                            <p class="text-gray-500 text-sm line-clamp-2 dark:text-gray-400">
                                {{ project.description || 'No description provided.' }}
                            </p>
                        </div>
                        
                        <div class="mt-6 flex items-center justify-between border-t border-gray-100 pt-4 dark:border-gray-700">
                            <div class="flex -space-x-2">
                                <div 
                                    v-for="(member, index) in members.slice(0, 5)" 
                                    :key="member.id"
                                    class="inline-flex items-center justify-center h-8 w-8 rounded-full ring-2 ring-white bg-indigo-100 text-indigo-700 font-bold text-xs dark:ring-gray-800 dark:bg-indigo-900 dark:text-indigo-300"
                                    :title="member.name"
                                >
                                    {{ member.name.charAt(0) }}
                                </div>
                                <div v-if="members.length > 5" class="inline-flex items-center justify-center h-8 w-8 rounded-full ring-2 ring-white bg-gray-100 text-gray-500 font-bold text-xs dark:ring-gray-800 dark:bg-gray-700">
                                    +{{ members.length - 5 }}
                                </div>
                            </div>
                            <span class="text-xs font-medium text-indigo-600 dark:text-indigo-400">View Board &rarr;</span>
                        </div>
                    </Link>
                </div>
            </div>



            <div>
                <h2 class="mb-4 text-xl font-semibold text-gray-900 dark:text-white flex items-center gap-2">Workspace Owner</h2>
                <div class="grid gap-4 md:grid-cols-2 lg:grid-cols-3 mb-8">
                     <div v-if="owner" class="flex items-center gap-3 rounded-lg border border-indigo-200 bg-indigo-50 p-3 shadow-sm dark:border-indigo-900/50 dark:bg-indigo-900/10">
                        <div class="h-10 w-10 rounded-full bg-indigo-600 flex items-center justify-center text-sm font-bold text-white dark:bg-indigo-500">
                            {{ owner.name.charAt(0) }}
                        </div>
                        <div>
                            <p class="font-medium text-gray-900 dark:text-white flex items-center gap-2">
                                {{ owner.name }}
                                <span class="text-[10px] bg-indigo-600 text-white px-2 py-0.5 rounded-full uppercase tracking-wider font-bold dark:bg-indigo-500">Owner</span>
                            </p>
                            <p class="text-xs text-gray-500">{{ owner.email }}</p>
                        </div>
                    </div>
                </div>

                <h2 class="mb-4 text-xl font-semibold text-gray-900 dark:text-white flex items-center gap-2">Team Members</h2>
                <div class="grid gap-4 md:grid-cols-2 lg:grid-cols-3">
                    <div v-if="otherMembers.length > 0" v-for="member in otherMembers" :key="member.id" class="flex items-center justify-between rounded-lg border border-gray-200 bg-white p-3 shadow-sm dark:border-gray-700 dark:bg-gray-800">
                        <div class="flex items-center gap-3">
                             <div class="h-10 w-10 rounded-full bg-indigo-100 flex items-center justify-center text-sm font-bold text-indigo-700">
                                {{ member.name.charAt(0) }}
                            </div>
                            <div>
                                <p class="font-medium text-gray-900 dark:text-white">{{ member.name }}</p>
                                <p class="text-xs text-gray-500">{{ member.email }}</p>
                            </div>
                        </div>
                        <Button
                            v-if="$page.props.auth.user.id === member.id"
                            variant="ghost"
                            size="sm"
                            class="text-red-500 hover:text-red-700 hover:bg-transparent dark:hover:bg-transparent px-2"
                            @click="removeMember(member, true)"
                        >
                            Leave
                        </Button>
                        <Button
                            v-else-if="$page.props.auth.user.id === workspace.user_id"
                            variant="ghost"
                            size="sm"
                            class="text-red-500 hover:text-red-700 hover:bg-transparent dark:hover:bg-transparent px-2"
                            @click="removeMember(member, false)"
                        >
                            Remove
                        </Button>
                    </div>
                    <div v-else class="text-gray-500">No other members yet. Invite someone!</div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
