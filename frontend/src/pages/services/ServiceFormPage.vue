<template>
  <div>
    <PageHeader :title="isEdit ? 'Edit Service' : 'New Service'">
      <RouterLink to="/services" class="text-sm text-gray-500 hover:text-gray-700">← Back</RouterLink>
    </PageHeader>

    <div class="bg-white rounded-xl shadow p-6 max-w-lg">
      <form @submit.prevent="handleSubmit" class="space-y-4">
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Name *</label>
          <input v-model="form.name" type="text" required
            class="w-full border rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500" />
          <p v-if="errors.name" class="text-red-500 text-xs mt-1">{{ errors.name[0] }}</p>
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Description</label>
          <textarea v-model="form.description" rows="2"
            class="w-full border rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500" />
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Price *</label>
          <input v-model.number="form.price" type="number" step="0.01" min="0" required
            class="w-full border rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500" />
          <p v-if="errors.price" class="text-red-500 text-xs mt-1">{{ errors.price[0] }}</p>
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Required Product (optional)</label>
          <select v-model="form.required_product_id"
            class="w-full border rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
            <option :value="null">None</option>
            <option v-for="p in products" :key="p.id" :value="p.id">{{ p.name }} (stock: {{ p.stock }})</option>
          </select>
          <p class="text-xs text-gray-400 mt-1">Service will only be available if this product has stock.</p>
        </div>
        <div class="flex items-center gap-2">
          <input v-model="form.available" type="checkbox" id="available" class="rounded" />
          <label for="available" class="text-sm text-gray-700">Available</label>
        </div>
        <div class="flex justify-end gap-3 pt-2">
          <RouterLink to="/services" class="px-4 py-2 text-sm text-gray-600 border rounded-lg hover:bg-gray-50">Cancel</RouterLink>
          <button type="submit" :disabled="loading"
            class="px-5 py-2 text-sm bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 disabled:opacity-50">
            {{ loading ? 'Saving...' : (isEdit ? 'Update' : 'Create') }}
          </button>
        </div>
      </form>
    </div>
  </div>
</template>

<script setup>
import { ref, reactive, computed, onMounted } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import PageHeader from '../../components/PageHeader.vue'
import { useServicesStore } from '../../stores/services'
import api from '../../api/axios'

const route   = useRoute()
const router  = useRouter()
const store   = useServicesStore()
const isEdit  = computed(() => !!route.params.id)
const loading = ref(false)
const errors  = ref({})
const products = ref([])
const form    = reactive({ name: '', description: '', price: 0, available: true, required_product_id: null })

async function handleSubmit() {
  errors.value  = {}
  loading.value = true
  try {
    const payload = { ...form, required_product_id: form.required_product_id || null }
    if (isEdit.value) {
      await store.updateService(route.params.id, payload)
    } else {
      await store.createService(payload)
    }
    router.push('/services')
  } catch (e) {
    errors.value = e.response?.data?.errors || {}
  } finally {
    loading.value = false
  }
}

onMounted(async () => {
  const res = await api.get('/products', { params: { per_page: 1000, active: 1 } })
  products.value = res.data.data
  if (isEdit.value) {
    const data = await store.getService(route.params.id)
    Object.assign(form, {
      name:                data.name,
      description:         data.description || '',
      price:               data.price,
      available:           data.available,
      required_product_id: data.required_product_id || null,
    })
  }
})
</script>
