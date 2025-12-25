<template>
  <div class="viewer-container" :style="containerStyle">
    <model-viewer
      :src="src"
      :ios-src="iosSrc"
      :alt="alt"
      ar
      ar-modes="scene-viewer quick-look"
      camera-controls
      auto-rotate-delay="0"
      autoplay
      animation-name="default"
      shadow-intensity="1"
      class="model-viewer"
      ref="viewerRef"
    >
      <div slot="progress-bar" class="progress-bar hide" slot-scope="scope">
          <div class="update-bar"></div>
      </div>
      <div v-if="!hideControls" class="controls-container">
        <button class="btn-icon" @click="showControls = !showControls" title="Settings">
          <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="3"></circle><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z"></path></svg>
        </button>
        
        <transition name="fade">
          <div v-if="showControls" class="control-menu">
             <button @click="toggleRotate" class="menu-item">
                <span>Auto-Rotate</span>
             </button>
             <button @click="resetCamera" class="menu-item">
                <span>Reset View</span>
             </button>
          </div>
        </transition>
      </div>

      <!-- AR Overlay Slot -->
      <slot name="overlay"></slot>
    </model-viewer>
  </div>
</template>

<script setup lang="ts">
import { ref, computed, watch, onMounted } from 'vue'

const props = defineProps({
  src: { type: String, required: true },
  iosSrc: { type: String, default: '' },
  alt: { type: String, default: 'A 3D model' },
  backgroundColor: { type: String, default: '' },
  autoRotate: { type: Boolean, default: true },
  hideControls: { type: Boolean, default: false }
})

const emit = defineEmits(['load', 'error', 'animations-found'])

const containerStyle = computed(() => {
  if (props.backgroundColor) {
    return { background: props.backgroundColor }
  }
  return {}
})

const viewerRef = ref<any>(null)

// Watch autoRotate prop and update model-viewer via JS property
watch(() => props.autoRotate, (newVal) => {
  if (viewerRef.value) {
    viewerRef.value.autoRotate = newVal
  }
})

const hasAnimations = ref(false)

const onModelLoad = (event: Event) => {
  if (viewerRef.value) {
    viewerRef.value.autoRotate = props.autoRotate
    
    // Check for animations immediately
    checkAnimations()
    
    // And verify again after a short delay to be sure
    setTimeout(checkAnimations, 500)
    setTimeout(checkAnimations, 2000)
    
    emit('load', event)
  }
}

const checkAnimations = () => {
    if (viewerRef.value && viewerRef.value.availableAnimations && viewerRef.value.availableAnimations.length > 0) {
        if (!hasAnimations.value) {
            hasAnimations.value = true
            emit('animations-found', true)
        }
    }
}

const showControls = ref(false)
const isAnimationPlaying = ref(true)

const toggleRotate = () => {
  const viewer = viewerRef.value
  if (viewer) {
    viewer.autoRotate = !viewer.autoRotate
  }
}

const resetCamera = () => {
  const viewer = viewerRef.value
  if (viewer) {
    viewer.cameraOrbit = '0deg 75deg 105%'
  }
}

// Animation controls
const toggleAnimation = () => {
  const viewer = viewerRef.value
  if (viewer) {
    if (isAnimationPlaying.value) {
      viewer.pause()
    } else {
      viewer.play()
    }
    isAnimationPlaying.value = !isAnimationPlaying.value
  }
}

const pauseAnimation = () => {
  const viewer = viewerRef.value
  if (viewer) {
    viewer.pause()
    isAnimationPlaying.value = false
  }
}

const playAnimation = () => {
  const viewer = viewerRef.value
  if (viewer) {
    viewer.play()
    isAnimationPlaying.value = true
  }
}

// Expose methods for parent components
defineExpose({
  toggleAnimation,
  pauseAnimation,
  playAnimation,
  isAnimationPlaying,
  viewerRef,
  hasAnimations
})
</script>

<style scoped>
.viewer-container {
  width: 100%;
  height: 100%;
  position: relative;
  background: radial-gradient(circle at center, #ffffff 0%, #e6e6e6 100%);
}

.model-viewer {
  width: 100%;
  height: 100%;
  --poster-color: transparent;
}

.ar-button {
  background-color: white;
  border-radius: 28px;
  border: 1px solid rgba(0,0,0,0.1);
  box-shadow: 0 4px 12px rgba(0,0,0,0.15);
  position: absolute;
  bottom: 30px;
  left: 50%;
  transform: translateX(-50%);
  padding: 12px 24px;
  font-family: inherit;
  font-weight: 600;
  font-size: 16px;
  color: #333;
  cursor: pointer;
  transition: transform 0.2s ease, box-shadow 0.2s ease;
  z-index: 10;
}

.ar-button:active {
  transform: translateX(-50%) scale(0.95);
  box-shadow: 0 2px 8px rgba(0,0,0,0.1);
}

.controls-container {
  position: absolute;
  top: 20px;
  right: 20px;
  display: flex;
  flex-direction: column;
  align-items: flex-end;
  gap: 10px;
  z-index: 100;
}

.btn-icon {
  width: 44px;
  height: 44px;
  border-radius: 50%;
  border: 1px solid rgba(255, 255, 255, 0.2);
  background: rgba(255, 255, 255, 0.1);
  backdrop-filter: blur(10px);
  color: white; /* Depends on background, assuming dark theme or mixed */
  color: #333;
  display: flex;
  align-items: center;
  justify-content: center;
  cursor: pointer;
  transition: all 0.2s;
}

/* Adjust icon color for light background of the viewer */
.btn-icon {
  background: rgba(255, 255, 255, 0.6);
  color: #333;
}

.btn-icon:hover {
  background: rgba(255, 255, 255, 0.8);
  transform: scale(1.05);
}

.control-menu {
  background: rgba(255, 255, 255, 0.7);
  backdrop-filter: blur(15px);
  border: 1px solid rgba(255, 255, 255, 0.4);
  border-radius: 12px;
  padding: 8px;
  display: flex;
  flex-direction: column;
  gap: 6px;
  min-width: 140px;
  box-shadow: 0 4px 15px rgba(0,0,0,0.1);
}

.menu-item {
  background: transparent;
  border: none;
  padding: 10px;
  text-align: left;
  border-radius: 8px;
  cursor: pointer;
  font-size: 14px;
  font-weight: 500;
  color: #333;
  transition: background 0.2s;
}

.menu-item:hover {
  background: rgba(0, 0, 0, 0.05);
}

.fade-enter-active,
.fade-leave-active {
  transition: opacity 0.2s;
}

.fade-enter-from,
.fade-leave-to {
  opacity: 0;
}

/* Hide loading bar when done (simplified) */
.progress-bar {
  /* default styles for model-viewer progress bar */
  display: block;
  width: 33%;
  height: 10%;
  max-height: 2%;
  position: absolute;
  left: 50%;
  top: 50%;
  transform: translate(-50%, -50%);
  border-radius: 25px;
  box-shadow: 0px 3px 10px 3px rgba(0, 0, 0, 0.5), 0px 0px 5px 1px rgba(0, 0, 0, 0.6);
  border: 1px solid rgba(255, 255, 255, 0.9);
  background-color: rgba(0, 0, 0, 0.5);
}

.progress-bar.hide {
  visibility: hidden;
  transition: visibility 0.3s;
}

.update-bar {
  background-color: rgba(255, 255, 255, 0.9);
  width: 0%;
  height: 100%;
  border-radius: 25px;
  float: left;
  transition: width 0.3s;
}
</style>
