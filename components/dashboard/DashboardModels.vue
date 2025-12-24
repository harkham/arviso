<template>
  <div class="bg-slate-800/50 backdrop-blur-xl border border-white/10 rounded-3xl p-6 md:p-8">
    <div class="flex justify-between items-center mb-6 border-b border-white/10 pb-4">
      <h2 class="text-xl font-bold text-white">{{ $t('dashboard.models.title') }}</h2>
    </div>
    
    <!-- Upload Zone -->
    <div 
      class="border-2 border-dashed border-white/10 rounded-2xl p-10 text-center mb-8 bg-white/[0.02] transition-all" 
      :class="{ 'border-indigo-500 bg-indigo-500/10': isDragging }"
      @dragover.prevent="isDragging = true"
      @dragleave.prevent="isDragging = false"
      @drop.prevent="handleDrop"
    >
      <div class="space-y-4">
        <div class="text-5xl mb-4 block">
          <span v-if="!modelFile">📦</span>
          <span v-else>✅</span>
        </div>
        <div v-if="!modelFile" class="space-y-2">
          <h3 class="text-lg font-medium text-white">{{ $t('dashboard.models.upload.title') }}</h3>
          <p class="text-slate-400">{{ $t('dashboard.models.upload.subtitle') }}</p>
        </div>
        <div v-else class="space-y-2">
          <h3 class="text-lg font-medium text-white">{{ modelFile.name }}</h3>
          <p class="text-slate-400">{{ (modelFile.size / 1024 / 1024).toFixed(2) }} MB</p>
        </div>
        
        <input 
          type="file" 
          @change="handleFileChange" 
          accept=".glb,.gltf,.zip" 
          class="hidden"
          id="model-file-input"
        />
        <label for="model-file-input" class="inline-block mt-4 px-5 py-2.5 bg-white/10 hover:bg-white/20 rounded-xl cursor-pointer transition-colors text-white font-medium" v-if="!modelFile">
          {{ $t('common.browse') }}
        </label>
      </div>
      
      <!-- Upload Form (appears when file selected) -->
      <form v-if="modelFile" @submit.prevent="uploadModel" class="mt-6 text-left max-w-lg mx-auto bg-slate-900/50 p-6 rounded-xl border border-white/10">
        <div class="space-y-3 mb-6">
          <input v-model="modelName" :placeholder="$t('dashboard.models.edit.name') + ' *'" required class="w-full px-4 py-3 bg-slate-900/80 border border-white/10 rounded-xl text-white focus:outline-none focus:border-indigo-500 transition-colors" />
          <input v-model="modelDesc" :placeholder="$t('dashboard.models.edit.shortDescription') + ' (' + $t('common.optional') + ')'" class="w-full px-4 py-3 bg-slate-900/80 border border-white/10 rounded-xl text-white focus:outline-none focus:border-indigo-500 transition-colors" />
        </div>
        <div class="flex gap-3 justify-end">
          <button type="button" @click="clearUpload" class="px-4 py-2 text-slate-400 hover:text-white transition-colors">{{ $t('dashboard.models.upload.cancel') }}</button>
          <button type="submit" :disabled="uploading" class="px-6 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition-colors font-medium border border-indigo-500/50 shadow-lg shadow-indigo-500/20 disabled:opacity-70 disabled:cursor-not-allowed">
            {{ uploading ? '⏳ ' + $t('dashboard.models.upload.uploading') : '🚀 ' + $t('dashboard.models.upload.submit') }}
          </button>
        </div>
      </form>
    </div>

    <!-- Collection Filter Bar -->
    <div class="flex flex-wrap justify-between items-center mb-6 gap-3" v-if="collections.length > 0 || models.length > 0">
      <div class="flex flex-wrap gap-2 items-center">
        <button 
          class="px-3 py-1.5 rounded-full border text-xs font-medium transition-colors" 
          :class="!selectedCollection ? 'bg-indigo-600 text-white border-indigo-600' : 'bg-transparent text-slate-400 border-white/10 hover:border-white/20'"
          @click="selectedCollection = null"
        >
          {{ $t('common.all') }} ({{ models.length }})
        </button>
        
        <div 
          v-for="col in collections" 
          :key="col.id"
          class="group relative flex items-center"
        >
          <button 
            class="px-3 py-1.5 rounded-full border text-xs font-medium transition-colors"
            :class="selectedCollection === col.id ? 'bg-indigo-600 text-white border-indigo-600' : 'bg-transparent text-slate-400 border-white/10 hover:border-white/20'"
            :style="selectedCollection === col.id ? {} : { borderColor: col.color + '40', color: col.color }"
            @click="selectedCollection = col.id"
          >
            {{ col.name }} ({{ col.models_count || 0 }})
          </button>
          <button 
            class="absolute -top-1 -right-1 w-4 h-4 bg-red-500 text-white rounded-full flex items-center justify-center text-[10px] opacity-0 group-hover:opacity-100 transition-opacity cursor-pointer shadow-md" 
            @click.stop="deleteCollection(col)"
            :title="$t('common.delete')"
          >×</button>
        </div>
        
        <button class="px-3 py-1.5 rounded-full border border-dashed border-white/20 text-xs text-slate-400 hover:text-white hover:border-white/40 transition-colors" @click="showAddCollection = !showAddCollection">
          + {{ $t('dashboard.collections.add') }}
        </button>
      </div>
      
      <!-- Inline Add Collection -->
      <div v-if="showAddCollection" class="flex gap-2">
        <input 
          v-model="newCollectionName" 
          :placeholder="$t('dashboard.collections.newPlaceholder')" 
          @keyup.enter="createCollection"
          class="px-3 py-1.5 bg-slate-900/50 border border-white/10 rounded-lg text-white text-sm focus:outline-none focus:border-indigo-500 w-40"
        />
        <button @click="createCollection" class="px-3 py-1.5 bg-indigo-600 text-white rounded-lg text-xs font-bold hover:bg-indigo-700 transition-colors">{{ $t('dashboard.collections.create') }}</button>
      </div>
    </div>

    <!-- Models Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
      <div 
        v-for="model in filteredModels" 
        :key="model.id" 
        class="group bg-white/5 border border-white/10 rounded-2xl overflow-hidden transition-all hover:-translate-y-1 hover:shadow-xl hover:shadow-black/20 hover:border-white/20"
      >
        <!-- Preview -->
        <div class="h-[220px] bg-[radial-gradient(circle_at_center,rgba(255,255,255,0.1)_0%,rgba(0,0,0,0.2)_100%)] relative">
          <ClientOnly>
            <model-viewer 
              :src="`/storage/${model.file_path}`"
              camera-orbit="45deg 55deg 2.5m"
              disable-zoom
              disable-pan
              disable-tap
              interaction-prompt="none"
              loading="lazy"
              class="w-full h-full"
            ></model-viewer>
          </ClientOnly>
          
          <!-- Status Dots -->
          <div class="absolute top-3 left-3 flex gap-1.5">
            <span class="w-2.5 h-2.5 rounded-full bg-emerald-500 shadow-lg shadow-emerald-500/50" v-if="model.file_path" title="Android (GLB)"></span>
            <span class="w-2.5 h-2.5 rounded-full bg-blue-500 shadow-lg shadow-blue-500/50" v-if="model.usdz_path" title="iOS (USDZ)"></span>
            <span class="w-2.5 h-2.5 rounded-full bg-amber-500 animate-pulse shadow-lg shadow-amber-500/50" v-if="model.conversion_status === 'pending' || model.conversion_status === 'processing'" title="Conversion en cours"></span>
            <span class="w-2.5 h-2.5 rounded-full bg-red-500 shadow-lg shadow-red-500/50" v-if="model.conversion_status === 'failed'" title="Erreur conversion"></span>
          </div>
          
          <!-- Hover Actions -->
          <div class="absolute inset-0 bg-slate-900/80 backdrop-blur-[2px] flex items-center justify-center gap-3 opacity-0 group-hover:opacity-100 transition-opacity duration-200">
            <button @click="$emit('open-qr', model)" class="w-10 h-10 rounded-full bg-white text-slate-900 flex items-center justify-center hover:scale-110 transition-transform shadow-lg" title="QR Code">📱</button>
            <button @click="openEditModal(model)" class="w-10 h-10 rounded-full bg-white text-slate-900 flex items-center justify-center hover:scale-110 transition-transform shadow-lg" title="Modifier">✏️</button>
            <NuxtLink :to="`/viewer?modelId=${model.id}`" class="w-10 h-10 rounded-full bg-white text-slate-900 flex items-center justify-center hover:scale-110 transition-transform shadow-lg no-underline" title="Voir en AR">👁️</NuxtLink>
            <button @click="deleteModel(model)" class="w-10 h-10 rounded-full bg-red-500 text-white flex items-center justify-center hover:scale-110 transition-transform shadow-lg" title="Supprimer">🗑️</button>
          </div>
        </div>
        
        <!-- Info -->
        <div class="p-4">
          <div class="flex justify-between items-start mb-2">
            <h4 class="m-0 text-base font-semibold text-white whitespace-nowrap overflow-hidden text-ellipsis max-w-[140px]">{{ model.name }}</h4>
            <select 
              :value="model.visibility || 'private'" 
              @change="updateVisibility(model, ($event.target as HTMLSelectElement).value)"
              class="bg-transparent border-none text-sm cursor-pointer outline-none text-white p-0 hover:bg-white/10 rounded"
            >
              <option value="private">🔒</option>
              <option value="public">🌐</option>
              <option value="featured">⭐</option>
            </select>
          </div>
          <p class="text-xs text-slate-400 mb-3 whitespace-nowrap overflow-hidden text-ellipsis" v-if="model.description">{{ model.description }}</p>
          
          <div class="flex justify-between items-center text-xs">
            <span v-if="model.price" class="font-bold text-indigo-400">{{ formatPrice(model.price, model.currency || 'EUR') }}</span>
            <span v-if="model.category" class="bg-white/10 px-2 py-0.5 rounded text-slate-300">{{ model.category }}</span>
            
            <!-- Convert Button (subtle) -->
            <button 
              v-if="(model.file_path && !model.usdz_path && model.conversion_status !== 'pending' && model.conversion_status !== 'processing') ||
                    (model.usdz_path && !model.file_path && model.conversion_status !== 'pending' && model.conversion_status !== 'processing')"
              @click="convertModel(model)"
              class="px-2 py-1 bg-transparent border border-white/20 rounded text-[10px] text-slate-400 hover:text-indigo-400 hover:border-indigo-400 transition-colors ml-auto"
            >
              🔄 {{ model.file_path ? 'iOS' : 'Android' }}
            </button>
          </div>
        </div>
      </div>
      
      <div v-if="filteredModels.length === 0" class="col-span-full py-16 text-center text-slate-400">
        <span class="text-5xl block mb-4 opacity-50">📦</span>
        <h3 class="text-xl font-medium mb-1">{{ $t('dashboard.models.empty.title') }}</h3>
        <p v-if="selectedCollection">{{ $t('dashboard.models.empty.collection') }}</p>
        <p v-else>{{ $t('dashboard.models.empty.subtitle') }}</p>
      </div>
    </div>

    <!-- Edit Modal Component -->
    <DashboardModelEditModal 
      :show="showEditModal"
      :model="editingModel"
      :collections="collections"
      @close="closeEditModal"
      @save="saveModel"
    />
  </div>
</template>

<script setup lang="ts">
import { ref, computed } from 'vue'
import DashboardModelEditModal from './ModelEditModal.vue'
import { useToast } from '~/composables/useToast'
import { useApi } from '~/composables/useApi'
import { useI18n } from 'vue-i18n'

const props = defineProps<{
  models: any[]
  collections: any[]
}>()

const emit = defineEmits(['refresh', 'open-qr'])

const { t } = useI18n()
const toast = useToast()

// State
const isDragging = ref(false)
const modelFile = ref<File | null>(null)
const modelName = ref('')
const modelDesc = ref('')
const uploading = ref(false)

const selectedCollection = ref<number | null>(null)
const showAddCollection = ref(false)
const newCollectionName = ref('')

// Edit Modal State
const showEditModal = ref(false)
const editingModel = ref<any>(null)

// Computed
const filteredModels = computed(() => {
  if (!selectedCollection.value) return props.models
  return props.models.filter(m => m.collection_id === selectedCollection.value)
})

const formatPrice = (price: number, currency: string) => {
  return new Intl.NumberFormat('fr-FR', { style: 'currency', currency }).format(price)
}

// Upload Handlers
const handleDrop = (e: DragEvent) => {
  isDragging.value = false
  const files = e.dataTransfer?.files
  if (files && files[0]) {
    modelFile.value = files[0]
    modelName.value = files[0].name.replace(/\.[^/.]+$/, '') 
  }
}

const handleFileChange = (e: Event) => {
  const files = (e.target as HTMLInputElement).files
  if (files && files[0]) {
    modelFile.value = files[0]
    modelName.value = files[0].name.replace(/\.[^/.]+$/, '') 
  }
}

const clearUpload = () => {
  modelFile.value = null
  modelName.value = ''
  modelDesc.value = ''
}

const uploadModel = async () => {
  if (!modelFile.value || !modelName.value) return
  uploading.value = true
  
  const formData = new FormData()
  formData.append('model_file', modelFile.value)
  formData.append('name', modelName.value)
  if (modelDesc.value) formData.append('description', modelDesc.value)

  try {
    await useApi('/api/models', {
      method: 'POST',
      body: formData
    })
    toast.success(t('dashboard.models.upload.success'))
    clearUpload()
    emit('refresh')
  } catch (e) {
    toast.error(t('dashboard.models.upload.error'))
  } finally {
    uploading.value = false
  }
}

// Collection Handlers
const createCollection = async () => {
  if (!newCollectionName.value.trim()) return
  try {
    await useApi('/api/collections', {
      method: 'POST',
      body: { name: newCollectionName.value }
    })
    newCollectionName.value = ''
    showAddCollection.value = false
    emit('refresh')
  } catch (e) {
    toast.error(t('dashboard.collections.createError'))
  }
}

const deleteCollection = async (collection: any) => {
  if (!confirm(t('dashboard.collections.deleteConfirm', { name: collection.name }))) return
  try {
    await useApi(`/api/collections/${collection.id}`, {
      method: 'DELETE'
    })
    if (selectedCollection.value === collection.id) {
      selectedCollection.value = null
    }
    emit('refresh')
  } catch (e) {
    toast.error(t('dashboard.collections.deleteError'))
  }
}

// Model Actions
const updateVisibility = async (model: any, visibility: string) => {
  try {
    await useApi(`/api/models/${model.id}/visibility`, {
      method: 'PATCH',
      body: { visibility }
    })
    emit('refresh')
  } catch (e) {
    toast.error(t('dashboard.models.visibilityError'))
  }
}

const deleteModel = async (model: any) => {
  if (!confirm(t('dashboard.models.confirmDelete', { name: model.name }))) return
  try {
    await useApi(`/api/models/${model.id}`, {
      method: 'DELETE'
    })
    emit('refresh')
  } catch (e) {
    toast.error(t('dashboard.models.deleteError'))
  }
}

const convertModel = async (model: any) => {
  const targetFormat = model.file_path ? 'usdz' : 'glb'
  try {
    await useApi(`/api/models/${model.id}/convert`, {
      method: 'POST',
      body: { target_format: targetFormat }
    })
    toast.success(t('dashboard.models.conversion.start', { format: targetFormat.toUpperCase() }))
    emit('refresh')
  } catch (e: any) {
    toast.error(e.data?.error || 'Erreur conversion')
  }
}

// Edit Modal Handlers
const openEditModal = (model: any) => {
  editingModel.value = model
  showEditModal.value = true
}

const closeEditModal = () => {
  showEditModal.value = false
  editingModel.value = null
}

const saveModel = async (payload: any) => {
  if (!editingModel.value) return
  
  try {
    await useApi(`/api/models/${editingModel.value.id}`, {
      method: 'PUT',
      body: payload
    })
    toast.success(t('dashboard.models.saveSuccess'))
    closeEditModal()
    emit('refresh')
  } catch (e) {
    toast.error(t('dashboard.models.saveError'))
  }
}
</script>
