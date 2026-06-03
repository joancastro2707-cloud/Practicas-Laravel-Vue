import { defineStore } from 'pinia'
import axios from 'axios'

export const useAuthStore = defineStore('auth', {
    state: () => ({
        user: JSON.parse(localStorage.getItem('user')) || null,
        token: localStorage.getItem('token') || null,
    }),
    getters: {
        isAuthenticated: (state) => !!state.token,
    },
    actions: {
        async login(credentials) {
            const res = await axios.post('/login', credentials)
            this.token = res.data.token
            this.user = res.data.user
            localStorage.setItem('token', res.data.token)
            localStorage.setItem('user', JSON.stringify(res.data.user))
        },
        async register(data) {
            const res = await axios.post('/register', data)
            this.token = res.data.token
            this.user = res.data.user
            localStorage.setItem('token', res.data.token)
            localStorage.setItem('user', JSON.stringify(res.data.user))
        },
        async logout() {
            try {
                await axios.post('/logout')
            } catch (e) {
                // Forzar limpieza aunque falle el token en servidor
            } finally {
                this.token = null
                this.user = null
                localStorage.removeItem('token')
                localStorage.removeItem('user')
            }
        }
    }
})