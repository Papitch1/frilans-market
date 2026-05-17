<template>
    <div class="cyber-project-card">
      <div class="card-content">
        <!-- Заголовок и бюджет -->
        <div class="project-header">
          <h3 class="project-title cyberpunk-font">
            <Link :href="route('projects.show', project.slug)" class="title-link">
              {{ project.title }}
            </Link>
          </h3>
          <span class="project-budget cyberpunk-font">
            {{ formatBudget(project.budget) }}
          </span>
        </div>

        <!-- Описание -->
        <div class="project-description">
          <div class="binary-decoration">0101 0010 0111</div>
          <p>{{ truncateDescription(project.description) }}</p>
          <div class="binary-decoration">1100 1011 0100</div>
        </div>

        <!-- Навыки -->
        <div class="project-skills">
          <span
            v-for="(skill, index) in limitedSkills"
            :key="skill"
            :class="['skill-tag', `skill-tier-${Math.min(index + 1, 3)}`]"
          >
            {{ skill }}
            <span v-if="index === 2 && project.skills_required.length > 3" class="skill-more">
              +{{ project.skills_required.length - 3 }}
            </span>
          </span>
        </div>

        <!-- Мета-информация -->
        <div class="project-meta">
          <div class="meta-grid">
            <div class="meta-item">
              <span class="meta-icon"></span>
              <span class="meta-text">{{ project.category?.name }}</span>
            </div>
            <div class="meta-item">
              <span class="meta-icon"></span>
              <span class="meta-text">{{ formatDate(project.deadline) }}</span>
            </div>
            <div class="meta-item">
              <span class="meta-icon"></span>
              <span class="meta-text">{{ project.views }} views</span>
            </div>
          </div>
        </div>

        <!-- Статус бар -->
        <div class="status-bar">
          <div class="status-fill" :style="{ width: `${getStatusProgress()}%` }"></div>
          <div class="status-text cyberpunk-font">STATUS: ACTIVE</div>
        </div>
      </div>
    </div>
  </template>

  <script setup>
  import { Link } from '@inertiajs/vue3';
  import { computed } from 'vue';

  const props = defineProps({
    project: {
      type: Object,
      required: true
    }
  });

  const limitedSkills = computed(() => {
    return props.project.skills_required?.slice(0, 3) || [];
  });

  const formatBudget = (budget) => {
    return new Intl.NumberFormat('ru-RU', {
      style: 'currency',
      currency: 'RUB',
      minimumFractionDigits: 0
    }).format(budget);
  };

  const formatDate = (date) => {
    return new Date(date).toLocaleDateString('ru-RU');
  };

  const truncateDescription = (description) => {
    if (!description) return '';
    if (description.length <= 100) return description;
    return description.substring(0, 100) + '...';
  };

  const getStatusProgress = () => {
    // Простая логика для прогресс бара
    const created = new Date(props.project.created_at);
    const deadline = new Date(props.project.deadline);
    const now = new Date();

    const total = deadline - created;
    const passed = now - created;

    return Math.min(Math.max((passed / total) * 100, 10), 90);
  };
  </script>

  <style scoped>
  .cyber-project-card {
    background: rgba(7, 14, 23, 0.8);
    border: 1px solid var(--primary, #73DEE2);
    position: relative;
    clip-path: polygon(0 0, calc(100% - 12px) 0, 100% 12px, 100% 100%, 12px 100%, 0 calc(100% - 12px));
    transition: all 0.3s ease;
    overflow: hidden;
  }

  .cyber-project-card::before {
    content: '';
    position: absolute;
    top: 2px;
    left: 2px;
    right: 2px;
    bottom: 2px;
    border: 1px solid var(--accent, #A54241);
    clip-path: polygon(0 0, calc(100% - 12px) 0, 100% 12px, 100% 100%, 12px 100%, 0 calc(100% - 12px));
    pointer-events: none;
  }

  .cyber-project-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 30px rgba(115, 222, 226, 0.3);
    border-color: var(--accent, #A54241);
  }

  .card-content {
    padding: 1.5rem;
    position: relative;
    z-index: 2;
  }

  .project-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    gap: 1rem;
    margin-bottom: 1rem;
  }

  .project-title {
    flex: 1;
    margin: 0;
  }

  .title-link {
    color: var(--primary, #73DEE2);
    text-decoration: none;
    font-size: 1.2rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 1px;
    text-shadow: var(--text-glow);
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
    line-height: 1.3;
  }

  .title-link:hover {
    color: var(--accent, #A54241);
    text-shadow: 0 0 10px var(--accent);
  }

  .project-budget {
    color: var(--accent, #A54241);
    font-size: 1.3rem;
    font-weight: 700;
    background: rgba(165, 66, 65, 0.1);
    padding: 0.5rem 0.8rem;
    border-radius: 6px;
    white-space: nowrap;
    text-shadow: 0 0 5px var(--accent);
  }

  .project-description {
    color: #73DEE2;
    font-size: 0.9rem;
    line-height: 1.4;
    margin: 1rem 0;
    position: relative;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
  }

  .binary-decoration {
    color: rgba(115, 222, 226, 0.3);
    font-family: 'Courier New', monospace;
    font-size: 0.7rem;
    font-weight: bold;
    margin: 0.2rem 0;
  }

  .project-skills {
    display: flex;
    flex-wrap: wrap;
    gap: 0.5rem;
    margin: 1rem 0;
  }

  .skill-tag {
    padding: 0.4rem 0.8rem;
    border-radius: 4px;
    font-size: 0.8rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    border: 1px solid;
    display: flex;
    align-items: center;
    gap: 0.25rem;
  }

  .skill-tier-1 {
    background: rgba(115, 222, 226, 0.1);
    color: var(--primary);
    border-color: var(--primary);
  }

  .skill-tier-2 {
    background: rgba(115, 222, 226, 0.2);
    color: var(--primary);
    border-color: var(--primary);
  }

  .skill-tier-3 {
    background: rgba(165, 66, 65, 0.2);
    color: var(--accent);
    border-color: var(--accent);
  }

  .skill-more {
    font-size: 0.7rem;
    opacity: 0.7;
  }

  .project-meta {
    margin: 1rem 0;
  }

  .meta-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(120px, 1fr));
    gap: 0.8rem;
  }

  .meta-item {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    color: var(--primary);
    font-size: 0.85rem;
  }

  .meta-icon {
    font-size: 1rem;
  }

  .status-bar {
    background: rgba(115, 222, 226, 0.1);
    border: 1px solid var(--primary);
    height: 25px;
    position: relative;
    margin-top: 1rem;
    clip-path: polygon(0 0, calc(100% - 5px) 0, 100% 5px, 100% 100%, 5px 100%, 0 calc(100% - 5px));
  }

  .status-fill {
    height: 100%;
    background: linear-gradient(90deg, var(--primary), var(--accent));
    position: relative;
    transition: width 0.5s ease;
  }

  .status-fill::after {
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

  .status-text {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    color: #070E17;
    font-size: 0.7rem;
    font-weight: 700;
    text-shadow: none;
    z-index: 2;
  }

  @keyframes scan {
    0% { transform: translateX(-100%); }
    100% { transform: translateX(100%); }
  }

  /* Адаптивность */
  @media (max-width: 768px) {
    .project-header {
      flex-direction: column;
      gap: 0.5rem;
    }

    .project-budget {
      align-self: flex-start;
    }

    .meta-grid {
      grid-template-columns: 1fr;
    }
  }
  </style>
