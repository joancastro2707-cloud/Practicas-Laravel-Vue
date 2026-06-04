import { createRouter, createWebHistory } from 'vue-router'
import { useAuthStore } from '../stores/auth'

import HomeView from '../views/HomeView.vue'
import CatalogoView from '../views/CatalogoView.vue'
import ProductoDetalle from '../views/ProductoDetalle.vue'
import LoginView from '../views/LoginView.vue'
import RegisterView from '../views/RegisterView.vue'
import NotFound from '../views/NotFound.vue'
import CartView from '../views/CartView.vue'

import AdminLayout from '../layouts/AdminLayout.vue'
import Dashboard from '../views/admin/Dashboard.vue'
import Productos from '../views/admin/Productos.vue'
import AdminView from '../views/AdminView.vue' // ← Nueva importación

const routes = [
    { path: '/', name: 'home', component: HomeView },
    { path: '/catalogo', name: 'catalogo', component: CatalogoView },
    { path: '/catalogo/:id', name: 'detalle', component: ProductoDetalle, props: true },

    { path: '/carrito', name: 'carrito', component: CartView },

    { path: '/login', name: 'login', component: LoginView, meta: { requiresGuest: true } },
    { path: '/register', name: 'register', component: RegisterView, meta: { requiresGuest: true } },

    {
        path: '/admin',
        name: 'admin',
        component: AdminView
    },

    {
        path: '/admin',
        component: AdminLayout,
        meta: { requiresAuth: true },
        children: [
            { path: '', name: 'admin-dashboard', component: Dashboard },
            { path: 'productos', name: 'admin-productos', component: Productos }
        ]
    },

    { path: '/404', name: 'NotFound', component: NotFound },
    { path: '/:pathMatch(.*)*', redirect: '/404' }
]

const router = createRouter({
    history: createWebHistory(),
    routes
})

// Guard Global Modernizado (Sin usar el callback next)
router.beforeEach((to) => {
    const auth = useAuthStore()

    if (to.meta.requiresAuth && !auth.isAuthenticated) {
        return { path: '/login', query: { redirect: to.fullPath } }
    }
    
    if (to.meta.requiresGuest && auth.isAuthenticated) {
        return { name: 'admin-dashboard' }
    }
})

export default router