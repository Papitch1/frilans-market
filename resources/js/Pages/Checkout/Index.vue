<template>
    <AppLayout>
        <div class="checkout-page">
            <div class="container">
                <div class="checkout-grid">
                    <!-- Левая колонка - Детали заказа -->
                    <div class="checkout-left">
                        <div class="checkout-header">
                            <h1 class="checkout-title">ОФОРМЛЕНИЕ ЗАКАЗА</h1>
                            <p class="checkout-subtitle">Заполните детали для начала работы</p>
                        </div>

                        <!-- Информация о проекте -->
                        <div class="info-card">
                            <div class="card-header">
                                <span class="card-icon">📋</span>
                                <h3>Информация о проекте</h3>
                            </div>
                            <div class="card-body">
                                <div class="info-row">
                                    <span class="info-label">Название:</span>
                                    <span class="info-value">{{ project.title }}</span>
                                </div>
                                <div class="info-row">
                                    <span class="info-label">Категория:</span>
                                    <span class="info-value">{{ project.category?.name || 'Не указана' }}</span>
                                </div>
                                <div class="info-row">
                                    <span class="info-label">Дедлайн:</span>
                                    <span class="info-value">{{ formatDate(project.deadline) }}</span>
                                </div>
                                <div class="info-row">
                                    <span class="info-label">Описание:</span>
                                    <span class="info-value">{{ project.description }}</span>
                                </div>
                            </div>
                        </div>

                        <!-- Информация об исполнителе -->
                        <div class="info-card">
                            <div class="card-header">
                                <span class="card-icon">👨‍💻</span>
                                <h3>Исполнитель</h3>
                            </div>
                            <div class="card-body">
                                <div class="freelancer-info">
                                    <img :src="freelancer.avatar || '/images/default-avatar.jpg'" class="freelancer-avatar">
                                    <div class="freelancer-details">
                                        <div class="freelancer-name">{{ freelancer.name }}</div>
                                        <div class="freelancer-rating">
                                            ★ {{ Number(freelancer.rating || 0).toFixed(1) }}
                                        </div>
                                    </div>
                                </div>
                                <div class="info-row">
                                    <span class="info-label">Предложенная цена:</span>
                                    <span class="info-value price-highlight">{{ formatPrice(bid.amount) }} ₽</span>
                                </div>
                                <div class="info-row">
                                    <span class="info-label">Срок выполнения:</span>
                                    <span class="info-value">{{ bid.delivery_time }} дней</span>
                                </div>
                                <div class="info-row">
                                    <span class="info-label">Предложение:</span>
                                    <span class="info-value">{{ bid.proposal }}</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Правая колонка - Оплата -->
                    <div class="checkout-right">
                        <div class="payment-card">
                            <div class="card-header">
                                <span class="card-icon">💰</span>
                                <h3>Оплата</h3>
                            </div>

                            <div class="card-body">
                                <!-- Ползунок предоплаты -->
                                <div class="prepayment-section">
                                    <label class="form-label">РАЗМЕР ПРЕДОПЛАТЫ</label>
                                    <div class="prepayment-slider">
                                        <input
                                            type="range"
                                            v-model="prepaymentPercent"
                                            min="10"
                                            max="100"
                                            step="10"
                                            class="slider"
                                        >
                                        <div class="prepayment-values">
                                            <span class="prepayment-value">{{ prepaymentPercent }}%</span>
                                            <span class="prepayment-amount">{{ formatPrice(prepaymentAmount) }} ₽</span>
                                        </div>
                                    </div>
                                    <div class="payment-breakdown">
                                        <div class="breakdown-row">
                                            <span>Общая сумма:</span>
                                            <span>{{ formatPrice(bid.amount) }} ₽</span>
                                        </div>
                                        <div class="breakdown-row highlight">
                                            <span>Предоплата ({{ prepaymentPercent }}%):</span>
                                            <span>{{ formatPrice(prepaymentAmount) }} ₽</span>
                                        </div>
                                        <div class="breakdown-row">
                                            <span>Остаток после выполнения:</span>
                                            <span>{{ formatPrice(remainingAmount) }} ₽</span>
                                        </div>
                                    </div>
                                </div>

                                <!-- Способы оплаты -->
                                <div class="payment-methods">
                                    <label class="form-label">СПОСОБ ОПЛАТЫ</label>
                                    <div class="methods-list">
                                        <label class="method-item">
                                            <input type="radio" value="yookassa" v-model="paymentMethod">
                                            <div class="method-content">
                                                <span class="method-icon">💳</span>
                                                <span class="method-name">Банковская карта</span>
                                                <span class="method-desc">Visa, Mastercard, МИР</span>
                                            </div>
                                        </label>
                                    </div>
                                </div>

                                <!-- Соглашение -->
                                <label class="agreement">
                                    <input type="checkbox" v-model="agreed">
                                    <span>Я соглашаюсь с <a href="#" class="link">условиями оказания услуг</a> и <a href="#" class="link">политикой возврата</a></span>
                                </label>

                                <!-- Кнопка оплаты -->
                                <button
                                    @click="processPayment"
                                    :disabled="!agreed || processing"
                                    class="pay-button"
                                >
                                    {{ processing ? 'ОБРАБОТКА...' : 'ОПЛАТИТЬ ' + formatPrice(prepaymentAmount) + ' ₽' }}
                                </button>

                                <!-- Сообщение об ошибке -->
                                <div v-if="error" class="error-message">
                                    {{ error }}
                                </div>
                            </div>
                        </div>

                        <!-- Безопасность -->
                        <div class="security-card">
                            <div class="security-content">
                                <span class="security-icon">🔒</span>
                                <div>
                                    <div class="security-title">Безопасная оплата</div>
                                    <div class="security-text">Платежи защищены. Средства замораживаются до завершения работы</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>

<script setup>
import { ref, computed, watch } from 'vue';
import { router } from '@inertiajs/vue3';
import axios from 'axios';
import AppLayout from '@/Layouts/AppLayout.vue';

const props = defineProps({
    project: Object,
    bid: Object,
    freelancer: Object,
    prepayment: Object,
    user: Object
});

const prepaymentPercent = ref(props.prepayment?.percent || 30);
const paymentMethod = ref('yookassa');
const agreed = ref(false);
const processing = ref(false);
const error = ref('');

const prepaymentAmount = computed(() => {
    return (props.bid.amount * prepaymentPercent.value) / 100;
});

const remainingAmount = computed(() => {
    return props.bid.amount - prepaymentAmount.value;
});

const formatPrice = (price) => {
    return new Intl.NumberFormat('ru-RU').format(price);
};

const formatDate = (date) => {
    if (!date) return '';
    return new Date(date).toLocaleDateString('ru-RU');
};

const processPayment = async () => {
    if (!agreed.value) {
        error.value = 'Необходимо согласиться с условиями';
        return;
    }

    processing.value = true;
    error.value = '';

    try {
        const response = await axios.post(`/checkout/${props.bid.id}/process`, {
            prepayment_percent: prepaymentPercent.value,
            payment_method: paymentMethod.value,
            agreement: true
        });

        if (response.data.success && response.data.confirmation_url) {
            // Редирект на страницу оплаты
            window.location.href = response.data.confirmation_url;
        }
    } catch (err) {
        error.value = err.response?.data?.error || 'Ошибка при создании платежа';
        processing.value = false;
    }
};
</script>

<style scoped>
.checkout-page {
    background: #070E17;
    min-height: 100vh;
    padding: 2rem 0;
}

.container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 1.5rem;
}

.checkout-grid {
    display: grid;
    grid-template-columns: 1fr 400px;
    gap: 2rem;
}

@media (max-width: 992px) {
    .checkout-grid {
        grid-template-columns: 1fr;
    }
}

.checkout-header {
    margin-bottom: 2rem;
}

.checkout-title {
    font-family: 'Orbitron', sans-serif;
    font-size: 2rem;
    color: #73DEE2;
    margin-bottom: 0.5rem;
}

.checkout-subtitle {
    color: #73DEE2;
    opacity: 0.7;
}

.info-card, .payment-card, .security-card {
    background: rgba(7, 14, 23, 0.5);
    border: 2px solid #73DEE2;
    border-radius: 10px;
    margin-bottom: 1.5rem;
    overflow: hidden;
}

.card-header {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    padding: 1rem 1.5rem;
    background: rgba(115, 222, 226, 0.1);
    border-bottom: 1px solid #73DEE2;
}

.card-header h3 {
    color: #73DEE2;
    margin: 0;
    font-size: 1rem;
    text-transform: uppercase;
}

.card-icon {
    font-size: 1.25rem;
}

.card-body {
    padding: 1.5rem;
}

.info-row {
    display: flex;
    justify-content: space-between;
    padding: 0.75rem 0;
    border-bottom: 1px solid rgba(115, 222, 226, 0.1);
}

.info-label {
    color: #73DEE2;
    opacity: 0.7;
}

.info-value {
    color: #73DEE2;
    text-align: right;
    max-width: 60%;
}

.price-highlight {
    color: #A54241;
    font-size: 1.25rem;
    font-weight: bold;
}

.freelancer-info {
    display: flex;
    align-items: center;
    gap: 1rem;
    padding-bottom: 1rem;
    margin-bottom: 1rem;
    border-bottom: 1px solid rgba(115, 222, 226, 0.1);
}

.freelancer-avatar {
    width: 50px;
    height: 50px;
    border-radius: 50%;
    border: 2px solid #73DEE2;
}

.freelancer-name {
    color: #73DEE2;
    font-weight: bold;
    margin-bottom: 0.25rem;
}

.freelancer-rating {
    color: #ffc107;
    font-size: 0.875rem;
}

/* Слайдер предоплаты */
.prepayment-section {
    margin-bottom: 1.5rem;
}

.slider {
    width: 100%;
    height: 4px;
    background: rgba(115, 222, 226, 0.2);
    border-radius: 2px;
    outline: none;
    -webkit-appearance: none;
}

.slider::-webkit-slider-thumb {
    -webkit-appearance: none;
    width: 16px;
    height: 16px;
    background: #73DEE2;
    border-radius: 50%;
    cursor: pointer;
}

.prepayment-values {
    display: flex;
    justify-content: space-between;
    margin-top: 0.5rem;
}

.prepayment-value {
    color: #73DEE2;
    font-weight: bold;
}

.prepayment-amount {
    color: #A54241;
    font-weight: bold;
}

.payment-breakdown {
    margin-top: 1rem;
    padding-top: 1rem;
    border-top: 1px solid rgba(115, 222, 226, 0.1);
}

.breakdown-row {
    display: flex;
    justify-content: space-between;
    padding: 0.5rem 0;
    color: #73DEE2;
}

.breakdown-row.highlight {
    color: #A54241;
    font-weight: bold;
    font-size: 1.125rem;
}

/* Способы оплаты */
.payment-methods {
    margin-bottom: 1.5rem;
}

.form-label {
    display: block;
    color: #73DEE2;
    margin-bottom: 0.75rem;
    font-size: 0.75rem;
    text-transform: uppercase;
    letter-spacing: 1px;
}

.method-item {
    display: flex;
    align-items: center;
    gap: 1rem;
    padding: 1rem;
    background: rgba(255, 255, 255, 0.05);
    border: 1px solid rgba(115, 222, 226, 0.3);
    border-radius: 8px;
    cursor: pointer;
    transition: all 0.3s;
}

.method-item:hover {
    border-color: #73DEE2;
    background: rgba(115, 222, 226, 0.05);
}

.method-item input {
    accent-color: #73DEE2;
}

.method-content {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    flex: 1;
}

.method-icon {
    font-size: 1.25rem;
}

.method-name {
    color: #73DEE2;
    font-weight: 500;
}

.method-desc {
    color: #73DEE2;
    opacity: 0.5;
    font-size: 0.75rem;
}

/* Соглашение */
.agreement {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    margin-bottom: 1.5rem;
    color: #73DEE2;
    font-size: 0.875rem;
    cursor: pointer;
}

.agreement input {
    accent-color: #73DEE2;
}

.link {
    color: #A54241;
    text-decoration: none;
}

.link:hover {
    text-decoration: underline;
}

/* Кнопка оплаты */
.pay-button {
    width: 100%;
    padding: 1rem;
    background: linear-gradient(135deg, #73DEE2, #A54241);
    border: none;
    border-radius: 8px;
    color: #070E17;
    font-weight: bold;
    font-size: 1.125rem;
    text-transform: uppercase;
    cursor: pointer;
    transition: all 0.3s;
}

.pay-button:hover:not(:disabled) {
    transform: translateY(-2px);
    box-shadow: 0 5px 20px rgba(115, 222, 226, 0.3);
}

.pay-button:disabled {
    opacity: 0.5;
    cursor: not-allowed;
}

/* Безопасность */
.security-card {
    background: rgba(165, 66, 65, 0.1);
    border-color: #A54241;
}

.security-content {
    display: flex;
    align-items: center;
    gap: 1rem;
    padding: 1rem;
}

.security-icon {
    font-size: 1.5rem;
}

.security-title {
    color: #A54241;
    font-weight: bold;
    margin-bottom: 0.25rem;
}

.security-text {
    color: #A54241;
    opacity: 0.8;
    font-size: 0.75rem;
}

.error-message {
    margin-top: 1rem;
    padding: 0.75rem;
    background: rgba(220, 53, 69, 0.2);
    border: 1px solid #dc3545;
    border-radius: 6px;
    color: #ff6b6b;
    text-align: center;
}
</style>
