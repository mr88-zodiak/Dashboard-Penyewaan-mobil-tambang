<script setup>
import { Head } from "@inertiajs/vue3";
import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout.vue";
import { DocumentArrowDownIcon } from "@heroicons/vue/24/solid";
const bookings = [
    {
        id: 1,
        driver: "Budi Santoso",
        vehicle: "Toyota Hiace (L 9921 UY)",
        date_range: "12 Mei - 14 Mei 2026",
        approver: "Manager Ops (Level 1)",
        status: "Pending",
    },
    {
        id: 2,
        driver: "Siti Aminah",
        vehicle: "Mitsubishi Triton (L 8820 OP)",
        date_range: "10 Mei - 11 Mei 2026",
        approver: "Admin Pusat (Level 2)",
        status: "Approved",
    },
];

const getStatusClass = (status) => {
    switch (status) {
        case "Approved":
            return "bg-green-100 text-green-700";
        case "Pending":
            return "bg-yellow-100 text-yellow-700";
        case "Rejected":
            return "bg-red-100 text-red-700";
        default:
            return "bg-gray-100 text-gray-700";
    }
};
</script>

<template>
    <Head title="Pemesanan" />
    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Pemesanan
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
                                Daftar Pemesanan Kendaraan
                            </h3>
                            <p class="text-sm text-gray-500">
                                Lihat dan kelola pemesanan kendaraan Anda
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
                                        Driver
                                    </th>
                                    <th
                                        scope="col"
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider"
                                    >
                                        Kendaraan
                                    </th>
                                    <th
                                        scope="col"
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider"
                                    >
                                        Tanggal
                                    </th>
                                    <th
                                        scope="col"
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider"
                                    >
                                        Approver
                                    </th>
                                    <th
                                        scope="col"
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider"
                                    >
                                        Status
                                    </th>
                                </tr>
                            </thead>
                            <tbody
                                class="bg-white divide-y divide-gray-200 overflow-x-auto"
                            >
                                <tr
                                    v-for="booking in bookings"
                                    :key="booking.id"
                                >
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        {{ booking.driver }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        {{ booking.vehicle }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        {{ booking.date_range }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        {{ booking.approver }}
                                    </td>
                                    <td
                                        class="px-6 py-4 whitespace-nowrap"
                                        :class="getStatusClass(booking.status)"
                                    >
                                        {{ booking.status }}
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
