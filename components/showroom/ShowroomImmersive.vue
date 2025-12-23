<template>
  <div class="showroom-wrapper" :style="{ '--theme-color': themeColor }">
    <!-- Header -->
    <header class="showroom-header">
      <div v-if="showroom.company.logo" class="logo-area">
        <img :src="`/storage/${showroom.company.logo}`" alt="Logo" class="company-logo" />
      </div>
      <h1 v-else class="company-name">{{ showroom.company.name }}</h1>
    </header>

    <!-- Immersive Scene -->
    <div class="immersive-scene">
      <div class="podium-container">
        <!-- Main Stage -->
        <div class="main-stage">
          <div class="spotlight"></div>
          <div class="stage-floor"></div>
          
          <div class="active-model-display" v-if="activeModel">
            <ClientOnly>
              <model-viewer
                :src="`/storage/${activeModel.file_path}`"
                camera-controls
                auto-rotate
                shadow-intensity="1.5"
                shadow-softness="1"
                exposure="1.2"
                camera-orbit="45deg 75deg 3m"
                class="stage-viewer"
              ></model-viewer>
            </ClientOnly>
          </div>
          
          <div class="model-info-floating" v-if="activeModel">
            <h1>{{ activeModel.name }}</h1>
            <p>{{ activeModel.description }}</p>
            <div class="price-pill" v-if="activeModel.price">{{ formatPrice(activeModel.price, activeModel.currency) }}</div>
            <button class="btn-ar" @click="openAR(activeModel)">🧊 View in AR</button>
          </div>
        </div>

        <!-- Carousel/Selector at bottom -->
        <div class="model-selector">
          <div 
            v-for="model in filteredModels" 
            :key="model.id" 
            class="selector-item"
            :class="{ active: activeModel?.id === model.id }"
            @click="activeModel = model"
          >
            <div class="thumb-viewer">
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
                  auto-rotate-delay="0"
                  rotation-per-second="30deg"
                  interaction-prompt="none"
                  class="mini-viewer"
                ></model-viewer>
              </ClientOnly>
            </div>
            <span class="thumb-name">{{ model.name }}</span>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, computed, onMounted } from 'vue'

const props = defineProps<{ showroom: any, slug: string }>()
const themeColor = computed(() => props.showroom?.company?.theme_color || '#6366f1')

const filteredModels = computed(() => props.showroom?.models || [])
const activeModel = ref<any>(null)

onMounted(() => {
  if (filteredModels.value.length > 0) {
    activeModel.value = filteredModels.value[0]
  }
})

const formatPrice = (price: any, currency: string) => {
  if (!price) return ''
  return new Intl.NumberFormat('fr-FR', { style: 'currency', currency: currency || 'EUR' }).format(price)
}

const openAR = (model: any) => {
  // Logic to trigger AR usually handled inside model-viewer button slot, 
  // but here we might want to open a modal depending on design.
  // For 'Immersive', let's just create a ref to control a modal if needed, 
  // or rely on the stage viewer if we add the slot there.
  // For now let's just log or alert to keep it simple as it's a visual theme.
}
</script>

<style scoped>
.showroom-wrapper {
  min-height: 100vh;
  background: #050505;
  color: white;
  font-family: 'Cinzel', serif; /* Premium/Luxury font */
  overflow: hidden;
}

.showroom-header {
  position: absolute;
  top: 0;
  left: 0;
  width: 100%;
  padding: 30px;
  z-index: 20;
  display: flex;
  justify-content: center;
  pointer-events: none;
}

.company-logo { height: 60px; filter: drop-shadow(0 0 10px rgba(255,255,255,0.5)); }
.company-name { font-size: 24px; text-transform: uppercase; letter-spacing: 4px; }

.immersive-scene {
  height: 100vh;
  width: 100vw;
  background: radial-gradient(circle at center, #1a1a1a 0%, #000 100%);
  display: flex;
  align-items: center;
  justify-content: center;
  perspective: 1000px;
}

.main-stage {
  position: relative;
  width: 100%;
  height: 70vh;
  display: flex;
  justify-content: center;
  align-items: center;
}

.spotlight {
  position: absolute;
  top: -20%;
  left: 50%;
  transform: translateX(-50%);
  width: 60vw;
  height: 60vw;
  background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
  pointer-events: none;
}

.stage-floor {
  position: absolute;
  bottom: 0;
  width: 80vw;
  height: 20vh;
  background: radial-gradient(ellipse at center, rgba(var(--theme-rgb), 0.2) 0%, transparent 70%);
  transform: rotateX(60deg);
  filter: blur(20px);
}

.stage-viewer {
  width: 100vw;
  height: 70vh;
  min-width: 300px;
  z-index: 10;
}

.model-info-floating {
  position: absolute;
  top: 50%;
  right: 10%;
  transform: translateY(-50%);
  max-width: 300px;
  text-align: right;
  z-index: 20;
}

.model-info-floating h1 {
  font-size: 48px;
  margin: 0 0 10px 0;
  font-family: 'Playfair Display', serif;
  text-shadow: 0 0 20px rgba(0,0,0,0.8);
}

.model-info-floating p {
  color: #ccc;
  font-family: 'Inter', sans-serif;
  margin-bottom: 20px;
}

.price-pill {
  display: inline-block;
  font-size: 24px;
  color: var(--theme-color);
  font-family: 'Inter', sans-serif;
  font-weight: 300;
  border-bottom: 1px solid var(--theme-color);
  padding-bottom: 4px;
  margin-bottom: 20px;
}

.btn-ar {
  display: block;
  float: right;
  padding: 12px 24px;
  background: rgba(255,255,255,0.1);
  border: 1px solid rgba(255,255,255,0.3);
  color: white;
  text-transform: uppercase;
  letter-spacing: 2px;
  cursor: pointer;
  transition: all 0.3s;
}

.btn-ar:hover {
  background: white;
  color: black;
}

.model-selector {
  position: absolute;
  bottom: 30px;
  left: 50%;
  transform: translateX(-50%);
  display: flex;
  gap: 20px;
  z-index: 30;
  padding: 20px;
  background: rgba(0,0,0,0.5);
  backdrop-filter: blur(10px);
  border-radius: 50px;
  overflow-x: auto;
  max-width: 90vw;
}

.selector-item {
  width: 80px;
  height: 80px;
  border-radius: 50%;
  border: 2px solid rgba(255,255,255,0.1);
  cursor: pointer;
  position: relative;
  transition: all 0.3s;
  background: rgba(255,255,255,0.05);
}

.selector-item.active {
  border-color: var(--theme-color);
  box-shadow: 0 0 15px var(--theme-color);
  transform: scale(1.1);
}

.mini-viewer {
  width: 100%;
  height: 100%;
  pointer-events: none;
}

.thumb-image {
  width: 100%;
  height: 100%;
  object-fit: cover;
  border-radius: 50%;
}

.thumb-name {
  position: absolute;
  bottom: -25px;
  left: 50%;
  transform: translateX(-50%);
  font-size: 10px;
  white-space: nowrap;
  opacity: 0;
  transition: opacity 0.3s;
  font-family: 'Inter', sans-serif;
}

.selector-item:hover .thumb-name { opacity: 1; }

@media (max-width: 900px) {
  .model-info-floating {
    top: 100px;
    right: auto;
    left: 50%;
    transform: translateX(-50%);
    text-align: center;
    width: 90%;
  }
  
  .stage-viewer {
    height: 50vh;
    margin-top: 100px;
  }
  
  .btn-ar { float: none; margin: 0 auto; }
}
</style>
