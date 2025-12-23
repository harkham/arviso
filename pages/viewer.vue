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
const userPlan = ref('free')

onMounted(async () => {
    // If we have a token (user logged in), fetch their models
    if (token.value) {
        try {
            // First get user details to check plan
            if (user.value?.plan) {
               userPlan.value = user.value.plan
            }
            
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
                        ← {{ $t('viewer.back') }}
                    </NuxtLink>
                    
                    <button 
                    v-if="userModels.length > 0" 
                    class="btn-toggle-list"
                    @click="showList = !showList"
                    >
                    {{ showList ? $t('viewer.hideModels') : $t('viewer.changeModel') }}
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
                
                <!-- Branding Watermark (Free Plan Only) -->
                <div v-if="userPlan === 'free'" class="arviso-watermark">
                    <span class="free-plan-label">{{ $t('viewer.freePlan') }}</span>
                    <strong class="brand-text">ARVISO</strong>
                </div>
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

/* ... existing styles ... */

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

.arviso-watermark {
  position: absolute;
  bottom: 20px;
  right: 20px;
  background: rgba(0, 0, 0, 0.4);
  backdrop-filter: blur(8px);
  padding: 6px 14px;
  border-radius: 20px;
  display: flex;
  align-items: center;
  gap: 8px;
  color: rgba(255, 255, 255, 0.9);
  font-size: 13px;
  border: 1px solid rgba(255, 255, 255, 0.1);
  pointer-events: auto;
  user-select: none;
  z-index: 1000;
}

.free-plan-label {
    font-size: 11px;
    opacity: 0.7;
    font-weight: 500;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    border-right: 1px solid rgba(255,255,255,0.2);
    padding-right: 8px;
}

.brand-text {
  color: white;
  font-weight: 700;
  letter-spacing: 0.5px;
}

.fade-enter-active, .fade-leave-active { transition: opacity 0.3s; }
.fade-enter-from, .fade-leave-to { opacity: 0; }
</style>
