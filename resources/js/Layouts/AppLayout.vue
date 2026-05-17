<template>
    <div class="cyber-layout" :style="backgroundStyle">
        <!-- Навигация -->
        <nav class="cyber-navbar">
            <div class="container">
                <div class="nav-content">
                    <Link href="/" class="cyber-logo">
                        <span class="logo-icon"></span>
                        <span class="logo-text">
                            <span class="logo-main">CYBER</span>
                            <span class="logo-sub">FREELANCE</span>
                        </span>
                    </Link>

                    <div class="nav-links">
                        <!-- Основная навигация -->
                        <Link
                            v-for="link in navigation"
                            :key="link.name"
                            :href="link.href"
                            class="cyber-nav-link"
                            :class="{ 'active': $page.url.startsWith(link.href) }"
                        >
                            <span class="nav-icon">{{ link.icon }}</span>
                            {{ link.name }}
                        </Link>

                        <template v-if="$page.props.auth.user">
                            <!-- Уведомления о сообщениях -->
                            <!-- <button
                                @click="goToChat"
                                class="cyber-nav-link chat-notification"
                                :class="{ 'has-unread': unreadCount > 0 }"
                                title="Сообщения"
                            >
                                <span class="nav-icon"></span>
                                ЧА
                                <span v-if="unreadCount > 0" class="notification-badge">
                                    {{ unreadCount > 99 ? '99+' : unreadCount }}
                                </span>
                            </button> -->

                            <!-- Админ-панель (только для админов) -->
                            <Link
                                v-if="isAdmin"
                                :href="route('admin.dashboard')"
                                class="cyber-nav-link admin-link"
                                :class="{ 'active': $page.url.startsWith('/admin') }"
                                title="Админ-панель"
                            >
                                <span class="nav-icon"></span>
                                АДМИН
                            </Link>

                            <!-- <template v-if="$page.props.auth.user?.user_type === 'admin'">
                                <Link
                                    :href="route('admin.dashboard')"
                                    class="cyber-nav-link admin-link"
                                    :class="{ 'active': $page.url.startsWith('/admin') }"
                                    >
                                     <span class="nav-icon">🛡️</span>
                                                 АДМИН
                                     </Link>
                            </template> -->

                            <div class="user-menu">
                                <!-- Приветствие пользователя -->
                                <Link :href="route('dashboard')" class="cyber-nav-link user-greeting">
                                    <span class="nav-icon"></span>
                                    {{ shortUserName }}
                                </Link>

                                <!-- Выход -->
                                <Link
                                    :href="route('logout')"
                                    method="post"
                                    as="button"
                                    class="cyber-nav-link btn-logout"
                                >
                                    <span class="nav-icon"></span>
                                    ВЫХОД
                                </Link>
                            </div>
                        </template>
                        <template v-else>
                            <div class="auth-links">
                                <Link :href="route('login')" class="cyber-nav-link">
                                    <span class="nav-icon"></span>
                                    ВОЙТИ
                                </Link>
                                <Link :href="route('register')" class="cyber-btn cyber-btn-primary">
                                    <span class="btn-icon"></span>
                                    СТАРТ
                                </Link>
                            </div>
                        </template>
                    </div>

                    <!-- Мобильное меню -->
                    <button @click="toggleMobileMenu" class="mobile-menu-btn">
                        <span class="menu-icon">☰</span>
                    </button>
                </div>

                <!-- Мобильная навигация -->
                <div v-if="mobileMenuOpen" class="mobile-nav">
                    <div class="mobile-nav-content">
                        <!-- Основные ссылки -->
                        <Link
                            v-for="link in navigation"
                            :key="link.name"
                            :href="link.href"
                            class="mobile-nav-link"
                            @click="mobileMenuOpen = false"
                        >
                            <span class="nav-icon">{{ link.icon }}</span>
                            {{ link.name }}
                        </Link>
<!--
                        Чат (только для авторизованных) -->
                        <template v-if="$page.props.auth.user">
                            <Link
                                :href="route('chat.index')"
                                class="mobile-nav-link chat-link"
                                @click="mobileMenuOpen = false"
                            >
                                <span class="nav-icon"></span>
                                ЧА
                                <span v-if="unreadCount > 0" class="mobile-badge">
                                    {{ unreadCount }}
                                </span>
                            </Link>

                            <!-- Админка (только для админов) -->
                            <Link
                                v-if="isAdmin"
                                :href="route('admin.dashboard')"
                                class="mobile-nav-link admin-link"
                                @click="mobileMenuOpen = false"
                            >
                                <span class="nav-icon"></span>
                                АДМИН-ПАНЕЛЬ
                            </Link>

                            <!-- Профиль пользователя -->
                            <div class="mobile-user-section">
                                <Link
                                    :href="route('dashboard')"
                                    class="mobile-nav-link user-link"
                                    @click="mobileMenuOpen = false"
                                >
                                    <span class="nav-icon"></span>
                                    {{ $page.props.auth.user.name }}
                                </Link>
                                <Link
                                    :href="route('logout')"
                                    method="post"
                                    as="button"
                                    class="mobile-nav-link logout-link"
                                    @click="mobileMenuOpen = false"
                                >
                                    <span class="nav-icon"></span>
                                    ВЫЙТИ
                                </Link>
                            </div>
                        </template>
                        <template v-else>
                            <div class="mobile-auth-section">
                                <Link
                                    :href="route('login')"
                                    class="mobile-nav-link"
                                    @click="mobileMenuOpen = false"
                                >
                                    <span class="nav-icon"></span>
                                    ВОЙТИ
                                </Link>
                                <Link
                                    :href="route('register')"
                                    class="mobile-nav-link register-link"
                                    @click="mobileMenuOpen = false"
                                >
                                    <span class="nav-icon"></span>
                                    РЕГИСТРАЦИЯ
                                </Link>
                            </div>
                        </template>
                    </div>
                </div>
            </div>
        </nav>

       <!-- Flash сообщения -->
        <transition name="fade">
            <div v-if="$page.props.flash.success || $page.props.flash.error"
                 class="cyber-alert"
                :class="{
                    'success': $page.props.flash.success,
                    'error': $page.props.flash.error
               }">
              <div class="container">
                  <div class="alert-content">
                     <span class="alert-icon">
                            {{ $page.props.flash.success ? '✅' : '⚠️' }}
                        </span>
                        <span class="alert-text">
                          {{ $page.props.flash.success || $page.props.flash.error }}
                        </span>
                      <button @click="closeAlert" class="alert-close">×</button>
                    </div>
              </div>
         </div>
        </transition>

        <!-- Основной контент -->
        <main class="cyber-main">
            <div class="container">
                <slot />
            </div>
        </main>

        <!-- Футер -->
        <footer class="cyber-footer">
            <div class="container">
                <div class="footer-content">
                    <div class="footer-section">
                        <div class="footer-logo">
                            <span class="logo-icon"></span>
                            <div>
                                <div class="footer-title">CYBER FREELANCE</div>
                                <div class="footer-subtitle">СИСТЕМА УПРАВЛЕНИЯ ПРОЕКТАМИ</div>
                            </div>
                        </div>
                        <div class="binary-code">
                            01001000 01000001 01000011 01001011 01000101 01010010 00100000 01010011 01010000 01000001 01000011 01000101
                        </div>
                    </div>

                    <div class="footer-section">
                        <h4 class="footer-heading">НАВИГАЦИЯ</h4>
                        <div class="footer-links">
                            <Link href="/projects" class="footer-link">ПРОЕКТЫ</Link>
                            <Link href="/freelancers" class="footer-link">ФРИЛАНСЕРЫ</Link>
                            <Link href="/categories" class="footer-link">КАТЕГОРИИ</Link>
                            <!-- <Link v-if="$page.props.auth.user" href="/chat" class="footer-link">ЧАТ</Link> -->
                            <Link v-if="isAdmin" href="/admin/dashboard" class="footer-link">АДМИН-ПАНЕЛЬ</Link>
                        </div>
                    </div>

                    <div class="footer-section">
                        <h4 class="footer-heading">ПОДДЕРЖКА</h4>
                        <div class="footer-links">
                            <a href="/help" class="footer-link">ПОМОЩЬ</a>
                            <a href="/terms" class="footer-link">УСЛОВИЯ</a>
                            <a href="/privacy" class="footer-link">КОНФИДЕНЦИАЛЬНОСТЬ</a>
                        </div>
                    </div>

                    <div class="footer-section">
                        <h4 class="footer-heading">СТАТУС СИСТЕМЫ</h4>
                        <div class="system-status">
                            <div class="status-item">
                                <div class="status-indicator" :class="{ 'active': systemOnline }"></div>
                                <span>{{ systemOnline ? 'ОНЛАЙН' : 'ОФФЛАЙН' }}</span>
                            </div>
                            <div class="status-item">
                                <div class="status-indicator active"></div>
                                <span>{{ usersOnline }} ПОЛЬЗОВАТЕЛЕЙ</span>
                            </div>
                            <div class="status-item">
                                <div class="status-indicator" :class="{ 'warning': hasUnreadMessages }"></div>
                                <span>{{ unreadCount }} НЕПРОЧИТАННЫХ</span>
                            </div>
                        </div>
                        <div class="system-time">
                            {{ currentTime }}
                        </div>
                    </div>
                </div>

                <div class="footer-bottom">
                    <div class="footer-divider"></div>
                    <p>© 2025 CYBER FREELANCE SYSTEM | ВСЕ ПРАВА ЗАЩИЩЕНЫ</p>
                    <div class="terminal-line">
                        > SYSTEM_STATUS: {{ systemOnline ? 'OPERATIONAL' : 'MAINTENANCE' }} |
                        SECURITY_LEVEL: MAXIMUM | API_VERSION: 2.5.1
                    </div>
                </div>
            </div>
        </footer>

        <!-- Плавающая кнопка чата (для мобильных)
        <button
            v-if="$page.props.auth.user && unreadCount > 0 && !$page.url.startsWith('/chat')"
            @click="goToChat"
            class="floating-chat-btn"
        >
            <span class="chat-icon"></span>
            <span class="badge">{{ unreadCount }}</span>
        </button> -->
    </div>
</template>

<script>
    import { Link, router } from '@inertiajs/vue3';

    export default {
        components: { Link },
        data() {
            return {
                navigation: [
                    { name: 'ПРОЕКТЫ', href: '/projects', icon: '' },
                    { name: 'ФРИЛАНСЕРЫ', href: '/freelancers', icon: '' },
                    { name: 'КАТЕГОРИИ', href: '/categories', icon: '' },
                ],
                unreadCount: 0,
                systemOnline: true,
                usersOnline: 0,
                currentTime: this.getCurrentTime(),
                mobileMenuOpen: false,
                pollingInterval: null,
                timeInterval: null
            }
        },
        computed: {
            backgroundStyle() {
                return {
                    background: 'var(--dark-bg)',
                    backgroundSize: 'cover',
                    backgroundPosition: 'center',
                    backgroundAttachment: 'fixed',
                    minHeight: '100vh',
                    position: 'relative'
                }
            },
            isAdmin() {
                return this.$page.props.auth.user?.user_type === 'admin';
            },
            shortUserName() {
                const name = this.$page.props.auth.user?.name || '';
                if (name.length > 12) {
                    return name.substring(0, 10) + '...';
                }
                return name;
            },
            hasUnreadMessages() {
                return this.unreadCount > 0;
            }
        },
        mounted() {
            if (this.$page.props.auth.user) {
                this.loadUnreadCount();
                this.startPolling();
            }
            this.startTimeUpdate();

            // Закрытие мобильного меню при клике вне его
            document.addEventListener('click', this.handleClickOutside);
        },
        beforeUnmount() {
            this.cleanupPolling();
            this.cleanupTimeUpdate();
            document.removeEventListener('click', this.handleClickOutside);
        },
        methods: {
            goToChat() {
                router.visit(route('chat.index'));
            },

            async loadUnreadCount() {
                try {
                    // БЕЗОПАСНАЯ ПРОВЕРКА CSRF ТОКЕНА
                    const csrfTokenMeta = document.querySelector('meta[name="csrf-token"]');

                    if (!csrfTokenMeta || !csrfTokenMeta.content) {
                        console.warn('CSRF token not found in meta tags');
                        this.unreadCount = 0;
                        return;
                    }

                    const csrfToken = csrfTokenMeta.content;

                    // Проверяем авторизацию
                    if (!this.$page.props.auth.user) {
                        this.unreadCount = 0;
                        return;
                    }

                    const response = await fetch('/api/conversations', {
                        method: 'GET',
                        headers: {
                            'Accept': 'application/json',
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': csrfToken,
                            'X-Requested-With': 'XMLHttpRequest'
                        },
                        credentials: 'same-origin'
                    });

                    if (!response.ok) {
                        throw new Error(`HTTP error! status: ${response.status}`);
                    }

                    const conversations = await response.json();
                    this.unreadCount = conversations.reduce((sum, conv) => sum + (conv.unread_count || 0), 0);

                } catch (error) {
                    console.error('Ошибка загрузки уведомлений:', error);
                    this.unreadCount = 0;
                }
            },

            startPolling() {
                this.pollingInterval = setInterval(() => {
                    this.loadUnreadCount();
                }, 30000);
            },

            cleanupPolling() {
                if (this.pollingInterval) {
                    clearInterval(this.pollingInterval);
                }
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

            toggleMobileMenu() {
                this.mobileMenuOpen = !this.mobileMenuOpen;
            },

            handleClickOutside(event) {
                const mobileNav = document.querySelector('.mobile-nav');
                const menuBtn = document.querySelector('.mobile-menu-btn');

                if (mobileNav &&
                    !mobileNav.contains(event.target) &&
                    !menuBtn.contains(event.target)) {
                    this.mobileMenuOpen = false;
                }
            },

            closeAlert() {
                this.$page.props.flash.message = null;
                this.$page.props.flash.error = null;
            }
        }
    }
    </script>

<style scoped>
.cyber-layout {
    min-height: 100vh;
    background: var(--dark-bg);
    color: var(--primary);
    font-family: 'Rajdhani', sans-serif;
    position: relative;
}

/* CSS переменные */
:root {
    --dark-bg: #070E17;
    --primary: #73DEE2;
    --accent: #A54241;
    --yellow: #FCEE0A;
    --text-glow: 0 0 10px rgba(115, 222, 226, 0.7);
}

.container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 1rem;
}

/* Навигация */
.cyber-navbar {
    background: rgba(7, 14, 23, 0.95);
    backdrop-filter: blur(10px);
    border-bottom: 2px solid var(--primary);
    position: sticky;
    top: 0;
    z-index: 1000;
    box-shadow: 0 5px 20px rgba(115, 222, 226, 0.2);
}

.nav-content {
    display: flex;
    justify-content: space-between;
    align-items: center;
    height: 80px;
    position: relative;
}

.cyber-logo {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    text-decoration: none;
    transition: all 0.3s ease;
}

.cyber-logo:hover {
    transform: scale(1.05);
    filter: drop-shadow(0 0 8px var(--primary));
}

.logo-icon {
    font-size: 2rem;
    animation: orbit 4s infinite linear;
}

@keyframes orbit {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}

.logo-text {
    display: flex;
    flex-direction: column;
    line-height: 1;
}

.logo-main {
    font-family: 'Orbitron', sans-serif;
    font-size: 1.4rem;
    font-weight: 900;
    color: var(--primary);
    text-transform: uppercase;
    letter-spacing: 2px;
    text-shadow: var(--text-glow);
}

.logo-sub {
    font-family: 'Orbitron', sans-serif;
    font-size: 0.7rem;
    color: var(--accent);
    text-transform: uppercase;
    letter-spacing: 1px;
}

.nav-links {
    display: flex;
    align-items: center;
    gap: 0.75rem;
}

.cyber-nav-link {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    color: var(--primary);
    text-decoration: none;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 1px;
    padding: 0.75rem 1.25rem;
    background: rgba(7, 14, 23, 0.7);
    border: 1px solid var(--primary);
    transition: all 0.3s ease;
    position: relative;
    overflow: hidden;
    clip-path: polygon(0 0, calc(100% - 8px) 0, 100% 8px, 100% 100%, 8px 100%, 0 calc(100% - 8px));
}

.cyber-nav-link.active {
    background: var(--primary);
    color: #070E17;
    box-shadow: 0 0 15px var(--primary);
}

.cyber-nav-link::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg,
        transparent,
        rgba(115, 222, 226, 0.4),
        transparent);
    transition: left 0.5s;
}

.cyber-nav-link:hover {
    background: var(--primary);
    color: #070E17;
    box-shadow: 0 0 15px var(--primary);
    transform: translateY(-2px);
}

.cyber-nav-link:hover::before {
    left: 100%;
}

.nav-icon {
    font-size: 1.1rem;
}

/* Специальные ссылки */
.chat-notification {
    background: rgba(165, 66, 65, 0.2);
    border-color: var(--accent);
    color: var(--accent);
    position: relative;
    animation: pulse 2s infinite;
}

.chat-notification.has-unread {
    animation: pulse-red 1s infinite;
}

@keyframes pulse-red {
    0%, 100% { box-shadow: 0 0 5px rgba(165, 66, 65, 0.5); }
    50% { box-shadow: 0 0 20px rgba(165, 66, 65, 0.8); }
}

.notification-badge {
    position: absolute;
    top: -5px;
    right: -5px;
    background: var(--accent);
    color: #070E17;
    font-size: 0.7rem;
    font-weight: bold;
    width: 22px;
    height: 22px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    border: 2px solid #070E17;
}


.admin-link {
    background: linear-gradient(45deg, #8B4513, #D2691E);
    border: none;
    color: #FFD700;
}

.admin-link:hover {
    background: linear-gradient(45deg, #D2691E, #FF8C00);
    color: #070E17;
    box-shadow: 0 0 15px #FF8C00;
}

.admin-link.active {
    background: #FF8C00;
    color: #070E17;
    box-shadow: 0 0 15px #FF8C00;
}

/* .admin-link {
    background: linear-gradient(45deg, #8B4513, #D2691E);
    border: none;
    color: #FFD700;
}

.admin-link:hover {
    background: linear-gradient(45deg, #D2691E, #FF8C00);
    color: #070E17;
    box-shadow: 0 0 15px #FF8C00;
} */

.user-greeting {
    background: linear-gradient(45deg, var(--accent), var(--primary));
    color: #070E17;
    border: none;
    box-shadow: 0 0 10px rgba(115, 222, 226, 0.5);
}

.user-menu {
    display: flex;
    align-items: center;
    gap: 0.75rem;
}

.btn-logout {
    background: rgba(165, 66, 65, 0.2);
    border-color: var(--accent);
    color: var(--accent);
}

.btn-logout:hover {
    background: var(--accent);
    color: #070E17;
    box-shadow: 0 0 15px var(--accent);
}

.auth-links {
    display: flex;
    align-items: center;
    gap: 0.75rem;
}

/* Мобильное меню */
.mobile-menu-btn {
    display: none;
    background: transparent;
    border: 1px solid var(--primary);
    color: var(--primary);
    width: 45px;
    height: 45px;
    border-radius: 6px;
    cursor: pointer;
    font-size: 1.5rem;
    align-items: center;
    justify-content: center;
    transition: all 0.3s;
}

.mobile-menu-btn:hover {
    background: var(--primary);
    color: #070E17;
}

.mobile-nav {
    display: none;
    position: absolute;
    top: 100%;
    left: 0;
    right: 0;
    background: rgba(7, 14, 23, 0.98);
    backdrop-filter: blur(20px);
    border: 2px solid var(--primary);
    border-top: none;
    z-index: 999;
    animation: slideDown 0.3s ease;
}

@keyframes slideDown {
    from { transform: translateY(-20px); opacity: 0; }
    to { transform: translateY(0); opacity: 1; }
}

.mobile-nav-content {
    padding: 1rem;
}

.mobile-nav-link {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    padding: 1rem;
    color: var(--primary);
    text-decoration: none;
    border-bottom: 1px solid rgba(115, 222, 226, 0.2);
    transition: all 0.3s;
}

.mobile-nav-link:hover {
    background: rgba(115, 222, 226, 0.1);
    padding-left: 1.5rem;
}

.mobile-badge {
    margin-left: auto;
    background: var(--accent);
    color: #070E17;
    padding: 0.2rem 0.5rem;
    border-radius: 10px;
    font-size: 0.8rem;
    font-weight: bold;
}

.mobile-user-section,
.mobile-auth-section {
    margin-top: 1rem;
    padding-top: 1rem;
    border-top: 2px solid var(--primary);
}

/* Flash сообщения */
.cyber-alert {
    background: rgba(40, 167, 69, 0.1);
    border: 1px solid #28a745;
    padding: 1rem 0;
    animation: alert-pulse 3s infinite;
    clip-path: polygon(0 0, calc(100% - 10px) 0, 100% 10px, 100% 100%, 10px 100%, 0 calc(100% - 10px));
}

.cyber-alert.error {
    background: rgba(165, 66, 65, 0.1);
    border-color: var(--accent);
}

.alert-content {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    justify-content: center;
    position: relative;
}

.alert-icon {
    font-size: 1.2rem;
}

.alert-text {
    color: var(--primary);
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 1px;
}

.alert-close {
    background: transparent;
    border: none;
    color: var(--primary);
    font-size: 1.5rem;
    cursor: pointer;
    position: absolute;
    right: 1rem;
    transition: all 0.3s;
}

.alert-close:hover {
    color: var(--accent);
    transform: scale(1.2);
}

@keyframes alert-pulse {
    0%, 100% { box-shadow: 0 0 5px rgba(40, 167, 69, 0.5); }
    50% { box-shadow: 0 0 20px rgba(40, 167, 69, 0.8); }
}

.cyber-alert.error {
    animation: alert-pulse-error 3s infinite;
}

@keyframes alert-pulse-error {
    0%, 100% { box-shadow: 0 0 5px rgba(165, 66, 65, 0.5); }
    50% { box-shadow: 0 0 20px rgba(165, 66, 65, 0.8); }
}

/* Основной контент */
.cyber-main {
    flex: 1;
    padding: 2rem 0;
    min-height: calc(100vh - 250px);
}

/* Футер */
.cyber-footer {
    background: rgba(7, 14, 23, 0.95);
    border-top: 2px solid var(--primary);
    padding: 3rem 0 1.5rem;
    backdrop-filter: blur(10px);
    box-shadow: 0 -5px 20px rgba(115, 222, 226, 0.2);
    margin-top: auto;
}

.footer-content {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 2rem;
    margin-bottom: 2rem;
}

.footer-section {
    display: flex;
    flex-direction: column;
    gap: 1rem;
}

.footer-logo {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    margin-bottom: 1rem;
}

.footer-title {
    font-family: 'Orbitron', sans-serif;
    font-size: 1.2rem;
    font-weight: 700;
    color: var(--primary);
    text-transform: uppercase;
    letter-spacing: 1px;
    text-shadow: var(--text-glow);
}

.footer-subtitle {
    font-size: 0.7rem;
    color: var(--accent);
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.binary-code {
    color: rgba(115, 222, 226, 0.5);
    font-family: 'Courier New', monospace;
    font-size: 0.7rem;
    font-weight: bold;
    background: rgba(7, 14, 23, 0.5);
    padding: 0.5rem;
    border-left: 2px solid var(--primary);
    overflow-x: auto;
}

.footer-heading {
    color: var(--primary);
    font-family: 'Orbitron', sans-serif;
    font-size: 1rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 1px;
    margin-bottom: 0.5rem;
    text-shadow: var(--text-glow);
}

.footer-links {
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
}

.footer-link {
    color: var(--primary);
    text-decoration: none;
    font-size: 0.9rem;
    transition: all 0.3s ease;
    padding: 0.25rem 0;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.footer-link:hover {
    color: var(--accent);
    text-shadow: 0 0 5px var(--accent);
    transform: translateX(5px);
}

.system-status {
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
}

.status-item {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    font-size: 0.8rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.status-indicator {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    animation: status-pulse 2s infinite;
}

.status-indicator.active {
    background: var(--primary);
    box-shadow: 0 0 10px var(--primary);
}

.status-indicator.warning {
    background: var(--accent);
    box-shadow: 0 0 10px var(--accent);
}

@keyframes status-pulse {
    0%, 100% { opacity: 1; }
    50% { opacity: 0.5; }
}

.system-time {
    margin-top: 1rem;
    font-family: 'Courier New', monospace;
    font-size: 0.9rem;
    color: rgba(115, 222, 226, 0.7);
    background: rgba(7, 14, 23, 0.5);
    padding: 0.5rem;
    border-radius: 4px;
    text-align: center;
}

.footer-bottom {
    margin-top: 2rem;
    text-align: center;
}

.footer-divider {
    height: 1px;
    background: linear-gradient(90deg,
        transparent,
        var(--primary),
        transparent);
    margin-bottom: 1rem;
}

.footer-bottom p {
    color: rgba(115, 222, 226, 0.7);
    font-size: 0.8rem;
    margin-bottom: 0.5rem;
    text-transform: uppercase;
    letter-spacing: 1px;
}

.terminal-line {
    color: rgba(115, 222, 226, 0.5);
    font-family: 'Courier New', monospace;
    font-size: 0.7rem;
    font-weight: bold;
    overflow-x: auto;
    white-space: nowrap;
}

/* Плавающая кнопка чата */
/* .floating-chat-btn {
    position: fixed;
    bottom: 30px;
    right: 30px;
    width: 60px;
    height: 60px;
    border-radius: 50%;
    background: linear-gradient(45deg, var(--accent), var(--primary));
    border: 2px solid var(--primary);
    color: #070E17;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.5rem;
    z-index: 999;
    transition: all 0.3s;
    box-shadow: 0 5px 20px rgba(165, 66, 65, 0.5);
    animation: float 3s ease-in-out infinite;
} */

@keyframes float {
    0%, 100% { transform: translateY(0); }
    50% { transform: translateY(-10px); }
}

.floating-chat-btn:hover {
    transform: scale(1.1);
    box-shadow: 0 8px 25px rgba(165, 66, 65, 0.8);
}

.floating-chat-btn .badge {
    position: absolute;
    top: -5px;
    right: -5px;
    background: var(--accent);
    color: #070E17;
    font-size: 0.8rem;
    font-weight: bold;
    width: 24px;
    height: 24px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    border: 2px solid #070E17;
}

/* Киберпанк кнопки */
.cyber-btn {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.75rem 1.5rem;
    font-family: 'Rajdhani', sans-serif;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 1px;
    cursor: pointer;
    transition: all 0.3s;
    position: relative;
    overflow: hidden;
    border: none;
    text-decoration: none;
    clip-path: polygon(0 0, calc(100% - 10px) 0, 100% 10px, 100% 100%, 10px 100%, 0 calc(100% - 10px));
}

.cyber-btn-primary {
    background: linear-gradient(45deg, var(--accent), var(--primary));
    color: #070E17;
}

.cyber-btn-primary:hover {
    transform: scale(1.05);
    box-shadow: 0 0 25px rgba(165, 66, 65, 0.7);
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
        rgba(255, 255, 255, 0.6),
        transparent);
    transition: left 0.5s;
}

.cyber-btn:hover::before {
    left: 100%;
}

.btn-icon {
    font-size: 1.1rem;
}

/* Анимации переходов */
.fade-enter-active,
.fade-leave-active {
    transition: opacity 0.5s;
}
.fade-enter-from,
.fade-leave-to {
    opacity: 0;
}

/* Адаптивность */
@media (max-width: 992px) {
    .nav-links {
        display: none;
    }

    .mobile-menu-btn {
        display: flex;
    }

    .mobile-nav {
        display: block;
    }

    .footer-content {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media (max-width: 768px) {
    .nav-content {
        height: 70px;
    }

    .logo-main {
        font-size: 1.2rem;
    }

    .logo-sub {
        font-size: 0.6rem;
    }

    .footer-content {
        grid-template-columns: 1fr;
        text-align: center;
    }

    .footer-logo {
        justify-content: center;
    }

    .system-status {
        align-items: center;
    }

    .floating-chat-btn {
        bottom: 20px;
        right: 20px;
        width: 50px;
        height: 50px;
        font-size: 1.3rem;
    }
}

@media (max-width: 480px) {
    .container {
        padding: 0 0.75rem;
    }

    .cyber-nav-link {
        padding: 0.6rem 1rem;
        font-size: 0.9rem;
    }

    .notification-badge {
        width: 18px;
        height: 18px;
        font-size: 0.6rem;
    }

    .cyber-main {
        padding: 1rem 0;
    }
}
</style>
