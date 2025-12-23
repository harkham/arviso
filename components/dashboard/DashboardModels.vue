<template>
  <div class="dashboard-card">
    <div class="card-header-flex">
      <h2>{{ $t('dashboard.models.title') }}</h2>
    </div>
    
    <!-- Upload Zone -->
    <div 
      class="upload-zone" 
      :class="{ 'drag-over': isDragging }"
      @dragover.prevent="isDragging = true"
      @dragleave.prevent="isDragging = false"
      @drop.prevent="handleDrop"
    >
      <div class="upload-zone-content">
        <div class="upload-icon">
          <span v-if="!modelFile">📦</span>
          <span v-else>✅</span>
        </div>
        <div class="upload-text" v-if="!modelFile">
          <h3>{{ $t('dashboard.models.upload.title') }}</h3>
          <p>{{ $t('dashboard.models.upload.subtitle') }}</p>
        </div>
        <div class="upload-text" v-else>
          <h3>{{ modelFile.name }}</h3>
          <p>{{ (modelFile.size / 1024 / 1024).toFixed(2) }} MB</p>
        </div>
        <input 
          type="file" 
          @change="handleFileChange" 
          accept=".glb,.gltf,.zip" 
          class="upload-input-hidden"
          id="model-file-input"
        />
        <label for="model-file-input" class="btn-browse" v-if="!modelFile">
          {{ $t('common.browse') }}
        </label>
      </div>
      
      <!-- Upload Form (appears when file selected) -->
      <form v-if="modelFile" @submit.prevent="uploadModel" class="upload-details">
        <div class="upload-fields">
          <input v-model="modelName" :placeholder="$t('dashboard.models.edit.name') + ' *'" required class="input-modern" />
          <input v-model="modelDesc" :placeholder="$t('dashboard.models.edit.shortDescription') + ' (' + $t('common.optional') + ')'" class="input-modern" />
        </div>
        <div class="upload-actions">
          <button type="button" @click="clearUpload" class="btn-cancel">{{ $t('dashboard.models.upload.cancel') }}</button>
          <button type="submit" :disabled="uploading" class="btn-upload-primary">
            {{ uploading ? '⏳ ' + $t('dashboard.models.upload.uploading') : '🚀 ' + $t('dashboard.models.upload.submit') }}
          </button>
        </div>
      </form>
    </div>

    <!-- Collection Filter Bar -->
    <div class="filter-bar" v-if="collections.length > 0 || models.length > 0">
      <div class="filter-chips">
        <button 
          class="filter-chip" 
          :class="{ active: !selectedCollection }"
          @click="selectedCollection = null"
        >
          {{ $t('common.all') }} ({{ models.length }})
        </button>
        <div 
          v-for="col in collections" 
          :key="col.id"
          class="filter-chip-wrapper"
        >
          <button 
            class="filter-chip"
            :class="{ active: selectedCollection === col.id }"
            :style="{ '--chip-color': col.color }"
            @click="selectedCollection = col.id"
          >
            {{ col.name }} ({{ col.models_count || 0 }})
          </button>
          <button 
            class="chip-delete" 
            @click.stop="deleteCollection(col)"
            :title="$t('common.delete')"
          >×</button>
        </div>
        <button class="filter-chip add-collection" @click="showAddCollection = !showAddCollection">
          + {{ $t('dashboard.collections.add') }}
        </button>
      </div>
      <!-- Inline Add Collection -->
      <div v-if="showAddCollection" class="add-collection-inline">
        <input 
          v-model="newCollectionName" 
          :placeholder="$t('dashboard.collections.newPlaceholder')" 
          @keyup.enter="createCollection"
          class="input-modern small"
        />
        <button @click="createCollection" class="btn-create-collection">{{ $t('dashboard.collections.create') }}</button>
      </div>
    </div>

    <!-- Models Grid -->
    <div class="models-grid-new">
      <div 
        v-for="model in filteredModels" 
        :key="model.id" 
        class="model-card-new"
      >
        <!-- Preview -->
        <div class="card-preview">
          <ClientOnly>
            <model-viewer 
              :src="`/storage/${model.file_path}`"
              camera-orbit="45deg 55deg 2.5m"
              disable-zoom
              disable-pan
              disable-tap
              interaction-prompt="none"
              loading="lazy"
            ></model-viewer>
          </ClientOnly>
          
          <!-- Status Dots -->
          <div class="status-dots">
            <span class="dot green" v-if="model.file_path" title="Android (GLB)"></span>
            <span class="dot blue" v-if="model.usdz_path" title="iOS (USDZ)"></span>
            <span class="dot orange pulse" v-if="model.conversion_status === 'pending' || model.conversion_status === 'processing'" title="Conversion en cours"></span>
            <span class="dot red" v-if="model.conversion_status === 'failed'" title="Erreur conversion"></span>
          </div>
          
          <!-- Hover Actions -->
          <div class="card-hover-actions">
            <button @click="$emit('open-qr', model)" title="QR Code">📱</button>
            <button @click="openEditModal(model)" title="Modifier">✏️</button>
            <NuxtLink :to="`/viewer?modelId=${model.id}`" title="Voir en AR">👁️</NuxtLink>
            <button @click="deleteModel(model)" title="Supprimer" class="delete">🗑️</button>
          </div>
        </div>
        
        <!-- Info -->
        <div class="card-info">
          <div class="card-header">
            <h4>{{ model.name }}</h4>
            <select 
              :value="model.visibility || 'private'" 
              @change="updateVisibility(model, ($event.target as HTMLSelectElement).value)"
              class="visibility-mini"
            >
              <option value="private">🔒</option>
              <option value="public">🌐</option>
              <option value="featured">⭐</option>
            </select>
          </div>
          <p class="card-desc" v-if="model.description">{{ model.description }}</p>
          
          <div class="card-footer">
            <span v-if="model.price" class="price-mini">{{ formatPrice(model.price, model.currency || 'EUR') }}</span>
            <span v-if="model.category" class="category-mini">{{ model.category }}</span>
            
            <!-- Convert Button (subtle) -->
            <button 
              v-if="(model.file_path && !model.usdz_path && model.conversion_status !== 'pending' && model.conversion_status !== 'processing') ||
                    (model.usdz_path && !model.file_path && model.conversion_status !== 'pending' && model.conversion_status !== 'processing')"
              @click="convertModel(model)"
              class="btn-convert-mini"
            >
              🔄 {{ model.file_path ? 'iOS' : 'Android' }}
            </button>
          </div>
        </div>
      </div>
      
      <div v-if="filteredModels.length === 0" class="empty-state-new">
        <span class="empty-icon">📦</span>
        <h3>{{ $t('dashboard.models.empty.title') }}</h3>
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

<style scoped>
/* Copied and adapted styles from index.vue */
.dashboard-card {
  background: var(--glass-bg);
  backdrop-filter: blur(20px);
  border: 1px solid var(--glass-border);
  border-radius: 24px;
  padding: 30px;
}

.card-header-flex {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 20px;
  border-bottom: 1px solid var(--glass-border);
  padding-bottom: 15px;
}

.card-header-flex h2 {
  font-size: 20px;
  margin: 0;
}

/* Upload Zone */
.upload-zone {
  border: 2px dashed var(--glass-border);
  border-radius: 16px;
  padding: 40px;
  text-align: center;
  margin-bottom: 30px;
  transition: all 0.3s;
  background: rgba(255, 255, 255, 0.02);
}

.upload-zone.drag-over {
  border-color: var(--primary);
  background: rgba(99, 102, 241, 0.1);
}

.upload-icon span {
  font-size: 48px;
  display: block;
  margin-bottom: 16px;
}

.upload-text h3 {
  font-size: 18px;
  margin-bottom: 8px;
}

.upload-text p {
  color: var(--text-muted);
}

.upload-input-hidden {
  display: none;
}

.btn-browse {
  display: inline-block;
  margin-top: 16px;
  padding: 10px 20px;
  background: var(--glass-border);
  border-radius: 8px;
  cursor: pointer;
  transition: all 0.2s;
}

.btn-browse:hover {
  background: rgba(255, 255, 255, 0.1);
}

.upload-details {
  margin-top: 20px;
  text-align: left;
}

.upload-fields {
  display: grid;
  gap: 12px;
  margin-bottom: 16px;
}

.input-modern {
  width: 100%;
  padding: 12px;
  background: rgba(0, 0, 0, 0.3);
  border: 1px solid var(--glass-border);
  border-radius: 8px;
  color: white;
}

.upload-actions {
  display: flex;
  gap: 10px;
  justify-content: flex-end;
}

.btn-cancel {
  padding: 8px 16px;
  background: transparent;
  color: var(--text-muted);
  border: none;
  cursor: pointer;
}

.btn-upload-primary {
  padding: 8px 20px;
  background: var(--primary);
  color: white;
  border: none;
  border-radius: 8px;
  cursor: pointer;
}

/* Filter Bar */
.filter-bar {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 20px;
  flex-wrap: wrap;
  gap: 10px;
}

.filter-chips {
  display: flex;
  gap: 8px;
  flex-wrap: wrap;
  align-items: center;
}

.filter-chip-wrapper {
  display: flex;
  align-items: center;
  position: relative;
}

.filter-chip-wrapper:hover .chip-delete {
  opacity: 1;
}

.chip-delete {
  width: 18px;
  height: 18px;
  border-radius: 50%;
  border: none;
  background: rgba(239, 68, 68, 0.8);
  color: white;
  font-size: 12px;
  line-height: 1;
  cursor: pointer;
  margin-left: -8px;
  opacity: 0;
  transition: opacity 0.2s, background 0.2s;
  display: flex;
  align-items: center;
  justify-content: center;
}

.chip-delete:hover {
  background: #ef4444;
}

.filter-chip {
  padding: 6px 12px;
  border-radius: 20px;
  border: 1px solid var(--glass-border);
  background: transparent;
  color: var(--text-muted);
  cursor: pointer;
  font-size: 12px;
  transition: all 0.2s;
}

.filter-chip.active {
  background: var(--primary);
  color: white;
  border-color: var(--primary);
}

.add-collection-inline {
  display: flex;
  gap: 8px;
}

.btn-create-collection {
  padding: 6px 12px;
  background: var(--primary);
  color: white;
  border: none;
  border-radius: 8px;
  cursor: pointer;
  font-size: 12px;
}

/* Models Grid */
.models-grid-new {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
  gap: 20px;
}

.model-card-new {
  background: rgba(255, 255, 255, 0.03);
  border: 1px solid var(--glass-border);
  border-radius: 16px;
  overflow: hidden;
  transition: transform 0.2s, box-shadow 0.2s;
}

.model-card-new:hover {
  transform: translateY(-5px);
  box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
  border-color: rgba(255, 255, 255, 0.1);
}

.card-preview {
  height: 200px;
  background: radial-gradient(circle at center, rgba(255, 255, 255, 0.1) 0%, rgba(0, 0, 0, 0.2) 100%);
  position: relative;
}

model-viewer {
  width: 100%;
  height: 100%;
}

.status-dots {
  position: absolute;
  top: 10px;
  left: 10px;
  display: flex;
  gap: 4px;
}

.dot {
  width: 8px;
  height: 8px;
  border-radius: 50%;
}

.dot.green { background: #10b981; }
.dot.blue { background: #3b82f6; }
.dot.orange { background: #f59e0b; }
.dot.red { background: #ef4444; }

.card-hover-actions {
  position: absolute;
  inset: 0;
  background: rgba(0, 0, 0, 0.6);
  backdrop-filter: blur(2px);
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 12px;
  opacity: 0;
  transition: opacity 0.2s;
}

.model-card-new:hover .card-hover-actions {
  opacity: 1;
}

.card-hover-actions button, .card-hover-actions a {
  width: 40px;
  height: 40px;
  border-radius: 50%;
  border: none;
  background: white;
  color: black;
  display: flex;
  align-items: center;
  justify-content: center;
  cursor: pointer;
  transition: transform 0.2s;
  text-decoration: none;
}

.card-hover-actions button:hover, .card-hover-actions a:hover {
  transform: scale(1.1);
}

.card-hover-actions button.delete {
  background: #ef4444;
  color: white;
}

.card-info {
  padding: 16px;
}

.card-header {
  display: flex;
  justify-content: space-between;
  align-items: flex-start;
  margin-bottom: 8px;
}

.card-header h4 {
  margin: 0;
  font-size: 16px;
  font-weight: 600;
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
  max-width: 160px;
}

.visibility-mini {
  background: transparent;
  border: none;
  font-size: 14px;
  cursor: pointer;
}

.card-desc {
  font-size: 12px;
  color: var(--text-muted);
  margin-bottom: 12px;
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
}

.card-footer {
  display: flex;
  justify-content: space-between;
  align-items: center;
  font-size: 12px;
}

.price-mini {
  font-weight: 700;
  color: var(--primary);
}

.category-mini {
  background: rgba(255, 255, 255, 0.1);
  padding: 2px 8px;
  border-radius: 4px;
}

.btn-convert-mini {
  padding: 4px 8px;
  background: transparent;
  border: 1px solid var(--glass-border);
  border-radius: 4px;
  color: var(--text-muted);
  font-size: 10px;
  cursor: pointer;
}

.btn-convert-mini:hover {
  border-color: var(--primary);
  color: var(--primary);
}

.empty-state-new {
  grid-column: 1 / -1;
  text-align: center;
  padding: 60px;
  color: var(--text-muted);
}

.empty-icon {
  font-size: 48px;
  display: block;
  margin-bottom: 16px;
  opacity: 0.5;
}
</style>
