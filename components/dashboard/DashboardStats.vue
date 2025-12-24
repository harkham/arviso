<template>
  <div class="animate-fade-in">
    <!-- Analytics Chart -->
    <div v-if="analytics" class="bg-slate-800/50 backdrop-blur-xl border border-white/10 rounded-3xl p-6 md:p-8">
      <div class="flex flex-wrap justify-between items-center mb-6 border-b border-white/10 pb-4 gap-4">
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
      
      <!-- Summary Stats -->
      <div class="grid grid-cols-1 sm:grid-cols-3 gap-5 mb-8">
        <div class="bg-white/5 border border-white/10 rounded-2xl p-5 text-center">
          <div class="text-3xl font-bold text-white mb-1">{{ analytics.total_views }}</div>
          <div class="text-sm text-slate-400">Vues totales</div>
        </div>
        <div class="bg-white/5 border border-white/10 rounded-2xl p-5 text-center">
          <div class="text-3xl font-bold text-white mb-1">{{ modelsCount }}</div>
          <div class="text-sm text-slate-400">Modèles actifs</div>
        </div>
        <div class="bg-white/5 border border-white/10 rounded-2xl p-5 text-center">
          <div class="text-3xl font-bold text-white mb-1">{{ collectionsCount }}</div>
          <div class="text-sm text-slate-400">Collections</div>
        </div>
      </div>
      
      <!-- Chart -->
      <div v-if="analytics.chart_data" class="mt-8">
        <h3 class="text-white font-semibold mb-6">{{ $t('dashboard.stats.viewsPerDay') }}</h3>
        <div class="flex justify-between items-end h-[200px] pt-8 gap-2">
          <div 
            v-for="(day, index) in analytics.chart_data" 
            :key="index" 
            class="flex flex-col items-center flex-1 h-full justify-end group"
          >
            <div 
              class="w-full max-w-[30px] bg-gradient-to-t from-indigo-500 to-violet-500 rounded-t opacity-80 group-hover:opacity-100 relative min-h-[4px] transition-all duration-500"
              :style="{ height: `${getBarHeight(day.views)}%` }"
              :title="`${day.views} vues`"
            >
              <span v-if="day.views > 0" class="absolute -top-7 left-1/2 -translate-x-1/2 text-xs font-bold text-white bg-slate-900 px-1.5 py-0.5 rounded opacity-0 group-hover:opacity-100 transition-opacity whitespace-nowrap z-10">{{ day.views }}</span>
            </div>
            <span class="mt-3 text-[10px] text-slate-400 text-center">{{ day.label }}</span>
          </div>
        </div>
      </div>
      
      <!-- Model Breakdown -->
      <div v-if="analytics.model_breakdown && analytics.model_breakdown.length > 0" class="mt-8 pt-6 border-t border-white/10">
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
  </div>
</template>

<script setup lang="ts">
const props = defineProps<{
  analytics: any
  analyticsPeriod: number
  modelsCount: number
  collectionsCount: number
}>()

const emit = defineEmits(['change-period'])

const getBarHeight = (value: number) => {
  if (!props.analytics?.chart_data) return 0
  const max = Math.max(...props.analytics.chart_data.map((d: any) => d.views))
  return max === 0 ? 0 : (value / max) * 100
}
</script>
