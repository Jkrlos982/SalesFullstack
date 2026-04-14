<template>
  <div>
    <PageHeader title="Dashboard" />

    <!-- Summary cards -->
    <div class="grid grid-cols-4 gap-4 mb-6">
      <div class="bg-white rounded-xl shadow p-5">
        <p class="text-xs text-gray-500 uppercase tracking-wide">This Month Revenue</p>
        <p class="text-2xl font-bold text-gray-800 mt-1">${{ fmt(summary.current_month_total) }}</p>
      </div>
      <div class="bg-white rounded-xl shadow p-5">
        <p class="text-xs text-gray-500 uppercase tracking-wide">This Month Sales</p>
        <p class="text-2xl font-bold text-gray-800 mt-1">{{ summary.current_month_count }}</p>
      </div>
      <div class="bg-white rounded-xl shadow p-5">
        <p class="text-xs text-gray-500 uppercase tracking-wide">Last Month Revenue</p>
        <p class="text-2xl font-bold text-gray-500 mt-1">${{ fmt(summary.last_month_total) }}</p>
      </div>
      <div class="bg-white rounded-xl shadow p-5">
        <p class="text-xs text-gray-500 uppercase tracking-wide">Last Month Sales</p>
        <p class="text-2xl font-bold text-gray-500 mt-1">{{ summary.last_month_count }}</p>
      </div>
    </div>

    <!-- Charts -->
    <div class="grid grid-cols-2 gap-6">
      <div class="bg-white rounded-xl shadow p-5">
        <h2 class="text-sm font-semibold text-gray-700 mb-3">Daily Revenue (Last 30 days)</h2>
        <AgCharts :options="dailyRevenueOptions" style="height: 260px" />
      </div>
      <div class="bg-white rounded-xl shadow p-5">
        <h2 class="text-sm font-semibold text-gray-700 mb-3">Top 5 Clients by Revenue</h2>
        <AgCharts :options="topClientsOptions" style="height: 260px" />
      </div>
      <div class="bg-white rounded-xl shadow p-5">
        <h2 class="text-sm font-semibold text-gray-700 mb-3">Items Sold: Products vs Services</h2>
        <AgCharts :options="revenueSplitOptions" style="height: 260px" />
      </div>
      <div class="bg-white rounded-xl shadow p-5">
        <h2 class="text-sm font-semibold text-gray-700 mb-3">Top Products & Services (by qty)</h2>
        <AgCharts :options="topProductsOptions" style="height: 260px" />
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import { AgCharts } from 'ag-charts-vue3'
import PageHeader from '../components/PageHeader.vue'
import api from '../api/axios'

const summary    = ref({ current_month_total: 0, current_month_count: 0, last_month_total: 0, last_month_count: 0 })
const salesByDay = ref([])
const topClients = ref([])
const topItems   = ref([])

function fmt(val) {
  return parseFloat(val || 0).toFixed(2)
}

const dailyRevenueOptions = computed(() => ({
  data: salesByDay.value,
  series: [{
    type: 'line',
    xKey: 'date',
    yKey: 'total',
    yName: 'Revenue ($)',
    stroke: '#6366f1',
    marker: { fill: '#6366f1', stroke: '#6366f1' },
  }],
  axes: [
    { type: 'category', position: 'bottom', label: { rotation: -45, fontSize: 10 } },
    { type: 'number', position: 'left', label: { formatter: p => `$${p.value}` } },
  ],
  background: { fill: 'transparent' },
}))

const topClientsOptions = computed(() => ({
  data: topClients.value,
  series: [{
    type: 'bar',
    xKey: 'client_name',
    yKey: 'total',
    yName: 'Revenue ($)',
    fill: '#6366f1',
  }],
  axes: [
    { type: 'category', position: 'bottom', label: { rotation: -20, fontSize: 10 } },
    { type: 'number', position: 'left', label: { formatter: p => `$${p.value}` } },
  ],
  background: { fill: 'transparent' },
}))

const revenueSplitOptions = computed(() => {
  const productQty = topItems.value
    .filter(i => i.type === 'Product')
    .reduce((s, i) => s + parseInt(i.quantity || 0), 0)
  const serviceQty = topItems.value
    .filter(i => i.type === 'Service')
    .reduce((s, i) => s + parseInt(i.quantity || 0), 0)

  return {
    data: [
      { label: 'Products', value: productQty },
      { label: 'Services', value: serviceQty },
    ],
    series: [{
      type: 'pie',
      angleKey: 'value',
      calloutLabelKey: 'label',
      sectorLabelKey: 'value',
      fills: ['#6366f1', '#10b981'],
    }],
    background: { fill: 'transparent' },
  }
})

const topProductsOptions = computed(() => ({
  data: topItems.value,
  series: [{
    type: 'bar',
    xKey: 'name',
    yKey: 'quantity',
    yName: 'Qty Sold',
    fill: '#10b981',
  }],
  axes: [
    { type: 'category', position: 'bottom', label: { rotation: -20, fontSize: 10 } },
    { type: 'number', position: 'left' },
  ],
  background: { fill: 'transparent' },
}))

onMounted(async () => {
  const [s, d, c, p] = await Promise.all([
    api.get('/dashboard/summary'),
    api.get('/dashboard/sales-by-day'),
    api.get('/dashboard/top-clients'),
    api.get('/dashboard/top-products'),
  ])
  summary.value    = s.data
  salesByDay.value = d.data
  topClients.value = c.data
  topItems.value   = p.data
})
</script>
