<!-- resources/js/Components/ReviewForm.vue -->
<script setup>
import { ref } from 'vue'
import { router } from '@inertiajs/vue3'
import RatingStars from './RatingStars.vue'

const props = defineProps({
    project: Object,
    userType: {
        type: String, // 'client' or 'freelancer'
        required: true
    }
})

const emit = defineEmits(['success'])

const form = ref({
    rating: 5,
    comment: ''
})

const loading = ref(false)
const errors = ref({})

const submit = () => {
    loading.value = true
    errors.value = {}

    router.post(`/projects/${props.project.id}/reviews`, {
        rating: form.value.rating,
        comment: form.value.comment
    }, {
        preserveScroll: true,
        onSuccess: () => {
            form.value.comment = ''
            form.value.rating = 5
            loading.value = false
            emit('success')
        },
        onError: (err) => {
            errors.value = err
            loading.value = false
        }
    })
}
</script>

<template>
    <div class="bg-gray-800/30 rounded-lg p-6 border border-gray-700">
        <h3 class="text-xl font-bold text-white mb-4">
            {{ userType === 'client' ? 'Оценить работу фрилансера' : 'Оценить заказчика' }}
        </h3>

        <form @submit.prevent="submit">
            <!-- Рейтинг -->
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-300 mb-2">
                    Ваша оценка
                </label>
                <RatingStars
                    v-model:rating="form.rating"
                    :readonly="false"
                    size="lg"
                />
                <p v-if="errors.rating" class="text-red-400 text-sm mt-1">{{ errors.rating }}</p>
            </div>

            <!-- Текст отзыва -->
            <div class="mb-4">
                <label for="comment" class="block text-sm font-medium text-gray-300 mb-2">
                    Ваш отзыв
                </label>
                <textarea
                    id="comment"
                    v-model="form.comment"
                    rows="4"
                    class="w-full px-4 py-2 bg-gray-900 border border-gray-700 rounded-lg text-white focus:border-cyan-500 focus:outline-none"
                    placeholder="Расскажите о вашем опыте работы..."
                ></textarea>
                <p v-if="errors.comment" class="text-red-400 text-sm mt-1">{{ errors.comment }}</p>
            </div>

            <!-- Кнопка отправки -->
            <button
                type="submit"
                :disabled="loading"
                class="w-full bg-gradient-to-r from-cyan-500 to-blue-500 text-white py-2 rounded-lg font-semibold hover:opacity-90 transition-opacity disabled:opacity-50"
            >
                {{ loading ? 'Отправка...' : 'Оставить отзыв' }}
            </button>
        </form>
    </div>
</template>
