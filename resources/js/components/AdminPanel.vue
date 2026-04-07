<template>
    <div class="min-h-screen bg-slate-50 font-sans flex">
        <AdminSidebar
            :current-view="currentView === 'review' ? previousView : currentView"
            :pending-review-count="pendingReviewCount"
            :user-name="userName"
            :user-email="userEmail"
            :user-role="userRole"
            @navigate="handleNavigate"
            @logout="handleLogout"
        />

        <main class="flex-1 lg:ml-64 pt-16 lg:pt-0">
            <div class="p-6 lg:p-10 max-w-7xl mx-auto">
                <AdminDashboard
                    v-if="currentView === 'dashboard'"
                    :loading="dashboardLoading"
                    :data="dashboardData"
                    @open-submission="adminDetailSubmissionId = $event"
                />

                <AdminUsers
                    v-if="currentView === 'users'"
                    :user-role="userRole"
                    @data-changed="refreshDashboard"
                />

                <AdminSubmissions
                    v-if="currentView === 'submissions'"
                    :user-role="userRole"
                    @data-changed="refreshDashboard"
                    @open-review="openReview"
                />

                <AdminNotaries
                    v-if="currentView === 'notaries'"
                    :is-admin="userRole === 'admin'"
                    @data-changed="refreshDashboard"
                />

                <AdminPayments
                    v-if="currentView === 'payments'"
                />

                <AdminSubmissionReview
                    v-if="currentView === 'review'"
                    :submission-id="reviewSubmissionId"
                    @back="closeReview"
                />
            </div>
        </main>

        <AdminSubmissionDetailModal
            :submission-id="adminDetailSubmissionId"
            :is-admin="userRole === 'admin'"
            @close="adminDetailSubmissionId = null"
            @data-changed="refreshDashboard"
            @open-review="openReview"
        />
    </div>
</template>

<script setup>
import { computed, onMounted, ref } from 'vue';
import { apiHeaders, performLogout } from '../composables/useAuth';
import AdminDashboard from './admin/AdminDashboard.vue';
import AdminNotaries from './admin/AdminNotaries.vue';
import AdminPayments from './admin/AdminPayments.vue';
import AdminSidebar from './admin/AdminSidebar.vue';
import AdminSubmissionDetailModal from './admin/AdminSubmissionDetailModal.vue';
import AdminSubmissionReview from './admin/AdminSubmissionReview.vue';
import AdminSubmissions from './admin/AdminSubmissions.vue';
import AdminUsers from './admin/AdminUsers.vue';

defineProps({
    userName: { type: String, default: '' },
    userEmail: { type: String, default: '' },
    userRole: { type: String, default: 'reviewer' },
});

const currentView = ref('dashboard');
const previousView = ref('dashboard');
const dashboardLoading = ref(true);
const dashboardData = ref({ stats: {}, recent_submissions: [] });
const adminDetailSubmissionId = ref(null);
const reviewSubmissionId = ref(null);

const pendingReviewCount = computed(() => dashboardData.value.stats?.pending_review || 0);

async function refreshDashboard() {
    dashboardLoading.value = true;
    try {
        const res = await fetch('/admin/api/dashboard', { headers: apiHeaders() });
        if (!res.ok) throw new Error();
        dashboardData.value = await res.json();
    } catch {
        dashboardData.value = { stats: {}, recent_submissions: [] };
    } finally {
        dashboardLoading.value = false;
    }
}

function handleNavigate(view) {
    reviewSubmissionId.value = null;
    currentView.value = view;
}

function openReview(submissionId) {
    previousView.value = currentView.value;
    reviewSubmissionId.value = submissionId;
    currentView.value = 'review';
}

function closeReview() {
    currentView.value = previousView.value === 'review' ? 'submissions' : previousView.value;
    reviewSubmissionId.value = null;
}

async function handleLogout() {
    await performLogout();
}

onMounted(refreshDashboard);
</script>
