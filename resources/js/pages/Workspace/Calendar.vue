<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { Head, useForm, router } from '@inertiajs/vue3';
import { ref, onMounted, onUnmounted, reactive, watch } from 'vue';
import FullCalendar from '@fullcalendar/vue3';
import dayGridPlugin from '@fullcalendar/daygrid';
import interactionPlugin from '@fullcalendar/interaction';
import tippy from 'tippy.js';
import 'tippy.js/dist/tippy.css';
import {
  Dialog,
  DialogContent,
  DialogDescription,
  DialogFooter,
  DialogHeader,
  DialogTitle,
} from '@/components/ui/dialog';
import { Button } from '@/components/ui/button';
import { Label } from '@/components/ui/label';
import { Input } from '@/components/ui/input';
import { Trash2, MapPin, Clock, Calendar as CalendarIcon } from 'lucide-vue-next';

interface CalendarEvent {
    id: number;
    title: string;
    start: string;
    end?: string;
    extendedProps: {
        description?: string;
        location?: string;
        user?: { name: string };
    };
    backgroundColor?: string;
}

const props = defineProps<{
    workspace: { id: number; name: string };
    events: CalendarEvent[];
}>();

// Real-time updates
let pollInterval: ReturnType<typeof setInterval>;
onMounted(() => {
    pollInterval = setInterval(() => {
        if (!isCreateOpen.value && !isEditOpen.value) {
            router.reload({
                only: ['events'],
                preserveScroll: true,
                preserveState: true, 
            });
        }
    }, 3000);
});

onUnmounted(() => {
    clearInterval(pollInterval);
});

const calendarOptions = reactive({
    plugins: [ dayGridPlugin, interactionPlugin ],
    initialView: 'dayGridMonth',
    headerToolbar: {
        left: 'prev,next today',
        center: 'title',
        right: 'dayGridMonth'
    },
    events: props.events,
    editable: true,
    selectable: true,
    selectMirror: true,
    dayMaxEvents: true,
    weekends: true,
    eventTimeFormat: {
        hour: '2-digit',
        minute: '2-digit',
        meridiem: false,
        hour12: false
    },
    select: handleDateSelect,
    eventClick: handleEventClick,
    eventDrop: handleEventDrop,
    eventDidMount: (info: any) => {
        if (info.el._tippy) {
            info.el._tippy.destroy();
        }
        
        info.el._tippy = tippy(info.el, {
            content: 'Loading...',
            allowHTML: true,
            theme: 'light',
            onShow(instance) {
                const freshEvent = props.events.find(e => e.id.toString() === info.event.id);
                if (!freshEvent) return;

                // Format time range
                const timeText = formatTimeRange(freshEvent.start, freshEvent.end);

                instance.setContent(`
                    <div class="text-xs text-left p-1">
                        <div class="font-bold border-b pb-1 mb-1">${freshEvent.title}</div>
                        <div class="mb-1">${timeText}</div>
                        ${freshEvent.extendedProps.location ? `<div class="flex items-center gap-1 mb-1"><span class="text-xs">📍</span> ${freshEvent.extendedProps.location}</div>` : ''}
                        ${freshEvent.extendedProps.description ? `<div class="mb-1 opacity-90">${freshEvent.extendedProps.description}</div>` : ''}
                        <div class="text-gray-400 text-[10px] mt-1">by ${freshEvent.extendedProps.user?.name || 'Unknown'}</div>
                    </div>
                `);
            },
        });
    },
    eventWillUnmount: (info: any) => {
        if (info.el._tippy) {
            info.el._tippy.destroy();
        }
    }
});

watch(() => props.events, (newEvents) => {
    calendarOptions.events = newEvents;
});

// Format ISO strings to HH:mm - HH:mm
function formatTimeRange(startStr: string, endStr?: string) {
    const format = (iso: string) => iso.split('T')[1].substring(0, 5);
    if (!endStr) return format(startStr);
    return `${format(startStr)} - ${format(endStr)}`;
}

// Conflict Detection
function getConflicts(date: string, startTime: string, endTime: string, location: string, excludeEventId?: number) {
    if (!date || !startTime || !endTime || !location) return [];

    const normLoc = location.trim().toLowerCase();
    const newStart = new Date(`${date}T${startTime}`);
    const newEnd = new Date(`${date}T${endTime}`);

    return props.events.filter(e => {
        if (excludeEventId && e.id === excludeEventId) return false;
        
        // Check Location
        const eLoc = e.extendedProps.location?.trim().toLowerCase();
        if (eLoc !== normLoc) return false;

        // Check Date
        const eStartStr = e.start.split('T')[0];
        if (eStartStr !== date) return false;

        // Check Time Overlap
        const eStart = new Date(e.start);
        const eEnd = e.end ? new Date(e.end) : eStart;

        return (newStart < eEnd && newEnd > eStart);
    });
}

// Create Event Modal
const isCreateOpen = ref(false);
const selectedDate = ref(''); 
const createForm = useForm({
    title: '',
    description: '',
    location: '',
    date: '',    
    startTime: '', 
    endTime: '',   
});

// Check for conflicts on Create
import { computed } from 'vue';
const createConflicts = computed(() => {
    return getConflicts(createForm.date, createForm.startTime, createForm.endTime, createForm.location);
});


function handleDateSelect(selectInfo: any) {
    createForm.reset();
    createForm.date = selectInfo.startStr;
    selectedDate.value = new Date(selectInfo.startStr).toLocaleDateString(undefined, { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' });
    
    createForm.startTime = '09:00';
    createForm.endTime = '10:00';

    isCreateOpen.value = true;
    selectInfo.view.calendar.unselect();
}

function createEvent() {
    const start = `${createForm.date}T${createForm.startTime}`;
    const end = `${createForm.date}T${createForm.endTime}`;

    createForm.transform((data) => ({
        ...data,
        start,
        end
    })).post(`/workspace/${props.workspace.id}/events`, {
        onSuccess: () => isCreateOpen.value = false
    });
}

// Edit/Delete Modal
const isEditOpen = ref(false);
const selectedEvent = ref<any>(null);
const editDateDisplay = ref('');

const editForm = useForm({
    title: '',
    description: '',
    location: '',
    date: '',
    startTime: '',
    endTime: '',
});

// Check on conflicts on Edit
const editConflicts = computed(() => {
    return getConflicts(editForm.date, editForm.startTime, editForm.endTime, editForm.location, selectedEvent.value?.id);
});

function handleEventClick(clickInfo: any) {
    selectedEvent.value = clickInfo.event;
    
    editForm.title = clickInfo.event.title;
    editForm.description = clickInfo.event.extendedProps.description;
    editForm.location = clickInfo.event.extendedProps.location;

    const getDateParts = (d: Date) => {
        if (!d) return { date: '', time: '' };
        const year = d.getFullYear();
        const month = String(d.getMonth() + 1).padStart(2, '0');
        const day = String(d.getDate()).padStart(2, '0');
        const hour = String(d.getHours()).padStart(2, '0');
        const minute = String(d.getMinutes()).padStart(2, '0');
        return {
            date: `${year}-${month}-${day}`,
            time: `${hour}:${minute}`
        };
    };

    const startParts = getDateParts(clickInfo.event.start);
    const endParts = getDateParts(clickInfo.event.end || clickInfo.event.start);

    editForm.date = startParts.date;
    editForm.startTime = startParts.time;
    editForm.endTime = endParts.time;
    
    editDateDisplay.value = clickInfo.event.start.toLocaleDateString(undefined, { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' });

    isEditOpen.value = true;
}

function updateEvent() {
    if (!selectedEvent.value) return;
    
    const start = `${editForm.date}T${editForm.startTime}`;
    const end = `${editForm.date}T${editForm.endTime}`;

    editForm.transform((data) => ({
        ...data,
        start,
        end
    })).put(`/events/${selectedEvent.value.id}`, {
        onSuccess: () => isEditOpen.value = false
    });
}

function deleteEvent() {
    if (!selectedEvent.value) return;
    if (!confirm('Delete this event?')) return;

    router.delete(`/events/${selectedEvent.value.id}`, {
        onSuccess: () => isEditOpen.value = false
    });
}

function handleEventDrop(dropInfo: any) {
    router.put(`/events/${dropInfo.event.id}`, {
         start: dropInfo.event.start.toISOString(),
         end: dropInfo.event.end ? dropInfo.event.end.toISOString() : null,
     });
}
</script>

<template>
    <Head title="Calendar" />

    <AppLayout :breadcrumbs="[
        { title: 'Dashboard', href: '/dashboard' },
        { title: workspace.name, href: `/workspace/${workspace.id}` },
        { title: 'Calendar', href: '' }
    ]">
        <div class="flex h-full flex-col p-6">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h1 class="text-3xl font-bold tracking-tight text-gray-900 dark:text-white">Calendar</h1>
                    <p class="text-gray-500 dark:text-gray-400 mt-1">Schedule meetings and reservations</p>
                </div>
            </div>

            <div class="flex-1 bg-white rounded-xl shadow-sm border border-gray-200 p-4 dark:bg-gray-800 dark:border-gray-700">
                <FullCalendar :options="calendarOptions" class="h-full" />
            </div>

            <!-- Create Dialog -->
            <Dialog v-model:open="isCreateOpen">
                <DialogContent class="sm:max-w-[500px]">
                    <DialogHeader>
                        <DialogTitle>New Event</DialogTitle>
                        <DialogDescription class="flex items-center gap-2 mt-2">
                            <CalendarIcon class="w-4 h-4" />
                            <span>{{ selectedDate }}</span>
                        </DialogDescription>
                    </DialogHeader>
                    <form @submit.prevent="createEvent">
                        <div class="grid gap-4 py-4">
                            <div class="grid gap-2">
                                <Label for="title">Title</Label>
                                <Input id="title" v-model="createForm.title" required placeholder="Project Sync" />
                            </div>
                            <div class="grid grid-cols-2 gap-4">
                                <div class="grid gap-2">
                                     <Label for="startTime">Start Time</Label>
                                     <Input id="startTime" type="time" v-model="createForm.startTime" required />
                                </div>
                                <div class="grid gap-2">
                                     <Label for="endTime">End Time</Label>
                                     <Input id="endTime" type="time" v-model="createForm.endTime" required />
                                </div>
                            </div>
                             <div class="grid gap-2">
                                <Label for="location">Location</Label>
                                <div class="relative">
                                    <MapPin class="absolute left-2 top-2.5 h-4 w-4 text-gray-500" />
                                    <Input id="location" v-model="createForm.location" class="pl-8" placeholder="Conference Room B" />
                                </div>
                            </div>
                            <div class="grid gap-2">
                                <Label for="desc">Description</Label>
                                <Input id="desc" v-model="createForm.description" placeholder="Agenda details..." />
                            </div>

                            <!-- Conflict Warning -->
                            <div v-if="createConflicts.length > 0" class="rounded-md bg-yellow-50 p-3 text-sm text-yellow-700 dark:bg-yellow-900/30 dark:text-yellow-400">
                                <p class="font-bold flex items-center gap-2">
                                    <span class="text-lg">⚠️</span> Location Conflict!
                                </p>
                                <ul class="mt-1 list-disc pl-5 space-y-1">
                                    <li v-for="conflict in createConflicts" :key="conflict.id">
                                        <strong>{{ conflict.extendedProps.location }}</strong> is taken from 
                                        {{ formatTimeRange(conflict.start, conflict.end) }}
                                    </li>
                                </ul>
                            </div>
                        </div>
                        <DialogFooter>
                            <Button type="submit" :disabled="createForm.processing">Save Event</Button>
                        </DialogFooter>
                    </form>
                </DialogContent>
            </Dialog>

             <!-- Edit/View Dialog -->
             <Dialog v-model:open="isEditOpen">
                <DialogContent class="sm:max-w-[500px]">
                    <DialogHeader>
                        <DialogTitle>Edit Event</DialogTitle>
                        <DialogDescription class="flex items-center gap-2 mt-2">
                            <CalendarIcon class="w-4 h-4" />
                            <span>{{ editDateDisplay }}</span>
                        </DialogDescription>
                    </DialogHeader>
                    <form @submit.prevent="updateEvent">
                         <div class="grid gap-4 py-4">
                            <div class="grid gap-2">
                                <Label for="edit_title">Title</Label>
                                <Input id="edit_title" v-model="editForm.title" required />
                            </div>
                            <div class="grid grid-cols-2 gap-4">
                                <div class="grid gap-2">
                                     <Label for="edit_start">Start Time</Label>
                                     <Input id="edit_start" type="time" v-model="editForm.startTime" required />
                                </div>
                                <div class="grid gap-2">
                                     <Label for="edit_end">End Time</Label>
                                     <Input id="edit_end" type="time" v-model="editForm.endTime" required />
                                </div>
                            </div>
                             <div class="grid gap-2">
                                <Label for="edit_location">Location</Label>
                                <div class="relative">
                                    <MapPin class="absolute left-2 top-2.5 h-4 w-4 text-gray-500" />
                                    <Input id="edit_location" v-model="editForm.location" class="pl-8" />
                                </div>
                            </div>
                            <div class="grid gap-2">
                                <Label for="edit_desc">Description</Label>
                                <Input id="edit_desc" v-model="editForm.description" />
                            </div>

                            <!-- Conflict Warning -->
                            <div v-if="editConflicts.length > 0" class="rounded-md bg-yellow-50 p-3 text-sm text-yellow-700 dark:bg-yellow-900/30 dark:text-yellow-400">
                                <p class="font-bold flex items-center gap-2">
                                    <span class="text-lg">⚠️</span> Location Conflict!
                                </p>
                                <ul class="mt-1 list-disc pl-5 space-y-1">
                                    <li v-for="conflict in editConflicts" :key="conflict.id">
                                        <strong>{{ conflict.extendedProps.location }}</strong> is taken from 
                                        {{ formatTimeRange(conflict.start, conflict.end) }}
                                    </li>
                                </ul>
                            </div>

                             <div class="flex items-center text-xs text-gray-500 mt-2">
                                <Clock class="w-3 h-3 mr-1" />
                                Created by {{ selectedEvent?.extendedProps?.user?.name }}
                            </div>
                        </div>
                        <DialogFooter class="flex justify-between sm:justify-between">
                             <Button type="button" variant="destructive" @click="deleteEvent">
                                <Trash2 class="w-4 h-4 mr-2" /> Delete
                            </Button>
                            <div class="flex gap-2">
                                <Button type="button" variant="secondary" @click="isEditOpen = false">Cancel</Button>
                                <Button type="submit" :disabled="editForm.processing">Save Changes</Button>
                            </div>
                        </DialogFooter>
                    </form>
                </DialogContent>
            </Dialog>
        </div>
    </AppLayout>
</template>

<style>
:root {
    --fc-border-color: #e5e7eb;
    --fc-button-bg-color: #4f46e5;
    --fc-button-border-color: #4f46e5;
    --fc-button-hover-bg-color: #4338ca;
    --fc-button-hover-border-color: #4338ca;
    --fc-today-bg-color: #f3f4f6;
}
.dark {
    --fc-border-color: #374151;
    --fc-page-bg-color: #1f2937;
    --fc-neutral-bg-color: #111827;
    --fc-list-event-hover-bg-color: #374151;
    --fc-today-bg-color: #374151;
}
.dark .fc-theme-standard td, .dark .fc-theme-standard th {
    border-color: #374151;
}
.dark .fc-col-header-cell-cushion, .dark .fc-daygrid-day-number {
    color: #e5e7eb;
}
.tippy-box[data-theme~='light'] {
  background-color: white;
  color: #374151;
  box-shadow: 0 4px 6px -1px rgb(0 0 0 / 0.1), 0 2px 4px -2px rgb(0 0 0 / 0.1);
  border: 1px solid #e5e7eb;
  border-radius: 0.375rem;
}
.fc-daygrid-day:hover {
    background-color: rgba(243, 244, 246, 0.5);
    cursor: pointer;
    transition: background-color 0.2s;
}
.dark .fc-daygrid-day:hover {
    background-color: rgba(55, 65, 81, 0.5);
}
</style>
