<template>
  <header class="app-header">
    <div class="container header-content">
      <NuxtLink to="/" class="logo">
        <span class="logo-text">ARVISO</span>
        <span class="logo-dot">.</span>
      </NuxtLink>

      <nav class="nav-links">
        <NuxtLink to="/pricing" class="nav-link">{{ $t('common.pricing') }}</NuxtLink>
      </nav>

      <div class="header-right">
        <div class="auth-buttons" v-if="user || token">
          <NuxtLink to="/dashboard" class="btn btn-ghost">{{ $t('common.dashboard') }}</NuxtLink>

          <div class="user-menu">
            <button class="user-menu-trigger" @click="showMenu = !showMenu">
              <span class="user-avatar">{{ userInitials }}</span>
            </button>
            <div v-if="showMenu" class="user-dropdown" @click="showMenu = false">
              <NuxtLink to="/dashboard/profile" class="dropdown-item">👤 {{ $t('header.profile') }}</NuxtLink>
              <NuxtLink to="/dashboard/subscription" class="dropdown-item">💳 {{ $t('header.subscription') }}</NuxtLink>
              <button @click="logout" class="dropdown-item logout">🚪 {{ $t('common.logout') }}</button>
            </div>
          </div>
        </div>
        <div class="auth-buttons" v-else>
          <NuxtLink to="/login" class="btn btn-ghost">{{ $t('common.login') }}</NuxtLink>
          <NuxtLink to="/signup" class="btn btn-primary">{{ $t('common.signup') }}</NuxtLink>
        </div>
        
        <!-- Language Switcher -->
        <button class="lang-btn" @click="switchLocale">
          {{ locale === 'fr' ? '🇫🇷' : '🇬🇧' }}
        </button>
      </div>
    </div>
  </header>
</template>

<script setup lang="ts">
import { ref } from 'vue'
import { useAuth } from '~/composables/useAuth'

const { user, token, logout, fetchUser } = useAuth()
const showMenu = ref(false)

// Initials computed for reactivity
const userInitials = computed(() => {
  return user.value?.name?.charAt(0) || '?'
})

// Ensure user data is present on mount
onMounted(async () => {
  if (token.value && !user.value) {
    await fetchUser()
  }
})

// i18n
const { locale, setLocale } = useI18n()

const switchLocale = () => {
  setLocale(locale.value === 'fr' ? 'en' : 'fr')
}
</script>

<style scoped>
.app-header {
  height: var(--header-height);
  width: 100%;
  position: fixed;
  top: 0;
  left: 0;
  z-index: 100;
  background: var(--glass-bg);
  backdrop-filter: blur(12px);
  border-bottom: 1px solid var(--glass-border);
}

.container {
  max-width: var(--container-width);
  margin: 0 auto;
  padding: 0 20px;
  height: 100%;
  display: flex;
  align-items: center;
  justify-content: space-between;
}

.logo {
  text-decoration: none;
  font-size: 24px;
  font-weight: 700;
  letter-spacing: -0.5px;
  color: var(--text-color);
  display: flex;
  align-items: center;
}

.logo-text {
  background: linear-gradient(135deg, #fff 0%, #94a3b8 100%);
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
}

.logo-dot {
  color: var(--primary);
  font-size: 24px;
  line-height: 1;
}

.auth-buttons {
  display: flex;
  gap: 16px;
  align-items: center;
}

.btn {
  text-decoration: none;
  padding: 10px 20px;
  border-radius: 12px;
  font-weight: 600;
  font-size: 14px;
  transition: all 0.2s ease;
}

.btn-ghost {
  color: var(--text-muted);
}

.btn-ghost:hover {
  color: var(--text-color);
}

.btn-primary {
  background: var(--primary);
  color: white;
  box-shadow: 0 4px 14px rgba(99, 102, 241, 0.4);
}

.btn-primary:hover {
  background: var(--primary-dark);
  transform: translateY(-1px);
  box-shadow: 0 6px 20px rgba(99, 102, 241, 0.6);
}

.lang-btn {
  background: transparent;
  border: 1px solid var(--glass-border);
  font-size: 20px;
  cursor: pointer;
  padding: 6px 10px;
  border-radius: 8px;
  transition: all 0.2s;
}

.lang-btn:hover {
  background: rgba(255, 255, 255, 0.1);
  transform: scale(1.05);
}


.btn-logout {
  background: transparent;
  border: 1px solid rgba(239, 68, 68, 0.3);
  color: #ef4444;
  cursor: pointer;
}

.btn-logout:hover {
  background: rgba(239, 68, 68, 0.1);
  border-color: #ef4444;
}

.header-right {
  display: flex;
  align-items: center;
  gap: 20px;
}

.nav-link {
  color: var(--text-muted);
  text-decoration: none;
  font-weight: 500;
  transition: color 0.2s;
}

.nav-link:hover {
  color: var(--text-color);
}

/* Responsive Mobile */
@media (max-width: 768px) {
  .container {
    padding: 0 12px;
  }
  
  .logo {
    font-size: 20px;
  }
  
  .nav-links {
    display: none;
  }
  
  .auth-buttons {
    gap: 8px;
  }
  
  .btn {
    padding: 8px 12px;
    font-size: 12px;
  }
  
  .btn-ghost {
    display: none;
  }
  

  
  .btn-logout {
    padding: 8px 12px;
  }
}

@media (max-width: 480px) {
  .btn-logout {
    display: none;
  }
}

/* User Menu Dropdown */
.user-menu {
  position: relative;
}

.user-menu-trigger {
  background: transparent;
  border: none;
  cursor: pointer;
  padding: 0;
}

.user-avatar {
  width: 36px;
  height: 36px;
  background: linear-gradient(135deg, var(--primary), #8b5cf6);
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  font-weight: 600;
  font-size: 14px;
  color: white;
  text-transform: uppercase;
}

.user-dropdown {
  position: absolute;
  top: calc(100% + 8px);
  right: 0;
  background: #1a1a2e;
  border: 1px solid var(--glass-border);
  border-radius: 12px;
  min-width: 180px;
  padding: 8px;
  box-shadow: 0 10px 40px rgba(0, 0, 0, 0.5);
  z-index: 1000;
}

.dropdown-item {
  display: block;
  width: 100%;
  padding: 10px 14px;
  border: none;
  background: transparent;
  color: white;
  text-decoration: none;
  font-size: 14px;
  text-align: left;
  border-radius: 8px;
  cursor: pointer;
  transition: background 0.2s;
}

.dropdown-item:hover {
  background: rgba(255, 255, 255, 0.1);
}

.dropdown-item.logout {
  color: #ef4444;
  margin-top: 4px;
  border-top: 1px solid var(--glass-border);
  border-radius: 0 0 8px 8px;
  padding-top: 14px;
}
</style>
