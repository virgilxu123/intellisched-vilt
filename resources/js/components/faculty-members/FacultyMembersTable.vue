<script setup lang="ts">
import DataTable from '@/components/DataTable.vue'
import { columns } from '@/components/faculty-members/columns'
import { type FacultyMember } from '@/types/faculty_member'

defineProps<{
    facultyMembers: FacultyMember[]
}>()
</script>

<template>
    <DataTable :columns="columns" :data="facultyMembers" />
</template>