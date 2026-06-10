<script setup>
const props = defineProps({
    isOpen: {
        type: Boolean,
        default: false,
    },
});
</script>

<template>
    <div
        class="bg-gray-800 w-64 py-2 h-screen transition-all duration-300 flex flex-col items-center fixed left-0 top-0 z-50"
        :class="{
            'translate-x-0': props.isOpen,
            '-translate-x-full': !props.isOpen,
        }"
    >
        <ul class="space-y-2">
            <slot />
        </ul>
    </div>
</template>
