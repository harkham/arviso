<script setup lang="ts">
import { ref, onMounted, onUnmounted } from 'vue'

type Phase = 'select' | 'scan' | 'orbit'
const phase = ref<Phase>('select')
const isHovered = ref(false)

// Orbit Logic
const rotationX = ref(-20)
const rotationY = ref(45)
const isDragging = ref(false)
const startX = ref(0)
const startY = ref(0)

// Parallax Logic
const mouseX = ref(0)
const mouseY = ref(0)

const onMouseMove = (e: MouseEvent) => {
    // Parallax
    const { clientX, clientY, currentTarget } = e
    const { width, height, left, top } = (currentTarget as HTMLElement).getBoundingClientRect()
    mouseX.value = (clientX - left - width / 2) / 25
    mouseY.value = (clientY - top - height / 2) / 25

    // Orbit Drag
    if (isDragging.value && phase.value === 'orbit') {
        const deltaX = e.clientX - startX.value
        const deltaY = e.clientY - startY.value
        rotationY.value += deltaX * 0.5
        rotationX.value -= deltaY * 0.5
        startX.value = e.clientX
        startY.value = e.clientY
    }
}

const onMouseDown = (e: MouseEvent) => {
    if (phase.value !== 'orbit') return
    isDragging.value = true
    startX.value = e.clientX
    startY.value = e.clientY
}

const onMouseUp = () => { isDragging.value = false }

// Animation Sequence
let sequenceTimer: any
let autoRotate: any

const runSequence = () => {
    phase.value = 'select'
    rotationX.value = -15 // Initial presentation angle
    rotationY.value = 45

    // Timing
    setTimeout(() => { phase.value = 'scan' }, 4000)
    // Give time for text to be read and scan to feel complete
    setTimeout(() => { phase.value = 'orbit' }, 8500)
}

onMounted(() => {
    runSequence()
    sequenceTimer = setInterval(() => {
        if (!isDragging.value) runSequence()
    }, 20000)

    window.addEventListener('mouseup', onMouseUp)
    autoRotate = setInterval(() => {
        if (!isDragging.value && phase.value === 'orbit') {
            rotationY.value += 0.15 // Smooth slow rotation
        }
    }, 16)
})

onUnmounted(() => {
    clearInterval(sequenceTimer)
    clearInterval(autoRotate)
    window.removeEventListener('mouseup', onMouseUp)
})
</script>

<template>
  <div class="relative w-full h-full min-h-[500px] flex items-center justify-center -ml-10 lg:ml-0 overflow-hidden cursor-default"
       :class="{ 'cursor-grab active:cursor-grabbing': phase === 'orbit' }"
       @mousedown="onMouseDown" @mousemove="onMouseMove">
    
    <!-- Ambient Universe Background -->
    <div class="absolute inset-0 pointer-events-none transition-transform duration-100 ease-out z-0"
         :style="{ transform: `translate(${mouseX}px, ${mouseY}px)` }">
         <div class="absolute top-1/4 left-1/4 w-[500px] h-[500px] bg-indigo-600/20 rounded-full blur-[120px] mix-blend-screen animate-pulse-slow"></div>
         <div class="absolute bottom-1/4 right-1/4 w-[400px] h-[400px] bg-purple-600/20 rounded-full blur-[100px] mix-blend-screen animate-pulse-slower"></div>
         
         <!-- Starfield/Particles -->
         <div class="absolute top-1/3 left-1/4 w-1 h-1 bg-white rounded-full shadow-[0_0_10px_white] animate-twinkle"></div>
         <div class="absolute bottom-1/3 right-1/4 w-1.5 h-1.5 bg-indigo-300 rounded-full shadow-[0_0_15px_#818cf8] animate-twinkle-delay"></div>
    </div>

    <!-- MAIN DEVICE CONTAINER -->
    <div class="relative transition-all duration-1000 ease-in-out z-20"
         :class="phase === 'orbit' ? 'scale-100' : 'scale-100'">
        
        <!-- The Device Frame -->
        <div class="relative w-[300px] h-[600px] bg-slate-950 rounded-[55px] shadow-[0_30px_80px_rgba(0,0,0,0.6),0_0_0_2px_rgba(255,255,255,0.1)] border-[8px] border-slate-900 overflow-hidden ring-1 ring-white/10 transition-all duration-700"
             :class="phase === 'orbit' ? 'opacity-0 scale-90 blur-xl translate-y-20 pointer-events-none' : 'opacity-100'">
            
            <!-- Dynamic Island / Notch -->
            <div class="absolute top-6 left-1/2 -translate-x-1/2 w-32 h-9 bg-black rounded-full z-50 flex items-center justify-center gap-2 transition-all duration-500 shadow-lg"
                 :class="phase === 'scan' ? 'w-40 scale-105' : 'w-32'">
                 <div class="flex gap-1.5" v-if="phase === 'scan'">
                     <div class="w-1.5 h-1.5 bg-green-500 rounded-full animate-ping"></div>
                     <span class="text-[8px] text-green-500 font-bold tracking-wider">LIDAR</span>
                 </div>
            </div>

            <!-- Screen Content -->
            <div class="relative w-full h-full bg-slate-900">
                
                <!-- 1. SELECTION UI -->
                <Transition name="fade-slide">
                    <div v-show="phase === 'select'" class="absolute inset-0 pt-24 px-6 pb-10 flex flex-col z-10">
                        <div class="text-white/90 font-medium text-xl mb-1 tracking-tight">Select Object</div>
                        <div class="text-white/40 text-xs mb-8">Choose a model to visualize</div>
                        
                        <div class="space-y-4">
                            <!-- List Items -->
                            <div v-for="i in 3" :key="i" 
                                 class="relative h-20 rounded-2xl bg-white/5 border border-white/5 flex items-center px-4 gap-4 overflow-hidden group transition-all duration-300 hover:bg-white/10"
                                 :class="{ '!bg-indigo-500/10 !border-indigo-500/50 shadow-[0_0_30px_rgba(99,102,241,0.15)]': i === 2 }">
                                
                                <!-- Thumb -->
                                <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-indigo-500/20 to-purple-500/20 flex-shrink-0 relative">
                                    <div v-if="i===2" class="absolute inset-0 border border-indigo-400/50 rounded-xl"></div>
                                </div>
                                
                                <!-- Lines -->
                                <div class="flex-1 space-y-2">
                                    <div class="w-24 h-2.5 bg-white/20 rounded-full"></div>
                                    <div class="w-16 h-1.5 bg-white/10 rounded-full"></div>
                                </div>

                                <!-- Selection Indicator -->
                                <div v-if="i===2" class="absolute right-4 w-6 h-6 rounded-full bg-indigo-500 flex items-center justify-center shadow-lg animate-scale-in">
                                    <svg viewBox="0 0 24 24" fill="none" class="w-3.5 h-3.5 text-white" stroke="currentColor" stroke-width="3"><path d="M20 6L9 17l-5-5"></path></svg>
                                </div>
                            </div>
                        </div>

                        <div class="mt-auto items-center flex flex-col gap-3">
                            <div class="w-full h-12 rounded-full bg-indigo-600 flex items-center justify-center text-white text-xs font-bold tracking-widest shadow-lg shadow-indigo-900/50 hover:scale-105 transition-transform duration-300">
                                LAUNCH AR EXPERIENCE
                            </div>
                        </div>
                    </div>
                </Transition>

                <!-- 2. SCANNING UI (The "Mind-Blowing" Part) -->
                <Transition name="fade-slow">
                    <div v-show="phase === 'scan'" class="absolute inset-0 z-20">
                         
                         <!-- Matrix Background -->
                         <div class="absolute inset-0 bg-slate-900">
                             <div class="absolute inset-0 bg-[radial-gradient(circle_at_center,_rgba(99,102,241,0.15)_0%,_transparent_70%)]"></div>
                             <div class="absolute inset-0 bg-[linear-gradient(rgba(255,255,255,0.03)_1px,transparent_1px),linear-gradient(90deg,rgba(255,255,255,0.03)_1px,transparent_1px)] bg-[size:32px_32px] animate-pan-grid perspective-grid"></div>
                         </div>
                         
                         <!-- Scanner Beam -->
                         <div class="absolute top-0 left-0 w-full h-1/2 bg-gradient-to-b from-green-500/10 to-transparent animate-scan-beam pointer-events-none"></div>

                         <!-- HUD: Focus Brackets (Centered & Techy) -->
                         <div class="absolute inset-0 flex flex-col items-center justify-center pointer-events-none">
                             <!-- Focus Rect -->
                             <div class="w-64 h-64 border border-white/20 rounded-[30px] relative flex items-center justify-center">
                                 <!-- Corners -->
                                 <div class="absolute top-[-1px] left-[-1px] w-6 h-6 border-t-2 border-l-2 border-white rounded-tl-[10px]"></div>
                                 <div class="absolute top-[-1px] right-[-1px] w-6 h-6 border-t-2 border-r-2 border-white rounded-tr-[10px]"></div>
                                 <div class="absolute bottom-[-1px] left-[-1px] w-6 h-6 border-b-2 border-l-2 border-white rounded-bl-[10px]"></div>
                                 <div class="absolute bottom-[-1px] right-[-1px] w-6 h-6 border-b-2 border-r-2 border-white rounded-br-[10px]"></div>
                                 
                                 <!-- The Wireframe Cube (Perfectly matching final position) -->
                                 <div class="relative w-32 h-32 transform-style-3d animate-spin-scan">
                                     <!-- Wireframe Faces -->
                                     <div v-for="face in ['front', 'back', 'right', 'left', 'top', 'bottom']" :key="face"
                                          class="absolute inset-0 border border-green-500/40 bg-green-500/5 box-shadow-glow"
                                          :class="face"></div>
                                 </div>
                             </div>

                             <!-- HUD Text (Centered below) -->
                             <div class="mt-8 flex flex-col items-center gap-2">
                                 <div class="flex items-center gap-2">
                                     <div class="w-2 h-2 bg-green-500 rounded-full animate-blink"></div>
                                     <span class="text-green-500 font-mono text-xs font-bold tracking-[0.2em]">SURFACE DETECTED</span>
                                 </div>
                                 <div class="h-1 w-32 bg-white/10 rounded-full overflow-hidden">
                                     <div class="h-full bg-green-500 w-2/3 animate-progress-indeterminate"></div>
                                 </div>
                                 <span class="text-white/30 font-mono text-[10px] tracking-widest mt-1">INITIALIZING MESH CONFIG...</span>
                             </div>
                         </div>

                    </div>
                </Transition>

            </div>

             <!-- Reflections -->
            <div class="absolute inset-0 bg-gradient-to-tr from-white/10 via-transparent to-transparent pointer-events-none z-50 transition-opacity duration-200"
                 :style="{ opacity: 0.1 + (mouseX * 0.005) }"></div>

        </div>
    </div>


    <!-- 3. ORBIT PHASE: THE REVEAL (Materializes in place) -->
    <!-- Note: We position this to match the "Wireframe Cube" exactly visually -->
    <Transition name="hologram-materialize">
        <div v-show="phase === 'orbit'" class="absolute z-30 [perspective:1000px] pointer-events-auto cursor-grab active:cursor-grabbing">
             <div class="scene">
                <!-- The "Real" Cube -->
                <div class="cube" :style="{ transform: `rotateX(${rotationX}deg) rotateY(${rotationY}deg)` }">
                    <div class="face front"></div>
                    <div class="face back"></div>
                    <div class="face right"></div>
                    <div class="face left"></div>
                    <div class="face top"></div>
                    <div class="face bottom"></div>
                    
                    <!-- Core Glow -->
                    <div class="absolute inset-0 bg-indigo-500/40 blur-3xl rounded-full transform scale-75 animate-pulse-slow"></div>
                </div>
            </div>
            
            <!-- Shockwave Ring Effect on Enter -->
            <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[300px] h-[300px] border border-indigo-400/50 rounded-full animate-shockwave pointer-events-none"></div>
        </div>
    </Transition>

  </div>
</template>

<style scoped>
/* Keyframes */
@keyframes blink { 0%, 100% { opacity: 1; } 50% { opacity: 0.3; } }
.animate-blink { animation: blink 1s step-end infinite; }

@keyframes progress-indeterminate {
    0% { transform: translateX(-100%); }
    100% { transform: translateX(200%); }
}
.animate-progress-indeterminate { animation: progress-indeterminate 1.5s infinite linear; }

@keyframes scan-beam {
    0% { transform: translateY(-100%); opacity: 0; }
    20% { opacity: 1; }
    80% { opacity: 1; }
    100% { transform: translateY(200%); opacity: 0; }
}
.animate-scan-beam { animation: scan-beam 3s linear infinite; }

@keyframes spin-scan {
    0% { transform: rotateX(-15deg) rotateY(45deg); }
    100% { transform: rotateX(-15deg) rotateY(225deg); } /* Rotates 180deg then resets or transitions */
}
/* We sync this initial rotation to match the starting rotation of the Orbit phase */
.animate-spin-scan { transform: rotateX(-15deg) rotateY(45deg); /* Static for now to match transition perfection */ }

@keyframes shockwave {
    0% { transform: translate(-50%, -50%) scale(0.5); opacity: 0; border-width: 10px; }
    10% { opacity: 1; }
    100% { transform: translate(-50%, -50%) scale(2); opacity: 0; border-width: 0px; }
}
.animate-shockwave { animation: shockwave 1.5s cubic-bezier(0, 0, 0.2, 1) forwards; }

/* Transitions */
.fade-slide-enter-active, .fade-slide-leave-active { transition: all 0.6s ease; }
.fade-slide-enter-from { opacity: 0; transform: translateY(20px); }
.fade-slide-leave-to { opacity: 0; transform: translateY(-20px); }

.fade-slow-enter-active, .fade-slow-leave-active { transition: opacity 1s ease; }
.fade-slow-enter-from, .fade-slow-leave-to { opacity: 0; }

/* Hologram Materialize Transition - The "Magic" */
.hologram-materialize-enter-active { 
    animation: hologram-in 1.5s cubic-bezier(0.23, 1, 0.32, 1) forwards;
}

@keyframes hologram-in {
    0% { 
        clip-path: polygon(0 100%, 100% 100%, 100% 100%, 0 100%);
        filter: grayscale(1) brightness(2) drop-shadow(0 0 20px cyan);
        opacity: 0;
        transform: scale(0.9);
    }
    20% { opacity: 1; }
    50% {
        filter: grayscale(0.5) brightness(1.5);
    }
    100% { 
        clip-path: polygon(0 0, 100% 0, 100% 100%, 0 100%);
        filter: grayscale(0) brightness(1);
        transform: scale(1);
    }
}

/* 3D Scene Styles */
.scene { width: 200px; height: 200px; display: flex; align-items: center; justify-content: center; transform-style: preserve-3d; }
.cube { width: 140px; height: 140px; position: relative; transform-style: preserve-3d; transition: transform 0.1s linear; }

/* Faces */
.face {
    position: absolute; width: 140px; height: 140px;
    /* High Fidelity Glass Material */
    background: rgba(255, 255, 255, 0.05);
    border: 1px solid rgba(255, 255, 255, 0.15);
    display: flex; align-items: center; justify-content: center;
    backdrop-filter: blur(8px);
    box-shadow: inset 0 0 30px rgba(99, 102, 241, 0.15);
}
/* Glowing Edges for Wireframe (inherited) */
.box-shadow-glow { box-shadow: 0 0 10px rgba(74, 222, 128, 0.2); }

.front  { transform: rotateY(0deg) translateZ(70px); background: linear-gradient(135deg, rgba(99,102,241,0.1), rgba(168,85,247,0.1)); }
.back   { transform: rotateY(180deg) translateZ(70px); }
.right  { transform: rotateY(90deg) translateZ(70px); border-left: 2px solid rgba(255,255,255,0.3); }
.left   { transform: rotateY(-90deg) translateZ(70px); }
.top    { transform: rotateX(90deg) translateZ(70px); background: rgba(255,255,255,0.1); }
.bottom { transform: rotateX(-90deg) translateZ(70px); box-shadow: 0 0 80px rgba(99,102,241,0.4); }

.animate-pulse-slow { animation: pulse 4s cubic-bezier(0.4, 0, 0.6, 1) infinite; }
</style>
