<script setup lang="ts">
import { useAuth } from '~/composables/useAuth'
import { useToast } from '~/composables/useToast'

const { user, token } = useAuth()
const router = useRouter()
const toast = useToast()

const { t } = useI18n()

const plans = computed(() => [
  {
    name: t('pricing.free'),
    price: '0€',
    period: '',
    description: t('pricing.freeDesc'),
    features: [
      `3 ${t('pricing.features.models')}`,
      `500 ${t('pricing.features.arViews')}`,
      `1 ${t('pricing.features.collections')}`,
      t('pricing.features.basicShowroom'),
      t('pricing.features.analytics'),
      t('pricing.features.communitySupport')
    ],
    limitations: [
      t('pricing.features.noCustomDomain'),
      t('pricing.features.arvisoBranding')
    ],
    cta: t('pricing.cta.free'),
    popular: false,
    value: 'free'
  },
  {
    name: t('pricing.pro'),
    price: '29€',
    period: t('pricing.perMonth'),
    description: t('pricing.proDesc'),
    features: [
      `25 ${t('pricing.features.models')}`,
      `10 000 ${t('pricing.features.arViews')}`,
      `10 ${t('pricing.features.collections')}`,
      t('pricing.features.customDomain'),
      t('pricing.features.fullAnalytics'),
      t('pricing.features.emailSupport'),
      t('pricing.features.noBranding'),
      t('pricing.features.unlimitedQR')
    ],
    limitations: [],
    cta: t('pricing.cta.pro'),
    popular: true,
    value: 'pro'
  },
  {
    name: t('pricing.enterprise'),
    price: '99€',
    period: t('pricing.perMonth'),
    description: t('pricing.enterpriseDesc'),
    features: [
      `${t('pricing.features.models')} ${t('pricing.features.unlimited')}`,
      `${t('pricing.features.arViews')} ${t('pricing.features.unlimited')}`,
      `${t('pricing.features.collections')} ${t('pricing.features.unlimited')}`,
      t('pricing.features.customDomain'),
      t('pricing.features.exportCSV'),
      t('pricing.features.prioritySupport'),
      t('pricing.features.apiAccess'),
      t('pricing.features.multiUser'),
      t('pricing.features.sla')
    ],
    limitations: [],
    cta: t('pricing.cta.enterprise'),
    popular: false,
    value: 'enterprise'
  }
])

const currentPlan = computed(() => user.value ? (user.value.plan || 'free') : null)

const selectPlan = async (plan: string) => {
  if (!user.value) {
    router.push({ path: '/signup', query: { plan } })
    return
  }

  if (plan !== 'free') {
    try {
      const checkout = await $fetch<any>('/api/subscription/checkout', {
        method: 'POST',
        headers: { Authorization: `Bearer ${token.value}` },
        body: { plan }
      })
      
      if (checkout.url) {
        window.location.href = checkout.url
      } else {
        throw new Error('Url de paiement manquante')
      }
    } catch (e) {
      toast.error('Erreur lancement paiement. Veuillez réessayer.')
    }
  }
}
</script>

<template>
  <div class="min-h-screen bg-slate-900 flex flex-col">
    <AppHeader />
    
    <main class="flex-1 py-32 px-5">
      <div class="max-w-[1200px] mx-auto">
        <div class="text-center mb-16">
          <h1 class="text-5xl font-bold mb-4 text-white">
            {{ $t('pricing.title') }} 
            <span class="bg-gradient-to-r from-indigo-400 via-purple-400 to-pink-400 bg-clip-text text-transparent">{{ $t('pricing.titleHighlight') }}</span>
          </h1>
          <p class="text-xl text-slate-400 max-w-2xl mx-auto">{{ $t('pricing.subtitle') }}</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-20 max-w-[1100px] mx-auto">
          <div 
            v-for="plan in plans" 
            :key="plan.value" 
            class="relative p-8 rounded-3xl border transition-all duration-300 flex flex-col"
            :class="[
              plan.popular 
                ? 'bg-slate-800/60 border-indigo-500 shadow-2xl shadow-indigo-500/20 scale-105 z-10' 
                : 'bg-slate-800/30 border-white/10 hover:bg-slate-800/50 hover:-translate-y-1'
            ]"
          >
            <div v-if="plan.popular" class="absolute -top-3 left-1/2 -translate-x-1/2 px-4 py-1.5 bg-gradient-to-r from-indigo-500 to-violet-500 text-white text-xs font-bold uppercase tracking-wider rounded-full shadow-lg">
              {{ $t('pricing.popular') }}
            </div>
            
            <div v-if="currentPlan === plan.value" class="absolute top-4 right-4 px-3 py-1 bg-emerald-500/20 border border-emerald-500/30 text-emerald-400 text-xs font-bold rounded-full">
              {{ $t('pricing.currentPlan') }}
            </div>
            
            <h2 class="text-2xl font-bold text-white mb-2">{{ plan.name }}</h2>
            <p class="text-slate-400 text-sm mb-6 h-10">{{ plan.description }}</p>
            
            <div class="mb-8">
              <span class="text-5xl font-bold text-white tracking-tight">{{ plan.price }}</span>
              <span class="text-slate-400 text-lg ml-1">{{ plan.period }}</span>
            </div>

            <button 
              class="w-full py-3.5 rounded-xl font-bold text-sm mb-8 transition-all flex items-center justify-center gap-2"
              :class="[
                plan.value === 'free'
                  ? 'bg-transparent border border-white/20 text-white hover:bg-white/5'
                  : 'bg-indigo-600 text-white hover:bg-indigo-700 shadow-lg shadow-indigo-500/30',
                currentPlan === plan.value ? 'opacity-50 cursor-not-allowed' : ''
              ]"
              :disabled="currentPlan === plan.value"
              @click="selectPlan(plan.value)"
            >
              <span v-if="currentPlan === plan.value">{{ $t('pricing.currentPlan') }}</span>
              <span v-else-if="!user">{{ $t('common.signup') }}</span>
              <span v-else>{{ plan.cta }}</span>
            </button>

            <div class="flex-1">
              <ul class="space-y-4">
                <li v-for="feature in plan.features" :key="feature" class="flex items-start gap-3 text-sm text-slate-300">
                  <span class="text-emerald-400 font-bold mt-0.5">✓</span>
                  <span>{{ feature }}</span>
                </li>
                <li v-for="limitation in plan.limitations" :key="limitation" class="flex items-start gap-3 text-sm text-slate-500">
                  <span class="text-red-400/50 mt-0.5">✕</span>
                  <span>{{ limitation }}</span>
                </li>
              </ul>
            </div>
          </div>
        </div>

        <div class="max-w-4xl mx-auto">
          <h2 class="text-3xl font-bold text-center text-white mb-12">{{ $t('pricing.faq.title') }}</h2>
          <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="bg-slate-800/30 border border-white/10 rounded-2xl p-6 hover:bg-slate-800/50 transition-colors">
              <h3 class="text-lg font-bold text-white mb-3">{{ $t('pricing.faq.q1') }}</h3>
              <p class="text-slate-400 text-sm leading-relaxed">{{ $t('pricing.faq.a1') }}</p>
            </div>
            <div class="bg-slate-800/30 border border-white/10 rounded-2xl p-6 hover:bg-slate-800/50 transition-colors">
              <h3 class="text-lg font-bold text-white mb-3">{{ $t('pricing.faq.q2') }}</h3>
              <p class="text-slate-400 text-sm leading-relaxed">{{ $t('pricing.faq.a2') }}</p>
            </div>
            <div class="bg-slate-800/30 border border-white/10 rounded-2xl p-6 hover:bg-slate-800/50 transition-colors">
              <h3 class="text-lg font-bold text-white mb-3">{{ $t('pricing.faq.q3') }}</h3>
              <p class="text-slate-400 text-sm leading-relaxed">{{ $t('pricing.faq.a3') }}</p>
            </div>
            <div class="bg-slate-800/30 border border-white/10 rounded-2xl p-6 hover:bg-slate-800/50 transition-colors">
              <h3 class="text-lg font-bold text-white mb-3">{{ $t('pricing.faq.q4') }}</h3>
              <p class="text-slate-400 text-sm leading-relaxed">{{ $t('pricing.faq.a4') }}</p>
            </div>
          </div>
        </div>
      </div>
    </main>

    <AppFooter />
  </div>
</template>
