<template>
  <div>
    <PageHeader :title="isEdit ? 'Edit Client' : 'New Client'">
      <RouterLink to="/clients" class="text-sm text-gray-500 hover:text-gray-700">← Back</RouterLink>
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
          <label class="block text-sm font-medium text-gray-700 mb-1">Email *</label>
          <input v-model="form.email" type="email" required
            class="w-full border rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500" />
          <p v-if="errors.email" class="text-red-500 text-xs mt-1">{{ errors.email[0] }}</p>
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Phone</label>
          <input v-model="form.phone" type="text"
            class="w-full border rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500" />
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Address</label>
          <textarea v-model="form.address" rows="2"
            class="w-full border rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500" />
        </div>
        <div class="flex items-center gap-2">
          <input v-model="form.active" type="checkbox" id="active" class="rounded" />
          <label for="active" class="text-sm text-gray-700">Active</label>
        </div>
        <div class="flex justify-end gap-3 pt-2">
          <RouterLink to="/clients" class="px-4 py-2 text-sm text-gray-600 border rounded-lg hover:bg-gray-50">
            Cancel
          </RouterLink>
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
import { useClientsStore } from '../../stores/clients'

const route  = useRoute()
const router = useRouter()
const store  = useClientsStore()

const isEdit  = computed(() => !!route.params.id)
const loading = ref(false)
const errors  = ref({})

const form = reactive({ name: '', email: '', phone: '', address: '', active: true })

async function handleSubmit() {
  errors.value  = {}
  loading.value = true
  try {
    if (isEdit.value) {
      await store.updateClient(route.params.id, { ...form })
    } else {
      await store.createClient({ ...form })
    }
    router.push('/clients')
  } catch (e) {
    errors.value = e.response?.data?.errors || {}
  } finally {
    loading.value = false
  }
}

onMounted(async () => {
  if (isEdit.value) {
    const data = await store.getClient(route.params.id)
    Object.assign(form, {
      name:    data.name,
      email:   data.email,
      phone:   data.phone || '',
      address: data.address || '',
      active:  data.active,
    })
  }
})
</script>
