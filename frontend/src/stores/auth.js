import { defineStore } from 'pinia'
import { ref } from 'vue'
import api from '../api/axios'

export const useAuthStore = defineStore('auth', () => {
  const user  = ref(null)
  const token = ref(localStorage.getItem('token'))

  async function login(email, password) {
    const res = await api.post('/auth/login', { email, password })
    token.value = res.data.token
    user.value  = res.data.user
    if (res.data.token) {
      localStorage.setItem('token', res.data.token)
      api.defaults.headers.common['Authorization'] = `Bearer ${res.data.token}`
    }
  }

  async function fetchUser() {
    if (!token.value) return
    api.defaults.headers.common['Authorization'] = `Bearer ${token.value}`
    try {
      const res = await api.get('/auth/me')
      user.value = res.data
    } catch {
      token.value = null
      localStorage.removeItem('token')
    }
  }

  async function logout() {
    try { await api.post('/auth/logout') } catch { /* ignore */ }
    user.value  = null
    token.value = null
    localStorage.removeItem('token')
    delete api.defaults.headers.common['Authorization']
  }

  return { user, token, login, fetchUser, logout }
})
