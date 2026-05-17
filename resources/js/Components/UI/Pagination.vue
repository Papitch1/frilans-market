<template>
    <nav v-if="links.length > 3" class="pagination">
      <div class="pagination-info">
        Показано с {{ from }} по {{ to }} из {{ total }} записей
      </div>

      <div class="pagination-links">
        <Component
          :is="link.url ? 'Link' : 'span'"
          v-for="(link, index) in links"
          :key="index"
          :href="link.url"
          :class="[
            'pagination-link',
            {
              'pagination-active': link.active,
              'pagination-disabled': !link.url,
              'pagination-ellipsis': isEllipsis(link.label)
            }
          ]"
          v-html="formatLabel(link.label)"
          preserve-scroll
        />
      </div>
    </nav>
  </template>

  <script setup>
  import { Link } from '@inertiajs/vue3'

  const props = defineProps({
    links: {
      type: Array,
      default: () => []
    },
    from: Number,
    to: Number,
    total: Number
  })

  const isEllipsis = (label) => {
    return label.includes('...')
  }

  const formatLabel = (label) => {
    const labels = {
      '&laquo; Previous': '‹',
      'Next &raquo;': '›'
    }
    return labels[label] || label
  }
  </script>

  <style scoped>
  .pagination {
    @apply flex flex-col sm:flex-row items-center justify-between px-4 py-3 bg-white border-t border-gray-200 sm:px-6;
  }

  .pagination-info {
    @apply text-sm text-gray-700 mb-4 sm:mb-0;
  }

  .pagination-links {
    @apply flex items-center space-x-1;
  }

  .pagination-link {
    @apply relative inline-flex items-center px-4 py-2 text-sm font-medium border border-gray-300 bg-white text-gray-500 hover:bg-gray-50;
  }

  .pagination-active {
    @apply z-10 bg-orange-50 border-orange-500 text-orange-600;
  }

  .pagination-disabled {
    @apply bg-gray-100 text-gray-400 cursor-not-allowed;
  }

  .pagination-ellipsis {
    @apply bg-transparent border-none cursor-default;
  }

  .pagination-ellipsis:hover {
    @apply bg-transparent;
  }
  </style>
