<script setup>
import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout.vue";
import { DocumentArrowDownIcon } from "@heroicons/vue/24/solid";
import { Head } from "@inertiajs/vue3";
</script>

<template>
    <Head title="Manajemen Kendaraan" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-black py-4">
                Manajemen Kendaraan
            </h2>
        </template>

        <div
            class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden"
        >
            <div
                class="px-6 py-4 border-b border-gray-100 flex justify-between items-center bg-gray-50"
            >
                <div>
                    <h3 class="text-lg font-bold text-gray-800">
                        Daftar Armada Kendaraan
                    </h3>
                    <p class="text-sm text-gray-500">
                        Monitoring konsumsi BBM dan jadwal servis rutin
                    </p>
                </div>
                <button
                    class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm font-semibold transition"
                >
                    + Tambah Kendaraan
                </button>
                <div class="flex gap-2">
                    <button
                        class="flex items-center gap-2 bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition"
                    >
                        <DocumentArrowDownIcon class="w-5 h-5" />
                        Export Excel
                    </button>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead
                        class="bg-gray-50 text-gray-600 uppercase text-xs font-semibold"
                    >
                        <tr>
                            <th class="px-6 py-4">Kendaraan & Plat</th>
                            <th class="px-6 py-4">Jenis</th>
                            <th class="px-6 py-4">Kepemilikan</th>
                            <th class="px-6 py-4 text-center">Konsumsi BBM</th>
                            <th class="px-6 py-4">Jadwal Servis</th>
                            <th class="px-6 py-4">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="px-6 py-4">
                                <div class="font-bold text-gray-900">
                                    Toyota Hiace
                                </div>
                                <div class="text-xs text-gray-500 font-mono">
                                    L 1234 AB
                                </div>
                            </td>
                            <td class="px-6 py-4 text-gray-600">
                                Angkutan Orang
                            </td>
                            <td class="px-6 py-4">
                                <span
                                    class="px-2 py-1 rounded text-xs font-medium bg-blue-50 text-blue-700 border border-blue-100"
                                >
                                    Milik Sendiri
                                </span>
                            </td>
                            <td
                                class="px-6 py-4 text-center text-gray-700 font-medium"
                            >
                                15 L / Hari
                            </td>
                            <td class="px-6 py-4 text-gray-600">12 Mei 2026</td>
                            <td class="px-6 py-4">
                                <span
                                    class="flex items-center text-green-600 font-semibold"
                                >
                                    <span
                                        class="h-2 w-2 rounded-full bg-green-600 mr-2"
                                    ></span>
                                    Tersedia
                                </span>
                            </td>
                        </tr>

                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="px-6 py-4">
                                <div class="font-bold text-gray-900">
                                    Hino Ranger
                                </div>
                                <div class="text-xs text-gray-500 font-mono">
                                    B 9876 XYZ
                                </div>
                            </td>
                            <td class="px-6 py-4 text-gray-600">
                                Angkutan Barang
                            </td>
                            <td class="px-6 py-4">
                                <span
                                    class="px-2 py-1 rounded text-xs font-medium bg-purple-50 text-purple-700 border border-purple-100"
                                >
                                    Sewa (Vendor A)
                                </span>
                            </td>
                            <td
                                class="px-6 py-4 text-center text-gray-700 font-medium"
                            >
                                45 L / Hari
                            </td>
                            <td class="px-6 py-4 text-red-500 font-semibold">
                                01 Mei 2026 (Terlewat)
                            </td>
                            <td class="px-6 py-4">
                                <span
                                    class="flex items-center text-yellow-600 font-semibold"
                                >
                                    <span
                                        class="h-2 w-2 rounded-full bg-yellow-600 mr-2"
                                    ></span>
                                    Sedang Digunakan
                                </span>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
