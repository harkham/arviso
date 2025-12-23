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

// Testimonials - merge translated text with static data (name, company, avatar, rating)
const testimonialsData = [
  { name: 'Sophie Martin', company: 'MeubleDesign', avatar: '👩‍💼', rating: 5 },
  { name: 'Thomas Bernard', company: 'TechGadgets', avatar: '👨‍💻', rating: 5 },
  { name: 'Marie Dupont', company: 'Décor & Co', avatar: '👩‍🎨', rating: 5 }
]

const testimonials = computed(() => {
  const list = tm('home.testimonials.items') as any[]
  return list.map((item, index) => ({
    text: rt(item.text),
    role: rt(item.role),
    ...testimonialsData[index]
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
  <div class="page-wrapper">
    <AppHeader />
    
    <main>
      <!-- Hero Section -->
      <section class="hero">
        <div class="container hero-content">
          <div class="hero-text">
            <span class="badge">{{ $t('home.hero.badge') }}</span>
            <h1 class="hero-title">
              {{ $t('home.hero.title') }} <span class="gradient-text">{{ $t('home.hero.titleHighlight') }}</span>
            </h1>
            <p class="hero-subtitle">
              {{ $t('home.hero.subtitle') }}
            </p>
            <div class="hero-cta">
              <NuxtLink to="/signup" class="btn btn-primary btn-lg">
                <span>{{ $t('home.hero.cta') }}</span>
                <span class="arrow">→</span>
              </NuxtLink>
              <NuxtLink to="/login" class="btn btn-outline btn-lg">{{ $t('common.login') }}</NuxtLink>
            </div>
          </div>
          
          <div class="hero-media">
            <div class="phone-mockup">
              <div class="phone-screen">
                <div class="ar-demo">
                  <div class="ar-object"></div>
                  <div class="ar-grid"></div>
                </div>
              </div>
            </div>
          </div>
        </div>
        
        <!-- Background Elements -->
        <div class="glow glow-1"></div>
        <div class="glow glow-2"></div>
        <div class="grid-bg"></div>
      </section>

      <!-- Stats Strip -->
      <section class="stats-strip">
        <div class="container">
          <div class="stats-row">
            <div v-for="stat in stats" :key="stat.label" class="stat-item">
              <div class="stat-value">{{ stat.value }}</div>
              <div class="stat-label">{{ stat.label }}</div>
            </div>
          </div>
        </div>
      </section>

      <!-- Features Carousel -->
      <section class="features-section">
        <div class="container">
          <div class="section-header">
            <h2>{{ $t('home.features.title') }} <span class="gradient-text">{{ $t('home.features.titleHighlight') }}</span></h2>
            <p>{{ $t('home.features.subtitle') }}</p>
          </div>
          
          <div class="carousel-container">
            <button class="carousel-btn prev" @click="prevSlide">‹</button>
            
            <div class="carousel-track-wrapper">
              <div 
                class="carousel-track"
                :style="{ transform: `translateX(calc(50% - ${currentSlide * 320}px - 160px))` }"
              >
                <div 
                  v-for="(feature, index) in features" 
                  :key="index"
                  class="feature-card"
                  :class="{ active: currentSlide === index }"
                  :style="{ '--feature-color': feature.color }"
                >
                  <div class="feature-icon">{{ feature.icon }}</div>
                  <h3>{{ feature.title }}</h3>
                  <p>{{ feature.description }}</p>
                </div>
              </div>
            </div>
            
            <button class="carousel-btn next" @click="nextSlide">›</button>
          </div>
          
          <div class="carousel-dots">
            <button 
              v-for="(_, index) in features" 
              :key="index"
              class="dot"
              :class="{ active: currentSlide === index }"
              @click="currentSlide = index"
            ></button>
          </div>
        </div>
      </section>

      <!-- Features Grid -->
      <section class="features-grid-section">
        <div class="container">
          <div class="features-grid">
            <div v-for="feature in features" :key="feature.title" class="grid-card">
              <div class="grid-icon" :style="{ background: feature.color }">{{ feature.icon }}</div>
              <h3>{{ feature.title }}</h3>
              <p>{{ feature.description }}</p>
            </div>
          </div>
        </div>
      </section>

      <!-- How It Works -->
      <section class="how-section">
        <div class="container">
          <div class="section-header">
            <h2>{{ $t('home.howItWorks.title') }} <span class="gradient-text">{{ $t('home.howItWorks.titleHighlight') }}</span> ?</h2>
            <p>{{ $t('home.howItWorks.subtitle') }}</p>
          </div>
          
          <div class="steps">
            <div class="step">
              <div class="step-number">1</div>
              <h3>{{ $t('home.howItWorks.step1Title') }}</h3>
              <p>{{ $t('home.howItWorks.step1Desc') }}</p>
            </div>
            <div class="step-arrow">→</div>
            <div class="step">
              <div class="step-number">2</div>
              <h3>{{ $t('home.howItWorks.step2Title') }}</h3>
              <p>{{ $t('home.howItWorks.step2Desc') }}</p>
            </div>
            <div class="step-arrow">→</div>
            <div class="step">
              <div class="step-number">3</div>
              <h3>{{ $t('home.howItWorks.step3Title') }}</h3>
              <p>{{ $t('home.howItWorks.step3Desc') }}</p>
            </div>
          </div>
        </div>
      </section>

      <!-- Use Cases Section -->
      <section class="usecases-section">
        <div class="container">
          <div class="section-header">
            <h2>{{ $t('home.useCases.title') }} <span class="gradient-text">{{ $t('home.useCases.titleHighlight') }}</span></h2>
            <p>{{ $t('home.useCases.subtitle') }}</p>
          </div>
          
          <div class="usecases-grid">
            <div v-for="useCase in useCases" :key="useCase.title" class="usecase-card" :style="{ '--accent': useCase.color }">
              <div class="usecase-icon">{{ useCase.icon }}</div>
              <h3>{{ useCase.title }}</h3>
              <p>{{ useCase.description }}</p>
            </div>
          </div>
        </div>
      </section>

      <!-- Testimonials Section -->
      <section class="testimonials-section">
        <div class="container">
          <div class="section-header">
            <h2>{{ $t('home.testimonials.title') }} <span class="gradient-text">{{ $t('home.testimonials.titleHighlight') }}</span></h2>
            <p>{{ $t('home.testimonials.subtitle') }}</p>
          </div>
          
          <div class="testimonials-grid">
            <div v-for="testimonial in testimonials" :key="testimonial.name" class="testimonial-card">
              <div class="testimonial-stars">
                <span v-for="n in testimonial.rating" :key="n">⭐</span>
              </div>
              <p class="testimonial-text">"{{ testimonial.text }}"</p>
              <div class="testimonial-author">
                <div class="author-avatar">{{ testimonial.avatar }}</div>
                <div class="author-info">
                  <strong>{{ testimonial.name }}</strong>
                  <span>{{ testimonial.role }}, {{ testimonial.company }}</span>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- FAQ Section -->
      <section class="faq-section">
        <div class="container">
          <div class="section-header">
            <h2>{{ $t('home.faq.title') }} <span class="gradient-text">{{ $t('home.faq.titleHighlight') }}</span></h2>
            <p>{{ $t('home.faq.subtitle') }}</p>
          </div>
          
          <div class="faq-list">
            <div 
              v-for="(faq, index) in faqsData" 
              :key="index" 
              class="faq-item"
              :class="{ open: openFaqs.includes(index) }"
            >
              <button class="faq-question" @click="toggleFaq(index)">
                <span>{{ faq.question }}</span>
                <span class="faq-icon">{{ openFaqs.includes(index) ? '−' : '+' }}</span>
              </button>
              <div class="faq-answer" v-show="openFaqs.includes(index)">
                <p>{{ faq.answer }}</p>
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- CTA Section -->
      <section class="cta-section">
        <div class="container">
          <div class="cta-card">
            <h2>{{ $t('home.cta.title') }}</h2>
            <p>{{ $t('home.cta.subtitle') }}</p>
            <NuxtLink to="/signup" class="btn btn-primary btn-lg">
              {{ $t('home.cta.button') }}
            </NuxtLink>
          </div>
        </div>
      </section>
    </main>

    <AppFooter />
  </div>
</template>

<style scoped>
.page-wrapper {
  min-height: 100vh;
  display: flex;
  flex-direction: column;
}

/* Badge */
.badge {
  display: inline-block;
  padding: 8px 16px;
  background: rgba(99, 102, 241, 0.1);
  border: 1px solid rgba(99, 102, 241, 0.3);
  border-radius: 20px;
  font-size: 14px;
  color: var(--primary);
  margin-bottom: 24px;
}

/* Hero */
.hero {
  position: relative;
  padding: 160px 0 100px;
  overflow: hidden;
  min-height: 100vh;
  display: flex;
  align-items: center;
}

.container {
  max-width: var(--container-width);
  margin: 0 auto;
  padding: 0 20px;
}

.hero-content {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 80px;
  align-items: center;
  position: relative;
  z-index: 10;
}

.hero-title {
  font-size: 56px;
  line-height: 1.1;
  font-weight: 800;
  margin-bottom: 24px;
  letter-spacing: -2px;
}

.gradient-text {
  background: linear-gradient(135deg, #818cf8 0%, #c084fc 50%, #f472b6 100%);
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
  background-clip: text;
}

.hero-subtitle {
  font-size: 20px;
  color: var(--text-muted);
  margin-bottom: 40px;
  line-height: 1.7;
  max-width: 520px;
}

.hero-cta {
  display: flex;
  gap: 20px;
}

.btn {
  padding: 16px 32px;
  border-radius: 14px;
  font-weight: 600;
  font-size: 16px;
  cursor: pointer;
  transition: all 0.3s ease;
  text-decoration: none;
  border: none;
  display: inline-flex;
  align-items: center;
  gap: 10px;
}

.btn-lg {
  padding: 18px 36px;
  font-size: 17px;
}

.btn-primary {
  background: linear-gradient(135deg, var(--primary) 0%, #8b5cf6 100%);
  color: white;
  box-shadow: 0 4px 20px rgba(99, 102, 241, 0.4);
}

.btn-primary:hover {
  transform: translateY(-2px);
  box-shadow: 0 8px 30px rgba(99, 102, 241, 0.6);
}

.btn-primary .arrow {
  transition: transform 0.3s;
}

.btn-primary:hover .arrow {
  transform: translateX(5px);
}

.btn-outline {
  background: transparent;
  border: 1px solid var(--glass-border);
  color: var(--text-color);
}

.btn-outline:hover {
  border-color: var(--text-color);
  background: rgba(255, 255, 255, 0.05);
}

/* Phone Mockup */
.hero-media {
  display: flex;
  justify-content: center;
}

.phone-mockup {
  width: 300px;
  height: 600px;
  background: linear-gradient(145deg, #1a1a2e 0%, #0a0a15 100%);
  border-radius: 40px;
  border: 3px solid #333;
  padding: 10px;
  box-shadow: 0 50px 100px rgba(0,0,0,0.5);
  position: relative;
}

.phone-mockup::before {
  content: '';
  position: absolute;
  top: 15px;
  left: 50%;
  transform: translateX(-50%);
  width: 100px;
  height: 30px;
  background: #0a0a15;
  border-radius: 15px;
}

.phone-screen {
  width: 100%;
  height: 100%;
  background: linear-gradient(180deg, #1a1a2e 0%, #0f0f1a 100%);
  border-radius: 30px;
  overflow: hidden;
  display: flex;
  align-items: center;
  justify-content: center;
}

.ar-demo {
  position: relative;
  width: 100%;
  height: 100%;
}

.ar-object {
  position: absolute;
  top: 50%;
  left: 50%;
  width: 120px;
  height: 120px;
  background: linear-gradient(135deg, var(--primary) 0%, #c084fc 100%);
  border-radius: 20px;
  transform: translate(-50%, -50%) rotate(45deg);
  animation: float 3s ease-in-out infinite;
  box-shadow: 0 20px 60px rgba(99, 102, 241, 0.5);
}

@keyframes float {
  0%, 100% { transform: translate(-50%, -50%) rotate(45deg) translateY(0); }
  50% { transform: translate(-50%, -50%) rotate(45deg) translateY(-20px); }
}

.ar-grid {
  position: absolute;
  bottom: 0;
  left: 0;
  right: 0;
  height: 200px;
  background: 
    linear-gradient(90deg, rgba(99, 102, 241, 0.1) 1px, transparent 1px),
    linear-gradient(rgba(99, 102, 241, 0.1) 1px, transparent 1px);
  background-size: 30px 30px;
  transform: perspective(500px) rotateX(60deg);
  transform-origin: bottom;
}

/* Background */
.glow {
  position: absolute;
  width: 600px;
  height: 600px;
  border-radius: 50%;
  filter: blur(120px);
  opacity: 0.15;
  z-index: 0;
}

.glow-1 {
  background: var(--primary);
  top: -200px;
  left: -200px;
}

.glow-2 {
  background: #c084fc;
  bottom: 0;
  right: -100px;
}

.grid-bg {
  position: absolute;
  inset: 0;
  background-image: 
    linear-gradient(rgba(255,255,255,0.02) 1px, transparent 1px),
    linear-gradient(90deg, rgba(255,255,255,0.02) 1px, transparent 1px);
  background-size: 60px 60px;
  z-index: 0;
}

/* Stats Strip */
.stats-strip {
  background: var(--bg-secondary);
  padding: 60px 0;
  border-top: 1px solid var(--glass-border);
  border-bottom: 1px solid var(--glass-border);
}

.stats-row {
  display: flex;
  justify-content: space-around;
  flex-wrap: wrap;
  gap: 40px;
}

.stat-item {
  text-align: center;
}

.stat-item .stat-value {
  font-size: 48px;
  font-weight: 800;
  background: linear-gradient(135deg, var(--primary), #c084fc);
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
}

.stat-item .stat-label {
  color: var(--text-muted);
  margin-top: 8px;
}

/* Section Header */
.section-header {
  text-align: center;
  margin-bottom: 60px;
}

.section-header h2 {
  font-size: 42px;
  font-weight: 700;
  margin-bottom: 16px;
}

.section-header p {
  color: var(--text-muted);
  font-size: 18px;
}

/* Features Carousel */
.features-section {
  padding: 120px 0;
  overflow: hidden;
}

.carousel-container {
  display: flex;
  align-items: center;
  gap: 20px;
  position: relative;
}

.carousel-btn {
  width: 50px;
  height: 50px;
  border-radius: 50%;
  border: 1px solid var(--glass-border);
  background: var(--glass-bg);
  color: white;
  font-size: 24px;
  cursor: pointer;
  transition: all 0.3s;
  flex-shrink: 0;
  z-index: 10;
}

.carousel-btn:hover {
  background: var(--primary);
  border-color: var(--primary);
}

.carousel-track-wrapper {
  flex: 1;
  overflow: hidden;
}

.carousel-track {
  display: flex;
  gap: 20px;
  transition: transform 0.5s cubic-bezier(0.4, 0, 0.2, 1);
}

.feature-card {
  flex: 0 0 300px;
  padding: 40px;
  background: var(--glass-bg);
  border: 1px solid var(--glass-border);
  border-radius: 24px;
  text-align: center;
  opacity: 0.5;
  transform: scale(0.9);
  transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);
}

.feature-card.active {
  opacity: 1;
  transform: scale(1);
  border-color: var(--feature-color);
  box-shadow: 0 0 40px rgba(99, 102, 241, 0.2);
}

.feature-icon {
  font-size: 48px;
  margin-bottom: 20px;
}

.feature-card h3 {
  font-size: 22px;
  margin-bottom: 12px;
}

.feature-card p {
  color: var(--text-muted);
  line-height: 1.6;
}

.carousel-dots {
  display: flex;
  justify-content: center;
  gap: 10px;
  margin-top: 40px;
}

.dot {
  width: 10px;
  height: 10px;
  border-radius: 50%;
  border: none;
  background: var(--glass-border);
  cursor: pointer;
  transition: all 0.3s;
}

.dot.active {
  background: var(--primary);
  width: 30px;
  border-radius: 5px;
}

/* Features Grid */
.features-grid-section {
  padding: 100px 0;
  background: var(--bg-secondary);
}

.features-grid {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 30px;
}

.grid-card {
  padding: 35px;
  background: var(--glass-bg);
  border: 1px solid var(--glass-border);
  border-radius: 20px;
  transition: all 0.3s;
}

.grid-card:hover {
  transform: translateY(-5px);
  border-color: rgba(99, 102, 241, 0.5);
}

.grid-icon {
  width: 56px;
  height: 56px;
  border-radius: 16px;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 28px;
  margin-bottom: 20px;
}

.grid-card h3 {
  font-size: 20px;
  margin-bottom: 12px;
}

.grid-card p {
  color: var(--text-muted);
  line-height: 1.6;
}

/* How Section */
.how-section {
  padding: 120px 0;
}

.steps {
  display: flex;
  align-items: flex-start;
  justify-content: center;
  gap: 30px;
}

.step {
  flex: 1;
  max-width: 300px;
  text-align: center;
}

.step-number {
  width: 60px;
  height: 60px;
  background: linear-gradient(135deg, var(--primary), #8b5cf6);
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 24px;
  font-weight: 700;
  margin: 0 auto 24px;
}

.step h3 {
  font-size: 20px;
  margin-bottom: 12px;
}

.step p {
  color: var(--text-muted);
  line-height: 1.6;
}

.step-arrow {
  font-size: 32px;
  color: var(--primary);
  margin-top: 30px;
}

/* CTA Section */
.cta-section {
  padding: 100px 0;
}

.cta-card {
  text-align: center;
  padding: 80px 40px;
  background: linear-gradient(135deg, rgba(99, 102, 241, 0.1) 0%, rgba(139, 92, 246, 0.1) 100%);
  border: 1px solid rgba(99, 102, 241, 0.3);
  border-radius: 30px;
}

.cta-card h2 {
  font-size: 36px;
  margin-bottom: 16px;
}

.cta-card p {
  color: var(--text-muted);
  font-size: 18px;
  margin-bottom: 32px;
}

/* Responsive */
@media (max-width: 1024px) {
  .hero-content {
    grid-template-columns: 1fr;
    text-align: center;
  }
  
  .hero-subtitle {
    margin: 0 auto 40px;
  }
  
  .hero-cta {
    justify-content: center;
  }
  
  .features-grid {
    grid-template-columns: 1fr 1fr;
  }
  
  .steps {
    flex-direction: column;
    align-items: center;
  }
  
  .step-arrow {
    transform: rotate(90deg);
  }
}

@media (max-width: 768px) {
  .hero-title {
    font-size: 36px;
  }
  
  .features-grid {
    grid-template-columns: 1fr;
  }
  
  .section-header h2 {
    font-size: 28px;
  }
  
  .hero-cta {
    flex-direction: column;
  }
  
  .phone-mockup {
    width: 240px;
    height: 480px;
  }
}

/* ========== USE CASES SECTION ========== */
.usecases-section {
  padding: 100px 0;
  background: linear-gradient(180deg, transparent, rgba(99, 102, 241, 0.03));
}

.usecases-grid {
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  gap: 24px;
}

.usecase-card {
  background: var(--glass-bg);
  border: 1px solid var(--glass-border);
  border-radius: 20px;
  padding: 32px 24px;
  text-align: center;
  transition: all 0.3s ease;
  position: relative;
  overflow: hidden;
}

.usecase-card::before {
  content: '';
  position: absolute;
  top: 0;
  left: 0;
  right: 0;
  height: 3px;
  background: var(--accent);
  opacity: 0;
  transition: opacity 0.3s;
}

.usecase-card:hover {
  transform: translateY(-8px);
  border-color: var(--accent);
}

.usecase-card:hover::before {
  opacity: 1;
}

.usecase-icon {
  font-size: 48px;
  margin-bottom: 16px;
}

.usecase-card h3 {
  font-size: 18px;
  margin: 0 0 12px;
}

.usecase-card p {
  font-size: 14px;
  color: var(--text-muted);
  margin: 0;
  line-height: 1.6;
}

/* ========== TESTIMONIALS SECTION ========== */
.testimonials-section {
  padding: 100px 0;
}

.testimonials-grid {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 24px;
}

.testimonial-card {
  background: var(--glass-bg);
  border: 1px solid var(--glass-border);
  border-radius: 20px;
  padding: 28px;
  transition: all 0.3s ease;
}

.testimonial-card:hover {
  transform: translateY(-4px);
  border-color: rgba(99, 102, 241, 0.5);
}

.testimonial-stars {
  margin-bottom: 16px;
  font-size: 14px;
}

.testimonial-text {
  font-size: 15px;
  line-height: 1.7;
  color: rgba(255, 255, 255, 0.9);
  margin: 0 0 20px;
  font-style: italic;
}

.testimonial-author {
  display: flex;
  align-items: center;
  gap: 12px;
}

.author-avatar {
  width: 48px;
  height: 48px;
  background: rgba(99, 102, 241, 0.2);
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 24px;
}

.author-info {
  display: flex;
  flex-direction: column;
  gap: 2px;
}

.author-info strong {
  font-size: 14px;
}

.author-info span {
  font-size: 12px;
  color: var(--text-muted);
}

/* ========== FAQ SECTION ========== */
.faq-section {
  padding: 100px 0;
  background: linear-gradient(180deg, transparent, rgba(99, 102, 241, 0.03));
}

.faq-list {
  max-width: 700px;
  margin: 0 auto;
  display: flex;
  flex-direction: column;
  gap: 12px;
}

.faq-item {
  background: var(--glass-bg);
  border: 1px solid var(--glass-border);
  border-radius: 16px;
  overflow: hidden;
  transition: all 0.3s ease;
}

.faq-item.open {
  border-color: rgba(99, 102, 241, 0.5);
}

.faq-question {
  width: 100%;
  padding: 20px 24px;
  background: transparent;
  border: none;
  color: white;
  font-size: 16px;
  font-weight: 500;
  text-align: left;
  cursor: pointer;
  display: flex;
  justify-content: space-between;
  align-items: center;
  gap: 16px;
}

.faq-question:hover {
  background: rgba(255, 255, 255, 0.02);
}

.faq-icon {
  font-size: 24px;
  color: var(--primary);
  flex-shrink: 0;
}

.faq-answer {
  padding: 0 24px 20px;
}

.faq-answer p {
  margin: 0;
  font-size: 14px;
  line-height: 1.7;
  color: var(--text-muted);
}

/* Responsive for new sections */
@media (max-width: 900px) {
  .usecases-grid {
    grid-template-columns: repeat(2, 1fr);
  }
  
  .testimonials-grid {
    grid-template-columns: 1fr;
  }
}

@media (max-width: 600px) {
  .usecases-grid {
    grid-template-columns: 1fr;
  }
  
  .usecases-section,
  .testimonials-section,
  .faq-section {
    padding: 60px 0;
  }
  
  .faq-question {
    font-size: 14px;
    padding: 16px 20px;
  }
  
  .faq-answer {
    padding: 0 20px 16px;
  }
}
</style>
