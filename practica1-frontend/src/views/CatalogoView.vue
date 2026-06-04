<template>
  <div class="container">
    <router-link to="/" class="back-link">← Volver al Inicio</router-link>
    <h2>Nuestro Catálogo</h2>

    <div class="search-box">
      <input type="text" v-model="busqueda" placeholder="Buscar producto por nombre..." />
    </div>

    <div v-if="loading">Cargando catálogo de productos...</div>
    
    <div class="grid" v-else-if="productosFiltrados.length > 0">
      <div v-for="prod in productosFiltrados" :key="prod.id" class="card-producto">
        <h3>{{ prod.nombre }}</h3>
        <p>{{ prod.descripcion || 'Sin descripción disponible.' }}</p>
        <div class="footer-card">
          <span class="precio">${{ prod.precio }}</span>
          <router-link :to="'/catalogo/' + prod.id" class="btn-detalle">Ver Detalle</router-link>
        </div>
      </div>
    </div>

    <div v-else class="no-results">
      No se encontraron productos que coincidan con tu búsqueda o el servidor no responde.
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted, computed } from 'vue'
import axios from 'axios'

const productos = ref([]) // Se inicializa como un arreglo vacío
const busqueda = ref('')
const loading = ref(true)

onMounted(async () => {
  try {
    const res = await axios.get('/productos')
    // Nos aseguramos de asignar los datos solo si vienen en formato de arreglo
    if (Array.isArray(res.data)) {
      productos.value = res.data
    } else {
      productos.value = []
    }
  } catch (error) {
    console.error("Error al conectar con la API de productos:", error)
    productos.value = [] // Si la API falla, se queda vacío pero no rompe el .filter()
  } finally {
    loading.value = false
  }
})

const productosFiltrados = computed(() => {
  // Verificación de seguridad para asegurar que siempre sea un arreglo antes de filtrar
  if (!Array.isArray(productos.value)) return []
  
  return productos.value.filter(p =>
    p.nombre && p.nombre.toLowerCase().includes(busqueda.value.toLowerCase())
  )
})
</script>

<style scoped>
.container { max-width: 900px; margin: 30px auto; font-family: sans-serif; }
.back-link { text-decoration: none; color: #6c757d; font-weight: bold; }
.search-box input { width: 100%; padding: 12px; margin: 20px 0; border: 1px solid #ccc; border-radius: 6px; box-sizing: border-box; font-size: 1rem; }
.grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 20px; }
.card-producto { border: 1px solid #eee; padding: 20px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.05); background: white; display: flex; flex-direction: column; justify-content: space-between; }
.footer-card { display: flex; justify-content: space-between; align-items: center; margin-top: 15px; }
.precio { font-weight: bold; color: #28a745; font-size: 1.2rem; }
.btn-detalle { background: #007bff; color: white; text-decoration: none; padding: 6px 12px; border-radius: 4px; font-size: 0.9rem; }
.no-results { text-align: center; margin-top: 30px; color: #6c757d; font-style: italic; }
</style>