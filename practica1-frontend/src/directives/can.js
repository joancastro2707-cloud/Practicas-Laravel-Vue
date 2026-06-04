// src/directives/can.js
import { useAuthStore } from '../stores/auth'

export const vCan = {
  mounted(el, binding) {
    const auth = useAuthStore()
    const permiso = binding.value // Guarda la cadena, por ejemplo 'crear' o 'eliminar'

    // Si el rol cargado en la tienda no contiene este permiso válido, destruye o remueve el elemento de la vista
    if (!auth.permisos || !auth.permisos[permiso]) {
      el.style.display = 'none'
    }
  }
}