<script setup lang="ts">
definePageMeta({
  middleware: 'auth'
})

const { user, fetchUser, token } = useAuth()

// Company Form
const companyForm = ref({
  company_name: '',
  company_description: '',
  company_logo: ''
})

// Models
const models = ref<any[]>([])
const modelFile = ref<File | null>(null)
const modelName = ref('')
const modelDesc = ref('')
const uploading = ref(false)

// Init data
onMounted(async () => {
  if (user.value) {
    companyForm.value = { ...user.value }
  } else {
    await fetchUser()
    if (user.value) companyForm.value = { ...user.value }
  }
  await fetchModels()
})

const updateProfile = async () => {
  try {
    const { error } = await useFetch('/api/user/profile', {
      method: 'POST',
      headers: { Authorization: `Bearer ${token.value}` },
      body: companyForm.value
    })
    if (error.value) throw error.value
    alert('Profile updated!')
    await fetchUser()
  } catch (e) {
    alert('Update failed')
  }
}

const fetchModels = async () => {
  try {
    const { data } = await useFetch('/api/models', {
      headers: { Authorization: `Bearer ${token.value}` }
    })
    models.value = data.value as any[] || []
  } catch (e) {
    console.error(e)
  }
}

const handleFileChange = (e: Event) => {
  const target = e.target as HTMLInputElement
  if (target.files) modelFile.value = target.files[0]
}

const uploadModel = async () => {
  if (!modelFile.value) return

  uploading.value = true
  const formData = new FormData()
  formData.append('file', modelFile.value)
  formData.append('name', modelName.value)
  formData.append('description', modelDesc.value)

  try {
    const { error } = await useFetch('/api/models', {
      method: 'POST',
      headers: { Authorization: `Bearer ${token.value}` },
      body: formData
    })

    if (error.value) throw error.value
    alert('Model uploaded!')
    modelFile.value = null
    modelName.value = ''
    modelDesc.value = ''
    await fetchModels()
  } catch (e) {
    alert('Upload failed')
  } finally {
    uploading.value = false
  }
}
</script>

<template>
  <div class="dashboard-page">
    <div class="dashboard-container">
      
      <!-- Header -->
      <div class="dashboard-header">
        <h1>Dashboard</h1>
        <div class="user-actions">
           <span>{{ user?.name }}</span>
           <button @click="useAuth().logout()" class="btn-logout">Logout</button>
        </div>
      </div>

      <!-- Company Info -->
      <div class="dashboard-card">
        <h2>Company Information</h2>
        <form @submit.prevent="updateProfile" class="dashboard-form">
          <div class="form-grid">
            <div class="form-group">
              <label>Company Name</label>
              <input v-model="companyForm.company_name" placeholder="Enter company name" />
            </div>
            <div class="form-group">
              <label>Logo URL</label>
              <input v-model="companyForm.company_logo" placeholder="https://..." />
            </div>
            <div class="form-group full-width">
              <label>Description</label>
              <textarea v-model="companyForm.company_description" rows="3" placeholder="Tell us about your company"></textarea>
            </div>
          </div>
          <button type="submit" class="btn btn-primary">Save Info</button>
        </form>
      </div>

      <!-- 3D Models -->
      <div class="dashboard-card">
        <h2>3D Models</h2>
        
        <!-- Upload Form -->
        <div class="upload-section">
          <h3>Upload New Model</h3>
          <form @submit.prevent="uploadModel" class="upload-form">
            <input v-model="modelName" placeholder="Model Name" required />
            <input v-model="modelDesc" placeholder="Description" />
            <div class="file-input-wrapper">
              <input type="file" @change="handleFileChange" accept=".glb,.gltf,.zip" required />
            </div>
            <button type="submit" :disabled="uploading" class="btn btn-success">
              {{ uploading ? 'Uploading...' : 'Upload Model' }}
            </button>
          </form>
        </div>

        <!-- List -->
        <div class="models-grid">
          <div v-for="model in models" :key="model.id" class="model-card">
             <div class="model-preview">
                <span>3D</span>
             </div>
             <h4>{{ model.name }}</h4>
             <p>{{ model.description }}</p>
             <div class="card-actions">
               <NuxtLink :to="`/viewer?modelId=${model.id}`" class="btn-view-ar">View in AR</NuxtLink>
               <!-- Optional: Keep direct download if needed, or remove -->
             </div>
          </div>
          <div v-if="models.length === 0" class="empty-state">
            No models uploaded yet.
          </div>
        </div>
      </div>

    </div>
    
    <div class="glow glow-dashboard"></div>
  </div>
</template>

<style scoped>
.dashboard-page {
  min-height: 100vh;
  padding: 40px 20px;
  position: relative;
  overflow-x: hidden;
}

.dashboard-container {
  max-width: 1000px;
  margin: 0 auto;
  position: relative;
  z-index: 10;
  display: flex;
  flex-direction: column;
  gap: 30px;
}

/* Header */
.dashboard-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 20px 30px;
  background: var(--glass-bg);
  backdrop-filter: blur(20px);
  border: 1px solid var(--glass-border);
  border-radius: 20px;
}

.dashboard-header h1 {
  margin: 0;
  font-size: 24px;
}

.user-actions {
  display: flex;
  align-items: center;
  gap: 20px;
}

.btn-logout {
  background: transparent;
  border: 1px solid #ef4444;
  color: #ef4444;
  padding: 8px 16px;
  border-radius: 8px;
  cursor: pointer;
  transition: all 0.2s;
}

.btn-logout:hover {
  background: #ef4444;
  color: white;
}

/* Cards */
.dashboard-card {
  background: var(--glass-bg);
  backdrop-filter: blur(20px);
  border: 1px solid var(--glass-border);
  border-radius: 24px;
  padding: 30px;
}

.dashboard-card h2 {
  font-size: 20px;
  margin-top: 0;
  margin-bottom: 20px;
  border-bottom: 1px solid var(--glass-border);
  padding-bottom: 15px;
}

/* Forms */
.form-grid {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 20px;
  margin-bottom: 20px;
}

.full-width {
  grid-column: 1 / -1;
}

.form-group label {
  display: block;
  margin-bottom: 8px;
  font-size: 14px;
  color: var(--text-muted);
}

.form-group input,
.form-group textarea,
.upload-form input {
  width: 100%;
  padding: 12px;
  background: rgba(0, 0, 0, 0.2);
  border: 1px solid var(--glass-border);
  border-radius: 12px;
  color: white;
  font-family: inherit;
}

.form-group input:focus,
.upload-form input:focus {
  border-color: var(--primary);
  outline: none;
}

.btn {
  padding: 12px 24px;
  border-radius: 12px;
  border: none;
  font-weight: 600;
  cursor: pointer;
  transition: opacity 0.2s;
}

.btn-primary {
  background: var(--primary);
  color: white;
}

.btn-success {
  background: #10b981;
  color: white;
}

.btn:hover {
  opacity: 0.9;
}

/* Upload Section */
.upload-section {
  background: rgba(255, 255, 255, 0.03);
  padding: 20px;
  border-radius: 16px;
  margin-bottom: 30px;
}

.upload-section h3 {
  margin-top: 0;
  font-size: 16px;
  margin-bottom: 15px;
}

.upload-form {
  display: grid;
  grid-template-columns: 1fr 1fr 1fr auto;
  gap: 15px;
  align-items: center;
}

/* Models Grid */
.models-grid {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
  gap: 20px;
}

.model-card {
  background: rgba(255, 255, 255, 0.03);
  border: 1px solid var(--glass-border);
  border-radius: 16px;
  padding: 15px;
  transition: transform 0.2s;
}

.model-card:hover {
  transform: translateY(-5px);
  background: rgba(255, 255, 255, 0.05);
}

.model-preview {
  height: 120px;
  background: rgba(0, 0, 0, 0.3);
  border-radius: 12px;
  display: flex;
  align-items: center;
  justify-content: center;
  margin-bottom: 12px;
  color: var(--text-muted);
  font-weight: bold;
}

.model-card h4 {
  margin: 0 0 5px 0;
  font-size: 16px;
}

.model-card p {
  font-size: 12px;
  color: var(--text-muted);
  margin: 0 0 10px 0;
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
}

.link-view {
  display: block;
  text-align: center;
  font-size: 12px;
  color: var(--primary);
  text-decoration: none;
  border: 1px solid var(--glass-border);
  padding: 6px;
  border-radius: 8px;
}

.link-view, .btn-view-ar {
  display: block;
  text-align: center;
  font-size: 13px;
  color: white;
  text-decoration: none;
  background: var(--primary);
  padding: 8px;
  border-radius: 8px;
  transition: background 0.2s;
}

.link-view:hover, .btn-view-ar:hover {
  background: var(--primary-dark);
}

.empty-state {
  grid-column: 1 / -1;
  text-align: center;
  padding: 40px;
  color: var(--text-muted);
}

.glow {
  position: absolute;
  width: 800px;
  height: 800px;
  border-radius: 50%;
  filter: blur(100px);
  opacity: 0.1;
  pointer-events: none;
}

.glow-dashboard {
  background: var(--accent);
  top: 0;
  right: 0;
  transform: translate(30%, -30%);
}

@media (max-width: 768px) {
  .upload-form {
    grid-template-columns: 1fr;
  }
  .form-grid {
    grid-template-columns: 1fr;
  }
}
</style>
