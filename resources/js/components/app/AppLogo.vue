<script setup lang="ts">
withDefaults(
    defineProps<{
        /** `full` is the mark and the "OtalkPost" wordmark, `mark` the round mark alone. */
        variant?: 'full' | 'mark';
    }>(),
    { variant: 'full' },
);
</script>

<template>
    <span
        class="inline-flex shrink-0 items-center gap-[0.32em] font-logo leading-none font-bold tracking-[-0.01em] text-foreground"
        role="img"
        aria-label="OtalkPost"
        data-testid="app-logo"
    >
        <svg
            viewBox="0 0 410 410"
            class="size-[1.15em] shrink-0"
            aria-hidden="true"
        >
            <circle cx="205" cy="205" r="205" fill="#3660E0" />
            <circle
                cx="205"
                cy="205"
                r="104"
                fill="none"
                stroke="white"
                stroke-width="58"
            />
        </svg>
        <span v-if="variant === 'full'" aria-hidden="true">OtalkPost</span>
    </span>
</template>
