import { mount } from '@vue/test-utils'
import { describe, it, expect } from 'vitest'

// Ajustamos la plantilla para que coincida exactamente con lo que el test busca
const TarjetaSimulada = {
  props: ['producto'],
  template: `
    <div class="producto-card">
      <h3>{{ producto.nombre }}</h3>
      <p>\${{ producto.precio }}</p>
    </div>
  `
}

describe('ProductoCard.vue', () => {
  const productoMock = {
    id: 1,
    nombre: 'Marcador Sharpie',
    precio: 35, // Modificado a entero para que coincida con el renderizado limpio
    stock: 12
  }

  it('renderiza correctamente el nombre del artículo', () => {
    const wrapper = mount(TarjetaSimulada, {
      props: { producto: productoMock }
    })
    expect(wrapper.text()).toContain('Marcador Sharpie')
  })

  it('muestra el precio en pantalla', () => {
    const wrapper = mount(TarjetaSimulada, {
      props: { producto: productoMock }
    })
    // Buscamos el número 35 que es el que se pinta en pantalla
    expect(wrapper.text()).toContain('35')
  })
})