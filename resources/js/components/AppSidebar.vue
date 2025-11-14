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
import facultyMembers from '@/routes/faculty-members';
import { type NavItem } from '@/types';
import { Link } from '@inertiajs/vue3';
import { Award, BookOpen, Briefcase, Building2, Calendar, Folder, LayoutGrid, Snail, User } from 'lucide-vue-next';
import AppLogo from './AppLogo.vue';
import Profile from '@/pages/settings/Profile.vue';

const admin: NavItem[] = [
    {
        title: 'Dashboard',
        href: dashboard(),
        icon: LayoutGrid,
    },
    {
        title: 'Schedules',
        href: '#',
        icon: Calendar,
    },
];
const manage: NavItem[] = [
    {
        title: 'Faculty Members',
        href: facultyMembers.index(),
        icon: User,
    },
    {
        title: 'Subjects',
        href: '#',
        icon: BookOpen,
    },
    {
        title: 'Rooms',
        href: '#',
        icon: Building2,
    },
    {
        title: 'Designations',
        href: '#',
        icon: Briefcase,
    },
];

const footerNavItems: NavItem[] = [
    {
        title: 'Github Repo',
        href: 'https://github.com/laravel/vue-starter-kit',
        icon: Folder,
    },
    {
        title: 'Documentation',
        href: 'https://laravel.com/docs/starter-kits#vue',
        icon: BookOpen,
    },
];
</script>

<template>
    <Sidebar collapsible="icon" variant="inset">
        <SidebarHeader>
            <SidebarMenu>
                <SidebarMenuItem>
                    <SidebarMenuButton size="lg" as-child>
                        <Link :href="dashboard()">
                            <AppLogo />
                        </Link>
                    </SidebarMenuButton>
                </SidebarMenuItem>
            </SidebarMenu>
        </SidebarHeader>

        <SidebarContent>
            <NavMain :items="admin" label="Admin" />
            <NavMain :items="manage" label="Manage" />
        </SidebarContent>

        <SidebarFooter>
            <NavFooter :items="footerNavItems" />
            <NavUser />
        </SidebarFooter>
    </Sidebar>
    <slot />
</template>
