<template>
  <div v-if="show" class="modal-overlay" @click.self="$emit('close')">
    <div class="modal-content">
      <div class="modal-header">
        <h2 class="text-xl font-bold text-white">{{ $t('dashboard.models.upload.title') }}</h2>
        <button @click="$emit('close')" class="text-slate-400 hover:text-white transition-colors">✕</button>
      </div>

      <div class="modal-body">
        <!-- Upload Zone -->
        <div 
          class="upload-zone" 
          :class="{ 'dragging': isDragging, 'has-file': modelFile }"
          @dragover.prevent="isDragging = true"
          @dragleave.prevent="isDragging = false"
          @drop.prevent="handleDrop"
        >
          <div class="space-y-4">
            <div class="text-5xl mb-4 block animate-bounce-slow">
              <span v-if="!modelFile">📦</span>
              <span v-else>✅</span>
            </div>
            <div v-if="!modelFile" class="space-y-2">
              <h3 class="text-lg font-medium text-white">{{ $t('dashboard.models.upload.dragDrop') || 'Glissez-déposez votre fichier 3D' }}</h3>
              <p class="text-slate-400 text-sm">{{ $t('dashboard.models.upload.subtitle') }}</p>
            </div>
            <div v-else class="space-y-2">
              <h3 class="text-lg font-medium text-white">{{ modelFile.name }}</h3>
              <p class="text-slate-400 text-sm">{{ (modelFile.size / 1024 / 1024).toFixed(2) }} MB</p>
              <button @click="clearUpload" class="text-xs text-red-400 hover:text-red-300 underline mt-2">{{ $t('common.remove') || 'Retirer' }}</button>
            </div>
            
            <input 
              type="file" 
              @change="handleFileChange" 
              accept=".glb,.gltf,.usdz,.zip" 
              class="hidden"
              id="model-upload-input"
            />
            <label v-if="!modelFile" for="model-upload-input" class="inline-block mt-4 px-6 py-2.5 bg-indigo-600 hover:bg-indigo-700 rounded-xl cursor-pointer transition-all text-white font-medium shadow-lg hover:shadow-indigo-500/25 transform hover:-translate-y-0.5">
              {{ $t('common.browse') }}
            </label>
          </div>
        </div>

        <!-- Form (appears when file selected) -->
        <transition name="fade">
          <form v-if="modelFile" @submit.prevent="uploadModel" class="mt-6 space-y-4">
            <div>
              <label class="block text-xs font-medium text-slate-400 mb-1.5 ml-1">{{ $t('dashboard.models.edit.name') }} *</label>
              <input 
                v-model="modelName" 
                required 
                class="w-full px-4 py-3 bg-slate-900/50 border border-white/10 rounded-xl text-white focus:outline-none focus:border-indigo-500 transition-colors placeholder:text-slate-600" 
                :placeholder="$t('dashboard.models.edit.namePlaceholder') || 'Ex: Canapé Design'"
              />
            </div>
            
            <div>
              <label class="block text-xs font-medium text-slate-400 mb-1.5 ml-1">{{ $t('dashboard.models.edit.shortDescription') }}</label>
              <input 
                v-model="modelDesc" 
                class="w-full px-4 py-3 bg-slate-900/50 border border-white/10 rounded-xl text-white focus:outline-none focus:border-indigo-500 transition-colors placeholder:text-slate-600" 
                :placeholder="$t('dashboard.models.edit.descPlaceholder') || 'Brève description...'"
              />
            </div>

            <div class="flex gap-3 justify-end pt-2">
              <button type="button" @click="$emit('close')" class="px-5 py-2.5 text-slate-400 hover:text-white transition-colors font-medium text-sm">{{ $t('common.cancel') }}</button>
              <button 
                type="submit" 
                :disabled="uploading" 
                class="px-6 py-2.5 bg-indigo-600 text-white rounded-xl hover:bg-indigo-700 transition-all font-bold text-sm shadow-lg hover:shadow-indigo-500/25 disabled:opacity-70 disabled:cursor-not-allowed flex items-center gap-2"
              >
                <span v-if="uploading" class="animate-spin text-lg">⟳</span>
                {{ uploading ? $t('dashboard.models.upload.uploading') : $t('dashboard.models.upload.submit') }}
              </button>
            </div>
          </form>
        </transition>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref } from 'vue'
import { useToast } from '~/composables/useToast'
import { useApi } from '~/composables/useApi'
import { useI18n } from 'vue-i18n'

const props = defineProps<{
  show: boolean
}>()

const emit = defineEmits(['close', 'upload-success'])

const { t } = useI18n()
const toast = useToast()

// State
const isDragging = ref(false)
const modelFile = ref<File | null>(null)
const modelName = ref('')
const modelDesc = ref('')
const uploading = ref(false)

const handleDrop = (e: DragEvent) => {
  isDragging.value = false
  const files = e.dataTransfer?.files
  if (files && files[0]) {
    processFile(files[0])
  }
}

const handleFileChange = (e: Event) => {
  const files = (e.target as HTMLInputElement).files
  if (files && files[0]) {
    processFile(files[0])
  }
}

const processFile = (file: File) => {
  // Validate file type
  const validExtensions = ['.glb', '.gltf', '.usdz', '.zip']
  const fileName = file.name.toLowerCase()
  if (!validExtensions.some(ext => fileName.endsWith(ext))) {
    toast.error(t('dashboard.models.upload.invalidFormat') || 'Format non supporté. Utilisez GLB, GLTF, USDZ ou ZIP.')
    return
  }

  modelFile.value = file
  // Auto-fill name from filename if empty
  if (!modelName.value) {
    modelName.value = file.name.replace(/\.[^/.]+$/, '').replace(/[-_]/g, ' ')
    // Capitalize first letter of each word
    modelName.value = modelName.value.replace(/\b\w/g, c => c.toUpperCase())
  }
}

const clearUpload = () => {
  modelFile.value = null
  // We keep the name/desc in case accidental clear, but usually we might want to clear them too?
  // Let's clear them to reset state completely
  modelName.value = ''
  modelDesc.value = ''
  
  // Reset input value to allow re-selecting same file
  const input = document.getElementById('model-upload-input') as HTMLInputElement
  if (input) input.value = ''
}

const uploadModel = async () => {
  if (!modelFile.value || !modelName.value) return
  uploading.value = true
  
  const formData = new FormData()
  formData.append('file', modelFile.value)
  formData.append('name', modelName.value)
  if (modelDesc.value) formData.append('description', modelDesc.value)

  try {
    const response = await useApi('/api/models', {
      method: 'POST',
      body: formData
    })
    
    toast.success(t('dashboard.models.upload.success'))
    emit('upload-success', response)
    clearUpload()
    emit('close')
  } catch (e: any) {
    console.error(e)
    toast.error(e.data?.message || t('dashboard.models.upload.error'))
  } finally {
    uploading.value = false
  }
}
</script>

<style scoped>
.modal-overlay {
  position: fixed;
  inset: 0;
  background: rgba(15, 23, 42, 0.8);
  backdrop-filter: blur(8px);
  display: flex;
  align-items: center;
  justify-content: center;
  z-index: 1000;
  animation: fade-in 0.2s ease-out;
}

.modal-content {
  background: #1e293b;
  border: 1px solid rgba(255, 255, 255, 0.1);
  border-radius: 24px;
  width: 90%;
  max-width: 550px;
  max-height: 90vh;
  overflow-y: auto;
  box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
  animation: slide-up 0.3s cubic-bezier(0.16, 1, 0.3, 1);
}

.modal-header {
  padding: 20px 24px;
  border-bottom: 1px solid rgba(255, 255, 255, 0.05);
  display: flex;
  justify-content: space-between;
  align-items: center;
}

.modal-body {
  padding: 24px;
}

.upload-zone {
  border: 2px dashed rgba(255, 255, 255, 0.1);
  border-radius: 16px;
  padding: 40px 20px;
  text-align: center;
  background: rgba(255, 255, 255, 0.02);
  transition: all 0.3s ease;
}

.upload-zone.dragging {
  border-color: #6366f1;
  background: rgba(99, 102, 241, 0.1);
}

.upload-zone.has-file {
  border-color: #10b981;
  background: rgba(16, 185, 129, 0.05);
  padding: 30px 20px;
}

@keyframes fade-in {
  from { opacity: 0; }
  to { opacity: 1; }
}

@keyframes slide-up {
  from { opacity: 0; transform: translateY(20px) scale(0.95); }
  to { opacity: 1; transform: translateY(0) scale(1); }
}

@keyframes bounce-slow {
  0%, 100% { transform: translateY(0); }
  50% { transform: translateY(-10px); }
}

.animate-bounce-slow {
  animation: bounce-slow 2s infinite;
}

.fade-enter-active,
.fade-leave-active {
  transition: opacity 0.3s ease, transform 0.3s ease;
}

.fade-enter-from,
.fade-leave-to {
  opacity: 0;
  transform: translateY(-10px);
}
</style>
