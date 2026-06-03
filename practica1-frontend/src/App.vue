<template>
  <div class="container">
    <h1>Gestión de Productos (Práctica 1)</h1>

    <div v-if="mensaje" :class="['alert', alertClass]">
      {{ mensaje }}
    </div>

    <div class="card">
      <h3>{{ editandoId ? 'Editar Producto' : 'Nuevo Producto' }}</h3>
      <form @submit.prevent="guardarProducto">
        <div class="form-group">
          <label>Nombre:</label>
          <input type="text" v-model="form.nombre" required />
        </div>
        <div class="form-group">
          <label>Descripción:</label>
          <textarea v-model="form.descripcion"></textarea>
        </div>
        <div class="form-group">
          <label>Precio:</label>
          <input type="number" step="0.01" v-model="form.precio" required />
        </div>
        <div class="form-group">
          <label>Stock:</label>
          <input type="number" v-model="form.stock" required />
        </div>
        <button type="submit" class="btn-success">
          {{ editandoId ? 'Actualizar' : 'Guardar' }}
        </button>
        <button type="button" v-if="editandoId" @click="cancelarEdicion" class="btn-secondary">
          Cancelar
        </button>
      </form>
    </div>

    <table class="table">
      <thead>
        <tr>
          <th>ID</th>
          <th>Nombre</th>
          <th>Descripción</th>
          <th>Precio</th>
          <th>Stock</th>
          <th>Acciones</th>
        </tr>
      </thead>
      <tbody>
        <tr v-for="prod in productos" :key="prod.id">
          <td>{{ prod.id }}</td>
          <td>{{ prod.nombre }}</td>
          <td>{{ prod.descripcion }}</td>
          <td>${{ prod.precio }}</td>
          <td>{{ prod.stock }}</td>
          <td>
            <button @click="cargarParaEditar(prod)" class="btn-warning">Editar</button>
            <button @click="eliminar(prod.id)" class="btn-danger">Eliminar</button>
          </td>
        </tr>
        <tr v-if="productos.length === 0">
          <td colspan="6" style="text-align: center;">No hay productos registrados.</td>
        </tr>
      </tbody>
    </table>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import { getProductos, createProducto, updateProducto, deleteProducto } from './services/productoService'

const productos = ref([])
const editandoId = ref(null)
const mensaje = ref('')
const alertClass = ref('')
const form = ref({ nombre: '', descripcion: '', precio: 0, stock: 0 })

const cargarProductos = async () => {
  try {
    const res = await getProductos()
    productos.value = res.data
  } catch (error) {
    mostrarMensaje('Error al conectar con el servidor', 'error')
  }
}

const guardarProducto = async () => {
  try {
    if (editandoId.value) {
      await updateProducto(editandoId.value, form.value)
      mostrarMensaje('Producto actualizado correctamente', 'success')
    } else {
      await createProducto(form.value)
      mostrarMensaje('Producto creado correctamente', 'success')
    }
    limpiarFormulario()
    cargarProductos()
  } catch (error) {
    mostrarMensaje('Error al guardar el producto', 'error')
  }
}

const cargarParaEditar = (prod) => {
  editandoId.value = prod.id
  form.value = { nombre: prod.nombre, descripcion: prod.descripcion, precio: prod.precio, stock: prod.stock }
}

const eliminar = async (id) => {
  if (confirm('¿Estás seguro de que deseas eliminar este producto?')) {
    try {
      await deleteProducto(id)
      mostrarMensaje('Producto eliminado con éxito', 'success')
      cargarProductos()
    } catch (error) {
      mostrarMensaje('Error al intentar eliminar', 'error')
    }
  }
}

const limpiarFormulario = () => {
  editandoId.value = null
  form.value = { nombre: '', descripcion: '', precio: 0, stock: 0 }
}

const cancelarEdicion = () => limpiarFormulario()

const mostrarMensaje = (texto, tipo) => {
  mensaje.value = texto
  alertClass.value = tipo === 'success' ? 'alert-success' : 'alert-danger'
  setTimeout(() => { mensaje.value = '' }, 3000)
}

onMounted(() => { cargarProductos() })
</script>

<style scoped>
.container { max-width: 800px; margin: 20px auto; font-family: sans-serif; }
.card { background: #f9f9f9; padding: 15px; border-radius: 8px; margin-bottom: 20px; border: 1px solid #ddd; }
.form-group { margin-bottom: 12px; }
.form-group label { display: block; margin-bottom: 4px; font-weight: bold; }
.form-group input, .form-group textarea { width: 100%; padding: 6px; box-sizing: border-box; }
.table { width: 100%; border-collapse: collapse; margin-top: 15px; }
.table th, .table td { border: 1px solid #ddd; padding: 8px; text-align: left; }
.table th { background-color: #f2f2f2; }
button { padding: 5px 10px; margin-right: 5px; cursor: pointer; border: none; border-radius: 4px; }
.btn-success { background: #28a745; color: white; }
.btn-warning { background: #ffc107; color: black; }
.btn-danger { background: #dc3545; color: white; }
.btn-secondary { background: #6c757d; color: white; }
.alert { padding: 10px; margin-bottom: 10px; border-radius: 4px; }
.alert-success { background: #d4edda; color: #155724; }
.alert-danger { background: #f8d7da; color: #721c24; }
</style>