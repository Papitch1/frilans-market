<script setup>
import { Head, Link } from '@inertiajs/vue3'
import Layout from '@/Layouts/AppLayout.vue'
import ReviewCard from '@/Components/ReviewCard.vue'

defineProps({
    reviews: Object,
    user: Object
})

const canModerate = (review) => {
    // Админ или автор отзыва
    return window.user?.is_admin || review.author_id === window.user?.id
}
</script>

<template>
    <Head title="Мои отзывы" />

    <div class="min-h-screen bg-gray-900 py-12">
        <div class="max-w-4xl mx-auto px-4">
            <!-- Заголовок -->
            <div class="mb-8">
                <h1 class="text-3xl font-bold text-white mb-2">Мои отзывы</h1>
                <p class="text-gray-400">Отзывы, которые оставили другие пользователи о вашей работе</p>
            </div>

            <!-- Список отзывов -->
            <div v-if="reviews.data.length > 0" class="space-y-4">
                <ReviewCard
                    v-for="review in reviews.data"
                    :key="review.id"
                    :review="review"
                    :can-moderate="canModerate(review)"
                />
            </div>

            <!-- Пустое состояние -->
            <div v-else class="bg-gray-800/30 rounded-lg p-12 text-center">
                <svg class="w-16 h-16 mx-auto text-gray-600 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z" />
                </svg>
                <p class="text-gray-400 mb-4">У вас пока нет отзывов</p>
                <Link href="/projects" class="text-cyan-400 hover:underline">
                    Перейти к проектам
                </Link>
            </div>

            <!-- Пагинация -->
            <div v-if="reviews.links && reviews.links.length > 3" class="mt-8 flex justify-center">
                <div class="flex gap-2">
                    <Link
                        v-for="link in reviews.links"
                        :key="link.label"
                        :href="link.url || '#'"
                        v-html="link.label"
                        class="px-3 py-2 rounded-lg bg-gray-800 text-gray-300 hover:bg-gray-700 transition-colors"
                        :class="{ 'bg-cyan-600 text-white': link.active }"
                    />
                </div>
            </div>
        </div>
    </div>
</template>
