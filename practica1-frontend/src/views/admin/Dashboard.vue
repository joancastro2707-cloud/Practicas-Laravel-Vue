<template>
  <div>
    <h2>Resumen del Dashboard</h2>
    <p>Bienvenido al Panel de Control de Administración. Desde aquí puedes vigilar las métricas de tu sistema.</p>
    
    <div class="metrics-grid">
      <div class="metric-card">
        <h4>Sesión Activa</h4>
        <p class="val">Token Seguro</p>
      </div>
      <div class="metric-card">
        <h4>Estatus de API</h4>
        <p class="val exitoso">Sanctum OK</p>
      </div>
    </div>
  </div>
</template>

<style scoped>
.metrics-grid { display: flex; gap: 20px; margin-top: 20px; }
.metric-card { background: white; border: 1px solid #ddd; padding: 20px; border-radius: 8px; width: 200px; box-shadow: 0 2px 4px rgba(0,0,0,0.02); }
.metric-card h4 { margin: 0; color: #7f8c8d; }
.val { font-size: 1.3rem; font-weight: bold; margin-top: 10px; color: #2c3e50; }
.exitoso { color: #27ae60; }
</style>