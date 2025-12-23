<template>
  <div class="dashboard-page">
    <AppHeader />
    <div class="dashboard-container">
      
      <!-- Header & Usage -->
      <div class="dashboard-header">
        <div>
          <h1>📊 {{ $t('dashboard.title') }}</h1>
          <p class="dashboard-subtitle">{{ $t('dashboard.welcome') }}, {{ user?.name }} 👋</p>
        </div>
        
        <!-- Usage Bar -->
        <div v-if="usage" class="usage-bar">
          <div class="usage-item">
            <div class="usage-label">
              <span>📦 {{ $t('dashboard.stats.models') }}</span>
              <strong>{{ usage.models.used }} / {{ usage.models.limit === -1 ? '∞' : usage.models.limit }}</strong>
            </div>
            <div class="usage-progress">
              <div 
                class="usage-fill"
                :style="{ width: usage.models.limit === -1 ? '10%' : `${(usage.models.used / usage.models.limit) * 100}%` }"
                :class="{ 'at-limit': usage.models.limit !== -1 && usage.models.used >= usage.models.limit }"
              ></div>
            </div>
          </div>
          <div class="usage-item">
            <div class="usage-label">
              <span>📁 {{ $t('dashboard.stats.collections') }}</span>
              <strong>{{ usage.collections.used }} / {{ usage.collections.limit === -1 ? '∞' : usage.collections.limit }}</strong>
            </div>
            <div class="usage-progress">
              <div 
                class="usage-fill"
                :style="{ width: usage.collections.limit === -1 ? '10%' : `${(usage.collections.used / usage.collections.limit) * 100}%` }"
                :class="{ 'at-limit': usage.collections.limit !== -1 && usage.collections.used >= usage.collections.limit }"
              ></div>
            </div>
          </div>
          <div class="plan-badge" :class="usage.plan">
            {{ usage.plan_name }}
          </div>
        </div>
      </div>

      <!-- Tabs Navigation -->
      <div class="tabs-nav">
        <button 
          @click="activeTab = 'products'" 
          class="tab-btn" 
          :class="{ active: activeTab === 'products' }"
        >
          📦 {{ $t('dashboard.tabs.products') }}
        </button>
        <button 
          @click="activeTab = 'stats'" 
          class="tab-btn" 
          :class="{ active: activeTab === 'stats' }"
        >
          📊 {{ $t('dashboard.tabs.stats') }}
          <span v-if="user?.plan === 'free'" class="tab-badge pro">PRO</span>
        </button>
        <button 
          @click="activeTab = 'settings'" 
          class="tab-btn" 
          :class="{ active: activeTab === 'settings' }"
        >
          ⚙️ {{ $t('dashboard.tabs.settings') }}
        </button>
      </div>

      <!-- Tab Content -->
      <div class="tab-content-wrapper">
        
        <!-- Products Tab -->
        <DashboardModels 
          v-if="activeTab === 'products'"
          :models="models"
          :collections="collections"
          @refresh="refreshData"
          @open-qr="openQR"
        />

        <!-- Stats Tab -->
        <!-- Stats Tab -->
        <div v-if="activeTab === 'stats'" class="stats-container" :class="{ locked: user?.plan === 'free' }">
          <div v-if="user?.plan === 'free'" class="locked-overlay">
             <p>{{ $t('dashboard.stats.statsUpgrade') }}</p>
          </div>
          
          <DashboardStats 
            :analytics="displayAnalytics"
            :analyticsPeriod="analyticsPeriod"
            :modelsCount="models.length"
            :collectionsCount="collections.length"
            @change-period="changeAnalyticsPeriod"
          />
        </div>

        <!-- Settings Tab -->
        <DashboardSettings 
          v-if="activeTab === 'settings'"
          :user="user"
          @refresh="refreshData"
          @open-qr="openQR"
        />
        
      </div>

    </div>

    <!-- QR Modal (Global) -->
    <QRModal 
      :show="qrModal.show" 
      :url="qrModal.url" 
      :title="qrModal.title"
      :filename="qrModal.filename"
      @close="closeQR" 
    />
  </div>
</template>

<script setup lang="ts">
import { ref, watch, onMounted } from 'vue'
import { useAuth } from '~/composables/useAuth'
import { useToast } from '~/composables/useToast'
import { useI18n } from 'vue-i18n'
import { useApi } from '~/composables/useApi'
import DashboardModels from '~/components/dashboard/DashboardModels.vue'
import DashboardStats from '~/components/dashboard/DashboardStats.vue'
import DashboardSettings from '~/components/dashboard/DashboardSettings.vue'

definePageMeta({
  middleware: 'auth'
})

const { user, fetchUser, token } = useAuth()
const { t } = useI18n()
const toast = useToast()

// Tabs
const activeTab = ref('products')

// Data State
const models = ref<any[]>([])
const collections = ref<any[]>([])
const usage = ref<any>(null)
const analytics = ref<any>(null)
const analyticsPeriod = ref(7)

const displayAnalytics = computed(() => {
  if (user.value?.plan === 'free') {
    // Fake data for teaser
    return {
      total_views: 1254,
      chart_data: Array.from({length: 7}, (_, i) => ({ 
        label: `J-${6-i}`, 
        views: Math.floor(Math.random() * 80) + 20 
      })),
      model_breakdown: [
        { model3d: { name: 'Exemple Canapé' }, views: 450 },
        { model3d: { name: 'Exemple Chaise' }, views: 320 },
        { model3d: { name: 'Exemple Lampe' }, views: 180 }
      ]
    }
  }
  return analytics.value
})

// QR Modal State
const qrModal = ref({ show: false, url: '', title: '', filename: '' })

const openQR = (payload: { url?: string, title?: string, filename?: string, id?: number, name?: string }) => {
  // Payload can be a model object (id, name) or explicit (url, title)
  if (payload.id) {
    // It's a model
    const url = `${window.location.origin}/viewer?modelId=${payload.id}`
    qrModal.value = { show: true, url, title: payload.name || 'Model', filename: `qr-${payload.name || 'model'}` }
  } else if (payload.url) {
    // Explicit
    qrModal.value = { 
      show: true, 
      url: payload.url, 
      title: payload.title || 'QR Code', 
      filename: payload.filename || 'qr-code' 
    }
  }
}
const closeQR = () => { qrModal.value.show = false }

// Data Fetching
const fetchModels = async () => {
  try {
    const data = await useApi<any[]>('/api/models')
    models.value = data
  } catch (e) {
    console.error('Failed to fetch models', e)
  }
}

const fetchCollections = async () => {
  try {
    const data = await useApi<any[]>('/api/collections')
    collections.value = data
  } catch (e) {
    console.error('Failed to fetch collections', e)
  }
}

const fetchUsage = async () => {
  try {
    const response = await useApi<any>('/api/user/usage')
    usage.value = response
  } catch (e) {
    console.error('Failed to fetch usage', e)
  }
}

const fetchAnalytics = async () => {
  if (user.value?.plan === 'free') return
  try {
    const data = await useApi<any>(`/api/analytics/dashboard?days=${analyticsPeriod.value}`)
    analytics.value = data
  } catch (e) {
    console.error('Failed to fetch analytics', e)
  }
}

const changeAnalyticsPeriod = (days: number) => {
  analyticsPeriod.value = days
  fetchAnalytics()
}

const refreshData = async () => {
  await Promise.all([
    fetchModels(),
    fetchCollections(),
    fetchUsage(),
    fetchUser(), // Refresh user for plan/settings limits
    activeTab.value === 'stats' ? fetchAnalytics() : Promise.resolve()
  ])
}

// Initialization
onMounted(async () => {
  // Check checkout
  const route = useRoute()
  if (route.query.checkout === 'success' && route.query.plan) {
    try {
      const result = await useApi<any>('/api/subscription/verify', {
        method: 'POST',
        body: { plan: route.query.plan }
      })
      if (result.upgraded) {
        toast.success(`🎉 Félicitations ! Vous êtes maintenant ${result.plan.toUpperCase()} !`)
        await fetchUser()
      }
    } catch (e) {
      console.error('Failed to verify subscription', e)
    }
  }

  // Ensure user is loaded
  if (!user.value || !user.value.name) {
    await fetchUser()
  }

  // Initial Fetch
  await refreshData()
})
</script>

<style scoped>
.dashboard-page {
  min-height: 100vh;
  padding-top: calc(var(--header-height) + 20px);
  padding-bottom: 40px;
}

.dashboard-container {
  max-width: var(--container-width); /* 1400px usually */
  margin: 0 auto;
  padding: 0 20px;
}

.dashboard-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 30px;
  flex-wrap: wrap;
  gap: 20px;
}

.dashboard-header h1 {
  font-size: 32px;
  margin: 0;
  background: linear-gradient(135deg, #fff 0%, #94a3b8 100%);
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
}

.dashboard-subtitle {
  color: var(--text-muted);
  margin-top: 8px;
}

/* Usage Bar */
.usage-bar {
  display: flex;
  gap: 16px;
  background: var(--glass-bg);
  padding: 12px 20px;
  border-radius: 16px;
  border: 1px solid var(--glass-border);
  align-items: center;
  flex-wrap: wrap;
}

.usage-item {
  min-width: 140px;
}

.usage-label {
  display: flex;
  justify-content: space-between;
  font-size: 12px;
  margin-bottom: 6px;
  color: var(--text-muted);
}

.usage-label strong {
  color: white;
}

.usage-progress {
  height: 6px;
  background: rgba(255, 255, 255, 0.1);
  border-radius: 3px;
  overflow: hidden;
}

.usage-fill {
  height: 100%;
  background: var(--primary);
  border-radius: 3px;
  transition: width 0.3s;
}

.usage-fill.at-limit {
  background: #ef4444;
}

.plan-badge {
  padding: 6px 12px;
  border-radius: 8px;
  font-size: 12px;
  font-weight: 700;
  text-transform: uppercase;
  color: white;
}

.plan-badge.free { background: #10b981; }
.plan-badge.pro { background: #8b5cf6; }
.plan-badge.enterprise { background: #f59e0b; }

/* Tabs */
.tabs-nav {
  display: flex;
  gap: 10px;
  margin-bottom: 30px;
  border-bottom: 1px solid var(--glass-border);
  padding-bottom: 15px;
  overflow-x: auto;
}

.tab-btn {
  background: transparent;
  border: none;
  color: var(--text-muted);
  padding: 10px 20px;
  border-radius: 12px;
  cursor: pointer;
  font-weight: 600;
  font-size: 15px;
  transition: all 0.2s;
  white-space: nowrap;
}

.tab-btn:hover {
  background: rgba(255, 255, 255, 0.05);
  color: white;
}

.tab-btn.active {
  background: rgba(255, 255, 255, 0.1);
  color: var(--primary);
  box-shadow: 0 4px 20px rgba(0, 0, 0, 0.2);
}

.tab-content-wrapper {
  /* Minimal styles, specialized in components */
  animation: fadeIn 0.3s ease;
}

@keyframes fadeIn {
  from { opacity: 0; transform: translateY(10px); }
  to { opacity: 1; transform: translateY(0); }
}

@media (max-width: 768px) {
  .dashboard-header {
    flex-direction: column;
    align-items: flex-start;
  }
  
  .usage-bar {
    width: 100%;
    justify-content: space-between;
  }
  
  .usage-item {
    flex: 1;
  }
}

.tab-btn {
  display: flex;
  align-items: center;
  gap: 8px;
}

.tab-badge {
  font-size: 9px;
  padding: 2px 6px;
  border-radius: 4px;
  font-weight: 800;
  color: white;
}
.tab-badge.pro { background: #6366f1; }

.stats-container.locked {
  position: relative;
  min-height: 400px;
}

.stats-container.locked .dashboard-card {
  filter: blur(8px);
  opacity: 0.6;
  pointer-events: none;
  user-select: none;
}

.locked-overlay {
  position: absolute;
  top: 40%;
  left: 50%;
  transform: translate(-50%, -50%);
  z-index: 10;
  width: 90%;
  text-align: center;
}

.locked-overlay p {
  background: rgba(15, 23, 42, 0.9);
  padding: 16px 24px;
  border-radius: 12px;
  border: 1px solid rgba(99, 102, 241, 0.3);
  color: #fff;
  font-weight: 600;
  box-shadow: 0 10px 30px rgba(0,0,0,0.5);
  display: inline-block;
  backdrop-filter: blur(8px);
}
</style>
