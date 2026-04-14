import { defineStore } from 'pinia'
import { ref } from 'vue'
import api from '../api/axios'

export const useClientsStore = defineStore('clients', () => {
  const clients    = ref([])
  const pagination = ref({})

  async function fetchClients(params = {}) {
    const res = await api.get('/clients', { params })
    clients.value    = res.data.data
    pagination.value = res.data.meta
    return res.data
  }

  async function fetchAllClients() {
    const res = await api.get('/clients', { params: { per_page: 1000, active: 1 } })
    return res.data.data
  }

  async function getClient(id) {
    const res = await api.get(`/clients/${id}`)
    return res.data
  }

  async function createClient(data) {
    const res = await api.post('/clients', data)
    return res.data
  }

  async function updateClient(id, data) {
    const res = await api.put(`/clients/${id}`, data)
    return res.data
  }

  async function deleteClient(id) {
    await api.delete(`/clients/${id}`)
  }

  return { clients, pagination, fetchClients, fetchAllClients, getClient, createClient, updateClient, deleteClient }
})
