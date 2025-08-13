<script setup lang="ts">
import { Head, useForm, router } from '@inertiajs/vue3';
import AppLayout from '@/layouts/AppLayout.vue';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from '@/components/ui/select';
import { Checkbox } from '@/components/ui/checkbox';
import { Wind, ArrowLeft, Save } from 'lucide-vue-next';
import { ref } from 'vue';

const props = defineProps<{
    harvestBatches: any[];
    dryers: any[];
}>();

const breadcrumbs = [
    { title: 'Dashboard', href: '/dashboard' },
    { title: 'Drying Batches', href: '/admin/drying-batches' },
    { title: 'Create', href: '#' },
];

const form = useForm({
    process_date: new Date().toISOString().split('T')[0],
    dryer_id: '',
    harvest_batch_ids: [] as number[],
    target_temperature: 40,
    notes: '',
});

const selectedBatches = ref<number[]>([]);

const submit = () => {
    form.harvest_batch_ids = selectedBatches.value;
    form.post('/admin/drying-batches', {
        preserveScroll: true,
        onSuccess: () => {
            // Redirect handled by controller
        },
    });
};

const toggleBatch = (batchId: number) => {
    const index = selectedBatches.value.indexOf(batchId);
    if (index > -1) {
        selectedBatches.value.splice(index, 1);
    } else {
        selectedBatches.value.push(batchId);
    }
};

const cancel = () => {
    router.visit('/admin/drying-batches');
};
</script>

<template>
    <AppLayout :breadcrumbs="breadcrumbs">
        <Head title="Create Drying Batch" />

        <div class="space-y-6 p-6">
            <!-- Header -->
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold tracking-tight">Create Drying Batch</h1>
                    <p class="text-muted-foreground mt-1">
                        Start a new drying process for harvest batches
                    </p>
                </div>
            </div>

            <form @submit.prevent="submit" class="space-y-6">
                <!-- Batch Information -->
                <Card>
                    <CardHeader>
                        <CardTitle class="flex items-center gap-2">
                            <Wind class="h-5 w-5" />
                            Batch Information
                        </CardTitle>
                        <CardDescription>
                            Configure the drying batch details
                        </CardDescription>
                    </CardHeader>
                    <CardContent class="space-y-4">
                        <div class="grid gap-4 md:grid-cols-2">
                            <div class="space-y-2">
                                <Label htmlFor="process_date">Process Date</Label>
                                <Input
                                    id="process_date"
                                    type="date"
                                    v-model="form.process_date"
                                    :class="{ 'border-destructive': form.errors.process_date }"
                                />
                                <p v-if="form.errors.process_date" class="text-sm text-destructive">
                                    {{ form.errors.process_date }}
                                </p>
                            </div>

                            <div class="space-y-2">
                                <Label htmlFor="dryer_id">Dryer Unit</Label>
                                <Select v-model="form.dryer_id">
                                    <SelectTrigger :class="{ 'border-destructive': form.errors.dryer_id }">
                                        <SelectValue placeholder="Select a dryer" />
                                    </SelectTrigger>
                                    <SelectContent>
                                        <SelectItem 
                                            v-for="dryer in dryers" 
                                            :key="dryer.id"
                                            :value="dryer.id.toString()"
                                        >
                                            {{ dryer.name }} ({{ dryer.capacity }}kg capacity)
                                        </SelectItem>
                                    </SelectContent>
                                </Select>
                                <p v-if="form.errors.dryer_id" class="text-sm text-destructive">
                                    {{ form.errors.dryer_id }}
                                </p>
                            </div>

                            <div class="space-y-2">
                                <Label htmlFor="target_temperature">Target Temperature (°C)</Label>
                                <Input
                                    id="target_temperature"
                                    type="number"
                                    v-model.number="form.target_temperature"
                                    min="35"
                                    max="45"
                                    :class="{ 'border-destructive': form.errors.target_temperature }"
                                />
                                <p class="text-sm text-muted-foreground">
                                    Recommended: 38-42°C
                                </p>
                                <p v-if="form.errors.target_temperature" class="text-sm text-destructive">
                                    {{ form.errors.target_temperature }}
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

                <!-- Harvest Batch Selection -->
                <Card>
                    <CardHeader>
                        <CardTitle>Select Harvest Batches</CardTitle>
                        <CardDescription>
                            Choose harvest batches to include in this drying process
                        </CardDescription>
                    </CardHeader>
                    <CardContent>
                        <div v-if="harvestBatches.length" class="space-y-2">
                            <div 
                                v-for="batch in harvestBatches" 
                                :key="batch.id"
                                class="flex items-center space-x-3 p-3 border rounded-lg hover:bg-muted/50"
                            >
                                <Checkbox
                                    :id="`batch-${batch.id}`"
                                    :checked="selectedBatches.includes(batch.id)"
                                    @update:checked="toggleBatch(batch.id)"
                                />
                                <Label 
                                    :htmlFor="`batch-${batch.id}`"
                                    class="flex-1 cursor-pointer"
                                >
                                    <div>
                                        <p class="font-medium">{{ batch.batch_code }}</p>
                                        <p class="text-sm text-muted-foreground">
                                            Field: {{ batch.field?.name }} | 
                                            Weight: {{ batch.wet_weight }}kg | 
                                            Harvested: {{ new Date(batch.harvest_date).toLocaleDateString() }}
                                        </p>
                                    </div>
                                </Label>
                            </div>
                        </div>
                        <div v-else class="text-center py-8 text-muted-foreground">
                            No harvest batches available for drying
                        </div>
                        <p v-if="form.errors.harvest_batch_ids" class="text-sm text-destructive mt-2">
                            {{ form.errors.harvest_batch_ids }}
                        </p>
                    </CardContent>
                </Card>

                <!-- Actions -->
                <div class="flex items-center justify-end gap-2">
                    <Button type="button" variant="outline" @click="cancel">
                        <ArrowLeft class="h-4 w-4 mr-2" />
                        Cancel
                    </Button>
                    <Button type="submit" :disabled="form.processing">
                        <Save class="h-4 w-4 mr-2" />
                        Create Drying Batch
                    </Button>
                </div>
            </form>
        </div>
    </AppLayout>
</template>