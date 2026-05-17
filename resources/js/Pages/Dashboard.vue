<template>
    <AppLayout>
        <div class="cyber-dashboard">
            <div class="container">
                <!-- Хедер -->
                <div class="cyber-header">
                    <div class="header-top">
                        <div>
                            <h1 class="cyber-title"> ЛИЧНЫЙ КАБИНЕТ</h1>
                            <p class="cyber-subtitle">ДОБРО ПОЖАЛОВАТЬ, {{ $page.props.auth.user?.name }}!</p>
                        </div>
                        <div v-if="$page.props.auth.user?.user_type === 'admin'" class="admin-panel-btn-wrapper">
                            <Link :href="route('admin.dashboard')" class="cyber-btn cyber-btn-admin">
                                <span class="btn-icon"></span>
                                АДМИН-ПАНЕЛЬ
                            </Link>
                        </div>
                    </div>
                </div>

                <!-- Статистика -->
                <div class="cyber-stats-grid">
                    <div class="cyber-stat-card">
                        <div class="stat-content">
                            <div class="stat-number">{{ userStats.totalProjects }}</div>
                            <div class="stat-label">ВСЕГО ПРОЕКТОВ</div>
                        </div>
                        <div class="stat-progress">
                            <div class="progress-bar">
                                <div class="progress-fill" :style="{ width: (userStats.totalProjects / 10) * 100 + '%' }"></div>
                            </div>
                        </div>
                    </div>
                    <div class="cyber-stat-card">
                        <div class="stat-content">
                            <div class="stat-number">{{ userStats.activeProjects }}</div>
                            <div class="stat-label">АКТИВНЫХ ПРОЕКТОВ</div>
                        </div>
                        <div class="stat-progress">
                            <div class="progress-bar">
                                <div class="progress-fill" :style="{ width: (userStats.activeProjects / 5) * 100 + '%' }"></div>
                            </div>
                        </div>
                    </div>
                    <div class="cyber-stat-card">
                        <div class="stat-content">
                            <div class="stat-number">{{ userStats.completedProjects }}</div>
                            <div class="stat-label">ЗАВЕРШЕННЫХ</div>
                        </div>
                        <div class="stat-progress">
                            <div class="progress-bar">
                                <div class="progress-fill" :style="{ width: (userStats.completedProjects / 5) * 100 + '%' }"></div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Для заказчиков -->
                <div v-if="$page.props.auth.user?.isClient" class="cyber-section">
                    <div class="cyber-section-header">
                        <h2> МОИ ПРОЕКТЫ</h2>
                        <Link :href="route('projects.create')" class="cyber-btn cyber-btn-primary">
                             СОЗДАТЬ ПРОЕКТ
                        </Link>
                    </div>

                    <div v-if="projects && projects.length" class="cyber-projects-grid">
                        <div
                            v-for="project in projects"
                            :key="project.id"
                            class="cyber-project-card"
                        >
                            <div class="project-header">
                                <h3>
                                    <Link :href="route('projects.show', project.slug)" class="project-link">
                                        {{ project.title }}
                                    </Link>
                                </h3>
                                <span :class="`cyber-status cyber-status-${project.status}`">
                                    {{ getStatusText(project.status) }}
                                </span>
                            </div>
                            <p class="project-description">{{ truncateDescription(project.description) }}</p>
                            <div class="project-meta">
                                <span class="budget">💰 {{ formatPrice(project.budget) }} руб.</span>
                                <span class="bids">📨 {{ project.bids_count || 0 }} заявок</span>
                                <span class="category" v-if="project.category">📁 {{ project.category.name }}</span>
                            </div>
                            <div class="project-actions">
                                <Link
                                    :href="route('projects.show', project.slug)"
                                    class="cyber-btn cyber-btn-outline"
                                >
                                    ПРОСМОТР
                                </Link>

                                <!-- Кнопки управления проектом -->
                                <div class="project-management" v-if="project.status !== 'completed'">
                                    <button
                                        v-if="project.status === 'open'"
                                        @click="completeProject(project.id)"
                                        class="cyber-btn cyber-btn-success"
                                    >
                                         ЗАВЕРШИТЬ
                                    </button>
                                    <button
                                        @click="deleteProject(project.id)"
                                        class="cyber-btn cyber-btn-danger"
                                    >
                                         УДАЛИТЬ
                                    </button>
                                </div>
                                <div v-else class="project-management">
                                    <button
                                        @click="deleteProject(project.id)"
                                        class="cyber-btn cyber-btn-danger"
                                    >
                                         УДАЛИТЬ
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div v-else class="cyber-empty-state">
                        <div class="empty-icon">📋</div>
                        <h3>У ВАС ЕЩЕ НЕТ ПРОЕКТОВ</h3>
                        <p>Создайте первый проект чтобы найти исполнителей</p>
                        <Link :href="route('projects.create')" class="cyber-btn cyber-btn-primary">
                            СОЗДАТЬ ПРОЕКТ
                        </Link>
                    </div>
                </div>

                <!-- Для фрилансеров -->
                <div v-else class="cyber-section">
                    <div class="cyber-section-header">
                        <h2> МОИ ЗАЯВКИ</h2>
                        <Link :href="route('projects.index')" class="cyber-btn cyber-btn-primary">
                             НАЙТИ ПРОЕКТЫ
                        </Link>
                    </div>

                    <div v-if="bids && bids.length" class="cyber-bids-list">
                        <div
                            v-for="bid in bids"
                            :key="bid.id"
                            class="cyber-bid-card"
                        >
                            <div class="bid-header">
                                <h3>
                                    <Link :href="route('projects.show', bid.project.slug)" class="project-link">
                                        {{ bid.project?.title }}
                                    </Link>
                                </h3>
                                <span :class="`cyber-status cyber-status-${bid.status}`">
                                    {{ getBidStatusText(bid.status) }}
                                </span>
                            </div>
                            <p class="bid-proposal">{{ truncateDescription(bid.proposal, 100) }}</p>
                            <div class="bid-meta">
                                <span> Предложил: {{ formatPrice(bid.amount) }} руб.</span>
                                <span> Срок: {{ bid.delivery_time }} дней</span>
                            </div>
                            <div class="project-info" v-if="bid.project">
                                Бюджет проекта: {{ formatPrice(bid.project.budget) }} руб. |
                                Категория: {{ bid.project.category?.name }}
                            </div>
                        </div>
                    </div>
                    <div v-else class="cyber-empty-state">
                        <div class="empty-icon"></div>
                        <h3>У ВАС ЕЩЕ НЕТ ЗАЯВОК</h3>
                        <p>Найдите подходящий проект и подайте заявку</p>
                        <Link :href="route('projects.index')" class="cyber-btn cyber-btn-primary">
                            НАЙТИ ПРОЕКТЫ
                        </Link>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>

<script>
import AppLayout from '@/Layouts/AppLayout.vue';
import { Link, router } from '@inertiajs/vue3';

export default {
    components: { AppLayout, Link },
    props: {
        projects: Array,
        bids: Array
    },
    data() {
        return {
            userStats: {
                totalProjects: this.projects?.length || 0,
                activeProjects: this.projects?.filter(p => p.status === 'open').length || 0,
                completedProjects: this.projects?.filter(p => p.status === 'completed').length || 0
            }
        }
    },
    methods: {
        getStatusText(status) {
            const statusMap = {
                'draft': 'ЧЕРНОВИК',
                'open': 'ОТКРЫТ',
                'in_progress': 'В РАБОТЕ',
                'completed': 'ЗАВЕРШЕН',
                'cancelled': 'ОТМЕНЕН'
            };
            return statusMap[status] || status;
        },
        getBidStatusText(status) {
            const statusMap = {
                'pending': 'НА РАССМОТРЕНИИ',
                'accepted': 'ПРИНЯТА',
                'rejected': 'ОТКЛОНЕНА'
            };
            return statusMap[status] || status;
        },
        truncateDescription(text, length = 150) {
            if (!text) return '';
            return text.length > length ? text.substring(0, length) + '...' : text;
        },
        formatPrice(price) {
            if (!price) return '0';
            return new Intl.NumberFormat('ru-RU').format(price);
        },

        // Управление проектами
        async completeProject(projectId) {
            if (confirm('Вы уверены, что хотите завершить этот проект?')) {
                try {
                    await router.put(route('projects.complete', projectId));
                    router.reload({ only: ['projects'] });
                } catch (error) {
                    alert('Ошибка при завершении проекта');
                }
            }
        },

        async deleteProject(projectId) {
            if (confirm('Вы уверены, что хотите удалить этот проект? Это действие нельзя отменить.')) {
                try {
                    await router.delete(route('projects.destroy', projectId));
                    router.reload({ only: ['projects'] });
                } catch (error) {
                    alert('Ошибка при удалении проекта');
                }
            }
        }
    }
}
</script>

<style scoped>
/* Киберпанк CSS переменные */
.cyber-dashboard {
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

/* Хедер */
.cyber-header {
    margin-bottom: 3rem;
    border-bottom: 2px solid var(--primary, #73DEE2);
    padding-bottom: 2rem;
}

.header-top {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 1.5rem;
}

.header-top > div:first-child {
    flex: 1;
    text-align: left;
}

.admin-panel-btn-wrapper {
    display: flex;
    align-items: center;
}

.cyber-title {
    font-family: 'Orbitron', sans-serif;
    font-size: 2.5rem;
    color: var(--primary, #73DEE2);
    margin-bottom: 0.5rem;
    text-transform: uppercase;
    letter-spacing: 2px;
}

.cyber-subtitle {
    color: var(--accent, #A54241);
    font-size: 1.125rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 1px;
}

/* Статистика */
.cyber-stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 1.5rem;
    margin-bottom: 3rem;
}

.cyber-stat-card {
    background: transparent;
    border: 2px solid var(--primary, #73DEE2);
    padding: 1.5rem;
    border-radius: 8px;
    display: flex;
    align-items: center;
    gap: 1rem;
    position: relative;
    overflow: hidden;
    transition: all 0.3s ease;
}

.cyber-stat-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(115, 222, 226, 0.3);
    border-color: var(--accent, #A54241);
    background: rgba(7, 14, 23, 0.3);
}

.cyber-stat-card::before {
    content: '';
    position: absolute;
    top: 2px;
    left: 2px;
    right: 2px;
    bottom: 2px;
    border: 1px solid var(--accent, #A54241);
    border-radius: 6px;
    pointer-events: none;
    opacity: 0.7;
}

.stat-icon {
    font-size: 2rem;
    flex-shrink: 0;
}

.stat-content {
    flex: 1;
}

.stat-number {
    font-family: 'Orbitron', sans-serif;
    font-size: 1.8rem;
    font-weight: bold;
    color: var(--primary, #73DEE2);
    margin-bottom: 0.25rem;
}

.stat-label {
    color: var(--primary, #73DEE2);
    font-size: 0.875rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    opacity: 0.8;
}

.stat-progress {
    width: 80px;
    flex-shrink: 0;
}

.progress-bar {
    width: 100%;
    height: 6px;
    background: rgba(115, 222, 226, 0.1);
    border: 1px solid var(--primary, #73DEE2);
    border-radius: 3px;
    position: relative;
    overflow: hidden;
}

.progress-fill {
    height: 100%;
    background: linear-gradient(90deg, var(--primary, #73DEE2), var(--accent, #A54241));
    border-radius: 2px;
    transition: width 0.5s ease;
    position: relative;
}

.progress-fill::after {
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

/* Секции */
.cyber-section {
    background: transparent;
    border: 2px solid var(--primary, #73DEE2);
    padding: 2rem;
    border-radius: 10px;
    margin-bottom: 2rem;
    position: relative;
}

.cyber-section::before {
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

.cyber-section-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 2rem;
    border-bottom: 1px solid rgba(115, 222, 226, 0.3);
    padding-bottom: 1rem;
}

.cyber-section-header h2 {
    color: var(--primary, #73DEE2);
    margin: 0;
    font-family: 'Orbitron', sans-serif;
    text-transform: uppercase;
    letter-spacing: 1px;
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
    background: var(--yellow, #FCEE0A);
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
}

.cyber-btn-success {
    background: transparent;
    border: 1px solid var(--accent, #A54241);
    color: var(--primary, #73DEE2);
}

.cyber-btn-success:hover {
    transform: translateY(-2px);
    /* box-shadow: 0 5px 15px rgba(40, 167, 69, 0.5); */
}

.cyber-btn-danger {
    background: transparent;
    border: 1px solid var(--accent, #A54241);
    color: var(--primary, #73DEE2);
}

.cyber-btn-danger:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(220, 53, 69, 0.5);
}

.cyber-btn-admin {
    background: linear-gradient(45deg, #8B4513, #D2691E);
    border: none;
    color: #FFD700;
    font-weight: 700;
}

.cyber-btn-admin:hover {
    background: linear-gradient(45deg, #D2691E, #FF8C00);
    color: #070E17;
    box-shadow: 0 5px 20px rgba(255, 140, 0, 0.6);
    transform: translateY(-2px);
}

.btn-icon {
    font-size: 1.2rem;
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

/* Сетки проектов и заявок */
.cyber-projects-grid,
.cyber-bids-list {
    display: grid;
    gap: 1.5rem;
}

.cyber-project-card,
.cyber-bid-card {
    background: transparent;
    border: 2px solid var(--primary, #73DEE2);
    border-radius: 8px;
    padding: 1.5rem;
    transition: all 0.3s ease;
    position: relative;
}

.cyber-project-card:hover,
.cyber-bid-card:hover {
    transform: translateX(5px);
    border-color: var(--accent, #A54241);
    background: rgba(7, 14, 23, 0.2);
}

.cyber-project-card::before,
.cyber-bid-card::before {
    content: '';
    position: absolute;
    top: 2px;
    left: 2px;
    right: 2px;
    bottom: 2px;
    border: 1px solid var(--accent, #A54241);
    border-radius: 6px;
    pointer-events: none;
    opacity: 0;
    transition: opacity 0.3s ease;
}

.cyber-project-card:hover::before,
.cyber-bid-card:hover::before {
    opacity: 0.7;
}

.project-header,
.bid-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    margin-bottom: 1rem;
}

.project-header h3,
.bid-header h3 {
    margin: 0;
    color: var(--primary, #73DEE2);
    flex: 1;
    margin-right: 1rem;
    font-weight: 600;
}

.project-link {
    color: var(--primary, #73DEE2);
    text-decoration: none;
    transition: all 0.3s ease;
}

.project-link:hover {
    color: var(--accent, #A54241);
}

/* Управление проектами */
.project-actions {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 1rem;
    margin-top: 1rem;
}

.project-management {
    display: flex;
    gap: 0.5rem;
    flex-wrap: wrap;
}

/* Статусы */
.cyber-status {
    padding: 0.4rem 0.8rem;
    border-radius: 4px;
    font-size: 0.7rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    border: 1px solid;
    background: transparent;
}

.cyber-status-draft {
    color: #6c757d;
    border-color: #6c757d;
}

.cyber-status-open {
    color: var(--primary, #73DEE2);
    border-color: var(--primary, #73DEE2);
}

.cyber-status-in_progress {
    color: #ffc107;
    border-color: #ffc107;
}

.cyber-status-completed {
    color: #28a745;
    border-color: #28a745;
}

.cyber-status-cancelled {
    color: #dc3545;
    border-color: #dc3545;
}

.cyber-status-pending {
    color: #ffc107;
    border-color: #ffc107;
}

.cyber-status-accepted {
    color: #28a745;
    border-color: #28a745;
}

.cyber-status-rejected {
    color: #dc3545;
    border-color: #dc3545;
}

/* Описания и мета-данные */
.project-description,
.bid-proposal {
    color: var(--primary, #73DEE2);
    margin-bottom: 1rem;
    line-height: 1.5;
    opacity: 0.9;
}

.project-meta,
.bid-meta {
    display: flex;
    gap: 1rem;
    margin-bottom: 1rem;
    font-size: 0.875rem;
    color: var(--primary, #73DEE2);
    opacity: 0.8;
    flex-wrap: wrap;
}

.project-info {
    background: rgba(7, 14, 23, 0.3);
    padding: 0.75rem;
    border-radius: 6px;
    font-size: 0.875rem;
    color: var(--primary, #73DEE2);
    opacity: 0.8;
    border: 1px solid rgba(115, 222, 226, 0.3);
}

/* Пустые состояния */
.cyber-empty-state {
    text-align: center;
    padding: 3rem;
    color: var(--primary, #73DEE2);
    border: 2px dashed var(--primary, #73DEE2);
    border-radius: 10px;
    margin: 1rem 0;
}

.empty-icon {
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

/* Анимации */
@keyframes scan {
    0% { transform: translateX(-100%); }
    100% { transform: translateX(100%); }
}

/* Адаптивность */
@media (max-width: 768px) {
    .cyber-section-header {
        flex-direction: column;
        gap: 1rem;
        align-items: stretch;
    }

    .project-header,
    .bid-header {
        flex-direction: column;
        gap: 0.5rem;
    }

    .project-meta,
    .bid-meta {
        flex-direction: column;
        gap: 0.5rem;
    }

    .project-actions {
        flex-direction: column;
        align-items: stretch;
    }

    .project-management {
        justify-content: center;
    }

    .cyber-stats-grid {
        grid-template-columns: 1fr;
    }

    .cyber-title {
        font-size: 2rem;
    }

    .cyber-section {
        padding: 1rem;
    }

    .header-top {
        flex-direction: column;
        text-align: center;
    }

    .header-top > div:first-child {
        text-align: center;
    }

    .admin-panel-btn-wrapper {
        width: 100%;
        justify-content: center;
    }
}

@media (max-width: 480px) {
    .cyber-project-card,
    .cyber-bid-card {
        padding: 1rem;
    }

    .cyber-btn {
        padding: 0.6rem 1.2rem;
        font-size: 0.9rem;
    }

    .cyber-stat-card {
        padding: 1rem;
        flex-direction: column;
        text-align: center;
    }

    .stat-progress {
        width: 100%;
    }
}
</style>
