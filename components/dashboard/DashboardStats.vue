<template>
  <div class="animate-fade-in space-y-6">
    <!-- Header & Filter -->
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
      <h2 class="text-xl font-bold text-white flex items-center gap-3 m-0">
        📊 {{ $t('dashboard.stats.title') }}
        <span class="bg-gradient-to-r from-indigo-500 to-indigo-600 text-white px-2 py-1 rounded text-[10px] font-extrabold shadow-lg shadow-indigo-500/40">PRO</span>
      </h2>
      <div class="flex bg-slate-900/40 p-1 rounded-xl">
        <button 
          class="px-3 py-1.5 rounded-lg text-xs font-semibold transition-all"
          :class="analyticsPeriod === 7 ? 'bg-white/10 text-white shadow-sm' : 'text-slate-400 hover:text-white'" 
          @click="$emit('change-period', 7)"
        >7 jours</button>
        <button 
          class="px-3 py-1.5 rounded-lg text-xs font-semibold transition-all"
          :class="analyticsPeriod === 30 ? 'bg-white/10 text-white shadow-sm' : 'text-slate-400 hover:text-white'" 
          @click="$emit('change-period', 30)"
        >30 jours</button>
      </div>
    </div>

    <!-- KPI Cards -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
      <div class="bg-indigo-500/10 border border-indigo-500/20 rounded-2xl p-5 relative overflow-hidden group">
        <div class="absolute -right-6 -top-6 w-24 h-24 bg-indigo-500/20 blur-2xl rounded-full group-hover:bg-indigo-500/30 transition-all"></div>
        <div class="text-3xl font-bold text-white mb-1 relative z-10">{{ analytics?.total_views || 0 }}</div>
        <div class="text-xs uppercase tracking-wider font-semibold text-indigo-300 relative z-10">Vues Totales</div>
      </div>
      
      <div class="bg-emerald-500/10 border border-emerald-500/20 rounded-2xl p-5 relative overflow-hidden group">
        <div class="absolute -right-6 -top-6 w-24 h-24 bg-emerald-500/20 blur-2xl rounded-full group-hover:bg-emerald-500/30 transition-all"></div>
        <div class="text-3xl font-bold text-white mb-1 relative z-10">{{ analytics?.ar_activations || 0 }}</div>
        <div class="text-xs uppercase tracking-wider font-semibold text-emerald-300 relative z-10">Activations AR</div>
      </div>

      <div class="bg-slate-800/40 border border-white/10 rounded-2xl p-5">
        <div class="text-3xl font-bold text-white mb-1">{{ modelsCount }}</div>
        <div class="text-xs uppercase tracking-wider font-semibold text-slate-400">Modèles</div>
      </div>

      <div class="bg-slate-800/40 border border-white/10 rounded-2xl p-5">
        <div class="text-3xl font-bold text-white mb-1">{{ collectionsCount }}</div>
        <div class="text-xs uppercase tracking-wider font-semibold text-slate-400">Collections</div>
      </div>
    </div>
    
    <!-- Charts Row 1: History -->
    <div class="bg-slate-800/50 backdrop-blur-xl border border-white/10 rounded-3xl p-6">
      <h3 class="text-white font-semibold mb-6 flex items-center gap-2">
        <TrendingUpIcon class="w-5 h-5 text-indigo-400" />
        Évolution des Vues
      </h3>
      <div class="h-[250px] w-full">
        <Bar :data="chartData" :options="chartOptions" />
      </div>
    </div>

    <!-- Charts Row 2: Breakdown -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
      
      <!-- Devices Doughnut -->
      <div class="bg-slate-800/50 backdrop-blur-xl border border-white/10 rounded-3xl p-6 flex flex-col items-center">
        <h3 class="text-white font-semibold mb-4 w-full text-center">Appareils</h3>
        <div class="h-[180px] w-[180px] relative">
          <Doughnut :data="deviceChartData" :options="doughnutOptions" />
           <div class="absolute inset-0 flex items-center justify-center pointer-events-none">
            <SmartphoneIcon class="w-8 h-8 text-slate-600 opacity-50" />
          </div>
        </div>
        <div class="mt-4 flex gap-4 justify-center text-xs text-slate-400">
            <div v-for="(value, key) in analytics?.devices" :key="key" class="flex items-center gap-1.5">
                <span class="w-2 h-2 rounded-full" :class="getDeviceColor(String(key))"></span>
                <span class="capitalize">{{ key }}</span>
                <span class="font-bold text-white">{{ value }}</span>
            </div>
        </div>
      </div>

      <!-- Top Countries -->
      <div class="bg-slate-800/50 backdrop-blur-xl border border-white/10 rounded-3xl p-6">
        <h3 class="text-white font-semibold mb-4 w-full flex items-center gap-2">
            <GlobeIcon class="w-4 h-4 text-sky-400" />
            Top Pays
        </h3>
        <div class="space-y-3">
          <div v-for="(item, index) in analytics?.countries" :key="item.country_code" class="flex justify-between items-center group">
            <div class="flex items-center gap-3">
               <span class="text-slate-500 font-mono text-xs w-2">{{ Number(index) + 1 }}</span>
               <span class="text-white text-sm">{{ getCountryName(item.country_code) }}</span>
            </div>
            <div class="flex items-center gap-2">
                <div class="w-16 h-1.5 bg-slate-700/50 rounded-full overflow-hidden">
                    <div class="h-full bg-sky-500 rounded-full" :style="{ width: `${(item.count / totalVisits) * 100}%` }"></div>
                </div>
                <span class="text-xs font-bold text-white">{{ item.count }}</span>
            </div>
          </div>
          <div v-if="!analytics?.countries?.length" class="text-center text-slate-500 text-sm py-8 italic">
            Aucune donnée géographique
          </div>
        </div>
      </div>

      <!-- Top Sources -->
      <div class="bg-slate-800/50 backdrop-blur-xl border border-white/10 rounded-3xl p-6">
        <h3 class="text-white font-semibold mb-4 w-full flex items-center gap-2">
            <LinkIcon class="w-4 h-4 text-emerald-400" />
            Sources
        </h3>
        <div class="space-y-3">
           <div v-for="(item, index) in analytics?.sources" :key="item.referrer_domain" class="flex justify-between items-center">
            <div class="flex items-center gap-3 overflow-hidden">
               <span class="text-slate-500 font-mono text-xs w-2">{{ Number(index) + 1 }}</span>
               <span class="text-white text-sm truncate max-w-[120px]" :title="item.referrer_domain">{{ item.referrer_domain || 'Direct' }}</span>
            </div>
            <span class="text-xs font-bold text-white bg-slate-700/50 px-2 py-1 rounded">{{ item.count }}</span>
          </div>
           <div v-if="!analytics?.sources?.length" class="text-center text-slate-500 text-sm py-8 italic">
            Aucune donnée de source
          </div>
        </div>
      </div>

    </div>
    
    <!-- Model Breakdown (Existing) -->
    <div v-if="analytics?.model_breakdown && analytics.model_breakdown.length > 0" class="bg-slate-800/50 backdrop-blur-xl border border-white/10 rounded-3xl p-6">
      <h3 class="text-white font-semibold mb-4">{{ $t('dashboard.stats.viewsPerModel') }}</h3>
      <div class="overflow-x-auto">
        <table class="w-full border-collapse">
          <thead>
            <tr>
              <th class="text-left text-xs font-medium text-slate-400 pb-3 pl-2">{{ $t('dashboard.stats.table.model') }}</th>
              <th class="text-left text-xs font-medium text-slate-400 pb-3">{{ $t('dashboard.stats.table.views') }}</th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="item in analytics.model_breakdown" :key="item.model3d_id" class="border-b border-white/5 last:border-0 hover:bg-white/5 transition-colors">
              <td class="py-3 text-sm text-white pl-2">{{ item.model3d?.name || 'N/A' }}</td>
              <td class="py-3 text-sm font-bold text-indigo-400">{{ item.views }}</td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { computed } from 'vue'
import {
  Chart as ChartJS,
  Title,
  Tooltip,
  Legend,
  BarElement,
  CategoryScale,
  LinearScale,
  ArcElement
} from 'chart.js'
import { Bar, Doughnut } from 'vue-chartjs'
import { TrendingUpIcon, SmartphoneIcon, GlobeIcon, LinkIcon } from 'lucide-vue-next'

// Register Chart.js components
ChartJS.register(CategoryScale, LinearScale, BarElement, Title, Tooltip, Legend, ArcElement)

const props = defineProps<{
  analytics: any
  analyticsPeriod: number
  modelsCount: number
  collectionsCount: number
}>()

const emit = defineEmits(['change-period'])

// --- COMPUTED DATA ---

const totalVisits = computed(() => {
    return props.analytics?.total_views || 1
})

const getCountryName = (code: string) => {
    if (!code) return 'Inconnu'
    const names: Record<string, string> = { 'US': 'États-Unis', 'FR': 'France', 'DE': 'Allemagne', 'GB': 'Royaume-Uni', 'ES': 'Espagne', 'IT': 'Italie', 'CA': 'Canada' }
    return names[code] || code
}

const getDeviceColor = (type: string) => {
    switch(type) {
        case 'mobile': return 'bg-indigo-500'
        case 'desktop': return 'bg-emerald-500'
        case 'tablet': return 'bg-amber-500'
        default: return 'bg-slate-500'
    }
}

// BAR CHART (History)
const chartData = computed(() => ({
  labels: props.analytics?.chart_data?.map((d: any) => d.label) || [],
  datasets: [{
    label: 'Vues',
    backgroundColor: '#6366f1',
    borderRadius: 6,
    hoverBackgroundColor: '#818cf8',
    data: props.analytics?.chart_data?.map((d: any) => d.views) || []
  }]
}))

const chartOptions = {
  responsive: true,
  maintainAspectRatio: false,
  plugins: {
    legend: { display: false },
    tooltip: {
        backgroundColor: '#1e293b',
        titleColor: '#fff',
        bodyColor: '#cbd5e1',
        padding: 10,
        cornerRadius: 8,
        displayColors: false
    }
  },
  scales: {
    y: {
      beginAtZero: true,
      grid: { color: 'rgba(255, 255, 255, 0.05)' },
      ticks: { color: '#94a3b8' }
    },
    x: {
      grid: { display: false },
      ticks: { color: '#94a3b8' }
    }
  }
}

// DOUGHNUT CHART (Devices)
const deviceChartData = computed(() => {
    const devices = props.analytics?.devices || {}
    return {
        labels: Object.keys(devices),
        datasets: [{
            backgroundColor: ['#6366f1', '#10b981', '#f59e0b'],
            borderWidth: 0,
            data: Object.values(devices) as number[]
        }]
    }
})

const doughnutOptions = {
    responsive: true,
    maintainAspectRatio: false,
    cutout: '75%',
    plugins: {
        legend: { display: false }
    }
}
</script>
