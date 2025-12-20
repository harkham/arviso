<script setup lang="ts">
import { useSceneBuilder } from '~/composables/useSceneBuilder'
import { useAuth } from '~/composables/useAuth'

const { user, token } = useAuth()
const { init, addModel, removeSelected, setTransformMode, exportScene, cleanup, selectedObject, activeMode, isReady } = useSceneBuilder()

const canvasRef = ref<HTMLCanvasElement | null>(null)
const userModels = ref<any[]>([])
const exporting = ref(false)

const error = ref<string | null>(null)
const loading = ref(true)
const sidebarOpen = ref(false)

// Fetch user models and initialize scene
onMounted(async () => {
  if (token.value) {
    try {
        const { data, error: fetchError } = await useFetch('/api/models', {
            headers: { Authorization: `Bearer ${token.value}` }
        })

        if (fetchError.value) throw fetchError.value

        userModels.value = data.value as any[] || []
        console.log('Studio: Loaded models', userModels.value)
    } catch (e: any) {
        console.error('Studio: Failed to load models', e)
        error.value = e.message || 'Failed to load models'
    } finally {
        loading.value = false
    }
  } else {
      loading.value = false
      error.value = 'Not authenticated'
  }

  // Wait for next tick to ensure canvas is mounted
  await nextTick()

  if (canvasRef.value) {
    init(canvasRef.value)
  } else {
    console.error('Canvas ref is null')
  }
})

onBeforeUnmount(() => {
  cleanup()
})

const addingModel = ref(false)

const handleAddModel = async (model: any) => {
  if (!isReady.value) {
    console.error('Scene not ready')
    return
  }

  if (addingModel.value) return

  addingModel.value = true
  try {
    await addModel(`/storage/${model.file_path}`)
    console.log(`✅ Model ${model.name} added and auto-selected`)
    console.log('💡 You should now see colored arrows/circles on the model')
    console.log('💡 If not visible, check browser console for errors')
  } catch (e) {
    console.error('Failed to load model:', e)
    alert(`Impossible de charger le modèle ${model.name}`)
  } finally {
    addingModel.value = false
  }
}

const handleExport = async () => {
    exporting.value = true
    try {
        const blob = await exportScene()
        
        // Create FormData for upload
        const formData = new FormData()
        const filename = `studio_composition_${Date.now()}.glb`
        formData.append('file', blob, filename)
        formData.append('name', `Studio Composition ${new Date().toLocaleDateString('fr-FR')}`)
        formData.append('description', 'Created in Studio')

        // Upload to API
        const response = await fetch('/api/models', {
            method: 'POST',
            headers: { Authorization: `Bearer ${token.value}` },
            body: formData
        })

        if (!response.ok) throw new Error('Upload failed')
        
        const newModel = await response.json()
        
        // Navigate to viewer
        navigateTo(`/viewer?modelId=${newModel.id}`)
    } catch (e) {
        console.error('Export/Upload failed', e)
        alert('Échec de la sauvegarde. Veuillez réessayer.')
    } finally {
        exporting.value = false
    }
}
</script>

<template>
  <div class="studio-wrapper">
    <!-- Header / Mobile Toggle -->
    <div class="mobile-header">
       <button @click="sidebarOpen = !sidebarOpen" class="btn-menu">
         {{ sidebarOpen ? '✕' : '☰' }} Assets
       </button>
       <NuxtLink to="/dashboard" class="btn-dash">Exit</NuxtLink>
    </div>

    <!-- Sidebar -->
    <aside class="sidebar" :class="{ open: sidebarOpen }">
       <div class="sidebar-header desktop-only">
         <h3>Assets</h3>
         <NuxtLink to="/dashboard" class="link-small">Dashboard</NuxtLink>
       </div>
       <div class="assets-list">
         <div v-if="loading" class="state-msg">Loading...</div>
         <div v-else-if="error" class="state-msg error">{{ error }}</div>
         
         <div
           v-else
           v-for="model in userModels"
           :key="model.id"
           class="asset-item"
           :class="{ disabled: addingModel }"
           @click="handleAddModel(model)"
         >
            <div class="asset-icon">3D</div>
            <span>{{ model.name }}</span>
            <button class="btn-add">+</button>
         </div>
         
         <div v-if="!loading && !error && userModels.length === 0" class="empty">
            No models. <NuxtLink to="/dashboard">Upload first</NuxtLink>
         </div>
       </div>
    </aside>

    <!-- Main Viewport -->
    <main class="viewport">
        <canvas ref="canvasRef" class="webgl-canvas"></canvas>
        
        <div class="instructions" v-if="!selectedObject && isReady">
           <p>👈 Add a model from the sidebar</p>
           <p>👆 Click on a model to select and edit it</p>
        </div>

        <div class="scene-loading" v-if="!isReady">
           <div class="spinner"></div>
           <p>Initializing 3D Scene...</p>
        </div>
        
        <div class="toolbar" v-if="selectedObject">
            <div class="help-text">
                Drag the arrows/circles/squares to transform
            </div>
            <div class="tools-group">
                <button @click="setTransformMode('translate')" :class="{ active: activeMode === 'translate' }" title="Move (T)">
                    ↔️ Move
                </button>
                <button @click="setTransformMode('rotate')" :class="{ active: activeMode === 'rotate' }" title="Rotate (R)">
                    🔄 Rotate
                </button>
                <button @click="setTransformMode('scale')" :class="{ active: activeMode === 'scale' }" title="Scale (S)">
                    ⤢ Scale
                </button>
            </div>

            <div class="tools-group">
                <button @click="removeSelected" class="btn-danger" title="Delete (Del/Backspace)">🗑️ Delete</button>
            </div>
        </div>

        <div class="floating-action">
             <button @click="handleExport" class="btn-primary" :disabled="exporting">
                {{ exporting ? '...' : 'View AR' }}
            </button>
        </div>


    </main>
  </div>
</template>

<style scoped>
.studio-wrapper {
  display: flex;
  width: 100vw;
  height: 100vh;
  background: #1a1a1a;
  color: white;
}

.sidebar {
  width: 250px;
  background: #222;
  border-right: 1px solid #333;
  display: flex;
  flex-direction: column;
}

.sidebar-header {
  padding: 20px;
  border-bottom: 1px solid #333;
  display: flex;
  justify-content: space-between;
  align-items: baseline;
}

.link-small {
    font-size: 12px;
    color: #888;
    text-decoration: none;
}

.assets-list {
  padding: 10px;
  overflow-y: auto;
  flex: 1;
}

.asset-item {
  display: flex;
  align-items: center;
  gap: 10px;
  padding: 10px;
  background: #333;
  border-radius: 8px;
  margin-bottom: 8px;
  cursor: pointer;
  transition: background 0.2s;
}

.asset-item:hover {
  background: #444;
}

.asset-item.disabled {
  opacity: 0.5;
  cursor: wait;
  pointer-events: none;
}

.asset-icon {
  width: 30px;
  height: 30px;
  background: #000;
  border-radius: 4px;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 10px;
  font-weight: bold;
  color: #666;
}

.asset-item span {
    flex: 1;
    font-size: 14px;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.btn-add {
    background: none;
    border: none;
    color: #888;
    font-size: 18px;
    cursor: pointer;
}

.viewport {
  flex: 1;
  position: relative;
  background: #111;
}

.webgl-canvas {
  width: 100%;
  height: 100%;
  border: none;
  outline: none;
}

.toolbar {
  position: absolute;
  bottom: 20px;
  left: 50%;
  transform: translateX(-50%);
  background: rgba(40, 40, 40, 0.95);
  padding: 12px;
  border-radius: 12px;
  display: flex;
  flex-direction: column;
  gap: 8px;
  backdrop-filter: blur(10px);
  border: 1px solid rgba(255, 255, 255, 0.2);
  box-shadow: 0 4px 20px rgba(0,0,0,0.5);
}

.help-text {
    font-size: 11px;
    color: #aaa;
    text-align: center;
    padding-bottom: 4px;
    border-bottom: 1px solid rgba(255,255,255,0.1);
    margin-bottom: 4px;
}

.toolbar .tools-group {
    display: flex;
    gap: 8px;
}

.tools-group {
    display: flex;
    gap: 5px;
}

.toolbar button {
    background: #444;
    border: none;
    color: white;
    padding: 8px 12px;
    border-radius: 6px;
    cursor: pointer;
    font-size: 13px;
    font-weight: 500;
    transition: background 0.2s;
}

.toolbar button:hover {
    background: #555;
}

.toolbar button:disabled {
    opacity: 0.5;
    cursor: not-allowed;
}

.btn-danger {
    background: #8e2b2b !important;
}

.btn-danger:hover {
    background: #a93e3e !important;
}

.btn-primary {
    background: #6366f1 !important;
    color: white;
}

.btn-primary:hover {
    background: #4f46e5 !important;
}

.state-msg {
    padding: 20px;
    text-align: center;
    color: #888;
    font-size: 14px;
}

.state-msg.error {
    color: #ff6b6b;
}

.empty {
    padding: 20px;
    text-align: center;
    color: #888;
    font-size: 14px;
}

/* Mobile Header */
.mobile-header {
  display: none;
  position: absolute;
  top: 0; left: 0; right: 0;
  padding: 10px;
  background: #222;
  z-index: 20;
  justify-content: space-between;
  align-items: center;
}

.btn-menu {
  background: white;
  color: black;
  border: none;
  padding: 8px 12px;
  border-radius: 8px;
  font-weight: bold;
}

.btn-dash {
  color: #888;
  text-decoration: none;
  font-size: 14px;
}

@media (max-width: 768px) {
  .studio-wrapper {
    flex-direction: column;
  }
  
  .mobile-header {
    display: flex;
  }

  .sidebar {
    position: absolute;
    top: 50px; left: 0; bottom: 0;
    width: 250px;
    z-index: 15;
    transform: translateX(-100%);
    transition: transform 0.3s;
  }
  
  .sidebar.open {
    transform: translateX(0);
  }
  
  .desktop-only {
    display: none !important;
  }
  
  .viewport {
    height: 100vh;
    padding-top: 50px;
  }
  
  .toolbar {
    bottom: 80px;
    width: 90%;
    overflow-x: auto;
  }

  .floating-action {
    position: fixed;
    bottom: 20px;
    left: 50%;
    transform: translateX(-50%);
    z-index: 10;
    width: 90%;
  }

  .floating-action .btn-primary {
    width: 100%;
    padding: 15px;
    font-size: 16px;
    font-weight: 600;
    box-shadow: 0 4px 20px rgba(99, 102, 241, 0.5);
  }

  .instructions {
    top: 70px; /* Account for mobile header */
  }
}

.toolbar button.active {
    background: #6366f1;
    color: white;
}

.instructions {
    position: absolute;
    top: 60px; /* Below mobile header */
    left: 50%;
    transform: translateX(-50%);
    background: rgba(0,0,0,0.7);
    padding: 12px 20px;
    border-radius: 12px;
    pointer-events: none;
    text-align: center;
    width: max-content;
    border: 1px solid rgba(255,255,255,0.1);
}

.instructions p {
    margin: 4px 0;
    font-size: 14px;
    color: #fff;
}

.scene-loading {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    text-align: center;
    color: #888;
}

.spinner {
    width: 40px;
    height: 40px;
    border: 4px solid #333;
    border-top-color: #6366f1;
    border-radius: 50%;
    animation: spin 1s linear infinite;
    margin: 0 auto 10px;
}

@keyframes spin {
    to { transform: rotate(360deg); }
}

.floating-action {
    position: absolute;
    bottom: 20px;
    right: 20px;
    z-index: 10;
}

.floating-action .btn-primary {
    padding: 12px 24px;
    font-size: 15px;
    font-weight: 600;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    box-shadow: 0 4px 12px rgba(99, 102, 241, 0.4);
    transition: all 0.2s;
}
</style>
