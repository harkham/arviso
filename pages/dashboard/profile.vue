<script setup lang="ts">
definePageMeta({
  middleware: 'auth'
})

const { user, fetchUser, token, logout } = useAuth()
const toast = useToast()
const { t } = useI18n()
const router = useRouter()

// Profile Form
const profileForm = ref({
  name: '',
  email: ''
})
const profileLoading = ref(false)

// Password Form
const passwordForm = ref({
  current_password: '',
  password: '',
  password_confirmation: ''
})
const passwordLoading = ref(false)

// Delete Account
const deleteConfirm = ref('')
const deleteLoading = ref(false)
const showDeleteModal = ref(false)

// Sync form with user data
const syncProfile = () => {
  if (user.value) {
    profileForm.value = {
      name: user.value.name || '',
      email: user.value.email || ''
    }
  }
}

onMounted(async () => {
  if (!user.value) {
    await fetchUser()
  }
  syncProfile()
})

// Update Profile
const updateProfile = async () => {
  profileLoading.value = true
  try {
    await $fetch('/api/user/profile', {
      method: 'PUT',
      headers: { Authorization: `Bearer ${token.value}` },
      body: profileForm.value
    })
    toast.success(t('dashboard.profile.success'))
    await fetchUser()
  } catch (e: any) {
    toast.error(e.data?.message || t('dashboard.profile.error'))
  } finally {
    profileLoading.value = false
  }
}

// Update Password
const updatePassword = async () => {
  if (passwordForm.value.password !== passwordForm.value.password_confirmation) {
    toast.error(t('dashboard.profile.passwordMismatch'))
    return
  }
  passwordLoading.value = true
  try {
    await $fetch('/api/user/password', {
      method: 'PUT',
      headers: { Authorization: `Bearer ${token.value}` },
      body: passwordForm.value
    })
    toast.success(t('dashboard.profile.passwordSuccess'))
    passwordForm.value = { current_password: '', password: '', password_confirmation: '' }
  } catch (e: any) {
    toast.error(e.data?.message || t('dashboard.profile.error'))
  } finally {
    passwordLoading.value = false
  }
}

// Delete Account
const deleteAccount = async () => {
  if (deleteConfirm.value !== t('dashboard.profile.deleteModal.confirmKeyword')) {
    toast.error(t('dashboard.profile.deleteModal.keywordError'))
    return
  }
  deleteLoading.value = true
  try {
    await $fetch('/api/user/delete', {
      method: 'DELETE',
      headers: { Authorization: `Bearer ${token.value}` }
    })
    toast.success(t('dashboard.profile.deleteModal.success'))
    logout()
  } catch (e: any) {
    toast.error(e.data?.message || t('dashboard.profile.error'))
  } finally {
    deleteLoading.value = false
  }
}
</script>

<template>
  <div class="profile-page">
    <AppHeader />
    <div class="profile-container">
      
      <!-- Back Button -->
      <NuxtLink to="/dashboard" class="back-link">
        ← {{ $t('viewer.back') }}
      </NuxtLink>

      <h1>👤 {{ $t('dashboard.profile.title') }}</h1>

      <!-- Profile Section -->
      <div class="profile-card">
        <h2>📝 {{ $t('dashboard.profile.title') }}</h2>
        <form @submit.prevent="updateProfile" class="profile-form">
          <div class="form-group">
            <label>{{ $t('dashboard.profile.name') }}</label>
            <input v-model="profileForm.name" type="text" :placeholder="$t('dashboard.profile.name')" required />
          </div>
          <div class="form-group">
            <label>{{ $t('dashboard.profile.email') }}</label>
            <input v-model="profileForm.email" type="email" :placeholder="$t('dashboard.profile.emailPlaceholder')" required />
          </div>
          <button type="submit" class="btn btn-primary" :disabled="profileLoading">
            {{ profileLoading ? $t('common.loading') : '💾 ' + $t('common.save') }}
          </button>
        </form>
      </div>

      <!-- Password Section -->
      <div class="profile-card">
        <h2>🔒 {{ $t('dashboard.profile.changePassword') }}</h2>
        <form @submit.prevent="updatePassword" class="profile-form">
          <div class="form-group">
            <label>{{ $t('dashboard.profile.currentPassword') }}</label>
            <input v-model="passwordForm.current_password" type="password" placeholder="••••••••" required />
          </div>
          <div class="form-group">
            <label>{{ $t('dashboard.profile.newPassword') }}</label>
            <input v-model="passwordForm.password" type="password" :placeholder="$t('dashboard.profile.minPasswordLength')" required minlength="8" />
          </div>
          <div class="form-group">
            <label>{{ $t('dashboard.profile.confirmPassword') }}</label>
            <input v-model="passwordForm.password_confirmation" type="password" :placeholder="$t('dashboard.profile.confirmPassword')" required />
          </div>
          <button type="submit" class="btn btn-primary" :disabled="passwordLoading">
            {{ passwordLoading ? $t('common.loading') : '🔐 ' + $t('dashboard.profile.changePassword') }}
          </button>
        </form>
      </div>

      <!-- Danger Zone -->
      <div class="profile-card danger-zone">
        <h2>⚠️ {{ $t('dashboard.profile.dangerZone.title') }}</h2>
        <p class="danger-text">
          {{ $t('dashboard.profile.dangerZone.text') }}
        </p>
        <button @click="showDeleteModal = true" class="btn btn-danger">
          🗑️ {{ $t('dashboard.profile.dangerZone.button') }}
        </button>
      </div>

      <!-- Delete Modal -->
      <div v-if="showDeleteModal" class="modal-overlay" @click.self="showDeleteModal = false">
        <div class="delete-modal">
          <h3>⚠️ {{ $t('dashboard.profile.deleteModal.title') }}</h3>
          <p>{{ $t('dashboard.profile.deleteModal.text') }}</p>
          <div class="form-group">
            <label>{{ $t('dashboard.profile.deleteModal.label') }}</label>
            <input v-model="deleteConfirm" type="text" :placeholder="$t('dashboard.profile.deleteModal.confirmKeyword')" />
          </div>
          <div class="modal-actions">
            <button @click="showDeleteModal = false" class="btn btn-secondary">{{ $t('dashboard.profile.deleteModal.cancel') }}</button>
            <button @click="deleteAccount" class="btn btn-danger" :disabled="deleteLoading || deleteConfirm !== $t('dashboard.profile.deleteModal.confirmKeyword')">
              {{ deleteLoading ? $t('common.loading') : $t('dashboard.profile.deleteModal.confirm') }}
            </button>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<style scoped>
.profile-page {
  min-height: 100vh;
  padding: 100px 20px 40px;
  background: var(--bg-color);
}

.profile-container {
  max-width: 600px;
  margin: 0 auto;
  display: flex;
  flex-direction: column;
  gap: 24px;
}

.back-link {
  color: var(--text-muted);
  text-decoration: none;
  font-size: 14px;
  transition: color 0.2s;
}

.back-link:hover {
  color: var(--primary);
}

h1 {
  font-size: 28px;
  margin: 0;
}

.profile-card {
  background: var(--glass-bg);
  backdrop-filter: blur(20px);
  border: 1px solid var(--glass-border);
  border-radius: 20px;
  padding: 24px;
}

.profile-card h2 {
  font-size: 18px;
  margin: 0 0 20px 0;
  padding-bottom: 12px;
  border-bottom: 1px solid var(--glass-border);
}

.profile-form {
  display: flex;
  flex-direction: column;
  gap: 16px;
}

.form-group {
  display: flex;
  flex-direction: column;
  gap: 6px;
}

.form-group label {
  font-size: 13px;
  color: var(--text-muted);
}

.form-group input {
  padding: 12px 16px;
  background: rgba(0, 0, 0, 0.2);
  border: 1px solid var(--glass-border);
  border-radius: 10px;
  color: white;
  font-size: 15px;
}

.form-group input:focus {
  outline: none;
  border-color: var(--primary);
}

.btn {
  padding: 12px 20px;
  border-radius: 10px;
  font-weight: 600;
  font-size: 14px;
  cursor: pointer;
  transition: all 0.2s;
  border: none;
}

.btn-primary {
  background: var(--primary);
  color: white;
}

.btn-primary:hover:not(:disabled) {
  opacity: 0.9;
  transform: translateY(-1px);
}

.btn-primary:disabled {
  opacity: 0.5;
  cursor: not-allowed;
}

.btn-secondary {
  background: rgba(255, 255, 255, 0.1);
  color: white;
  border: 1px solid var(--glass-border);
}

.btn-danger {
  background: linear-gradient(135deg, #ef4444, #dc2626);
  color: white;
}

.btn-danger:hover:not(:disabled) {
  opacity: 0.9;
}

.btn-danger:disabled {
  opacity: 0.5;
  cursor: not-allowed;
}

/* Danger Zone */
.danger-zone {
  border-color: rgba(239, 68, 68, 0.3);
  background: linear-gradient(135deg, rgba(239, 68, 68, 0.05), transparent);
}

.danger-zone h2 {
  color: #ef4444;
}

.danger-text {
  color: var(--text-muted);
  font-size: 14px;
  margin-bottom: 16px;
}

/* Delete Modal */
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

.delete-modal {
  background: #1a1a2e;
  border: 1px solid rgba(239, 68, 68, 0.3);
  border-radius: 20px;
  padding: 24px;
  max-width: 400px;
  width: 100%;
}

.delete-modal h3 {
  margin: 0 0 12px 0;
  color: #ef4444;
}

.delete-modal p {
  color: var(--text-muted);
  font-size: 14px;
  margin-bottom: 20px;
}

.modal-actions {
  display: flex;
  gap: 12px;
  margin-top: 16px;
}

.modal-actions .btn {
  flex: 1;
}

@media (max-width: 600px) {
  .profile-container {
    gap: 16px;
  }
  
  .profile-card {
    padding: 20px;
  }
  
  h1 {
    font-size: 24px;
  }
}
</style>
