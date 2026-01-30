<script setup lang="ts">
import NavFooter from '@/components/NavFooter.vue';
import NavMain from '@/components/NavMain.vue';
import NavUser from '@/components/NavUser.vue';
import {
    Sidebar,
    SidebarContent,
    SidebarFooter,
    SidebarHeader,
    SidebarMenu,
    SidebarMenuButton,
    SidebarMenuItem,
} from '@/components/ui/sidebar';
import { dashboard } from '@/routes';
import { type NavItem } from '@/types';
import { Link } from '@inertiajs/vue3';
import { BookOpen, Folder, LayoutGrid, Calendar as CalendarIcon } from 'lucide-vue-next';
import AppLogo from './AppLogo.vue';
import ThemeToggle from './ThemeToggle.vue';

const mainNavItems: NavItem[] = [
    {
        title: 'Dashboard',
        href: dashboard(),
        icon: LayoutGrid,
    },
];

const footerNavItems: NavItem[] = [];
</script>

<template>
    <Sidebar collapsible="icon" variant="inset">
        <SidebarHeader>
            <SidebarMenu>
            <SidebarMenu>
            </SidebarMenu>
            </SidebarMenu>
        </SidebarHeader>

        <SidebarContent>
            <NavMain :items="mainNavItems" />
            
            <!-- Projects List -->
            <div v-if="$page.props.workspace && $page.props.projects" class="px-2 mt-4">
                <div class="px-2 mb-2 text-xs font-semibold text-gray-500 uppercase tracking-wider">
                    {{ $page.props.workspace.name }}
                </div>
                <SidebarMenu>
                    <SidebarMenuItem>
                        <SidebarMenuButton as-child>
                             <Link :href="`/workspace/${$page.props.workspace.id}/calendar`" class="flex items-center gap-2">
                                <CalendarIcon class="h-4 w-4" />
                                <span>Calendar</span>
                            </Link>
                        </SidebarMenuButton>
                    </SidebarMenuItem>
                    <SidebarMenuItem v-for="project in $page.props.projects" :key="project.id">
                        <SidebarMenuButton as-child>
                            <Link :href="`/projects/${project.id}`" class="flex items-center gap-2">
                                <Folder class="h-4 w-4" />
                                <span>{{ project.name }}</span>
                            </Link>
                        </SidebarMenuButton>
                    </SidebarMenuItem>
                    <!-- Add Project Link -->
                     <SidebarMenuItem>
                        <SidebarMenuButton as-child>
                            <Link :href="`/workspace/${$page.props.workspace.id}`" class="flex items-center gap-2 text-indigo-500">
                                <span class="text-lg">+</span>
                                <span>New Project</span>
                            </Link>
                        </SidebarMenuButton>
                    </SidebarMenuItem>
                </SidebarMenu>
            </div>
        </SidebarContent>

        <SidebarFooter>
             <!-- Dark/Light Theme Switcher -->
             <div class="px-2 pb-2">
                 <ThemeToggle />
             </div>
            <NavUser />
        </SidebarFooter>
    </Sidebar>
    <slot />
</template>
