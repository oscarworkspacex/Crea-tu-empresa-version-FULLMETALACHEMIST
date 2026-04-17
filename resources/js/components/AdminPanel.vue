<template>
    <div class="min-h-screen bg-canvas-100 font-sans antialiased flex">
        <AdminSidebar
            :current-view="currentView === 'review' ? previousView : currentView"
            :pending-review-count="pendingReviewCount"
            :user-name="userName"
            :user-email="userEmail"
            :user-role="userRole"
            @navigate="handleNavigate"
            @logout="handleLogout"
        />

        <main class="flex-1 lg:ml-64 pt-[60px] lg:pt-0">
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
import { computed, onMounted, ref, watch } from 'vue';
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

function normalizeRecentSubmissions(raw) {
    if (Array.isArray(raw)) {
        return raw;
    }
    if (raw && typeof raw === 'object') {
        return Object.values(raw);
    }
    return [];
}

function unwrapDashboardBody(parsed) {
    if (!parsed || typeof parsed !== 'object') {
        return {};
    }
    const inner = parsed.data;
    if (
        inner
        && typeof inner === 'object'
        && !Array.isArray(inner)
        && ('stats' in inner || 'recent_submissions' in inner || 'recentSubmissions' in inner)
    ) {
        return { ...parsed, ...inner };
    }
    return parsed;
}

function pickRecentSubmissionsFromPayload(payload) {
    const sources = [
        payload.recent_submissions,
        payload.recentSubmissions,
        payload.data?.recent_submissions,
        payload.data?.recentSubmissions,
    ];
    for (const s of sources) {
        const list = normalizeRecentSubmissions(s);
        if (list.length) {
            return list;
        }
    }
    return [];
}

function pickStatsFromPayload(payload) {
    if (!payload || typeof payload !== 'object') {
        return {};
    }
    return payload.stats
        || (payload.data && !Array.isArray(payload.data) ? payload.data.stats : null)
        || {};
}

function statsNeedHydration(stats, recentCount) {
    const s = stats || {};
    if (Object.keys(s).length === 0) {
        return true;
    }
    const totalSub = Number(s.total_submissions) || 0;
    const totalClients = Number(s.total_clients) || 0;
    if (recentCount > 0 && (totalSub === 0 || totalClients === 0)) {
        return true;
    }
    return false;
}

async function fetchJsonTotal(url) {
    const res = await fetch(url, {
        headers: apiHeaders(),
        credentials: 'include',
    });
    if (!res.ok) {
        return 0;
    }
    const ct = res.headers.get('content-type') || '';
    if (!ct.includes('application/json')) {
        return 0;
    }
    const body = await res.json();
    const n = Number(body.total);
    return Number.isFinite(n) ? n : 0;
}

async function fetchDashboardStatsFallback() {
    const [
        total_submissions,
        pending_review,
        in_review,
        completed,
        paid_submissions,
        total_clients,
        total_reviewers,
    ] = await Promise.all([
        fetchJsonTotal('/admin/api/submissions?page=1'),
        fetchJsonTotal('/admin/api/submissions?review_status=pending&page=1'),
        fetchJsonTotal('/admin/api/submissions?review_status=in_review&page=1'),
        fetchJsonTotal('/admin/api/submissions?review_status=completed&page=1'),
        fetchJsonTotal('/admin/api/submissions?payment_status=paid&page=1'),
        fetchJsonTotal('/admin/api/users?role=user&page=1'),
        fetchJsonTotal('/admin/api/users?role=reviewer&page=1'),
    ]);

    return {
        total_clients,
        total_reviewers,
        total_submissions,
        paid_submissions,
        pending_payment: Math.max(0, total_submissions - paid_submissions),
        pending_review,
        in_review,
        completed,
    };
}

async function fetchRecentSubmissionsFallback() {
    const res = await fetch('/admin/api/submissions?page=1', {
        headers: apiHeaders(),
        credentials: 'include',
    });
    if (!res.ok) {
        return [];
    }
    const ct = res.headers.get('content-type') || '';
    if (!ct.includes('application/json')) {
        return [];
    }
    const body = await res.json();
    const rows = Array.isArray(body.data) ? body.data : [];
    return rows.slice(0, 5).map((row) => ({
        id: row.id,
        client_name: row.client_name,
        client_email: row.client_email,
        payment_status: row.payment_status,
        review_status: row.review_status,
        submitted_at: row.submitted_at || row.created_at || '',
    }));
}

async function refreshDashboard() {
    dashboardLoading.value = true;
    try {
        const res = await fetch('/admin/api/dashboard', {
            headers: apiHeaders(),
            credentials: 'include',
        });
        if (!res.ok) {
            throw new Error(`dashboard ${res.status}`);
        }
        const ct = res.headers.get('content-type') || '';
        if (!ct.includes('application/json')) {
            throw new Error('dashboard not json');
        }
        const parsed = await res.json();
        const payload = unwrapDashboardBody(parsed);
        const stats = pickStatsFromPayload(payload);
        let recent = pickRecentSubmissionsFromPayload(payload);
        const totalFromStats = Number(stats.total_submissions) || 0;
        if (recent.length === 0 && totalFromStats > 0) {
            recent = await fetchRecentSubmissionsFallback();
        }
        if (recent.length === 0 && totalFromStats === 0) {
            const fallback = await fetchRecentSubmissionsFallback();
            if (fallback.length) {
                recent = fallback;
            }
        }
        let mergedStats = { ...stats };
        if (statsNeedHydration(mergedStats, recent.length)) {
            mergedStats = await fetchDashboardStatsFallback();
        }
        dashboardData.value = {
            ...payload,
            stats: mergedStats,
            recent_submissions: recent,
        };
    } catch {
        try {
            const [recent, fbStats] = await Promise.all([
                fetchRecentSubmissionsFallback(),
                fetchDashboardStatsFallback(),
            ]);
            dashboardData.value = {
                stats: fbStats,
                recent_submissions: recent,
            };
        } catch {
            dashboardData.value = { stats: {}, recent_submissions: [] };
        }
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

watch(currentView, (view) => {
    if (view === 'dashboard') {
        refreshDashboard();
    }
});
</script>
