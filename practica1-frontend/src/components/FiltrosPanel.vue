<template>
  <div class="panel-filtros">
    <h3>🔍 Filtros Avanzados</h3>
    
    <div class="grupo-control">
      <label>Buscar artículo:</label>
      <input 
        v-model="inputBusqueda" 
        type="text" 
        placeholder="Ej. Cuaderno, lápiz..." 
      />
    </div>

    <div class="grupo-control">
      <label>Categoría:</label>
      <select v-model="props.filtros.categoria_id">
        <option value="">Todas las categorías</option>
        <option v-for="cat in categorias" :key="cat.id" :value="cat.id">
          {{ cat.nombre }}
        </option>
      </select>
    </div>

    <div class="grupo-control">
      <label>Rango de Precio ($):</label>
      <div class="rango-inputs">
        <input v-model.number="props.filtros.precio_min" type="number" placeholder="Min" />
        <input v-model.number="props.filtros.precio_max" type="number" placeholder="Max" />
      </div>
    </div>

    <div class="grupo-control">
      <label>Ordenar por:</label>
      <select v-model="props.filtros.orden">
        <option value="nombre">Nombre (A - Z)</option>
        <option value="precio_menor">Precio: Menor a Mayor</option>
        <option value="precio_mayor">Precio: Mayor a Menor</option>
      </select>
    </div>

    <button class="btn-limpiar" @click="limpiar">Limpiar Filtros 🧹</button>
  </div>
</template>

<script setup>
import { ref, watch, onMounted } from 'vue'
import axios from 'axios'

const props = defineProps({
  filtros: { type: Object, required: true }
})

const categorias = ref([])
const inputBusqueda = ref(props.filtros.busqueda)
let timeoutId = null

onMounted(async () => {
  try {
    const res = await axios.get('/categorias')
    categorias.value = res.data.data || res.data
  } catch (error) {
    console.error(error)
  }
})

// Debounce de 300ms para la caja de texto
watch(inputBusqueda, (nuevoValor) => {
  clearTimeout(timeoutId)
  timeoutId = setTimeout(() => {
    props.filtros.busqueda = nuevoValor
    props.filtros.pagina = 1 // Resetea página al buscar algo nuevo
  }, 300)
})

const limpiar = () => {
  inputBusqueda.value = ''
  props.filtros.busqueda = ''
  props.filtros.categoria_id = ''
  props.filtros.precio_min = ''
  props.filtros.precio_max = ''
  props.filtros.orden = 'nombre'
  props.filtros.pagina = 1
}
</script>

<style scoped>
.panel-filtros { background: #f8f9fa; padding: 20px; border-radius: 8px; border: 1px solid #e9ecef; }
.grupo-control { margin-bottom: 15px; display: flex; flex-direction: column; gap: 5px; }
.grupo-control label { font-size: 0.85rem; font-weight: bold; color: #495057; }
.grupo-control input, .grupo-control select { padding: 8px; border: 1px solid #ced4da; border-radius: 4px; }
.rango-inputs { display: flex; gap: 8px; }
.rango-inputs input { width: 50%; }
.btn-limpiar { background: #dc3545; color: white; border: none; padding: 10px; border-radius: 4px; cursor: pointer; width: 100%; font-weight: bold; margin-top: 10px; }
</style>