<template>
  <div
    class="fixed inset-0 text-white overflow-hidden select-none z-50"
    :class="arSession ? 'bg-transparent' : 'bg-gradient-to-b from-black via-zinc-950 to-black'"
    :style="{ '--theme-color': themeColor, '--theme-rgb': themeColorRgb }"
  >
    <!-- Ambient Lighting Effects (visible in preview mode) - Behind canvas -->
    <div v-if="!arSession" class="absolute inset-0 pointer-events-none z-0">
      <!-- Top spotlight -->
      <div class="absolute top-0 left-1/2 -translate-x-1/2 w-[80vw] h-[35vh] bg-[radial-gradient(ellipse_at_top,rgba(255,255,255,0.04)_0%,transparent_70%)]"></div>
      <!-- Theme color glow from bottom -->
      <div class="absolute bottom-0 left-1/2 -translate-x-1/2 w-full h-[30vh] bg-[radial-gradient(ellipse_at_bottom,rgba(var(--theme-rgb),0.15)_0%,transparent_70%)] blur-3xl"></div>
      <!-- Side accents -->
      <div class="absolute top-1/2 left-0 -translate-y-1/2 w-[20vw] h-[60vh] bg-[radial-gradient(ellipse_at_left,rgba(var(--theme-rgb),0.08)_0%,transparent_70%)]"></div>
      <div class="absolute top-1/2 right-0 -translate-y-1/2 w-[20vw] h-[60vh] bg-[radial-gradient(ellipse_at_right,rgba(var(--theme-rgb),0.08)_0%,transparent_70%)]"></div>
    </div>

    <!-- Three.js Canvas Container -->
    <div ref="canvasContainer" class="absolute inset-0" :class="arSession ? 'z-0' : 'z-[1]'"></div>

    <!-- AR UI Overlay (separate element for dom-overlay) -->
    <div
      id="ar-overlay"
      v-show="arSession"
      class="fixed inset-0 z-[100]"
      style="background: transparent !important; pointer-events: none;"
    >
      <!-- AR Top Bar -->
      <div class="absolute top-0 left-0 right-0 p-4 flex justify-between items-start pointer-events-auto">
        <div class="flex items-center gap-3">
          <div class="bg-black/60 backdrop-blur-md border border-white/20 rounded-full px-4 py-2 flex items-center gap-2">
            <div class="w-2 h-2 bg-green-500 rounded-full animate-pulse"></div>
            <span class="text-xs font-medium text-white">AR Active</span>
          </div>
        </div>
        <button
          @click="exitAR"
          class="w-10 h-10 flex items-center justify-center bg-black/60 backdrop-blur-md border border-white/20 rounded-full"
        >
          <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
          </svg>
        </button>
      </div>

      <!-- AR Center Instructions -->
      <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2">
        <div v-if="!reticleVisible" class="bg-black/60 backdrop-blur-md rounded-xl px-4 py-3">
          <p class="text-sm text-white">Scanning for surfaces...</p>
        </div>
        <!-- Place button -->
        <button
          v-else-if="pendingModel"
          @click="placeModel"
          class="pointer-events-auto px-8 py-4 bg-[var(--theme-color)] text-white rounded-full font-bold text-base shadow-lg active:scale-95 transition-transform"
        >
          Place
        </button>
      </div>

      <!-- AR Bottom Bar -->
      <div class="fixed bottom-0 left-0 right-0 p-4 safe-area-bottom" style="pointer-events: auto !important; z-index: 9999;">
        <!-- Action buttons row -->
        <div class="flex justify-center gap-3">
          <!-- Clear scene button -->
          <button
            v-if="placedModels.length > 0"
            @click="clearScene"
            class="px-4 py-2.5 bg-red-500/80 text-white rounded-full font-medium text-sm flex items-center gap-2"
          >
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
            </svg>
            Clear ({{ placedModels.length }})
          </button>

          <!-- Add model button -->
          <button
            v-if="!pendingModel"
            @click="showARModelPicker = true"
            class="px-5 py-2.5 bg-white text-black rounded-full font-semibold text-sm flex items-center gap-2"
          >
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
            </svg>
            Add Model
          </button>
        </div>
      </div>

      <!-- Model picker modal -->
      <div
        v-if="showARModelPicker"
        class="absolute inset-0 bg-black/70 z-30 flex items-end justify-center pointer-events-auto"
        @click.self="showARModelPicker = false"
      >
        <div class="w-full max-h-[70vh] bg-zinc-900 rounded-t-3xl overflow-hidden flex flex-col" @click.stop>
          <!-- Modal header -->
          <div class="flex justify-between items-center p-4 border-b border-white/10">
            <h3 class="text-base font-semibold text-white">Select a model</h3>
            <button
              @click="showARModelPicker = false"
              class="w-8 h-8 flex items-center justify-center rounded-full bg-white/10 active:bg-white/20"
            >
              <svg class="w-5 h-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
              </svg>
            </button>
          </div>

          <!-- Model grid - scrollable -->
          <div class="flex-1 overflow-y-auto p-4 overscroll-contain">
            <div class="grid grid-cols-3 gap-3">
              <button
                v-for="model in showroom.models"
                :key="model.id"
                @click="selectModelInAR(model)"
                class="aspect-square rounded-xl overflow-hidden border-2 border-white/10 active:scale-95 active:border-[var(--theme-color)] transition-all relative"
              >
                <img
                  v-if="getModelImage(model)"
                  :src="getModelImage(model)"
                  class="w-full h-full object-cover"
                />
                <div v-else class="w-full h-full bg-zinc-800 flex items-center justify-center">
                  <svg class="w-8 h-8 text-zinc-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                  </svg>
                </div>
                <!-- Model name -->
                <div class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black/80 to-transparent p-2">
                  <p class="text-[10px] text-white truncate">{{ model.name }}</p>
                </div>
              </button>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- UI Overlay (Preview Mode) -->
    <div v-show="!arSession" class="absolute inset-0 z-10 pointer-events-none flex flex-col">

      <!-- Top Bar -->
      <header class="flex justify-between items-start p-4 md:p-6 pointer-events-auto">
        <div class="flex items-center gap-3">
          <!-- Logo/Brand -->
          <div class="bg-black/40 backdrop-blur-xl border border-white/10 rounded-2xl px-4 py-2.5 flex items-center gap-3 shadow-2xl">
            <div
              class="w-2.5 h-2.5 rounded-full"
              :class="arSession ? 'bg-green-500 animate-pulse' : 'bg-[var(--theme-color)]'"
            ></div>
            <span class="text-xs uppercase tracking-[0.2em] font-medium">AR Studio</span>
          </div>

          <!-- Status Badge -->
          <Transition name="fade">
            <div
              v-if="arSession"
              class="bg-green-500/20 backdrop-blur-xl border border-green-500/30 rounded-full px-3 py-1.5 flex items-center gap-2"
            >
              <div class="w-1.5 h-1.5 bg-green-500 rounded-full animate-pulse"></div>
              <span class="text-[10px] uppercase tracking-wider text-green-400 font-medium">AR Active</span>
            </div>
          </Transition>
        </div>

        <button
          @click="handleClose"
          class="w-11 h-11 flex items-center justify-center bg-black/40 backdrop-blur-xl border border-white/10 rounded-full hover:bg-white/10 hover:border-white/20 transition-all duration-300 shadow-2xl"
        >
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
          </svg>
        </button>
      </header>

      <!-- Center Content -->
      <div class="flex-1 flex items-center justify-center px-4">
        <!-- Instructions (Preview Mode) -->
        <Transition name="fade">
          <div v-if="!arSession && !selectedModel" class="text-center pointer-events-none max-w-md">
            <div class="bg-black/30 backdrop-blur-xl border border-white/10 rounded-3xl p-6 md:p-8 shadow-2xl">
              <div class="w-16 h-16 mx-auto mb-4 rounded-2xl bg-gradient-to-br from-[var(--theme-color)] to-[var(--theme-color)]/50 flex items-center justify-center">
                <svg class="w-8 h-8 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9" />
                </svg>
              </div>
              <h2 class="text-xl md:text-2xl font-light mb-2">Multi-Model AR</h2>
              <p class="text-sm text-gray-400 leading-relaxed">
                Select a model below, then enter AR to place multiple objects in your space
              </p>
            </div>
          </div>
        </Transition>

        <!-- Selected Model Preview Info -->
        <Transition name="fade">
          <div v-if="!arSession && selectedModel" class="text-center pointer-events-none">
            <div class="bg-black/30 backdrop-blur-xl border border-white/10 rounded-2xl px-6 py-4 shadow-2xl space-y-3">
              <div>
                <p class="text-xs uppercase tracking-wider text-gray-500 mb-1">Selected</p>
                <h3 class="text-lg font-medium text-white">{{ selectedModel.name }}</h3>
              </div>

              <!-- Variant Picker (Preview) -->
              <div v-if="availableVariants.length > 0" class="pointer-events-auto">
                <div class="flex flex-wrap justify-center gap-2">
                  <button
                    v-for="variant in availableVariants"
                    :key="variant"
                    @click="setVariant(variant)"
                    class="group relative"
                  >
                    <div
                      v-if="getVariantColor(variant)"
                      class="w-6 h-6 rounded-full border-2 transition-transform active:scale-95"
                      :class="activeVariant === variant ? 'border-[var(--theme-color)] scale-110' : 'border-white/30 hover:border-white/50'"
                      :style="{ backgroundColor: getVariantColor(variant) }"
                      :title="variant"
                    ></div>
                    <div
                      v-else
                      class="px-3 py-1 rounded-full border text-[10px] font-medium transition-all active:scale-95"
                      :class="activeVariant === variant
                        ? 'bg-[var(--theme-color)] text-white border-[var(--theme-color)]'
                        : 'bg-white/10 text-white/70 border-white/20 hover:bg-white/20'"
                    >
                      {{ variant }}
                    </div>
                  </button>
                </div>
              </div>
            </div>
          </div>
        </Transition>

        <!-- AR Mode Instructions -->
        <Transition name="fade">
          <div v-if="arSession && !reticleVisible" class="text-center pointer-events-none">
            <div class="bg-black/60 backdrop-blur-xl border border-white/10 rounded-2xl px-6 py-4 shadow-2xl">
              <div class="flex items-center gap-3">
                <div class="w-6 h-6 border-2 border-white/50 rounded-full animate-pulse"></div>
                <span class="text-sm text-gray-300">Scanning for surfaces...</span>
              </div>
            </div>
          </div>
        </Transition>

        <!-- AR Mode - Ready to Place -->
        <Transition name="fade">
          <div v-if="arSession && reticleVisible && pendingModel" class="text-center pointer-events-none">
            <div class="bg-black/60 backdrop-blur-xl border border-[var(--theme-color)]/30 rounded-2xl px-6 py-4 shadow-2xl space-y-3">
              <div class="flex items-center justify-center gap-3">
                <div class="w-6 h-6 bg-[var(--theme-color)] rounded-full animate-pulse"></div>
                <span class="text-sm text-white">Tap to place <strong>{{ pendingModel.name }}</strong></span>
              </div>

               <!-- Variant Picker (AR) -->
              <div v-if="availableVariants.length > 0" class="pointer-events-auto border-t border-white/10 pt-3">
                <div class="flex flex-wrap justify-center gap-2">
                  <button
                    v-for="variant in availableVariants"
                    :key="variant"
                    @click="setVariant(variant)"
                    class="group relative"
                  >
                    <div
                      v-if="getVariantColor(variant)"
                      class="w-8 h-8 rounded-full border-2 transition-transform active:scale-95"
                      :class="activeVariant === variant ? 'border-[var(--theme-color)] scale-110' : 'border-white/30 hover:border-white/50'"
                      :style="{ backgroundColor: getVariantColor(variant) }"
                      :title="variant"
                    ></div>
                     <div
                      v-else
                      class="px-3 py-1.5 rounded-full border text-xs font-medium transition-all active:scale-95"
                      :class="activeVariant === variant
                        ? 'bg-[var(--theme-color)] text-white border-[var(--theme-color)]'
                        : 'bg-white/10 text-white/70 border-white/20 hover:bg-white/20'"
                    >
                      {{ variant }}
                    </div>
                  </button>
                </div>
              </div>
            </div>
          </div>
        </Transition>
      </div>

      <!-- Bottom Section -->
      <div class="pointer-events-auto pb-6 md:pb-8 safe-area-bottom">
        <!-- Placed Models Counter -->
        <Transition name="slide-up">
          <div v-if="placedModels.length > 0" class="flex justify-center mb-4">
            <div class="bg-black/40 backdrop-blur-xl border border-white/10 rounded-full px-4 py-2 flex items-center gap-2">
              <svg class="w-4 h-4 text-[var(--theme-color)]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
              </svg>
              <span class="text-xs font-medium">{{ placedModels.length }} model{{ placedModels.length > 1 ? 's' : '' }} placed</span>
            </div>
          </div>
        </Transition>

        <!-- AR Error Message -->
        <Transition name="fade">
          <div v-if="arError" class="flex justify-center mb-4">
            <div class="bg-red-500/20 backdrop-blur-xl border border-red-500/30 rounded-xl px-4 py-3 flex items-center gap-3 max-w-md">
              <svg class="w-5 h-5 text-red-400 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
              </svg>
              <span class="text-sm text-red-300">{{ arError }}</span>
              <button @click="arError = null" class="text-red-400 hover:text-white ml-2">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
              </button>
            </div>
          </div>
        </Transition>

        <!-- AR Entry Button (Preview Mode) -->
        <div v-if="!arSession" class="flex justify-center mb-6">
          <button
            @click="startAR"
            :disabled="!selectedModel || startingAR"
            :class="[
              'group relative px-8 py-4 rounded-full font-semibold text-sm shadow-2xl transition-all duration-300 flex items-center gap-3',
              selectedModel && !startingAR
                ? 'bg-[var(--theme-color)] text-white hover:scale-105 hover:shadow-[0_0_40px_rgba(var(--theme-rgb),0.4)]'
                : 'bg-white/10 text-white/40 cursor-not-allowed border border-white/10'
            ]"
          >
            <!-- Loading Spinner -->
            <div v-if="startingAR" class="w-5 h-5 border-2 border-white border-t-transparent rounded-full animate-spin"></div>
            <!-- AR Icon -->
            <svg v-else class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9" />
            </svg>
            <span>{{ startingAR ? 'Starting AR...' : (selectedModel ? 'Enter AR Studio' : 'Select a model first') }}</span>
            <div
              v-if="selectedModel && !startingAR"
              class="absolute inset-0 rounded-full bg-white/20 opacity-0 group-hover:opacity-100 transition-opacity duration-300"
            ></div>
          </button>
        </div>

        <!-- Add Model Button (AR Mode) -->
        <div v-if="arSession && !pendingModel" class="flex justify-center mb-6">
          <button
            @click="openModelSelection"
            class="group px-6 py-3 bg-white text-black rounded-full font-semibold shadow-2xl hover:scale-105 transition-all duration-300 flex items-center gap-2"
          >
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
            </svg>
            <span>Add Another Model</span>
          </button>
        </div>

        <!-- Model Carousel -->
        <div class="px-4">
          <div class="flex justify-center">
            <div class="bg-black/50 backdrop-blur-xl rounded-2xl border border-white/10 shadow-2xl overflow-hidden">
              <div class="flex gap-3 overflow-x-auto no-scrollbar p-4 max-w-[90vw] md:max-w-2xl">
                <button
                  v-for="model in showroom.models"
                  :key="model.id"
                  @click="selectModelForPlacement(model)"
                  :class="[
                    'relative flex-shrink-0 w-16 h-16 md:w-20 md:h-20 rounded-xl overflow-hidden transition-all duration-300 group',
                    'border-2 focus:outline-none focus:ring-2 focus:ring-[var(--theme-color)] focus:ring-offset-2 focus:ring-offset-black',
                    selectedModel?.id === model.id
                      ? 'border-[var(--theme-color)] shadow-[0_0_20px_rgba(var(--theme-rgb),0.4)] scale-105'
                      : 'border-white/20 hover:border-white/40 hover:scale-105'
                  ]"
                >
                  <!-- Thumbnail -->
                  <div class="absolute inset-0 bg-gradient-to-br from-zinc-800 to-zinc-900">
                    <img
                      v-if="getModelImage(model)"
                      :src="getModelImage(model)"
                      class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-110"
                      :alt="model.name"
                    />
                    <div v-else class="w-full h-full flex items-center justify-center">
                      <svg class="w-6 h-6 text-zinc-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                      </svg>
                    </div>
                  </div>

                  <!-- Loading Overlay -->
                  <Transition name="fade">
                    <div v-if="loadingModelId === model.id" class="absolute inset-0 bg-black/70 flex items-center justify-center">
                      <div class="w-5 h-5 border-2 border-white border-t-transparent rounded-full animate-spin"></div>
                    </div>
                  </Transition>

                  <!-- Selected Check -->
                  <Transition name="scale">
                    <div
                      v-if="selectedModel?.id === model.id"
                      class="absolute top-1 right-1 w-5 h-5 bg-[var(--theme-color)] rounded-full flex items-center justify-center shadow-lg"
                    >
                      <svg class="w-3 h-3 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7" />
                      </svg>
                    </div>
                  </Transition>

                  <!-- Placed Count Badge -->
                  <div
                    v-if="getPlacedCount(model.id) > 0"
                    class="absolute bottom-1 left-1 min-w-[18px] h-[18px] bg-white text-black rounded-full flex items-center justify-center text-[10px] font-bold shadow-lg px-1"
                  >
                    {{ getPlacedCount(model.id) }}
                  </div>
                </button>
              </div>

              <!-- Model Name Preview -->
              <Transition name="slide-up">
                <div v-if="selectedModel" class="border-t border-white/10 px-4 py-2.5 bg-black/30">
                  <div class="flex items-center justify-between">
                    <div>
                      <p class="text-xs text-gray-400">Ready to place</p>
                      <p class="text-sm font-medium text-white truncate max-w-[200px]">{{ selectedModel.name }}</p>
                    </div>
                    <button
                      @click="selectedModel = null"
                      class="text-xs text-gray-500 hover:text-white transition-colors"
                    >
                      Clear
                    </button>
                  </div>
                </div>
              </Transition>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- WebXR Not Supported Warning -->
    <Transition name="fade">
      <div v-if="xrNotSupported" class="absolute inset-0 z-50 bg-black/90 backdrop-blur-xl flex items-center justify-center p-6">
        <div class="bg-zinc-900 border border-white/10 rounded-3xl p-8 max-w-md text-center">
          <div class="w-16 h-16 mx-auto mb-4 rounded-2xl bg-amber-500/20 flex items-center justify-center">
            <svg class="w-8 h-8 text-amber-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
            </svg>
          </div>
          <h3 class="text-xl font-medium mb-2">WebXR Not Available</h3>
          <p class="text-sm text-gray-400 mb-4">
            Multi-model AR Studio requires WebXR, which is only available on:
          </p>
          <ul class="text-sm text-gray-500 mb-6 space-y-2">
            <li class="flex items-center gap-2 justify-center">
              <svg class="w-4 h-4 text-green-500" fill="currentColor" viewBox="0 0 24 24">
                <path d="M17.523 2H6.477C5.768 2 5.5 2.768 5.5 3.477v17.046c0 .709.268 1.477.977 1.477h11.046c.709 0 .977-.768.977-1.477V3.477C18.5 2.768 18.232 2 17.523 2zM12 20.5c-.552 0-1-.448-1-1s.448-1 1-1 1 .448 1 1-.448 1-1 1z"/>
              </svg>
              <span>Android + Chrome (ARCore)</span>
            </li>
            <li class="flex items-center gap-2 justify-center text-gray-600">
              <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                <path d="M18.71 19.5c-.83 1.24-1.71 2.45-3.05 2.47-1.34.03-1.77-.79-3.29-.79-1.53 0-2 .77-3.27.82-1.31.05-2.3-1.32-3.14-2.53C4.25 17 2.94 12.45 4.7 9.39c.87-1.52 2.43-2.48 4.12-2.51 1.28-.02 2.5.87 3.29.87.78 0 2.26-1.07 3.81-.91.65.03 2.47.26 3.64 1.98-.09.06-2.17 1.28-2.15 3.81.03 3.02 2.65 4.03 2.68 4.04-.03.07-.42 1.44-1.38 2.83M13 3.5c.73-.83 1.94-1.46 2.94-1.5.13 1.17-.34 2.35-1.04 3.19-.69.85-1.83 1.51-2.95 1.42-.15-1.15.41-2.35 1.05-3.11z"/>
              </svg>
              <span class="line-through">iOS (not supported)</span>
            </li>
          </ul>
          <p class="text-xs text-gray-600 mb-6">
            For iOS, use the standard AR view which uses Quick Look.
          </p>
          <button
            @click="$emit('close')"
            class="px-6 py-3 bg-white text-black rounded-full font-semibold hover:bg-gray-200 transition-colors"
          >
            Go Back
          </button>
        </div>
      </div>
    </Transition>
  </div>
</template>

<script setup>
import * as THREE from 'three'
import { OrbitControls } from 'three/examples/jsm/controls/OrbitControls.js'
import { GLTFLoader } from 'three/examples/jsm/loaders/GLTFLoader.js'

const props = defineProps({
  showroom: {
    type: Object,
    required: true
  }
})

const emit = defineEmits(['close'])

// Theme
const themeColor = computed(() => props.showroom?.company?.theme_color || '#6366f1')
const themeColorRgb = computed(() => {
  const hex = themeColor.value.replace('#', '')
  const r = parseInt(hex.substring(0, 2), 16)
  const g = parseInt(hex.substring(2, 4), 16)
  const b = parseInt(hex.substring(4, 6), 16)
  return `${r},${g},${b}`
})

// ... (previous imports)

// Refs
const canvasContainer = ref(null)
const arSession = ref(false)
const reticleVisible = ref(false)
const loadingModelId = ref(null)
const selectedModel = ref(null)
const pendingModel = ref(null)
const placedModels = ref([])
const xrNotSupported = ref(false)
const startingAR = ref(false)
const arError = ref(null)
const showARModelPicker = ref(false)
let lastModelSelectTime = 0

// Three.js Core
let camera, scene, renderer, controls
let controller
let reticle
let hitTestSource = null
let hitTestSourceRequested = false
let loader
let previewModel = null
let clock
let mixers = [] // Array to hold active AnimationMixers
let currentVariants = [] // Store variants for current model
const activeVariant = ref(null)
const availableVariants = ref([])


// Model cache for better performance
// Stores: { scene: THREE.Group, animations: THREE.AnimationClip[] }
const modelCache = new Map()

// Throttle for hit test updates
let lastHitTestTime = 0
const HIT_TEST_INTERVAL = 50 // ms between hit tests

onMounted(() => {
  initThree()
  checkXRSupport()
})

onBeforeUnmount(() => {
  cleanup()
})

async function checkXRSupport() {
  if (!navigator.xr) {
    xrNotSupported.value = true
    return
  }
  try {
    const supported = await navigator.xr.isSessionSupported('immersive-ar')
    xrNotSupported.value = !supported
  } catch (e) {
    xrNotSupported.value = true
  }
}

function cleanup() {
  if (renderer) {
    renderer.setAnimationLoop(null)
    renderer.dispose()
  }
  if (controls) {
    controls.dispose()
  }
  // Dispose all mixers
  mixers.forEach(mixer => mixer.stopAllAction())
  mixers = []
  
  window.removeEventListener('resize', onWindowResize)
}

function initThree() {
  const container = canvasContainer.value
  
  clock = new THREE.Clock() // Initialize clock for animations

  scene = new THREE.Scene()

  // Camera for preview mode
  camera = new THREE.PerspectiveCamera(60, window.innerWidth / window.innerHeight, 0.01, 100)
  camera.position.set(0, 1.5, 3)

  // Lighting - balanced for PBR materials
  const ambientLight = new THREE.AmbientLight(0xffffff, 1.5)
  scene.add(ambientLight)

  const hemisphereLight = new THREE.HemisphereLight(0xffffff, 0x888888, 1)
  hemisphereLight.position.set(0, 20, 0)
  scene.add(hemisphereLight)

  // Add directional light for metallic/PBR materials
  const directionalLight = new THREE.DirectionalLight(0xffffff, 1)
  directionalLight.position.set(5, 10, 5)
  scene.add(directionalLight)

  const directionalLight2 = new THREE.DirectionalLight(0xffffff, 0.5)
  directionalLight2.position.set(-5, 5, -5)
  scene.add(directionalLight2)

  // Ground plane for preview (subtle)
  const groundGeometry = new THREE.PlaneGeometry(10, 10)
  const groundMaterial = new THREE.MeshBasicMaterial({
    color: 0x111111,
    transparent: true,
    opacity: 0.2
  })
  const ground = new THREE.Mesh(groundGeometry, groundMaterial)
  ground.rotation.x = -Math.PI / 2
  ground.name = 'previewGround'
  scene.add(ground)

  // Renderer - optimized for AR performance
  renderer = new THREE.WebGLRenderer({
    antialias: false,
    alpha: true,
    powerPreference: 'high-performance',
    precision: 'mediump' // Use medium precision for better performance
  })
  renderer.setPixelRatio(1)
  renderer.setSize(window.innerWidth, window.innerHeight)
  renderer.shadowMap.enabled = false
  renderer.xr.enabled = true
  renderer.setClearColor(0x000000, 0)

  // Fix color/texture encoding
  renderer.outputColorSpace = THREE.SRGBColorSpace
  renderer.toneMapping = THREE.ACESFilmicToneMapping
  renderer.toneMappingExposure = 1

  // Create environment map for metallic/PBR materials
  const pmremGenerator = new THREE.PMREMGenerator(renderer)
  const envScene = new THREE.Scene()
  envScene.background = new THREE.Color(0xcccccc)

  // Add some colored lights to the env scene for better reflections
  const envLight1 = new THREE.PointLight(0xffffff, 100)
  envLight1.position.set(10, 10, 10)
  envScene.add(envLight1)
  const envLight2 = new THREE.PointLight(0xffffff, 50)
  envLight2.position.set(-10, 5, -10)
  envScene.add(envLight2)

  scene.environment = pmremGenerator.fromScene(envScene).texture
  pmremGenerator.dispose()

  // Ensure canvas is properly styled for AR
  renderer.domElement.style.position = 'absolute'
  renderer.domElement.style.top = '0'
  renderer.domElement.style.left = '0'
  renderer.domElement.style.width = '100%'
  renderer.domElement.style.height = '100%'

  container.appendChild(renderer.domElement)

  // OrbitControls for preview
  controls = new OrbitControls(camera, renderer.domElement)
  controls.enableDamping = true
  controls.dampingFactor = 0.05
  controls.minDistance = 1
  controls.maxDistance = 10
  controls.target.set(0, 0.5, 0)
  controls.update()

  // GLTF Loader
  loader = new GLTFLoader()

  // Reticle for AR
  const themeHex = parseInt(themeColor.value.replace('#', ''), 16)
  reticle = new THREE.Mesh(
    new THREE.RingGeometry(0.12, 0.15, 32).rotateX(-Math.PI / 2),
    new THREE.MeshBasicMaterial({ color: themeHex })
  )
  reticle.matrixAutoUpdate = false
  reticle.visible = false
  scene.add(reticle)

  // Start preview render loop
  renderer.setAnimationLoop(renderPreview)

  // Resize Handler
  window.addEventListener('resize', onWindowResize)
}

function renderPreview() {
  const delta = clock.getDelta()
  
  // Update animations
  if (mixers.length > 0) {
    mixers.forEach(mixer => mixer.update(delta))
  }

  if (controls) {
    controls.update()
  }
  renderer.render(scene, camera)
}

async function startAR() {
  if (!selectedModel.value || startingAR.value) return

  // Check if XR is supported
  if (!navigator.xr) {
    console.error('WebXR not supported')
    xrNotSupported.value = true
    return
  }

  startingAR.value = true
  arError.value = null

  // Get our overlay element
  const overlayElement = document.getElementById('ar-overlay')

  try {
    // Request AR session with dom-overlay
    const sessionInit = {
      requiredFeatures: ['hit-test'],
      optionalFeatures: ['local-floor', 'dom-overlay']
    }

    // Add dom-overlay if element exists
    if (overlayElement) {
      sessionInit.domOverlay = { root: overlayElement }
    }

    const session = await navigator.xr.requestSession('immersive-ar', sessionInit)

    // Make everything transparent for AR camera feed
    document.body.style.background = 'transparent'
    document.documentElement.style.background = 'transparent'

    // Disable orbit controls in AR
    if (controls) {
      controls.enabled = false
    }

    // Remove preview elements
    const ground = scene.getObjectByName('previewGround')
    if (ground) ground.visible = false
    
    // Clean up preview mixer and model
    if (previewModel) {
      scene.remove(previewModel)
      previewModel = null
    }
    // Clear preview mixers
    mixers.forEach(m => m.stopAllAction())
    mixers = []

    // Setup AR controller
    controller = renderer.xr.getController(0)
    controller.addEventListener('select', onSelect)
    scene.add(controller)

    // Set the session on the renderer
    await renderer.xr.setSession(session)

    // Update state
    arSession.value = true
    startingAR.value = false
    pendingModel.value = selectedModel.value
    loadPendingModel()

    // Start AR render loop
    renderer.setAnimationLoop(renderAR)

    // Listen for session end
    session.addEventListener('end', () => {
      arSession.value = false
      pendingModel.value = null
      reticleVisible.value = false
      hitTestSource = null
      hitTestSourceRequested = false
      showARModelPicker.value = false

      // Cleanup AR mixers
      mixers.forEach(m => m.stopAllAction())
      mixers = []
      placedModels.value = [] // Reset placed models refs (meshes are removed in clearScene logic or handled here if we wanted persistence)
      
      // Clean up ghost mesh
      if (ghostMesh) {
        scene.remove(ghostMesh)
        ghostMesh = null
      }

      // Restore body background
      document.body.style.background = ''
      document.documentElement.style.background = ''

      // Restore preview mode
      if (controls) controls.enabled = true
      const ground = scene.getObjectByName('previewGround')
      if (ground) ground.visible = true

      renderer.setAnimationLoop(renderPreview)
    })

  } catch (error) {
    console.error('Failed to start AR session:', error)
    startingAR.value = false

    // Restore body background on error
    document.body.style.background = ''
    document.documentElement.style.background = ''

    // Show error to user
    if (error.name === 'NotSupportedError') {
      xrNotSupported.value = true
    } else {
      arError.value = error.message || 'Failed to start AR session'
    }
  }
}

let ghostMesh = null

function loadPendingModel() {
  if (!pendingModel.value) return

  const modelPath = `/storage/${pendingModel.value.file_path}`
  loadingModelId.value = pendingModel.value.id

  // Check cache first
  if (modelCache.has(modelPath)) {
    const cached = modelCache.get(modelPath)
    // For ghost, we just need the scene geometry
    // For ghost, we just need the scene geometry
    createGhostFromScene(cached.scene.clone())
    availableVariants.value = cached.variants || []
    activeVariant.value = cached.variants && cached.variants.length > 0 ? cached.variants[0] : null
    
    // Apply default/first variant to ghost for preview
     if (activeVariant.value) {
         // Note: createGhostFromScene clones materials, so we need to be careful.
         // Actually, ghost logic overrides materials with transparency. 
         // But "applyVariant" switches geometry/materials.
         // For ghost, we just want shape. Colors come from variants? 
         // Ghost overrides albedo anyway. So maybe we don't care about variant on ghost for COLOR, 
         // but if variant changes GEOMETRY (different mesh), we do. 
         // "KHR_materials_variants" only changes material. So ghost shape is fine.
    }
    
    loadingModelId.value = null
    return
  }

  loader.load(
    modelPath,
    (gltf) => {
      // Cache the scene AND animations
      // Cache the scene AND animations AND variants
      const variants = extractVariants(gltf.scene)
      modelCache.set(modelPath, {
        scene: gltf.scene.clone(),
        animations: gltf.animations || [],
        variants: variants
      })
      availableVariants.value = variants
      activeVariant.value = variants.length > 0 ? variants[0] : null
      
      createGhostFromScene(gltf.scene)
      
      // Apply default variant if any
      if (activeVariant.value) {
        applyVariant(gltf.scene, activeVariant.value)
      }
      
      loadingModelId.value = null
    },
    undefined,
    (error) => {
      console.error('Error loading model:', error)
      loadingModelId.value = null
    }
  )
}

function createGhostFromScene(sceneObj) {
  ghostMesh = sceneObj

  // Make ghost semi-transparent while keeping textures
  ghostMesh.traverse((child) => {
    if (child.isMesh) {
      // Clone material to avoid affecting cached version
      if (Array.isArray(child.material)) {
        child.material = child.material.map(m => {
          const cloned = m.clone()
          cloned.transparent = true
          cloned.opacity = 0.5
          cloned.depthWrite = false
          return cloned
        })
      } else if (child.material) {
        child.material = child.material.clone()
        child.material.transparent = true
        child.material.opacity = 0.5
        child.material.depthWrite = false
      }
    }
  })

  ghostMesh.visible = false
  scene.add(ghostMesh)
}

function onSelect() {
  // This is called by XR controller - may not work with dom-overlay
  placeModel()
}

function placeModel() {
  if (!reticle.visible || !pendingModel.value || !ghostMesh) return

  // Prevent accidental placement right after selecting a model (500ms delay)
  if (Date.now() - lastModelSelectTime < 500) return

  // Store position from ghost before removing it
  const position = ghostMesh.position.clone()
  const quaternion = ghostMesh.quaternion.clone()
  const scale = ghostMesh.scale.clone()
  const modelToPlace = pendingModel.value
  const modelPath = `/storage/${modelToPlace.file_path}`

  // Remove ghost
  scene.remove(ghostMesh)
  ghostMesh = null
  pendingModel.value = null

  // Use cached model if available
  if (modelCache.has(modelPath)) {
    const cached = modelCache.get(modelPath)
    const placedMesh = cached.scene.clone()
    placedMesh.position.copy(position)
    placedMesh.quaternion.copy(quaternion)
    placedMesh.scale.copy(scale)
    
    // Apply selected variant
    if (activeVariant.value) {
      applyVariant(placedMesh, activeVariant.value)
    }
    
    scene.add(placedMesh)
    
    // Handle Animation
    let mixer = null
    if (cached.animations && cached.animations.length > 0) {
        mixer = new THREE.AnimationMixer(placedMesh)
        mixer.clipAction(cached.animations[0]).play()
        mixers.push(mixer)
    }

    placedModels.value.push({
      id: modelToPlace.id,
      name: modelToPlace.name,
      mesh: placedMesh,
      mixer: mixer
    })
    return
  }

  // Load fresh if not cached (fallback, though loadPendingModel should have cached it)
  loader.load(
    modelPath,
    (gltf) => {
      // Cache it
      const variants = extractVariants(gltf.scene)
      modelCache.set(modelPath, {
        scene: gltf.scene.clone(),
        animations: gltf.animations || [],
        variants: variants
      })
      
      // We found variants, ensure state is sync if this was the loading call
      if (pendingModel.value && pendingModel.value.id === modelToPlace.id) {
         availableVariants.value = variants
         if (!activeVariant.value && variants.length > 0) activeVariant.value = variants[0]
      }

      const placedMesh = gltf.scene
      placedMesh.position.copy(position)
      placedMesh.quaternion.copy(quaternion)
      placedMesh.scale.copy(scale)

      scene.add(placedMesh)
      
      // Apply selected variant
      if (activeVariant.value) {
        applyVariant(placedMesh, activeVariant.value)
      }

      // Handle Animation
      let mixer = null
      if (gltf.animations && gltf.animations.length > 0) {
        mixer = new THREE.AnimationMixer(placedMesh)
        mixer.clipAction(gltf.animations[0]).play()
        mixers.push(mixer)
      }

      placedModels.value.push({
        id: modelToPlace.id,
        name: modelToPlace.name,
        mesh: placedMesh,
        mixer: mixer
      })
    },
    undefined,
    (error) => {
      console.error('Error placing model:', error)
    }
  )
}

function openModelSelection() {
  // In AR mode, allow selecting another model to place
  // The carousel is always visible, so just reset pending state
  pendingModel.value = null
}

function exitAR() {
  const session = renderer.xr.getSession()
  if (session) {
    session.end()
  }
}

function clearScene() {
  // Get all objects to remove (excluding reticle, lights, ground, ghost)
  const objectsToRemove = []

  scene.traverse((child) => {
    // Keep: reticle, lights, ground, camera, ghost
    if (child === reticle) return
    if (child === ghostMesh) return
    if (child.isLight) return
    if (child.name === 'previewGround') return
    if (child === scene) return
    if (child === camera) return

    // If it's a group/mesh that was placed, mark for removal
    if (child.parent === scene && child.type === 'Group') {
      objectsToRemove.push(child)
    }
  })

  // Remove and dispose
  objectsToRemove.forEach(obj => {
    scene.remove(obj)
    // Dispose geometry and materials to free memory
    obj.traverse((child) => {
      if (child.isMesh) {
        if (child.geometry) child.geometry.dispose()
        if (child.material) {
          if (Array.isArray(child.material)) {
            child.material.forEach(m => m.dispose())
          } else {
            child.material.dispose()
          }
        }
      }
    })
  })
  
  // Clear mixers
  mixers.forEach(m => m.stopAllAction())
  mixers = []

  placedModels.value = []
}

function selectModelInAR(model) {
  showARModelPicker.value = false

  // Record time to prevent accidental immediate placement
  lastModelSelectTime = Date.now()

  // Remove current ghost if exists
  if (ghostMesh) {
    scene.remove(ghostMesh)
    ghostMesh = null
  }

  pendingModel.value = model
  loadPendingModel()
}

function selectModelForPlacement(model) {
  selectedModel.value = model

  // If in AR mode, set as pending and load it
  if (arSession.value) {
    // Remove current ghost if exists
    if (ghostMesh) {
      scene.remove(ghostMesh)
      ghostMesh = null
    }
    pendingModel.value = model
    loadPendingModel()
  } else {
    // Preview mode: show model in 3D scene
    loadPreviewModel(model)
  }
}

function loadPreviewModel(model) {
  // Remove existing preview model
  if (previewModel) {
    scene.remove(previewModel)
    previewModel = null
  }
  
  // Clear any existing preview mixer
  mixers.forEach(m => m.stopAllAction())
  mixers = []

  loadingModelId.value = model.id

  loader.load(
    `/storage/${model.file_path}`,
    (gltf) => {
      previewModel = gltf.scene

      // Center and scale model
      const box = new THREE.Box3().setFromObject(previewModel)
      const center = box.getCenter(new THREE.Vector3())
      const size = box.getSize(new THREE.Vector3())

      const maxDim = Math.max(size.x, size.y, size.z)
      const scale = 1.5 / maxDim
      previewModel.scale.setScalar(scale)

      previewModel.position.x = -center.x * scale
      previewModel.position.y = -box.min.y * scale
      previewModel.position.z = -center.z * scale

      scene.add(previewModel)
      
      // Handle Animation
      if (gltf.animations && gltf.animations.length > 0) {
          const mixer = new THREE.AnimationMixer(previewModel)
          mixer.clipAction(gltf.animations[0]).play()
          mixers.push(mixer)
      }
      
      // Handle Variants for Preview
      const variants = extractVariants(previewModel)
      availableVariants.value = variants
      activeVariant.value = variants.length > 0 ? variants[0] : null
      if (activeVariant.value) {
        applyVariant(previewModel, activeVariant.value)
      }

      loadingModelId.value = null
    },
    undefined,
    (error) => {
      console.error('Error loading preview model:', error)
      loadingModelId.value = null
    }
  )
}

function renderAR(timestamp, frame) {
  const delta = clock.getDelta()
  
  // Update animations
  if (mixers.length > 0) {
    mixers.forEach(mixer => mixer.update(delta))
  }

  if (frame) {
    const session = renderer.xr.getSession()

    // Request hit test source once
    if (!hitTestSourceRequested) {
      session.requestReferenceSpace('viewer').then((refSpace) => {
        session.requestHitTestSource({ space: refSpace }).then((source) => {
          hitTestSource = source
        })
      })
      hitTestSourceRequested = true
    }

    // Throttle hit test processing for performance
    const now = timestamp || performance.now()
    if (hitTestSource && now - lastHitTestTime > HIT_TEST_INTERVAL) {
      lastHitTestTime = now

      const referenceSpace = renderer.xr.getReferenceSpace()
      const hitTestResults = frame.getHitTestResults(hitTestSource)
      const hasHit = hitTestResults.length > 0

      if (hasHit) {
        const hit = hitTestResults[0]
        reticle.visible = true
        reticle.matrix.fromArray(hit.getPose(referenceSpace).transform.matrix)

        // Update ghost position
        if (ghostMesh) {
          ghostMesh.visible = true
          ghostMesh.position.setFromMatrixPosition(reticle.matrix)
        }
      } else {
        reticle.visible = false
        if (ghostMesh) ghostMesh.visible = false
      }

      // Only update Vue ref when value changes
      if (reticleVisible.value !== hasHit) {
        reticleVisible.value = hasHit
      }
    }
  }

  renderer.render(scene, camera)
}

function onWindowResize() {
  camera.aspect = window.innerWidth / window.innerHeight
  camera.updateProjectionMatrix()
  renderer.setSize(window.innerWidth, window.innerHeight)
}

function handleClose() {
  cleanup()
  emit('close')
}

function getPlacedCount(modelId) {
  return placedModels.value.filter(m => m.id === modelId).length
}

const getModelImage = (model) => {
  if (model.images && model.images.length > 0) {
    const thumbnail = model.images.find(img => img.is_thumbnail)
    return thumbnail ? `/storage/${thumbnail.file_path}` : `/storage/${model.images[0].file_path}`
  }
  return null
}

// Variant Handling Logic
function extractVariants(scene) {
  const variants = new Set()
  scene.traverse((object) => {
    if (object.userData && object.userData.variantMaterials) {
      // variantMaterials is a Map in newer Three.js GLTFLoader
      if (object.userData.variantMaterials instanceof Map) {
         for (const [name] of object.userData.variantMaterials) {
          variants.add(name)
        }
      } 
      // Fallback for older object structure if Map is not used directly (rare but possible in some custom loaders)
      else if (typeof object.userData.variantMaterials === 'object') {
         Object.keys(object.userData.variantMaterials).forEach(name => variants.add(name))
      }
    }
  })
  return Array.from(variants)
}

function applyVariant(scene, variantName) {
  scene.traverse((object) => {
    if (object.isMesh && object.userData && object.userData.variantMaterials) {
      let material = null
      
      if (object.userData.variantMaterials instanceof Map) {
        material = object.userData.variantMaterials.get(variantName)
      } else {
         material = object.userData.variantMaterials[variantName]
      }

      if (material) {
        // If the object was already cloned, ensure we don't break widely shared materials unnecessarily, 
        // but here we want to SWAP the material reference.
        object.material = material
      }
    }
  })
}

function setVariant(name) {
  activeVariant.value = name
  
  // Update Preview Model
  if (previewModel) {
    applyVariant(previewModel, name)
  }
  
  // Update Pending Ghost (if we weren't overriding materials for ghost)
  // Since ghost overrides materials for transparency, changing variant (which is just material swap) won't show color.
  // HOWEVER, we should store this selection so when we PLACE it, it has the right variant.
}

const getVariantColor = (name) => {
  const lower = name.toLowerCase()
  if (lower.includes('red') || lower.includes('rouge')) return '#ef4444'
  if (lower.includes('blue') || lower.includes('bleu')) return '#3b82f6'
  if (lower.includes('green') || lower.includes('vert')) return '#22c55e'
  if (lower.includes('black') || lower.includes('noir')) return '#171717'
  if (lower.includes('white') || lower.includes('blanc')) return '#f8fafc'
  if (lower.includes('yellow') || lower.includes('jaune')) return '#eab308'
  if (lower.includes('wood') || lower.includes('bois')) return '#a97142'
  if (lower.includes('metal') || lower.includes('acier')) return '#9ca3af'
  if (lower.includes('leather') || lower.includes('cuir')) return '#78350f'
  return null
}

</script>

<style scoped>
.no-scrollbar::-webkit-scrollbar {
  display: none;
}
.no-scrollbar {
  -ms-overflow-style: none;
  scrollbar-width: none;
}

.safe-area-bottom {
  padding-bottom: max(1.5rem, env(safe-area-inset-bottom));
}

/* Transitions */
.fade-enter-active,
.fade-leave-active {
  transition: opacity 0.3s ease;
}
.fade-enter-from,
.fade-leave-to {
  opacity: 0;
}

.slide-up-enter-active,
.slide-up-leave-active {
  transition: all 0.3s ease;
}
.slide-up-enter-from,
.slide-up-leave-to {
  opacity: 0;
  transform: translateY(10px);
}

.scale-enter-active,
.scale-leave-active {
  transition: all 0.2s ease;
}
.scale-enter-from,
.scale-leave-to {
  opacity: 0;
  transform: scale(0.8);
}
</style>
