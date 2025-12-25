<template>
  <div class="bg-slate-800/50 backdrop-blur-xl border border-white/10 rounded-3xl p-6 md:p-8">
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6 border-b border-white/10 pb-4">
      <h2 class="text-xl font-bold text-white">{{ $t('dashboard.models.title') }}</h2>

      <!-- Search + View Toggle + Viewer Button -->
      <div class="flex items-center gap-3 w-full sm:w-auto">
        <!-- Search -->
        <div class="relative flex-1 sm:flex-initial">
          <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
          </svg>
          <input
            v-model="searchQuery"
            :placeholder="$t('common.search')"
            class="w-full sm:w-56 pl-9 pr-4 py-2 bg-slate-900/50 border border-white/10 rounded-lg text-sm text-white placeholder:text-slate-500 focus:outline-none focus:border-indigo-500 transition-colors"
          />
        </div>

        <!-- View Toggle -->
        <div class="flex items-center bg-slate-900/50 border border-white/10 rounded-lg p-1">
          <button
            @click="viewMode = 'table'"
            class="p-2 rounded transition-colors"
            :class="viewMode === 'table' ? 'bg-indigo-600 text-white' : 'text-slate-400 hover:text-white'"
            :title="$t('dashboard.models.viewTable')"
          >
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16" />
            </svg>
          </button>
          <button
            @click="viewMode = 'grid'"
            class="p-2 rounded transition-colors"
            :class="viewMode === 'grid' ? 'bg-indigo-600 text-white' : 'text-slate-400 hover:text-white'"
            :title="$t('dashboard.models.viewGrid')"
          >
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
            </svg>
          </button>
        </div>

        <!-- Open Viewer Button -->
        <NuxtLink
          to="/viewer"
          class="flex items-center gap-2 px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg text-sm font-medium transition-colors border border-indigo-500/50 shadow-lg shadow-indigo-500/20"
          :title="$t('dashboard.models.openViewer')"
        >
          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
          </svg>
          <span class="hidden sm:inline">{{ $t('dashboard.models.openViewer') }}</span>
        </NuxtLink>
      </div>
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

    <!-- TABLE VIEW -->
    <div v-if="viewMode === 'table'" class="bg-slate-900/30 border border-white/10 rounded-xl overflow-hidden">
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

    <!-- GRID VIEW -->
    <div v-if="viewMode === 'grid'" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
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

      <!-- Empty State Grid -->
      <div v-if="filteredModels.length === 0" class="col-span-full py-16 text-center text-slate-400">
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

// View State
const viewMode = ref<'table' | 'grid'>('table')
const searchQuery = ref('')

// Edit Modal State
const showEditModal = ref(false)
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
  formData.append('file', modelFile.value)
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
