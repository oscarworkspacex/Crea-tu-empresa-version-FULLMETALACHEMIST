<template>
    <div class="min-h-screen bg-[#F8FAFC] font-sans">
        <DashboardSidebar
            :open="sidebarOpen"
            @close="sidebarOpen = false"
            @navigate="sidebarOpen = false"
        />

        <div class="lg:pl-64 flex flex-col min-h-screen">
            <DashboardTopbar @toggle-sidebar="sidebarOpen = !sidebarOpen" />

            <main class="flex-1 p-4 sm:p-6 lg:p-8">
                <router-view />
            </main>
        </div>

        <WhatsAppWidget />
    </div>
</template>

<script setup>
import { ref } from 'vue';
import DashboardSidebar from './DashboardSidebar.vue';
import DashboardTopbar from './DashboardTopbar.vue';
import WhatsAppWidget from './WhatsAppWidget.vue';

const sidebarOpen = ref(false);
</script>
