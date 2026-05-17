<template>
    <AppLayout>
        <div class="cyber-admin-page">
            <div class="container">
                <!-- Заголовок -->
                <div class="cyber-page-header">
                    <div class="cyber-header-content">
                        <h1 class="cyber-page-title cyber-font-orbitron">📁 УПРАВЛЕНИЕ КАТЕГОРИЯМИ</h1>
                        <p class="cyber-page-subtitle">СОЗДАНИЕ И РЕДАКТИРОВАНИЕ КАТЕГОРИЙ</p>
                    </div>
                </div>

                <!-- Форма добавления/редактирования -->
                <div class="cyber-form-container">
                    <h3 class="form-title">
                        {{ editingCategory ? 'РЕДАКТИРОВАНИЕ КАТЕГОРИИ' : 'СОЗДАНИЕ НОВОЙ КАТЕГОРИИ' }}
                    </h3>

                    <form @submit.prevent="submitForm" class="cyber-form">
                        <div class="form-grid">
                            <div class="form-group">
                                <label class="form-label">НАЗВАНИЕ КАТЕГОРИИ *</label>
                                <input
                                    type="text"
                                    v-model="form.name"
                                    class="cyber-input"
                                    placeholder="Например: Веб-разработка"
                                    required
                                >
                            </div>

                            <div class="form-group">
                                <label class="form-label">SLUG</label>
                                <input
                                    type="text"
                                    v-model="form.slug"
                                    class="cyber-input"
                                    placeholder="web-development"
                                    required
                                >
                            </div>

                            <div class="form-group">
                                <label class="form-label">ИКОНКА</label>
                                <input
                                    type="text"
                                    v-model="form.icon"
                                    class="cyber-input"
                                    placeholder="💻"
                                >
                            </div>

                        </div>

                        <div class="form-group">
                            <label class="form-label">ОПИСАНИЕ</label>
                            <textarea
                                v-model="form.description"
                                class="cyber-textarea"
                                rows="3"
                                placeholder="Краткое описание категории..."
                            ></textarea>
                        </div>


                        <div class="form-actions">
                            <button type="submit" class="cyber-btn cyber-btn-primary" :disabled="form.processing">
                                <span v-if="form.processing">⏳</span>
                                {{ editingCategory ? 'ОБНОВИТЬ КАТЕГОРИЮ' : 'СОЗДАТЬ КАТЕГОРИЮ' }}
                            </button>

                            <button
                                type="button"
                                class="cyber-btn cyber-btn-outline"
                                @click="cancelEdit"
                                v-if="editingCategory"
                            >
                                ОТМЕНА
                            </button>
                        </div>
                    </form>
                </div>

                

                <!-- Пагинация -->
                <div class="cyber-pagination" >
                    <div class="pagination-links">
                        <template v-for="link in categories.links">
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
import { Link, router, useForm } from '@inertiajs/vue3';

export default {
    components: { AppLayout, Link },
    props: {
        categories: Object,
    },
    data() {
        return {
            editingCategory: null,
            form: useForm({
                name: '',
                slug: '',
                description: '',
                icon: '📁',
                order: 0,
                is_active: true,
            }),
        }
    },
    watch: {
        'form.name'(newVal) {
            if (!this.editingCategory) {
                this.form.slug = this.generateSlug(newVal);
            }
        }
    },
    methods: {
        generateSlug(name) {
            return name
                .toLowerCase()
                .replace(/[^\w\s]/g, '')
                .replace(/\s+/g, '-');
        },
        submitForm() {
            if (this.editingCategory) {
                this.form.put(route('admin.categories.update', this.editingCategory.id), {
                    preserveScroll: true,
                    onSuccess: () => {
                        this.resetForm();
                    }
                });
            } else {
                this.form.post(route('admin.categories.store'), {
                    preserveScroll: true,
                    onSuccess: () => {
                        this.resetForm();
                    }
                });
            }
        },
        editCategory(category) {
            this.editingCategory = category;
            this.form.name = category.name;
            this.form.slug = category.slug;
            this.form.description = category.description || '';
            this.form.icon = category.icon || '📁';
            this.form.order = category.order;
            this.form.is_active = category.is_active;
        },
        cancelEdit() {
            this.resetForm();
        },
        resetForm() {
            this.editingCategory = null;
            this.form.reset();
            this.form.icon = '📁';
            this.form.is_active = true;
        },
        confirmDelete(category) {
            if (category.projects_count > 0) {
                alert('Нельзя удалить категорию, в которой есть проекты!');
                return;
            }

            if (confirm(`Вы уверены, что хотите удалить категорию "${category.name}"?`)) {
                router.delete(route('admin.categories.delete', category.id), {
                    preserveScroll: true,
                });
            }
        }
    }
}
</script>

<style scoped>
.cyber-admin-page {
    background: var(--dark-bg, #070E17);
    color: var(--primary, #73DEE2);
    min-height: 100vh;
    padding: 2rem 0;
}

.container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 1rem;
}

/* Заголовок */
.cyber-page-header {
    margin-bottom: 2rem;
    border-bottom: 2px solid var(--primary, #73DEE2);
    padding-bottom: 1.5rem;
}

.cyber-page-title {
    font-size: 2rem;
    color: var(--primary, #73DEE2);
    margin-bottom: 0.5rem;
    text-transform: uppercase;
    letter-spacing: 1px;
}

.cyber-page-subtitle {
    font-size: 0.9rem;
    color: var(--accent, #A54241);
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

/* Форма */
.cyber-form-container {
    background: rgba(7, 14, 23, 0.7);
    border: 1px solid var(--primary, #73DEE2);
    border-radius: 6px;
    padding: 2rem;
    margin-bottom: 2rem;
}

.form-title {
    color: var(--primary, #73DEE2);
    font-size: 1.2rem;
    margin-bottom: 1.5rem;
    text-transform: uppercase;
    letter-spacing: 1px;
}

.cyber-form {
    display: flex;
    flex-direction: column;
    gap: 1.5rem;
}

.form-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 1rem;
}

.form-group {
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
}

.form-label {
    color: var(--primary, #73DEE2);
    font-size: 0.9rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.cyber-input {
    background: rgba(7, 14, 23, 0.9);
    border: 1px solid var(--primary, #73DEE2);
    color: var(--primary, #73DEE2);
    padding: 0.75rem 1rem;
    border-radius: 4px;
    font-family: 'Rajdhani', sans-serif;
    font-size: 0.9rem;
    transition: all 0.3s;
}

.cyber-input:focus {
    outline: none;
    border-color: var(--accent, #A54241);
    box-shadow: 0 0 10px rgba(165, 66, 65, 0.5);
}

.cyber-textarea {
    background: rgba(7, 14, 23, 0.9);
    border: 1px solid var(--primary, #73DEE2);
    color: var(--primary, #73DEE2);
    padding: 0.75rem 1rem;
    border-radius: 4px;
    font-family: 'Rajdhani', sans-serif;
    font-size: 0.9rem;
    resize: vertical;
    min-height: 80px;
    transition: all 0.3s;
}

.cyber-textarea:focus {
    outline: none;
    border-color: var(--accent, #A54241);
    box-shadow: 0 0 10px rgba(165, 66, 65, 0.5);
}

.form-checkbox {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    cursor: pointer;
}

.form-checkbox input[type="checkbox"] {
    width: 18px;
    height: 18px;
    accent-color: var(--primary, #73DEE2);
}

.checkbox-label {
    color: var(--primary, #73DEE2);
    font-size: 0.9rem;
}

.form-actions {
    display: flex;
    gap: 1rem;
    margin-top: 1rem;
}

/* Таблица */
.cyber-table-container {
    background: rgba(7, 14, 23, 0.7);
    border: 1px solid var(--primary, #73DEE2);
    border-radius: 6px;
    overflow: hidden;
}

.cyber-table {
    width: 100%;
    border-collapse: collapse;
}

.cyber-table thead {
    background: rgba(115, 222, 226, 0.1);
    border-bottom: 2px solid var(--primary, #73DEE2);
}

.cyber-table th {
    color: var(--primary, #73DEE2);
    text-transform: uppercase;
    letter-spacing: 1px;
    font-size: 0.8rem;
    padding: 1rem;
    text-align: left;
    font-weight: 700;
}

.cyber-table tbody tr {
    border-bottom: 1px solid rgba(115, 222, 226, 0.2);
    transition: all 0.3s;
}

.cyber-table tbody tr:hover {
    background: rgba(115, 222, 226, 0.05);
}

.table-cell {
    padding: 1rem;
    color: var(--primary, #73DEE2);
    font-size: 0.9rem;
    vertical-align: middle;
}

.category-icon {
    font-size: 1.5rem;
    display: inline-block;
}

.category-info {
    display: flex;
    flex-direction: column;
    gap: 0.25rem;
}

.category-info strong {
    font-size: 1rem;
}

.category-info small {
    opacity: 0.8;
    font-size: 0.8rem;
}

.category-slug {
    background: rgba(115, 222, 226, 0.1);
    padding: 0.3rem 0.6rem;
    border-radius: 4px;
    font-family: 'Courier New', monospace;
    font-size: 0.8rem;
}

.project-count {
    background: rgba(165, 66, 65, 0.1);
    color: var(--accent, #A54241);
    padding: 0.3rem 0.6rem;
    border-radius: 4px;
    font-weight: 700;
    font-size: 0.9rem;
}

.status-badge {
    padding: 0.4rem 0.8rem;
    border-radius: 4px;
    font-size: 0.75rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.status-active {
    background: rgba(40, 167, 69, 0.1);
    color: #28a745;
    border: 1px solid #28a745;
}

.status-inactive {
    background: rgba(220, 53, 69, 0.1);
    color: #dc3545;
    border: 1px solid #dc3545;
}

.action-buttons {
    display: flex;
    gap: 0.5rem;
}

.cyber-btn-small {
    padding: 0.4rem 0.8rem;
    font-size: 0.8rem;
    min-width: auto;
}

.cyber-btn-danger:disabled {
    opacity: 0.5;
    cursor: not-allowed;
}

/* Пустое состояние */
.cyber-empty {
    text-align: center;
    padding: 3rem;
    color: var(--primary, #73DEE2);
}

.empty-icon {
    font-size: 3rem;
    margin-bottom: 1rem;
}

.cyber-empty h3 {
    font-size: 1.2rem;
    margin-bottom: 0.5rem;
    text-transform: uppercase;
    letter-spacing: 1px;
}

.cyber-empty p {
    opacity: 0.8;
    font-size: 0.9rem;
}

/* Пагинация */
.cyber-pagination {
    display: flex;
    justify-content: center;
    margin-top: 2rem;
}

.pagination-links {
    display: flex;
    gap: 0.5rem;
}

.pagination-link,
.pagination-disabled {
    padding: 0.5rem 0.75rem;
    border: 1px solid var(--primary, #73DEE2);
    border-radius: 4px;
    color: var(--primary, #73DEE2);
    text-decoration: none;
    transition: all 0.3s;
    min-width: 40px;
    text-align: center;
    font-size: 0.9rem;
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

/* Кнопки */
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
    border: none;
    border-radius: 4px;
    text-decoration: none;
    font-size: 0.9rem;
}

.cyber-btn:disabled {
    opacity: 0.7;
    cursor: not-allowed;
}

.cyber-btn-primary {
    background: linear-gradient(45deg, var(--accent, #A54241), var(--primary, #73DEE2));
    color: #070E17;
}

.cyber-btn-primary:hover:not(:disabled) {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(165, 66, 65, 0.4);
}

.cyber-btn-outline {
    background: transparent;
    border: 1px solid var(--primary, #73DEE2);
    color: var(--primary, #73DEE2);
}

.cyber-btn-outline:hover:not(:disabled) {
    background: var(--primary, #73DEE2);
    color: #070E17;
}

.cyber-btn-danger {
    background: rgba(165, 66, 65, 0.2);
    border: 1px solid var(--accent, #A54241);
    color: var(--accent, #A54241);
}

.cyber-btn-danger:hover:not(:disabled) {
    background: var(--accent, #A54241);
    color: #070E17;
}

/* Адаптивность */
@media (max-width: 768px) {
    .form-grid {
        grid-template-columns: 1fr;
    }

    .cyber-table {
        display: block;
        overflow-x: auto;
    }

    .form-actions {
        flex-direction: column;
    }

    .cyber-btn {
        width: 100%;
        justify-content: center;
    }
}
</style>
