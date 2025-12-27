<template>
  <div class="min-h-screen pt-[120px] pb-16 relative overflow-hidden bg-slate-900 flex flex-col items-center">
    <AppHeader />
    
    <div class="max-w-[900px] w-full mx-auto px-5 relative z-10">
      <div class="bg-slate-800/50 backdrop-blur-xl border border-white/10 rounded-3xl p-8 md:p-12 shadow-2xl">
        <h1 class="text-3xl md:text-4xl font-bold text-center mb-2 bg-gradient-to-br from-white to-slate-400 bg-clip-text text-transparent">{{ $t('auth.signup.title') }}</h1>
        <p class="text-center text-slate-400 mb-10 text-lg">{{ $t('auth.signup.subtitle') }}</p>
        
        <form @submit.prevent="handleSignup" class="max-w-4xl mx-auto">
          <!-- Form Fields (Only if not logged in) -->
          <div v-if="!token" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5 mb-10">
            <div class="flex flex-col gap-2">
              <label for="name" class="text-sm font-medium text-slate-200">{{ $t('auth.signup.nameLabel') }}</label>
              <input 
                type="text" 
                id="name" 
                v-model="form.name"
                placeholder="Jean Dupont" 
                required
                class="w-full px-4 py-3.5 bg-slate-900/50 border border-white/10 rounded-xl text-white placeholder-slate-500 focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 transition-all"
              >
            </div>
            
            <div class="flex flex-col gap-2">
              <label for="email" class="text-sm font-medium text-slate-200">{{ $t('auth.signup.emailLabel') }}</label>
              <input 
                type="email" 
                id="email" 
                v-model="form.email"
                placeholder="vous@entreprise.com" 
                required
                class="w-full px-4 py-3.5 bg-slate-900/50 border border-white/10 rounded-xl text-white placeholder-slate-500 focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 transition-all"
              >
            </div>
            
            <div class="flex flex-col gap-2">
              <label for="password" class="text-sm font-medium text-slate-200">{{ $t('auth.signup.passwordLabel') }}</label>
              <input 
                type="password" 
                id="password" 
                v-model="form.password"
                placeholder="DlRjhf7&5" 
                required
                minlength="8"
                class="w-full px-4 py-3.5 bg-slate-900/50 border border-white/10 rounded-xl text-white placeholder-slate-500 focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 transition-all"
              >
            </div>
          </div>

          <!-- Already Logged In Message -->
          <div v-else class="text-center mb-8 p-5 bg-emerald-500/10 border border-emerald-500/30 rounded-xl">
            <p class="text-lg font-bold text-emerald-500 mb-2">👋 {{ $t('dashboard.welcome') }} !</p>
            <p class="text-slate-300 text-sm">{{ $t('auth.signup.hasAccount') }}</p>
          </div>

          <!-- Promo Reminder -->
          <div class="mb-8 p-4 bg-indigo-500/10 border border-indigo-500/20 rounded-xl flex items-center justify-center gap-2 text-sm text-indigo-200">
            <span>🎟️ {{ $t('home.promo.prefix') }} <span class="text-white font-bold mx-1">EARLYBIRD50</span> (-50%)</span>
          </div>

          <!-- Plan Selection -->
          <div class="mb-8">
            <h3 class="text-center text-xl font-medium text-slate-400 mb-6">{{ token ? 'Confirmez votre choix' : 'Choisissez votre plan' }}</h3>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
              <!-- Free Plan -->
              <div 
                class="relative bg-white/5 border-2 border-white/10 rounded-2xl p-6 cursor-pointer hover:bg-white/10 hover:border-white/20 transition-all" 
                :class="{ 'border-emerald-500 bg-emerald-500/10': form.plan === 'free' }"
                @click="form.plan = 'free'"
              >
                <div class="text-center mb-5 pt-2">
                  <span class="block text-lg font-bold mb-2 text-white">{{ $t('pricing.free') }}</span>
                  <span class="text-3xl font-bold text-white">0€</span>
                </div>
                <ul class="space-y-2 mb-0">
                  <li class="p-2 text-sm text-slate-400 border-b border-white/5 last:border-0">3 {{ $t('pricing.features.models') }}</li>
                  <li class="p-2 text-sm text-slate-400 border-b border-white/5 last:border-0">1 {{ $t('pricing.features.collections') }}</li>
                  <li class="p-2 text-sm text-slate-400 border-b border-white/5 last:border-0">500 {{ $t('pricing.features.arViews') }}</li>
                  <li class="p-2 text-sm text-slate-400 border-b border-white/5 last:border-0">{{ $t('pricing.features.basicShowroom') }}</li>
                </ul>
                <div v-if="form.plan === 'free'" class="absolute top-3 right-3 w-7 h-7 bg-emerald-500 rounded-full flex items-center justify-center text-white font-bold">✓</div>
              </div>

              <!-- Pro Plan -->
              <div 
                class="relative bg-white/5 border-2 border-white/10 rounded-2xl p-6 cursor-pointer hover:bg-white/10 hover:border-white/20 transition-all" 
                :class="{ 'border-indigo-500 bg-indigo-500/10': form.plan === 'pro' }"
                @click="form.plan = 'pro'"
              >
                <div class="absolute -top-3 left-1/2 -translate-x-1/2 bg-gradient-to-r from-indigo-500 to-violet-500 text-white text-xs font-bold uppercase py-1 px-4 rounded-full shadow-lg">{{ $t('pricing.popular') }}</div>
                <div class="text-center mb-5 pt-2">
                  <span class="block text-lg font-bold mb-2 text-white">{{ $t('pricing.pro') }}</span>
                  <span class="text-3xl font-bold text-white">29€<small class="text-sm font-normal text-slate-400">{{ $t('pricing.perMonth') }}</small></span>
                </div>
                <ul class="space-y-2 mb-0">
                  <li class="p-2 text-sm text-slate-400 border-b border-white/5 last:border-0">25 {{ $t('pricing.features.models') }}</li>
                  <li class="p-2 text-sm text-slate-400 border-b border-white/5 last:border-0">10 {{ $t('pricing.features.collections') }}</li>
                  <li class="p-2 text-sm text-slate-400 border-b border-white/5 last:border-0">10K {{ $t('pricing.features.arViews') }}</li>
                  <li class="p-2 text-sm text-slate-400 border-b border-white/5 last:border-0">{{ $t('pricing.features.fullAnalytics') }}</li>
                  <li class="p-2 text-sm text-slate-400 border-b border-white/5 last:border-0">{{ $t('pricing.features.customBanner') }}</li>
                </ul>
                <div v-if="form.plan === 'pro'" class="absolute top-3 right-3 w-7 h-7 bg-indigo-500 rounded-full flex items-center justify-center text-white font-bold">✓</div>
              </div>

              <!-- Enterprise Plan -->
              <div 
                class="relative bg-white/5 border-2 border-white/10 rounded-2xl p-6 cursor-pointer hover:bg-white/10 hover:border-white/20 transition-all" 
                :class="{ 'border-amber-500 bg-amber-500/10': form.plan === 'enterprise' }"
                @click="form.plan = 'enterprise'"
              >
                <div class="text-center mb-5 pt-2">
                  <span class="block text-lg font-bold mb-2 text-white">{{ $t('pricing.enterprise') }}</span>
                  <span class="text-3xl font-bold text-white">99€<small class="text-sm font-normal text-slate-400">{{ $t('pricing.perMonth') }}</small></span>
                </div>
                <ul class="space-y-2 mb-0">
                  <li class="p-2 text-sm text-slate-400 border-b border-white/5 last:border-0">{{ $t('pricing.features.models') }} {{ $t('pricing.features.unlimited') }}</li>
                  <li class="p-2 text-sm text-slate-400 border-b border-white/5 last:border-0">{{ $t('pricing.features.collections') }} {{ $t('pricing.features.unlimited') }}</li>
                  <li class="p-2 text-sm text-slate-400 border-b border-white/5 last:border-0">{{ $t('pricing.features.arViews') }} {{ $t('pricing.features.unlimited') }}</li>
                  <li class="p-2 text-sm text-slate-400 border-b border-white/5 last:border-0">{{ $t('pricing.features.exportCSV') }}</li>
                  <li class="p-2 text-sm text-slate-400 border-b border-white/5 last:border-0">{{ $t('pricing.features.prioritySupport') }}</li>
                </ul>
                <div v-if="form.plan === 'enterprise'" class="absolute top-3 right-3 w-7 h-7 bg-amber-500 rounded-full flex items-center justify-center text-white font-bold">✓</div>
              </div>
            </div>
          </div>

          <!-- Error Message -->
          <div v-if="error" class="bg-red-500/10 border border-red-500/30 rounded-xl p-3 mb-5 text-red-400 text-center text-sm">
            {{ error }}
          </div>

          <!-- Submit Button -->
          <button type="submit" class="w-full py-4 bg-gradient-to-r from-indigo-500 to-violet-600 text-white rounded-xl font-bold text-lg hover:-translate-y-0.5 hover:shadow-lg hover:shadow-indigo-500/30 transition-all disabled:opacity-70 disabled:cursor-not-allowed disabled:transform-none disabled:shadow-none" :disabled="loading">
            <span v-if="loading">{{ $t('common.loading') }}</span>
            <span v-else-if="token && form.plan !== 'free'">Procéder au paiement</span>
            <span v-else-if="token">{{ $t('common.dashboard') }}</span>
            <span v-else>{{ $t('auth.signup.button') }} {{ form.plan !== 'free' ? '→ Paiement' : '' }}</span>
          </button>
        </form>
        
        <p class="mt-6 text-center text-sm text-slate-400" v-if="!token">
          {{ $t('auth.signup.hasAccount') }} <NuxtLink to="/login" class="text-indigo-400 font-semibold hover:text-indigo-300 transition-colors">{{ $t('auth.signup.loginLink') }}</NuxtLink>
        </p>
      </div>
    </div>
    
    <div class="absolute top-[10%] -right-[200px] w-[600px] h-[600px] bg-indigo-500/10 rounded-full blur-[100px] pointer-events-none"></div>
    <div class="absolute bottom-[10%] -left-[200px] w-[600px] h-[600px] bg-pink-500/10 rounded-full blur-[100px] pointer-events-none"></div>
  </div>
</template>

<script setup lang="ts">
import { useAuth } from '~/composables/useAuth'
import { useToast } from '~/composables/useToast'

const { token, fetchUser } = useAuth()
const toast = useToast()
const router = useRouter()
const route = useRoute()

const form = ref({
  name: '',
  email: '',
  password: '',
  plan: 'free'
})

// Handle Plan Pre-selection
onMounted(() => {
  if (route.query.plan) {
    const plan = route.query.plan as string
    if (['free', 'pro', 'enterprise'].includes(plan)) {
      form.value.plan = plan
    }
  }
})

const loading = ref(false)
const error = ref('')

const handleSignup = async () => {
  error.value = ''
  loading.value = true

  try {
    // Only register if not already logged in
    if (!token.value) {
      const response = await fetch('/api/auth/register', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(form.value)
      })

      const data = await response.json()

      if (!response.ok) {
        if (data.errors) {
          // Validation errors
          const firstError = Object.values(data.errors)[0] as string[]
          throw new Error(firstError[0])
        }
        throw new Error(data.message || 'Erreur lors de l\'inscription')
      }

      // Save token and fetch user
      token.value = data.access_token
      await fetchUser()
      toast.success('Compte créé avec succès !')
    } else {
      // Already logged in, maybe retrying payment?
      console.log('User already logged in, proceeding to plan selection')
    }
    
    // Redirect based on plan
    // Redirect based on plan
    if (form.value.plan === 'free') {
      router.push('/dashboard')
    } else {
      loading.value = true // Keep loading state
      try {
        const checkout = await $fetch<any>('/api/subscription/checkout', {
          method: 'POST',
          headers: { Authorization: `Bearer ${token.value}` },
          body: { plan: form.value.plan }
        })
        
        if (checkout.url) {
          window.location.href = checkout.url
        } else {
          throw new Error('Url de paiement manquante')
        }
      } catch (e) {
        toast.error('Erreur lancement paiement. Veuillez réessayer.')
        // DO NOT redirect to dashboard on error - stay here as free user is technically created but payment failed
        // Should we delete user? No, they can login and upgrade later.
        // But for "SignUp flow", we shouldn't act like it "worked" if they wanted PRO.
        // Let's just catch and show error. They are logged in now anyway.
        // Maybe redirect to Pricing? No, stay here.
        loading.value = false
      }
    }
  } catch (e: any) {
    error.value = e.message || 'Une erreur est survenue'
  } finally {
    loading.value = false
  }
}
</script>
