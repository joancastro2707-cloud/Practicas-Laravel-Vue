import { defineStore } from 'pinia'

export const useCarritoStore = defineStore('carrito', {
  state: () => ({
    items: JSON.parse(localStorage.getItem('carrito') || '[]')
  }),
  
  getters: {
    totalItems: (state) => state.items.reduce((sum, item) => sum + item.cantidad, 0),
    totalPrecio: (state) => state.items.reduce((sum, item) => sum + (item.precio * item.cantidad), 0),
    cantidadDeProducto: (state) => (id) => {
      const item = state.items.find(i => i.id === id)
      return item ? item.cantidad : 0
    }
  },
  
  actions: {
    agregar(producto) {
      const existe = this.items.find(item => item.id === producto.id)
      if (existe) {
        existe.cantidad++
      } else {
        this.items.push({
          id: producto.id,
          nombre: producto.nombre,
          precio: parseFloat(producto.precio),
          cantidad: 1
        })
      }
      // 💾 Guardamos en localStorage inmediatamente al agregar
      localStorage.setItem('carrito', JSON.stringify(this.items))
    },
    
    quitar(id) {
      this.items = this.items.filter(item => item.id !== id)
      localStorage.setItem('carrito', JSON.stringify(this.items))
    },
    
    cambiarCantidad(id, cantidad) {
      const item = this.items.find(item => item.id === id)
      if (item) {
        item.cantidad = cantidad
        if (item.cantidad <= 0) {
          this.quitar(id)
        } else {
          localStorage.setItem('carrito', JSON.stringify(this.items))
        }
      }
    },
    
    vaciar() {
      this.items = []
      localStorage.removeItem('carrito')
    }
  }
})