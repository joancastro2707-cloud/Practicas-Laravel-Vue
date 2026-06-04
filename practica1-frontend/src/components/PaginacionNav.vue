<template>
  <div class="paginacion-wrapper">

    <!-- 🆕 BADGE DE ROL (opcional pero recomendado) -->
    <div class="rol-info" v-if="authStore.user">
      Permisos: <strong>{{ authStore.user.rol }}</strong>
    </div>

    <!-- PAGINACIÓN -->
    <div class="paginacion-nav" v-if="props.meta.last_page > 1">
      <button :disabled="props.meta.current_page === 1" @click="cambiar(1)">
        « Primera
      </button>

      <button :disabled="props.meta.current_page === 1" @click="cambiar(props.meta.current_page - 1)">
        ‹ Ant
      </button>

      <span class="info-paginas">
        Página {{ props.meta.current_page }} de {{ props.meta.last_page }}
      </span>

      <button :disabled="props.meta.current_page === props.meta.last_page" @click="cambiar(props.meta.current_page + 1)">
        Sig ›
      </button>

      <button :disabled="props.meta.current_page === props.meta.last_page" @click="cambiar(props.meta.last_page)">
        Última »
      </button>
    </div>

  </div>
</template>

<script setup>
import { useAuthStore } from '../stores/auth' // 👈 IMPORTANTE

const authStore = useAuthStore()

const props = defineProps({
  meta: { type: Object, required: true }
})

const emit = defineEmits(['cambio-pagina'])

const cambiar = (numPagina) => {
  if (numPagina >= 1 && numPagina <= props.meta.last_page) {
    emit('cambio-pagina', numPagina)
  }
}
</script>

<style scoped>
.paginacion-wrapper {
  display: flex;
  flex-direction: column;
  align-items: center;
  gap: 10px;
}

/* 🆕 badge de rol */
.rol-info {
  font-size: 0.85rem;
  padding: 6px 10px;
  border-radius: 6px;
  background: #f1f3f5;
  color: #495057;
  font-weight: bold;
}

.paginacion-nav {
  display: flex;
  justify-content: center;
  align-items: center;
  gap: 10px;
  margin-top: 10px;
}

.paginacion-nav button {
  padding: 8px 12px;
  border: 1px solid #ced4da;
  background: white;
  cursor: pointer;
  border-radius: 4px;
  font-weight: bold;
}

.paginacion-nav button:disabled {
  background: #e9ecef;
  cursor: not-allowed;
  color: #adb5bd;
}

.info-paginas {
  font-size: 0.9rem;
  font-weight: bold;
  color: #495057;
}
</style>