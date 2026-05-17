<template>
    <AppLayout>
        <div class="cyber-create-page">
            <div class="container">
                <!-- Заголовок страницы -->
                <div class="cyber-page-header">
                    <div class="cyber-header-content">
                        <h1 class="cyber-page-title"> СОЗДАНИЕ ПРОЕКТА</h1>
                        <p class="cyber-page-subtitle">ЗАПОЛНИТЕ ДАННЫЕ ДЛЯ СОЗДАНИЯ ПРОЕКТА</p>
                    </div>
                </div>

                <div class="cyber-form-container">
                    <!-- Основная форма -->
                    <div class="cyber-form-section">
                        <form @submit.prevent="submit" class="cyber-form">
                            <!-- Название модуля -->
                            <div class="cyber-form-group full-width">
                                <label for="title" class="cyber-form-label">
                                    <span class="label-icon"></span>
                                    НАЗВАНИЕ ПРОЕКТА *
                                </label>
                                <input
                                    id="title"
                                    v-model="form.title"
                                    type="text"
                                    required
                                    placeholder="ВВЕДИТЕ КОДОВОЕ НАЗВАНИЕ ПРОЕКТА..."
                                    class="cyber-form-input"
                                    :class="{ 'cyber-input-error': form.errors.title }"
                                >
                                <div v-if="form.errors.title" class="cyber-error-message">
                                     {{ form.errors.title }}
                                </div>
                                <div class="cyber-form-hint">
                                    Уникальное идентификационное имя для системного каталога
                                </div>
                            </div>

                            <!-- Категория и Бюджет в одной строке -->
                            <div class="cyber-form-row">
                                <div class="cyber-form-group half-width">
                                    <label for="category_id" class="cyber-form-label">
                                        <span class="label-icon"></span>
                                        КАТЕГОРИЯ *
                                    </label>
                                    <select
                                        id="category_id"
                                        v-model="form.category_id"
                                        required
                                        class="cyber-form-select"
                                        :class="{ 'cyber-input-error': form.errors.category_id }"
                                    >
                                        <option value="">-- ВЫБЕРИТЕ КАТЕГОРИЮ --</option>
                                        <option
                                            v-for="category in categories"
                                            :key="category.id"
                                            :value="category.id"
                                        >
                                            {{ category.icon }} {{ category.name.toUpperCase() }}
                                        </option>
                                    </select>
                                    <div v-if="form.errors.category_id" class="cyber-error-message">
                                         {{ form.errors.category_id }}
                                    </div>
                                </div>

                                <div class="cyber-form-group half-width">
                                    <label for="budget" class="cyber-form-label">
                                        <span class="label-icon"></span>
                                        СТОИМОСТЬ *
                                    </label>
                                    <input
                                        id="budget"
                                        v-model="form.budget"
                                        type="number"
                                        min="1000"
                                        step="1000"
                                        required
                                        placeholder="10000"
                                        class="cyber-form-input"
                                        :class="{ 'cyber-input-error': form.errors.budget }"
                                    >
                                    <div v-if="form.errors.budget" class="cyber-error-message">
                                         {{ form.errors.budget }}
                                    </div>
                                    <div class="cyber-form-hint">
                                        МИНИМУМ: 1,000 РУБ.
                                    </div>
                                </div>
                            </div>

                            <!-- Срок выполнения -->
                            <div class="cyber-form-group full-width">
                                <label for="deadline" class="cyber-form-label">
                                    <span class="label-icon"></span>
                                    СРОКИ *
                                </label>
                                <div class="cyber-date-input-wrapper">
                                    <input
                                        id="deadline"
                                        v-model="form.deadline"
                                        type="date"
                                        :min="minDate"
                                        required
                                        class="cyber-form-input cyber-date-input"
                                        :class="{ 'cyber-input-error': form.errors.deadline }"
                                    >
                                    <span class="cyber-date-icon"></span>
                                </div>
                                <div v-if="form.errors.deadline" class="cyber-error-message">
                                     {{ form.errors.deadline }}
                                </div>
                                <div class="cyber-form-hint">
                                    УСТАНОВИТЕ ДЕДЛАЙН ДЛЯ СИСТЕМНОЙ АКТИВАЦИИ
                                </div>
                            </div>

                            <!-- Описание -->
                            <div class="cyber-form-group full-width">
                                <label for="description" class="cyber-form-label">
                                    <span class="label-icon"></span>
                                    ОПИСАНИЕ *
                                </label>
                                <textarea
                                    id="description"
                                    v-model="form.description"
                                    required
                                    rows="6"
                                    placeholder="ОПИШИТЕ ТРЕБОВАНИЯ К СОЗДАНИЮ ПРОЕКТА:"
                                    class="cyber-form-textarea"
                                    :class="{ 'cyber-input-error': form.errors.description }"
                                ></textarea>
                                <div class="cyber-form-meta">
                                    <span class="cyber-char-count">{{ form.description.length }}/5000 СИМВОЛОВ</span>
                                </div>
                                <div v-if="form.errors.description" class="cyber-error-message">
                                     {{ form.errors.description }}
                                </div>
                            </div>

                            <!-- Навыки -->
                            <div class="cyber-form-group full-width">
                                <label for="skills_required" class="cyber-form-label">
                                    <span class="label-icon">🛠️</span>
                                    ТРЕБУЕМЫЕ КОМПЕТЕНЦИИ *
                                </label>
                                <input
                                    id="skills_required"
                                    v-model="form.skills_required"
                                    type="text"
                                    required
                                    placeholder="PHP, LARAVEL, VUE.JS, MYSQL, JAVASCRIPT..."
                                    class="cyber-form-input"
                                    :class="{ 'cyber-input-error': form.errors.skills_required }"
                                >
                                <div v-if="form.errors.skills_required" class="cyber-error-message">
                                     {{ form.errors.skills_required }}
                                </div>
                                <div class="cyber-form-hint">
                                    ПЕРЕЧИСЛИТЕ КОМПЕТЕНЦИИ ЧЕРЕЗ ЗАПЯТУЮ
                                </div>

                                <!-- Популярные навыки -->
                                <div class="cyber-skills-suggestions">
                                    <div class="cyber-suggestions-title">СТАНДАРТНЫЕ КОМПЕТЕНЦИИ:</div>
                                    <div class="cyber-skills-tags">
                                        <span
                                            v-for="skill in popularSkills"
                                            :key="skill"
                                            class="cyber-skill-tag"
                                            @click="addSkill(skill)"
                                        >
                                            {{ skill }}
                                        </span>
                                    </div>
                                </div>
                            </div>

                            <!-- Кнопки отправки -->
                            <div class="cyber-form-actions full-width">
                                <button
                                    type="button"
                                    @click="saveDraft"
                                    :disabled="form.processing"
                                    class="cyber-btn cyber-btn-outline"
                                >
                                    <span class="btn-icon">💾</span>
                                    СОХРАНИТЬ В АРХИВ
                                </button>
                                <button
                                    type="submit"
                                    :disabled="form.processing"
                                    class="cyber-btn cyber-btn-primary"
                                >
                                    <span v-if="form.processing" class="btn-icon"></span>
                                    <span v-else class="btn-icon"></span>
                                    {{ form.processing ? 'АКТИВАЦИЯ...' : 'ОПУБЛИКОВАТЬ ПРОЕКТ' }}
                                </button>
                            </div>
                        </form>
                    </div>

                    <!-- Боковая панель -->
                    <div class="cyber-sidebar">
                        <!-- Советы -->
                        <div class="cyber-tips-card">
                            <h3 class="cyber-tips-title"> СИСТЕМНЫЕ РЕКОМЕНДАЦИИ</h3>
                            <div class="cyber-tips-list">
                                <div class="cyber-tip-item">
                                    <div class="cyber-tip-icon"></div>
                                    <div class="cyber-tip-content">
                                        <strong>КОНКРЕТНЫЕ ПОКАЗАТЕЛИ</strong>
                                        <p>Четко определите целевые метрики и функционал</p>
                                    </div>
                                </div>
                                <div class="cyber-tip-item">
                                    <div class="cyber-tip-icon"></div>
                                    <div class="cyber-tip-content">
                                        <strong>ОПТИМАЛЬНЫЕ РЕСУРСЫ</strong>
                                        <p>Установите адекватную цену на выполнение проекта</p>
                                    </div>
                                </div>
                                <div class="cyber-tip-item">
                                    <div class="cyber-tip-icon"></div>
                                    <div class="cyber-tip-content">
                                        <strong>РЕАЛЬНЫЙ ТАЙМЛАЙН</strong>
                                        <p>Учтите время на системные проверки и коррекции</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Предпросмотр бюджета -->
                        <div class="cyber-budget-preview">
                            <div class="cyber-budget-card">
                                <h3> ИТОГОВАЯ ЦЕНА</h3>
                                <div class="cyber-budget-amount">{{ formattedBudget }} РУБ.</div>
                                <div class="cyber-budget-hint">
                                   КОМИССИЯ: {{ platformFee }} РУБ. (5%)
                                </div>
                                <div class="cyber-budget-total">
                                    ИСПОЛНИТЕЛЬ ПОЛУЧИТ: {{ freelancerAmount }} РУБ.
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
import { Link, useForm } from '@inertiajs/vue3';

export default {
    components: { AppLayout, Link },
    props: {
        categories: Array
    },
    setup() {
        const form = useForm({
            title: '',
            description: '',
            category_id: '',
            budget: 10000,
            deadline: '',
            skills_required: '',
            status: 'open'
        });

        const submit = () => {
            form.post(route('projects.store'));
        };

        const saveDraft = () => {
            form.status = 'draft';
            form.post(route('projects.store'));
        };

        return { form, submit, saveDraft };
    },
    data() {
        return {
            popularSkills: [
                'PHP', 'Laravel', 'Vue.js', 'React', 'JavaScript',
                'HTML', 'CSS', 'MySQL', 'Python', 'Node.js',
                'Figma', 'UI/UX Design', 'SEO', 'WordPress'
            ],
            minDate: new Date().toISOString().split('T')[0]
        }
    },
    computed: {
        formattedBudget() {
            return new Intl.NumberFormat('ru-RU').format(this.form.budget);
        },
        platformFee() {
            return Math.round(this.form.budget * 0.05);
        },
        freelancerAmount() {
            return new Intl.NumberFormat('ru-RU').format(this.form.budget - this.platformFee);
        }
    },
    methods: {
        addSkill(skill) {
            const currentSkills = this.form.skills_required ? this.form.skills_required.split(',').map(s => s.trim()) : [];
            if (!currentSkills.includes(skill)) {
                currentSkills.push(skill);
                this.form.skills_required = currentSkills.join(', ');
            }
        }
    },
    mounted() {
        // Устанавливаем дедлайн на 30 дней вперед по умолчанию
        const defaultDeadline = new Date();
        defaultDeadline.setDate(defaultDeadline.getDate() + 30);
        this.form.deadline = defaultDeadline.toISOString().split('T')[0];
    }
}
</script>

<style scoped>
.cyber-create-page {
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

/* Заголовок страницы */
.cyber-page-header {
    text-align: center;
    margin-bottom: 3rem;
    border-bottom: 2px solid var(--primary, #73DEE2);
    padding-bottom: 2rem;
}

.cyber-page-title {
    font-family: 'Orbitron', sans-serif;
    font-size: 2.5rem;
    color: var(--primary, #73DEE2);
    margin-bottom: 0.5rem;
    text-transform: uppercase;
    letter-spacing: 2px;
}

.cyber-page-subtitle {
    font-size: 1.1rem;
    color: var(--accent, #A54241);
    text-transform: uppercase;
    letter-spacing: 1px;
}

/* Контейнер формы */
.cyber-form-container {
    display: grid;
    grid-template-columns: 2fr 1fr;
    gap: 2rem;
    align-items: start;
}

/* Основная форма */
.cyber-form-section {
    background: transparent;
    border: 2px solid var(--primary, #73DEE2);
    border-radius: 10px;
    padding: 2rem;
    position: relative;
    backdrop-filter: blur(5px);
}

.cyber-form-section::before {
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

.cyber-form {
    position: relative;
    z-index: 1;
    display: flex;
    flex-direction: column;
    gap: 1.5rem;
}

/* Расположение полей */
.cyber-form-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 1.5rem;
}

.full-width {
    grid-column: 1 / -1;
}

.half-width {
    grid-column: span 1;
}

/* Группы формы */
.cyber-form-group {
    position: relative;
}

.cyber-form-label {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    margin-bottom: 0.75rem;
    font-weight: 600;
    color: var(--primary, #73DEE2);
    text-transform: uppercase;
    letter-spacing: 0.5px;
    font-size: 0.9rem;
}

.label-icon {
    font-size: 1.1rem;
}

/* Поля ввода */
.cyber-form-input,
.cyber-form-select,
.cyber-form-textarea {
    width: 100%;
    padding: 0.75rem 1rem;
    background: rgba(7, 14, 23, 0.8);
    border: 2px solid var(--primary, #73DEE2);
    border-radius: 6px;
    color: var(--primary, #73DEE2);
    font-family: 'Rajdhani', sans-serif;
    font-size: 1rem;
    transition: all 0.3s ease;
    text-transform: uppercase;
    box-sizing: border-box;
}

.cyber-form-input::placeholder,
.cyber-form-textarea::placeholder {
    color: rgba(115, 222, 226, 0.5);
    text-transform: none;
}

.cyber-form-input:focus,
.cyber-form-select:focus,
.cyber-form-textarea:focus {
    outline: none;
    border-color: var(--accent, #A54241);
    box-shadow: 0 0 15px rgba(165, 66, 65, 0.5);
    background: rgba(7, 14, 23, 0.9);
}

.cyber-form-textarea {
    resize: vertical;
    min-height: 120px;
}

.cyber-input-error {
    border-color: var(--accent, #A54241) !important;
    box-shadow: 0 0 10px rgba(165, 66, 65, 0.3) !important;
}

/* Специальные стили для календаря */
.cyber-date-input-wrapper {
    position: relative;
    width: 100%;
}

.cyber-date-input {
    padding-right: 3rem;
}

.cyber-date-icon {
    position: absolute;
    right: 1rem;
    top: 50%;
    transform: translateY(-50%);
    font-size: 1.2rem;
    color: var(--primary, #73DEE2);
    pointer-events: none;
    filter: drop-shadow(0 0 5px rgba(115, 222, 226, 0.7));
}

/* Стилизация календаря для разных браузеров */
.cyber-date-input::-webkit-calendar-picker-indicator {
    filter: invert(0.8) sepia(1) saturate(5) hue-rotate(170deg);
    cursor: pointer;
    padding: 0.3rem;
    border-radius: 3px;
    background: rgba(115, 222, 226, 0.1);
}

.cyber-date-input::-webkit-datetime-edit {
    color: var(--primary, #73DEE2);
}

.cyber-date-input::-webkit-datetime-edit-fields-wrapper {
    background: transparent;
}

/* Ошибки и подсказки */
.cyber-error-message {
    color: var(--accent, #A54241);
    font-size: 0.8rem;
    margin-top: 0.5rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.cyber-form-hint {
    color: rgba(115, 222, 226, 0.7);
    font-size: 0.8rem;
    margin-top: 0.5rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.cyber-form-meta {
    margin-top: 0.5rem;
    font-size: 0.8rem;
}

.cyber-char-count {
    color: var(--primary, #73DEE2);
    font-weight: 500;
}

/* Навыки */
.cyber-skills-suggestions {
    margin-top: 1rem;
    padding: 1rem;
    background: rgba(115, 222, 226, 0.05);
    border: 1px solid rgba(115, 222, 226, 0.3);
    border-radius: 6px;
}

.cyber-suggestions-title {
    font-weight: 600;
    color: var(--primary, #73DEE2);
    margin-bottom: 0.5rem;
    text-transform: uppercase;
    font-size: 0.8rem;
    letter-spacing: 0.5px;
}

.cyber-skills-tags {
    display: flex;
    flex-wrap: wrap;
    gap: 0.5rem;
}

.cyber-skill-tag {
    background: rgba(115, 222, 226, 0.1);
    color: var(--primary, #73DEE2);
    padding: 0.4rem 0.8rem;
    border-radius: 4px;
    font-size: 0.7rem;
    font-weight: 500;
    border: 1px solid rgba(115, 222, 226, 0.3);
    text-transform: uppercase;
    letter-spacing: 0.5px;
    cursor: pointer;
    transition: all 0.3s ease;
}

.cyber-skill-tag:hover {
    background: var(--primary, #73DEE2);
    color: #070E17;
    box-shadow: 0 0 10px rgba(115, 222, 226, 0.5);
}

/* Кнопки */
.cyber-form-actions {
    display: flex;
    gap: 1rem;
    margin-top: 1rem;
    padding-top: 1.5rem;
    border-top: 1px solid rgba(115, 222, 226, 0.3);
}

.cyber-btn {
    flex: 1;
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

.cyber-btn:disabled {
    opacity: 0.6;
    cursor: not-allowed;
    transform: none !important;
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
    font-size: 1.1rem;
}

/* Боковая панель */
.cyber-sidebar {
    position: sticky;
    top: 2rem;
}

.cyber-tips-card,
.cyber-budget-preview {
    background: transparent;
    border: 2px solid var(--primary, #73DEE2);
    border-radius: 10px;
    padding: 1.5rem;
    margin-bottom: 1.5rem;
    position: relative;
    backdrop-filter: blur(5px);
}

.cyber-tips-card::before,
.cyber-budget-preview::before {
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

.cyber-tips-title {
    color: var(--primary, #73DEE2);
    margin-bottom: 1rem;
    text-align: center;
    text-transform: uppercase;
    letter-spacing: 1px;
    font-family: 'Orbitron', sans-serif;
}

.cyber-tips-list {
    display: flex;
    flex-direction: column;
    gap: 1rem;
}

.cyber-tip-item {
    display: flex;
    gap: 0.75rem;
    align-items: flex-start;
}

.cyber-tip-icon {
    font-size: 1.25rem;
    flex-shrink: 0;
}

.cyber-tip-content {
    flex: 1;
}

.cyber-tip-content strong {
    color: var(--primary, #73DEE2);
    display: block;
    margin-bottom: 0.25rem;
    text-transform: uppercase;
    font-size: 0.8rem;
    letter-spacing: 0.5px;
}

.cyber-tip-content p {
    color: rgba(115, 222, 226, 0.8);
    font-size: 0.8rem;
    margin: 0;
    line-height: 1.4;
}

/* Бюджет */
.cyber-budget-card {
    text-align: center;
    position: relative;
    z-index: 1;
}

.cyber-budget-card h3 {
    margin-bottom: 1rem;
    color: var(--primary, #73DEE2);
    text-transform: uppercase;
    letter-spacing: 1px;
}

.cyber-budget-amount {
    font-size: 1.5rem;
    font-weight: bold;
    color: var(--accent, #A54241);
    margin-bottom: 0.5rem;
    font-family: 'Orbitron', sans-serif;
}

.cyber-budget-hint,
.cyber-budget-total {
    color: rgba(115, 222, 226, 0.8);
    font-size: 0.8rem;
    margin-bottom: 0.25rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.cyber-budget-total {
    font-weight: 600;
    color: var(--primary, #73DEE2);
    margin-top: 0.5rem;
    padding-top: 0.5rem;
    border-top: 1px solid rgba(115, 222, 226, 0.3);
}

/* Адаптивность */
@media (max-width: 1024px) {
    .cyber-form-container {
        grid-template-columns: 1fr;
    }

    .cyber-sidebar {
        position: static;
    }
}

@media (max-width: 768px) {
    .cyber-form-section {
        padding: 1.5rem;
    }

    .cyber-form-row {
        grid-template-columns: 1fr;
        gap: 1rem;
    }

    .cyber-form-actions {
        flex-direction: column;
    }

    .cyber-page-title {
        font-size: 2rem;
    }

    .cyber-tips-card,
    .cyber-budget-preview {
        padding: 1rem;
    }
}

@media (max-width: 480px) {
    .cyber-create-page {
        padding: 1rem 0;
    }

    .cyber-form-section {
        padding: 1rem;
    }

    .cyber-page-title {
        font-size: 1.5rem;
    }

    .cyber-form-input,
    .cyber-form-select,
    .cyber-form-textarea {
        padding: 0.6rem 0.8rem;
        font-size: 0.9rem;
    }

    .cyber-btn {
        padding: 0.6rem 1.2rem;
        font-size: 0.9rem;
    }
}
</style>
