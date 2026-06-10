<script setup>
const props = defineProps({
    jumlah: {
        type: Number,
        required: true,
    },
    judul: {
        type: String,
    },
    color: {
        type: String,
        default: "bg-blue-500",
    },
});
</script>

<template>
    <div :class="props.color" class="bg-white shadow-md rounded-lg p-6">
        <h3 class="text-lg font-semibold text-gray-700 mb-4">
            {{ props.judul }}
        </h3>
        <p class="text-3xl font-bold text-gray-900">
            {{ props.jumlah }}
        </p>
    </div>
</template>
