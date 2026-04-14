<template>
  <div>
    <PageHeader :title="isEdit ? 'Edit Product' : 'New Product'">
      <RouterLink to="/products" class="text-sm text-gray-500 hover:text-gray-700">← Back</RouterLink>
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
        <div class="grid grid-cols-2 gap-4">
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Price *</label>
            <input v-model.number="form.price" type="number" step="0.01" min="0" required
              class="w-full border rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500" />
            <p v-if="errors.price" class="text-red-500 text-xs mt-1">{{ errors.price[0] }}</p>
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Stock *</label>
            <input v-model.number="form.stock" type="number" min="0" required
              class="w-full border rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500" />
            <p v-if="errors.stock" class="text-red-500 text-xs mt-1">{{ errors.stock[0] }}</p>
          </div>
        </div>
        <div class="flex items-center gap-2">
          <input v-model="form.active" type="checkbox" id="active" class="rounded" />
          <label for="active" class="text-sm text-gray-700">Active</label>
        </div>
        <div class="flex justify-end gap-3 pt-2">
          <RouterLink to="/products" class="px-4 py-2 text-sm text-gray-600 border rounded-lg hover:bg-gray-50">Cancel</RouterLink>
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
import { useProductsStore } from '../../stores/products'

const route  = useRoute()
const router = useRouter()
const store  = useProductsStore()
const isEdit  = computed(() => !!route.params.id)
const loading = ref(false)
const errors  = ref({})
const form    = reactive({ name: '', description: '', price: 0, stock: 0, active: true })

async function handleSubmit() {
  errors.value  = {}
  loading.value = true
  try {
    if (isEdit.value) {
      await store.updateProduct(route.params.id, { ...form })
    } else {
      await store.createProduct({ ...form })
    }
    router.push('/products')
  } catch (e) {
    errors.value = e.response?.data?.errors || {}
  } finally {
    loading.value = false
  }
}

onMounted(async () => {
  if (isEdit.value) {
    const data = await store.getProduct(route.params.id)
    Object.assign(form, { name: data.name, description: data.description || '', price: data.price, stock: data.stock, active: data.active })
  }
})
</script>
