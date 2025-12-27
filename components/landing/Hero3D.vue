<script setup lang="ts">
import * as THREE from 'three'
import { onMounted, onBeforeUnmount, ref } from 'vue'

const canvas = ref<HTMLCanvasElement | null>(null)
const ready = ref(false)

let renderer: THREE.WebGLRenderer | null = null
let scene: THREE.Scene | null = null
let camera: THREE.PerspectiveCamera | null = null
let clock: THREE.Clock | null = null
let frameId = 0

let chair: THREE.Group
let marker: THREE.Group

let chairY = 4
let chairVelocity = 0
let chairLanded = false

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

  // AR Marker
  marker = new THREE.Group()

  const ring = new THREE.Mesh(
    new THREE.RingGeometry(1.6, 1.8, 64),
    new THREE.MeshBasicMaterial({ color: 0x6366f1, side: THREE.DoubleSide, transparent: true, opacity: 0.9 })
  )
  ring.rotation.x = -Math.PI / 2
  ring.position.y = -0.49
  marker.add(ring)

  const innerRing = new THREE.Mesh(
    new THREE.RingGeometry(1.1, 1.2, 64),
    new THREE.MeshBasicMaterial({ color: 0x22d3ee, side: THREE.DoubleSide, transparent: true, opacity: 0.6 })
  )
  innerRing.rotation.x = -Math.PI / 2
  innerRing.position.y = -0.48
  marker.add(innerRing)

  const grid = new THREE.GridHelper(3.2, 10, 0x6366f1, 0x6366f1)
  grid.position.y = -0.47
  const gridMat = grid.material as THREE.Material
  gridMat.opacity = 0.2
  gridMat.transparent = true
  marker.add(grid)

  scene.add(marker)

  // Chair (bigger)
  chair = new THREE.Group()
  const orange = new THREE.MeshStandardMaterial({ color: 0xf59e0b, roughness: 0.6 })
  const yellow = new THREE.MeshStandardMaterial({ color: 0xfbbf24, roughness: 0.7 })
  const metal = new THREE.MeshStandardMaterial({ color: 0x71717a, metalness: 0.8, roughness: 0.2 })

  // Seat
  const seat = new THREE.Mesh(new THREE.BoxGeometry(1.5, 0.25, 1.3), orange)
  seat.position.y = 0.25
  seat.castShadow = true
  chair.add(seat)

  // Cushion
  const cushion = new THREE.Mesh(new THREE.BoxGeometry(1.3, 0.12, 1.1), yellow)
  cushion.position.set(0, 0.43, 0)
  cushion.castShadow = true
  chair.add(cushion)

  // Back
  const back = new THREE.Mesh(new THREE.BoxGeometry(1.5, 1, 0.18), orange)
  back.position.set(0, 0.75, -0.56)
  back.castShadow = true
  chair.add(back)

  // Back cushion
  const backCushion = new THREE.Mesh(new THREE.BoxGeometry(1.3, 0.8, 0.1), yellow)
  backCushion.position.set(0, 0.7, -0.4)
  backCushion.castShadow = true
  chair.add(backCushion)

  // Arms
  const armGeo = new THREE.BoxGeometry(0.15, 0.4, 1)
  const armTopGeo = new THREE.BoxGeometry(0.2, 0.08, 1.1)

  const armL = new THREE.Mesh(armGeo, orange)
  armL.position.set(-0.68, 0.45, 0)
  armL.castShadow = true
  chair.add(armL)

  const armLTop = new THREE.Mesh(armTopGeo, orange)
  armLTop.position.set(-0.68, 0.68, 0)
  chair.add(armLTop)

  const armR = new THREE.Mesh(armGeo, orange)
  armR.position.set(0.68, 0.45, 0)
  armR.castShadow = true
  chair.add(armR)

  const armRTop = new THREE.Mesh(armTopGeo, orange)
  armRTop.position.set(0.68, 0.68, 0)
  chair.add(armRTop)

  // Legs
  const legGeo = new THREE.CylinderGeometry(0.04, 0.05, 0.15, 8)
  const positions: [number, number][] = [[-0.6, -0.5], [0.6, -0.5], [-0.6, 0.5], [0.6, 0.5]]
  positions.forEach(([x, z]) => {
    const leg = new THREE.Mesh(legGeo, metal)
    leg.position.set(x, 0.05, z)
    leg.castShadow = true
    chair.add(leg)
  })

  chair.position.y = chairY
  chair.scale.setScalar(1.2)
  scene.add(chair)

  ready.value = true
  animate()
}

function animate() {
  if (!renderer || !scene || !camera || !clock) return
  frameId = requestAnimationFrame(animate)

  const t = clock.getElapsedTime()

  // Chair physics & rotation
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
    chair.position.y = chairY
    chair.rotation.y = t * 2
    chair.rotation.z = Math.sin(t * 5) * 0.03
  } else {
    // Floating and rotating
    chair.position.y = Math.sin(t * 1.2) * 0.04
    chair.rotation.y = t * 0.5
    chair.rotation.z = 0
  }

  // Marker pulse
  const s = 1 + Math.sin(t * 2.5) * 0.03
  marker.scale.set(s, 1, s)
  marker.rotation.y = t * 0.15

  renderer.render(scene, camera)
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
