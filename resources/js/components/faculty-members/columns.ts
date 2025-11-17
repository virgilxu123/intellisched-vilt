import type { ColumnDef } from '@tanstack/vue-table'
import type { FacultyMember } from '@/types/faculty_member'
import DropdownAction from '@/components/faculty-members/DataTableDropDown.vue'
import { h } from 'vue'

export const columns: ColumnDef<FacultyMember>[] = [
    {
        accessorKey: 'last_name',
        header: 'Name',
        cell: ({ row }) => {
            const firstName = row.original.first_name
            const lastName = row.original.last_name
            return `${lastName}, ${firstName}`
        },
    },
    {
        accessorKey: 'rank',
        header: 'Rank',
    },
    {
        accessorKey: 'designation',
        header: 'Designation',
        cell: ({ row }) => {
            const designation = row.getValue('designation') as string | null
            return designation || '—'
        },
    },
    {
        accessorKey: 'status',
        header: 'Status',
        cell: ({ row }) => {
            const status = row.getValue('status') as string | null
            return status || '—'
        },
    },
    {
        accessorKey: 'availability',
        header: 'Availability',
        cell: ({ row }) => {
            const availability = row.getValue('availability') as string | null
            return availability=='1'?'Available':'Unavailable' || '—'
        },
    },
    {
        id: 'actions',
        enableHiding: false,
        header: () => 'Actions',
        cell: ({ row }) => {
            const faculty = row.original
            // Actions will be added later
            return h('div', { class: 'relative' }, h(DropdownAction, {
                faculty,
            }))
        },
    },
]
