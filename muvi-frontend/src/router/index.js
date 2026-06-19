import { createRouter, createWebHistory } from 'vue-router'
import LoginView from '@/views/LoginView.vue'
import DashboardView from '@/views/DashboardView.vue'
import ContentList from '@/views/contents/ContentList.vue'
import ContentCreate from '@/views/contents/ContentCreate.vue'
import ContentEdit from '@/views/contents/ContentEdit.vue'

const APP_NAME = 'Muvi Admin'

const routes = [
  { path: '/login', component: LoginView, meta: { title: 'Login' } },
  { path: '/dashboard', component: DashboardView, meta: { requiresAuth: true, title: 'Dashboard' } },
  { path: '/contents', component: ContentList, meta: { requiresAuth: true, title: 'Contents' } },
  { path: '/contents/create', component: ContentCreate, meta: { requiresAuth: true, title: 'Add Content' } },
  { path: '/contents/:id/edit', component: ContentEdit, meta: { requiresAuth: true, title: 'Edit Content' } },
  { path: '/', redirect: '/dashboard' }
]

const router = createRouter({
  history: createWebHistory(),
  routes
})

router.beforeEach((to, from, next) => {
  const token = localStorage.getItem('token')

  if (to.meta.requiresAuth && !token) {
    next('/login')
  } else if (to.path === '/login' && token) {
    next('/dashboard')
  } else {
    next()
  }
})

router.afterEach((to) => {
  const pageTitle = to.meta.title
  document.title = pageTitle ? `${pageTitle} - ${APP_NAME}` : APP_NAME
})

export default router