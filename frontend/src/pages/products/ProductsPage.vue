<template>
  <div>
    <PageHeader title="Products">
      <RouterLink to="/products/create"
        class="bg-indigo-600 text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-indigo-700 transition-colors">
        + New Product
      </RouterLink>
    </PageHeader>

    <div class="bg-white rounded-xl shadow overflow-hidden">
      <table class="w-full text-sm">
        <thead class="bg-gray-50 border-b border-gray-200">
          <tr>
            <th class="text-left px-4 py-3 text-gray-600 font-medium">Name</th>
            <th class="text-left px-4 py-3 text-gray-600 font-medium">Price</th>
            <th class="text-left px-4 py-3 text-gray-600 font-medium">Stock</th>
            <th class="text-left px-4 py-3 text-gray-600 font-medium">Status</th>
            <th class="px-4 py-3 text-gray-600 font-medium text-right">Actions</th>
          </tr>
        </thead>
        <tbody>
          <tr v-if="loading">
            <td colspan="5" class="px-4 py-8 text-center text-gray-400">Loading...</td>
          </tr>
          <tr v-else-if="products.length === 0">
            <td colspan="5" class="px-4 py-8 text-center text-gray-400">No products found.</td>
          </tr>
          <tr v-for="p in products" :key="p.id" class="border-t border-gray-100 hover:bg-gray-50">
            <td class="px-4 py-3 font-medium text-gray-800">{{ p.name }}</td>
            <td class="px-4 py-3 text-gray-600">${{ parseFloat(p.price).toFixed(2) }}</td>
            <td class="px-4 py-3">
              <span :class="p.stock > 0 ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-600'"
                class="px-2 py-0.5 rounded-full text-xs font-medium">
                {{ p.stock }}
              </span>
            </td>
            <td class="px-4 py-3">
              <span :class="p.active ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-500'"
                class="px-2 py-0.5 rounded-full text-xs font-medium">
                {{ p.active ? 'Active' : 'Inactive' }}
              </span>
            </td>
            <td class="px-4 py-3 text-right space-x-2">
              <RouterLink :to="`/products/${p.id}/edit`" class="text-indigo-600 hover:text-indigo-800 text-xs font-medium">Edit</RouterLink>
              <button @click="confirmDelete(p)" class="text-red-500 hover:text-red-700 text-xs font-medium">Delete</button>
            </td>
          </tr>
        </tbody>
      </table>
    </div>

    <div v-if="deleteTarget" class="fixed inset-0 bg-black/40 flex items-center justify-center z-50">
      <div class="bg-white rounded-xl shadow-xl p-6 w-full max-w-sm">
        <h2 class="text-lg font-semibold text-gray-800 mb-2">Delete Product</h2>
        <p class="text-sm text-gray-500 mb-4">Delete <strong>{{ deleteTarget.name }}</strong>?</p>
        <div class="flex justify-end gap-3">
          <button @click="deleteTarget = null" class="px-4 py-2 text-sm text-gray-600 border rounded-lg hover:bg-gray-50">Cancel</button>
          <button @click="doDelete" class="px-4 py-2 text-sm bg-red-600 text-white rounded-lg hover:bg-red-700">Delete</button>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import PageHeader from '../../components/PageHeader.vue'
import { useProductsStore } from '../../stores/products'

const store        = useProductsStore()
const products     = ref([])
const loading      = ref(false)
const deleteTarget = ref(null)

async function load() {
  loading.value = true
  await store.fetchProducts({ per_page: 100 })
  products.value = store.products
  loading.value  = false
}
function confirmDelete(p) { deleteTarget.value = p }
async function doDelete() {
  await store.deleteProduct(deleteTarget.value.id)
  deleteTarget.value = null
  await load()
}
onMounted(load)
</script>
