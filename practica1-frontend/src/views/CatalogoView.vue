<template>
  <div class="container-full">

    <div class="header-catalogo">
      <router-link to="/" class="back-link">← Volver al Inicio</router-link>
      <CartIcon />
    </div>

    <h2>Catálogo de Productos con Paginación Inteligente</h2>

    <div class="layout-catalogo">

      <!-- 🔍 FILTROS -->
      <aside class="col-filtros">
        <FiltrosPanel :filtros="filtros" />
      </aside>

      <!-- 📦 PRODUCTOS -->
      <main class="col-productos">

        <div v-if="cargando" class="loading">
          Buscando en la base de datos... ⏳
        </div>

        <div v-else-if="resultado.data.length > 0">

          <div class="grid-productos">
            <div v-for="prod in resultado.data" :key="prod.id" class="card-producto">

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

              <!-- 🛒 carrito -->
              <button class="btn-carrito" @click="carrito.agregar(prod)">
                {{ carrito.cantidadDeProducto(prod.id) > 0
                  ? `En carrito (${carrito.cantidadDeProducto(prod.id)}) ➕`
                  : 'Agregar al carrito 🛒' }}
              </button>

              <!-- 🗑️ BOTÓN PROTEGIDO POR PERMISOS -->
              <button
                v-can="'eliminar'"
                @click="eliminarProducto(prod.id)"
                class="btn-danger"
              >
                Eliminar Registro 🗑️
              </button>

            </div>
          </div>

          <!-- 📄 PAGINACIÓN -->
          <PaginacionNav
            :meta="resultado.meta"
            @cambio-pagina="cambiarPagina"
          />

        </div>

        <div v-else class="no-results">
          Ningún artículo de papelería coincide con el criterio seleccionado.
        </div>

      </main>

    </div>
  </div>
</template>

<script setup>
import { ref, watch } from 'vue'
import { useRoute } from 'vue-router'
import axios from 'axios'

import { useFiltros } from '../composables/useFiltros'
import { useCarritoStore } from '../stores/carrito'

import CartIcon from '../components/CartIcon.vue'
import FiltrosPanel from '../components/FiltrosPanel.vue'
import PaginacionNav from '../components/PaginacionNav.vue'

const route = useRoute()
const carrito = useCarritoStore()
const { filtros } = useFiltros()

const resultado = ref({ data: [], meta: {} })
const cargando = ref(false)

/* =========================
   CARGA DE PRODUCTOS
========================= */
const cargarProductos = async () => {
  cargando.value = true

  try {
    const res = await axios.get('/productos', {
      params: {
        busqueda: filtros.busqueda,
        categoria_id: filtros.categoria_id,
        precio_min: filtros.precio_min,
        precio_max: filtros.precio_max,
        orden: filtros.orden,
        page: filtros.pagina,
      }
    })

    resultado.value = res.data

  } catch (error) {
    console.error(error)

  } finally {
    cargando.value = false
  }
}

/* =========================
   ELIMINAR PRODUCTO
========================= */
const eliminarProducto = async (id) => {
  try {
    await axios.delete(`/productos/${id}`)
    resultado.value.data = resultado.value.data.filter(p => p.id !== id)
  } catch (error) {
    console.error(error)
  }
}

/* =========================
   PAGINACIÓN
========================= */
const cambiarPagina = (nuevaPagina) => {
  filtros.pagina = nuevaPagina
}

/* =========================
   SINCRONIZAR URL
========================= */
watch(() => route.query, () => {

  filtros.busqueda = route.query.busqueda || ''
  filtros.categoria_id = route.query.categoria || ''
  filtros.precio_min = route.query.min || ''
  filtros.precio_max = route.query.max || ''
  filtros.orden = route.query.orden || 'nombre'
  filtros.pagina = Number(route.query.p) || 1

  cargarProductos()

}, { immediate: true })
</script>

<style scoped>
.container-full {
  max-width: 1200px;
  margin: 30px auto;
  font-family: sans-serif;
  padding: 0 15px;
}

.header-catalogo {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 20px;
}

.back-link {
  text-decoration: none;
  color: #6c757d;
  font-weight: bold;
}

.layout-catalogo {
  display: flex;
  gap: 30px;
  margin-top: 20px;
}

.col-filtros {
  width: 25%;
  min-width: 260px;
}

.col-productos {
  width: 75%;
}

.grid-productos {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));
  gap: 20px;
}

.card-producto {
  border: 1px solid #eee;
  padding: 15px;
  border-radius: 8px;
  background: white;
  display: flex;
  flex-direction: column;
  gap: 10px;
  box-shadow: 0 2px 4px rgba(0,0,0,0.02);
}

.producto-imagen {
  width: 100%;
  height: 140px;
  object-fit: cover;
  border-radius: 4px;
}

.footer-card {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-top: auto;
}

.precio {
  font-weight: bold;
  color: #28a745;
}

.btn-detalle {
  background: #6c757d;
  color: white;
  text-decoration: none;
  padding: 4px 8px;
  border-radius: 4px;
  font-size: 0.85rem;
}

.btn-carrito {
  background: #28a745;
  color: white;
  border: none;
  padding: 8px;
  border-radius: 4px;
  font-weight: bold;
  cursor: pointer;
}

.btn-danger {
  margin-top: 6px;
  background: #dc3545;
  color: white;
  border: none;
  padding: 8px;
  border-radius: 4px;
  font-weight: bold;
  cursor: pointer;
}

.loading,
.no-results {
  text-align: center;
  font-style: italic;
  margin-top: 50px;
  color: #6c757d;
}
</style>