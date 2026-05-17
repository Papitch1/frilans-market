<template>
    <AppLayout>
        <!-- Герой секция -->
        <div class="cyber-hero">
            <div class="container">
                <div class="cyber-hero-content">
                    <div class="cyber-terminal">
                        <div class="terminal-line">> SYSTEM_INIT: CYBER_FREELANCE_PLATFORM</div>
                        <div class="terminal-line">> STATUS: OPERATIONAL</div>
                        <div class="terminal-line">> READY_FOR_CONNECTION: TRUE</div>
                    </div>

                    <h1 class="cyber-hero-title">
                        <span class="title-line">АКТИВИРУЙ</span>
                        <span class="title-line">СВОЙ <span class="title-accent">ПРОЕКТ</span></span>
                    </h1>

                    <p class="cyber-hero-subtitle">
                        КИБЕРПРОСТРАНСТВО ДЛЯ КОЛЛАБОРАЦИЙ И ТЕХНОЛОГИЧЕСКИХ РЕШЕНИЙ
                    </p>

                    <div class="cyber-hero-buttons">
                        <Link href="/register" class="cyber-btn cyber-btn-primary cyber-btn-large">
                            <span class="btn-icon"></span>
                            СТАРТ СИСТЕМЫ
                        </Link>
                        <Link href="/projects" class="cyber-btn cyber-btn-outline cyber-btn-large">
                            <span class="btn-icon"></span>
                            ПОСМОТРЕТЬ ПРОЕКТЫ
                        </Link>
                    </div>

                    <div class="cyber-stats">
                        <div class="cyber-stat">
                            <div class="cyber-stat-number"></div>
                            <div class="cyber-stat-label">ПРИСОЕДИНИТЕСЬ К НАМ</div>
                        </div>
                        <div class="cyber-stat">
                            <div class="cyber-stat-number"></div>
                            <div class="cyber-stat-label">У ВАС ЕСТЬ ИНТЕРЕСНЫЙ ПРОЕКТ?</div>
                        </div>
                        <div class="cyber-stat">
                            <div class="cyber-stat-number"></div>
                            <div class="cyber-stat-label">А МЫ ПОМОЖЕМ ВАМ НАЙТИ ТОГО КТО СОЗДАСТ ВАШУ ИДЕЮ</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Секция возможностей -->
        <div class="cyber-features">
            <div class="container">
                <h2 class="cyber-section-title">СИСТЕМНЫЕ ВОЗМОЖНОСТИ</h2>
                <div class="cyber-features-grid">
                    <div class="cyber-feature-card">
                        <div class="cyber-feature-icon"></div>
                        <h3>БЫСТРЫЙ СТАРТ</h3>
                        <p>Инициализация системы через 5 наносекунд после подключения</p>
                        <div class="cyber-feature-status">
                            <div class="status-indicator active"></div>
                            <span>СИСТЕМА ГОТОВА</span>
                        </div>
                    </div>
                    <div class="cyber-feature-card">
                        <div class="cyber-feature-icon"></div>
                        <h3>ПРЯМОЕ ПОДКЛЮЧЕНИЕ</h3>
                        <p>Незамедлительное соединение с операторами в киберпространстве</p>
                        <div class="cyber-feature-status">
                            <div class="status-indicator active"></div>
                            <span>СЕТЬ АКТИВНА</span>
                        </div>
                    </div>
                    <div class="cyber-feature-card">
                        <div class="cyber-feature-icon"></div>
                        <h3>ЗАЩИЩЕННЫЙ КАНАЛ</h3>
                        <p>Шифрование данных и защита от несанкционированного доступа</p>
                        <div class="cyber-feature-status">
                            <div class="status-indicator active"></div>
                            <span>ЗАЩИТА АКТИВНА</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Секция призыва к действию -->
        <div class="cyber-cta">
            <div class="container">
                <div class="cyber-cta-content">
                    <div class="cyber-alert">
                        <span class="alert-icon"></span>
                        <span class="alert-text">СИСТЕМНОЕ УВЕДОМЛЕНИЕ</span>
                    </div>
                    <h2>ГОТОВ К ПОДКЛЮЧЕНИЮ?</h2>
                    <p>Присоединяйся к нейросети технологических специалистов</p>
                    <Link href="/register" class="cyber-btn cyber-btn-primary cyber-btn-large">
                        <span class="btn-icon"></span>
                        АКТИВИРОВАТЬ СИСТЕМУ
                    </Link>
                    <div class="cyber-binary">
                        01010011 01011001 01010011 01010100 01000101 01001101 00100000 01010010 01000101 01000001 01000100 01011001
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
        categories: Array
    }
}
</script>

<style scoped>
.cyber-hero {
    background: var(--dark-bg, #070E17);
    color: var(--primary, #73DEE2);
    padding: 120px 0 80px;
    min-height: 100vh;
    display: flex;
    align-items: center;
    position: relative;
    overflow: hidden;
}

.cyber-hero::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background:
        radial-gradient(circle at 20% 80%, rgba(115, 222, 226, 0.1) 0%, transparent 50%),
        radial-gradient(circle at 80% 20%, rgba(165, 66, 65, 0.1) 0%, transparent 50%);
    pointer-events: none;
}

.container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 1rem;
}

.cyber-hero-content {
    text-align: center;
    position: relative;
    z-index: 2;
}

.cyber-terminal {
    background: rgba(7, 14, 23, 0.8);
    border: 1px solid var(--primary, #73DEE2);
    padding: 1.5rem;
    border-radius: 8px;
    margin-bottom: 3rem;
    max-width: 600px;
    margin-left: auto;
    margin-right: auto;
    text-align: left;
    position: relative;
}

.cyber-terminal::before {
    content: '';
    position: absolute;
    top: 2px;
    left: 2px;
    right: 2px;
    bottom: 2px;
    border: 1px solid var(--accent, #A54241);
    border-radius: 6px;
    pointer-events: none;
}

.terminal-line {
    color: var(--primary, #73DEE2);
    font-family: 'Courier New', monospace;
    font-size: 0.9rem;
    margin-bottom: 0.5rem;
}

.cyber-hero-title {
    font-family: 'Orbitron', sans-serif;
    font-size: 4rem;
    font-weight: 900;
    line-height: 1.1;
    margin-bottom: 1.5rem;
    text-transform: uppercase;
    letter-spacing: 2px;
}

.title-line {
    display: block;
}

.title-accent {
    color: var(--accent, #A54241);
    position: relative;
}

.title-accent::after {
    content: '';
    position: absolute;
    bottom: -5px;
    left: 0;
    right: 0;
    height: 3px;
    background: var(--accent, #A54241);
    animation: pulse 2s infinite;
}

.cyber-hero-subtitle {
    font-size: 1.3rem;
    margin-bottom: 3rem;
    opacity: 0.9;
    max-width: 600px;
    margin-left: auto;
    margin-right: auto;
    text-transform: uppercase;
    letter-spacing: 1px;
}

.cyber-hero-buttons {
    display: flex;
    gap: 1.5rem;
    justify-content: center;
    margin-bottom: 4rem;
    flex-wrap: wrap;
}

.cyber-btn {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    padding: 1rem 2rem;
    font-family: 'Rajdhani', sans-serif;
    font-weight: 600;
    text-decoration: none;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    transition: all 0.3s ease;
    text-transform: uppercase;
    letter-spacing: 1px;
    position: relative;
    overflow: hidden;
}

.cyber-btn-large {
    padding: 1.2rem 2.5rem;
    font-size: 1.1rem;
}

.cyber-btn-primary {
    background: linear-gradient(45deg, var(--accent, #A54241), var(--primary, #73DEE2));
    color: #070E17;
}

.cyber-btn-primary:hover {
    transform: translateY(-3px);
    box-shadow: 0 10px 25px rgba(165, 66, 65, 0.5);
}

.cyber-btn-outline {
    background: transparent;
    border: 2px solid var(--primary, #73DEE2);
    color: var(--primary, #73DEE2);
}

.cyber-btn-outline:hover {
    background: var(--primary, #73DEE2);
    color: #070E17;
    box-shadow: 0 10px 25px rgba(115, 222, 226, 0.3);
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
    font-size: 1.2rem;
}

.cyber-stats {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
    gap: 2rem;
    max-width: 700px;
    margin: 0 auto;
}

.cyber-stat {
    background: transparent;
    border: 2px solid var(--primary, #73DEE2);
    padding: 1.5rem;
    border-radius: 8px;
    position: relative;
    transition: all 0.3s ease;
}

.cyber-stat:hover {
    transform: translateY(-5px);
    border-color: var(--accent, #A54241);
    box-shadow: 0 10px 25px rgba(165, 66, 65, 0.3);
}

.cyber-stat::before {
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

.cyber-stat-number {
    font-family: 'Orbitron', sans-serif;
    font-size: 2.2rem;
    font-weight: bold;
    color: var(--accent, #A54241);
    margin-bottom: 0.5rem;
}

.cyber-stat-label {
    font-size: 0.8rem;
    opacity: 0.8;
    text-transform: uppercase;
    letter-spacing: 1px;
}

/* Секция возможностей */
.cyber-features {
    background: rgba(7, 14, 23, 0.95);
    padding: 100px 0;
    border-top: 1px solid var(--primary, #73DEE2);
    border-bottom: 1px solid var(--primary, #73DEE2);
}

.cyber-section-title {
    text-align: center;
    font-family: 'Orbitron', sans-serif;
    font-size: 2.5rem;
    margin-bottom: 3rem;
    color: var(--primary, #73DEE2);
    text-transform: uppercase;
    letter-spacing: 2px;
}

.cyber-features-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 2rem;
}

.cyber-feature-card {
    background: transparent;
    border: 2px solid var(--primary, #73DEE2);
    padding: 3rem 2rem;
    border-radius: 10px;
    text-align: center;
    transition: all 0.3s ease;
    position: relative;
}

.cyber-feature-card:hover {
    transform: translateY(-10px);
    border-color: var(--accent, #A54241);
    box-shadow: 0 20px 40px rgba(165, 66, 65, 0.3);
}

.cyber-feature-card::before {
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

.cyber-feature-icon {
    font-size: 4rem;
    margin-bottom: 1.5rem;
    filter: drop-shadow(0 0 10px var(--primary));
}

.cyber-feature-card h3 {
    color: var(--primary, #73DEE2);
    margin-bottom: 1rem;
    font-size: 1.5rem;
    text-transform: uppercase;
    letter-spacing: 1px;
}

.cyber-feature-card p {
    color: var(--primary, #73DEE2);
    line-height: 1.6;
    opacity: 0.9;
    margin-bottom: 1.5rem;
}

.cyber-feature-status {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0.5rem;
    font-size: 0.8rem;
    color: var(--primary, #73DEE2);
}

.status-indicator {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background: var(--primary, #73DEE2);
    animation: status-pulse 2s infinite;
}

.status-indicator.active {
    background: #28a745;
}

@keyframes status-pulse {
    0%, 100% { opacity: 1; }
    50% { opacity: 0.5; }
}

/* Секция призыва к действию */
.cyber-cta {
    background: linear-gradient(135deg, rgba(7, 14, 23, 0.9), rgba(58, 25, 28, 0.9));
    padding: 100px 0;
    position: relative;
    overflow: hidden;
}

.cyber-cta::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background:
        radial-gradient(circle at 30% 70%, rgba(115, 222, 226, 0.1) 0%, transparent 50%),
        radial-gradient(circle at 70% 30%, rgba(165, 66, 65, 0.1) 0%, transparent 50%);
    pointer-events: none;
}

.cyber-cta-content {
    text-align: center;
    position: relative;
    z-index: 2;
}

.cyber-alert {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    background: rgba(165, 66, 65, 0.1);
    border: 1px solid var(--accent, #A54241);
    padding: 0.75rem 1.5rem;
    border-radius: 4px;
    margin-bottom: 2rem;
    animation: alert-pulse 3s infinite;
}

.alert-icon {
    font-size: 1.2rem;
}

.alert-text {
    color: var(--accent, #A54241);
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 1px;
}

.cyber-cta-content h2 {
    font-family: 'Orbitron', sans-serif;
    font-size: 3rem;
    margin-bottom: 1rem;
    text-transform: uppercase;
    letter-spacing: 2px;
    color: var(--primary, #73DEE2);
}

.cyber-cta-content p {
    font-size: 1.25rem;
    margin-bottom: 2rem;
    opacity: 0.9;
    color: var(--primary, #73DEE2);
}

.cyber-binary {
    color: rgba(115, 222, 226, 0.5);
    font-family: 'Courier New', monospace;
    font-size: 0.8rem;
    font-weight: bold;
    margin-top: 2rem;
    letter-spacing: 1px;
}

/* Анимации */
@keyframes pulse {
    0%, 100% { opacity: 1; }
    50% { opacity: 0.7; }
}

@keyframes alert-pulse {
    0%, 100% {
        box-shadow: 0 0 5px rgba(165, 66, 65, 0.5);
    }
    50% {
        box-shadow: 0 0 20px rgba(165, 66, 65, 0.8);
    }
}

/* Адаптивность */
@media (max-width: 768px) {
    .cyber-hero-title {
        font-size: 2.5rem;
    }

    .cyber-hero-buttons {
        flex-direction: column;
        align-items: center;
    }

    .cyber-stats {
        grid-template-columns: 1fr;
    }

    .cyber-section-title {
        font-size: 2rem;
    }

    .cyber-cta-content h2 {
        font-size: 2rem;
    }

    .cyber-features-grid {
        grid-template-columns: 1fr;
    }
}

@media (max-width: 480px) {
    .cyber-hero {
        padding: 80px 0 40px;
    }

    .cyber-hero-title {
        font-size: 2rem;
    }

    .cyber-hero-subtitle {
        font-size: 1rem;
    }

    .cyber-btn-large {
        padding: 1rem 1.5rem;
        font-size: 1rem;
    }

    .cyber-feature-card {
        padding: 2rem 1rem;
    }
}
</style>
