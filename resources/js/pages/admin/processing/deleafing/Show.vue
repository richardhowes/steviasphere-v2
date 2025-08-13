<script setup lang="ts">
import { Head, Link, useForm } from '@inertiajs/vue3';
import AppLayout from '@/layouts/AppLayout.vue';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { Button } from '@/components/ui/button';
import { Badge } from '@/components/ui/badge';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from '@/components/ui/select';
import { 
    Leaf, 
    ArrowLeft, 
    Play, 
    CheckCircle2, 
    Package, 
    Layers,
    Scale,
    Factory,
    Calendar,
    Hash,
    AlertCircle
} from 'lucide-vue-next';
import { ref } from 'vue';

const props = defineProps<{
    deleafingBatch: any;
    metrics: any;
}>();

const breadcrumbs = [
    { title: 'Dashboard', href: '/dashboard' },
    { title: 'Deleafing Batches', href: '/admin/deleafing-batches' },
    { title: props.deleafingBatch.batch_number, href: '#' },
];

const showCompleteDeleafingModal = ref(false);
const showCreateBalesModal = ref(false);

const completeDeleafingForm = useForm({
    leaf_weight: props.deleafingBatch.input_weight ? (props.deleafingBatch.input_weight * 0.30).toFixed(2) : '',
});

const balesForm = useForm({
    bales: [{ weight: 100, quality_grade: 'standard', storage_location: '', notes: '' }],
});

const standardWeights = [100, 150, 200];

const addBaleRow = () => {
    balesForm.bales.push({ weight: 100, quality_grade: 'standard', storage_location: '', notes: '' });
};

const removeBaleRow = (index: number) => {
    if (balesForm.bales.length > 1) {
        balesForm.bales.splice(index, 1);
    }
};

const startStage = (stage: string) => {
    const stageMap: Record<string, string> = {
        'preparation': 'start-preparation',
        'feeding': 'start-feeding',
        'deleafing': 'start-deleafing',
    };
    
    if (confirm(`Are you sure you want to start the ${stage} stage?`)) {
        useForm({}).post(`/admin/deleafing-batches/${props.deleafingBatch.id}/${stageMap[stage]}`, {
            preserveScroll: true,
        });
    }
};

const completeDeleafing = () => {
    completeDeleafingForm.post(`/admin/deleafing-batches/${props.deleafingBatch.id}/complete-deleafing`, {
        preserveScroll: true,
        onSuccess: () => {
            showCompleteDeleafingModal.value = false;
        },
    });
};

const createBales = () => {
    balesForm.post(`/admin/deleafing-batches/${props.deleafingBatch.id}/create-bales`, {
        preserveScroll: true,
        onSuccess: () => {
            showCreateBalesModal.value = false;
            balesForm.reset();
        },
    });
};

const completeBaling = () => {
    if (confirm('Are you sure you want to complete the baling process?')) {
        useForm({}).post(`/admin/deleafing-batches/${props.deleafingBatch.id}/complete-baling`, {
            preserveScroll: true,
        });
    }
};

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

const getNextStage = () => {
    const stages = ['created', 'preparation', 'feeding', 'deleafing', 'sieving', 'baling', 'completed'];
    const currentIndex = stages.indexOf(props.deleafingBatch.stage);
    return currentIndex < stages.length - 1 ? stages[currentIndex + 1] : null;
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

const getTotalBaleWeight = () => {
    return balesForm.bales.reduce((sum, bale) => sum + bale.weight, 0);
};
</script>

<template>
    <AppLayout :breadcrumbs="breadcrumbs">
        <Head :title="`Deleafing Batch ${deleafingBatch.batch_number}`" />

        <div class="space-y-6 p-6">
            <!-- Header -->
            <div class="flex items-center justify-between">
                <div>
                    <div class="flex items-center gap-3">
                        <h1 class="text-3xl font-bold tracking-tight">{{ deleafingBatch.batch_number }}</h1>
                        <Badge :variant="getStageColor(deleafingBatch.stage)" class="text-base">
                            {{ deleafingBatch.stage }}
                        </Badge>
                    </div>
                    <p class="text-muted-foreground mt-1">
                        Process Date: {{ formatDate(deleafingBatch.processed_date) }}
                    </p>
                </div>
                <Link
                    href="/admin/deleafing-batches"
                    class="inline-flex items-center gap-2 px-4 py-2 border border-input bg-background hover:bg-accent hover:text-accent-foreground rounded-md transition-colors"
                >
                    <ArrowLeft class="h-4 w-4" />
                    Back to List
                </Link>
            </div>

            <!-- Process Controls -->
            <Card v-if="deleafingBatch.stage !== 'completed'">
                <CardHeader>
                    <CardTitle>Process Controls</CardTitle>
                    <CardDescription>
                        Manage the deleafing batch through its stages
                    </CardDescription>
                </CardHeader>
                <CardContent>
                    <div class="flex gap-2 flex-wrap">
                        <Button 
                            v-if="deleafingBatch.stage === 'created'"
                            @click="startStage('preparation')"
                        >
                            <Factory class="h-4 w-4 mr-2" />
                            Start Preparation
                        </Button>
                        <Button 
                            v-if="deleafingBatch.stage === 'preparation'"
                            @click="startStage('feeding')"
                        >
                            <Play class="h-4 w-4 mr-2" />
                            Start Feeding
                        </Button>
                        <Button 
                            v-if="deleafingBatch.stage === 'feeding'"
                            @click="startStage('deleafing')"
                        >
                            <Leaf class="h-4 w-4 mr-2" />
                            Start Deleafing
                        </Button>
                        <Button 
                            v-if="deleafingBatch.stage === 'deleafing'"
                            @click="showCompleteDeleafingModal = true"
                        >
                            <CheckCircle2 class="h-4 w-4 mr-2" />
                            Complete Deleafing
                        </Button>
                        <Button 
                            v-if="deleafingBatch.stage === 'sieving' || deleafingBatch.stage === 'baling'"
                            @click="showCreateBalesModal = true"
                        >
                            <Package class="h-4 w-4 mr-2" />
                            Create Bales
                        </Button>
                        <Button 
                            v-if="deleafingBatch.stage === 'baling' && deleafingBatch.bales?.length > 0"
                            @click="completeBaling"
                            variant="outline"
                        >
                            <CheckCircle2 class="h-4 w-4 mr-2" />
                            Complete Baling
                        </Button>
                    </div>
                    <div v-if="getNextStage()" class="mt-3 text-sm text-muted-foreground">
                        Next stage: {{ getNextStage() }}
                    </div>
                </CardContent>
            </Card>

            <!-- Key Metrics -->
            <div class="grid gap-4 md:grid-cols-4">
                <Card>
                    <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
                        <CardTitle class="text-sm font-medium">Input Weight</CardTitle>
                        <Scale class="h-4 w-4 text-muted-foreground" />
                    </CardHeader>
                    <CardContent>
                        <div class="text-2xl font-bold">{{ deleafingBatch.input_weight || 0 }} kg</div>
                        <p class="text-xs text-muted-foreground">
                            From {{ deleafingBatch.dried_bags?.length || 0 }} bags
                        </p>
                    </CardContent>
                </Card>

                <Card>
                    <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
                        <CardTitle class="text-sm font-medium">Stem Output</CardTitle>
                        <Layers class="h-4 w-4 text-muted-foreground" />
                    </CardHeader>
                    <CardContent>
                        <div class="text-2xl font-bold">{{ deleafingBatch.output_weight || 0 }} kg</div>
                        <p class="text-xs text-muted-foreground">
                            ~65% of input
                        </p>
                    </CardContent>
                </Card>

                <Card>
                    <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
                        <CardTitle class="text-sm font-medium">Leaf Output</CardTitle>
                        <Leaf class="h-4 w-4 text-muted-foreground" />
                    </CardHeader>
                    <CardContent>
                        <div class="text-2xl font-bold">{{ deleafingBatch.leaf_weight || 0 }} kg</div>
                        <p class="text-xs text-muted-foreground">
                            ~30% of input
                        </p>
                    </CardContent>
                </Card>

                <Card>
                    <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
                        <CardTitle class="text-sm font-medium">Bales Produced</CardTitle>
                        <Package class="h-4 w-4 text-muted-foreground" />
                    </CardHeader>
                    <CardContent>
                        <div class="text-2xl font-bold">{{ deleafingBatch.bales?.length || 0 }}</div>
                        <p class="text-xs text-muted-foreground">
                            Standard weights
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
                            <Leaf class="h-5 w-5" />
                            Batch Information
                        </CardTitle>
                    </CardHeader>
                    <CardContent class="space-y-3">
                        <div class="flex justify-between">
                            <span class="text-muted-foreground">Batch Number:</span>
                            <span class="font-medium">{{ deleafingBatch.batch_number }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-muted-foreground">Stage:</span>
                            <Badge :variant="getStageColor(deleafingBatch.stage)">
                                {{ deleafingBatch.stage }}
                            </Badge>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-muted-foreground">Started:</span>
                            <span class="font-medium">{{ formatDate(deleafingBatch.started_at) }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-muted-foreground">Deleafing Completed:</span>
                            <span class="font-medium">{{ formatDate(deleafingBatch.deleafing_completed_at) }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-muted-foreground">Baling Completed:</span>
                            <span class="font-medium">{{ formatDate(deleafingBatch.baling_completed_at) }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-muted-foreground">Waste Weight:</span>
                            <span class="font-medium">{{ deleafingBatch.waste_weight || 0 }} kg</span>
                        </div>
                    </CardContent>
                </Card>

                <!-- Dried Bags -->
                <Card>
                    <CardHeader>
                        <CardTitle>Source Dried Bags</CardTitle>
                        <CardDescription>
                            Bags being processed in this batch
                        </CardDescription>
                    </CardHeader>
                    <CardContent>
                        <div v-if="deleafingBatch.dried_bags?.length" class="space-y-2 max-h-64 overflow-y-auto">
                            <div 
                                v-for="bag in deleafingBatch.dried_bags" 
                                :key="bag.id"
                                class="p-3 border rounded-lg"
                            >
                                <p class="font-medium">{{ bag.bag_number }}</p>
                                <p class="text-sm text-muted-foreground">
                                    Weight: {{ bag.weight }}kg | 
                                    From: {{ bag.drying_batch?.batch_code || 'Unknown' }}
                                </p>
                            </div>
                        </div>
                        <div v-else class="text-muted-foreground">
                            No dried bags assigned
                        </div>
                    </CardContent>
                </Card>
            </div>

            <!-- Bales -->
            <Card v-if="deleafingBatch.bales?.length">
                <CardHeader>
                    <CardTitle class="flex items-center gap-2">
                        <Package class="h-5 w-5" />
                        Bales Produced ({{ deleafingBatch.bales.length }})
                    </CardTitle>
                    <CardDescription>
                        Bales created from this deleafing batch
                    </CardDescription>
                </CardHeader>
                <CardContent>
                    <div class="grid gap-2 md:grid-cols-2 lg:grid-cols-3">
                        <div 
                            v-for="bale in deleafingBatch.bales" 
                            :key="bale.id"
                            class="p-3 border rounded-lg"
                        >
                            <div class="flex items-start justify-between">
                                <div>
                                    <p class="font-medium">{{ bale.bale_code }}</p>
                                    <p class="text-sm text-muted-foreground">
                                        Weight: {{ bale.weight }}kg
                                    </p>
                                    <p class="text-sm text-muted-foreground">
                                        Grade: {{ bale.quality_grade }}
                                    </p>
                                    <p class="text-sm text-muted-foreground">
                                        Location: {{ bale.storage_location }}
                                    </p>
                                </div>
                                <Badge>{{ bale.status }}</Badge>
                            </div>
                        </div>
                    </div>
                </CardContent>
            </Card>

            <!-- Modals -->
            <!-- Complete Deleafing Modal -->
            <div v-if="showCompleteDeleafingModal" class="fixed inset-0 bg-black/50 flex items-center justify-center z-50">
                <Card class="w-full max-w-md">
                    <CardHeader>
                        <CardTitle>Complete Deleafing Process</CardTitle>
                        <CardDescription>
                            Record the leaf weight extracted
                        </CardDescription>
                    </CardHeader>
                    <CardContent class="space-y-4">
                        <div class="space-y-2">
                            <Label htmlFor="leaf_weight">Leaf Weight (kg)</Label>
                            <Input
                                id="leaf_weight"
                                type="number"
                                v-model.number="completeDeleafingForm.leaf_weight"
                                min="0"
                                step="0.1"
                            />
                            <p class="text-sm text-muted-foreground">
                                Expected: ~{{ (deleafingBatch.input_weight * 0.30).toFixed(2) }}kg (30% of input)
                            </p>
                        </div>
                        <div class="flex gap-2">
                            <Button @click="showCompleteDeleafingModal = false" variant="outline">
                                Cancel
                            </Button>
                            <Button @click="completeDeleafing" :disabled="completeDeleafingForm.processing">
                                <CheckCircle2 class="h-4 w-4 mr-2" />
                                Complete Deleafing
                            </Button>
                        </div>
                    </CardContent>
                </Card>
            </div>

            <!-- Create Bales Modal -->
            <div v-if="showCreateBalesModal" class="fixed inset-0 bg-black/50 flex items-center justify-center z-50 overflow-y-auto">
                <Card class="w-full max-w-2xl my-8">
                    <CardHeader>
                        <CardTitle>Create Bales</CardTitle>
                        <CardDescription>
                            Create standard weight bales from the deleafed material
                        </CardDescription>
                    </CardHeader>
                    <CardContent>
                        <div class="mb-4 p-3 bg-muted rounded-lg">
                            <p class="text-sm">
                                <strong>Available weight:</strong> {{ deleafingBatch.output_weight || 0 }}kg
                            </p>
                            <p class="text-sm">
                                <strong>Planned bales:</strong> {{ getTotalBaleWeight() }}kg
                            </p>
                            <p v-if="getTotalBaleWeight() > (deleafingBatch.output_weight || 0)" class="text-sm text-destructive mt-1">
                                <AlertCircle class="h-4 w-4 inline mr-1" />
                                Warning: Total bale weight exceeds available output
                            </p>
                        </div>
                        
                        <div class="space-y-4 max-h-96 overflow-y-auto">
                            <div v-for="(bale, index) in balesForm.bales" :key="index" class="p-4 border rounded-lg space-y-3">
                                <div class="flex justify-between items-center">
                                    <h4 class="font-medium">Bale {{ index + 1 }}</h4>
                                    <Button 
                                        v-if="balesForm.bales.length > 1"
                                        @click="removeBaleRow(index)"
                                        variant="ghost"
                                        size="sm"
                                    >
                                        Remove
                                    </Button>
                                </div>
                                <div class="grid gap-3 md:grid-cols-2">
                                    <div class="space-y-2">
                                        <Label :htmlFor="`weight-${index}`">Weight (kg)</Label>
                                        <Select v-model="bale.weight">
                                            <SelectTrigger>
                                                <SelectValue />
                                            </SelectTrigger>
                                            <SelectContent>
                                                <SelectItem 
                                                    v-for="weight in standardWeights" 
                                                    :key="weight"
                                                    :value="weight"
                                                >
                                                    {{ weight }}kg
                                                </SelectItem>
                                            </SelectContent>
                                        </Select>
                                    </div>
                                    <div class="space-y-2">
                                        <Label :htmlFor="`grade-${index}`">Quality Grade</Label>
                                        <Select v-model="bale.quality_grade">
                                            <SelectTrigger>
                                                <SelectValue />
                                            </SelectTrigger>
                                            <SelectContent>
                                                <SelectItem value="premium">Premium</SelectItem>
                                                <SelectItem value="standard">Standard</SelectItem>
                                                <SelectItem value="industrial">Industrial</SelectItem>
                                            </SelectContent>
                                        </Select>
                                    </div>
                                    <div class="space-y-2">
                                        <Label :htmlFor="`location-${index}`">Storage Location</Label>
                                        <Input
                                            :id="`location-${index}`"
                                            type="text"
                                            v-model="bale.storage_location"
                                            placeholder="Factory Storage 1"
                                        />
                                    </div>
                                    <div class="space-y-2">
                                        <Label :htmlFor="`notes-${index}`">Notes</Label>
                                        <Input
                                            :id="`notes-${index}`"
                                            type="text"
                                            v-model="bale.notes"
                                            placeholder="Optional"
                                        />
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="flex justify-between mt-4">
                            <Button @click="addBaleRow" variant="outline">
                                Add Another Bale
                            </Button>
                            <div class="flex gap-2">
                                <Button @click="showCreateBalesModal = false" variant="outline">
                                    Cancel
                                </Button>
                                <Button @click="createBales" :disabled="balesForm.processing">
                                    <Package class="h-4 w-4 mr-2" />
                                    Create Bales
                                </Button>
                            </div>
                        </div>
                    </CardContent>
                </Card>
            </div>
        </div>
    </AppLayout>
</template>