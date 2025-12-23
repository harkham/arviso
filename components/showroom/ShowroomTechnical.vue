<template>
  <div class="showroom-wrapper" :style="{ '--theme-color': themeColor }">
    <!-- Sidebar Header -->
    <aside class="sidebar">
      <div class="sidebar-header">
        <img v-if="showroom.company.logo" :src="`/storage/${showroom.company.logo}`" alt="Logo" class="company-logo" />
        <h1 v-else>{{ showroom.company.name }}</h1>
        <p class="company-desc">{{ showroom.company.description }}</p>
      </div>

      <nav class="category-nav">
        <h3>{{ $t('dashboard.tabs.categories') || 'Technologies' }}</h3>
        <ul>
          <li :class="{ active: !selectedCategory }" @click="selectedCategory = null">All</li>
          <li 
            v-for="cat in categories" 
            :key="cat"
            :class="{ active: selectedCategory === cat }"
            @click="selectedCategory = cat"
          >
            {{ cat }}
          </li>
        </ul>
      </nav>

      <div class="sidebar-footer">
        <button class="btn-download-catalog">
          📄 {{ $t('showroom.public.downloadCatalog') || 'Download Catalog' }}
        </button>
        <button v-if="!showContactForm" @click="showContactForm = true" class="btn-contact-tech">
          ✉️ {{ $t('showroom.public.contact.title') || 'Contact Sales' }}
        </button>
      </div>
    </aside>

    <!-- Main Content: Dense List -->
    <main class="main-content">
      <div class="toolbar">
        <div class="search-box">
          <span class="icon">🔍</span>
          <input v-model="searchQuery" :placeholder="$t('common.search') || 'Search reference, name...'" />
        </div>
        <div class="view-toggle">
          <span>{{ filteredModels.length }} items</span>
        </div>
      </div>

      <div class="tech-table-container">
        <table class="tech-table">
          <thead>
            <tr>
              <th>Preview</th>
              <th>Name / Reference</th>
              <th>Status</th>
              <th>Specs</th>
              <th>Price</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="model in filteredModels" :key="model.id" @click="activeModel = model" :class="{ selected: activeModel?.id === model.id }">
              <td class="col-preview">
                <div class="mini-thumb">
                  <img 
                     v-if="model.images && model.images.find((i:any) => i.is_thumbnail)" 
                     :src="`/storage/${model.images.find((i:any) => i.is_thumbnail).file_path}`" 
                     class="thumb-image"
                     alt="" 
                  />
                  <img 
                     v-else-if="model.images && model.images.length > 0" 
                     :src="`/storage/${model.images[0].file_path}`" 
                     class="thumb-image"
                     alt="" 
                  />
                  <ClientOnly v-else>
                    <model-viewer
                      :src="`/storage/${model.file_path}`"
                      disable-zoom
                      auto-rotate
                      class="table-viewer"
                    ></model-viewer>
                  </ClientOnly>
                </div>
              </td>
              <td class="col-name">
                <div class="name-wrapper">
                  <strong>{{ model.name }}</strong>
                  <span class="ref-code">REF-{{ model.id.toString().substring(0,6).toUpperCase() }}</span>
                </div>
              </td>
              <td class="col-status">
                <span class="status-badge" :class="model.status || 'available'">
                  {{ model.status || 'Available' }}
                </span>
              </td>
              <td class="col-specs">
                <div class="specs-preview" v-if="model.specifications">
                  <span v-for="(val, key) in Object.entries(model.specifications || {}).slice(0,2)" :key="key">
                    {{ key }}: {{ val }}
                  </span>
                </div>
              </td>
              <td class="col-price">
                {{ formatPrice(model.price, model.currency) }}
              </td>
              <td class="col-action">
                <button class="btn-inspect">Inspect ➡️</button>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </main>

    <!-- Detailed Sidebar (Slide-over) -->
    <transition name="slide">
      <div class="detail-panel" v-if="activeModel">
        <button class="btn-close-panel" @click="activeModel = null">✕</button>
        
        <div class="panel-viewer">
          <div v-if="hasMedia" class="media-carousel">
            <button v-if="mediaList.length > 1" class="nav-btn prev" @click="prevSlide">‹</button>
            <button v-if="mediaList.length > 1" class="nav-btn next" @click="nextSlide">›</button>
            
            <div class="slide-container" :style="{ transform: `translateX(-${currentSlide * 100}%)` }">
              <div v-for="(item, idx) in mediaList" :key="idx" class="slide-item">
                <img v-if="item.type === 'image'" :src="item.url" class="slide-image" />
                <ClientOnly v-else-if="item.type === '3d'">
                   <model-viewer 
                     :src="`/storage/${activeModel.file_path}`"
                     ar
                     ar-modes="webxr scene-viewer quick-look" 
                     camera-controls 
                     auto-rotate
                     class="panel-model-viewer"
                   ></model-viewer>
                </ClientOnly>
              </div>
            </div>
            
            <div class="carousel-dots" v-if="mediaList.length > 1">
              <span v-for="(item, idx) in mediaList" :key="idx" class="dot" :class="{ active: currentSlide === idx }" @click="currentSlide = idx"></span>
            </div>
          </div>

          <ClientOnly v-else>
             <model-viewer 
               :src="`/storage/${activeModel.file_path}`"
               ar
               ar-modes="webxr scene-viewer quick-look" 
               camera-controls 
               auto-rotate
               class="panel-model-viewer"
             ></model-viewer>
           </ClientOnly>
        </div>

        <div class="panel-content">
          <h2>{{ activeModel.name }}</h2>
          <div class="panel-meta">
            <span class="ref-code-large">REF-{{ activeModel.id.toString().substring(0,8).toUpperCase() }}</span>
            <span class="price-large">{{ formatPrice(activeModel.price, activeModel.currency) }}</span>
          </div>

          <div class="panel-section">
            <h3>Description</h3>
            <p>{{ activeModel.description }}</p>
          </div>

          <div class="panel-section" v-if="activeModel.specifications">
            <h3>Technical Specifications</h3>
            <table class="specs-table-detail">
              <tr v-for="(val, key) in activeModel.specifications" :key="key">
                <td>{{ key }}</td>
                <td><strong>{{ val }}</strong></td>
              </tr>
            </table>
          </div>

          <div class="panel-actions">
            <button class="btn-primary-panel">📄 Download Spec Sheet</button>
            <button class="btn-secondary-panel" @click="showContactForm = true">Request Quote</button>
          </div>
        </div>
      </div>
    </transition>
    
    <!-- Contact Modal Overlay -->
    <div v-if="showContactForm" class="modal-overlay" @click.self="showContactForm = false">
      <div class="contact-modal">
        <h3>Contact Sales</h3>
        <!-- Form inputs... -->
        <button @click="showContactForm = false">Close</button>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, computed } from 'vue'

const props = defineProps<{ showroom: any, slug: string }>()
const themeColor = computed(() => props.showroom?.company?.theme_color || '#6366f1')

const searchQuery = ref('')
const selectedCategory = ref<string | null>(null)
const activeModel = ref<any>(null)
const showContactForm = ref(false)
const currentSlide = ref(0)

const hasMedia = computed(() => {
  return activeModel.value && (activeModel.value.images?.length > 0)
})

const mediaList = computed(() => {
  if (!activeModel.value) return []
  const list: Array<{type: 'image', url: string} | {type: '3d'}> = []
  
  if (activeModel.value.images && activeModel.value.images.length > 0) {
    activeModel.value.images.forEach((img: any) => {
      const url = img.file_path.startsWith('http') ? img.url : `/storage/${img.file_path}`
      list.push({ type: 'image', url: url })
    })
  }

  list.push({ type: '3d' })
  return list
})

const nextSlide = () => {
  if (currentSlide.value < mediaList.value.length - 1) currentSlide.value++
  else currentSlide.value = 0
}

const prevSlide = () => {
  if (currentSlide.value > 0) currentSlide.value--
  else currentSlide.value = mediaList.value.length - 1
}

const allModels = computed(() => props.showroom?.models || [])

const categories = computed(() => {
  const cats = new Set(allModels.value.map((m: any) => m.category).filter(Boolean))
  return Array.from(cats) as string[]
})

const filteredModels = computed(() => {
  return allModels.value.filter((m: any) => {
    const matchesSearch = !searchQuery.value || m.name.toLowerCase().includes(searchQuery.value.toLowerCase())
    const matchesCat = !selectedCategory.value || m.category === selectedCategory.value
    return matchesSearch && matchesCat
  })
})

const formatPrice = (price: any, currency: string) => {
  if (!price) return '-'
  return new Intl.NumberFormat('fr-FR', { style: 'currency', currency: currency || 'EUR' }).format(price)
}
</script>

<style scoped>
.showroom-wrapper {
  display: flex;
  height: 100vh;
  background: #f8fafc;
  color: #334155;
  font-family: 'Roboto', sans-serif;
  overflow: hidden;
}

/* Sidebar */
.sidebar {
  width: 280px;
  background: #fff;
  border-right: 1px solid #e2e8f0;
  display: flex;
  flex-direction: column;
  padding: 30px;
  z-index: 10;
}

.company-logo { width: 100%; max-width: 150px; margin-bottom: 20px; }
.company-desc { font-size: 14px; color: #64748b; margin-bottom: 40px; }

.category-nav h3 {
  font-size: 12px; text-transform: uppercase; color: #94a3b8; margin-bottom: 10px; font-weight: 700;
}

.category-nav ul { list-style: none; padding: 0; }
.category-nav li {
  padding: 10px; cursor: pointer; border-radius: 6px; color: #475569; font-weight: 500;
}
.category-nav li:hover { background: #f1f5f9; }
.category-nav li.active { background: #eff6ff; color: var(--theme-color); font-weight: 700; }

.sidebar-footer { margin-top: auto; display: flex; flex-direction: column; gap: 10px; }
.btn-download-catalog, .btn-contact-tech {
  width: 100%; padding: 12px; border-radius: 6px; border: 1px solid #e2e8f0; background: white; cursor: pointer; font-weight: 600;
}
.btn-contact-tech { background: var(--theme-color); color: white; border: none; }

/* Main */
.main-content { flex: 1; display: flex; flex-direction: column; background: #f8fafc; }

.toolbar {
  padding: 20px 40px; background: white; border-bottom: 1px solid #e2e8f0; display: flex; justify-content: space-between; align-items: center;
}
.search-box {
  background: #f1f5f9; padding: 10px 20px; border-radius: 30px; width: 400px; display: flex; gap: 10px; align-items: center;
}
.search-box input { border: none; background: transparent; outline: none; width: 100%; }

.tech-table-container { flex: 1; overflow-y: auto; padding: 20px 40px; }
.tech-table { width: 100%; border-collapse: collapse; }
.tech-table th { text-align: left; padding: 15px; color: #94a3b8; font-size: 12px; text-transform: uppercase; border-bottom: 2px solid #e2e8f0; }
.tech-table td { padding: 15px; border-bottom: 1px solid #e2e8f0; vertical-align: middle; }
.tech-table tr:hover { background: white; cursor: pointer; }
.tech-table tr.selected { background: #eff6ff; border-left: 4px solid var(--theme-color); }

.mini-thumb { width: 60px; height: 60px; background: #f1f5f9; border-radius: 8px; }
.table-viewer { width: 100%; height: 100%; pointer-events: none; }

.name-wrapper { display: flex; flex-direction: column; }
.ref-code { font-size: 12px; color: #94a3b8; font-family: monospace; }

.status-badge { font-size: 12px; padding: 4px 8px; border-radius: 4px; background: #dcfce7; color: #166534; text-transform: uppercase; font-weight: 700; }
.status-badge.out_of_stock { background: #fee2e2; color: #991b1b; }

.btn-inspect { background: transparent; border: 1px solid #cbd5e1; padding: 6px 12px; border-radius: 4px; cursor: pointer; font-size: 12px; }

/* Detail Panel */
.detail-panel {
  width: 400px; background: white; border-left: 1px solid #e2e8f0; display: flex; flex-direction: column;
  position: relative; box-shadow: -10px 0 30px rgba(0,0,0,0.05);
}
.btn-close-panel { position: absolute; top: 10px; right: 10px; background: transparent; border: none; font-size: 20px; cursor: pointer; z-index: 10; }

.panel-viewer { height: 300px; background: #f8fafc; }
.panel-model-viewer { width: 100%; height: 100%; }

.panel-content { padding: 30px; overflow-y: auto; flex: 1; }
.panel-meta { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; border-bottom: 1px solid #e2e8f0; padding-bottom: 20px; }
.ref-code-large { font-family: monospace; color: #64748b; font-size: 16px; }
.price-large { font-size: 24px; font-weight: 700; color: #0f172a; }

.specs-table-detail { width: 100%; margin-top: 10px; font-size: 14px; }
.specs-table-detail td { padding: 8px 0; border-bottom: 1px solid #f1f5f9; }

.panel-actions { margin-top: 30px; display: flex; flex-direction: column; gap: 10px; }
.btn-primary-panel { padding: 12px; background: #0f172a; color: white; border: none; border-radius: 6px; cursor: pointer; }
.btn-secondary-panel { padding: 12px; background: white; border: 1px solid #0f172a; color: #0f172a; border-radius: 6px; cursor: pointer; }

/* Transitions */
.slide-enter-active, .slide-leave-active { transition: transform 0.3s ease; }
.slide-enter-from, .slide-leave-to { transform: translateX(100%); }

@media (max-width: 1000px) {
  .showroom-wrapper { flex-direction: column; height: auto; min-height: 100vh; }
  .sidebar { width: 100%; height: auto; border-right: none; border-bottom: 1px solid #e2e8f0; }
  .detail-panel { position: fixed; top: 0; right: 0; bottom: 0; z-index: 100; width: 100%; max-width: 400px; }
}

.thumb-image {
  width: 100%;
  height: 100%;
  object-fit: cover;
  border-radius: 8px;
}

/* Carousel Styles */
.media-carousel {
  width: 100%;
  height: 100%;
  position: relative;
}

.slide-container {
  display: flex;
  width: 100%;
  height: 100%;
  transition: transform 0.3s ease;
}

.slide-item {
  min-width: 100%;
  height: 100%;
  display: flex;
  align-items: center;
  justify-content: center;
}

.slide-image {
  width: 100%;
  height: 100%;
  object-fit: contain;
}

.nav-btn {
  position: absolute;
  top: 50%;
  transform: translateY(-50%);
  background: rgba(0,0,0,0.2);
  border: none;
  color: white;
  font-size: 20px;
  width: 32px;
  height: 32px;
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  cursor: pointer;
  z-index: 10;
  transition: all 0.2s;
}

.nav-btn:hover { background: black; }
.nav-btn.prev { left: 10px; }
.nav-btn.next { right: 10px; }

.carousel-dots {
  position: absolute;
  bottom: 15px;
  left: 0;
  right: 0;
  display: flex;
  justify-content: center;
  gap: 6px;
  z-index: 10;
}

.dot {
  width: 6px;
  height: 6px;
  border-radius: 50%;
  background: rgba(0,0,0,0.2);
  cursor: pointer;
  transition: all 0.2s;
}

.dot.active {
  background: var(--theme-color);
  transform: scale(1.2);
}
</style>
