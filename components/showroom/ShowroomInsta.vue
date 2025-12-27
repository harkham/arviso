<template>
  <div class="bg-black text-white min-h-screen font-sans" :style="{ '--theme-color': themeColor }">
    <!-- Max width container to look like mobile app -->
    <div class="max-w-xl mx-auto min-h-screen bg-black relative shadow-2xl border-x border-neutral-800">

      <!-- Instagram-style Header -->
      <header class="sticky top-0 z-30 bg-black/95 backdrop-blur-md border-b border-neutral-800 px-4 py-3">
        <div class="flex justify-between items-center">
          <h1 class="font-['Billabong',cursive] text-3xl tracking-wide select-none">
            {{ showroom.company.name }}
          </h1>
          <div class="flex items-center gap-5">
            <button
              class="hover:scale-110 transition-transform active:scale-95"
              @click="showContactForm = true"
              aria-label="Send message"
            >
              <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6">
                <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75" />
              </svg>
            </button>
          </div>
        </div>
      </header>

      <!-- Profile Section -->
      <section class="px-4 py-5 border-b border-neutral-800">
        <!-- Profile Header -->
        <div class="flex items-start gap-5 mb-5">
          <!-- Profile Picture -->
          <div class="flex-shrink-0">
            <div class="w-20 h-20 sm:w-24 sm:h-24 rounded-full p-[2.5px] bg-gradient-to-tr from-yellow-400 via-red-500 to-purple-600">
              <div class="w-full h-full rounded-full border-[3px] border-black overflow-hidden bg-neutral-800">
                <img
                  v-if="showroom.company.logo"
                  :src="`/storage/${showroom.company.logo}`"
                  :alt="`${showroom.company.name} logo`"
                  class="w-full h-full object-cover"
                />
                <div v-else class="w-full h-full flex items-center justify-center text-2xl sm:text-3xl font-bold text-neutral-500">
                  {{ showroom.company.name.charAt(0).toUpperCase() }}
                </div>
              </div>
            </div>
          </div>

          <!-- Stats -->
          <div class="flex-1 flex justify-around text-center pt-2">
            <div class="flex flex-col">
              <span class="font-bold text-base sm:text-lg">{{ filteredModels.length }}</span>
              <span class="text-xs sm:text-sm text-neutral-400">Products</span>
            </div>
            <div class="flex flex-col" v-if="showFollowerStats">
              <span class="font-bold text-base sm:text-lg">{{ followerCount }}</span>
              <span class="text-xs sm:text-sm text-neutral-400">Followers</span>
            </div>
            <div class="flex flex-col" v-if="showFollowerStats">
              <span class="font-bold text-base sm:text-lg">{{ followingCount }}</span>
              <span class="text-xs sm:text-sm text-neutral-400">Following</span>
            </div>
          </div>
        </div>

        <!-- Company Info -->
        <div class="space-y-2">
          <h2 class="font-semibold text-sm">{{ showroom.company.name }}</h2>
          <p v-if="showroom.company.description" class="text-sm text-neutral-300 leading-relaxed whitespace-pre-wrap">
            {{ showroom.company.description }}
          </p>
          <a
            v-if="showroom.company.website"
            :href="showroom.company.website"
            target="_blank"
            rel="noopener noreferrer"
            class="text-sm text-blue-400 hover:text-blue-300 transition-colors inline-flex items-center gap-1"
          >
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-4 h-4">
              <path stroke-linecap="round" stroke-linejoin="round" d="M13.19 8.688a4.5 4.5 0 011.242 7.244l-4.5 4.5a4.5 4.5 0 01-6.364-6.364l1.757-1.757m13.35-.622l1.757-1.757a4.5 4.5 0 00-6.364-6.364l-4.5 4.5a4.5 4.5 0 001.242 7.244" />
            </svg>
            {{ formatWebsiteUrl(showroom.company.website) }}
          </a>
        </div>

        <!-- Action Buttons -->
        <div class="flex gap-2 mt-4">
          <button
            class="flex-1 py-2 bg-neutral-800 hover:bg-neutral-700 rounded-lg text-sm font-semibold transition-colors active:scale-95"
            @click="showContactForm = true"
          >
            Message
          </button>
          <button
            class="flex-1 py-2 bg-neutral-800 hover:bg-neutral-700 rounded-lg text-sm font-semibold transition-colors active:scale-95"
            @click="showContactForm = true"
          >
            Contact
          </button>
        </div>
      </section>

      <!-- Category Highlights (Stories) -->
      <section class="border-b border-neutral-800">
        <div class="flex gap-4 overflow-x-auto px-4 py-4 scrollbar-hide">
          <!-- All Categories -->
          <button
            class="flex flex-col items-center gap-2 flex-shrink-0 min-w-[68px] group"
            @click="selectedCategory = null"
          >
            <div
              class="w-16 h-16 sm:w-[68px] sm:h-[68px] rounded-full p-[2.5px] transition-all"
              :class="!selectedCategory
                ? 'bg-gradient-to-tr from-yellow-400 via-red-500 to-purple-600'
                : 'bg-neutral-700 group-hover:bg-neutral-600'"
            >
              <div class="w-full h-full rounded-full border-[3px] border-black bg-neutral-900 flex items-center justify-center">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-6 h-6">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 016 3.75h2.25A2.25 2.25 0 0110.5 6v2.25a2.25 2.25 0 01-2.25 2.25H6a2.25 2.25 0 01-2.25-2.25V6zM3.75 15.75A2.25 2.25 0 016 13.5h2.25a2.25 2.25 0 012.25 2.25V18a2.25 2.25 0 01-2.25 2.25H6A2.25 2.25 0 013.75 18v-2.25zM13.5 6a2.25 2.25 0 012.25-2.25H18A2.25 2.25 0 0120.25 6v2.25A2.25 2.25 0 0118 10.5h-2.25a2.25 2.25 0 01-2.25-2.25V6zM13.5 15.75a2.25 2.25 0 012.25-2.25H18a2.25 2.25 0 012.25 2.25V18A2.25 2.25 0 0118 20.25h-2.25A2.25 2.25 0 0113.5 18v-2.25z" />
                </svg>
              </div>
            </div>
            <span class="text-xs text-neutral-300 font-medium max-w-[68px] truncate">All</span>
          </button>

          <!-- Individual Categories -->
          <button
            v-for="cat in categories"
            :key="cat"
            class="flex flex-col items-center gap-2 flex-shrink-0 min-w-[68px] group"
            @click="selectedCategory = cat"
          >
            <div
              class="w-16 h-16 sm:w-[68px] sm:h-[68px] rounded-full p-[2.5px] transition-all"
              :class="selectedCategory === cat
                ? 'bg-gradient-to-tr from-yellow-400 via-red-500 to-purple-600'
                : 'bg-neutral-800 group-hover:bg-neutral-700'"
            >
              <div class="w-full h-full rounded-full border-[3px] border-black bg-neutral-900 flex items-center justify-center">
                <span class="font-bold text-xs uppercase tracking-wide">
                  {{ getCategoryInitials(cat) }}
                </span>
              </div>
            </div>
            <span class="text-xs text-neutral-300 max-w-[68px] truncate">{{ cat }}</span>
          </button>
        </div>
      </section>

      <!-- Product Grid (Instagram Posts Style) -->
      <section class="pb-20">
        <div class="grid grid-cols-3 gap-[1px] bg-neutral-800">
          <div
            v-for="model in filteredModels"
            :key="model.id"
            class="aspect-square bg-black relative cursor-pointer group overflow-hidden"
            @click="openDetail(model)"
          >
            <!-- Product Thumbnail -->
            <div class="w-full h-full bg-neutral-900">
              <img
                v-if="getThumbnailImage(model)"
                :src="getThumbnailImage(model)"
                :alt="model.name"
                class="w-full h-full object-cover transition-transform group-hover:scale-105"
                loading="lazy"
              />
              <ClientOnly v-else>
                <model-viewer
                  :src="`/storage/${model.file_path}`"
                  disable-zoom
                  auto-rotate
                  interaction-prompt="none"
                  class="w-full h-full pointer-events-none"
                ></model-viewer>
              </ClientOnly>
            </div>

            <!-- Hover Overlay -->
            <div class="absolute inset-0 bg-black/50 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity duration-200">
              <div class="flex gap-6 text-white">
                <span class="flex items-center gap-2 font-semibold">
                  <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-6 h-6">
                    <path d="M11.645 20.91l-.007-.003-.022-.012a15.247 15.247 0 01-.383-.218 25.18 25.18 0 01-4.244-3.17C4.688 15.36 2.25 12.174 2.25 8.25 2.25 5.322 4.714 3 7.688 3A5.5 5.5 0 0112 5.052 5.5 5.5 0 0116.313 3c2.973 0 5.437 2.322 5.437 5.25 0 3.925-2.438 7.111-4.739 9.256a25.175 25.175 0 01-4.244 3.17 15.247 15.247 0 01-.383.219l-.022.012-.007.003-.003.001a.752.752 0 01-.704 0l-.003-.001z" />
                  </svg>
                </span>
                <span class="flex items-center gap-2 font-semibold">
                  <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-6 h-6">
                    <path fill-rule="evenodd" d="M4.848 2.771A49.144 49.144 0 0112 2.25c2.43 0 4.817.178 7.152.52 1.978.292 3.348 2.024 3.348 3.97v6.02c0 1.946-1.37 3.678-3.348 3.97a48.901 48.901 0 01-3.476.383.39.39 0 00-.297.17l-2.755 4.133a.75.75 0 01-1.248 0l-2.755-4.133a.39.39 0 00-.297-.17 48.9 48.9 0 01-3.476-.384c-1.978-.29-3.348-2.024-3.348-3.97V6.741c0-1.946 1.37-3.68 3.348-3.97z" clip-rule="evenodd" />
                  </svg>
                </span>
              </div>
            </div>

            <!-- Multiple Images Indicator -->
            <div
              v-if="model.images && model.images.length > 1"
              class="absolute top-2 right-2 drop-shadow-lg"
            >
              <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-5 h-5 text-white">
                <path fill-rule="evenodd" d="M1.5 6a2.25 2.25 0 012.25-2.25h16.5A2.25 2.25 0 0122.5 6v12a2.25 2.25 0 01-2.25 2.25H3.75A2.25 2.25 0 011.5 18V6zM3 16.06V18c0 .414.336.75.75.75h16.5A.75.75 0 0021 18v-1.94l-2.69-2.689a1.5 1.5 0 00-2.12 0l-.88.879.97.97a.75.75 0 11-1.06 1.06l-5.16-5.159a1.5 1.5 0 00-2.12 0L3 16.061zm10.125-7.81a1.125 1.125 0 112.25 0 1.125 1.125 0 01-2.25 0z" clip-rule="evenodd" />
              </svg>
            </div>
          </div>
        </div>

        <!-- Empty State -->
        <div v-if="filteredModels.length === 0" class="py-20 px-4 text-center">
          <div class="w-20 h-20 mx-auto mb-4 rounded-full border-4 border-neutral-800 flex items-center justify-center">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-10 h-10 text-neutral-600">
              <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 001.5-1.5V6a1.5 1.5 0 00-1.5-1.5H3.75A1.5 1.5 0 002.25 6v12a1.5 1.5 0 001.5 1.5zm10.5-11.25h.008v.008h-.008V8.25zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z" />
            </svg>
          </div>
          <h3 class="text-lg font-semibold mb-2">No Products Yet</h3>
          <p class="text-sm text-neutral-400">Products will appear here when available.</p>
        </div>
      </section>

      <!-- Post Detail Modal -->
      <Teleport to="body">
        <Transition name="modal">
          <div
            v-if="selectedModel"
            class="fixed inset-0 bg-black/95 z-50 flex items-center justify-center"
            @click.self="closeModal"
          >
            <div class="w-full h-full md:h-auto md:max-w-5xl md:max-h-[90vh] bg-black md:rounded-xl overflow-hidden flex flex-col md:flex-row md:shadow-2xl md:border md:border-neutral-800">

              <!-- Media Section -->
              <div class="w-full md:w-[60%] bg-black flex-shrink-0 relative flex items-center justify-center md:border-r md:border-neutral-800">
                <div class="w-full h-[50vh] md:h-[90vh] relative">
                  <!-- Carousel -->
                  <div class="absolute inset-0 flex items-center justify-center bg-black">
                    <div
                      v-for="(item, idx) in mediaList"
                      :key="idx"
                      class="absolute inset-0 transition-opacity duration-300 flex items-center justify-center"
                      :class="currentSlide === idx ? 'opacity-100 z-10' : 'opacity-0 z-0'"
                    >
                      <!-- Image Slide -->
                      <img
                        v-if="item.type === 'image'"
                        :src="item.url"
                        :alt="selectedModel.name"
                        class="w-full h-full object-contain"
                      />

                      <!-- 3D Model Slide -->
                      <ClientOnly v-else-if="item.type === '3d'">
                        <model-viewer
                          :src="`/storage/${selectedModel.file_path}`"
                          ar
                          ar-modes="webxr scene-viewer quick-look"
                          camera-controls
                          auto-rotate
                          class="w-full h-full"
                          :data-model-id="selectedModel.id"
                        >
                          <button
                            slot="ar-button"
                            @click="trackAR(selectedModel.id)"
                            class="absolute bottom-6 left-1/2 -translate-x-1/2 px-5 py-2.5 bg-white text-black rounded-full font-bold text-sm shadow-xl flex items-center gap-2 z-20 hover:scale-105 transition-transform active:scale-95"
                          >
                            <IconAR class="w-5 h-5" :style="{ color: 'var(--theme-color)' }" />
                            View in AR
                          </button>
                        </model-viewer>
                      </ClientOnly>
                    </div>
                  </div>

                  <!-- Carousel Controls -->
                  <template v-if="mediaList.length > 1">
                    <button
                      class="absolute left-3 top-1/2 -translate-y-1/2 bg-white/90 hover:bg-white rounded-full p-2 text-black z-20 shadow-lg transition-all active:scale-95"
                      @click.stop="prevSlide"
                      aria-label="Previous slide"
                    >
                      <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="3" stroke="currentColor" class="w-4 h-4">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5" />
                      </svg>
                    </button>
                    <button
                      class="absolute right-3 top-1/2 -translate-y-1/2 bg-white/90 hover:bg-white rounded-full p-2 text-black z-20 shadow-lg transition-all active:scale-95"
                      @click.stop="nextSlide"
                      aria-label="Next slide"
                    >
                      <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="3" stroke="currentColor" class="w-4 h-4">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" />
                      </svg>
                    </button>

                    <!-- Slide Indicators -->
                    <div class="absolute bottom-4 left-0 right-0 flex justify-center gap-1.5 z-20">
                      <div
                        v-for="(item, idx) in mediaList"
                        :key="idx"
                        class="w-1.5 h-1.5 rounded-full transition-all duration-300"
                        :class="currentSlide === idx ? 'bg-blue-500 w-2 h-2' : 'bg-white/50'"
                      ></div>
                    </div>
                  </template>
                </div>
              </div>

              <!-- Details Section -->
              <div class="flex-1 flex flex-col bg-black h-[50vh] md:h-[90vh]">
                <!-- Header -->
                <div class="flex items-center justify-between px-4 py-3 border-b border-neutral-800 flex-shrink-0">
                  <div class="flex items-center gap-3">
                    <div class="w-8 h-8 rounded-full p-[1.5px] bg-gradient-to-tr from-yellow-400 via-red-500 to-purple-600 flex-shrink-0">
                      <div class="w-full h-full rounded-full border-2 border-black overflow-hidden bg-neutral-800">
                        <img
                          v-if="showroom.company.logo"
                          :src="`/storage/${showroom.company.logo}`"
                          :alt="`${showroom.company.name} logo`"
                          class="w-full h-full object-cover"
                        />
                      </div>
                    </div>
                    <span class="font-semibold text-sm">{{ showroom.company.name }}</span>
                  </div>
                  <button
                    class="text-neutral-400 hover:text-white transition-colors p-1"
                    @click="closeModal"
                    aria-label="Close"
                  >
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-6 h-6">
                      <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                  </button>
                </div>

                <!-- Description/Comments Area -->
                <div class="flex-1 overflow-y-auto p-4 space-y-4 scrollbar-thin scrollbar-thumb-neutral-800 scrollbar-track-transparent">
                  <!-- Product Description -->
                  <div class="flex gap-3">
                    <div class="w-8 h-8 rounded-full flex-shrink-0 overflow-hidden bg-neutral-800">
                      <img
                        v-if="showroom.company.logo"
                        :src="`/storage/${showroom.company.logo}`"
                        :alt="`${showroom.company.name} logo`"
                        class="w-full h-full object-cover"
                      />
                    </div>
                    <div class="flex-1">
                      <div class="text-sm">
                        <span class="font-semibold mr-2">{{ showroom.company.name }}</span>
                        <span class="text-neutral-300">{{ selectedModel.name }}</span>
                      </div>
                      <p v-if="selectedModel.description" class="text-sm text-neutral-400 mt-1">
                        {{ selectedModel.description }}
                      </p>
                      <div class="flex items-center gap-4 mt-2 text-xs text-neutral-500">
                        <span>{{ getRelativeTime() }}</span>
                      </div>
                    </div>
                  </div>
                </div>

                <!-- Action Bar -->
                <div class="border-t border-neutral-800 px-4 py-3 flex-shrink-0">
                  <div class="flex justify-between items-center mb-3">
                    <div class="flex gap-4">
                      <button
                        class="hover:text-neutral-400 transition-colors active:scale-110"
                        aria-label="Like"
                      >
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-7 h-7">
                          <path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z" />
                        </svg>
                      </button>
                      <button
                        class="hover:text-neutral-400 transition-colors active:scale-110"
                        aria-label="Comment"
                      >
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-7 h-7">
                          <path stroke-linecap="round" stroke-linejoin="round" d="M12 20.25c4.97 0 9-3.694 9-8.25s-4.03-8.25-9-8.25S3 7.444 3 12c0 2.104.859 4.023 2.273 5.48.432.447.74 1.04.586 1.641a4.483 4.483 0 01-.923 1.785A5.969 5.969 0 006 21c1.282 0 2.47-.402 3.445-1.087.81.22 1.668.337 2.555.337z" />
                        </svg>
                      </button>
                      <button
                        class="hover:text-neutral-400 transition-colors active:scale-110"
                        aria-label="Share"
                      >
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-7 h-7">
                          <path stroke-linecap="round" stroke-linejoin="round" d="M6 12L3.269 3.126A59.768 59.768 0 0121.485 12 59.77 59.77 0 013.27 20.876L5.999 12zm0 0h7.5" />
                        </svg>
                      </button>
                    </div>
                    <button
                      class="hover:text-neutral-400 transition-colors active:scale-110"
                      aria-label="Save"
                    >
                      <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-7 h-7">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17.593 3.322c1.1.128 1.907 1.077 1.907 2.185V21L12 17.25 4.5 21V5.507c0-1.108.806-2.057 1.907-2.185a48.507 48.507 0 0111.186 0z" />
                      </svg>
                    </button>
                  </div>
                  <div class="text-xs text-neutral-500 uppercase tracking-wide">
                    {{ getRelativeTime() }}
                  </div>
                </div>

                <!-- Comment Input -->
                <div class="border-t border-neutral-800 px-4 py-3 flex items-center gap-3 flex-shrink-0">
                  <button
                    class="text-2xl hover:scale-110 transition-transform"
                    aria-label="Emoji"
                  >
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6">
                      <path stroke-linecap="round" stroke-linejoin="round" d="M15.182 15.182a4.5 4.5 0 01-6.364 0M21 12a9 9 0 11-18 0 9 9 0 0118 0zM9.75 9.75c0 .414-.168.75-.375.75S9 10.164 9 9.75 9.168 9 9.375 9s.375.336.375.75zm-.375 0h.008v.015h-.008V9.75zm5.625 0c0 .414-.168.75-.375.75s-.375-.336-.375-.75.168-.75.375-.75.375.336.375.75zm-.375 0h.008v.015h-.008V9.75z" />
                    </svg>
                  </button>
                  <input
                    type="text"
                    placeholder="Add a comment..."
                    class="bg-transparent flex-1 outline-none text-sm placeholder:text-neutral-500"
                    @keypress.enter="handleCommentSubmit"
                  />
                  <button
                    class="text-blue-500 font-semibold text-sm hover:text-blue-400 transition-colors disabled:opacity-30"
                    disabled
                  >
                    Post
                  </button>
                </div>
              </div>
            </div>
          </div>
        </Transition>
      </Teleport>

      <!-- Contact Modal -->
      <Teleport to="body">
        <Transition name="modal">
          <div
            v-if="showContactForm"
            class="fixed inset-0 bg-black/85 z-[60] flex items-center justify-center p-4"
            @click.self="showContactForm = false"
          >
            <div class="bg-neutral-900 rounded-xl w-full max-w-sm border border-neutral-800 overflow-hidden shadow-2xl">
              <!-- Header -->
              <div class="px-6 py-4 border-b border-neutral-800">
                <h3 class="font-bold text-lg text-center">Send Message</h3>
              </div>

              <!-- Content -->
              <div class="p-6">
                <div class="flex items-center gap-3 mb-4">
                  <div class="w-12 h-12 rounded-full p-[2px] bg-gradient-to-tr from-yellow-400 via-red-500 to-purple-600">
                    <div class="w-full h-full rounded-full border-2 border-black overflow-hidden bg-neutral-800">
                      <img
                        v-if="showroom.company.logo"
                        :src="`/storage/${showroom.company.logo}`"
                        :alt="`${showroom.company.name} logo`"
                        class="w-full h-full object-cover"
                      />
                    </div>
                  </div>
                  <div>
                    <div class="font-semibold text-sm">{{ showroom.company.name }}</div>
                    <div class="text-xs text-neutral-400">Usually replies instantly</div>
                  </div>
                </div>

                <textarea
                  rows="4"
                  placeholder="Write your message..."
                  class="w-full bg-neutral-800 rounded-lg px-4 py-3 text-sm outline-none focus:ring-2 focus:ring-neutral-600 resize-none placeholder:text-neutral-500 transition-all"
                  v-model="contactMessage"
                ></textarea>
              </div>

              <!-- Actions -->
              <div class="px-6 pb-6 flex flex-col gap-2">
                <button
                  class="w-full bg-blue-500 hover:bg-blue-600 text-white rounded-lg py-3 font-semibold text-sm transition-colors active:scale-95"
                  @click="sendMessage"
                >
                  Send Message
                </button>
                <button
                  class="w-full text-sm text-neutral-400 hover:text-white transition-colors py-2"
                  @click="showContactForm = false"
                >
                  Cancel
                </button>
              </div>
            </div>
          </div>
        </Transition>
      </Teleport>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, computed } from 'vue'
import IconAR from '~/components/icons/IconAR.vue'
import { useTracking } from '~/composables/useTracking'

const props = defineProps<{
  showroom: any
  slug: string
}>()

// Theme
const themeColor = computed(() => props.showroom?.company?.theme_color || '#6366f1')

// State
const selectedCategory = ref<string | null>(null)
const selectedModel = ref<any>(null)
const showContactForm = ref(false)
const currentSlide = ref(0)
const contactMessage = ref('')

// Follower stats (optional)
const showFollowerStats = ref(false) // Set to true to enable
const followerCount = ref('10.5k')
const followingCount = ref('154')

// Models and Categories
const allModels = computed(() => props.showroom?.models || [])

const categories = computed(() => {
  const cats = new Set(
    allModels.value
      .map((m: any) => m.category)
      .filter(Boolean)
  )
  return Array.from(cats) as string[]
})

const filteredModels = computed(() => {
  if (!selectedCategory.value) return allModels.value
  return allModels.value.filter((m: any) => m.category === selectedCategory.value)
})

// Media carousel
const hasMedia = computed(() => {
  return selectedModel.value && (selectedModel.value.images?.length > 0)
})

const mediaList = computed(() => {
  if (!selectedModel.value) return []
  const list: Array<{type: 'image', url: string} | {type: '3d'}> = []

  if (selectedModel.value.images && selectedModel.value.images.length > 0) {
    selectedModel.value.images.forEach((img: any) => {
      const url = img.file_path.startsWith('http')
        ? img.url
        : `/storage/${img.file_path}`
      list.push({ type: 'image', url })
    })
  }

  // Always add 3D model as last slide
  list.push({ type: '3d' })
  return list
})

// Helper functions
const getThumbnailImage = (model: any) => {
  if (!model.images || model.images.length === 0) return undefined

  const thumbnail = model.images.find((i: any) => i.is_thumbnail)
  if (thumbnail) {
    return `/storage/${thumbnail.file_path}`
  }

  return `/storage/${model.images[0].file_path}`
}

const getCategoryInitials = (category: string) => {
  return category.substring(0, 2).toUpperCase()
}

const formatWebsiteUrl = (url: string) => {
  return url.replace(/^https?:\/\//, '').replace(/\/$/, '')
}

const getRelativeTime = () => {
  const times = ['2h', '5h', '1d', '3d', '1w']
  return times[Math.floor(Math.random() * times.length)]
}

// Actions
const openDetail = (model: any) => {
  selectedModel.value = model
  currentSlide.value = 0
  document.body.style.overflow = 'hidden'

  try {
    const { trackView } = useTracking()
    trackView(model.id)
  } catch (e) {}
}

const trackAR = (modelId: number) => {
  try {
    const { trackEvent } = useTracking()
    trackEvent('ar_activation', modelId)
  } catch (e) {}
}

const closeModal = () => {
  selectedModel.value = null
  currentSlide.value = 0
  document.body.style.overflow = ''
}

const nextSlide = () => {
  if (currentSlide.value < mediaList.value.length - 1) {
    currentSlide.value++
  } else {
    currentSlide.value = 0
  }
}

const prevSlide = () => {
  if (currentSlide.value > 0) {
    currentSlide.value--
  } else {
    currentSlide.value = mediaList.value.length - 1
  }
}

const sendMessage = () => {
  // Implement message sending logic here
  console.log('Sending message:', contactMessage.value)
  contactMessage.value = ''
  showContactForm.value = false
}

const handleCommentSubmit = (event: KeyboardEvent) => {
  const target = event.target as HTMLInputElement
  if (target.value.trim()) {
    // Implement comment submission logic here
    console.log('Comment submitted:', target.value)
    target.value = ''
  }
}




// Cleanup on unmount
import { onUnmounted } from 'vue'
onUnmounted(() => {
  document.body.style.overflow = ''
})
</script>

<style scoped>
/* Scrollbar Hide */
.scrollbar-hide {
  -ms-overflow-style: none;
  scrollbar-width: none;
}

.scrollbar-hide::-webkit-scrollbar {
  display: none;
}

/* Custom Scrollbar */
.scrollbar-thin {
  scrollbar-width: thin;
}

.scrollbar-thin::-webkit-scrollbar {
  width: 6px;
}

.scrollbar-thumb-neutral-800::-webkit-scrollbar-thumb {
  background-color: #262626;
  border-radius: 3px;
}

.scrollbar-track-transparent::-webkit-scrollbar-track {
  background-color: transparent;
}

/* Modal Transitions */
.modal-enter-active,
.modal-leave-active {
  transition: opacity 0.2s ease;
}

.modal-enter-from,
.modal-leave-to {
  opacity: 0;
}

/* Billabong Font (Instagram Logo Font) */
@import url('https://fonts.googleapis.com/css2?family=Satisfy&display=swap');

/* Use Satisfy as a fallback for Billabong */
.font-\[\'Billabong\'\,cursive\] {
  font-family: 'Satisfy', cursive;
  font-weight: 400;
}
</style>
