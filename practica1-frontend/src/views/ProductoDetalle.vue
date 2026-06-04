<template>
  <div class="container">
    <button @click="router.back()" class="btn-back">← Volver al catálogo</button>

    <div v-if="loading" class="loading">Cargando detalles del producto...</div>
    <div v-else-if="error" class="alert-danger">{{ error }}</div>
    
    <div v-else class="detalle-box">
      <h2>{{ producto.nombre }}</h2>
      <p class="desc">{{ producto.descripcion || 'Este producto no cuenta con una descripción detallada.' }}</p>
      
      <div class="info-grid">
        <div class="info-item">
          <strong>Precio:</strong> <span class="precio">${{ producto.precio }}</span>
        </div>
        <div class="info-item">
          <strong>Disponibilidad (Stock):</strong> <span>{{ producto.stock }} unidades</span>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import { useRouter } from 'vue-router'
import axios from 'axios'

const props = defineProps({
  id: { type: String, required: true }
})

const router = useRouter()
const producto = ref(null)
const loading = ref(true)
const error = ref('')

onMounted(async () => {
  try {
    const res = await axios.get(`/productos/${props.id}`)
    producto.value = res.data
  } catch (err) {
    error.value = 'El producto solicitado no existe o no se pudo cargar.'
  } finally {
    loading.value = false
  }
})
</script>

<style scoped>
.container { max-width: 600px; margin: 40px auto; font-family: sans-serif; }
.btn-back { background: none; border: none; color: #007bff; font-weight: bold; cursor: pointer; font-size: 1rem; margin-bottom: 20px; }
.detalle-box { border: 1px solid #ddd; padding: 30px; border-radius: 8px; background: #fafafa; }
.desc { font-size: 1.1rem; color: #444; line-height: 1.5; margin: 15px 0; }
.info-grid { display: flex; gap: 40px; margin-top: 25px; padding-top: 20px; border-top: 1px solid #eee; }
.precio { color: #28a745; font-weight: bold; font-size: 1.3rem; }
</style>