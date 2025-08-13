<template>
  <AppLayout :breadcrumbs="breadcrumbs">
    <Head title="Farms" />

    <div class="space-y-6 p-6">
      <!-- Header -->
      <div class="flex items-center justify-between">
        <div>
          <h1 class="text-3xl font-bold tracking-tight">Farms</h1>
          <p class="text-muted-foreground mt-1">
            Manage your stevia farms and production facilities
          </p>
        </div>
        <Link
          :href="route('admin.farms.create')"
          class="inline-flex items-center gap-2 px-4 py-2 bg-primary text-primary-foreground hover:bg-primary/90 rounded-md transition-colors"
        >
          <Plus class="h-4 w-4" />
          Add Farm
        </Link>
      </div>

      <!-- Stats Cards -->
      <div class="grid gap-4 md:grid-cols-4">
        <Card>
          <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
            <CardTitle class="text-sm font-medium">Total Farms</CardTitle>
            <Building2 class="h-4 w-4 text-muted-foreground" />
          </CardHeader>
          <CardContent>
            <div class="text-2xl font-bold">{{ stats.total_farms }}</div>
            <p class="text-xs text-muted-foreground">
              {{ stats.active_farms }} active
            </p>
          </CardContent>
        </Card>

        <Card>
          <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
            <CardTitle class="text-sm font-medium">Total Area</CardTitle>
            <Trees class="h-4 w-4 text-muted-foreground" />
          </CardHeader>
          <CardContent>
            <div class="text-2xl font-bold">{{ formatNumber(stats.total_area) }} ha</div>
            <p class="text-xs text-muted-foreground">
              {{ formatNumber(stats.cultivable_area) }} ha cultivable
            </p>
          </CardContent>
        </Card>

        <Card>
          <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
            <CardTitle class="text-sm font-medium">Total Fields</CardTitle>
            <MapPin class="h-4 w-4 text-muted-foreground" />
          </CardHeader>
          <CardContent>
            <div class="text-2xl font-bold">{{ stats.total_fields }}</div>
            <p class="text-xs text-muted-foreground">
              Across all farms
            </p>
          </CardContent>
        </Card>

        <Card>
          <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
            <CardTitle class="text-sm font-medium">Recent Harvests</CardTitle>
            <Package class="h-4 w-4 text-muted-foreground" />
          </CardHeader>
          <CardContent>
            <div class="text-2xl font-bold">{{ stats.recent_harvests }}</div>
            <p class="text-xs text-muted-foreground">
              Last 30 days
            </p>
          </CardContent>
        </Card>
      </div>

      <!-- Search and Filters -->
      <Card>
        <CardHeader>
          <div class="flex items-center gap-4">
            <div class="relative flex-1">
              <Search class="absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-muted-foreground" />
              <Input
                v-model="filters.search"
                placeholder="Search farms..."
                class="pl-10"
                @input="debouncedSearch"
              />
            </div>
            <Select v-model="filters.status" @update:modelValue="handleStatusChange">
              <SelectTrigger class="w-[180px]">
                <SelectValue placeholder="All Status" />
              </SelectTrigger>
              <SelectContent>
                <SelectItem value="all">All Status</SelectItem>
                <SelectItem value="active">Active</SelectItem>
                <SelectItem value="inactive">Inactive</SelectItem>
                <SelectItem value="suspended">Suspended</SelectItem>
              </SelectContent>
            </Select>
          </div>
        </CardHeader>
      </Card>

      <!-- Farms Table -->
      <Card>
        <CardContent class="p-0">
          <div class="overflow-x-auto">
            <table class="w-full">
              <thead class="border-b bg-muted/50">
                <tr>
                  <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider">
                    Farm
                  </th>
                  <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider">
                    Location
                  </th>
                  <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider">
                    Owner
                  </th>
                  <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider">
                    Area (ha)
                  </th>
                  <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider">
                    Fields
                  </th>
                  <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider">
                    Status
                  </th>
                  <th class="px-6 py-3 text-right text-xs font-medium uppercase tracking-wider">
                    Actions
                  </th>
                </tr>
              </thead>
              <tbody class="divide-y">
                <tr v-for="farm in farms.data" :key="farm.id" class="hover:bg-muted/50">
                  <td class="px-6 py-4">
                    <div>
                      <div class="font-medium">{{ farm.name }}</div>
                      <div class="text-sm text-muted-foreground">{{ farm.code }}</div>
                    </div>
                  </td>
                  <td class="px-6 py-4 text-sm">
                    {{ farm.location }}
                  </td>
                  <td class="px-6 py-4 text-sm">
                    {{ farm.owner?.name || 'N/A' }}
                  </td>
                  <td class="px-6 py-4 text-sm">
                    <div>
                      <div>{{ formatNumber(farm.total_area) }}</div>
                      <div class="text-xs text-muted-foreground">
                        {{ formatNumber(farm.cultivable_area) }} cultivable
                      </div>
                    </div>
                  </td>
                  <td class="px-6 py-4 text-sm">
                    {{ farm.fields_count || 0 }}
                  </td>
                  <td class="px-6 py-4">
                    <Badge :variant="getStatusVariant(farm.status)">
                      {{ farm.status }}
                    </Badge>
                  </td>
                  <td class="px-6 py-4 text-right text-sm">
                    <div class="flex items-center justify-end gap-2">
                      <Link
                        :href="route('admin.farms.show', farm.id)"
                        class="inline-flex items-center justify-center h-9 w-9 rounded-md text-sm font-medium ring-offset-background transition-colors hover:bg-accent hover:text-accent-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2"
                      >
                        <Eye class="h-4 w-4" />
                      </Link>
                      <Link
                        :href="route('admin.farms.edit', farm.id)"
                        class="inline-flex items-center justify-center h-9 w-9 rounded-md text-sm font-medium ring-offset-background transition-colors hover:bg-accent hover:text-accent-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2"
                      >
                        <Edit class="h-4 w-4" />
                      </Link>
                    </div>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>

          <!-- Empty State -->
          <div v-if="!farms.data || farms.data.length === 0" class="py-12 text-center">
            <Trees class="mx-auto h-12 w-12 text-muted-foreground" />
            <h3 class="mt-2 text-sm font-medium">No farms found</h3>
            <p class="mt-1 text-sm text-muted-foreground">
              Get started by creating a new farm.
            </p>
            <div class="mt-6">
              <Link
                :href="route('admin.farms.create')"
                class="inline-flex items-center gap-2 px-4 py-2 bg-primary text-primary-foreground hover:bg-primary/90 rounded-md transition-colors"
              >
                <Plus class="h-4 w-4" />
                Add Farm
              </Link>
            </div>
          </div>

          <!-- Pagination -->
          <div v-if="farms.meta && farms.meta.last_page > 1" class="border-t px-6 py-4">
            <div class="flex items-center justify-between">
              <div class="text-sm text-muted-foreground">
                Showing {{ farms.meta.from }} to {{ farms.meta.to }} of {{ farms.meta.total }} results
              </div>
              <div class="flex gap-2">
                <Link
                  v-if="farms.links.prev"
                  :href="farms.links.prev"
                  preserveState
                >
                  <Button variant="outline" size="sm">Previous</Button>
                </Link>
                <Link
                  v-if="farms.links.next"
                  :href="farms.links.next"
                  preserveState
                >
                  <Button variant="outline" size="sm">Next</Button>
                </Link>
              </div>
            </div>
          </div>
        </CardContent>
      </Card>
    </div>
  </AppLayout>
</template>

<script setup lang="ts">
import { ref, computed } from 'vue'
import { Head, Link, router } from '@inertiajs/vue3'
import { debounce } from 'lodash'
import AppLayout from '@/layouts/AppLayout.vue'
import { Button } from '@/components/ui/button'
import { Input } from '@/components/ui/input'
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card'
import { Badge } from '@/components/ui/badge'
import {
  Select,
  SelectContent,
  SelectItem,
  SelectTrigger,
  SelectValue,
} from '@/components/ui/select'
import {
  Building2,
  Trees,
  MapPin,
  Package,
  Plus,
  Search,
  Eye,
  Edit,
} from 'lucide-vue-next'
import type { BreadcrumbItemType } from '@/types'

interface Farm {
  id: number
  name: string
  code: string
  location: string
  total_area: number
  cultivable_area: number
  status: string
  owner?: {
    id: number
    name: string
  }
  fields_count?: number
  harvests_count?: number
}

interface Props {
  farms: {
    data: Farm[]
    meta?: {
      current_page: number
      last_page: number
      per_page: number
      total: number
      from: number
      to: number
    }
    links?: {
      first: string
      last: string
      prev: string | null
      next: string | null
    }
  }
  filters: {
    search?: string
    status?: string
  }
  stats?: {
    total_farms: number
    active_farms: number
    total_area: number
    cultivable_area: number
    total_fields: number
    recent_harvests: number
  }
}

const props = withDefaults(defineProps<Props>(), {
  stats: () => ({
    total_farms: 0,
    active_farms: 0,
    total_area: 0,
    cultivable_area: 0,
    total_fields: 0,
    recent_harvests: 0,
  }),
})

const filters = ref({
  search: props.filters.search || '',
  status: props.filters.status || '',
})

const breadcrumbs: BreadcrumbItemType[] = [
  { title: 'Dashboard', href: route('dashboard') },
  { title: 'Farms', href: route('admin.farms.index') },
]

const formatNumber = (value: number) => {
  return new Intl.NumberFormat('en-US', {
    minimumFractionDigits: 2,
    maximumFractionDigits: 2,
  }).format(value)
}

const getStatusVariant = (status: string) => {
  switch (status) {
    case 'active':
      return 'default'
    case 'inactive':
      return 'secondary'
    case 'suspended':
      return 'destructive'
    default:
      return 'outline'
  }
}

const debouncedSearch = debounce(() => {
  router.get(route('admin.farms.index'), filters.value, {
    preserveState: true,
    preserveScroll: true,
  })
}, 300)

const handleStatusChange = () => {
  router.get(route('admin.farms.index'), filters.value, {
    preserveState: true,
    preserveScroll: true,
  })
}
</script>