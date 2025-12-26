<script setup lang="ts">
const { login } = useAuth()
const toast = useToast()
const email = ref('')
const password = ref('')
const remember = ref(false)
const loading = ref(false)
const error = ref('')

const handleLogin = async () => {
  error.value = ''
  loading.value = true
  const success = await login({ email: email.value, password: password.value }, remember.value)
  loading.value = false

  if (success) {
    toast.success('Connexion réussie !')
    navigateTo('/dashboard')
  } else {
    error.value = 'Email ou mot de passe incorrect'
  }
}
</script>

<template>
  <div class="min-h-screen flex items-center justify-center pt-20 relative overflow-hidden bg-slate-900">
    <AppHeader />
    
    <div class="w-full max-w-[440px] p-5 relative z-10">
      <div class="bg-slate-800/50 backdrop-blur-xl border border-white/10 rounded-3xl p-10 shadow-2xl">
        <h2 class="text-3xl font-bold text-center mb-2 text-white">{{ $t('auth.login.title') }}</h2>
        <p class="text-center text-slate-400 mb-8">{{ $t('auth.login.subtitle') }}</p>
        
        <form @submit.prevent="handleLogin" class="space-y-5">
          <div>
            <label for="email" class="block mb-2 text-sm font-medium text-slate-200">{{ $t('auth.login.emailLabel') }}</label>
            <input v-model="email" type="email" id="email" placeholder="you@company.com" required 
              class="w-full px-4 py-3 bg-slate-900/50 border border-white/10 rounded-xl text-white placeholder-slate-500 focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 transition-all">
          </div>
          
          <div>
            <label for="password" class="block mb-2 text-sm font-medium text-slate-200">{{ $t('auth.login.passwordLabel') }}</label>
            <input v-model="password" type="password" id="password" required
              class="w-full px-4 py-3 bg-slate-900/50 border border-white/10 rounded-xl text-white focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 transition-all">
          </div>

          <div class="flex items-center justify-between">
            <label class="flex items-center gap-2 cursor-pointer">
              <input v-model="remember" type="checkbox" class="w-4 h-4 rounded border-white/20 bg-slate-900/50 text-indigo-500 focus:ring-indigo-500 focus:ring-offset-0 cursor-pointer">
              <span class="text-sm text-slate-400">{{ $t('auth.login.rememberMe') }}</span>
            </label>
            <NuxtLink to="/forgot-password" class="text-sm text-indigo-400 hover:text-indigo-300 transition-colors">
              {{ $t('auth.login.forgotPassword') }}
            </NuxtLink>
          </div>

          <div v-if="error" class="bg-red-500/10 border border-red-500/30 rounded-xl p-3 text-red-400 text-center text-sm">
            {{ error }}
          </div>
          
          <button type="submit" :disabled="loading" 
            class="w-full py-3.5 bg-indigo-600 text-white rounded-xl font-bold hover:bg-indigo-700 transition-all disabled:opacity-70 disabled:cursor-not-allowed shadow-lg shadow-indigo-500/20">
            {{ loading ? $t('common.loading') : $t('auth.login.button') }}
          </button>
        </form>
        
        <p class="mt-6 text-center text-sm text-slate-400">
          {{ $t('auth.login.noAccount') }} <NuxtLink to="/signup" class="text-indigo-400 font-semibold hover:text-indigo-300 transition-colors">{{ $t('auth.login.createAccount') }}</NuxtLink>
        </p>
      </div>
    </div>
    
    <!-- Background Glow -->
    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[600px] h-[600px] bg-indigo-500/10 rounded-full blur-[80px] pointer-events-none"></div>
  </div>
</template>
