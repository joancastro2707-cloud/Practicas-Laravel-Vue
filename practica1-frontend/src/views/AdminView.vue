<template>
  <div class="admin-container">
    <h2>🛠️ Panel de Administración (Catálogo de Papelería)</h2>

    <!-- Alertas con autocierre -->
    <div v-if="alert.message" :class="['alert', alert.type]">
      {{ alert.message }}
    </div>

    <!-- Formulario de Alta -->
    <div class="card-form">
      <h3>Agregar Nuevo Producto</h3>

      <form @submit.prevent="guardarProducto">

        <div class="form-group">
          <label>Nombre del Artículo:</label>
          <input v-model="form.nombre" type="text" placeholder="Ej. Cuaderno Scribe Italiano" />
        </div>

        <div class="form-group">
          <label>Precio ($):</label>
          <input v-model.number="form.precio" type="number" step="0.01" placeholder="Ej. 24.50" />
        </div>

        <div class="form-group">
          <label>Descripción:</label>
          <textarea v-model="form.descripcion" placeholder="Detalles del artículo..."></textarea>
        </div>

        <!-- 🆕 CATEGORÍA -->
        <div class="form-group">
          <label>Categoría del Artículo:</label>
          <select v-model="form.categoria_id">
            <option value="">Sin categoría asignada</option>
            <option v-for="cat in categorias" :key="cat.id" :value="cat.id">
              {{ cat.nombre }}
            </option>
          </select>
        </div>

        <!-- Imagen -->
        <div class="form-group">
          <label>Imagen del Producto:</label>
          <input type="file" accept="image/*" @change="onImageChange" />

          <div v-if="preview" class="image-preview">
            <p>Vista previa:</p>
            <img :src="preview" alt="Preview" />
          </div>
        </div>

        <!-- 🔐 BOTÓN CON PERMISOS -->
        <button
          type="submit"
          :disabled="loading"
          class="btn-submit"
          v-can="'crear'"
        >
          <span v-if="loading">Guardando artículo... ⏳</span>
          <span v-else>Guardar Producto 💾</span>
        </button>

      </form>
    </div>
  </div>
</template>

<script setup>
import { reactive, ref, onMounted } from 'vue'
import axios from 'axios'

/* =========================
   REACTIVOS
========================= */
const categorias = ref([])

const form = reactive({
  nombre: '',
  precio: '',
  descripcion: '',
  categoria_id: ''
})

const imagen = ref(null)
const preview = ref(null)
const loading = ref(false)
const alert = reactive({ message: '', type: '' })

/* =========================
   CARGAR CATEGORÍAS
========================= */
onMounted(async () => {
  try {
    const res = await axios.get('/categorias')
    categorias.value = res.data.data || res.data
  } catch (error) {
    console.error('Error cargando categorías:', error)
  }
})

/* =========================
   IMAGEN
========================= */
const onImageChange = (e) => {
  const file = e.target.files[0]
  if (!file) return
  imagen.value = file
  preview.value = URL.createObjectURL(file)
}

/* =========================
   ALERTAS
========================= */
const triggerAlert = (msg, type) => {
  alert.message = msg
  alert.type = type
  setTimeout(() => {
    alert.message = ''
  }, 4000)
}

/* =========================
   GUARDAR PRODUCTO
========================= */
const guardarProducto = async () => {

  if (!form.nombre.trim() || !form.precio) {
    triggerAlert('Por favor, rellene los campos obligatorios (Nombre y Precio).', 'error')
    return
  }

  loading.value = true

  const fd = new FormData()
  fd.append('nombre', form.nombre)
  fd.append('precio', form.precio)
  fd.append('descripcion', form.descripcion)
  fd.append('categoria_id', form.categoria_id)

  if (imagen.value) {
    fd.append('imagen', imagen.value)
  }

  try {
    await axios.post('/productos', fd, {
      headers: { 'Content-Type': 'multipart/form-data' }
    })

    triggerAlert('¡Artículo de papelería guardado exitosamente!', 'success')

    // reset form
    form.nombre = ''
    form.precio = ''
    form.descripcion = ''
    form.categoria_id = ''

    imagen.value = null
    preview.value = null

  } catch (error) {
    console.error(error)
    triggerAlert('Hubo un fallo al intentar subir el producto al servidor.', 'error')
  } finally {
    loading.value = false
  }
}
</script>

<style scoped>
.admin-container {
  max-width: 600px;
  margin: 30px auto;
  font-family: sans-serif;
  padding: 0 15px;
}

.card-form {
  background: #fdfdfd;
  border: 1px solid #e3e3e3;
  padding: 25px;
  border-radius: 8px;
  box-shadow: 0 4px 6px rgba(0,0,0,0.05);
}

.form-group {
  margin-bottom: 15px;
  display: flex;
  flex-direction: column;
  gap: 5px;
}

.form-group input,
.form-group textarea,
.form-group select {
  padding: 10px;
  border: 1px solid #ccc;
  border-radius: 4px;
  font-size: 1rem;
}

.image-preview img {
  max-width: 100%;
  max-height: 150px;
  border-radius: 6px;
  margin-top: 5px;
  border: 1px solid #ddd;
}

.btn-submit {
  background: #007bff;
  color: white;
  border: none;
  padding: 12px;
  font-size: 1rem;
  font-weight: bold;
  border-radius: 4px;
  cursor: pointer;
  width: 100%;
}

.btn-submit:disabled {
  background: #a0c4ff;
  cursor: not-allowed;
}

.alert {
  padding: 12px;
  margin-bottom: 15px;
  border-radius: 4px;
  font-weight: bold;
  text-align: center;
}

.alert.success {
  background: #d4edda;
  color: #155724;
  border: 1px solid #c3e6cb;
}

.alert.error {
  background: #f8d7da;
  color: #721c24;
  border: 1px solid #f5c6cb;
}
</style>