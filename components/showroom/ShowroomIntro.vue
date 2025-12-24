<template>
  <div 
    class="fixed inset-0 z-[100] bg-black text-white flex flex-col items-center justify-center overflow-hidden font-mono select-none"
    @click="skip"
  >
    <!-- Background Grid Effect -->
    <div class="absolute inset-0 bg-[linear-gradient(rgba(255,255,255,0.03)_1px,transparent_1px),linear-gradient(90deg,rgba(255,255,255,0.03)_1px,transparent_1px)] bg-[size:50px_50px] [mask-image:radial-gradient(ellipse_at_center,black_40%,transparent_100%)] pointer-events-none"></div>

    <div class="relative z-10 flex flex-col items-center gap-8">
      <!-- Company Logo -->
      <div class="relative group">
        <div class="absolute -inset-10 bg-[var(--theme-color)]/20 blur-[50px] rounded-full opacity-0 animate-pulse-glow"></div>
        <img 
          v-if="showroom.company.logo" 
          :src="`/storage/${showroom.company.logo}`" 
          class="h-24 w-auto invert relative z-10 drop-shadow-[0_0_15px_rgba(255,255,255,0.5)] animate-logo-reveal"
        />
        <h1 v-else class="text-5xl font-bold uppercase tracking-[0.2em] relative z-10 animate-logo-reveal">
          {{ showroom.company.name }}
        </h1>
      </div>

      <!-- AR Icon Animation -->
      <div class="relative w-16 h-16 flex items-center justify-center opacity-0 animate-icon-reveal">
        <!-- Cube -->
        <div class="ar-cube">
          <div class="face front"></div>
          <div class="face back"></div>
          <div class="face right"></div>
          <div class="face left"></div>
          <div class="face top"></div>
          <div class="face bottom"></div>
        </div>
        <!-- Scan Line -->
        <div class="absolute w-[120%] h-[2px] bg-[var(--theme-color)] shadow-[0_0_10px_var(--theme-color)] animate-scan"></div>
        <!-- Rings -->
        <div class="absolute inset-0 border border-[var(--theme-color)] rounded-full animate-ping-slow opacity-20"></div>
      </div>

      <div class="text-[10px] tracking-[0.5em] text-slate-500 opacity-0 animate-text-reveal mt-4">
        INITIALIZING AR EXPERIENCE
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { onMounted } from 'vue'

const props = defineProps<{
  showroom: any
}>()

const emit = defineEmits(['complete'])

const skip = () => {
  emit('complete')
}

onMounted(() => {
  // Auto complete after animation
  setTimeout(() => {
    emit('complete')
  }, 4000)
})
</script>

<style scoped>
/* Keyframes */
@keyframes logo-reveal {
  0% { opacity: 0; transform: scale(0.8) translateY(20px); }
  100% { opacity: 1; transform: scale(1) translateY(0); }
}

@keyframes icon-reveal {
  0% { opacity: 0; }
  100% { opacity: 1; }
}

@keyframes text-reveal {
  0% { opacity: 0; letter-spacing: 0.1em; }
  100% { opacity: 1; letter-spacing: 0.5em; }
}

@keyframes pulse-glow {
  0%, 100% { opacity: 0.2; transform: scale(1); }
  50% { opacity: 0.5; transform: scale(1.2); }
}

@keyframes scan {
  0% { top: -20%; opacity: 0; }
  20% { opacity: 1; }
  80% { opacity: 1; }
  100% { top: 120%; opacity: 0; }
}

@keyframes cube-spin {
  0% { transform: rotateX(-15deg) rotateY(0deg); }
  100% { transform: rotateX(-15deg) rotateY(360deg); }
}

/* Animations Classes */
.animate-logo-reveal {
  animation: logo-reveal 1s cubic-bezier(0.2, 0.8, 0.2, 1) forwards;
}

.animate-pulse-glow {
  animation: pulse-glow 3s ease-in-out infinite;
}

.animate-icon-reveal {
  animation: icon-reveal 1s ease forwards 1s; /* Delay 1s */
}

.animate-text-reveal {
  animation: text-reveal 2s ease forwards 1.5s; /* Delay 1.5s */
}

.animate-scan {
  animation: scan 2s linear infinite;
}

.animate-ping-slow {
  animation: ping 3s cubic-bezier(0, 0, 0.2, 1) infinite;
}

/* 3D Cube CSS */
.ar-cube {
  position: relative;
  width: 30px;
  height: 30px;
  transform-style: preserve-3d;
  animation: cube-spin 4s linear infinite;
}

.face {
  position: absolute;
  width: 30px;
  height: 30px;
  background: rgba(var(--theme-rgb), 0.1);
  border: 1px solid var(--theme-color);
  box-shadow: 0 0 5px rgba(var(--theme-rgb), 0.5) inset;
}

.front  { transform: rotateY(0deg) translateZ(15px); }
.back   { transform: rotateY(180deg) translateZ(15px); }
.right  { transform: rotateY(90deg) translateZ(15px); }
.left   { transform: rotateY(-90deg) translateZ(15px); }
.top    { transform: rotateX(90deg) translateZ(15px); }
.bottom { transform: rotateX(-90deg) translateZ(15px); }
</style>
