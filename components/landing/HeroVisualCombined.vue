<script setup lang="ts">
import { ref, onMounted, onUnmounted } from 'vue'

// V6: The Ultimate Combo
// 1. Start with V1 (Dual Phones) - "The App Experience"
// 2. Transition to V5 (Isometric) - "The AR Placement"

type Phase = 'intro' | 'transition' | 'detect' | 'place' | 'success'
const phase = ref<Phase>('intro')
let timer: any

const runSequence = () => {
    // 0s: Intro (V1 animation plays)
    phase.value = 'intro'
    
    // 5s: Transition (V1 fades out, V5 fades in)
    setTimeout(() => { phase.value = 'transition' }, 5000)

    // 6s: Detect Plane (V5 starts)
    setTimeout(() => { phase.value = 'detect' }, 6000)

    // 8.5s: Drop Object
    setTimeout(() => { phase.value = 'place' }, 8500)

    // 9.5s: Success
    setTimeout(() => { phase.value = 'success' }, 9500)
}

onMounted(() => {
    runSequence()
    timer = setInterval(runSequence, 13000) // 13s Full Loop
})

onUnmounted(() => {
    clearInterval(timer)
})
</script>

<template>
  <div class="relative w-full h-full min-h-[500px] flex items-center justify-center -ml-10 lg:ml-0 overflow-hidden">
    
    <!-- ========================================== -->
    <!-- COMPONENT 1: THE APP EXPERIENCE (V1)       -->
    <!-- ========================================== -->
    <Transition name="fade-slide">
        <div v-show="phase === 'intro'" class="absolute inset-0 flex items-center justify-center">
             <div class="relative w-[300px] h-[500px]">
                
                 <!-- Phone 1 (Showroom List) -->
                 <div class="absolute top-0 left-0 w-[240px] h-[480px] bg-slate-900 border border-white/10 rounded-[35px] transform transition-all duration-1000 ease-in-out z-20 shadow-2xl shadow-indigo-500/20 overflow-hidden group animate-cycle-2-intro">
                    <!-- Screen Content -->
                    <div class="w-full h-full bg-slate-800/50 backdrop-blur-md flex flex-col relative z-10">
                       <div class="h-8 w-full flex items-center justify-between px-6 pt-2">
                         <div class="w-12 h-3 bg-white/10 rounded-full"></div>
                         <div class="flex gap-1.5">
                           <div class="w-2 h-2 rounded-full bg-white/20"></div>
                           <div class="w-2 h-2 rounded-full bg-white/20"></div>
                         </div>
                       </div>
                       <div class="px-6 py-4 border-b border-white/5">
                         <div class="w-8 h-8 rounded-lg bg-indigo-500/20 mb-3 flex items-center justify-center text-indigo-400 text-xs font-bold">AR</div>
                         <div class="h-3 w-2/3 bg-white/20 rounded-full mb-2"></div>
                         <div class="h-2 w-1/3 bg-white/10 rounded-full"></div>
                       </div>
                       <div class="p-4 space-y-4 flex-1">
                         <div class="flex gap-3 p-3 rounded-2xl bg-white/5 border border-white/5">
                           <div class="w-12 h-12 rounded-lg bg-gradient-to-br from-indigo-500/20 to-purple-500/20"></div>
                           <div class="flex-1 py-1">
                             <div class="h-2 w-20 bg-white/20 rounded-full mb-2"></div>
                             <div class="h-2 w-12 bg-white/10 rounded-full"></div>
                           </div>
                         </div>
                         <div class="flex gap-3 p-3 rounded-2xl bg-indigo-500/20 border border-indigo-500/30 relative overflow-hidden">
                            <div class="absolute inset-0 bg-indigo-500/10 animate-pulse"></div>
                           <div class="w-12 h-12 rounded-lg bg-indigo-500 flex items-center justify-center relative z-10 shadow-lg p-2">
                              <svg viewBox="0 0 24 24" fill="none" class="w-full h-full text-white" stroke="currentColor" stroke-width="2"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path></svg>
                           </div>
                           <div class="flex-1 py-1 relative z-10">
                             <div class="h-2 w-24 bg-white rounded-full mb-2"></div>
                             <div class="px-1.5 py-0.5 rounded text-[8px] bg-indigo-500 text-white font-bold w-max">VIEW</div>
                           </div>
                         </div>
                       </div>
                    </div>
                 </div>

                 <!-- Phone 2 (AR View - Background) -->
                 <div class="absolute top-0 left-0 w-[240px] h-[480px] bg-slate-900 border border-white/10 rounded-[35px] transform transition-all duration-1000 ease-in-out z-10 shadow-2xl overflow-hidden animate-cycle-1-intro opacity-60 blur-[1px]">
                     <div class="absolute inset-0 bg-indigo-500/10"></div>
                 </div>

             </div>
        </div>
    </Transition>

    <!-- ========================================== -->
    <!-- COMPONENT 2: THE ISOMETRIC DROP (V5)       -->
    <!-- ========================================== -->
    <Transition name="fade-slide">
        <div v-show="['transition', 'detect', 'place', 'success'].includes(phase)" class="absolute inset-0 flex items-center justify-center">
            
            <div class="scene-container">
                <!-- Floor Grid -->
                <div class="plane">
                     <div class="absolute inset-0 bg-[linear-gradient(rgba(255,255,255,0.03)_1px,transparent_1px),linear-gradient(90deg,rgba(255,255,255,0.03)_1px,transparent_1px)] bg-[size:40px_40px]"></div>
                     
                     <!-- Phase 2: Scanning -->
                     <div v-if="phase === 'detect'" class="absolute inset-0 bg-indigo-500/10 animate-scan-wave"></div>

                     <!-- Reticle -->
                     <Transition name="fade">
                         <div v-if="['detect', 'place', 'success'].includes(phase)" class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-32 h-32 border-2 border-dashed rounded-full flex items-center justify-center transition-all duration-500" :class="phase === 'detect' ? 'border-white/30 animate-spin-slow' : 'border-green-400 rotate-90 scale-90'">
                            <div class="w-1.5 h-1.5 bg-white rounded-full"></div>
                         </div>
                     </Transition>
                     
                     <!-- Shadow -->
                     <Transition name="zoom">
                         <div v-if="['place', 'success'].includes(phase)" class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-24 h-24 bg-black/60 blur-xl rounded-full"></div>
                     </Transition>
                </div>

                <!-- Object Drop -->
                <Transition name="drop">
                     <div v-if="['place', 'success'].includes(phase)" class="object-container">
                         <div class="transform-style-3d">
                             <div class="relative w-24 h-24 transform-style-3d">
                        <!-- We build the cube from the center up -->
                        <!-- Top Face -->
                        <div class="absolute inset-0 bg-indigo-500 border border-indigo-400 flex items-center justify-center text-white font-bold text-xl backface-hidden"
                             style="transform: translateZ(48px);">
                             <svg viewBox="0 0 24 24" fill="none" class="w-12 h-12 text-white drop-shadow-md transform -rotate-45" stroke="currentColor" stroke-width="2"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path></svg>
                        </div>
                        
                        <!-- Front Face -->
                        <div class="absolute inset-x-0 top-full h-12 bg-indigo-700 border border-indigo-600 origin-top backface-hidden"
                             style="transform: rotateX(-90deg) translateZ(-48px);"></div>
                             
                        <!-- Right Face -->
                        <div class="absolute inset-y-0 left-full w-12 bg-indigo-600 border border-indigo-500 origin-left backface-hidden"
                             style="transform: rotateY(90deg) translateZ(-48px);"></div>

                         <!-- Left Face -->
                         <div class="absolute inset-y-0 right-full w-12 bg-indigo-600 border border-indigo-500 origin-right backface-hidden" 
                             style="transform: rotateY(-90deg) translateZ(-48px);"></div>

                        <!-- Back Face -->
                        <div class="absolute inset-x-0 bottom-full h-12 bg-indigo-700 border border-indigo-600 origin-bottom backface-hidden"
                             style="transform: rotateX(90deg) translateZ(-48px);"></div>
                             
                        <!-- Bottom Shadow/Face (Optional, but adds closure) -->
                        <div class="absolute inset-0 bg-indigo-900 shadow-2xl backface-hidden"
                             style="transform: translateZ(0px);"></div>
                     </div>        </div>
                         </div>
                </Transition>

                <!-- Success -->
                <div v-if="phase === 'success'" class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-40 h-40 border-2 border-green-400 rounded-full animate-ping-slow"></div>
            </div>

        </div>
    </Transition>

    <!-- UI Overlay Steps -->
    <div class="absolute bottom-12 left-1/2 -translate-x-1/2 px-5 py-2 bg-slate-900/90 backdrop-blur border border-white/10 rounded-full shadow-xl min-w-[140px] text-center">
         <span class="text-xs text-white font-bold tracking-wide uppercase transition-all duration-300">
            {{ phase === 'intro' ? 'Select Model' : 
               phase === 'transition' ? 'Loading AR...' : 
               phase === 'detect' ? 'Detect Surface' : 
               'Placed' }}
         </span>
    </div>

  </div>
</template>

<style scoped>
/* V1 Intro Animations */
@keyframes cycle-2-intro {
  0% { transform: translateX(40px) scale(1); z-index: 20; opacity: 1; }
  100% { transform: translateX(20px) scale(1); z-index: 20; opacity: 1; } /* Gentle float */
}
.animate-cycle-2-intro { animation: cycle-2-intro 5s ease-out forwards; }

@keyframes cycle-1-intro {
  0% { transform: translateX(0) scale(0.9) rotate(-3deg); z-index: 10; opacity: 0.6; }
  100% { transform: translateX(-20px) scale(0.9) rotate(-3deg); z-index: 10; opacity: 0.8; }
}
.animate-cycle-1-intro { animation: cycle-1-intro 5s ease-out forwards; }


/* V5 Isometric Styles */
.scene-container {
    width: 300px;
    height: 300px;
    position: relative;
    transform: rotateX(60deg) rotateZ(45deg); 
    transform-style: preserve-3d;
}

.plane {
    position: absolute;
    inset: 0;
    background: rgba(30, 41, 59, 0.4);
    border: 1px solid rgba(255, 255, 255, 0.1);
    border-radius: 32px;
    overflow: hidden;
    backdrop-filter: blur(4px);
    box-shadow: 0 20px 50px rgba(0,0,0,0.5);
}

.object-container {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    z-index: 20;
    pointer-events: none;
    transform-style: preserve-3d;
}

.backface-hidden {
    backface-visibility: hidden;
}

/* Animations Helpers */
.animate-scan-wave { animation: scan-wave 1.5s linear infinite; }
@keyframes scan-wave { 0% { transform: translateY(-100%); opacity: 0; } 50% { opacity: 1; } 100% { transform: translateY(100%); opacity: 0; } }

.animate-spin-slow { animation: spin 4s linear infinite; }
@keyframes spin { 100% { transform: translate(-50%, -50%) rotate(360deg); } }

.animate-ping-slow { animation: ping 1s cubic-bezier(0, 0, 0.2, 1) infinite; }
@keyframes ping { 75%, 100% { transform: translate(-50%, -50%) scale(2); opacity: 0; } }


/* Transitions */
.fade-slide-enter-active, .fade-slide-leave-active { transition: all 1s ease; }
.fade-slide-enter-from { opacity: 0; transform: translateY(20px) scale(0.9); }
.fade-slide-leave-to { opacity: 0; transform: translateY(-20px) scale(1.1); }

.fade-enter-active, .fade-leave-active { transition: opacity 0.5s ease; }
.fade-enter-from, .fade-leave-to { opacity: 0; }

.drop-enter-active { animation: drop-bounce 1s cubic-bezier(0.34, 1.56, 0.64, 1); }
@keyframes drop-bounce {
    0% { transform: translate(-50%, -50%) translateZ(300px) scale(0); opacity: 0; }
    60% { transform: translate(-50%, -50%) translateZ(0px) scale(1.1); opacity: 1; }
    100% { transform: translate(-50%, -50%) translateZ(0px) scale(1); }
}
</style>
