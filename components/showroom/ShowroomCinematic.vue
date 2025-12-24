<template>
  <div class="fixed inset-0 bg-black text-white font-mono overflow-hidden select-none" :style="{ '--theme-color': themeColor }">
    <!-- 3D Container -->
    <div ref="canvasContainer" class="absolute inset-0 w-full h-full z-0"></div>

    <!-- HUD Overlay -->
    <div class="absolute inset-0 z-10 pointer-events-none">
      <!-- Top Left: Brand -->
      <header class="absolute top-8 left-8 flex items-center gap-4 animate-slide-in-left pointer-events-auto">
        <img v-if="showroom.company.logo" :src="`/storage/${showroom.company.logo}`" class="h-12 w-auto invert drop-shadow-[0_0_10px_rgba(255,255,255,0.8)]" />
        <h1 class="text-3xl font-bold tracking-[0.2em] uppercase text-transparent bg-clip-text bg-gradient-to-r from-white to-slate-500">{{ showroom.company.name }}</h1>
      </header>

      <!-- Top Right: System Status -->
      <div class="absolute top-8 right-4 md:right-8 text-right hidden md:block opacity-70 animate-fade-in text-xs leading-5 transition-opacity duration-1000 delay-1000" :class="{ 'opacity-0': introActive }">
        <div class="flex items-center justify-end gap-2">
           <span class="w-2 h-2 bg-green-500 rounded-full animate-pulse"></span>
           SYSTEM ONLINE
        </div>
        <div class="text-[var(--theme-color)]">RENDERING_ENGINE: THREE.JS</div>
        <div>FPS: <span ref="fpsCounter">60</span></div>
      </div>

      <!-- Center / Product Info (Holographic Card) -->
      <div v-if="activeModel" class="absolute bottom-24 left-0 w-full p-4 md:bottom-1/2 md:left-24 md:w-auto md:max-w-md md:translate-y-1/2 pointer-events-auto transition-all duration-500 z-20" :class="[infoVisible && !introActive ? 'opacity-100 translate-y-0 md:translate-x-0' : 'opacity-0 translate-y-10 md:-translate-x-10']">
        <div class="border-l-2 border-[var(--theme-color)] pl-6 bg-black/20 backdrop-blur-md rounded-r-xl p-4">
          <div class="text-[10px] uppercase tracking-[0.3em] text-[var(--theme-color)] mb-2 animate-pulse">Active Asset</div>
          <h2 class="text-3xl md:text-5xl font-black uppercase mb-2 md:mb-4 leading-none tracking-tighter truncate">{{ activeModel.name }}</h2>
          <p class="text-slate-400 text-sm leading-relaxed mb-6 border-b border-white/10 pb-4">{{ activeModel.description }}</p>
          
          <div class="flex items-center gap-6">
            <div class="text-3xl font-light">{{ formatPrice(activeModel.price, activeModel.currency) }}</div>
            <button class="px-8 py-3 bg-[var(--theme-color)] text-black font-bold uppercase tracking-wider hover:bg-white transition-colors shadow-[0_0_20px_var(--theme-color)] hover:shadow-[0_0_40px_white]" @click="openContact">
              Acquire
            </button>
          </div>
        </div>
      </div>

      <!-- Bottom: Navigation Carousel -->
      <div class="absolute bottom-0 left-0 w-full p-8 bg-gradient-to-t from-black via-black/80 to-transparent pointer-events-auto flex gap-4 overflow-x-auto no-scrollbar items-end justify-center md:justify-start">
        <div 
          v-for="model in filteredModels" 
          :key="model.id"
          class="group relative w-24 h-24 md:w-32 md:h-20 border border-white/20 bg-white/5 cursor-pointer hover:border-[var(--theme-color)] hover:bg-[var(--theme-color)]/10 transition-all flex-shrink-0 backdrop-blur-sm overflow-hidden"
          :class="{ '!border-[var(--theme-color)] !bg-[var(--theme-color)]/20 shadow-[0_0_15px_rgba(var(--theme-rgb),0.5)]': activeModel?.id === model.id }"
          @click="switchModel(model)"
        >
          <!-- Thumbnail -->
           <img 
             v-if="model.images && model.images.length > 0" 
             :src="`/storage/${model.images[0].file_path}`" 
             class="w-full h-full object-cover opacity-60 group-hover:opacity-100 transition-opacity grayscale group-hover:grayscale-0"
           />
           <div v-else class="w-full h-full flex items-center justify-center text-xs text-slate-500">NO IMG</div>
           
           <!-- Overlay Name -->
           <div class="absolute bottom-0 left-0 w-full bg-black/80 text-[8px] uppercase p-1 text-center truncate group-hover:text-[var(--theme-color)] transition-colors">
             {{ model.name }}
           </div>
        </div>
      </div>
    </div>

    <!-- Contact Modal -->
    <Transition name="modal">
      <div v-if="showContact" class="fixed inset-0 z-50 flex items-center justify-center bg-black/80 backdrop-blur-md p-4" @click.self="showContact = false">
        <div class="bg-black border border-[var(--theme-color)] p-8 max-w-lg w-full relative shadow-[0_0_50px_rgba(var(--theme-rgb),0.3)]">
          <h3 class="text-2xl font-bold uppercase mb-6 text-[var(--theme-color)]">Transmission</h3>
          <input placeholder="IDENTITY (EMAIL)" type="email" class="w-full bg-white/5 border-b border-white/20 p-4 text-white mb-4 focus:border-[var(--theme-color)] outline-none font-mono" />
          <textarea placeholder="MESSAGE_CONTENT" rows="4" class="w-full bg-white/5 border-b border-white/20 p-4 text-white mb-8 focus:border-[var(--theme-color)] outline-none font-mono resize-none"></textarea>
          <button @click="showContact = false" class="w-full py-4 bg-[var(--theme-color)] text-black font-bold uppercase hover:bg-white transition-colors">Send Signal</button>
        </div>
      </div>
    </Transition>
    <!-- Intro Overlay -->
    <Transition name="fade">
      <div v-if="introActive" class="absolute inset-0 z-50 bg-black flex items-center justify-center pointer-events-none">
        <div class="text-center animate-pulse-slow">
           <img v-if="showroom.company.logo" :src="`/storage/${showroom.company.logo}`" class="h-24 w-auto invert mb-4 mx-auto drop-shadow-[0_0_20px_rgba(255,255,255,0.8)]" />
           <h1 class="text-4xl font-bold tracking-[0.5em] uppercase text-transparent bg-clip-text bg-gradient-to-r from-white to-slate-500">{{ showroom.company.name }}</h1>
        </div>
      </div>
    </Transition>

  </div>
</template>

<script setup lang="ts">
import { ref, computed, onMounted, onBeforeUnmount, watch } from 'vue'
import * as THREE from 'three' // Using installed three

const props = defineProps<{ showroom: any, slug: string }>()
const themeColor = computed(() => props.showroom?.company?.theme_color || '#00ff99')

// Refs
const canvasContainer = ref<HTMLElement | null>(null)
const fpsCounter = ref<HTMLElement | null>(null)
const activeModel = ref<any>(null)
const filteredModels = computed(() => props.showroom?.models || [])
const infoVisible = ref(true)
const showContact = ref(false)
const introActive = ref(true) 
const cameraTargetZ = 5
const cameraStartZ = 30

// Three.js Variables
let scene: THREE.Scene
let camera: THREE.PerspectiveCamera
let renderer: THREE.WebGLRenderer
let frameId: number
let particles: THREE.Points
let spotlight: THREE.SpotLight
let spinningBox: THREE.Mesh // Placeholder for user model (since we can't load real GLB easily without loaders setup, we focus on effect demo)
let clock: THREE.Clock

// --- THREE.JS SETUP ---
const initThree = () => {
  if (!canvasContainer.value) return

  // 1. Scene
  scene = new THREE.Scene()
  scene.fog = new THREE.FogExp2(0x000000, 0.02)
  clock = new THREE.Clock()

  // 2. Camera
  camera = new THREE.PerspectiveCamera(75, window.innerWidth / window.innerHeight, 0.1, 1000)
  camera.position.z = cameraStartZ
  camera.position.y = 10
  camera.lookAt(0, 0, 0)


  // 3. Renderer
  renderer = new THREE.WebGLRenderer({ antialias: true, alpha: true })
  renderer.setSize(window.innerWidth, window.innerHeight)
  renderer.setPixelRatio(Math.min(window.devicePixelRatio, 2))
  renderer.toneMapping = THREE.ReinhardToneMapping
  canvasContainer.value.appendChild(renderer.domElement)

  // 4. Lights
  const ambientLight = new THREE.AmbientLight(0xffffff, 0.1)
  scene.add(ambientLight)

  spotlight = new THREE.SpotLight(themeColor.value, 50)
  spotlight.position.set(5, 10, 5)
  spotlight.angle = Math.PI / 4
  spotlight.penumbra = 0.5
  spotlight.castShadow = true
  scene.add(spotlight)

  // 5. Objects (Placeholder for the 3D model)
  // In a real implementation we would use GLTFLoader here to load `activeModel.file_path`
  // For the demo "Cinematic", we use a dramatic abstract geometry to represent the "Loading/Hologram" state of the object
  const geometry = new THREE.IcosahedronGeometry(1.5, 1)
  const material = new THREE.MeshStandardMaterial({ 
    color: 0x222222,
    roughness: 0.1,
    metalness: 0.9,
    emissive: themeColor.value,
    emissiveIntensity: 0.2,
    wireframe: true
  })
  spinningBox = new THREE.Mesh(geometry, material)
  scene.add(spinningBox)

  // Core/Inner Mesh
  const coreGeo = new THREE.IcosahedronGeometry(1, 0)
  const coreMat = new THREE.MeshBasicMaterial({ color: themeColor.value, wireframe: false })
  const core = new THREE.Mesh(coreGeo, coreMat)
  spinningBox.add(core)


  // 6. Particles (Starfield / Cyber grid)
  const particlesGeo = new THREE.BufferGeometry()
  const count = 2000
  const posArray = new Float32Array(count * 3)
  for(let i = 0; i < count * 3; i++) {
    posArray[i] = (Math.random() - 0.5) * 50
  }
  particlesGeo.setAttribute('position', new THREE.BufferAttribute(posArray, 3))
  const particlesMat = new THREE.PointsMaterial({
    size: 0.02,
    color: themeColor.value,
    transparent: true,
    opacity: 0.8,
    blending: THREE.AdditiveBlending
  })
  particles = new THREE.Points(particlesGeo, particlesMat)
  scene.add(particles)

  animate()
}

// Animation Loop
const animate = () => {
  frameId = requestAnimationFrame(animate)
  const elapsedTime = clock.getElapsedTime()

  // Rotate Object
  if (spinningBox) {
    spinningBox.rotation.x += 0.002
    spinningBox.rotation.y += 0.005
    spinningBox.position.y = Math.sin(elapsedTime) * 0.2 // Levitation
  }

  // Animate Lights
  spotlight.position.x = Math.sin(elapsedTime * 0.5) * 10
  spotlight.position.z = Math.cos(elapsedTime * 0.5) * 10

  // Animate Particles
  particles.rotation.y = -elapsedTime * 0.05
  particles.rotation.x = elapsedTime * 0.02

  // Update FPS
  if (fpsCounter.value && frameId % 60 === 0) {
    // Fake FPS variation for "hacker" feel
    fpsCounter.value.innerText = (60 + Math.random() * 2 - 1).toFixed(0)
  }

  // Intro Camera Animation
  if (!introActive.value && camera.position.z > cameraTargetZ + 0.1) {
    camera.position.z = THREE.MathUtils.lerp(camera.position.z, cameraTargetZ, 0.05)
    camera.position.y = THREE.MathUtils.lerp(camera.position.y, 1, 0.05)
    camera.lookAt(0, 0, 0)
  }

  renderer.render(scene, camera)
}

// Window Resize
const onWindowResize = () => {
  if (camera && renderer) {
    camera.aspect = window.innerWidth / window.innerHeight
    camera.updateProjectionMatrix()
    renderer.setSize(window.innerWidth, window.innerHeight)
  }
}

// logic
const switchModel = (model: any) => {
  infoVisible.value = false
  
  // Transition simulation
  const tl = setTimeout(() => {
    activeModel.value = model
    infoVisible.value = true
    
    // Changing standard material color to emulate model switch visually
    if(spinningBox) {
       // @ts-ignore
      spinningBox.material.emissive.setHex(Math.random() * 0xffffff)
    }
  }, 500)
}

const openContact = () => { showContact.value = true }

const formatPrice = (price: any, currency: string) => {
  if (!price) return ''
  return new Intl.NumberFormat('fr-FR', { style: 'currency', currency: currency || 'EUR' }).format(price)
}

// Lifecycle
onMounted(() => {
  if (filteredModels.value.length > 0) activeModel.value = filteredModels.value[0]
  
  initThree()
  window.addEventListener('resize', onWindowResize)

  // Start Intro Sequence
  setTimeout(() => {
    introActive.value = false // Trigger HUD fade in and Camera move
  }, 3500)
})

onBeforeUnmount(() => {
  cancelAnimationFrame(frameId)
  window.removeEventListener('resize', onWindowResize)
  if (renderer) renderer.dispose()
})
</script>

<style scoped>
@import url('https://fonts.googleapis.com/css2?family=Space+Mono:ital,wght@0,400;0,700;1,400&display=swap');

.font-mono {
  font-family: 'Space Mono', monospace;
}

/* Animations */
@keyframes slide-in-left {
  from { opacity: 0; transform: translateX(-50px); }
  to { opacity: 1; transform: translateX(0); }
}
.animate-slide-in-left {
  animation: slide-in-left 1s cubic-bezier(0.16, 1, 0.3, 1) forwards;
}

@keyframes fade-in {
  from { opacity: 0; }
  to { opacity: 0.7; }
}
.animate-fade-in {
  animation: fade-in 2s ease forwards;
}

.modal-enter-active,
.modal-leave-active {
  transition: opacity 0.3s ease;
}

.modal-enter-from,
.modal-leave-to {
  opacity: 0;
}

.fade-enter-active,
.fade-leave-active {
  transition: opacity 1s ease;
}
.fade-enter-from,
.fade-leave-to {
  opacity: 0;
}

@keyframes pulse-slow {
  0%, 100% { opacity: 0.5; transform: scale(0.95); }
  50% { opacity: 1; transform: scale(1.05); }
}
.animate-pulse-slow {
  animation: pulse-slow 3s ease-in-out infinite;
}
</style>
