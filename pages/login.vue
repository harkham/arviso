<script setup lang="ts">
const { login } = useAuth()
const toast = useToast()
const email = ref('')
const password = ref('')
const loading = ref(false)
const error = ref('')

const handleLogin = async () => {
  error.value = ''
  loading.value = true
  const success = await login({ email: email.value, password: password.value })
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
  <div class="auth-page">
    <AppHeader />
    
    <div class="auth-container">
      <div class="auth-card">
        <h2>{{ $t('auth.login.title') }}</h2>
        <p class="auth-subtitle">{{ $t('auth.login.subtitle') }}</p>
        
        <form @submit.prevent="handleLogin" class="auth-form">
          <div class="form-group">
            <label for="email">{{ $t('auth.login.emailLabel') }}</label>
            <input v-model="email" type="email" id="email" placeholder="you@company.com" required>
          </div>
          
          <div class="form-group">
            <label for="password">{{ $t('auth.login.passwordLabel') }}</label>
            <input v-model="password" type="password" id="password" required>
          </div>

          <div v-if="error" class="error-message">{{ error }}</div>
          
          <button type="submit" :disabled="loading" class="btn btn-primary btn-block">
            {{ loading ? $t('common.loading') : $t('auth.login.button') }}
          </button>
        </form>
        
        <p class="auth-footer">
          {{ $t('auth.login.noAccount') }} <NuxtLink to="/signup">{{ $t('auth.login.createAccount') }}</NuxtLink>
        </p>
      </div>
    </div>
    
    <div class="glow glow-1"></div>
  </div>
</template>

<style scoped>
.auth-page {
  min-height: 100vh;
  display: flex;
  align-items: center;
  justify-content: center;
  padding-top: var(--header-height);
  position: relative;
  overflow: hidden;
}

.auth-container {
  width: 100%;
  max-width: 440px;
  padding: 20px;
  position: relative;
  z-index: 10;
}

.auth-card {
  background: var(--glass-bg);
  backdrop-filter: blur(20px);
  border: 1px solid var(--glass-border);
  border-radius: 24px;
  padding: 40px;
  box-shadow: 0 20px 40px rgba(0,0,0,0.2);
}

h2 {
  font-size: 32px;
  margin: 0 0 8px;
  text-align: center;
}

.auth-subtitle {
  text-align: center;
  color: var(--text-muted);
  margin-bottom: 32px;
}

.form-group {
  margin-bottom: 20px;
}

label {
  display: block;
  margin-bottom: 8px;
  font-size: 14px;
  font-weight: 500;
  color: var(--text-color);
}

input {
  width: 100%;
  padding: 12px 16px;
  background: rgba(0, 0, 0, 0.2);
  border: 1px solid var(--glass-border);
  border-radius: 12px;
  color: white;
  font-size: 16px;
  transition: all 0.2s;
  font-family: inherit;
}

input:focus {
  outline: none;
  border-color: var(--primary);
  background: rgba(0, 0, 0, 0.3);
}

.btn-primary {
  width: 100%;
  padding: 14px;
  background: var(--primary);
  color: white;
  border: none;
  border-radius: 12px;
  font-weight: 600;
  font-size: 16px;
  cursor: pointer;
  transition: background 0.2s;
}

.btn-primary:hover {
  background: var(--primary-dark);
}

.btn-primary:disabled {
  opacity: 0.7;
  cursor: not-allowed;
}

.error-message {
  background: rgba(239, 68, 68, 0.1);
  border: 1px solid rgba(239, 68, 68, 0.3);
  border-radius: 12px;
  padding: 12px 16px;
  color: #f87171;
  margin-bottom: 16px;
  text-align: center;
  font-size: 14px;
}

.auth-footer {
  margin-top: 24px;
  text-align: center;
  font-size: 14px;
  color: var(--text-muted);
}

.auth-footer a {
  color: var(--primary);
  text-decoration: none;
  font-weight: 600;
}

.glow {
  position: absolute;
  width: 600px;
  height: 600px;
  border-radius: 50%;
  filter: blur(80px);
  opacity: 0.15;
  pointer-events: none;
}

.glow-1 {
  background: var(--secondary);
  top: 50%;
  left: 50%;
  transform: translate(-50%, -50%);
}
</style>
