<script setup lang="ts">
// Simple, abstract visual for the hero section to replace the heavy 3D scene
</script>

<template>
  <div class="relative w-full h-full min-h-[400px] flex items-center justify-center">
    <!-- Abstract composed visual using CSS/SVG elements -->
    <div class="relative w-[300px] h-[400px] lg:w-[380px] lg:h-[500px]">
      
      <!-- Levitating Glass Cards -->
      <div class="absolute top-10 left-0 w-full h-full bg-gradient-to-br from-white/5 to-white/0 border border-white/10 rounded-[40px] backdrop-blur-xl transform -rotate-6 transition-transform duration-[3s] ease-in-out hover:rotate-0 hover:scale-105 z-10 shadow-2xl shadow-indigo-500/20"></div>
      
      <div class="absolute top-0 right-10 w-full h-full bg-gradient-to-tr from-indigo-500/10 to-purple-500/10 border border-white/10 rounded-[40px] backdrop-blur-lg transform rotate-6 transition-transform duration-[4s] ease-in-out hover:rotate-0 z-20 shadow-2xl shadow-purple-500/20 flex flex-col overflow-hidden">
        <!-- Mock UI Elements -->
        <div class="h-full w-full relative overflow-hidden">
           <div class="absolute -top-[100px] -right-[100px] w-[300px] h-[300px] bg-indigo-500/30 rounded-full blur-[80px]"></div>
           <div class="absolute bottom-[50px] -left-[50px] w-[200px] h-[200px] bg-purple-500/30 rounded-full blur-[60px]"></div>
           
           <div class="relative z-10 p-8 flex flex-col h-full justify-between">
              <div class="space-y-4">
                <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center text-3xl shadow-lg">✨</div>
                <div class="h-4 w-2/3 bg-white/10 rounded-full"></div>
                <div class="h-4 w-1/2 bg-white/10 rounded-full"></div>
              </div>

              <div class="space-y-3">
                 <div class="p-4 rounded-xl bg-white/5 border border-white/10 flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full bg-emerald-500/20 flex items-center justify-center text-emerald-400">AR</div>
                    <div class="flex-1">
                      <div class="h-2 w-20 bg-white/10 rounded-full mb-1.5"></div>
                      <div class="h-2 w-12 bg-white/5 rounded-full"></div>
                    </div>
                 </div>
                 <div class="p-4 rounded-xl bg-white/5 border border-white/10 flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full bg-orange-500/20 flex items-center justify-center text-orange-400">3D</div>
                    <div class="flex-1">
                      <div class="h-2 w-20 bg-white/10 rounded-full mb-1.5"></div>
                      <div class="h-2 w-12 bg-white/5 rounded-full"></div>
                    </div>
                 </div>
              </div>
           </div>
        </div>
      </div>

      <!-- Floating Particles -->
      <div class="absolute -top-10 -right-10 w-20 h-20 bg-gradient-to-br from-indigo-500 to-purple-500 rounded-2xl rotate-12 blur-sm opacity-60 animate-float-slow"></div>
      <div class="absolute -bottom-5 -left-12 w-16 h-16 bg-gradient-to-br from-emerald-400 to-cyan-500 rounded-full blur-md opacity-40 animate-float-delayed"></div>

    </div>
  </div>
</template>

<style scoped>
@keyframes float {
  0%, 100% { transform: translateY(0) rotate(12deg); }
  50% { transform: translateY(-20px) rotate(15deg); }
}
@keyframes float-delayed {
  0%, 100% { transform: translateY(0) scale(1); }
  50% { transform: translateY(-15px) scale(1.1); }
}

.animate-float-slow {
  animation: float 6s ease-in-out infinite;
}
.animate-float-delayed {
  animation: float-delayed 7s ease-in-out infinite 1s;
}
</style>
