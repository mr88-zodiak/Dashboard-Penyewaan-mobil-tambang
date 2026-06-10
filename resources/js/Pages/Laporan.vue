<script setup>
import { Head } from "@inertiajs/vue3";
import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout.vue";
import { DocumentArrowDownIcon } from "@heroicons/vue/24/solid";
const chartData = {
    series: [
        {
            name: "Konsumsi BBM (Liter)",
            data: [440, 505, 414, 671, 227, 413, 201],
        },
    ],
    options: {
        chart: { type: "bar", height: 350 },
        xaxis: {
            categories: ["Jan", "Feb", "Mar", "Apr", "Mei", "Jun", "Jul"],
        },
        colors: ["#3b82f6"],
    },
};
</script>

<template>
    <Head title="Laporan" />
    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Laporan
            </h2>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="space-y-6">
                        <div class="flex justify-between items-center">
                            <h2 class="text-2xl font-bold text-gray-800">
                                Laporan Operasional
                            </h2>
                            <div class="flex gap-2">
                                <button
                                    class="flex items-center gap-2 bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition"
                                >
                                    <DocumentArrowDownIcon class="w-5 h-5" />
                                    Export Excel
                                </button>
                            </div>
                        </div>

                        <div
                            class="bg-white p-4 rounded-xl border border-gray-200 flex gap-4 items-end"
                        >
                            <div class="flex-1">
                                <label
                                    class="block text-xs font-medium text-gray-500 mb-1"
                                    >Rentang Tanggal</label
                                >
                                <input
                                    type="date"
                                    class="w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
                                />
                            </div>
                            <div class="flex-1">
                                <label
                                    class="block text-xs font-medium text-gray-500 mb-1"
                                    >Kendaraan</label
                                >
                                <select
                                    class="w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
                                >
                                    <option>Semua Kendaraan</option>
                                    <option>Toyota Hiace</option>
                                    <option>Mitsubishi Triton</option>
                                </select>
                            </div>
                            <button
                                class="bg-gray-100 px-6 py-2 rounded-md text-sm font-semibold hover:bg-gray-200"
                            >
                                Filter
                            </button>
                        </div>

                        <div
                            class="bg-white p-6 rounded-xl border border-gray-200 shadow-sm"
                        >
                            <h3 class="text-gray-700 font-bold mb-4">
                                Tren Konsumsi BBM (Per Bulan)
                            </h3>
                            <div class="h-64 flex items-end gap-2">
                                <div
                                    v-for="h in [40, 70, 45, 90, 65, 80]"
                                    :key="h"
                                    :style="{ height: h + '%' }"
                                    class="flex-1 bg-blue-500 rounded-t-sm hover:bg-blue-600 transition-all cursor-pointer"
                                ></div>
                            </div>
                        </div>

                        <div
                            class="bg-white rounded-xl border border-gray-200 overflow-hidden"
                        >
                            <table class="w-full text-left text-sm">
                                <thead
                                    class="bg-gray-50 border-b border-gray-200"
                                >
                                    <tr>
                                        <th
                                            class="px-6 py-3 font-semibold text-gray-600"
                                        >
                                            ID Laporan
                                        </th>
                                        <th
                                            class="px-6 py-3 font-semibold text-gray-600"
                                        >
                                            Kendaraan
                                        </th>
                                        <th
                                            class="px-6 py-3 font-semibold text-gray-600"
                                        >
                                            Total Jarak
                                        </th>
                                        <th
                                            class="px-6 py-3 font-semibold text-gray-600"
                                        >
                                            Konsumsi BBM
                                        </th>
                                        <th
                                            class="px-6 py-3 font-semibold text-gray-600"
                                        >
                                            Biaya
                                        </th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100">
                                    <tr
                                        v-for="i in 3"
                                        :key="i"
                                        class="hover:bg-gray-50"
                                    >
                                        <td class="px-6 py-4">
                                            #REP-00{{ i }}
                                        </td>
                                        <td class="px-6 py-4 font-medium">
                                            Mitsubishi Triton (L 5567 UY)
                                        </td>
                                        <td class="px-6 py-4">1,240 Km</td>
                                        <td class="px-6 py-4">120 Liter</td>
                                        <td
                                            class="px-6 py-4 text-green-600 font-bold"
                                        >
                                            Rp 1.850.000
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
