<script setup lang="ts" generic="T">
import { Button } from '@/components/ui/button'
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from '@/components/ui/select'
import type { PaginatedData } from '@/types/globals'
import { router } from '@inertiajs/vue3'
import { ChevronLeft, ChevronRight, ChevronsLeft, ChevronsRight } from 'lucide-vue-next'

const props = defineProps<{
    pagination: PaginatedData<T>
}>()

const goToPage = (url: string | null) => {
    if (url) {
        router.get(url, {}, { preserveState: true, preserveScroll: true })
    }
}

const changePerPage = (value: any) => {
    if (!value) return
    router.get(props.pagination.path, { per_page: value.toString(), page: 1 })
}
</script>

<template>
    <div class="flex items-center justify-between px-2 py-4">
        <div class="flex-1 text-sm text-muted-foreground">
            <span v-if="pagination.total > 0">
                Showing {{ pagination.from }} to {{ pagination.to }} of {{ pagination.total }} results
            </span>
            <span v-else>
                No results found
            </span>
        </div>
        <div class="flex items-center space-x-6 lg:space-x-8">
            <!-- Rows per page selector -->
            <div class="flex items-center space-x-2">
                <p class="text-sm font-medium">
                    Rows per page
                </p>
                <Select
                    :model-value="`${pagination.per_page}`"
                    @update:model-value="changePerPage"
                >
                    <SelectTrigger class="h-8 w-[70px]">
                        <SelectValue :placeholder="`${pagination.per_page}`" />
                    </SelectTrigger>
                    <SelectContent side="top">
                        <SelectItem v-for="pageSize in [10, 20, 30, 40, 50]" :key="pageSize" :value="`${pageSize}`">
                            {{ pageSize }}
                        </SelectItem>
                    </SelectContent>
                </Select>
            </div>
            
            <!-- Page info -->
            <div class="flex w-[100px] items-center justify-center text-sm font-medium">
                Page {{ pagination.current_page }} of {{ pagination.last_page }}
            </div>
            
            <!-- Navigation buttons -->
            <div class="flex items-center space-x-2">
                <Button
                    variant="outline"
                    class="hidden w-8 h-8 p-0 lg:flex"
                    :disabled="pagination.current_page === 1"
                    @click="goToPage(pagination.first_page_url)"
                >
                    <span class="sr-only">Go to first page</span>
                    <ChevronsLeft class="w-4 h-4" />
                </Button>
                <Button
                    variant="outline"
                    class="w-8 h-8 p-0"
                    :disabled="!pagination.prev_page_url"
                    @click="goToPage(pagination.prev_page_url)"
                >
                    <span class="sr-only">Go to previous page</span>
                    <ChevronLeft class="w-4 h-4" />
                </Button>
                <Button
                    variant="outline"
                    class="w-8 h-8 p-0"
                    :disabled="!pagination.next_page_url"
                    @click="goToPage(pagination.next_page_url)"
                >
                    <span class="sr-only">Go to next page</span>
                    <ChevronRight class="w-4 h-4" />
                </Button>
                <Button
                    variant="outline"
                    class="hidden w-8 h-8 p-0 lg:flex"
                    :disabled="pagination.current_page === pagination.last_page"
                    @click="goToPage(pagination.last_page_url)"
                >
                    <span class="sr-only">Go to last page</span>
                    <ChevronsRight class="w-4 h-4" />
                </Button>
            </div>
        </div>
    </div>
</template>
