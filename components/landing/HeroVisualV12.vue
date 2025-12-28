<script setup lang="ts">
import { ref, onMounted, onUnmounted } from 'vue'

const phase = ref<'select' | 'scan' | 'orbit'>('select')
const viewMode = ref<'sequence' | 'showcase'>('showcase') // Start with showcase
const carouselIndex = ref(0) // 0: Analytics, 1: Commerce, 2: Global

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

    // Orbit Drag (Only in sequence mode)
    if (isDragging.value && phase.value === 'orbit' && viewMode.value === 'sequence') {
        const deltaX = e.clientX - startX.value
        const deltaY = e.clientY - startY.value
        rotationY.value += deltaX * 0.5
        rotationX.value -= deltaY * 0.5
        startX.value = e.clientX
        startY.value = e.clientY
    }
}

const onMouseDown = (e: MouseEvent) => {
    if (phase.value !== 'orbit' || viewMode.value !== 'sequence') return
    isDragging.value = true
    startX.value = e.clientX
    startY.value = e.clientY
}

const onMouseUp = () => { isDragging.value = false }

// Animation Sequence
let sequenceTimer: any
let autoRotate: any
let mainLoopTimer: any
let carouselTimer: any

const runSequence = () => {
    // Reset to start of sequence
    phase.value = 'select'
    rotationX.value = -20
    rotationY.value = 225 

    // Sequence Timeline
    setTimeout(() => { if(viewMode.value === 'sequence') phase.value = 'scan' }, 4000)
    setTimeout(() => { if(viewMode.value === 'sequence') phase.value = 'orbit' }, 8500)
}

const startMainLoop = () => {
    // 1. CAROUSEL SEQUENCE (3 slides x 5s = 15s)
    viewMode.value = 'showcase'
    carouselIndex.value = 0
    
    const nextSlide = () => {
        if (viewMode.value !== 'showcase') return
        
        if (carouselIndex.value < 2) {
            carouselIndex.value++
            carouselTimer = setTimeout(nextSlide, 5000)
        } else {
             // 2. TRIGGER SCAN SEQUENCE (16s)
             viewMode.value = 'sequence'
             runSequence()
             
             // Schedule return to Carousel
             mainLoopTimer = setTimeout(() => {
                 startMainLoop() // Recursion
             }, 16000)
        }
    }

    // Start first slide timer
    carouselTimer = setTimeout(nextSlide, 5000)
}

onMounted(() => {
    startMainLoop()
    
    window.addEventListener('mouseup', onMouseUp)
    autoRotate = setInterval(() => {
        // Only rotate in orbit phase of sequence
        if (!isDragging.value && phase.value === 'orbit' && viewMode.value === 'sequence') {
            rotationY.value += 0.15 
        }
    }, 16)
})

onUnmounted(() => {
    clearTimeout(mainLoopTimer)
    clearTimeout(carouselTimer)
    clearInterval(autoRotate)
    window.removeEventListener('mouseup', onMouseUp)
})
</script>

<template>
  <!-- ROOT: TRANSPARENT (No bg-slate-900/50) -->
  <div class="relative w-full h-full min-h-[500px] flex items-center justify-center -ml-10 lg:ml-0 overflow-hidden cursor-default"
       :class="{ 'cursor-grab active:cursor-grabbing': phase === 'orbit' }"
       @mousedown="onMouseDown" @mousemove="onMouseMove">
    
    <!-- Ambient Universe Background (Subtle) -->
    <div class="absolute inset-0 pointer-events-none transition-transform duration-100 ease-out z-0"
         :style="{ transform: `translate(${mouseX}px, ${mouseY}px)` }">
         <!-- Very subtle ambient glow, no hard background -->
         <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[500px] h-[500px] bg-indigo-600/10 rounded-full blur-[120px] mix-blend-screen animate-pulse-slow"></div>
         
         <!-- Starfield/Particles -->
         <div class="absolute top-1/3 left-1/4 w-1 h-1 bg-white rounded-full shadow-[0_0_10px_white] animate-twinkle"></div>
         <div class="absolute bottom-1/3 right-1/4 w-1.5 h-1.5 bg-indigo-300 rounded-full shadow-[0_0_15px_#818cf8] animate-twinkle-delay"></div>
    </div>

    <!-- MODE SWITCH TRANSITION -->
    <Transition name="mode-switch" mode="out-in">
        
        <!-- MODE 1: THE JOURNEY SEQUENCE -->
        <div v-if="viewMode === 'sequence'" key="sequence" class="relative w-full h-full flex items-center justify-center">

            <!-- MAIN DEVICE CONTAINER -->
            <div class="relative transition-all duration-[1.5s] ease-[cubic-bezier(0.23,1,0.32,1)] z-20"
                 :class="phase === 'orbit' ? 'translate-y-[150px] scale-90 will-change-transform' : 'scale-100'">
                
                <!-- The Device Frame (Slightly Reduced Size) -->
                <div class="relative w-[280px] h-[580px] bg-slate-950 rounded-[50px] shadow-[0_30px_80px_rgba(0,0,0,0.6),0_0_0_2px_rgba(255,255,255,0.1)] border-[8px] border-slate-900 overflow-hidden ring-1 ring-white/10 transition-all duration-[1.5s] ease-[cubic-bezier(0.23,1,0.32,1)] transform-style-3d bg-gradient-to-br from-slate-900 via-slate-950 to-black"
                     :class="phase === 'orbit' ? 'projector-mode shadow-[0_0_50px_rgba(99,102,241,0.3)]' : ''">
            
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

                <!-- 2. SCANNING UI -->
                <Transition name="fade-slow">
                    <div v-show="phase === 'scan'" class="absolute inset-0 z-20">
                         
                         <!-- Matrix Background -->
                         <div class="absolute inset-0 bg-slate-900">
                             <div class="absolute inset-0 bg-[radial-gradient(circle_at_center,_rgba(99,102,241,0.15)_0%,_transparent_70%)]"></div>
                             <div class="absolute inset-0 bg-[linear-gradient(rgba(255,255,255,0.03)_1px,transparent_1px),linear-gradient(90deg,rgba(255,255,255,0.03)_1px,transparent_1px)] bg-[size:32px_32px] animate-pan-grid perspective-grid"></div>
                         </div>
                         
                         <!-- Scanner Beam -->
                         <div class="absolute top-0 left-0 w-full h-1/2 bg-gradient-to-b from-green-500/10 to-transparent animate-scan-beam pointer-events-none"></div>

                         <!-- HUD: Focus Brackets -->
                         <div class="absolute inset-0 flex flex-col items-center justify-center pointer-events-none">
                             <div class="w-64 h-64 border border-white/20 rounded-[30px] relative flex items-center justify-center">
                                 <div class="absolute top-[-1px] left-[-1px] w-6 h-6 border-t-2 border-l-2 border-white rounded-tl-[10px]"></div>
                                 <div class="absolute top-[-1px] right-[-1px] w-6 h-6 border-t-2 border-r-2 border-white rounded-tr-[10px]"></div>
                                 <div class="absolute bottom-[-1px] left-[-1px] w-6 h-6 border-b-2 border-l-2 border-white rounded-bl-[10px]"></div>
                                 <div class="absolute bottom-[-1px] right-[-1px] w-6 h-6 border-b-2 border-r-2 border-white rounded-br-[10px]"></div>
                                 
                                 <!-- The Wireframe Cube -->
                                 <div class="relative w-32 h-32 transform-style-3d animate-spin-scan">
                                     <div v-for="face in ['front', 'back', 'right', 'left', 'top', 'bottom']" :key="face"
                                          class="absolute inset-0 border border-green-500/40 bg-green-500/5 box-shadow-glow"
                                          :class="face"></div>
                                 </div>
                             </div>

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


            <!-- 3. ORBIT PHASE: THE ISOMETRIC ROOM (Mini-Showroom) -->
            <Transition name="hologram-materialize">
                <div v-show="phase === 'orbit'" class="absolute z-30 [perspective:1200px] pointer-events-auto cursor-grab active:cursor-grabbing">
                     <div class="scene">
                        <!-- The Room Container -->
                        <div class="room" :style="{ transform: `rotateX(${rotationX}deg) rotateY(${rotationY}deg)` }">
                            <!-- Floor -->
                            <div class="room-face floor">
                                <div class="absolute inset-0 grid-pattern"></div>
                            </div>
                            <!-- Back Left Wall -->
                            <div class="room-face wall-left">
                                <div class="absolute bottom-0 left-0 w-full h-32 bg-gradient-to-t from-indigo-500/10 to-transparent"></div>
                            </div>
                            <!-- Back Right Wall -->
                            <div class="room-face wall-right">
                                <div class="absolute bottom-0 left-0 w-full h-32 bg-gradient-to-t from-purple-500/10 to-transparent"></div>
                            </div>

                            <!-- The Feature Piece (Pedestal + Floating Art) -->
                            <div class="pedestal">
                                <div class="pedestal-top"></div>
                                <div class="pedestal-side s1"></div>
                                <div class="pedestal-side s2"></div>
                                <div class="pedestal-side s3"></div>
                                <div class="pedestal-side s4"></div>
                            </div>
                            
                            <!-- Artifact: 3D PHONE -->
                            <div class="artifact animate-float-complex">
                                <!-- Phone Body -->
                                <div class="phone-3d">
                                    <div class="phone-face phone-front">
                                        <div class="absolute top-1 left-1/2 -translate-x-1/2 w-4 h-1 bg-black rounded-full"></div>
                                        <div class="absolute inset-0 bg-gradient-to-br from-indigo-500/20 to-purple-500/20 rounded-[4px] border border-white/20"></div>
                                    </div>
                                    <div class="phone-face phone-back"></div>
                                    <div class="phone-face phone-right"></div>
                                    <div class="phone-face phone-left"></div>
                                    <div class="phone-face phone-top"></div>
                                    <div class="phone-face phone-bottom"></div>
                                </div>
                                <!-- Orbiting Rings -->
                                <div class="artifact-ring-1 animate-spin-slow-reverse"></div>
                                <div class="artifact-ring-2 animate-spin-slow"></div>
                            </div>

                            <!-- Particles inside Room -->
                            <div class="absolute inset-0 pointer-events-none">
                                <div v-for="n in 5" :key="n" class="absolute w-1 h-1 bg-white rounded-full animate-float-particle" 
                                     :style="{ top: `${Math.random()*100}%`, left: `${Math.random()*100}%`, animationDelay: `${n*0.5}s` }"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </Transition>
        </div>

        <div v-else key="showcase" class="relative w-full h-full flex items-center justify-center p-10">
            <!-- MODE 2: CAROUSEL SHOWCASE (3 Visuals) -->
            <!-- Glass Dashboard Container -->
            <div class="relative w-[340px] h-[420px] bg-slate-900/40 backdrop-blur-2xl rounded-[40px] border border-white/10 shadow-[0_30px_60px_-10px_rgba(0,0,0,0.5)] overflow-hidden animate-float-card group cursor-pointer hover:border-indigo-500/30 transition-colors duration-500">
                
                <!-- Inner Glare -->
                <div class="absolute inset-0 bg-gradient-to-br from-white/10 via-transparent to-transparent pointer-events-none"></div>

                <!-- CAROUSEL CONTENT TRANSITION -->
                <Transition name="fade-slide" mode="out-in">
                    
                    <!-- SLIDE 1: ANALYTICS -->
                    <div v-if="carouselIndex === 0" key="analytics" class="w-full h-full">
                         <!-- Header -->
                        <div class="absolute top-8 left-8 right-8 flex justify-between items-start z-10">
                            <div>
                                <div class="text-white font-bold text-lg leading-tight">AR Analytics</div>
                                <div class="text-white/40 text-xs mt-1">Real-time Performance</div>
                            </div>
                            <div class="flex flex-col items-end gap-1">
                                <div class="flex items-center gap-1.5 bg-green-500/20 px-2 py-1 rounded-full border border-green-500/20">
                                    <div class="w-1.5 h-1.5 bg-green-400 rounded-full animate-pulse"></div>
                                    <span class="text-[9px] font-bold text-green-400 uppercase tracking-wider">LIVE</span>
                                </div>
                            </div>
                        </div>

                        <!-- Main Chart Area -->
                        <div class="absolute top-24 left-0 w-full h-32 px-4">
                            <!-- SVG Chart Line -->
                            <svg viewBox="0 0 100 40" class="w-full h-full overflow-visible drop-shadow-[0_4px_10px_rgba(99,102,241,0.3)]">
                                <path d="M0,35 Q10,32 20,25 T40,20 T60,15 T80,10 T100,5" fill="none" stroke="url(#gradientLine)" stroke-width="2" stroke-linecap="round" class="animate-draw-line" />
                                <defs>
                                    <linearGradient id="gradientLine" x1="0%" y1="0%" x2="100%" y2="0%">
                                        <stop offset="0%" stop-color="#818cf8" stop-opacity="0.2" />
                                        <stop offset="50%" stop-color="#818cf8" />
                                        <stop offset="100%" stop-color="#c084fc" />
                                    </linearGradient>
                                </defs>
                                <!-- Floating Points -->
                                <circle cx="20" cy="25" r="1.5" fill="white" class="animate-ping-slow" />
                                <circle cx="60" cy="15" r="1.5" fill="white" class="animate-ping-slow" style="animation-delay: 1s" />
                                <circle cx="100" cy="5" r="2" fill="white" />
                            </svg>
                        </div>
                    </div>

                    <!-- SLIDE 2: COMMERCE (Product) -->
                    <div v-else-if="carouselIndex === 1" key="commerce" class="w-full h-full">
                         <!-- Header -->
                        <div class="absolute top-8 left-8 right-8 flex justify-between items-start z-10">
                            <div>
                                <div class="text-white font-bold text-lg leading-tight">Immersive</div>
                                <div class="text-white/40 text-xs mt-1">Product Experience</div>
                            </div>
                            <div class="flex items-center gap-1.5 bg-indigo-500/20 px-2 py-1 rounded-full border border-indigo-500/20">
                                <span class="text-[9px] font-bold text-indigo-400 uppercase tracking-wider">3D VIEW</span>
                            </div>
                        </div>

                        <!-- Central Product Icon -->
                        <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-32 h-32 flex items-center justify-center">
                             <div class="w-24 h-24 rounded-2xl bg-gradient-to-tr from-white/10 to-transparent border border-white/10 rotate-12 backdrop-blur-md flex items-center justify-center shadow-2xl">
                                 <!-- Simple Chair Icon SVG -->
                                 <svg viewBox="0 0 24 24" fill="none" class="w-12 h-12 text-white/80" stroke="currentColor" stroke-width="1.5">
                                     <path d="M7 10v10M17 10v10M7 10h10v-3a4 4 0 00-8 0v3z" />
                                 </svg>
                             </div>
                             <!-- Floating Tags -->
                             <div class="absolute -right-4 top-0 bg-slate-800/90 text-[8px] text-white px-2 py-1 rounded-full border border-white/10 animate-float-slow">
                                 $499.00
                             </div>
                             <div class="absolute -left-4 bottom-0 bg-slate-800/90 text-[8px] text-white px-2 py-1 rounded-full border border-white/10 animate-float-slow" style="animation-delay: 1.5s">
                                 Velvet
                             </div>
                        </div>

                        <!-- Action Button -->
                        <div class="absolute bottom-8 left-1/2 -translate-x-1/2">
                            <div class="bg-indigo-600 text-white text-[10px] font-bold py-2 px-6 rounded-full shadow-lg shadow-indigo-500/40 animate-pulse-slow">
                                VIEW IN ROOM
                            </div>
                        </div>
                    </div>
                
                    <!-- SLIDE 3: GLOBAL (Map) -->
                    <div v-else-if="carouselIndex === 2" key="global" class="w-full h-full">
                         <!-- Header -->
                        <div class="absolute top-8 left-8 right-8 flex justify-between items-start z-10">
                            <div>
                                <div class="text-white font-bold text-lg leading-tight">Global Reach</div>
                                <div class="text-white/40 text-xs mt-1">Active Users Worldwide</div>
                            </div>
                        </div>

                        <!-- Globe/Map Visualization -->
                        <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-48 h-48 opacity-50">
                             <div class="w-full h-full rounded-full border border-white/10 flex items-center justify-center animate-spin-slow">
                                 <div class="w-[90%] h-[90%] rounded-full border border-dashed border-white/10 flex items-center justify-center rotate-45">
                                      <div class="w-2 h-2 bg-indigo-400 rounded-full shadow-[0_0_10px_#818cf8] absolute top-2"></div>
                                      <div class="w-2 h-2 bg-pink-400 rounded-full shadow-[0_0_10px_#e879f9] absolute bottom-4 right-4"></div>
                                 </div>
                             </div>
                        </div>

                         <div class="absolute bottom-12 left-0 w-full text-center">
                            <div class="text-3xl font-bold text-transparent bg-clip-text bg-gradient-to-r from-indigo-400 to-cyan-400">1.2M+</div>
                            <div class="text-xs text-slate-400">Interactions</div>
                        </div>
                    </div>

                </Transition>


                <!-- Bottom Stats (Shared or Conditional) -->
                <div v-if="carouselIndex === 0" class="absolute bottom-0 w-full p-6 bg-gradient-to-t from-black/50 to-transparent">
                    <div class="flex justify-between items-end">
                        <div class="flex -space-x-3">
                            <div v-for="n in 3" :key="n" class="w-8 h-8 rounded-full border-2 border-slate-900 bg-slate-800 flex items-center justify-center text-[10px] text-white font-bold relative z-10">
                                <span v-if="n<3">U{{n}}</span>
                                <span v-else>+</span>
                            </div>
                        </div>
                        <div class="text-right">
                            <div class="text-2xl font-bold text-white">4.2k</div>
                            <div class="text-xs text-indigo-300">Active Views</div>
                        </div>
                    </div>
                </div>

            </div>

            <!-- Floating Elements around Card -->
            <div class="absolute top-1/4 left-1/4 w-32 h-32 bg-purple-500/20 rounded-full blur-3xl animate-pulse-slow -z-10"></div>
            <div class="absolute bottom-1/4 right-1/4 w-40 h-40 bg-indigo-500/20 rounded-full blur-3xl animate-pulse-slow -z-10" style="animation-delay: 1s"></div>
        </div>
    </Transition>  

  </div>
</template>

<style scoped>
/* 3D Phone Styles */
.phone-3d { 
    position: absolute; top: 50%; left: 50%; width: 40px; height: 80px; 
    transform-style: preserve-3d; 
    transform: translate(-50%, -50%);
}
.phone-face { 
    position: absolute; background: rgba(0,0,0,0.8); border: 1px solid rgba(255,255,255,0.2);
}
.phone-front { width: 40px; height: 80px; transform: translateZ(5px); background: #000; border-radius: 6px; overflow: hidden; }
.phone-back { width: 40px; height: 80px; transform: translateZ(-5px) rotateY(180deg); background: linear-gradient(to bottom right, #333, #111); border-radius: 6px; }
.phone-right { width: 10px; height: 80px; transform: rotateY(90deg) translateZ(35px); background: #222; }
.phone-left { width: 10px; height: 80px; transform: rotateY(-90deg) translateZ(5px); background: #222; }
.phone-top { width: 40px; height: 10px; transform: rotateX(90deg) translateZ(5px); background: #222; }
.phone-bottom { width: 40px; height: 10px; transform: rotateX(-90deg) translateZ(75px); background: #222; }

/* Existing Keyframes */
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
    100% { transform: rotateX(-15deg) rotateY(225deg); } 
}
.animate-spin-scan { transform: rotateX(-15deg) rotateY(45deg); }

@keyframes shockwave {
    0% { transform: translate(-50%, -50%) scale(0.5); opacity: 0; border-width: 10px; }
    10% { opacity: 1; }
    100% { transform: translate(-50%, -50%) scale(2); opacity: 0; border-width: 0px; }
}
.animate-shockwave { animation: shockwave 1.5s cubic-bezier(0, 0, 0.2, 1) forwards; }

@keyframes float-slow {
     0%, 100% { transform: translateY(0px) rotateY(0deg); }
     50% { transform: translateY(-15px) rotateY(180deg); }
}
.animate-float-slow { animation: float-slow 8s ease-in-out infinite; }

/* Transitions */
.fade-slide-enter-active, .fade-slide-leave-active { transition: all 0.6s ease; }
.fade-slide-enter-from { opacity: 0; transform: translateY(20px); }
.fade-slide-leave-to { opacity: 0; transform: translateY(-20px); }

.fade-slow-enter-active, .fade-slow-leave-active { transition: opacity 1s ease; }
.fade-slow-enter-from, .fade-slow-leave-to { opacity: 0; }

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
    100% { 
        clip-path: polygon(0 0, 100% 0, 100% 100%, 0 100%);
        filter: grayscale(0) brightness(1);
        transform: scale(1);
    }
}

/* 3D Scene Styles */
.scene { width: 300px; height: 300px; display: flex; align-items: center; justify-content: center; transform-style: preserve-3d; }
.room { width: 200px; height: 200px; position: relative; transform-style: preserve-3d; transition: transform 0.1s linear; }

/* Generic Face - transparent by default */
.room-face {
    position: absolute; width: 200px; height: 200px;
    background: transparent;
    border: none;
    backface-visibility: visible;
    pointer-events: none;
}

/* Floor: Located at bottom (Y=100), facing Up */
.floor {
    transform: translateY(100px) rotateX(90deg);
    /* Very subtle grid, no solid background color */
    background: radial-gradient(circle at center, rgba(99,102,241,0.1), transparent 70%);
    border: 1px solid rgba(255,255,255,0.05);
}
.grid-pattern {
    background-image: linear-gradient(rgba(255,255,255,0.1) 1px, transparent 1px), linear-gradient(90deg, rgba(255,255,255,0.1) 1px, transparent 1px);
    background-size: 20px 20px;
    width: 100%; height: 100%;
    opacity: 0.3; /* Faint grid */
}

/* Back Left Wall: Located at Left (X=-100), Facing In (Right) */
.wall-left {
    transform: translateX(-100px) rotateY(90deg);
    /* Gradient from bottom only */
    background: linear-gradient(to top, rgba(99,102,241,0.05), transparent 50%);
    border-right: 1px solid rgba(255,255,255,0.05);
}

/* Back Right Wall: Located at Back (Z=-100), Facing In (Front) */
.wall-right {
    transform: translateZ(-100px);
    background: linear-gradient(to top, rgba(168,85,247,0.05), transparent 50%);
    border-left: 1px solid rgba(255,255,255,0.05); /* Corner accent */
}

/* Pedestal - Centered on floor */
.pedestal {
    position: absolute; top: 50%; left: 50%; width: 60px; height: 80px;
    /* Move to floor level. Floor is at Y=+100 relative to center 0. 
       Pedestal is 80 high. So bottom should be at +100. Center is +60. */
    transform: translate(-50%, -50%) translateY(60px);
    transform-style: preserve-3d;
}
/* Pedestal Sides - Glassy */
.pedestal-side { 
    position: absolute; width: 60px; height: 80px; 
    background: rgba(255,255,255,0.03); 
    border: 1px solid rgba(255,255,255,0.05); 
}
.s1 { transform: translateZ(30px); }
.s2 { transform: rotateY(180deg) translateZ(30px); }
.s3 { transform: rotateY(90deg) translateZ(30px); }
.s4 { transform: rotateY(-90deg) translateZ(30px); }
.pedestal-top { 
    position: absolute; width: 60px; height: 60px; 
    background: rgba(255,255,255,0.05); 
    box-shadow: 0 0 20px rgba(99,102,241,0.2);
    transform: rotateX(90deg) translateZ(40px); 
}

/* Artifact - Centered above pedestal */
.artifact {
    position: absolute; top: 50%; left: 50%; width: 0; height: 0;
    transform-style: preserve-3d;
    /* Float animation will apply offsets */
}
.artifact-core {
    position: absolute; left: -20px; top: -35px; /* Centering 40x70 object */
    width: 40px; height: 70px; 
    background: linear-gradient(135deg, rgba(99,102,241,0.9), rgba(217,70,239,0.9));
    clip-path: polygon(50% 0%, 100% 50%, 50% 100%, 0% 50%);
    box-shadow: 0 0 30px rgba(168,85,247,0.8);
    filter: drop-shadow(0 0 10px rgba(255,255,255,0.5));
}
.artifact-ring-1 {
    position: absolute; top: -35px; left: -35px; width: 70px; height: 70px;
    border: 1px solid rgba(255,255,255,0.6); border-radius: 50%;
    transform: rotateX(75deg);
    box-shadow: 0 0 10px rgba(255,255,255,0.2);
}
.artifact-ring-2 {
    position: absolute; top: -45px; left: -45px; width: 90px; height: 90px;
    border: 1px solid rgba(99,102,241,0.6); border-radius: 50%;
    transform: rotateY(60deg);
}

/* Wireframe Scan Cube - kept for Phase 2 */
.face {
    position: absolute; width: 140px; height: 140px;
    border: 1px solid rgba(74, 222, 128, 0.5);
    display: flex; align-items: center; justify-content: center;
}
.box-shadow-glow { box-shadow: 0 0 10px rgba(74, 222, 128, 0.2); }

.front  { transform: rotateY(0deg) translateZ(70px); }
.back   { transform: rotateY(180deg) translateZ(70px); }
.right  { transform: rotateY(90deg) translateZ(70px); }
.left   { transform: rotateY(-90deg) translateZ(70px); }
.top    { transform: rotateX(90deg) translateZ(70px); }
.bottom { transform: rotateX(-90deg) translateZ(70px); }

.animate-pulse-slow { animation: pulse 4s cubic-bezier(0.4, 0, 0.6, 1) infinite; }
</style>
