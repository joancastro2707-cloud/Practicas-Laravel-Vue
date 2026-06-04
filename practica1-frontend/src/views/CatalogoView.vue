<template>
  <div class="container">
    <div class="header-catalogo">
      <router-link to="/" class="back-link">← Volver al Inicio</router-link>
      <CartIcon />
    </div>
    
    <h2>Nuestro Catálogo de Papelería</h2>

    <!-- 🧭 Tabs de categorías -->
    <div class="tabs-container">
      <button 
        :class="['tab-btn', { active: !categoriaActiva }]" 
        @click="cargarTodosLosProductos"
      >
        🌟 Todos los Artículos
      </button>

      <button 
        v-for="cat in categorias" 
        :key="cat.id"
        :class="['tab-btn', { active: categoriaActiva?.id === cat.id }]"
        @click="filtrarPorCategoria(cat)"
      >
        📁 {{ cat.nombre }}
      </button>
    </div>

    <div v-if="loading" class="spinner">
      Cargando catálogo... ⏳
    </div>

    <div class="grid" v-else-if="productos.length > 0">
      <div v-for="prod in productos" :key="prod.id" class="card-producto">
        
        <img 
          :src="prod.imagen_url || 'https://placehold.co/300x200?text=Papeleria'" 
          :alt="prod.nombre" 
          class="producto-imagen"
        />

        <h3>{{ prod.nombre }}</h3>
        <p>{{ prod.descripcion || 'Sin descripción disponible.' }}</p>

        <div class="footer-card">
          <span class="precio">${{ prod.precio }}</span>
          <router-link :to="'/catalogo/' + prod.id" class="btn-detalle">
            Ver Detalle
          </router-link>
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
      No hay productos disponibles en esta categoría actualmente.
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import axios from 'axios'
import { useCarritoStore } from '../stores/carrito'
import CartIcon from '../components/CartIcon.vue'

const categorias = ref([])
const categoriaActiva = ref(null)
const productos = ref([])
const loading = ref(true)
const carrito = useCarritoStore()

onMounted(async () => {
  await cargarCategorias()
  await cargarTodosLosProductos()
})

const cargarCategorias = async () => {
  try {
    const res = await axios.get('/categorias')
    categorias.value = res.data.data || res.data
  } catch (error) {
    console.error('Error cargando categorías:', error)
  }
}

const cargarTodosLosProductos = async () => {
  loading.value = true
  categoriaActiva.value = null

  try {
    const res = await axios.get('/productos')
    productos.value = res.data.data || res.data
  } catch (error) {
    console.error(error)
  } finally {
    loading.value = false
  }
}

const filtrarPorCategoria = async (cat) => {
  loading.value = true
  categoriaActiva.value = cat

  try {
    const res = await axios.get(`/categorias/${cat.id}/productos`)
    productos.value = res.data.data || res.data
  } catch (error) {
    console.error(error)
  } finally {
    loading.value = false
  }
}
</script>

<style scoped>
.container { max-width: 950px; margin: 30px auto; font-family: sans-serif; }
.header-catalogo { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
.back-link { text-decoration: none; color: #6c757d; font-weight: bold; }

.tabs-container {
  display: flex;
  gap: 10px;
  margin-bottom: 25px;
  flex-wrap: wrap;
}

.tab-btn {
  background: #f1f3f5;
  border: 1px solid #dee2e6;
  padding: 10px 16px;
  border-radius: 20px;
  cursor: pointer;
  font-weight: bold;
  font-size: 0.9rem;
  transition: all 0.2s;
}

.tab-btn:hover { background: #e9ecef; }
.tab-btn.active {
  background: #007bff;
  color: white;
  border-color: #007bff;
}

.grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
  gap: 20px;
}

.card-producto {
  border: 1px solid #eee;
  padding: 20px;
  border-radius: 8px;
  box-shadow: 0 2px 5px rgba(0,0,0,0.05);
  background: white;
  display: flex;
  flex-direction: column;
  gap: 12px;
}

.producto-imagen {
  width: 100%;
  height: 160px;
  object-fit: cover;
  border-radius: 6px;
}

.footer-card {
  display: flex;
  justify-content: space-between;
  align-items: center;
}

.precio {
  font-weight: bold;
  color: #28a745;
  font-size: 1.2rem;
}

.btn-detalle {
  background: #6c757d;
  color: white;
  text-decoration: none;
  padding: 6px 12px;
  border-radius: 4px;
  font-size: 0.9rem;
}

.btn-carrito {
  background: #28a745;
  color: white;
  border: none;
  padding: 10px;
  border-radius: 5px;
  font-weight: bold;
  cursor: pointer;
  width: 100%;
}

.spinner, .no-results {
  text-align: center;
  margin-top: 40px;
  color: #6c757d;
  font-style: italic;
}
</style>