<script setup lang="ts">
definePageMeta({
  middleware: 'auth'
})

const { user, fetchUser, token, logout } = useAuth()
const toast = useToast()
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
    toast.success('Profil mis à jour !')
    await fetchUser()
  } catch (e: any) {
    toast.error(e.data?.message || 'Erreur lors de la mise à jour')
  } finally {
    profileLoading.value = false
  }
}

// Update Password
const updatePassword = async () => {
  if (passwordForm.value.password !== passwordForm.value.password_confirmation) {
    toast.error('Les mots de passe ne correspondent pas')
    return
  }
  passwordLoading.value = true
  try {
    await $fetch('/api/user/password', {
      method: 'PUT',
      headers: { Authorization: `Bearer ${token.value}` },
      body: passwordForm.value
    })
    toast.success('Mot de passe mis à jour !')
    passwordForm.value = { current_password: '', password: '', password_confirmation: '' }
  } catch (e: any) {
    toast.error(e.data?.message || 'Erreur lors de la mise à jour')
  } finally {
    passwordLoading.value = false
  }
}

// Delete Account
const deleteAccount = async () => {
  if (deleteConfirm.value !== 'SUPPRIMER') {
    toast.error('Veuillez taper SUPPRIMER pour confirmer')
    return
  }
  deleteLoading.value = true
  try {
    await $fetch('/api/user/delete', {
      method: 'DELETE',
      headers: { Authorization: `Bearer ${token.value}` }
    })
    toast.success('Compte supprimé')
    logout()
  } catch (e: any) {
    toast.error(e.data?.message || 'Erreur lors de la suppression')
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
        ← Retour au dashboard
      </NuxtLink>

      <h1>👤 Mon Profil</h1>

      <!-- Profile Section -->
      <div class="profile-card">
        <h2>📝 Informations personnelles</h2>
        <form @submit.prevent="updateProfile" class="profile-form">
          <div class="form-group">
            <label>Nom</label>
            <input v-model="profileForm.name" type="text" placeholder="Votre nom" required />
          </div>
          <div class="form-group">
            <label>Email</label>
            <input v-model="profileForm.email" type="email" placeholder="votre@email.com" required />
          </div>
          <button type="submit" class="btn btn-primary" :disabled="profileLoading">
            {{ profileLoading ? 'Enregistrement...' : '💾 Enregistrer' }}
          </button>
        </form>
      </div>

      <!-- Password Section -->
      <div class="profile-card">
        <h2>🔒 Changer le mot de passe</h2>
        <form @submit.prevent="updatePassword" class="profile-form">
          <div class="form-group">
            <label>Mot de passe actuel</label>
            <input v-model="passwordForm.current_password" type="password" placeholder="••••••••" required />
          </div>
          <div class="form-group">
            <label>Nouveau mot de passe</label>
            <input v-model="passwordForm.password" type="password" placeholder="Minimum 8 caractères" required minlength="8" />
          </div>
          <div class="form-group">
            <label>Confirmer le nouveau mot de passe</label>
            <input v-model="passwordForm.password_confirmation" type="password" placeholder="Confirmez le mot de passe" required />
          </div>
          <button type="submit" class="btn btn-primary" :disabled="passwordLoading">
            {{ passwordLoading ? 'Mise à jour...' : '🔐 Mettre à jour le mot de passe' }}
          </button>
        </form>
      </div>

      <!-- Danger Zone -->
      <div class="profile-card danger-zone">
        <h2>⚠️ Zone de danger</h2>
        <p class="danger-text">
          La suppression de votre compte est irréversible. Toutes vos données, modèles 3D et paramètres seront définitivement effacés.
        </p>
        <button @click="showDeleteModal = true" class="btn btn-danger">
          🗑️ Supprimer mon compte
        </button>
      </div>

      <!-- Delete Modal -->
      <div v-if="showDeleteModal" class="modal-overlay" @click.self="showDeleteModal = false">
        <div class="delete-modal">
          <h3>⚠️ Supprimer votre compte ?</h3>
          <p>Cette action est <strong>irréversible</strong>. Tous vos modèles 3D, statistiques et données seront définitivement supprimés.</p>
          <div class="form-group">
            <label>Tapez <strong>SUPPRIMER</strong> pour confirmer</label>
            <input v-model="deleteConfirm" type="text" placeholder="SUPPRIMER" />
          </div>
          <div class="modal-actions">
            <button @click="showDeleteModal = false" class="btn btn-secondary">Annuler</button>
            <button @click="deleteAccount" class="btn btn-danger" :disabled="deleteLoading || deleteConfirm !== 'SUPPRIMER'">
              {{ deleteLoading ? 'Suppression...' : 'Confirmer la suppression' }}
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
