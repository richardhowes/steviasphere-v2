<template>
  <div :class="cn(variants({ variant }), $attrs.class ?? '')">
    <slot />
  </div>
</template>

<script setup lang="ts">
import { cva } from 'class-variance-authority'
import { cn } from '@/lib/utils'

const variants = cva(
  'inline-flex items-center rounded-full border px-3 py-1 text-xs font-semibold transition-all focus:outline-none focus:ring-2 focus:ring-ring focus:ring-offset-2 shadow-sm hover:shadow-md',
  {
    variants: {
      variant: {
        default:
          'border-transparent bg-gradient-to-r from-primary to-primary/85 text-primary-foreground hover:from-primary/95 hover:to-primary/80',
        secondary:
          'border-transparent bg-gradient-to-r from-secondary to-secondary/90 text-secondary-foreground hover:from-secondary/95 hover:to-secondary/85',
        destructive:
          'border-transparent bg-gradient-to-r from-destructive to-destructive/85 text-destructive-foreground hover:from-destructive/95 hover:to-destructive/80',
        outline: 'text-foreground border-2',
      },
    },
    defaultVariants: {
      variant: 'default',
    },
  }
)

interface BadgeProps {
  variant?: 'default' | 'secondary' | 'destructive' | 'outline'
}

withDefaults(defineProps<BadgeProps>(), {
  variant: 'default',
})
</script>