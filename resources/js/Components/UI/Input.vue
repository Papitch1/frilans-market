<template>
    <div class="input-group">
      <label v-if="label" :for="id" class="input-label">
        {{ label }}
        <span v-if="required" class="text-red-500">*</span>
      </label>

      <input
        :id="id"
        :type="type"
        :value="modelValue"
        :placeholder="placeholder"
        :required="required"
        :disabled="disabled"
        :class="[
          'input-field',
          { 'input-error': error, 'input-disabled': disabled }
        ]"
        @input="$emit('update:modelValue', $event.target.value)"
        @blur="$emit('blur', $event)"
      />

      <div v-if="error" class="input-error-message">
        {{ error }}
      </div>

      <div v-if="hint" class="input-hint">
        {{ hint }}
      </div>
    </div>
  </template>

  <script setup>
  defineProps({
    id: String,
    type: {
      type: String,
      default: 'text'
    },
    modelValue: [String, Number],
    label: String,
    placeholder: String,
    required: Boolean,
    disabled: Boolean,
    error: String,
    hint: String
  })

  defineEmits(['update:modelValue', 'blur'])
  </script>

  <style scoped>
  .input-group {
    @apply mb-4;
  }

  .input-label {
    @apply block text-sm font-medium text-gray-700 mb-1;
  }

  .input-field {
    @apply block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-orange-500 focus:border-orange-500;
  }

  .input-error {
    @apply border-red-500 focus:ring-red-500 focus:border-red-500;
  }

  .input-disabled {
    @apply bg-gray-100 cursor-not-allowed;
  }

  .input-error-message {
    @apply mt-1 text-sm text-red-600;
  }

  .input-hint {
    @apply mt-1 text-sm text-gray-500;
  }
  </style>
