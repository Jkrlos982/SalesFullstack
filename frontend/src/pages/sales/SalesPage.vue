<template>
  <div>
    <PageHeader title="Sales">
      <RouterLink to="/sales/new"
        class="bg-indigo-600 text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-indigo-700 transition-colors">
        + New Sale
      </RouterLink>
    </PageHeader>

    <!-- Filters -->
    <div class="bg-white rounded-xl shadow p-4 mb-4 flex flex-wrap gap-4 items-end">
      <div>
        <label class="block text-xs text-gray-500 mb-1">Date From</label>
        <input v-model="filters.date_from" type="date" class="border rounded-lg px-3 py-1.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-400" />
      </div>
      <div>
        <label class="block text-xs text-gray-500 mb-1">Date To</label>
        <input v-model="filters.date_to" type="date" class="border rounded-lg px-3 py-1.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-400" />
      </div>
      <div>
        <label class="block text-xs text-gray-500 mb-1">Client</label>
        <select v-model="filters.client_id" class="border rounded-lg px-3 py-1.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-400">
          <option value="">All clients</option>
          <option v-for="c in clients" :key="c.id" :value="c.id">{{ c.name }}</option>
        </select>
      </div>
      <button @click="applyFilters"
        class="bg-indigo-600 text-white px-4 py-1.5 rounded-lg text-sm font-medium hover:bg-indigo-700">
        Filter
      </button>
      <button @click="clearFilters" class="text-sm text-gray-400 hover:text-gray-600">Clear</button>
    </div>

    <!-- AG Grid -->
    <div class="bg-white rounded-xl shadow overflow-hidden">
      <AgGridVue
        class="ag-theme-alpine"
        style="height: 520px; width: 100%;"
        :columnDefs="columnDefs"
        :rowData="sales"
        :pagination="true"
        :paginationPageSize="20"
        :defaultColDef="{ resizable: true, sortable: true, filter: true }"
        @cell-clicked="onCellClicked"
      />
    </div>

    <!-- Sale Detail Modal -->
    <div v-if="selectedSale" class="fixed inset-0 bg-black/50 flex items-center justify-center z-50 p-4">
      <div class="bg-white rounded-2xl shadow-2xl w-full max-w-lg max-h-[90vh] overflow-y-auto">
        <div class="flex items-center justify-between p-6 border-b">
          <div>
            <h2 class="text-lg font-bold text-gray-800">Sale #{{ selectedSale.id }}</h2>
            <p class="text-sm text-gray-500">{{ selectedSale.client?.name }}</p>
          </div>
          <button @click="selectedSale = null" class="text-gray-400 hover:text-gray-600 text-2xl leading-none">×</button>
        </div>
        <div class="p-6">
          <div class="flex gap-6 text-sm text-gray-600 mb-4">
            <span>📅 {{ selectedSale.sale_date }}</span>
            <span>🔢 Purchase #{{ selectedSale.daily_sequence }} of the day</span>
          </div>
          <table class="w-full text-sm">
            <thead class="bg-gray-50">
              <tr>
                <th class="text-left p-2 font-medium text-gray-600">Item</th>
                <th class="text-left p-2 font-medium text-gray-600">Type</th>
                <th class="p-2 text-right font-medium text-gray-600">Qty</th>
                <th class="p-2 text-right font-medium text-gray-600">Unit</th>
                <th class="p-2 text-right font-medium text-gray-600">Subtotal</th>
              </tr>
            </thead>
            <tbody>
              <tr v-for="item in selectedSale.items" :key="item.id" class="border-t">
                <td class="p-2 text-gray-800">{{ item.item?.name }}</td>
                <td class="p-2 text-gray-500 capitalize text-xs">{{ item.type }}</td>
                <td class="p-2 text-right">{{ item.quantity }}</td>
                <td class="p-2 text-right text-gray-500">${{ parseFloat(item.unit_price).toFixed(2) }}</td>
                <td class="p-2 text-right font-medium">${{ parseFloat(item.subtotal).toFixed(2) }}</td>
              </tr>
            </tbody>
          </table>
          <div class="flex justify-end mt-4 pt-3 border-t">
            <div class="text-right">
              <p class="text-xs text-gray-400">Total</p>
              <p class="text-2xl font-bold text-indigo-600">${{ parseFloat(selectedSale.total).toFixed(2) }}</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, reactive, onMounted } from 'vue'
import { AgGridVue } from 'ag-grid-vue3'
import 'ag-grid-community/styles/ag-grid.css'
import 'ag-grid-community/styles/ag-theme-alpine.css'
import PageHeader from '../../components/PageHeader.vue'
import { useClientsStore } from '../../stores/clients'
import api from '../../api/axios'

const clientsStore = useClientsStore()
const sales        = ref([])
const clients      = ref([])
const selectedSale = ref(null)
const filters      = reactive({ date_from: '', date_to: '', client_id: '' })

const columnDefs = [
  { field: 'id', headerName: '#', width: 70 },
  { field: 'client.name', headerName: 'Client', flex: 1, minWidth: 150 },
  { field: 'sale_date', headerName: 'Date', width: 120 },
  { field: 'daily_sequence', headerName: 'Seq.', width: 80, headerTooltip: 'Purchase number of the day for this client' },
  { field: 'items_count', headerName: 'Items', width: 80 },
  {
    field: 'total',
    headerName: 'Total',
    width: 120,
    valueFormatter: p => `$${parseFloat(p.value || 0).toFixed(2)}`,
  },
  {
    headerName: 'View',
    width: 90,
    sortable: false,
    filter: false,
    cellRenderer: () => `<button class="text-indigo-600 text-sm hover:underline font-medium">Details</button>`,
  },
]

async function loadSales(params = {}) {
  const res = await api.get('/sales', { params })
  sales.value = res.data.data
}

async function onCellClicked(params) {
  if (params.colDef.headerName === 'View') {
    const res = await api.get(`/sales/${params.data.id}`)
    selectedSale.value = res.data
  }
}

async function applyFilters() {
  const p = {}
  if (filters.date_from) p.date_from = filters.date_from
  if (filters.date_to)   p.date_to   = filters.date_to
  if (filters.client_id) p.client_id = filters.client_id
  await loadSales(p)
}

async function clearFilters() {
  filters.date_from = ''
  filters.date_to   = ''
  filters.client_id = ''
  await loadSales()
}

onMounted(async () => {
  await loadSales()
  clients.value = await clientsStore.fetchAllClients()
})
</script>
