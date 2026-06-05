import { createRouter, createWebHistory } from 'vue-router'
import { useAuthStore } from '../stores/auth'

const routes = [
    {
        path: '/',
        redirect: '/catalogo'
    },

    {
        path: '/catalogo',
        name: 'catalogo',
        component: () => import('@/views/CatalogoView.vue')
    },

    {
        path: '/catalogo/:id',
        name: 'detalle',
        component: () => import('@/views/ProductoDetalle.vue'),
        props: true
    },

    {
        path: '/carrito',
        name: 'carrito',
        component: () => import('@/views/CartView.vue')
    },

    {
        path: '/login',
        name: 'login',
        component: () => import('@/views/LoginView.vue'),
        meta: { requiresGuest: true }
    },

    {
        path: '/register',
        name: 'register',
        component: () => import('@/views/RegisterView.vue'),
        meta: { requiresGuest: true }
    },

    {
        path: '/admin',
        name: 'admin',
        component: () => import('@/views/AdminView.vue')
    },

    {
        path: '/admin-panel',
        component: () => import('@/layouts/AdminLayout.vue'),
        meta: { requiresAuth: true },
        children: [
            {
                path: '',
                name: 'admin-dashboard',
                component: () => import('@/views/admin/Dashboard.vue')
            },
            {
                path: 'productos',
                name: 'admin-productos',
                component: () => import('@/views/admin/Productos.vue')
            }
        ]
    },

    {
        path: '/404',
        name: 'NotFound',
        component: () => import('@/views/NotFound.vue')
    },

    {
        path: '/:pathMatch(.*)*',
        redirect: '/404'
    }
]

const router = createRouter({
    history: createWebHistory(),
    routes
})

// Guard Global Modernizado
router.beforeEach((to) => {
    const auth = useAuthStore()

    if (to.meta.requiresAuth && !auth.isAuthenticated) {
        return {
            path: '/login',
            query: { redirect: to.fullPath }
        }
    }

    if (to.meta.requiresGuest && auth.isAuthenticated) {
        return { name: 'admin-dashboard' }
    }
})

export default router