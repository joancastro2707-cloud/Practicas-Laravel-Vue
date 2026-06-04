<template>
  <div class="container">
    <div class="header-catalogo">
      <router-link to="/" class="back-link">← Volver al Inicio</router-link>
      <CartIcon />
    </div>

    <h2>Nuestro Catálogo</h2>

    <div class="search-box">
      <input type="text" v-model="busqueda" placeholder="Buscar producto por nombre..." />
    </div>

    <div v-if="loading">Cargando catálogo de productos...</div>

    <div class="grid" v-else-if="productosFiltrados.length > 0">
      <div v-for="prod in productosFiltrados" :key="prod.id" class="card-producto">
        
        <!-- Img dinámica con fallback -->
        <img 
          :src="prod.imagen_url || 'https://placehold.co/300x200?text=Papeleria'" 
          :alt="prod.nombre" 
          class="producto-imagen"
          @error="e => e.target.src = 'https://placehold.co/300x200?text=Papeleria'"
        />

        <h3>{{ prod.nombre }}</h3>
        <p>{{ prod.descripcion || 'Sin descripción disponible.' }}</p>

        <div class="footer-card">
          <span class="precio">${{ prod.precio }}</span>
          <router-link :to="'/catalogo/' + prod.id" class="btn-detalle">Ver Detalle</router-link>
        </div>

        <button class="btn-carrito" @click="carrito.agregar(prod)">
          <template v-if="carrito.cantidadDeProducto(prod.id) > 0">
            En carrito ({{ carrito.cantidadDeProducto(prod.id) }}) ➕
          </template>
          <template v-else>
            Agregar al carrito 🛒
          </template>
        </button>
      </div>
    </div>

    <div v-else class="no-results">
      No se encontraron productos que coincidan con tu búsqueda.
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted, computed } from 'vue'
import axios from 'axios'
import { useCarritoStore } from '../stores/carrito'
import CartIcon from '../components/CartIcon.vue'

const productos = ref([])
const busqueda = ref('')
const loading = ref(true)
const carrito = useCarritoStore()

onMounted(async () => {
  try {
    const res = await axios.get('/productos')
    if (Array.isArray(res.data)) {
      productos.value = res.data
    }
  } catch (error) {
    console.error(error)
  } finally {
    loading.value = false
  }
})

const productosFiltrados = computed(() => {
  if (!Array.isArray(productos.value)) return []
  return productos.value.filter(p =>
    p.nombre && p.nombre.toLowerCase().includes(busqueda.value.toLowerCase())
  )
})
</script>

<style scoped>
.container { max-width: 900px; margin: 30px auto; font-family: sans-serif; }
.header-catalogo { display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px; }
.back-link { text-decoration: none; color: #6c757d; font-weight: bold; }
.search-box input { width: 100%; padding: 12px; margin: 15px 0; border: 1px solid #ccc; border-radius: 6px; box-sizing: border-box; font-size: 1rem; }
.grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 20px; }
.card-producto { border: 1px solid #eee; padding: 20px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.05); background: white; display: flex; flex-direction: column; gap: 12px; }
.footer-card { display: flex; justify-content: space-between; align-items: center; }
.precio { font-weight: bold; color: #28a745; font-size: 1.2rem; }
.btn-detalle { background: #6c757d; color: white; text-decoration: none; padding: 6px 12px; border-radius: 4px; font-size: 0.9rem; }
.btn-carrito { background: #28a745; color: white; border: none; padding: 10px; border-radius: 5px; font-weight: bold; cursor: pointer; width: 100%; transition: background 0.2s; }
.btn-carrito:hover { background: #218838; }
.no-results { text-align: center; margin-top: 30px; color: #6c757d; font-style: italic; }

.producto-imagen {
  width: 100%;
  height: 180px;
  object-fit: cover;
  border-radius: 6px 6px 0 0;
  margin-bottom: 10px;
}
</style>