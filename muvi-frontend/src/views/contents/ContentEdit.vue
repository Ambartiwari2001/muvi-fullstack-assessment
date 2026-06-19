<script setup>
import { ref, onMounted } from 'vue'
import { useRouter, useRoute } from 'vue-router'
import AdminShell from '@/components/AdminShell.vue'
import api from '@/api/axios'

const router = useRouter()
const route = useRoute()

const categories = ref([])
const loading = ref(false)
const fetching = ref(true)
const errors = ref({})

const form = ref({
  title: '',
  description: '',
  category_id: '',
  release_year: '',
  duration: '',
  status: 'active',
  thumbnail_url: ''
})

const fetchData = async () => {
  const [categoriesRes, contentRes] = await Promise.all([
    api.get('/categories'),
    api.get(`/contents/${route.params.id}`)
  ])

  categories.value = categoriesRes.data

  const c = contentRes.data
  form.value = {
    title: c.title,
    description: c.description,
    category_id: c.category_id,
    release_year: c.release_year,
    duration: c.duration,
    status: c.status,
    thumbnail_url: c.thumbnail_url
  }

  fetching.value = false
}

const handleSubmit = async () => {
  errors.value = {}
  loading.value = true

  try {
    await api.put(`/contents/${route.params.id}`, form.value)
    router.push('/contents')
  } catch (err) {
    if (err.response?.status === 422) {
      errors.value = err.response.data.errors
    }
  } finally {
    loading.value = false
  }
}

onMounted(fetchData)
</script>

<template>
  <AdminShell>
    <div class="page-header">
      <div>
        <p class="page-eyebrow">Library</p>
        <h1 class="page-title">Edit Content</h1>
        <p class="page-subcopy">Update details for this title.</p>
      </div>
      <button class="btn-secondary" @click="router.push('/contents')">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <line x1="19" y1="12" x2="5" y2="12" />
          <polyline points="12 19 5 12 12 5" />
        </svg>
        Back
      </button>
    </div>

    <div v-if="fetching" class="loading-panel">
      <span class="loading-spinner"></span>
      Loading content...
    </div>

    <div v-else class="form-card">
      <div class="form-grid">
        <div class="form-group">
          <label>Title</label>
          <input v-model="form.title" type="text" placeholder="Enter title" />
          <span v-if="errors.title" class="form-error">{{ errors.title[0] }}</span>
        </div>

        <div class="form-group">
          <label>Category</label>
          <select v-model="form.category_id">
            <option value="">Select Category</option>
            <option v-for="cat in categories" :key="cat.id" :value="cat.id">
              {{ cat.name }}
            </option>
          </select>
          <span v-if="errors.category_id" class="form-error">{{ errors.category_id[0] }}</span>
        </div>

        <div class="form-group full">
          <label>Description</label>
          <textarea v-model="form.description" placeholder="Enter description" rows="5"></textarea>
          <span v-if="errors.description" class="form-error">{{ errors.description[0] }}</span>
        </div>

        <div class="form-group">
          <label>Release Year</label>
          <input v-model="form.release_year" type="number" placeholder="2024" />
          <span v-if="errors.release_year" class="form-error">{{ errors.release_year[0] }}</span>
        </div>

        <div class="form-group">
          <label>Duration (minutes)</label>
          <input v-model="form.duration" type="number" placeholder="120" />
          <span v-if="errors.duration" class="form-error">{{ errors.duration[0] }}</span>
        </div>

        <div class="form-group">
          <label>Status</label>
          <select v-model="form.status">
            <option value="active">Active</option>
            <option value="inactive">Inactive</option>
          </select>
          <span v-if="errors.status" class="form-error">{{ errors.status[0] }}</span>
        </div>

        <div class="form-group full">
          <label>Thumbnail URL</label>
          <input v-model="form.thumbnail_url" type="text" placeholder="https://..." />
          <span v-if="errors.thumbnail_url" class="form-error">{{ errors.thumbnail_url[0] }}</span>
        </div>

        <div v-if="form.thumbnail_url" class="preview-card full">
          <label>Preview</label>
          <img :src="form.thumbnail_url" class="preview" alt="preview" />
        </div>
      </div>

      <div class="form-actions">
        <button class="btn-primary" @click="handleSubmit" :disabled="loading">
          {{ loading ? 'Updating...' : 'Update Content' }}
        </button>
      </div>
    </div>
  </AdminShell>
</template>

<style scoped>
.preview-card {
  padding: 1.25rem;
  border-radius: var(--radius-lg);
  background: var(--bg-base);
  border: 1.5px dashed var(--border);
}

.preview-card label {
  display: block;
  margin-bottom: 0.65rem;
  font-weight: 600;
  font-size: 0.875rem;
  color: var(--text-secondary);
}

.preview {
  width: 260px;
  height: 150px;
  object-fit: cover;
  border-radius: var(--radius-md);
  border: 1px solid var(--border);
}

.form-actions {
  margin-top: 1.5rem;
  padding-top: 1.25rem;
  border-top: 1px solid var(--border);
}

.btn-secondary svg {
  width: 16px;
  height: 16px;
}
</style>
