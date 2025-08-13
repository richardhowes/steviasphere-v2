<template>
  <SelectSeparator
    v-bind="$attrs"
    :class="cn('-mx-1 my-1 h-px bg-muted', $attrs.class ?? '')"
  />
</template>

<script setup lang="ts">
import { SelectSeparator } from 'radix-vue'
import { cn } from '@/lib/utils'
</script>