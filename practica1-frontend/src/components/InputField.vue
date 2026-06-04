<template>
  <div class="campo-container">
    <label :for="name">{{ label }}</label>
    
    <select v-if="type === 'select'" :id="name" :value="modelValue" @input="$emit('update:modelValue', $event.target.value)" :class="{ 'has-error': error }">
      <slot />
    </select>

    <input v-else :type="type" :id="name" :value="modelValue" @input="$emit('update:modelValue', $event.target.value)" :placeholder="placeholder" :class="{ 'has-error': error }" />

    <span class="error-msg" v-if="error">{{ error }}</span>
  </div>
</template>

<script setup>
defineProps({
  label: { type: String, required: true },
  name: { type: String, required: true },
  modelValue: { type: [String, Number], default: '' },
  type: { type: String, default: 'text' },
  placeholder: { type: String, default: '' },
  error: { type: String, default: '' }
})
defineEmits(['update:modelValue'])
</script>

<style scoped>
.campo-container { display: flex; flex-direction: column; gap: 6px; margin-bottom: 16px; text-align: left; }
.campo-container label { font-size: 0.9rem; font-weight: bold; color: #343a40; }
.campo-container input, .campo-container select { padding: 10px; border: 1px solid #ced4da; border-radius: 4px; font-size: 1rem; transition: border-color 0.2s; }
.campo-container input.has-error, .campo-container select.has-error { border-color: #dc3545; background-color: #fff8f8; }
.error-msg { color: #dc3545; font-size: 0.8rem; font-weight: bold; margin-top: 2px; }
</style>