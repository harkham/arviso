<script setup lang="ts">
import { ref, computed, onMounted } from 'vue'
import { useI18n } from 'vue-i18n'
// Import themes
import ShowroomGrid from '~/components/showroom/ShowroomGrid.vue'
import ShowroomHero from '~/components/showroom/ShowroomHero.vue'
import ShowroomList from '~/components/showroom/ShowroomList.vue'
import ShowroomCarousel from '~/components/showroom/ShowroomCarousel.vue'
import ShowroomImmersive from '~/components/showroom/ShowroomImmersive.vue'
import ShowroomTechnical from '~/components/showroom/ShowroomTechnical.vue'
import ShowroomStory from '~/components/showroom/ShowroomStory.vue'
import ShowroomInsta from '~/components/showroom/ShowroomInsta.vue'
import ShowroomCinematic from '~/components/showroom/ShowroomCinematic.vue'
import ShowroomIntro from '~/components/showroom/ShowroomIntro.vue'

const route = useRoute()
const slug = route.params.slug as string
const { t, locale } = useI18n()

// Auto-detect language: French if browser is French, otherwise English
const detectLanguage = () => {
  const browserLang = navigator.language || (navigator as any).userLanguage || 'en'
  locale.value = browserLang.startsWith('fr') ? 'fr' : 'en'
}

const showroom = ref<any>(null)
const loading = ref(true)
const error = ref<string | null>(null)
const showIntro = ref(false)

import { useTracking } from '~/composables/useTracking'

// ...

const { trackShowroomVisit } = useTracking()

onMounted(async () => {
  // Detect browser language
  detectLanguage()

  try {
    const data = await $fetch(`/api/showroom/${slug}`)
    showroom.value = data
    console.log('Current Showroom Theme:', showroom.value?.company?.showroom_theme)

    // Track Visit
    if (showroom.value?.company?.id) {
        trackShowroomVisit(showroom.value.company.id)
    }

    // Check for intro (Enabled config OR Free plan forced)
    if (showroom.value?.company?.showroom_intro_enabled || showroom.value?.company?.plan === 'free') {
      showIntro.value = true
    }
  } catch (e: any) {
    error.value = e.statusCode === 404 ? t('showroom.public.notFound') : 'An error occurred'
  } finally {
    loading.value = false
  }
})

const themeComponent = computed(() => {
  if (!showroom.value?.company?.showroom_theme) return ShowroomGrid
  
  switch (showroom.value.company.showroom_theme) {
    case 'hero': return ShowroomHero
    case 'list': return ShowroomList
    case 'carousel': return ShowroomCarousel
    case 'immersive': return ShowroomImmersive
    case 'technical': return ShowroomTechnical
    case 'storytelling': return ShowroomStory
    case 'instagram': return ShowroomInsta
    case 'cinematic': return ShowroomCinematic
    case 'grid':
    default: return ShowroomGrid
  }
})

const themeColor = computed(() => showroom.value?.company?.theme_color || '#6366f1')
</script>

<template>
  <div class="showroom-loader" :style="{ '--theme-color': themeColor }">
    <!-- Loading State -->
    <div v-if="loading" class="loading-state">
      <div class="spinner"></div>
      <p>Loading showroom...</p>
    </div>

    <!-- Error State -->
    <div v-else-if="error" class="error-state">
      <h1>😕</h1>
      <p>{{ error }}</p>
      <NuxtLink to="/" class="btn-home">{{ $t('showroom.public.goHome') }}</NuxtLink>
    </div>

    <!-- Dynamic Theme Content -->
    <ShowroomIntro 
      v-if="showIntro && showroom" 
      :showroom="showroom" 
      @complete="showIntro = false" 
    />

    <component 
      v-else-if="showroom" 
      :is="themeComponent" 
      :showroom="showroom"
      :slug="slug"
    />
  </div>
</template>

<style scoped>
.showroom-loader {
  min-height: 100vh;
  background: #0f172a;
  color: white;
  font-family: 'Inter', -apple-system, sans-serif;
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
  border: 3px solid rgba(255,255,255,0.1);
  border-top-color: var(--theme-color);
  border-radius: 50%;
  animation: spin 0.8s ease-in-out infinite;
}

@keyframes spin {
  to { transform: rotate(360deg); }
}

.error-state h1 { font-size: 48px; margin: 0; }

.btn-home {
  padding: 12px 28px;
  background: var(--theme-color);
  color: white;
  text-decoration: none;
  border-radius: 50px;
  font-weight: 500;
}
</style>


