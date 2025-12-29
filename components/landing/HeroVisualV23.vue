<script setup lang="ts">
</script>

<template>
    <div class="relative w-full h-[600px] flex items-center justify-center bg-transparent overflow-hidden">
        
        <!-- Comparison Container -->
        <div class="w-[600px]">
            
            <!-- Title -->
            <div class="text-center mb-8">
                <div class="text-white/60 text-xs font-bold tracking-widest mb-2">POURQUOI LE WEB AR ?</div>
                <div class="text-white text-2xl font-black">L'AR Sans Les Contraintes</div>
            </div>
            
            <!-- Comparison Table -->
            <div class="grid grid-cols-2 gap-4">
                
                <!-- Left: App Store (Bad) -->
                <div class="bg-slate-900/80 backdrop-blur-xl rounded-2xl p-6 border border-red-500/20">
                    <div class="text-center mb-6">
                        <div class="text-4xl mb-2">📱</div>
                        <div class="text-white/60 font-bold">App Native</div>
                    </div>
                    
                    <div class="space-y-4">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 bg-red-500/20 rounded-full flex items-center justify-center text-red-400">✗</div>
                            <div>
                                <div class="text-white/80 text-sm font-medium">Téléchargement</div>
                                <div class="text-white/40 text-xs">50-100 MB requis</div>
                            </div>
                        </div>
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 bg-red-500/20 rounded-full flex items-center justify-center text-red-400">✗</div>
                            <div>
                                <div class="text-white/80 text-sm font-medium">Installation</div>
                                <div class="text-white/40 text-xs">30+ secondes</div>
                            </div>
                        </div>
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 bg-red-500/20 rounded-full flex items-center justify-center text-red-400">✗</div>
                            <div>
                                <div class="text-white/80 text-sm font-medium">Mises à jour</div>
                                <div class="text-white/40 text-xs">Manuelles via Store</div>
                            </div>
                        </div>
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 bg-red-500/20 rounded-full flex items-center justify-center text-red-400">✗</div>
                            <div>
                                <div class="text-white/80 text-sm font-medium">Friction</div>
                                <div class="text-white/40 text-xs">5+ clics pour accéder</div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Right: Web AR (Good) -->
                <div class="bg-gradient-to-br from-green-500/10 to-emerald-500/10 backdrop-blur-xl rounded-2xl p-6 border border-green-500/30 shadow-[0_0_40px_rgba(34,197,94,0.15)]">
                    <div class="text-center mb-6">
                        <div class="text-4xl mb-2">🌐</div>
                        <div class="text-green-400 font-bold">Notre Solution Web AR</div>
                    </div>
                    
                    <div class="space-y-4">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 bg-green-500/30 rounded-full flex items-center justify-center text-green-400 font-bold">✓</div>
                            <div>
                                <div class="text-white text-sm font-medium">Instantané</div>
                                <div class="text-green-400/70 text-xs">Aucun téléchargement</div>
                            </div>
                        </div>
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 bg-green-500/30 rounded-full flex items-center justify-center text-green-400 font-bold">✓</div>
                            <div>
                                <div class="text-white text-sm font-medium">&lt; 2 secondes</div>
                                <div class="text-green-400/70 text-xs">Chargement ultra-rapide</div>
                            </div>
                        </div>
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 bg-green-500/30 rounded-full flex items-center justify-center text-green-400 font-bold">✓</div>
                            <div>
                                <div class="text-white text-sm font-medium">Toujours à jour</div>
                                <div class="text-green-400/70 text-xs">Automatique côté serveur</div>
                            </div>
                        </div>
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 bg-green-500/30 rounded-full flex items-center justify-center text-green-400 font-bold">✓</div>
                            <div>
                                <div class="text-white text-sm font-medium">1 clic</div>
                                <div class="text-green-400/70 text-xs">Lien ou QR code</div>
                            </div>
                        </div>
                    </div>
                </div>
                
            </div>
            
            <!-- Bottom Badges -->
            <div class="flex items-center justify-center gap-4 mt-6">
                <div class="bg-slate-800/50 rounded-full px-4 py-2 border border-white/10 flex items-center gap-2">
                    <span>🍎</span>
                    <span class="text-white/60 text-xs font-medium">iOS Safari</span>
                </div>
                <div class="bg-slate-800/50 rounded-full px-4 py-2 border border-white/10 flex items-center gap-2">
                    <span>🤖</span>
                    <span class="text-white/60 text-xs font-medium">Android Chrome</span>
                </div>
                <div class="bg-green-500/20 rounded-full px-4 py-2 border border-green-500/30 flex items-center gap-2">
                    <span class="text-green-400">✓</span>
                    <span class="text-green-400 text-xs font-bold">Sans App</span>
                </div>
            </div>
            
        </div>
        
    </div>
</template>

<style scoped>
</style>
