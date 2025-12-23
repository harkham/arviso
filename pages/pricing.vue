<script setup lang="ts">
import { useAuth } from '~/composables/useAuth'
import { useToast } from '~/composables/useToast'

const { user, token } = useAuth()
const router = useRouter()
const toast = useToast()

const plans = [
  {
    name: 'Free',
    price: '0€',
    period: '',
    description: 'Parfait pour découvrir',
    features: [
      '3 modèles 3D',
      '500 vues/mois',
      '1 collection',
      'Showroom public',
      'Analytics basiques',
      'Support communauté'
    ],
    limitations: [
      'Pas de domaine personnalisé',
      'Branding ARVISO'
    ],
    cta: 'Commencer gratuitement',
    popular: false,
    value: 'free'
  },
  {
    name: 'Pro',
    price: '29€',
    period: '/mois',
    description: 'Pour les professionnels',
    features: [
      '25 modèles 3D',
      '10 000 vues/mois',
      '10 collections',
      'Domaine personnalisé',
      'Analytics complets',
      'Support email prioritaire',
      'Sans branding ARVISO',
      'QR Codes illimités'
    ],
    limitations: [],
    cta: 'Passer à Pro',
    popular: true,
    value: 'pro'
  },
  {
    name: 'Enterprise',
    price: '99€',
    period: '/mois',
    description: 'Pour les grandes équipes',
    features: [
      'Modèles illimités',
      'Vues illimitées',
      'Collections illimitées',
      'Domaine personnalisé',
      'Analytics + Export',
      'Support prioritaire 24/7',
      'API access',
      'Multi-utilisateurs',
      'SLA garanti'
    ],
    limitations: [],
    cta: 'Passer à Enterprise',
    popular: false,
    value: 'enterprise'
  }
]

const currentPlan = computed(() => user.value ? (user.value.plan || 'free') : null)

const selectPlan = async (plan: string) => {
  if (!user.value) {
    router.push({ path: '/signup', query: { plan } })
    return
  }

  if (plan !== 'free') {
    try {
      const checkout = await $fetch<any>('/api/subscription/checkout', {
        method: 'POST',
        headers: { Authorization: `Bearer ${token.value}` },
        body: { plan }
      })
      
      if (checkout.url) {
        window.location.href = checkout.url
      } else {
        throw new Error('Url de paiement manquante')
      }
    } catch (e) {
      toast.error('Erreur lancement paiement. Veuillez réessayer.')
    }
  }
}
</script>

<template>
  <div class="pricing-page">
    <AppHeader />
    
    <main class="pricing-content">
      <div class="container">
        <div class="pricing-header">
          <h1>{{ $t('pricing.title') }} <span class="gradient-text">{{ $t('pricing.titleHighlight') }}</span></h1>
          <p>{{ $t('pricing.subtitle') }}</p>
        </div>

        <div class="plans-grid">
          <div 
            v-for="plan in plans" 
            :key="plan.value" 
            class="plan-card"
            :class="[plan.value, { popular: plan.popular, current: currentPlan === plan.value }]"
          >
            <div v-if="plan.popular" class="popular-badge">{{ $t('pricing.popular') }}</div>
            <div v-if="currentPlan === plan.value" class="current-badge">{{ $t('pricing.currentPlan') }}</div>
            
            <h2>{{ plan.name }}</h2>
            <p class="plan-description">{{ plan.description }}</p>
            
            <div class="price">
              <span class="amount">{{ plan.price }}</span>
              <span class="period">{{ plan.period }}</span>
            </div>

            <button 
              class="btn-plan"
              :class="[
                plan.value,
                { 
                  'btn-outline': plan.value === 'free',
                  'btn-primary': plan.value !== 'free' 
                }
              ]"
              :disabled="currentPlan === plan.value"
              @click="selectPlan(plan.value)"
            >
              <span v-if="currentPlan === plan.value">{{ $t('pricing.currentPlan') }}</span>
              <span v-else-if="!user">{{ $t('common.signup') }}</span>
              <span v-else>{{ plan.cta }}</span>
            </button>

            <ul class="features-list">
              <li v-for="feature in plan.features" :key="feature" class="feature-item">
                <span class="check">✓</span>
                {{ feature }}
              </li>
              <li v-for="limitation in plan.limitations" :key="limitation" class="limitation-item">
                <span class="cross">✕</span>
                {{ limitation }}
              </li>
            </ul>
          </div>
        </div>

        <div class="faq-section">
          <h2>Questions fréquentes</h2>
          <div class="faq-grid">
            <div class="faq-item">
              <h3>Puis-je changer de plan ?</h3>
              <p>Oui, vous pouvez upgrader ou downgrader à tout moment. Les changements prennent effet immédiatement.</p>
            </div>
            <div class="faq-item">
              <h3>Y a-t-il un engagement ?</h3>
              <p>Non, tous nos plans sont sans engagement. Annulez à tout moment.</p>
            </div>
            <div class="faq-item">
              <h3>Comment fonctionne le domaine personnalisé ?</h3>
              <p>Ajoutez un enregistrement DNS et votre showroom sera accessible via votre propre domaine.</p>
            </div>
            <div class="faq-item">
              <h3>Les vues sont-elles réinitialisées ?</h3>
              <p>Le compteur de vues est réinitialisé chaque mois à la date d'anniversaire de votre inscription.</p>
            </div>
          </div>
        </div>
      </div>
    </main>

    <AppFooter />
  </div>
</template>

<style scoped>
.pricing-page {
  min-height: 100vh;
  background: var(--bg-color);
}

.pricing-content {
  padding: 120px 0 80px;
}

.container {
  max-width: 1200px;
  margin: 0 auto;
  padding: 0 20px;
}

.pricing-header {
  text-align: center;
  margin-bottom: 60px;
}

.pricing-header h1 {
  font-size: 48px;
  font-weight: 700;
  margin-bottom: 16px;
}

.gradient-text {
  background: linear-gradient(135deg, #818cf8, #c084fc, #f472b6);
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
}

.pricing-header p {
  font-size: 18px;
  color: var(--text-muted);
}

.plans-grid {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 30px;
  margin-bottom: 80px;
}

.plan-card {
  background: var(--glass-bg);
  border: 1px solid var(--glass-border);
  border-radius: 24px;
  padding: 40px 30px;
  position: relative;
  transition: all 0.3s;
}

.plan-card:hover {
  transform: translateY(-5px);
}

.plan-card.popular {
  /* Pro Card Style */
}

/* Specific Plan Colors */
.plan-card.pro {
  border-color: #8b5cf6;
  background: linear-gradient(180deg, rgba(139, 92, 246, 0.1) 0%, transparent 100%);
  box-shadow: 0 10px 40px rgba(139, 92, 246, 0.15);
}

.plan-card.enterprise {
  border-color: #f59e0b;
  background: linear-gradient(180deg, rgba(245, 158, 11, 0.1) 0%, transparent 100%);
  box-shadow: 0 10px 40px rgba(245, 158, 11, 0.15);
}

.plan-card.current {
  border-color: #10b981;
}

.popular-badge {
  position: absolute;
  top: -12px;
  left: 50%;
  transform: translateX(-50%);
  background: linear-gradient(135deg, #8b5cf6, #6366f1);
  color: white;
  padding: 6px 16px;
  border-radius: 20px;
  font-size: 12px;
  font-weight: 600;
  box-shadow: 0 4px 12px rgba(99, 102, 241, 0.4);
}

/* Specific Badge for Enterprise maybe? Or just keep "Populaire" only for Pro */

.current-badge {
  position: absolute;
  top: -12px;
  right: 20px;
  background: #10b981;
  color: white;
  padding: 6px 12px;
  border-radius: 20px;
  font-size: 11px;
  font-weight: 600;
}

.plan-card h2 {
  font-size: 24px;
  margin-bottom: 8px;
}

.plan-description {
  color: var(--text-muted);
  font-size: 14px;
  margin-bottom: 24px;
}

.price {
  margin-bottom: 24px;
}

.price .amount {
  font-size: 48px;
  font-weight: 700;
}

.price .period {
  color: var(--text-muted);
  font-size: 16px;
}

.btn-plan {
  width: 100%;
  padding: 14px;
  border-radius: 12px;
  font-weight: 600;
  font-size: 15px;
  cursor: pointer;
  transition: all 0.3s;
  margin-bottom: 30px;
  border: none;
}

.btn-plan.btn-primary {
  /* Default primary fallback */
  background: var(--primary);
  color: white;
}

.btn-plan.pro {
  background: linear-gradient(135deg, #8b5cf6, #6366f1);
  color: white;
  box-shadow: 0 4px 12px rgba(139, 92, 246, 0.4);
}

.btn-plan.enterprise {
  background: linear-gradient(135deg, #f59e0b, #f97316);
  color: white;
  box-shadow: 0 4px 12px rgba(245, 158, 11, 0.4);
}

.btn-plan.btn-outline {
  background: transparent;
  border: 1px solid var(--glass-border);
  color: white;
}

.btn-plan:disabled {
  opacity: 0.5;
  cursor: not-allowed;
}

.features-list {
  list-style: none;
  padding: 0;
  margin: 0;
}

.feature-item,
.limitation-item {
  display: flex;
  align-items: center;
  gap: 10px;
  padding: 8px 0;
  font-size: 14px;
}

.check {
  color: #10b981;
  font-weight: bold;
}

.cross {
  color: #ef4444;
}

.limitation-item {
  color: var(--text-muted);
}

/* FAQ */
.faq-section {
  text-align: center;
}

.faq-section h2 {
  font-size: 32px;
  margin-bottom: 40px;
}

.faq-grid {
  display: grid;
  grid-template-columns: repeat(2, 1fr);
  gap: 30px;
  text-align: left;
}

.faq-item {
  background: var(--glass-bg);
  border: 1px solid var(--glass-border);
  border-radius: 16px;
  padding: 25px;
}

.faq-item h3 {
  font-size: 16px;
  margin-bottom: 10px;
}

.faq-item p {
  color: var(--text-muted);
  font-size: 14px;
  line-height: 1.6;
}

@media (max-width: 900px) {
  .plans-grid {
    grid-template-columns: 1fr;
    max-width: 400px;
    margin: 0 auto 80px;
  }
  
  .faq-grid {
    grid-template-columns: 1fr;
  }
  
  .pricing-header h1 {
    font-size: 32px;
  }
}
</style>
