<template>
  <div class="main-layout">
    <!-- 🔔 Notificaciones en tiempo real -->
    <AdminNotificaciones />

    <!-- 📄 Vistas de la aplicación -->
    <router-view />
  </div>
</template>

<script setup>
import AdminNotificaciones from '@/components/AdminNotificaciones.vue'
</script>

<style>
.main-layout {
  font-family: sans-serif;
  padding: 10px;
}

.auth-box {
  max-width: 400px;
  margin: 50px auto;
  padding: 25px;
  border: 1px solid #ddd;
  border-radius: 8px;
  background: #fafafa;
}

.form-group {
  margin-bottom: 15px;
}

.form-group label {
  display: block;
  margin-bottom: 5px;
  font-weight: bold;
}

.form-group input {
  width: 100%;
  padding: 8px;
  box-sizing: border-box;
  border: 1px solid #ccc;
  border-radius: 4px;
}

button {
  padding: 8px 15px;
  cursor: pointer;
  border: none;
  border-radius: 4px;
  font-weight: bold;
}

button:disabled {
  background: #ccc;
  cursor: not-allowed;
}

.btn-primary {
  background: #007bff;
  color: white;
}

.btn-success {
  background: #28a745;
  color: white;
}

.btn-danger {
  background: #dc3545;
  color: white;
}

.alert-danger {
  background: #f8d7da;
  color: #721c24;
  padding: 10px;
  border-radius: 4px;
  margin-bottom: 15px;
  border: 1px solid #f5c6cb;
}

p {
  text-align: center;
  margin-top: 15px;
}
</style>