<template>
  <div v-if="show" class="modal-overlay" @click.self="$emit('close')">
    <div class="edit-modal">
      <div class="modal-header">
        <h2>{{ $t('dashboard.models.edit.title') }}</h2>
        <button @click="$emit('close')" class="btn-close">✕</button>
      </div>
      
      <div class="modal-body">
        <div class="form-group">
          <label>{{ $t('dashboard.models.edit.name') }}</label>
          <input v-model="form.name" :placeholder="$t('dashboard.models.edit.name')" />
        </div>
        
        <div class="form-group">
          <label>{{ $t('dashboard.models.edit.shortDescription') }}</label>
          <input v-model="form.description" :placeholder="$t('dashboard.models.edit.shortDescription') + ' (max 500 car.)'" />
        </div>
        
        <div class="form-group">
          <label>{{ $t('dashboard.models.edit.longDescription') }}</label>
          <textarea v-model="form.long_description" rows="4" :placeholder="$t('dashboard.models.edit.longDescription') + '...'"></textarea>
        </div>
        
        <div class="form-group">
          <label>📁 {{ $t('dashboard.models.edit.collection') }}</label>
          <select v-model="form.collection_id">
            <option :value="null">{{ $t('dashboard.models.edit.noCollection') }}</option>
            <option v-for="col in collections" :key="col.id" :value="col.id">
              {{ col.name }}
            </option>
          </select>
        </div>

        <div class="form-row-2">
          <div class="form-group">
            <label>{{ $t('pricing.price') }} <span class="optional-label">({{ $t('common.optional') || 'optionnel' }})</span></label>
            <div class="price-input-group">
              <input v-model.number="form.price" type="number" step="0.01" min="0" placeholder="0.00" />
              <select v-model="form.currency" class="currency-select">
                <option value="EUR">€</option>
                <option value="USD">$</option>
                <option value="GBP">£</option>
              </select>
            </div>
          </div>
          <div class="form-group">
            <label>{{ $t('dashboard.models.status.label') || 'Statut' }} <span class="optional-label">({{ $t('common.optional') || 'optionnel' }})</span></label>
            <select v-model="form.status">
              <option :value="null">{{ $t('dashboard.models.status.none') || 'Aucun' }}</option>
              <option value="available">✅ {{ $t('dashboard.models.status.available') }}</option>
              <option value="out_of_stock">❌ {{ $t('dashboard.models.status.outOfStock') }}</option>
              <option value="coming_soon">🔜 {{ $t('dashboard.models.status.comingSoon') }}</option>
              <option value="discontinued">⛔ {{ $t('dashboard.models.status.discontinued') }}</option>
            </select>
          </div>
        </div>
        
        <div class="form-group">
          <label>{{ $t('dashboard.models.edit.specs') || 'Caractéristiques' }}</label>
          <div class="specs-list">
            <div v-for="(spec, index) in form.specifications" :key="index" class="spec-row">
              <input v-model="spec.key" :placeholder="$t('dashboard.models.edit.specKey') || 'Nom (ex: Dimensions)'" />
              <input v-model="spec.value" :placeholder="$t('dashboard.models.edit.specValue') || 'Valeur (ex: 120x80x40 cm)'" />
              <button type="button" @click="removeSpec(Number(index))" class="btn-remove-spec">✕</button>
            </div>
            <button type="button" @click="addSpec" class="btn-add-spec">+ {{ $t('dashboard.models.edit.addSpec') || 'Ajouter une caractéristique' }}</button>
          </div>
        </div>

        <!-- 3D Files Section -->
        <div class="form-group files-section">
          <label>📦 {{ $t('dashboard.models.files3d.title') }}</label>

          <div class="files-grid">
            <!-- GLB/GLTF File -->
            <div class="file-card" :class="{ 'has-file': model?.file_path }">
              <div class="file-header">
                <span class="file-format">GLB</span>
                <span class="file-status" :class="model?.file_path ? 'active' : 'missing'">
                  {{ model?.file_path ? '✓' : '✗' }}
                </span>
              </div>
              <div class="file-actions">
                <label class="btn-upload-file" :class="{ disabled: uploadingGlb }">
                  <input type="file" accept=".glb,.gltf" @change="handleGlbUpload" :disabled="uploadingGlb" hidden />
                  <span v-if="uploadingGlb">⏳</span>
                  <span v-else>{{ model?.file_path ? $t('dashboard.models.files3d.replace') : $t('dashboard.models.files3d.add') }}</span>
                </label>
                <button v-if="model?.file_path" type="button" @click="deleteGlbFile" class="btn-delete-file" :title="$t('common.delete')">
                  ✕
                </button>
              </div>
            </div>

            <!-- USDZ File -->
            <div class="file-card" :class="{ 'has-file': model?.usdz_path }">
              <div class="file-header">
                <span class="file-format">USDZ</span>
                <span class="file-status" :class="model?.usdz_path ? 'active' : 'missing'">
                  {{ model?.usdz_path ? '✓' : '✗' }}
                </span>
              </div>
              <div class="file-actions">
                <label class="btn-upload-file" :class="{ disabled: uploadingUsdz }">
                  <input type="file" accept=".usdz" @change="handleUsdzUpload" :disabled="uploadingUsdz" hidden />
                  <span v-if="uploadingUsdz">⏳</span>
                  <span v-else>{{ model?.usdz_path ? $t('dashboard.models.files3d.replace') : $t('dashboard.models.files3d.add') }}</span>
                </label>
                <button v-if="model?.usdz_path" type="button" @click="deleteUsdzFile" class="btn-delete-file" :title="$t('common.delete')">
                  ✕
                </button>
              </div>
            </div>
          </div>

          <!-- Conversion Section -->
          <div class="conversion-section" v-if="model">
            <!-- In Progress -->
            <div class="conversion-status-row" v-if="model.conversion_status === 'pending' || model.conversion_status === 'processing'">
              <div class="conversion-status">
                <span class="conversion-indicator processing"></span>
                <div class="conversion-info">
                  <span>{{ $t('dashboard.models.files3d.conversionInProgress') }}</span>
                  <span class="queue-position" v-if="queuePosition">
                    {{ queuePosition.is_processing ? '⚙️ Traitement en cours' : `📋 Position ${queuePosition.position}/${queuePosition.total_pending}` }}
                  </span>
                </div>
              </div>
              <button type="button" @click="cancelConversion" class="btn-cancel-conversion" :disabled="cancellingConversion">
                {{ cancellingConversion ? '⏳' : '✕' }} {{ $t('dashboard.models.files3d.cancel') }}
              </button>
            </div>

            <!-- Failed -->
            <div class="conversion-status-row" v-else-if="model.conversion_status === 'failed'">
              <div class="conversion-status">
                <span class="conversion-indicator failed"></span>
                <span>{{ $t('dashboard.models.files3d.conversionFailed') }}</span>
              </div>
              <button
                type="button"
                @click="retryConversion"
                class="btn-retry-conversion"
                :disabled="convertingFormat !== null"
              >
                🔄 {{ $t('dashboard.models.files3d.retry') }}
              </button>
            </div>

            <!-- Can Convert (no status, cancelled, or completed) -->
            <div class="conversion-actions" v-else>
              <button
                v-if="model.file_path && !model.usdz_path"
                type="button"
                @click="triggerConversion('usdz')"
                class="btn-convert"
                :disabled="convertingFormat !== null"
              >
                {{ convertingFormat === 'usdz' ? '⏳' : '🔄' }} {{ $t('dashboard.models.files3d.convertTo') }} USDZ
              </button>
              <button
                v-if="model.usdz_path && !model.file_path"
                type="button"
                @click="triggerConversion('glb')"
                class="btn-convert"
                :disabled="convertingFormat !== null"
              >
                {{ convertingFormat === 'glb' ? '⏳' : '🔄' }} {{ $t('dashboard.models.files3d.convertTo') }} GLB
              </button>
              <span v-if="model.file_path && model.usdz_path" class="all-formats-available">
                ✓ {{ $t('dashboard.models.files3d.allFormatsAvailable') }}
              </span>
            </div>
          </div>
        </div>

        <!-- Photos Section -->
        <div class="form-group photos-section">
          <label>📷 Photos</label>
          <div class="photos-grid">
            <div v-for="img in currentImages" :key="img.id" class="photo-card" :class="{ thumbnail: img.is_thumbnail }">
              <img :src="`/storage/${img.file_path}`" alt="Model photo" />
              <div class="photo-actions">
                <button type="button" @click="setThumbnail(img.id)" :class="{ active: img.is_thumbnail }" title="Définir comme miniature">
                   {{ img.is_thumbnail ? '★' : '☆' }}
                </button>
                <button type="button" @click="deleteImage(img.id)" class="btn-delete-photo" title="Supprimer">✕</button>
              </div>
            </div>
            
            <label class="add-photo-btn" :class="{ disabled: uploadingImage }">
              <input type="file" accept="image/*" @change="handleImageUpload" :disabled="uploadingImage" hidden />
              <span v-if="uploadingImage">⏳</span>
              <span v-else>+</span>
            </label>
          </div>
        </div>
        
        <!-- AR Options -->
        <div class="form-group ar-options">
          <label>🔒 {{ $t('dashboard.models.edit.arOptions') || 'Options AR' }}</label>
          <label class="checkbox-option">
            <input type="checkbox" v-model="form.ar_scale_locked" />
            <span class="checkbox-label">
              <strong>{{ $t('dashboard.models.edit.lockScale') || 'Verrouiller l\'échelle' }}</strong>
              <small>{{ $t('dashboard.models.edit.lockScaleHelp') || 'Empêche le redimensionnement en réalité augmentée' }}</small>
            </span>
          </label>
        </div>
        
        <!-- Embed Widget Section -->
        <div class="form-group embed-section">
          <label>🌐 {{ $t('dashboard.models.edit.embed') }}</label>
          <label class="checkbox-option">
            <input type="checkbox" v-model="form.embed_enabled" />
            <span class="checkbox-label">
              <strong>{{ $t('dashboard.models.edit.enableEmbed') }}</strong>
              <small>{{ $t('dashboard.models.edit.embedHelp') }}</small>
            </span>
          </label>
          
          <div v-if="form.embed_enabled && model" class="embed-code-section">
            <label>{{ $t('dashboard.models.edit.copyCodeLabel') || 'Code à copier :' }}</label>
            <div class="embed-code-box">
              <code>{{ getEmbedCode(model.id) }}</code>
              <button type="button" @click="copyEmbedCode(model.id)" class="btn-copy-embed">
                📋 {{ $t('dashboard.showroom.copy') }}
              </button>
            </div>
            <p class="embed-hint">
              {{ $t('dashboard.models.edit.codeHint') || 'Collez ce code sur votre site pour afficher un bouton "Voir en AR"' }}
            </p>
          </div>
        </div>
      </div>
      
      <div class="modal-footer">
        <button @click="$emit('close')" class="btn btn-secondary">{{ $t('dashboard.models.edit.cancel') }}</button>
        <button @click="save" class="btn btn-primary">{{ $t('dashboard.models.edit.save') }}</button>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, watch, onUnmounted } from 'vue'
import { useToast } from '~/composables/useToast'
import { useApi } from '~/composables/useApi'

const props = defineProps<{
  show: boolean
  model: any
  collections: any[]
}>()

const emit = defineEmits(['close', 'save', 'update-model'])
const toast = useToast()

const form = ref<any>({
  name: '',
  description: '',
  long_description: '',
  price: null,
  currency: 'EUR',
  collection_id: null,
  status: null,
  ar_scale_locked: false,
  embed_enabled: false,
  specifications: []
})

// Initialize form when model changes
watch(() => props.model, (newModel) => {
  if (newModel) {
    form.value = {
      name: newModel.name || '',
      description: newModel.description || '',
      long_description: newModel.long_description || '',
      price: newModel.price || null,
      currency: newModel.currency || 'EUR',
      collection_id: newModel.collection_id || null,
      status: newModel.status || null,
      ar_scale_locked: Boolean(newModel.ar_scale_locked),
      embed_enabled: Boolean(newModel.embed_enabled),
      // Parse JSON if needed or use existing array
      specifications: Array.isArray(newModel.specifications)
        ? [...newModel.specifications]
        : (newModel.specifications ? Object.entries(newModel.specifications).map(([key, value]) => ({ key, value })) : [])
    }
  }
}, { immediate: true })

const addSpec = () => {
  form.value.specifications.push({ key: '', value: '' })
}

const removeSpec = (index: number) => {
  form.value.specifications.splice(index, 1)
}

const currentImages = ref<any[]>([])
const uploadingImage = ref(false)

watch(() => props.model, (newModel) => {
  if (newModel && newModel.images) {
    currentImages.value = [...newModel.images]
  } else {
    currentImages.value = []
  }
}, { immediate: true, deep: true })

// 3D Files State
const uploadingGlb = ref(false)
const uploadingUsdz = ref(false)
const convertingFormat = ref<string | null>(null)
const cancellingConversion = ref(false)
const queuePosition = ref<{ position: number; total_pending: number; is_processing: boolean } | null>(null)

// GLB File Handlers
const handleGlbUpload = async (event: Event) => {
  const input = event.target as HTMLInputElement
  const file = input.files?.[0]
  if (!file || !props.model) return

  const formData = new FormData()
  formData.append('file', file)

  uploadingGlb.value = true
  try {
    const res = await useApi<any>(`/api/models/${props.model.id}/file`, {
      method: 'POST',
      body: formData
    })
    toast.success('Fichier GLB mis à jour')
    emit('update-model', res)
  } catch (e: any) {
    console.error(e)
    toast.error(e.data?.message || 'Erreur lors de l\'upload du fichier GLB')
  } finally {
    uploadingGlb.value = false
    input.value = ''
  }
}

const deleteGlbFile = async () => {
  if (!props.model || !confirm('Êtes-vous sûr de vouloir supprimer le fichier GLB ?')) return

  try {
    const res = await useApi<any>(`/api/models/${props.model.id}/file/glb`, {
      method: 'DELETE'
    })
    toast.success('Fichier GLB supprimé')
    emit('update-model', res)
  } catch (e) {
    toast.error('Erreur lors de la suppression')
  }
}

// USDZ File Handlers
const handleUsdzUpload = async (event: Event) => {
  const input = event.target as HTMLInputElement
  const file = input.files?.[0]
  if (!file || !props.model) return

  const formData = new FormData()
  formData.append('file_usdz', file)

  uploadingUsdz.value = true
  try {
    const res = await useApi<any>(`/api/models/${props.model.id}/file`, {
      method: 'POST',
      body: formData
    })
    toast.success('Fichier USDZ mis à jour')
    emit('update-model', res)
  } catch (e: any) {
    console.error(e)
    toast.error(e.data?.message || 'Erreur lors de l\'upload du fichier USDZ')
  } finally {
    uploadingUsdz.value = false
    input.value = ''
  }
}

const deleteUsdzFile = async () => {
  if (!props.model || !confirm('Êtes-vous sûr de vouloir supprimer le fichier USDZ ?')) return

  try {
    const res = await useApi<any>(`/api/models/${props.model.id}/file/usdz`, {
      method: 'DELETE'
    })
    toast.success('Fichier USDZ supprimé')
    emit('update-model', res)
  } catch (e) {
    toast.error('Erreur lors de la suppression')
  }
}

// Conversion Handler
const triggerConversion = async (targetFormat: string) => {
  if (!props.model) return

  convertingFormat.value = targetFormat
  try {
    const res = await useApi<any>(`/api/models/${props.model.id}/convert`, {
      method: 'POST',
      body: { target_format: targetFormat }
    })
    toast.success(`Conversion vers ${targetFormat.toUpperCase()} lancée`)
    emit('update-model', res.model)
    startPolling() // Start polling to check conversion status
  } catch (e: any) {
    toast.error(e.data?.error || 'Erreur lors du lancement de la conversion')
  } finally {
    convertingFormat.value = null
  }
}

// Cancel Conversion
const cancelConversion = async () => {
  if (!props.model) return

  cancellingConversion.value = true
  try {
    const res = await useApi<any>(`/api/models/${props.model.id}/conversion/cancel`, {
      method: 'POST'
    })
    toast.success('Conversion annulée')
    emit('update-model', res)
    stopPolling()
  } catch (e: any) {
    toast.error(e.data?.error || 'Erreur lors de l\'annulation')
  } finally {
    cancellingConversion.value = false
  }
}

// Retry Conversion
const retryConversion = async () => {
  if (!props.model) return

  // Determine which format to convert to
  const targetFormat = props.model.file_path && !props.model.usdz_path ? 'usdz' : 'glb'
  await triggerConversion(targetFormat)
}

// Polling for conversion status
let pollingInterval: ReturnType<typeof setInterval> | null = null

const startPolling = () => {
  if (pollingInterval) return

  pollingInterval = setInterval(async () => {
    if (!props.model || !props.show) {
      stopPolling()
      return
    }

    try {
      const [res, posRes] = await Promise.all([
        useApi<any>(`/api/models/${props.model.id}`),
        useApi<any>(`/api/models/${props.model.id}/queue-position`)
      ])
      
      if (res) {
        emit('update-model', res)

        // Stop polling if conversion is complete or failed
        if (res.conversion_status !== 'pending' && res.conversion_status !== 'processing') {
          stopPolling()
          queuePosition.value = null
          if (res.conversion_status === 'completed') {
            toast.success('Conversion terminée !')
          } else if (res.conversion_status === 'failed') {
            toast.error('La conversion a échoué')
          }
        }
      }
      
      if (posRes?.in_queue) {
        queuePosition.value = posRes
      }
    } catch (e) {
      console.error('Polling error:', e)
    }
  }, 3000) // Poll every 3 seconds
}

const stopPolling = () => {
  if (pollingInterval) {
    clearInterval(pollingInterval)
    pollingInterval = null
  }
}

// Watch for modal opening with conversion in progress
watch(() => [props.show, props.model?.conversion_status], ([show, status]) => {
  if (show && (status === 'pending' || status === 'processing')) {
    startPolling()
  } else if (!show) {
    stopPolling()
  }
}, { immediate: true })

onUnmounted(() => {
  stopPolling()
})

const handleImageUpload = async (event: Event) => {
  const input = event.target as HTMLInputElement
  const file = input.files?.[0]
  if (!file) return

  const formData = new FormData()
  formData.append('file', file)
  
  uploadingImage.value = true
  try {
    const res = await useApi<any>(`/api/models/${props.model.id}/images`, {
      method: 'POST',
      body: formData
    })
    currentImages.value.push(res)
    toast.success('Photo ajoutée')
  } catch (e) {
    console.error(e)
    toast.error('Erreur lors de l\'upload de l\'image')
  } finally {
    uploadingImage.value = false
    input.value = ''
  }
}

const deleteImage = async (id: number) => {
  if (!confirm('Êtes-vous sûr de vouloir supprimer cette photo ?')) return
  try {
    await useApi(`/api/models/images/${id}`, { method: 'DELETE' })
    currentImages.value = currentImages.value.filter(img => img.id !== id)
    toast.success('Photo supprimée')
  } catch (e) {
    toast.error('Erreur lors de la suppression')
  }
}

const setThumbnail = async (id: number) => {
  try {
    await useApi<any>(`/api/models/images/${id}/thumbnail`, { method: 'POST' })
    currentImages.value = currentImages.value.map(img => ({
      ...img,
      is_thumbnail: img.id === id
    }))
    toast.success('Miniature mise à jour')
  } catch (e) {
    toast.error('Erreur')
  }
}

const getEmbedCode = (id: number) => {
  // Use window.location.origin if available, otherwise relative? 
  // Embed code should ideally be absolute.
  const origin = typeof window !== 'undefined' ? window.location.origin : ''
  return `<script src="${origin}/widget/arviso-widget.js" data-model-id="${id}" defer><\/script>`
}

const copyEmbedCode = (id: number) => {
  const code = getEmbedCode(id)
  navigator.clipboard.writeText(code)
  toast.success('Code copié !')
}

const save = () => {
  const specsObject: Record<string, string> = {}
  form.value.specifications.forEach((s: any) => {
    if (s.key && s.value) specsObject[s.key] = s.value
  })

  // Build payload
  const payload: Record<string, any> = {
    name: form.value.name,
    description: form.value.description || '',
    long_description: form.value.long_description || '',
    currency: form.value.currency || 'EUR',
    collection_id: form.value.collection_id,
    ar_scale_locked: form.value.ar_scale_locked,
    embed_enabled: form.value.embed_enabled,
    specifications: Object.keys(specsObject).length > 0 ? specsObject : null,
    // Send price and status to allow clearing them
    price: (form.value.price !== '' && form.value.price !== null && form.value.price !== undefined)
      ? Number(form.value.price)
      : null,
    status: form.value.status,
  }

  emit('save', payload)
}
</script>

<style scoped>
/* Modal Styles from dashboard/index.vue */
.modal-overlay {
  position: fixed;
  inset: 0;
  background: rgba(0, 0, 0, 0.7);
  backdrop-filter: blur(10px);
  display: flex;
  align-items: center;
  justify-content: center;
  z-index: 1000;
}

.edit-modal {
  background: #1a1a2e; /* Hardcoded dark theme bg or use var */
  border: 1px solid var(--glass-border);
  border-radius: 24px;
  width: 90%;
  max-width: 600px;
  max-height: 90vh;
  overflow-y: auto;
  display: flex;
  flex-direction: column;
}

.modal-header {
  padding: 20px 30px;
  border-bottom: 1px solid var(--glass-border);
  display: flex;
  justify-content: space-between;
  align-items: center;
  position: sticky;
  top: 0;
  background: #1a1a2e;
  z-index: 10;
}

.modal-header h2 {
  margin: 0;
  font-size: 20px;
}

.btn-close {
  background: transparent;
  border: none;
  color: var(--text-muted);
  font-size: 24px;
  cursor: pointer;
}

.modal-body {
  padding: 30px;
}

.modal-footer {
  padding: 20px 30px;
  border-top: 1px solid var(--glass-border);
  display: flex;
  justify-content: flex-end;
  gap: 12px;
  position: sticky;
  bottom: 0;
  background: #1a1a2e;
  z-index: 10;
}

.form-group {
  margin-bottom: 20px;
}

.form-group label {
  display: block;
  margin-bottom: 8px;
  font-size: 14px;
  color: var(--text-muted);
}

.form-group input, 
.form-group textarea,
.form-group select {
  width: 100%; /* Ensure full width */
  box-sizing: border-box; /* Include padding in width */
  padding: 12px;
  background: rgba(255, 255, 255, 0.05);
  border: 1px solid var(--glass-border);
  border-radius: 12px;
  color: white;
  font-family: inherit;
  font-size: 14px;
}

.form-group input:focus,
.form-group textarea:focus,
.form-group select:focus {
  outline: none;
  border-color: var(--primary);
  background: rgba(255, 255, 255, 0.1);
}

.form-row-2 {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 20px;
}

.optional-label {
  font-weight: normal;
  opacity: 0.5;
  font-size: 12px;
}

.price-input-group {
  display: flex;
  gap: 8px;
}

.price-input-group input {
  flex: 1;
}

.price-input-group .currency-select {
  width: 60px;
  flex-shrink: 0;
  text-align: center;
}

.specs-list {
  display: flex;
  flex-direction: column;
  gap: 10px;
}

.spec-row {
  display: flex;
  gap: 10px;
}

.btn-remove-spec {
  background: rgba(239, 68, 68, 0.1);
  color: #ef4444;
  border: 1px solid rgba(239, 68, 68, 0.3);
  border-radius: 8px;
  cursor: pointer;
  padding: 0 12px;
}

.btn-add-spec {
  background: transparent;
  border: 1px dashed var(--glass-border);
  color: var(--text-muted);
  padding: 10px;
  border-radius: 8px;
  cursor: pointer;
  margin-top: 10px;
  width: 100%;
}

.btn-add-spec:hover {
  border-color: var(--primary);
  color: var(--primary);
}

.ar-options, .embed-section {
  background: rgba(255, 255, 255, 0.03);
  padding: 16px;
  border-radius: 12px;
  border: 1px solid var(--glass-border);
}

.checkbox-option {
  display: flex;
  gap: 12px;
  cursor: pointer;
  align-items: flex-start;
}

.checkbox-label {
  display: flex;
  flex-direction: column;
}

.checkbox-label strong {
  font-size: 14px;
  color: var(--text-color);
}

.checkbox-label small {
  font-size: 12px;
  color: var(--text-muted);
}

.embed-code-box {
  display: flex;
  gap: 10px;
  align-items: center;
  background: rgba(0, 0, 0, 0.3);
  padding: 10px;
  border-radius: 8px;
  margin-top: 8px;
}

.embed-code-box code {
  font-family: monospace;
  font-size: 12px;
  color: #a5b4fc;
  overflow-x: auto;
  white-space: nowrap;
  flex: 1;
}

.btn-copy-embed {
  background: rgba(255, 255, 255, 0.1);
  border: none;
  color: white;
  padding: 6px 12px;
  border-radius: 6px;
  cursor: pointer;
  font-size: 12px;
}

.embed-hint {
  font-size: 12px;
  color: var(--text-muted);
  margin-top: 8px;
}

.btn {
  padding: 10px 20px;
  border-radius: 10px;
  font-weight: 600;
  cursor: pointer;
  border: none;
}

.btn-primary {
  background: var(--primary);
  color: white;
}

.btn-secondary {
  background: transparent;
  border: 1px solid var(--glass-border);
  color: white;
}

.photos-grid {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(100px, 1fr));
  gap: 10px;
  margin-top: 10px;
}

.photo-card {
  position: relative;
  aspect-ratio: 1;
  border-radius: 8px;
  overflow: hidden;
  border: 1px solid var(--glass-border);
}

.photo-card.thumbnail {
  border: 2px solid var(--primary);
}

.photo-card img {
  width: 100%;
  height: 100%;
  object-fit: cover;
}

.photo-actions {
  position: absolute;
  bottom: 0;
  left: 0;
  right: 0;
  background: rgba(0,0,0,0.6);
  display: flex;
  justify-content: space-between;
  padding: 4px;
}

.photo-actions button {
  background: transparent;
  border: none;
  color: white;
  cursor: pointer;
  padding: 2px 6px;
  border-radius: 4px;
}

.photo-actions button:hover {
  background: rgba(255,255,255,0.2);
}

.photo-actions button.active {
  color: #fbbf24; /* Amber from Tailwind default for stars */
}

.add-photo-btn {
  display: flex;
  align-items: center;
  justify-content: center;
  background: rgba(255, 255, 255, 0.05);
  border: 1px dashed var(--glass-border);
  border-radius: 8px;
  cursor: pointer;
  aspect-ratio: 1;
  font-size: 24px;
  color: var(--text-muted);
}

.add-photo-btn:hover {
  background: rgba(255, 255, 255, 0.1);
  color: white;
}

.add-photo-btn.disabled {
  opacity: 0.5;
  cursor: wait;
}

/* 3D Files Section Styles */
.files-section {
  background: rgba(255, 255, 255, 0.03);
  padding: 16px;
  border-radius: 12px;
  border: 1px solid var(--glass-border);
}

.files-grid {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 12px;
  margin-top: 12px;
}

.file-card {
  background: rgba(0, 0, 0, 0.2);
  border-radius: 10px;
  padding: 14px;
  border: 1px solid var(--glass-border);
  display: flex;
  flex-direction: column;
  gap: 12px;
}

.file-card.has-file {
  border-color: rgba(34, 197, 94, 0.3);
}

.file-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
}

.file-format {
  font-weight: 700;
  font-size: 14px;
  color: white;
}

.file-status {
  font-size: 11px;
  padding: 3px 8px;
  border-radius: 4px;
  font-weight: 600;
}

.file-status.active {
  background: rgba(34, 197, 94, 0.2);
  color: #22c55e;
}

.file-status.missing {
  background: rgba(239, 68, 68, 0.15);
  color: #ef4444;
}

.file-actions {
  display: flex;
  gap: 8px;
  align-items: stretch;
}

.btn-upload-file {
  flex: 1;
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 4px;
  background: rgba(255, 255, 255, 0.08);
  border: 1px solid var(--glass-border);
  color: white;
  padding: 10px 12px;
  border-radius: 8px;
  cursor: pointer;
  font-size: 12px;
  transition: all 0.2s;
}

.btn-upload-file:hover {
  background: rgba(255, 255, 255, 0.12);
  border-color: var(--primary);
}

.btn-upload-file.disabled {
  opacity: 0.5;
  cursor: wait;
}

.btn-delete-file {
  background: rgba(239, 68, 68, 0.1);
  color: #ef4444;
  border: 1px solid rgba(239, 68, 68, 0.3);
  border-radius: 8px;
  cursor: pointer;
  padding: 10px 14px;
  font-size: 14px;
  display: flex;
  align-items: center;
  justify-content: center;
}

.btn-delete-file:hover {
  background: rgba(239, 68, 68, 0.2);
}

/* Conversion Section */
.conversion-section {
  margin-top: 16px;
  padding-top: 16px;
  border-top: 1px solid var(--glass-border);
}

.conversion-status-row {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 12px;
}

.conversion-status {
  display: flex;
  align-items: center;
  gap: 8px;
  font-size: 13px;
  color: var(--text-muted);
}

.conversion-info {
  display: flex;
  flex-direction: column;
  gap: 2px;
}

.queue-position {
  font-size: 11px;
  opacity: 0.7;
}

.btn-cancel-conversion {
  background: rgba(239, 68, 68, 0.1);
  border: 1px solid rgba(239, 68, 68, 0.3);
  color: #ef4444;
  padding: 6px 12px;
  border-radius: 6px;
  cursor: pointer;
  font-size: 12px;
  transition: all 0.2s;
}

.btn-cancel-conversion:hover:not(:disabled) {
  background: rgba(239, 68, 68, 0.2);
}

.btn-cancel-conversion:disabled {
  opacity: 0.5;
  cursor: wait;
}

.btn-retry-conversion {
  background: rgba(99, 102, 241, 0.1);
  border: 1px solid rgba(99, 102, 241, 0.3);
  color: #a5b4fc;
  padding: 6px 12px;
  border-radius: 6px;
  cursor: pointer;
  font-size: 12px;
  transition: all 0.2s;
}

.btn-retry-conversion:hover:not(:disabled) {
  background: rgba(99, 102, 241, 0.2);
}

.btn-retry-conversion:disabled {
  opacity: 0.5;
  cursor: wait;
}

.conversion-indicator {
  width: 10px;
  height: 10px;
  border-radius: 50%;
}

.conversion-indicator.processing {
  background: #f59e0b;
  animation: pulse 1.5s ease-in-out infinite;
}

.conversion-indicator.failed {
  background: #ef4444;
}

@keyframes pulse {
  0%, 100% { opacity: 1; }
  50% { opacity: 0.5; }
}

.conversion-actions {
  display: flex;
  gap: 10px;
  flex-wrap: wrap;
}

.btn-convert {
  display: flex;
  align-items: center;
  gap: 6px;
  background: rgba(99, 102, 241, 0.1);
  border: 1px solid rgba(99, 102, 241, 0.3);
  color: #a5b4fc;
  padding: 8px 14px;
  border-radius: 8px;
  cursor: pointer;
  font-size: 12px;
  transition: all 0.2s;
}

.btn-convert:hover:not(:disabled) {
  background: rgba(99, 102, 241, 0.2);
  border-color: var(--primary);
}

.btn-convert:disabled {
  opacity: 0.5;
  cursor: wait;
}

.all-formats-available {
  color: #22c55e;
  font-size: 13px;
}
</style>
