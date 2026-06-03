import axios from 'axios'
import router from '../router'

axios.defaults.baseURL = 'http://localhost:8000/api'

// Interceptor de Petición: Inyectar Token Bearer
axios.interceptors.request.use(config => {
    const token = localStorage.getItem('token')
    if (token) {
        config.headers.Authorization = `Bearer ${token}`
    }
    return config
}, error => {
    return Promise.reject(error)
})

// Interceptor de Respuesta: Redirigir si expira o falla con 401
axios.interceptors.response.use(
    response => response,
    error => {
        if (error.response?.status === 401) {
            localStorage.removeItem('token')
            localStorage.removeItem('user')
            router.push('/login')
        }
        return Promise.reject(error)
    }
)