<script setup>
import { Head } from "@inertiajs/vue3";
import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout.vue";
</script>

<template>
    <Head title="Sistem" />
    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Sistem
            </h2>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="bg-white p-6 rounded-xl border border-gray-200">
                        <h3 class="text-lg font-bold text-gray-700 mb-6">
                            Riwayat Aktivitas
                        </h3>

                        <div class="relative">
                            <div
                                class="absolute left-4 top-0 h-full w-0.5 bg-gray-200"
                            ></div>

                            <div class="space-y-8">
                                <div class="relative flex items-center gap-6">
                                    <div
                                        class="absolute left-2.5 w-3 h-3 bg-green-500 rounded-full border-2 border-white shadow"
                                    ></div>
                                    <div class="ml-10">
                                        <p
                                            class="text-sm font-semibold text-gray-900"
                                        >
                                            Disetujui oleh Admin Pusat (Level 2)
                                        </p>
                                        <p class="text-xs text-gray-500">
                                            Oleh:
                                            <span
                                                class="font-medium text-gray-700"
                                                >Putra W.</span
                                            >
                                            • 10 Mei 2026, 14:20
                                        </p>
                                    </div>
                                </div>

                                <div class="relative flex items-center gap-6">
                                    <div
                                        class="absolute left-2.5 w-3 h-3 bg-blue-500 rounded-full border-2 border-white shadow"
                                    ></div>
                                    <div class="ml-10">
                                        <p
                                            class="text-sm font-semibold text-gray-900"
                                        >
                                            Disetujui oleh Manager (Level 1)
                                        </p>
                                        <p class="text-xs text-gray-500">
                                            Oleh:
                                            <span
                                                class="font-medium text-gray-700"
                                                >Sena Pratama</span
                                            >
                                            • 10 Mei 2026, 11:05
                                        </p>
                                    </div>
                                </div>

                                <div class="relative flex items-center gap-6">
                                    <div
                                        class="absolute left-2.5 w-3 h-3 bg-gray-400 rounded-full border-2 border-white shadow"
                                    ></div>
                                    <div class="ml-10">
                                        <p
                                            class="text-sm font-semibold text-gray-900"
                                        >
                                            Pesanan Dibuat
                                        </p>
                                        <p class="text-xs text-gray-500">
                                            Oleh:
                                            <span
                                                class="font-medium text-gray-700"
                                                >Budi (Driver)</span
                                            >
                                            • 10 Mei 2026, 09:00
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
