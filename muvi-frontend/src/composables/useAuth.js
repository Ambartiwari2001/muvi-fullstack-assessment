import { ref } from 'vue'
import { useRouter } from 'vue-router'
import api from '@/api/axios'

const user  = ref(JSON.parse(localStorage.getItem('user'))  || null)
const token = ref(localStorage.getItem('token') || null)

export function useAuth() {
  const router = useRouter()

  const login = async (email, password) => {
    const { data } = await api.post('/login', { email, password })

    token.value = data.token
    user.value  = data.user

    localStorage.setItem('token', data.token)
    localStorage.setItem('user', JSON.stringify(data.user))

    router.push('/dashboard')
  }

  const logout = async () => {
    await api.post('/logout')

    token.value = null
    user.value  = null
    localStorage.removeItem('token')
    localStorage.removeItem('user')

    router.push('/login')
  }

  const isLoggedIn = () => !!token.value

  return { user, token, login, logout, isLoggedIn }
}