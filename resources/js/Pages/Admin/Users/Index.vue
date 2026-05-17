<template>
    <AppLayout>
        <div class="cyber-admin-page">
            <div class="container">
                <!-- Заголовок -->
                <div class="cyber-page-header">
                    <div class="cyber-header-content">
                        <h1 class="cyber-page-title cyber-font-orbitron">👥 УПРАВЛЕНИЕ ПОЛЬЗОВАТЕЛЯМИ</h1>
                        <div class="cyber-header-actions">
                            <Link href="/admin/dashboard" class="cyber-btn cyber-btn-secondary">
                                ← НАЗАД
                            </Link>
                            <button @click="exportUsers" class="cyber-btn cyber-btn-accent">
                                📊 ЭКСПОРТ
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Фильтры -->
                <div class="cyber-admin-filters">
                    <div class="filter-group">
                        <input
                            v-model="search"
                            type="text"
                            placeholder="🔍 ПОИСК ПО ИМЕНИ ИЛИ EMAIL..."
                            class="cyber-input"
                            @input="debounceSearch"
                        >
                    </div>
                    <div class="filter-group">
                        <select v-model="roleFilter" class="cyber-select">
                            <option value="">ВСЕ РОЛИ</option>
                            <option value="admin">👑 АДМИН</option>
                            <option value="client">👤 ЗАКАЗЧИК</option>
                            <option value="freelancer">👨‍💻 ФРИЛАНСЕР</option>
                        </select>
                    </div>
                    <div class="filter-group">
                        <select v-model="statusFilter" class="cyber-select">
                            <option value="">ВСЕ СТАТУСЫ</option>
                            <option value="active">✅ АКТИВНЫЕ</option>
                            <option value="blocked">🚫 ЗАБЛОКИРОВАННЫЕ</option>
                        </select>
                    </div>
                </div>

                <!-- Таблица пользователей -->
                <div class="cyber-admin-table">
                    <table class="cyber-table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>ПОЛЬЗОВАТЕЛЬ</th>
                                <th>РОЛЬ</th>
                                <th>СТАТУС</th>
                                <th>ПРОЕКТЫ</th>
                                <th>ЗАЯВКИ</th>
                                <th>РЕГИСТРАЦИЯ</th>
                                <th>ДЕЙСТВИЯ</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="user in filteredUsers" :key="user.id">
                                <td class="id-cell">#{{ user.id }}</td>
                                <td class="user-cell">
                                    <div class="user-info">
                                        <div class="user-avatar">
                                            <span v-if="!user.avatar">{{ user.name.charAt(0) }}</span>
                                            <img v-else :src="user.avatar" :alt="user.name">
                                        </div>
                                        <div class="user-details">
                                            <strong>{{ user.name }}</strong>
                                            <small>{{ user.email }}</small>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span class="user-role" :class="`role-${user.user_type}`">
                                        {{ getUserRoleText(user.user_type) }}
                                    </span>
                                </td>
                                <td>
                                    <span v-if="user.is_blocked" class="status-blocked">
                                        🚫 ЗАБЛОКИРОВАН
                                    </span>
                                    <span v-else class="status-active">
                                        ✅ АКТИВЕН
                                    </span>
                                </td>
                                <td>{{ user.projects_count }}</td>
                                <td>{{ user.bids_count }}</td>
                                <td>{{ formatDate(user.created_at) }}</td>
                                <td class="actions-cell">
                                    <div class="action-buttons">
                                        
                                        <button
                                            @click="showRoleModal(user)"
                                            class="cyber-btn-small cyber-btn-info"
                                        >
                                            🎭
                                        </button>
                                        <button
                                            v-if="user.id !== $page.props.auth.user.id"
                                            @click="confirmDelete(user)"
                                            class="cyber-btn-small cyber-btn-danger"
                                        >
                                            🗑️
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Пагинация -->
                <div v-if="users.meta" class="cyber-pagination">
                    <div class="pagination-info">
                        Показано {{ users.from }} - {{ users.to }} из {{ users.total }}
                    </div>
                    <div class="pagination-controls">
                        <button
                            v-for="link in users.links"
                            :key="link.label"
                            @click="changePage(link.url)"
                            class="pagination-btn"
                            :class="{
                                'active': link.active,
                                'disabled': !link.url
                            }"
                            v-html="link.label"
                        ></button>
                    </div>
                </div>
            </div>

            <!-- Модалка изменения роли -->
            <div v-if="showRoleChangeModal" class="cyber-modal-overlay">
                <div class="cyber-modal">
                    <div class="modal-header">
                        <h3>ИЗМЕНИТЬ РОЛЬ ПОЛЬЗОВАТЕЛЯ</h3>
                        <button @click="closeRoleModal" class="close-btn">×</button>
                    </div>
                    <div class="modal-body">
                        <p>Пользователь: <strong>{{ selectedUser.name }}</strong></p>
                        <div class="role-options">
                            <label v-for="role in ['admin', 'client', 'freelancer']" :key="role">
                                <input
                                    type="radio"
                                    v-model="newUserRole"
                                    :value="role"
                                >
                                <span :class="`role-${role}`">
                                    {{ getUserRoleText(role) }}
                                </span>
                            </label>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button @click="closeRoleModal" class="cyber-btn cyber-btn-secondary">
                            ОТМЕНА
                        </button>
                        <button @click="changeUserRole" class="cyber-btn cyber-btn-primary">
                            СОХРАНИТЬ
                        </button>
                    </div>
                </div>
            </div>

            <!-- Модалка подтверждения удаления -->
            <div v-if="showDeleteModal" class="cyber-modal-overlay">
                <div class="cyber-modal">
                    <div class="modal-header">
                        <h3>ПОДТВЕРЖДЕНИЕ УДАЛЕНИЯ</h3>
                        <button @click="closeDeleteModal" class="close-btn">×</button>
                    </div>
                    <div class="modal-body">
                        <p>Вы уверены, что хотите удалить пользователя <strong>{{ userToDelete.name }}</strong>?</p>
                        <p class="warning-text">⚠️ Это действие нельзя отменить!</p>
                    </div>
                    <div class="modal-footer">
                        <button @click="closeDeleteModal" class="cyber-btn cyber-btn-secondary">
                            ОТМЕНА
                        </button>
                        <button @click="deleteUser" class="cyber-btn cyber-btn-danger">
                            УДАЛИТЬ
                        </button>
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
        users: Object
    },
    data() {
        return {
            search: '',
            roleFilter: '',
            statusFilter: '',
            showRoleChangeModal: false,
            showDeleteModal: false,
            selectedUser: null,
            userToDelete: null,
            newUserRole: '',
            searchTimeout: null
        }
    },
    computed: {
        filteredUsers() {
            return this.users.data;
        }
    },
    methods: {
        formatDate(date) {
            return new Date(date).toLocaleDateString('ru-RU');
        },
        getUserRoleText(role) {
            const roleMap = {
                'admin': '👑 АДМИН',
                'client': '👤 ЗАКАЗЧИК',
                'freelancer': '👨‍💻 ФРИЛАНСЕР'
            };
            return roleMap[role] || role;
        },
        debounceSearch() {
            clearTimeout(this.searchTimeout);
            this.searchTimeout = setTimeout(() => {
                this.performSearch();
            }, 500);
        },
        performSearch() {
            router.get('/admin/users', {
                search: this.search,
                role: this.roleFilter,
                status: this.statusFilter
            }, {
                preserveState: true,
                replace: true
            });
        },
        changePage(url) {
            if (url) {
                router.visit(url);
            }
        },
        showRoleModal(user) {
            this.selectedUser = user;
            this.newUserRole = user.user_type;
            this.showRoleChangeModal = true;
        },
        closeRoleModal() {
            this.showRoleChangeModal = false;
            this.selectedUser = null;
            this.newUserRole = '';
        },
        async changeUserRole() {
            if (!this.selectedUser || !this.newUserRole) return;
            // console.log(this.newUserRole);

            try {
                await router.put(`/admin/users/${this.selectedUser.id}/role`, {
                    user_type: this.newUserRole
                });

                this.closeRoleModal();
                this.$inertia.reload();
            } catch (error) {
                console.error('Ошибка при изменении роли:', error);
            }
        },
        confirmDelete(user) {
            this.userToDelete = user;
            this.showDeleteModal = true;
        },
        closeDeleteModal() {
            this.showDeleteModal = false;
            this.userToDelete = null;
        },
        async deleteUser() {
            if (!this.userToDelete) return;

            try {
                await router.delete(`/admin/users/${this.userToDelete.id}`);
                this.closeDeleteModal();
                this.$inertia.reload();
            } catch (error) {
                console.error('Ошибка при удалении:', error);
            }
        },
        async toggleBlock(user) {
            try {
                await router.put(`/admin/users/${user.id}/block`);
                this.$inertia.reload();
            } catch (error) {
                console.error('Ошибка при блокировке:', error);
            }
        },
        exportUsers() {
            alert('Экспорт в CSV (скоро)');
        }
    }
}
</script>

<style scoped>
/* Стили для таблицы */
.cyber-admin-table {
    overflow-x: auto;
    margin: 2rem 0;
}

.cyber-table {
    width: 100%;
    border-collapse: collapse;
    background: transparent;
}

.cyber-table th {
    background: rgba(115, 222, 226, 0.1);
    color: var(--primary, #73DEE2);
    padding: 1rem;
    text-align: left;
    text-transform: uppercase;
    letter-spacing: 1px;
    font-size: 0.8rem;
    border-bottom: 2px solid var(--primary, #73DEE2);
}

.cyber-table td {
    padding: 1rem;
    border-bottom: 1px solid rgba(115, 222, 226, 0.2);
    color: rgba(115, 222, 226, 0.9);
}

.cyber-table tbody tr:hover {
    background: rgba(115, 222, 226, 0.05);
}

/* Стили ячеек */
.id-cell {
    color: var(--accent, #A54241);
    font-family: 'Orbitron', sans-serif;
    font-weight: bold;
}

.user-cell .user-info {
    display: flex;
    align-items: center;
    gap: 1rem;
}

.user-avatar {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background: var(--primary, #73DEE2);
    color: var(--dark-bg, #070E17);
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: bold;
    border: 2px solid var(--accent, #A54241);
}

.user-avatar img {
    width: 100%;
    height: 100%;
    border-radius: 50%;
    object-fit: cover;
}

.user-details {
    display: flex;
    flex-direction: column;
}

.user-details strong {
    color: var(--primary, #73DEE2);
}

.user-details small {
    color: rgba(115, 222, 226, 0.7);
    font-size: 0.8rem;
}

/* Роли и статусы */
.user-role, .status-blocked, .status-active {
    padding: 0.3rem 0.8rem;
    border-radius: 20px;
    font-size: 0.7rem;
    font-weight: bold;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    display: inline-block;
}

.role-admin {
    background: rgba(40, 167, 69, 0.2);
    color: #28a745;
    border: 1px solid #28a745;
}

.role-client {
    background: rgba(255, 193, 7, 0.2);
    color: #ffc107;
    border: 1px solid #ffc107;
}

.role-freelancer {
    background: rgba(115, 222, 226, 0.2);
    color: var(--primary, #73DEE2);
    border: 1px solid var(--primary, #73DEE2);
}

.status-blocked {
    background: rgba(220, 53, 69, 0.2);
    color: #dc3545;
    border: 1px solid #dc3545;
}

.status-active {
    background: rgba(40, 167, 69, 0.2);
    color: #28a745;
    border: 1px solid #28a745;
}

/* Кнопки действий */
.actions-cell {
    min-width: 200px;
}

.action-buttons {
    display: flex;
    gap: 0.5rem;
    flex-wrap: wrap;
}

.cyber-btn-small {
    padding: 0.5rem;
    font-size: 0.8rem;
    min-width: 40px;
}

/* Фильтры */
.cyber-admin-filters {
    display: flex;
    gap: 1rem;
    margin-bottom: 2rem;
    flex-wrap: wrap;
}

.filter-group {
    flex: 1;
    min-width: 200px;
}

.cyber-input, .cyber-select {
    width: 100%;
    padding: 0.75rem 1rem;
    background: rgba(115, 222, 226, 0.1);
    border: 2px solid var(--primary, #73DEE2);
    border-radius: 6px;
    color: var(--primary, #73DEE2);
    font-family: 'Orbitron', sans-serif;
}

.cyber-input:focus, .cyber-select:focus {
    outline: none;
    border-color: var(--accent, #A54241);
    box-shadow: 0 0 10px rgba(165, 66, 65, 0.5);
}

/* Модальные окна */
.cyber-modal-overlay {
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(7, 14, 23, 0.9);
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 1000;
    backdrop-filter: blur(5px);
}

.cyber-modal {
    background: var(--dark-bg, #070E17);
    border: 2px solid var(--primary, #73DEE2);
    border-radius: 10px;
    max-width: 500px;
    width: 90%;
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
    border-radius: 8px;
    pointer-events: none;
}

.modal-header {
    padding: 1.5rem;
    border-bottom: 1px solid rgba(115, 222, 226, 0.2);
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.modal-header h3 {
    color: var(--primary, #73DEE2);
    margin: 0;
    text-transform: uppercase;
    letter-spacing: 1px;
}

.close-btn {
    background: none;
    border: none;
    color: var(--primary, #73DEE2);
    font-size: 1.5rem;
    cursor: pointer;
    padding: 0;
    width: 30px;
    height: 30px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 50%;
    transition: all 0.3s ease;
}

.close-btn:hover {
    background: rgba(165, 66, 65, 0.2);
    color: var(--accent, #A54241);
}

.modal-body {
    padding: 1.5rem;
}

.role-options {
    display: flex;
    flex-direction: column;
    gap: 0.75rem;
    margin-top: 1rem;
}

.role-options label {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    cursor: pointer;
    padding: 0.75rem;
    border-radius: 6px;
    border: 1px solid rgba(115, 222, 226, 0.2);
    transition: all 0.3s ease;
}

.role-options label:hover {
    border-color: var(--primary, #73DEE2);
    background: rgba(115, 222, 226, 0.05);
}

.role-options input[type="radio"] {
    accent-color: var(--primary, #73DEE2);
}

.warning-text {
    color: var(--accent, #A54241);
    margin-top: 1rem;
    font-weight: bold;
}

.modal-footer {
    padding: 1.5rem;
    border-top: 1px solid rgba(115, 222, 226, 0.2);
    display: flex;
    justify-content: flex-end;
    gap: 1rem;
}

/* Пагинация */
.cyber-pagination {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 1.5rem 0;
    border-top: 1px solid rgba(115, 222, 226, 0.2);
}

.pagination-info {
    color: rgba(115, 222, 226, 0.7);
    font-size: 0.9rem;
}

.pagination-controls {
    display: flex;
    gap: 0.5rem;
}

.pagination-btn {
    padding: 0.5rem 1rem;
    background: rgba(115, 222, 226, 0.1);
    border: 1px solid rgba(115, 222, 226, 0.2);
    color: var(--primary, #73DEE2);
    cursor: pointer;
    border-radius: 4px;
    transition: all 0.3s ease;
    min-width: 40px;
}

.pagination-btn:hover:not(.disabled) {
    background: rgba(115, 222, 226, 0.2);
    border-color: var(--primary, #73DEE2);
}

.pagination-btn.active {
    background: var(--primary, #73DEE2);
    color: var(--dark-bg, #070E17);
    border-color: var(--primary, #73DEE2);
    font-weight: bold;
}

.pagination-btn.disabled {
    opacity: 0.5;
    cursor: not-allowed;
}
</style>
