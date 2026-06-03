<template>
  <div class="auth-box">
    <h2>Iniciar Sesión</h2>
    <div v-if="error" class="alert-danger">{{ error }}</div>
    <form @submit.prevent="handleLogin">
      <div class="form-group">
        <label>Correo Electrónico:</label>
        <input type="email" v-model="form.email" required />
      </div>
      <div class="form-group">
        <label>Contraseña:</label>
        <input type="password" v-model="form.password" required />
      </div>
      <button type="submit" :disabled="loading" class="btn-primary">
        {{ loading ? 'Cargando...' : 'Ingresar' }}
      </button>
    </form>
    <p>¿No tienes cuenta? <router-link to="/register">Regístrate aquí</router-link></p>
  </div>
</template>

<script setup>
import { ref } from 'vue'
import { useAuthStore } from '../stores/auth'
import { useRouter } from 'vue-router'

const auth = useAuthStore()
const router = useRouter()

const form = ref({ email: '', password: '' })
const loading = ref(false)
const error = ref('')

const handleLogin = async () => {
  loading.value = true
  error.value = ''
  try {
    await auth.login(form.value)
    router.push('/dashboard')
  } catch (err) {
    error.value = err.response?.data?.message || 'Credenciales inválidas.'
  } finally {
    loading.value = false
  }
}
</script>