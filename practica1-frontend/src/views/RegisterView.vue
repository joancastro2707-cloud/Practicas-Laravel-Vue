<template>
  <div class="auth-box">
    <h2>Registro de Usuario</h2>
    <div v-if="error" class="alert-danger">{{ error }}</div>
    <form @submit.prevent="handleRegister">
      <div class="form-group">
        <label>Nombre:</label>
        <input type="text" v-model="form.name" required />
      </div>
      <div class="form-group">
        <label>Correo Electrónico:</label>
        <input type="email" v-model="form.email" required />
      </div>
      <div class="form-group">
        <label>Contraseña:</label>
        <input type="password" v-model="form.password" required />
      </div>
      <div class="form-group">
        <label>Confirmar Contraseña:</label>
        <input type="password" v-model="form.password_confirmation" required />
      </div>
      <button type="submit" :disabled="loading" class="btn-success">
        {{ loading ? 'Creando cuenta...' : 'Registrarme' }}
      </button>
    </form>
    <p>¿Ya tienes cuenta? <router-link to="/login">Inicia sesión</router-link></p>
  </div>
</template>

<script setup>
import { ref } from 'vue'
import { useAuthStore } from '../stores/auth'
import { useRouter } from 'vue-router'

const auth = useAuthStore()
const router = useRouter()

const form = ref({ name: '', email: '', password: '', password_confirmation: '' })
const loading = ref(false)
const error = ref('')

const handleRegister = async () => {
  loading.value = true
  error.value = ''
  try {
    await auth.register(form.value)
    router.push('/dashboard')
  } catch (err) {
    error.value = err.response?.data?.message || 'Error en el registro.'
  } finally {
    loading.value = false
  }
}
</script>