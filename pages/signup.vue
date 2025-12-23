<template>
  <div class="auth-page">
    <AppHeader />
    
    <div class="signup-container">
      <div class="signup-card">
        <h1>{{ $t('auth.signup.title') }}</h1>
        <p class="signup-subtitle">{{ $t('auth.signup.subtitle') }}</p>
        
        <form @submit.prevent="handleSignup" class="signup-form">
          <!-- Form Fields (Only if not logged in) -->
          <div v-if="!token" class="form-section">
            <div class="form-group">
              <label for="name">{{ $t('auth.signup.nameLabel') }}</label>
              <input 
                type="text" 
                id="name" 
                v-model="form.name"
                placeholder="Jean Dupont" 
                required
              >
            </div>
            
            <div class="form-group">
              <label for="email">{{ $t('auth.signup.emailLabel') }}</label>
              <input 
                type="email" 
                id="email" 
                v-model="form.email"
                placeholder="vous@entreprise.com" 
                required
              >
            </div>
            
            <div class="form-group">
              <label for="password">{{ $t('auth.signup.passwordLabel') }}</label>
              <input 
                type="password" 
                id="password" 
                v-model="form.password"
                placeholder="Minimum 8 caractères" 
                required
                minlength="8"
              >
            </div>
          </div>

          <!-- Already Logged In Message -->
          <!-- Already Logged In Message -->
          <div v-else class="logged-in-message">
            <p>👋 {{ $t('dashboard.welcome') }} !</p>
            <p class="email-display">{{ $t('auth.signup.hasAccount') }}</p>
          </div>

          <!-- Plan Selection -->
          <div class="plan-section">
            <h3>{{ token ? 'Confirmez votre choix' : 'Choisissez votre plan' }}</h3>
            <div class="plan-cards">
              <!-- Free Plan -->
              <div 
                class="plan-card free" 
                :class="{ selected: form.plan === 'free' }"
                @click="form.plan = 'free'"
              >
                <div class="plan-header">
                  <span class="plan-name">{{ $t('pricing.free') }}</span>
                  <span class="plan-price">0€</span>
                </div>
                <ul class="plan-features">
                  <li>3 {{ $t('pricing.features.models') }}</li>
                  <li>1 {{ $t('pricing.features.collections') }}</li>
                  <li>500 {{ $t('pricing.features.arViews') }}</li>
                  <li>{{ $t('pricing.features.basicShowroom') }}</li>
                </ul>
                <div class="plan-check" v-if="form.plan === 'free'">✓</div>
              </div>

              <!-- Pro Plan -->
              <div 
                class="plan-card pro" 
                :class="{ selected: form.plan === 'pro' }"
                @click="form.plan = 'pro'"
              >
                <div class="plan-badge">{{ $t('pricing.popular') }}</div>
                <div class="plan-header">
                  <span class="plan-name">{{ $t('pricing.pro') }}</span>
                  <span class="plan-price">29€<small>{{ $t('pricing.perMonth') }}</small></span>
                </div>
                <ul class="plan-features">
                  <li>25 {{ $t('pricing.features.models') }}</li>
                  <li>10 {{ $t('pricing.features.collections') }}</li>
                  <li>10K {{ $t('pricing.features.arViews') }}</li>
                  <li>{{ $t('pricing.features.fullAnalytics') }}</li>
                  <li>{{ $t('pricing.features.customBanner') }}</li>
                </ul>
                <div class="plan-check" v-if="form.plan === 'pro'">✓</div>
              </div>

              <!-- Enterprise Plan -->
              <div 
                class="plan-card enterprise" 
                :class="{ selected: form.plan === 'enterprise' }"
                @click="form.plan = 'enterprise'"
              >
                <div class="plan-header">
                  <span class="plan-name">{{ $t('pricing.enterprise') }}</span>
                  <span class="plan-price">99€<small>{{ $t('pricing.perMonth') }}</small></span>
                </div>
                <ul class="plan-features">
                  <li>{{ $t('pricing.features.models') }} {{ $t('pricing.features.unlimited') }}</li>
                  <li>{{ $t('pricing.features.collections') }} {{ $t('pricing.features.unlimited') }}</li>
                  <li>{{ $t('pricing.features.arViews') }} {{ $t('pricing.features.unlimited') }}</li>
                  <li>{{ $t('pricing.features.exportCSV') }}</li>
                  <li>{{ $t('pricing.features.prioritySupport') }}</li>
                </ul>
                <div class="plan-check" v-if="form.plan === 'enterprise'">✓</div>
              </div>
            </div>
          </div>

          <!-- Error Message -->
          <div v-if="error" class="error-message">
            {{ error }}
          </div>

          <!-- Submit Button -->
          <button type="submit" class="btn-signup" :disabled="loading">
            <span v-if="loading">{{ $t('common.loading') }}</span>
            <span v-else-if="token && form.plan !== 'free'">Procéder au paiement</span>
            <span v-else-if="token">{{ $t('common.dashboard') }}</span>
            <span v-else>{{ $t('auth.signup.button') }} {{ form.plan !== 'free' ? '→ Paiement' : '' }}</span>
          </button>
        </form>
        
        <p class="signup-footer" v-if="!token">
          {{ $t('auth.signup.hasAccount') }} <NuxtLink to="/login">{{ $t('auth.signup.loginLink') }}</NuxtLink>
        </p>
      </div>
    </div>
    
    <div class="glow glow-1"></div>
    <div class="glow glow-2"></div>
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

<style scoped>
.auth-page {
  min-height: 100vh;
  padding-top: calc(var(--header-height) + 40px);
  padding-bottom: 60px;
  position: relative;
  overflow: hidden;
}

.signup-container {
  max-width: 900px;
  margin: 0 auto;
  padding: 0 20px;
  position: relative;
  z-index: 10;
}

.signup-card {
  background: var(--glass-bg);
  backdrop-filter: blur(20px);
  border: 1px solid var(--glass-border);
  border-radius: 24px;
  padding: 48px;
}

h1 {
  font-size: 36px;
  margin: 0 0 8px;
  text-align: center;
  background: linear-gradient(135deg, #fff 0%, #94a3b8 100%);
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
}

.signup-subtitle {
  text-align: center;
  color: var(--text-muted);
  margin-bottom: 40px;
  font-size: 18px;
}

.form-section {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
  gap: 20px;
  margin-bottom: 40px;
}

.form-group {
  display: flex;
  flex-direction: column;
}

.form-group label {
  margin-bottom: 8px;
  font-size: 14px;
  font-weight: 500;
  color: var(--text-color);
}

.form-group input {
  padding: 14px 16px;
  background: rgba(0, 0, 0, 0.3);
  border: 1px solid var(--glass-border);
  border-radius: 12px;
  color: white;
  font-size: 16px;
  transition: all 0.2s;
}

.form-group input:focus {
  outline: none;
  border-color: var(--primary);
  background: rgba(0, 0, 0, 0.4);
}

/* Logged In Message */
.logged-in-message {
  text-align: center;
  margin-bottom: 30px;
  padding: 20px;
  background: rgba(16, 185, 129, 0.1);
  border: 1px solid rgba(16, 185, 129, 0.3);
  border-radius: 12px;
}

.logged-in-message p:first-child {
  font-size: 18px;
  font-weight: 600;
  color: #10b981;
  margin-bottom: 8px;
}

.email-display {
  color: var(--text-color);
  font-size: 14px;
  opacity: 0.8;
}

/* Plan Section */
.plan-section {
  margin-bottom: 32px;
}

.plan-section h3 {
  text-align: center;
  font-size: 20px;
  margin-bottom: 24px;
  color: var(--text-muted);
}

.plan-cards {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 20px;
}

.plan-card {
  position: relative;
  background: rgba(255, 255, 255, 0.03);
  border: 2px solid var(--glass-border);
  border-radius: 16px;
  padding: 24px;
  cursor: pointer;
  transition: all 0.3s;
}

.plan-card:hover {
  border-color: rgba(255, 255, 255, 0.2);
  background: rgba(255, 255, 255, 0.05);
}

/* Free (Green) */
.plan-card.free.selected {
  border-color: #10b981;
  background: rgba(16, 185, 129, 0.1);
}

.plan-card.free .plan-check {
  background: #10b981;
}

/* Pro (Purple) */
.plan-card.pro {
  border-color: rgba(139, 92, 246, 0.3);
}

.plan-card.pro.selected {
  border-color: #8b5cf6;
  background: rgba(139, 92, 246, 0.1);
}

/* Enterprise (Orange) */
.plan-card.enterprise {
  border-color: rgba(245, 158, 11, 0.3);
}

.plan-card.enterprise.selected {
  border-color: #f59e0b;
  background: rgba(245, 158, 11, 0.1);
}

.plan-badge {
  position: absolute;
  top: -12px;
  left: 50%;
  transform: translateX(-50%);
  background: linear-gradient(135deg, #8b5cf6, #6366f1);
  color: white;
  font-size: 12px;
  font-weight: 700;
  border-radius: 20px;
  text-transform: uppercase;
  padding: 4px 16px;
  box-shadow: 0 4px 12px rgba(99, 102, 241, 0.4);
}

.plan-header {
  text-align: center;
  margin-bottom: 20px;
  padding-top: 8px;
}

.plan-name {
  display: block;
  font-size: 18px;
  font-weight: 600;
  margin-bottom: 8px;
}

.plan-price {
  font-size: 32px;
  font-weight: 700;
}

.plan-price small {
  font-size: 14px;
  font-weight: 400;
  color: var(--text-muted);
}

.plan-features {
  list-style: none;
  padding: 0;
  margin: 0;
}

.plan-features li {
  padding: 8px 0;
  font-size: 14px;
  color: var(--text-muted);
  border-bottom: 1px solid rgba(255, 255, 255, 0.05);
}

.plan-features li:last-child {
  border-bottom: none;
}

.plan-check {
  position: absolute;
  top: 12px;
  right: 12px;
  width: 28px;
  height: 28px;
  background: var(--primary);
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  color: white;
  font-weight: 700;
}

.plan-card.pro .plan-check {
  background: #8b5cf6;
}

.plan-card.enterprise .plan-check {
  background: #f59e0b;
}

/* Error Message */
.error-message {
  background: rgba(239, 68, 68, 0.1);
  border: 1px solid rgba(239, 68, 68, 0.3);
  border-radius: 12px;
  padding: 12px 16px;
  color: #f87171;
  margin-bottom: 20px;
  text-align: center;
}

/* Submit Button */
.btn-signup {
  width: 100%;
  padding: 18px;
  background: linear-gradient(135deg, var(--primary), #8b5cf6);
  color: white;
  border: none;
  border-radius: 14px;
  font-weight: 600;
  font-size: 18px;
  cursor: pointer;
  transition: all 0.3s;
}

.btn-signup:hover:not(:disabled) {
  transform: translateY(-2px);
  box-shadow: 0 10px 30px rgba(99, 102, 241, 0.4);
}

.btn-signup:disabled {
  opacity: 0.7;
  cursor: not-allowed;
}

.signup-footer {
  margin-top: 24px;
  text-align: center;
  font-size: 14px;
  color: var(--text-muted);
}

.signup-footer a {
  color: var(--primary);
  text-decoration: none;
  font-weight: 600;
}

/* Glows */
.glow {
  position: absolute;
  width: 600px;
  height: 600px;
  border-radius: 50%;
  filter: blur(100px);
  opacity: 0.1;
  pointer-events: none;
}

.glow-1 {
  background: var(--primary);
  top: 10%;
  right: -200px;
}

.glow-2 {
  background: var(--secondary);
  bottom: 10%;
  left: -200px;
}

/* Responsive */
@media (max-width: 768px) {
  .signup-card {
    padding: 32px 24px;
  }
  
  h1 {
    font-size: 28px;
  }
  
  .plan-cards {
    grid-template-columns: 1fr;
    gap: 16px;
  }
  
  .plan-card.popular {
    order: -1;
  }
  
  .form-section {
    grid-template-columns: 1fr;
  }
}
</style>
