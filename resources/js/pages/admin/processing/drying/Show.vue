<script setup lang="ts">
import { Head, Link, useForm } from '@inertiajs/vue3';
import AppLayout from '@/layouts/AppLayout.vue';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { Button } from '@/components/ui/button';
import { Badge } from '@/components/ui/badge';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { 
    Wind, 
    ArrowLeft, 
    Play, 
    CheckCircle2, 
    Package, 
    Clock, 
    Thermometer, 
    Droplets,
    Weight,
    Calendar,
    Hash
} from 'lucide-vue-next';
import { ref } from 'vue';

const props = defineProps<{
    dryingBatch: any;
    metrics: any;
}>();

const breadcrumbs = [
    { title: 'Dashboard', href: '/dashboard' },
    { title: 'Drying Batches', href: '/admin/drying-batches' },
    { title: props.dryingBatch.batch_code, href: '#' },
];

const showStartDryingModal = ref(false);
const showCompleteDryingModal = ref(false);
const showAddBagsModal = ref(false);

const startDryingForm = useForm({});

const completeDryingForm = useForm({
    actual_temperature: props.dryingBatch.target_temperature || 40,
    moisture_content: 10,
});

const bagsForm = useForm({
    bags: [{ weight: '', moisture_content: 10, storage_location: '', notes: '' }],
});

const addBagRow = () => {
    bagsForm.bags.push({ weight: '', moisture_content: 10, storage_location: '', notes: '' });
};

const removeBagRow = (index: number) => {
    if (bagsForm.bags.length > 1) {
        bagsForm.bags.splice(index, 1);
    }
};

const startDrying = () => {
    startDryingForm.post(`/admin/drying-batches/${props.dryingBatch.id}/start-drying`, {
        preserveScroll: true,
        onSuccess: () => {
            showStartDryingModal.value = false;
        },
    });
};

const completeDrying = () => {
    completeDryingForm.post(`/admin/drying-batches/${props.dryingBatch.id}/complete-drying`, {
        preserveScroll: true,
        onSuccess: () => {
            showCompleteDryingModal.value = false;
        },
    });
};

const addBags = () => {
    bagsForm.post(`/admin/drying-batches/${props.dryingBatch.id}/add-bags`, {
        preserveScroll: true,
        onSuccess: () => {
            showAddBagsModal.value = false;
            bagsForm.reset();
        },
    });
};

const completeBagging = () => {
    if (confirm('Are you sure you want to complete the bagging process?')) {
        useForm({}).post(`/admin/drying-batches/${props.dryingBatch.id}/complete-bagging`, {
            preserveScroll: true,
        });
    }
};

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

const formatDate = (dateString: string) => {
    if (!dateString) return 'N/A';
    const date = new Date(dateString);
    return date.toLocaleString('en-US', { 
        year: 'numeric', 
        month: 'short', 
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit'
    });
};
</script>

<template>
    <AppLayout :breadcrumbs="breadcrumbs">
        <Head :title="`Drying Batch ${dryingBatch.batch_code}`" />

        <div class="space-y-6 p-6">
            <!-- Header -->
            <div class="flex items-center justify-between">
                <div>
                    <div class="flex items-center gap-3">
                        <h1 class="text-3xl font-bold tracking-tight">{{ dryingBatch.batch_code }}</h1>
                        <Badge :variant="getStageColor(dryingBatch.stage)" class="text-base">
                            {{ dryingBatch.stage }}
                        </Badge>
                    </div>
                    <p class="text-muted-foreground mt-1">
                        Process Date: {{ formatDate(dryingBatch.process_date) }}
                    </p>
                </div>
                <Link
                    href="/admin/drying-batches"
                    class="inline-flex items-center gap-2 px-4 py-2 border border-input bg-background hover:bg-accent hover:text-accent-foreground rounded-md transition-colors"
                >
                    <ArrowLeft class="h-4 w-4" />
                    Back to List
                </Link>
            </div>

            <!-- Process Controls -->
            <Card v-if="dryingBatch.stage !== 'completed'">
                <CardHeader>
                    <CardTitle>Process Controls</CardTitle>
                    <CardDescription>
                        Manage the drying batch through its stages
                    </CardDescription>
                </CardHeader>
                <CardContent>
                    <div class="flex gap-2">
                        <Button 
                            v-if="dryingBatch.stage === 'created'"
                            @click="showStartDryingModal = true"
                        >
                            <Play class="h-4 w-4 mr-2" />
                            Start Drying
                        </Button>
                        <Button 
                            v-if="dryingBatch.stage === 'drying'"
                            @click="showCompleteDryingModal = true"
                        >
                            <CheckCircle2 class="h-4 w-4 mr-2" />
                            Complete Drying
                        </Button>
                        <Button 
                            v-if="dryingBatch.stage === 'dried' || dryingBatch.stage === 'bagging'"
                            @click="showAddBagsModal = true"
                        >
                            <Package class="h-4 w-4 mr-2" />
                            Add Bags
                        </Button>
                        <Button 
                            v-if="dryingBatch.stage === 'bagging' && dryingBatch.dried_bags?.length > 0"
                            @click="completeBagging"
                            variant="outline"
                        >
                            <CheckCircle2 class="h-4 w-4 mr-2" />
                            Complete Bagging
                        </Button>
                    </div>
                </CardContent>
            </Card>

            <!-- Key Metrics -->
            <div class="grid gap-4 md:grid-cols-4">
                <Card>
                    <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
                        <CardTitle class="text-sm font-medium">Total Wet Weight</CardTitle>
                        <Weight class="h-4 w-4 text-muted-foreground" />
                    </CardHeader>
                    <CardContent>
                        <div class="text-2xl font-bold">{{ dryingBatch.total_wet_weight || 0 }} kg</div>
                        <p class="text-xs text-muted-foreground">
                            Input material
                        </p>
                    </CardContent>
                </Card>

                <Card>
                    <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
                        <CardTitle class="text-sm font-medium">Total Dry Weight</CardTitle>
                        <Weight class="h-4 w-4 text-muted-foreground" />
                    </CardHeader>
                    <CardContent>
                        <div class="text-2xl font-bold">{{ dryingBatch.total_dry_weight || 0 }} kg</div>
                        <p class="text-xs text-muted-foreground">
                            Output material
                        </p>
                    </CardContent>
                </Card>

                <Card>
                    <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
                        <CardTitle class="text-sm font-medium">Temperature</CardTitle>
                        <Thermometer class="h-4 w-4 text-muted-foreground" />
                    </CardHeader>
                    <CardContent>
                        <div class="text-2xl font-bold">
                            {{ dryingBatch.actual_temperature || dryingBatch.target_temperature || 0 }}°C
                        </div>
                        <p class="text-xs text-muted-foreground">
                            Target: {{ dryingBatch.target_temperature }}°C
                        </p>
                    </CardContent>
                </Card>

                <Card>
                    <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
                        <CardTitle class="text-sm font-medium">Moisture Content</CardTitle>
                        <Droplets class="h-4 w-4 text-muted-foreground" />
                    </CardHeader>
                    <CardContent>
                        <div class="text-2xl font-bold">{{ dryingBatch.moisture_content || 0 }}%</div>
                        <p class="text-xs text-muted-foreground">
                            Target: 8-12%
                        </p>
                    </CardContent>
                </Card>
            </div>

            <!-- Batch Details -->
            <div class="grid gap-6 md:grid-cols-2">
                <!-- General Information -->
                <Card>
                    <CardHeader>
                        <CardTitle class="flex items-center gap-2">
                            <Wind class="h-5 w-5" />
                            Batch Information
                        </CardTitle>
                    </CardHeader>
                    <CardContent class="space-y-3">
                        <div class="flex justify-between">
                            <span class="text-muted-foreground">Batch Code:</span>
                            <span class="font-medium">{{ dryingBatch.batch_code }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-muted-foreground">Dryer:</span>
                            <span class="font-medium">{{ dryingBatch.dryer?.name || 'Not assigned' }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-muted-foreground">Duration:</span>
                            <span class="font-medium">{{ dryingBatch.duration_hours || 0 }} hours</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-muted-foreground">Started:</span>
                            <span class="font-medium">{{ formatDate(dryingBatch.started_at) }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-muted-foreground">Completed:</span>
                            <span class="font-medium">{{ formatDate(dryingBatch.drying_completed_at) }}</span>
                        </div>
                    </CardContent>
                </Card>

                <!-- Harvest Batches -->
                <Card>
                    <CardHeader>
                        <CardTitle>Harvest Batches</CardTitle>
                        <CardDescription>
                            Source material for this drying batch
                        </CardDescription>
                    </CardHeader>
                    <CardContent>
                        <div v-if="dryingBatch.harvest_batches?.length" class="space-y-2">
                            <div 
                                v-for="batch in dryingBatch.harvest_batches" 
                                :key="batch.id"
                                class="p-3 border rounded-lg"
                            >
                                <p class="font-medium">{{ batch.batch_code }}</p>
                                <p class="text-sm text-muted-foreground">
                                    Field: {{ batch.field?.name }} | 
                                    Weight: {{ batch.wet_weight }}kg
                                </p>
                            </div>
                        </div>
                        <div v-else class="text-muted-foreground">
                            No harvest batches assigned
                        </div>
                    </CardContent>
                </Card>
            </div>

            <!-- Dried Bags -->
            <Card v-if="dryingBatch.dried_bags?.length">
                <CardHeader>
                    <CardTitle class="flex items-center gap-2">
                        <Package class="h-5 w-5" />
                        Dried Bags ({{ dryingBatch.dried_bags.length }})
                    </CardTitle>
                    <CardDescription>
                        Bags created from this drying batch
                    </CardDescription>
                </CardHeader>
                <CardContent>
                    <div class="space-y-2">
                        <div 
                            v-for="bag in dryingBatch.dried_bags" 
                            :key="bag.id"
                            class="flex items-center justify-between p-3 border rounded-lg"
                        >
                            <div>
                                <p class="font-medium">{{ bag.bag_number }}</p>
                                <p class="text-sm text-muted-foreground">
                                    Weight: {{ bag.weight }}kg | 
                                    Moisture: {{ bag.moisture_content }}% | 
                                    Location: {{ bag.storage_location }}
                                </p>
                            </div>
                            <Badge>{{ bag.status }}</Badge>
                        </div>
                    </div>
                </CardContent>
            </Card>

            <!-- Modals -->
            <!-- Start Drying Modal -->
            <div v-if="showStartDryingModal" class="fixed inset-0 bg-black/50 flex items-center justify-center z-50">
                <Card class="w-full max-w-md">
                    <CardHeader>
                        <CardTitle>Start Drying Process</CardTitle>
                        <CardDescription>
                            Begin the drying process for this batch
                        </CardDescription>
                    </CardHeader>
                    <CardContent>
                        <p class="text-sm text-muted-foreground mb-4">
                            Are you sure you want to start the drying process for batch {{ dryingBatch.batch_code }}?
                        </p>
                        <div class="flex gap-2">
                            <Button @click="showStartDryingModal = false" variant="outline">
                                Cancel
                            </Button>
                            <Button @click="startDrying" :disabled="startDryingForm.processing">
                                <Play class="h-4 w-4 mr-2" />
                                Start Drying
                            </Button>
                        </div>
                    </CardContent>
                </Card>
            </div>

            <!-- Complete Drying Modal -->
            <div v-if="showCompleteDryingModal" class="fixed inset-0 bg-black/50 flex items-center justify-center z-50">
                <Card class="w-full max-w-md">
                    <CardHeader>
                        <CardTitle>Complete Drying Process</CardTitle>
                        <CardDescription>
                            Record final drying parameters
                        </CardDescription>
                    </CardHeader>
                    <CardContent class="space-y-4">
                        <div class="space-y-2">
                            <Label htmlFor="actual_temperature">Actual Temperature (°C)</Label>
                            <Input
                                id="actual_temperature"
                                type="number"
                                v-model.number="completeDryingForm.actual_temperature"
                                min="35"
                                max="45"
                            />
                        </div>
                        <div class="space-y-2">
                            <Label htmlFor="moisture_content">Moisture Content (%)</Label>
                            <Input
                                id="moisture_content"
                                type="number"
                                v-model.number="completeDryingForm.moisture_content"
                                min="0"
                                max="100"
                                step="0.1"
                            />
                        </div>
                        <div class="flex gap-2">
                            <Button @click="showCompleteDryingModal = false" variant="outline">
                                Cancel
                            </Button>
                            <Button @click="completeDrying" :disabled="completeDryingForm.processing">
                                <CheckCircle2 class="h-4 w-4 mr-2" />
                                Complete Drying
                            </Button>
                        </div>
                    </CardContent>
                </Card>
            </div>

            <!-- Add Bags Modal -->
            <div v-if="showAddBagsModal" class="fixed inset-0 bg-black/50 flex items-center justify-center z-50 overflow-y-auto">
                <Card class="w-full max-w-2xl my-8">
                    <CardHeader>
                        <CardTitle>Add Dried Bags</CardTitle>
                        <CardDescription>
                            Record bags created from the dried material
                        </CardDescription>
                    </CardHeader>
                    <CardContent>
                        <div class="space-y-4 max-h-96 overflow-y-auto">
                            <div v-for="(bag, index) in bagsForm.bags" :key="index" class="p-4 border rounded-lg space-y-3">
                                <div class="flex justify-between items-center">
                                    <h4 class="font-medium">Bag {{ index + 1 }}</h4>
                                    <Button 
                                        v-if="bagsForm.bags.length > 1"
                                        @click="removeBagRow(index)"
                                        variant="ghost"
                                        size="sm"
                                    >
                                        Remove
                                    </Button>
                                </div>
                                <div class="grid gap-3 md:grid-cols-2">
                                    <div class="space-y-2">
                                        <Label :htmlFor="`weight-${index}`">Weight (kg)</Label>
                                        <Input
                                            :id="`weight-${index}`"
                                            type="number"
                                            v-model.number="bag.weight"
                                            min="1"
                                            max="100"
                                            placeholder="25-50"
                                        />
                                    </div>
                                    <div class="space-y-2">
                                        <Label :htmlFor="`moisture-${index}`">Moisture (%)</Label>
                                        <Input
                                            :id="`moisture-${index}`"
                                            type="number"
                                            v-model.number="bag.moisture_content"
                                            min="0"
                                            max="100"
                                            step="0.1"
                                        />
                                    </div>
                                    <div class="space-y-2">
                                        <Label :htmlFor="`location-${index}`">Storage Location</Label>
                                        <Input
                                            :id="`location-${index}`"
                                            type="text"
                                            v-model="bag.storage_location"
                                            placeholder="Warehouse A-1"
                                        />
                                    </div>
                                    <div class="space-y-2">
                                        <Label :htmlFor="`notes-${index}`">Notes</Label>
                                        <Input
                                            :id="`notes-${index}`"
                                            type="text"
                                            v-model="bag.notes"
                                            placeholder="Optional"
                                        />
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="flex justify-between mt-4">
                            <Button @click="addBagRow" variant="outline">
                                Add Another Bag
                            </Button>
                            <div class="flex gap-2">
                                <Button @click="showAddBagsModal = false" variant="outline">
                                    Cancel
                                </Button>
                                <Button @click="addBags" :disabled="bagsForm.processing">
                                    <Package class="h-4 w-4 mr-2" />
                                    Save Bags
                                </Button>
                            </div>
                        </div>
                    </CardContent>
                </Card>
            </div>
        </div>
    </AppLayout>
</template>