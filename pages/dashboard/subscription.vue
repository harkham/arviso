<script setup lang="ts">
definePageMeta({
  middleware: 'auth'
})

const { user, fetchUser, token } = useAuth()
const toast = useToast()
const { t } = useI18n()
const router = useRouter()

// State
const subscription = ref<any>(null)
const invoices = ref<any[]>([])
const loading = ref(true)
const cancelLoading = ref(false)
const showCancelModal = ref(false)

// Fetch Plans Config
const { data: rawPlans } = await useFetch<any>('/api/config/plans')

// Transform API config to UI format
const plans = computed(() => {
  if (!rawPlans.value) return []
  
  const order = ['free', 'pro', 'enterprise']
  
  return order.map(key => {
    const p = rawPlans.value[key]
    if (!p) return null
    
    // Map features
    const featuresList = (p.features || []).map((f: any) => {
      const label = t(f.key)
      if (f.value !== undefined) {
        let val = f.value
        if (typeof val === 'string' && val.startsWith('pricing.')) {
            val = t(val)
        }
        return `${val} ${label}`
      }
      return label
    })

    return { 
      id: p.id, 
      name: t(p.name_key), 
      price: typeof p.price === 'number' && p.price > 0 ? p.price / 100 : 0, // Convert cents to eur if needed, or use formatted_price logic from pricing.
      // The template uses {{ plan.price }}€ so we need number or string. 
      // Pricing page used string formatted_price '29€'. Here template appends €.
      // Let's use logic: price in cents / 100.
      features: featuresList
    }
  }).filter(Boolean) as any[]
})

const currentPlan = computed(() => {
    if (!user.value || !plans.value.length) return null
    return plans.value.find(p => p.id === user.value?.plan) || plans.value[0]
})

// Fetch subscription data
const fetchSubscription = async () => {
  loading.value = true
  try {
    const data = await $fetch<any>('/api/subscription/status', {
      headers: { Authorization: `Bearer ${token.value}` }
    })
    subscription.value = data.subscription
    invoices.value = data.invoices || []
  } catch (e) {
    console.error('Failed to fetch subscription', e)
  } finally {
    loading.value = false
  }
}

// Upgrade plan
const upgradePlan = async (planId: string) => {
  try {
    const response = await $fetch<any>('/api/subscription/checkout', {
      method: 'POST',
      headers: { Authorization: `Bearer ${token.value}` },
      body: { plan: planId }
    })
    if (response.checkout_url) {
      window.location.href = response.checkout_url
    }
  } catch (e: any) {
    toast.error(e.data?.error || t('dashboard.subscription.toast.upgradeError'))
  }
}

// Cancel subscription
const cancelSubscription = async () => {
  cancelLoading.value = true
  try {
    await $fetch('/api/subscription/cancel', {
      method: 'POST',
      headers: { Authorization: `Bearer ${token.value}` }
    })
    toast.success(t('dashboard.subscription.toast.cancelled'))
    showCancelModal.value = false
    await fetchSubscription()
    await fetchUser()
  } catch (e: any) {
    toast.error(e.data?.error || t('dashboard.subscription.toast.cancelError'))
  } finally {
    cancelLoading.value = false
  }
}

// Resume subscription
const resumeSubscription = async () => {
  try {
    await $fetch('/api/subscription/resume', {
      method: 'POST',
      headers: { Authorization: `Bearer ${token.value}` }
    })
    toast.success(t('dashboard.subscription.toast.resumed'))
    await fetchSubscription()
  } catch (e: any) {
    toast.error(e.data?.error || t('dashboard.subscription.toast.resumeError'))
  }
}

// Format date
const formatDate = (dateStr: string) => {
  return new Date(dateStr).toLocaleDateString('fr-FR', {
    day: 'numeric',
    month: 'long',
    year: 'numeric'
  })
}

onMounted(async () => {
  if (!user.value) await fetchUser()
  await fetchSubscription()
})
</script>

<template>
  <div class="subscription-page">
    <AppHeader />
    <div class="subscription-container">
      
      <NuxtLink to="/dashboard" class="back-link">
        ← {{ $t('viewer.back') }}
      </NuxtLink>

      <h1>💳 {{ $t('dashboard.subscription.title') }}</h1>

      <!-- Loading -->
      <div v-if="loading" class="loading-state">
        <div class="spinner"></div>
        <p>{{ $t('dashboard.subscription.loading') }}</p>
      </div>

      <template v-else>
        <!-- Current Plan Card -->
        <div class="plan-card current" :class="currentPlan.id">
          <div class="plan-header">
            <div>
              <span class="plan-badge" :class="currentPlan.id">{{ currentPlan.name }}</span>
              <h2>{{ $t('dashboard.subscription.currentPlan.title') }}</h2>
            </div>
            <div class="plan-price">
              <span class="price">{{ currentPlan.price }}€</span>
              <span class="period">{{ $t('dashboard.subscription.currentPlan.period') }}</span>
            </div>
          </div>
          
          <ul class="plan-features">
            <li v-for="feature in currentPlan.features" :key="feature">
              ✓ {{ feature }}
            </li>
          </ul>

          <div v-if="subscription" class="subscription-status">
            <div class="status-item">
              <span class="label">{{ $t('dashboard.subscription.status.label') }}</span>
              <span class="value" :class="{ active: subscription.stripe_status === 'active' && !subscription.ends_at, cancelled: subscription.ends_at }">
                {{ subscription.ends_at ? $t('dashboard.subscription.status.cancelled') : 
                   subscription.stripe_status === 'active' ? $t('dashboard.subscription.status.active') : 
                   subscription.stripe_status }}
              </span>
            </div>
            <div v-if="subscription.ends_at" class="status-item">
              <span class="label">{{ $t('dashboard.subscription.status.endsAt') }}</span>
              <span class="value warning">{{ formatDate(subscription.ends_at) }}</span>
            </div>
          </div>

          <!-- Cancelled State Banner -->
          <div v-if="subscription && subscription.ends_at" class="cancelled-banner">
            <div class="cancelled-info">
              <span class="cancelled-icon">📅</span>
              <div>
                <strong>{{ $t('dashboard.subscription.cancelledBanner.title') }}</strong>
                <p>{{ $t('dashboard.subscription.cancelledBanner.text') }} {{ formatDate(subscription.ends_at) }}.</p>
              </div>
            </div>
            <button @click="resumeSubscription" class="btn btn-primary">
              ↩️ {{ $t('dashboard.subscription.actions.resume') }}
            </button>
          </div>

          <!-- Actions (only show if not cancelled) -->
          <div v-else-if="currentPlan.id !== 'free'" class="plan-actions">
            <template v-if="subscription && subscription.stripe_status === 'active'">
              <button @click="showCancelModal = true" class="btn btn-outline-danger">
                {{ $t('dashboard.subscription.actions.cancel') }}
              </button>
            </template>
            <button v-else-if="!subscription" @click="showCancelModal = true" class="btn btn-outline-danger">
              {{ $t('dashboard.subscription.actions.cancel') }}
            </button>
          </div>
        </div>

        <!-- Upgrade Options -->
        <div v-if="currentPlan.id !== 'enterprise'" class="upgrade-section">
          <h3>🚀 {{ $t('dashboard.subscription.currentPlan.upgrade') }}</h3>
          <div class="plans-grid">
            <div 
              v-for="plan in plans.filter(p => plans.indexOf(p) > plans.indexOf(currentPlan))" 
              :key="plan.id" 
              class="plan-option"
              :class="plan.id"
            >
              <div class="plan-option-header">
                <span class="plan-name">{{ plan.name }}</span>
                <span class="plan-price">{{ plan.price }}€<small>{{ $t('dashboard.subscription.currentPlan.period') }}</small></span>
              </div>
              <ul>
                <li v-for="feature in plan.features" :key="feature">{{ feature }}</li>
              </ul>
              <button @click="upgradePlan(plan.id)" class="btn btn-primary">
                {{ $t('dashboard.subscription.actions.upgrade') }} {{ plan.name }}
              </button>
            </div>
          </div>
        </div>

        <!-- Invoices -->
        <div v-if="invoices.length > 0" class="invoices-section">
          <h3>📄 {{ $t('dashboard.subscription.invoices.title') }}</h3>
          <div class="invoices-list">
            <div v-for="invoice in invoices" :key="invoice.id" class="invoice-item">
              <div class="invoice-info">
                <span class="invoice-date">{{ formatDate(invoice.created_at) }}</span>
                <span class="invoice-amount">{{ (invoice.amount / 100).toFixed(2) }}€</span>
              </div>
              <a v-if="invoice.invoice_url" :href="invoice.invoice_url" target="_blank" class="btn btn-sm">
                {{ $t('dashboard.subscription.invoices.download') }}
              </a>
            </div>
          </div>
        </div>

        <!-- No subscription state -->
        <div v-if="!subscription && currentPlan.id === 'free'" class="free-state">
          <p>{{ $t('dashboard.subscription.freeState') }}</p>
        </div>
      </template>

      <!-- Cancel Modal -->
      <div v-if="showCancelModal" class="modal-overlay" @click.self="showCancelModal = false">
        <div class="cancel-modal">
          <h3>😢 {{ $t('dashboard.subscription.cancelModal.title') }}</h3>
          <p>{{ $t('dashboard.subscription.cancelModal.text1') }}</p>
          <p>{{ $t('dashboard.subscription.cancelModal.text2') }}</p>
          <div class="modal-actions">
            <button @click="showCancelModal = false" class="btn btn-secondary">{{ $t('dashboard.subscription.cancelModal.keep') }}</button>
            <button @click="cancelSubscription" class="btn btn-danger" :disabled="cancelLoading">
              {{ cancelLoading ? $t('common.loading') : $t('dashboard.subscription.cancelModal.confirm') }}
            </button>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<style scoped>
.subscription-page {
  min-height: 100vh;
  padding: 100px 20px 40px;
  background: var(--bg-color);
}

.subscription-container {
  max-width: 800px;
  margin: 0 auto;
  display: flex;
  flex-direction: column;
  gap: 24px;
}

.back-link {
  color: var(--text-muted);
  text-decoration: none;
  font-size: 14px;
}

.back-link:hover {
  color: var(--primary);
}

h1 {
  font-size: 28px;
  margin: 0;
}

h3 {
  font-size: 20px;
  margin: 0 0 16px 0;
}

/* Loading */
.loading-state {
  text-align: center;
  padding: 60px 20px;
}

.spinner {
  width: 40px;
  height: 40px;
  border: 3px solid var(--glass-border);
  border-top-color: var(--primary);
  border-radius: 50%;
  animation: spin 1s linear infinite;
  margin: 0 auto 16px;
}

@keyframes spin {
  to { transform: rotate(360deg); }
}

/* Plan Card */
.plan-card {
  background: var(--glass-bg);
  backdrop-filter: blur(20px);
  border: 1px solid var(--glass-border);
  border-radius: 20px;
  padding: 24px;
}

.plan-card.pro {
  border-color: rgba(139, 92, 246, 0.5);
  background: linear-gradient(135deg, rgba(139, 92, 246, 0.1), transparent);
}

.plan-card.enterprise {
  border-color: rgba(245, 158, 11, 0.5);
  background: linear-gradient(135deg, rgba(245, 158, 11, 0.1), transparent);
}

.plan-header {
  display: flex;
  justify-content: space-between;
  align-items: flex-start;
  margin-bottom: 20px;
}

.plan-badge {
  display: inline-block;
  padding: 4px 12px;
  border-radius: 20px;
  font-size: 12px;
  font-weight: 700;
  text-transform: uppercase;
  margin-bottom: 8px;
}

.plan-badge.free {
  background: rgba(100, 116, 139, 0.2);
  color: #94a3b8;
}

.plan-badge.pro {
  background: linear-gradient(135deg, #8b5cf6, #6366f1);
  color: white;
}

.plan-badge.enterprise {
  background: linear-gradient(135deg, #f59e0b, #d97706);
  color: white;
}

.plan-header h2 {
  font-size: 18px;
  margin: 0;
}

.plan-price {
  text-align: right;
}

.plan-price .price {
  font-size: 36px;
  font-weight: 700;
}

.plan-price .period {
  color: var(--text-muted);
  font-size: 14px;
}

.plan-features {
  list-style: none;
  padding: 0;
  margin: 0 0 20px 0;
  display: flex;
  flex-wrap: wrap;
  gap: 8px 24px;
}

.plan-features li {
  color: var(--text-muted);
  font-size: 14px;
}

/* Subscription Status */
.subscription-status {
  display: flex;
  gap: 24px;
  padding: 16px;
  background: rgba(0, 0, 0, 0.2);
  border-radius: 12px;
  margin-bottom: 16px;
}

.status-item {
  display: flex;
  flex-direction: column;
  gap: 4px;
}

.status-item .label {
  font-size: 12px;
  color: var(--text-muted);
}

.status-item .value {
  font-weight: 600;
}

.status-item .value.active {
  color: #10b981;
}

.status-item .value.canceled {
  color: #ef4444;
}

.status-item .value.cancelled {
  color: #ef4444;
}

.status-item .value.warning {
  color: #f59e0b;
}

/* Cancelled Banner */
.cancelled-banner {
  background: linear-gradient(135deg, rgba(245, 158, 11, 0.1), rgba(239, 68, 68, 0.1));
  border: 1px solid rgba(245, 158, 11, 0.3);
  border-radius: 16px;
  padding: 20px;
  display: flex;
  justify-content: space-between;
  align-items: center;
  gap: 16px;
  flex-wrap: wrap;
}

.cancelled-info {
  display: flex;
  align-items: flex-start;
  gap: 12px;
}

.cancelled-icon {
  font-size: 28px;
}

.cancelled-info strong {
  display: block;
  color: #f59e0b;
  margin-bottom: 4px;
}

.cancelled-info p {
  margin: 0;
  font-size: 14px;
  color: var(--text-muted);
}

/* Plan Actions */
.plan-actions {
  display: flex;
  gap: 12px;
}

/* Upgrade Section */
.upgrade-section {
  background: var(--glass-bg);
  border: 1px solid var(--glass-border);
  border-radius: 20px;
  padding: 24px;
}

.plans-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
  gap: 16px;
}

.plan-option {
  padding: 20px;
  border: 1px solid var(--glass-border);
  border-radius: 16px;
  background: rgba(0, 0, 0, 0.2);
}

.plan-option.pro {
  border-color: rgba(139, 92, 246, 0.3);
}

.plan-option.enterprise {
  border-color: rgba(245, 158, 11, 0.3);
}

.plan-option-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 16px;
}

.plan-name {
  font-weight: 600;
  font-size: 18px;
}

.plan-option .plan-price {
  font-size: 20px;
  font-weight: 700;
}

.plan-option .plan-price small {
  font-size: 12px;
  color: var(--text-muted);
  font-weight: 400;
}

.plan-option ul {
  list-style: none;
  padding: 0;
  margin: 0 0 16px 0;
}

.plan-option li {
  font-size: 13px;
  color: var(--text-muted);
  padding: 4px 0;
}

.plan-option li::before {
  content: "✓ ";
  color: var(--primary);
}

/* Invoices */
.invoices-section {
  background: var(--glass-bg);
  border: 1px solid var(--glass-border);
  border-radius: 20px;
  padding: 24px;
}

.invoices-list {
  display: flex;
  flex-direction: column;
  gap: 12px;
}

.invoice-item {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 12px 16px;
  background: rgba(0, 0, 0, 0.2);
  border-radius: 10px;
}

.invoice-info {
  display: flex;
  gap: 16px;
}

.invoice-date {
  color: var(--text-muted);
}

.invoice-amount {
  font-weight: 600;
}

/* Buttons */
.btn {
  padding: 12px 20px;
  border-radius: 10px;
  font-weight: 600;
  font-size: 14px;
  cursor: pointer;
  transition: all 0.2s;
  border: none;
  text-decoration: none;
}

.btn-sm {
  padding: 8px 14px;
  font-size: 13px;
}

.btn-primary {
  background: var(--primary);
  color: white;
}

.btn-secondary {
  background: rgba(255, 255, 255, 0.1);
  color: white;
}

.btn-outline-danger {
  background: transparent;
  border: 1px solid #ef4444;
  color: #ef4444;
}

.btn-danger {
  background: #ef4444;
  color: white;
}

.btn:hover:not(:disabled) {
  opacity: 0.9;
  transform: translateY(-1px);
}

.btn:disabled {
  opacity: 0.5;
  cursor: not-allowed;
}

/* Free State */
.free-state {
  text-align: center;
  padding: 20px;
  color: var(--text-muted);
}

/* Modal */
.modal-overlay {
  position: fixed;
  inset: 0;
  background: rgba(0, 0, 0, 0.8);
  backdrop-filter: blur(10px);
  display: flex;
  align-items: center;
  justify-content: center;
  z-index: 1000;
  padding: 20px;
}

.cancel-modal {
  background: #1a1a2e;
  border: 1px solid var(--glass-border);
  border-radius: 20px;
  padding: 24px;
  max-width: 450px;
}

.cancel-modal h3 {
  margin-top: 0;
}

.cancel-modal p {
  color: var(--text-muted);
  font-size: 14px;
}

.modal-actions {
  display: flex;
  gap: 12px;
  margin-top: 20px;
}

.modal-actions .btn {
  flex: 1;
}

@media (max-width: 600px) {
  .plan-header {
    flex-direction: column;
    gap: 12px;
  }
  
  .subscription-status {
    flex-direction: column;
    gap: 12px;
  }
  
  .modal-actions {
    flex-direction: column;
  }
}
</style>
