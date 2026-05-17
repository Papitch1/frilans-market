<!-- resources/js/Layouts/AdminLayout.vue -->
<template>
    <div class="cyber-admin-layout">
        <!-- Боковое меню админ-панели -->
        <aside class="cyber-admin-sidebar">
            <!-- Заголовок админ-панели -->
            <div class="admin-sidebar-header">
                <div class="admin-logo">
                    <span class="admin-logo-icon"></span>
                    <div class="admin-logo-text">
                        <span class="admin-logo-title">ADMIN</span>
                        <span class="admin-logo-subtitle">CONTROL PANEL</span>
                    </div>
                </div>
                <div class="admin-user-info">
                    <div class="admin-avatar"></div>
                    <div class="admin-user-details">
                        <span class="admin-user-name">{{ $page.props.auth.user.name }}</span>
                        <span class="admin-user-role">АДМИНИСТРАТОР</span>
                        <span class="admin-user-status">
                            <span class="status-indicator active"></span>
                            ONLINE
                        </span>
                    </div>
                </div>
            </div>

            <!-- Навигация админ-панели -->
            <nav class="admin-sidebar-nav">
                <div class="nav-section">
                    <h4 class="nav-section-title">ГЛАВНОЕ</h4>
                    <Link :href="route('admin.dashboard')"
                           class="admin-nav-link"
                           :class="{ 'active': $page.url === '/admin/dashboard' }">
                        <span class="nav-icon">📊</span>
                        ДАШБОРД
                    </Link>
                </div>

                <div class="nav-section">
                    <h4 class="nav-section-title">УПРАВЛЕНИЕ</h4>
                    <Link :href="route('admin.users.index')"
                           class="admin-nav-link"
                           :class="{ 'active': $page.url.includes('/admin/users') }">
                        <span class="nav-icon">👥</span>
                        ПОЛЬЗОВАТЕЛИ
                    </Link>
                    <Link :href="route('admin.projects.index')"
                           class="admin-nav-link"
                           :class="{ 'active': $page.url.includes('/admin/projects') }">
                        <span class="nav-icon">📋</span>
                        ПРОЕКТЫ
                    </Link>
                    <Link :href="route('admin.categories.index')"
                           class="admin-nav-link"
                           :class="{ 'active': $page.url.includes('/admin/categories') }">
                        <span class="nav-icon">📁</span>
                        КАТЕГОРИИ
                    </Link>
                </div>

                <div class="nav-section">
                    <h4 class="nav-section-title">АНАЛИТИКА</h4>
                    <Link :href="route('admin.export')"
                           class="admin-nav-link">
                        <span class="nav-icon">📊</span>
                        ЭКСПОРТ
                    </Link>
                    <a href="#" class="admin-nav-link" @click.prevent="generateReport">
                        <span class="nav-icon">📈</span>
                        ОТЧЕТ
                    </a>
                </div>



                <!-- Кнопка выхода -->
                <div class="nav-section logout-section">
                    <Link :href="route('logout')"
                           method="post"
                           as="button"
                           class="admin-nav-link logout-link">
                        <span class="nav-icon">🚪</span>
                        ВЫХОД
                    </Link>
                </div>
            </nav>

            <!-- Статус системы -->
            <div class="system-status-sidebar">
                <div class="status-header">
                    <span class="status-title">СТАТУС СИСТЕМЫ</span>
                    <span class="status-time">{{ currentTime }}</span>
                </div>
                <div class="status-items">
                    <div class="status-item">
                        <span class="status-label">СЕРВЕР</span>
                        <span class="status-value" :class="{ 'online': systemOnline }">
                            {{ systemOnline ? 'ОПЕРАЦИОНЕН' : 'ОШИБКА' }}
                        </span>
                    </div>
                    <div class="status-item">
                        <span class="status-label">БАЗА ДАННЫХ</span>
                        <span class="status-value online">АКТИВНА</span>
                    </div>
                    <div class="status-item">
                        <span class="status-label">ЗАГРУЗКА CPU</span>
                        <span class="status-value" :class="{
                            'normal': cpuLoad < 70,
                            'warning': cpuLoad >= 70 && cpuLoad < 90,
                            'critical': cpuLoad >= 90
                        }">
                            {{ cpuLoad }}%
                        </span>
                    </div>
                    <div class="status-item">
                        <span class="status-label">ПАМЯТЬ</span>
                        <span class="status-value" :class="{
                            'normal': memoryUsage < 80,
                            'warning': memoryUsage >= 80 && memoryUsage < 95,
                            'critical': memoryUsage >= 95
                        }">
                            {{ memoryUsage }}%
                        </span>
                    </div>
                </div>
            </div>
        </aside>

        <!-- Основной контент -->
        <main class="cyber-admin-main">
            <!-- Верхняя панель -->
            <header class="admin-main-header">
                <div class="header-left">
                    <button @click="toggleSidebar" class="sidebar-toggle">
                        <span class="toggle-icon">☰</span>
                    </button>
                    <div class="breadcrumbs">
                        <Link href="/admin/dashboard" class="breadcrumb-item">ГЛАВНАЯ</Link>
                        <span class="breadcrumb-divider">/</span>
                        <span class="breadcrumb-current">{{ pageTitle }}</span>
                    </div>
                </div>

                <div class="header-right">
                    <!-- Быстрые действия -->
                    <div class="quick-actions">
                        <button @click="showNotifications" class="quick-action-btn" title="Уведомления">
                            <span class="action-icon">🔔</span>
                            <span v-if="unreadNotifications > 0" class="action-badge">
                                {{ unreadNotifications }}
                            </span>
                        </button>
                        <button @click="refreshData" class="quick-action-btn" title="Обновить">
                            <span class="action-icon">🔄</span>
                        </button>
                        <button @click="exportData" class="quick-action-btn" title="Экспорт">
                            <span class="action-icon">📥</span>
                        </button>
                    </div>

                    <!-- Поиск -->
                    <div class="admin-search">
                        <input
                            type="text"
                            v-model="searchQuery"
                            placeholder="БЫСТРЫЙ ПОИСК..."
                            class="search-input"
                            @keyup.enter="quickSearch"
                        >
                        <button @click="quickSearch" class="search-btn">
                            <span class="search-icon">🔍</span>
                        </button>
                    </div>
                </div>
            </header>

            <!-- Flash сообщения -->
            <transition name="slide-down">
                <div v-if="$page.props.flash.message || $page.props.flash.error || $page.props.flash.info"
                     class="admin-flash-message"
                     :class="{
                        'success': $page.props.flash.message,
                        'error': $page.props.flash.error,
                        'info': $page.props.flash.info
                     }">
                    <div class="flash-content">
                        <span class="flash-icon">
                            {{ $page.props.flash.message ? '✅' :
                               $page.props.flash.error ? '❌' : 'ℹ️' }}
                        </span>
                        <span class="flash-text">
                            {{ $page.props.flash.message || $page.props.flash.error || $page.props.flash.info }}
                        </span>
                        <button @click="closeFlash" class="flash-close">×</button>
                    </div>
                </div>
            </transition>

            <!-- Контент страницы -->
            <div class="admin-content-wrapper">
                <slot />
            </div>
        </main>

        <!-- Панель уведомлений -->
        <transition name="slide-left">
            <div v-if="notificationsOpen" class="admin-notifications-panel">
                <div class="notifications-header">
                    <h3>🔔 УВЕДОМЛЕНИЯ</h3>
                    <button @click="closeNotifications" class="close-notifications">×</button>
                </div>
                <div class="notifications-list">
                    <div class="notification-item" v-for="n in notifications" :key="n.id">
                        <div class="notification-icon">📢</div>
                        <div class="notification-content">
                            <div class="notification-title">{{ n.title }}</div>
                            <div class="notification-text">{{ n.message }}</div>
                            <div class="notification-time">{{ n.time }}</div>
                        </div>
                        <button @click="markAsRead(n.id)" class="notification-mark-read">✓</button>
                    </div>
                </div>
                <div class="notifications-footer">
                    <button @click="markAllAsRead" class="btn-mark-all">ОТМЕТИТЬ ВСЕ ПРОЧИТАННЫМИ</button>
                </div>
            </div>
        </transition>
    </div>
</template>

<script>
import { Link, router } from '@inertiajs/vue3';

export default {
    components: { Link },
    props: {
        pageTitle: {
            type: String,
            default: 'ПАНЕЛЬ УПРАВЛЕНИЯ'
        }
    },
    data() {
        return {
            sidebarCollapsed: false,
            notificationsOpen: false,
            searchQuery: '',
            unreadNotifications: 3,
            currentTime: this.getCurrentTime(),
            systemOnline: true,
            cpuLoad: 45,
            memoryUsage: 68,
            timeInterval: null,
            notifications: [
                {
                    id: 1,
                    title: 'НОВЫЙ ПОЛЬЗОВАТЕЛЬ',
                    message: 'Зарегистрирован новый пользователь Иван Петров',
                    time: '5 минут назад',
                    read: false
                },
                {
                    id: 2,
                    title: 'ВЫСОКАЯ НАГРУЗКА',
                    message: 'Нагрузка на CPU превысила 80%',
                    time: '15 минут назад',
                    read: false
                },
                {
                    id: 3,
                    title: 'НОВЫЙ ПРОЕКТ',
                    message: 'Создан новый проект "Разработка сайта"',
                    time: '30 минут назад',
                    read: false
                }
            ]
        }
    },
    computed: {
        sidebarClass() {
            return {
                'collapsed': this.sidebarCollapsed
            }
        }
    },
    mounted() {
        this.startTimeUpdate();
        this.loadSystemStatus();
    },
    beforeUnmount() {
        this.cleanupTimeUpdate();
    },
    methods: {
        toggleSidebar() {
            this.sidebarCollapsed = !this.sidebarCollapsed;
        },

        showNotifications() {
            this.notificationsOpen = !this.notificationsOpen;
        },

        closeNotifications() {
            this.notificationsOpen = false;
        },

        markAsRead(id) {
            const notification = this.notifications.find(n => n.id === id);
            if (notification && !notification.read) {
                notification.read = true;
                this.unreadNotifications--;
            }
        },

        markAllAsRead() {
            this.notifications.forEach(n => n.read = true);
            this.unreadNotifications = 0;
        },

        quickSearch() {
            if (this.searchQuery.trim()) {
                alert(`Поиск: ${this.searchQuery}`);
                // Реализуйте поиск по проектам/пользователям
            }
        },

        refreshData() {
            router.reload();
        },

        exportData() {
            router.visit(route('admin.export'));
        },

        generateReport() {
            alert('Генерация отчета...');
            // Реализуйте генерацию отчета
        },

        clearCache() {
            if (confirm('Очистить кеш системы?')) {
                // Реализуйте очистку кеша
                alert('Кеш очищен');
            }
        },

        systemLogs() {
            alert('Просмотр логов системы...');
            // Реализуйте просмотр логов
        },

        closeFlash() {
            this.$page.props.flash.message = null;
            this.$page.props.flash.error = null;
            this.$page.props.flash.info = null;
        },

        getCurrentTime() {
            const now = new Date();
            return now.toLocaleTimeString('ru-RU', {
                hour: '2-digit',
                minute: '2-digit',
                second: '2-digit'
            });
        },

        startTimeUpdate() {
            this.timeInterval = setInterval(() => {
                this.currentTime = this.getCurrentTime();
            }, 1000);
        },

        cleanupTimeUpdate() {
            if (this.timeInterval) {
                clearInterval(this.timeInterval);
            }
        },

        async loadSystemStatus() {
            // Загрузка статуса системы (можно сделать API запрос)
            try {
                // Пример запроса статуса
                // const response = await fetch('/api/admin/system-status');
                // const data = await response.json();
                // this.cpuLoad = data.cpu_load;
                // this.memoryUsage = data.memory_usage;
                // this.systemOnline = data.system_online;
            } catch (error) {
                console.error('Ошибка загрузки статуса системы:', error);
            }
        }
    }
}
</script>

<style scoped>
.cyber-admin-layout {
    display: flex;
    min-height: 100vh;
    background: linear-gradient(135deg, #0a0e1a 0%, #121828 100%);
    color: #e0e0ff;
    font-family: 'Rajdhani', sans-serif;
}

/* Боковая панель */
.cyber-admin-sidebar {
    width: 280px;
    background: rgba(15, 20, 35, 0.95);
    backdrop-filter: blur(10px);
    border-right: 1px solid rgba(115, 222, 226, 0.3);
    display: flex;
    flex-direction: column;
    transition: all 0.3s ease;
    position: relative;
    z-index: 100;
    box-shadow: 5px 0 15px rgba(0, 0, 0, 0.3);
}

.admin-sidebar-header {
    padding: 1.5rem;
    border-bottom: 1px solid rgba(115, 222, 226, 0.2);
}

.admin-logo {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    margin-bottom: 1.5rem;
}

.admin-logo-icon {
    font-size: 2.5rem;
    background: linear-gradient(45deg, #FF8C00, #FFD700);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    filter: drop-shadow(0 0 8px rgba(255, 140, 0, 0.5));
    animation: logo-glow 2s ease-in-out infinite alternate;
}

@keyframes logo-glow {
    from { filter: drop-shadow(0 0 8px rgba(255, 140, 0, 0.5)); }
    to { filter: drop-shadow(0 0 12px rgba(255, 215, 0, 0.7)); }
}

.admin-logo-text {
    display: flex;
    flex-direction: column;
}

.admin-logo-title {
    font-family: 'Orbitron', sans-serif;
    font-size: 1.2rem;
    font-weight: 900;
    background: linear-gradient(45deg, #73DEE2, #A54241);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    text-transform: uppercase;
    letter-spacing: 1px;
}

.admin-logo-subtitle {
    font-size: 0.7rem;
    color: rgba(115, 222, 226, 0.6);
    text-transform: uppercase;
    letter-spacing: 1px;
}

.admin-user-info {
    display: flex;
    align-items: center;
    gap: 1rem;
    padding: 1rem;
    background: rgba(115, 222, 226, 0.1);
    border-radius: 8px;
    border: 1px solid rgba(115, 222, 226, 0.2);
}

.admin-avatar {
    font-size: 2rem;
    background: linear-gradient(45deg, #FFD700, #FF8C00);
    width: 60px;
    height: 60px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 0 15px rgba(255, 215, 0, 0.3);
}

.admin-user-details {
    flex: 1;
}

.admin-user-name {
    display: block;
    font-weight: 700;
    color: #FFD700;
    font-size: 1rem;
    margin-bottom: 0.25rem;
}

.admin-user-role {
    display: block;
    font-size: 0.8rem;
    color: rgba(115, 222, 226, 0.8);
    margin-bottom: 0.25rem;
}

.admin-user-status {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    font-size: 0.7rem;
    color: rgba(115, 222, 226, 0.6);
}

.status-indicator {
    width: 6px;
    height: 6px;
    border-radius: 50%;
}

.status-indicator.active {
    background: #28a745;
    box-shadow: 0 0 8px #28a745;
    animation: status-pulse 2s infinite;
}

@keyframes status-pulse {
    0%, 100% { opacity: 1; }
    50% { opacity: 0.5; }
}

/* Навигация */
.admin-sidebar-nav {
    flex: 1;
    padding: 1.5rem;
    overflow-y: auto;
}

.nav-section {
    margin-bottom: 2rem;
}

.nav-section-title {
    color: rgba(115, 222, 226, 0.6);
    font-size: 0.8rem;
    text-transform: uppercase;
    letter-spacing: 1px;
    margin-bottom: 0.75rem;
    padding-left: 0.5rem;
}

.admin-nav-link {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    padding: 0.75rem 1rem;
    color: rgba(115, 222, 226, 0.8);
    text-decoration: none;
    border-radius: 6px;
    transition: all 0.3s;
    margin-bottom: 0.5rem;
    border: 1px solid transparent;
    position: relative;
    overflow: hidden;
}

.admin-nav-link::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(115, 222, 226, 0.1), transparent);
    transition: left 0.5s;
}

.admin-nav-link:hover {
    background: rgba(115, 222, 226, 0.1);
    border-color: rgba(115, 222, 226, 0.3);
    transform: translateX(5px);
}

.admin-nav-link:hover::before {
    left: 100%;
}

.admin-nav-link.active {
    background: linear-gradient(45deg, rgba(115, 222, 226, 0.2), rgba(165, 66, 65, 0.2));
    border-color: rgba(115, 222, 226, 0.5);
    color: #73DEE2;
    box-shadow: 0 0 15px rgba(115, 222, 226, 0.2);
}

.nav-icon {
    font-size: 1.1rem;
    min-width: 20px;
}

.logout-section {
    margin-top: auto;
    padding-top: 1.5rem;
    border-top: 1px solid rgba(115, 222, 226, 0.2);
}

.logout-link {
    color: rgba(165, 66, 65, 0.8);
    background: rgba(165, 66, 65, 0.1);
    border-color: rgba(165, 66, 65, 0.3);
}

.logout-link:hover {
    background: rgba(165, 66, 65, 0.2);
    color: #A54241;
}

/* Статус системы */
.system-status-sidebar {
    padding: 1.5rem;
    border-top: 1px solid rgba(115, 222, 226, 0.2);
    background: rgba(10, 15, 30, 0.5);
}

.status-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 1rem;
}

.status-title {
    font-size: 0.8rem;
    color: rgba(115, 222, 226, 0.6);
    text-transform: uppercase;
    letter-spacing: 1px;
}

.status-time {
    font-family: 'Courier New', monospace;
    font-size: 0.8rem;
    color: rgba(115, 222, 226, 0.8);
}

.status-items {
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
}

.status-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    font-size: 0.8rem;
}

.status-label {
    color: rgba(115, 222, 226, 0.7);
}

.status-value {
    font-family: 'Orbitron', sans-serif;
    font-weight: 700;
    padding: 0.2rem 0.5rem;
    border-radius: 3px;
    font-size: 0.75rem;
}

.status-value.online {
    background: rgba(40, 167, 69, 0.2);
    color: #28a745;
    border: 1px solid #28a745;
}

.status-value.normal {
    background: rgba(0, 123, 255, 0.2);
    color: #007bff;
    border: 1px solid #007bff;
}

.status-value.warning {
    background: rgba(255, 193, 7, 0.2);
    color: #ffc107;
    border: 1px solid #ffc107;
    animation: warning-pulse 1.5s infinite;
}

@keyframes warning-pulse {
    0%, 100% { opacity: 1; }
    50% { opacity: 0.7; }
}

.status-value.critical {
    background: rgba(220, 53, 69, 0.2);
    color: #dc3545;
    border: 1px solid #dc3545;
    animation: critical-pulse 1s infinite;
}

@keyframes critical-pulse {
    0%, 100% { box-shadow: 0 0 5px rgba(220, 53, 69, 0.5); }
    50% { box-shadow: 0 0 15px rgba(220, 53, 69, 0.8); }
}

/* Основной контент */
.cyber-admin-main {
    flex: 1;
    display: flex;
    flex-direction: column;
    overflow: hidden;
}

.admin-main-header {
    background: rgba(15, 20, 35, 0.9);
    backdrop-filter: blur(10px);
    padding: 1rem 2rem;
    border-bottom: 1px solid rgba(115, 222, 226, 0.2);
    display: flex;
    justify-content: space-between;
    align-items: center;
    position: sticky;
    top: 0;
    z-index: 90;
}

.header-left {
    display: flex;
    align-items: center;
    gap: 1.5rem;
}

.sidebar-toggle {
    background: transparent;
    border: 1px solid rgba(115, 222, 226, 0.3);
    color: #73DEE2;
    width: 40px;
    height: 40px;
    border-radius: 6px;
    cursor: pointer;
    font-size: 1.2rem;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.3s;
}

.sidebar-toggle:hover {
    background: rgba(115, 222, 226, 0.1);
    transform: rotate(90deg);
}

.breadcrumbs {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    font-size: 0.9rem;
}

.breadcrumb-item {
    color: rgba(115, 222, 226, 0.8);
    text-decoration: none;
    transition: all 0.3s;
}

.breadcrumb-item:hover {
    color: #73DEE2;
    text-shadow: 0 0 5px rgba(115, 222, 226, 0.5);
}

.breadcrumb-divider {
    color: rgba(115, 222, 226, 0.4);
}

.breadcrumb-current {
    color: #FFD700;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.header-right {
    display: flex;
    align-items: center;
    gap: 1.5rem;
}

.quick-actions {
    display: flex;
    gap: 0.5rem;
}

.quick-action-btn {
    background: rgba(115, 222, 226, 0.1);
    border: 1px solid rgba(115, 222, 226, 0.3);
    color: #73DEE2;
    width: 40px;
    height: 40px;
    border-radius: 6px;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    position: relative;
    transition: all 0.3s;
}

.quick-action-btn:hover {
    background: rgba(115, 222, 226, 0.2);
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(115, 222, 226, 0.2);
}

.action-icon {
    font-size: 1.1rem;
}

.action-badge {
    position: absolute;
    top: -5px;
    right: -5px;
    background: #A54241;
    color: white;
    font-size: 0.7rem;
    font-weight: bold;
    min-width: 18px;
    height: 18px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    border: 2px solid rgba(15, 20, 35, 0.9);
}

.admin-search {
    display: flex;
    align-items: center;
    background: rgba(10, 15, 30, 0.7);
    border: 1px solid rgba(115, 222, 226, 0.3);
    border-radius: 6px;
    overflow: hidden;
}

.search-input {
    background: transparent;
    border: none;
    color: #73DEE2;
    padding: 0.75rem 1rem;
    font-family: 'Rajdhani', sans-serif;
    font-size: 0.9rem;
    min-width: 250px;
    outline: none;
}

.search-input::placeholder {
    color: rgba(115, 222, 226, 0.5);
}

.search-btn {
    background: rgba(115, 222, 226, 0.2);
    border: none;
    color: #73DEE2;
    padding: 0 1rem;
    height: 100%;
    cursor: pointer;
    transition: all 0.3s;
}

.search-btn:hover {
    background: rgba(115, 222, 226, 0.3);
}

.search-icon {
    font-size: 1.1rem;
}

/* Flash сообщения */
.admin-flash-message {
    margin: 1rem 2rem 0;
    border-radius: 6px;
    overflow: hidden;
    animation: slide-down 0.3s ease;
}

@keyframes slide-down {
    from { transform: translateY(-20px); opacity: 0; }
    to { transform: translateY(0); opacity: 1; }
}

.admin-flash-message.success {
    background: rgba(40, 167, 69, 0.2);
    border: 1px solid #28a745;
}

.admin-flash-message.error {
    background: rgba(220, 53, 69, 0.2);
    border: 1px solid #dc3545;
}

.admin-flash-message.info {
    background: rgba(0, 123, 255, 0.2);
    border: 1px solid #007bff;
}

.flash-content {
    display: flex;
    align-items: center;
    padding: 1rem;
    gap: 1rem;
}

.flash-icon {
    font-size: 1.2rem;
}

.flash-text {
    flex: 1;
    font-weight: 600;
    color: #e0e0ff;
}

.flash-close {
    background: transparent;
    border: none;
    color: inherit;
    font-size: 1.5rem;
    cursor: pointer;
    opacity: 0.7;
    transition: all 0.3s;
}

.flash-close:hover {
    opacity: 1;
    transform: scale(1.2);
}

/* Контент */
.admin-content-wrapper {
    flex: 1;
    padding: 2rem;
    overflow-y: auto;
}

/* Панель уведомлений */
.admin-notifications-panel {
    position: fixed;
    top: 0;
    right: 0;
    bottom: 0;
    width: 400px;
    background: rgba(15, 20, 35, 0.98);
    backdrop-filter: blur(20px);
    border-left: 1px solid rgba(115, 222, 226, 0.3);
    box-shadow: -5px 0 25px rgba(0, 0, 0, 0.5);
    z-index: 1000;
    display: flex;
    flex-direction: column;
}

.notifications-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 1.5rem;
    border-bottom: 1px solid rgba(115, 222, 226, 0.2);
}

.notifications-header h3 {
    color: #73DEE2;
    margin: 0;
    font-size: 1.2rem;
    text-transform: uppercase;
    letter-spacing: 1px;
}

.close-notifications {
    background: transparent;
    border: none;
    color: #73DEE2;
    font-size: 1.5rem;
    cursor: pointer;
    width: 30px;
    height: 30px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 50%;
    transition: all 0.3s;
}

.close-notifications:hover {
    background: rgba(115, 222, 226, 0.1);
    transform: rotate(90deg);
}

.notifications-list {
    flex: 1;
    overflow-y: auto;
    padding: 1rem;
}

.notification-item {
    display: flex;
    gap: 1rem;
    padding: 1rem;
    background: rgba(115, 222, 226, 0.05);
    border-radius: 6px;
    margin-bottom: 0.75rem;
    border: 1px solid rgba(115, 222, 226, 0.1);
    transition: all 0.3s;
}

.notification-item:hover {
    background: rgba(115, 222, 226, 0.1);
    border-color: rgba(115, 222, 226, 0.3);
    transform: translateX(-5px);
}

.notification-icon {
    font-size: 1.5rem;
    color: #FFD700;
}

.notification-content {
    flex: 1;
}

.notification-title {
    color: #73DEE2;
    font-weight: 700;
    margin-bottom: 0.25rem;
    font-size: 0.9rem;
}

.notification-text {
    color: rgba(115, 222, 226, 0.8);
    font-size: 0.85rem;
    margin-bottom: 0.5rem;
    line-height: 1.4;
}

.notification-time {
    color: rgba(115, 222, 226, 0.5);
    font-size: 0.75rem;
    font-family: 'Courier New', monospace;
}

.notification-mark-read {
    background: transparent;
    border: 1px solid rgba(40, 167, 69, 0.3);
    color: #28a745;
    width: 30px;
    height: 30px;
    border-radius: 50%;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    opacity: 0;
    transition: all 0.3s;
}

.notification-item:hover .notification-mark-read {
    opacity: 1;
}

.notification-mark-read:hover {
    background: rgba(40, 167, 69, 0.2);
}

.notifications-footer {
    padding: 1.5rem;
    border-top: 1px solid rgba(115, 222, 226, 0.2);
}

.btn-mark-all {
    width: 100%;
    padding: 0.75rem;
    background: linear-gradient(45deg, rgba(115, 222, 226, 0.2), rgba(40, 167, 69, 0.2));
    border: 1px solid rgba(40, 167, 69, 0.3);
    color: #28a745;
    border-radius: 6px;
    cursor: pointer;
    font-family: 'Rajdhani', sans-serif;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 1px;
    transition: all 0.3s;
}

.btn-mark-all:hover {
    background: linear-gradient(45deg, rgba(115, 222, 226, 0.3), rgba(40, 167, 69, 0.3));
    box-shadow: 0 5px 15px rgba(40, 167, 69, 0.2);
}

/* Анимация панели уведомлений */
.slide-left-enter-active,
.slide-left-leave-active {
    transition: transform 0.3s ease;
}
.slide-left-enter-from,
.slide-left-leave-to {
    transform: translateX(100%);
}

/* Адаптивность */
@media (max-width: 1200px) {
    .cyber-admin-sidebar {
        width: 240px;
    }

    .search-input {
        min-width: 200px;
    }
}

@media (max-width: 992px) {
    .cyber-admin-sidebar {
        position: fixed;
        left: -280px;
        top: 0;
        bottom: 0;
        z-index: 1000;
    }

    .cyber-admin-sidebar:not(.collapsed) {
        left: 0;
    }

    .admin-main-header {
        padding: 1rem;
    }

    .admin-content-wrapper {
        padding: 1rem;
    }
}

@media (max-width: 768px) {
    .admin-notifications-panel {
        width: 100%;
    }

    .header-right {
        gap: 1rem;
    }

    .search-input {
        min-width: 150px;
    }
}

@media (max-width: 576px) {
    .admin-main-header {
        flex-direction: column;
        gap: 1rem;
    }

    .header-left,
    .header-right {
        width: 100%;
    }

    .admin-search {
        flex: 1;
    }
}
</style>
