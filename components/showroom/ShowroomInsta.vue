<template>
  <div class="showroom-wrapper" :style="{ '--theme-color': themeColor }">
    <!-- Instagram-style Header -->
    <header class="insta-header">
      <div class="header-inner">
        <h1 class="Insta-logo">{{ showroom.company.name }}</h1>
        <div class="header-actions">
           <button class="icon-btn" @click="showContactForm = true">
             <span class="icon">✉️</span>
           </button>
        </div>
      </div>
    </header>

    <!-- Bio / Profile Section -->
    <div class="profile-section">
      <div class="profile-pic">
        <img v-if="showroom.company.logo" :src="`/storage/${showroom.company.logo}`" alt="Logo" />
        <div v-else class="pic-placeholder">{{ showroom.company.name.charAt(0) }}</div>
      </div>
      <div class="profile-info">
        <div class="profile-stats">
          <div class="stat">
            <span class="stat-val">{{ filteredModels.length }}</span>
            <span class="stat-label">Products</span>
          </div>
          <div class="stat">
            <span class="stat-val">10k</span>
            <span class="stat-label">Views</span>
          </div>
        </div>
        <h2 class="profile-name">{{ showroom.company.name }}</h2>
        <p class="profile-bio">{{ showroom.company.description }}</p>
        <a :href="showroom.company.website" target="_blank" class="profile-link" v-if="showroom.company.website">{{ showroom.company.website }}</a>
      </div>
    </div>

    <!-- Stories / Highlights (Categories) -->
    <div class="stories-scroll">
      <div class="story-item" @click="selectedCategory = null">
        <div class="story-ring" :class="{ active: !selectedCategory }">
           <div class="story-circle">ALL</div>
        </div>
        <span class="story-label">All</span>
      </div>
      <div 
        v-for="cat in categories" 
        :key="cat" 
        class="story-item"
        @click="selectedCategory = cat"
      >
        <div class="story-ring" :class="{ active: selectedCategory === cat }">
           <div class="story-circle">{{ cat.substring(0,2).toUpperCase() }}</div>
        </div>
        <span class="story-label">{{ cat }}</span>
      </div>
    </div>

    <!-- Grid / Feed -->
    <main class="feed-grid">
      <div 
        v-for="model in filteredModels" 
        :key="model.id" 
        class="feed-item"
        @click="openDetail(model)"
      >
        <div class="feed-visual">
          <ClientOnly>
            <model-viewer
              :src="`/storage/${model.file_path}`"
              disable-zoom
              auto-rotate
              interaction-prompt="none"
              class="feed-viewer"
            ></model-viewer>
          </ClientOnly>
          <div class="feed-overlay">
            <span>👁️ View</span>
          </div>
        </div>
      </div>
    </main>

    <!-- Post Modal -->
    <div v-if="selectedModel" class="modal-overlay" @click.self="selectedModel = null">
      <div class="post-modal">
        <div class="post-header">
           <div class="post-user">
             <img v-if="showroom.company.logo" :src="`/storage/${showroom.company.logo}`" class="post-avatar" />
             <span class="post-username">{{ showroom.company.name }}</span>
           </div>
           <button class="btn-more" @click="selectedModel = null">✕</button>
        </div>
        
        <div class="post-content">
          <div v-if="hasMedia" class="media-carousel">
            <!-- Navigation -->
            <button v-if="mediaList.length > 1" class="nav-btn prev" @click="prevSlide">‹</button>
            <button v-if="mediaList.length > 1" class="nav-btn next" @click="nextSlide">›</button>
            
            <!-- Slides -->
            <div class="slide-container" :style="{ transform: `translateX(-${currentSlide * 100}%)` }">
              <div v-for="(item, idx) in mediaList" :key="idx" class="slide-item">
                <img v-if="item.type === 'image'" :src="item.url" class="slide-image" />
                <ClientOnly v-else-if="item.type === '3d'">
                  <model-viewer 
                    :src="`/storage/${selectedModel.file_path}`"
                    ar
                    ar-modes="webxr scene-viewer quick-look" 
                    camera-controls 
                    auto-rotate
                    class="post-viewer"
                  >
                  >
                    <button slot="ar-button" class="ar-button-premium">
                      <IconAR class="ar-icon" />
                      AR View
                    </button>
                  </model-viewer>
                </ClientOnly>
              </div>
            </div>
            
            <!-- Dots -->
            <div class="carousel-dots" v-if="mediaList.length > 1">
              <span 
                v-for="(item, idx) in mediaList" 
                :key="idx" 
                class="dot" 
                :class="{ active: currentSlide === idx }"
                @click="currentSlide = idx"
              ></span>
            </div>
          </div>
          
          <ClientOnly v-else>
            <model-viewer 
              :src="`/storage/${selectedModel.file_path}`"
              ar
              ar-modes="webxr scene-viewer quick-look" 
              camera-controls 
              auto-rotate
              class="post-viewer"
            >
            >
              <button slot="ar-button" class="ar-button-premium">
                <IconAR class="ar-icon" />
                AR View
              </button>
            </model-viewer>
          </ClientOnly>
        </div>

        <div class="post-footer">
          <div class="action-bar">
            <span class="action-icon">❤️</span>
            <span class="action-icon">💬</span>
            <span class="action-icon">🚀</span>
          </div>
          <p class="post-likes">Liked by <strong>you</strong> and <strong>others</strong></p>
          <p class="post-caption">
            <strong>{{ showroom.company.name }}</strong> {{ selectedModel.description }}
          </p>
          <p class="post-price" v-if="selectedModel.price">{{ formatPrice(selectedModel.price, selectedModel.currency) }}</p>
        </div>
      </div>
    </div>
    
    <!-- Contact Modal -->
    <div v-if="showContactForm" class="modal-overlay" @click.self="showContactForm = false">
      <div class="contact-modal">
        <h3>Direct Message</h3>
        <textarea rows="4" placeholder="Message..."></textarea>
        <button class="btn-send">Send</button>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, computed } from 'vue'
import IconAR from '~/components/icons/IconAR.vue'

const props = defineProps<{ showroom: any, slug: string }>()
const themeColor = computed(() => props.showroom?.company?.theme_color || '#6366f1')

const selectedCategory = ref<string | null>(null)
const selectedModel = ref<any>(null)
const showContactForm = ref(false)
const currentSlide = ref(0) // New state for carousel

const hasMedia = computed(() => {
  return selectedModel.value && (selectedModel.value.images?.length > 0)
})

const mediaList = computed(() => {
  if (!selectedModel.value) return []
  const list: Array<{type: 'image', url: string} | {type: '3d'}> = []
  
  // Images first
  if (selectedModel.value.images && selectedModel.value.images.length > 0) {
    // Sort thumbnail first if needed, or keeping stored order
    selectedModel.value.images.forEach((img: any) => {
      // Use relative path for consistency
      const url = img.file_path.startsWith('http') ? img.url : `/storage/${img.file_path}`
      list.push({ type: 'image', url: url })
    })
  } else {
     // If no images, maybe we want to show thumbnail logic? 
     // But model-viewer handles the 3D.
  }

  // 3D Model last (or first if preferred, but user asked for photos)
  list.push({ type: '3d' })
  
  return list
})

const nextSlide = () => {
  if (currentSlide.value < mediaList.value.length - 1) {
    currentSlide.value++
  } else {
    currentSlide.value = 0
  }
}

const prevSlide = () => {
  if (currentSlide.value > 0) {
    currentSlide.value--
  } else {
    currentSlide.value = mediaList.value.length - 1
  }
}


const allModels = computed(() => props.showroom?.models || [])

const categories = computed(() => {
  const cats = new Set(allModels.value.map((m: any) => m.category).filter(Boolean))
  return Array.from(cats) as string[]
})

const filteredModels = computed(() => {
  if (!selectedCategory.value) return allModels.value
  return allModels.value.filter((m: any) => m.category === selectedCategory.value)
})

const formatPrice = (price: any, currency: string) => {
  if (!price) return ''
  return new Intl.NumberFormat('fr-FR', { style: 'currency', currency: currency || 'EUR' }).format(price)
}

const openDetail = (model: any) => { 
  selectedModel.value = model
  currentSlide.value = 0
}
</script>

<style scoped>
.showroom-wrapper {
  background: black;
  color: white;
  min-height: 100vh;
  font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
  max-width: 600px; /* Mobile first constrained width for desktop centering */
  margin: 0 auto;
  border-left: 1px solid #333;
  border-right: 1px solid #333;
}

.insta-header {
  position: sticky; top: 0; z-index: 20; background: black; border-bottom: 1px solid #333;
  padding: 10px 16px;
}
.header-inner { display: flex; justify-content: space-between; align-items: center; }
.Insta-logo { font-family: 'Billabong', cursive; font-size: 28px; margin: 0; } /* Mocking the font style */
.icon-btn { background: none; border: none; font-size: 24px; cursor: pointer; }

/* Profile */
.profile-section { padding: 20px 16px; display: grid; grid-template-columns: 80px 1fr; gap: 20px; }
.profile-pic { width: 80px; height: 80px; border-radius: 50%; overflow: hidden; border: 1px solid #333; }
.profile-pic img { width: 100%; height: 100%; object-fit: cover; }
.pic-placeholder { width: 100%; height: 100%; background: #333; display: flex; align-items: center; justify-content: center; font-size: 30px; font-weight: 700; color: #666; }

.profile-stats { display: flex; gap: 20px; margin-bottom: 10px; }
.stat { display: flex; flex-direction: column; align-items: center; }
.stat-val { font-weight: 700; font-size: 16px; }
.stat-label { font-size: 12px; color: #aaa; }

.profile-name { font-size: 14px; font-weight: 700; margin: 0; }
.profile-bio { font-size: 14px; margin: 4px 0; line-height: 1.4; color: #eee; }
.profile-link { font-size: 14px; color: #e0f1ff; text-decoration: none; font-weight: 600; }

/* Stories */
.stories-scroll {
  display: flex; gap: 15px; overflow-x: auto; padding: 10px 16px; border-bottom: 1px solid #333;
  scrollbar-width: none;
}
.stories-scroll::-webkit-scrollbar { display: none; }

.story-item { display: flex; flex-direction: column; align-items: center; gap: 5px; cursor: pointer; }
.story-ring {
  padding: 3px; border-radius: 50%; border: 2px solid #555;
}
.story-ring.active { border-color: #e1306c; } /* Insta pink/orange */
.story-circle {
  width: 56px; height: 56px; background: #222; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 12px; font-weight: 700; color: white;
}
.story-label { font-size: 11px; color: #aaa; }

/* Feed */
.feed-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 2px; }
.feed-item { aspect-ratio: 1; background: #222; position: relative; cursor: pointer; }
.feed-visual { width: 100%; height: 100%; position: relative; }
.feed-viewer { width: 100%; height: 100%; pointer-events: none; }
.feed-overlay {
  position: absolute; inset: 0; background: rgba(0,0,0,0.3); display: flex; align-items: center; justify-content: center; opacity: 0; transition: opacity 0.2s;
}
.feed-item:hover .feed-overlay { opacity: 1; }

/* Post Modal */
.modal-overlay { position: fixed; inset: 0; background: rgba(0,0,0,0.8); z-index: 100; display: flex; align-items: center; justify-content: center; }
.post-modal { background: black; width: 100%; max-width: 500px; height: 80vh; border-radius: 12px; display: flex; flex-direction: column; overflow: hidden; border: 1px solid #333; }

.post-header { padding: 10px; display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #333; }
.post-user { display: flex; align-items: center; gap: 10px; }
.post-avatar { width: 32px; height: 32px; border-radius: 50%; }
.post-username { font-weight: 600; font-size: 14px; }
.btn-more { background: none; border: none; color: white; font-size: 20px; cursor: pointer; }

.post-content { flex: 1; background: #111; }
.post-viewer { width: 100%; height: 100%; }

.post-footer { padding: 12px; background: black; }
.action-bar { display: flex; gap: 16px; margin-bottom: 10px; }
.action-icon { font-size: 24px; cursor: pointer; }
.post-likes { margin: 0 0 8px 0; font-size: 14px; }
.post-caption { margin: 0 0 8px 0; font-size: 14px; }
.post-price { color: #aaa; font-size: 12px; margin: 0; }

.ar-button-premium {
  position: absolute; bottom: 20px; left: 50%; transform: translateX(-50%);
  padding: 10px 20px; background: white; color: black; border: none; border-radius: 20px; font-weight: 700; cursor: pointer;
  display: flex; align-items: center; gap: 8px; box-shadow: 0 4px 10px rgba(0,0,0,0.3);
}

.ar-button-premium:hover { transform: translateX(-50%) scale(1.05); }

.ar-icon { width: 18px; height: 18px; color: #e1306c; }

/* Carousel Styles */
.media-carousel {
  position: relative;
  width: 100%;
  height: 100%;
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
  background: #000;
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
  background: rgba(255,255,255,0.2);
  border: none;
  color: white;
  font-size: 24px;
  width: 32px;
  height: 32px;
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  cursor: pointer;
  z-index: 10;
}

.nav-btn.prev { left: 10px; }
.nav-btn.next { right: 10px; }

.carousel-dots {
  position: absolute;
  bottom: 10px;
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
  background: rgba(255,255,255,0.4);
  cursor: pointer;
}

.dot.active {
  background: white;
}

/* Contact Modal */
.contact-modal { background: #222; padding: 20px; border-radius: 12px; width: 300px; }
.contact-modal textarea { width: 100%; background: #333; border: none; color: white; padding: 10px; margin: 10px 0; border-radius: 6px; }
.btn-send { width: 100%; padding: 10px; background: #0095f6; color: white; border: none; border-radius: 6px; font-weight: 600; cursor: pointer; }

</style>
