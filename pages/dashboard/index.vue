<template>
  <div class="min-h-screen pt-24 pb-10 bg-slate-900">
    <AppHeader />
    <div class="max-w-[1400px] mx-auto px-5">
      
      <!-- Header & Usage -->
      <div class="flex flex-wrap justify-between items-center mb-8 gap-5">
        <div>
          <h1 class="text-3xl font-bold bg-gradient-to-br from-white to-slate-400 bg-clip-text text-transparent mb-2">📊 {{ $t('dashboard.title') }}</h1>
          <p class="text-slate-400">{{ $t('dashboard.welcome') }}, {{ user?.name }} 👋</p>
        </div>
        
        <!-- Usage Bar -->
        <div v-if="usage" class="flex flex-wrap gap-4 bg-slate-800/50 backdrop-blur-md px-5 py-3 rounded-2xl border border-white/10 items-center w-full md:w-auto justify-between md:justify-start">
          <div class="min-w-[140px] flex-1 md:flex-none">
            <div class="flex justify-between text-xs mb-1.5 text-slate-400">
              <span>📦 {{ $t('dashboard.stats.models') }}</span>
              <strong class="text-white">{{ usage.models.used }} / {{ usage.models.limit === -1 ? '∞' : usage.models.limit }}</strong>
            </div>
            <div class="h-1.5 bg-white/10 rounded-full overflow-hidden">
              <div 
                class="h-full bg-indigo-500 rounded-full transition-all duration-300"
                :style="{ width: usage.models.limit === -1 ? '10%' : `${(usage.models.used / usage.models.limit) * 100}%` }"
                :class="{ 'bg-red-500': usage.models.limit !== -1 && usage.models.used >= usage.models.limit }"
              ></div>
            </div>
          </div>
          <div class="min-w-[140px] flex-1 md:flex-none">
            <div class="flex justify-between text-xs mb-1.5 text-slate-400">
              <span>📁 {{ $t('dashboard.stats.collections') }}</span>
              <strong class="text-white">{{ usage.collections.used }} / {{ usage.collections.limit === -1 ? '∞' : usage.collections.limit }}</strong>
            </div>
            <div class="h-1.5 bg-white/10 rounded-full overflow-hidden">
              <div 
                class="h-full bg-indigo-500 rounded-full transition-all duration-300"
                :style="{ width: usage.collections.limit === -1 ? '10%' : `${(usage.collections.used / usage.collections.limit) * 100}%` }"
                :class="{ 'bg-red-500': usage.collections.limit !== -1 && usage.collections.used >= usage.collections.limit }"
              ></div>
            </div>
          </div>
          <div class="px-3 py-1.5 rounded-lg text-xs font-bold uppercase text-white" 
            :class="{
              'bg-emerald-500': usage.plan === 'free',
              'bg-indigo-500': usage.plan === 'pro',
              'bg-amber-500': usage.plan === 'enterprise'
            }">
            {{ usage.plan_name }}
          </div>
        </div>
      </div>

      <!-- Tabs Navigation -->
      <div class="flex gap-2.5 mb-8 border-b border-white/10 pb-4 overflow-x-auto no-scrollbar">
        <button 
          @click="activeTab = 'products'" 
          class="flex items-center gap-2 px-5 py-2.5 rounded-xl font-semibold text-sm transition-all whitespace-nowrap" 
          :class="activeTab === 'products' ? 'bg-white/10 text-indigo-400 shadow-lg shadow-black/20' : 'text-slate-400 hover:bg-white/5 hover:text-white'"
        >
          📦 {{ $t('dashboard.tabs.products') }}
        </button>
        <button 
          @click="activeTab = 'settings'" 
          class="flex items-center gap-2 px-5 py-2.5 rounded-xl font-semibold text-sm transition-all whitespace-nowrap" 
          :class="activeTab === 'settings' ? 'bg-white/10 text-indigo-400 shadow-lg shadow-black/20' : 'text-slate-400 hover:bg-white/5 hover:text-white'"
        >
          ⚙️ {{ $t('dashboard.tabs.settings') }}
        </button>
        <button 
          @click="activeTab = 'stats'" 
          class="flex items-center gap-2 px-5 py-2.5 rounded-xl font-semibold text-sm transition-all whitespace-nowrap" 
          :class="activeTab === 'stats' ? 'bg-white/10 text-indigo-400 shadow-lg shadow-black/20' : 'text-slate-400 hover:bg-white/5 hover:text-white'"
        >
          📊 {{ $t('dashboard.tabs.stats') }}
          <span v-if="user?.plan === 'free'" class="text-[9px] px-1.5 py-0.5 rounded bg-indigo-500 text-white font-extrabold">PRO</span>
        </button>
      </div>

      <!-- Tab Content -->
      <div class="animate-fade-in">
        
        <!-- Products Tab -->
        <DashboardModels 
          v-if="activeTab === 'products'"
          :models="models"
          :collections="collections"
          @refresh="refreshData"
          @open-qr="openQR"
        />

        <!-- Settings Tab -->
        <DashboardSettings 
          v-if="activeTab === 'settings'"
          :user="user"
          @refresh="refreshData"
          @open-qr="openQR"
        />

        <!-- Stats Tab -->
        <div v-if="activeTab === 'stats'" class="relative" :class="{ 'min-h-[400px]': user?.plan === 'free' }">
          <div v-if="user?.plan === 'free'" class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 z-20 w-[90%] text-center">
             <div class="inline-block bg-slate-900/90 backdrop-blur-md px-6 py-4 rounded-xl border border-indigo-500/30 text-white font-semibold shadow-2xl">
               {{ $t('dashboard.stats.statsUpgrade') }}
             </div>
          </div>
          
          <div :class="{ 'blur-md opacity-60 pointer-events-none select-none': user?.plan === 'free' }">
            <DashboardStats 
              :analytics="displayAnalytics"
              :analyticsPeriod="analyticsPeriod"
              :modelsCount="models.length"
              :collectionsCount="collections.length"
              @change-period="changeAnalyticsPeriod"
            />
          </div>
        </div>
        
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
import { ref, watch, onMounted, onUnmounted } from 'vue'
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
    const data = await useApi<any>(`/api/analytics?days=${analyticsPeriod.value}`)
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

// Watchers
watch(activeTab, (newTab) => {
  if (newTab === 'stats') {
    fetchAnalytics()
  }
})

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
// ==========================================
// Conversion Polling (Global)
// ==========================================
const activeConversions = ref<Set<number>>(new Set())
let conversionPollingInterval: ReturnType<typeof setInterval> | null = null

const checkConversionsStatus = async () => {
  try {
    const data = await useApi<any>('/api/models/conversions-status')
    const currentIds = new Set(data.converting.map((m: any) => m.id))
    
    // Check for completed conversions (were in activeConversions, now not in currentIds)
    if (activeConversions.value.size > 0) {
      const completedIds: number[] = []
      activeConversions.value.forEach(id => {
        if (!currentIds.has(id)) {
          completedIds.push(id)
        }
      })
      
      // If any conversions completed, refresh models to get new status
      if (completedIds.length > 0) {
        await fetchModels()
        
        // Now check the status of each completed conversion
        completedIds.forEach(id => {
          const model = models.value.find(m => m.id === id)
          if (model) {
            if (model.conversion_status === 'completed') {
              toast.success(`✅ Conversion terminée : ${model.name}`)
            } else if (model.conversion_status === 'failed') {
              toast.error(`❌ Conversion échouée : ${model.name}`)
            } else if (model.conversion_status === 'cancelled') {
              toast.info(`🚫 Conversion annulée : ${model.name}`)
            }
          }
        })
      }
    }
    
    // Update active conversions
    activeConversions.value = new Set(data.converting.map((m: any) => m.id as number))
    
    // Stop polling if no more conversions
    if (data.count === 0) {
      stopConversionPolling()
    }
  } catch (e) {
    console.error('Failed to check conversions status', e)
  }
}

const startConversionPolling = () => {
  if (conversionPollingInterval) return
  conversionPollingInterval = setInterval(checkConversionsStatus, 5000)
  // Also check immediately
  checkConversionsStatus()
}

const stopConversionPolling = () => {
  if (conversionPollingInterval) {
    clearInterval(conversionPollingInterval)
    conversionPollingInterval = null
  }
}

// Watch models to detect new conversions starting
watch(models, (newModels) => {
  const hasActiveConversions = newModels.some(m => 
    m.conversion_status === 'pending' || m.conversion_status === 'processing'
  )
  
  if (hasActiveConversions && !conversionPollingInterval) {
    startConversionPolling()
  }
}, { deep: true })

onUnmounted(() => {
  stopConversionPolling()
})
</script>

<style scoped>
.no-scrollbar::-webkit-scrollbar {
  display: none;
}
.no-scrollbar {
  -ms-overflow-style: none;
  scrollbar-width: none;
}
</style>
