<template>
  <div>
    <PageHeader title="New Sale">
      <RouterLink to="/sales" class="text-sm text-gray-500 hover:text-gray-700">← Back to Sales</RouterLink>
    </PageHeader>

    <div class="bg-white rounded-xl shadow p-6 space-y-6">
      <!-- Client & Date -->
      <div class="grid grid-cols-2 gap-4">
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Client *</label>
          <select v-model="form.client_id" required
            class="w-full border rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
            <option value="">Select a client...</option>
            <option v-for="c in clients" :key="c.id" :value="c.id">{{ c.name }}</option>
          </select>
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Sale Date</label>
          <input v-model="form.sale_date" type="date"
            class="w-full border rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500" />
        </div>
      </div>

      <!-- Items -->
      <div>
        <div class="flex items-center justify-between mb-3">
          <h2 class="text-base font-semibold text-gray-700">Items</h2>
          <button type="button" @click="addItem"
            class="bg-indigo-50 text-indigo-600 px-4 py-1.5 rounded-lg text-sm font-medium hover:bg-indigo-100 transition-colors">
            + Add Item
          </button>
        </div>

        <div v-if="itemError" class="mb-3 bg-red-50 border border-red-200 text-red-600 text-sm rounded-lg px-3 py-2">
          {{ itemError }}
        </div>

        <div class="border rounded-xl overflow-hidden">
          <table class="w-full text-sm">
            <thead class="bg-gray-50 text-gray-600">
              <tr>
                <th class="text-left p-3 font-medium w-28">Type</th>
                <th class="text-left p-3 font-medium">Item</th>
                <th class="text-left p-3 font-medium w-24">Qty</th>
                <th class="text-left p-3 font-medium w-28">Unit Price</th>
                <th class="text-left p-3 font-medium w-28">Subtotal</th>
                <th class="p-3 w-10"></th>
              </tr>
            </thead>
            <tbody>
              <tr v-for="(item, idx) in form.items" :key="idx" class="border-t border-gray-100">
                <td class="p-2">
                  <select v-model="item.type" @change="item.id = null; item.unit_price = 0"
                    class="border rounded-lg px-2 py-1.5 text-sm w-full focus:outline-none focus:ring-2 focus:ring-indigo-400">
                    <option value="product">Product</option>
                    <option value="service">Service</option>
                  </select>
                </td>
                <td class="p-2">
                  <select v-model="item.id" @change="onItemSelect(item)"
                    class="border rounded-lg px-2 py-1.5 text-sm w-full focus:outline-none focus:ring-2 focus:ring-indigo-400">
                    <option :value="null">Select...</option>
                    <option
                      v-for="opt in optionsFor(item.type)"
                      :key="opt.id"
                      :value="opt.id"
                    >
                      {{ opt.name }}
                      <template v-if="item.type === 'product'"> (stock: {{ opt.stock }})</template>
                      <template v-else> ({{ opt.available ? 'available' : 'N/A' }})</template>
                    </option>
                  </select>
                </td>
                <td class="p-2">
                  <input v-model.number="item.quantity" type="number" min="1"
                    class="border rounded-lg px-2 py-1.5 text-sm w-full focus:outline-none focus:ring-2 focus:ring-indigo-400" />
                </td>
                <td class="p-3 text-gray-500 text-sm">{{ fmt(item.unit_price) }}</td>
                <td class="p-3 font-medium text-sm">{{ fmt(item.unit_price * item.quantity) }}</td>
                <td class="p-2 text-center">
                  <button @click="removeItem(idx)" class="text-red-400 hover:text-red-600 text-lg leading-none">×</button>
                </td>
              </tr>
              <tr v-if="form.items.length === 0" class="border-t border-gray-100">
                <td colspan="6" class="text-center text-gray-400 py-8">
                  No items yet. Click "+ Add Item" to start.
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>

      <!-- Notes & Total -->
      <div class="grid grid-cols-2 gap-6">
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Notes</label>
          <textarea v-model="form.notes" rows="3"
            class="w-full border rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500"
            placeholder="Optional notes..." />
        </div>
        <div class="flex items-end justify-end">
          <div class="text-right">
            <p class="text-xs text-gray-500 uppercase tracking-wide mb-1">Order Total</p>
            <p class="text-4xl font-bold text-indigo-600">{{ fmt(total) }}</p>
          </div>
        </div>
      </div>

      <!-- Actions -->
      <div class="flex justify-end gap-3 pt-2 border-t border-gray-100">
        <RouterLink to="/sales" class="px-4 py-2 text-sm text-gray-600 border rounded-lg hover:bg-gray-50">
          Cancel
        </RouterLink>
        <button @click="submitSale" :disabled="loading"
          class="px-6 py-2 bg-indigo-600 text-white rounded-lg font-medium text-sm hover:bg-indigo-700 disabled:opacity-50 transition-colors">
          {{ loading ? 'Creating...' : 'Create Sale' }}
        </button>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, reactive, computed, onMounted } from 'vue'
import { useRouter } from 'vue-router'
import PageHeader from '../../components/PageHeader.vue'
import { useClientsStore } from '../../stores/clients'
import { useSalesStore } from '../../stores/sales'
import api from '../../api/axios'

const router        = useRouter()
const clientsStore  = useClientsStore()
const salesStore    = useSalesStore()

const clients   = ref([])
const products  = ref([])
const services  = ref([])
const loading   = ref(false)
const itemError = ref('')

const form = reactive({
  client_id: '',
  sale_date: new Date().toISOString().split('T')[0],
  notes:     '',
  items:     [],
})

function addItem() {
  form.items.push({ type: 'product', id: null, quantity: 1, unit_price: 0 })
}

function removeItem(idx) {
  form.items.splice(idx, 1)
}

function optionsFor(type) {
  return type === 'product' ? products.value : services.value
}

function onItemSelect(item) {
  const found = optionsFor(item.type).find(o => o.id === item.id)
  item.unit_price = found ? parseFloat(found.price) : 0
}

const total = computed(() =>
  form.items.reduce((sum, i) => sum + (i.unit_price * i.quantity), 0)
)

function fmt(val) {
  return new Intl.NumberFormat('en-US', { style: 'currency', currency: 'USD' }).format(val || 0)
}

async function submitSale() {
  itemError.value = ''
  if (!form.client_id) { itemError.value = 'Please select a client.'; return }
  if (form.items.length === 0) { itemError.value = 'Please add at least one item.'; return }
  const invalid = form.items.find(i => !i.id)
  if (invalid) { itemError.value = 'Please select an item for every row.'; return }

  loading.value = true
  try {
    await salesStore.createSale({
      client_id: form.client_id,
      sale_date: form.sale_date,
      notes:     form.notes || undefined,
      items:     form.items.map(i => ({ type: i.type, id: i.id, quantity: i.quantity })),
    })
    router.push('/sales')
  } catch (e) {
    const errs = e.response?.data?.errors?.items
    itemError.value = Array.isArray(errs)
      ? errs.join(' ')
      : (e.response?.data?.message || 'Failed to create sale.')
  } finally {
    loading.value = false
  }
}

onMounted(async () => {
  clients.value = await clientsStore.fetchAllClients()
  const [p, s] = await Promise.all([
    api.get('/products', { params: { per_page: 1000, active: 1, in_stock: 1 } }),
    api.get('/services', { params: { per_page: 1000, available: 1 } }),
  ])
  products.value = p.data.data
  services.value = s.data.data
})
</script>
