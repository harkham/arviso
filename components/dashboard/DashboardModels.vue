<template>
  <div class="bg-slate-800/50 backdrop-blur-xl border border-white/10 rounded-3xl p-6 md:p-8">

    
    <!-- Unified Toolbar -->
    <div class="flex flex-col xl:flex-row justify-between items-start xl:items-center gap-6 mb-8">
      
      <!-- Title & Search (Left Side) -->
      <div class="flex flex-col sm:flex-row items-start sm:items-center gap-4 w-full xl:w-auto flex-1">
        <h2 class="text-xl font-bold text-white whitespace-nowrap hidden md:block">{{ $t('dashboard.models.title') }}</h2>
        
        <!-- Search Input -->
        <div class="relative w-full sm:max-w-md">
          <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
          </svg>
          <input
            v-model="searchQuery"
            :placeholder="$t('common.search') + ' (' + models.length + ' modèles)'"
            class="w-full pl-10 pr-4 py-2.5 bg-slate-900/80 border border-white/10 rounded-xl text-sm text-white placeholder:text-slate-500 focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500/50 transition-all shadow-sm"
          />
        </div>
      </div>

      <!-- Actions & Filters (Right Side) -->
      <div class="flex flex-wrap items-center gap-3 w-full xl:w-auto">
        
        <!-- Collection Filter Pills -->
        <div class="flex flex-wrap gap-2 items-center mr-auto xl:mr-0">
          <button 
            class="px-3 py-1.5 rounded-lg border text-xs font-medium transition-colors" 
            :class="!selectedCollection ? 'bg-indigo-600 text-white border-indigo-600 shadow-lg shadow-indigo-900/20' : 'bg-slate-800/50 text-slate-400 border-white/10 hover:border-white/20 hover:text-white'"
            @click="selectedCollection = null"
          >
            {{ $t('common.all') }}
          </button>
          
          <div 
            v-for="col in collections" 
            :key="col.id"
            class="group relative flex items-center"
          >
            <button 
              class="px-3 py-1.5 rounded-lg border text-xs font-medium transition-colors"
              :class="selectedCollection === col.id ? 'bg-indigo-600 text-white border-indigo-600 shadow-lg shadow-indigo-900/20' : 'bg-slate-800/50 text-slate-400 border-white/10 hover:border-white/20 hover:text-white'"
              @click="selectedCollection = col.id"
            >
              {{ col.name }}
            </button>
            <button 
              class="absolute -top-1.5 -right-1.5 w-4 h-4 bg-slate-700 text-slate-300 rounded-full flex items-center justify-center text-[10px] opacity-0 group-hover:opacity-100 hover:bg-red-500 hover:text-white transition-all cursor-pointer shadow-md transform scale-90 hover:scale-110" 
              @click.stop="deleteCollection(col)"
              :title="$t('common.delete')"
            >×</button>
          </div>
          
          <button 
            v-if="!showAddCollection"
            class="px-2 py-1.5 rounded-lg border border-dashed border-white/20 text-xs text-slate-500 hover:text-indigo-400 hover:border-indigo-400/50 transition-colors flex items-center gap-1" 
            @click="showAddCollection = true"
          >
            <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" /></svg>
          </button>
        </div>
        
        <!-- Inline Add Collection Input -->
        <div v-if="showAddCollection" class="flex gap-2 items-center animate-fade-in-right">
          <input 
            v-model="newCollectionName" 
            ref="newCollectionInput"
            :placeholder="$t('dashboard.collections.newPlaceholder')" 
            @keyup.enter="createCollection"
            @blur="!newCollectionName && (showAddCollection = false)"
            class="px-3 py-1.5 bg-slate-900/80 border border-white/10 rounded-lg text-white text-xs focus:outline-none focus:border-indigo-500 w-32"
          />
          <button @click="createCollection" class="p-1.5 bg-indigo-600 text-white rounded-md hover:bg-indigo-700 transition-colors">
            <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>
          </button>
        </div>

        <div class="w-px h-8 bg-white/10 hidden xl:block mx-1"></div>

        <!-- Action Buttons -->
        <div class="flex items-center gap-3 w-full sm:w-auto ml-auto sm:ml-0">
           <!-- Viewer Button -->
           <NuxtLink 
             to="/viewer"
             class="flex items-center gap-2 px-4 py-2.5 bg-slate-700 hover:bg-slate-600 text-white rounded-xl text-sm font-medium transition-all border border-white/5 hover:border-white/20 shadow-lg shadow-black/20"
           >
             <span>🕶️</span>
             <span class="hidden sm:inline">{{ $t('dashboard.models.openViewer') || 'Ouvrir le Viewer' }}</span>
           </NuxtLink>

           <!-- Add Model Button -->
           <button
            type="button"
            @click="openUploadModal"
            class="flex items-center gap-2 px-4 py-2.5 bg-gradient-to-r from-indigo-600 to-indigo-500 hover:from-indigo-500 hover:to-indigo-400 text-white rounded-xl text-sm font-bold transition-all shadow-lg shadow-indigo-500/20 hover:shadow-indigo-500/30 transform hover:-translate-y-0.5"
          >
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
            <span>{{ $t('dashboard.models.add') || 'Ajouter un modèle' }}</span>
          </button>
        </div>

      </div>
    </div>

    <!-- TABLE VIEW -->
    <div class="w-full bg-slate-900/30 border border-white/10 rounded-xl overflow-hidden">
      <!-- Desktop Table -->
      <table class="hidden lg:table w-full text-left">
        <thead class="bg-slate-900/50 border-b border-white/10">
          <tr>
            <th class="px-4 py-3 text-xs font-semibold text-slate-400 uppercase tracking-wider w-16">{{ $t('showroom.technical.preview') }}</th>
            <th class="px-4 py-3 text-xs font-semibold text-slate-400 uppercase tracking-wider">{{ $t('showroom.technical.product') }}</th>
            <th class="px-4 py-3 text-xs font-semibold text-slate-400 uppercase tracking-wider w-32">{{ $t('dashboard.models.platforms') }}</th>
            <th class="px-4 py-3 text-xs font-semibold text-slate-400 uppercase tracking-wider w-28">{{ $t('dashboard.models.visibility') }}</th>
            <th class="px-4 py-3 text-xs font-semibold text-slate-400 uppercase tracking-wider w-28 text-right">{{ $t('dashboard.models.edit.price') }}</th>
            <th class="px-4 py-3 text-xs font-semibold text-slate-400 uppercase tracking-wider w-40 text-center">Actions</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-white/5">
          <tr
            v-for="model in filteredModels"
            :key="model.id"
            class="hover:bg-white/5 transition-colors group"
          >
            <!-- Thumbnail -->
            <td class="px-4 py-3">
              <div class="w-12 h-12 bg-slate-800 rounded-lg overflow-hidden border border-white/10 flex items-center justify-center">
                <img
                  v-if="model.images && model.images.find((i:any) => i.is_thumbnail)"
                  :src="`/storage/${model.images.find((i:any) => i.is_thumbnail).file_path}`"
                  class="w-full h-full object-cover"
                  alt=""
                />
                <img
                  v-else-if="model.images && model.images.length > 0"
                  :src="`/storage/${model.images[0].file_path}`"
                  class="w-full h-full object-cover"
                  alt=""
                />
                <span v-else class="text-2xl">📦</span>
              </div>
            </td>

            <!-- Name + Description -->
            <td class="px-4 py-3">
              <div class="flex flex-col">
                <span class="text-sm font-semibold text-white">{{ model.name }}</span>
                <span class="text-xs text-slate-500 truncate max-w-[200px]" v-if="model.description">{{ model.description }}</span>
                <span v-if="model.category" class="text-[10px] text-indigo-400 mt-1">{{ model.category }}</span>
              </div>
            </td>

            <!-- Platform Status -->
            <td class="px-4 py-3">
              <div class="flex items-center gap-2">
                <span class="flex items-center gap-1 text-xs" :class="model.file_path ? 'text-emerald-400' : 'text-slate-600'">
                  <span class="w-2 h-2 rounded-full" :class="model.file_path ? 'bg-emerald-500' : 'bg-slate-600'"></span>
                  GLB
                </span>
                <span class="flex items-center gap-1 text-xs" :class="model.usdz_path ? 'text-blue-400' : 'text-slate-600'">
                  <span class="w-2 h-2 rounded-full" :class="model.usdz_path ? 'bg-blue-500' : 'bg-slate-600'"></span>
                  USDZ
                </span>
                <span v-if="model.conversion_status === 'pending' || model.conversion_status === 'processing'" class="w-2 h-2 rounded-full bg-amber-500 animate-pulse" title="Conversion en cours"></span>
                <span v-if="model.conversion_status === 'failed'" class="w-2 h-2 rounded-full bg-red-500" title="Erreur"></span>
              </div>
              <!-- Convert button -->
              <button
                v-if="(model.file_path && !model.usdz_path && model.conversion_status !== 'pending' && model.conversion_status !== 'processing') ||
                      (model.usdz_path && !model.file_path && model.conversion_status !== 'pending' && model.conversion_status !== 'processing')"
                @click.stop="convertModel(model)"
                class="mt-1 text-[10px] text-indigo-400 hover:text-indigo-300 transition-colors"
              >
                + {{ $t('dashboard.models.convert') }} {{ model.file_path ? 'USDZ' : 'GLB' }}
              </button>
            </td>

            <!-- Visibility -->
            <td class="px-4 py-3">
              <select
                :value="model.visibility || 'private'"
                @change="updateVisibility(model, ($event.target as HTMLSelectElement).value)"
                class="bg-slate-800 border border-white/10 rounded-lg px-2 py-1 text-xs cursor-pointer outline-none text-white focus:border-indigo-500 transition-colors"
              >
                <option value="private">🔒 {{ $t('dashboard.models.visibilityOptions.private') }}</option>
                <option value="public">🌐 {{ $t('dashboard.models.visibilityOptions.public') }}</option>
                <option value="featured">⭐ {{ $t('dashboard.models.visibilityOptions.featured') }}</option>
              </select>
            </td>

            <!-- Price -->
            <td class="px-4 py-3 text-right">
              <span class="text-sm font-bold text-indigo-400 tabular-nums">{{ model.price ? formatPrice(model.price, model.currency || 'EUR') : '-' }}</span>
            </td>

            <!-- Actions -->
            <td class="px-4 py-3">
              <div class="flex items-center justify-center gap-1">
                <button @click="$emit('open-qr', model)" class="p-2 rounded-lg hover:bg-white/10 transition-colors text-slate-400 hover:text-white" title="QR Code">
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h2M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z" /></svg>
                </button>
                <button @click="openEditModal(model)" class="p-2 rounded-lg hover:bg-white/10 transition-colors text-slate-400 hover:text-white" title="Modifier">
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" /></svg>
                </button>
                <NuxtLink :to="`/viewer?modelId=${model.id}`" class="p-2 rounded-lg hover:bg-white/10 transition-colors text-slate-400 hover:text-white" title="Voir en AR">
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" /></svg>
                </NuxtLink>
                <button @click="deleteModel(model)" class="p-2 rounded-lg hover:bg-red-500/20 transition-colors text-slate-400 hover:text-red-400" title="Supprimer">
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                </button>
              </div>
            </td>
          </tr>
        </tbody>
      </table>

      <!-- Mobile/Tablet Table (Stacked rows) -->
      <div class="lg:hidden divide-y divide-white/5">
        <div
          v-for="model in filteredModels"
          :key="model.id"
          class="p-4 hover:bg-white/5 transition-colors"
        >
          <div class="flex gap-4">
            <!-- Thumbnail -->
            <div class="w-16 h-16 flex-shrink-0 bg-slate-800 rounded-lg overflow-hidden border border-white/10 flex items-center justify-center">
              <img
                v-if="model.images && model.images.find((i:any) => i.is_thumbnail)"
                :src="`/storage/${model.images.find((i:any) => i.is_thumbnail).file_path}`"
                class="w-full h-full object-cover"
                alt=""
              />
              <img
                v-else-if="model.images && model.images.length > 0"
                :src="`/storage/${model.images[0].file_path}`"
                class="w-full h-full object-cover"
                alt=""
              />
              <span v-else class="text-2xl">📦</span>
            </div>

            <!-- Content -->
            <div class="flex-1 min-w-0">
              <!-- Header row -->
              <div class="flex items-start justify-between gap-2 mb-2">
                <div class="min-w-0">
                  <h3 class="text-sm font-semibold text-white truncate">{{ model.name }}</h3>
                  <p class="text-xs text-slate-500 truncate" v-if="model.description">{{ model.description }}</p>
                </div>
                <span class="text-sm font-bold text-indigo-400 whitespace-nowrap">{{ model.price ? formatPrice(model.price, model.currency || 'EUR') : '-' }}</span>
              </div>

              <!-- Status row -->
              <div class="flex items-center gap-3 mb-2">
                <div class="flex items-center gap-2">
                  <span class="w-2 h-2 rounded-full" :class="model.file_path ? 'bg-emerald-500' : 'bg-slate-600'"></span>
                  <span class="w-2 h-2 rounded-full" :class="model.usdz_path ? 'bg-blue-500' : 'bg-slate-600'"></span>
                  <span v-if="model.conversion_status === 'pending' || model.conversion_status === 'processing'" class="w-2 h-2 rounded-full bg-amber-500 animate-pulse"></span>
                </div>
                <select
                  :value="model.visibility || 'private'"
                  @change="updateVisibility(model, ($event.target as HTMLSelectElement).value)"
                  class="bg-slate-800 border border-white/10 rounded px-2 py-0.5 text-[10px] cursor-pointer outline-none text-white"
                >
                  <option value="private">🔒</option>
                  <option value="public">🌐</option>
                  <option value="featured">⭐</option>
                </select>
              </div>

              <!-- Actions row -->
              <div class="flex items-center gap-1">
                <button @click="$emit('open-qr', model)" class="p-1.5 rounded hover:bg-white/10 transition-colors text-slate-400 hover:text-white">
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h2M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z" /></svg>
                </button>
                <button @click="openEditModal(model)" class="p-1.5 rounded hover:bg-white/10 transition-colors text-slate-400 hover:text-white">
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" /></svg>
                </button>
                <NuxtLink :to="`/viewer?modelId=${model.id}`" class="p-1.5 rounded hover:bg-white/10 transition-colors text-slate-400 hover:text-white">
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" /></svg>
                </NuxtLink>
                <button @click="deleteModel(model)" class="p-1.5 rounded hover:bg-red-500/20 transition-colors text-slate-400 hover:text-red-400">
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                </button>
                <button
                  v-if="(model.file_path && !model.usdz_path && model.conversion_status !== 'pending' && model.conversion_status !== 'processing') ||
                        (model.usdz_path && !model.file_path && model.conversion_status !== 'pending' && model.conversion_status !== 'processing')"
                  @click="convertModel(model)"
                  class="ml-auto text-[10px] text-indigo-400 hover:text-indigo-300"
                >
                  + {{ model.file_path ? 'USDZ' : 'GLB' }}
                </button>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Empty State Table -->
      <div v-if="filteredModels.length === 0" class="py-16 text-center text-slate-400">
        <span class="text-5xl block mb-4 opacity-50">📦</span>
        <h3 class="text-xl font-medium mb-1">{{ $t('dashboard.models.empty.title') }}</h3>
        <p v-if="selectedCollection">{{ $t('dashboard.models.empty.collection') }}</p>
        <p v-else-if="searchQuery">{{ $t('dashboard.models.empty.search') }}</p>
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
      @update-model="handleModelUpdate"
    />

    <!-- Upload Modal -->
    <DashboardModelUploadModal
      :show="showUploadModal"
      @close="showUploadModal = false"
      @upload-success="handleUploadSuccess"
    />
  </div>
</template>

<script setup lang="ts">
import { ref, computed } from 'vue'
import DashboardModelEditModal from './ModelEditModal.vue'
import DashboardModelUploadModal from './ModelUploadModal.vue'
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
const selectedCollection = ref<number | null>(null)
const showAddCollection = ref(false)
const newCollectionName = ref('')

// View State
const searchQuery = ref('')

// Modal States
const showEditModal = ref(false)
const showUploadModal = ref(false)
const editingModel = ref<any>(null)

// Computed
const filteredModels = computed(() => {
  let result = props.models

  // Filter by collection
  if (selectedCollection.value) {
    result = result.filter(m => m.collection_id === selectedCollection.value)
  }

  // Filter by search query
  if (searchQuery.value.trim()) {
    const query = searchQuery.value.toLowerCase().trim()
    result = result.filter(m =>
      m.name?.toLowerCase().includes(query) ||
      m.description?.toLowerCase().includes(query) ||
      m.category?.toLowerCase().includes(query) ||
      m.id?.toString().includes(query)
    )
  }

  return result
})

const formatPrice = (price: number, currency: string) => {
  return new Intl.NumberFormat('fr-FR', { style: 'currency', currency }).format(price)
}

const openUploadModal = () => {
  showUploadModal.value = true
}

const handleUploadSuccess = (newModel: any) => {
  emit('refresh')
  // Optional: open edit modal immediately after upload to add more details?
  // openEditModal(newModel) 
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

const handleModelUpdate = (updatedModel: any) => {
  // Update the editing model with the new data
  if (editingModel.value && updatedModel) {
    editingModel.value = updatedModel
  }
  // Also refresh the list to show updated file status
  emit('refresh')
}
</script>
