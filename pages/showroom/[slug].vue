<script setup lang="ts">
const route = useRoute()
const slug = route.params.slug as string

const showroom = ref<any>(null)
const loading = ref(true)
const error = ref<string | null>(null)

onMounted(async () => {
  try {
    const data = await $fetch(`/api/showroom/${slug}`)
    showroom.value = data
  } catch (e: any) {
    error.value = e.statusCode === 404 ? 'Showroom not found' : 'An error occurred'
  } finally {
    loading.value = false
  }
})

const themeColor = computed(() => showroom.value?.company?.theme_color || '#6366f1')
</script>

<template>
  <div class="showroom-page" :style="{ '--theme-color': themeColor }">
    <!-- Loading State -->
    <div v-if="loading" class="loading-state">
      <div class="spinner"></div>
      <p>Loading showroom...</p>
    </div>

    <!-- Error State -->
    <div v-else-if="error" class="error-state">
      <h1>😕</h1>
      <p>{{ error }}</p>
      <NuxtLink to="/" class="btn-home">Go Home</NuxtLink>
    </div>

    <!-- Showroom Content -->
    <div v-else-if="showroom" class="showroom-content">
      <!-- Header -->
      <header class="showroom-header">
        <div class="company-info">
          <img 
            v-if="showroom.company.logo" 
            :src="`/storage/${showroom.company.logo}`" 
            class="company-logo" 
            alt="Logo"
          />
          <div v-else class="company-logo-placeholder">
            {{ showroom.company.name?.charAt(0) || '?' }}
          </div>
          <div class="company-text">
            <h1>{{ showroom.company.name }}</h1>
            <p v-if="showroom.company.description">{{ showroom.company.description }}</p>
          </div>
        </div>
      </header>

      <!-- Models Grid -->
      <main class="showroom-main">
        <div v-if="showroom.models.length === 0" class="empty-state">
          <p>No models available yet.</p>
        </div>

        <div v-else class="models-grid">
          <div 
            v-for="model in showroom.models" 
            :key="model.id" 
            class="model-card"
            :class="{ featured: model.visibility === 'featured' }"
          >
            <div class="model-preview">
              <ClientOnly>
                <model-viewer 
                  :src="`/storage/${model.file_path}`"
                  camera-orbit="45deg 55deg 2.5m"
                  camera-controls
                  auto-rotate
                  ar
                  ar-modes="webxr scene-viewer quick-look"
                  loading="lazy"
                >
                  <button slot="ar-button" class="ar-button">
                    📱 View in AR
                  </button>
                </model-viewer>
              </ClientOnly>
            </div>
            <div class="model-info">
              <span v-if="model.visibility === 'featured'" class="featured-badge">⭐ Featured</span>
              <h3>{{ model.name }}</h3>
              <p v-if="model.description">{{ model.description }}</p>
            </div>
          </div>
        </div>
      </main>

      <!-- Footer -->
      <footer class="showroom-footer">
        <p>Powered by <strong>ARVISO</strong></p>
      </footer>
    </div>
  </div>
</template>

<style scoped>
.showroom-page {
  min-height: 100vh;
  background: linear-gradient(135deg, #0a0a0a 0%, #1a1a2e 100%);
  color: white;
}

.loading-state, .error-state {
  min-height: 100vh;
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  gap: 20px;
}

.spinner {
  width: 50px;
  height: 50px;
  border: 4px solid rgba(255,255,255,0.1);
  border-top-color: var(--theme-color);
  border-radius: 50%;
  animation: spin 1s linear infinite;
}

@keyframes spin {
  to { transform: rotate(360deg); }
}

.error-state h1 {
  font-size: 64px;
  margin: 0;
}

.btn-home {
  padding: 12px 24px;
  background: var(--theme-color);
  color: white;
  text-decoration: none;
  border-radius: 12px;
  font-weight: 600;
}

/* Header */
.showroom-header {
  padding: 30px 20px;
  background: rgba(0, 0, 0, 0.3);
  backdrop-filter: blur(10px);
  border-bottom: 1px solid rgba(255,255,255,0.1);
}

.company-info {
  max-width: 1200px;
  margin: 0 auto;
  display: flex;
  align-items: center;
  gap: 20px;
}

.company-logo {
  width: 80px;
  height: 80px;
  object-fit: contain;
  border-radius: 16px;
  background: rgba(255,255,255,0.1);
}

.company-logo-placeholder {
  width: 80px;
  height: 80px;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 36px;
  font-weight: bold;
  background: var(--theme-color);
  border-radius: 16px;
}

.company-text h1 {
  margin: 0 0 5px 0;
  font-size: 28px;
}

.company-text p {
  margin: 0;
  color: rgba(255,255,255,0.7);
  font-size: 14px;
}

/* Main Content */
.showroom-main {
  max-width: 1200px;
  margin: 0 auto;
  padding: 40px 20px;
}

.models-grid {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
  gap: 25px;
}

.model-card {
  background: rgba(255,255,255,0.05);
  border: 1px solid rgba(255,255,255,0.1);
  border-radius: 20px;
  overflow: hidden;
  transition: transform 0.3s, box-shadow 0.3s;
}

.model-card:hover {
  transform: translateY(-5px);
  box-shadow: 0 20px 40px rgba(0,0,0,0.3);
}

.model-card.featured {
  border-color: var(--theme-color);
  box-shadow: 0 0 20px rgba(99, 102, 241, 0.2);
}

.model-preview {
  height: 280px;
  background: rgba(0,0,0,0.3);
}

.model-preview model-viewer {
  width: 100%;
  height: 100%;
  --poster-color: transparent;
}

.ar-button {
  position: absolute;
  bottom: 16px;
  left: 50%;
  transform: translateX(-50%);
  padding: 12px 24px;
  background: var(--theme-color);
  color: white;
  border: none;
  border-radius: 25px;
  font-size: 14px;
  font-weight: 600;
  cursor: pointer;
  box-shadow: 0 4px 15px rgba(0,0,0,0.3);
}

.model-info {
  padding: 20px;
}

.featured-badge {
  display: inline-block;
  padding: 4px 10px;
  background: var(--theme-color);
  border-radius: 20px;
  font-size: 12px;
  font-weight: 600;
  margin-bottom: 8px;
}

.model-info h3 {
  margin: 0 0 8px 0;
  font-size: 18px;
}

.model-info p {
  margin: 0;
  color: rgba(255,255,255,0.6);
  font-size: 14px;
}

.empty-state {
  text-align: center;
  padding: 60px 20px;
  color: rgba(255,255,255,0.5);
}

/* Footer */
.showroom-footer {
  text-align: center;
  padding: 30px;
  color: rgba(255,255,255,0.4);
  font-size: 13px;
}

.showroom-footer strong {
  color: var(--theme-color);
}

@media (max-width: 768px) {
  .company-info {
    flex-direction: column;
    text-align: center;
  }
  
  .company-text h1 {
    font-size: 22px;
  }
  
  .models-grid {
    grid-template-columns: 1fr;
  }
}
</style>
