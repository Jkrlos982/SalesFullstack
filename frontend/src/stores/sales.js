import { defineStore } from 'pinia'
import { ref } from 'vue'
import api from '../api/axios'

export const useSalesStore = defineStore('sales', () => {
  const sales      = ref([])
  const pagination = ref({})

  async function fetchSales(params = {}) {
    const res = await api.get('/sales', { params })
    sales.value      = res.data.data
    pagination.value = res.data.meta
    return res.data
  }

  async function getSale(id) {
    const res = await api.get(`/sales/${id}`)
    return res.data
  }

  async function createSale(data) {
    const res = await api.post('/sales', data)
    return res.data
  }

  async function deleteSale(id) {
    await api.delete(`/sales/${id}`)
  }

  return { sales, pagination, fetchSales, getSale, createSale, deleteSale }
})
