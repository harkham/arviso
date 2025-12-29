<script setup lang="ts">
import { ref, onMounted } from 'vue'

const step = ref(0)
const steps = ['Scan', 'Detect', 'Place', 'Interact']

onMounted(() => {
    const interval = setInterval(() => {
        step.value = (step.value + 1) % steps.length
    }, 2000)
    
    return () => clearInterval(interval)
})
</script>

<template>
    <div class="relative w-full h-[600px] flex items-center justify-center bg-transparent overflow-hidden">
        
        <!-- Flow Container -->
        <div class="w-[700px]">
            
            <!-- Title -->
            <div class="text-center mb-12">
                <div class="text-white/60 text-xs font-bold tracking-widest mb-2">EXPÉRIENCE FLUIDE</div>
                <div class="text-white text-2xl font-black">Du Scan à l'Interaction en 3 Étapes</div>
            </div>
            
            <!-- Flow Steps -->
            <div class="relative flex items-center justify-between">
                
                <!-- Step 1: Scan -->
                <div class="flex flex-col items-center relative z-10">
                    <div class="relative mb-4">
                        <div class="w-24 h-24 bg-gradient-to-br from-indigo-500 to-purple-600 rounded-2xl border-2 border-indigo-400/50 shadow-[0_0_40px_rgba(99,102,241,0.4)] flex items-center justify-center text-4xl transform transition-all duration-500"
                             :class="step === 0 ? 'scale-110 ring-4 ring-indigo-500/50' : 'scale-100'">
                            📷
                        </div>
                        <div v-if="step === 0" class="absolute -inset-2 border-2 border-indigo-400 rounded-2xl animate-ping opacity-20"></div>
                    </div>
                    <div class="text-center">
                        <div class="text-white font-bold text-sm mb-1">1. Scan</div>
                        <div class="text-white/50 text-xs">QR Code ou Lien</div>
                    </div>
                </div>
                
                <!-- Arrow 1 -->
                <div class="flex-1 relative h-1 mx-4">
                    <div class="absolute inset-0 bg-gradient-to-r from-indigo-500/30 to-purple-500/30 rounded-full"></div>
                    <div class="absolute inset-0 bg-gradient-to-r from-indigo-500 to-purple-500 rounded-full transform transition-all duration-1000"
                         :style="{ width: step >= 1 ? '100%' : '0%' }"></div>
                    <div class="absolute right-0 top-1/2 -translate-y-1/2 w-0 h-0 border-l-8 border-l-indigo-500 border-t-4 border-t-transparent border-b-4 border-b-transparent transform transition-all duration-1000"
                         :style="{ opacity: step >= 1 ? 1 : 0 }"></div>
                </div>
                
                <!-- Step 2: Detect -->
                <div class="flex flex-col items-center relative z-10">
                    <div class="relative mb-4">
                        <div class="w-24 h-24 bg-gradient-to-br from-emerald-500 to-teal-600 rounded-2xl border-2 border-emerald-400/50 shadow-[0_0_40px_rgba(16,185,129,0.4)] flex items-center justify-center text-4xl transform transition-all duration-500"
                             :class="step === 1 ? 'scale-110 ring-4 ring-emerald-500/50' : 'scale-100'">
                            🎯
                        </div>
                        <div v-if="step === 1" class="absolute -inset-2 border-2 border-emerald-400 rounded-2xl animate-ping opacity-20"></div>
                    </div>
                    <div class="text-center">
                        <div class="text-white font-bold text-sm mb-1">2. Détection</div>
                        <div class="text-white/50 text-xs">Reconnaissance AR</div>
                    </div>
                </div>
                
                <!-- Arrow 2 -->
                <div class="flex-1 relative h-1 mx-4">
                    <div class="absolute inset-0 bg-gradient-to-r from-emerald-500/30 to-amber-500/30 rounded-full"></div>
                    <div class="absolute inset-0 bg-gradient-to-r from-emerald-500 to-amber-500 rounded-full transform transition-all duration-1000"
                         :style="{ width: step >= 2 ? '100%' : '0%' }"></div>
                    <div class="absolute right-0 top-1/2 -translate-y-1/2 w-0 h-0 border-l-8 border-l-emerald-500 border-t-4 border-t-transparent border-b-4 border-b-transparent transform transition-all duration-1000"
                         :style="{ opacity: step >= 2 ? 1 : 0 }"></div>
                </div>
                
                <!-- Step 3: Interact -->
                <div class="flex flex-col items-center relative z-10">
                    <div class="relative mb-4">
                        <div class="w-24 h-24 bg-gradient-to-br from-amber-500 to-orange-600 rounded-2xl border-2 border-amber-400/50 shadow-[0_0_40px_rgba(245,158,11,0.4)] flex items-center justify-center text-4xl transform transition-all duration-500"
                             :class="step === 2 ? 'scale-110 ring-4 ring-amber-500/50' : 'scale-100'">
                            ✨
                        </div>
                        <div v-if="step === 2" class="absolute -inset-2 border-2 border-amber-400 rounded-2xl animate-ping opacity-20"></div>
                    </div>
                    <div class="text-center">
                        <div class="text-white font-bold text-sm mb-1">3. Interaction</div>
                        <div class="text-white/50 text-xs">Manipulation 3D</div>
                    </div>
                </div>
                
            </div>
            
            <!-- Progress Indicator -->
            <div class="mt-12 flex items-center justify-center gap-2">
                <div v-for="(s, i) in steps" :key="i"
                     class="w-2 h-2 rounded-full transition-all duration-300"
                     :class="step === i ? 'bg-indigo-500 w-8' : 'bg-white/20'"></div>
            </div>
            
            <!-- Bottom Stats -->
            <div class="mt-8 flex items-center justify-center gap-8">
                <div class="text-center">
                    <div class="text-indigo-400 text-2xl font-black">&lt; 2s</div>
                    <div class="text-white/50 text-xs">Chargement</div>
                </div>
                <div class="w-px h-8 bg-white/10"></div>
                <div class="text-center">
                    <div class="text-emerald-400 text-2xl font-black">100%</div>
                    <div class="text-white/50 text-xs">Compatible</div>
                </div>
                <div class="w-px h-8 bg-white/10"></div>
                <div class="text-center">
                    <div class="text-amber-400 text-2xl font-black">0</div>
                    <div class="text-white/50 text-xs">Installation</div>
                </div>
            </div>
            
        </div>
        
    </div>
</template>

<style scoped>
</style>

