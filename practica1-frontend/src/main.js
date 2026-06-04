import { createApp } from 'vue'
import { createPinia } from 'pinia'
import App from './App.vue'
import router from './router'
import './plugins/axios'
import { vCan } from './directives/can' // 🔐 directiva de permisos

const app = createApp(App)

app.use(createPinia())
app.use(router)

// 🌐 Registro global de la directiva de permisos
app.directive('can', vCan)

app.mount('#app')