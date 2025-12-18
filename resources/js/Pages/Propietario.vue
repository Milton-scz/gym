<script setup>
import { ref, onMounted } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';
import Swal from 'sweetalert2';
import plantillamenudir from '@/Layouts/plantillamenudir.vue';

const page = usePage();


onMounted(() => {
    showWelcomeMessage();
});

const showWelcomeMessage = () => {
    const user = page.props.auth?.user;
    if (user) {
        Swal.fire({
            title: `¡Bienvenido de nuevo`,
            text: 'Sistema de Gestión de Gimnasio - Panel de Propietario',
            icon: 'success',
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 4000,
            timerProgressBar: true,
            background: '#f0f9ff',
            iconColor: '#10b981',
            color: '#065f46'
        });
    }
};
</script>

<template>
   <plantillamenudir :auth="$page.props.auth"/>
    <AppLayout title="Dashboard - Propietario">
        <template #header>
            <div class="dashboard-header">
                <div class="header-content">
                    <div class="header-main">
                        <div class="header-icon-container">
                            <i class="fas fa-crown header-icon"></i>
                        </div>
                        <div class="header-text">
                            <h1 class="header-title">Panel del Propietario</h1>
                            <p class="header-subtitle">Bienvenido al sistema de gestión</p>
                        </div>
                    </div>
                    <div class="header-actions">
                        <div class="date-display">
                            <i class="fas fa-calendar-day mr-2"></i>
                            {{ new Date().toLocaleDateString('es-ES', { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' }) }}
                        </div>
                    </div>
                </div>
            </div>
        </template>

        <div class="dashboard-container">
            <!-- Mensaje de Bienvenida Principal -->
            <div class="welcome-section">
                <div class="welcome-card">
                    <div class="welcome-icon">
                        <i class="fas fa-hand-wave"></i>
                    </div>
                    <div class="welcome-content">
                        <h2>¡Hola, {{ $page.props.auth?.user?.nombre || 'Propietario' }}!</h2>
                        <p class="welcome-message">
                            Bienvenido al sistema de gestión de <strong>TEAM ESPARTANOS</strong>. 
                            Desde aquí puedes supervisar todas las operaciones del gimnasio.
                        </p>
                        <div class="welcome-features">
                            <div class="feature-item">
                                <i class="fas fa-chart-line feature-icon"></i>
                                <span>Monitorea el rendimiento</span>
                            </div>
                            <div class="feature-item">
                                <i class="fas fa-users feature-icon"></i>
                                <span>Gestiona tu equipo</span>
                            </div>
                            <div class="feature-item">
                                <i class="fas fa-chart-bar feature-icon"></i>
                                <span>Revisa reportes</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Acciones Principales -->
            <div class="actions-section">
                <h3 class="section-title">Acciones Disponibles</h3>
                <div class="actions-grid">
                    <Link :href="route('encargado.index')" class="action-card">
                        <div class="action-icon">
                            <i class="fas fa-user-tie"></i>
                        </div>
                        <div class="action-content">
                            <h4 class="action-title">Gestionar Encargados</h4>
                            <p class="action-description">Administra el personal encargado</p>
                        </div>
                        <i class="fas fa-arrow-right action-arrow"></i>
                    </Link>

                    <Link :href="route('entrenadores.index')" class="action-card">
                        <div class="action-icon">
                            <i class="fas fa-dumbbell"></i>
                        </div>
                        <div class="action-content">
                            <h4 class="action-title">Gestionar Entrenadores</h4>
                            <p class="action-description">Administra el equipo de entrenamiento</p>
                        </div>
                        <i class="fas fa-arrow-right action-arrow"></i>
                    </Link>

                    <Link :href="route('tipoUsuario.index')" class="action-card">
                        <div class="action-icon">
                            <i class="fas fa-users-cog"></i>
                        </div>
                        <div class="action-content">
                            <h4 class="action-title">Tipos de Usuario</h4>
                            <p class="action-description">Configura roles y permisos</p>
                        </div>
                        <i class="fas fa-arrow-right action-arrow"></i>
                    </Link>

                    <Link :href="route('backup.index')" class="action-card">
                        <div class="action-icon">
                            <i class="fas fa-database"></i>
                        </div>
                        <div class="action-content">
                            <h4 class="action-title">Backup del Sistema</h4>
                            <p class="action-description">Respalda la información</p>
                        </div>
                        <i class="fas fa-arrow-right action-arrow"></i>
                    </Link>
                </div>
            </div>

        </div>
    </AppLayout>
</template>

<style scoped>
/* Estilos Base */
.dashboard-header {
    @apply bg-gradient-to-r from-slate-800 to-slate-900 text-white shadow-lg;
}

.header-content {
    @apply max-w-7xl mx-auto px-6 py-4 flex justify-between items-center;
}

.header-main {
    @apply flex items-center space-x-4;
}

.header-icon-container {
    @apply w-12 h-12 bg-gradient-to-br from-amber-500 to-orange-600 rounded-xl flex items-center justify-center shadow-lg;
}

.header-icon {
    @apply text-xl text-white;
}

.header-text {
    @apply flex flex-col;
}

.header-title {
    @apply text-2xl font-bold text-white;
}

.header-subtitle {
    @apply text-slate-300 text-sm;
}

.header-actions {
    @apply flex items-center space-x-4;
}

.date-display {
    @apply bg-slate-700/50 backdrop-blur-sm px-4 py-2 rounded-lg border border-slate-600 text-slate-200 text-sm font-medium;
}

/* Contenedor Principal */
.dashboard-container {
    @apply max-w-7xl mx-auto px-6 py-8 space-y-8;
}

/* Sección de Bienvenida */
.welcome-section {
    @apply mb-8;
}

.welcome-card {
    @apply bg-gradient-to-br from-blue-50 to-indigo-100 rounded-2xl p-8 shadow-lg border border-blue-200;
    @apply flex flex-col lg:flex-row items-center lg:items-start space-y-6 lg:space-y-0 lg:space-x-8;
}



.welcome-content {
    @apply flex-1 text-center lg:text-left;
}


.welcome-message {
    @apply text-slate-600 text-lg mb-6 leading-relaxed;
}

.welcome-features {
    @apply flex flex-col sm:flex-row gap-4 justify-center lg:justify-start;
}

.feature-item {
    @apply flex items-center space-x-2 bg-white/60 backdrop-blur-sm px-4 py-2 rounded-lg border border-white/40;
}

.feature-icon {
    @apply text-blue-500 text-sm;
}

.feature-item span {
    @apply text-slate-700 text-sm font-medium;
}

/* Sección de Acciones */
.actions-section {
    @apply mb-8;
}

.section-title {
    @apply text-2xl font-bold text-slate-800 mb-6;
}

.actions-grid {
    @apply grid grid-cols-1 md:grid-cols-2 gap-6;
}

.action-card {
    @apply bg-white rounded-xl p-6 shadow-sm border border-slate-200 hover:shadow-lg hover:border-blue-300 transition-all duration-300;
    @apply flex items-center space-x-4 hover:transform hover:scale-[1.02];
}

.action-icon {
    @apply w-12 h-12 bg-gradient-to-br from-blue-500 to-blue-600 rounded-lg flex items-center justify-center text-white flex-shrink-0;
}

.action-content {
    @apply flex-1;
}

.action-title {
    @apply text-lg font-semibold text-slate-800 mb-1;
}

.action-description {
    @apply text-slate-600 text-sm;
}

.action-arrow {
    @apply text-slate-400 text-lg;
}

.action-card:hover .action-arrow {
    @apply text-blue-500 transform translate-x-1 transition-transform;
}

/* Sección de Información Rápida */
.quick-info-section {
    @apply mt-8;
}

.info-grid {
    @apply grid grid-cols-1 md:grid-cols-3 gap-6;
}

.info-card {
    @apply bg-white rounded-xl p-6 shadow-sm border border-slate-200;
    @apply flex items-center space-x-4;
}

.info-icon {
    @apply w-12 h-12 bg-gradient-to-br from-slate-500 to-slate-600 rounded-lg flex items-center justify-center text-white flex-shrink-0;
}

.info-content {
    @apply flex-1;
}

.info-title {
    @apply text-lg font-semibold text-slate-800 mb-1;
}

.info-text {
    @apply text-slate-600 text-sm;
}

/* Responsive */
@media (max-width: 768px) {
    .header-content {
        @apply flex-col space-y-4 items-start;
    }
    
    .welcome-card {
        @apply text-center p-6;
    }
    
    .welcome-features {
        @apply justify-center;
    }
    
    .actions-grid {
        @apply grid-cols-1;
    }
    
    .info-grid {
        @apply grid-cols-1;
    }
}

/* Animaciones */
@keyframes fadeIn {
    from { 
        opacity: 0; 
        transform: translateY(20px); 
    }
    to { 
        opacity: 1; 
        transform: translateY(0); 
    }
}

.welcome-card, .action-card, .info-card {
    animation: fadeIn 0.6s ease-out;
}

.action-card:nth-child(1) { animation-delay: 0.1s; }
.action-card:nth-child(2) { animation-delay: 0.2s; }
.action-card:nth-child(3) { animation-delay: 0.3s; }
.action-card:nth-child(4) { animation-delay: 0.4s; }

.info-card:nth-child(1) { animation-delay: 0.5s; }
.info-card:nth-child(2) { animation-delay: 0.6s; }
.info-card:nth-child(3) { animation-delay: 0.7s; }
</style>