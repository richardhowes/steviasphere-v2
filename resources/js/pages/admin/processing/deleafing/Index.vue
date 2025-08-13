<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import AppLayout from '@/layouts/AppLayout.vue';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { Button } from '@/components/ui/button';
import { Badge } from '@/components/ui/badge';
import { Plus, Leaf, Package, Layers, Scale, Eye } from 'lucide-vue-next';
import { computed } from 'vue';

const props = defineProps<{
    deleafingBatches: any;
    filters: any;
}>();

const breadcrumbs = [
    { title: 'Dashboard', href: '/dashboard' },
    { title: 'Deleafing Batches', href: '/admin/deleafing-batches' },
];

const getStageColor = (stage: string) => {
    const colors: Record<string, string> = {
        'created': 'secondary',
        'preparation': 'outline',
        'feeding': 'outline',
        'deleafing': 'default',
        'sieving': 'default',
        'baling': 'default',
        'completed': 'success',
    };
    return colors[stage] || 'outline';
};

const stats = computed(() => {
    const batches = props.deleafingBatches?.data || [];
    return {
        total: batches.length,
        in_progress: batches.filter((b: any) => !['created', 'completed'].includes(b.stage)).length,
        completed: batches.filter((b: any) => b.stage === 'completed').length,
        total_bales: batches.reduce((sum: number, b: any) => sum + (b.bales?.length || 0), 0)
    };
});

const formatDate = (dateString: string) => {
    if (!dateString) return 'N/A';
    const date = new Date(dateString);
    return date.toLocaleDateString('en-US', { year: 'numeric', month: 'short', day: 'numeric' });
};
</script>

<template>
    <AppLayout :breadcrumbs="breadcrumbs">
        <Head title="Deleafing Batches" />

        <div class="space-y-6 p-6">
            <!-- Header -->
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold tracking-tight">Deleafing Batches</h1>
                    <p class="text-muted-foreground mt-1">
                        Manage deleafing processes and bale production
                    </p>
                </div>
                <Link
                    href="/admin/deleafing-batches/create"
                    class="inline-flex items-center gap-2 px-4 py-2 bg-primary text-primary-foreground hover:bg-primary/90 rounded-md transition-colors"
                >
                    <Plus class="h-4 w-4" />
                    New Deleafing Batch
                </Link>
            </div>

            <!-- Stats Cards -->
            <div class="grid gap-4 md:grid-cols-4">
                <Card>
                    <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
                        <CardTitle class="text-sm font-medium">Total Batches</CardTitle>
                        <Leaf class="h-4 w-4 text-muted-foreground" />
                    </CardHeader>
                    <CardContent>
                        <div class="text-2xl font-bold">{{ stats.total }}</div>
                        <p class="text-xs text-muted-foreground">
                            All deleafing batches
                        </p>
                    </CardContent>
                </Card>

                <Card>
                    <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
                        <CardTitle class="text-sm font-medium">In Progress</CardTitle>
                        <Layers class="h-4 w-4 text-muted-foreground" />
                    </CardHeader>
                    <CardContent>
                        <div class="text-2xl font-bold">{{ stats.in_progress }}</div>
                        <p class="text-xs text-muted-foreground">
                            Currently processing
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
                            Ready for shipping
                        </p>
                    </CardContent>
                </Card>

                <Card>
                    <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
                        <CardTitle class="text-sm font-medium">Total Bales</CardTitle>
                        <Scale class="h-4 w-4 text-muted-foreground" />
                    </CardHeader>
                    <CardContent>
                        <div class="text-2xl font-bold">{{ stats.total_bales }}</div>
                        <p class="text-xs text-muted-foreground">
                            Produced bales
                        </p>
                    </CardContent>
                </Card>
            </div>

            <!-- Batches List -->
            <Card>
                <CardHeader>
                    <CardTitle class="flex items-center gap-2">
                        <Leaf class="h-5 w-5" />
                        Deleafing Operations
                    </CardTitle>
                    <CardDescription>
                        Track deleafing processes from dried bags to bales
                    </CardDescription>
                </CardHeader>
                <CardContent>
                    <div class="space-y-4">
                        <div v-if="deleafingBatches?.data?.length">
                            <div v-for="batch in deleafingBatches.data" :key="batch.id" 
                                class="flex items-center justify-between p-4 border rounded-lg hover:bg-muted/50 transition-colors">
                                <div class="space-y-1">
                                    <div class="flex items-center gap-2">
                                        <p class="font-semibold">{{ batch.batch_number }}</p>
                                        <Badge :variant="getStageColor(batch.stage)">
                                            {{ batch.stage }}
                                        </Badge>
                                    </div>
                                    <p class="text-sm text-muted-foreground">
                                        Processed: {{ formatDate(batch.processed_date) }}
                                    </p>
                                    <p class="text-sm text-muted-foreground">
                                        Input: {{ batch.input_weight || 0 }}kg | 
                                        Output: {{ batch.output_weight || 0 }}kg | 
                                        Bales: {{ batch.bales?.length || 0 }}
                                    </p>
                                </div>
                                <div class="flex items-center gap-2">
                                    <Button variant="ghost" size="icon" as-child>
                                        <Link :href="`/admin/deleafing-batches/${batch.id}`" title="View Details">
                                            <Eye class="h-4 w-4" />
                                        </Link>
                                    </Button>
                                </div>
                            </div>
                        </div>
                        <div v-else class="text-center py-8 text-muted-foreground">
                            No deleafing batches found. Create your first batch to get started.
                        </div>
                    </div>
                </CardContent>
            </Card>
        </div>
    </AppLayout>
</template>