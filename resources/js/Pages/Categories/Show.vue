<template>
    <AppLayout>
        <div class="category-page">
            <div class="container">
                <!-- Хлебные крошки -->
                <div class="breadcrumbs">
                    <Link href="/categories" class="breadcrumb-link"> Категории</Link>
                    <span class="breadcrumb-separator">/</span>
                    <span class="breadcrumb-current">{{ category.name }}</span>
                </div>

                <!-- Заголовок категории -->
                <div class="category-header">
                    <div class="category-hero">
                        <div class="category-icon-large">
                            {{ category.icon || '' }}
                        </div>
                        <div class="category-info">
                            <h1 class="category-title">{{ category.name }}</h1>
                            <p class="category-description">
                                {{ category.description || 'Разнообразные проекты в этой категории' }}
                            </p>
                            <div class="category-stats">
                                <div class="stat-item">
                                    <div class="stat-number">{{ projects.meta?.total || 0 }}</div>
                                    <div class="stat-label">активных проектов</div>
                                </div>
                                <div class="stat-item">
                                    <div class="stat-number">{{ formatPrice(averageBudget) }}+</div>
                                    <div class="stat-label">средний бюджет</div>
                                </div>
                                <div class="stat-item">
                                    <div class="stat-number">{{ topSkills.length }}+</div>
                                    <div class="stat-label">ключевых навыков</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Быстрые действия -->
                    <div class="quick-actions">
                        <Link
                            :href="route('projects.create')"
                            class="btn btn-warm btn-large"
                            v-if="$page.props.auth.user?.isClient"
                        >
                             Разместить проект
                        </Link>
                        <Link
                            :href="route('projects.index', { category: category.id })"
                            class="btn btn-outline btn-large"
                        >
                             Смотреть все проекты
                        </Link>
                    </div>
                </div>

                <!-- Популярные навыки -->
                <div class="cyber-faq-section">
                    <h2 class="section-title"> Популярные навыки в этой категории</h2>
                    <div class="skills-cloud">
                        <span
                            v-for="skill in topSkills"
                            :key="skill"
                            class="skill-tag-large"
                            @click="searchProjects(skill)"
                        >
                            {{ skill }}
                        </span>
                    </div>
                </div>

                <!-- Фильтры и поиск -->
                <div class="cyber-search-section">
                    <div class="filters-container">
                        <div class="search-box">
                            <div class="search-icon"></div>
                            <input
                                v-model="searchQuery"
                                type="text"
                                placeholder="Поиск проектов в категории..."
                                class="search-input"
                            >
                        </div>
                        <div class="filter-buttons">
                            <button
                                v-for="filter in filters"
                                :key="filter.key"
                                @click="setActiveFilter(filter.key)"
                                :class="['filter-btn', { 'active': activeFilter === filter.key }]"
                            >
                                {{ filter.label }}
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Сетка проектов -->
                <div class="projects-section">
                    <h2 class="section-title"> Проекты в категории "{{ category.name }}"</h2>

                    <div v-if="filteredProjects.length" class="projects-grid">
                        <ProjectCard
                            v-for="project in filteredProjects"
                            :key="project.id"
                            :project="project"
                        />
                    </div>

                    <!-- Пустое состояние -->
                    <div v-else class="empty-state">
                        <div class="empty-icon"></div>
                        <h3>Проекты не найдены</h3>
                        <p v-if="searchQuery">
                            По запросу "{{ searchQuery }}" ничего не найдено. Попробуйте изменить поисковый запрос.
                        </p>
                        <p v-else>
                            В этой категории пока нет активных проектов. Будьте первым!
                        </p>
                        <div class="empty-actions">
                            <button
                                v-if="searchQuery"
                                @click="searchQuery = ''"
                                class="btn btn-outline"
                            >
                                 Очистить поиск
                            </button>
                            <Link
                                :href="route('projects.index')"
                                class="btn btn-warm"
                            >
                                 Смотреть все проекты
                            </Link>
                        </div>
                    </div>

                    <!-- Пагинация -->
                    <Pagination
                        v-if="projects.links && projects.links.length > 3"
                        :links="projects.links"
                        :from="projects.meta?.from"
                        :to="projects.meta?.to"
                        :total="projects.meta?.total"
                    />
                </div>

                <!-- Рекомендуемые фрилансеры -->
                <div class="freelancers-section" v-if="recommendedFreelancers.length">
                    <h2 class="section-title"> Специалисты по {{ category.name }}</h2>
                    <div class="freelancers-grid">
                        <UserCard
                            v-for="freelancer in recommendedFreelancers"
                            :key="freelancer.id"
                            :user="freelancer"
                            :show-contact-button="true"
                        />
                    </div>
                    <div class="section-actions">
                        <Link
                            :href="route('freelancers.index', { category: category.id })"
                            class="btn btn-outline"
                        >
                             Смотреть всех специалистов
                        </Link>
                    </div>
                </div>

                <!-- Похожие категории -->
                <div class="related-categories" v-if="relatedCategories.length">
                    <h2 class="section-title"> Похожие категории</h2>
                    <div class="categories-list">
                        <Link
                            v-for="relatedCategory in relatedCategories"
                            :key="relatedCategory.id"
                            :href="route('categories.show', relatedCategory.id)"
                            class="related-category-card"
                        >
                            <div class="related-category-icon">
                                {{ relatedCategory.icon || '' }}
                            </div>
                            <div class="related-category-info">
                                <h4>{{ relatedCategory.name }}</h4>
                                <p>{{ relatedCategory.projects_count }} проектов</p>
                            </div>
                            <div class="related-category-arrow">→</div>
                        </Link>
                    </div>
                </div>

                <!-- FAQ по категории -->
                <div class="category-faq">
                    <h2 class="section-title"> Часто задаваемые вопросы по {{ category.name }}</h2>
                    <div class="faq-grid">
                        <div class="faq-item">
                            <div class="faq-question">
                                <span class="faq-icon"></span>
                                Какие проекты обычно размещают в этой категории?
                            </div>
                            <div class="faq-answer">
                                В категории "{{ category.name }}" размещают проекты, связанные с {{ getCategoryExamples() }}.
                                Это могут быть как разовые задачи, так и долгосрочные сотрудничества.
                            </div>
                        </div>
                        <div class="faq-item">
                            <div class="faq-question">
                                <span class="faq-icon"></span>
                                Какой бюджет typical для проектов в этой категории?
                            </div>
                            <div class="faq-answer">
                                Бюджет проектов варьируется от {{ formatPrice(estimatedBudget.min) }} до {{ formatPrice(estimatedBudget.max) }} рублей
                                в зависимости от сложности и объема работы.
                            </div>
                        </div>
                        <div class="faq-item">
                            <div class="faq-question">
                                <span class="faq-icon"></span>
                                Какие сроки выполнения typical для проектов?
                            </div>
                            <div class="faq-answer">
                                Сроки выполнения проектов в этой категории обычно составляют от 1 дня до 3 месяцев,
                                в зависимости от сложности задачи.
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
import ProjectCard from '@/Components/Shared/ProjectCard.vue';
import UserCard from '@/Components/Shared/UserCard.vue';
import Pagination from '@/Components/UI/Pagination.vue';

export default {
    components: { AppLayout, Link, ProjectCard, UserCard, Pagination },
    props: {
        category: Object,
        projects: Object,
        recommendedFreelancers: {
            type: Array,
            default: () => []
        },
        relatedCategories: {
            type: Array,
            default: () => []
        }
    },
    data() {
        return {
            searchQuery: '',
            activeFilter: 'all',
            filters: [
                { key: 'all', label: 'Все проекты' },
                { key: 'new', label: 'Свежие' },
                { key: 'ending', label: 'Скоро завершаются' },
                { key: 'high_budget', label: 'С высоким бюджетом' }
            ],
            categorySkills: {
                1: ['PHP', 'Laravel', 'Vue.js', 'JavaScript', 'MySQL', 'React', 'Node.js', 'Python', 'HTML/CSS'],
                2: ['Figma', 'Adobe Photoshop', 'UI/UX', 'Illustrator', 'Sketch', 'Web Design', 'Mobile Design'],
                3: ['SEO', 'SMM', 'Контекстная реклама', 'Аналитика', 'Копирайтинг', 'Email Marketing'],
                4: ['Копирайтинг', 'Рерайтинг', 'SEO-тексты', 'Статьи', 'Контент', 'Блоггинг'],
                5: ['Premiere Pro', 'After Effects', 'Монтаж', 'Color Correction', 'Motion Design'],
                6: ['Озвучка', 'Sound Design', 'Аудиомонтаж', 'Podcast', 'Музыка'],
                7: ['Консультации', 'Менторство', 'Обучение', 'Коучинг', 'Бизнес-анализ'],
                8: ['React Native', 'Flutter', 'iOS', 'Android', 'Kotlin', 'Swift']
            },
            estimatedBudgets: {
                1: { min: 15000, max: 200000, avg: 45000 },
                2: { min: 5000, max: 100000, avg: 25000 },
                3: { min: 10000, max: 150000, avg: 35000 },
                4: { min: 3000, max: 50000, avg: 15000 },
                5: { min: 8000, max: 120000, avg: 30000 },
                6: { min: 5000, max: 80000, avg: 20000 },
                7: { min: 5000, max: 100000, avg: 18000 },
                8: { min: 30000, max: 500000, avg: 80000 }
            }
        }
    },
    computed: {
        topSkills() {
            return this.categorySkills[this.category.id] || ['Навыки', 'Технологии', 'Инструменты'];
        },
        averageBudget() {
            return this.estimatedBudgets[this.category.id]?.avg || 20000;
        },
        estimatedBudget() {
            return this.estimatedBudgets[this.category.id] || { min: 5000, max: 50000 };
        },
        filteredProjects() {
            let projects = this.projects.data || [];

            // Поиск по тексту
            if (this.searchQuery) {
                const query = this.searchQuery.toLowerCase();
                projects = projects.filter(project =>
                    project.title.toLowerCase().includes(query) ||
                    project.description.toLowerCase().includes(query)
                );
            }

            // Фильтрация
            switch (this.activeFilter) {
                case 'new':
                    projects = projects.sort((a, b) => new Date(b.created_at) - new Date(a.created_at));
                    break;
                case 'ending':
                    projects = projects.sort((a, b) => new Date(a.deadline) - new Date(b.deadline));
                    break;
                case 'high_budget':
                    projects = projects.sort((a, b) => b.budget - a.budget);
                    break;
            }

            return projects;
        }
    },
    methods: {
        formatPrice(price) {
            return new Intl.NumberFormat('ru-RU').format(price);
        },
        searchProjects(skill) {
            this.searchQuery = skill;
        },
        setActiveFilter(filter) {
            this.activeFilter = filter;
        },
        getCategoryExamples() {
            const examples = {
                1: 'разработкой веб-сайтов, веб-приложений и интернет-магазинов',
                2: 'дизайном интерфейсов, графикой и брендингом',
                3: 'продвижением в интернете и маркетингом',
                4: 'написанием текстов и созданием контента',
                5: 'видеомонтажом и производством видео',
                6: 'работой со звуком и аудио-продакшеном',
                7: 'консультациями и обучением',
                8: 'разработкой мобильных приложений'
            };
            return examples[this.category.id] || 'различными задачами в этой области';
        }
    }
}
</script>

<style scoped>
.category-page {
    padding: 2rem 0;
    min-height: 100vh;
}

/* Хлебные крошки */
.breadcrumbs {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    margin-bottom: 2rem;
    font-size: 0.9rem;
}

.breadcrumb-link {
    color: var(--primary-orange);
    text-decoration: none;
}

.breadcrumb-link:hover {
    text-decoration: underline;
}

.breadcrumb-separator {
    color: #6b7280;
}

.breadcrumb-current {
    color: #6b7280;
}

/* Заголовок категории */
.category-header {
    background: linear-gradient(135deg, var(--primary-orange), var(--warm-yellow));
    color: white;
    padding: 3rem;
    border-radius: 25px;
    margin-bottom: 3rem;
    box-shadow: 0 20px 40px rgba(255, 107, 53, 0.3);
}

.category-hero {
    display: flex;
    align-items: center;
    gap: 2rem;
    margin-bottom: 2rem;
}

.category-icon-large {
    font-size: 5rem;
    flex-shrink: 0;
}

.category-info {
    flex: 1;
}

.category-title {
    font-size: 3rem;
    margin-bottom: 1rem;
    text-shadow: 0 2px 10px rgba(0, 0, 0, 0.3);
}

.category-description {
    font-size: 1.3rem;
    opacity: 0.9;
    margin-bottom: 2rem;
    max-width: 600px;
}

.category-stats {
    display: flex;
    gap: 2rem;
}

.stat-item {
    text-align: center;
}

.stat-number {
    font-size: 2rem;
    font-weight: bold;
    margin-bottom: 0.25rem;
    color: var(--warm-yellow);
}

.stat-label {
    font-size: 0.9rem;
    opacity: 0.9;
}

.quick-actions {
    display: flex;
    gap: 1rem;
    flex-wrap: wrap;
}

/* Секция навыков */
.skills-section {
    background: white;
    padding: 2rem;
    border-radius: 20px;
    box-shadow: 0 10px 30px rgba(255, 107, 53, 0.1);
    margin-bottom: 2rem;
}

.section-title {
    font-size: 1.8rem;
    color: var(--dark-brown);
    margin-bottom: 1.5rem;
    text-align: center;
}

.skills-cloud {
    display: flex;
    flex-wrap: wrap;
    gap: 0.75rem;
    justify-content: center;
}

.skill-tag-large {
    background: rgba(255, 107, 53, 0.1);
    color: var(--primary-orange);
    padding: 0.75rem 1.25rem;
    border-radius: 25px;
    font-weight: 500;
    cursor: pointer;
    transition: all 0.3s ease;
    border: 2px solid transparent;
}

.skill-tag-large:hover {
    background: var(--primary-orange);
    color: white;
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(255, 107, 53, 0.3);
}

/* Фильтры */
.filters-section {
    background: white;
    padding: 1.5rem;
    border-radius: 15px;
    box-shadow: 0 5px 20px rgba(255, 107, 53, 0.1);
    margin-bottom: 2rem;
}

.filters-container {
    display: flex;
    gap: 1.5rem;
    align-items: center;
    flex-wrap: wrap;
}

.search-box {
    position: relative;
    flex: 1;
    min-width: 300px;
}

.search-icon {
    position: absolute;
    left: 1rem;
    top: 50%;
    transform: translateY(-50%);
    font-size: 1.2rem;
    color: #6b7280;
}

.search-input {
    width: 100%;
    padding: 0.75rem 1rem 0.75rem 3rem;
    border: 2px solid #e5e7eb;
    border-radius: 12px;
    font-size: 1rem;
    transition: all 0.3s ease;
}

.search-input:focus {
    outline: none;
    border-color: var(--primary-orange);
    box-shadow: 0 0 0 3px rgba(255, 107, 53, 0.1);
}

.filter-buttons {
    display: flex;
    gap: 0.5rem;
    flex-wrap: wrap;
}

.filter-btn {
    padding: 0.5rem 1rem;
    border: 2px solid #e5e7eb;
    border-radius: 8px;
    background: white;
    color: #6b7280;
    cursor: pointer;
    transition: all 0.3s ease;
    font-size: 0.9rem;
}

.filter-btn:hover {
    border-color: var(--primary-orange);
    color: var(--primary-orange);
}

.filter-btn.active {
    background: var(--primary-orange);
    border-color: var(--primary-orange);
    color: white;
}

/* Проекты */
.projects-section {
    margin-bottom: 3rem;
}

.projects-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(400px, 1fr));
    gap: 2rem;
    margin-bottom: 2rem;
}

/* Фрилансеры */
.freelancers-section {
    background: white;
    padding: 2rem;
    border-radius: 20px;
    box-shadow: 0 10px 30px rgba(255, 107, 53, 0.1);
    margin-bottom: 3rem;
}

.freelancers-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
    gap: 1.5rem;
    margin-bottom: 2rem;
}

.section-actions {
    text-align: center;
}

/* Похожие категории */
.related-categories {
    margin-bottom: 3rem;
}

.categories-list {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
    gap: 1rem;
}

.related-category-card {
    display: flex;
    align-items: center;
    gap: 1rem;
    padding: 1.5rem;
    background: white;
    border-radius: 15px;
    box-shadow: 0 5px 15px rgba(255, 107, 53, 0.1);
    text-decoration: none;
    color: inherit;
    transition: all 0.3s ease;
    border: 2px solid transparent;
}

.related-category-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 25px rgba(255, 107, 53, 0.2);
    border-color: var(--primary-orange);
}

.related-category-icon {
    font-size: 2.5rem;
    flex-shrink: 0;
}

.related-category-info {
    flex: 1;
}

.related-category-info h4 {
    color: var(--dark-brown);
    margin-bottom: 0.25rem;
}

.related-category-info p {
    color: #6b7280;
    font-size: 0.9rem;
    margin: 0;
}

.related-category-arrow {
    color: var(--primary-orange);
    font-size: 1.2rem;
    font-weight: bold;
}

/* FAQ */
.category-faq {
    background: white;
    padding: 2rem;
    border-radius: 20px;
    box-shadow: 0 10px 30px rgba(255, 107, 53, 0.1);
}

.faq-grid {
    display: grid;
    gap: 1.5rem;
    max-width: 800px;
    margin: 0 auto;
}

.faq-item {
    background: #f8fafc;
    padding: 1.5rem;
    border-radius: 12px;
    border-left: 4px solid var(--primary-orange);
}

.faq-question {
    display: flex;
    align-items: center;
    gap: 1rem;
    font-weight: 600;
    color: var(--dark-brown);
    margin-bottom: 0.75rem;
    font-size: 1.1rem;
}

.faq-icon {
    font-size: 1.5rem;
}

.faq-answer {
    color: #6b7280;
    line-height: 1.5;
    padding-left: 2.5rem;
}

/* Пустое состояние */
.empty-state {
    text-align: center;
    padding: 3rem;
    background: white;
    border-radius: 20px;
    box-shadow: 0 10px 30px rgba(255, 107, 53, 0.1);
}

.empty-icon {
    font-size: 4rem;
    margin-bottom: 1rem;
}

.empty-state h3 {
    color: var(--dark-brown);
    margin-bottom: 0.5rem;
}

.empty-state p {
    color: #6b7280;
    margin-bottom: 1.5rem;
}

.empty-actions {
    display: flex;
    gap: 1rem;
    justify-content: center;
    flex-wrap: wrap;
}

/* Адаптивность */
@media (max-width: 768px) {
    .category-hero {
        flex-direction: column;
        text-align: center;
    }

    .category-title {
        font-size: 2.2rem;
    }

    .category-stats {
        justify-content: center;
    }

    .filters-container {
        flex-direction: column;
        align-items: stretch;
    }

    .search-box {
        min-width: auto;
    }

    .projects-grid {
        grid-template-columns: 1fr;
    }

    .freelancers-grid {
        grid-template-columns: 1fr;
    }

    .categories-list {
        grid-template-columns: 1fr;
    }

    .quick-actions {
        justify-content: center;
    }
}

@media (max-width: 480px) {
    .category-header {
        padding: 2rem 1.5rem;
    }

    .category-title {
        font-size: 1.8rem;
    }

    .category-stats {
        flex-direction: column;
        gap: 1rem;
    }

    .skills-cloud {
        justify-content: flex-start;
    }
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
</style>
