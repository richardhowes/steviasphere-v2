<template>
  <SelectLabel
    v-bind="$attrs"
    :class="cn('py-1.5 pl-8 pr-2 text-sm font-semibold', $attrs.class ?? '')"
  >
    <slot />
  </SelectLabel>
</template>

<script setup lang="ts">
import { SelectLabel } from 'radix-vue'
import { cn } from '@/lib/utils'
</script>