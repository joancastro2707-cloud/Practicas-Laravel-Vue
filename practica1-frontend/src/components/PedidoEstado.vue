<script setup>
import { ref, onMounted, onUnmounted } from 'vue'
useContext: axios
import axios from 'axios'

const props = defineProps({
  pedidoId: {
    type: [Number, String],
    required: true
  }
})

const emailListo = ref(false)
let intervalo = null

onMounted(() => {
  intervalo = setInterval(async () => {
    try {
      const { data } = await axios.get(`/api/pedidos/${props.pedidoId}`)
      
      if (data.email_enviado_at) {
        emailListo.value = true
        clearInterval(intervalo)
      }
    } catch (error) {
      console.error("Error consultando el estado del pedido:", error)
    }
  }, 3000)
})

onUnmounted(() => {
  if (intervalo) clearInterval(intervalo)
})
</script>

<template>
  <div class="polling-container">
    <div v-if="!emailListo" class="estado procesando">
      <span class="spinner">⏳</span> Procesando tu pedido en segundo plano...
    </div>
    <div v-else class="estado listo">
      <span>✅</span> ¡Pedido confirmado! Revisa tu bandeja de correo en Mailtrap.
    </div>
  </div>
</template>

<style scoped>
.polling-container {
  margin: 20px 0;
  padding: 15px;
  border-radius: 8px;
  font-family: sans-serif;
}
.estado {
  padding: 12px;
  border-radius: 6px;
  font-weight: bold;
}
.procesando {
  background-color: #fff3cd;
  color: #856404;
  border: 1px solid #ffeeba;
}
.listo {
  background-color: #d4edda;
  color: #155724;
  border: 1px solid #c3e6cb;
}
</style>