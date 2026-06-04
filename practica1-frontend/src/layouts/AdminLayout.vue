<template>
  <div class="admin-container">
    <aside class="sidebar">
      <div class="user-info">
        <h3>Panel Admin</h3>
        <p>👤 <strong>{{ auth.user?.name }}</strong></p>
      </div>
      <nav class="menu">
        <router-link to="/admin" exact-active-class="active-link">📈 Dashboard</router-link>
        <router-link to="/admin/productos" active-class="active-link">📦 Gestionar Inventario</router-link>
        <router-link to="/" class="exit-link">🏠 Ver Tienda Pública</router-link>
      </nav>
      <button @click="handleLogout" class="btn-logout">Cerrar Sesión</button>
    </aside>

    <main class="content">
      <router-view />
    </main>
  </div>
</template>

<script setup>
import { useAuthStore } from '../stores/auth'
import { useRouter } from 'vue-router'

const auth = useAuthStore()
const router = useRouter()

const handleLogout = async () => {
  await auth.logout()
  router.push('/login')
}
</script>

<style scoped>
.admin-container { display: flex; height: 100vh; font-family: sans-serif; }
.sidebar { width: 260px; background: #2c3e50; color: white; display: flex; flex-direction: column; justify-content: space-between; padding: 20px; box-sizing: border-box; }
.user-info { border-bottom: 1px solid #34495e; padding-bottom: 15px; }
.menu { display: flex; flex-direction: column; gap: 10px; margin-top: 20px; flex-grow: 1; }
.menu a { color: #ecf0f1; text-decoration: none; padding: 10px; border-radius: 4px; font-weight: bold; }
.menu a:hover { background: #34495e; }
.active-link { background: #3498db !important; }
.exit-link { margin-top: 20px; color: #bdc3c7 !important; font-size: 0.9rem; }
.btn-logout { background: #e74c3c; color: white; border: none; padding: 10px; border-radius: 4px; cursor: pointer; font-weight: bold; width: 100%; }
.content { flex-grow: 1; padding: 30px; background: #f8f9fa; overflow-y: auto; }
</style>