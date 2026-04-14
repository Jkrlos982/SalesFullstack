<template>
  <div class="flex h-screen bg-gray-100 overflow-hidden">
    <!-- Sidebar -->
    <aside class="w-60 bg-gray-900 text-white flex flex-col flex-shrink-0">
      <div class="px-6 py-5 text-lg font-bold border-b border-gray-700 text-indigo-300">
        Sales Challenge
      </div>
      <nav class="flex-1 p-3 space-y-0.5">
        <RouterLink
          v-for="link in links"
          :key="link.to"
          :to="link.to"
          class="flex items-center gap-2 px-3 py-2 rounded-lg text-sm text-gray-300 hover:bg-gray-700 hover:text-white transition-colors"
          active-class="bg-indigo-600 text-white"
        >
          <span class="text-base">{{ link.icon }}</span>
          {{ link.label }}
        </RouterLink>
      </nav>
      <div class="p-4 border-t border-gray-700">
        <p class="text-xs text-gray-400 mb-2 truncate">{{ auth.user?.email }}</p>
        <button
          @click="handleLogout"
          class="w-full text-left text-xs text-red-400 hover:text-red-300 transition-colors"
        >
          Sign out →
        </button>
      </div>
    </aside>

    <!-- Main content -->
    <div class="flex-1 flex flex-col overflow-hidden">
      <main class="flex-1 overflow-y-auto p-6">
        <RouterView />
      </main>
    </div>
  </div>
</template>

<script setup>
import { useRouter } from 'vue-router'
import { useAuthStore } from '../stores/auth'

const auth   = useAuthStore()
const router = useRouter()

const links = [
  { to: '/dashboard', label: 'Dashboard', icon: '📊' },
  { to: '/clients',   label: 'Clients',   icon: '👥' },
  { to: '/products',  label: 'Products',  icon: '📦' },
  { to: '/services',  label: 'Services',  icon: '🔧' },
  { to: '/sales',     label: 'Sales',     icon: '💰' },
]

async function handleLogout() {
  await auth.logout()
  router.push('/login')
}
</script>
