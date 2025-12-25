<template>
  <div class="flex flex-col lg:flex-row h-screen bg-gray-50 text-gray-900 font-sans overflow-hidden" :style="{ '--theme-color': themeColor }">
    <!-- Mobile Header with Menu Toggle -->
    <div class="lg:hidden w-full bg-white border-b border-gray-200 px-4 py-3 flex items-center justify-between shadow-sm z-30">
      <button @click="sidebarOpen = !sidebarOpen" class="p-2 -ml-2 rounded-lg hover:bg-gray-100 transition-colors">
        <svg class="w-6 h-6 text-gray-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
        </svg>
      </button>
      <img v-if="showroom.company.logo" :src="`/storage/${showroom.company.logo}`" alt="Logo" class="h-8 object-contain" />
      <h1 v-else class="text-lg font-bold text-gray-900">{{ showroom.company.name }}</h1>
      <div class="w-10"></div>
    </div>

    <!-- Sidebar -->
    <aside
      class="fixed lg:relative inset-y-0 left-0 w-[280px] bg-white border-r border-gray-200 flex flex-col shadow-xl lg:shadow-none z-40 transform transition-transform duration-300 ease-in-out"
      :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
    >
      <!-- Close button for mobile -->
      <button @click="sidebarOpen = false" class="lg:hidden absolute top-4 right-4 p-2 rounded-lg hover:bg-gray-100 transition-colors">
        <svg class="w-5 h-5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
        </svg>
      </button>

      <!-- Company Info -->
      <div class="p-6 border-b border-gray-100">
        <img v-if="showroom.company.logo" :src="`/storage/${showroom.company.logo}`" alt="Logo" class="max-w-[140px] max-h-[70px] object-contain mb-3" />
        <h1 v-else class="text-xl font-bold text-gray-900 mb-2">{{ showroom.company.name }}</h1>
        <p class="text-sm text-gray-600 leading-relaxed">{{ showroom.company.description }}</p>
      </div>

      <!-- Category Navigation -->
      <nav class="flex-1 overflow-y-auto p-4">
        <h3 class="text-xs uppercase font-semibold text-gray-400 mb-3 px-2 tracking-wider">{{ $t('dashboard.tabs.categories') || 'Categories' }}</h3>
        <ul class="space-y-1">
          <li
            class="px-3 py-2 rounded-md cursor-pointer text-sm font-medium transition-all duration-200"
            :class="!selectedCategory ? 'bg-gray-900 text-white shadow-sm' : 'text-gray-700 hover:bg-gray-100'"
            @click="selectedCategory = null; sidebarOpen = false"
          >
            {{ $t('common.all') }}
          </li>
          <li
            v-for="cat in categories"
            :key="cat"
            class="px-3 py-2 rounded-md cursor-pointer text-sm font-medium transition-all duration-200"
            :class="selectedCategory === cat ? 'bg-gray-900 text-white shadow-sm' : 'text-gray-700 hover:bg-gray-100'"
            @click="selectedCategory = cat; sidebarOpen = false"
          >
            {{ cat }}
          </li>
        </ul>
      </nav>

      <!-- Sidebar Actions -->
      <div class="p-4 border-t border-gray-100 space-y-2">
        <button class="w-full py-2.5 px-4 rounded-md border border-gray-300 bg-white text-gray-700 text-sm font-semibold hover:bg-gray-50 transition-colors flex items-center justify-center gap-2">
          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
          </svg>
          {{ $t('showroom.public.downloadCatalog') || 'Download Catalog' }}
        </button>
        <button @click="openContactModal()" class="w-full py-2.5 px-4 rounded-md bg-[var(--theme-color)] text-white text-sm font-semibold hover:opacity-90 transition-opacity flex items-center justify-center gap-2 shadow-md">
          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
          </svg>
          {{ $t('showroom.public.contact.title') || 'Contact Sales' }}
        </button>
      </div>
    </aside>

    <!-- Backdrop for mobile sidebar -->
    <div
      v-if="sidebarOpen"
      class="lg:hidden fixed inset-0 bg-black/30 backdrop-blur-sm z-30"
      @click="sidebarOpen = false"
    ></div>

    <!-- Main Content -->
    <main class="flex-1 flex flex-col bg-gray-50 overflow-hidden">
      <!-- Header with Search -->
      <div class="bg-white border-b border-gray-200 px-4 lg:px-8 py-4 shadow-sm">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
          <div class="relative w-full sm:max-w-md">
            <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
            </svg>
            <input
              v-model="searchQuery"
              :placeholder="$t('common.search') || 'Search products, references...'"
              class="w-full pl-10 pr-4 py-2.5 bg-gray-50 border border-gray-200 rounded-lg text-sm outline-none focus:border-[var(--theme-color)] focus:ring-2 focus:ring-[var(--theme-color)]/20 transition-all text-gray-900 placeholder:text-gray-400"
            />
          </div>
          <div class="flex items-center gap-3">
            <div class="text-sm font-medium text-gray-600 bg-gray-100 px-4 py-2 rounded-lg border border-gray-200">
              <span class="font-bold text-gray-900">{{ filteredModels.length }}</span>
              <span class="hidden sm:inline">{{ filteredModels.length === 1 ? 'product' : 'products' }}</span>
              <span class="sm:hidden">item{{ filteredModels.length === 1 ? '' : 's' }}</span>
            </div>
            <!-- View Toggle (Desktop/Mobile) -->
            <button
              @click="viewMode = viewMode === 'table' ? 'cards' : 'table'"
              class="hidden md:flex items-center justify-center p-2.5 rounded-lg border border-gray-200 bg-white hover:bg-gray-50 transition-colors"
              :title="viewMode === 'table' ? 'Switch to card view' : 'Switch to table view'"
            >
              <svg v-if="viewMode === 'table'" class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
              </svg>
              <svg v-else class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M3 14h18m-9-4v8m-7 0h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z" />
              </svg>
            </button>
          </div>
        </div>
      </div>

      <!-- Product List -->
      <div class="flex-1 overflow-auto p-4 lg:p-8">
        <!-- Table View (Responsive) -->
        <div v-if="viewMode === 'table'" class="bg-white border border-gray-200 rounded-lg shadow-sm overflow-hidden">
          <!-- Desktop Table -->
          <table class="hidden lg:table w-full text-left border-collapse">
            <thead class="bg-gray-50 border-b border-gray-200">
              <tr>
                <th class="px-4 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider w-20">{{ $t('showroom.technical.preview') }}</th>
                <th class="px-4 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">{{ $t('showroom.technical.product') }}</th>
                <th class="px-4 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider w-32">{{ $t('showroom.technical.status') }}</th>
                <th class="px-4 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">{{ $t('dashboard.models.edit.specifications') }}</th>
                <th class="px-4 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider text-right w-32">{{ $t('dashboard.models.edit.price') }}</th>
                <th class="px-4 py-3 w-16"></th>
              </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
              <tr
                v-for="model in filteredModels"
                :key="model.id"
                @click="openDetailPanel(model)"
                class="hover:bg-gray-50 cursor-pointer transition-colors group"
                :class="{ 'bg-blue-50/50 hover:bg-blue-50/70': activeModel?.id === model.id }"
              >
                <td class="px-4 py-3">
                  <div class="w-14 h-14 bg-gray-100 rounded-md overflow-hidden border border-gray-200 flex items-center justify-center">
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
                    <ClientOnly v-else>
                      <model-viewer
                        :src="`/storage/${model.file_path}`"
                        disable-zoom
                        auto-rotate
                        class="w-full h-full pointer-events-none"
                      ></model-viewer>
                    </ClientOnly>
                  </div>
                </td>
                <td class="px-4 py-3">
                  <div class="flex flex-col">
                    <span class="text-sm font-semibold text-gray-900 group-hover:text-[var(--theme-color)] transition-colors">{{ model.name }}</span>
                    <span class="text-xs text-gray-400 font-mono mt-0.5">REF-{{ model.id.toString().substring(0,6).toUpperCase() }}</span>
                  </div>
                </td>
                <td class="px-4 py-3">
                  <span
                    class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold uppercase tracking-wide"
                    :class="{
                      'bg-emerald-100 text-emerald-800': !model.status || model.status === 'available',
                      'bg-red-100 text-red-800': model.status === 'out_of_stock',
                      'bg-amber-100 text-amber-800': model.status === 'coming_soon'
                    }"
                  >
                    {{ statusLabels[model.status] || $t('dashboard.models.status.available') }}
                  </span>
                </td>
                <td class="px-4 py-3">
                  <div class="flex flex-col gap-0.5" v-if="model.specifications && Object.keys(model.specifications).length > 0">
                    <span v-for="(val, key) in Object.entries(model.specifications || {}).slice(0,2)" :key="key" class="text-xs text-gray-600">
                      <span class="text-gray-400 font-medium">{{ key }}:</span> {{ val }}
                    </span>
                  </div>
                  <span v-else class="text-xs text-gray-400 italic">{{ $t('showroom.technical.noSpecs') }}</span>
                </td>
                <td class="px-4 py-3 text-right">
                  <span class="text-sm font-bold text-gray-900 tabular-nums">{{ formatPrice(model.price, model.currency) }}</span>
                </td>
                <td class="px-4 py-3 text-center">
                  <svg class="w-5 h-5 text-gray-400 group-hover:text-[var(--theme-color)] transition-colors inline-block" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                  </svg>
                </td>
              </tr>
            </tbody>
          </table>

          <!-- Mobile/Tablet Table (Stacked rows) -->
          <div class="lg:hidden divide-y divide-gray-100">
            <div
              v-for="model in filteredModels"
              :key="model.id"
              @click="openDetailPanel(model)"
              class="p-4 hover:bg-gray-50 cursor-pointer transition-colors active:bg-gray-100"
              :class="{ 'bg-blue-50/50': activeModel?.id === model.id }"
            >
              <div class="flex gap-4">
                <!-- Thumbnail -->
                <div class="w-20 h-20 flex-shrink-0 bg-gray-100 rounded-lg overflow-hidden border border-gray-200">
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
                  <ClientOnly v-else>
                    <model-viewer
                      :src="`/storage/${model.file_path}`"
                      disable-zoom
                      auto-rotate
                      class="w-full h-full pointer-events-none"
                    ></model-viewer>
                  </ClientOnly>
                </div>

                <!-- Content -->
                <div class="flex-1 min-w-0">
                  <!-- Header row: Name + Price -->
                  <div class="flex items-start justify-between gap-2 mb-2">
                    <div class="min-w-0">
                      <h3 class="text-sm font-semibold text-gray-900 truncate">{{ model.name }}</h3>
                      <p class="text-xs text-gray-400 font-mono">REF-{{ model.id.toString().substring(0,6).toUpperCase() }}</p>
                    </div>
                    <span class="text-base font-bold text-gray-900 tabular-nums whitespace-nowrap">{{ formatPrice(model.price, model.currency) }}</span>
                  </div>

                  <!-- Status badge -->
                  <div class="mb-2">
                    <span
                      class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-semibold uppercase tracking-wide"
                      :class="{
                        'bg-emerald-100 text-emerald-800': !model.status || model.status === 'available',
                        'bg-red-100 text-red-800': model.status === 'out_of_stock',
                        'bg-amber-100 text-amber-800': model.status === 'coming_soon'
                      }"
                    >
                      {{ statusLabels[model.status] || $t('dashboard.models.status.available') }}
                    </span>
                  </div>

                  <!-- Specs (horizontal on mobile) -->
                  <div class="flex flex-wrap gap-x-4 gap-y-1" v-if="model.specifications && Object.keys(model.specifications).length > 0">
                    <span v-for="(val, key) in Object.entries(model.specifications || {}).slice(0,3)" :key="key" class="text-xs text-gray-500">
                      <span class="text-gray-400">{{ key }}:</span> <span class="font-medium text-gray-700">{{ val }}</span>
                    </span>
                  </div>
                </div>

                <!-- Arrow -->
                <div class="flex items-center flex-shrink-0">
                  <svg class="w-5 h-5 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                  </svg>
                </div>
              </div>
            </div>
          </div>

          <!-- Empty State -->
          <div v-if="filteredModels.length === 0" class="py-16 text-center">
            <svg class="w-16 h-16 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4" />
            </svg>
            <p class="text-gray-500 text-sm">{{ $t('showroom.public.models.empty') }}</p>
          </div>
        </div>

        <!-- Card View (Grid) -->
        <div v-if="viewMode === 'cards'" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4">
          <div
            v-for="model in filteredModels"
            :key="model.id"
            @click="openDetailPanel(model)"
            class="bg-white border border-gray-200 rounded-lg shadow-sm hover:shadow-md transition-all cursor-pointer overflow-hidden group"
            :class="{ 'ring-2 ring-[var(--theme-color)]': activeModel?.id === model.id }"
          >
            <!-- Card Image -->
            <div class="aspect-square bg-gray-100 relative overflow-hidden border-b border-gray-200">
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
              <ClientOnly v-else>
                <model-viewer
                  :src="`/storage/${model.file_path}`"
                  disable-zoom
                  auto-rotate
                  class="w-full h-full pointer-events-none"
                ></model-viewer>
              </ClientOnly>

              <!-- Status Badge -->
              <span
                class="absolute top-3 right-3 inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold uppercase tracking-wide shadow-sm"
                :class="{
                  'bg-emerald-100 text-emerald-800': !model.status || model.status === 'available',
                  'bg-red-100 text-red-800': model.status === 'out_of_stock',
                  'bg-amber-100 text-amber-800': model.status === 'coming_soon'
                }"
              >
                {{ statusLabels[model.status] || $t('dashboard.models.status.available') }}
              </span>
            </div>

            <!-- Card Content -->
            <div class="p-4">
              <h3 class="text-base font-semibold text-gray-900 mb-1 group-hover:text-[var(--theme-color)] transition-colors line-clamp-2">{{ model.name }}</h3>
              <p class="text-xs text-gray-400 font-mono mb-3">REF-{{ model.id.toString().substring(0,6).toUpperCase() }}</p>

              <!-- Specs Preview -->
              <div class="mb-3 space-y-1" v-if="model.specifications && Object.keys(model.specifications).length > 0">
                <div v-for="(val, key) in Object.entries(model.specifications || {}).slice(0,2)" :key="key" class="text-xs text-gray-600 flex justify-between">
                  <span class="text-gray-400 font-medium">{{ key }}:</span>
                  <span class="font-medium truncate ml-2">{{ val }}</span>
                </div>
              </div>

              <!-- Price and Action -->
              <div class="flex items-center justify-between pt-3 border-t border-gray-100">
                <span class="text-lg font-bold text-gray-900 tabular-nums">{{ formatPrice(model.price, model.currency) }}</span>
                <svg class="w-5 h-5 text-gray-400 group-hover:text-[var(--theme-color)] transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                </svg>
              </div>
            </div>
          </div>

          <!-- Empty State -->
          <div v-if="filteredModels.length === 0" class="col-span-full py-16 text-center">
            <svg class="w-16 h-16 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4" />
            </svg>
            <p class="text-gray-500 text-sm">{{ $t('showroom.public.models.empty') }}</p>
          </div>
        </div>
      </div>
    </main>

    <!-- Slide-over Detail Panel -->
    <transition
      enter-active-class="transform transition ease-in-out duration-300"
      enter-from-class="translate-x-full"
      enter-to-class="translate-x-0"
      leave-active-class="transform transition ease-in-out duration-300"
      leave-from-class="translate-x-0"
      leave-to-class="translate-x-full"
    >
      <div v-if="activeModel" class="fixed inset-y-0 right-0 w-full sm:w-[480px] lg:w-[520px] bg-white shadow-2xl z-50 flex flex-col border-l border-gray-200">
        <!-- Close Button -->
        <button
          @click="closeDetailPanel()"
          class="absolute top-4 right-4 z-20 w-9 h-9 flex items-center justify-center rounded-full bg-white border border-gray-200 text-gray-600 hover:bg-gray-100 transition-colors shadow-sm"
        >
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
          </svg>
        </button>

        <!-- Media Carousel -->
        <div class="h-[45vh] bg-gray-50 relative flex-shrink-0 border-b border-gray-200">
          <div v-if="hasMedia" class="relative w-full h-full">
            <!-- Navigation Arrows -->
            <button
              v-if="mediaList.length > 1"
              @click="prevSlide"
              class="absolute left-3 top-1/2 -translate-y-1/2 w-10 h-10 rounded-full bg-white/90 backdrop-blur-sm border border-gray-200 text-gray-700 flex items-center justify-center cursor-pointer z-10 hover:bg-white shadow-lg transition-all hover:scale-110"
            >
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
              </svg>
            </button>
            <button
              v-if="mediaList.length > 1"
              @click="nextSlide"
              class="absolute right-3 top-1/2 -translate-y-1/2 w-10 h-10 rounded-full bg-white/90 backdrop-blur-sm border border-gray-200 text-gray-700 flex items-center justify-center cursor-pointer z-10 hover:bg-white shadow-lg transition-all hover:scale-110"
            >
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
              </svg>
            </button>

            <!-- Carousel Container -->
            <div class="flex w-full h-full transition-transform duration-300 ease-in-out" :style="{ transform: `translateX(-${currentSlide * 100}%)` }">
              <div v-for="(item, idx) in mediaList" :key="idx" class="w-full h-full flex-shrink-0 flex items-center justify-center">
                <img v-if="item.type === 'image'" :src="item.url" class="w-full h-full object-contain p-8" />
                <ClientOnly v-else-if="item.type === '3d'">
                   <model-viewer
                     :src="`/storage/${activeModel.file_path}`"
                     ar
                     ar-modes="webxr scene-viewer quick-look"
                     camera-controls
                     auto-rotate
                     autoplay
                     class="w-full h-full"
                     :data-model-id="activeModel.id"
                   >
                     <button slot="ar-button" class="absolute bottom-4 left-1/2 -translate-x-1/2 bg-white/90 backdrop-blur-sm px-6 py-2.5 rounded-full shadow-lg font-bold text-sm text-gray-900 flex items-center gap-2 hover:scale-105 transition-transform border border-gray-200">
                       <IconAR class="w-4 h-4 text-[var(--theme-color)]" />
                       {{ $t('showroom.public.viewAR') }}
                     </button>
                   </model-viewer>
                </ClientOnly>
              </div>
            </div>

            <!-- Carousel Indicators -->
            <div class="absolute bottom-4 left-1/2 -translate-x-1/2 flex gap-2 z-10" v-if="mediaList.length > 1">
              <button
                v-for="(item, idx) in mediaList"
                :key="idx"
                @click="currentSlide = idx"
                class="w-2 h-2 rounded-full transition-all duration-200"
                :class="currentSlide === idx ? 'bg-[var(--theme-color)] w-6' : 'bg-gray-300 hover:bg-gray-400'"
              ></button>
            </div>
          </div>

          <!-- Fallback 3D Viewer -->
          <ClientOnly v-else>
             <model-viewer
               :src="`/storage/${activeModel.file_path}`"
               ar
               ar-modes="webxr scene-viewer quick-look"
               camera-controls
               auto-rotate
               autoplay
               class="w-full h-full"
               :data-model-id="activeModel.id"
             >
               <button slot="ar-button" class="absolute bottom-4 left-1/2 -translate-x-1/2 bg-white/90 backdrop-blur-sm px-6 py-2.5 rounded-full shadow-lg font-bold text-sm text-gray-900 flex items-center gap-2 hover:scale-105 transition-transform border border-gray-200">
                 <IconAR class="w-4 h-4 text-[var(--theme-color)]" />
                 {{ $t('showroom.public.viewAR') }}
               </button>
             </model-viewer>
           </ClientOnly>
        </div>

        <!-- Product Details -->
        <div class="flex-1 overflow-y-auto">
          <div class="p-6 lg:p-8">
            <!-- Header -->
            <div class="pb-6 border-b border-gray-100">
              <div class="flex justify-between items-start gap-4 mb-2">
                <h2 class="text-2xl lg:text-3xl font-bold text-gray-900">{{ activeModel.name }}</h2>
                <div class="text-xl lg:text-2xl font-bold text-[var(--theme-color)] whitespace-nowrap">{{ formatPrice(activeModel.price, activeModel.currency) }}</div>
              </div>
              <p class="text-sm font-mono text-gray-400 mb-3">REF-{{ activeModel.id.toString().substring(0,8).toUpperCase() }}</p>
              <span
                class="inline-flex items-center px-3 py-1.5 rounded-full text-xs font-semibold uppercase tracking-wide"
                :class="{
                  'bg-emerald-100 text-emerald-800': !activeModel.status || activeModel.status === 'available',
                  'bg-red-100 text-red-800': activeModel.status === 'out_of_stock',
                  'bg-amber-100 text-amber-800': activeModel.status === 'coming_soon'
                }"
              >
                {{ statusLabels[activeModel.status] || $t('dashboard.models.status.available') }}
              </span>
            </div>

            <!-- Description -->
            <div class="py-6 border-b border-gray-100" v-if="activeModel.description">
              <h3 class="text-xs font-semibold text-gray-500 uppercase tracking-wide mb-3">{{ $t('showroom.technical.description') }}</h3>
              <p class="text-sm text-gray-700 leading-relaxed">{{ activeModel.description }}</p>
            </div>

            <!-- Technical Specifications -->
            <div class="py-6" v-if="activeModel.specifications && Object.keys(activeModel.specifications).length > 0">
              <h3 class="text-xs font-semibold text-gray-500 uppercase tracking-wide mb-4">{{ $t('dashboard.models.edit.specifications') }}</h3>
              <div class="bg-gray-50 rounded-lg border border-gray-200 overflow-hidden">
                <table class="w-full text-sm">
                  <tr v-for="(val, key) in activeModel.specifications" :key="key" class="border-b border-gray-200 last:border-0">
                    <td class="py-3 px-4 text-gray-600 font-medium bg-gray-50/50 w-2/5">{{ key }}</td>
                    <td class="py-3 px-4 text-gray-900 font-semibold">{{ val }}</td>
                  </tr>
                </table>
              </div>
            </div>
          </div>

          <!-- Action Buttons -->
          <div class="sticky bottom-0 p-6 lg:p-8 bg-white border-t border-gray-200">
            <div class="grid grid-cols-2 gap-3">
              <button class="py-3 px-4 bg-gray-900 text-white rounded-lg text-sm font-semibold hover:bg-gray-800 transition-colors flex items-center justify-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
                {{ $t('showroom.technical.specSheet') }}
              </button>
              <button @click="openContactModal(activeModel)" class="py-3 px-4 bg-[var(--theme-color)] text-white rounded-lg text-sm font-semibold hover:opacity-90 transition-opacity flex items-center justify-center gap-2 shadow-md">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z" />
                </svg>
                {{ $t('showroom.technical.getQuote') }}
              </button>
            </div>
          </div>
        </div>
      </div>
    </transition>

    <!-- Backdrop for slide-over panel -->
    <div
      v-if="activeModel"
      class="fixed inset-0 bg-black/40 backdrop-blur-sm z-40"
      @click="closeDetailPanel()"
    ></div>

    <!-- Contact Modal -->
    <transition
      enter-active-class="transition ease-out duration-200"
      enter-from-class="opacity-0 scale-95"
      enter-to-class="opacity-100 scale-100"
      leave-active-class="transition ease-in duration-150"
      leave-from-class="opacity-100 scale-100"
      leave-to-class="opacity-0 scale-95"
    >
      <div v-if="showContactForm" class="fixed inset-0 bg-black/50 backdrop-blur-sm z-[100] flex items-center justify-center p-4" @click.self="closeContactModal()">
        <div class="bg-white rounded-xl shadow-2xl w-full max-w-lg overflow-hidden">
          <!-- Modal Header -->
          <div class="bg-gradient-to-r from-gray-900 to-gray-800 px-6 py-5 flex items-center justify-between">
            <div>
              <h3 class="text-xl font-bold text-white">{{ $t('showroom.technical.contactSales') }}</h3>
              <p class="text-gray-300 text-sm mt-1">{{ $t('showroom.technical.contactSubtitle') }}</p>
            </div>
            <button @click="closeContactModal()" class="text-gray-300 hover:text-white transition-colors">
              <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
              </svg>
            </button>
          </div>

          <!-- Modal Body -->
          <div class="p-6">
            <div v-if="contactModel" class="mb-6 p-4 bg-blue-50 border border-blue-100 rounded-lg">
              <p class="text-sm text-gray-700">
                <span class="font-semibold">{{ $t('showroom.technical.inquiryAbout') }}:</span> {{ contactModel.name }}
              </p>
              <p class="text-xs text-gray-500 mt-1 font-mono">REF-{{ contactModel.id.toString().substring(0,6).toUpperCase() }}</p>
            </div>

            <form @submit.prevent="submitContactForm" class="space-y-4">
              <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">{{ $t('showroom.public.contact.name') }}</label>
                <input
                  v-model="contactForm.name"
                  type="text"
                  placeholder="John Doe"
                  required
                  class="w-full px-4 py-2.5 border border-gray-300 rounded-lg outline-none focus:border-[var(--theme-color)] focus:ring-2 focus:ring-[var(--theme-color)]/20 transition-all"
                />
              </div>

              <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">{{ $t('showroom.public.contact.email') }}</label>
                <input
                  v-model="contactForm.email"
                  type="email"
                  placeholder="john@company.com"
                  required
                  class="w-full px-4 py-2.5 border border-gray-300 rounded-lg outline-none focus:border-[var(--theme-color)] focus:ring-2 focus:ring-[var(--theme-color)]/20 transition-all"
                />
              </div>

              <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">{{ $t('showroom.technical.company') }}</label>
                <input
                  v-model="contactForm.company"
                  type="text"
                  placeholder="Your Company Inc."
                  class="w-full px-4 py-2.5 border border-gray-300 rounded-lg outline-none focus:border-[var(--theme-color)] focus:ring-2 focus:ring-[var(--theme-color)]/20 transition-all"
                />
              </div>

              <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">{{ $t('showroom.public.contact.message') }}</label>
                <textarea
                  v-model="contactForm.message"
                  rows="4"
                  placeholder="Tell us about your requirements..."
                  required
                  class="w-full px-4 py-2.5 border border-gray-300 rounded-lg outline-none focus:border-[var(--theme-color)] focus:ring-2 focus:ring-[var(--theme-color)]/20 transition-all resize-none"
                ></textarea>
              </div>

              <!-- Form Actions -->
              <div class="flex justify-end gap-3 pt-4">
                <button
                  type="button"
                  @click="closeContactModal()"
                  class="px-5 py-2.5 text-gray-700 bg-gray-100 hover:bg-gray-200 rounded-lg font-semibold text-sm transition-colors"
                >
                  {{ $t('showroom.public.contact.cancel') }}
                </button>
                <button
                  type="submit"
                  class="px-6 py-2.5 bg-[var(--theme-color)] text-white rounded-lg font-semibold text-sm hover:opacity-90 transition-opacity shadow-md flex items-center gap-2"
                >
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8" />
                  </svg>
                  {{ $t('showroom.public.contact.submit') }}
                </button>
              </div>
            </form>
          </div>
        </div>
      </div>
    </transition>
  </div>
</template>

<script setup lang="ts">
import { ref, computed, watch } from 'vue'
import { useI18n } from 'vue-i18n'
import IconAR from '~/components/icons/IconAR.vue'

const props = defineProps<{ showroom: any, slug: string }>()
const { t } = useI18n()
const themeColor = computed(() => props.showroom?.company?.theme_color || '#3b82f6')

const statusLabels = computed(() => ({
  available: t('dashboard.models.status.available'),
  out_of_stock: t('dashboard.models.status.outOfStock'),
  coming_soon: t('dashboard.models.status.comingSoon'),
  discontinued: t('dashboard.models.status.discontinued')
} as Record<string, string>))

// State
const searchQuery = ref('')
const selectedCategory = ref<string | null>(null)
const activeModel = ref<any>(null)
const showContactForm = ref(false)
const contactModel = ref<any>(null)
const currentSlide = ref(0)
const sidebarOpen = ref(false)
const viewMode = ref<'table' | 'cards'>('table')

// Contact Form
const contactForm = ref({
  name: '',
  email: '',
  company: '',
  message: ''
})

// Computed
const allModels = computed(() => props.showroom?.models || [])

const categories = computed(() => {
  const cats = new Set(allModels.value.map((m: any) => m.category).filter(Boolean))
  return Array.from(cats) as string[]
})

const filteredModels = computed(() => {
  return allModels.value.filter((m: any) => {
    const matchesSearch = !searchQuery.value ||
      m.name.toLowerCase().includes(searchQuery.value.toLowerCase()) ||
      m.id.toString().includes(searchQuery.value)
    const matchesCat = !selectedCategory.value || m.category === selectedCategory.value
    return matchesSearch && matchesCat
  })
})

const hasMedia = computed(() => {
  return activeModel.value && (activeModel.value.images?.length > 0)
})

const mediaList = computed(() => {
  if (!activeModel.value) return []
  const list: Array<{type: 'image', url: string} | {type: '3d'}> = []

  if (activeModel.value.images && activeModel.value.images.length > 0) {
    activeModel.value.images.forEach((img: any) => {
      const url = img.file_path.startsWith('http') ? img.url : `/storage/${img.file_path}`
      list.push({ type: 'image', url: url })
    })
  }

  list.push({ type: '3d' })
  return list
})

// Methods
const openDetailPanel = (model: any) => {
  activeModel.value = model
  currentSlide.value = 0
}

const closeDetailPanel = () => {
  activeModel.value = null
  currentSlide.value = 0
}



const openContactModal = (model?: any) => {
  contactModel.value = model || null
  showContactForm.value = true
  sidebarOpen.value = false
}

const closeContactModal = () => {
  showContactForm.value = false
  contactModel.value = null
  contactForm.value = {
    name: '',
    email: '',
    company: '',
    message: ''
  }
}

const submitContactForm = () => {
  // Here you would typically send the form data to your backend
  console.log('Contact form submitted:', {
    ...contactForm.value,
    product: contactModel.value?.name || 'General inquiry'
  })
  closeContactModal()
}

const nextSlide = () => {
  if (currentSlide.value < mediaList.value.length - 1) currentSlide.value++
  else currentSlide.value = 0
}

const prevSlide = () => {
  if (currentSlide.value > 0) currentSlide.value--
  else currentSlide.value = mediaList.value.length - 1
}

const formatPrice = (price: any, currency: string) => {
  if (!price) return '-'
  return new Intl.NumberFormat('fr-FR', { style: 'currency', currency: currency || 'EUR' }).format(price)
}

// Reset slide when active model changes
watch(activeModel, () => {
  currentSlide.value = 0
})
</script>

<style scoped>
/* Custom scrollbar for webkit browsers */
::-webkit-scrollbar {
  width: 8px;
  height: 8px;
}

::-webkit-scrollbar-track {
  background: #f1f5f9;
}

::-webkit-scrollbar-thumb {
  background: #cbd5e1;
  border-radius: 4px;
}

::-webkit-scrollbar-thumb:hover {
  background: #94a3b8;
}

/* Smooth transitions */
* {
  transition-property: background-color, border-color, color, fill, stroke;
  transition-timing-function: cubic-bezier(0.4, 0, 0.2, 1);
  transition-duration: 150ms;
}

/* Line clamp utility */
.line-clamp-2 {
  display: -webkit-box;
  -webkit-line-clamp: 2;
  line-clamp: 2;
  -webkit-box-orient: vertical;
  overflow: hidden;
}
</style>
