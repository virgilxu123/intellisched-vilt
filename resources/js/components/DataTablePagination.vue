<script setup lang="ts" generic="T">
import { Button } from '@/components/ui/button'
import type { SimplePaginatedData } from '@/types/faculty_member'
import { router } from '@inertiajs/vue3'
import { ChevronLeft, ChevronRight } from 'lucide-vue-next'

const props = defineProps<{
    pagination: SimplePaginatedData<T>
}>()

const goToPrevious = () => {
    if (props.pagination.prev_page_url) {
        router.get(props.pagination.prev_page_url, {}, { preserveState: true })
    }
}

const goToNext = () => {
    if (props.pagination.next_page_url) {
        router.get(props.pagination.next_page_url, {}, { preserveState: true })
    }
}
</script>

<template>
    <div class="flex items-center justify-between px-2 py-4">
        <div class="text-sm text-muted-foreground">
            Showing {{ pagination.data.length }} 
            {{ pagination.data.length === 1 ? 'result' : 'results' }} 
            per page
        </div>
        <div class="flex items-center space-x-2">
            <Button
                variant="outline"
                size="sm"
                :disabled="!pagination.prev_page_url"
                @click="goToPrevious"
            >
                <ChevronLeft class="h-4 w-4" />
                Previous
            </Button>
            <Button
                variant="outline"
                size="sm"
                :disabled="!pagination.next_page_url"
                @click="goToNext"
            >
                Next
                <ChevronRight class="h-4 w-4" />
            </Button>
        </div>
    </div>
</template>
