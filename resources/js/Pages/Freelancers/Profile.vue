<template>
    <AppLayout>
        <div class="cyber-profile-dashboard">
            <div class="container">
                <!-- Хедер профиля -->
                <div class="cyber-header">
                    <div class="header-content">
                        <div class="profile-identity">
                            <div class="avatar-section">
                                <div class="avatar-container" @click="triggerAvatarUpload">
                                    <img
                                        :src="user.avatar_url || '/images/default-avatar.jpg'"
                                        :alt="user.name"
                                        class="profile-avatar"
                                    />
                                    <div class="avatar-overlay">
                                        <span class="upload-icon">📷</span>
                                    </div>
                                </div>
                                <input
                                    type="file"
                                    ref="avatarInput"
                                    @change="uploadAvatar"
                                    accept="image/*"
                                    class="hidden"
                                />
                            </div>
                            <div class="identity-info">
                                <h1 class="cyber-title">{{ user.name }}</h1>
                                <p class="cyber-subtitle">ПРОФИЛЬ ФРИЛАНСЕРА</p>
                                <div class="profile-badges">
                                    <span class="badge badge-freelancer">🎯 ФРИЛАНСЕР</span>
                                    <span v-if="user.is_verified" class="badge badge-verified">✓ ВЕРИФИЦИРОВАН</span>
                                    <span class="badge badge-rating">⭐ {{ user.rating?.toFixed(1) || '0.0' }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="header-actions">
                            <Link :href="route('profile.edit')" class="cyber-btn cyber-btn-outline">
                                <span class="btn-icon">⚙️</span>
                                НАСТРОЙКИ
                            </Link>
                            <Link :href="route('freelancers.show', user.id)" class="cyber-btn cyber-btn-primary">
                                ПРОСМОТР ПРОФИЛЯ
                            </Link>
                        </div>
                    </div>
                </div>

                <!-- Статистика -->
                <div class="cyber-stats-grid">
                    <div class="cyber-stat-card">
                        <div class="stat-icon">💼</div>
                        <div class="stat-content">
                            <div class="stat-number">{{ stats.totalBids || 0 }}</div>
                            <div class="stat-label">ВСЕГО ЗАЯВОК</div>
                        </div>
                        <div class="stat-progress">
                            <div class="progress-bar">
                                <div class="progress-fill" :style="{
                                    width: stats.acceptedBids && stats.totalBids
                                        ? (stats.acceptedBids / stats.totalBids) * 100 + '%'
                                        : '0%'
                                }"></div>
                            </div>
                            <div class="progress-label">
                                Принято: {{ stats.acceptedBids || 0 }} ({{
                                    stats.totalBids
                                        ? Math.round((stats.acceptedBids / stats.totalBids) * 100)
                                        : 0
                                }}%)
                            </div>
                        </div>
                    </div>

                    <div class="cyber-stat-card">
                        <div class="stat-icon">🚀</div>
                        <div class="stat-content">
                            <div class="stat-number">{{ stats.completedProjects || 0 }}</div>
                            <div class="stat-label">ВЫПОЛНЕННЫХ ПРОЕКТОВ</div>
                        </div>
                        <div class="stat-progress">
                            <div class="progress-bar">
                                <div class="progress-fill" :style="{
                                    width: stats.totalBids && stats.completedProjects
                                        ? (stats.completedProjects / stats.totalBids) * 100 + '%'
                                        : '0%'
                                }"></div>
                            </div>
                            <div class="progress-label">
                                Успешность: {{
                                    stats.totalBids
                                        ? Math.round((stats.completedProjects / stats.totalBids) * 100)
                                        : 0
                                }}%
                            </div>
                        </div>
                    </div>

                    <div class="cyber-stat-card">
                        <div class="stat-icon">⭐</div>
                        <div class="stat-content">
                            <div class="stat-number">{{ stats.averageRating?.toFixed(1) || '0.0' }}</div>
                            <div class="stat-label">СРЕДНИЙ РЕЙТИНГ</div>
                        </div>
                        <div class="stat-progress">
                            <div class="progress-bar">
                                <div class="progress-fill" :style="{
                                    width: (stats.averageRating || 0) * 20 + '%'
                                }"></div>
                            </div>
                            <div class="progress-label">
                                На основе {{ user.reviews_count || 0 }} отзывов
                            </div>
                        </div>
                    </div>

                    <div class="cyber-stat-card">
                        <div class="stat-icon">💰</div>
                        <div class="stat-content">
                            <div class="stat-number">{{ formatPrice(user.hourly_rate || 0) }}</div>
                            <div class="stat-label">ЧАСОВАЯ СТАВКА</div>
                        </div>
                        <div class="stat-progress">
                            <div class="progress-bar">
                                <div class="progress-fill" :style="{
                                    width: user.hourly_rate ? Math.min((user.hourly_rate / 5000) * 100, 100) + '%' : '0%'
                                }"></div>
                            </div>
                            <div class="progress-label">
                                <button @click="showRateModal = true" class="rate-edit-btn">
                                    ИЗМЕНИТЬ СТАВКУ
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Основной контент в двух колонках -->
                <div class="profile-content-grid">
                    <!-- Левая колонка -->
                    <div class="left-column">
                        <!-- Блок "О себе" -->
                        <div class="cyber-section">
                            <div class="section-header">
                                <h2>О СЕБЕ</h2>
                                <button @click="editBio = !editBio" class="cyber-btn cyber-btn-small">
                                    {{ editBio ? 'СОХРАНИТЬ' : 'РЕДАКТИРОВАТЬ' }}
                                </button>
                            </div>
                            <div v-if="!editBio" class="bio-content">
                                <p>{{ user.bio || 'Расскажите о себе, чтобы привлекать больше клиентов...' }}</p>
                            </div>
                            <div v-else class="bio-edit">
                                <textarea
                                    v-model="bioEditText"
                                    class="cyber-textarea"
                                    rows="4"
                                    placeholder="Расскажите о вашем опыте, специализации и подходе к работе..."
                                ></textarea>
                                <div class="edit-actions">
                                    <button @click="saveBio" class="cyber-btn cyber-btn-primary">
                                        СОХРАНИТЬ
                                    </button>
                                    <button @click="cancelBioEdit" class="cyber-btn cyber-btn-outline">
                                        ОТМЕНА
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- Навыки -->
                        <div class="cyber-section">
                            <div class="section-header">
                                <h2>НАВЫКИ</h2>
                                <button @click="editSkills = !editSkills" class="cyber-btn cyber-btn-small">
                                    {{ editSkills ? 'СОХРАНИТЬ' : 'РЕДАКТИРОВАТЬ' }}
                                </button>
                            </div>
                            <div v-if="!editSkills" class="skills-display">
                                <div
                                    v-for="skill in userSkills"
                                    :key="skill"
                                    class="skill-tag"
                                >
                                    {{ skill }}
                                </div>
                                <div v-if="!userSkills.length" class="no-skills">
                                    Добавьте навыки, чтобы вас находили клиенты
                                </div>
                            </div>
                            <div v-else class="skills-edit">
                                <div class="skills-input-container">
                                    <input
                                        v-model="newSkill"
                                        @keyup.enter="addSkill"
                                        placeholder="Введите навык и нажмите Enter"
                                        class="cyber-input"
                                    />
                                    <button @click="addSkill" class="cyber-btn cyber-btn-small">+</button>
                                </div>
                                <div class="skills-edit-list">
                                    <div
                                        v-for="(skill, index) in skillsEditList"
                                        :key="index"
                                        class="skill-tag-editable"
                                    >
                                        {{ skill }}
                                        <button @click="removeSkill(index)" class="remove-skill">×</button>
                                    </div>
                                </div>
                                <div class="edit-actions">
                                    <button @click="saveSkills" class="cyber-btn cyber-btn-primary">
                                        СОХРАНИТЬ
                                    </button>
                                    <button @click="cancelSkillsEdit" class="cyber-btn cyber-btn-outline">
                                        ОТМЕНА
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- Контактная информация -->
                        <div class="cyber-section">
    <div class="section-header">
        <h2>КОНТАКТНАЯ ИНФОРМАЦИЯ</h2>
        <button @click="toggleEditContact" class="cyber-btn cyber-btn-small cyber-btn-edit">
            <span class="btn-icon">{{ editContact ? '💾' : '✏️' }}</span>
            {{ editContact ? 'СОХРАНИТЬ' : 'РЕДАКТИРОВАТЬ' }}
        </button>
    </div>

    <div v-if="!editContact" class="contact-info">
        <div class="contact-item">
            <span class="contact-icon">📧</span>
            <span class="contact-label">СИСТЕМНЫЙ ID:</span>
            <span class="contact-value">{{ user.email }}</span>
        </div>

        <div class="contact-item">
            <span class="contact-icon">📞</span>
            <span class="contact-label">КОММУНИКАЦИОННЫЙ КАНАЛ:</span>
            <span class="contact-value">{{ user.phone || 'НЕ АКТИВИРОВАН' }}</span>
        </div>

        <div v-if="user.telegram_username" class="contact-item contact-item-telegram">
            <span class="contact-icon">📱</span>
            <span class="contact-label">TELEGRAM СИГНАЛ:</span>
            <a
                :href="`https://t.me/${user.telegram_username}`"
                target="_blank"
                class="contact-telegram-link"
                @click.prevent="copyTelegramLink(user.telegram_username)"
            >
                <span class="telegram-username">@{{ user.telegram_username }}</span>
                <span class="telegram-hint">(нажмите для копирования)</span>
            </a>
        </div>
        <div v-else class="contact-item contact-item-telegram-empty">
            <span class="contact-icon">📱</span>
            <span class="contact-label">TELEGRAM СИГНАЛ:</span>
            <span class="contact-value-empty">НЕ НАСТРОЕН</span>
            <span class="contact-hint">Добавьте в настройках профиля</span>
        </div>

        <div class="contact-item">
            <span class="contact-icon">📍</span>
            <span class="contact-label">ЛОКАЦИОННЫЙ АДРЕС:</span>
            <span class="contact-value">{{ user.address || 'НЕ ОПРЕДЕЛЕН' }}</span>
        </div>
    </div>

    <div v-else class="contact-edit">
        <div class="cyber-edit-form">
            <div class="cyber-form-group">
                <label class="cyber-form-label">
                    <span class="label-icon">📞</span>
                    КОММУНИКАЦИОННЫЙ КАНАЛ (ТЕЛЕФОН)
                </label>
                <input
                    v-model="contactEdit.phone"
                    class="cyber-form-input"
                    placeholder="+7 (XXX) XXX-XX-XX"
                    type="tel"
                />
            </div>

            <div class="cyber-form-group">
                <label class="cyber-form-label">
                    <span class="label-icon">📱</span>
                    TELEGRAM СИГНАЛ (НИКНЕЙМ)
                </label>
                <div class="cyber-input-with-prefix">
                    <span class="cyber-input-prefix">@</span>
                    <input
                        v-model="contactEdit.telegram_username"
                        class="cyber-form-input"
                        placeholder="username"
                        @input="formatTelegramUsername"
                    />
                </div>
                <div class="cyber-form-hint">
                    ⚡ Этот ник будет отображаться в вашем профиле для связи с другими участниками системы
                </div>
            </div>

            <div class="cyber-form-group">
                <label class="cyber-form-label">
                    <span class="label-icon">📍</span>
                    ЛОКАЦИОННЫЙ АДРЕС
                </label>
                <input
                    v-model="contactEdit.address"
                    class="cyber-form-input"
                    placeholder="Город, страна"
                />
            </div>

            <div class="cyber-edit-actions">
                <button @click="saveContact" class="cyber-btn cyber-btn-primary cyber-btn-save">
                    <span class="btn-icon">💾</span>
                    СОХРАНИТЬ ИЗМЕНЕНИЯ
                </button>
                <button @click="cancelContactEdit" class="cyber-btn cyber-btn-outline cyber-btn-cancel">
                    <span class="btn-icon">↩️</span>
                    ОТМЕНА
                </button>
            </div>
        </div>
    </div>
</div>
</div>

                    <!-- Правая колонка -->
                    <div class="right-column">
                        <!-- Быстрые действия -->
                        <div class="cyber-section quick-actions">
                            <div class="section-header">
                                <h2>БЫСТРЫЕ ДЕЙСТВИЯ</h2>
                            </div>
                            <div class="actions-grid">
                                <Link :href="route('projects.index')" class="action-card">
                                    <div class="action-icon">🔍</div>
                                    <div class="action-title">НАЙТИ ПРОЕКТЫ</div>
                                    <div class="action-desc">Ищите новые проекты</div>
                                </Link>

                                <Link :href="route('dashboard')" class="action-card">
                                    <div class="action-icon">📊</div>
                                    <div class="action-title">МОИ ЗАЯВКИ</div>
                                    <div class="action-desc">{{ stats.totalBids || 0 }} активных</div>
                                </Link>

                                <Link :href="route('reviews.user')" class="action-card">
                                    <div class="action-icon">⭐</div>
                                    <div class="action-title">МОИ ОТЗЫВЫ</div>
                                    <div class="action-desc">{{ user.reviews_count || 0 }} отзывов</div>
                                </Link>

                                <a href="#" @click.prevent="showRateModal = true" class="action-card">
                                    <div class="action-icon">💰</div>
                                    <div class="action-title">НАСТРОЙКА СТАВКИ</div>
                                    <div class="action-desc">{{ formatPrice(user.hourly_rate || 0) }}/час</div>
                                </a>
                            </div>
                        </div>

                        <!-- Активные проекты -->
                        <div class="cyber-section">
                            <div class="section-header">
                                <h2>АКТИВНЫЕ ПРОЕКТЫ</h2>
                                <Link :href="route('dashboard')" class="cyber-btn cyber-btn-small">
                                    ВСЕ ПРОЕКТЫ
                                </Link>
                            </div>
                            <div v-if="activeProjects.length" class="projects-list">
                                <div
                                    v-for="project in activeProjects"
                                    :key="project.id"
                                    class="project-item"
                                >
                                    <div class="project-header">
                                        <h3 class="project-title">
                                            <Link :href="route('projects.show', project.slug)">
                                                {{ project.title }}
                                            </Link>
                                        </h3>
                                        <span class="project-status" :class="'status-' + project.status">
                                            {{ getStatusText(project.status) }}
                                        </span>
                                    </div>
                                    <div class="project-meta">
                                        <span class="budget">💰 {{ formatPrice(project.budget) }} ₽</span>
                                        <span class="deadline">📅 {{ formatDate(project.deadline) }}</span>
                                    </div>
                                    <div class="project-actions">
                                        <Link
                                            :href="route('projects.show', project.slug)"
                                            class="cyber-btn cyber-btn-small"
                                        >
                                            ПЕРЕЙТИ
                                        </Link>
                                    </div>
                                </div>
                            </div>
                            <div v-else class="empty-projects">
                                <div class="empty-icon">💼</div>
                                <p>У вас нет активных проектов</p>
                                <Link :href="route('projects.index')" class="cyber-btn cyber-btn-outline">
                                    НАЙТИ ПРОЕКТЫ
                                </Link>
                            </div>
                        </div>

                        <!-- Последние отзывы -->
                        <div class="cyber-section">
                            <div class="section-header">
                                <h2>ПОСЛЕДНИЕ ОТЗЫВЫ</h2>
                                <Link :href="route('reviews.user')" class="cyber-btn cyber-btn-small">
                                    ВСЕ ОТЗЫВЫ
                                </Link>
                            </div>
                            <div v-if="recentReviews.length" class="reviews-list">
                                <div
                                    v-for="review in recentReviews"
                                    :key="review.id"
                                    class="review-item"
                                >
                                    <div class="review-header">
                                        <div class="reviewer">
                                            <img
                                                :src="review.author?.avatar || '/images/default-avatar.jpg'"
                                                :alt="review.author?.name"
                                                class="reviewer-avatar"
                                            />
                                            <div class="reviewer-info">
                                                <div class="reviewer-name">{{ review.author?.name }}</div>
                                                <div class="review-date">{{ formatDate(review.created_at) }}</div>
                                            </div>
                                        </div>
                                        <div class="review-rating">
                                            <span
                                                v-for="star in 5"
                                                :key="star"
                                                class="review-star"
                                                :class="{ 'filled': star <= review.rating }"
                                            >
                                                ★
                                            </span>
                                        </div>
                                    </div>
                                    <p class="review-comment">{{ truncateText(review.comment, 100) }}</p>
                                </div>
                            </div>
                            <div v-else class="empty-reviews">
                                <div class="empty-icon">⭐</div>
                                <p>Пока нет отзывов</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Модальное окно изменения ставки -->
            <div v-if="showRateModal" class="cyber-modal-overlay" @click.self="closeRateModal">
                <div class="cyber-modal">
                    <div class="modal-header">
                        <h3>ИЗМЕНЕНИЕ ЧАСОВОЙ СТАВКИ</h3>
                        <button @click="closeRateModal" class="modal-close">×</button>
                    </div>
                    <div class="modal-body">
                        <div class="rate-form">
                            <div class="form-group">
                                <label class="form-label">Текущая ставка</label>
                                <div class="current-rate">
                                    {{ formatPrice(user.hourly_rate || 0) }} ₽/час
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Новая ставка (₽/час)</label>
                                <input
                                    v-model="newHourlyRate"
                                    type="number"
                                    class="cyber-input"
                                    min="0"
                                    step="100"
                                />
                            </div>
                            <div class="rate-suggestions">
                                <button
                                    v-for="suggestion in rateSuggestions"
                                    :key="suggestion"
                                    @click="newHourlyRate = suggestion"
                                    class="rate-suggestion-btn"
                                >
                                    {{ formatPrice(suggestion) }} ₽
                                </button>
                            </div>
                            <div class="modal-actions">
                                <button @click="saveHourlyRate" class="cyber-btn cyber-btn-primary">
                                    СОХРАНИТЬ
                                </button>
                                <button @click="closeRateModal" class="cyber-btn cyber-btn-outline">
                                    ОТМЕНА
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue';
import { router, Link } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';

const props = defineProps({
    user: Object,
    stats: Object
});

// Рефы
const avatarInput = ref(null);
const showRateModal = ref(false);
const newHourlyRate = ref(props.user.hourly_rate || 0);

// Состояния редактирования
const editBio = ref(false);
const bioEditText = ref(props.user.bio || '');
const editSkills = ref(false);
const newSkill = ref('');
const skillsEditList = ref([...props.user.skills_display || []]);
const editContact = ref(false);
const contactEdit = ref({
    phone: props.user.phone || '',
    address: props.user.address || ''
});

// Примерные данные (в реальности будут приходить из контроллера)
const activeProjects = ref([]);
const recentReviews = ref([]);

// Предложения по ставкам
const rateSuggestions = [500, 1000, 1500, 2000, 2500, 3000];

// Компьютеды
const userSkills = computed(() => props.user.skills_display || []);

// Методы
const formatPrice = (price) => {
    return new Intl.NumberFormat('ru-RU').format(price);
};

const formatDate = (dateString) => {
    if (!dateString) return 'Не указано';
    const date = new Date(dateString);
    return date.toLocaleDateString('ru-RU');
};

const truncateText = (text, length) => {
    if (!text) return '';
    return text.length > length ? text.substring(0, length) + '...' : text;
};

const getStatusText = (status) => {
    const statusMap = {
        'draft': 'ЧЕРНОВИК',
        'open': 'ОТКРЫТ',
        'in_progress': 'В РАБОТЕ',
        'completed': 'ЗАВЕРШЕН',
        'cancelled': 'ОТМЕНЕН'
    };
    return statusMap[status] || status;
};

// Аватар
const triggerAvatarUpload = () => {
    avatarInput.value.click();
};

const uploadAvatar = async (event) => {
    const file = event.target.files[0];
    if (!file) return;

    const formData = new FormData();
    formData.append('avatar', file);

    try {
        const response = await axios.post(route('profile.avatar.upload'), formData, {
            headers: {
                'Content-Type': 'multipart/form-data'
            }
        });

        // Обновляем аватар на странице
        props.user.avatar_url = response.data.avatar_url;
        alert('Аватар успешно обновлен!');
    } catch (error) {
        alert('Ошибка при загрузке аватара');
    }
};

// Биография
const saveBio = async () => {
    try {
        await router.put(route('profile.update'), {
            bio: bioEditText.value
        }, {
            preserveScroll: true,
            onSuccess: () => {
                editBio.value = false;
                props.user.bio = bioEditText.value;
            }
        });
    } catch (error) {
        alert('Ошибка при сохранении биографии');
    }
};

const cancelBioEdit = () => {
    editBio.value = false;
    bioEditText.value = props.user.bio || '';
};

// Навыки
const addSkill = () => {
    if (newSkill.value.trim() && !skillsEditList.value.includes(newSkill.value.trim())) {
        skillsEditList.value.push(newSkill.value.trim());
        newSkill.value = '';
    }
};

const removeSkill = (index) => {
    skillsEditList.value.splice(index, 1);
};

const saveSkills = async () => {
    try {
        await router.put(route('profile.update'), {
            skills: skillsEditList.value.join(',')
        }, {
            preserveScroll: true,
            onSuccess: () => {
                editSkills.value = false;
                props.user.skills = skillsEditList.value;
            }
        });
    } catch (error) {
        alert('Ошибка при сохранении навыков');
    }
};

const cancelSkillsEdit = () => {
    editSkills.value = false;
    skillsEditList.value = [...props.user.skills_display || []];
};

// Контактная информация
const saveContact = async () => {
    try {
        await router.put(route('profile.update'), {
            phone: contactEdit.value.phone,
            address: contactEdit.value.address
        }, {
            preserveScroll: true,
            onSuccess: () => {
                editContact.value = false;
                props.user.phone = contactEdit.value.phone;
                props.user.address = contactEdit.value.address;
            }
        });
    } catch (error) {
        alert('Ошибка при сохранении контактной информации');
    }
};

const cancelContactEdit = () => {
    editContact.value = false;
    contactEdit.value = {
        phone: props.user.phone || '',
        address: props.user.address || ''
    };
};

// Часовая ставка
const saveHourlyRate = async () => {
    if (!newHourlyRate.value || newHourlyRate.value < 0) {
        alert('Укажите корректную ставку');
        return;
    }

    try {
        await router.put(route('profile.update'), {
            hourly_rate: newHourlyRate.value
        }, {
            preserveScroll: true,
            onSuccess: () => {
                props.user.hourly_rate = newHourlyRate.value;
                closeRateModal();
                alert('Ставка успешно обновлена!');
            }
        });
    } catch (error) {
        alert('Ошибка при сохранении ставки');
    }
};

const closeRateModal = () => {
    showRateModal.value = false;
    newHourlyRate.value = props.user.hourly_rate || 0;
};

// Загрузка данных при монтировании
onMounted(() => {
    // Загружаем активные проекты и отзывы
    loadActiveProjects();
    loadRecentReviews();
});

const loadActiveProjects = async () => {
    try {
        const response = await axios.get('/api/freelancer/active-projects');
        activeProjects.value = response.data;
    } catch (error) {
        console.error('Ошибка загрузки проектов:', error);
    }
};

const loadRecentReviews = async () => {
    try {
        const response = await axios.get('/api/freelancer/recent-reviews');
        recentReviews.value = response.data;
    } catch (error) {
        console.error('Ошибка загрузки отзывов:', error);
    }
};
</script>

<style scoped>
.cyber-profile-dashboard {
    background: var(--dark-bg, #070E17);
    color: var(--primary, #73DEE2);
    min-height: 100vh;
    padding: 2rem 0;
    font-family: 'Rajdhani', sans-serif;
}

.container {
    max-width: 1400px;
    margin: 0 auto;
    padding: 0 1rem;
}

/* Хедер профиля */
.cyber-header {
    background: rgba(7, 14, 23, 0.7);
    border: 3px solid var(--primary, #73DEE2);
    border-radius: 15px;
    padding: 2rem;
    margin-bottom: 2rem;
    position: relative;
    overflow: hidden;
}

.cyber-header::before {
    content: '';
    position: absolute;
    top: 2px;
    left: 2px;
    right: 2px;
    bottom: 2px;
    border: 1px solid var(--accent, #A54241);
    border-radius: 12px;
    pointer-events: none;
    opacity: 0.7;
}

.header-content {
    display: flex;
    justify-content: space-between;
    align-items: center;
    position: relative;
    z-index: 2;
}

@media (max-width: 992px) {
    .header-content {
        flex-direction: column;
        gap: 2rem;
        text-align: center;
    }
}

.profile-identity {
    display: flex;
    align-items: center;
    gap: 2rem;
}

.avatar-section {
    position: relative;
}

.avatar-container {
    position: relative;
    cursor: pointer;
    width: 120px;
    height: 120px;
    border-radius: 50%;
    overflow: hidden;
    border: 3px solid var(--primary, #73DEE2);
    transition: all 0.3s ease;
}

.avatar-container:hover {
    border-color: var(--accent, #A54241);
    transform: scale(1.05);
}

.profile-avatar {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.avatar-overlay {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(7, 14, 23, 0.7);
    display: flex;
    align-items: center;
    justify-content: center;
    opacity: 0;
    transition: opacity 0.3s ease;
}

.avatar-container:hover .avatar-overlay {
    opacity: 1;
}

.upload-icon {
    font-size: 2rem;
    color: var(--primary, #73DEE2);
}

.identity-info {
    flex: 1;
}

.cyber-title {
    font-family: 'Orbitron', sans-serif;
    font-size: 2.5rem;
    color: var(--primary, #73DEE2);
    margin-bottom: 0.5rem;
    text-transform: uppercase;
    letter-spacing: 2px;
    text-shadow: 0 0 10px rgba(115, 222, 226, 0.5);
}

.cyber-subtitle {
    color: var(--accent, #A54241);
    font-size: 1.125rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 1px;
    margin-bottom: 1rem;
}

.profile-badges {
    display: flex;
    gap: 0.75rem;
    flex-wrap: wrap;
}

.badge {
    padding: 0.5rem 1rem;
    border-radius: 4px;
    font-size: 0.875rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.badge-freelancer {
    background: rgba(115, 222, 226, 0.2);
    border: 1px solid var(--primary, #73DEE2);
    color: var(--primary, #73DEE2);
}

.badge-verified {
    background: rgba(40, 167, 69, 0.2);
    border: 1px solid #28a745;
    color: #28a745;
}

.badge-rating {
    background: rgba(255, 193, 7, 0.2);
    border: 1px solid #ffc107;
    color: #ffc107;
}

.header-actions {
    display: flex;
    gap: 1rem;
}

/* Статистика */
.cyber-stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 1.5rem;
    margin-bottom: 3rem;
}

.cyber-stat-card {
    background: rgba(7, 14, 23, 0.5);
    border: 2px solid var(--primary, #73DEE2);
    border-radius: 10px;
    padding: 1.5rem;
    position: relative;
    overflow: hidden;
    transition: all 0.3s ease;
}

.cyber-stat-card:hover {
    transform: translateY(-5px);
    border-color: var(--accent, #A54241);
    box-shadow: 0 10px 25px rgba(165, 66, 65, 0.3);
}

.cyber-stat-card::before {
    content: '';
    position: absolute;
    top: 2px;
    left: 2px;
    right: 2px;
    bottom: 2px;
    border: 1px solid var(--accent, #A54241);
    border-radius: 8px;
    pointer-events: none;
    opacity: 0;
    transition: opacity 0.3s ease;
}

.cyber-stat-card:hover::before {
    opacity: 0.7;
}

.stat-icon {
    font-size: 2rem;
    margin-bottom: 1rem;
}

.stat-content {
    margin-bottom: 1rem;
}

.stat-number {
    font-family: 'Orbitron', sans-serif;
    font-size: 2rem;
    color: var(--accent, #A54241);
    font-weight: 600;
    margin-bottom: 0.25rem;
}

.stat-label {
    color: var(--primary, #73DEE2);
    font-size: 0.875rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    opacity: 0.8;
}

.stat-progress {
    margin-top: 1rem;
}

.progress-bar {
    width: 100%;
    height: 6px;
    background: rgba(115, 222, 226, 0.1);
    border: 1px solid var(--primary, #73DEE2);
    border-radius: 3px;
    margin-bottom: 0.5rem;
    overflow: hidden;
}

.progress-fill {
    height: 100%;
    background: linear-gradient(90deg, var(--primary, #73DEE2), var(--accent, #A54241));
    border-radius: 2px;
    transition: width 0.5s ease;
    position: relative;
}

.progress-fill::after {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: linear-gradient(90deg,
        transparent,
        rgba(255, 255, 255, 0.4),
        transparent);
    animation: scan 2s infinite linear;
}

.progress-label {
    color: var(--primary, #73DEE2);
    font-size: 0.75rem;
    opacity: 0.7;
}

.rate-edit-btn {
    background: none;
    border: none;
    color: var(--accent, #A54241);
    font-size: 0.75rem;
    cursor: pointer;
    text-decoration: underline;
    padding: 0;
}

.rate-edit-btn:hover {
    color: var(--primary, #73DEE2);
}

/* Основной контент */
.profile-content-grid {
    display: grid;
    grid-template-columns: 2fr 1fr;
    gap: 2rem;
}

@media (max-width: 1200px) {
    .profile-content-grid {
        grid-template-columns: 1fr;
    }
}

/* Секции */
.cyber-section {
    background: rgba(7, 14, 23, 0.5);
    border: 2px solid var(--primary, #73DEE2);
    border-radius: 10px;
    padding: 1.5rem;
    margin-bottom: 2rem;
    position: relative;
    overflow: hidden;
}

.cyber-section::before {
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

.section-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 1.5rem;
    border-bottom: 1px solid rgba(115, 222, 226, 0.3);
    padding-bottom: 1rem;
}

.section-header h2 {
    color: var(--primary, #73DEE2);
    margin: 0;
    font-family: 'Orbitron', sans-serif;
    text-transform: uppercase;
    letter-spacing: 1px;
    font-size: 1.25rem;
}

.cyber-btn-small {
    padding: 0.5rem 1rem;
    font-size: 0.875rem;
}

/* Биография */
.bio-content p {
    color: var(--primary, #73DEE2);
    line-height: 1.6;
    margin: 0;
}

.bio-edit {
    display: flex;
    flex-direction: column;
    gap: 1rem;
}

.cyber-textarea {
    width: 100%;
    padding: 1rem;
    background: rgba(255, 255, 255, 0.05);
    border: 1px solid var(--primary, #73DEE2);
    border-radius: 6px;
    color: var(--primary, #73DEE2);
    font-family: 'Rajdhani', sans-serif;
    font-size: 1rem;
    resize: vertical;
    min-height: 120px;
}

.cyber-textarea:focus {
    outline: none;
    border-color: var(--accent, #A54241);
    box-shadow: 0 0 15px rgba(165, 66, 65, 0.5);
}

.edit-actions {
    display: flex;
    gap: 1rem;
    justify-content: flex-end;
}

/* Навыки */
.skills-display {
    display: flex;
    flex-wrap: wrap;
    gap: 0.5rem;
}

.skill-tag {
    background: rgba(115, 222, 226, 0.1);
    border: 1px solid rgba(115, 222, 226, 0.3);
    color: var(--primary, #73DEE2);
    padding: 0.5rem 1rem;
    border-radius: 4px;
    font-size: 0.875rem;
    transition: all 0.3s ease;
}

.skill-tag:hover {
    background: rgba(165, 66, 65, 0.2);
    border-color: var(--accent, #A54241);
}

.no-skills {
    color: var(--primary, #73DEE2);
    opacity: 0.7;
    font-style: italic;
    padding: 1rem;
    text-align: center;
    border: 2px dashed rgba(115, 222, 226, 0.3);
    border-radius: 6px;
}

.skills-edit {
    display: flex;
    flex-direction: column;
    gap: 1rem;
}

.skills-input-container {
    display: flex;
    gap: 0.5rem;
}

.skills-edit-list {
    display: flex;
    flex-wrap: wrap;
    gap: 0.5rem;
    min-height: 60px;
    padding: 1rem;
    background: rgba(255, 255, 255, 0.02);
    border-radius: 6px;
    border: 1px dashed rgba(115, 222, 226, 0.3);
}

.skill-tag-editable {
    background: rgba(115, 222, 226, 0.2);
    border: 1px solid var(--primary, #73DEE2);
    color: var(--primary, #73DEE2);
    padding: 0.25rem 0.75rem;
    border-radius: 4px;
    font-size: 0.875rem;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.remove-skill {
    background: none;
    border: none;
    color: var(--accent, #A54241);
    cursor: pointer;
    font-size: 1.25rem;
    line-height: 1;
    padding: 0;
    width: 20px;
    height: 20px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.remove-skill:hover {
    color: #dc3545;
}

/* Контактная информация */
.contact-info {
    display: flex;
    flex-direction: column;
    gap: 1rem;
}

.contact-item {
    display: flex;
    align-items: center;
    gap: 1rem;
}

.contact-icon {
    font-size: 1.25rem;
    width: 30px;
    text-align: center;
}

.contact-value {
    color: var(--primary, #73DEE2);
    flex: 1;
}

.contact-edit {
    display: flex;
    flex-direction: column;
    gap: 1rem;
}

.form-group {
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
}

.form-label {
    color: var(--primary, #73DEE2);
    font-size: 0.875rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    font-weight: 600;
}

/* Быстрые действия */
.quick-actions .actions-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 1rem;
}

@media (max-width: 768px) {
    .quick-actions .actions-grid {
        grid-template-columns: 1fr;
    }
}

.action-card {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    padding: 1.5rem 1rem;
    background: rgba(7, 14, 23, 0.3);
    border: 1px solid var(--primary, #73DEE2);
    border-radius: 8px;
    text-decoration: none;
    color: var(--primary, #73DEE2);
    transition: all 0.3s ease;
    text-align: center;
}

.action-card:hover {
    background: rgba(165, 66, 65, 0.2);
    border-color: var(--accent, #A54241);
    transform: translateY(-3px);
}

.action-icon {
    font-size: 2rem;
    margin-bottom: 0.75rem;
}

.action-title {
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    margin-bottom: 0.25rem;
    font-size: 0.9rem;
}

.action-desc {
    font-size: 0.75rem;
    opacity: 0.7;
}

/* Проекты */
.projects-list {
    display: flex;
    flex-direction: column;
    gap: 1rem;
}

.project-item {
    background: rgba(7, 14, 23, 0.3);
    border: 1px solid rgba(115, 222, 226, 0.3);
    border-radius: 8px;
    padding: 1rem;
    transition: all 0.3s ease;
}

.project-item:hover {
    border-color: var(--accent, #A54241);
    background: rgba(165, 66, 65, 0.1);
}

.project-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    margin-bottom: 0.75rem;
}

.project-title {
    flex: 1;
    margin: 0;
}

.project-title a {
    color: var(--primary, #73DEE2);
    text-decoration: none;
    font-size: 1rem;
    font-weight: 600;
}

.project-title a:hover {
    color: var(--accent, #A54241);
}

.project-status {
    padding: 0.25rem 0.75rem;
    border-radius: 4px;
    font-size: 0.7rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    font-weight: 600;
}

.status-open {
    background: rgba(40, 167, 69, 0.2);
    border: 1px solid #28a745;
    color: #28a745;
}

.status-in_progress {
    background: rgba(255, 193, 7, 0.2);
    border: 1px solid #ffc107;
    color: #ffc107;
}

.status-completed {
    background: rgba(108, 117, 125, 0.2);
    border: 1px solid #6c757d;
    color: #6c757d;
}

.project-meta {
    display: flex;
    gap: 1rem;
    margin-bottom: 0.75rem;
    font-size: 0.875rem;
    color: var(--primary, #73DEE2);
    opacity: 0.8;
}

.project-actions {
    display: flex;
    justify-content: flex-end;
}

.empty-projects,
.empty-reviews {
    text-align: center;
    padding: 2rem;
    color: var(--primary, #73DEE2);
    opacity: 0.7;
}

.empty-icon {
    font-size: 2.5rem;
    margin-bottom: 1rem;
    opacity: 0.5;
}

/* Отзывы */
.reviews-list {
    display: flex;
    flex-direction: column;
    gap: 1rem;
}

.review-item {
    background: rgba(7, 14, 23, 0.3);
    border: 1px solid rgba(115, 222, 226, 0.3);
    border-radius: 8px;
    padding: 1rem;
}

.review-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    margin-bottom: 0.75rem;
}

.reviewer {
    display: flex;
    align-items: center;
    gap: 0.75rem;
}

.reviewer-avatar {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    border: 1px solid var(--primary, #73DEE2);
    object-fit: cover;
}

.reviewer-info {
    flex: 1;
}

.reviewer-name {
    color: var(--primary, #73DEE2);
    font-weight: 600;
    font-size: 0.9rem;
    margin-bottom: 0.125rem;
}

.review-date {
    color: var(--primary, #73DEE2);
    opacity: 0.7;
    font-size: 0.75rem;
}

.review-rating {
    display: flex;
    gap: 0.125rem;
}

.review-star {
    color: #6c757d;
    font-size: 0.875rem;
}

.review-star.filled {
    color: #ffc107;
}

.review-comment {
    color: var(--primary, #73DEE2);
    font-size: 0.875rem;
    line-height: 1.5;
    margin: 0;
}

/* Модальное окно */
.cyber-modal-overlay {
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(7, 14, 23, 0.95);
    display: flex;
    justify-content: center;
    align-items: center;
    z-index: 9999;
    backdrop-filter: blur(10px);
}

.cyber-modal {
    background: var(--dark-bg, #070E17);
    border: 3px solid var(--primary, #73DEE2);
    border-radius: 15px;
    width: 90%;
    max-width: 500px;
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
    border-radius: 12px;
    pointer-events: none;
    opacity: 0.7;
}

.modal-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 1.5rem;
    border-bottom: 2px solid var(--primary, #73DEE2);
    background: rgba(115, 222, 226, 0.1);
}

.modal-header h3 {
    color: var(--primary, #73DEE2);
    margin: 0;
    font-family: 'Orbitron', sans-serif;
    text-transform: uppercase;
    letter-spacing: 1px;
    font-size: 1.125rem;
}

.modal-close {
    background: none;
    border: none;
    color: var(--primary, #73DEE2);
    font-size: 2rem;
    cursor: pointer;
    line-height: 1;
    padding: 0;
    width: 30px;
    height: 30px;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.3s ease;
}

.modal-close:hover {
    color: var(--accent, #A54241);
    transform: scale(1.1);
}

.modal-body {
    padding: 2rem;
}

.rate-form {
    display: flex;
    flex-direction: column;
    gap: 1.5rem;
}

.current-rate {
    color: var(--accent, #A54241);
    font-family: 'Orbitron', sans-serif;
    font-size: 1.5rem;
    font-weight: 600;
    padding: 0.5rem;
    background: rgba(165, 66, 65, 0.1);
    border-radius: 6px;
    text-align: center;
}

.rate-suggestions {
    display: flex;
    flex-wrap: wrap;
    gap: 0.5rem;
}

.rate-suggestion-btn {
    padding: 0.5rem 1rem;
    background: rgba(115, 222, 226, 0.1);
    border: 1px solid var(--primary, #73DEE2);
    color: var(--primary, #73DEE2);
    border-radius: 4px;
    cursor: pointer;
    transition: all 0.3s ease;
    font-size: 0.875rem;
}

.rate-suggestion-btn:hover {
    background: rgba(165, 66, 65, 0.2);
    border-color: var(--accent, #A54241);
}

/* Анимации */
@keyframes scan {
    0% { transform: translateX(-100%); }
    100% { transform: translateX(100%); }
}

.hidden {
    display: none;
}

/* Адаптивность */
@media (max-width: 768px) {
    .cyber-title {
        font-size: 2rem;
    }

    .cyber-stats-grid {
        grid-template-columns: 1fr;
    }

    .profile-identity {
        flex-direction: column;
        text-align: center;
    }

    .header-actions {
        width: 100%;
        flex-direction: column;
    }

    .section-header {
        flex-direction: column;
        gap: 1rem;
        align-items: stretch;
        text-align: center;
    }

    .edit-actions {
        flex-direction: column;
    }
}

@media (max-width: 480px) {
    .cyber-header {
        padding: 1.5rem;
    }

    .cyber-section {
        padding: 1rem;
    }

    .profile-badges {
        justify-content: center;
    }

    .badge {
        padding: 0.375rem 0.75rem;
        font-size: 0.75rem;
    }
}
</style>
