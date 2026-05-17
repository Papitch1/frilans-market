<!-- resources/js/Components/ReviewCard.vue -->
<script setup>
import { router } from '@inertiajs/vue3'
import RatingStars from './RatingStars.vue'

const props = defineProps({
    review: Object,
    canModerate: {
        type: Boolean,
        default: false
    }
})

const deleteReview = () => {
    if (confirm('Вы уверены, что хотите удалить этот отзыв?')) {
        router.delete(`/reviews/${props.review.id}`, {
            preserveScroll: true
        })
    }
}

const formatDate = (date) => {
    return new Date(date).toLocaleDateString('ru-RU', {
        year: 'numeric',
        month: 'long',
        day: 'numeric'
    })
}
</script>

<template>
    <div class="bg-gray-800/50 rounded-lg p-6 border border-gray-700">
        <!-- Шапка отзыва -->
        <div class="flex items-start justify-between mb-4">
            <div class="flex items-center gap-3">
                <!-- Аватар автора -->
                <img
                    :src="review.author.avatar || '/default-avatar.png'"
                    :alt="review.author.name"
                    class="w-10 h-10 rounded-full object-cover"
                >
                <div>
                    <h4 class="font-semibold text-white">{{ review.author.name }}</h4>
                    <p class="text-sm text-gray-400">{{ formatDate(review.created_at) }}</p>
                </div>
            </div>

            <!-- Рейтинг -->
            <RatingStars :rating="review.rating" :readonly="true" size="sm" />
        </div>

        <!-- Текст отзыва -->
        <p class="text-gray-300 mb-4">{{ review.comment }}</p>

        <!-- Проект -->
        <div class="text-sm text-gray-400">
            Проект:
            <Link :href="`/projects/${review.project.id}`" class="text-cyan-400 hover:underline">
                {{ review.project.title }}
            </Link>
        </div>

        <!-- Кнопка удаления (для автора или админа) -->
        <button
            v-if="canModerate"
            @click="deleteReview"
            class="mt-4 text-red-400 hover:text-red-300 text-sm transition-colors"
        >
            Удалить отзыв
        </button>
    </div>
</template>
