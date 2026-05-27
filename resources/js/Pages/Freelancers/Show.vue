<template>
    <AppLayout>
        <div class="cyber-profile">
            <!-- Шапка профиля -->
            <div class="profile-header" :style="backgroundStyle">
                <div class="header-overlay"></div>
                <div class="container">
                    <div class="header-content">
                        <div class="profile-main">
                            <div class="avatar-container">
                                <img
                                    :src="freelancer.avatar || '/images/default-avatar.jpg'"
                                    :alt="freelancer.name"
                                    class="profile-avatar"
                                />
                                <div class="avatar-badge" v-if="freelancer.is_online">
                                    <span class="badge-dot"></span>
                                    ОНЛАЙН
                                </div>
                            </div>

                            <div class="profile-info">
                                <h1 class="profile-name">{{ freelancer.name }}</h1>
                                <p class="profile-title">{{ freelancer.bio_short || 'Профессиональный фрилансер' }}</p>

                                <div class="profile-rating">
                                    <div class="rating-stars">
                                        <span
                                            v-for="star in 5"
                                            :key="star"
                                            class="rating-star"
                                            :class="{ 'filled': star <= Math.round(freelancer.rating) }"
                                        >
                                            ★
                                        </span>
                                    </div>
                                    <div class="rating-details">
                                        <span class="rating-number">{{ Number(freelancer.rating || 0).toFixed(1) }}</span>
                                        <span class="reviews-count">({{ reviews?.data?.length || 0 }} отзывов)</span>
                                        <span class="verified-badge" v-if="freelancer.is_verified">✓ Проверен</span>
                                    </div>
                                </div>

                                <div class="profile-meta">
                                    <div class="meta-item">
                                        <span class="meta-icon">📍</span>
                                        <span class="meta-text">{{ freelancer.location || 'Не указано' }}</span>
                                    </div>
                                    <div class="meta-item">
                                        <span class="meta-icon">⏱️</span>
                                        <span class="meta-text">Ответ в течение {{ freelancer.response_time || '24' }}ч</span>
                                    </div>
                                    <div class="meta-item">
                                        <span class="meta-icon">💼</span>
                                        <span class="meta-text">На платформе с {{ freelancer.joined_at }}</span>
                                    </div>
                                </div>
                            </div>

                            <!-- <div class="profile-actions">
                                <button
                                    v-if="$page.props.auth.user?.isClient"
                                    @click="startConversation"
                                    class="cyber-btn cyber-btn-primary action-btn"
                                >
                                    НАПИСАТЬ
                                </button>

                                <button
                                    v-if="$page.props.auth.user?.isClient"
                                    @click="showProjectModal = true"
                                    class="cyber-btn cyber-btn-outline action-btn"
                                >
                                    ПРЕДЛОЖИТЬ ПРОЕКТ
                                </button>

                                <button
                                    v-if="!$page.props.auth.user"
                                    @click="router.visit(route('login'))"
                                    class="cyber-btn cyber-btn-outline action-btn"
                                >
                                    <span class="btn-icon">🔒</span>
                                    ВОЙТИ ДЛЯ СВЯЗИ
                                </button>

                                <div class="hourly-rate">
                                    <div class="rate-label">СТАВКА В ЧАС</div>
                                    <div class="rate-value">{{ formatPrice(freelancer.hourly_rate || 0) }} ₽</div>
                                </div>
                            </div> -->
                        </div>
                    </div>
                </div>
            </div>

            <div class="container">
                <div class="profile-content">
                    <!-- Левая колонка -->
                    <div class="content-left">
                        <div class="profile-section">
                            <div class="section-header">
                                <h2 class="section-title">ОБО МНЕ</h2>
                                <div class="section-line"></div>
                            </div>
                            <div class="bio-content">
                                <p>{{ freelancer.bio || 'Информация не указана' }}</p>
                            </div>
                        </div>

                        <div class="profile-section">
                            <div class="section-header">
                                <h2 class="section-title">НАВЫКИ И ТЕХНОЛОГИИ</h2>
                                <div class="section-line"></div>
                            </div>
                            <div class="skills-grid">
                                <div
                                    v-for="skill in freelancer.skills_display"
                                    :key="skill"
                                    class="skill-item"
                                >
                                    <div class="skill-name">{{ skill }}</div>
                                    <div class="skill-level">
                                        <div class="level-bar">
                                            <div class="level-fill" :style="{ width: getSkillLevel(skill) }"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Правая колонка -->
                    <div class="content-right">
                        <div class="stats-card">
                            <div class="stats-header">
                                <h3>СТАТИСТИКА</h3>
                            </div>
                            <div class="stats-body">
                                <div class="stat-row">
                                    <div class="stat-label">Выполнено проектов</div>
                                    <div class="stat-value">{{ stats.completedProjects || 0 }}</div>
                                </div>
                                <div class="stat-row">
                                    <div class="stat-label">Процент успеха</div>
                                    <div class="stat-value">{{ stats.successRate || 0 }}%</div>
                                </div>
                                <div class="stat-row">
                                    <div class="stat-label">Время выполнения</div>
                                    <div class="stat-value">{{ stats.avgDeliveryTime || 0 }} дней</div>
                                </div>
                                <div class="stat-row">
                                    <div class="stat-label">Повторные заказы</div>
                                    <div class="stat-value">{{ stats.repeatClients || 0 }}%</div>
                                </div>
                                <div class="stat-row">
                                    <div class="stat-label">Пунктуальность</div>
                                    <div class="stat-value">{{ stats.punctuality || 0 }}%</div>
                                </div>
                                <div class="stat-row">
                                    <div class="stat-label">Качество связи</div>
                                    <div class="stat-value">{{ stats.communication || 0 }}/5</div>
                                </div>
                            </div>
                        </div>

                        <div class="languages-card">
                            <div class="languages-header">
                                <h3>ЯЗЫКИ</h3>
                            </div>
                            <div class="languages-list">
                                <div class="language-item">
                                    <span class="lang-name">Русский</span>
                                    <span class="lang-level">Родной</span>
                                </div>
                                <div class="language-item">
                                    <span class="lang-name">Английский</span>
                                    <span class="lang-level">{{ freelancer.english_level || 'Средний' }}</span>
                                </div>
                            </div>
                        </div>

                        <!-- ===== ФОРМА ОТЗЫВА (всегда видна для теста) ===== -->
                        <div class="review-form-card">
                            <div class="review-form-header">
                                <h3>✍️ ОСТАВИТЬ ОТЗЫВ</h3>
                            </div>
                            <div class="review-form-body">
                                <div class="form-group">
                                    <label class="form-label">ВАША ОЦЕНКА</label>
                                    <div class="rating-input">
                                        <button
                                            v-for="star in 5"
                                            :key="star"
                                            type="button"
                                            @click="selectedRating = star"
                                            class="rating-star-btn"
                                            :class="{ 'active': star <= selectedRating }"
                                        >
                                            ★
                                        </button>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="form-label">ТЕКСТ ОТЗЫВА</label>
                                    <textarea
                                        v-model="reviewComment"
                                        class="cyber-textarea"
                                        rows="4"
                                        placeholder="Расскажите о вашем опыте работы с этим фрилансером..."
                                    ></textarea>
                                </div>

                                <div class="form-group" v-if="userProjects.length">
                                    <label class="form-label">ВЫБЕРИТЕ ПРОЕКТ</label>
                                    <select v-model="selectedProjectId" class="cyber-select">
                                        <option :value="null">-- Не привязывать к проекту --</option>
                                        <option v-for="project in userProjects" :key="project.id" :value="project.id">
                                            {{ project.title }}
                                        </option>
                                    </select>
                                </div>

                                <div class="review-form-actions">
                                    <button
                                        @click="submitReview"
                                        :disabled="isSubmitting"
                                        class="cyber-btn cyber-btn-primary submit-review-btn"
                                    >
                                        {{ isSubmitting ? 'ОТПРАВКА...' : 'ОТПРАВИТЬ ОТЗЫВ' }}
                                    </button>
                                </div>

                                <!-- Сообщение об ошибке -->
                                <div v-if="errorMessage" class="error-message">
                                    {{ errorMessage }}
                                </div>

                                <!-- Сообщение об успехе -->
                                <div v-if="successMessage" class="success-message">
                                    {{ successMessage }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Список отзывов -->
                <div class="reviews-section">
                    <div class="section-header">
                        <h2 class="section-title">ОТЗЫВЫ КЛИЕНТОВ</h2>
                        <div class="section-line"></div>
                    </div>

                    <div v-if="reviews.data && reviews.data.length" class="reviews-grid">
                        <div v-for="review in reviews.data" :key="review.id" class="review-card">
                            <div class="review-header">
                                <div class="reviewer">
                                    <img
                                        :src="review.author?.avatar || '/images/default-avatar.jpg'"
                                        :alt="review.author?.name"
                                        class="reviewer-avatar"
                                    />
                                    <div class="reviewer-info">
                                        <div class="reviewer-name">{{ review.author?.name }}</div>
                                        <div class="review-date">{{ formatDate(review.created_at) }}</div>
                                    </div>
                                </div>
                                <div class="review-rating">
                                    <span v-for="star in 5" :key="star" class="review-star" :class="{ 'filled': star <= review.rating }">★</span>
                                </div>
                            </div>
                            <div class="review-content">
                                <p>{{ review.comment }}</p>
                            </div>
                        </div>
                    </div>
                    <div v-else class="empty-reviews">
                        <div class="empty-icon">💬</div>
                        <h3>ПОКА НЕТ ОТЗЫВОВ</h3>
                        <p>Будьте первым, кто оставит отзыв</p>
                    </div>
                </div>
            </div>

            <!-- Модальное окно предложения проекта -->
            <div v-if="showProjectModal" class="cyber-modal-overlay" @click.self="showProjectModal = false">
                <div class="cyber-modal">
                    <div class="modal-header">
                        <h3>ПРЕДЛОЖИТЬ ПРОЕКТ</h3>
                        <button @click="showProjectModal = false" class="modal-close">×</button>
                    </div>
                    <div class="modal-body">
                        <form @submit.prevent="submitProject">
                            <div class="form-group">
                                <label class="form-label">Название проекта</label>
                                <input v-model="projectForm.title" type="text" class="cyber-input" required />
                            </div>
                            <div class="form-group">
                                <label class="form-label">Описание</label>
                                <textarea v-model="projectForm.description" class="cyber-textarea" rows="4" required></textarea>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Бюджет (₽)</label>
                                <input v-model="projectForm.budget" type="number" class="cyber-input" required />
                            </div>
                            <div class="form-group">
                                <label class="form-label">Срок выполнения (дней)</label>
                                <input v-model="projectForm.deadline" type="number" class="cyber-input" required />
                            </div>
                            <div class="modal-actions">
                                <button type="button" @click="showProjectModal = false" class="cyber-btn cyber-btn-outline">
                                    ОТМЕНА
                                </button>
                                <button type="submit" class="cyber-btn cyber-btn-primary">
                                    ОТПРАВИТЬ ПРЕДЛОЖЕНИЕ
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue';
import { router, Link } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';

const props = defineProps({
    freelancer: Object,
    reviews: Object,
    stats: Object,
    background: Object,
    projects: Array
});

const showProjectModal = ref(false);
const isSubmitting = ref(false);
const errorMessage = ref('');
const successMessage = ref('');

// Форма отзыва
const selectedRating = ref(5);
const reviewComment = ref('');
const selectedProjectId = ref(null);

// Проекты пользователя (завершенные)
const userProjects = ref(props.projects || []);

const projectForm = ref({
    title: '',
    description: '',
    budget: '',
    deadline: ''
});

const portfolio = ref([]);
const certificates = ref([]);

// Фон профиля
const backgroundStyle = computed(() => ({
    backgroundImage: `url(${props.background?.image || '/images/freelancer-bg.jpg'})`,
    backgroundSize: 'cover',
    backgroundPosition: 'center',
    position: 'relative'
}));

const formatPrice = (price) => {
    return new Intl.NumberFormat('ru-RU').format(price);
};

const formatDate = (dateString) => {
    if (!dateString) return '';
    const date = new Date(dateString);
    return date.toLocaleDateString('ru-RU', {
        year: 'numeric',
        month: 'long',
        day: 'numeric'
    });
};

const getSkillLevel = (skill) => {
    const levels = {
        'Vue.js': '90%',
        'Laravel': '85%',
        'JavaScript': '95%',
        'PHP': '80%',
        'CSS': '75%',
        'HTML': '90%'
    };
    return levels[skill] || '70%';
};

// ===== ОТПРАВКА ОТЗЫВА =====
const submitReview = async () => {
    // Очищаем предыдущие сообщения
    errorMessage.value = '';
    successMessage.value = '';

    // Валидация
    if (!reviewComment.value.trim()) {
        errorMessage.value = 'Пожалуйста, напишите текст отзыва';
        return;
    }

    if (reviewComment.value.trim().length < 10) {
        errorMessage.value = 'Текст отзыва должен быть не менее 10 символов';
        return;
    }

    if (selectedRating.value < 1 || selectedRating.value > 5) {
        errorMessage.value = 'Пожалуйста, выберите оценку от 1 до 5';
        return;
    }

    isSubmitting.value = true;

    const formData = {
        rating: selectedRating.value,
        comment: reviewComment.value.trim(),
        // target_user_id: props.freelancer.id,
        // project_id: selectedProjectId.value
    };

    console.log('Отправка отзыва:', formData);

    try {
        router.post(route('freelancers.reviews.store', props.freelancer.id), formData, {
            preserveScroll: true,
            onSuccess: (page) => {
                console.log('Отзыв успешно отправлен', page);
                isSubmitting.value = false;
                successMessage.value = 'Отзыв успешно отправлен! Спасибо!';

                // Очищаем форму
                reviewComment.value = '';
                selectedRating.value = 5;
                selectedProjectId.value = null;

                // Обновляем список отзывов
                router.reload({ only: ['reviews'] });

                // Скрываем сообщение через 3 секунды
                setTimeout(() => {
                    successMessage.value = '';
                }, 3000);
            },
            onError: (errors) => {
                console.error('Ошибка при отправке отзыва:', errors);
                isSubmitting.value = false;

                if (errors && typeof errors === 'object') {
                    const firstError = Object.values(errors)[0];
                    errorMessage.value = Array.isArray(firstError) ? firstError[0] : firstError;
                } else {
                    errorMessage.value = 'Произошла ошибка при отправке отзыва';
                }
            }
        });
    } catch (err) {
        console.error('Исключение:', err);
        isSubmitting.value = false;
        errorMessage.value = 'Произошла неизвестная ошибка';
    }
};

const startConversation = () => {
    if (!$page.props.auth?.user) {
        router.visit(route('login'));
        return;
    }
    router.post(route('conversation.start', props.freelancer.id));
};

const submitProject = () => {
    router.post(route('projects.offer', props.freelancer.id), projectForm.value, {
        onSuccess: () => {
            showProjectModal.value = false;
            projectForm.value = { title: '', description: '', budget: '', deadline: '' };
        },
        onError: (errors) => {
            console.error(errors);
        }
    });
};
</script>

<style scoped>
.cyber-profile {
    background: var(--dark-bg, #070E17);
    color: var(--primary, #73DEE2);
    min-height: 100vh;
    font-family: 'Rajdhani', sans-serif;
}

/* Шапка профиля */
.profile-header {
    background-size: cover;
    background-position: center;
    padding: 4rem 0;
    position: relative;
}

.header-overlay {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: linear-gradient(
        rgba(7, 14, 23, 0.9),
        rgba(7, 14, 23, 0.7)
    );
}

.profile-main {
    position: relative;
    z-index: 2;
    display: grid;
    grid-template-columns: auto 1fr auto;
    gap: 3rem;
    align-items: flex-start;
}

@media (max-width: 992px) {
    .profile-main {
        grid-template-columns: 1fr;
        gap: 2rem;
        text-align: center;
    }
}

/* Аватар */
.avatar-container {
    position: relative;
    flex-shrink: 0;
}

.profile-avatar {
    width: 150px;
    height: 150px;
    border-radius: 50%;
    border: 3px solid var(--primary, #73DEE2);
    object-fit: cover;
    box-shadow: 0 0 30px rgba(115, 222, 226, 0.5);
}

.avatar-badge {
    position: absolute;
    bottom: 10px;
    right: 10px;
    background: var(--accent, #A54241);
    color: #fff;
    padding: 0.25rem 0.75rem;
    border-radius: 20px;
    font-size: 0.75rem;
    display: flex;
    align-items: center;
    gap: 0.25rem;
}

.badge-dot {
    width: 6px;
    height: 6px;
    background: #28a745;
    border-radius: 50%;
    animation: pulse 2s infinite;
}

@keyframes pulse {
    0%, 100% { opacity: 1; }
    50% { opacity: 0.5; }
}

/* Информация профиля */
.profile-info {
    flex: 1;
}

.profile-name {
    font-family: 'Orbitron', sans-serif;
    font-size: 2.5rem;
    color: var(--primary, #73DEE2);
    margin-bottom: 0.5rem;
    text-shadow: 0 0 15px rgba(115, 222, 226, 0.5);
}

.profile-title {
    color: var(--accent, #A54241);
    font-size: 1.125rem;
    font-weight: 600;
    margin-bottom: 1.5rem;
    text-transform: uppercase;
    letter-spacing: 1px;
}

.profile-rating {
    margin-bottom: 1.5rem;
}

.rating-stars {
    display: flex;
    gap: 0.25rem;
    margin-bottom: 0.5rem;
}

.rating-star {
    color: #6c757d;
    font-size: 1.25rem;
}

.rating-star.filled {
    color: #ffc107;
    text-shadow: 0 0 8px rgba(255, 193, 7, 0.8);
}

.rating-details {
    display: flex;
    align-items: center;
    gap: 1rem;
}

.rating-number {
    font-size: 1.5rem;
    font-weight: 600;
    color: var(--primary, #73DEE2);
}

.reviews-count {
    color: var(--primary, #73DEE2);
    opacity: 0.8;
}

.verified-badge {
    background: rgba(40, 167, 69, 0.2);
    color: #28a745;
    padding: 0.25rem 0.75rem;
    border-radius: 4px;
    font-size: 0.75rem;
    border: 1px solid #28a745;
}

.profile-meta {
    display: flex;
    flex-wrap: wrap;
    gap: 1.5rem;
    margin-top: 1rem;
}

.meta-item {
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.meta-icon {
    font-size: 1.25rem;
}

.meta-text {
    color: var(--primary, #73DEE2);
    opacity: 0.9;
}

/* Действия профиля */
.profile-actions {
    display: flex;
    flex-direction: column;
    gap: 1rem;
    min-width: 200px;
}

.action-btn {
    width: 100%;
    justify-content: center;
}

.hourly-rate {
    text-align: center;
    padding: 1rem;
    background: rgba(7, 14, 23, 0.5);
    border: 1px solid var(--primary, #73DEE2);
    border-radius: 8px;
    margin-top: 1rem;
}

.rate-label {
    color: var(--primary, #73DEE2);
    opacity: 0.7;
    font-size: 0.75rem;
    text-transform: uppercase;
    letter-spacing: 1px;
    margin-bottom: 0.25rem;
}

.rate-value {
    font-family: 'Orbitron', sans-serif;
    font-size: 1.5rem;
    color: var(--accent, #A54241);
    font-weight: 600;
}

/* Основной контент */
.profile-content {
    display: grid;
    grid-template-columns: 2fr 1fr;
    gap: 3rem;
    margin: 3rem 0;
}

@media (max-width: 992px) {
    .profile-content {
        grid-template-columns: 1fr;
    }
}

/* Секции */
.profile-section {
    margin-bottom: 3rem;
    padding: 2rem;
    background: rgba(7, 14, 23, 0.5);
    border: 2px solid var(--primary, #73DEE2);
    border-radius: 10px;
    position: relative;
    overflow: hidden;
}

.profile-section::before {
    content: '';
    position: absolute;
    top: 2px;
    left: 2px;
    right: 2px;
    bottom: 2px;
    border: 1px solid var(--accent, #A54241);
    border-radius: 8px;
    pointer-events: none;
    opacity: 0.7;
}

.section-header {
    margin-bottom: 2rem;
    position: relative;
}

.section-title {
    font-family: 'Orbitron', sans-serif;
    font-size: 1.5rem;
    color: var(--primary, #73DEE2);
    text-transform: uppercase;
    letter-spacing: 1px;
    margin-bottom: 0.5rem;
}

.section-line {
    height: 3px;
    background: linear-gradient(90deg, var(--primary, #73DEE2), var(--accent, #A54241));
    width: 100px;
}

/* Биография */
.bio-content {
    color: var(--primary, #73DEE2);
    line-height: 1.6;
    font-size: 1.1rem;
}

/* Навыки */
.skills-grid {
    display: grid;
    gap: 1rem;
}

.skill-item {
    display: grid;
    grid-template-columns: 1fr 2fr;
    gap: 1rem;
    align-items: center;
}

.skill-name {
    color: var(--primary, #73DEE2);
    font-weight: 600;
}

.skill-level {
    display: flex;
    align-items: center;
    gap: 1rem;
}

.level-bar {
    flex: 1;
    height: 8px;
    background: rgba(115, 222, 226, 0.1);
    border-radius: 4px;
    overflow: hidden;
    border: 1px solid var(--primary, #73DEE2);
}

.level-fill {
    height: 100%;
    background: linear-gradient(90deg, var(--primary, #73DEE2), var(--accent, #A54241));
    border-radius: 3px;
    position: relative;
}

.level-fill::after {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: linear-gradient(90deg,
        transparent,
        rgba(255, 255, 255, 0.4),
        transparent);
    animation: scan 2s infinite linear;
}

/* Портфолио */
.portfolio-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
    gap: 1rem;
}

.portfolio-item {
    position: relative;
    aspect-ratio: 4/3;
    border-radius: 8px;
    overflow: hidden;
    border: 2px solid var(--primary, #73DEE2);
}

.portfolio-image {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.3s ease;
}

.portfolio-item:hover .portfolio-image {
    transform: scale(1.1);
}

.portfolio-overlay {
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    padding: 1rem;
    background: linear-gradient(transparent, rgba(7, 14, 23, 0.9));
    opacity: 0;
    transition: opacity 0.3s ease;
}

.portfolio-item:hover .portfolio-overlay {
    opacity: 1;
}

.portfolio-title {
    color: var(--primary, #73DEE2);
    font-size: 0.9rem;
    margin-bottom: 0.25rem;
}

.portfolio-desc {
    color: var(--primary, #73DEE2);
    font-size: 0.75rem;
    opacity: 0.8;
}

.empty-portfolio {
    text-align: center;
    padding: 3rem;
    color: var(--primary, #73DEE2);
    border: 2px dashed var(--primary, #73DEE2);
    border-radius: 10px;
}

.empty-portfolio .empty-icon {
    font-size: 3rem;
    margin-bottom: 1rem;
    opacity: 0.7;
}

/* Правая колонка (карточки) */
.content-right > * {
    margin-bottom: 2rem;
}

.stats-card,
.certificates-card,
.languages-card {
    background: rgba(7, 14, 23, 0.5);
    border: 2px solid var(--primary, #73DEE2);
    border-radius: 10px;
    overflow: hidden;
}

.stats-header,
.certificates-header,
.languages-header {
    background: rgba(115, 222, 226, 0.1);
    padding: 1rem 1.5rem;
    border-bottom: 1px solid var(--primary, #73DEE2);
}

.stats-header h3,
.certificates-header h3,
.languages-header h3 {
    color: var(--primary, #73DEE2);
    margin: 0;
    font-size: 1.125rem;
    text-transform: uppercase;
    letter-spacing: 1px;
}

.stats-body {
    padding: 1.5rem;
}

.stat-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 0.75rem 0;
    border-bottom: 1px solid rgba(115, 222, 226, 0.1);
}

.stat-row:last-child {
    border-bottom: none;
}

.stat-label {
    color: var(--primary, #73DEE2);
    opacity: 0.9;
}

.stat-value {
    font-family: 'Orbitron', sans-serif;
    color: var(--accent, #A54241);
    font-weight: 600;
}

/* Сертификаты */
.certificates-list {
    padding: 1.5rem;
}

.certificate-item {
    display: flex;
    align-items: center;
    gap: 1rem;
    padding: 0.75rem 0;
    border-bottom: 1px solid rgba(115, 222, 226, 0.1);
}

.certificate-item:last-child {
    border-bottom: none;
}

.cert-icon {
    font-size: 1.5rem;
    flex-shrink: 0;
}

.cert-info {
    flex: 1;
}

.cert-name {
    color: var(--primary, #73DEE2);
    font-weight: 600;
}

.cert-date {
    color: var(--primary, #73DEE2);
    opacity: 0.7;
    font-size: 0.875rem;
}

/* Языки */
.languages-list {
    padding: 1.5rem;
}

.language-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 0.75rem 0;
    border-bottom: 1px solid rgba(115, 222, 226, 0.1);
}

.language-item:last-child {
    border-bottom: none;
}

.lang-name {
    color: var(--primary, #73DEE2);
    font-weight: 600;
}

.lang-level {
    color: var(--accent, #A54241);
    font-size: 0.875rem;
}

/* Отзывы */
.reviews-section {
    margin: 3rem 0;
}

.reviews-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
    gap: 1.5rem;
    margin: 2rem 0;
}

.review-card {
    background: rgba(7, 14, 23, 0.5);
    border: 2px solid var(--primary, #73DEE2);
    border-radius: 10px;
    padding: 1.5rem;
    transition: all 0.3s ease;
}

.review-card:hover {
    transform: translateY(-5px);
    border-color: var(--accent, #A54241);
    box-shadow: 0 10px 25px rgba(165, 66, 65, 0.3);
}

.review-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    margin-bottom: 1rem;
}

.reviewer {
    display: flex;
    align-items: center;
    gap: 1rem;
}

.reviewer-avatar {
    width: 50px;
    height: 50px;
    border-radius: 50%;
    border: 1px solid var(--primary, #73DEE2);
    object-fit: cover;
}

.reviewer-info {
    flex: 1;
}

.reviewer-name {
    color: var(--primary, #73DEE2);
    font-weight: 600;
    margin-bottom: 0.25rem;
}

.review-date {
    color: var(--primary, #73DEE2);
    opacity: 0.7;
    font-size: 0.875rem;
}

.review-rating {
    display: flex;
    gap: 0.125rem;
}

.review-star {
    color: #6c757d;
    font-size: 1rem;
}

.review-star.filled {
    color: #ffc107;
}

.review-content {
    color: var(--primary, #73DEE2);
    line-height: 1.6;
    margin-bottom: 1rem;
}

.review-project {
    font-size: 0.875rem;
    color: var(--primary, #73DEE2);
    opacity: 0.8;
}

.project-link {
    color: var(--accent, #A54241);
    text-decoration: none;
}

.project-link:hover {
    text-decoration: underline;
}

.empty-reviews {
    text-align: center;
    padding: 3rem;
    color: var(--primary, #73DEE2);
    border: 2px dashed var(--primary, #73DEE2);
    border-radius: 10px;
    margin: 2rem 0;
}

.empty-reviews .empty-icon {
    font-size: 3rem;
    margin-bottom: 1rem;
    opacity: 0.7;
}

.empty-reviews h3 {
    color: var(--primary, #73DEE2);
    margin-bottom: 0.5rem;
}

.empty-reviews p {
    color: var(--primary, #73DEE2);
    opacity: 0.8;
}

.reviews-pagination {
    display: flex;
    justify-content: center;
    gap: 0.5rem;
    margin-top: 2rem;
}

/* Модальное окно */
.cyber-modal-overlay {
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(7, 14, 23, 0.95);
    display: flex;
    justify-content: center;
    align-items: center;
    z-index: 9999;
    backdrop-filter: blur(10px);
}

.cyber-modal {
    background: var(--dark-bg, #070E17);
    border: 3px solid var(--primary, #73DEE2);
    border-radius: 15px;
    width: 90%;
    max-width: 500px;
    position: relative;
    overflow: hidden;
}

.cyber-modal::before {
    content: '';
    position: absolute;
    top: 2px;
    left: 2px;
    right: 2px;
    bottom: 2px;
    border: 1px solid var(--accent, #A54241);
    border-radius: 12px;
    pointer-events: none;
    opacity: 0.7;
}

.modal-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 1.5rem;
    border-bottom: 2px solid var(--primary, #73DEE2);
    background: rgba(115, 222, 226, 0.1);
}

.modal-header h3 {
    color: var(--primary, #73DEE2);
    margin: 0;
    font-family: 'Orbitron', sans-serif;
    text-transform: uppercase;
    letter-spacing: 1px;
}

.modal-close {
    background: none;
    border: none;
    color: var(--primary, #73DEE2);
    font-size: 2rem;
    cursor: pointer;
    line-height: 1;
    padding: 0;
    width: 30px;
    height: 30px;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.3s ease;
}

.modal-close:hover {
    color: var(--accent, #A54241);
    transform: scale(1.1);
}

.modal-body {
    padding: 2rem;
}

.form-group {
    margin-bottom: 1.5rem;
}

.form-label {
    display: block;
    color: var(--primary, #73DEE2);
    margin-bottom: 0.5rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    font-size: 0.9rem;
}

.cyber-textarea {
    width: 100%;
    padding: 1rem 1.5rem;
    background: rgba(255, 255, 255, 0.05);
    border: 1px solid var(--primary, #73DEE2);
    border-radius: 6px;
    color: var(--primary, #73DEE2);
    font-family: 'Rajdhani', sans-serif;
    font-size: 1rem;
    outline: none;
    transition: all 0.3s ease;
    resize: vertical;
}

.cyber-textarea:focus {
    border-color: var(--accent, #A54241);
    box-shadow: 0 0 15px rgba(165, 66, 65, 0.5);
}

.modal-actions {
    display: flex;
    gap: 1rem;
    justify-content: flex-end;
    margin-top: 2rem;
}

/* Анимации */
@keyframes scan {
    0% { transform: translateX(-100%); }
    100% { transform: translateX(100%); }
}

/* Адаптивность */
@media (max-width: 768px) {
    .profile-name {
        font-size: 2rem;
    }

    .profile-meta {
        flex-direction: column;
        gap: 0.75rem;
    }

    .reviews-grid {
        grid-template-columns: 1fr;
    }

    .modal-actions {
        flex-direction: column;
    }

    .skills-grid {
        grid-template-columns: 1fr;
    }

    .skill-item {
        grid-template-columns: 1fr;
        gap: 0.5rem;
    }
}

@media (max-width: 480px) {
    .profile-avatar {
        width: 120px;
        height: 120px;
    }

    .profile-name {
        font-size: 1.5rem;
    }

    .cyber-modal {
        width: 95%;
        margin: 1rem;
    }

    .portfolio-grid {
        grid-template-columns: 1fr;
    }
}
</style>
