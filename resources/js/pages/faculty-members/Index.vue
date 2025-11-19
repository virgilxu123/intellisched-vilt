<script setup lang="ts">
import FacultyMembersHeader from '@/components/faculty-members/FacultyMembersHeader.vue'
import FacultyMembersTable from '@/components/faculty-members/FacultyMembersTable.vue'
import DataTablePagination from '@/components/DataTablePagination.vue'
import AppLayout from '@/layouts/AppLayout.vue'
import { index } from '@/routes/faculty-members'
import { type BreadcrumbItem } from '@/types'
import { type FacultyMember } from '@/types/faculty_member'
import { type PaginatedData } from '@/types/globals'
import { Head, router } from '@inertiajs/vue3'

const props = defineProps<{
    facultyMembers: PaginatedData<FacultyMember>
}>()

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Faculty Members',
        href: index.url(),
    },
]

const handleCreate = () => {
    // We'll implement this later
    console.log('Create new faculty member')
}
</script>

<template>
    <Head title="Faculty Members" />
    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="flex h-full flex-1 flex-col gap-4 p-4">
            <FacultyMembersHeader @create="handleCreate" />
            <div class="rounded-xl bg-background">
                <FacultyMembersTable :faculty-members="facultyMembers.data" />
                <DataTablePagination :pagination="facultyMembers" />
            </div>
        </div>
    </AppLayout>
</template>