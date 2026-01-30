<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { Button } from '@/components/ui/button';
import { Head, Link, useForm, router } from '@inertiajs/vue3';
import { Plus, MoreHorizontal, Clock, GripVertical, Settings, Trash2 } from 'lucide-vue-next';

function deleteComment(commentId: number) {
    if (!confirm('Are you sure you want to delete this comment?')) return;
    
    router.delete(`/comments/${commentId}`, {
        preserveScroll: true,
        onSuccess: () => {
             // Refresh comments
             router.reload({ only: ['tasks'] });
        }
    });
}

function deleteStatus(statusId: number) {
    if (!confirm('Are you sure you want to delete this status?')) return;
    
    router.delete(`/statuses/${statusId}`, {
        preserveScroll: true,
        onSuccess: () => {
             router.reload({ only: ['statuses', 'tasks'] });
        },
        onError: (errors) => {
            if (errors.error) alert(errors.error);
        }
    });
}

function deleteProject() {
    if (!confirm('Are you sure you want to delete this project? This action cannot be undone.')) return;

    router.delete(`/projects/${props.project.id}`, {
        onSuccess: () => {
             // Redirect handled by backend
        }
    });
}

import { ref, computed, watch } from 'vue';
import draggable from 'vuedraggable';
import {
  Dialog,
  DialogContent,
  DialogDescription,
  DialogFooter,
  DialogHeader,
  DialogTitle,
  DialogTrigger,
} from '@/components/ui/dialog'
import {
  DropdownMenu,
  DropdownMenuContent,
  DropdownMenuItem,
  DropdownMenuLabel,
  DropdownMenuSeparator,
  DropdownMenuTrigger,
} from '@/components/ui/dropdown-menu'
import { Input } from '@/components/ui/input'
import { Label } from '@/components/ui/label'
import { Badge } from '@/components/ui/badge'

interface User {
    id: number;
    name: string;
    email: string;
}

interface TaskStatus {
    id: number;
    name: string;
    color: string;
    order: number;
}

interface Comment {
    id: number;
    content: string;
    created_at: string;
    user: User;
}

interface Task {
    id: number;
    title: string;
    description: string;
    status_id: number; // FK
    priority: 'low' | 'medium' | 'high';
    assignee?: User;
    order: number;
    time_estimate?: number;
    time_spent: number;
    comments?: Comment[];
}

interface Project {
    id: number;
    name: string;
    description: string;
    icon?: string;
}

interface Workspace {
    id: number;
    name: string;
    user_id: number;
}

const props = defineProps<{
    project: Project;
    tasks: Task[];
    statuses: TaskStatus[];
    workspace: Workspace;
    projects: Project[];
    members: User[];
}>();

import { onMounted, onUnmounted } from 'vue';

let pollInterval: ReturnType<typeof setInterval>;

onMounted(() => {
    pollInterval = setInterval(() => {

        if (!isTaskModalOpen.value && !isDialogOpen.value && !isStatusDialogOpen.value) {
            router.reload({ only: ['tasks', 'statuses'] });
        }
    }, 5000);
});

onUnmounted(() => {
    clearInterval(pollInterval);
});



const lanes = computed(() => {
    return props.statuses.map(status => ({
        ...status,
        tasks: props.tasks.filter(t => t.status_id === status.id).sort((a, b) => a.order - b.order)
    }));
});

const form = useForm({
    title: '',
    description: '',
    priority: 'medium',
    status_id: props.statuses.find(s => s.order === 100)?.id || props.statuses[0]?.id,
    assignee_id: undefined as number | undefined,
    time_estimate: undefined as number | undefined,
});

const createFormHours = computed({
    get: () => (form.time_estimate || 0) / 60,
    set: (val) => form.time_estimate = Math.round((val || 0) * 60)
});

const isDialogOpen = ref(false);
const isTaskModalOpen = ref(false);
const selectedTaskId = ref<number | null>(null);

const selectedTask = computed(() => {
    return props.tasks.find(t => t.id === selectedTaskId.value) || null;
});

const taskForm = useForm({
    title: '',
    description: '',
    priority: 'medium',
    status_id: 0,
    assignee_id: undefined as number | undefined,
    time_estimate: 0,
    time_spent: 0,
});

const commentForm = useForm({
    content: ''
});

const estimateInHours = computed({
    get: () => (taskForm.time_estimate || 0) / 60,
    set: (val) => taskForm.time_estimate = Math.round((val || 0) * 60)
});

const spentInHours = computed({
    get: () => (taskForm.time_spent || 0) / 60,
    set: (val) => taskForm.time_spent = Math.round((val || 0) * 60)
});

function openTaskModal(task: Task) {
    selectedTaskId.value = task.id;
    taskForm.title = task.title;
    taskForm.description = task.description || '';
    taskForm.priority = task.priority;
    taskForm.status_id = task.status_id;
    taskForm.assignee_id = task.assignee?.id;
    taskForm.time_estimate = task.time_estimate || 0;
    taskForm.time_spent = task.time_spent || 0;
    isTaskModalOpen.value = true;
}

function updateTask() {
    if (!selectedTask.value) return;
    
    taskForm.put(`/tasks/${selectedTask.value.id}`, {
        onSuccess: () => isTaskModalOpen.value = false,
        preserveScroll: true
    });
}

function addComment() {
    if (!selectedTask.value || !commentForm.content.trim()) return;
    
    commentForm.post(`/tasks/${selectedTask.value.id}/comments`, {
        onSuccess: () => {
            commentForm.reset();
            router.reload({ only: ['tasks'] }); 
        },
        preserveScroll: true
    });
}

function createTask() {
    form.post(`/projects/${props.project.id}/tasks`, {
        onSuccess: () => {
            form.reset();
            isDialogOpen.value = false;
        },
    });
}

const statusForm = useForm({
    name: '',
    color: 'gray',
});
const isStatusDialogOpen = ref(false);

function createStatus() {
    statusForm.post(`/projects/${props.project.id}/statuses`, {
        onSuccess: () => {
             statusForm.reset();
             isStatusDialogOpen.value = false;
        }
    });
}

function onDragChange(event: any) {
    const itemsToUpdate: {id: number; order: number; status_id: number}[] = [];
    
    lanesRef.value.forEach(lane => {
        lane.tasks.forEach((task: Task, index: number) => {
             itemsToUpdate.push({
                 id: task.id,
                 order: index,
                 status_id: lane.id,
             });
             

        });
    });

    router.put('/tasks/reorder', { items: itemsToUpdate }, {
        preserveScroll: true,
        preserveState: true, 
    });
}

const isDragging = ref(false);
const lanesRef = ref<any[]>([]);

function syncLanes() {
    if (isDragging.value) return; 
    
    lanesRef.value = props.statuses.map(status => ({
        ...status,
        tasks: props.tasks.filter(t => t.status_id === status.id).sort((a, b) => a.order - b.order)
    }));
}

watch(() => [props.tasks, props.statuses], syncLanes, { deep: true, immediate: true });

watch(() => [props.tasks, props.statuses], syncLanes, { deep: true, immediate: true });

</script>

<template>
    <Head :title="project.name" />

    <AppLayout :breadcrumbs="[
        { title: 'Dashboard', href: '/dashboard' }, 
        { title: workspace.name, href: `/workspace/${workspace.id}` },
        { title: project.name, href: '' }
    ]">
        <div class="flex h-full flex-col p-6 overflow-hidden">
            <!-- Header -->
            <div class="flex items-center justify-between mb-6">
                <div class="flex items-center gap-4">
                    <div class="h-12 w-12 rounded-xl bg-indigo-50 flex items-center justify-center text-3xl shadow-sm border border-indigo-100 dark:bg-indigo-900/20 dark:border-indigo-800">
                        {{ project.icon || '📂' }}
                    </div>
                    <div>
                        <h1 class="text-3xl font-bold tracking-tight text-gray-900 dark:text-white">{{ project.name }}</h1>
                        <p class="text-gray-500 dark:text-gray-400 mt-1 max-w-2xl line-clamp-1">{{ project.description }}</p>
                    </div>
                </div>
                <div class="flex gap-3">
                    <DropdownMenu v-if="$page.props.auth.user.id === workspace.user_id">
                        <DropdownMenuTrigger as-child>
                            <Button variant="outline" size="icon">
                                <Settings class="h-4 w-4" />
                            </Button>
                        </DropdownMenuTrigger>
                        <DropdownMenuContent align="end">

                            <DropdownMenuItem @click="deleteProject" class="text-red-600 focus:text-red-600">
                                <Trash2 class="mr-2 h-4 w-4" /> Delete Project
                            </DropdownMenuItem>
                        </DropdownMenuContent>
                    </DropdownMenu>
                     <Dialog v-model:open="isDialogOpen">
                        <DialogTrigger as-child>
                            <Button class="bg-indigo-600 hover:bg-indigo-700 text-white shadow-md hover:shadow-lg transition-all">
                                <Plus class="mr-2 h-4 w-4" /> New Task
                            </Button>
                        </DialogTrigger>
                        <DialogContent class="sm:max-w-[500px]">
                            <DialogHeader>
                                <DialogTitle>Add New Task</DialogTitle>
                            </DialogHeader>
                            <form @submit.prevent="createTask">
                                <div class="grid gap-4 py-4">
                                     <div class="grid gap-2">
                                        <Label for="title">Title</Label>
                                        <Input id="title" v-model="form.title" required placeholder="Fix landing page bug" />
                                    </div>
                                    <div class="grid grid-cols-2 gap-4">
                                        <div class="grid gap-2">
                                            <Label for="status">Status</Label>
                                            <select id="status" v-model="form.status_id" class="flex h-9 w-full rounded-md border border-input bg-transparent px-3 py-1 text-sm shadow-sm transition-colors file:border-0 file:bg-transparent file:text-sm file:font-medium placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-ring">
                                                <option v-for="status in statuses" :key="status.id" :value="status.id">
                                                    {{ status.name }}
                                                </option>
                                            </select>
                                        </div>
                                        <div class="grid gap-2">
                                            <Label for="priority">Priority</Label>
                                            <select id="priority" v-model="form.priority" class="flex h-9 w-full rounded-md border border-input bg-transparent px-3 py-1 text-sm shadow-sm transition-colors file:border-0 file:bg-transparent file:text-sm file:font-medium placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-ring">
                                                <option value="low">Low</option>
                                                <option value="medium">Medium</option>
                                                <option value="high">High</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="grid grid-cols-2 gap-4">
                                         <div class="grid gap-2">
                                            <Label for="assignee">Assignee</Label>
                                            <select id="assignee" v-model="form.assignee_id" class="flex h-9 w-full rounded-md border border-input bg-transparent px-3 py-1 text-sm shadow-sm transition-colors file:border-0 file:bg-transparent file:text-sm file:font-medium placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-ring">
                                                <option :value="null">Unassigned (Me)</option>
                                                <option v-for="member in members" :key="member.id" :value="member.id">
                                                    {{ member.name }}
                                                </option>
                                            </select>
                                        </div>
                                        <div class="grid gap-2">
                                            <Label for="estimate">Time Estimate (Hours)</Label>
                                            <Input id="estimate" type="number" step="0.5" v-model="createFormHours" placeholder="1.0" />
                                        </div>
                                    </div>
                                </div>
                                <DialogFooter>
                                    <Button type="submit" :disabled="form.processing">Create Task</Button>
                                </DialogFooter>
                            </form>
                        </DialogContent>
                    </Dialog>
                </div>
            </div>

            <!-- Kanban Board -->
            <div class="flex-1 overflow-x-auto overflow-y-hidden pb-4">
                <div class="flex h-full gap-6">
                    <div v-for="lane in lanesRef" :key="lane.id" class="flex h-full w-80 min-w-[20rem] flex-col rounded-xl bg-gray-50/50 border border-gray-100 p-2 dark:bg-gray-800/50 dark:border-gray-700">

                        <div class="flex items-center justify-between p-3 mb-2 group/lane">
                            <div class="flex items-center gap-2">
                                <h3 class="font-semibold text-gray-700 dark:text-gray-200">{{ lane.name }}</h3>
                                <span class="rounded-full bg-gray-200 px-2.5 py-0.5 text-xs font-medium text-gray-600 dark:bg-gray-700 dark:text-gray-300">
                                    {{ lane.tasks.length }}
                                </span>
                            </div>
                            

                            
                            <DropdownMenu>
                                <DropdownMenuTrigger as-child>
                                    <Button variant="ghost" size="icon" class="h-6 w-6 opacity-0 group-hover/lane:opacity-100 transition-opacity">
                                        <MoreHorizontal class="h-4 w-4 text-gray-400" />
                                    </Button>
                                </DropdownMenuTrigger>
                                <DropdownMenuContent>
                                    <DropdownMenuItem @click="deleteStatus(lane.id)" class="text-red-600 focus:text-red-600">
                                        <Trash2 class="mr-2 h-4 w-4" />
                                        Delete Status
                                    </DropdownMenuItem>
                                </DropdownMenuContent>
                            </DropdownMenu>
                        </div>
                        

                        
                        <div class="flex-1 overflow-y-auto px-2 pb-2 scrollbar-hide">
                            <draggable 
                                v-model="lane.tasks" 
                                group="tasks" 
                                item-key="id" 
                                @change="onDragChange"
                                @start="isDragging = true"
                                @end="isDragging = false"
                                class="flex flex-col gap-3 min-h-[100px]"
                                ghost-class="opacity-50"
                                drag-class="rotate-3"
                            >
                                <template #item="{ element: task }">
                                    <div @click="openTaskModal(task)" class="group relative rounded-lg border border-gray-200 bg-white p-4 shadow-sm transition hover:shadow-md hover:border-indigo-400 dark:border-gray-700 dark:bg-gray-800 cursor-pointer active:scale-[0.98]">
                                        <div class="flex items-start justify-between gap-2">
                                            <h4 class="font-medium text-gray-900 line-clamp-2 dark:text-white text-sm leading-snug">{{ task.title }}</h4>
                                        </div>
                                        
                                        <div class="mt-4 flex items-center justify-between">
                                            <div class="flex gap-2 items-center">
                                                 <Badge variant="outline" class="px-1.5 py-0 h-5 text-[10px]" :class="{
                                                    'bg-red-50 text-red-700 border-red-200': task.priority === 'high',
                                                    'bg-yellow-50 text-yellow-700 border-yellow-200': task.priority === 'medium',
                                                    'bg-green-50 text-green-700 border-green-200': task.priority === 'low',
                                                 }">
                                                    {{ task.priority }}
                                                 </Badge>

                                                 <!-- Time Tracking Badge -->
                                                 <div v-if="task.time_estimate" class="flex items-center text-[10px] text-gray-500 font-medium bg-gray-100 px-1.5 py-0.5 rounded-sm dark:bg-gray-700 dark:text-gray-300">
                                                    <Clock class="w-3 h-3 mr-1" />
                                                    <span>{{ (task.time_spent / 60).toFixed(1) || 0 }} / {{ (task.time_estimate / 60).toFixed(1) }}h</span>
                                                 </div>
                                            </div>
                                            <div class="flex items-center -space-x-1">
                                                 <div v-if="task.assignee" class="h-6 w-6 rounded-full bg-gradient-to-br from-indigo-400 to-purple-500 flex items-center justify-center text-[10px] font-bold text-white shadow-sm ring-2 ring-white dark:ring-gray-800" :title="task.assignee.name">
                                                    {{ task.assignee.name.charAt(0) }}
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </template>
                            </draggable>
                        </div>
              
                    </div>

                    <div @click="isStatusDialogOpen = true" class="flex h-12 w-80 min-w-[20rem] items-center justify-center rounded-xl border border-dashed border-gray-300 bg-transparent text-gray-400 hover:border-indigo-400 hover:text-indigo-500 hover:bg-indigo-50/50 transition-colors cursor-pointer dark:border-gray-700 dark:hover:bg-gray-800">
                        <Plus class="h-5 w-5 mr-2" /> New Status
                    </div>
                </div>
            </div>



             <Dialog v-model:open="isStatusDialogOpen">
                <DialogContent class="sm:max-w-[425px]">
                    <DialogHeader>
                        <DialogTitle>Create Status</DialogTitle>
                        <DialogDescription>Add a new column to your board.</DialogDescription>
                    </DialogHeader>
                    <form @submit.prevent="createStatus">
                        <div class="grid gap-4 py-4">
                            <div class="grid gap-2">
                                <Label for="s_name">Name</Label>
                                <Input id="s_name" v-model="statusForm.name" required placeholder="QA Review" />
                            </div>
                        </div>
                        <DialogFooter>
                            <Button type="submit" :disabled="statusForm.processing">Create Status</Button>
                        </DialogFooter>
                    </form>
                </DialogContent>
            </Dialog>
        </div>
    </AppLayout>



    <Dialog v-model:open="isTaskModalOpen">
        <DialogContent class="sm:max-w-[700px] max-h-[90vh] overflow-y-auto">

            <DialogHeader>
                <DialogTitle>task details</DialogTitle>
                <input 
                    v-model="taskForm.title" 
                    class="text-xl font-bold border-none focus:ring-0 p-0 w-full bg-transparent placeholder:text-gray-400" 
                    placeholder="Task Title"
                />
            </DialogHeader>
            
            <div class="grid gap-6 py-4">
                <div class="grid grid-cols-3 gap-6">

                    <div class="col-span-2 space-y-4">
                        <div>
                            <Label class="text-xs font-semibold uppercase text-gray-500 mb-1 block">Description</Label>
                            <textarea 
                                v-model="taskForm.description" 
                                class="w-full min-h-[120px] rounded-md border border-input bg-transparent px-3 py-2 text-sm shadow-sm placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-ring"
                                placeholder="Add a more detailed description..."
                            ></textarea>
                        </div>



                        <div>
                            <Label class="text-xs font-semibold uppercase text-gray-500 mb-3 block">Comments</Label>
                            <div class="space-y-4 mb-4">
                                <div v-if="selectedTask?.comments?.length === 0" class="text-sm text-gray-400 italic">No comments yet.</div>
                                <div v-else v-for="comment in selectedTask?.comments" :key="comment.id" class="flex gap-3">
                                    <div class="h-8 w-8 rounded-full bg-indigo-100 flex items-center justify-center text-xs font-bold text-indigo-700 flex-shrink-0">
                                        {{ comment.user?.name?.charAt(0) || '?' }}
                                    </div>
                                    <div class="bg-gray-50 rounded-lg p-3 text-sm text-gray-700 dark:bg-gray-800 dark:text-gray-300 flex-1 group/comment relative">
                                        <div class="flex justify-between items-start mb-1">
                                            <div class="font-semibold text-xs">{{ comment.user?.name || 'Unknown' }}</div>
                                            <button 
                                                v-if="comment.user?.id === $page.props.auth.user.id" 
                                                @click="deleteComment(comment.id)"
                                                class="text-gray-400 hover:text-red-500 opacity-0 group-hover/comment:opacity-100 transition-opacity"
                                                title="Delete comment"
                                            >
                                                <Trash2 class="h-3 w-3" />
                                            </button>
                                        </div>
                                        {{ comment.content }}
                                    </div>
                                </div>
                            </div>
                            
                            <div class="flex gap-2">
                                <Input v-model="commentForm.content" placeholder="Write a comment..." @keydown.enter.prevent="addComment" />
                                <Button size="sm" @click="addComment" :disabled="commentForm.processing">Post</Button>
                            </div>
                        </div>
                    </div>



                    <div class="space-y-4">
                        <div class="grid gap-2">
                            <Label>Status</Label>
                            <select v-model="taskForm.status_id" class="flex h-9 w-full rounded-md border border-input bg-transparent px-3 py-1 text-sm shadow-sm transition-colors focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-ring">
                                <option v-for="status in statuses" :key="status.id" :value="status.id">
                                    {{ status.name }}
                                </option>
                            </select>
                        </div>
                        <div class="grid gap-2">
                            <Label>Priority</Label>
                            <select v-model="taskForm.priority" class="flex h-9 w-full rounded-md border border-input bg-transparent px-3 py-1 text-sm shadow-sm transition-colors focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-ring">
                                <option value="low">Low</option>
                                <option value="medium">Medium</option>
                                <option value="high">High</option>
                            </select>
                        </div>
                        <div class="grid gap-2">
                            <Label>Assignee</Label>
                            <select v-model="taskForm.assignee_id" class="flex h-9 w-full rounded-md border border-input bg-transparent px-3 py-1 text-sm shadow-sm transition-colors focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-ring">
                                <option :value="null">Unassigned</option>
                                <option v-for="member in members" :key="member.id" :value="member.id">
                                    {{ member.name }}
                                </option>
                            </select>
                        </div>
                        
                        <div class="grid gap-2">
                            <Label>Estimate (Hours)</Label>
                            <Input type="number" step="0.5" v-model="estimateInHours" placeholder="0" />
                        </div>
                         <div class="grid gap-2">
                            <Label>Time Spent (Hours)</Label>
                            <Input type="number" step="0.5" v-model="spentInHours" placeholder="0" />
                        </div>
                    </div>
                </div>
            </div>
            <DialogFooter>
                <Button variant="secondary" @click="isTaskModalOpen = false">Close</Button>
                <Button type="button" @click="updateTask" :disabled="taskForm.processing">Save Changes</Button>
            </DialogFooter>
        </DialogContent>
    </Dialog>
</template>



<style scoped>
.scrollbar-hide::-webkit-scrollbar {
    display: none;
}
.scrollbar-hide {
    -ms-overflow-style: none;
    scrollbar-width: none;
}
</style>
