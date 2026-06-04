<template>
  <div class="admin-container">
    <h2>Gestión de Inventario (Papelería)</h2>

    <form @submit.prevent="onSubmit" class="formulario-card" enctype="multipart/form-data">

      <!-- Nombre -->
      <InputField
        label="Nombre del Artículo:"
        name="nombre"
        v-model="nombre"
        :error="errors.nombre || erroresServidor.nombre?.[0]"
        placeholder="Ej. Cuaderno Profesional Scribe"
      />

      <!-- Precio -->
      <InputField
        label="Precio Unitario ($):"
        name="precio"
        type="number"
        v-model="precio"
        :error="errors.precio || erroresServidor.precio?.[0]"
        placeholder="0.00"
      />

      <!-- Stock -->
      <InputField
        label="Stock en Almacén:"
        name="stock"
        type="number"
        v-model="stock"
        :error="errors.stock || erroresServidor.stock?.[0]"
        placeholder="0"
      />

      <!-- Categoría -->
      <InputField
        label="Categoría del Artículo:"
        name="categoria_id"
        type="select"
        v-model="categoria_id"
        :error="erroresServidor.categoria_id?.[0]"
      >
        <option value="">Sin categoría asignada</option>
        <option v-for="cat in categorias" :key="cat.id" :value="cat.id">
          {{ cat.nombre }}
        </option>
      </InputField>

      <!-- Descripción -->
      <div class="campo-container">
        <label>Descripción Breve:</label>
        <textarea
          v-model="descripcion"
          placeholder="Detalles del producto..."
          :class="{ 'has-error': errors.descripcion }"
        ></textarea>

        <span class="error-msg" v-if="errors.descripcion">
          {{ errors.descripcion }}
        </span>
      </div>

      <!-- Imagen -->
      <div class="campo-container">
        <label>Fotografía del Producto:</label>
        <input type="file" @change="manejarImagen" accept="image/*" />

        <span class="error-msg" v-if="erroresServidor.imagen">
          {{ erroresServidor.imagen[0] }}
        </span>
      </div>

      <!-- BOTÓN -->
      <button type="submit" class="btn-submit">
        Guardar Artículo 💾
      </button>

    </form>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import { useForm, useField } from 'vee-validate'
import axios from 'axios'

import { productoSchema } from '../schemas/productoSchema'
import InputField from '../components/InputField.vue'

/* =========================
   ESTADO
========================= */
const categorias = ref([])
const erroresServidor = ref({})
const archivoImagen = ref(null)

/* =========================
   VEEVALIDATE
========================= */
const { handleSubmit, errors, resetForm } = useForm({
  validationSchema: productoSchema
})

const { value: nombre } = useField('nombre')
const { value: precio } = useField('precio')
const { value: stock } = useField('stock')
const { value: descripcion } = useField('descripcion')
const { value: categoria_id } = useField('categoria_id')

/* =========================
   CATEGORÍAS
========================= */
onMounted(async () => {
  try {
    const res = await axios.get('/categorias')
    categorias.value = res.data.data || res.data
  } catch (err) {
    console.error(err)
  }
})

/* =========================
   IMAGEN
========================= */
const manejarImagen = (e) => {
  archivoImagen.value = e.target.files[0]
}

/* =========================
   SUBMIT
========================= */
const onSubmit = handleSubmit(async (values) => {

  erroresServidor.value = {}

  const fd = new FormData()

  fd.append('nombre', values.nombre)
  fd.append('precio', values.precio)
  fd.append('stock', values.stock)
  fd.append('descripcion', values.descripcion || '')

  if (values.categoria_id) {
    fd.append('categoria_id', values.categoria_id)
  }

  if (archivoImagen.value) {
    fd.append('imagen', archivoImagen.value)
  }

  try {
    await axios.post('/productos', fd)

    alert('¡Artículo guardado e indexado con éxito!')

    resetForm()
    archivoImagen.value = null

  } catch (err) {
    if (err.response?.status === 422) {
      erroresServidor.value = err.response.data.errors
    } else {
      console.error(err)
    }
  }
})
</script>

<style scoped>
.admin-container {
  max-width: 600px;
  margin: 40px auto;
  font-family: sans-serif;
  text-align: center;
}

.formulario-card {
  background: #ffffff;
  padding: 30px;
  border-radius: 8px;
  box-shadow: 0 4px 12px rgba(0,0,0,0.1);
  border: 1px solid #e9ecef;
}

textarea {
  padding: 10px;
  border: 1px solid #ced4da;
  border-radius: 4px;
  font-size: 1rem;
  min-height: 80px;
  resize: vertical;
}

textarea.has-error {
  border-color: #dc3545;
  background-color: #fff8f8;
}

.btn-submit {
  background: #007bff;
  color: white;
  border: none;
  padding: 12px;
  width: 100%;
  border-radius: 4px;
  font-size: 1.1rem;
  font-weight: bold;
  cursor: pointer;
  margin-top: 15px;
  transition: background 0.2s;
}

.btn-submit:hover {
  background: #0056b3;
}

.error-msg {
  color: #dc3545;
  font-size: 0.8rem;
  font-weight: bold;
  text-align: left;
  margin-top: 2px;
}

.campo-container {
  display: flex;
  flex-direction: column;
  gap: 6px;
  margin-bottom: 16px;
  text-align: left;
}

.campo-container label {
  font-size: 0.9rem;
  font-weight: bold;
  color: #343a40;
}
</style>