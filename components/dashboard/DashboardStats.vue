<template>
  <div class="tab-content">
    <!-- Analytics Chart -->
    <div v-if="analytics" class="dashboard-card">
      <div class="card-header-flex">
        <h2>
          📊 {{ $t('dashboard.stats.title') }}
          <span class="premium-badge">PRO</span>
        </h2>
        <div class="period-toggle">
          <button 
            :class="{ active: analyticsPeriod === 7 }" 
            @click="$emit('change-period', 7)"
          >7 jours</button>
          <button 
            :class="{ active: analyticsPeriod === 30 }" 
            @click="$emit('change-period', 30)"
          >30 jours</button>
        </div>
      </div>
      
      <!-- Summary Stats -->
      <div class="stats-grid">
        <div class="stat-card">
          <div class="stat-value">{{ analytics.total_views }}</div>
          <div class="stat-label">Vues totales</div>
        </div>
        <div class="stat-card">
          <div class="stat-value">{{ modelsCount }}</div>
          <div class="stat-label">Modèles actifs</div>
        </div>
        <div class="stat-card">
          <div class="stat-value">{{ collectionsCount }}</div>
          <div class="stat-label">Collections</div>
        </div>
      </div>
      
      <!-- Chart -->
      <div v-if="analytics.chart_data" class="chart-container">
        <h3>{{ $t('dashboard.stats.viewsPerDay') }}</h3>
        <div class="bar-chart">
          <div 
            v-for="(day, index) in analytics.chart_data" 
            :key="index" 
            class="bar-item"
          >
            <div 
              class="bar" 
              :style="{ height: `${getBarHeight(day.views)}%` }"
              :title="`${day.views} vues`"
            >
              <span v-if="day.views > 0" class="bar-value">{{ day.views }}</span>
            </div>
            <span class="bar-label">{{ day.label }}</span>
          </div>
        </div>
      </div>
      
      <!-- Model Breakdown -->
      <div v-if="analytics.model_breakdown && analytics.model_breakdown.length > 0" class="model-breakdown">
        <h3>{{ $t('dashboard.stats.viewsPerModel') }}</h3>
        <table class="breakdown-table">
          <thead>
            <tr>
              <th>{{ $t('dashboard.stats.table.model') }}</th>
              <th>{{ $t('dashboard.stats.table.views') }}</th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="item in analytics.model_breakdown" :key="item.model3d_id">
              <td>{{ item.model3d?.name || 'N/A' }}</td>
              <td class="views-cell">{{ item.views }}</td>
            </tr>
          </tbody>
        </table>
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

<style scoped>
/* Copied from dashboard/index.vue */
.dashboard-card {
  background: var(--glass-bg);
  backdrop-filter: blur(20px);
  border: 1px solid var(--glass-border);
  border-radius: 24px;
  padding: 30px;
}

.dashboard-card h2 {
  font-size: 20px;
  margin-top: 0;
  margin-bottom: 20px;
  border-bottom: 1px solid var(--glass-border);
  padding-bottom: 15px;
}

.card-header-flex {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 20px;
  border-bottom: 1px solid var(--glass-border);
  padding-bottom: 15px;
}

.card-header-flex h2 {
  margin: 0;
  border: none;
  padding: 0;
}

.premium-badge {
  background: linear-gradient(135deg, #6366f1, #4f46e5);
  color: white;
  padding: 4px 8px;
  border-radius: 6px;
  font-size: 10px;
  font-weight: 800;
  vertical-align: middle;
  margin-left: 8px;
  box-shadow: 0 2px 10px rgba(99, 102, 241, 0.4);
}

.stats-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
  gap: 20px;
  margin-bottom: 30px;
}

.stat-card {
  background: rgba(255, 255, 255, 0.05);
  border: 1px solid var(--glass-border);
  border-radius: 16px;
  padding: 20px;
  text-align: center;
}

.stat-value {
  font-size: 32px;
  font-weight: 700;
  color: #fff;
  margin-bottom: 4px;
}

.stat-label {
  color: var(--text-muted);
  font-size: 14px;
}

.period-toggle {
  display: flex;
  background: rgba(0, 0, 0, 0.2);
  padding: 4px;
  border-radius: 12px;
}

.period-toggle button {
  background: transparent;
  border: none;
  color: var(--text-muted);
  padding: 6px 12px;
  border-radius: 8px;
  font-size: 12px;
  font-weight: 600;
  cursor: pointer;
  transition: all 0.2s;
}

.period-toggle button.active {
  background: var(--glass-border);
  color: white;
  box-shadow: 0 2px 8px rgba(0, 0, 0, 0.2);
}

.chart-container {
  margin-top: 30px;
}

.bar-chart {
  display: flex;
  justify-content: space-between;
  align-items: flex-end;
  height: 200px;
  padding-top: 30px;
  gap: 8px;
}

.bar-item {
  display: flex;
  flex-direction: column;
  align-items: center;
  flex: 1;
  height: 100%;
  justify-content: flex-end;
}

.bar {
  width: 100%;
  max-width: 30px;
  background: linear-gradient(to top, var(--primary), #8b5cf6);
  border-radius: 4px 4px 0 0;
  position: relative;
  min-height: 4px;
  transition: height 0.5s ease;
  opacity: 0.8;
}

.bar:hover {
  opacity: 1;
}

.bar-value {
  position: absolute;
  top: -25px;
  left: 50%;
  transform: translateX(-50%);
  font-size: 12px;
  color: white;
  background: rgba(0, 0, 0, 0.5);
  padding: 2px 6px;
  border-radius: 4px;
}

.bar-label {
  margin-top: 8px;
  font-size: 10px;
  color: var(--text-muted);
  text-align: center;
}

.model-breakdown {
  margin-top: 30px;
  border-top: 1px solid var(--glass-border);
  padding-top: 20px;
}

.breakdown-table {
  width: 100%;
  border-collapse: collapse;
}

.breakdown-table th {
  text-align: left;
  padding: 10px;
  font-size: 12px;
  color: var(--text-muted);
  font-weight: 500;
}

.breakdown-table td {
  padding: 12px 10px;
  border-bottom: 1px solid rgba(255, 255, 255, 0.05);
  font-size: 14px;
}

.breakdown-table tr:last-child td {
  border-bottom: none;
}

.views-cell {
  font-weight: 600;
  color: var(--primary);
}
</style>
