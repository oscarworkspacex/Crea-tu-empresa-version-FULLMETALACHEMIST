<template>
    <div class="min-h-screen bg-canvas-100 font-sans antialiased">
        <DashboardSidebar
            :open="sidebarOpen"
            @close="sidebarOpen = false"
            @navigate="sidebarOpen = false"
        />

        <div class="lg:pl-72 flex flex-col min-h-screen">
            <DashboardTopbar @toggle-sidebar="sidebarOpen = !sidebarOpen" />

            <main class="flex-1 p-4 sm:p-6 lg:p-10">
                <router-view v-slot="{ Component }">
                    <Transition name="dash-fade" mode="out-in">
                        <component :is="Component" />
                    </Transition>
                </router-view>
            </main>
        </div>

        <WhatsAppWidget />
    </div>
</template>

<style scoped>
.dash-fade-enter-active, .dash-fade-leave-active { transition: opacity 0.28s ease, transform 0.28s ease; }
.dash-fade-enter-from { opacity: 0; transform: translateY(8px); }
.dash-fade-leave-to   { opacity: 0; transform: translateY(-6px); }
</style>

<script setup>
import { ref } from 'vue';
import DashboardSidebar from './DashboardSidebar.vue';
import DashboardTopbar from './DashboardTopbar.vue';
import WhatsAppWidget from './WhatsAppWidget.vue';

const sidebarOpen = ref(false);
</script>
