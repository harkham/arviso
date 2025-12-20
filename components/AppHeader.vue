<template>
  <header class="app-header">
    <div class="container header-content">
      <NuxtLink to="/" class="logo">
        <span class="logo-text">ARVISO</span>
        <span class="logo-dot">.</span>
      </NuxtLink>

      <nav class="nav-links">
        <!-- Add more links here if needed -->
      </nav>

      <div class="auth-buttons" v-if="user">
        <NuxtLink to="/dashboard" class="btn btn-ghost">Dashboard</NuxtLink>
        <NuxtLink to="/studio" class="btn btn-primary">Open Studio</NuxtLink>
      </div>
      <div class="auth-buttons" v-else>
        <NuxtLink to="/login" class="btn btn-ghost">Log In</NuxtLink>
        <NuxtLink to="/signup" class="btn btn-primary">Get Started</NuxtLink>
      </div>
    </div>
  </header>
</template>

<script setup lang="ts">
import { useAuth } from '~/composables/useAuth'
const { user } = useAuth()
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
</style>
