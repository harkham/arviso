<script setup lang="ts">
import { ref } from 'vue'
import { useApi } from '~/composables/useApi'
import { useToast } from '~/composables/useToast'
import { useI18n } from 'vue-i18n'

const { t } = useI18n()
const toast = useToast()
const isOpen = ref(false)
const loading = ref(false)
const form = ref({
  name: '',
  email: '',
  message: ''
})

const toggleOpen = () => {
  isOpen.value = !isOpen.value
}

const submit = async () => {
  loading.value = true
  try {
    await useApi('/api/contact', {
      method: 'POST',
      body: form.value
    })
    
    toast.success(t('common.messageSent', 'Message envoyé !'))
    isOpen.value = false
    form.value = { name: '', email: '', message: '' }
  } catch (e) {
    toast.error(t('common.error', 'Une erreur est survenue'))
  } finally {
    loading.value = false
  }
}
</script>

<template>
  <div class="fixed bottom-6 right-6 z-50 flex flex-col items-end">
    <!-- Chat Window -->
    <transition name="slide-up">
      <div v-if="isOpen" class="mb-4 w-full max-w-sm bg-slate-800 border border-white/10 rounded-2xl shadow-2xl overflow-hidden flex flex-col">
        <div class="p-4 bg-indigo-600 flex justify-between items-center text-white">
          <h3 class="font-bold">{{ t('home.contact.title', 'Contactez-nous') }}</h3>
          <button @click="toggleOpen" class="text-white/80 hover:text-white text-xl">×</button>
        </div>
        
        <div class="p-5">
          <p class="text-sm text-slate-400 mb-4">{{ t('home.contact.subtitle', 'Une question ? Laissez-nous un message.') }}</p>
          
          <form @submit.prevent="submit" class="space-y-4">
            <div>
              <input 
                v-model="form.name" 
                required
                :placeholder="t('home.contact.name', 'Votre nom')" 
                class="w-full px-4 py-2.5 bg-slate-900/50 border border-white/10 rounded-lg text-white text-sm focus:outline-none focus:border-indigo-500 transition-colors"
              />
            </div>
            <div>
              <input 
                v-model="form.email" 
                type="email"
                required
                :placeholder="t('home.contact.email', 'Votre email')" 
                class="w-full px-4 py-2.5 bg-slate-900/50 border border-white/10 rounded-lg text-white text-sm focus:outline-none focus:border-indigo-500 transition-colors"
              />
            </div>
            <div>
              <textarea 
                v-model="form.message" 
                required
                rows="6"
                :placeholder="t('home.contact.message', 'Comment pouvons-nous vous aider ?')" 
                class="w-full px-4 py-2.5 bg-slate-900/50 border border-white/10 rounded-lg text-white text-sm focus:outline-none focus:border-indigo-500 transition-colors resize-none"
              ></textarea>
            </div>
            
            <button 
              type="submit" 
              :disabled="loading"
              class="w-full py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg font-medium transition-all shadow-lg shadow-indigo-500/20 flex items-center justify-center gap-2"
            >
              <span v-if="loading" class="animate-spin">⟳</span>
              {{ loading ? t('common.sending', 'Envoi...') : t('common.send', 'Envoyer') }}
            </button>
          </form>
        </div>
        
        <div class="p-3 bg-slate-900/50 text-center border-t border-white/5">
          <p class="text-[10px] text-slate-500">Powered by ARVISO</p>
        </div>
      </div>
    </transition>

    <!-- Floating Button -->
    <button 
      @click="toggleOpen"
      class="w-14 h-14 bg-indigo-600 hover:bg-indigo-500 text-white rounded-full shadow-xl shadow-indigo-600/30 flex items-center justify-center transition-all transform hover:scale-105 active:scale-95 group"
    >
      <transition name="rotate">
        <span v-if="!isOpen" class="text-2xl group-hover:rotate-12 transition-transform">💬</span>
        <span v-else class="text-2xl">✕</span>
      </transition>
    </button>
  </div>
</template>

<style scoped>
.slide-up-enter-active,
.slide-up-leave-active {
  transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
}

.slide-up-enter-from,
.slide-up-leave-to {
  opacity: 0;
  transform: translateY(20px) scale(0.95);
}

.rotate-enter-active,
.rotate-leave-active {
  transition: opacity 0.2s ease, transform 0.2s ease;
}

.rotate-enter-from,
.rotate-leave-to {
  opacity: 0;
  transform: rotate(90deg) scale(0.5);
}
</style>
