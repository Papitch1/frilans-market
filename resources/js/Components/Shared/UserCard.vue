<template>
    <div class="user-card bg-white rounded-xl shadow-lg border border-gray-100 p-6 hover:shadow-xl transition-all duration-300 hover:border-orange-200">
      <div class="flex items-center space-x-4">
        <!-- Аватар -->
        <div class="w-16 h-16 bg-gradient-to-br from-orange-500 to-orange-600 rounded-full flex items-center justify-center shadow-md">
          <span class="text-white font-bold text-xl">
            {{ user.name?.charAt(0)?.toUpperCase() || 'U' }}
          </span>
        </div>

        Информация
        <div class="flex-1 min-w-0">
          <h3 class="font-bold text-gray-900 text-lg truncate">{{ user.name }}</h3>
          <p class="text-orange-600 font-medium text-sm capitalize">{{ user.role }}</p>

          <div v-if="user.rating" class="flex items-center mt-2">
            <div class="flex text-yellow-400">
              <span v-for="n in 5" :key="n" class="text-sm">
                {{ n <= Math.round(user.rating) ? '★' : '☆' }}
              </span>
            </div>
            <span class="text-sm text-gray-600 ml-2 font-medium">{{ user.rating.toFixed(1) }}</span>
          </div>

          <div v-if="user.completed_projects" class="mt-2 text-sm text-gray-600">
            Завершено проектов: <span class="font-semibold">{{ user.completed_projects }}</span>
          </div>
        </div>
      </div>
    </div>
  </template>

  <script setup>
  defineProps({
    user: {
      type: Object,
      required: true
    }
  })
  </script>
