<template>
    <AppLayout>
        <div class="cyber-categories-page">
            <div class="cyber-container">
                <!-- Заголовок и статистика -->
                <div class="cyber-page-header">
                    <div class="cyber-header-content">
                        <h1 class="cyber-page-title cyber-font-orbitron">КАТЕГОРИИ</h1>
                        <p class="cyber-page-subtitle">ВЫБЕРИТЕ КАТЕГОРИЮ ДЛЯ ДОСТУПНЫХ ПРОЕКТОВ</p>
                    </div>
                    <div class="cyber-header-stats">
                        <div class="cyber-stat-badge">
                            <div class="cyber-stat-number">{{ totalCategories }}+</div>
                            <div class="cyber-stat-label">КАТЕГОРИЙ</div>
                        </div>
                        <div class="cyber-stat-badge">
                            <div class="cyber-stat-number">{{ totalProjects }}+</div>
                            <div class="cyber-stat-label">ПРОЕКТОВ</div>
                        </div>
                    </div>
                </div>

                <!-- Поиск по категориям -->
                <div class="cyber-search-section">
                    <div class="cyber-search-container">
                        <div class="cyber-search-icon"></div>
                        <input
                            v-model="searchQuery"
                            type="text"
                            placeholder="ПОИСК КАТЕГОРИЙ..."
                            class="cyber-search-input"
                        >
                        <div class="cyber-search-hint">
                            ВВЕДИТЕ НАЗВАНИЕ КАТЕГОРИИ
                        </div>
                    </div>
                </div>

                <!-- Сетка категорий -->
                <div class="cyber-categories-grid">
                    <div
                        v-for="category in filteredCategories"
                        :key="category.id"
                        class="cyber-category-card"
                    >
                        <div class="cyber-card-content">
                            <!-- Заголовок категории -->
                            <div class="cyber-category-header">
                                <div class="cyber-category-icon">
                                    {{ category.icon || '' }}
                                </div>
                                <div class="cyber-category-badge" v-if="category.projects_count > 50">
                                     ВЫСОКАЯ АКТИВНОСТЬ
                                </div>
                            </div>

                            <!-- Контент категории -->
                            <div class="cyber-category-content">
                                <h3 class="cyber-category-name cyber-font-orbitron">{{ category.name.toUpperCase() }}</h3>
                                <p class="cyber-category-description">
                                    {{ category.description || 'РАЗНООБРАЗНЫЕ СИСТЕМНЫЕ ПРОЕКТЫ В ЭТОМ СЕКТОРЕ' }}
                                </p>

                                <!-- Статистика -->
                                <div class="cyber-category-stats">
                                    <div class="cyber-stat-item">
                                        <div class="cyber-stat-icon"></div>
                                        <div class="cyber-stat-info">
                                            <div class="cyber-stat-value">{{ category.projects_count || 0 }}</div>
                                            <div class="cyber-stat-label">Активные проекты</div>
                                        </div>
                                    </div>
                                    <div class="cyber-stat-item">
                                        <div class="cyber-stat-icon"></div>
                                        <div class="cyber-stat-info">
                                            <div class="cyber-stat-value">{{ getAverageBudget(category) }}+</div>
                                            <div class="cyber-stat-label">средний бюджет</div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Навыки -->
                                <div class="cyber-category-skills">
                                    <div class="cyber-skills-title">Компетенции:</div>
                                    <div class="cyber-skills-list">
                                        <span class="cyber-skill-tag" v-for="skill in getCategorySkills(category.id)" :key="skill">
                                            {{ skill.toUpperCase() }}
                                        </span>
                                    </div>
                                </div>
                            </div>

                            <!-- Действия -->
                            <div class="cyber-category-actions">
                                <!-- <Link
                                    :href="`/categories/${category.id}`"
                                    class="cyber-btn cyber-btn-outline cyber-btn-small"
                                >
                                     ПОИСК ПРОЕКТОВ
                                </Link> -->
                                <Link
                                    :href="`/projects?category=${category.id}`"
                                    class="cyber-btn cyber-btn-primary cyber-btn-small"
                                >
                                ПОИСК ПРОЕКТОВ
                                </Link>
                            </div>

                            <!-- Статус бар -->
                            <div class="cyber-status-bar">
                                <div class="cyber-status-fill" :style="{ width: `${getCategoryActivity(category)}%` }"></div>
                                <div class="cyber-status-text cyber-font-orbitron">
                                    АКТИВНОСТЬ: {{ getActivityLevel(category) }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Пустое состояние -->
                <div v-if="filteredCategories.length === 0" class="cyber-empty-state">
                    <div class="cyber-empty-icon"></div>
                    <h3 class="cyber-font-orbitron">КАТЕГОРИЯ НЕ НАЙДЕНА</h3>
                    <p>ИЗМЕНИТЕ ПАРАМЕТРЫ СКАНИРОВАНИЯ</p>
                    <button @click="searchQuery = ''" class="cyber-btn cyber-btn-primary">
                         СБРОСИТЬ ФИЛЬТР
                    </button>
                </div>

                <!-- Призыв к действию
                 <div class="cyber-cta-section">
                    <div class="cyber-cta-content">
                        <h2 class="cyber-font-orbitron"> НЕ НАЙДЕНА НУЖНАЯ КАТЕГОРИЯ?</h2>
                        <p>СОЗДАЙТЕ КАТЕГОРИЮ ДЛЯ БУДУЩЕГО СВОЕГО ПРОЕКТА</p>
                        <div class="cyber-cta-buttons">
                            <Link href="/categories/create" class="cyber-btn cyber-btn-primary cyber-btn-large">
                                 СОЗДАТЬ КАТЕГОРИЮ
                            </Link>
                            <Link href="/freelancers" class="cyber-btn cyber-btn-outline cyber-btn-large">
                                 НАЙТИ ФРИЛАНСЕРА
                            </Link>
                        </div>
                    </div>
                </div> -->

                <!-- FAQ секция -->
                <div class="cyber-faq-section">
                    <h2 class="cyber-font-orbitron"> ЧАСТО ЗАДАВАЕМЫЕ ВОПРОСЫ</h2>
                    <div class="cyber-faq-grid">
                        <div class="cyber-faq-item">
                            <div class="cyber-faq-question">
                                <span class="cyber-faq-icon"></span>
                                КАК ВЫБРАТЬ ПРАВИЛЬНЫЙ КАТЕГОРИЮ?
                            </div>
                            <div class="cyber-faq-answer">
                                ВЫБИРАЙТЕ КАТЕГОРИЮ, КОТОРАЯ НАИБОЛЕЕ ТОЧНО ОПИСЫВАЕТ ВАШ ПРОЕКТ.
                                ЭТО ПОМОЖЕТ НАЙТИ ФРИЛАНСЕРОВ С НУЖНЫМИ КОМПЕТЕНЦИЯМИ.
                            </div>
                        </div>
                        <div class="cyber-faq-item">
                            <div class="cyber-faq-question">
                                <span class="cyber-faq-icon"></span>
                                МОЖНО ЛИ ИЗМЕНИТЬ КАТЕГОРИЮ ПОСЛЕ АКТИВАЦИИ ПРОЕКТА?
                            </div>
                            <div class="cyber-faq-answer">
                                НЕТ, ВЫ НЕ МОЖЕТЕ ИЗМЕНИТЬ КАТЕГОРИЮ ПРОЕКТА В ЛЮБОЕ ВРЕМЯ В ЛИЧНОМ КАБИНЕТЕ.
                            </div>
                        </div>
                        <div class="cyber-faq-item">
                            <div class="cyber-faq-question">
                                <span class="cyber-faq-icon"></span>
                                В КАКОЙ КАТЕГОРИИ НАИБОЛЬШАЯ АКТИВНОСТЬ?
                            </div>
                            <div class="cyber-faq-answer">
                                САМЫЕ АКТИВНЫЕ КАТЕГОРИИ - ВЕБ-РАЗРАБОТКА И ДИЗАЙН.
                                НО В КАЖДОЙ КАТЕГОРИИ ЕСТЬ ИНТЕРЕСНЫЕ ПРОЕКТЫ!
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>

<script>
import AppLayout from '@/Layouts/AppLayout.vue';
import { Link } from '@inertiajs/vue3';

export default {
    components: { AppLayout, Link },
    props: {
        categories: Array
    },
    data() {
        return {
            searchQuery: '',
            categorySkills: {
                1: ['PHP', 'Laravel', 'Vue.js', 'JavaScript', 'MySQL'],
                2: ['Figma', 'Adobe Photoshop', 'UI/UX', 'Illustrator', 'Sketch'],
                3: ['SEO', 'SMM', 'Контекстная реклама', 'Аналитика', 'Копирайтинг'],
                4: ['Копирайтинг', 'Рерайтинг', 'SEO-тексты', 'Статьи', 'Контент'],
                5: ['Premiere Pro', 'After Effects', 'Монтаж', 'Color Correction'],
                6: ['Озвучка', 'Sound Design', 'Аудиомонтаж', 'Podcast'],
                7: ['Консультации', 'Менторство', 'Обучение', 'Коучинг'],
                8: ['React Native', 'Flutter', 'iOS', 'Android', 'Kotlin']
            }
        }
    },
    computed: {
        totalCategories() {
            return this.categories.length;
        },
        totalProjects() {
            return this.categories.reduce((total, category) => total + (category.projects_count || 0), 0);
        },
        filteredCategories() {
            if (!this.searchQuery) return this.categories;

            return this.categories.filter(category =>
                category.name.toLowerCase().includes(this.searchQuery.toLowerCase()) ||
                (category.description && category.description.toLowerCase().includes(this.searchQuery.toLowerCase()))
            );
        }
    },
    methods: {
        getCategorySkills(categoryId) {
            return this.categorySkills[categoryId] || ['КОМПЕТЕНЦИИ', 'ТЕХНОЛОГИИ', 'ИНСТРУМЕНТЫ'];
        },
        getAverageBudget(category) {
            const budgets = {
                1: '45,000',
                2: '25,000',
                3: '35,000',
                4: '15,000',
                5: '30,000',
                6: '20,000',
                7: '18,000',
                8: '80,000'
            };
            return budgets[category.id] || '20,000';
        },
        getCategoryActivity(category) {
            // Логика для определения активности категории
            const projectsCount = category.projects_count || 0;
            if (projectsCount > 100) return 90;
            if (projectsCount > 50) return 70;
            if (projectsCount > 20) return 50;
            if (projectsCount > 10) return 30;
            return 10;
        },
        getActivityLevel(category) {
            const activity = this.getCategoryActivity(category);
            if (activity >= 80) return 'ВЫСОКАЯ';
            if (activity >= 50) return 'СРЕДНЯЯ';
            if (activity >= 20) return 'НИЗКАЯ';
            return 'МИНИМАЛЬНАЯ';
        }
    }
}
</script>

<style >
.cyber-categories-page {
    background: var(--dark-bg, #070E17);
    color: var(--primary, #73DEE2);
    min-height: 100vh;
    padding: 2rem 0;
    font-family: 'Rajdhani', sans-serif;
}

.cyber-container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 1rem;
}

.cyber-font-orbitron {
    font-family: 'Orbitron', sans-serif;
}

/* Заголовок страницы */
.cyber-page-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    margin-bottom: 3rem;
    flex-wrap: wrap;
    gap: 2rem;
    border-bottom: 2px solid var(--primary, #73DEE2);
    padding-bottom: 2rem;
}

.cyber-header-content {
    flex: 1;
}

.cyber-page-title {
    font-size: 2.5rem;
    color: var(--primary, #73DEE2);
    margin-bottom: 0.5rem;
    text-transform: uppercase;
    letter-spacing: 2px;
}

.cyber-page-subtitle {
    font-size: 1.1rem;
    color: var(--accent, #A54241);
    text-transform: uppercase;
    letter-spacing: 1px;
}

.cyber-header-stats {
    display: flex;
    gap: 1rem;
}

.cyber-stat-badge {
    background: transparent;
    border: 2px solid var(--primary, #73DEE2);
    padding: 1.5rem;
    border-radius: 10px;
    text-align: center;
    min-width: 120px;
    position: relative;
    backdrop-filter: blur(5px);
}

.cyber-stat-badge::before {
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

.cyber-stat-number {
    font-size: 2rem;
    font-weight: bold;
    color: var(--accent, #A54241);
    margin-bottom: 0.25rem;
    font-family: 'Orbitron', sans-serif;
}

.cyber-stat-label {
    color: var(--primary, #73DEE2);
    font-size: 0.9rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

/* Поиск */
.cyber-search-section {
    margin-bottom: 3rem;
}

.cyber-search-container {
    position: relative;
    max-width: 500px;
    margin: 0 auto;
}

.cyber-search-icon {
    position: absolute;
    left: 1rem;
    top: 50%;
    transform: translateY(-50%);
    font-size: 1.5rem;
    z-index: 2;
    color: var(--primary, #73DEE2);
}

.cyber-search-input {
    width: 100%;
    padding: 1.2rem 1rem 1.2rem 3.5rem;
    border: 2px solid var(--primary, #73DEE2);
    border-radius: 6px;
    font-size: 1.1rem;
    background: rgba(7, 14, 23, 0.8);
    color: var(--primary, #73DEE2);
    font-family: 'Rajdhani', sans-serif;
    transition: all 0.3s ease;
    text-transform: uppercase;
}

.cyber-search-input::placeholder {
    color: rgba(115, 222, 226, 0.5);
}

.cyber-search-input:focus {
    outline: none;
    border-color: var(--accent, #A54241);
    box-shadow: 0 0 15px rgba(165, 66, 65, 0.5);
    background: rgba(7, 14, 23, 0.9);
}

.cyber-search-hint {
    text-align: center;
    color: rgba(115, 222, 226, 0.7);
    margin-top: 0.5rem;
    font-size: 0.8rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

/* Сетка категорий */
.cyber-categories-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(380px, 1fr));
    gap: 2rem;
    margin-bottom: 3rem;
}

.cyber-category-card {
    background: rgba(7, 14, 23, 0.8);
    border: 1px solid var(--primary, #73DEE2);
    position: relative;
    clip-path: polygon(0 0, calc(100% - 12px) 0, 100% 12px, 100% 100%, 12px 100%, 0 calc(100% - 12px));
    transition: all 0.3s ease;
    overflow: hidden;
}

.cyber-category-card::before {
    content: '';
    position: absolute;
    top: 2px;
    left: 2px;
    right: 2px;
    bottom: 2px;
    border: 1px solid var(--accent, #A54241);
    clip-path: polygon(0 0, calc(100% - 12px) 0, 100% 12px, 100% 100%, 12px 100%, 0 calc(100% - 12px));
    pointer-events: none;
}

.cyber-category-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 30px rgba(115, 222, 226, 0.3);
    border-color: var(--accent, #A54241);
}

.cyber-card-content {
    padding: 1.5rem;
    position: relative;
    z-index: 2;
}

/* Заголовок категории */
.cyber-category-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    margin-bottom: 1rem;
}

.cyber-category-icon {
    font-size: 3rem;
}

.cyber-category-badge {
    background: rgba(165, 66, 65, 0.2);
    color: var(--accent, #A54241);
    padding: 0.5rem 1rem;
    border-radius: 4px;
    font-size: 0.7rem;
    font-weight: 600;
    border: 1px solid var(--accent, #A54241);
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

/* Контент категории */
.cyber-category-content {
    margin-bottom: 1.5rem;
}

.cyber-category-name {
    font-size: 1.3rem;
    color: var(--primary, #73DEE2);
    margin-bottom: 0.75rem;
    text-transform: uppercase;
    letter-spacing: 1px;
}

.cyber-category-description {
    color: rgba(115, 222, 226, 0.8);
    line-height: 1.5;
    margin-bottom: 1.5rem;
    font-size: 0.9rem;
}

/* Статистика */
.cyber-category-stats {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 1rem;
    margin-bottom: 1.5rem;
}

.cyber-stat-item {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    padding: 1rem;
    background: rgba(115, 222, 226, 0.05);
    border: 1px solid rgba(115, 222, 226, 0.2);
    border-radius: 6px;
    transition: all 0.3s ease;
}

.cyber-stat-item:hover {
    border-color: var(--accent, #A54241);
    background: rgba(165, 66, 65, 0.05);
}

.cyber-stat-icon {
    font-size: 1.5rem;
}

.cyber-stat-info {
    flex: 1;
}

.cyber-stat-value {
    font-size: 1.1rem;
    font-weight: bold;
    color: var(--accent, #A54241);
    margin-bottom: 0.1rem;
}

.cyber-stat-label {
    font-size: 0.7rem;
    color: rgba(115, 222, 226, 0.7);
    text-transform: uppercase;
    letter-spacing: 0.5px;
    margin: 0;
}

/* Навыки */
.cyber-category-skills {
    margin-bottom: 1.5rem;
}

.cyber-skills-title {
    font-size: 0.8rem;
    color: var(--primary, #73DEE2);
    margin-bottom: 0.5rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.cyber-skills-list {
    display: flex;
    flex-wrap: wrap;
    gap: 0.5rem;
}

.cyber-skill-tag {
    background: rgba(115, 222, 226, 0.1);
    color: var(--primary, #73DEE2);
    padding: 0.3rem 0.7rem;
    border-radius: 4px;
    font-size: 0.7rem;
    font-weight: 500;
    border: 1px solid rgba(115, 222, 226, 0.3);
    text-transform: uppercase;
    letter-spacing: 0.5px;
    transition: all 0.3s ease;
}

.cyber-skill-tag:hover {
    background: var(--primary, #73DEE2);
    color: #070E17;
}

/* Действия */
.cyber-category-actions {
    display: flex;
    gap: 0.75rem;
    margin-bottom: 1rem;
}

.cyber-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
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

.cyber-btn-small {
    padding: 0.6rem 1.2rem;
    font-size: 0.8rem;
    flex: 1;
    text-align: center;
}

.cyber-btn-large {
    padding: 1rem 2rem;
    font-size: 1rem;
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

/* Статус бар */
.cyber-status-bar {
    background: rgba(115, 222, 226, 0.1);
    border: 1px solid var(--primary);
    height: 25px;
    position: relative;
    clip-path: polygon(0 0, calc(100% - 5px) 0, 100% 5px, 100% 100%, 5px 100%, 0 calc(100% - 5px));
}

.cyber-status-fill {
    height: 100%;
    background: linear-gradient(90deg, var(--primary), var(--accent));
    position: relative;
    transition: width 0.5s ease;
}

.cyber-status-fill::after {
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

.cyber-status-text {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    color: #070E17;
    font-size: 0.7rem;
    font-weight: 700;
    text-shadow: none;
    z-index: 2;
}

@keyframes scan {
    0% { transform: translateX(-100%); }
    100% { transform: translateX(100%); }
}

/* Пустое состояние */
.cyber-empty-state {
    text-align: center;
    padding: 4rem 2rem;
    background: transparent;
    border: 2px dashed var(--primary, #73DEE2);
    border-radius: 10px;
    margin: 2rem 0;
}

.cyber-empty-icon {
    font-size: 4rem;
    margin-bottom: 1rem;
    opacity: 0.7;
}

.cyber-empty-state h3 {
    color: var(--primary, #73DEE2);
    margin-bottom: 0.5rem;
    text-transform: uppercase;
    letter-spacing: 1px;
}

.cyber-empty-state p {
    color: var(--primary, #73DEE2);
    margin-bottom: 1.5rem;
    opacity: 0.8;
}

/* CTA секция */
.cyber-cta-section {
    background: transparent;
    border: 2px solid var(--primary, #73DEE2);
    color: var(--primary, #73DEE2);
    padding: 3rem 2rem;
    border-radius: 10px;
    text-align: center;
    margin: 4rem 0;
    position: relative;
    backdrop-filter: blur(5px);
}

.cyber-cta-section::before {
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

.cyber-cta-content h2 {
    font-size: 1.8rem;
    margin-bottom: 1rem;
    text-transform: uppercase;
    letter-spacing: 1px;
}

.cyber-cta-content p {
    font-size: 1rem;
    margin-bottom: 2rem;
    opacity: 0.9;
    max-width: 600px;
    margin-left: auto;
    margin-right: auto;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.cyber-cta-buttons {
    display: flex;
    gap: 1rem;
    justify-content: center;
    flex-wrap: wrap;
}

/* FAQ секция */
.cyber-faq-section {
    background: transparent;
    border: 2px solid var(--primary, #73DEE2);
    padding: 3rem;
    border-radius: 10px;
    position: relative;
    backdrop-filter: blur(5px);
}

.cyber-faq-section::before {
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

.cyber-faq-section h2 {
    text-align: center;
    color: var(--primary, #73DEE2);
    margin-bottom: 2rem;
    font-size: 1.5rem;
    text-transform: uppercase;
    letter-spacing: 1px;
}

.cyber-faq-grid {
    display: grid;
    gap: 1.5rem;
    max-width: 800px;
    margin: 0 auto;
}

.cyber-faq-item {
    background: rgba(7, 14, 23, 0.5);
    padding: 1.5rem;
    border-radius: 6px;
    border: 1px solid rgba(115, 222, 226, 0.2);
    transition: all 0.3s ease;
}

.cyber-faq-item:hover {
    border-color: var(--accent, #A54241);
    background: rgba(7, 14, 23, 0.7);
}

.cyber-faq-question {
    display: flex;
    align-items: center;
    gap: 1rem;
    font-weight: 600;
    color: var(--primary, #73DEE2);
    margin-bottom: 0.75rem;
    font-size: 1rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.cyber-faq-icon {
    font-size: 1.2rem;
}

.cyber-faq-answer {
    color: rgba(115, 222, 226, 0.8);
    line-height: 1.5;
    padding-left: 2.5rem;
    font-size: 0.9rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

/* Адаптивность */
@media (max-width: 768px) {
    .cyber-page-header {
        flex-direction: column;
        text-align: center;
    }

    .cyber-header-stats {
        justify-content: center;
    }

    .cyber-categories-grid {
        grid-template-columns: 1fr;
    }

    .cyber-category-stats {
        grid-template-columns: 1fr;
    }

    .cyber-category-actions {
        flex-direction: column;
    }

    .cyber-cta-content h2 {
        font-size: 1.5rem;
    }

    .cyber-cta-buttons {
        flex-direction: column;
        align-items: center;
    }

    .cyber-faq-section {
        padding: 2rem 1.5rem;
    }

    .cyber-faq-question {
        font-size: 0.9rem;
    }

    .cyber-search-container {
        max-width: 100%;
    }
}

@media (max-width: 480px) {
    .cyber-page-title {
        font-size: 2rem;
    }

    .cyber-stat-badge {
        padding: 1rem;
        min-width: 100px;
    }

    .cyber-card-content {
        padding: 1rem;
    }

    .cyber-faq-answer {
        padding-left: 0;
    }

    .cyber-faq-question {
        flex-direction: column;
        gap: 0.5rem;
        text-align: center;
    }
}
</style>
