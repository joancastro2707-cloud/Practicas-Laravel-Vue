import { defineStore } from 'pinia'
import axios from 'axios'

export const useAuthStore = defineStore('auth', {
    state: () => ({
        user: JSON.parse(localStorage.getItem('user')) || null,
        token: localStorage.getItem('token') || null,

        // 🔐 permisos iniciales
        permisos: {
            crear: false,
            editar: false,
            eliminar: false
        }
    }),

    getters: {
        isAuthenticated: (state) => !!state.token,
    },

    actions: {
        // 👤 centraliza datos de usuario + permisos
        setUserData(data) {
            this.user = data
            this.permisos = data.permisos || {
                crear: false,
                editar: false,
                eliminar: false
            }

            localStorage.setItem('user', JSON.stringify(data))
        },

        async login(credentials) {
            const res = await axios.post('/login', credentials)

            this.token = res.data.token
            this.setUserData(res.data.user)

            localStorage.setItem('token', res.data.token)
        },

        async register(data) {
            const res = await axios.post('/register', data)

            this.token = res.data.token
            this.setUserData(res.data.user)

            localStorage.setItem('token', res.data.token)
        },

        async logout() {
            try {
                await axios.post('/logout')
            } catch (e) {
                // ignorar errores del backend
            } finally {
                this.token = null
                this.user = null
                this.permisos = {
                    crear: false,
                    editar: false,
                    eliminar: false
                }

                localStorage.removeItem('token')
                localStorage.removeItem('user')
            }
        }
    }
})