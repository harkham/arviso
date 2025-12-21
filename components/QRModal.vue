<template>
  <div v-if="show" class="qr-modal-overlay" @click.self="$emit('close')">
    <div class="qr-modal">
      <button class="btn-close" @click="$emit('close')">✕</button>
      
      <h2>{{ title }}</h2>
      <p class="qr-url">{{ url }}</p>
      
      <div class="qr-container">
        <img v-if="qrDataUrl" :src="qrDataUrl" alt="QR Code" class="qr-image" />
        <div v-else class="qr-loading">Génération...</div>
      </div>
      
      <div class="qr-actions">
        <button @click="copyUrl" class="btn btn-outline">
          📋 Copier le lien
        </button>
        <button @click="download" class="btn btn-primary">
          📥 Télécharger PNG
        </button>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
const props = defineProps<{
  show: boolean
  url: string
  title: string
  filename: string
}>()

const emit = defineEmits(['close'])

const { generateQR, downloadQR } = useQR()
const toast = useToast()

const qrDataUrl = ref<string | null>(null)

watch(() => props.show, async (isVisible) => {
  if (isVisible && props.url) {
    qrDataUrl.value = await generateQR(props.url)
  }
}, { immediate: true })

const copyUrl = () => {
  navigator.clipboard.writeText(props.url)
  toast.success('Lien copié !')
}

const download = async () => {
  await downloadQR(props.url, props.filename)
  toast.success('QR téléchargé !')
}
</script>

<style scoped>
.qr-modal-overlay {
  position: fixed;
  inset: 0;
  background: rgba(0, 0, 0, 0.8);
  backdrop-filter: blur(10px);
  display: flex;
  align-items: center;
  justify-content: center;
  z-index: 1000;
}

.qr-modal {
  background: var(--bg-secondary);
  border: 1px solid var(--glass-border);
  border-radius: 24px;
  padding: 40px;
  max-width: 400px;
  width: 90%;
  text-align: center;
  position: relative;
}

.btn-close {
  position: absolute;
  top: 15px;
  right: 15px;
  background: none;
  border: none;
  color: var(--text-muted);
  font-size: 20px;
  cursor: pointer;
}

.qr-modal h2 {
  margin-bottom: 8px;
  font-size: 20px;
}

.qr-url {
  color: var(--text-muted);
  font-size: 12px;
  margin-bottom: 24px;
  word-break: break-all;
}

.qr-container {
  background: white;
  border-radius: 16px;
  padding: 20px;
  display: inline-block;
  margin-bottom: 24px;
}

.qr-image {
  width: 200px;
  height: 200px;
}

.qr-loading {
  width: 200px;
  height: 200px;
  display: flex;
  align-items: center;
  justify-content: center;
  color: #333;
}

.qr-actions {
  display: flex;
  gap: 12px;
  justify-content: center;
}

.btn {
  padding: 12px 20px;
  border-radius: 10px;
  font-weight: 600;
  font-size: 14px;
  cursor: pointer;
  transition: all 0.3s;
}

.btn-primary {
  background: var(--primary);
  color: white;
  border: none;
}

.btn-outline {
  background: transparent;
  border: 1px solid var(--glass-border);
  color: white;
}
</style>
