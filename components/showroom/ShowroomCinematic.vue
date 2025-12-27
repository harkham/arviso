<template>
  <div
    class="fixed inset-0 bg-black text-white font-mono overflow-hidden select-none"
    :style="{ '--theme-color': themeColor, '--theme-rgb': themeColorRgb }"
  >
    <!-- Three.js 3D Background -->
    <div ref="canvasContainer" class="absolute inset-0 w-full h-full z-0"></div>

    <!-- HUD Overlay Container -->
    <div class="absolute inset-0 z-10 pointer-events-none">

      <!-- Brand Header -->
      <header class="absolute top-4 left-4 md:top-8 md:left-8 flex items-center gap-3 md:gap-4 pointer-events-auto">
        <div class="relative animate-slide-in-left">
          <img
            v-if="showroom.company.logo"
            :src="`/storage/${showroom.company.logo}`"
            class="h-8 md:h-12 w-auto invert drop-shadow-[0_0_10px_rgba(255,255,255,0.8)]"
            :alt="showroom.company.name"
          />
        </div>
        <h1 class="text-xl md:text-3xl font-bold tracking-[0.15em] md:tracking-[0.2em] uppercase text-transparent bg-clip-text bg-gradient-to-r from-white to-slate-500 animate-slide-in-left animation-delay-100">
          {{ showroom.company.name }}
        </h1>
      </header>

      <!-- System Status (Desktop Only) -->
      <div
        class="absolute top-8 right-8 text-right hidden lg:block opacity-0 text-xs leading-5 transition-opacity duration-1000 delay-1000"
        :class="{ 'opacity-70': !introActive }"
      >
        <div class="flex items-center justify-end gap-2 mb-1">
          <span class="w-2 h-2 bg-green-500 rounded-full animate-pulse"></span>
          <span class="uppercase tracking-wider">System Online</span>
        </div>
        <div class="text-[var(--theme-color)] opacity-60 mb-0.5">
          Rendering: Three.js
        </div>
        <div class="opacity-60">
          FPS: <span ref="fpsCounter">60</span>
        </div>
      </div>

      <!-- Product Info Card (Holographic Style) -->
      <Transition name="slide-fade">
        <div
          v-if="activeModel && !introActive"
          class="absolute bottom-24 md:bottom-auto md:top-1/2 left-0 md:left-8 lg:left-24 w-full md:w-auto md:max-w-md md:-translate-y-1/2 p-4 md:p-0 pointer-events-auto z-20"
        >
          <div class="relative group">
            <!-- Glow Effect -->
            <div class="absolute inset-0 bg-gradient-to-r from-[var(--theme-color)] to-transparent opacity-10 blur-xl"></div>

            <!-- Card Content -->
            <div class="relative border-l-4 border-[var(--theme-color)] bg-black/40 backdrop-blur-md rounded-r-lg md:rounded-r-xl overflow-hidden">
              <!-- Corner Accents -->
              <div class="absolute top-0 right-0 w-16 h-16 border-t-2 border-r-2 border-[var(--theme-color)]/30"></div>
              <div class="absolute bottom-0 left-0 w-16 h-16 border-b-2 border-l-2 border-[var(--theme-color)]/30"></div>

              <div class="p-4 md:p-6">
                <!-- Active Asset Label -->
                <div class="flex items-center gap-2 mb-3">
                  <div class="w-1.5 h-1.5 bg-[var(--theme-color)] rounded-full animate-pulse"></div>
                  <span class="text-[10px] uppercase tracking-[0.25em] text-[var(--theme-color)] font-bold">
                    Active Asset
                  </span>
                </div>

                <!-- Model Name -->
                <h2 class="text-2xl md:text-4xl lg:text-5xl font-black uppercase mb-3 md:mb-4 leading-none tracking-tight">
                  {{ activeModel.name }}
                </h2>

                <!-- Description -->
                <p class="text-slate-400 text-xs md:text-sm leading-relaxed mb-4 md:mb-6 pb-4 border-b border-white/10">
                  {{ activeModel.description }}
                </p>

                <!-- Price and CTA -->
                <div class="flex flex-col sm:flex-row items-start sm:items-center gap-4 sm:gap-6">
                  <div class="text-2xl md:text-3xl font-light text-white">
                    {{ formatPrice(activeModel.price, activeModel.currency) }}
                  </div>
                  <button
                    class="group/btn relative px-6 md:px-8 py-2.5 md:py-3 bg-[var(--theme-color)] text-black font-bold uppercase tracking-wider transition-all duration-300 overflow-hidden"
                    @click="openContact"
                  >
                    <!-- Button Glow -->
                    <div class="absolute inset-0 bg-white opacity-0 group-hover/btn:opacity-100 transition-opacity duration-300"></div>
                    <span class="relative z-10 text-sm md:text-base">Acquire</span>

                    <!-- Scan Line Effect -->
                    <div class="absolute inset-0 bg-gradient-to-r from-transparent via-white/30 to-transparent -translate-x-full group-hover/btn:translate-x-full transition-transform duration-700"></div>
                  </button>
                </div>
              </div>
            </div>
          </div>
        </div>
      </Transition>

      <!-- Model Carousel (Bottom) -->
      <div class="absolute bottom-0 left-0 w-full pointer-events-auto">
        <!-- Gradient Overlay -->
        <div class="absolute inset-0 bg-gradient-to-t from-black via-black/90 to-transparent pointer-events-none"></div>

        <!-- Carousel Container -->
        <div class="relative p-4 md:p-8">
          <!-- Scan Line Decoration (Desktop) -->
          <div class="hidden md:block absolute top-0 left-8 right-8 h-px bg-gradient-to-r from-transparent via-[var(--theme-color)]/50 to-transparent"></div>

          <!-- Scrollable Model List -->
          <div class="flex gap-3 md:gap-4 overflow-x-auto pb-2 md:pb-0 scrollbar-hide snap-x snap-mandatory">
            <div
              v-for="(model, index) in filteredModels"
              :key="model.id"
              class="group relative flex-shrink-0 w-20 h-20 md:w-28 md:h-24 lg:w-32 lg:h-28 cursor-pointer snap-start transition-all duration-300"
              :class="{
                'scale-105 md:scale-110': activeModel?.id === model.id
              }"
              @click="switchModel(model)"
            >
              <!-- Outer Border Container -->
              <div
                class="absolute inset-0 transition-all duration-300"
                :class="[
                  activeModel?.id === model.id
                    ? 'bg-[var(--theme-color)]/20 border-2 border-[var(--theme-color)]'
                    : 'bg-white/5 border border-white/20 group-hover:border-[var(--theme-color)]/60'
                ]"
              >
                <!-- Corner Indicators (Active State) -->
                <template v-if="activeModel?.id === model.id">
                  <div class="absolute top-0 left-0 w-3 h-3 border-t-2 border-l-2 border-[var(--theme-color)]"></div>
                  <div class="absolute top-0 right-0 w-3 h-3 border-t-2 border-r-2 border-[var(--theme-color)]"></div>
                  <div class="absolute bottom-0 left-0 w-3 h-3 border-b-2 border-l-2 border-[var(--theme-color)]"></div>
                  <div class="absolute bottom-0 right-0 w-3 h-3 border-b-2 border-r-2 border-[var(--theme-color)]"></div>
                </template>

                <!-- Glow Effect (Active) -->
                <div
                  v-if="activeModel?.id === model.id"
                  class="absolute inset-0 bg-[var(--theme-color)] opacity-0 blur-lg animate-pulse-glow"
                ></div>
              </div>

              <!-- Thumbnail Image -->
              <div class="relative w-full h-full overflow-hidden backdrop-blur-sm">
                <img
                  v-if="model.images && model.images.length > 0"
                  :src="`/storage/${model.images[0].file_path}`"
                  :alt="model.name"
                  class="w-full h-full object-cover transition-all duration-300"
                  :class="[
                    activeModel?.id === model.id
                      ? 'opacity-90 grayscale-0'
                      : 'opacity-50 grayscale group-hover:opacity-75 group-hover:grayscale-0'
                  ]"
                />
                <div
                  v-else
                  class="w-full h-full flex items-center justify-center text-xs text-slate-500 bg-black/50"
                >
                  <span class="text-[10px]">NO IMAGE</span>
                </div>
              </div>

              <!-- Model Name Overlay -->
              <div
                class="absolute bottom-0 left-0 right-0 bg-black/90 backdrop-blur-sm px-1.5 py-1 text-center transition-colors duration-300"
                :class="[
                  activeModel?.id === model.id
                    ? 'text-[var(--theme-color)]'
                    : 'text-white/70 group-hover:text-[var(--theme-color)]'
                ]"
              >
                <span class="text-[9px] md:text-[10px] uppercase tracking-wider font-bold truncate block">
                  {{ model.name }}
                </span>
              </div>

              <!-- Index Number (Desktop) -->
              <div
                class="hidden md:block absolute -top-2 -left-2 w-5 h-5 bg-black border border-[var(--theme-color)]/50 flex items-center justify-center text-[9px] text-[var(--theme-color)]"
              >
                {{ String(index + 1).padStart(2, '0') }}
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Contact Modal (Sci-Fi Styled) -->
    <Transition name="modal">
      <div
        v-if="showContact"
        class="fixed inset-0 z-50 flex items-center justify-center bg-black/90 backdrop-blur-lg p-4"
        @click.self="closeContact"
      >
        <div class="relative bg-black border-2 border-[var(--theme-color)] max-w-lg w-full overflow-hidden">
          <!-- Corner Accents -->
          <div class="absolute top-0 left-0 w-20 h-20 border-t-4 border-l-4 border-[var(--theme-color)]/50"></div>
          <div class="absolute top-0 right-0 w-20 h-20 border-t-4 border-r-4 border-[var(--theme-color)]/50"></div>
          <div class="absolute bottom-0 left-0 w-20 h-20 border-b-4 border-l-4 border-[var(--theme-color)]/50"></div>
          <div class="absolute bottom-0 right-0 w-20 h-20 border-b-4 border-r-4 border-[var(--theme-color)]/50"></div>

          <!-- Glow Effect -->
          <div class="absolute inset-0 bg-[var(--theme-color)] opacity-5 animate-pulse-glow"></div>

          <div class="relative p-6 md:p-8">
            <!-- Header -->
            <div class="flex items-center justify-between mb-6">
              <div class="flex items-center gap-3">
                <div class="w-2 h-2 bg-[var(--theme-color)] rounded-full animate-pulse"></div>
                <h3 class="text-xl md:text-2xl font-bold uppercase tracking-wider text-[var(--theme-color)]">
                  Transmission
                </h3>
              </div>
              <button
                @click="closeContact"
                class="w-8 h-8 flex items-center justify-center border border-white/20 hover:border-[var(--theme-color)] hover:bg-[var(--theme-color)]/10 transition-colors"
              >
                <span class="text-white/70 hover:text-white text-xl leading-none">&times;</span>
              </button>
            </div>

            <!-- Form -->
            <form @submit.prevent="handleSubmit" class="space-y-4">
              <!-- Email Input -->
              <div class="relative">
                <label class="block text-[10px] uppercase tracking-wider text-[var(--theme-color)] mb-2 opacity-70">
                  Identity (Email)
                </label>
                <input
                  v-model="contactForm.email"
                  type="email"
                  required
                  placeholder="your.email@domain.com"
                  class="w-full bg-black border border-white/20 px-4 py-3 text-white font-mono text-sm focus:border-[var(--theme-color)] focus:outline-none transition-colors placeholder:text-white/30"
                />
              </div>

              <!-- Message Textarea -->
              <div class="relative">
                <label class="block text-[10px] uppercase tracking-wider text-[var(--theme-color)] mb-2 opacity-70">
                  Message Content
                </label>
                <textarea
                  v-model="contactForm.message"
                  required
                  rows="5"
                  placeholder="Enter your message here..."
                  class="w-full bg-black border border-white/20 px-4 py-3 text-white font-mono text-sm focus:border-[var(--theme-color)] focus:outline-none transition-colors resize-none placeholder:text-white/30"
                ></textarea>
              </div>

              <!-- Submit Button -->
              <button
                type="submit"
                class="relative w-full py-3 md:py-4 bg-[var(--theme-color)] text-black font-bold uppercase tracking-wider hover:bg-white transition-all duration-300 overflow-hidden group"
              >
                <span class="relative z-10">Send Signal</span>
                <div class="absolute inset-0 bg-gradient-to-r from-transparent via-white/30 to-transparent -translate-x-full group-hover:translate-x-full transition-transform duration-700"></div>
              </button>
            </form>
          </div>
        </div>
      </div>
    </Transition>

    <!-- Intro Sequence -->
    <Transition name="fade">
      <div
        v-if="introActive"
        class="fixed inset-0 z-50 bg-black flex items-center justify-center pointer-events-none"
      >
        <div class="text-center animate-intro-pulse">
          <div class="relative inline-block mb-6">
            <img
              v-if="showroom.company.logo"
              :src="`/storage/${showroom.company.logo}`"
              class="h-16 md:h-24 w-auto invert mx-auto"
              :alt="showroom.company.name"
            />
            <div class="absolute inset-0 bg-white blur-2xl opacity-50 animate-pulse"></div>
          </div>
          <h1 class="text-3xl md:text-5xl font-bold tracking-[0.3em] md:tracking-[0.5em] uppercase text-transparent bg-clip-text bg-gradient-to-r from-white via-slate-300 to-slate-500">
            {{ showroom.company.name }}
          </h1>
          <div class="mt-4 flex items-center justify-center gap-2">
            <div class="w-2 h-2 bg-[var(--theme-color)] rounded-full animate-ping"></div>
            <span class="text-xs text-[var(--theme-color)] uppercase tracking-widest">Initializing</span>
          </div>
        </div>
      </div>
    </Transition>
  </div>
</template>

<script setup lang="ts">
import { ref, computed, onMounted, onBeforeUnmount } from 'vue'
import * as THREE from 'three'
import { useTracking } from '~/composables/useTracking'

// Props Interface
const props = defineProps<{
  showroom: any
  slug: string
}>()

// Theme Colors
const themeColor = computed(() => props.showroom?.company?.theme_color || '#00ff99')
const themeColorRgb = computed(() => {
  const hex = themeColor.value.replace('#', '')
  const r = parseInt(hex.substring(0, 2), 16)
  const g = parseInt(hex.substring(2, 4), 16)
  const b = parseInt(hex.substring(4, 6), 16)
  return `${r}, ${g}, ${b}`
})

// Reactive References
const canvasContainer = ref<HTMLElement | null>(null)
const fpsCounter = ref<HTMLElement | null>(null)
const activeModel = ref<any>(null)
const filteredModels = computed(() => props.showroom?.models || [])
const showContact = ref(false)
const introActive = ref(true)
const contactForm = ref({
  email: '',
  message: ''
})

// Three.js Variables
let scene: THREE.Scene
let camera: THREE.PerspectiveCamera
let renderer: THREE.WebGLRenderer
let frameId: number
let particles: THREE.Points
let spotlight: THREE.SpotLight
let centerObject: THREE.Mesh
let innerCore: THREE.Mesh
let clock: THREE.Clock

// Camera Animation Constants
const CAMERA_START_Z = 30
const CAMERA_TARGET_Z = 5
const CAMERA_START_Y = 10
const CAMERA_TARGET_Y = 1

// Initialize Three.js Scene
const initThree = () => {
  if (!canvasContainer.value) return

  // Create Scene
  scene = new THREE.Scene()
  scene.fog = new THREE.FogExp2(0x000000, 0.02)
  clock = new THREE.Clock()

  // Setup Camera
  camera = new THREE.PerspectiveCamera(
    75,
    window.innerWidth / window.innerHeight,
    0.1,
    1000
  )
  camera.position.set(0, CAMERA_START_Y, CAMERA_START_Z)
  camera.lookAt(0, 0, 0)

  // Create Renderer
  renderer = new THREE.WebGLRenderer({
    antialias: true,
    alpha: true
  })
  renderer.setSize(window.innerWidth, window.innerHeight)
  renderer.setPixelRatio(Math.min(window.devicePixelRatio, 2))
  renderer.toneMapping = THREE.ReinhardToneMapping
  renderer.toneMappingExposure = 1.2
  canvasContainer.value.appendChild(renderer.domElement)

  // Lighting Setup
  const ambientLight = new THREE.AmbientLight(0xffffff, 0.1)
  scene.add(ambientLight)

  spotlight = new THREE.SpotLight(themeColor.value, 50)
  spotlight.position.set(5, 10, 5)
  spotlight.angle = Math.PI / 4
  spotlight.penumbra = 0.5
  spotlight.castShadow = true
  scene.add(spotlight)

  // Create Central Geometric Object
  const geometry = new THREE.IcosahedronGeometry(1.5, 1)
  const material = new THREE.MeshStandardMaterial({
    color: 0x1a1a1a,
    roughness: 0.1,
    metalness: 0.9,
    emissive: themeColor.value,
    emissiveIntensity: 0.3,
    wireframe: true
  })
  centerObject = new THREE.Mesh(geometry, material)
  scene.add(centerObject)

  // Add Inner Core
  const coreGeometry = new THREE.IcosahedronGeometry(1, 0)
  const coreMaterial = new THREE.MeshBasicMaterial({
    color: themeColor.value,
    wireframe: false,
    transparent: true,
    opacity: 0.8
  })
  innerCore = new THREE.Mesh(coreGeometry, coreMaterial)
  centerObject.add(innerCore)

  // Create Particle System
  createParticleSystem()

  // Start Animation Loop
  animate()
}

// Create Particle Field
const createParticleSystem = () => {
  const particlesGeometry = new THREE.BufferGeometry()
  const particleCount = 2000
  const positions = new Float32Array(particleCount * 3)

  for (let i = 0; i < particleCount * 3; i++) {
    positions[i] = (Math.random() - 0.5) * 50
  }

  particlesGeometry.setAttribute(
    'position',
    new THREE.BufferAttribute(positions, 3)
  )

  const particlesMaterial = new THREE.PointsMaterial({
    size: 0.02,
    color: themeColor.value,
    transparent: true,
    opacity: 0.8,
    blending: THREE.AdditiveBlending
  })

  particles = new THREE.Points(particlesGeometry, particlesMaterial)
  scene.add(particles)
}

// Animation Loop
const animate = () => {
  frameId = requestAnimationFrame(animate)
  const elapsedTime = clock.getElapsedTime()

  // Rotate Center Object
  if (centerObject) {
    centerObject.rotation.x += 0.002
    centerObject.rotation.y += 0.005
    centerObject.position.y = Math.sin(elapsedTime) * 0.2
  }

  // Animate Inner Core
  if (innerCore) {
    innerCore.rotation.x -= 0.003
    innerCore.rotation.y -= 0.004
  }

  // Animate Spotlight
  if (spotlight) {
    spotlight.position.x = Math.sin(elapsedTime * 0.5) * 10
    spotlight.position.z = Math.cos(elapsedTime * 0.5) * 10
  }

  // Rotate Particle Field
  if (particles) {
    particles.rotation.y = -elapsedTime * 0.05
    particles.rotation.x = elapsedTime * 0.02
  }

  // Update FPS Counter
  if (fpsCounter.value && frameId % 60 === 0) {
    const fps = Math.floor(60 + Math.random() * 2 - 1)
    fpsCounter.value.textContent = String(fps)
  }

  // Intro Camera Animation
  if (!introActive.value) {
    if (camera.position.z > CAMERA_TARGET_Z + 0.1) {
      camera.position.z = THREE.MathUtils.lerp(
        camera.position.z,
        CAMERA_TARGET_Z,
        0.05
      )
      camera.position.y = THREE.MathUtils.lerp(
        camera.position.y,
        CAMERA_TARGET_Y,
        0.05
      )
      camera.lookAt(0, 0, 0)
    }
  }

  renderer.render(scene, camera)
}

// Handle Window Resize
const onWindowResize = () => {
  if (!camera || !renderer) return

  camera.aspect = window.innerWidth / window.innerHeight
  camera.updateProjectionMatrix()
  renderer.setSize(window.innerWidth, window.innerHeight)
}

// Switch Active Model
const switchModel = (model: any) => {
  if (activeModel.value?.id === model.id) return

  activeModel.value = model

  // Visual feedback on object material
  if (centerObject && centerObject.material) {
    const material = centerObject.material as THREE.MeshStandardMaterial
    const newColor = new THREE.Color(
      Math.random() * 0.3,
      Math.random() * 0.3 + 0.5,
      Math.random() * 0.3 + 0.7
    )
    material.emissive.copy(newColor)
  }
  
  try {
    const { trackView } = useTracking()
    trackView(model.id)
  } catch (e) {}
}

// Open Contact Modal
const openContact = () => {
  showContact.value = true
}

// Close Contact Modal
const closeContact = () => {
  showContact.value = false
  contactForm.value = {
    email: '',
    message: ''
  }
}

// Handle Form Submit
const handleSubmit = () => {
  // TODO: Implement actual form submission logic
  console.log('Contact form submitted:', contactForm.value)
  closeContact()
}

// Format Price
const formatPrice = (price: any, currency: string) => {
  if (!price) return ''
  return new Intl.NumberFormat('fr-FR', {
    style: 'currency',
    currency: currency || 'EUR'
  }).format(price)
}

// Lifecycle Hooks
onMounted(() => {
  // Set initial active model
  if (filteredModels.value.length > 0) {
    activeModel.value = filteredModels.value[0]
    try {
      const { trackView } = useTracking()
      trackView(activeModel.value.id)
    } catch (e) {}
  }

  // Initialize Three.js
  initThree()
  window.addEventListener('resize', onWindowResize)

  // Start intro sequence
  setTimeout(() => {
    introActive.value = false
  }, 3500)
})

onBeforeUnmount(() => {
  // Cleanup
  cancelAnimationFrame(frameId)
  window.removeEventListener('resize', onWindowResize)

  if (renderer) {
    renderer.dispose()
  }

  if (scene) {
    scene.traverse((object) => {
      if (object instanceof THREE.Mesh) {
        object.geometry.dispose()
        if (object.material instanceof THREE.Material) {
          object.material.dispose()
        }
      }
    })
  }
})
</script>

<style scoped>
@import url('https://fonts.googleapis.com/css2?family=Space+Mono:wght@400;700&display=swap');

.font-mono {
  font-family: 'Space Mono', monospace;
}

/* Hide Scrollbar */
.scrollbar-hide::-webkit-scrollbar {
  display: none;
}
.scrollbar-hide {
  -ms-overflow-style: none;
  scrollbar-width: none;
}

/* Animations */
@keyframes slide-in-left {
  from {
    opacity: 0;
    transform: translateX(-50px);
  }
  to {
    opacity: 1;
    transform: translateX(0);
  }
}

.animate-slide-in-left {
  animation: slide-in-left 1s cubic-bezier(0.16, 1, 0.3, 1) forwards;
}

.animation-delay-100 {
  animation-delay: 0.1s;
}

@keyframes pulse-glow {
  0%, 100% {
    opacity: 0.1;
  }
  50% {
    opacity: 0.3;
  }
}

.animate-pulse-glow {
  animation: pulse-glow 2s ease-in-out infinite;
}

@keyframes intro-pulse {
  0%, 100% {
    opacity: 0.6;
    transform: scale(0.98);
  }
  50% {
    opacity: 1;
    transform: scale(1.02);
  }
}

.animate-intro-pulse {
  animation: intro-pulse 3s ease-in-out infinite;
}

/* Slide Fade Transition */
.slide-fade-enter-active {
  transition: all 0.6s cubic-bezier(0.16, 1, 0.3, 1);
}

.slide-fade-leave-active {
  transition: all 0.4s cubic-bezier(0.7, 0, 0.84, 0);
}

.slide-fade-enter-from {
  opacity: 0;
  transform: translateX(-30px);
}

.slide-fade-leave-to {
  opacity: 0;
  transform: translateX(30px);
}

/* Modal Transition */
.modal-enter-active,
.modal-leave-active {
  transition: opacity 0.3s ease;
}

.modal-enter-active > div,
.modal-leave-active > div {
  transition: transform 0.3s cubic-bezier(0.16, 1, 0.3, 1);
}

.modal-enter-from,
.modal-leave-to {
  opacity: 0;
}

.modal-enter-from > div {
  transform: scale(0.9) translateY(20px);
}

.modal-leave-to > div {
  transform: scale(0.9) translateY(-20px);
}

/* Fade Transition */
.fade-enter-active,
.fade-leave-active {
  transition: opacity 1s ease;
}

.fade-enter-from,
.fade-leave-to {
  opacity: 0;
}
</style>
