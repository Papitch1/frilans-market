<template>
    <AdminLayout pageTitle="Панель управления">
        <div class="admin-dashboard">
            <!-- Статистика -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon">👥</div>
                    <div class="stat-content">
                        <div class="stat-value">{{ stats.users.total }}</div>
                        <div class="stat-label">Пользователи</div>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon">📋</div>
                    <div class="stat-content">
                        <div class="stat-value">{{ stats.projects.total }}</div>
                        <div class="stat-label">Проекты</div>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon">💰</div>
                    <div class="stat-content">
                        <div class="stat-value">{{ formatPrice(stats.revenue.total) }}</div>
                        <div class="stat-label">Доход</div>
                    </div>
                </div>

                <!-- <div class="stat-card">
                    <div class="stat-icon">📨</div>
                    <div class="stat-content">
                        <div class="stat-value">{{ stats.bids.total }}</div>
                        <div class="stat-label">Заявки</div>
                    </div>
                </div> -->
            </div>

            <!-- Быстрые действия -->
            <div class="quick-actions">
                <h3>Быстрые действия</h3>
                <div class="actions-grid">
                    <Link :href="route('admin.users.index')" class="action-btn">
                        👥 Управление пользователями
                    </Link>
                    <Link :href="route('admin.projects.index')" class="action-btn">
                        📋 Управление проектами
                    </Link>
                    <Link :href="route('admin.categories.index')" class="action-btn">
                        📁 Управление категориями
                    </Link>
                    <Link :href="route('admin.export')" class="action-btn">
                        📊 Экспорт статистики
                    </Link>
                </div>
            </div>

            <!-- Последние проекты -->
            <div class="recent-section">
                <div class="section-header">
                    <h3>Последние проекты</h3>
                    <Link :href="route('admin.projects.index')">Все проекты →</Link>
                </div>
                <div class="projects-list">
                    <div v-for="project in recentProjects" :key="project.id" class="project-item">
                        <div class="project-title">{{ project.title }}</div>
                        <div class="project-meta">
                            <span>👤 {{ project.client.name }}</span>
                            <span>💰 {{ formatPrice(project.budget) }}</span>
                            <span :class="`status-${project.status}`">{{ getStatusText(project.status) }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Последние пользователи -->
            <div class="recent-section">
                <div class="section-header">
                    <h3>Последние пользователи</h3>
                    <Link :href="route('admin.users.index')">Все пользователи →</Link>
                </div>
                <div class="users-list">
                    <div v-for="user in recentUsers" :key="user.id" class="user-item">
                        <div class="user-avatar">{{ user.name.charAt(0) }}</div>
                        <div class="user-info">
                            <div class="user-name">{{ user.name }}</div>
                            <div class="user-email">{{ user.email }}</div>
                            <div class="user-role">{{ getUserRoleText(user.user_type) }}</div>
                        </div>
                        <div class="user-date">{{ formatDate(user.created_at) }}</div>
                    </div>
                </div>
            </div>
        </div>
    </AdminLayout>
</template>

<script>
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { Link } from '@inertiajs/vue3';

export default {
    components: { AdminLayout, Link },
    props: {
        stats: Object,
        recentProjects: Array,
        recentUsers: Array
    },
    methods: {
        formatPrice(price) {
            return new Intl.NumberFormat('ru-RU').format(Math.round(price)) + ' ₽';
        },
        formatDate(date) {
            return new Date(date).toLocaleDateString('ru-RU');
        },
        getStatusText(status) {
            const statusMap = {
                'open': 'Открыт',
                'in_progress': 'В работе',
                'completed': 'Завершен'
            };
            return statusMap[status] || status;
        },
        getUserRoleText(role) {
            const roleMap = {
                'admin': 'Админ',
                'client': 'Клиент',
                'freelancer': 'Фрилансер'
            };
            return roleMap[role] || role;
        }
    }
}
</script>

<style scoped>
.admin-dashboard {
    display: flex;
    flex-direction: column;
    gap: 2rem;
}

/* Статистика */
.stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 1rem;
}

.stat-card {
    background: rgba(115, 222, 226, 0.1);
    border: 1px solid rgba(115, 222, 226, 0.3);
    border-radius: 8px;
    padding: 1.5rem;
    display: flex;
    align-items: center;
    gap: 1rem;
}

.stat-icon {
    font-size: 2rem;
}

.stat-value {
    font-size: 1.8rem;
    font-weight: 700;
    color: #73DEE2;
}

.stat-label {
    font-size: 0.9rem;
    color: rgba(115, 222, 226, 0.8);
}

/* Быстрые действия */
.quick-actions h3 {
    color: #73DEE2;
    margin-bottom: 1rem;
    font-size: 1.1rem;
}

.actions-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 1rem;
}

.action-btn {
    padding: 1rem;
    background: rgba(165, 66, 65, 0.1);
    border: 1px solid rgba(165, 66, 65, 0.3);
    color: #A54241;
    text-decoration: none;
    border-radius: 6px;
    transition: all 0.3s;
    text-align: center;
}

.action-btn:hover {
    background: rgba(165, 66, 65, 0.2);
    transform: translateY(-2px);
}

/* Последние разделы */
.recent-section {
    background: rgba(15, 20, 35, 0.7);
    border: 1px solid rgba(115, 222, 226, 0.2);
    border-radius: 8px;
    padding: 1.5rem;
}

.section-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 1rem;
}

.section-header h3 {
    color: #73DEE2;
    margin: 0;
    font-size: 1.1rem;
}

.section-header a {
    color: #73DEE2;
    text-decoration: none;
    font-size: 0.9rem;
}

.section-header a:hover {
    text-decoration: underline;
}

/* Списки */
.projects-list, .users-list {
    display: flex;
    flex-direction: column;
    gap: 0.75rem;
}

.project-item {
    padding: 1rem;
    background: rgba(115, 222, 226, 0.05);
    border-radius: 6px;
    border: 1px solid rgba(115, 222, 226, 0.1);
}

.project-title {
    font-weight: 600;
    margin-bottom: 0.5rem;
    color: #e0e0ff;
}

.project-meta {
    display: flex;
    gap: 1rem;
    font-size: 0.85rem;
    color: rgba(115, 222, 226, 0.7);
}

.status-open {
    color: #28a745;
}

.status-in_progress {
    color: #ffc107;
}

.status-completed {
    color: #007bff;
}

.user-item {
    display: flex;
    align-items: center;
    gap: 1rem;
    padding: 1rem;
    background: rgba(115, 222, 226, 0.05);
    border-radius: 6px;
    border: 1px solid rgba(115, 222, 226, 0.1);
}

.user-avatar {
    width: 40px;
    height: 40px;
    background: linear-gradient(45deg, #73DEE2, #A54241);
    color: white;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 700;
}

.user-info {
    flex: 1;
}

.user-name {
    font-weight: 600;
    color: #e0e0ff;
}

.user-email {
    font-size: 0.85rem;
    color: rgba(115, 222, 226, 0.7);
    margin-bottom: 0.25rem;
}

.user-role {
    font-size: 0.8rem;
    color: rgba(115, 222, 226, 0.6);
}

.user-date {
    font-size: 0.8rem;
    color: rgba(115, 222, 226, 0.5);
}

/* Адаптивность */
@media (max-width: 768px) {
    .stats-grid {
        grid-template-columns: repeat(2, 1fr);
    }

    .actions-grid {
        grid-template-columns: 1fr;
    }

    .project-meta {
        flex-direction: column;
        gap: 0.25rem;
    }

    .user-item {
        flex-wrap: wrap;
    }
}
</style>
