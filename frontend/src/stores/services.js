import { defineStore } from 'pinia'
import { ref } from 'vue'
import api from '../api/axios'

export const useServicesStore = defineStore('services', () => {
  const services   = ref([])
  const pagination = ref({})

  async function fetchServices(params = {}) {
    const res = await api.get('/services', { params })
    services.value   = res.data.data
    pagination.value = res.data.meta
    return res.data
  }

  async function getService(id) {
    const res = await api.get(`/services/${id}`)
    return res.data
  }

  async function createService(data) {
    const res = await api.post('/services', data)
    return res.data
  }

  async function updateService(id, data) {
    const res = await api.put(`/services/${id}`, data)
    return res.data
  }

  async function deleteService(id) {
    await api.delete(`/services/${id}`)
  }

  return { services, pagination, fetchServices, getService, createService, updateService, deleteService }
})
