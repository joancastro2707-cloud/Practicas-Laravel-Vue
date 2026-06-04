<template>
  <div>
    <h2>Gestión de Inventario (CRUD de Productos)</h2>
    <p>Añade, edita o elimina registros directamente conectados a la base de datos de Laravel.</p>
    
    <div v-if="mensaje" :class="['alert', alertClass]">{{ mensaje }}</div>

    <div class="card">
      <h3>{{ editandoId ? '📝 Editar Producto' : '➕ Nuevo Producto' }}</h3>
      <form @submit.prevent="guardarProducto" class="inline-form">
        <input type="text" v-model="form.nombre" placeholder="Nombre" required />
        <input type="text" v-model="form.descripcion" placeholder="Descripción" />
        <input type="number" step="0.01" v-model="form.precio" placeholder="Precio" required />
        <input type="number" v-model="form.stock" placeholder="Stock" required />
        <button type="submit" class="btn-success">{{ editandoId ? 'Actualizar' : 'Guardar' }}</button>
        <button type="button" v-if="editandoId" @click="cancelarEdicion" class="btn-secondary">Cancelar</button>
      </form>
    </div>

    <table class="table">
      <thead>
        <tr>
          <th>ID</th><th>Nombre</th><th>Descripción</th><th>Precio</th><th>Stock</th><th>Acciones</th>
        </tr>
      </thead>
      <tbody>
        <tr v-for="prod in productos" :key="prod.id">
          <td>{{ prod.id }}</td>
          <td><strong>{{ prod.nombre }}</strong></td>
          <td>{{ prod.descripcion }}</td>
          <td>${{ prod.precio }}</td>
          <td>{{ prod.stock }}</td>
          <td>
            <button @click="cargarParaEditar(prod)" class="btn-warning">Editar</button>
            <button @click="eliminar(prod.id)" class="btn-danger">Eliminar</button>
          </td>
        </tr>
      </tbody>
    </table>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import { getProductos, createProducto, updateProducto, deleteProducto } from '../../services/productoService'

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
    mensaje.value = 'Error de autorización al leer API'; alertClass.value = 'alert-danger'
  }
}

const guardarProducto = async () => {
  try {
    if (editandoId.value) {
      await updateProducto(editandoId.value, form.value)
      mostrarMensaje('Producto actualizado', 'success')
    } else {
      await createProducto(form.value)
      mostrarMensaje('Producto creado', 'success')
    }
    limpiarFormulario(); cargarProductos()
  } catch (error) {
    mostrarMensaje('Error al procesar operación', 'error')
  }
}

const cargarParaEditar = (prod) => {
  editandoId.value = prod.id
  form.value = { nombre: prod.nombre, descripcion: prod.descripcion, precio: prod.precio, stock: prod.stock }
}

const eliminar = async (id) => {
  if (confirm('¿Deseas eliminar este registro de inventario?')) {
    try {
      await deleteProducto(id)
      mostrarMensaje('Registro borrado del servidor', 'success')
      cargarProductos()
    } catch (e) { mostrarMensaje('Error al eliminar', 'error') }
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
.card { background: white; padding: 20px; border-radius: 8px; border: 1px solid #eee; margin-bottom: 25px; }
.inline-form { display: flex; gap: 10px; flex-wrap: wrap; }
.inline-form input { padding: 8px; border: 1px solid #ccc; border-radius: 4px; flex-grow: 1; }
.table { width: 100%; border-collapse: collapse; background: white; border-radius: 8px; overflow: hidden; }
.table th, .table td { border: 1px solid #eee; padding: 12px; text-align: left; }
.table th { background: #f4f6f7; }
button { padding: 6px 12px; border: none; border-radius: 4px; font-weight: bold; cursor: pointer; margin-right: 5px; }
.btn-success { background: #2ecc71; color: white; }
.btn-warning { background: #f1c40f; color: black; }
.btn-danger { background: #e74c3c; color: white; }
.btn-secondary { background: #95a5a6; color: white; }
.alert { padding: 12px; margin-bottom: 15px; border-radius: 5px; }
.alert-success { background: #d4edda; color: #155724; }
.alert-danger { background: #f8d7da; color: #721c24; }
</style>