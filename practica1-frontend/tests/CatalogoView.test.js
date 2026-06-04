import { mount, flushPromises } from '@vue/test-utils'
import { describe, it, expect, vi } from 'vitest'
import { createTestingPinia } from '@pinia/testing' 
import axios from 'axios'
import CatalogoView from '../src/views/CatalogoView.vue'

vi.mock('axios')

vi.mock('vue-router', () => ({
  useRoute: () => ({
    params: {},
    query: {}
  }),
  useRouter: () => ({
    push: vi.fn(),
    replace: vi.fn()
  })
}))

describe('CatalogoView.vue', () => {
  it('hace una petición HTTP y renderiza la lista de artículos', async () => {
    // Agregamos la estructura completa con el objeto meta que exige tu paginación
    axios.get.mockResolvedValue({
      data: {
        data: [
          { id: 1, nombre: 'Caja de Colores Prismacolor', precio: 180.00, stock: 5 }
        ],
        meta: {
          current_page: 1,
          last_page: 1,
          per_page: 10,
          total: 1
        }
      }
    })

    const wrapper = mount(CatalogoView, {
      global: {
        plugins: [
          createTestingPinia({
            stubActions: false, 
          })
        ],
        stubs: ['router-link'], 
        directives: {
          can: () => {} 
        }
      }
    })

    await flushPromises() 

    expect(axios.get).toHaveBeenCalled()
    expect(wrapper.text()).toContain('Caja de Colores Prismacolor')
  })
})