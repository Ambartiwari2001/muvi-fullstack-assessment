<script setup>
import { ref, onMounted, computed } from 'vue'
import AdminShell from '@/components/AdminShell.vue'
import api from '@/api/axios'

const stats = ref(null)
const loading = ref(true)

const fetchDashboard = async () => {
  const { data } = await api.get('/dashboard')
  stats.value = data
  loading.value = false
}

const activePercent = computed(() => {
  if (!stats.value?.total_contents) return 0
  return Math.round((stats.value.active_contents / stats.value.total_contents) * 100)
})

onMounted(fetchDashboard)
</script>

<template>
  <AdminShell>
    <section class="page-header">
      <div>
        <p class="page-eyebrow">Overview</p>
        <h1 class="page-title">Dashboard</h1>
        <p class="page-subcopy">Monitor your content library at a glance.</p>
      </div>
    </section>

    <div v-if="loading" class="loading-panel">
      <span class="loading-spinner"></span>
      Loading dashboard...
    </div>

    <template v-else>
      <div class="stats-grid">
        <article class="stat-card">
          <div class="stat-icon total">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <rect x="2" y="7" width="20" height="15" rx="2" />
              <polyline points="17 2 12 7 7 2" />
            </svg>
          </div>
          <div class="stat-body">
            <span class="stat-label">Total Contents</span>
            <strong class="stat-value">{{ stats.total_contents }}</strong>
          </div>
        </article>

        <article class="stat-card">
          <div class="stat-icon active">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14" />
              <polyline points="22 4 12 14.01 9 11.01" />
            </svg>
          </div>
          <div class="stat-body">
            <span class="stat-label">Active</span>
            <strong class="stat-value accent">{{ stats.active_contents }}</strong>
            <div class="progress-bar">
              <div class="progress-fill" :style="{ width: activePercent + '%' }"></div>
            </div>
            <span class="stat-meta">{{ activePercent }}% of total</span>
          </div>
        </article>

        <article class="stat-card">
          <div class="stat-icon inactive">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <circle cx="12" cy="12" r="10" />
              <line x1="4.93" y1="4.93" x2="19.07" y2="19.07" />
            </svg>
          </div>
          <div class="stat-body">
            <span class="stat-label">Inactive</span>
            <strong class="stat-value muted">{{ stats.inactive_contents }}</strong>
          </div>
        </article>
      </div>

      <section class="category-section">
        <div class="section-head">
          <h2>Category Breakdown</h2>
          <p>Content distribution across categories</p>
        </div>
        <div class="category-grid">
          <article
            class="category-card"
            v-for="cat in stats.category_wise"
            :key="cat.category"
          >
            <div class="cat-icon">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20" />
                <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z" />
              </svg>
            </div>
            <div>
              <span class="cat-name">{{ cat.category }}</span>
              <strong class="cat-count">{{ cat.count }}</strong>
            </div>
          </article>
        </div>
      </section>
    </template>
  </AdminShell>
</template>

<style scoped>
.stats-grid {
  display: grid;
  grid-template-columns: repeat(3, minmax(0, 1fr));
  gap: 1.25rem;
  margin-bottom: 2rem;
}

.stat-card {
  display: flex;
  align-items: flex-start;
  gap: 1rem;
  padding: 1.35rem;
  background: var(--bg-surface);
  border: 1px solid var(--border);
  border-radius: var(--radius-lg);
  box-shadow: var(--shadow-sm);
  transition: transform var(--transition), box-shadow var(--transition);
}

.stat-card:hover {
  transform: translateY(-2px);
  box-shadow: var(--shadow-md);
}

.stat-icon {
  width: 44px;
  height: 44px;
  border-radius: 12px;
  display: grid;
  place-items: center;
  flex-shrink: 0;
}

.stat-icon svg {
  width: 22px;
  height: 22px;
}

.stat-icon.total {
  background: var(--accent-soft);
  color: var(--accent);
}

.stat-icon.active {
  background: var(--success-soft);
  color: var(--success);
}

.stat-icon.inactive {
  background: rgba(100, 116, 139, 0.1);
  color: var(--text-secondary);
}

.stat-body {
  flex: 1;
  min-width: 0;
}

.stat-label {
  display: block;
  color: var(--text-secondary);
  font-size: 0.85rem;
  font-weight: 500;
}

.stat-value {
  display: block;
  margin-top: 0.25rem;
  font-size: 2rem;
  font-weight: 800;
  color: var(--text-primary);
  letter-spacing: -0.03em;
  line-height: 1.1;
}

.stat-value.accent {
  color: var(--success);
}

.stat-value.muted {
  color: var(--text-secondary);
}

.progress-bar {
  margin-top: 0.65rem;
  height: 4px;
  border-radius: 999px;
  background: var(--border);
  overflow: hidden;
}

.progress-fill {
  height: 100%;
  border-radius: 999px;
  background: linear-gradient(90deg, var(--success), #34d399);
  transition: width 0.6s ease;
}

.stat-meta {
  display: block;
  margin-top: 0.35rem;
  font-size: 0.75rem;
  color: var(--text-muted);
}

.category-section {
  margin-top: 0.5rem;
}

.section-head {
  margin-bottom: 1.25rem;
}

.section-head h2 {
  margin: 0;
  font-size: 1.15rem;
  font-weight: 700;
  color: var(--text-primary);
}

.section-head p {
  margin: 0.3rem 0 0;
  color: var(--text-secondary);
  font-size: 0.875rem;
}

.category-grid {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
  gap: 1rem;
}

.category-card {
  display: flex;
  align-items: center;
  gap: 0.85rem;
  padding: 1.1rem 1.25rem;
  background: var(--bg-surface);
  border: 1px solid var(--border);
  border-radius: var(--radius-lg);
  box-shadow: var(--shadow-sm);
  transition: transform var(--transition), box-shadow var(--transition), border-color var(--transition);
}

.category-card:hover {
  transform: translateY(-2px);
  box-shadow: var(--shadow-md);
  border-color: var(--accent-light);
}

.cat-icon {
  width: 38px;
  height: 38px;
  border-radius: 10px;
  display: grid;
  place-items: center;
  background: var(--accent-soft);
  color: var(--accent);
  flex-shrink: 0;
}

.cat-icon svg {
  width: 18px;
  height: 18px;
}

.cat-name {
  display: block;
  color: var(--text-secondary);
  font-size: 0.82rem;
  font-weight: 500;
}

.cat-count {
  display: block;
  margin-top: 0.15rem;
  font-size: 1.5rem;
  font-weight: 800;
  color: var(--text-primary);
  letter-spacing: -0.02em;
}

@media (max-width: 900px) {
  .stats-grid {
    grid-template-columns: 1fr;
  }
}
</style>
