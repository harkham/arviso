<script setup lang="ts">
const { user, token } = useAuth()
const config = useRuntimeConfig()

// Default model
const defaultModel = 'https://modelviewer.dev/shared-assets/models/Astronaut.glb'
const defaultIos = 'https://modelviewer.dev/shared-assets/models/Astronaut.usdz'

const currentModelSrc = ref(defaultModel)
// iOS src logic could be more complex (needs .usdz conversion), keeping default for now or null
const currentModelIos = ref(defaultIos) 

const userModels = ref<any[]>([])
const showList = ref(false)

const route = useRoute()

onMounted(async () => {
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
          // Try to auto-activate AR (may be blocked by browser policies without user gesture)
          /* 
           const viewer = document.querySelector('model-viewer') as any
           if (viewer && viewer.activateAR) {
             setTimeout(() => viewer.activateAR(), 500)
           }
          */
        }
      }
    } catch (e) {
      console.error('Failed to fetch models', e)
    }
  }
})

const selectModel = (model: any) => {
  // Assuming the file path is relative to storage root
  currentModelSrc.value = `/storage/${model.file_path}`
  // Reset iOS src or handle conversion if applicable. For now, we keep default or set to null to avoid mismatch error?
  // Ideally, we'd need a .usdz version for iOS AR.
  currentModelIos.value = '' 
}
</script>

<template>
  <div class="page-wrapper">
    <AppHeader />
    
    <main>
      <!-- Hero Section -->
      <section class="hero">
        <div class="container hero-content">
          <div class="hero-text">
            <h1 class="hero-title">
              Bring your products to <span class="gradient-text">Life</span> in AR.
            </h1>
            <p class="hero-subtitle">
              Experience the future of e-commerce. No app required. Convert visitors into customers with immersive 3D & Augmented Reality.
            </p>
            <div class="hero-cta">
              <NuxtLink to="/signup" class="btn btn-primary btn-lg">Start Free Trial</NuxtLink>
              <button class="btn btn-outline btn-lg">Watch Demo</button>
            </div>
          </div>
          
          <div class="hero-model">
            <div class="model-wrapper">
              <ClientOnly>
                <ModelViewer 
                  :src="currentModelSrc"
                  :ios-src="currentModelIos"
                  alt="A 3D model"
                  ar
                  ar-modes="webxr scene-viewer quick-look"
                  camera-controls
                  auto-rotate
                >
                  <template #overlay>
                    <!-- Model Selector Overlay -->
                    <div class="ar-overlay-controls">
                      <button 
                        v-if="userModels.length > 0" 
                        class="btn-toggle-list"
                        @click="showList = !showList"
                      >
                        {{ showList ? 'Hide Models' : 'Change Model' }}
                      </button>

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
                      
                      <div v-if="user && userModels.length === 0" class="model-selector-empty">
                         <NuxtLink to="/dashboard">Upload models</NuxtLink> to see them here.
                      </div>
                    </div>
                  </template>
                </ModelViewer>
              </ClientOnly>
            </div>
          </div>
        </div>
        
        <!-- Background Elements -->
        <div class="glow glow-1"></div>
        <div class="glow glow-2"></div>
      </section>

      <!-- Features Section (Placeholder) -->
      <section class="features">
        <div class="container">
          <div class="feature-card">
            <h3>Universal Compatibility</h3>
            <p>Works on iPhone and Android without installing any app.</p>
          </div>
          <div class="feature-card">
            <h3>Boost Conversion</h3>
            <p>Customers are 94% more likely to buy after viewing in AR.</p>
          </div>
          <div class="feature-card">
            <h3>Easy Integration</h3>
            <p>Copy and paste one line of code to add to your store.</p>
          </div>
        </div>
      </section>
    </main>

    <AppFooter />
  </div>
</template>

<style scoped>
.page-wrapper {
  min-height: 100vh;
  display: flex;
  flex-direction: column;
}

.hero {
  position: relative;
  padding: 160px 0 100px;
  overflow: hidden;
  min-height: 90vh;
  display: flex;
  align-items: center;
}

.container {
  max-width: var(--container-width);
  margin: 0 auto;
  padding: 0 20px;
}

.hero-content {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 60px;
  align-items: center;
  position: relative;
  z-index: 10;
}

.hero-title {
  font-size: 64px;
  line-height: 1.1;
  font-weight: 800;
  margin-bottom: 24px;
  letter-spacing: -2px;
}

.gradient-text {
  background: linear-gradient(135deg, #818cf8 0%, #c084fc 100%);
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
}

.hero-subtitle {
  font-size: 20px;
  color: var(--text-muted);
  margin-bottom: 40px;
  line-height: 1.6;
  max-width: 500px;
}

.hero-cta {
  display: flex;
  gap: 20px;
}

.btn {
  padding: 16px 32px;
  border-radius: 16px;
  font-weight: 600;
  font-size: 16px;
  cursor: pointer;
  transition: all 0.3s ease;
  text-decoration: none;
  border: none;
}

.btn-lg {
  font-size: 18px;
}

.btn-primary {
  background: var(--primary);
  color: white;
  box-shadow: 0 4px 20px rgba(99, 102, 241, 0.4);
}

.btn-primary:hover {
  background: var(--primary-dark);
  transform: translateY(-2px);
  box-shadow: 0 8px 30px rgba(99, 102, 241, 0.6);
}

.btn-outline {
  background: transparent;
  border: 1px solid var(--glass-border);
  color: var(--text-color);
}

.btn-outline:hover {
  border-color: var(--text-color);
  background: rgba(255, 255, 255, 0.05);
}

.model-wrapper {
  width: 100%;
  height: 600px;
  background: radial-gradient(circle at center, rgba(99, 102, 241, 0.1) 0%, transparent 70%);
  border-radius: 30px;
  position: relative;
  overflow: hidden; /* Ensure selector doesn't spill out */
}

/* AR Controls Container */
.ar-overlay-controls {
  position: absolute;
  top: 20px;
  left: 0;
  width: 100%;
  display: flex;
  flex-direction: column;
  align-items: center;
  gap: 10px;
  z-index: 1000;
  pointer-events: none; /* Let clicks pass through empty areas */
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
  transition: all 0.2s;
}

.btn-toggle-list:hover {
  background: rgba(255,255,255,0.2);
}

/* Model Selector Styles */
.model-selector {
  /* Position relative to the container now */
  position: relative; 
  top: auto;
  left: auto;
  transform: none;
  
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

/* Transition */
.fade-enter-active,
.fade-leave-active {
  transition: opacity 0.3s ease;
}

.fade-enter-from,
.fade-leave-to {
  opacity: 0;
}

.model-thumb {
  display: flex;
  flex-direction: column;
  align-items: center;
  cursor: pointer;
  padding: 8px;
  border-radius: 12px;
  transition: background 0.2s;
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
  font-size: 12px;
  margin-bottom: 4px;
}

.thumb-name {
  font-size: 11px;
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
  max-width: 70px;
}

.model-selector-empty {
  pointer-events: auto;
  padding: 10px 20px;
  background: var(--glass-bg);
  border-radius: 20px;
  font-size: 14px;
}

.model-selector-empty a {
  color: var(--primary);
  font-weight: bold;
}

.glow {
  position: absolute;
  width: 600px;
  height: 600px;
  border-radius: 50%;
  filter: blur(100px);
  opacity: 0.2;
  z-index: 0;
}

.glow-1 {
  background: var(--primary);
  top: -200px;
  left: -200px;
}

.glow-2 {
  background: var(--secondary);
  bottom: 0;
  right: -100px;
}

.features {
  padding: 100px 0;
  background: var(--bg-secondary);
}

.features .container {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 40px;
}

.feature-card {
  padding: 30px;
  background: var(--glass-bg);
  border: 1px solid var(--glass-border);
  border-radius: 20px;
}

.feature-card h3 {
  font-size: 20px;
  margin-bottom: 12px;
  color: var(--text-color);
}

.feature-card p {
  color: var(--text-muted);
  line-height: 1.5;
}

@media (max-width: 900px) {
  .hero-content {
    grid-template-columns: 1fr;
    text-align: center;
  }
  
  .hero-subtitle {
    margin: 0 auto 40px;
  }
  
  .hero-cta {
    justify-content: center;
  }
  
  .features .container {
    grid-template-columns: 1fr;
  }
  
  .model-wrapper {
    height: 400px;
  }

  .hero-title {
    font-size: 42px;
  }
}
</style>
