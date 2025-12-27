<script setup lang="ts">
// Wrapper component for the Hero Visual
import HeroVisualV12 from './HeroVisualV12.vue'
</script>

<template>
  <div class="relative w-full h-full flex flex-col items-center justify-center">
    
    <!-- Visual Area -->
    <div class="relative w-full h-full flex-1">
        <Transition name="fade" mode="out-in">
            <HeroVisualV12 />
        </Transition>
    </div>

  </div>
</template>

<style scoped>
.fade-enter-active,
.fade-leave-active {
  transition: opacity 0.3s ease;
}

.fade-enter-from,
.fade-leave-to {
  opacity: 0;
}
</style>
