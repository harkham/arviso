<script setup lang="ts">
import * as THREE from 'three'
import { onMounted, onBeforeUnmount, ref, computed } from 'vue'

const { t } = useI18n()

const canvas = ref<HTMLCanvasElement | null>(null)
const ready = ref(false)
const currentScene = ref<'chair' | 'phone'>('chair')
const animationTime = ref(0)

let renderer: THREE.WebGLRenderer | null = null
let scene: THREE.Scene | null = null
let camera: THREE.PerspectiveCamera | null = null
let clock: THREE.Clock | null = null
let frameId = 0

// Scene objects
let chairGroup: THREE.Group
let chairMarker: THREE.Group
let phoneGroup: THREE.Group
let phoneMarker: THREE.Group

// Chair animation state
let chairY = 4
let chairVelocity = 0
let chairLanded = false
let chairLandedTime = 0
let chairLandedRotation = 0

// Scene switching
const SCENE_DURATION = 7
let lastSwitch = 0

// Computed for text animations
const chairTextVisible = computed(() => currentScene.value === 'chair' && animationTime.value > 1.5)
const phoneTextVisible = computed(() => currentScene.value === 'phone')

function init() {
  if (!canvas.value) return

  const parent = canvas.value.parentElement
  if (!parent) return

  const width = parent.clientWidth
  const height = parent.clientHeight

  renderer = new THREE.WebGLRenderer({ canvas: canvas.value, alpha: true, antialias: true })
  renderer.setSize(width, height)
  renderer.setPixelRatio(Math.min(window.devicePixelRatio, 2))
  renderer.shadowMap.enabled = true

  scene = new THREE.Scene()
  camera = new THREE.PerspectiveCamera(45, width / height, 0.1, 100)
  camera.position.set(0, 3, 8)
  camera.lookAt(0, 0.5, 0)

  clock = new THREE.Clock()

  // Lights
  scene.add(new THREE.AmbientLight(0xffffff, 0.5))

  const sun = new THREE.DirectionalLight(0xffffff, 1.2)
  sun.position.set(5, 10, 5)
  sun.castShadow = true
  sun.shadow.mapSize.set(1024, 1024)
  scene.add(sun)

  scene.add(new THREE.PointLight(0x6366f1, 2, 15).translateX(-4).translateY(5).translateZ(4))
  scene.add(new THREE.PointLight(0x22d3ee, 1.5, 15).translateX(4).translateY(3).translateZ(-2))

  // Floor
  const floor = new THREE.Mesh(
    new THREE.PlaneGeometry(30, 30),
    new THREE.ShadowMaterial({ opacity: 0.4 })
  )
  floor.rotation.x = -Math.PI / 2
  floor.position.y = -0.5
  floor.receiveShadow = true
  scene.add(floor)

  createChairScene()
  createPhoneScene()

  phoneGroup.visible = false
  phoneMarker.visible = false

  ready.value = true
  animate()
}

function createChairScene() {
  if (!scene) return

  chairMarker = new THREE.Group()

  const ring = new THREE.Mesh(
    new THREE.RingGeometry(1.6, 1.8, 64),
    new THREE.MeshBasicMaterial({ color: 0x6366f1, side: THREE.DoubleSide, transparent: true, opacity: 0.9 })
  )
  ring.rotation.x = -Math.PI / 2
  ring.position.y = -0.49
  chairMarker.add(ring)

  const innerRing = new THREE.Mesh(
    new THREE.RingGeometry(1.1, 1.2, 64),
    new THREE.MeshBasicMaterial({ color: 0x22d3ee, side: THREE.DoubleSide, transparent: true, opacity: 0.6 })
  )
  innerRing.rotation.x = -Math.PI / 2
  innerRing.position.y = -0.48
  chairMarker.add(innerRing)

  const grid = new THREE.GridHelper(3.2, 10, 0x6366f1, 0x6366f1)
  grid.position.y = -0.47
  const gridMat = grid.material as THREE.Material
  gridMat.opacity = 0.2
  gridMat.transparent = true
  chairMarker.add(grid)

  scene.add(chairMarker)

  chairGroup = new THREE.Group()
  const orange = new THREE.MeshStandardMaterial({ color: 0xf59e0b, roughness: 0.6 })
  const yellow = new THREE.MeshStandardMaterial({ color: 0xfbbf24, roughness: 0.7 })
  const metal = new THREE.MeshStandardMaterial({ color: 0x71717a, metalness: 0.8, roughness: 0.2 })

  const seat = new THREE.Mesh(new THREE.BoxGeometry(1.5, 0.25, 1.3), orange)
  seat.position.y = 0.25
  seat.castShadow = true
  chairGroup.add(seat)

  const cushion = new THREE.Mesh(new THREE.BoxGeometry(1.3, 0.12, 1.1), yellow)
  cushion.position.set(0, 0.43, 0)
  cushion.castShadow = true
  chairGroup.add(cushion)

  const back = new THREE.Mesh(new THREE.BoxGeometry(1.5, 1, 0.18), orange)
  back.position.set(0, 0.75, -0.56)
  back.castShadow = true
  chairGroup.add(back)

  const backCushion = new THREE.Mesh(new THREE.BoxGeometry(1.3, 0.8, 0.1), yellow)
  backCushion.position.set(0, 0.7, -0.4)
  backCushion.castShadow = true
  chairGroup.add(backCushion)

  const armGeo = new THREE.BoxGeometry(0.15, 0.4, 1)
  const armTopGeo = new THREE.BoxGeometry(0.2, 0.08, 1.1)

  const armL = new THREE.Mesh(armGeo, orange)
  armL.position.set(-0.68, 0.45, 0)
  armL.castShadow = true
  chairGroup.add(armL)

  const armLTop = new THREE.Mesh(armTopGeo, orange)
  armLTop.position.set(-0.68, 0.68, 0)
  chairGroup.add(armLTop)

  const armR = new THREE.Mesh(armGeo, orange)
  armR.position.set(0.68, 0.45, 0)
  armR.castShadow = true
  chairGroup.add(armR)

  const armRTop = new THREE.Mesh(armTopGeo, orange)
  armRTop.position.set(0.68, 0.68, 0)
  chairGroup.add(armRTop)

  const legGeo = new THREE.CylinderGeometry(0.04, 0.05, 0.15, 8)
  const positions: [number, number][] = [[-0.6, -0.5], [0.6, -0.5], [-0.6, 0.5], [0.6, 0.5]]
  positions.forEach(([x, z]) => {
    const leg = new THREE.Mesh(legGeo, metal)
    leg.position.set(x, 0.05, z)
    leg.castShadow = true
    chairGroup.add(leg)
  })

  chairGroup.position.set(0, chairY, 0)
  chairGroup.scale.setScalar(1.2)
  scene.add(chairGroup)
}

function createPhoneScene() {
  if (!scene) return

  phoneMarker = new THREE.Group()

  const glow = new THREE.Mesh(
    new THREE.RingGeometry(0.5, 2, 64),
    new THREE.MeshBasicMaterial({ color: 0x6366f1, side: THREE.DoubleSide, transparent: true, opacity: 0.15 })
  )
  glow.rotation.x = -Math.PI / 2
  glow.position.y = -0.49
  phoneMarker.add(glow)

  scene.add(phoneMarker)

  phoneGroup = new THREE.Group()

  const phoneFrame = new THREE.Mesh(
    new THREE.BoxGeometry(1.4, 2.8, 0.12),
    new THREE.MeshStandardMaterial({ color: 0x0f0f0f, metalness: 0.95, roughness: 0.05 })
  )
  phoneFrame.castShadow = true
  phoneGroup.add(phoneFrame)

  const bezel = new THREE.Mesh(
    new THREE.PlaneGeometry(1.3, 2.65),
    new THREE.MeshBasicMaterial({ color: 0x000000 })
  )
  bezel.position.z = 0.061
  phoneGroup.add(bezel)

  const screenBg = new THREE.Mesh(
    new THREE.PlaneGeometry(1.25, 2.55),
    new THREE.MeshBasicMaterial({ color: 0x0f172a })
  )
  screenBg.position.z = 0.062
  phoneGroup.add(screenBg)

  const statusBar = new THREE.Mesh(
    new THREE.PlaneGeometry(1.25, 0.08),
    new THREE.MeshBasicMaterial({ color: 0x1e293b })
  )
  statusBar.position.set(0, 1.2, 0.063)
  phoneGroup.add(statusBar)

  const header = new THREE.Mesh(
    new THREE.PlaneGeometry(1.25, 0.18),
    new THREE.MeshBasicMaterial({ color: 0x6366f1 })
  )
  header.position.set(0, 1.05, 0.063)
  phoneGroup.add(header)

  const cardColors = [0x334155, 0x3f4f5f, 0x2d3d4d, 0x384858, 0x3a4a5a, 0x2f3f4f]
  const accentColors = [0xf59e0b, 0x22d3ee, 0x8b5cf6, 0x10b981, 0xec4899, 0x14b8a6]

  for (let row = 0; row < 3; row++) {
    for (let col = 0; col < 2; col++) {
      const idx = row * 2 + col

      const card = new THREE.Mesh(
        new THREE.PlaneGeometry(0.55, 0.7),
        new THREE.MeshBasicMaterial({ color: cardColors[idx] })
      )
      const x = (col - 0.5) * 0.6
      const y = 0.55 - row * 0.75
      card.position.set(x, y, 0.064)
      phoneGroup.add(card)

      const img = new THREE.Mesh(
        new THREE.PlaneGeometry(0.48, 0.4),
        new THREE.MeshBasicMaterial({ color: accentColors[idx], transparent: true, opacity: 0.3 })
      )
      img.position.set(x, y + 0.1, 0.065)
      phoneGroup.add(img)

      const icon = new THREE.Group()
      const iconMat = new THREE.MeshBasicMaterial({ color: accentColors[idx] })

      const iconSeat = new THREE.Mesh(new THREE.PlaneGeometry(0.18, 0.06), iconMat)
      iconSeat.position.y = -0.02
      icon.add(iconSeat)
      const iconBack = new THREE.Mesh(new THREE.PlaneGeometry(0.18, 0.12), iconMat)
      iconBack.position.y = 0.05
      icon.add(iconBack)
      const iconLegL = new THREE.Mesh(new THREE.PlaneGeometry(0.03, 0.08), iconMat)
      iconLegL.position.set(-0.06, -0.08, 0)
      icon.add(iconLegL)
      const iconLegR = new THREE.Mesh(new THREE.PlaneGeometry(0.03, 0.08), iconMat)
      iconLegR.position.set(0.06, -0.08, 0)
      icon.add(iconLegR)

      icon.position.set(x, y + 0.1, 0.066)
      phoneGroup.add(icon)

      const textLine1 = new THREE.Mesh(
        new THREE.PlaneGeometry(0.35, 0.04),
        new THREE.MeshBasicMaterial({ color: 0x94a3b8 })
      )
      textLine1.position.set(x - 0.05, y - 0.22, 0.065)
      phoneGroup.add(textLine1)

      const textLine2 = new THREE.Mesh(
        new THREE.PlaneGeometry(0.2, 0.03),
        new THREE.MeshBasicMaterial({ color: 0x64748b })
      )
      textLine2.position.set(x - 0.12, y - 0.28, 0.065)
      phoneGroup.add(textLine2)
    }
  }

  const navBar = new THREE.Mesh(
    new THREE.PlaneGeometry(1.25, 0.15),
    new THREE.MeshBasicMaterial({ color: 0x1e293b })
  )
  navBar.position.set(0, -1.15, 0.063)
  phoneGroup.add(navBar)

  for (let i = 0; i < 4; i++) {
    const navIcon = new THREE.Mesh(
      new THREE.PlaneGeometry(0.06, 0.06),
      new THREE.MeshBasicMaterial({ color: i === 0 ? 0x6366f1 : 0x64748b })
    )
    navIcon.position.set(-0.35 + i * 0.23, -1.15, 0.064)
    phoneGroup.add(navIcon)
  }

  const notch = new THREE.Mesh(
    new THREE.CircleGeometry(0.03, 16),
    new THREE.MeshBasicMaterial({ color: 0x1e293b })
  )
  notch.position.set(0, 1.2, 0.064)
  phoneGroup.add(notch)

  const sideBtn = new THREE.Mesh(
    new THREE.BoxGeometry(0.02, 0.15, 0.08),
    new THREE.MeshStandardMaterial({ color: 0x1f1f1f, metalness: 0.9, roughness: 0.1 })
  )
  sideBtn.position.set(0.71, 0.3, 0)
  phoneGroup.add(sideBtn)

  phoneGroup.position.set(0, 1.4, 0)
  phoneGroup.rotation.set(0.15, -0.2, 0)
  scene.add(phoneGroup)
}

function resetChairAnimation() {
  chairY = 4
  chairVelocity = 0
  chairLanded = false
  chairLandedTime = 0
  chairLandedRotation = 0
  animationTime.value = 0
  if (chairGroup) {
    chairGroup.position.set(0, chairY, 0)
    chairGroup.rotation.set(0, 0, 0)
  }
}

function switchScene() {
  if (currentScene.value === 'chair') {
    currentScene.value = 'phone'
    chairGroup.visible = false
    chairMarker.visible = false
    phoneGroup.visible = true
    phoneMarker.visible = true
  } else {
    currentScene.value = 'chair'
    resetChairAnimation()
    chairGroup.visible = true
    chairMarker.visible = true
    phoneGroup.visible = false
    phoneMarker.visible = false
  }
}

function animate() {
  if (!renderer || !scene || !camera || !clock) return
  frameId = requestAnimationFrame(animate)

  const t = clock.getElapsedTime()

  if (t - lastSwitch > SCENE_DURATION) {
    lastSwitch = t
    switchScene()
  }

  // Track time since scene switch for text animations
  animationTime.value = t - lastSwitch

  if (currentScene.value === 'chair') {
    animateChair(t)
  } else {
    animatePhone(t)
  }

  renderer.render(scene, camera)
}

function animateChair(t: number) {
  if (!chairLanded) {
    chairVelocity -= 0.04
    chairY += chairVelocity
    if (chairY <= 0) {
      chairY = 0
      chairVelocity *= -0.35
      if (Math.abs(chairVelocity) < 0.015) {
        chairLanded = true
        // Capture current rotation and time at landing for smooth transition
        chairLandedTime = t
        chairLandedRotation = chairGroup.rotation.y
      }
    }
    chairGroup.position.y = chairY
    chairGroup.rotation.y = t * 2
    chairGroup.rotation.z = Math.sin(t * 5) * 0.03
  } else {
    // Continue rotation from where it landed, at slower speed
    const timeSinceLanding = t - chairLandedTime
    chairGroup.position.y = Math.sin(t * 1.2) * 0.04
    chairGroup.rotation.y = chairLandedRotation + timeSinceLanding * 0.5
    chairGroup.rotation.z = 0
  }

  const s = 1 + Math.sin(t * 2.5) * 0.03
  chairMarker.scale.set(s, 1, s)
  chairMarker.rotation.y = t * 0.15
}

function animatePhone(t: number) {
  phoneGroup.position.y = 1.4 + Math.sin(t * 1.2) * 0.06
  phoneGroup.rotation.y = -0.2 + Math.sin(t * 0.5) * 0.15
  phoneGroup.rotation.x = 0.15 + Math.sin(t * 0.8) * 0.03

  const s = 1 + Math.sin(t * 2) * 0.05
  phoneMarker.scale.set(s, 1, s)
}

function resize() {
  if (!canvas.value || !renderer || !camera) return
  const parent = canvas.value.parentElement
  if (!parent) return
  const width = parent.clientWidth
  const height = parent.clientHeight
  renderer.setSize(width, height)
  camera.aspect = width / height
  camera.updateProjectionMatrix()
}

function cleanup() {
  if (frameId) cancelAnimationFrame(frameId)
  renderer?.dispose()
  renderer = null
  scene = null
  camera = null
}

onMounted(() => {
  setTimeout(init, 50)
  window.addEventListener('resize', resize)
})

onBeforeUnmount(() => {
  window.removeEventListener('resize', resize)
  cleanup()
})
</script>

<template>
  <div class="w-full h-full min-h-[400px] relative">
    <canvas ref="canvas" class="w-full h-full" />

    <!-- Chair scene text overlay -->
    <Transition name="slide-fade">
      <div
        v-if="chairTextVisible"
        class="absolute -right-32 lg:-right-48 xl:-right-56 top-1/2 -translate-y-1/2 text-white max-w-[220px] lg:max-w-[260px]"
      >
        <div class="bg-slate-800/80 backdrop-blur-md rounded-2xl p-5 lg:p-7 border border-white/10 shadow-2xl">
          <div class="text-sm lg:text-base text-indigo-400 font-semibold mb-3">{{ t('home.hero3d.chair.title') }}</div>
          <div class="space-y-3 text-sm lg:text-base">
            <div class="flex justify-between gap-4">
              <span class="text-slate-400">{{ t('home.hero3d.chair.dimensions') }}</span>
              <span class="text-white font-medium">{{ t('home.hero3d.chair.dimensionsValue') }}</span>
            </div>
            <div class="flex justify-between gap-4">
              <span class="text-slate-400">{{ t('home.hero3d.chair.materials') }}</span>
              <span class="text-white font-medium">{{ t('home.hero3d.chair.materialsValue') }}</span>
            </div>
            <div class="flex justify-between gap-4">
              <span class="text-slate-400">{{ t('home.hero3d.chair.color') }}</span>
              <span class="flex items-center gap-1.5">
                <span class="w-3.5 h-3.5 rounded-full bg-amber-500"></span>
                <span class="text-white font-medium">{{ t('home.hero3d.chair.colorValue') }}</span>
              </span>
            </div>
            <div class="flex justify-between gap-4 pt-3 border-t border-white/10">
              <span class="text-slate-400">{{ t('home.hero3d.chair.price') }}</span>
              <span class="text-indigo-400 font-bold text-lg">{{ t('home.hero3d.chair.priceValue') }}</span>
            </div>
          </div>
        </div>
        <div class="mt-4 text-center">
          <div class="inline-flex items-center gap-2 text-sm text-slate-400">
            <span class="w-2.5 h-2.5 bg-green-500 rounded-full animate-pulse"></span>
            {{ t('home.hero3d.chair.arInfo') }}
          </div>
        </div>
      </div>
    </Transition>

    <!-- Phone scene text overlay -->
    <Transition name="slide-fade">
      <div
        v-if="phoneTextVisible"
        class="absolute left-4 lg:left-8 xl:left-12 top-1/2 -translate-y-1/2 text-white max-w-[240px] lg:max-w-[320px]"
      >
        <div class="space-y-5">
          <div>
            <div class="text-3xl lg:text-4xl font-bold bg-gradient-to-r from-indigo-400 to-cyan-400 bg-clip-text text-transparent">
              {{ t('home.hero3d.showroom.title') }}
            </div>
            <div class="text-slate-400 text-base lg:text-lg mt-2">
              {{ t('home.hero3d.showroom.subtitle') }}
            </div>
          </div>
          <div class="space-y-3 text-sm lg:text-base">
            <div class="flex items-center gap-3">
              <span class="w-7 h-7 rounded-lg bg-indigo-500/20 flex items-center justify-center text-indigo-400">✓</span>
              <span class="text-slate-300">{{ t('home.hero3d.showroom.feature1') }}</span>
            </div>
            <div class="flex items-center gap-3">
              <span class="w-7 h-7 rounded-lg bg-indigo-500/20 flex items-center justify-center text-indigo-400">✓</span>
              <span class="text-slate-300">{{ t('home.hero3d.showroom.feature2') }}</span>
            </div>
            <div class="flex items-center gap-3">
              <span class="w-7 h-7 rounded-lg bg-indigo-500/20 flex items-center justify-center text-indigo-400">✓</span>
              <span class="text-slate-300">{{ t('home.hero3d.showroom.feature3') }}</span>
            </div>
          </div>
        </div>
      </div>
    </Transition>

    <!-- Scene indicator -->
    <div class="absolute bottom-4 left-1/2 -translate-x-1/2 flex gap-2">
      <div
        class="h-1.5 rounded-full transition-all duration-500"
        :class="currentScene === 'chair' ? 'bg-indigo-500 w-8' : 'bg-white/30 w-1.5'"
      />
      <div
        class="h-1.5 rounded-full transition-all duration-500"
        :class="currentScene === 'phone' ? 'bg-indigo-500 w-8' : 'bg-white/30 w-1.5'"
      />
    </div>

    <!-- Loading -->
    <Transition name="fade">
      <div v-if="!ready" class="absolute inset-0 flex items-center justify-center bg-slate-900/80 backdrop-blur-sm">
        <div class="w-16 h-16 border-4 border-indigo-500 border-t-transparent rounded-full animate-spin" />
      </div>
    </Transition>
  </div>
</template>

<style scoped>
.fade-leave-active {
  transition: opacity 0.8s ease-out;
}
.fade-leave-to {
  opacity: 0;
}

.slide-fade-enter-active {
  transition: all 0.6s cubic-bezier(0.16, 1, 0.3, 1);
}
.slide-fade-leave-active {
  transition: all 0.4s ease-in;
}
.slide-fade-enter-from {
  opacity: 0;
  transform: translateX(30px) translateY(-50%);
}
.slide-fade-leave-to {
  opacity: 0;
  transform: translateX(-30px) translateY(-50%);
}
</style>
