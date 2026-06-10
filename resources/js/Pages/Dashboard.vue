<script setup>
import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout.vue";
import { Head, usePage, Link } from "@inertiajs/vue3"; // Pastikan Link diimport
import { ref } from "vue";
import CardInfo from "@/Components/CardInfo.vue";
import Sidebar from "@/Layouts/SideBar.vue";
import VueApexCharts from "vue3-apexcharts";

const logs = [
    {
        id: 1,
        created_at: "2026-05-09 09:00:00",
        user_name: "Admin Bima",
        action: "Tambah Pesanan",
        description: "Input pemesanan unit Toyota Hiace untuk Tambang A.",
    },
    {
        id: 2,
        created_at: "2026-05-09 10:00:00",
        user_name: "Manager Ops",
        action: "Persetujuan",
        description: "Menyetujui pemesanan #101 (Level 1).",
    },
];

const chartOptions = {
    chart: { id: "grafik-pemakaian", toolbar: { show: false } },
    colors: ["#3B82F6"],
    xaxis: {
        categories: [
            "Pusat",
            "Cabang",
            "test A",
            "test B",
            "test C",
            "test D",
            "test E",
            "test F",
        ],
    },
    title: { text: "Riwayat Pemakaian per Region", align: "left" },
};

const chartSeries = [
    { name: "Total Pemakaian", data: [12, 18, 45, 32, 60, 25, 40, 10] },
];

const donutOptions = {
    labels: ["Angkutan Orang", "Angkutan Barang"],
    colors: ["#10B981", "#F59E0B"],
    legend: { position: "bottom" },
};
const getActionClass = (action) => {
    switch (action.toLowerCase()) {
        case "tambah pesanan":
            return "bg-blue-100 text-blue-700";
        case "persetujuan":
            return "bg-green-100 text-green-700";
        case "penolakan":
            return "bg-red-100 text-red-700";
        case "update service":
            return "bg-yellow-100 text-yellow-700";
        default:
            return "bg-gray-100 text-gray-700";
    }
};
</script>

<template>
    <Head title="Dashboard" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex justify-between items-center">
                <h2 class="text-xl font-bold leading-tight text-gray-800">
                    Monitoring Operasional
                </h2>
                <span
                    class="text-sm bg-blue-100 text-blue-700 px-3 py-1 rounded-full font-medium"
                >
                    Kantor Pusat
                </span>
            </div>
        </template>

        <div class="py-12 px-4 sm:px-6 lg:px-8">
            <div class="max-w-7xl mx-auto">
                <div
                    class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3 mb-8"
                >
                    <CardInfo
                        color="bg-blue-600"
                        jumlah="10"
                        judul="Total Pemesanan"
                    />
                    <CardInfo
                        color="bg-yellow-500"
                        jumlah="2"
                        judul="Menunggu Persetujuan"
                    />
                    <CardInfo
                        color="bg-green-600"
                        jumlah="5"
                        judul="Armada Aktif"
                    />
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                    <div
                        class="bg-white p-6 rounded-xl shadow-sm border border-gray-200"
                    >
                        <VueApexCharts
                            width="100%"
                            height="350"
                            type="bar"
                            :options="chartOptions"
                            :series="chartSeries"
                        />
                    </div>

                    <div
                        class="bg-white p-6 rounded-xl shadow-sm border border-gray-200"
                    >
                        <h3 class="font-bold text-gray-700 mb-6 border-b pb-2">
                            Distribusi Jenis Kendaraan
                        </h3>
                        <VueApexCharts
                            width="100%"
                            height="350"
                            type="donut"
                            :options="donutOptions"
                            :series="[45, 55]"
                        />
                    </div>
                </div>
            </div>
            <div
                class="mt-8 bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden"
            >
                <div
                    class="px-6 py-4 border-b border-gray-100 flex justify-between items-center"
                >
                    <h3 class="text-lg font-bold text-gray-700">
                        Aktivitas Terbaru (System Logs)
                    </h3>
                    <span
                        class="px-3 py-1 bg-blue-100 text-blue-600 text-xs font-semibold rounded-full"
                        >Live Update</span
                    >
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead
                            class="bg-gray-50 text-gray-600 uppercase text-xs font-semibold"
                        >
                            <tr>
                                <th class="px-6 py-3">Waktu</th>
                                <th class="px-6 py-3">User</th>
                                <th class="px-6 py-3">Aksi</th>
                                <th class="px-6 py-3">Detail Aktivitas</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            <tr
                                v-for="log in logs"
                                :key="log.id"
                                class="hover:bg-gray-50 transition-colors"
                            >
                                <td
                                    class="px-6 py-4 text-gray-500 whitespace-nowrap"
                                >
                                    {{ log.created_at }}
                                </td>
                                <td class="px-6 py-4 font-medium text-gray-900">
                                    {{ log.user_name }}
                                </td>
                                <td class="px-6 py-4">
                                    <span
                                        :class="getActionClass(log.action)"
                                        class="px-2 py-1 rounded text-xs font-bold"
                                    >
                                        {{ log.action }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-gray-600">
                                    {{ log.description }}
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
