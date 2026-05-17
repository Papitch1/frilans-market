<template>
    <AppLayout>
        <div class="error-page">
            <div class="container">
                <div class="error-content">
                    <div class="error-icon"></div>
                    <h1>404 - Страница не найдена</h1>
                    <p>Извините, запрашиваемая страница не существует.</p>
                    <div class="error-actions">
                        <Link href="/" class="btn btn-warm"> На главную</Link>
                        <Link href="/projects" class="btn btn-outline"> К проектам</Link>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>

<script>
import AppLayout from '@/Layouts/AppLayout.vue';
import { Link } from '@inertiajs/vue3';

export default {
    components: { AppLayout, Link }
}
</script>

<style scoped>
.error-page {
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 2rem;
}

.error-content {
    text-align: center;
    background: rgba(255, 255, 255, 0.95);
    padding: 3rem;
    border-radius: 20px;
    box-shadow: 0 10px 30px rgba(255, 107, 53, 0.2);
    max-width: 500px;
    width: 100%;
}

.error-icon {
    font-size: 4rem;
    margin-bottom: 1rem;
}

.error-content h1 {
    color: var(--dark-brown);
    margin-bottom: 1rem;
}

.error-content p {
    color: #6b7280;
    margin-bottom: 2rem;
    font-size: 1.1rem;
}

.error-actions {
    display: flex;
    gap: 1rem;
    justify-content: center;
    flex-wrap: wrap;
}

.btn {
    padding: 0.75rem 1.5rem;
    text-decoration: none;
    border-radius: 10px;
    font-weight: 600;
    transition: all 0.3s ease;
}

.btn-warm {
    background: var(--primary-orange);
    color: white;
    border: none;
}

.btn-warm:hover {
    background: #e55a2b;
}

.btn-outline {
    background: transparent;
    color: var(--primary-orange);
    border: 2px solid var(--primary-orange);
}

.btn-outline:hover {
    background: var(--primary-orange);
    color: white;
}
</style>
