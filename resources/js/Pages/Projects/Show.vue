<template>
    <AppLayout>
        <div class="cyber-project-page">
            <div class="container">
                <!-- Заголовок страницы -->
                <div class="cyber-page-header">
                    <div class="cyber-header-content">
                        <h1 class="cyber-page-title cyber-font-orbitron"> ПРОЕКТ: {{ project.title.toUpperCase() }}</h1>
                        <p class="cyber-page-subtitle">ДЕТАЛЬНАЯ ИНФОРМАЦИЯ О ПРОЕКТЕ ДЛЯ АКТИВАЦИИ</p>
                    </div>
                </div>

                <div class="cyber-project-layout">
                    <!-- Основная информация -->
                    <div class="cyber-project-main">
                        <!-- Навигация -->
                        <div class="cyber-breadcrumb">
                            <Link href="/projects" class="cyber-breadcrumb-link"> СИСТЕМНЫЙ КАТАЛОГ</Link>
                            <span class="cyber-breadcrumb-separator"></span>
                            <span class="cyber-breadcrumb-current">ПРОЕКТ #{{ project.id }}</span>
                        </div>

                        <!-- Статус и мета-информация -->
                        <div class="cyber-project-meta-grid">
                            <div class="cyber-meta-item">
                                <span class="cyber-meta-label">СЕКТОР СИСТЕМЫ</span>
                                <span class="cyber-meta-value cyber-category">{{ project.category.name.toUpperCase() }}</span>
                            </div>
                            <div class="cyber-meta-item">
                                <span class="cyber-meta-label">СТАТУС ПРОЕКТА</span>
                                <span class="cyber-meta-value cyber-status" :class="`cyber-status-${project.status}`">
                                    {{ getStatusText(project.status) }}
                                </span>
                            </div>
                            <div class="cyber-meta-item">
                                <span class="cyber-meta-label">ПРОСМОТРЫ</span>
                                <span class="cyber-meta-value cyber-views"> {{ project.views }} Просмотров</span>
                            </div>
                        </div>

                        <!-- Описание проекта -->
                        <div class="cyber-project-section">
                            <h3 class="cyber-section-title cyber-font-orbitron">
                                <span class="section-icon"></span>
                                 ТРЕБОВАНИЯ
                            </h3>
                            <div class="cyber-section-content">
                                <p class="cyber-project-description">{{ project.description }}</p>
                            </div>
                        </div>

                        <!-- Детали проекта -->
                        <div class="cyber-project-section">
                            <h3 class="cyber-section-title cyber-font-orbitron">
                                ТЕХНИЧЕСКИЕ ПАРАМЕТРЫ
                            </h3>
                            <div class="cyber-details-grid">
                                <div class="cyber-detail-card">
                                    <div class="cyber-detail-content">
                                        <div class="cyber-detail-label">бюджет</div>
                                        <div class="cyber-detail-value">{{ formatPrice(project.budget) }} ₽.</div>
                                    </div>
                                </div>
                                <div class="cyber-detail-card">
                                    <div class="cyber-detail-content">
                                        <div class="cyber-detail-label">Дедлайн</div>
                                        <div class="cyber-detail-value">ДО {{ formatDate(project.deadline) }}</div>
                                    </div>
                                </div>

                                <Link href='' class="cyber-detail-card">
                                    <div class="cyber-detail-content">
                                        <div class="cyber-detail-label">ЗАПРОСЫ</div>
                                        <div class="cyber-detail-value">{{ project.bids_count }} ЗАПРОСОВ</div>
                                    </div>
                                </Link>
                            </div>
                        </div>

                        <!-- Навыки -->
                        <div class="cyber-project-section" v-if="project.skills_required && project.skills_required.length">
                            <h3 class="cyber-section-title cyber-font-orbitron">
                                <span class="section-icon">🛠️</span>
                                ТРЕБУЕМЫЕ КОМПЕТЕНЦИИ
                            </h3>
                            <div class="cyber-skills-grid">
                                <span
                                    v-for="skill in project.skills_required"
                                    :key="skill"
                                    class="cyber-skill-tag"
                                >
                                    {{ skill.toUpperCase() }}
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- Боковая панель -->
                    <div class="cyber-project-sidebar">
                        <!-- Информация о клиенте -->
                        <div class="cyber-sidebar-card">
                            <h3 class="cyber-card-title cyber-font-orbitron">Клиент проекта</h3>
                            <div class="cyber-client-info">
                                <div class="cyber-client-avatar">👤</div>
                                <div class="cyber-client-details">
                                    <div class="cyber-client-name">{{ project.client.name.toUpperCase() }}</div>
                                    <div class="cyber-client-meta">РЕГИСТРАЦИЯ: {{ formatYear(project.client.created_at) }}</div>
                                </div>
                            </div>
                        </div>

                        <!-- ===== НОВЫЙ БЛОК: КНОПКА ПЕРЕХОДА К ОФОРМЛЕНИЮ ===== -->
                        <div class="cyber-sidebar-card" v-if="hasAcceptedBid && project.status !== 'completed' && project.status !== 'cancelled'">
                            <h3 class="cyber-card-title cyber-font-orbitron">💳 ОФОРМЛЕНИЕ ЗАКАЗА</h3>
                            <p class="cyber-card-description">
                                Выбран исполнитель: <strong>{{ acceptedBid?.freelancer?.name || 'Фрилансер' }}</strong>
                            </p>
                            <div class="cyber-order-info">
                                <div class="cyber-order-row">
                                    <span>Сумма:</span>
                                    <strong>{{ formatPrice(acceptedBid?.amount || project.budget) }} ₽</strong>
                                </div>
                                <div class="cyber-order-row">
                                    <span>Предоплата:</span>
                                    <strong>30% ({{ formatPrice((acceptedBid?.amount || project.budget) * 0.3) }} ₽)</strong>
                                </div>
                                <div class="cyber-order-row">
                                    <span>Остаток:</span>
                                    <strong>{{ formatPrice((acceptedBid?.amount || project.budget) * 0.7) }} ₽</strong>
                                </div>
                            </div>
                            <Link
                                :href="route('checkout.index', { project: project.id, bid: acceptedBidId })"
                                class="cyber-btn cyber-btn-primary cyber-btn-full checkout-btn"
                            >
                                <span class="btn-icon">💰</span>
                                ПЕРЕЙТИ К ОФОРМЛЕНИЮ
                            </Link>
                        </div>

                        <!-- Действия -->
                        <div class="cyber-sidebar-card">
                            <template v-if="$page.props.auth.user && $page.props.auth.user.isFreelancer && !isProjectOwner && project.status === 'open' && !hasApplied">
                                <h3 class="cyber-card-title cyber-font-orbitron"> АКТИВИРОВАТЬ ЗАПРОС</h3>
                                <p class="cyber-card-description">Заинтересовал проект? отправте запрос!</p>

                                <div class="cyber-bid-form">
                                    <div class="cyber-form-group">
                                        <label class="cyber-form-label">ВАШЕ ПРЕДЛОЖЕНИЕ</label>
                                        <textarea
                                            v-model="proposal"
                                            placeholder="Опишите ваш подход к решению задачи..."
                                            class="cyber-form-textarea"
                                            rows="3"
                                            required
                                        ></textarea>
                                    </div>
                                    <button
                                        @click="submitBid"
                                        class="cyber-btn cyber-btn-primary cyber-btn-full"
                                        :disabled="!proposal.trim()"
                                    >
                                        ОТПРАВИТЬ ЗАПРОС
                                    </button>
                                </div>
                            </template>

                            <template v-else-if="hasApplied">
                                <h3 class="cyber-card-title cyber-font-orbitron">✅ ЗАПРОС ОТПРАВЛЕН</h3>
                                <p class="cyber-card-description">Ваш запрос ожидает рассмотрения заказчиком</p>
                                <div class="cyber-status-indicator">
                                    <span class="cyber-status-icon">⏳</span>
                                    ОЖИДАНИЕ ПОДТВЕРЖДЕНИЯ
                                </div>
                            </template>

                            <template v-else-if="isProjectOwner">
                                <h3 class="cyber-card-title cyber-font-orbitron">⚙️ УПРАВЛЕНИЕ ПРОЕКТОМ</h3>
                                <p class="cyber-card-description">Вы являетесь создателем этого системного проекта</p>
                                <div class="cyber-owner-actions">
                                    <button
                                        v-if="project.status === 'open'"
                                        @click="completeProject"
                                        class="cyber-btn cyber-btn-success cyber-btn-full"
                                    >
                                        <span class="btn-icon">✅</span>
                                        ЗАВЕРШИТЬ ПРОЕКТ
                                    </button>
                                    <button
                                        @click="deleteProject"
                                        class="cyber-btn cyber-btn-danger cyber-btn-full"
                                    >
                                        <span class="btn-icon">🗑️</span>
                                        УДАЛИТЬ ПРОЕКТ
                                    </button>
                                </div>
                            </template>

                            <template v-else-if="!$page.props.auth.user">
                                <h3 class="cyber-card-title cyber-font-orbitron">🔒 ТРЕБУЕТСЯ АВТОРИЗАЦИЯ</h3>
                                <p class="cyber-card-description">Для подачи заявки требуется войти в систему</p>
                                <div class="cyber-auth-actions">
                                    <Link href="/login" class="cyber-btn cyber-btn-primary cyber-btn-full">
                                        <span class="btn-icon">🔑</span>
                                        ВОЙТИ В СИСТЕМУ
                                    </Link>
                                    <Link href="/register" class="cyber-btn cyber-btn-outline cyber-btn-full">
                                        <span class="btn-icon">🚀</span>
                                        РЕГИСТРАЦИЯ
                                    </Link>
                                </div>
                            </template>

                            <template v-else-if="project.status !== 'open' && project.status !== 'in_development'">
                                <h3 class="cyber-card-title cyber-font-orbitron">⛔ ПРОЕКТ НЕДОСТУПЕН</h3>
                                <p class="cyber-card-description">Этот проект больше не принимает заявки</p>
                            </template>
                        </div>

                        <!-- Дополнительная информация -->
                        <div class="cyber-sidebar-card">
                            <h3 class="cyber-card-title cyber-font-orbitron">ℹ️ СИСТЕМНАЯ ИНФОРМАЦИЯ</h3>
                            <div class="cyber-info-list">
                                <div class="cyber-info-item">
                                    <span class="cyber-info-label">ID проекта:</span>
                                    <span class="cyber-info-value">#{{ project.id }}</span>
                                </div>
                                <div class="cyber-info-item">
                                    <span class="cyber-info-label">ДАТА СОЗДАНИЯ:</span>
                                    <span class="cyber-info-value">{{ formatDate(project.created_at) }}</span>
                                </div>
                                <div class="cyber-info-item">
                                    <span class="cyber-info-label">СТАТУС:</span>
                                    <span class="cyber-info-value cyber-status-badge" :class="`cyber-status-${project.status}`">
                                        {{ getStatusText(project.status) }}
                                    </span>
                                </div>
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
import { Link, router } from '@inertiajs/vue3';

export default {
    components: { AppLayout, Link },
    props: {
        project: Object,
        canApply: Boolean,
        hasApplied: Boolean,
        acceptedBid: Object,      // Добавлено: принятая заявка
        hasAcceptedBid: Boolean,  // Добавлено: есть ли принятая заявка
        acceptedBidId: Number     // Добавлено: ID принятой заявки
    },
    data() {
        return {
            proposal: ''
        }
    },
    computed: {
        isProjectOwner() {
            return this.$page.props.auth.user && this.$page.props.auth.user.id === this.project.client_id;
        },
        showChatButton() {
            return this.$page.props.auth.user && !this.isProjectOwner;
        }
    },
    methods: {
        getStatusText(status) {
            const statusMap = {
                'open': 'АКТИВЕН',
                'in_progress': 'В РАБОТЕ',
                'in_development': 'В РАЗРАБОТКЕ',
                'completed': 'ЗАВЕРШЕН',
                'cancelled': 'ОТКЛОНЕН',
                'draft': 'ЧЕРНОВИК'
            };
            return statusMap[status] || status;
        },
        formatDate(date) {
            return new Date(date).toLocaleDateString('ru-RU');
        },
        formatYear(date) {
            return new Date(date).getFullYear();
        },
        formatPrice(price) {
            return new Intl.NumberFormat('ru-RU').format(price);
        },
        goToChat() {
            if (!this.$page.props.auth.user) {
                router.visit('/login');
                return;
            }
            if (this.isProjectOwner) {
                alert('Вы не можете написать самому себе');
                return;
            }
            router.visit('/chat');
        },
        submitBid() {
            if (!this.proposal.trim()) {
                alert('Пожалуйста, заполните описание вашего предложения');
                return;
            }
            router.post(`/projects/${this.project.id}/bids`, {
                proposal: this.proposal,
                amount: this.project.budget,
                delivery_time: 14
            }, {
                preserveScroll: true,
            });
        },
        completeProject() {
            if (confirm('Вы уверены, что хотите завершить этот проект?')) {
                router.put(`/projects/${this.project.id}/complete`, {}, {
                    preserveScroll: true
                });
            }
        },
        deleteProject() {
            if (confirm('Вы уверены, что хотите удалить этот проект? Это действие нельзя отменить.')) {
                router.delete(`/projects/${this.project.id}`, {
                    onSuccess: () => {
                        router.visit('/projects');
                    }
                });
            }
        }
    }
}
</script>

<style scoped>
/* ... все существующие стили ... */

/* Добавляем новые стили для блока оформления */

.cyber-order-info {
    background: rgba(115, 222, 226, 0.05);
    border: 1px solid rgba(115, 222, 226, 0.2);
    border-radius: 6px;
    padding: 0.75rem;
    margin-bottom: 1rem;
}

.cyber-order-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 0.5rem 0;
    color: var(--primary, #73DEE2);
    font-size: 0.85rem;
}

.cyber-order-row:not(:last-child) {
    border-bottom: 1px solid rgba(115, 222, 226, 0.1);
}

.cyber-order-row strong {
    color: var(--accent, #A54241);
    font-size: 0.9rem;
}

.checkout-btn {
    margin-top: 0.5rem;
    background: linear-gradient(45deg, #28a745, var(--primary, #73DEE2));
}

.checkout-btn:hover {
    background: linear-gradient(45deg, var(--primary, #73DEE2), #28a745);
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(40, 167, 69, 0.3);
}

.btn-icon {
    font-size: 1rem;
}

/* Стили из предыдущей версии, но добавлю недостающие */
.cyber-container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 1rem;
}

/* Базовые стили */
.cyber-project-page {
    background: var(--dark-bg, #070E17);
    color: var(--primary, #73DEE2);
    min-height: 100vh;
    padding: 2rem 0;
}

/* Хедер */
.cyber-page-header {
    text-align: center;
    margin-bottom: 3rem;
    border-bottom: 2px solid var(--primary, #73DEE2);
    padding-bottom: 2rem;
}

.cyber-page-title {
    font-size: 2.2rem;
    color: var(--primary, #73DEE2);
    margin-bottom: 0.5rem;
    text-transform: uppercase;
    letter-spacing: 2px;
    line-height: 1.2;
}

.cyber-page-subtitle {
    font-size: 1.1rem;
    color: var(--accent, #A54241);
    text-transform: uppercase;
    letter-spacing: 1px;
}

/* Лейаут */
.cyber-project-layout {
    display: grid;
    grid-template-columns: 2fr 1fr;
    gap: 2rem;
    align-items: start;
}

/* Хлебные крошки */
.cyber-breadcrumb {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    margin-bottom: 2rem;
    padding: 1rem;
    background: rgba(115, 222, 226, 0.05);
    border: 1px solid rgba(115, 222, 226, 0.3);
    border-radius: 6px;
    font-size: 0.9rem;
}

.cyber-breadcrumb-link {
    color: var(--primary, #73DEE2);
    text-decoration: none;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    transition: all 0.3s ease;
}

.cyber-breadcrumb-link:hover {
    color: var(--accent, #A54241);
    text-shadow: 0 0 10px rgba(165, 66, 65, 0.5);
}

.cyber-breadcrumb-separator {
    color: var(--accent, #A54241);
    font-weight: bold;
}

.cyber-breadcrumb-current {
    color: rgba(115, 222, 226, 0.7);
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

/* Основной контент */
.cyber-project-main {
    background: transparent;
    border: 2px solid var(--primary, #73DEE2);
    border-radius: 10px;
    padding: 2rem;
    position: relative;
}

.cyber-project-main::before {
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

/* Мета-информация */
.cyber-project-meta-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 1rem;
    margin-bottom: 2rem;
    padding: 1.5rem;
    background: rgba(115, 222, 226, 0.05);
    border: 1px solid rgba(115, 222, 226, 0.2);
    border-radius: 6px;
}

.cyber-meta-item {
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
}

.cyber-meta-label {
    font-size: 0.8rem;
    color: rgba(115, 222, 226, 0.7);
    text-transform: uppercase;
    letter-spacing: 0.5px;
    font-weight: 600;
}

.cyber-meta-value {
    font-size: 0.9rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.cyber-category {
    background: transparent;
    border: 1px solid var(--primary, #73DEE2);
    color: var(--primary, #73DEE2);
    padding: 0.4rem 0.8rem;
    border-radius: 4px;
    display: inline-block;
}

.cyber-status {
    padding: 0.4rem 0.8rem;
    border-radius: 4px;
    border: 1px solid;
    display: inline-block;
}

.cyber-status-open {
    color: var(--primary, #73DEE2);
    border-color: var(--primary, #73DEE2);
    background: rgba(115, 222, 226, 0.1);
}

.cyber-status-in_progress {
    color: #ffc107;
    border-color: #ffc107;
    background: rgba(255, 193, 7, 0.1);
}

.cyber-status-completed {
    color: #28a745;
    border-color: #28a745;
    background: rgba(40, 167, 69, 0.1);
}

.cyber-status-cancelled {
    color: #dc3545;
    border-color: #dc3545;
    background: rgba(220, 53, 69, 0.1);
}

.cyber-views {
    color: rgba(115, 222, 226, 0.8);
}

/* Секции */
.cyber-project-section {
    margin-bottom: 2rem;
    padding: 1.5rem;
    background: rgba(7, 14, 23, 0.5);
    border: 1px solid rgba(115, 222, 226, 0.2);
    border-radius: 6px;
}

.cyber-section-title {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    color: var(--primary, #73DEE2);
    margin-bottom: 1rem;
    text-transform: uppercase;
    letter-spacing: 1px;
    font-size: 1.1rem;
}

.section-icon {
    font-size: 1.2rem;
}

.cyber-section-content {
    color: rgba(115, 222, 226, 0.9);
    line-height: 1.6;
}

.cyber-project-description {
    font-size: 1rem;
    line-height: 1.7;
    white-space: pre-line;
}

/* Детали модуля */
.cyber-details-grid {
    display: grid;
    gap: 1rem;
}

.cyber-detail-card {
    display: flex;
    align-items: center;
    gap: 1rem;
    padding: 1.5rem;
    background: rgba(115, 222, 226, 0.05);
    border: 1px solid rgba(115, 222, 226, 0.2);
    border-radius: 6px;
    transition: all 0.3s ease;
}

.cyber-detail-card:hover {
    border-color: var(--accent, #A54241);
    background: rgba(165, 66, 65, 0.05);
    transform: translateX(5px);
}

.cyber-detail-icon {
    font-size: 2rem;
    flex-shrink: 0;
}

.cyber-detail-content {
    flex: 1;
}

.cyber-detail-label {
    color: rgba(115, 222, 226, 0.7);
    font-size: 0.8rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    margin-bottom: 0.25rem;
}

.cyber-detail-value {
    color: var(--primary, #73DEE2);
    font-weight: 600;
    font-size: 1.1rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

/* Навыки */
.cyber-skills-grid {
    display: flex;
    flex-wrap: wrap;
    gap: 0.5rem;
}

.cyber-skill-tag {
    background: rgba(115, 222, 226, 0.1);
    color: var(--primary, #73DEE2);
    padding: 0.5rem 1rem;
    border-radius: 4px;
    font-weight: 500;
    border: 1px solid rgba(115, 222, 226, 0.3);
    text-transform: uppercase;
    letter-spacing: 0.5px;
    font-size: 0.8rem;
    transition: all 0.3s ease;
}

.cyber-skill-tag:hover {
    background: var(--primary, #73DEE2);
    color: #070E17;
    box-shadow: 0 0 10px rgba(115, 222, 226, 0.5);
    transform: translateY(-2px);
}

/* Боковая панель */
.cyber-project-sidebar {
    position: sticky;
    top: 2rem;
}

.cyber-sidebar-card {
    background: transparent;
    border: 2px solid var(--primary, #73DEE2);
    border-radius: 10px;
    padding: 1.5rem;
    margin-bottom: 1.5rem;
    position: relative;
}

.cyber-sidebar-card::before {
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

.cyber-card-title {
    color: var(--primary, #73DEE2);
    margin-bottom: 1rem;
    text-align: center;
    text-transform: uppercase;
    letter-spacing: 1px;
    font-size: 1rem;
}

.cyber-card-description {
    color: rgba(115, 222, 226, 0.8);
    margin-bottom: 1.5rem;
    text-align: center;
    line-height: 1.5;
    font-size: 0.9rem;
}

/* Информация о клиенте */
.cyber-client-info {
    display: flex;
    align-items: center;
    gap: 1rem;
    margin-bottom: 1rem;
}

.cyber-client-avatar {
    font-size: 2.5rem;
    flex-shrink: 0;
}

.cyber-client-details {
    flex: 1;
}

.cyber-client-name {
    font-weight: 600;
    color: var(--primary, #73DEE2);
    margin-bottom: 0.25rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.cyber-client-meta {
    color: rgba(115, 222, 226, 0.7);
    font-size: 0.8rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

/* Кнопка чата */
.cyber-btn-chat {
    margin-top: 0.5rem;
    font-size: 0.85rem;
    padding: 0.6rem 1rem;
}

/* Форма заявки */
.cyber-bid-form {
    margin-top: 1rem;
}

.cyber-form-group {
    margin-bottom: 1rem;
}

.cyber-form-label {
    display: block;
    color: var(--primary, #73DEE2);
    font-size: 0.8rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    margin-bottom: 0.5rem;
    font-weight: 600;
}

.cyber-form-textarea {
    width: 100%;
    padding: 0.75rem 1rem;
    background: rgba(7, 14, 23, 0.8);
    border: 2px solid var(--primary, #73DEE2);
    border-radius: 6px;
    color: var(--primary, #73DEE2);
    font-family: 'Rajdhani', sans-serif;
    font-size: 0.9rem;
    transition: all 0.3s ease;
    resize: vertical;
    min-height: 80px;
    box-sizing: border-box;
}

.cyber-form-textarea:focus {
    outline: none;
    border-color: var(--accent, #A54241);
    box-shadow: 0 0 15px rgba(165, 66, 65, 0.5);
    background: rgba(7, 14, 23, 0.9);
}

/* Индикатор статуса */
.cyber-status-indicator {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0.5rem;
    padding: 1rem;
    background: rgba(115, 222, 226, 0.1);
    border: 1px solid rgba(115, 222, 226, 0.3);
    border-radius: 6px;
    color: var(--primary, #73DEE2);
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    font-size: 0.9rem;
}

.cyber-status-icon {
    font-size: 1.2rem;
}

/* Действия владельца */
.cyber-owner-actions {
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
}

.cyber-btn-success {
    background: linear-gradient(45deg, #28a745, var(--primary, #73DEE2));
    color: white;
    border: 1px solid #28a745;
}

.cyber-btn-success:hover:not(:disabled) {
    background: linear-gradient(45deg, var(--primary, #73DEE2), #28a745);
    transform: translateY(-2px);
}

.cyber-btn-danger {
    background: linear-gradient(45deg, var(--accent, #A54241), #dc3545);
    color: white;
    border: 1px solid var(--accent, #A54241);
}

.cyber-btn-danger:hover:not(:disabled) {
    background: linear-gradient(45deg, #dc3545, var(--accent, #A54241));
    transform: translateY(-2px);
}

/* Кнопки аутентификации */
.cyber-auth-actions {
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
}

/* Общие кнопки */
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

.cyber-btn-primary {
    background: linear-gradient(45deg, var(--accent, #A54241), var(--primary, #73DEE2));
    color: #070E17;
}

.cyber-btn-primary:hover:not(:disabled) {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(165, 66, 65, 0.5);
}

.cyber-btn-outline {
    background: transparent;
    border: 1px solid var(--primary, #73DEE2);
    color: var(--primary, #73DEE2);
}

.cyber-btn-outline:hover:not(:disabled) {
    background: var(--primary, #73DEE2);
    color: #070E17;
    box-shadow: 0 0 15px rgba(115, 222, 226, 0.5);
}

.cyber-btn-full {
    width: 100%;
}

.cyber-btn:disabled {
    opacity: 0.6;
    cursor: not-allowed;
    transform: none !important;
}

/* Список информации */
.cyber-info-list {
    display: flex;
    flex-direction: column;
    gap: 0.75rem;
}

.cyber-info-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 0.5rem 0;
    border-bottom: 1px solid rgba(115, 222, 226, 0.2);
}

.cyber-info-label {
    color: rgba(115, 222, 226, 0.7);
    font-size: 0.8rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.cyber-info-value {
    color: var(--primary, #73DEE2);
    font-weight: 600;
    font-size: 0.8rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.cyber-status-badge {
    padding: 0.3rem 0.6rem;
    border-radius: 4px;
    font-size: 0.7rem;
}

/* Адаптивность */
@media (max-width: 1024px) {
    .cyber-project-layout {
        grid-template-columns: 1fr;
    }

    .cyber-project-sidebar {
        position: static;
    }
}

@media (max-width: 768px) {
    .cyber-project-main {
        padding: 1.5rem;
    }

    .cyber-page-title {
        font-size: 1.8rem;
    }

    .cyber-project-meta-grid {
        grid-template-columns: 1fr;
    }

    .cyber-detail-card {
        flex-direction: column;
        text-align: center;
        gap: 0.75rem;
    }

    .cyber-client-info {
        flex-direction: column;
        text-align: center;
        gap: 0.75rem;
    }
}

@media (max-width: 480px) {
    .cyber-project-page {
        padding: 1rem 0;
    }

    .cyber-project-main {
        padding: 1rem;
    }

    .cyber-page-title {
        font-size: 1.5rem;
    }

    .cyber-sidebar-card {
        padding: 1rem;
    }

    .cyber-btn {
        padding: 0.6rem 1.2rem;
        font-size: 0.9rem;
    }
}
</style>
