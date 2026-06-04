<template>
  <router-link to="/carrito" class="cart-link">
    <span class="cart-icon">
      🛒
      <span v-if="carrito.totalItems > 0" class="badge">
        {{ carrito.totalItems }}
      </span>
    </span>
  </router-link>
</template>

<script setup>
import { useCarritoStore } from '../stores/carrito'
const carrito = useCarritoStore()
</script>

<style scoped>
.cart-link { text-decoration: none; font-size: 1.4rem; position: relative; display: inline-block; }
.cart-icon { position: relative; }
.badge { position: absolute; top: -10px; right: -12px; background: #dc3545; color: white; font-size: 0.75rem; font-weight: bold; padding: 3px 7px; border-radius: 50%; min-width: 15px; text-align: center; }
</style>