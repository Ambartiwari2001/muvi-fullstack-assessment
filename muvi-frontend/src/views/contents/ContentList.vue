<script setup>
import { ref, onMounted, watch } from 'vue'
import { useRouter } from 'vue-router'
import AdminShell from '@/components/AdminShell.vue'
import api from '@/api/axios'

const router = useRouter()

const contents    = ref([])
const search      = ref('')
const currentPage = ref(1)
const perPage     = ref(10)
const totalPages  = ref(1)
const loading     = ref(false)

const fetchContents = async () => {
  loading.value = true
  const { data } = await api.get('/contents', {
     params: { 
      q: search.value,      
      page: currentPage.value 
    }
  })
  contents.value   = data.data
  totalPages.value = data.last_page
  perPage.value    = data.per_page || data.data.length || 10
  loading.value    = false
}

const deleteContent = async (id) => {
  if (!confirm('Are you sure you want to delete this content?')) return
  await api.delete(`/contents/${id}`)
  fetchContents()
}

let timeout
watch(search, () => {
  clearTimeout(timeout)
  currentPage.value = 1
  timeout = setTimeout(fetchContents, 400)
})

onMounted(fetchContents)
</script>

<template>
  <AdminShell>
    <div class="page-header">
      <div>
        <p class="page-eyebrow">Library</p>
        <h1 class="page-title">Contents</h1>
        <p class="page-subcopy">Browse and manage all your OTT titles.</p>
      </div>
      <button class="btn-primary" @click="router.push('/contents/create')">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
          <line x1="12" y1="5" x2="12" y2="19" />
          <line x1="5" y1="12" x2="19" y2="12" />
        </svg>
        Add Content
      </button>
    </div>

    <div class="toolbar">
      <div class="search-wrap">
        <svg class="search-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <circle cx="11" cy="11" r="8" />
          <line x1="21" y1="21" x2="16.65" y2="16.65" />
        </svg>
        <input v-model="search" class="search" placeholder="Search by title..." />
      </div>
      <span class="result-count" v-if="!loading">{{ contents.length }} results</span>
    </div>

    <div class="table-wrapper">
      <div v-if="loading" class="loading-panel">
        <span class="loading-spinner"></span>
        Loading contents...
      </div>

      <template v-else>
        <table>
          <thead>
            <tr>
              <th>#</th>
              <th>Thumbnail</th>
              <th>Title</th>
              <th>Category</th>
              <th>Year</th>
              <th>Duration</th>
              <th>Status</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            <tr v-if="contents.length === 0">
              <td colspan="8">
                <div class="empty-state">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                    <rect x="2" y="7" width="20" height="15" rx="2" />
                    <polyline points="17 2 12 7 7 2" />
                  </svg>
                  <p>No contents found</p>
                  <span>Try adjusting your search or add new content.</span>
                </div>
              </td>
            </tr>
            <tr v-for="(item, index) in contents" :key="item.id">
              <td class="row-index">{{ (currentPage - 1) * perPage + index + 1 }}</td>
              <td>
                <img :src="item.thumbnail_url" alt="thumbnail" class="thumb" />
              </td>
              <td class="title-cell">{{ item.title }}</td>
              <td>
                <span class="cat-tag">{{ item.category?.name || '—' }}</span>
              </td>
              <td class="muted-cell">{{ item.release_year || '—' }}</td>
              <td class="muted-cell">{{ item.duration ? `${item.duration} min` : '—' }}</td>
              <td>
                <span :class="['badge', item.status]">{{ item.status }}</span>
              </td>
              <td>
                <div class="action-group">
                  <button class="btn-edit" @click="router.push(`/contents/${item.id}/edit`)">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                      <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7" />
                      <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z" />
                    </svg>
                    Edit
                  </button>
                  <button class="btn-delete" @click="deleteContent(item.id)">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                      <polyline points="3 6 5 6 21 6" />
                      <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2" />
                    </svg>
                    Delete
                  </button>
                </div>
              </td>
            </tr>
          </tbody>
        </table>
      </template>
    </div>

    <div class="pagination" v-if="totalPages > 1">
      <button
        v-for="page in totalPages"
        :key="page"
        :class="{ active: page === currentPage }"
        @click="currentPage = page; fetchContents()"
      >
        {{ page }}
      </button>
    </div>
  </AdminShell>
</template>

<style scoped>
.toolbar {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 1rem;
  margin-bottom: 1.25rem;
}

.search-wrap {
  position: relative;
  flex: 1;
  max-width: 420px;
}

.search-icon {
  position: absolute;
  left: 0.9rem;
  top: 50%;
  transform: translateY(-50%);
  width: 18px;
  height: 18px;
  color: var(--text-muted);
  pointer-events: none;
}

.search {
  width: 100%;
  padding: 0.75rem 1rem 0.75rem 2.65rem;
  border: 1.5px solid var(--border);
  border-radius: var(--radius-md);
  font-size: 0.9rem;
  background: var(--bg-surface);
  outline: none;
  color: var(--text-primary);
  transition: border-color var(--transition), box-shadow var(--transition);
}

.search:focus {
  border-color: var(--accent);
  box-shadow: 0 0 0 3px var(--accent-soft);
}

.result-count {
  font-size: 0.82rem;
  color: var(--text-muted);
  font-weight: 500;
  white-space: nowrap;
}

.table-wrapper {
  background: var(--bg-surface);
  border-radius: var(--radius-xl);
  box-shadow: var(--shadow-sm);
  overflow: auto;
  border: 1px solid var(--border);
}

table {
  width: 100%;
  border-collapse: collapse;
}

th {
  background: var(--bg-base);
  padding: 0.85rem 1.1rem;
  text-align: left;
  font-size: 0.72rem;
  font-weight: 700;
  color: var(--text-muted);
  letter-spacing: 0.06em;
  text-transform: uppercase;
  border-bottom: 1px solid var(--border);
}

td {
  padding: 0.85rem 1.1rem;
  border-bottom: 1px solid var(--border);
  color: var(--text-primary);
  font-size: 0.9rem;
  vertical-align: middle;
}

tbody tr:last-child td {
  border-bottom: none;
}

tbody tr {
  transition: background var(--transition);
}

tbody tr:hover {
  background: var(--accent-soft);
}

.row-index {
  font-weight: 700;
  color: var(--text-muted);
  font-size: 0.82rem;
  width: 40px;
}

.title-cell {
  font-weight: 600;
  max-width: 220px;
}

.muted-cell {
  color: var(--text-secondary);
}

.cat-tag {
  display: inline-block;
  padding: 0.25rem 0.65rem;
  border-radius: 6px;
  background: var(--accent-soft);
  color: var(--accent);
  font-size: 0.78rem;
  font-weight: 600;
}

.thumb {
  width: 72px;
  height: 46px;
  object-fit: cover;
  border-radius: 8px;
  border: 1px solid var(--border);
}

.badge {
  display: inline-block;
  padding: 0.28rem 0.7rem;
  border-radius: 999px;
  font-size: 0.72rem;
  font-weight: 700;
  text-transform: uppercase;
  letter-spacing: 0.04em;
}

.badge.active {
  background: var(--success-soft);
  color: var(--success);
}

.badge.inactive {
  background: rgba(100, 116, 139, 0.1);
  color: var(--text-secondary);
}

.action-group {
  display: flex;
  gap: 0.4rem;
}

.btn-edit,
.btn-delete {
  display: inline-flex;
  align-items: center;
  gap: 0.35rem;
  border: none;
  padding: 0.4rem 0.7rem;
  border-radius: 8px;
  cursor: pointer;
  font-size: 0.78rem;
  font-weight: 600;
  transition: background var(--transition), transform var(--transition);
}

.btn-edit svg,
.btn-delete svg {
  width: 14px;
  height: 14px;
}

.btn-edit {
  background: var(--accent-soft);
  color: var(--accent);
}

.btn-edit:hover {
  background: rgba(99, 102, 241, 0.18);
  transform: translateY(-1px);
}

.btn-delete {
  background: var(--danger-soft);
  color: var(--danger);
}

.btn-delete:hover {
  background: rgba(239, 68, 68, 0.18);
  transform: translateY(-1px);
}

.pagination {
  display: flex;
  gap: 0.4rem;
  flex-wrap: wrap;
  margin-top: 1.25rem;
}

.pagination button {
  padding: 0.5rem 0.75rem;
  border: 1.5px solid var(--border);
  background: var(--bg-surface);
  border-radius: 10px;
  cursor: pointer;
  min-width: 38px;
  font-size: 0.85rem;
  font-weight: 600;
  color: var(--text-secondary);
  transition: all var(--transition);
}

.pagination button:hover {
  border-color: var(--accent-light);
  color: var(--accent);
}

.pagination button.active {
  background: var(--accent);
  color: #fff;
  border-color: var(--accent);
}

.empty-state {
  display: flex;
  flex-direction: column;
  align-items: center;
  padding: 3rem 2rem;
  text-align: center;
}

.empty-state svg {
  width: 48px;
  height: 48px;
  color: var(--text-muted);
  margin-bottom: 0.75rem;
  opacity: 0.5;
}

.empty-state p {
  margin: 0;
  font-weight: 600;
  color: var(--text-primary);
}

.empty-state span {
  margin-top: 0.3rem;
  font-size: 0.85rem;
  color: var(--text-muted);
}

.btn-primary svg {
  width: 16px;
  height: 16px;
}
</style>
