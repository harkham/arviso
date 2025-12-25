<script setup lang="ts">
const { user, token } = useAuth()
const route = useRoute()
const config = useRuntimeConfig()

// No default model - show loading state until real model loads
const currentModelSrc = ref('')
const currentModelIos = ref('')
const userModels = ref<any[]>([])
const showList = ref(true)
const userPlan = ref('free')
const isLoading = ref(true)
const selectedModelId = ref<number | null>(null)
const isCapturing = ref(false)
const modelViewerRef = ref<any>(null)
const isAnimating = ref(true)
const isAutoRotating = ref(true)

// Background theme for model-viewer
const isDarkBg = ref(true)
const viewerBgColor = computed(() => isDarkBg.value ? '#1e293b' : '#f1f5f9')

onMounted(async () => {
    if (token.value) {
        try {
            if (user.value?.plan) {
               userPlan.value = user.value.plan
            }

            const { data } = await useFetch('/api/models', {
                headers: { Authorization: `Bearer ${token.value}` }
            })
            userModels.value = data.value as any[] || []

            // Only auto-select model if modelId is provided in query param
            const modelId = route.query.modelId
            if (modelId) {
                const targetModel = userModels.value.find((m: any) => m.id == modelId)
                if (targetModel) {
                    selectModel(targetModel)
                }
            }
            // Otherwise, wait for user to select a model from the list
        } catch (e) {
            console.error('Failed to fetch models', e)
        } finally {
            isLoading.value = false
        }
    } else {
        isLoading.value = false
    }
})

const error = ref('')

const selectModel = (model: any) => {
    error.value = ''
    selectedModelId.value = model.id
    const path = model.file_path.startsWith('/') ? model.file_path.substring(1) : model.file_path
    currentModelSrc.value = `/storage/${path}`
    currentModelIos.value = model.usdz_path ? `/storage/${model.usdz_path}` : ''
}

const onModelError = (e: any) => {
    console.error('Model failed to load', e)
    error.value = "Impossible de charger le modèle 3D. Vérifiez le format ou l'URL."
}

const getModelThumbnail = (model: any) => {
    if (model.images && model.images.length > 0) {
        const thumb = model.images.find((img: any) => img.is_thumbnail) || model.images[0]
        return `/storage/${thumb.file_path}`
    }
    return undefined
}

const toast = useToast()

// Capture screenshot and upload
const captureScreenshot = async () => {
    if (!selectedModelId.value || !modelViewerRef.value) return
    
    isCapturing.value = true
    try {
        // Get model-viewer element from the component
        const modelViewer = modelViewerRef.value.$el?.querySelector('model-viewer') || document.querySelector('model-viewer')
        if (!modelViewer) {
            throw new Error('Model viewer not found')
        }
        
        // Wait for render to complete
        await new Promise(resolve => setTimeout(resolve, 100))
        
        // Capture as data URL (WebP for smaller size)
        const dataUrl = modelViewer.toDataURL('image/webp', 0.9)
        
        // Convert data URL to Blob
        const response = await fetch(dataUrl)
        const blob = await response.blob()
        
        // Create FormData and upload
        const formData = new FormData()
        formData.append('file', blob, `screenshot-${Date.now()}.webp`)
        
        await $fetch(`/api/models/${selectedModelId.value}/images`, {
            method: 'POST',
            headers: {
                Authorization: `Bearer ${token.value}`
            },
            body: formData
        })
        
        toast.success('📸 Screenshot capturé et ajouté aux images !')
        
        // Refresh model list to show new image
        const { data } = await useFetch('/api/models', {
            headers: { Authorization: `Bearer ${token.value}` }
        })
        userModels.value = data.value as any[] || []
        
    } catch (e: any) {
        console.error('Screenshot failed', e)
        toast.error('Échec de la capture : ' + (e.message || 'Erreur inconnue'))
    } finally {
        isCapturing.value = false
    }
}

// Toggle animation playback
const toggleAnimation = () => {
    if (modelViewerRef.value) {
        modelViewerRef.value.toggleAnimation()
        isAnimating.value = modelViewerRef.value.isAnimationPlaying
    }
}

</script>

<template>
  <div class="viewer-page">
    <div class="viewer-wrapper">
        <!-- Top Bar (always visible) -->
        <div class="top-bar" v-if="!isLoading">
            <NuxtLink to="/dashboard" class="btn-back">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                </svg>
                {{ $t('viewer.back') }}
            </NuxtLink>

            <div class="top-actions">
                <!-- Capture Screenshot -->
                <button
                    v-if="currentModelSrc && selectedModelId"
                    class="btn-capture"
                    @click="captureScreenshot"
                    :disabled="isCapturing"
                    title="Capturer une image"
                >
                    <span v-if="isCapturing" class="animate-spin">⏳</span>
                    <span v-else>📷</span>
                </button>

                <!-- Animation Toggle -->
                <button
                    v-if="currentModelSrc"
                    class="btn-toggle-bg"
                    @click="toggleAnimation"
                    :title="isAnimating ? 'Stopper animation' : 'Jouer animation'"
                >
                    <span v-if="isAnimating">▶️</span>
                    <span v-else>⏸️</span>
                </button>

                <!-- Auto-Rotate Toggle -->
                <button
                    v-if="currentModelSrc"
                    class="btn-toggle-bg"
                    @click="isAutoRotating = !isAutoRotating"
                    :title="isAutoRotating ? 'Stopper rotation' : 'Activer rotation'"
                >
                    <span v-if="isAutoRotating">🔄</span>
                    <span v-else>⏹️</span>
                </button>

                <!-- Background Toggle -->
                <button
                    v-if="currentModelSrc"
                    class="btn-toggle-bg"
                    @click="isDarkBg = !isDarkBg"
                    :title="isDarkBg ? 'Fond clair' : 'Fond sombre'"
                >
                    <svg v-if="isDarkBg" xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z" />
                    </svg>
                    <svg v-else xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" />
                    </svg>
                </button>

                <!-- Model List Toggle -->
                <button
                    v-if="userModels.length > 0"
                    class="btn-toggle-list"
                    @click="showList = !showList"
                >
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>
            </div>
        </div>

        <!-- Model Selector Sidebar (always visible when showList) -->
        <transition name="slide">
        <div v-if="showList && userModels.length > 0 && !isLoading" class="model-sidebar">
            <div class="sidebar-header">
                <h3>Mes modèles</h3>
                <span class="model-count">{{ userModels.length }}</span>
            </div>
            <div class="model-list">
                <div
                    v-for="model in userModels"
                    :key="model.id"
                    class="model-card"
                    @click="selectModel(model)"
                    :class="{ active: selectedModelId === model.id }"
                >
                    <div class="model-thumb">
                        <img v-if="getModelThumbnail(model)" :src="getModelThumbnail(model)" :alt="model.name" />
                        <div v-else class="thumb-placeholder">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                            </svg>
                        </div>
                    </div>
                    <div class="model-info">
                        <span class="model-name">{{ model.name }}</span>
                        <span v-if="model.category" class="model-category">{{ model.category }}</span>
                    </div>
                    <div v-if="selectedModelId === model.id" class="active-indicator"></div>
                </div>
            </div>
        </div>
        </transition>

        <!-- Loading State -->
        <div v-if="isLoading" class="loading-state">
            <div class="loading-spinner"></div>
            <p>Chargement...</p>
        </div>

        <!-- No Model State -->
        <div v-else-if="!currentModelSrc && !isLoading" class="empty-state">
            <div class="empty-icon">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-16 h-16" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                </svg>
            </div>
            <p class="empty-text">Sélectionnez un modèle à visualiser</p>
        </div>

        <!-- Error State -->
        <div v-if="error" class="error-overlay">
            <div class="error-card">
                <p class="font-bold text-lg mb-2">Erreur de chargement</p>
                <p class="text-sm opacity-90">{{ error }}</p>
                <button @click="error = ''" class="error-btn">Fermer</button>
            </div>
        </div>

        <!-- Model Viewer -->
        <ClientOnly>
        <ModelViewer
            ref="modelViewerRef"
            v-if="currentModelSrc"
            :src="currentModelSrc"
            :ios-src="currentModelIos"
            :background-color="viewerBgColor"
            :auto-rotate="isAutoRotating"
            :hide-controls="true"
            alt="AR Viewer"
            @error="onModelError"
        >
            <template #overlay>
            <div class="ar-overlay-controls">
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
  overflow: hidden;
  background: #0f172a;
}

.viewer-wrapper {
    width: 100%;
    height: 100%;
    position: relative;
}

model-viewer {
    width: 100%;
    height: 100%;
}

/* Loading State */
.loading-state {
    position: absolute;
    inset: 0;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 16px;
    color: rgba(255,255,255,0.7);
}

.loading-spinner {
    width: 48px;
    height: 48px;
    border: 3px solid rgba(255,255,255,0.1);
    border-top-color: #6366f1;
    border-radius: 50%;
    animation: spin 1s linear infinite;
}

@keyframes spin {
    to { transform: rotate(360deg); }
}

/* Empty State */
.empty-state {
    position: absolute;
    inset: 0;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 16px;
    color: rgba(255,255,255,0.5);
}

.empty-icon {
    opacity: 0.3;
}

.empty-text {
    font-size: 18px;
}

/* Error Overlay */
.error-overlay {
    position: absolute;
    inset: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 50;
    pointer-events: none;
}

.error-card {
    background: rgba(239, 68, 68, 0.9);
    color: white;
    padding: 24px;
    border-radius: 16px;
    backdrop-filter: blur(12px);
    box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
    max-width: 400px;
    text-align: center;
    pointer-events: auto;
}

.error-btn {
    margin-top: 16px;
    background: rgba(255,255,255,0.2);
    padding: 8px 16px;
    border-radius: 8px;
    font-size: 14px;
    transition: background 0.2s;
}

.error-btn:hover {
    background: rgba(255,255,255,0.3);
}

/* Top Bar */
.top-bar {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    padding: 16px 20px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    z-index: 100;
}

.btn-back {
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 10px 16px;
    background: rgba(0,0,0,0.4);
    backdrop-filter: blur(12px);
    border-radius: 12px;
    color: white;
    font-weight: 500;
    font-size: 14px;
    border: 1px solid rgba(255,255,255,0.1);
    transition: all 0.2s;
}

.btn-back:hover {
    background: rgba(0,0,0,0.6);
    transform: translateX(-2px);
}

.top-actions {
    display: flex;
    gap: 8px;
}

.btn-toggle-bg,
.btn-toggle-list {
    padding: 10px;
    background: rgba(0,0,0,0.4);
    backdrop-filter: blur(12px);
    border-radius: 12px;
    color: white;
    border: 1px solid rgba(255,255,255,0.1);
    transition: all 0.2s;
    cursor: pointer;
}

.btn-capture {
    padding: 10px 14px;
    background: rgba(99, 102, 241, 0.6);
    backdrop-filter: blur(12px);
    border-radius: 12px;
    color: white;
    border: 1px solid rgba(99, 102, 241, 0.3);
    transition: all 0.2s;
    cursor: pointer;
    font-size: 18px;
}

.btn-capture:hover {
    background: rgba(99, 102, 241, 0.8);
    transform: scale(1.05);
}

.btn-capture:disabled {
    opacity: 0.6;
    cursor: not-allowed;
    transform: none;
}

.btn-toggle-bg:hover,
.btn-toggle-list:hover {
    background: rgba(0,0,0,0.6);
    transform: scale(1.05);
}

/* Model Sidebar */
.model-sidebar {
    position: absolute;
    top: 80px;
    left: 16px;
    bottom: 80px;
    width: 240px;
    background: rgba(15, 23, 42, 0.85);
    backdrop-filter: blur(16px);
    border-radius: 16px;
    border: 1px solid rgba(255,255,255,0.1);
    display: flex;
    flex-direction: column;
    overflow: hidden;
    z-index: 90;
}

.sidebar-header {
    padding: 16px;
    border-bottom: 1px solid rgba(255,255,255,0.1);
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.sidebar-header h3 {
    color: white;
    font-size: 14px;
    font-weight: 600;
}

.model-count {
    background: rgba(99, 102, 241, 0.3);
    color: #a5b4fc;
    padding: 2px 8px;
    border-radius: 10px;
    font-size: 12px;
    font-weight: 600;
}

.model-list {
    flex: 1;
    overflow-y: auto;
    padding: 8px;
}

.model-card {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 10px;
    border-radius: 12px;
    cursor: pointer;
    transition: all 0.2s;
    position: relative;
    margin-bottom: 4px;
}

.model-card:hover {
    background: rgba(255,255,255,0.08);
}

.model-card.active {
    background: rgba(99, 102, 241, 0.2);
    border: 1px solid rgba(99, 102, 241, 0.4);
}

.model-thumb {
    width: 48px;
    height: 48px;
    border-radius: 10px;
    overflow: hidden;
    flex-shrink: 0;
    background: rgba(255,255,255,0.05);
}

.model-thumb img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.thumb-placeholder {
    width: 100%;
    height: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: rgba(255,255,255,0.3);
}

.model-info {
    flex: 1;
    min-width: 0;
    display: flex;
    flex-direction: column;
    gap: 2px;
}

.model-name {
    color: white;
    font-size: 13px;
    font-weight: 500;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.model-category {
    color: rgba(255,255,255,0.5);
    font-size: 11px;
}

.active-indicator {
    width: 8px;
    height: 8px;
    background: #6366f1;
    border-radius: 50%;
    box-shadow: 0 0 8px #6366f1;
}

/* Watermark */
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

/* Transitions */
.slide-enter-active,
.slide-leave-active {
    transition: all 0.3s ease;
}

.slide-enter-from,
.slide-leave-to {
    opacity: 0;
    transform: translateX(-20px);
}

/* Scrollbar */
.model-list::-webkit-scrollbar {
    width: 4px;
}

.model-list::-webkit-scrollbar-track {
    background: transparent;
}

.model-list::-webkit-scrollbar-thumb {
    background: rgba(255,255,255,0.2);
    border-radius: 2px;
}

</style>
