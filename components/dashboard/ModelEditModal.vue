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
              <button type="button" @click="removeSpec(index)" class="btn-remove-spec">✕</button>
            </div>
            <button type="button" @click="addSpec" class="btn-add-spec">+ {{ $t('dashboard.models.edit.addSpec') || 'Ajouter une caractéristique' }}</button>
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
import { ref, watch } from 'vue'
import { useToast } from '~/composables/useToast'
import { useApi } from '~/composables/useApi'

const props = defineProps<{
  show: boolean
  model: any
  collections: any[]
}>()

const emit = defineEmits(['close', 'save'])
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

const handleImageUpload = async (event: Event) => {
  const input = event.target as HTMLInputElement
  if (!input.files || input.files.length === 0) return
  
  const file = input.files[0]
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
    const res = await useApi<any>(`/api/models/images/${id}/thumbnail`, { method: 'POST' })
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
</style>
