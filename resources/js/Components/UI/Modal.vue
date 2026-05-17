<template>
    <Transition name="modal">
      <div v-if="show" class="modal-overlay" @click.self="close">
        <div class="modal-container">
          <div class="modal-header">
            <h3 class="modal-title">
              <slot name="title">{{ title }}</slot>
            </h3>
            <button @click="close" class="modal-close">
              &times;
            </button>
          </div>

          <div class="modal-content">
            <slot name="content"></slot>
          </div>

          <div v-if="$slots.footer" class="modal-footer">
            <slot name="footer"></slot>
          </div>
        </div>
      </div>
    </Transition>
  </template>

  <script setup>
  import { onClickOutside } from '@vueuse/core'
  import { ref } from 'vue'

  const props = defineProps({
    show: Boolean,
    title: String,
    closeable: {
      type: Boolean,
      default: true
    }
  })

  const emit = defineEmits(['close'])

  const modalRef = ref(null)

  const close = () => {
    if (props.closeable) {
      emit('close')
    }
  }

  onClickOutside(modalRef, close)
  </script>

  <style scoped>
  .modal-overlay {
    @apply fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center p-4 z-50;
  }

  .modal-container {
    @apply bg-white rounded-lg shadow-xl max-w-md w-full max-h-[90vh] overflow-hidden;
  }

  .modal-header {
    @apply flex items-center justify-between p-6 border-b border-gray-200;
  }

  .modal-title {
    @apply text-lg font-semibold text-gray-900;
  }

  .modal-close {
    @apply text-gray-400 hover:text-gray-600 text-2xl leading-none;
  }

  .modal-content {
    @apply p-6 overflow-y-auto;
  }

  .modal-footer {
    @apply flex justify-end space-x-3 p-6 border-t border-gray-200 bg-gray-50;
  }

  /* Анимации */
  .modal-enter-active,
  .modal-leave-active {
    transition: opacity 0.3s ease;
  }

  .modal-enter-from,
  .modal-leave-to {
    opacity: 0;
  }

  .modal-enter-active .modal-container,
  .modal-leave-active .modal-container {
    transition: transform 0.3s ease;
  }

  .modal-enter-from .modal-container,
  .modal-leave-to .modal-container {
    transform: scale(0.95);
  }
  </style>
