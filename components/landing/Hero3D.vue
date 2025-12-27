<script setup lang="ts">
import * as THREE from 'three'
import { onMounted, onBeforeUnmount, ref } from 'vue'

const canvas = ref<HTMLCanvasElement | null>(null)
const ready = ref(false)
const currentScene = ref<'chair' | 'phone'>('chair')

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

// Scene switching
const SCENE_DURATION = 6 // seconds per scene
let lastSwitch = 0
let transitionProgress = 1

function init() {
  if (!canvas.value) return

  const parent = canvas.value.parentElement
  if (!parent) return

  const width = parent.clientWidth
  const height = parent.clientHeight

  // Renderer
  renderer = new THREE.WebGLRenderer({ canvas: canvas.value, alpha: true, antialias: true })
  renderer.setSize(width, height)
  renderer.setPixelRatio(Math.min(window.devicePixelRatio, 2))
  renderer.shadowMap.enabled = true

  // Scene & Camera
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

  const accent1 = new THREE.PointLight(0x6366f1, 2, 15)
  accent1.position.set(-4, 5, 4)
  scene.add(accent1)

  const accent2 = new THREE.PointLight(0x22d3ee, 1.5, 15)
  accent2.position.set(4, 3, -2)
  scene.add(accent2)

  // Floor
  const floor = new THREE.Mesh(
    new THREE.PlaneGeometry(30, 30),
    new THREE.ShadowMaterial({ opacity: 0.4 })
  )
  floor.rotation.x = -Math.PI / 2
  floor.position.y = -0.5
  floor.receiveShadow = true
  scene.add(floor)

  // Create both scenes
  createChairScene()
  createPhoneScene()

  // Initially show chair, hide phone
  phoneGroup.visible = false
  phoneMarker.visible = false

  ready.value = true
  animate()
}

function createChairScene() {
  if (!scene) return

  // AR Marker for chair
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

  // Chair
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

  chairGroup.position.y = chairY
  chairGroup.scale.setScalar(1.2)
  scene.add(chairGroup)
}

function createPhoneScene() {
  if (!scene) return

  // Phone marker (subtle glow on floor)
  phoneMarker = new THREE.Group()

  const glow = new THREE.Mesh(
    new THREE.RingGeometry(0.5, 2, 64),
    new THREE.MeshBasicMaterial({ color: 0x6366f1, side: THREE.DoubleSide, transparent: true, opacity: 0.15 })
  )
  glow.rotation.x = -Math.PI / 2
  glow.position.y = -0.49
  phoneMarker.add(glow)

  scene.add(phoneMarker)

  // Phone
  phoneGroup = new THREE.Group()

  // Phone frame (dark, sleek)
  const phoneFrame = new THREE.Mesh(
    new THREE.BoxGeometry(1.4, 2.8, 0.12),
    new THREE.MeshStandardMaterial({ color: 0x0f0f0f, metalness: 0.95, roughness: 0.05 })
  )
  phoneFrame.castShadow = true
  phoneGroup.add(phoneFrame)

  // Screen bezel
  const bezel = new THREE.Mesh(
    new THREE.PlaneGeometry(1.3, 2.65),
    new THREE.MeshBasicMaterial({ color: 0x000000 })
  )
  bezel.position.z = 0.061
  phoneGroup.add(bezel)

  // Screen background
  const screenBg = new THREE.Mesh(
    new THREE.PlaneGeometry(1.25, 2.55),
    new THREE.MeshBasicMaterial({ color: 0x0f172a })
  )
  screenBg.position.z = 0.062
  phoneGroup.add(screenBg)

  // Status bar
  const statusBar = new THREE.Mesh(
    new THREE.PlaneGeometry(1.25, 0.08),
    new THREE.MeshBasicMaterial({ color: 0x1e293b })
  )
  statusBar.position.set(0, 1.2, 0.063)
  phoneGroup.add(statusBar)

  // Header "AR2000"
  const header = new THREE.Mesh(
    new THREE.PlaneGeometry(1.25, 0.18),
    new THREE.MeshBasicMaterial({ color: 0x6366f1 })
  )
  header.position.set(0, 1.05, 0.063)
  phoneGroup.add(header)

  // Showroom cards (2 columns x 3 rows)
  const cardColors = [0x334155, 0x3f4f5f, 0x2d3d4d, 0x384858, 0x3a4a5a, 0x2f3f4f]
  const accentColors = [0xf59e0b, 0x22d3ee, 0x8b5cf6, 0x10b981, 0xec4899, 0x14b8a6]

  for (let row = 0; row < 3; row++) {
    for (let col = 0; col < 2; col++) {
      const idx = row * 2 + col

      // Card
      const card = new THREE.Mesh(
        new THREE.PlaneGeometry(0.55, 0.7),
        new THREE.MeshBasicMaterial({ color: cardColors[idx] })
      )
      const x = (col - 0.5) * 0.6
      const y = 0.55 - row * 0.75
      card.position.set(x, y, 0.064)
      phoneGroup.add(card)

      // Image placeholder (colored rectangle)
      const img = new THREE.Mesh(
        new THREE.PlaneGeometry(0.48, 0.4),
        new THREE.MeshBasicMaterial({ color: accentColors[idx], transparent: true, opacity: 0.3 })
      )
      img.position.set(x, y + 0.1, 0.065)
      phoneGroup.add(img)

      // Furniture icon silhouette
      const icon = new THREE.Group()
      const iconMat = new THREE.MeshBasicMaterial({ color: accentColors[idx] })

      // Simple chair silhouette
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

      // Text lines placeholder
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

  // Bottom nav bar
  const navBar = new THREE.Mesh(
    new THREE.PlaneGeometry(1.25, 0.15),
    new THREE.MeshBasicMaterial({ color: 0x1e293b })
  )
  navBar.position.set(0, -1.15, 0.063)
  phoneGroup.add(navBar)

  // Nav icons
  for (let i = 0; i < 4; i++) {
    const navIcon = new THREE.Mesh(
      new THREE.PlaneGeometry(0.06, 0.06),
      new THREE.MeshBasicMaterial({ color: i === 0 ? 0x6366f1 : 0x64748b })
    )
    navIcon.position.set(-0.35 + i * 0.23, -1.15, 0.064)
    phoneGroup.add(navIcon)
  }

  // Camera notch
  const notch = new THREE.Mesh(
    new THREE.CircleGeometry(0.03, 16),
    new THREE.MeshBasicMaterial({ color: 0x1e293b })
  )
  notch.position.set(0, 1.2, 0.064)
  phoneGroup.add(notch)

  // Side button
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
  transitionProgress = 0
}

function animate() {
  if (!renderer || !scene || !camera || !clock) return
  frameId = requestAnimationFrame(animate)

  const t = clock.getElapsedTime()

  // Scene switching
  if (t - lastSwitch > SCENE_DURATION) {
    lastSwitch = t
    switchScene()
  }

  // Transition fade
  if (transitionProgress < 1) {
    transitionProgress = Math.min(1, transitionProgress + 0.02)
  }

  // Animate current scene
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
      }
    }
    chairGroup.position.y = chairY
    chairGroup.rotation.y = t * 2
    chairGroup.rotation.z = Math.sin(t * 5) * 0.03
  } else {
    chairGroup.position.y = Math.sin(t * 1.2) * 0.04
    chairGroup.rotation.y = t * 0.5
    chairGroup.rotation.z = 0
  }

  const s = 1 + Math.sin(t * 2.5) * 0.03
  chairMarker.scale.set(s, 1, s)
  chairMarker.rotation.y = t * 0.15
}

function animatePhone(t: number) {
  // Phone floating and subtle rotation
  phoneGroup.position.y = 1.4 + Math.sin(t * 1.2) * 0.06
  phoneGroup.rotation.y = -0.2 + Math.sin(t * 0.5) * 0.15
  phoneGroup.rotation.x = 0.15 + Math.sin(t * 0.8) * 0.03

  // Glow pulse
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

    <!-- Scene indicator -->
    <div class="absolute bottom-4 left-1/2 -translate-x-1/2 flex gap-2">
      <div
        class="w-2 h-2 rounded-full transition-all duration-300"
        :class="currentScene === 'chair' ? 'bg-indigo-500 w-6' : 'bg-white/30'"
      />
      <div
        class="w-2 h-2 rounded-full transition-all duration-300"
        :class="currentScene === 'phone' ? 'bg-indigo-500 w-6' : 'bg-white/30'"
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
</style>
