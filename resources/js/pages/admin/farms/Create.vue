<template>
  <AppLayout :breadcrumbs="breadcrumbs">
    <Head title="Create Farm" />

    <div class="p-6 space-y-6">
      <!-- Header -->
      <div class="flex items-center justify-between">
        <div>
          <h1 class="text-3xl font-bold tracking-tight">Create Farm</h1>
          <p class="text-muted-foreground mt-1">
            Add a new farm to the system
          </p>
        </div>
        <Link
          :href="route('admin.farms.index')"
          class="inline-flex items-center gap-2 px-4 py-2 border border-input bg-background hover:bg-accent hover:text-accent-foreground rounded-md transition-colors"
        >
          <ArrowLeft class="h-4 w-4" />
          Back to Farms
        </Link>
      </div>

      <!-- Form -->
      <form @submit.prevent="submit" class="space-y-6">
        <!-- Two column layout for wider screens -->
        <div class="grid gap-6 lg:grid-cols-2">
          <!-- Left Column -->
          <div class="space-y-6">
            <!-- Basic Information -->
            <Card>
          <CardHeader>
            <CardTitle>Basic Information</CardTitle>
            <CardDescription>
              Enter the farm's basic details and identification
            </CardDescription>
          </CardHeader>
          <CardContent class="space-y-4">
            <div class="grid gap-4 md:grid-cols-2">
              <div class="space-y-2">
                <Label for="name">Farm Name *</Label>
                <Input
                  id="name"
                  v-model="form.name"
                  type="text"
                  placeholder="e.g., Green Valley Farm"
                  :disabled="form.processing"
                />
                <InputError :message="form.errors.name" />
              </div>

              <div class="space-y-2">
                <Label for="code">Farm Code *</Label>
                <Input
                  id="code"
                  v-model="form.code"
                  type="text"
                  placeholder="e.g., GVF001"
                  :disabled="form.processing"
                />
                <InputError :message="form.errors.code" />
              </div>
            </div>

            <div class="space-y-2">
              <Label for="owner_id">Farm Owner *</Label>
              <Select v-model="form.owner_id">
                <SelectTrigger id="owner_id" :disabled="form.processing">
                  <SelectValue placeholder="Select an owner" />
                </SelectTrigger>
                <SelectContent>
                  <SelectItem 
                    v-for="user in users" 
                    :key="user.id" 
                    :value="user.id.toString()"
                  >
                    {{ user.name }} ({{ user.email }})
                  </SelectItem>
                </SelectContent>
              </Select>
              <InputError :message="form.errors.owner_id" />
            </div>

            <div class="space-y-2">
              <Label for="status">Status</Label>
              <Select v-model="form.status">
                <SelectTrigger id="status" :disabled="form.processing">
                  <SelectValue placeholder="Select status" />
                </SelectTrigger>
                <SelectContent>
                  <SelectItem value="active">Active</SelectItem>
                  <SelectItem value="inactive">Inactive</SelectItem>
                  <SelectItem value="suspended">Suspended</SelectItem>
                </SelectContent>
              </Select>
              <InputError :message="form.errors.status" />
            </div>
          </CardContent>
            </Card>

            <!-- Location Information -->
        <Card>
          <CardHeader>
            <CardTitle>Location Information</CardTitle>
            <CardDescription>
              Specify the farm's location and geographical coordinates
            </CardDescription>
          </CardHeader>
          <CardContent class="space-y-4">
            <div class="space-y-2">
              <Label for="location">Location/Address *</Label>
              <Input
                id="location"
                v-model="form.location"
                type="text"
                placeholder="e.g., Kisumu County, Kenya"
                :disabled="form.processing"
              />
              <InputError :message="form.errors.location" />
            </div>

            <div class="grid gap-4 md:grid-cols-2">
              <div class="space-y-2">
                <Label for="latitude">Latitude</Label>
                <Input
                  id="latitude"
                  v-model="form.latitude"
                  type="number"
                  step="0.0000001"
                  placeholder="e.g., -0.0917"
                  :disabled="form.processing"
                />
                <InputError :message="form.errors.latitude" />
              </div>

              <div class="space-y-2">
                <Label for="longitude">Longitude</Label>
                <Input
                  id="longitude"
                  v-model="form.longitude"
                  type="number"
                  step="0.0000001"
                  placeholder="e.g., 34.7680"
                  :disabled="form.processing"
                />
                <InputError :message="form.errors.longitude" />
              </div>
            </div>
          </CardContent>
            </Card>
          </div>

          <!-- Right Column -->
          <div class="space-y-6">
            <!-- Area Information -->
        <Card>
          <CardHeader>
            <CardTitle>Area Information</CardTitle>
            <CardDescription>
              Define the farm's total and cultivable area in hectares
            </CardDescription>
          </CardHeader>
          <CardContent class="space-y-4">
            <div class="grid gap-4 md:grid-cols-2">
              <div class="space-y-2">
                <Label for="total_area">Total Area (hectares) *</Label>
                <Input
                  id="total_area"
                  v-model="form.total_area"
                  type="number"
                  step="0.01"
                  min="0"
                  placeholder="e.g., 150.50"
                  :disabled="form.processing"
                />
                <InputError :message="form.errors.total_area" />
              </div>

              <div class="space-y-2">
                <Label for="cultivable_area">Cultivable Area (hectares) *</Label>
                <Input
                  id="cultivable_area"
                  v-model="form.cultivable_area"
                  type="number"
                  step="0.01"
                  min="0"
                  placeholder="e.g., 120.75"
                  :disabled="form.processing"
                />
                <InputError :message="form.errors.cultivable_area" />
                <p v-if="areaWarning" class="text-sm text-destructive">
                  Cultivable area cannot exceed total area
                </p>
              </div>
            </div>

            <div class="space-y-2">
              <Label for="established_date">Established Date</Label>
              <Input
                id="established_date"
                v-model="form.established_date"
                type="date"
                :disabled="form.processing"
              />
              <InputError :message="form.errors.established_date" />
            </div>
          </CardContent>
            </Card>

            <!-- Contact Information -->
        <Card>
          <CardHeader>
            <CardTitle>Contact Information</CardTitle>
            <CardDescription>
              Add contact details for the farm manager or point of contact
            </CardDescription>
          </CardHeader>
          <CardContent class="space-y-4">
            <div class="space-y-2">
              <Label for="contact_person">Contact Person</Label>
              <Input
                id="contact_person"
                v-model="form.contact_person"
                type="text"
                placeholder="e.g., John Doe"
                :disabled="form.processing"
              />
              <InputError :message="form.errors.contact_person" />
            </div>

            <div class="grid gap-4 md:grid-cols-2">
              <div class="space-y-2">
                <Label for="contact_phone">Contact Phone</Label>
                <Input
                  id="contact_phone"
                  v-model="form.contact_phone"
                  type="tel"
                  placeholder="e.g., +254712345678"
                  :disabled="form.processing"
                />
                <InputError :message="form.errors.contact_phone" />
              </div>

              <div class="space-y-2">
                <Label for="contact_email">Contact Email</Label>
                <Input
                  id="contact_email"
                  v-model="form.contact_email"
                  type="email"
                  placeholder="e.g., john@example.com"
                  :disabled="form.processing"
                />
                <InputError :message="form.errors.contact_email" />
              </div>
            </div>
          </CardContent>
            </Card>
          </div>
        </div>

        <!-- Full width section for notes -->
        <Card>
          <CardHeader>
            <CardTitle>Additional Information</CardTitle>
            <CardDescription>
              Any additional notes or information about the farm
            </CardDescription>
          </CardHeader>
          <CardContent>
            <div class="space-y-2">
              <Label for="notes">Notes</Label>
              <textarea
                id="notes"
                v-model="form.notes"
                rows="4"
                class="flex min-h-[80px] w-full rounded-md border border-input bg-background px-3 py-2 text-sm ring-offset-background placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50"
                placeholder="Enter any additional information..."
                :disabled="form.processing"
              />
              <InputError :message="form.errors.notes" />
            </div>
          </CardContent>
        </Card>

        <!-- Form Actions -->
        <div class="flex items-center justify-end gap-4">
          <Link
            :href="route('admin.farms.index')"
            class="inline-flex items-center gap-2 px-4 py-2 border border-input bg-background hover:bg-accent hover:text-accent-foreground rounded-md transition-colors"
            :class="{ 'opacity-50 pointer-events-none': form.processing }"
          >
            Cancel
          </Link>
          <Button type="submit" :disabled="form.processing || !isFormValid">
            <Save class="mr-2 h-4 w-4" v-if="!form.processing" />
            <Loader2 class="mr-2 h-4 w-4 animate-spin" v-else />
            {{ form.processing ? 'Creating...' : 'Create Farm' }}
          </Button>
        </div>
      </form>
    </div>
  </AppLayout>
</template>

<script setup lang="ts">
import { computed, watch } from 'vue'
import { Head, Link, useForm } from '@inertiajs/vue3'
import AppLayout from '@/layouts/AppLayout.vue'
import { Button } from '@/components/ui/button'
import { Input } from '@/components/ui/input'
import { Label } from '@/components/ui/label'
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card'
import {
  Select,
  SelectContent,
  SelectItem,
  SelectTrigger,
  SelectValue,
} from '@/components/ui/select'
import InputError from '@/components/InputError.vue'
import { ArrowLeft, Save, Loader2 } from 'lucide-vue-next'
import type { BreadcrumbItemType } from '@/types'

interface User {
  id: number
  name: string
  email: string
}

interface Props {
  users?: User[]
}

const props = withDefaults(defineProps<Props>(), {
  users: () => []
})

const breadcrumbs: BreadcrumbItemType[] = [
  { title: 'Dashboard', href: route('dashboard') },
  { title: 'Farms', href: route('admin.farms.index') },
  { title: 'Create Farm', href: route('admin.farms.create') },
]

const form = useForm({
  name: '',
  code: '',
  owner_id: '',
  location: '',
  latitude: null as number | null,
  longitude: null as number | null,
  total_area: null as number | null,
  cultivable_area: null as number | null,
  status: 'active',
  established_date: '',
  contact_person: '',
  contact_phone: '',
  contact_email: '',
  notes: '',
})

// Computed property to check if cultivable area exceeds total area
const areaWarning = computed(() => {
  if (form.total_area && form.cultivable_area) {
    return Number(form.cultivable_area) > Number(form.total_area)
  }
  return false
})

// Computed property to check if required fields are filled
const isFormValid = computed(() => {
  return !!(
    form.name &&
    form.code &&
    form.owner_id &&
    form.location &&
    form.total_area &&
    form.cultivable_area &&
    !areaWarning.value
  )
})

// Watch for changes in total_area to validate cultivable_area
watch(() => form.total_area, (newValue) => {
  if (newValue && form.cultivable_area && Number(form.cultivable_area) > Number(newValue)) {
    form.cultivable_area = newValue
  }
})

const submit = () => {
  // Convert string values to numbers where needed
  const data = {
    ...form.data(),
    owner_id: parseInt(form.owner_id),
    latitude: form.latitude ? parseFloat(form.latitude.toString()) : null,
    longitude: form.longitude ? parseFloat(form.longitude.toString()) : null,
    total_area: form.total_area ? parseFloat(form.total_area.toString()) : 0,
    cultivable_area: form.cultivable_area ? parseFloat(form.cultivable_area.toString()) : 0,
  }

  form.transform(() => data).post(route('admin.farms.store'), {
    onSuccess: () => {
      // Success is handled by redirect from controller
    },
    onError: () => {
      // Errors are automatically mapped to form.errors
    },
  })
}
</script>