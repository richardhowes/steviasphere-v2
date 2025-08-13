<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import AppLayout from '@/layouts/AppLayout.vue';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { Button } from '@/components/ui/button';
import { Badge } from '@/components/ui/badge';
import { Plus, Wind, Droplets, Package, Clock, Eye } from 'lucide-vue-next';
import { computed } from 'vue';

const props = defineProps<{
    dryingBatches: any;
    filters: any;
}>();

const breadcrumbs = [
    { title: 'Dashboard', href: '/dashboard' },
    { title: 'Drying Batches', href: '/admin/drying-batches' },
];

const getStageColor = (stage: string) => {
    const colors: Record<string, string> = {
        'created': 'secondary',
        'drying': 'default',
        'dried': 'default',
        'bagging': 'default',
        'completed': 'success',
    };
    return colors[stage] || 'outline';
};

const stats = computed(() => {
    const batches = props.dryingBatches?.data || [];
    return {
        total: batches.length,
        in_progress: batches.filter((b: any) => b.stage === 'drying').length,
        completed: batches.filter((b: any) => b.stage === 'completed').length,
        total_dry_weight: batches.reduce((sum: number, b: any) => sum + (parseFloat(b.total_dry_weight) || 0), 0)
    };
});
</script>

<template>
    <AppLayout :breadcrumbs="breadcrumbs">
        <Head title="Drying Batches" />

        <div class="space-y-6 p-6">
            <!-- Header -->
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold tracking-tight">Drying Batches</h1>
                    <p class="text-muted-foreground mt-1">
                        Manage drying processes and monitor batch progress
                    </p>
                </div>
                <Link
                    href="/admin/drying-batches/create"
                    class="inline-flex items-center gap-2 px-4 py-2 bg-primary text-primary-foreground hover:bg-primary/90 rounded-md transition-colors"
                >
                    <Plus class="h-4 w-4" />
                    New Drying Batch
                </Link>
            </div>

            <!-- Stats Cards -->
            <div class="grid gap-4 md:grid-cols-4">
                <Card>
                    <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
                        <CardTitle class="text-sm font-medium">Total Batches</CardTitle>
                        <Wind class="h-4 w-4 text-muted-foreground" />
                    </CardHeader>
                    <CardContent>
                        <div class="text-2xl font-bold">{{ stats.total }}</div>
                        <p class="text-xs text-muted-foreground">
                            Active batches
                        </p>
                    </CardContent>
                </Card>

                <Card>
                    <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
                        <CardTitle class="text-sm font-medium">In Progress</CardTitle>
                        <Clock class="h-4 w-4 text-muted-foreground" />
                    </CardHeader>
                    <CardContent>
                        <div class="text-2xl font-bold">{{ stats.in_progress }}</div>
                        <p class="text-xs text-muted-foreground">
                            Currently drying
                        </p>
                    </CardContent>
                </Card>

                <Card>
                    <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
                        <CardTitle class="text-sm font-medium">Completed</CardTitle>
                        <Package class="h-4 w-4 text-muted-foreground" />
                    </CardHeader>
                    <CardContent>
                        <div class="text-2xl font-bold">{{ stats.completed }}</div>
                        <p class="text-xs text-muted-foreground">
                            Ready for processing
                        </p>
                    </CardContent>
                </Card>

                <Card>
                    <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
                        <CardTitle class="text-sm font-medium">Total Dry Weight</CardTitle>
                        <Droplets class="h-4 w-4 text-muted-foreground" />
                    </CardHeader>
                    <CardContent>
                        <div class="text-2xl font-bold">{{ stats.total_dry_weight.toFixed(2) }} kg</div>
                        <p class="text-xs text-muted-foreground">
                            From all batches
                        </p>
                    </CardContent>
                </Card>
            </div>

            <!-- Batches List -->
            <Card>
                <CardHeader>
                    <CardTitle class="flex items-center gap-2">
                        <Wind class="h-5 w-5" />
                        Active Drying Batches
                    </CardTitle>
                    <CardDescription>
                        Monitor and manage ongoing drying processes
                    </CardDescription>
                </CardHeader>
                <CardContent>
                    <div class="space-y-4">
                        <div v-if="dryingBatches?.data?.length">
                            <div v-for="batch in dryingBatches.data" :key="batch.id" 
                                class="flex items-center justify-between p-4 border rounded-lg hover:bg-muted/50 transition-colors">
                                <div class="space-y-1">
                                    <div class="flex items-center gap-2">
                                        <p class="font-semibold">{{ batch.batch_code }}</p>
                                        <Badge :variant="getStageColor(batch.stage)">
                                            {{ batch.stage }}
                                        </Badge>
                                    </div>
                                    <p class="text-sm text-muted-foreground">
                                        Stage: {{ batch.stage }} | Dryer: {{ batch.dryer?.name || 'Not assigned' }}
                                    </p>
                                    <p class="text-sm text-muted-foreground">
                                        Wet: {{ batch.total_wet_weight }}kg → Dry: {{ batch.total_dry_weight }}kg
                                    </p>
                                </div>
                                <div class="flex items-center gap-2">
                                    <Button variant="ghost" size="icon" as-child>
                                        <Link :href="`/admin/drying-batches/${batch.id}`" title="View Details">
                                            <Eye class="h-4 w-4" />
                                        </Link>
                                    </Button>
                                </div>
                            </div>
                        </div>
                        <div v-else class="text-center py-8 text-muted-foreground">
                            No drying batches found. Create your first batch to get started.
                        </div>
                    </div>
                </CardContent>
            </Card>
        </div>
    </AppLayout>
</template>