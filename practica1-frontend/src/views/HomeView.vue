<template>
  <div class="container text-center">
    <div class="hero">
      <h1>¡Bienvenido a Nuestra Tienda Online!</h1>
      <p>Explora nuestro catálogo de productos con carga ultrarrápida sin recargas de página.</p>
      <div class="nav-buttons">
        <router-link to="/catalogo" class="btn btn-primary">Ver Catálogo Completo</router-link>
        <router-link to="/admin" class="btn btn-secondary">Ir al Panel de Admin</router-link>
      </div>
    </div>

    <hr />

    <h3>Últimas Novedades</h3>
    <div v-if="loading">Cargando novedades...</div>
    <div class="grid" v-else>
      <div v-for="prod in ultimosProductos" :key="prod.id" class="card-producto">
        <h4>{{ prod.nombre }}</h4>
        <p class="precio">${{ prod.precio }}</p>
        <router-link :to="'/catalogo/' + prod.id" class="btn-link">Ver detalles →</router-link>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted, computed } from 'vue'
import axios from 'axios'

const productos = ref([])
const loading = ref(true)

onMounted(async () => {
  try {
    const res = await axios.get('/productos')
    // Soportamos si la API viene paginada (.data.data) o como array plano (.data)
    productos.value = res.data.data || res.data || []
  } catch (error) {
    console.error("Error cargando novedades", error)
    productos.value = []
  } finally {
    loading.value = false
  }
})

const ultimosProductos = computed(() => {
  return [...productos.value].reverse().slice(0, 3)
})
</script>

<style scoped>
.container { max-width: 900px; margin: 40px auto; font-family: sans-serif; }
.text-center { text-align: center; }
.hero { background: #e9ecef; padding: 40px; border-radius: 10px; margin-bottom: 30px; }
.nav-buttons .btn { margin: 10px; padding: 10px 20px; display: inline-block; text-decoration: none; border-radius: 5px; font-weight: bold; }
.btn-primary { background: #007bff; color: white; }
.btn-secondary { background: #6c757d; color: white; }
.grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; margin-top: 20px; }
.card-producto { border: 1px solid #ddd; padding: 15px; border-radius: 8px; text-align: center; background: #fff; }
.precio { font-weight: bold; color: #28a745; font-size: 1.2rem; }
.btn-link { color: #007bff; text-decoration: none; font-weight: bold; }
</style>