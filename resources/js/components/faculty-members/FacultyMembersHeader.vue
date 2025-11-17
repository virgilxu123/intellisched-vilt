<script setup lang="ts">
import { Button } from '@/components/ui/button'
import { Plus } from 'lucide-vue-next'

defineEmits<{
    create: []
}>()
</script>

<template>
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-2xl font-bold tracking-tight">Faculty Members</h2>
            <p class="text-muted-foreground">
                Manage your faculty members and their information.
            </p>
        </div>
        <Button @click="$emit('create')">
            <Plus class="mr-2 h-4 w-4" />
            Add Faculty Member
        </Button>
    </div>
</template>
