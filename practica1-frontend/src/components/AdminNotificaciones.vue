<script setup>
import { ref, onMounted, onUnmounted } from 'vue'
import echo from '@/plugins/echo'

const pedidosNuevos = ref([])
const alertasStock  = ref([])

onMounted(() => {
  console.log("Conectando al canal en tiempo real...")
  
  echo.private('admin-panel')
    .listen('NuevoPedidoRecibido', (e) => {
      console.log("¡Pedido recibido en vivo!", e)
      pedidosNuevos.value.unshift(e)
      // Auto-eliminar el toast flotante después de 10 segundos
      setTimeout(() => {
        pedidosNuevos.value.pop()
      }, 10000)
    })
    .listen('StockBajoAlerta', (e) => {
      console.log("¡Alerta de stock bajo en vivo!", e)
      // Evitar duplicados en la lista de alertas visuales
      if (!alertasStock.value.some(item => item.producto_id === e.producto_id)) {
        alertasStock.value.unshift(e)
      }
    })
})

onUnmounted(() => {
  console.log("Saliendo del canal admin-panel...")
  echo.leave('admin-panel')
})
</script>

<template>
  <div class="contenedor-notificaciones">
    <div class="zona-toasts">
      <TransitionGroup name="toast">
        <div v-for="p in pedidosNuevos" :key="p.id" class="toast-pedido">
          🛒 <b>¡Nuevo pedido #{{ p.id }}!</b><br>
          Cliente: {{ p.cliente }} <br>
          Total: ${{ p.total }}
        </div>
      </TransitionGroup>
    </div>

    <div v-if="alertasStock.length > 0" class="panel-stock-critico">
      <h4>⚠️ ALERTAS DE STOCK CRÍTICO</h4>
      <div v-for="a in alertasStock" :key="a.producto_id" class="alerta-stock">
        ¡El producto <strong>{{ a.nombre }}</strong> tiene solo <strong>{{ a.stock_actual }}</strong> unidades!
      </div>
    </div>
  </div>
</template>

<style scoped>
.contenedor-notificaciones {
  position: fixed;
  top: 20px;
  right: 20px;
  z-index: 9999;
  width: 320px;
  font-family: sans-serif;
}
.zona-toasts {
  margin-bottom: 15px;
}
.toast-pedido {
  background: #28a745;
  color: white;
  padding: 15px;
  border-radius: 8px;
  margin-bottom: 10px;
  box-shadow: 0 4px 12px rgba(0,0,0,0.15);
}
.panel-stock-critico {
  background: #fff3cd;
  border: 1px solid #ffeeba;
  color: #856404;
  padding: 15px;
  border-radius: 8px;
}
.alerta-stock {
  border-bottom: 1px solid #eee;
  padding: 8px 0;
  font-size: 0.9rem;
}

/* Animaciones del TransitionGroup */
.toast-enter-active, .toast-leave-active {
  transition: all 0.5s ease;
}
.toast-enter-from {
  opacity: 0;
  transform: translateX(50px);
}
.toast-leave-to {
  opacity: 0;
  transform: translateY(-20px);
}
</style>