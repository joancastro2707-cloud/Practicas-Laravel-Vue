<template>
  <div class="container">
    <router-link to="/catalogo" class="back-link">← Volver al Catálogo</router-link>
    <h2>Tu Carrito de Compras</h2>

    <div v-if="carrito.items.length === 0" class="empty-cart">
      <p>El carrito está vacío. ¡Explora el catálogo para agregar artículos!</p>
    </div>

    <div v-else>
      <table class="cart-table">
        <thead>
          <tr>
            <th>Producto</th>
            <th>Precio</th>
            <th>Cantidad</th>
            <th>Subtotal</th>
            <th>Acciones</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="item in carrito.items" :key="item.id">
            <td><strong>{{ item.nombre }}</strong></td>
            <td>${{ item.precio.toFixed(2) }}</td>
            <td>
              <div class="quantity-controls">
                <button @click="carrito.cambiarCantidad(item.id, item.cantidad - 1)">-</button>
                <span class="qty">{{ item.cantidad }}</span>
                <button @click="carrito.cambiarCantidad(item.id, item.cantidad + 1)">+</button>
              </div>
            </td>
            <td>${{ (item.precio * item.cantidad).toFixed(2) }}</td>
            <td>
              <button class="btn-delete" @click="carrito.quitar(item.id)">×</button>
            </td>
          </tr>
        </tbody>
      </table>

      <div class="cart-summary">
        <h3>Total General: <span class="total-price">${{ carrito.totalPrecio.toFixed(2) }}</span></h3>
        <div class="summary-actions">
          <button class="btn-clear" @click="confirmarVaciar">Vaciar Carrito</button>
          <button class="btn-checkout" @click="finalizarCompra">Finalizar Compra 🚀</button>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { useCarritoStore } from '../stores/carrito'
import { useRouter } from 'vue-router'

const carrito = useCarritoStore()
const router = useRouter()

const confirmarVaciar = () => {
  if (confirm('¿Estás seguro de que deseas eliminar todos los productos de tu carrito?')) {
    carrito.vaciar()
  }
}

const finalizarCompra = () => {
  alert('¡Compra simulada con éxito! Tu pedido está siendo procesado.')
  carrito.vaciar()
  router.push('/')
}
</script>

<style scoped>
.container { max-width: 800px; margin: 40px auto; font-family: sans-serif; }
.back-link { text-decoration: none; color: #007bff; font-weight: bold; }
.empty-cart { text-align: center; padding: 40px; background: #f8f9fa; border-radius: 8px; margin-top: 20px; color: #6c757d; }
.cart-table { width: 100%; border-collapse: collapse; margin-top: 20px; }
.cart-table th, .cart-table td { padding: 12px; border-bottom: 1px solid #ddd; text-align: left; }
.cart-table th { background: #f1f3f5; }
.quantity-controls { display: flex; align-items: center; gap: 10px; }
.quantity-controls button { width: 28px; height: 28px; border: 1px solid #ccc; background: white; border-radius: 4px; cursor: pointer; font-weight: bold; }
.qty { font-weight: bold; min-width: 20px; text-align: center; }
.btn-delete { background: #dc3545; color: white; border: none; width: 26px; height: 26px; border-radius: 4px; cursor: pointer; font-weight: bold; }
.cart-summary { margin-top: 30px; padding: 20px; background: #f8f9fa; border-radius: 8px; text-align: right; }
.total-price { color: #28a745; font-size: 1.5rem; }
.summary-actions { display: flex; justify-content: flex-end; gap: 15px; margin-top: 15px; }
.btn-clear { background: #6c757d; color: white; border: none; padding: 10px 20px; border-radius: 5px; cursor: pointer; font-weight: bold; }
  .btn-checkout { background: #007bff; color: white; border: none; padding: 10px 20px; border-radius: 5px; cursor: pointer; font-weight: bold; }
.btn-checkout:hover { background: #0056b3; }
</style>