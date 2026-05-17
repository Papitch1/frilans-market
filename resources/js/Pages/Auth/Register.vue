<template>
    <AppLayout>
        <div class="cyber-auth-container">
            <div class="cyber-auth-card">
                <div class="cyber-auth-header">
                    <h1 class="cyber-auth-title cyber-font-orbitron">РЕГИСТРАЦИЯ</h1>
                    <p class="cyber-auth-subtitle">СОЗДАНИЕ НОВОГО ПРОФИЛЯ</p>
                </div>

                <form @submit.prevent="submit" class="cyber-auth-form">
                    <!-- Основная информация -->
                    <div class="cyber-form-group">
                        <label for="name" class="cyber-form-label">👤 ИМЯ</label>
                        <input
                            id="name"
                            v-model="form.name"
                            type="text"
                            required
                            class="cyber-form-input"
                            :class="{ 'cyber-form-input-error': form.errors.name }"
                            placeholder="Иван Иванов"
                        >
                        <div v-if="form.errors.name" class="cyber-error-message">
                            ⚠️ {{ form.errors.name }}
                        </div>
                    </div>

                    <div class="cyber-form-group">
                        <label for="email" class="cyber-form-label">ВАШ E-MAIL</label>
                        <input
                            id="email"
                            v-model="form.email"
                            type="email"
                            required
                            class="cyber-form-input"
                            :class="{ 'cyber-form-input-error': form.errors.email }"
                            placeholder="user@domain.com"
                        >
                        <div v-if="form.errors.email" class="cyber-error-message">
                            ⚠️ {{ form.errors.email }}
                        </div>
                    </div>

                    <div class="cyber-form-group">
                        <label for="telegram_username" class="cyber-form-label">ваша Яндекс почта</label>
                        <div class="cyber-input-with-prefix">
                            <span class="cyber-input-prefix"></span>
                            <input
                                id="telegram_username"
                                v-model="form.telegram_username"
                                type="text"
                                class="cyber-form-input"
                                :class="{ 'cyber-form-input-error': form.errors.telegram_username }"
                                placeholder="имя@yandex.ru"
                            >
                        </div>
                        <div v-if="form.errors.telegram_username" class="cyber-error-message">
                            ⚠️ {{ form.errors.telegram_username }}
                        </div>
                        <div class="cyber-form-hint">
                            📍 Этот ник будет отображаться в вашем профиле для связи
                        </div>
                    </div>

                    <div class="cyber-form-group">
                        <label for="password" class="cyber-form-label">ПАРОЛЬ</label>
                        <input
                            id="password"
                            v-model="form.password"
                            type="password"
                            required
                            class="cyber-form-input"
                            :class="{ 'cyber-form-input-error': form.errors.password }"
                            placeholder="••••••••"
                        >
                        <div v-if="form.errors.password" class="cyber-error-message">
                            ⚠️ {{ form.errors.password }}
                        </div>
                    </div>

                    <div class="cyber-form-group">
                        <label for="password_confirmation" class="cyber-form-label">ПОВТОРИТЕ ПАРОЛЬ</label>
                        <input
                            id="password_confirmation"
                            v-model="form.password_confirmation"
                            type="password"
                            required
                            class="cyber-form-input"
                            placeholder="••••••••"
                        >
                    </div>

                    <!-- Тип аккаунта -->
                    <div class="cyber-form-group">
                        <label class="cyber-form-label-section">ВЫБЕРЕТЕ РОЛЬ</label>
                        <div class="cyber-account-type-selector">
                            <label class="cyber-account-type-option">
                                <input
                                    type="radio"
                                    v-model="form.user_type"
                                    value="client"
                                    class="cyber-radio-input"
                                >
                                <div class="cyber-option-card" :class="{ 'cyber-option-card-selected': form.user_type === 'client' }">
                                    <div class="cyber-option-icon">👨‍💼</div>
                                    <div class="cyber-option-content">
                                        <h3 class="cyber-option-title">ЗАКАЗЧИК</h3>
                                        <p class="cyber-option-description">ИНИЦИАТОР ПРОЕКТОВ И ЗАДАЧ</p>
                                        <div class="cyber-option-features">
                                            <span class="cyber-option-feature">📋 Создание проектов</span>
                                            <span class="cyber-option-feature">💰 Управление бюджетом</span>
                                            <span class="cyber-option-feature">👥 Выбор исполнителей</span>
                                        </div>
                                    </div>
                                </div>
                            </label>
                            <label class="cyber-account-type-option">
                                <input
                                    type="radio"
                                    v-model="form.user_type"
                                    value="freelancer"
                                    class="cyber-radio-input"
                                >
                                <div class="cyber-option-card" :class="{ 'cyber-option-card-selected': form.user_type === 'freelancer' }">
                                    <div class="cyber-option-icon">👨‍💻</div>
                                    <div class="cyber-option-content">
                                        <h3 class="cyber-option-title">ИСПОЛНИТЕЛЬ</h3>
                                        <p class="cyber-option-description">РЕАЛИЗАТОР ТЕХНИЧЕСКИХ РЕШЕНИЙ</p>
                                        <div class="cyber-option-features">
                                            <span class="cyber-option-feature">💼 Отклик на проекты</span>
                                            <span class="cyber-option-feature">⚡ Продажа услуг</span>
                                            <span class="cyber-option-feature">🏆 Рост репутации</span>
                                        </div>
                                    </div>
                                </div>
                            </label>
                        </div>
                    </div>

                    <!-- Дополнительные поля для фрилансера
                    <div v-if="form.user_type === 'freelancer'" class="cyber-form-group cyber-freelancer-fields">
                        <label for="skills" class="cyber-form-label">🛠️ ТЕХНИЧЕСКИЕ КОМПЕТЕНЦИИ</label>
                        <input
                            id="skills"
                            v-model="form.skills"
                            type="text"
                            placeholder="HTML, CSS, JavaScript, PHP, Python, React"
                            class="cyber-form-input"
                        >
                        <div class="cyber-form-hint">
                            🎯 Перечислите навыки через запятую. Они помогут заказчикам найти вас
                        </div>
                    </div> -->

                    <!-- Кнопка регистрации -->
                    <button
                        type="submit"
                        :disabled="form.processing"
                        class="cyber-btn cyber-btn-primary cyber-btn-full"
                    >
                        <span v-if="form.processing" class="cyber-btn-loading">
                            <span class="cyber-spinner"></span>
                            АКТИВАЦИЯ ПРОФИЛЯ...
                        </span>
                        <span v-else class="cyber-btn-content">
                            <span class="btn-icon"></span>
                            ЗАРЕГИСТРИРОВАТЬСЯ
                        </span>
                    </button>

                    <!-- Ссылка на вход -->
                    <div class="cyber-auth-footer">
                        <p class="cyber-auth-link-text">
                            УЖЕ ИМЕЕТЕ СИСТЕМНЫЙ ПРОФИЛЬ?
                            <Link href="/login" class="cyber-auth-link">
                                <span class="cyber-link-icon">🔑</span>
                                ПЕРЕЙТИ К АВТОРИЗАЦИИ
                            </Link>
                        </p>
                    </div>
                </form>

                <div class="cyber-auth-decoration">
                    <div class="cyber-grid-line"></div>
                    <div class="cyber-grid-line"></div>
                    <div class="cyber-grid-line"></div>
                </div>
            </div>

            <div class="cyber-system-info">
                <div class="cyber-system-message">
                    <span class="cyber-system-icon">💡</span>
                    СИСТЕМНЫЙ ПРОФИЛЬ ПОЗВОЛЯЕТ УЧАСТВОВАТЬ В ПРОЕКТАХ, НАХОДИТЬ ИСПОЛНИТЕЛЕЙ И УПРАВЛЯТЬ ЗАДАЧАМИ.
                </div>
            </div>
        </div>
    </AppLayout>
</template>

<script>
import AppLayout from '@/Layouts/AppLayout.vue';
import { Link, useForm } from '@inertiajs/vue3';

export default {
    components: { AppLayout, Link },
    setup() {
        const form = useForm({
            name: '',
            email: '',
            telegram_username: '',
            password: '',
            password_confirmation: '',
            user_type: 'client',
            skills: ''
        });

        const submit = () => {
            form.post('/register');
        };

        return { form, submit };
    }
}
</script>

<style scoped>
/* Основные стили контейнера */
.cyber-auth-container {
    min-height: 100vh;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    background: #070E17;
    padding: 2rem;
    position: relative;
    overflow: hidden;
    font-family: 'Rajdhani', sans-serif;
}

.cyber-auth-container::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background:
        linear-gradient(45deg, rgba(115, 222, 226, 0.1) 1px, transparent 1px),
        linear-gradient(-45deg, rgba(165, 66, 65, 0.1) 1px, transparent 1px);
    background-size: 50px 50px;
    animation: gridMove 20s linear infinite;
    z-index: 0;
}

@keyframes gridMove {
    0% { transform: translate(0, 0); }
    100% { transform: translate(50px, 50px); }
}

/* Карточка */
.cyber-auth-card {
    background: rgba(7, 14, 23, 0.9);
    padding: 3rem;
    border-radius: 12px;
    border: 2px solid #73DEE2;
    box-shadow:
        0 0 30px rgba(115, 222, 226, 0.3),
        inset 0 0 20px rgba(115, 222, 226, 0.1);
    width: 100%;
    max-width: 480px;
    position: relative;
    z-index: 1;
    backdrop-filter: blur(10px);
}

.cyber-auth-card::before {
    content: '';
    position: absolute;
    top: 2px;
    left: 2px;
    right: 2px;
    bottom: 2px;
    border: 1px solid #A54241;
    border-radius: 10px;
    pointer-events: none;
    opacity: 0.7;
}

/* Заголовок */
.cyber-auth-header {
    text-align: center;
    margin-bottom: 2.5rem;
    position: relative;
    padding-bottom: 1.5rem;
    border-bottom: 2px solid rgba(115, 222, 226, 0.3);
}

.cyber-auth-header::after {
    content: '';
    position: absolute;
    bottom: -2px;
    left: 25%;
    width: 50%;
    height: 2px;
    background: #A54241;
}

.cyber-auth-title {
    font-size: 2rem;
    color: #73DEE2;
    margin-bottom: 0.5rem;
    text-transform: uppercase;
    letter-spacing: 2px;
    text-shadow: 0 0 10px rgba(115, 222, 226, 0.5);
    font-family: 'Orbitron', sans-serif;
}

.cyber-auth-subtitle {
    font-size: 1rem;
    color: #A54241;
    text-transform: uppercase;
    letter-spacing: 1px;
    font-weight: 600;
}

/* Форма */
.cyber-auth-form {
    margin-top: 2rem;
}

/* Группы формы */
.cyber-form-group {
    margin-bottom: 1.8rem;
    position: relative;
}

.cyber-form-label {
    display: block;
    margin-bottom: 0.8rem;
    font-weight: 600;
    color: #73DEE2;
    text-transform: uppercase;
    letter-spacing: 0.8px;
    font-size: 0.9rem;
}

.cyber-form-label-section {
    font-size: 1.1rem !important;
    color: #A54241 !important;
    margin-bottom: 1.5rem !important;
    text-align: center;
    border-bottom: 2px solid rgba(165, 66, 65, 0.3);
    padding-bottom: 0.8rem;
    display: block;
}

/* Поля ввода */
.cyber-form-input {
    width: 100%;
    padding: 0.9rem 1.2rem;
    background: rgba(7, 14, 23, 0.8);
    border: 2px solid #73DEE2;
    border-radius: 8px;
    color: #73DEE2;
    font-family: 'Rajdhani', sans-serif;
    font-size: 1rem;
    font-weight: 500;
    transition: all 0.3s ease;
    box-sizing: border-box;
}

.cyber-form-input::placeholder {
    color: rgba(115, 222, 226, 0.5);
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.cyber-form-input:focus {
    outline: none;
    border-color: #A54241;
    box-shadow:
        0 0 15px rgba(165, 66, 65, 0.5),
        inset 0 0 15px rgba(165, 66, 65, 0.1);
    background: rgba(7, 14, 23, 0.95);
}

.cyber-form-input-error {
    border-color: #ff4444 !important;
    box-shadow: 0 0 10px rgba(255, 68, 68, 0.5) !important;
}

/* Поле с префиксом */
.cyber-input-with-prefix {
    position: relative;
    display: flex;
    align-items: center;
}

.cyber-input-prefix {
    position: absolute;
    left: 1.2rem;
    color: #73DEE2;
    font-weight: 600;
    font-size: 1rem;
    pointer-events: none;
    z-index: 2;
}

.cyber-input-with-prefix .cyber-form-input {
    padding-left: 2.2rem;
}

/* Сообщения об ошибках */
.cyber-error-message {
    color: #ff4444;
    font-size: 0.85rem;
    margin-top: 0.5rem;
    padding-left: 0.5rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    font-weight: 600;
}

/* Подсказки */
.cyber-form-hint {
    margin-top: 0.5rem;
    color: rgba(115, 222, 226, 0.7);
    font-size: 0.85rem;
    display: flex;
    align-items: center;
    gap: 0.3rem;
    padding-left: 0.5rem;
}

/* Выбор типа аккаунта */
.cyber-account-type-selector {
    display: flex;
    flex-direction: column;
    gap: 1rem;
    margin-top: 1rem;
}

.cyber-account-type-option {
    cursor: pointer;
}

.cyber-radio-input {
    display: none;
}

.cyber-option-card {
    background: rgba(115, 222, 226, 0.05);
    border: 2px solid rgba(115, 222, 226, 0.3);
    border-radius: 10px;
    padding: 1.5rem;
    display: flex;
    align-items: flex-start;
    gap: 1.2rem;
    transition: all 0.4s ease;
    position: relative;
    overflow: hidden;
}

.cyber-option-card:hover {
    border-color: #73DEE2;
    background: rgba(115, 222, 226, 0.1);
    transform: translateX(5px);
    box-shadow: 0 5px 20px rgba(115, 222, 226, 0.2);
}

.cyber-option-card-selected {
    border-color: #A54241;
    background: rgba(165, 66, 65, 0.1);
    box-shadow:
        0 0 25px rgba(165, 66, 65, 0.3),
        inset 0 0 15px rgba(165, 66, 65, 0.1);
}

.cyber-option-card-selected::before {
    content: '✅ ВЫБРАНО';
    position: absolute;
    top: 10px;
    right: 10px;
    background: #A54241;
    color: white;
    font-size: 0.7rem;
    padding: 0.3rem 0.6rem;
    border-radius: 4px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    font-weight: 700;
    animation: pulseSelected 2s infinite;
}

@keyframes pulseSelected {
    0%, 100% { opacity: 1; }
    50% { opacity: 0.8; }
}

.cyber-option-icon {
    font-size: 2.5rem;
    flex-shrink: 0;
    background: rgba(7, 14, 23, 0.8);
    border: 2px solid #73DEE2;
    border-radius: 50%;
    width: 60px;
    height: 60px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.cyber-option-card-selected .cyber-option-icon {
    border-color: #A54241;
    box-shadow: 0 0 15px rgba(165, 66, 65, 0.5);
}

.cyber-option-content {
    flex: 1;
}

.cyber-option-title {
    color: #73DEE2;
    margin: 0 0 0.5rem 0;
    font-size: 1.3rem;
    text-transform: uppercase;
    letter-spacing: 1px;
    font-family: 'Orbitron', sans-serif;
}

.cyber-option-description {
    color: #A54241;
    margin: 0 0 1rem 0;
    font-weight: 600;
    font-size: 0.9rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.cyber-option-features {
    display: flex;
    flex-wrap: wrap;
    gap: 0.5rem;
    margin-top: 0.5rem;
}

.cyber-option-feature {
    background: rgba(115, 222, 226, 0.1);
    color: rgba(115, 222, 226, 0.9);
    padding: 0.4rem 0.8rem;
    border-radius: 4px;
    font-size: 0.8rem;
    border: 1px solid rgba(115, 222, 226, 0.3);
    text-transform: uppercase;
    letter-spacing: 0.3px;
}

.cyber-option-card-selected .cyber-option-feature {
    background: rgba(165, 66, 65, 0.2);
    color: rgba(255, 255, 255, 0.9);
    border-color: rgba(165, 66, 65, 0.5);
}

/* Поля для фрилансера */
.cyber-freelancer-fields {
    margin-top: 2rem;
    padding-top: 1.5rem;
    border-top: 2px solid rgba(115, 222, 226, 0.3);
    animation: fadeIn 0.5s ease;
}

@keyframes fadeIn {
    from { opacity: 0; transform: translateY(-10px); }
    to { opacity: 1; transform: translateY(0); }
}

/* Кнопки */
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
    border-radius: 8px;
    cursor: pointer;
    transition: all 0.3s ease;
    text-transform: uppercase;
    letter-spacing: 0.8px;
    position: relative;
    overflow: hidden;
}

.cyber-btn-primary {
    background: linear-gradient(45deg, #A54241, #73DEE2);
    color: #070E17;
    border: 1px solid #73DEE2;
}

.cyber-btn-primary:hover:not(:disabled) {
    transform: translateY(-2px);
    box-shadow: 0 5px 20px rgba(165, 66, 65, 0.5);
}

.cyber-btn-full {
    width: 100%;
}

.cyber-btn:disabled {
    opacity: 0.6;
    cursor: not-allowed;
    transform: none !important;
}

.cyber-btn-content {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0.5rem;
}

.btn-icon {
    font-size: 1.2rem;
}

/* Спиннер загрузки */
.cyber-btn-loading {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0.5rem;
    animation: pulse 1.5s infinite;
}

@keyframes pulse {
    0%, 100% { opacity: 1; }
    50% { opacity: 0.6; }
}

.cyber-spinner {
    width: 20px;
    height: 20px;
    border: 2px solid transparent;
    border-top: 2px solid #070E17;
    border-radius: 50%;
    animation: spin 1s linear infinite;
    margin-right: 10px;
}

@keyframes spin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}

/* Футер формы */
.cyber-auth-footer {
    margin-top: 2rem;
    padding-top: 1.5rem;
    border-top: 1px solid rgba(115, 222, 226, 0.2);
    text-align: center;
}

.cyber-auth-link-text {
    color: rgba(115, 222, 226, 0.7);
    font-size: 0.9rem;
}

.cyber-auth-link {
    display: inline-flex;
    align-items: center;
    gap: 0.3rem;
    margin-top: 0.5rem;
    color: #A54241;
    text-decoration: none;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.8px;
    padding: 0.5rem 1rem;
    border: 1px solid #A54241;
    border-radius: 6px;
    transition: all 0.3s ease;
}

.cyber-auth-link:hover {
    background: rgba(165, 66, 65, 0.1);
    box-shadow: 0 0 15px rgba(165, 66, 65, 0.3);
    transform: translateY(-2px);
}

.cyber-link-icon {
    font-size: 1.1rem;
}

/* Декоративные элементы */
.cyber-auth-decoration {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    pointer-events: none;
    z-index: 0;
}

.cyber-grid-line {
    position: absolute;
    background: linear-gradient(90deg, transparent, #73DEE2, transparent);
    opacity: 0.1;
}

.cyber-grid-line:nth-child(1) {
    top: 20%;
    left: 0;
    right: 0;
    height: 1px;
    animation: scanline 4s linear infinite;
}

.cyber-grid-line:nth-child(2) {
    top: 50%;
    left: 0;
    right: 0;
    height: 1px;
    animation: scanline 3s linear infinite 0.5s;
}

.cyber-grid-line:nth-child(3) {
    top: 80%;
    left: 0;
    right: 0;
    height: 1px;
    animation: scanline 5s linear infinite 1s;
}

@keyframes scanline {
    0% { transform: translateX(-100%); }
    100% { transform: translateX(100%); }
}

/* Системное сообщение */
.cyber-system-info {
    margin-top: 2rem;
    max-width: 480px;
    width: 100%;
}

.cyber-system-message {
    background: rgba(115, 222, 226, 0.05);
    border: 1px solid rgba(115, 222, 226, 0.3);
    border-radius: 8px;
    padding: 1rem;
    text-align: center;
    color: rgba(115, 222, 226, 0.8);
    font-size: 0.85rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0.5rem;
}

.cyber-system-icon {
    font-size: 1.2rem;
    color: #A54241;
}

/* Анимация кнопки при наведении */
.cyber-btn::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
    transition: 0.5s;
}

.cyber-btn:hover::before {
    left: 100%;
}

/* Адаптивность */
@media (max-width: 768px) {
    .cyber-auth-container {
        padding: 1rem;
    }

    .cyber-auth-card {
        padding: 2rem;
        max-width: 100%;
    }

    .cyber-auth-title {
        font-size: 1.5rem;
    }

    .cyber-auth-subtitle {
        font-size: 0.9rem;
    }

    .cyber-form-input {
        padding: 0.8rem 1rem;
    }

    .cyber-account-type-selector {
        gap: 0.8rem;
    }

    .cyber-option-card {
        flex-direction: column;
        text-align: center;
        align-items: center;
        padding: 1.2rem;
    }

    .cyber-option-icon {
        width: 50px;
        height: 50px;
        font-size: 2rem;
    }

    .cyber-option-features {
        justify-content: center;
    }

    .cyber-option-card-selected::before {
        position: static;
        margin-top: 0.5rem;
    }
}

@media (max-width: 480px) {
    .cyber-auth-card {
        padding: 1.5rem;
    }

    .cyber-auth-title {
        font-size: 1.3rem;
    }

    .cyber-option-title {
        font-size: 1.1rem;
    }

    .cyber-option-description {
        font-size: 0.8rem;
    }

    .cyber-option-feature {
        font-size: 0.7rem;
        padding: 0.3rem 0.6rem;
    }

    .cyber-btn {
        padding: 0.6rem 1.2rem;
        font-size: 0.9rem;
    }
}
</style>
