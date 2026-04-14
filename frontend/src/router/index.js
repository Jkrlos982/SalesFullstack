import { createRouter, createWebHistory } from 'vue-router'
import { useAuthStore } from '../stores/auth'

const routes = [
  {
    path: '/login',
    name: 'login',
    component: () => import('../pages/LoginPage.vue'),
    meta: { public: true },
  },
  { path: '/', redirect: '/dashboard' },
  {
    path: '/',
    component: () => import('../layouts/AppLayout.vue'),
    meta: { requiresAuth: true },
    children: [
      { path: 'dashboard',          name: 'dashboard',       component: () => import('../pages/DashboardPage.vue') },
      { path: 'clients',            name: 'clients',         component: () => import('../pages/clients/ClientsPage.vue') },
      { path: 'clients/create',     name: 'clients.create',  component: () => import('../pages/clients/ClientFormPage.vue') },
      { path: 'clients/:id/edit',   name: 'clients.edit',    component: () => import('../pages/clients/ClientFormPage.vue') },
      { path: 'products',           name: 'products',        component: () => import('../pages/products/ProductsPage.vue') },
      { path: 'products/create',    name: 'products.create', component: () => import('../pages/products/ProductFormPage.vue') },
      { path: 'products/:id/edit',  name: 'products.edit',   component: () => import('../pages/products/ProductFormPage.vue') },
      { path: 'services',           name: 'services',        component: () => import('../pages/services/ServicesPage.vue') },
      { path: 'services/create',    name: 'services.create', component: () => import('../pages/services/ServiceFormPage.vue') },
      { path: 'services/:id/edit',  name: 'services.edit',   component: () => import('../pages/services/ServiceFormPage.vue') },
      { path: 'sales',              name: 'sales',           component: () => import('../pages/sales/SalesPage.vue') },
      { path: 'sales/new',          name: 'sales.new',       component: () => import('../pages/sales/NewSalePage.vue') },
    ],
  },
]

const router = createRouter({ history: createWebHistory(), routes })

router.beforeEach((to) => {
  const auth = useAuthStore()
  if (!to.meta.public && !auth.token) {
    return { name: 'login' }
  }
})

export default router
