<template>
  <div 
    class="fixed inset-0 z-[100] bg-white text-slate-900 flex flex-col items-center justify-center overflow-hidden font-mono select-none"
    @click="skip"
  >
    <!-- 3D Container -->
    <div ref="canvasContainer" class="absolute inset-0 z-0"></div>

    <!-- Flash Overlay -->
    <div 
      class="absolute inset-0 z-10 bg-white pointer-events-none transition-opacity duration-300 ease-out"
      :class="whiteFlash ? 'opacity-100' : 'opacity-0'"
    ></div>

    <!-- Final Logo Reveal (HTML) -->
    <div 
      class="absolute z-20 flex flex-col items-center gap-6 transition-all duration-1000 ease-out"
      :class="logoVisible ? 'opacity-100 scale-100 blur-0' : 'opacity-0 scale-150 blur-xl'"
    >
      <img 
        v-if="showroom.company.logo" 
        :src="`/storage/${showroom.company.logo}`" 
        class="h-32 w-auto drop-shadow-2xl"
      />
      <h1 v-else class="text-6xl font-bold uppercase tracking-[0.2em] text-transparent bg-clip-text bg-gradient-to-br from-slate-900 to-slate-500 drop-shadow-2xl">
        {{ showroom.company.name }}
      </h1>
      
      <div class="flex flex-col items-center gap-2">
        <div class="h-[1px] w-24 bg-gradient-to-r from-transparent via-[var(--theme-color)] to-transparent"></div>
        <div class="text-xs tracking-[0.8em] text-[var(--theme-color)] font-bold">IMMERSIVE EXPERIENCE</div>
      </div>

      <!-- Free Plan Badge -->
      <div v-if="showroom.company?.plan === 'free'" class="mt-4 px-3 py-1 bg-black/5 rounded-full border border-black/10">
        <span class="text-[10px] font-bold tracking-widest text-neutral-400 uppercase">Version Gratuite</span>
      </div>
    </div>

    <!-- Skip Button (Subtle) -->
    <button class="absolute bottom-8 text-neutral-600 text-[10px] tracking-widest hover:text-white transition-colors z-30 uppercase">
      Click to Skip
    </button>
  </div>
</template>

<script setup lang="ts">
import { ref, computed, onMounted, onBeforeUnmount } from 'vue'
import * as THREE from 'three'

const props = defineProps<{
  showroom: any
}>()

const emit = defineEmits(['complete'])
const themeColor = computed(() => props.showroom?.company?.theme_color || '#6366f1')

// State
const canvasContainer = ref<HTMLElement | null>(null)
const whiteFlash = ref(false)
const logoVisible = ref(false)

// Three.js Vars
let scene: THREE.Scene
let camera: THREE.PerspectiveCamera
let renderer: THREE.WebGLRenderer
let frameId: number
let clock: THREE.Clock

// Objects
let hypercubeGroup: THREE.Group
let tunnelParticles: THREE.Points

// Timeline Control
let phase = 'build' // build, charge, dive, reveal

const skip = () => {
  emit('complete')
}

const initThree = () => {
  if (!canvasContainer.value) return

  // 1. Scene
  scene = new THREE.Scene()
  scene.background = new THREE.Color(0xffffff)
  scene.fog = new THREE.FogExp2(0xffffff, 0.05)
  clock = new THREE.Clock()

  // 2. Camera
  camera = new THREE.PerspectiveCamera(75, window.innerWidth / window.innerHeight, 0.1, 1000)
  camera.position.z = 10 

  // 3. Renderer
  renderer = new THREE.WebGLRenderer({ antialias: true })
  renderer.setSize(window.innerWidth, window.innerHeight)
  renderer.setPixelRatio(Math.min(window.devicePixelRatio, 2))
  canvasContainer.value.appendChild(renderer.domElement)

  // 4. Hypercube (Nested Cubes)
  hypercubeGroup = new THREE.Group()
  
  const blackColor = 0x111111 // Almost black

  // Outer Cube
  const geo1 = new THREE.BoxGeometry(2, 2, 2)
  const edges1 = new THREE.EdgesGeometry(geo1)
  const mat1 = new THREE.LineBasicMaterial({ color: blackColor, opacity: 0.9, transparent: true, linewidth: 2 })
  const cube1 = new THREE.LineSegments(edges1, mat1)
  cube1.scale.set(0,0,0) // Start small
  hypercubeGroup.add(cube1)

  // Middle Cube (Rotated)
  const geo2 = new THREE.BoxGeometry(1.4, 1.4, 1.4)
  const edges2 = new THREE.EdgesGeometry(geo2)
  const mat2 = new THREE.LineBasicMaterial({ color: blackColor, opacity: 0.5, transparent: true }) 
  const cube2 = new THREE.LineSegments(edges2, mat2)
  cube2.rotation.set(Math.PI/4, Math.PI/4, 0)
  cube2.scale.set(0,0,0) // Start small
  hypercubeGroup.add(cube2)

  // Inner Core
  const geo3 = new THREE.IcosahedronGeometry(0.5, 0)
  const mat3 = new THREE.MeshBasicMaterial({ color: blackColor, wireframe: true, transparent: true, opacity: 0.5 })
  const cube3 = new THREE.Mesh(geo3, mat3)
  cube3.scale.set(0,0,0) // Start small
  hypercubeGroup.add(cube3)

  scene.add(hypercubeGroup)

  // 5. Tunnel Particles - Grey/Black Dust
  const particlesGeo = new THREE.BufferGeometry()
  const pCount = 2000
  const pPos = new Float32Array(pCount * 3)
  for(let i=0; i<pCount * 3; i++) {
    pPos[i] = (Math.random() - 0.5) * 40 // Wide spread
  }
  particlesGeo.setAttribute('position', new THREE.BufferAttribute(pPos, 3))
  const particlesMat = new THREE.PointsMaterial({
    size: 0.05,
    color: 0x000000, // Black dust
    transparent: true,
    opacity: 0 // Start invisible
  })
  tunnelParticles = new THREE.Points(particlesGeo, particlesMat)
  scene.add(tunnelParticles)

  // Start Animation
  animate()
  startTimeline()
}

const animate = () => {
  frameId = requestAnimationFrame(animate)
  const time = clock.getElapsedTime()
  
  if (hypercubeGroup) {
    // Rotation constantly happens
    hypercubeGroup.rotation.x += 0.005
    hypercubeGroup.rotation.y += 0.01

    // === Construction Animation (Lerp Scales) ===
    if (phase === 'build') {
      // Outer cube grows first
      hypercubeGroup.children[0].scale.lerp(new THREE.Vector3(1,1,1), 0.05)
      // Middle cube follows
      if (time > 0.5) hypercubeGroup.children[1].scale.lerp(new THREE.Vector3(1,1,1), 0.05)
      // Inner core last
      if (time > 1.0) hypercubeGroup.children[2].scale.lerp(new THREE.Vector3(1,1,1), 0.05)
    }

    // === Dive / Zoom ===
    if (phase === 'dive') {
       // Expand cubes wildly as we fly through
       hypercubeGroup.scale.lerp(new THREE.Vector3(5,5,5), 0.02)
    }
  }

  // Tunnel Particles Logic
  if (tunnelParticles) {
    // Fade in particles during build
    if (phase === 'build' && tunnelParticles.material instanceof THREE.PointsMaterial) {
       tunnelParticles.material.opacity = Math.min(0.6, tunnelParticles.material.opacity + 0.01)
    }

    const positions = tunnelParticles.geometry.attributes.position.array as Float32Array
    const speed = phase === 'dive' ? 1.5 : 0.05 // Moderate dive speed
    
    for(let i=0; i<positions.length; i+=3) {
      positions[i+2] += speed 
      if (positions[i+2] > 10) {
        positions[i+2] = -30 
      }
    }
    tunnelParticles.geometry.attributes.position.needsUpdate = true
    tunnelParticles.rotation.z += 0.001
  }

  // Camera Logic
  if (phase === 'dive') {
    // Smooth zoom in
    camera.position.z -= 0.2
  }

  renderer.render(scene, camera)
}

const startTimeline = () => {
  // Phase 1: Build (0-2.5s) - Handled in animate loop via time check
  
  // Phase 2: Dive (2.5s)
  setTimeout(() => {
    phase = 'dive'
  }, 2500)

  // Phase 3: Flash (3.5s)
  setTimeout(() => {
    whiteFlash.value = true 
  }, 3500)

  // Phase 4: Reveal (3.8s)
  setTimeout(() => {
    whiteFlash.value = false 
    canvasContainer.value!.style.opacity = '0' 
    logoVisible.value = true 
  }, 3800)

  // Phase 5: End (6.5s)
  setTimeout(() => {
    emit('complete')
  }, 6500)
}

const onWindowResize = () => {
  if (camera && renderer) {
    camera.aspect = window.innerWidth / window.innerHeight
    camera.updateProjectionMatrix()
    renderer.setSize(window.innerWidth, window.innerHeight)
  }
}

onMounted(() => {
  initThree()
  window.addEventListener('resize', onWindowResize)
})

onBeforeUnmount(() => {
  cancelAnimationFrame(frameId)
  window.removeEventListener('resize', onWindowResize)
  if (renderer) renderer.dispose()
})
</script>

<style scoped>
/* No extra css needed, using Tailwind */
</style>
