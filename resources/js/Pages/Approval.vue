<script setup>
import { Head } from "@inertiajs/vue3";
import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout.vue";
import { DocumentArrowDownIcon } from "@heroicons/vue/24/solid";
const approvals = [
    {
        id: 101,
        requested_by: "Bima Sena",
        vehicle: "Toyota Hiace (L 1234 AB)",
        destination: "Tambang Site A",
        level: "Level 1", // Sedang menunggu persetujuan Manager
        status: "Waiting for Manager",
    },
    {
        id: 102,
        requested_by: "Putra Wihartono",
        vehicle: "Mitsubishi Triton (L 5567 UY)",
        destination: "Office Pusat",
        level: "Level 2", // Manager sudah setuju, sekarang di meja Admin Pusat
        status: "Waiting for Admin Pusat",
    },
];
</script>

<template>
    <Head title="Approval" />
    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Approval
            </h2>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div
                        class="px-6 py-4 border-b border-gray-100 flex justify-between items-center bg-gray-50"
                    >
                        <div>
                            <h3 class="text-lg font-bold text-gray-800">
                                Daftar Approval Pemesanan
                            </h3>
                            <p class="text-sm text-gray-500">
                                Lihat status approval pemesanan kendaraan
                            </p>
                        </div>
                        <div class="flex gap-2">
                            <button
                                class="flex items-center gap-2 bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition"
                            >
                                <DocumentArrowDownIcon class="w-5 h-5" />
                                Export Excel
                            </button>
                        </div>
                    </div>
                    <div class="p-6 bg-white border-b border-gray-200">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th
                                        scope="col"
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider"
                                    >
                                        Requested By
                                    </th>
                                    <th
                                        scope="col"
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider"
                                    >
                                        Vehicle
                                    </th>
                                    <th
                                        scope="col"
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider"
                                    >
                                        Destination
                                    </th>
                                    <th
                                        scope="col"
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider"
                                    >
                                        Level
                                    </th>
                                    <th
                                        scope="col"
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider"
                                    >
                                        Status
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                <tr
                                    v-for="approval in approvals"
                                    :key="approval.id"
                                >
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        {{ approval.requested_by }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        {{ approval.vehicle }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        {{ approval.destination }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        {{ approval.level }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        {{ approval.status }}
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
