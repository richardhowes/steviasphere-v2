<script setup lang="ts">
import { Head, useForm, router } from '@inertiajs/vue3';
import AppLayout from '@/layouts/AppLayout.vue';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Checkbox } from '@/components/ui/checkbox';
import { Leaf, ArrowLeft, Save, Package } from 'lucide-vue-next';
import { ref } from 'vue';

const props = defineProps<{
    driedBags: any[];
}>();

const breadcrumbs = [
    { title: 'Dashboard', href: '/dashboard' },
    { title: 'Deleafing Batches', href: '/admin/deleafing-batches' },
    { title: 'Create', href: '#' },
];

const form = useForm({
    processed_date: new Date().toISOString().split('T')[0],
    dried_bag_ids: [] as number[],
    notes: '',
});

const selectedBags = ref<number[]>([]);

const submit = () => {
    form.dried_bag_ids = selectedBags.value;
    form.post('/admin/deleafing-batches', {
        preserveScroll: true,
        onSuccess: () => {
            // Redirect handled by controller
        },
    });
};

const toggleBag = (bagId: number) => {
    const index = selectedBags.value.indexOf(bagId);
    if (index > -1) {
        selectedBags.value.splice(index, 1);
    } else {
        selectedBags.value.push(bagId);
    }
};

const getTotalWeight = () => {
    return props.driedBags
        .filter(bag => selectedBags.value.includes(bag.id))
        .reduce((sum, bag) => sum + parseFloat(bag.weight), 0)
        .toFixed(2);
};

const cancel = () => {
    router.visit('/admin/deleafing-batches');
};
</script>

<template>
    <AppLayout :breadcrumbs="breadcrumbs">
        <Head title="Create Deleafing Batch" />

        <div class="space-y-6 p-6">
            <!-- Header -->
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold tracking-tight">Create Deleafing Batch</h1>
                    <p class="text-muted-foreground mt-1">
                        Start a new deleafing process for dried bags
                    </p>
                </div>
            </div>

            <form @submit.prevent="submit" class="space-y-6">
                <!-- Batch Information -->
                <Card>
                    <CardHeader>
                        <CardTitle class="flex items-center gap-2">
                            <Leaf class="h-5 w-5" />
                            Batch Information
                        </CardTitle>
                        <CardDescription>
                            Configure the deleafing batch details
                        </CardDescription>
                    </CardHeader>
                    <CardContent class="space-y-4">
                        <div class="grid gap-4 md:grid-cols-2">
                            <div class="space-y-2">
                                <Label htmlFor="processed_date">Process Date</Label>
                                <Input
                                    id="processed_date"
                                    type="date"
                                    v-model="form.processed_date"
                                    :class="{ 'border-destructive': form.errors.processed_date }"
                                />
                                <p v-if="form.errors.processed_date" class="text-sm text-destructive">
                                    {{ form.errors.processed_date }}
                                </p>
                            </div>

                            <div class="space-y-2">
                                <Label>Total Selected Weight</Label>
                                <div class="text-2xl font-bold">{{ getTotalWeight() }} kg</div>
                                <p class="text-sm text-muted-foreground">
                                    From {{ selectedBags.length }} bag(s)
                                </p>
                            </div>
                        </div>

                        <div class="space-y-2">
                            <Label htmlFor="notes">Notes</Label>
                            <textarea
                                id="notes"
                                v-model="form.notes"
                                class="flex min-h-[80px] w-full rounded-md border border-input bg-background px-3 py-2 text-sm ring-offset-background placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2"
                                placeholder="Optional notes about this batch..."
                            />
                        </div>
                    </CardContent>
                </Card>

                <!-- Dried Bag Selection -->
                <Card>
                    <CardHeader>
                        <CardTitle class="flex items-center gap-2">
                            <Package class="h-5 w-5" />
                            Select Dried Bags
                        </CardTitle>
                        <CardDescription>
                            Choose dried bags to process through deleafing
                        </CardDescription>
                    </CardHeader>
                    <CardContent>
                        <div v-if="driedBags.length" class="space-y-2">
                            <div class="text-sm text-muted-foreground mb-3">
                                Minimum 4 bags required for efficient processing
                            </div>
                            <div 
                                v-for="bag in driedBags" 
                                :key="bag.id"
                                class="flex items-center space-x-3 p-3 border rounded-lg hover:bg-muted/50"
                            >
                                <Checkbox
                                    :id="`bag-${bag.id}`"
                                    :checked="selectedBags.includes(bag.id)"
                                    @update:checked="toggleBag(bag.id)"
                                />
                                <Label 
                                    :htmlFor="`bag-${bag.id}`"
                                    class="flex-1 cursor-pointer"
                                >
                                    <div>
                                        <p class="font-medium">{{ bag.bag_number }}</p>
                                        <p class="text-sm text-muted-foreground">
                                            Weight: {{ bag.weight }}kg | 
                                            Moisture: {{ bag.moisture_content }}% | 
                                            From: {{ bag.drying_batch?.batch_code || 'Unknown' }} |
                                            Location: {{ bag.storage_location }}
                                        </p>
                                    </div>
                                </Label>
                            </div>
                        </div>
                        <div v-else class="text-center py-8 text-muted-foreground">
                            No dried bags available for deleafing
                        </div>
                        <p v-if="form.errors.dried_bag_ids" class="text-sm text-destructive mt-2">
                            {{ form.errors.dried_bag_ids }}
                        </p>
                        <p v-if="selectedBags.length > 0 && selectedBags.length < 4" class="text-sm text-warning mt-2">
                            Warning: Less than 4 bags selected. Consider adding more for efficient processing.
                        </p>
                    </CardContent>
                </Card>

                <!-- Expected Output -->
                <Card v-if="selectedBags.length > 0">
                    <CardHeader>
                        <CardTitle>Expected Output</CardTitle>
                        <CardDescription>
                            Estimated output based on selected bags
                        </CardDescription>
                    </CardHeader>
                    <CardContent>
                        <div class="grid gap-4 md:grid-cols-3">
                            <div>
                                <p class="text-sm text-muted-foreground">Stem Output (65%)</p>
                                <p class="text-xl font-semibold">{{ (parseFloat(getTotalWeight()) * 0.65).toFixed(2) }} kg</p>
                            </div>
                            <div>
                                <p class="text-sm text-muted-foreground">Leaf Output (30%)</p>
                                <p class="text-xl font-semibold">{{ (parseFloat(getTotalWeight()) * 0.30).toFixed(2) }} kg</p>
                            </div>
                            <div>
                                <p class="text-sm text-muted-foreground">Waste (5%)</p>
                                <p class="text-xl font-semibold">{{ (parseFloat(getTotalWeight()) * 0.05).toFixed(2) }} kg</p>
                            </div>
                        </div>
                    </CardContent>
                </Card>

                <!-- Actions -->
                <div class="flex items-center justify-end gap-2">
                    <Button type="button" variant="outline" @click="cancel">
                        <ArrowLeft class="h-4 w-4 mr-2" />
                        Cancel
                    </Button>
                    <Button 
                        type="submit" 
                        :disabled="form.processing || selectedBags.length === 0"
                    >
                        <Save class="h-4 w-4 mr-2" />
                        Create Deleafing Batch
                    </Button>
                </div>
            </form>
        </div>
    </AppLayout>
</template>