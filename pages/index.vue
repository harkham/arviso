<script setup lang="ts">
// i18n - using rt() to render messages from tm()
const { t, tm, rt } = useI18n()

// Feature carousel - merge translated text with static data (icons, colors)
const featuresData = [
  { icon: '📱', color: '#6366f1' },
  { icon: '🔄', color: '#14b8a6' },
  { icon: '🎨', color: '#8b5cf6' },
  { icon: '🌐', color: '#06b6d4' },
  { icon: '📊', color: '#10b981' },
  { icon: '📧', color: '#f59e0b' },
  { icon: '📁', color: '#ec4899' }
]

const features = computed(() => {
  const list = tm('home.featureList') as any[]
  return list.map((item, index) => ({
    title: rt(item.title),
    description: rt(item.description),
    ...featuresData[index]
  }))
})

const currentSlide = ref(0)
const autoSlide = ref<number | null>(null)

const nextSlide = () => {
  currentSlide.value = (currentSlide.value + 1) % features.value.length
}

const prevSlide = () => {
  currentSlide.value = (currentSlide.value - 1 + features.value.length) % features.value.length
}

onMounted(() => {
  autoSlide.value = setInterval(nextSlide, 4000) as unknown as number
})

onUnmounted(() => {
  if (autoSlide.value) clearInterval(autoSlide.value)
})

// Stats - from translations with rt()
const stats = computed(() => {
  const list = tm('home.stats') as any[]
  return list.map(item => ({
    value: rt(item.value),
    label: rt(item.label)
  }))
})

// Use Cases - merge translated text with static data (icons, colors)
const useCasesData = [
  { icon: '🛋️', color: '#6366f1' },
  { icon: '🏠', color: '#10b981' },
  { icon: '⚙️', color: '#f59e0b' },
  { icon: '👗', color: '#ec4899' }
]

const useCases = computed(() => {
  const list = tm('home.useCases.items') as any[]
  return list.map((item, index) => ({
    title: rt(item.title),
    description: rt(item.description),
    ...useCasesData[index]
  }))
})

// No Models - merge translated text with static data
const noModelsData = [
  { icon: '📱', color: '#3b82f6' },
  { icon: '🎨', color: '#8b5cf6' },
  { icon: '📐', color: '#10b981' }
]

const noModels = computed(() => {
  const list = tm('home.noModels.options') as any[]
  return list.map((item, index) => ({
    title: rt(item.title),
    description: rt(item.description),
    ...noModelsData[index]
  }))
})

// Security - from translations with merge
const securityData = [
  { icon: '🌍', color: '#3b82f6' },
  { icon: '⏱️', color: '#f59e0b' },
  { icon: '🔒', color: '#6366f1' },
  { icon: '🛡️', color: '#10b981' }
]

const securityItems = computed(() => {
  const list = tm('home.security.items') as any[]
  return (list || []).map((item, index) => ({
    title: rt(item.title),
    description: rt(item.description),
    ...securityData[index]
  }))
})

// FAQ - from translations with open state
const faqsData = computed(() => {
  const list = tm('home.faq.items') as any[]
  return list.map(item => ({
    question: rt(item.question),
    answer: rt(item.answer)
  }))
})
const openFaqs = ref<number[]>([])

const toggleFaq = (index: number) => {
  const i = openFaqs.value.indexOf(index)
  if (i > -1) {
    openFaqs.value.splice(i, 1)
  } else {
    openFaqs.value.push(index)
  }
}
</script>

<template>
  <div class="min-h-screen flex flex-col bg-slate-900">
    <AppHeader />
    
    <main>
      <!-- Hero Section -->
      <section class="relative py-40 overflow-hidden min-h-screen flex items-center">
        <div class="max-w-[1200px] mx-auto px-5 grid grid-cols-1 lg:grid-cols-2 gap-20 items-center relative z-10 w-full">
          <div class="text-center lg:text-left">
            <span class="inline-block px-4 py-2 bg-indigo-500/10 border border-indigo-500/30 rounded-full text-sm text-indigo-400 mb-6 font-medium">{{ $t('home.hero.badge') }}</span>
            <h1 class="text-5xl lg:text-6xl font-extrabold mb-6 tracking-tight leading-tight text-white">
              {{ $t('home.hero.title') }} 
              <span class="bg-gradient-to-r from-indigo-400 via-purple-400 to-pink-400 bg-clip-text text-transparent">{{ $t('home.hero.titleHighlight') }}</span>
            </h1>
            <p class="text-xl text-slate-400 mb-10 leading-relaxed max-w-lg mx-auto lg:mx-0">
              {{ $t('home.hero.subtitle') }}
            </p>
            <div class="flex gap-5 justify-center lg:justify-start">
              <NuxtLink to="/signup" class="group px-9 py-4 rounded-2xl font-semibold text-lg bg-gradient-to-br from-indigo-500 to-violet-600 text-white shadow-lg shadow-indigo-500/40 hover:-translate-y-0.5 hover:shadow-indigo-500/60 transition-all flex items-center gap-2.5">
                <span>{{ $t('home.hero.cta') }}</span>
                <span class="transition-transform group-hover:translate-x-1">→</span>
              </NuxtLink>
              <NuxtLink to="/login" class="px-9 py-4 rounded-2xl font-semibold text-lg bg-transparent border border-white/10 text-white hover:bg-white/5 hover:border-white/20 transition-all">{{ $t('common.login') }}</NuxtLink>
            </div>
          </div>
          
          <div class="flex justify-center h-[500px] lg:h-[600px] w-full relative z-20">
            <LandingHeroWrapper />
          </div>
        </div>
        
        <!-- Background Elements -->
        <div class="absolute top-[-200px] left-[-200px] w-[600px] h-[600px] bg-indigo-600/20 rounded-full blur-[120px] pointer-events-none"></div>
        <div class="absolute bottom-0 right-[-100px] w-[600px] h-[600px] bg-purple-600/20 rounded-full blur-[120px] pointer-events-none"></div>
        <div class="absolute inset-0 bg-[linear-gradient(rgba(255,255,255,0.02)_1px,transparent_1px),linear-gradient(90deg,rgba(255,255,255,0.02)_1px,transparent_1px)] bg-[size:60px_60px] pointer-events-none opacity-20"></div>
      </section>

      <!-- Stats Strip -->
      <section class="bg-slate-800 py-16 border-y border-white/10">
        <div class="max-w-[1200px] mx-auto px-5">
          <div class="flex flex-wrap justify-around gap-10">
            <div v-for="stat in stats" :key="stat.label" class="text-center">
              <div class="text-5xl font-extrabold bg-gradient-to-br from-indigo-400 to-purple-400 bg-clip-text text-transparent mb-2">{{ stat.value }}</div>
              <div class="text-slate-400 font-medium">{{ stat.label }}</div>
            </div>
          </div>
        </div>
      </section>



      <!-- Features Carousel -->
      <section class="py-32 overflow-hidden relative">
        <div class="max-w-[1200px] mx-auto px-5">
          <div class="text-center mb-16">
            <h2 class="text-4xl font-bold mb-4 text-white">
              {{ $t('home.features.title') }} 
              <span class="bg-gradient-to-r from-indigo-400 to-pink-400 bg-clip-text text-transparent">{{ $t('home.features.titleHighlight') }}</span>
            </h2>
            <p class="text-lg text-slate-400">{{ $t('home.features.subtitle') }}</p>
          </div>
          
          <div class="flex items-center gap-5 relative">
            <button class="w-12 h-12 rounded-full border border-white/10 bg-slate-800/50 text-white flex items-center justify-center text-2xl cursor-pointer hover:bg-indigo-600 hover:border-indigo-600 transition-all z-10 hidden md:flex" @click="prevSlide">‹</button>
            
            <div class="flex-1 overflow-hidden">
              <div 
                class="flex gap-5 transition-transform duration-500 ease-out"
                :style="{ transform: `translateX(calc(50% - ${currentSlide * 320}px - 160px))` }"
              >
                <div 
                  v-for="(feature, index) in features" 
                  :key="index"
                  class="flex-shrink-0 w-[300px] p-10 bg-slate-800/40 border border-white/10 rounded-3xl text-center transition-all duration-500 backdrop-blur-sm"
                  :class="currentSlide === index ? 'opacity-100 scale-100 border-indigo-500/50 shadow-2xl shadow-indigo-500/20' : 'opacity-50 scale-90'"
                >
                  <div class="text-5xl mb-5">{{ feature.icon }}</div>
                  <h3 class="text-xl font-bold mb-3 text-white">{{ feature.title }}</h3>
                  <p class="text-slate-400 leading-relaxed">{{ feature.description }}</p>
                </div>
              </div>
            </div>
            
            <button class="w-12 h-12 rounded-full border border-white/10 bg-slate-800/50 text-white flex items-center justify-center text-2xl cursor-pointer hover:bg-indigo-600 hover:border-indigo-600 transition-all z-10 hidden md:flex" @click="nextSlide">›</button>
          </div>
          
          <div class="flex justify-center gap-2.5 mt-10">
            <button 
              v-for="(_, index) in features" 
              :key="index"
              class="h-2.5 rounded-full bg-white/10 transition-all cursor-pointer hover:bg-white/20"
              :class="currentSlide === index ? 'w-8 bg-indigo-500' : 'w-2.5'"
              @click="currentSlide = index"
            ></button>
          </div>
        </div>
      </section>

      <!-- Features Grid -->
      <section class="py-24 bg-slate-800/50">
        <div class="max-w-[1200px] mx-auto px-5">
          <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <div v-for="feature in features" :key="feature.title" class="p-9 bg-slate-800/40 border border-white/10 rounded-2xl hover:-translate-y-1 hover:border-indigo-500/30 transition-all group">
              <div class="w-14 h-14 rounded-2xl flex items-center justify-center text-3xl mb-6 transition-transform group-hover:scale-110" :style="{ background: `${feature.color}20`, color: feature.color }">{{ feature.icon }}</div>
              <h3 class="text-xl font-bold mb-3 text-white">{{ feature.title }}</h3>
              <p class="text-slate-400 leading-relaxed">{{ feature.description }}</p>
            </div>
          </div>
        </div>
      </section>

      <!-- Security Section -->
      <section class="py-32 relative overflow-hidden">
        <div class="absolute inset-0 pointer-events-none">
          <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[800px] h-[800px] bg-emerald-500/5 rounded-full blur-[120px]"></div>
        </div>
        
        <div class="max-w-[1200px] mx-auto px-5 relative z-10">
          <div class="text-center mb-20">
             <span class="inline-block px-4 py-2 bg-emerald-500/10 border border-emerald-500/30 rounded-full text-sm text-emerald-400 mb-6 font-medium">Protection Maximale</span>
            <h2 class="text-4xl font-bold mb-4 text-white">
              {{ $t('home.security.title') }} 
              <span class="bg-gradient-to-r from-emerald-400 to-teal-400 bg-clip-text text-transparent">{{ $t('home.security.titleHighlight') }}</span>
            </h2>
            <p class="text-lg text-slate-400 max-w-2xl mx-auto mb-8">{{ $t('home.security.subtitle') }}</p>
            
            <!-- Cloudflare Badge -->
            <div class="inline-flex items-center gap-3 px-5 py-2.5 rounded-xl bg-[#F38020]/10 border border-[#F38020]/20 text-[#F38020]">
              <svg viewBox="0 0 24 24" fill="currentColor" class="w-6 h-6">
                <path d="M19.32 8.7a4.9 4.9 0 00-7.3-3.6 5 5 0 00-2 4 4 4 0 00-3.5 1.5 4 4 0 00.5 5.4H19a5 5 0 00.32-7.3zM15.5 6a3.5 3.5 0 011 6.8V13h2a3.5 3.5 0 010 7H7.7a2.5 2.5 0 010-5h.5a3.5 3.5 0 010-7h.6a2.5 2.5 0 014.2-1.7l1.1 1.2.6-1A3.5 3.5 0 0115.5 6z"/>
                <path d="M9.85 10.5h.03l.6 1 1.1-1.2h.02a2.5 2.5 0 014.2 1.7 3.5 3.5 0 01-1.2 2.6l-.6 1h-7.6l-.6-1a3.5 3.5 0 01-1.2-2.6 2.5 2.5 0 014.2-1.7h.03z" fill="none"/>
              </svg>
              <span class="font-bold">Secured by Cloudflare</span>
            </div>
          </div>

          <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <div v-for="item in securityItems" :key="item.title" class="flex gap-6 p-8 rounded-3xl bg-slate-800/30 border border-white/5 hover:bg-slate-800/50 hover:border-emerald-500/30 transition-all group">
              <div class="w-16 h-16 rounded-2xl flex-shrink-0 flex items-center justify-center text-3xl bg-slate-900 border border-white/10 group-hover:scale-110 transition-transform shadow-lg shadow-black/20" :style="{ color: item.color }">
                {{ item.icon }}
              </div>
              <div>
                <h3 class="text-xl font-bold mb-3 text-white flex items-center gap-3">
                  {{ item.title }}
                  <span v-if="item.icon === '⏱️'" class="px-2 py-0.5 rounded text-xs bg-emerald-500/20 text-emerald-400 border border-emerald-500/20">Nouveau</span>
                </h3>
                <p class="text-slate-400 leading-relaxed">{{ item.description }}</p>
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- How It Works -->
      <section class="py-32">
        <div class="max-w-[1200px] mx-auto px-5">
          <div class="text-center mb-16">
            <h2 class="text-4xl font-bold mb-4 text-white">
              {{ $t('home.howItWorks.title') }} 
              <span class="bg-gradient-to-r from-indigo-400 to-pink-400 bg-clip-text text-transparent">{{ $t('home.howItWorks.titleHighlight') }}</span> ?
            </h2>
            <p class="text-lg text-slate-400">{{ $t('home.howItWorks.subtitle') }}</p>
          </div>
          
          <div class="flex flex-col md:flex-row items-start justify-center gap-8 md:gap-12 relative">
            <div class="flex-1 max-w-[300px] text-center relative z-10">
              <div class="w-16 h-16 mx-auto bg-gradient-to-br from-indigo-500 to-violet-600 rounded-full flex items-center justify-center text-2xl font-bold text-white mb-6 shadow-lg shadow-indigo-500/30">1</div>
              <h3 class="text-xl font-bold mb-3 text-white">{{ $t('home.howItWorks.step1Title') }}</h3>
              <p class="text-slate-400 leading-relaxed">{{ $t('home.howItWorks.step1Desc') }}</p>
            </div>
            
            <div class="hidden md:block text-indigo-500 text-3xl pt-4">→</div>
            
            <div class="flex-1 max-w-[300px] text-center relative z-10">
              <div class="w-16 h-16 mx-auto bg-gradient-to-br from-indigo-500 to-violet-600 rounded-full flex items-center justify-center text-2xl font-bold text-white mb-6 shadow-lg shadow-indigo-500/30">2</div>
              <h3 class="text-xl font-bold mb-3 text-white">{{ $t('home.howItWorks.step2Title') }}</h3>
              <p class="text-slate-400 leading-relaxed">{{ $t('home.howItWorks.step2Desc') }}</p>
            </div>
            
            <div class="hidden md:block text-indigo-500 text-3xl pt-4">→</div>
            
            <div class="flex-1 max-w-[300px] text-center relative z-10">
              <div class="w-16 h-16 mx-auto bg-gradient-to-br from-indigo-500 to-violet-600 rounded-full flex items-center justify-center text-2xl font-bold text-white mb-6 shadow-lg shadow-indigo-500/30">3</div>
              <h3 class="text-xl font-bold mb-3 text-white">{{ $t('home.howItWorks.step3Title') }}</h3>
              <p class="text-slate-400 leading-relaxed">{{ $t('home.howItWorks.step3Desc') }}</p>
            </div>
          </div>
        </div>
      </section>

      <!-- Use Cases Section -->
      <section class="py-24 bg-slate-800/30">
        <div class="max-w-[1200px] mx-auto px-5">
          <div class="text-center mb-16">
            <h2 class="text-4xl font-bold mb-4 text-white">
              {{ $t('home.useCases.title') }} 
              <span class="bg-gradient-to-r from-indigo-400 to-pink-400 bg-clip-text text-transparent">{{ $t('home.useCases.titleHighlight') }}</span>
            </h2>
            <p class="text-lg text-slate-400">{{ $t('home.useCases.subtitle') }}</p>
          </div>
          
          <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <div v-for="useCase in useCases" :key="useCase.title" class="p-8 bg-slate-800/40 border border-white/5 rounded-2xl hover:bg-slate-800/60 transition-colors">
              <div class="text-4xl mb-4">{{ useCase.icon }}</div>
              <h3 class="text-lg font-bold mb-2 text-white">{{ useCase.title }}</h3>
              <p class="text-slate-400 text-sm leading-relaxed">{{ useCase.description }}</p>
            </div>
          </div>
        </div>
      </section>

      <!-- No Models Section -->
      <section class="py-24 bg-gradient-to-b from-slate-900 to-indigo-900/10">
        <div class="max-w-[1200px] mx-auto px-5">
          <div class="text-center mb-16">
            <h2 class="text-4xl font-bold mb-4 text-white">
              {{ $t('home.noModels.title') }} 
              <span class="bg-gradient-to-r from-emerald-400 to-cyan-400 bg-clip-text text-transparent">{{ $t('home.noModels.titleHighlight') }}</span>
            </h2>
            <p class="text-lg text-slate-400">{{ $t('home.noModels.subtitle') }}</p>
          </div>
          
          <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div v-for="option in noModels" :key="option.title" class="p-8 bg-slate-800/50 border border-white/10 rounded-2xl hover:border-emerald-500/30 hover:bg-slate-800/80 transition-all group text-center relative overflow-hidden">
              <div class="w-16 h-16 mx-auto rounded-full flex items-center justify-center text-3xl mb-6 bg-slate-700/50 group-hover:scale-110 transition-transform duration-300" :style="{ color: option.color }">{{ option.icon }}</div>
              <h3 class="text-xl font-bold mb-3 text-white">{{ option.title }}</h3>
              <p class="text-slate-400 leading-relaxed">{{ option.description }}</p>
            </div>
          </div>
        </div>
      </section>

      <!-- FAQ Section -->
      <section class="py-24">
        <div class="max-w-[800px] mx-auto px-5">
          <div class="text-center mb-16">
            <h2 class="text-4xl font-bold mb-4 text-white">
              {{ $t('home.faq.title') }} 
              <span class="bg-gradient-to-r from-indigo-400 to-pink-400 bg-clip-text text-transparent">{{ $t('home.faq.titleHighlight') }}</span>
            </h2>
            <p class="text-lg text-slate-400">{{ $t('home.faq.subtitle') }}</p>
          </div>
          
          <div class="space-y-4">
            <div 
              v-for="(faq, index) in faqsData" 
              :key="index" 
              class="bg-slate-800/40 border border-white/10 rounded-2xl overflow-hidden transition-all"
              :class="{ 'bg-slate-800/60 border-indigo-500/30': openFaqs.includes(index) }"
            >
              <button 
                class="w-full p-6 text-left flex justify-between items-center cursor-pointer bg-transparent border-none text-white font-semibold text-lg hover:text-indigo-400 transition-colors" 
                @click="toggleFaq(index)"
              >
                <span>{{ faq.question }}</span>
                <span class="text-2xl font-light text-slate-400">{{ openFaqs.includes(index) ? '−' : '+' }}</span>
              </button>
              <div v-show="openFaqs.includes(index)" class="px-6 pb-6 text-slate-400 leading-relaxed">
                <p>{{ faq.answer }}</p>
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- CTA Section -->
      <section class="py-24">
        <div class="max-w-[1200px] mx-auto px-5">
          <div class="text-center py-20 px-5 rounded-[40px] bg-gradient-to-br from-indigo-500/10 to-violet-500/10 border border-indigo-500/30 relative overflow-hidden">
            <div class="relative z-10">
              <h2 class="text-4xl md:text-5xl font-bold mb-6 text-white">{{ $t('home.cta.title') }}</h2>
              <p class="text-xl text-slate-400 mb-10 max-w-2xl mx-auto">{{ $t('home.cta.subtitle') }}</p>
              <NuxtLink to="/signup" class="inline-block px-10 py-4 rounded-2xl font-bold text-lg bg-indigo-500 text-white shadow-lg shadow-indigo-500/40 hover:bg-indigo-600 hover:-translate-y-1 transition-all">
                {{ $t('home.cta.button') }}
              </NuxtLink>
            </div>
          </div>
        </div>
      </section>
    </main>

    <SupportWidget />
    <AppFooter />
  </div>
</template>

<style scoped>
@keyframes float {
  0%, 100% { transform: translate(-50%, -50%) rotate(45deg) translateY(0); }
  50% { transform: translate(-50%, -50%) rotate(45deg) translateY(-20px); }
}
.animate-float {
  animation: float 3s ease-in-out infinite;
}
</style>
