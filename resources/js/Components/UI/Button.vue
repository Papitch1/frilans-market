<template>
    <button
      :type="type"
      :disabled="disabled || loading"
      :class="[
        'btn',
        `btn-${variant}`,
        `btn-${size}`,
        { 'btn-loading': loading, 'btn-disabled': disabled }
      ]"
      @click="$emit('click', $event)"
    >
      <span v-if="loading" class="btn-spinner"></span>
      <slot v-if="!loading"></slot>
      <span v-else>{{ loadingText }}</span>
    </button>
  </template>

  <script setup>
  defineProps({
    type: {
      type: String,
      default: 'button'
    },
    variant: {
      type: String,
      default: 'primary',
      validator: (value) => ['primary', 'secondary', 'danger', 'warning', 'success'].includes(value)
    },
    size: {
      type: String,
      default: 'md',
      validator: (value) => ['sm', 'md', 'lg'].includes(value)
    },
    disabled: Boolean,
    loading: Boolean,
    loadingText: {
      type: String,
      default: 'Загрузка...'
    }
  })

  defineEmits(['click'])
  </script>

  <style scoped>
  .btn {
    @apply inline-flex items-center justify-center px-4 py-2 border border-transparent text-sm font-medium rounded-md transition-colors duration-200 focus:outline-none focus:ring-2 focus:ring-offset-2;
  }

  .btn-primary {
    @apply bg-orange-500 hover:bg-orange-600 text-white focus:ring-orange-500;
  }

  .btn-secondary {
    @apply bg-gray-300 hover:bg-gray-400 text-gray-800 focus:ring-gray-500;
  }

  .btn-danger {
    @apply bg-red-500 hover:bg-red-600 text-white focus:ring-red-500;
  }

  .btn-sm {
    @apply px-3 py-1 text-xs;
  }

  .btn-lg {
    @apply px-6 py-3 text-base;
  }

  .btn-loading {
    @apply opacity-70 cursor-not-allowed;
  }

  .btn-disabled {
    @apply opacity-50 cursor-not-allowed;
  }

  .btn-spinner {
    @apply animate-spin mr-2 h-4 w-4 border-2 border-white border-t-transparent rounded-full;
  }
  </style>
