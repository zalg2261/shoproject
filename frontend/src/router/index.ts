import { createRouter, createWebHistory, type RouteRecordRaw } from 'vue-router'
import ProdukView from '@/views/ProdukView.vue'

const routes: RouteRecordRaw[] = [
  {
    path: '/',
    name: 'produk',
    component: ProdukView,
  },
  {
    path: '/:pathMatch(.*)*',
    redirect: '/',
  },
]

const router = createRouter({
  history: createWebHistory(import.meta.env.BASE_URL),
  routes,
})

export default router

