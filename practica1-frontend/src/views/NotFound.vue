<template>
  <div class="text-center container">
    <h1 class="err-title">404</h1>
    <h2>Página No Encontrada</h2>
    <p>La ruta que intentas visitar no existe o fue movida de lugar.</p>
    <router-link to="/" class="btn-home">Regresar a la Página de Inicio</router-link>
  </div>
</template>

<style scoped>
.container { max-width: 500px; margin: 100px auto; font-family: sans-serif; text-align: center; }
.err-title { font-size: 6rem; margin: 0; color: #dc3545; }
.btn-home { display: inline-block; margin-top: 20px; background: #007bff; color: white; text-decoration: none; padding: 10px 20px; border-radius: 5px; font-weight: bold; }
</style>