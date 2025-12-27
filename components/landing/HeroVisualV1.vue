<script setup lang="ts">
// Visual representation: High-end Mobile App experience (Catalogue + AR)
</script>

<template>
  <div class="relative w-full h-full min-h-[500px] flex items-center justify-center -ml-10 lg:ml-0">
    <div class="relative w-[300px] h-[500px]">
      
      <!-- Phone 1 (Showroom List) -->
      <!-- Animation: Starts at back, moves to front, then back -->
      <div class="absolute top-0 left-0 w-[240px] h-[480px] bg-slate-900 border border-white/10 rounded-[35px] transform transition-all duration-1000 ease-in-out z-10 shadow-2xl shadow-indigo-500/20 overflow-hidden group animate-cycle-2">
        <!-- Shine Effect -->
        <div class="absolute inset-0 bg-gradient-to-tr from-transparent via-white/5 to-transparent skew-x-12 translate-x-[-200%] animate-shine opacity-50"></div>
        
        <!-- Screen Content -->
        <div class="w-full h-full bg-slate-800/50 backdrop-blur-md flex flex-col relative z-10">
           <!-- StatusBar -->
           <div class="h-8 w-full flex items-center justify-between px-6 pt-2">
             <div class="w-12 h-3 bg-white/10 rounded-full"></div>
             <div class="flex gap-1.5">
               <div class="w-2 h-2 rounded-full bg-white/20"></div>
               <div class="w-2 h-2 rounded-full bg-white/20"></div>
             </div>
           </div>

           <!-- App Header -->
           <div class="px-6 py-4 border-b border-white/5">
             <div class="w-8 h-8 rounded-lg bg-indigo-500/20 mb-3 flex items-center justify-center text-indigo-400 text-xs font-bold">AR</div>
             <div class="h-3 w-2/3 bg-white/20 rounded-full mb-2"></div>
             <div class="h-2 w-1/3 bg-white/10 rounded-full"></div>
           </div>

           <!-- Product List -->
           <div class="p-4 space-y-4 flex-1">
             <div class="flex gap-3 p-3 rounded-2xl bg-white/5 border border-white/5">
               <div class="w-12 h-12 rounded-lg bg-gradient-to-br from-indigo-500/20 to-purple-500/20"></div>
               <div class="flex-1 py-1">
                 <div class="h-2 w-20 bg-white/20 rounded-full mb-2"></div>
                 <div class="h-2 w-12 bg-white/10 rounded-full"></div>
               </div>
             </div>
             <div class="flex gap-3 p-3 rounded-2xl bg-white/5 border border-white/5">
               <div class="w-12 h-12 rounded-lg bg-gradient-to-br from-emerald-500/20 to-cyan-500/20"></div>
               <div class="flex-1 py-1">
                 <div class="h-2 w-20 bg-white/20 rounded-full mb-2"></div>
                 <div class="h-2 w-12 bg-white/10 rounded-full"></div>
               </div>
             </div>
             <!-- Active Item -->
             <div class="flex gap-3 p-3 rounded-2xl bg-indigo-500/20 border border-indigo-500/30 relative overflow-hidden">
                <div class="absolute inset-0 bg-indigo-500/10 animate-pulse"></div>
               <div class="w-12 h-12 rounded-lg bg-indigo-500 flex items-center justify-center relative z-10 shadow-lg p-2">
                 <!-- Small Cube Icon -->
                  <svg viewBox="0 0 24 24" fill="none" class="w-full h-full text-white" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path>
                    <polyline points="3.27 6.96 12 12.01 20.73 6.96"></polyline>
                    <line x1="12" y1="22.08" x2="12" y2="12"></line>
                  </svg>
               </div>
               <div class="flex-1 py-1 relative z-10">
                 <div class="h-2 w-24 bg-white rounded-full mb-2 shadow-[0_0_10px_rgba(255,255,255,0.3)]"></div>
                 <div class="flex items-center gap-2">
                    <div class="h-2 w-16 bg-indigo-300/50 rounded-full"></div>
                    <div class="px-1.5 py-0.5 rounded text-[8px] bg-indigo-500 text-white font-bold">VIEW</div>
                 </div>
               </div>
             </div>
           </div>
        </div>
      </div>
      
      <!-- Phone 2 (AR Experience) -->
      <!-- Animation: Starts at front, moves to back, then front -->
      <div class="absolute top-0 left-0 w-[240px] h-[480px] bg-slate-900 border border-indigo-500/30 rounded-[35px] transform transition-all duration-1000 ease-in-out z-20 shadow-2xl shadow-indigo-500/30 overflow-hidden ring-1 ring-white/10 animate-cycle-1">
        <!-- Floating Glow behind -->
        <div class="absolute inset-0 bg-indigo-500/20 blur-xl -z-10"></div>
        
        <!-- Camera View Background -->
        <div class="w-full h-full bg-gradient-to-b from-slate-800 to-slate-900 relative">
           <!-- Grid Overlay (AR Plane) -->
           <div class="absolute bottom-0 w-full h-1/2 bg-[linear-gradient(rgba(99,102,241,0.1)_1px,transparent_1px),linear-gradient(90deg,rgba(99,102,241,0.1)_1px,transparent_1px)] bg-[size:20px_20px] [transform:perspective(500px)_rotateX(60deg)] origin-bottom opacity-50"></div>
           
           <!-- 3D Object Representation -->
           <div class="absolute inset-0 flex items-center justify-center">
              <div class="w-40 h-40 relative flex items-center justify-center">
                 <div class="absolute inset-0 bg-indigo-500 rounded-full blur-3xl opacity-20 animate-pulse"></div>
                 
                 <!-- Centered Tech Cube -->
                 <div class="relative z-10 w-24 h-24 flex items-center justify-center transform hover:scale-110 transition-transform cursor-pointer drop-shadow-[0_0_15px_rgba(99,102,241,0.5)]">
                    <svg viewBox="0 0 24 24" fill="none" class="w-full h-full text-indigo-400" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                      <!-- Inner Cube -->
                      <path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z" class="animate-pulse"></path>
                      <polyline points="3.27 6.96 12 12.01 20.73 6.96"></polyline>
                      <line x1="12" y1="22.08" x2="12" y2="12"></line>
                    </svg>
                 </div>
                 
                 <!-- Selection Ring (Centered) -->
                 <div class="absolute inset-0 m-auto w-32 h-32 border-2 border-indigo-500/50 rounded-full animate-ping opacity-20 pointer-events-none"></div>
                 <div class="absolute inset-0 m-auto w-32 h-32 border border-dashed border-indigo-400 rounded-full animate-spin-slow pointer-events-none"></div>
              </div>
           </div>

           <!-- Scan Line -->
           <div class="absolute top-0 w-full h-[2px] bg-cyan-400 shadow-[0_0_15px_rgba(34,211,238,0.8)] animate-scan opacity-80 z-30"></div>

           <!-- UI Overlay -->
           <div class="absolute bottom-8 left-0 w-full px-6 text-center">
              <div class="inline-flex items-center gap-2 px-4 py-2 bg-slate-900/80 backdrop-blur-md rounded-full border border-indigo-500/50 text-indigo-300 text-xs font-bold shadow-xl">
                 <span class="w-2 h-2 bg-green-500 rounded-full animate-pulse"></span>
                 AR ACTIVE
              </div>
           </div>
        </div>
      </div>

      <!-- Floating Particles -->
      <div class="absolute -top-5 -right-5 w-16 h-16 bg-gradient-to-br from-indigo-500 to-purple-500 rounded-full blur-xl opacity-40 animate-float-slow"></div>
      <div class="absolute bottom-20 -left-10 w-24 h-24 bg-gradient-to-br from-emerald-400 to-cyan-500 rounded-full blur-[80px] opacity-20"></div>

    </div>
  </div>
</template>

<style scoped>
/* Keyframes for alternating phones */
@keyframes cycle-1 {
  0%, 45% { transform: translateX(0) scale(0.9) rotate(-3deg); z-index: 10; opacity: 0.8; filter: blur(1px); } /* Back */
  50%, 95% { transform: translateX(40px) scale(1) rotate(0deg); z-index: 20; opacity: 1; filter: blur(0); } /* Front */
  100% { transform: translateX(0) scale(0.9) rotate(-3deg); z-index: 10; opacity: 0.8; filter: blur(1px); } /* Back */
}

@keyframes cycle-2 {
  0%, 45% { transform: translateX(40px) scale(1) rotate(0deg); z-index: 20; opacity: 1; filter: blur(0); } /* Front */
  50%, 95% { transform: translateX(0) scale(0.9) rotate(-3deg); z-index: 10; opacity: 0.8; filter: blur(1px); } /* Back */
  100% { transform: translateX(40px) scale(1) rotate(0deg); z-index: 20; opacity: 1; filter: blur(0); } /* Front */
}

.animate-cycle-1 {
  animation: cycle-1 8s ease-in-out infinite;
}

.animate-cycle-2 {
  animation: cycle-2 8s ease-in-out infinite;
}

@keyframes shine {
  0% { transform: translateX(-200%) skewX(12deg); }
  20% { transform: translateX(200%) skewX(12deg); }
  100% { transform: translateX(200%) skewX(12deg); }
}

@keyframes scan {
  0% { top: 10%; opacity: 0; }
  10% { opacity: 1; }
  90% { opacity: 1; }
  100% { top: 90%; opacity: 0; }
}

@keyframes spin-slow {
  from { transform: rotate(0deg); }
  to { transform: rotate(360deg); }
}

@keyframes float-delayed {
  0%, 100% { transform: translateY(0) rotate(3deg) translateX(1rem); }
  50% { transform: translateY(-15px) rotate(0deg) translateX(1rem); }
}

.animate-shine {
  animation: shine 6s cubic-bezier(0.4, 0, 0.2, 1) infinite;
}

.animate-scan {
  animation: scan 3s linear infinite;
}

.animate-spin-slow {
  animation: spin-slow 10s linear infinite;
}

.animate-float-delayed {
  animation: float-delayed 7s ease-in-out infinite;
}

.animate-float-slow {
  animation: float-delayed 8s ease-in-out infinite reverse;
}
</style>
