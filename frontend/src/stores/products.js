import { defineStore } from 'pinia'
import { ref } from 'vue'
import api from '../api/axios'

export const useProductsStore = defineStore('products', () => {
  const products   = ref([])
  const pagination = ref({})

  async function fetchProducts(params = {}) {
    const res = await api.get('/products', { params })
    products.value   = res.data.data
    pagination.value = res.data.meta
    return res.data
  }

  async function getProduct(id) {
    const res = await api.get(`/products/${id}`)
    return res.data
  }

  async function createProduct(data) {
    const res = await api.post('/products', data)
    return res.data
  }

  async function updateProduct(id, data) {
    const res = await api.put(`/products/${id}`, data)
    return res.data
  }

  async function deleteProduct(id) {
    await api.delete(`/products/${id}`)
  }

  return { products, pagination, fetchProducts, getProduct, createProduct, updateProduct, deleteProduct }
})
