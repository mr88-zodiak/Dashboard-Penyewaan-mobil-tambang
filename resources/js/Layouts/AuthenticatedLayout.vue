<script setup>
import { ref } from "vue";
import ApplicationLogo from "@/Components/ApplicationLogo.vue";
import Dropdown from "@/Components/Dropdown.vue";
import DropdownLink from "@/Components/DropdownLink.vue";
import NavLink from "@/Components/NavLink.vue";
import ResponsiveNavLink from "@/Components/ResponsiveNavLink.vue";
import { Link, usePage } from "@inertiajs/vue3";
import {
    Squares2X2Icon,
    TruckIcon,
    ClipboardDocumentListIcon,
    UserGroupIcon,
    DocumentChartBarIcon,
} from "@heroicons/vue/24/solid";

const showingNavigationDropdown = ref(false);
import { computed } from "vue";

const page = usePage();

const user = computed(() => page.props.auth.user);
const isOpen = ref(false);

const toggleSidebar = () => {
    isOpen.value = !isOpen.value;
};

const isUrl = (routeName) => {
    return route().current(routeName);
};

const dropDownItem = [
    {
        id: 1,
        name: "Profile",
        href: "profile.edit",
    },
    {
        id: 2,
        name: "Log out",
        href: "logout",
    },
];

const navlink = [
    {
        name: "Dashboard",
        title: "Dashboard",
        href: "dashboard",
        icon: Squares2X2Icon,
    },
    {
        name: "Manajemen Kendaraan",
        title: "Manajemen Kendaraan",
        href: "vehicles",
        icon: TruckIcon,
    },
    {
        name: "Pemesanan",
        title: "Pemesanan",
        href: "pemesanan",
        icon: ClipboardDocumentListIcon,
    },
    {
        name: "Approval",
        title: "Approval",
        href: "approval",
        icon: UserGroupIcon,
    },
    {
        name: "Laporan",
        title: "Laporan",
        href: "laporan",
        icon: DocumentChartBarIcon,
    },
    { name: "Sistem", title: "Sistem", href: "sistem", icon: Squares2X2Icon },
];
</script>

<template>
    <div class="flex h-screen bg-gray-200 overflow-hidden">
        <aside
            :class="[isOpen ? 'w-64' : 'w-20']"
            class="transition-all duration-300 bg-gray-800 h-full flex-shrink-0 z-50 overflow-y-auto"
        >
            <div class="flex flex-col h-full justify-between py-6">
                <div>
                    <div class="flex justify-center mb-10">
                        <ApplicationLogo
                            class="block h-9 w-auto fill-current text-white"
                        />
                    </div>
                    <nav class="space-y-2 px-3">
                        <Link
                            v-for="(item, index) in navlink"
                            :key="index"
                            :href="route(item.href)"
                            class="flex items-center gap-3 rounded-md px-4 py-3 text-sm font-medium transition-colors"
                            :title="item.title"
                            :class="[
                                isUrl(item.href)
                                    ? 'bg-gray-900 text-white shadow-lg'
                                    : 'text-gray-300 hover:bg-gray-700 hover:text-white',
                            ]"
                        >
                            <component
                                :is="item.icon"
                                class="h-5 w-5 shrink-0"
                            />
                            <span v-if="isOpen">
                                {{ item.name }}
                            </span>
                        </Link>
                    </nav>
                </div>
            </div>
        </aside>

        <div class="flex-1 flex flex-col h-full min-w-0">
            <nav class="flex-shrink-0 border-b border-gray-300 bg-white z-40">
                <div class="mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="flex h-16 justify-between items-center">
                        <div class="font-bold text-gray-800 text-lg">
                            Sistem Monitoring Tambang
                        </div>
                        <div class="ms-3 relative">
                            <Dropdown align="right" width="48">
                                <template #trigger>
                                    <span class="inline-flex rounded-md">
                                        <button
                                            type="button"
                                            class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-gray-500 bg-white hover:text-gray-700 focus:outline-none transition ease-in-out duration-150"
                                        >
                                            {{ user.name }}

                                            <svg
                                                class="ms-2 -me-0.5 h-4 w-4"
                                                xmlns="http://www.w3.org/2000/svg"
                                                viewBox="0 0 20 20"
                                                fill="currentColor"
                                            >
                                                <path
                                                    fill-rule="evenodd"
                                                    d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                                    clip-rule="evenodd"
                                                />
                                            </svg>
                                        </button>
                                    </span>
                                </template>

                                <template #content>
                                    <template
                                        v-for="item in dropDownItem"
                                        :key="item.id"
                                    >
                                        <DropdownLink
                                            v-if="item.href === 'logout'"
                                            :href="item.href"
                                            method="post"
                                            as="button"
                                        >
                                            {{ item.name }}
                                        </DropdownLink>

                                        <DropdownLink v-else :href="item.href">
                                            {{ item.name }}
                                        </DropdownLink>
                                    </template>
                                </template>
                            </Dropdown>
                        </div>
                    </div>
                </div>
            </nav>

            <header
                class="flex-shrink-0 bg-white shadow-sm"
                v-if="$slots.header"
            >
                <div class="mx-auto max-w-7xl px-4 py-4 sm:px-6 lg:px-8">
                    <slot name="header" />
                </div>
            </header>

            <main class="flex-1 overflow-y-auto p-6 scrollbar-thin">
                <slot />
            </main>
        </div>
    </div>
</template>
