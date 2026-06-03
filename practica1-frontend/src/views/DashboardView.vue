<template>
  <div>
    <div class="navbar">
      <span>Bienvenido, <strong>{{ auth.user?.name }}</strong> ({{ auth.user?.email }})</span>
      <button @click="handleLogout" class="btn-danger">Cerrar Sesión</button>
    </div>
    <div class="dashboard-content">
      <h2>Panel de Control Seguro</h2>
      <p>Has iniciado sesión con éxito usando un token Bearer de Laravel Sanctum.</p>
    </div>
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
.navbar { display: flex; justify-content: space-between; align-items: center; background: #f4f4f4; padding: 15px; border-bottom: 1px solid #ddd; font-family: sans-serif; }
.dashboard-content { padding: 20px; font-family: sans-serif; }
</style>