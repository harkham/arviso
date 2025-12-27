<script setup lang="ts">
import * as THREE from 'three'
import { onMounted, onBeforeUnmount, ref } from 'vue'

const container = ref<HTMLElement | null>(null)
let scene: THREE.Scene
let camera: THREE.PerspectiveCamera
let renderer: THREE.WebGLRenderer
let geometry: THREE.IcosahedronGeometry
let material: THREE.MeshPhysicalMaterial
let mesh: THREE.Mesh
let animationId: number

const init = () => {
  if (!container.value) return

  // Scene
  scene = new THREE.Scene()
  
  // Camera
  camera = new THREE.PerspectiveCamera(75, container.value.clientWidth / container.value.clientHeight, 0.1, 1000)
  camera.position.z = 4

  // Renderer
  renderer = new THREE.WebGLRenderer({ alpha: true, antialias: true })
  renderer.setSize(container.value.clientWidth, container.value.clientHeight)
  renderer.setPixelRatio(Math.min(window.devicePixelRatio, 2))
  container.value.appendChild(renderer.domElement)

  // Object
  geometry = new THREE.IcosahedronGeometry(1.4, 0)
  material = new THREE.MeshPhysicalMaterial({
    color: 0x6366f1, // Indigo-500
    roughness: 0,
    metalness: 0.2,
    transmission: 0, // Not glass, but shiny plastic
    clearcoat: 1,
    clearcoatRoughness: 0.1,
    reflectivity: 1,
    emissive: 0x4f46e5,
    emissiveIntensity: 0.2,
    wireframe: false
  })
  
  // Add wireframe overlay for tech feel
  mesh = new THREE.Mesh(geometry, material)
  
  const wireframeGeo = new THREE.WireframeGeometry(geometry)
  const wireframeMat = new THREE.LineBasicMaterial({ color: 0xa5b4fc, transparent: true, opacity: 0.3 })
  const wireframe = new THREE.LineSegments(wireframeGeo, wireframeMat)
  mesh.add(wireframe)

  scene.add(mesh)

  // Lights
  const ambientLight = new THREE.AmbientLight(0xffffff, 0.5)
  scene.add(ambientLight)

  const pointLight = new THREE.PointLight(0xffffff, 1)
  pointLight.position.set(5, 5, 5)
  scene.add(pointLight)

  const pointLight2 = new THREE.PointLight(0xec4899, 2) // Pink light
  pointLight2.position.set(-5, -5, 2)
  scene.add(pointLight2)

  animate()
}

const animate = () => {
  animationId = requestAnimationFrame(animate)

  if (mesh) {
    mesh.rotation.x += 0.002
    mesh.rotation.y += 0.003
    
    // Float effect
    const time = Date.now() * 0.001
    mesh.position.y = Math.sin(time) * 0.2
  }

  renderer.render(scene, camera)
}

const onResize = () => {
  if (!container.value || !camera || !renderer) return
  
  camera.aspect = container.value.clientWidth / container.value.clientHeight
  camera.updateProjectionMatrix()
  renderer.setSize(container.value.clientWidth, container.value.clientHeight)
}

onMounted(() => {
  init()
  window.addEventListener('resize', onResize)
})

onBeforeUnmount(() => {
  window.removeEventListener('resize', onResize)
  if (renderer) {
    renderer.dispose()
    if (container.value && renderer.domElement) {
        container.value.removeChild(renderer.domElement)
    }
  }
  if (animationId) cancelAnimationFrame(animationId)
})
</script>

<template>
  <div ref="container" class="w-full h-full min-h-[400px] flex items-center justify-center relative transform hover:scale-105 transition-transform duration-700">
    <div class="absolute inset-0 bg-gradient-to-tr from-indigo-500/20 to-purple-500/20 rounded-full blur-[100px]"></div>
  </div>
</template>
