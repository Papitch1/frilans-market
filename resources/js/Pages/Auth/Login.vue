<template>
    <AppLayout>
        <div class="cyber-auth-container">
            <div class="cyber-auth-card">
                <div class="cyber-auth-header">
                    <h1 class="cyber-auth-title cyber-font-orbitron">АВТОРИЗАЦИЯ</h1>
                    <p class="cyber-auth-subtitle">АВТОРИЗАЦИЯ ТРЕБУЕТСЯ ДЛЯ ДОСТУПА К САЙТУ</p>
                </div>

                <!-- Социальные кнопки входа -->
                <div class="cyber-social-auth">
                    <a
                        :href="route('auth.github')"
                        class="cyber-social-btn cyber-github-btn"
                    >
                        <span class="cyber-social-icon">
                            <svg class="github-icon" viewBox="0 0 24 24">
                                <path fill="currentColor" d="M12,2A10,10 0 0,0 2,12C2,16.42 4.87,20.17 8.84,21.5C9.34,21.58 9.5,21.27 9.5,21C9.5,20.77 9.5,20.14 9.5,19.31C6.73,19.91 6.14,17.97 6.14,17.97C5.68,16.81 5.03,16.5 5.03,16.5C4.12,15.88 5.1,15.9 5.1,15.9C6.1,15.97 6.63,16.93 6.63,16.93C7.5,18.45 8.97,18 9.54,17.76C9.63,17.11 9.89,16.67 10.17,16.42C7.95,16.17 5.62,15.31 5.62,11.5C5.62,10.39 6,9.5 6.65,8.79C6.55,8.54 6.2,7.5 6.75,6.15C6.75,6.15 7.59,5.88 9.5,7.17C10.29,6.95 11.15,6.84 12,6.84C12.85,6.84 13.71,6.95 14.5,7.17C16.41,5.88 17.25,6.15 17.25,6.15C17.8,7.5 17.45,8.54 17.35,8.79C18,9.5 18.38,10.39 18.38,11.5C18.38,15.32 16.04,16.16 13.81,16.41C14.17,16.72 14.5,17.33 14.5,18.26C14.5,19.6 14.5,20.68 14.5,21C14.5,21.27 14.66,21.59 15.17,21.5C19.14,20.16 22,16.42 22,12A10,10 0 0,0 12,2Z"/>
                            </svg>
                        </span>
                        <span class="cyber-social-text">ВХОД ЧЕРЕЗ GITHUB</span>
                    </a>
                </div>

                <div class="cyber-auth-divider">
                    <span class="cyber-divider-line"></span>
                    <span class="cyber-divider-text">ИЛИ</span>
                    <span class="cyber-divider-line"></span>
                </div>

                <form @submit.prevent="submit" class="cyber-auth-form">
                    <div class="cyber-form-group">
                        <label for="email" class="cyber-form-label"> EMAIL</label>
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
                        <label for="password" class="cyber-form-label"> ПАРОЛЬ</label>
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

                    <div class="cyber-form-group cyber-checkbox-group">
                        <label class="cyber-checkbox-label">
                            <input
                                type="checkbox"
                                v-model="form.remember"
                                class="cyber-checkbox-input"
                            >
                            <span class="cyber-checkbox-text">СОХРАНИТЬ?</span>
                        </label>
                    </div>

                    <button
                        type="submit"
                        :disabled="form.processing"
                        class="cyber-btn cyber-btn-primary cyber-btn-full cyber-auth-btn"
                    >
                        <span v-if="form.processing" class="cyber-btn-loading">🔄 ПРОЦЕСС АВТОРИЗАЦИИ...</span>
                        <span v-else class="cyber-btn-content">
                            <span class="btn-icon"></span>
                            ВОЙТИ
                        </span>
                    </button>

                    <div class="cyber-auth-footer">
                        <p class="cyber-auth-link-text">
                            У ВАС НЕТ АККАУНТА НА НАШЕМ САЙТЕ?
                            <Link href="/register" class="cyber-auth-link">
                                ПЕРЕЙТИ К РЕГИСТРАЦИИ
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
                    <span class="cyber-system-icon">⚠️</span>
                    СИСТЕМА КОНТРОЛИРУЕТ ВСЕ ПОПЫТКИ ВХОДА. НЕСАНКЦИОНИРОВАННЫЙ ДОСТУП БУДЕТ ЗАБЛОКИРОВАН.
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
            email: '',
            password: '',
            remember: false,
        });

        const submit = () => {
            form.post('/login');
        };

        return { form, submit };
    }
}
</script>

<style scoped>
/* Добавленные стили для социальных кнопок */
.cyber-social-auth {
    margin: 1.5rem 0 2rem;
}

.cyber-social-btn {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 1rem;
    width: 100%;
    padding: 1rem;
    border-radius: 8px;
    text-decoration: none;
    font-family: 'Rajdhani', sans-serif;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 1px;
    transition: all 0.3s ease;
    position: relative;
    overflow: hidden;
    border: 2px solid;
}

.cyber-github-btn {
    background: rgba(36, 41, 46, 0.8);
    border-color: #24292e;
    color: #f0f6fc;
    box-shadow: 0 0 15px rgba(36, 41, 46, 0.4);
}

.cyber-github-btn:hover {
    background: rgba(36, 41, 46, 0.95);
    border-color: #58a6ff;
    box-shadow:
        0 0 25px rgba(88, 166, 255, 0.6),
        inset 0 0 10px rgba(88, 166, 255, 0.1);
    transform: translateY(-2px);
}

.cyber-github-btn::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(88, 166, 255, 0.2), transparent);
    transition: 0.5s;
}

.cyber-github-btn:hover::before {
    left: 100%;
}

.github-icon {
    width: 24px;
    height: 24px;
    filter: drop-shadow(0 0 3px rgba(88, 166, 255, 0.5));
}

.cyber-social-icon {
    display: flex;
    align-items: center;
    justify-content: center;
}

.cyber-social-text {
    font-size: 1rem;
}

/* Разделитель */
.cyber-auth-divider {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 1rem;
    margin: 2rem 0;
    position: relative;
}

.cyber-divider-line {
    flex: 1;
    height: 2px;
    background: linear-gradient(90deg, transparent, var(--primary, #73DEE2), transparent);
    opacity: 0.5;
}

.cyber-divider-text {
    color: var(--accent, #A54241);
    font-family: 'Orbitron', sans-serif;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 2px;
    padding: 0 1rem;
    background: rgba(7, 14, 23, 0.9);
    z-index: 1;
}

/* Киберанк стили для страницы логина */
.cyber-auth-container {
    min-height: 100vh;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    background: var(--dark-bg, #070E17);
    padding: 2rem;
    position: relative;
    overflow: hidden;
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

.cyber-auth-card {
    background: rgba(7, 14, 23, 0.9);
    padding: 3rem;
    border-radius: 12px;
    border: 2px solid var(--primary, #73DEE2);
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
    border: 1px solid var(--accent, #A54241);
    border-radius: 10px;
    pointer-events: none;
    opacity: 0.7;
}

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
    background: var(--accent, #A54241);
}

.cyber-auth-title {
    font-size: 2rem;
    color: var(--primary, #73DEE2);
    margin-bottom: 0.5rem;
    text-transform: uppercase;
    letter-spacing: 2px;
    text-shadow: 0 0 10px rgba(115, 222, 226, 0.5);
    font-family: 'Orbitron', sans-serif;
}

.cyber-auth-subtitle {
    font-size: 1rem;
    color: var(--accent, #A54241);
    text-transform: uppercase;
    letter-spacing: 1px;
    font-weight: 600;
    font-family: 'Rajdhani', sans-serif;
}

.cyber-auth-form {
    margin-top: 0;
}

.cyber-form-group {
    margin-bottom: 1.8rem;
    position: relative;
}

.cyber-form-label {
    display: block;
    margin-bottom: 0.8rem;
    font-weight: 600;
    color: var(--primary, #73DEE2);
    text-transform: uppercase;
    letter-spacing: 0.8px;
    font-size: 0.9rem;
    font-family: 'Rajdhani', sans-serif;
}

.cyber-form-input {
    width: 100%;
    padding: 0.9rem 1.2rem;
    background: rgba(7, 14, 23, 0.8);
    border: 2px solid var(--primary, #73DEE2);
    border-radius: 8px;
    color: var(--primary, #73DEE2);
    font-family: 'Rajdhani', sans-serif;
    font-size: 1rem;
    font-weight: 500;
    transition: all 0.3s ease;
    box-shadow: inset 0 0 10px rgba(115, 222, 226, 0.1);
}

.cyber-form-input::placeholder {
    color: rgba(115, 222, 226, 0.5);
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.cyber-form-input:focus {
    outline: none;
    border-color: var(--accent, #A54241);
    box-shadow:
        0 0 15px rgba(165, 66, 65, 0.5),
        inset 0 0 15px rgba(165, 66, 65, 0.1);
    background: rgba(7, 14, 23, 0.95);
}

.cyber-form-input-error {
    border-color: #ff4444 !important;
    box-shadow: 0 0 10px rgba(255, 68, 68, 0.5) !important;
}

.cyber-error-message {
    color: #ff4444;
    font-size: 0.85rem;
    margin-top: 0.5rem;
    padding-left: 0.5rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    font-weight: 600;
    font-family: 'Rajdhani', sans-serif;
}

/* Чекбокс */
.cyber-checkbox-group {
    margin: 1.5rem 0;
}

.cyber-checkbox-label {
    display: flex;
    align-items: center;
    gap: 0.8rem;
    cursor: pointer;
    padding: 0.8rem;
    background: rgba(115, 222, 226, 0.05);
    border: 1px solid rgba(115, 222, 226, 0.2);
    border-radius: 6px;
    transition: all 0.3s ease;
}

.cyber-checkbox-label:hover {
    border-color: var(--accent, #A54241);
    background: rgba(165, 66, 65, 0.05);
}

.cyber-checkbox-input {
    width: 20px;
    height: 20px;
    cursor: pointer;
    accent-color: var(--primary, #73DEE2);
    background: rgba(7, 14, 23, 0.8);
    border: 2px solid var(--primary, #73DEE2);
    border-radius: 4px;
    transition: all 0.3s ease;
}

.cyber-checkbox-input:checked {
    background: var(--primary, #73DEE2);
    box-shadow: 0 0 10px rgba(115, 222, 226, 0.5);
}

.cyber-checkbox-text {
    color: rgba(115, 222, 226, 0.9);
    font-weight: 500;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    font-size: 0.9rem;
    font-family: 'Rajdhani', sans-serif;
}

/* Кнопка входа */
.cyber-auth-btn {
    margin-top: 1rem;
    padding: 1rem;
    font-size: 1.1rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 1px;
    position: relative;
    overflow: hidden;
}

.cyber-auth-btn::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
    transition: 0.5s;
}

.cyber-auth-btn:hover::before {
    left: 100%;
}

.cyber-btn-content {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0.5rem;
}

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

/* Футер с ссылкой */
.cyber-auth-footer {
    margin-top: 2rem;
    padding-top: 1.5rem;
    border-top: 1px solid rgba(115, 222, 226, 0.2);
    text-align: center;
}

.cyber-auth-link-text {
    color: rgba(115, 222, 226, 0.7);
    font-size: 0.9rem;
    font-family: 'Rajdhani', sans-serif;
}

.cyber-auth-link {
    display: inline-flex;
    align-items: center;
    gap: 0.3rem;
    margin-top: 0.5rem;
    color: var(--accent, #A54241);
    text-decoration: none;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.8px;
    padding: 0.5rem 1rem;
    border: 1px solid var(--accent, #A54241);
    border-radius: 6px;
    transition: all 0.3s ease;
    font-family: 'Rajdhani', sans-serif;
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
    background: linear-gradient(90deg, transparent, var(--primary, #73DEE2), transparent);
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
    font-family: 'Rajdhani', sans-serif;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0.5rem;
}

.cyber-system-icon {
    font-size: 1.2rem;
    color: var(--accent, #A54241);
}

/* Общие стили кнопок */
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
    background: linear-gradient(45deg, var(--accent, #A54241), var(--primary, #73DEE2));
    color: #070E17;
    border: 1px solid var(--primary, #73DEE2);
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

.btn-icon {
    font-size: 1.2rem;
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

    .cyber-social-text {
        font-size: 0.9rem;
    }

    .cyber-divider-text {
        font-size: 0.8rem;
        padding: 0 0.5rem;
    }
}

@media (max-width: 480px) {
    .cyber-auth-card {
        padding: 1.5rem;
    }

    .cyber-auth-title {
        font-size: 1.3rem;
    }

    .cyber-checkbox-label {
        flex-direction: column;
        align-items: flex-start;
        gap: 0.5rem;
    }

    .cyber-system-message {
        flex-direction: column;
        text-align: left;
    }

    .cyber-social-btn {
        flex-direction: column;
        gap: 0.5rem;
        padding: 0.8rem;
    }

    .cyber-social-text {
        font-size: 0.8rem;
    }

    .github-icon {
        width: 20px;
        height: 20px;
    }
}
</style>
