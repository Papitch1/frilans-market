<template>
    <AppLayout>
        <div class="cyber-projects-page">
            <div class="container">
                <!-- Заголовок и действия -->
                <div class="cyber-page-header">
                    <div class="cyber-header-content">
                        <h1 class="cyber-page-title"> КАТАЛОГ ПРОЕКТОВ</h1>
                        <p class="cyber-page-subtitle">Просмотр </p>
                    </div>
                    <div class="cyber-header-actions">
                    </div>
                </div>

                <!-- Сетка проектов -->
                <div class="cyber-projects-grid">
                    <div
                        v-for="project in projects.data"
                        :key="project.id"
                        class="cyber-project-card"
                    >
                        <div class="card-content">
                            <!-- Заголовок и бюджет -->
                            <div class="project-header">
                                <h3 class="project-title cyber-font-orbitron">
                                    <Link :href="route('projects.show', project.slug)" class="title-link">
                                        {{ project.title }}
                                    </Link>
                                </h3>
                                <span class="project-budget cyber-font-orbitron">
                                    {{ formatPrice(project.budget) }} руб.
                                </span>
                            </div>

                            <!-- Описание -->
                            <div class="project-description">
                                <div class="binary-decoration">0101 0010 0111</div>
                                <p>{{ truncateDescription(project.description) }}</p>
                                <div class="binary-decoration">1100 1011 0100</div>
                            </div>

                            <!-- Навыки -->
                            <div class="project-skills" v-if="project.skills_required && project.skills_required.length">
                                <span
                                    v-for="(skill, index) in limitedSkills(project)"
                                    :key="skill"
                                    :class="['skill-tag', `skill-tier-${Math.min(index + 1, 3)}`]"
                                >
                                    {{ skill }}
                                    <span v-if="index === 2 && project.skills_required.length > 3" class="skill-more">
                                        +{{ project.skills_required.length - 3 }}
                                    </span>
                                </span>
                            </div>

                            <!-- Мета-информация -->
                            <div class="project-meta">
                                <div class="meta-grid">
                                    <div class="meta-item">
                                        <span class="meta-icon"></span>
                                        <span class="meta-text">{{ project.category?.name }} ПРОВЕРКА 2</span>
                                    </div>
                                    <div class="meta-item">
                                        <span class="meta-icon"></span>
                                        <span class="meta-text">{{ formatDate(project.deadline) }} ПРОВЕРКА</span>
                                    </div>
                                    <div class="meta-item">
                                        <span class="meta-icon"></span>
                                        <span class="meta-text">{{ project.bids_count }} запросов</span>
                                    </div>
                                </div>
                            </div>

                            <!-- Статус и клиент -->
                            <div class="project-footer">
                                <div class="project-client">
                                    <span class="client-avatar">👤</span>
                                    <span class="client-name">{{ project.client.name }}</span>
                                </div>
                                <div class="project-status" :class="`status-${project.status}`">
                                    {{ getStatusText(project.status) }}
                                </div>
                            </div>

                            <!-- Кнопка активации -->
                            <div class="project-actions">
                                <Link
                                    :href="route('projects.show', project.slug)"
                                    class="cyber-btn cyber-btn-outline cyber-btn-full"
                                >
                                    Предпросмотр
                                </Link>
                            </div>

                            <!-- Статус бар -->
                            <div class="status-bar">
                                <div class="status-fill" :style="{ width: `${getStatusProgress(project)}%` }"></div>
                                <div class="status-text cyber-font-orbitron">СТАТУС: {{ getStatusText(project.status) }}</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Пагинация -->
                <div class="cyber-pagination" v-if="projects.links.length > 3">
                    <Component
                        :is="link.url ? 'Link' : 'span'"
                        v-for="link in projects.links"
                        :href="link.url"
                        v-html="link.label"
                        class="cyber-pagination-link"
                        :class="{ 'cyber-pagination-active': link.active, 'cyber-pagination-disabled': !link.url }"
                    />
                </div>

                <!-- Пустое состояние -->
                <div v-if="projects.data.length === 0" class="cyber-empty-state">
                    <div class="cyber-empty-icon"></div>
                    <h3>ПРОЕКТЫ НЕ ОБНАРУЖЕНЫ</h3>
                    <p>Активные проекты отсутствуют. создайте свой проект</p>
                    <Link href="/projects/create" class="cyber-btn cyber-btn-primary" v-if="$page.props.auth.user">
                        СОЗДАТЬ ПРОЕКТ
                    </Link>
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
        projects: Object,
        categories: Array,
        filters: Object
    },
    methods: {
        getStatusText(status) {
            const statusMap = {
                'open': 'АКТИВЕН',
                'in_progress': 'В РАБОТЕ',
                'completed': 'ЗАВЕРШЕН',
                'cancelled': 'ОТКЛОНЕН'
            };
            return statusMap[status] || status;
        },
        formatDate(date) {
            return new Date(date).toLocaleDateString('ru-RU');
        },
        formatPrice(price) {
            return new Intl.NumberFormat('ru-RU').format(price);
        },
        truncateDescription(description) {
            if (!description) return '';
            if (description.length <= 100) return description;
            return description.substring(0, 100) + '...';
        },
        limitedSkills(project) {
            return project.skills_required?.slice(0, 3) || [];
        },
        getStatusProgress(project) {
            // Простая логика для прогресс бара
            const created = new Date(project.created_at);
            const deadline = new Date(project.deadline);
            const now = new Date();

            const total = deadline - created;
            const passed = now - created;

            return Math.min(Math.max((passed / total) * 100, 10), 90);
        }
    }
}
</script>

<style scoped>
.cyber-projects-page {
    background: var(--dark-bg, #070E17);
    color: var(--primary, #73DEE2);
    min-height: 100vh;
    padding: 2rem 0;
    font-family: 'Rajdhani', sans-serif;
}

.container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 1rem;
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
    font-family: 'Orbitron', sans-serif;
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

.cyber-header-actions {
    display: flex;
    gap: 1rem;
}

/* Кнопки */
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
    font-size: 1.1rem;
}

.cyber-font-orbitron {
    font-family: 'Orbitron', sans-serif;
}

/* Сетка проектов */
.cyber-projects-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(380px, 1fr));
    gap: 2rem;
    margin-bottom: 3rem;
}

/* Стили карточек из ProjectCard.vue */
.cyber-project-card {
    background: rgba(7, 14, 23, 0.8);
    border: 1px solid var(--primary, #73DEE2);
    position: relative;
    clip-path: polygon(0 0, calc(100% - 12px) 0, 100% 12px, 100% 100%, 12px 100%, 0 calc(100% - 12px));
    transition: all 0.3s ease;
    overflow: hidden;
}

.cyber-project-card::before {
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

.cyber-project-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 30px rgba(115, 222, 226, 0.3);
    border-color: var(--accent, #A54241);
}

.card-content {
    padding: 1.5rem;
    position: relative;
    z-index: 2;
}

.project-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    gap: 1rem;
    margin-bottom: 1rem;
}

.project-title {
    flex: 1;
    margin: 0;
}

.title-link {
    color: var(--primary, #73DEE2);
    text-decoration: none;
    font-size: 1.2rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 1px;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
    line-height: 1.3;
}

.title-link:hover {
    color: var(--accent, #A54241);
    text-shadow: 0 0 10px var(--accent);
}

.project-budget {
    color: var(--accent, #A54241);
    font-size: 1.3rem;
    font-weight: 700;
    background: rgba(165, 66, 65, 0.1);
    padding: 0.5rem 0.8rem;
    border-radius: 6px;
    white-space: nowrap;
}

.project-description {
    color: #73DEE2;
    font-size: 0.9rem;
    line-height: 1.4;
    margin: 1rem 0;
    position: relative;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

.binary-decoration {
    color: rgba(115, 222, 226, 0.3);
    font-family: 'Courier New', monospace;
    font-size: 0.7rem;
    font-weight: bold;
    margin: 0.2rem 0;
}

.project-skills {
    display: flex;
    flex-wrap: wrap;
    gap: 0.5rem;
    margin: 1rem 0;
}

.skill-tag {
    padding: 0.4rem 0.8rem;
    border-radius: 4px;
    font-size: 0.8rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    border: 1px solid;
    display: flex;
    align-items: center;
    gap: 0.25rem;
}

.skill-tier-1 {
    background: rgba(115, 222, 226, 0.1);
    color: var(--primary);
    border-color: var(--primary);
}

.skill-tier-2 {
    background: rgba(115, 222, 226, 0.2);
    color: var(--primary);
    border-color: var(--primary);
}

.skill-tier-3 {
    background: rgba(165, 66, 65, 0.2);
    color: var(--accent);
    border-color: var(--accent);
}

.skill-more {
    font-size: 0.7rem;
    opacity: 0.7;
}

.project-meta {
    margin: 1rem 0;
}

.meta-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(120px, 1fr));
    gap: 0.8rem;
}

.meta-item {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    color: var(--primary);
    font-size: 0.85rem;
}

.meta-icon {
    font-size: 1rem;
}

/* Футер проекта */
.project-footer {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin: 1rem 0;
    padding-top: 1rem;
    border-top: 1px solid rgba(115, 222, 226, 0.3);
}

.project-client {
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.client-avatar {
    font-size: 1.3rem;
}

.client-name {
    color: var(--primary, #73DEE2);
    font-weight: 500;
    font-size: 0.9rem;
}

.project-status {
    padding: 0.4rem 0.8rem;
    border-radius: 4px;
    font-size: 0.7rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    border: 1px solid;
}

.status-open {
    color: var(--primary, #73DEE2);
    border-color: var(--primary, #73DEE2);
    background: rgba(115, 222, 226, 0.1);
}

.status-in_progress {
    color: #ffc107;
    border-color: #ffc107;
    background: rgba(255, 193, 7, 0.1);
}

.status-completed {
    color: #28a745;
    border-color: #28a745;
    background: rgba(40, 167, 69, 0.1);
}

.status-cancelled {
    color: #dc3545;
    border-color: #dc3545;
    background: rgba(220, 53, 69, 0.1);
}

/* Действия проекта */
.project-actions {
    margin: 1rem 0;
}

/* Статус бар */
.status-bar {
    background: rgba(115, 222, 226, 0.1);
    border: 1px solid var(--primary);
    height: 25px;
    position: relative;
    margin-top: 1rem;
    clip-path: polygon(0 0, calc(100% - 5px) 0, 100% 5px, 100% 100%, 5px 100%, 0 calc(100% - 5px));
}

.status-fill {
    height: 100%;
    background: linear-gradient(90deg, var(--primary), var(--accent));
    position: relative;
    transition: width 0.5s ease;
}

.status-fill::after {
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

.status-text {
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

/* Пагинация */
.cyber-pagination {
    display: flex;
    justify-content: center;
    gap: 0.5rem;
    margin: 3rem 0;
    flex-wrap: wrap;
}

.cyber-pagination-link {
    padding: 0.6rem 1rem;
    border: 1px solid var(--primary, #73DEE2);
    border-radius: 4px;
    text-decoration: none;
    color: var(--primary, #73DEE2);
    transition: all 0.3s ease;
    font-family: 'Rajdhani', sans-serif;
    font-weight: 600;
    background: transparent;
}

.cyber-pagination-link:hover {
    background: var(--primary, #73DEE2);
    color: #070E17;
    box-shadow: 0 0 10px rgba(115, 222, 226, 0.5);
}

.cyber-pagination-active {
    background: var(--primary, #73DEE2);
    color: #070E17;
    border-color: var(--primary, #73DEE2);
}

.cyber-pagination-disabled {
    opacity: 0.5;
    cursor: not-allowed;
    border-color: rgba(115, 222, 226, 0.3);
}

.cyber-pagination-disabled:hover {
    background: transparent;
    color: var(--primary, #73DEE2);
    box-shadow: none;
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

/* Адаптивность */
@media (max-width: 768px) {
    .cyber-page-header {
        flex-direction: column;
        text-align: center;
        align-items: center;
    }

    .cyber-projects-grid {
        grid-template-columns: 1fr;
    }

    .project-header {
        flex-direction: column;
        gap: 0.5rem;
    }

    .project-budget {
        align-self: flex-start;
    }

    .meta-grid {
        grid-template-columns: 1fr;
    }

    .project-footer {
        flex-direction: column;
        gap: 1rem;
        align-items: stretch;
    }

    .cyber-pagination {
        flex-wrap: wrap;
    }

    .cyber-page-title {
        font-size: 2rem;
    }
}

@media (max-width: 480px) {
    .cyber-project-card {
        padding: 0;
    }

    .card-content {
        padding: 1rem;
    }

    .cyber-btn {
        padding: 0.6rem 1.2rem;
        font-size: 0.9rem;
    }

    .cyber-empty-state {
        padding: 2rem 1rem;
    }
}
</style>
