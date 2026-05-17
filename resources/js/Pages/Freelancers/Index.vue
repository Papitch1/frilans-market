<template>
    <AppLayout>
        <div class="cyber-freelancers">
            <!-- Герой-секция -->
            <div class="cyber-hero" :style="backgroundStyle">
                <div class="hero-overlay"></div>
                <div class="container">
                    <div class="hero-content">
                        <h1 class="cyber-title">НАЙДИ СВОЕГО ФРИЛАНСЕРА</h1>
                        <p class="cyber-subtitle">ЛУЧШИЕ СПЕЦИАЛИСТЫ ДЛЯ ВАШЕГО ПРОЕКТА</p>

                        <!-- Поиск и фильтры -->
                        <div class="search-container">
                            <div class="search-box">
                                <input
                                    type="text"
                                    v-model="search"
                                    @keyup.enter="applyFilters"
                                    placeholder="Поиск по навыкам или имени..."
                                    class="cyber-input"
                                />
                                <button @click="applyFilters" class="cyber-btn cyber-btn-search">
                                    ПОИСК
                                </button>
                            </div>

                            <div class="filters">
                                <select v-model="sortBy" @change="applyFilters" class="cyber-select">
                                    <option value="rating_desc">По рейтингу (высокий)</option>
                                    <option value="rating_asc">По рейтингу (низкий)</option>
                                    <option value="projects_desc">По количеству проектов</option>
                                    <option value="newest">Сначала новые</option>
                                </select>

                                <select v-model="categoryFilter" @change="applyFilters" class="cyber-select">
                                    <option value="">Все категории</option>
                                    <option v-for="category in $page.props.categories" :key="category.id" :value="category.id">
                                        {{ category.name }}
                                    </option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="container">
                <!-- Статистика платформы -->
                <div class="platform-stats">
                    <div class="stat-item">
                        <div class="stat-number">{{ totalFreelancers }}</div>
                        <div class="stat-label">ФРИЛАНСЕРОВ</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-number">{{ avgRating }}</div>
                        <div class="stat-label">СРЕДНИЙ РЕЙТИНГ</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-number">{{ totalProjects }}</div>
                        <div class="stat-label">ВЫПОЛНЕНЫХ ПРОЕКТОВ</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-number">{{ successRate }}%</div>
                        <div class="stat-label">УСПЕШНЫХ ПРОЕКТОВ</div>
                    </div>
                </div>

                <!-- Сетка фрилансеров -->
                <div v-if="hasFreelancers" class="cyber-grid">
                    <div
                        v-for="freelancer in freelancers.data"
                        :key="freelancer.id"
                        class="cyber-card freelancer-card"
                    >
                        <!-- Верхняя часть карточки -->
                        <div class="card-header">
                            <div class="freelancer-avatar">
                                <img
                                    :src="freelancer.avatar || '/images/default-avatar.jpg'"
                                    :alt="freelancer.name"
                                    class="avatar-img"
                                    @error="handleImageError"
                                />
                                <div class="online-status" :class="{ 'online': freelancer.is_online }"></div>
                            </div>

                            <div class="freelancer-info">
                                <h3 class="freelancer-name">
                                    <Link :href="route('freelancers.show', freelancer.id)" class="name-link">
                                        {{ freelancer.name || 'Без имени' }}
                                    </Link>
                                </h3>
                                <p class="freelancer-title">{{ freelancer.bio_short || 'Фрилансер' }}</p>

                                <div class="rating-container">
                                    <div class="stars">
                                        <span
                                            v-for="star in 5"
                                            :key="star"
                                            class="star"
                                            :class="{ 'filled': star <= safeRound(freelancer.rating) }"
                                        >
                                            ★
                                        </span>
                                    </div>
                                    <span class="rating-number">{{ safeToFixed(freelancer.rating, 1) }}</span>
                                    <span class="reviews-count">({{ freelancer.reviews_count || 0 }})</span>
                                </div>
                            </div>
                        </div>

                        <!-- Навыки -->
                        <div class="skills-section">
                            <div class="section-title">НАВЫКИ</div>
                            <div class="skills-list">
                                <span
                                    v-for="skill in getSkills(freelancer)"
                                    :key="skill"
                                    class="skill-tag"
                                >
                                    {{ skill }}
                                </span>
                                <span v-if="!getSkills(freelancer).length" class="no-skills">
                                    Навыки не указаны
                                </span>
                            </div>
                        </div>

                        <!-- Статистика -->
                        <div class="stats-section">
                            <div class="stat">
                                <div class="stat-icon">💼</div>
                                <div class="stat-content">
                                    <div class="stat-number">{{ freelancer.completed_projects || 0 }}</div>
                                    <div class="stat-label">ПРОЕКТОВ</div>
                                </div>
                            </div>
                            <div class="stat">
                                <div class="stat-icon">🎯</div>
                                <div class="stat-content">
                                    <div class="stat-number">{{ safeNumber(freelancer.success_rate) }}%</div>
                                    <div class="stat-label">УСПЕХА</div>
                                </div>
                            </div>
                            <div class="stat">
                                <div class="stat-icon">💰</div>
                                <div class="stat-content">
                                    <div class="stat-number">{{ formatPrice(freelancer.hourly_rate || 0) }}/ч</div>
                                    <div class="stat-label">СТАВКА</div>
                                </div>
                            </div>
                        </div>

                        <!-- Кнопки действий -->
                        <div class="card-actions">
                            <Link
                                :href="route('freelancers.show', freelancer.id)"
                                class="cyber-btn cyber-btn-primary"
                            >
                                ПРОСМОТР
                            </Link>

                        </div>
                    </div>
                </div>

                <!-- Пустое состояние -->
                <div v-else class="cyber-empty-state">
                    <div class="empty-icon">🔍</div>
                    <h3>ФРИЛАНСЕРЫ НЕ НАЙДЕНЫ</h3>
                    <p>Попробуйте изменить параметры поиска</p>
                    <button @click="resetFilters" class="cyber-btn cyber-btn-primary">
                        СБРОСИТЬ ФИЛЬТРЫ
                    </button>
                </div>

                <!-- Пагинация (ИСПРАВЛЕННАЯ ВЕРСИЯ) -->
                <div v-if="hasFreelancers && hasPagination" class="cyber-pagination">
                    <template v-for="(link, index) in paginationLinks" :key="index">
                        <!-- Для активных ссылок -->
                        <Link
                            v-if="link.url"
                            :href="link.url"
                            :class="{
                                'pagination-link': true,
                                'active': link.active || false
                            }"
                            v-html="link.label"
                        />
                        <!-- Для неактивных ссылок (например, "Previous" на первой странице) -->
                        <span
                            v-else
                            :class="{
                                'pagination-link': true,
                                'disabled': true
                            }"
                            v-html="link.label"
                        />
                    </template>
                </div>
            </div>
        </div>
    </AppLayout>
</template>

<script setup>
import { ref, computed } from 'vue';
import { router, Link, usePage } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';

const props = defineProps({
    freelancers: Object,
    background: Object,
    categories: Array,
    filters: Object
});

const search = ref(props.filters?.search || '');
const sortBy = ref(props.filters?.sort || 'rating_desc');
const categoryFilter = ref(props.filters?.category || '');

// ========== ВСПОМОГАТЕЛЬНЫЕ ФУНКЦИИ ==========
const safeToFixed = (value, digits = 1) => {
    if (value === null || value === undefined || value === '') return '0.0';
    const num = Number(value);
    return isNaN(num) ? '0.0' : num.toFixed(digits);
};

const safeRound = (value) => {
    if (value === null || value === undefined || value === '') return 0;
    const num = Number(value);
    return isNaN(num) ? 0 : Math.round(num);
};

const safeNumber = (value) => {
    if (value === null || value === undefined || value === '') return 0;
    const num = Number(value);
    return isNaN(num) ? 0 : num;
};

const getSkills = (freelancer) => {
    if (!freelancer) return [];

    if (Array.isArray(freelancer.skills_display)) {
        return freelancer.skills_display;
    }
    if (Array.isArray(freelancer.skills)) {
        return freelancer.skills.map(s => s.name || s);
    }
    if (typeof freelancer.skills === 'string') {
        return freelancer.skills.split(',').map(s => s.trim()).filter(Boolean);
    }

    return [];
};

const handleImageError = (event) => {
    event.target.src = '/images/default-avatar.jpg';
};

// ========== COMPUTED СВОЙСТВА ==========
const backgroundStyle = computed(() => ({
    backgroundImage: `url(${props.background?.image || '/images/freelancers-bg.jpg'})`,
    position: 'relative'
}));

const hasFreelancers = computed(() => {
    return props.freelancers?.data?.length > 0;
});

const paginationLinks = computed(() => {
    return props.freelancers?.links || [];
});

const hasPagination = computed(() => {
    return paginationLinks.value.length > 1;
});

const totalFreelancers = computed(() => props.freelancers?.total || 0);

const avgRating = computed(() => {
    if (!hasFreelancers.value) return '0.0';
    const total = props.freelancers.data.reduce((sum, f) => sum + safeNumber(f.rating), 0);
    const avg = total / props.freelancers.data.length;
    return isNaN(avg) ? '0.0' : avg.toFixed(1);
});

const totalProjects = computed(() => {
    if (!hasFreelancers.value) return 0;
    return props.freelancers.data.reduce((sum, f) => sum + safeNumber(f.completed_projects), 0);
});

const successRate = computed(() => {
    if (!hasFreelancers.value) return 0;
    const successRates = props.freelancers.data.map(f => safeNumber(f.success_rate));
    const avg = successRates.reduce((a, b) => a + b, 0) / successRates.length;
    return isNaN(avg) ? 0 : Math.round(avg);
});

// ========== МЕТОДЫ ==========
const applyFilters = () => {
    router.get(route('freelancers.index'), {
        search: search.value,
        sort: sortBy.value,
        category: categoryFilter.value
    }, {
        preserveState: true,
        replace: true
    });
};

const resetFilters = () => {
    search.value = '';
    sortBy.value = 'rating_desc';
    categoryFilter.value = '';
    applyFilters();
};

const formatPrice = (price) => {
    const num = safeNumber(price);
    return new Intl.NumberFormat('ru-RU').format(num);
};

const startConversation = (freelancer) => {
    const page = usePage();

    if (!freelancer?.id) {
        console.error('Неверный ID фрилансера');
        return;
    }

    if (!page?.props?.auth?.user) {
        router.visit(route('login'));
        return;
    }

    router.post(route('conversation.start', freelancer.id));
};
</script>

<style scoped>
.cyber-freelancers {
    background: var(--dark-bg, #070E17);
    color: var(--primary, #73DEE2);
    min-height: 100vh;
    font-family: 'Rajdhani', sans-serif;
}

/* Герой секция */
.cyber-hero {
    background-size: cover;
    background-position: center;
    padding: 5rem 0 3rem;
    position: relative;
    overflow: hidden;
}

.hero-overlay {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: var(--background-overlay, linear-gradient(rgba(7, 14, 23, 0.9), rgba(7, 14, 23, 0.7)));
}

.hero-content {
    position: relative;
    z-index: 2;
    text-align: center;
    max-width: 800px;
    margin: 0 auto;
}

.cyber-title {
    font-family: 'Orbitron', sans-serif;
    font-size: 3rem;
    color: var(--primary, #73DEE2);
    margin-bottom: 1rem;
    text-transform: uppercase;
    letter-spacing: 3px;
    text-shadow: 0 0 10px rgba(115, 222, 226, 0.5);
}

.cyber-subtitle {
    color: var(--accent, #A54241);
    font-size: 1.25rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 2px;
    margin-bottom: 3rem;
}

/* Поиск */
.search-container {
    background: rgba(7, 14, 23, 0.8);
    border: 2px solid var(--primary, #73DEE2);
    border-radius: 10px;
    padding: 2rem;
    backdrop-filter: blur(10px);
}

.search-box {
    display: flex;
    gap: 1rem;
    margin-bottom: 1.5rem;
}

.cyber-input {
    flex: 1;
    padding: 1rem 1.5rem;
    background: rgba(255, 255, 255, 0.05);
    border: 1px solid var(--primary, #73DEE2);
    border-radius: 6px;
    color: var(--primary, #73DEE2);
    font-family: 'Rajdhani', sans-serif;
    font-size: 1rem;
    outline: none;
    transition: all 0.3s ease;
}

.cyber-input:focus {
    border-color: var(--accent, #A54241);
    box-shadow: 0 0 15px rgba(165, 66, 65, 0.5);
}

.cyber-btn-search {
    background: var(--accent, #A54241);
    color: #fff;
    border: none;
}

.cyber-btn-search:hover {
    background: var(--primary, #73DEE2);
    transform: translateY(-2px);
}

.filters {
    display: flex;
    gap: 1rem;
    justify-content: center;
}

.cyber-select {
    padding: 0.75rem 1.5rem;
    background: rgba(7, 14, 23, 0.8);
    border: 1px solid var(--primary, #73DEE2);
    border-radius: 6px;
    color: var(--primary, #73DEE2);
    font-family: 'Rajdhani', sans-serif;
    font-size: 0.9rem;
    cursor: pointer;
    outline: none;
    transition: all 0.3s ease;
}

.cyber-select:focus {
    border-color: var(--accent, #A54241);
    box-shadow: 0 0 10px rgba(165, 66, 65, 0.3);
}

/* Статистика платформы */
.platform-stats {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 2rem;
    margin: 3rem 0;
    padding: 2rem;
    background: rgba(7, 14, 23, 0.5);
    border: 2px solid var(--primary, #73DEE2);
    border-radius: 10px;
}

.stat-item {
    text-align: center;
}

.stat-item .stat-number {
    font-family: 'Orbitron', sans-serif;
    font-size: 2.5rem;
    color: var(--accent, #A54241);
    margin-bottom: 0.5rem;
    text-shadow: 0 0 10px rgba(165, 66, 65, 0.5);
}

.stat-item .stat-label {
    color: var(--primary, #73DEE2);
    font-size: 0.9rem;
    text-transform: uppercase;
    letter-spacing: 1px;
    opacity: 0.8;
}

/* Сетка фрилансеров */
.cyber-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
    gap: 2rem;
    margin: 3rem 0;
}

.freelancer-card {
    background: transparent;
    border: 2px solid var(--primary, #73DEE2);
    border-radius: 10px;
    padding: 1.5rem;
    transition: all 0.3s ease;
    position: relative;
    overflow: hidden;
}

.freelancer-card:hover {
    transform: translateY(-5px);
    border-color: var(--accent, #A54241);
    box-shadow: 0 10px 30px rgba(165, 66, 65, 0.3);
}

.freelancer-card::before {
    content: '';
    position: absolute;
    top: 2px;
    left: 2px;
    right: 2px;
    bottom: 2px;
    border: 1px solid var(--accent, #A54241);
    border-radius: 8px;
    pointer-events: none;
    opacity: 0;
    transition: opacity 0.3s ease;
}

.freelancer-card:hover::before {
    opacity: 0.7;
}

/* Заголовок карточки */
.card-header {
    display: flex;
    gap: 1.5rem;
    margin-bottom: 1.5rem;
    align-items: flex-start;
}

.freelancer-avatar {
    position: relative;
    flex-shrink: 0;
}

.avatar-img {
    width: 80px;
    height: 80px;
    border-radius: 50%;
    border: 2px solid var(--primary, #73DEE2);
    object-fit: cover;
    transition: all 0.3s ease;
    background-color: rgba(115, 222, 226, 0.1);
}

.freelancer-card:hover .avatar-img {
    border-color: var(--accent, #A54241);
}

.online-status {
    position: absolute;
    bottom: 5px;
    right: 5px;
    width: 12px;
    height: 12px;
    border-radius: 50%;
    background: #dc3545;
    border: 2px solid #070E17;
}

.online-status.online {
    background: #28a745;
    box-shadow: 0 0 10px rgba(40, 167, 69, 0.8);
}

.freelancer-info {
    flex: 1;
}

.freelancer-name {
    margin: 0 0 0.5rem 0;
}

.name-link {
    color: var(--primary, #73DEE2);
    text-decoration: none;
    font-size: 1.25rem;
    font-weight: 600;
    transition: all 0.3s ease;
}

.name-link:hover {
    color: var(--accent, #A54241);
    text-shadow: 0 0 10px rgba(165, 66, 65, 0.5);
}

.freelancer-title {
    color: var(--primary, #73DEE2);
    opacity: 0.8;
    margin-bottom: 0.75rem;
    font-size: 0.9rem;
}

/* Рейтинг */
.rating-container {
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.stars {
    display: flex;
    gap: 2px;
}

.star {
    color: #6c757d;
    font-size: 1rem;
}

.star.filled {
    color: #ffc107;
    text-shadow: 0 0 5px rgba(255, 193, 7, 0.5);
}

.rating-number {
    color: var(--primary, #73DEE2);
    font-weight: 600;
    margin-left: 0.5rem;
}

.reviews-count {
    color: var(--primary, #73DEE2);
    opacity: 0.7;
    font-size: 0.9rem;
}

/* Навыки */
.skills-section {
    margin: 1.5rem 0;
}

.section-title {
    color: var(--accent, #A54241);
    font-size: 0.8rem;
    text-transform: uppercase;
    letter-spacing: 1px;
    margin-bottom: 0.75rem;
    font-weight: 600;
}

.skills-list {
    display: flex;
    flex-wrap: wrap;
    gap: 0.5rem;
    min-height: 24px;
}

.skill-tag {
    background: rgba(115, 222, 226, 0.1);
    border: 1px solid rgba(115, 222, 226, 0.3);
    color: var(--primary, #73DEE2);
    padding: 0.25rem 0.75rem;
    border-radius: 4px;
    font-size: 0.8rem;
    transition: all 0.3s ease;
}

.skill-tag:hover {
    background: rgba(165, 66, 65, 0.2);
    border-color: var(--accent, #A54241);
}

.no-skills {
    color: rgba(115, 222, 226, 0.5);
    font-size: 0.8rem;
    font-style: italic;
}

/* Статистика фрилансера */
.stats-section {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 1rem;
    margin: 1.5rem 0;
    padding: 1rem;
    background: rgba(7, 14, 23, 0.3);
    border-radius: 8px;
    border: 1px solid rgba(115, 222, 226, 0.2);
}

.stat {
    display: flex;
    align-items: center;
    gap: 0.75rem;
}

.stat-icon {
    font-size: 1.5rem;
    flex-shrink: 0;
}

.stat-content {
    flex: 1;
}

.stat-content .stat-number {
    color: var(--primary, #73DEE2);
    font-weight: 600;
    font-size: 1.1rem;
    margin-bottom: 0.25rem;
}

.stat-content .stat-label {
    color: var(--primary, #73DEE2);
    opacity: 0.7;
    font-size: 0.7rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

/* Кнопки действий */
.card-actions {
    display: flex;
    gap: 1rem;
    margin-top: 1.5rem;
}

.cyber-btn {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.75rem 1.5rem;
    font-family: 'Rajdhani', sans-serif;
    font-weight: 600;
    text-decoration: none;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    transition: all 0.3s ease;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    position: relative;
    overflow: hidden;
}

.cyber-btn-primary {
    background: linear-gradient(45deg, var(--accent, #A54241), var(--primary, #73DEE2));
    color: #070E17;
}

.cyber-btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(165, 66, 65, 0.5);
}

.cyber-btn-outline {
    background: transparent;
    border: 1px solid var(--primary, #73DEE2);
    color: var(--primary, #73DEE2);
}

.cyber-btn-outline:hover {
    background: var(--primary, #73DEE2);
    color: #070E17;
    box-shadow: 0 0 15px rgba(115, 222, 226, 0.5);
}

.cyber-btn-full {
    width: 100%;
}

.cyber-btn::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg,
        transparent,
        rgba(255, 255, 255, 0.4),
        transparent);
    transition: left 0.5s;
}

.cyber-btn:hover::before {
    left: 100%;
}

.btn-icon {
    margin-right: 0.5rem;
}

/* Пагинация */
.cyber-pagination {
    display: flex;
    justify-content: center;
    gap: 0.5rem;
    margin: 3rem 0;
    flex-wrap: wrap;
}

.pagination-link {
    padding: 0.5rem 1rem;
    background: transparent;
    border: 1px solid var(--primary, #73DEE2);
    color: var(--primary, #73DEE2);
    text-decoration: none;
    border-radius: 4px;
    transition: all 0.3s ease;
    display: inline-block;
}

.pagination-link:hover:not(.disabled) {
    background: var(--primary, #73DEE2);
    color: #070E17;
    text-decoration: none;
}

.pagination-link.active {
    background: var(--accent, #A54241);
    border-color: var(--accent, #A54241);
    color: #fff;
}

.pagination-link.disabled {
    opacity: 0.5;
    cursor: not-allowed;
    pointer-events: none;
}

/* Пустое состояние */
.cyber-empty-state {
    text-align: center;
    padding: 4rem 2rem;
    color: var(--primary, #73DEE2);
}

.empty-icon {
    font-size: 4rem;
    margin-bottom: 1.5rem;
    opacity: 0.7;
}

.cyber-empty-state h3 {
    margin-bottom: 1rem;
    font-family: 'Orbitron', sans-serif;
    text-transform: uppercase;
    letter-spacing: 1px;
}

.cyber-empty-state p {
    margin-bottom: 2rem;
    opacity: 0.8;
}

/* Адаптивность */
@media (max-width: 768px) {
    .cyber-title {
        font-size: 2rem;
    }

    .cyber-grid {
        grid-template-columns: 1fr;
    }

    .search-box {
        flex-direction: column;
    }

    .filters {
        flex-direction: column;
    }

    .stats-section {
        grid-template-columns: 1fr;
    }

    .card-actions {
        flex-direction: column;
    }

    .platform-stats {
        grid-template-columns: repeat(2, 1fr);
        gap: 1rem;
        padding: 1rem;
    }

    .stat-item .stat-number {
        font-size: 1.8rem;
    }
}

@media (max-width: 480px) {
    .card-header {
        flex-direction: column;
        align-items: center;
        text-align: center;
    }

    .rating-container {
        justify-content: center;
    }

    .cyber-hero {
        padding: 3rem 0 2rem;
    }

    .cyber-title {
        font-size: 1.5rem;
    }

    .platform-stats {
        grid-template-columns: 1fr;
    }

    .freelancer-card {
        padding: 1rem;
    }
}
</style>
