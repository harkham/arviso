<template>
  <div class="showroom-wrapper-list" :style="{ '--theme-color': themeColor }">
    <!-- Sidebar Header (Desktop) or Top Header (Mobile) -->
    <header class="sidebar">
      <div class="brand">
        <img 
          v-if="showroom.company.logo" 
          :src="`/storage/${showroom.company.logo}`" 
          class="logo" 
          alt="Logo"
        />
        <h1>{{ showroom.company.name }}</h1>
        <p>{{ showroom.company.description }}</p>
      </div>
      
      <nav class="collections-nav">
        <h3>{{ $t('dashboard.stats.collections') }}</h3>
        <button 
          class="nav-item" 
          :class="{ active: selectedCollection === null }" 
          @click="selectedCollection = null"
        >
          {{ $t('common.all') }}
        </button>
        <button 
          v-for="col in showroom.collections" 
          :key="col.id"
          class="nav-item"
          :class="{ active: selectedCollection === col.id }"
          @click="selectedCollection = col.id"
        >
          {{ col.name }}
        </button>
      </nav>
      
      <div class="sidebar-footer">
        Powered by ARVISO
      </div>
    </header>

    <!-- Main List Content -->
    <main class="list-content">
      <div class="list-header">
        <h2>Catalogue</h2>
        <div class="count">{{ filteredModels.length }} produits</div>
      </div>

      <div class="products-list">
        <div 
          v-for="model in filteredModels" 
          :key="model.id" 
          class="product-row"
          @click="openDetail(model)"
        >
          <div class="row-image">
            <img 
               v-if="model.images && model.images.find((i:any) => i.is_thumbnail)" 
               :src="`/storage/${model.images.find((i:any) => i.is_thumbnail).file_path}`" 
               alt="" 
            />
            <img 
               v-else-if="model.images && model.images.length > 0" 
               :src="`/storage/${model.images[0].file_path}`" 
               alt="" 
            />
            <img 
               v-else
               :src="`/storage/${model.file_path.replace('.glb', '.png')}`" 
               onerror="this.style.display='none'" 
               alt="" 
            />
            
            <!-- Fallback to model-viewer thumbnail logic if real thumb exists -->
            <ClientOnly v-if="!model.images || model.images.length === 0">
               <model-viewer 
                :src="`/storage/${model.file_path}`"
                disable-zoom
                interaction-prompt="none"
                auto-rotate
                class="row-viewer"
              ></model-viewer>
            </ClientOnly>
          </div>
          <div class="row-info">
            <h3>{{ model.name }}</h3>
            <p>{{ model.description }}</p>
          </div>
          <div class="row-meta">
            <span class="category-badge" v-if="model.category">{{ model.category }}</span>
            <span class="status-dot" :class="model.status"></span>
          </div>
          <div class="row-price">
            {{ formatPrice(model.price, model.currency) }}
          </div>
          <div class="row-action">
            <button class="btn-view">Voir</button>
          </div>
        </div>
      </div>
    </main>
  </div>
</template>

<script setup lang="ts">
import { ref, computed } from 'vue'

const props = defineProps<{
  showroom: any
  slug: string
}>()

const selectedCollection = ref<number | null>(null)
const themeColor = computed(() => props.showroom?.company?.theme_color || '#6366f1')

const filteredModels = computed(() => {
  if (!props.showroom?.models) return []
  let models = props.showroom.models
  if (selectedCollection.value !== null) {
    models = models.filter((m: any) => m.collection_id === selectedCollection.value)
  }
  return models
})

const formatPrice = (price: any, currency: string) => {
  if (!price) return '-'
  return new Intl.NumberFormat('fr-FR', { style: 'currency', currency: currency || 'EUR' }).format(price)
}

const openDetail = (model: any) => {
  // Emit event or duplicate modal logic. 
  // For brevity, assuming simple alert or we'd duplicate the Modal logic here.
  alert('Détails: ' + model.name)
}
</script>

<style scoped>
.showroom-wrapper-list {
  display: flex;
  min-height: 100vh;
  background: #f8fafc;
  color: #1e293b;
  font-family: 'Inter', sans-serif;
}

.sidebar {
  width: 300px;
  background: white;
  border-right: 1px solid #e2e8f0;
  padding: 40px 30px;
  display: flex;
  flex-direction: column;
  position: fixed;
  height: 100vh;
}

.brand { margin-bottom: 40px; }
.logo { width: 60px; height: 60px; border-radius: 12px; margin-bottom: 20px; }
.brand h1 { font-size: 24px; font-weight: 700; margin: 0 0 8px 0; }
.brand p { color: #64748b; font-size: 14px; }

.collections-nav h3 {
  font-size: 12px;
  text-transform: uppercase;
  color: #94a3b8;
  letter-spacing: 1px;
  margin-bottom: 16px;
}

.nav-item {
  display: block;
  width: 100%;
  text-align: left;
  padding: 10px 16px;
  margin-bottom: 4px;
  border-radius: 8px;
  border: none;
  background: transparent;
  color: #475569;
  cursor: pointer;
  font-weight: 500;
  transition: all 0.2s;
}

.nav-item:hover { background: #f1f5f9; }
.nav-item.active { background: var(--theme-color); color: white; }

.sidebar-footer { margin-top: auto; font-size: 12px; color: #cbd5e1; }

.list-content {
  flex: 1;
  margin-left: 300px;
  padding: 40px 60px;
}

.list-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 40px;
}

.count { color: #64748b; font-weight: 500; }

.products-list {
  display: flex;
  flex-direction: column;
  gap: 16px;
}

.product-row {
  display: flex;
  align-items: center;
  background: white;
  padding: 16px;
  border-radius: 12px;
  border: 1px solid #e2e8f0;
  gap: 24px;
  transition: all 0.2s;
  cursor: pointer;
}

.product-row:hover {
  transform: translateX(4px);
  border-color: var(--theme-color);
  box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1);
}

.row-image {
  width: 80px;
  height: 80px;
  background: #f1f5f9;
  border-radius: 8px;
  overflow: hidden;
}

.row-viewer { width: 100%; height: 100%; }

.row-info { flex: 2; }
.row-info h3 { margin: 0 0 4px 0; font-size: 16px; }
.row-info p { margin: 0; color: #64748b; font-size: 14px; }

.row-meta { flex: 1; display: flex; gap: 8px; align-items: center; }
.category-badge {
  background: #f1f5f9;
  padding: 4px 8px;
  border-radius: 6px;
  font-size: 12px;
  color: #475569;
}

.row-price {
  flex: 1;
  font-weight: 700;
  color: #1e293b;
  text-align: right;
}

.btn-view {
  padding: 8px 16px;
  border: 1px solid #e2e8f0;
  background: white;
  border-radius: 8px;
  cursor: pointer;
  font-size: 14px;
}

@media (max-width: 900px) {
  .showroom-wrapper-list { flex-direction: column; }
  .sidebar { width: 100%; height: auto; position: relative; border-right: none; border-bottom: 1px solid #e2e8f0; }
  .list-content { margin-left: 0; padding: 20px; }
}
</style>
