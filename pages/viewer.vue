<script setup lang="ts">
const { user, token } = useAuth()
const route = useRoute()
const config = useRuntimeConfig()

// Default model or empty
const defaultModel = 'https://modelviewer.dev/shared-assets/models/Astronaut.glb'
const defaultIos = 'https://modelviewer.dev/shared-assets/models/Astronaut.usdz'

const currentModelSrc = ref(defaultModel)
const currentModelIos = ref(defaultIos) 
const userModels = ref<any[]>([])
const showList = ref(false)

onMounted(async () => {
    // If we have a token (user logged in), fetch their models
    if (token.value) {
        try {
            const { data } = await useFetch('/api/models', {
                headers: { Authorization: `Bearer ${token.value}` }
            })
            userModels.value = data.value as any[] || []
            
            // Auto-select model from query param
            const modelId = route.query.modelId
            if (modelId) {
                const targetModel = userModels.value.find((m: any) => m.id == modelId)
                if (targetModel) {
                    selectModel(targetModel)
                }
            }
        } catch (e) {
            console.error('Failed to fetch models', e)
        }
    }
})

const selectModel = (model: any) => {
    currentModelSrc.value = `/storage/${model.file_path}`
    // Ideally setup iOS src here too if available
    currentModelIos.value = '' 
}

// Auto-activate AR when model is set (experimental)
watch(currentModelSrc, () => {
   setTimeout(() => {
     const viewer = document.querySelector('model-viewer') as any
     if (viewer && viewer.activateAR) {
       try {
         // Force native behavior note: activateAR() triggers the configured mode
         viewer.activateAR()
       } catch(e) {
         console.log('Auto-AR blocked', e)
       }
     }
   }, 1000) // delay to allow component to render
})
</script>

<template>
  <div class="viewer-page">
    <!-- Optional Header or Close button could go here -->
    <div class="viewer-wrapper">
        <ClientOnly>
        <ModelViewer 
            :src="currentModelSrc"
            :ios-src="currentModelIos"
            alt="AR Viewer"
            ar
            ar-modes="webxr scene-viewer quick-look"
            camera-controls
            auto-rotate
        >
            <template #overlay>
            <div class="ar-overlay-controls">
                
                <div class="top-bar">
                    <NuxtLink to="/dashboard" class="btn-back">
                        ← Back
                    </NuxtLink>
                    
                    <button 
                    v-if="userModels.length > 0" 
                    class="btn-toggle-list"
                    @click="showList = !showList"
                    >
                    {{ showList ? 'Hide Models' : 'Change Model' }}
                    </button>
                    <!-- Spacer for layout balance -->
                    <div style="width: 60px;"></div> 
                </div>

                <transition name="fade">
                <div v-if="showList && userModels.length > 0" class="model-selector">
                    <div 
                    v-for="model in userModels" 
                    :key="model.id" 
                    class="model-thumb"
                    @click="selectModel(model)"
                    :class="{ active: currentModelSrc.includes(model.file_path) }"
                    >
                    <div class="thumb-icon">3D</div>
                    <span class="thumb-name">{{ model.name }}</span>
                    </div>
                </div>
                </transition>
            </div>
            </template>
        </ModelViewer>
        </ClientOnly>
    </div>
  </div>
</template>

<style scoped>
.viewer-page {
  width: 100vw;
  height: 100vh;
  background: black;
  overflow: hidden;
}

.viewer-wrapper {
  width: 100%;
  height: 100%;
}

/* AR Controls Overlay */
.ar-overlay-controls {
  position: absolute;
  top: 0;
  left: 0;
  width: 100%;
  padding-top: 20px;
  display: flex;
  flex-direction: column;
  align-items: center;
  gap: 10px;
  z-index: 1000;
  pointer-events: none; 
}

.top-bar {
    width: 100%;
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 0 20px;
    pointer-events: auto;
}

.btn-back {
    color: white;
    text-decoration: none;
    background: rgba(0,0,0,0.3);
    padding: 8px 12px;
    border-radius: 8px;
    backdrop-filter: blur(5px);
    font-weight: 600;
}

.btn-toggle-list {
  background: var(--glass-bg);
  backdrop-filter: blur(10px);
  border: 1px solid var(--glass-border);
  color: white;
  padding: 8px 16px;
  border-radius: 20px;
  font-weight: 600;
  cursor: pointer;
  pointer-events: auto;
  box-shadow: 0 4px 10px rgba(0,0,0,0.1);
}

.model-selector {
  position: relative; 
  display: flex;
  gap: 12px;
  padding: 10px;
  background: var(--glass-bg);
  backdrop-filter: blur(10px);
  border: 1px solid var(--glass-border);
  border-radius: 16px;
  max-width: 90%;
  overflow-x: auto;
  pointer-events: auto;
}

.model-thumb {
  display: flex;
  flex-direction: column;
  align-items: center;
  cursor: pointer;
  padding: 8px;
  border-radius: 12px;
  min-width: 80px;
}

.model-thumb:hover, .model-thumb.active {
  background: rgba(255, 255, 255, 0.1);
}

.thumb-icon {
  width: 40px;
  height: 40px;
  background: rgba(0,0,0,0.3);
  border-radius: 8px;
  display: flex;
  align-items: center;
  justify-content: center;
  font-weight: bold;
  margin-bottom: 4px;
}

.fade-enter-active, .fade-leave-active { transition: opacity 0.3s; }
.fade-enter-from, .fade-leave-to { opacity: 0; }
</style>
