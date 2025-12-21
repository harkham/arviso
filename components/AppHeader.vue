<template>
  <header class="app-header">
    <div class="container header-content">
      <NuxtLink to="/" class="logo">
        <span class="logo-text">ARVISO</span>
        <span class="logo-dot">.</span>
      </NuxtLink>

      <nav class="nav-links">
        <NuxtLink to="/pricing" class="nav-link">Tarifs</NuxtLink>
      </nav>

      <div class="header-right">
        <div class="auth-buttons" v-if="user">
          <span class="user-name">{{ user.name }}</span>
          <NuxtLink to="/dashboard" class="btn btn-ghost">Dashboard</NuxtLink>
          <NuxtLink to="/studio" class="btn btn-studio">✨ Studio</NuxtLink>
          <button @click="logout" class="btn btn-logout">Déconnexion</button>
        </div>
        <div class="auth-buttons" v-else>
          <NuxtLink to="/login" class="btn btn-ghost">Connexion</NuxtLink>
          <NuxtLink to="/signup" class="btn btn-primary">Commencer</NuxtLink>
        </div>
      </div>
    </div>
  </header>
</template>

<script setup lang="ts">
import { useAuth } from '~/composables/useAuth'
const { user, logout } = useAuth()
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

.user-name {
  color: var(--text-muted);
  font-size: 14px;
  padding-right: 10px;
  border-right: 1px solid var(--glass-border);
  margin-right: 10px;
}

.btn-studio {
  background: linear-gradient(135deg, #c084fc 0%, #818cf8 100%);
  color: white;
  border: none;
  box-shadow: 0 4px 14px rgba(192, 132, 252, 0.4);
}

.btn-studio:hover {
  transform: translateY(-1px);
  box-shadow: 0 6px 20px rgba(192, 132, 252, 0.6);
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

.lang-switcher {
  display: flex;
  gap: 4px;
  background: rgba(255,255,255,0.05);
  padding: 4px;
  border-radius: 8px;
}

.lang-btn {
  background: transparent;
  border: none;
  color: var(--text-muted);
  padding: 6px 10px;
  border-radius: 6px;
  font-size: 12px;
  font-weight: 600;
  cursor: pointer;
  transition: all 0.2s;
}

.lang-btn:hover {
  color: var(--text-color);
}

.lang-btn.active {
  background: var(--primary);
  color: white;
}
</style>
