import axios from 'axios'

// Lee la versión desde las variables de entorno de Vite o usa 'v1' por defecto
const API_VERSION = import.meta.env.VITE_API_VERSION || 'v1'

const api = axios.create({
  baseURL: `${import.meta.env.VITE_API_URL || 'http://127.0.0.1:8000'}/api/${API_VERSION}`,
})

// Interceptor para inyectar de forma automática el Token de Sanctum
api.interceptors.request.use(config => {
  const token = localStorage.getItem('token')
  if (token) {
    config.headers.Authorization = `Bearer ${token}`
  }
  return config
})

export default api