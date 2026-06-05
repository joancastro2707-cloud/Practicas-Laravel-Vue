import Echo from 'laravel-echo'
import Pusher from 'pusher-js'

window.Pusher = Pusher

const echo = new Echo({
  broadcaster: 'reverb',
  key: 'mi-key', // Reemplaza por el valor de tu REVERB_APP_KEY del .env
  wsHost: '127.0.0.1',
  wsPort: 8080,
  wssPort: 8080,
  forceTLS: false,
  enabledTransports: ['ws'],
  authEndpoint: 'http://127.0.0.1:8000/api/broadcasting/auth', // Tu URL de la API de Laravel
  auth: {
    headers: {
      Authorization: `Bearer ${localStorage.getItem('token')}`,
      Accept: 'application/json'
    }
  }
})

export default echo