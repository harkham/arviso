<template>
  <div class="viewer-container">
    <model-viewer
      :src="src"
      :ios-src="iosSrc"
      :alt="alt"
      ar
      ar-modes="webxr scene-viewer quick-look"
      camera-controls
      auto-rotate
      shadow-intensity="1"
      class="model-viewer"
      ref="viewerRef"
    >
      <div slot="progress-bar" class="progress-bar hide" slot-scope="scope">
          <div class="update-bar"></div>
      </div>
      
      <button slot="ar-button" class="ar-button">
          View in your space
      </button>

      <div class="controls">
        <div class="control-panel">
           <h3>Controls</h3>
           <button @click="toggleRotate">Toggle Rotation</button>
           <button @click="resetCamera">Reset Camera</button>
        </div>
      </div>
    </model-viewer>
  </div>
</template>

<script setup lang="ts">
import { ref, onMounted } from 'vue'

const props = defineProps({
  src: { type: String, required: true },
  iosSrc: { type: String, default: '' },
  alt: { type: String, default: 'A 3D model' }
})

const viewerRef = ref(null)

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

.controls {
  position: absolute;
  top: 20px;
  right: 20px;
  background: rgba(255, 255, 255, 0.8);
  backdrop-filter: blur(10px);
  padding: 16px;
  border-radius: 16px;
  box-shadow: 0 4px 20px rgba(0,0,0,0.08);
  display: flex;
  flex-direction: column;
  gap: 10px;
  max-width: 200px;
}

.control-panel h3 {
  margin: 0 0 10px 0;
  font-size: 14px;
  text-transform: uppercase;
  letter-spacing: 1px;
  color: #666;
}

.control-panel button {
  width: 100%;
  padding: 8px 12px;
  background: #0070f3;
  color: white;
  border: none;
  border-radius: 8px;
  font-weight: 500;
  cursor: pointer;
  margin-bottom: 8px;
  transition: background 0.2s;
}

.control-panel button:hover {
  background: #0051a2;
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
