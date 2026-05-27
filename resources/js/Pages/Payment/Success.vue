<template>
    <AppLayout>
        <div class="success-page">
            <div class="container">
                <div class="success-card">
                    <div class="success-icon">✅</div>
                    <h1 class="success-title">Оплата прошла успешно!</h1>
                    <p class="success-text">
                        Предоплата в размере {{ formatPrice(order.prepayment_amount) }} ₽ получена.
                        Исполнитель приступит к работе в ближайшее время.
                    </p>

                    <div class="order-info">
                        <div class="order-row">
                            <span>Номер заказа:</span>
                            <strong>{{ order.order_number }}</strong>
                        </div>
                        <div class="order-row">
                            <span>Проект:</span>
                            <strong>{{ project.title }}</strong>
                        </div>
                        <div class="order-row">
                            <span>Исполнитель:</span>
                            <strong>{{ freelancer.name }}</strong>
                        </div>
                    </div>

                    <div class="success-actions">
                        <Link :href="route('dashboard')" class="btn-primary">ВЕРНУТЬСЯ В ПРОФИЛЬ</Link>
                        <Link :href="route('projects.show', project.slug)" class="btn-outline">ПЕРЕЙТИ К ПРОЕКТУ</Link>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>

<script setup>
import { Link } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';

const props = defineProps({
    order: Object,
    project: Object,
    freelancer: Object
});

const formatPrice = (price) => {
    return new Intl.NumberFormat('ru-RU').format(price);
};
</script>

<style scoped>
.success-page {
    background: #070E17;
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 2rem;
}

.success-card {
    background: rgba(7, 14, 23, 0.5);
    border: 2px solid #73DEE2;
    border-radius: 20px;
    padding: 3rem;
    text-align: center;
    max-width: 600px;
    margin: 0 auto;
}

.success-icon {
    font-size: 4rem;
    margin-bottom: 1rem;
}

.success-title {
    font-family: 'Orbitron', sans-serif;
    font-size: 1.5rem;
    color: #73DEE2;
    margin-bottom: 1rem;
}

.success-text {
    color: #73DEE2;
    opacity: 0.8;
    margin-bottom: 2rem;
}

.order-info {
    background: rgba(115, 222, 226, 0.1);
    border-radius: 10px;
    padding: 1.5rem;
    margin-bottom: 2rem;
    text-align: left;
}

.order-row {
    display: flex;
    justify-content: space-between;
    padding: 0.5rem 0;
    color: #73DEE2;
}

.success-actions {
    display: flex;
    gap: 1rem;
    justify-content: center;
}

.btn-primary, .btn-outline {
    padding: 0.75rem 1.5rem;
    border-radius: 8px;
    text-decoration: none;
    font-weight: bold;
    transition: all 0.3s;
}

.btn-primary {
    background: linear-gradient(135deg, #73DEE2, #A54241);
    color: #070E17;
}

.btn-outline {
    border: 1px solid #73DEE2;
    color: #73DEE2;
}

.btn-primary:hover, .btn-outline:hover {
    transform: translateY(-2px);
}
</style>
