<template>
    <AppLayout>
        <div class="cyber-admin-page">
            <div class="container">
                <!-- Заголовок -->
                <div class="cyber-page-header">
                    <div class="cyber-header-content">
                        <h1 class="cyber-page-title cyber-font-orbitron">📋 УПРАВЛЕНИЕ ПРОЕКТАМИ</h1>
                        <p class="cyber-page-subtitle">МОДЕРАЦИЯ И УДАЛЕНИЕ ПРОЕКТОВ</p>
                    </div>

                    <!-- Кнопка экспорта -->
                    <div class="header-actions">
                        <Link :href="route('admin.export')" class="cyber-btn cyber-btn-primary">
                            <span class="btn-icon">📊</span>
                            <span class="btn-text">ЭКСПОРТ СТАТИСТИКИ</span>
                        </Link>
                    </div>
                </div>

                <!-- Фильтры -->
                <div class="cyber-filters">
                    <div class="filter-group">
                        <input
                            type="text"
                            v-model="filters.search"
                            placeholder="ПОИСК ПРОЕКТОВ..."
                            class="cyber-input"
                            @input="applyFilters"
                        >
                        <select v-model="filters.status" @change="applyFilters" class="cyber-select">
                            <option value="">ВСЕ СТАТУСЫ</option>
                            <option value="open">ОТКРЫТЫЕ</option>
                            <option value="in_progress">В РАБОТЕ</option>
                            <option value="completed">ЗАВЕРШЕННЫЕ</option>
                            <option value="cancelled">ОТМЕНЕННЫЕ</option>
                            <option value="draft">ЧЕРНОВИКИ</option>
                        </select>
                    </div>
                </div>

                <!-- Таблица проектов -->
                <div class="cyber-table-container">
                    <div class="table-wrapper">
                        <table class="cyber-table">
                            <thead>
                                <tr>
                                    <th class="column-id">ID</th>
                                    <th class="column-title">НАЗВАНИЕ</th>
                                    <th class="column-client">ЗАКАЗЧИК</th>
                                    <th class="column-category">КАТЕГОРИЯ</th>
                                    <th class="column-budget">БЮДЖЕТ</th>
                                    <th class="column-status">СТАТУС</th>
                                    <th class="column-bids">ЗАЯВКИ</th>
                                    <th class="column-views">ПРОСМОТРЫ</th>
                                    <th class="column-date">ДАТА</th>
                                    <th class="column-actions">ДЕЙСТВИЯ</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-for="project in projects.data" :key="project.id" class="table-row">
                                    <td class="table-cell column-id">#{{ project.id }}</td>
                                    <td class="table-cell column-title">
                                        <div class="project-title" :title="project.title">
                                            {{ project.title }}
                                        </div>
                                    </td>
                                    <td class="table-cell column-client">
                                        <div class="user-info">
                                            <span class="user-avatar">👤</span>
                                            <span class="user-name">{{ project.client.name }}</span>
                                        </div>
                                    </td>
                                    <td class="table-cell column-category">
                                        <span class="category-badge">
                                            {{ project.category.name }}
                                        </span>
                                    </td>
                                    <td class="table-cell column-budget">
                                        <span class="budget">{{ formatPrice(project.budget) }} ЕД.</span>
                                    </td>
                                    <td class="table-cell column-status">
                                        <span :class="`status-badge status-${project.status}`">
                                            {{ getStatusText(project.status) }}
                                        </span>
                                    </td>
                                    <td class="table-cell column-bids">
                                        {{ project.bids_count || 0 }}
                                    </td>
                                    <td class="table-cell column-views">
                                        {{ project.views || 0 }}
                                    </td>
                                    <td class="table-cell column-date">
                                        {{ formatDate(project.created_at) }}
                                    </td>
                                    <td class="table-cell column-actions">
                                        <div class="action-buttons">
                                            <Link :href="route('projects.show', project.slug)"
                                                   class="cyber-btn cyber-btn-small cyber-btn-outline"
                                                   target="_blank"
                                                   title="Просмотр">
                                                👁️
                                            </Link>
                                            <button @click="confirmDelete(project)"
                                                    class="cyber-btn cyber-btn-small cyber-btn-danger"
                                                    title="Удалить">
                                                🗑️
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <!-- Сообщение если нет проектов -->
                    <div v-if="projects.data.length === 0" class="cyber-empty">
                        <div class="empty-icon">📋</div>
                        <h3>ПРОЕКТЫ НЕ НАЙДЕНЫ</h3>
                        <p>Попробуйте изменить параметры поиска</p>
                    </div>
                </div>

                <!-- Пагинация -->
                <div class="cyber-pagination" v-if="projects.links.length > 3">
                    <div class="pagination-links">
                        <template v-for="link in projects.links">
                            <Link
                                v-if="link.url"
                                :href="link.url"
                                v-html="link.label"
                                class="pagination-link"
                                :class="{ 'active': link.active }"
                            />
                            <span v-else v-html="link.label" class="pagination-disabled"></span>
                        </template>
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
        projects: Object,
        filters: Object,
    },
    data() {
        return {
            filters: this.filters || {
                search: '',
                status: '',
            },
            deletingProject: null,
        }
    },
    methods: {
        applyFilters() {
            router.get(route('admin.projects.index'), this.filters, {
                preserveState: true,
                replace: true,
            });
        },
        formatPrice(price) {
            return new Intl.NumberFormat('ru-RU').format(price);
        },
        formatDate(date) {
            return new Date(date).toLocaleDateString('ru-RU');
        },
        getStatusText(status) {
            const statusMap = {
                'open': 'ОТКРЫТ',
                'in_progress': 'В РАБОТЕ',
                'completed': 'ЗАВЕРШЕН',
                'cancelled': 'ОТМЕНЕН',
                'draft': 'ЧЕРНОВИК'
            };
            return statusMap[status] || status;
        },
        confirmDelete(project) {
            if (confirm(`Вы уверены, что хотите удалить проект "${project.title}"?\nЭто действие нельзя отменить.`)) {
                router.delete(route('admin.projects.delete', project.id), {
                    preserveScroll: true,
                    onSuccess: () => {
                        // Можно добавить уведомление
                    }
                });
            }
        },
        resetFilters() {
            this.filters = {
                search: '',
                status: '',
            };
            this.applyFilters();
        }
    }
}
</script>

<style scoped>
.cyber-admin-page {
    background: var(--dark-bg, #070E17);
    color: var(--primary, #73DEE2);
    min-height: 100vh;
    padding: 1rem 0;
    overflow-x: hidden;
}

.container {
    max-width: 100%;
    margin: 0 auto;
    padding: 0 1rem;
    box-sizing: border-box;
}

/* Заголовок */
.cyber-page-header {
    display: flex;
    flex-wrap: wrap;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 1.5rem;
    border-bottom: 2px solid var(--primary, #73DEE2);
    padding-bottom: 1rem;
    gap: 1rem;
}

.cyber-header-content {
    flex: 1;
    min-width: 300px;
}

.cyber-page-title {
    font-size: 1.5rem;
    color: var(--primary, #73DEE2);
    margin-bottom: 0.5rem;
    text-transform: uppercase;
    letter-spacing: 1px;
    word-break: break-word;
}

.cyber-page-subtitle {
    font-size: 0.8rem;
    color: var(--accent, #A54241);
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.header-actions {
    flex-shrink: 0;
}

/* Фильтры */
.cyber-filters {
    background: rgba(7, 14, 23, 0.7);
    border: 1px solid var(--primary, #73DEE2);
    border-radius: 6px;
    padding: 1rem;
    margin-bottom: 1.5rem;
}

.filter-group {
    display: flex;
    flex-wrap: wrap;
    gap: 1rem;
    align-items: center;
}

.cyber-input {
    flex: 1;
    min-width: 200px;
    background: rgba(7, 14, 23, 0.9);
    border: 1px solid var(--primary, #73DEE2);
    color: var(--primary, #73DEE2);
    padding: 0.75rem 1rem;
    border-radius: 4px;
    font-family: 'Rajdhani', sans-serif;
    font-size: 0.9rem;
    transition: all 0.3s;
    box-sizing: border-box;
}

.cyber-input:focus {
    outline: none;
    border-color: var(--accent, #A54241);
    box-shadow: 0 0 10px rgba(165, 66, 65, 0.5);
}

.cyber-select {
    background: rgba(7, 14, 23, 0.9);
    border: 1px solid var(--primary, #73DEE2);
    color: var(--primary, #73DEE2);
    padding: 0.75rem 1rem;
    border-radius: 4px;
    font-family: 'Rajdhani', sans-serif;
    font-size: 0.9rem;
    min-width: 200px;
    cursor: pointer;
    box-sizing: border-box;
}

.cyber-select:focus {
    outline: none;
    border-color: var(--accent, #A54241);
}

/* Таблица */
.cyber-table-container {
    background: rgba(7, 14, 23, 0.7);
    border: 1px solid var(--primary, #73DEE2);
    border-radius: 6px;
    overflow: hidden;
    margin-bottom: 1.5rem;
    max-width: 100%;
}

.table-wrapper {
    overflow-x: auto;
    -webkit-overflow-scrolling: touch;
    max-width: 100%;
}

.cyber-table {
    width: 100%;
    border-collapse: collapse;
    min-width: 1200px; /* Минимальная ширина для отображения всех столбцов */
}

.cyber-table thead {
    background: rgba(115, 222, 226, 0.1);
    border-bottom: 2px solid var(--primary, #73DEE2);
}

.cyber-table th {
    color: var(--primary, #73DEE2);
    text-transform: uppercase;
    letter-spacing: 1px;
    font-size: 0.75rem;
    padding: 0.75rem 0.5rem;
    text-align: left;
    font-weight: 700;
    white-space: nowrap;
}

.cyber-table tbody tr {
    border-bottom: 1px solid rgba(115, 222, 226, 0.2);
    transition: all 0.3s;
}

.cyber-table tbody tr:hover {
    background: rgba(115, 222, 226, 0.05);
}

.table-cell {
    padding: 0.75rem 0.5rem;
    color: var(--primary, #73DEE2);
    font-size: 0.85rem;
    vertical-align: middle;
    white-space: nowrap;
}

/* Установка минимальных и максимальных ширин для колонок */
.column-id {
    width: 80px;
    min-width: 80px;
    max-width: 80px;
}

.column-title {
    min-width: 200px;
    max-width: 300px;
}

.column-client {
    min-width: 150px;
    max-width: 200px;
}

.column-category {
    width: 120px;
    min-width: 120px;
    max-width: 120px;
}

.column-budget {
    width: 120px;
    min-width: 120px;
    max-width: 120px;
}

.column-status {
    width: 100px;
    min-width: 100px;
    max-width: 100px;
}

.column-bids,
.column-views {
    width: 80px;
    min-width: 80px;
    max-width: 80px;
    text-align: center;
}

.column-date {
    width: 100px;
    min-width: 100px;
    max-width: 100px;
}

.column-actions {
    width: 100px;
    min-width: 100px;
    max-width: 100px;
    position: sticky;
    right: 0;
    background: rgba(7, 14, 23, 0.95);
    z-index: 10;
}

.project-title {
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    max-width: 100%;
}

.user-info {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    white-space: nowrap;
    overflow: hidden;
}

.user-name {
    overflow: hidden;
    text-overflow: ellipsis;
}

.user-avatar {
    font-size: 0.9rem;
    flex-shrink: 0;
}

.category-badge {
    background: rgba(115, 222, 226, 0.1);
    border: 1px solid var(--primary, #73DEE2);
    padding: 0.3rem 0.5rem;
    border-radius: 4px;
    font-size: 0.75rem;
    white-space: nowrap;
    display: inline-block;
    max-width: 100%;
    overflow: hidden;
    text-overflow: ellipsis;
}

.budget {
    color: var(--accent, #A54241);
    font-weight: 700;
    white-space: nowrap;
}

.status-badge {
    padding: 0.3rem 0.5rem;
    border-radius: 4px;
    font-size: 0.7rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    border: 1px solid;
    display: inline-block;
    white-space: nowrap;
    text-align: center;
    width: 100%;
    box-sizing: border-box;
}

.status-open {
    background: rgba(40, 167, 69, 0.1);
    color: #28a745;
    border-color: #28a745;
}

.status-in_progress {
    background: rgba(255, 193, 7, 0.1);
    color: #ffc107;
    border-color: #ffc107;
}

.status-completed {
    background: rgba(0, 123, 255, 0.1);
    color: #007bff;
    border-color: #007bff;
}

.status-cancelled {
    background: rgba(220, 53, 69, 0.1);
    color: #dc3545;
    border-color: #dc3545;
}

.status-draft {
    background: rgba(108, 117, 125, 0.1);
    color: #6c757d;
    border-color: #6c757d;
}

.action-buttons {
    display: flex;
    gap: 0.3rem;
    justify-content: center;
}

/* Кнопки */
.cyber-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 0.5rem;
    padding: 0.5rem 0.75rem;
    font-family: 'Rajdhani', sans-serif;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 1px;
    cursor: pointer;
    transition: all 0.3s;
    border: none;
    border-radius: 4px;
    text-decoration: none;
    font-size: 0.8rem;
    white-space: nowrap;
    flex-shrink: 0;
}

.cyber-btn-primary {
    background: linear-gradient(45deg, var(--accent, #A54241), var(--primary, #73DEE2));
    color: #070E17;
}

.cyber-btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(165, 66, 65, 0.4);
}

.cyber-btn-outline {
    background: transparent;
    border: 1px solid var(--primary, #73DEE2);
    color: var(--primary, #73DEE2);
    padding: 0.3rem 0.6rem;
}

.cyber-btn-outline:hover {
    background: var(--primary, #73DEE2);
    color: #070E17;
}

.cyber-btn-danger {
    background: rgba(165, 66, 65, 0.2);
    border: 1px solid var(--accent, #A54241);
    color: var(--accent, #A54241);
    padding: 0.3rem 0.6rem;
}

.cyber-btn-danger:hover {
    background: var(--accent, #A54241);
    color: #070E17;
}

.cyber-btn-small {
    min-width: 36px;
    height: 36px;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 0;
}

.btn-text {
    white-space: nowrap;
}

/* Пагинация */
.cyber-pagination {
    display: flex;
    justify-content: center;
    margin-top: 1.5rem;
    flex-wrap: wrap;
}

.pagination-links {
    display: flex;
    gap: 0.3rem;
    flex-wrap: wrap;
    justify-content: center;
}

.pagination-link,
.pagination-disabled {
    padding: 0.4rem 0.6rem;
    border: 1px solid var(--primary, #73DEE2);
    border-radius: 4px;
    color: var(--primary, #73DEE2);
    text-decoration: none;
    transition: all 0.3s;
    min-width: 36px;
    text-align: center;
    font-size: 0.8rem;
    flex-shrink: 0;
}

.pagination-link:hover {
    background: rgba(115, 222, 226, 0.1);
}

.pagination-link.active {
    background: var(--primary, #73DEE2);
    color: #070E17;
    font-weight: 700;
}

.pagination-disabled {
    opacity: 0.5;
    cursor: not-allowed;
}

/* Пустое состояние */
.cyber-empty {
    text-align: center;
    padding: 2rem;
    color: var(--primary, #73DEE2);
}

.empty-icon {
    font-size: 2.5rem;
    margin-bottom: 1rem;
}

.cyber-empty h3 {
    font-size: 1.1rem;
    margin-bottom: 0.5rem;
    text-transform: uppercase;
    letter-spacing: 1px;
}

.cyber-empty p {
    opacity: 0.8;
    font-size: 0.85rem;
}

/* Адаптивность */
@media (max-width: 768px) {
    .container {
        padding: 0 0.5rem;
    }

    .cyber-page-header {
        flex-direction: column;
        align-items: stretch;
    }

    .cyber-header-content {
        min-width: 100%;
    }

    .header-actions {
        width: 100%;
    }

    .cyber-btn {
        width: 100%;
        justify-content: center;
    }

    .filter-group {
        flex-direction: column;
    }

    .cyber-input,
    .cyber-select {
        width: 100%;
        min-width: 100%;
    }

    .cyber-table th,
    .table-cell {
        padding: 0.5rem 0.3rem;
        font-size: 0.75rem;
    }

    .column-actions {
        position: sticky;
        right: 0;
        background: rgba(7, 14, 23, 0.95);
        box-shadow: -2px 0 5px rgba(0,0,0,0.5);
    }
}

@media (max-width: 480px) {
    .cyber-page-title {
        font-size: 1.2rem;
    }

    .cyber-btn {
        font-size: 0.75rem;
        padding: 0.4rem 0.6rem;
    }

    .action-buttons {
        flex-direction: column;
        gap: 0.2rem;
    }

    .cyber-btn-small {
        min-width: 32px;
        height: 32px;
    }
}
</style>
