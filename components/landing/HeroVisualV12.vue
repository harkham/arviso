<script setup lang="ts">
import { ref, onMounted, onUnmounted, computed } from 'vue'

// V12: The Complete Journey (Flow + Orbit)
// 1. Select (Phone UI)
// 2. Scan (Phone AR View)
// 3. Observe (Interactive 3D Object)

type Phase = 'select' | 'scan' | 'orbit'
const phase = ref<Phase>('select')
const isHovered = ref(false)

// Orbit Logic (from V9)
const rotationX = ref(-20)
const rotationY = ref(45)
const isDragging = ref(false)
const startX = ref(0)
const startY = ref(0)

const onMouseDown = (e: MouseEvent) => {
    if (phase.value !== 'orbit') return
    isDragging.value = true
    startX.value = e.clientX
    startY.value = e.clientY
}

const onMouseMove = (e: MouseEvent) => {
    if (!isDragging.value || phase.value !== 'orbit') return
    const deltaX = e.clientX - startX.value
    const deltaY = e.clientY - startY.value
    
    rotationY.value += deltaX * 0.5
    rotationX.value -= deltaY * 0.5
    
    startX.value = e.clientX
    startY.value = e.clientY
}

const onMouseUp = () => { isDragging.value = false }

// Animation Sequence
let sequenceTimer: any
let autoRotate: any

const runSequence = () => {
    // Reset
    phase.value = 'select' 
    rotationX.value = -20
    rotationY.value = 45

    // 0s: Select Phase (Phone appears)
    
    // 4s: Scan Phase (Phone switches to AR view)
    setTimeout(() => { phase.value = 'scan' }, 4000)

    // 8s: Orbit Phase (Phone disappears, Object remains)
    setTimeout(() => { phase.value = 'orbit' }, 8000)
}

onMounted(() => {
    runSequence()
    // Loop the sequence every 18s? Or maybe stay in Orbit if user interacts?
    // Let's loop for now but allow interaction in the end phase
    sequenceTimer = setInterval(() => {
        // Only restart if not currently dragging
        if (!isDragging.value) {
            runSequence()
        }
    }, 20000)

    window.addEventListener('mouseup', onMouseUp)
    autoRotate = setInterval(() => {
        if (!isDragging.value && phase.value === 'orbit') {
            rotationY.value += 0.2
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
    
    <!-- PHASE 1: SELECT (Phone UI) -->
    <Transition name="slide-fade">
        <div v-if="phase === 'select'" class="absolute z-30">
             <div class="relative w-[260px] h-[500px] bg-slate-900 border border-white/10 rounded-[40px] shadow-2xl overflow-hidden transform transition-all duration-700">
                 <!-- Header -->
                 <div class="h-14 bg-slate-800/50 backdrop-blur flex items-center px-6 justify-between">
                     <div class="w-16 h-4 bg-white/10 rounded-full"></div>
                     <div class="w-8 h-8 rounded-full bg-indigo-500/20"></div>
                 </div>
                 <!-- List Items -->
                 <div class="p-4 space-y-4">
                     <div v-for="i in 3" :key="i" class="flex gap-4 p-3 rounded-2xl border border-white/5 bg-white/5 items-center group">
                         <div class="w-12 h-12 rounded-lg bg-indigo-500/20 group-hover:bg-indigo-500 transition-colors duration-500"></div>
                         <div class="flex-1">
                             <div class="w-24 h-3 bg-white/20 rounded-full mb-2"></div>
                             <div class="w-16 h-2 bg-white/10 rounded-full"></div>
                         </div>
                     </div>
                     <!-- Selected Item (Animated Click) -->
                     <div class="flex gap-4 p-3 rounded-2xl border border-indigo-500 bg-indigo-500/10 items-center relative overflow-hidden animate-pulse-select">
                         <div class="w-12 h-12 rounded-lg bg-indigo-500 flex items-center justify-center">
                             <svg viewBox="0 0 24 24" fill="none" class="w-6 h-6 text-white" stroke="currentColor" stroke-width="2"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path></svg>
                         </div>
                         <div class="flex-1">
                             <div class="w-24 h-3 bg-white rounded-full mb-2"></div>
                             <div class="w-12 h-4 bg-indigo-500 text-[10px] text-center text-white font-bold rounded flex items-center justify-center">SELECTED</div>
                         </div>
                         <!-- Finger/Cursor Tap -->
                         <div class="absolute top-1/2 left-1/2 w-8 h-8 bg-white/50 rounded-full animate-ping-once"></div>
                     </div>
                 </div>
             </div>
        </div>
    </Transition>

    <!-- PHASE 2: SCAN (Phone AR View) -->
    <Transition name="fade">
        <div v-if="phase === 'scan'" class="absolute z-20">
             <div class="relative w-[280px] h-[540px] bg-slate-900 border-2 border-indigo-500 rounded-[45px] shadow-[0_0_50px_rgba(99,102,241,0.3)] overflow-hidden">
                 <!-- Camera Feed Sim -->
                 <div class="absolute inset-0 bg-slate-800">
                     <div class="absolute inset-0 bg-[linear-gradient(rgba(255,255,255,0.05)_1px,transparent_1px),linear-gradient(90deg,rgba(255,255,255,0.05)_1px,transparent_1px)] bg-[size:40px_40px] animate-pan-grid"></div>
                 </div>
                 
                 <!-- Scanning Mesh -->
                 <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-40 h-40 border border-green-400/50 rounded-xl flex items-center justify-center">
                     <div class="absolute inset-x-0 h-1 bg-green-400 shadow-[0_0_10px_#4ade80] animate-scan-line"></div>
                     <!-- Wireframe transitioning to solid -->
                     <div class="w-24 h-24 bg-indigo-500/20 border border-indigo-400 animate-pulse"></div>
                 </div>

                 <div class="absolute bottom-8 left-0 w-full text-center text-green-400 font-mono text-xs tracking-widest animate-pulse">
                     ANALYZING SURFACE...
                 </div>
             </div>
        </div>
    </Transition>

    <!-- PHASE 3: ORBIT (Interactive 3D Object) -->
    <Transition name="zoom-in">
        <div v-show="phase === 'orbit'" class="absolute z-10 [perspective:1000px] pointer-events-auto">
             <div class="scene">
                <div class="cube" :style="{ transform: `rotateX(${rotationX}deg) rotateY(${rotationY}deg)` }">
                    <div class="face front">
                        <div class="w-16 h-16 bg-white/20 rounded-full blur-md"></div>
                    </div>
                    <div class="face back"></div>
                    <div class="face right"></div>
                    <div class="face left"></div>
                    <div class="face top"></div>
                    <div class="face bottom"></div>
                    
                    <!-- Internal Glow -->
                    <div class="absolute inset-0 bg-indigo-500/30 blur-xl rounded-full transform scale-50"></div>
                </div>
            </div>
             <div class="absolute -bottom-20 left-1/2 -translate-x-1/2 text-white/30 text-xs font-bold tracking-widest whitespace-nowrap">
                DRAG TO ROTATE
            </div>
        </div>
    </Transition>

    <!-- Progress UI -->
    <div class="absolute bottom-8 flex gap-2">
        <div class="h-1 rounded-full transition-all duration-300" :class="phase === 'select' ? 'w-8 bg-white' : 'w-2 bg-white/20'"></div>
        <div class="h-1 rounded-full transition-all duration-300" :class="phase === 'scan' ? 'w-8 bg-white' : 'w-2 bg-white/20'"></div>
        <div class="h-1 rounded-full transition-all duration-300" :class="phase === 'orbit' ? 'w-8 bg-white' : 'w-2 bg-white/20'"></div>
    </div>

  </div>
</template>

<style scoped>
/* Animations */
@keyframes ping-once {
    0% { transform: translate(-50%, -50%) scale(0); opacity: 1; }
    100% { transform: translate(-50%, -50%) scale(2); opacity: 0; }
}
.animate-ping-once { animation: ping-once 0.5s ease-out 1s forwards; }

@keyframes pulse-select {
    0% { transform: scale(1); border-color: rgba(99,102,241,0.2); }
    50% { transform: scale(1.02); border-color: rgba(99,102,241,1); }
    100% { transform: scale(1); border-color: rgba(99,102,241,0.2); }
}
.animate-pulse-select { animation: pulse-select 2s ease-in-out infinite; }

@keyframes scan-line {
    0% { top: 0%; opacity: 0; }
    10% { opacity: 1; }
    90% { opacity: 1; }
    100% { top: 100%; opacity: 0; }
}
.animate-scan-line { animation: scan-line 2s linear infinite; }

@keyframes pan-grid {
    0% { background-position: 0 0; }
    100% { background-position: 40px 40px; }
}
.animate-pan-grid { animation: pan-grid 4s linear infinite; }


/* Transitions */
.slide-fade-enter-active, .slide-fade-leave-active { transition: all 0.8s cubic-bezier(0.16, 1, 0.3, 1); }
.slide-fade-enter-from { opacity: 0; transform: translateY(20px); }
.slide-fade-leave-to { opacity: 0; transform: translateY(-20px) scale(0.9); }

.fade-enter-active, .fade-leave-active { transition: opacity 0.5s ease; }
.fade-enter-from, .fade-leave-to { opacity: 0; }

.zoom-in-enter-active { transition: all 1s cubic-bezier(0.34, 1.56, 0.64, 1); }
.zoom-in-enter-from { opacity: 0; transform: scale(0.5); }
.zoom-in-leave-to { opacity: 0; transform: scale(1.1); }

/* Cube Styles (Same as V9) */
.scene { width: 200px; height: 200px; display: flex; align-items: center; justify-content: center; transform-style: preserve-3d; }
.cube { width: 160px; height: 160px; position: relative; transform-style: preserve-3d; transition: transform 0.1s linear; }
.face {
    position: absolute; width: 160px; height: 160px;
    background: rgba(99, 102, 241, 0.1); border: 2px solid rgba(165, 180, 252, 0.3);
    display: flex; align-items: center; justify-content: center;
    backdrop-filter: blur(4px); box-shadow: inset 0 0 30px rgba(99, 102, 241, 0.2);
}
.front  { transform: rotateY(0deg) translateZ(80px); background: linear-gradient(135deg, rgba(99,102,241,0.2), rgba(168,85,247,0.2)); }
.back   { transform: rotateY(180deg) translateZ(80px); }
.right  { transform: rotateY(90deg) translateZ(80px); }
.left   { transform: rotateY(-90deg) translateZ(80px); }
.top    { transform: rotateX(90deg) translateZ(80px); background: rgba(255,255,255,0.1); }
.bottom { transform: rotateX(-90deg) translateZ(80px); box-shadow: 0 0 50px rgba(0,0,0,0.8); }
</style>
