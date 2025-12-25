<template>
  <NuxtLayout>
    <NuxtErrorBoundary>
      <NuxtPage />
      <template #error="{ error }">
        <div style="padding: 20px; color: red;">
          <h2>An error occurred:</h2>
          <pre>{{ error }}</pre>
        </div>
      </template>
    </NuxtErrorBoundary>
    <ToastNotifications />
    <CookieBanner />
  </NuxtLayout>
</template>

<script setup lang="ts">
import CookieBanner from '~/components/CookieBanner.vue'
</script>


