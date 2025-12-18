<script setup>
import { ref, onMounted } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';
import Swal from 'sweetalert2';
import plantillamenudir from '@/Layouts/plantillamenudir.vue';

const page = usePage();
const estadisticas = ref(page.props.estadisticas || {
    ventasHoy: 0,
    ventasMes: 0,
    ingresosMes: 0,
    clientesActivos: 0,
    productosStock: 0,
    productosBajoStock: 0,
    proximasClases: 0,
    crecimientoVentas: 0,
    crecimientoIngresos: 0,
    ticketPromedio: 0,
    actividadReciente: [],
    alertas: [],
    productosMasVendidos: []
});

onMounted(() => {
    showWelcomeMessage();
});

const showWelcomeMessage = () => {
    const user = page.props.auth?.user;
    if (user) {
        Swal.fire({
            title: `¡Bienvenido de nuevo!`,
            text: 'Sistema de Gestión de Gimnasio',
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

const formatearMoneda = (monto) => {
    return `Bs. ${monto?.toLocaleString('es-BO', { minimumFractionDigits: 2, maximumFractionDigits: 2 }) || '0.00'}`;
};

const formatearPorcentaje = (valor) => {
    const simbolo = valor >= 0 ? '+' : '';
    return `${simbolo}${Math.abs(valor)}%`;
};

const getTrendColor = (valor) => {
    return valor >= 0 ? 'text-emerald-500' : 'text-rose-500';
};

const getTrendIcon = (valor) => {
    return valor >= 0 ? 'fa-arrow-up' : 'fa-arrow-down';
};
</script>

<template>
    <plantillamenudir :auth="$page.props.auth" />
    <AppLayout title="Dashboard - Encargado">
        <template #header>
            <div class="dashboard-header">
                <div class="header-content">
                    <div class="header-main">
                        <div class="header-icon-container">
                            <i class="fas fa-chart-line header-icon"></i>
                        </div>
                        <div class="header-text">
                            <h1 class="header-title">Dashboard del Encargado</h1>
                            <p class="header-subtitle">Métricas y estadísticas en tiempo real</p>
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
            <!-- Alertas del Sistema -->
            <div v-if="estadisticas.alertas && estadisticas.alertas.length > 0" class="alerts-section">
                <div class="alert-grid">
                    <div v-for="alerta in estadisticas.alertas" :key="alerta.titulo" 
                         :class="`alert-card alert-${alerta.prioridad}`">
                        <div class="alert-icon">
                            <i class="fas" :class="{
                                'fa-exclamation-triangle': alerta.prioridad === 'alta',
                                'fa-info-circle': alerta.prioridad === 'media',
                                'fa-bell': alerta.prioridad === 'baja'
                            }"></i>
                        </div>
                        <div class="alert-content">
                            <h4 class="alert-title">{{ alerta.titulo }}</h4>
                            <p class="alert-description">{{ alerta.descripcion }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Métricas Principales -->
            <div class="metrics-section">
                <div class="section-header">
                    <h2 class="section-title">Resumen General</h2>
                    <p class="section-description">Métricas clave del negocio</p>
                </div>
                
                <div class="metrics-grid">
                    <!-- Ventas Hoy -->
                    <div class="metric-card metric-sales">
                        <div class="metric-background">
                            <i class="fas fa-shopping-cart"></i>
                        </div>
                        <div class="metric-content">
                            <div class="metric-header">
                                <span class="metric-label">Ventas Hoy</span>
                                <div class="metric-trend" :class="getTrendColor(estadisticas.crecimientoVentas)">
                                    <i class="fas" :class="getTrendIcon(estadisticas.crecimientoVentas)"></i>
                                    {{ formatearPorcentaje(estadisticas.crecimientoVentas) }}
                                </div>
                            </div>
                            <div class="metric-value">{{ estadisticas.ventasHoy }}</div>
                            <div class="metric-comparison">
                                vs {{ estadisticas.ventasMesAnterior || 0 }} ayer
                            </div>
                        </div>
                    </div>

                    <!-- Ingresos del Mes -->
                    <div class="metric-card metric-revenue">
                        <div class="metric-background">
                            <i class="fas fa-money-bill-wave"></i>
                        </div>
                        <div class="metric-content">
                            <div class="metric-header">
                                <span class="metric-label">Ingresos del Mes</span>
                                <div class="metric-trend" :class="getTrendColor(estadisticas.crecimientoIngresos)">
                                    <i class="fas" :class="getTrendIcon(estadisticas.crecimientoIngresos)"></i>
                                    {{ formatearPorcentaje(estadisticas.crecimientoIngresos) }}
                                </div>
                            </div>
                            <div class="metric-value">{{ formatearMoneda(estadisticas.ingresosMes) }}</div>
                            <div class="metric-comparison">
                                vs {{ formatearMoneda(estadisticas.ingresosMesAnterior || 0) }} mes anterior
                            </div>
                        </div>
                    </div>

                    <!-- Clientes Activos -->
                    <div class="metric-card metric-clients">
                        <div class="metric-background">
                            <i class="fas fa-users"></i>
                        </div>
                        <div class="metric-content">
                            <div class="metric-header">
                                <span class="metric-label">Clientes Activos</span>
                                <div class="metric-trend text-emerald-500">
                                    <i class="fas fa-user-plus"></i>
                                    Activos
                                </div>
                            </div>
                            <div class="metric-value">{{ estadisticas.clientesActivos }}</div>
                            <div class="metric-comparison">
                                Base de clientes total
                            </div>
                        </div>
                    </div>

                    <!-- Productos en Stock -->
                    <div class="metric-card metric-inventory">
                        <div class="metric-background">
                            <i class="fas fa-boxes"></i>
                        </div>
                        <div class="metric-content">
                            <div class="metric-header">
                                <span class="metric-label">Inventario</span>
                                <div class="metric-trend" :class="estadisticas.productosBajoStock > 0 ? 'text-amber-500' : 'text-emerald-500'">
                                    <i class="fas" :class="estadisticas.productosBajoStock > 0 ? 'fa-exclamation-triangle' : 'fa-check-circle'"></i>
                                    {{ estadisticas.productosBajoStock > 0 ? 'Alerta' : 'Estable' }}
                                </div>
                            </div>
                            <div class="metric-value">{{ estadisticas.productosStock }}</div>
                            <div class="metric-comparison">
                                {{ estadisticas.productosBajoStock }} productos con stock bajo
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Métricas Detalladas y Actividad -->
            <div class="detailed-section">
                <div class="detailed-grid">
                    <!-- Métricas de Rendimiento -->
                    <div class="detail-card">
                        <div class="detail-header">
                            <div class="detail-icon performance">
                                <i class="fas fa-chart-bar"></i>
                            </div>
                            <h3 class="detail-title">Rendimiento de Ventas</h3>
                        </div>
                        <div class="detail-body">
                            <div class="detail-item">
                                <div class="detail-info">
                                    <span class="detail-label">Ventas del Mes</span>
                                    <span class="detail-period">Total acumulado</span>
                                </div>
                                <span class="detail-value highlight">{{ estadisticas.ventasMes }}</span>
                            </div>
                            <div class="detail-item">
                                <div class="detail-info">
                                    <span class="detail-label">Ticket Promedio</span>
                                    <span class="detail-period">Por transacción</span>
                                </div>
                                <span class="detail-value">{{ formatearMoneda(estadisticas.ticketPromedio) }}</span>
                            </div>
                            <div class="detail-item">
                                <div class="detail-info">
                                    <span class="detail-label">Crecimiento</span>
                                    <span class="detail-period">Vs. mes anterior</span>
                                </div>
                                <span class="detail-value" :class="getTrendColor(estadisticas.crecimientoVentas)">
                                    {{ formatearPorcentaje(estadisticas.crecimientoVentas) }}
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- Estado del Inventario -->
                    <div class="detail-card">
                        <div class="detail-header">
                            <div class="detail-icon inventory">
                                <i class="fas fa-warehouse"></i>
                            </div>
                            <h3 class="detail-title">Estado del Inventario</h3>
                        </div>
                        <div class="detail-body">
                            <div class="detail-item">
                                <div class="detail-info">
                                    <span class="detail-label">Stock Total</span>
                                    <span class="detail-period">Productos disponibles</span>
                                </div>
                                <span class="detail-value">{{ estadisticas.productosStock }}</span>
                            </div>
                            <div class="detail-item">
                                <div class="detail-info">
                                    <span class="detail-label">Bajo Stock</span>
                                    <span class="detail-period">Necesitan reposición</span>
                                </div>
                                <span class="detail-value" :class="estadisticas.productosBajoStock > 0 ? 'text-amber-500' : ''">
                                    {{ estadisticas.productosBajoStock }}
                                </span>
                            </div>
                            <div class="detail-item">
                                <div class="detail-info">
                                    <span class="detail-label">Próximas Clases</span>
                                    <span class="detail-period">Programadas</span>
                                </div>
                                <span class="detail-value">{{ estadisticas.proximasClases }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- Productos Más Vendidos -->
                    <div class="detail-card">
                        <div class="detail-header">
                            <div class="detail-icon products">
                                <i class="fas fa-star"></i>
                            </div>
                            <h3 class="detail-title">Productos Populares</h3>
                        </div>
                        <div class="detail-body">
                            <div v-if="estadisticas.productosMasVendidos && estadisticas.productosMasVendidos.length > 0" 
                                 class="products-list">
                                <div v-for="(producto, index) in estadisticas.productosMasVendidos.slice(0, 3)" 
                                     :key="producto.nombre" 
                                     class="product-item">
                                    <div class="product-rank">
                                        <span class="rank-number">#{{ index + 1 }}</span>
                                    </div>
                                    <div class="product-info">
                                        <span class="product-name">{{ producto.nombre }}</span>
                                        <span class="product-stats">
                                            {{ producto.vendidos }} vendidos • Stock: {{ producto.stock }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <div v-else class="empty-state">
                                <i class="fas fa-chart-bar text-gray-400 text-2xl mb-2"></i>
                                <p class="empty-text">No hay datos de productos</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Actividad Reciente -->
            <div class="activity-section">
                <div class="activity-grid">
                    <!-- Actividad Reciente -->
                    <div class="activity-card">
                        <div class="activity-header">
                            <h3 class="activity-title">
                                <i class="fas fa-history mr-2"></i>
                                Actividad Reciente
                            </h3>
                            <div class="activity-badge">
                                <span class="badge-live">
                                    <i class="fas fa-circle animate-pulse"></i>
                                    Actualizado
                                </span>
                            </div>
                        </div>
                        <div class="activity-body">
                            <div v-if="estadisticas.actividadReciente && estadisticas.actividadReciente.length > 0" 
                                 class="activity-list">
                                <div v-for="actividad in estadisticas.actividadReciente" 
                                     :key="actividad.fecha" 
                                     class="activity-item">
                                    <div class="activity-icon-container">
                                        <i class="fas fa-shopping-cart activity-icon"></i>
                                    </div>
                                    <div class="activity-content">
                                        <p class="activity-description">{{ actividad.descripcion }}</p>
                                        <div class="activity-meta">
                                            <span class="activity-amount">{{ formatearMoneda(actividad.monto) }}</span>
                                            <span class="activity-time">{{ actividad.fecha }}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div v-else class="empty-state">
                                <i class="fas fa-clock text-gray-400 text-2xl mb-2"></i>
                                <p class="empty-text">No hay actividad reciente</p>
                            </div>
                        </div>
                    </div>

                    <!-- Acciones Rápidas -->
                    <div class="actions-card">
                        <div class="actions-header">
                            <h3 class="actions-title">
                                <i class="fas fa-bolt mr-2"></i>
                                Acciones Rápidas
                            </h3>
                        </div>
                        <div class="actions-body">
                            <Link :href="route('ventas.index')" class="action-button primary">
                                <div class="action-icon">
                                    <i class="fas fa-cash-register"></i>
                                </div>
                                <div class="action-content">
                                    <span class="action-title">Nueva Venta</span>
                                    <span class="action-description">Registrar transacción</span>
                                </div>
                                <i class="fas fa-chevron-right action-arrow"></i>
                            </Link>

                            <Link :href="route('cliente.index')" class="action-button secondary">
                                <div class="action-icon">
                                    <i class="fas fa-user-plus"></i>
                                </div>
                                <div class="action-content">
                                    <span class="action-title">Agregar Cliente</span>
                                    <span class="action-description">Nuevo miembro</span>
                                </div>
                                <i class="fas fa-chevron-right action-arrow"></i>
                            </Link>

                            <Link :href="route('producto.index')" class="action-button tertiary">
                                <div class="action-icon">
                                    <i class="fas fa-box"></i>
                                </div>
                                <div class="action-content">
                                    <span class="action-title">Gestionar Inventario</span>
                                    <span class="action-description">Productos y stock</span>
                                </div>
                                <i class="fas fa-chevron-right action-arrow"></i>
                            </Link>
                        </div>
                    </div>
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
    @apply w-12 h-12 bg-gradient-to-br from-blue-500 to-purple-600 rounded-xl flex items-center justify-center shadow-lg;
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

/* Alertas */
.alerts-section {
    @apply mb-8;
}

.alert-grid {
    @apply grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4;
}

.alert-card {
    @apply rounded-xl p-4 border-l-4 backdrop-blur-sm bg-white/80 shadow-sm;
}

.alert-alta {
    @apply border-l-rose-500 bg-rose-50/80;
}

.alert-media {
    @apply border-l-amber-500 bg-amber-50/80;
}

.alert-baja {
    @apply border-l-blue-500 bg-blue-50/80;
}

.alert-icon {
    @apply text-lg mb-2;
}

.alert-alta .alert-icon {
    @apply text-rose-500;
}

.alert-media .alert-icon {
    @apply text-amber-500;
}

.alert-baja .alert-icon {
    @apply text-blue-500;
}

.alert-title {
    @apply font-semibold text-slate-800 text-sm;
}

.alert-description {
    @apply text-slate-600 text-xs mt-1;
}

/* Sección de Métricas */
.section-header {
    @apply mb-6;
}

.section-title {
    @apply text-2xl font-bold text-slate-800;
}

.section-description {
    @apply text-slate-600 mt-1;
}

.metrics-grid {
    @apply grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6;
}

.metric-card {
    @apply relative rounded-2xl p-6 shadow-lg overflow-hidden backdrop-blur-sm bg-white/90 border border-white/20;
}

.metric-background {
    @apply absolute top-0 right-0 w-24 h-24 opacity-5 transform translate-x-6 -translate-y-6;
}

.metric-background i {
    @apply text-6xl;
}

.metric-sales {
    @apply bg-gradient-to-br from-blue-50 to-indigo-100 border-blue-200;
}

.metric-sales .metric-background {
    @apply text-blue-500;
}

.metric-revenue {
    @apply bg-gradient-to-br from-emerald-50 to-green-100 border-emerald-200;
}

.metric-revenue .metric-background {
    @apply text-emerald-500;
}

.metric-clients {
    @apply bg-gradient-to-br from-purple-50 to-violet-100 border-purple-200;
}

.metric-clients .metric-background {
    @apply text-purple-500;
}

.metric-inventory {
    @apply bg-gradient-to-br from-amber-50 to-orange-100 border-amber-200;
}

.metric-inventory .metric-background {
    @apply text-amber-500;
}

.metric-content {
    @apply relative z-10;
}

.metric-header {
    @apply flex justify-between items-start mb-4;
}

.metric-label {
    @apply text-slate-600 text-sm font-medium uppercase tracking-wide;
}

.metric-trend {
    @apply text-xs font-semibold flex items-center space-x-1;
}

.metric-value {
    @apply text-3xl font-bold text-slate-800 mb-2;
}

.metric-comparison {
    @apply text-slate-500 text-sm;
}

/* Sección Detallada */
.detailed-section {
    @apply mt-8;
}

.detailed-grid {
    @apply grid grid-cols-1 lg:grid-cols-3 gap-6;
}

.detail-card {
    @apply bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden;
}

.detail-header {
    @apply bg-gradient-to-r from-slate-50 to-slate-100 px-6 py-4 border-b border-slate-200 flex items-center space-x-3;
}

.detail-icon {
    @apply w-10 h-10 rounded-lg flex items-center justify-center text-white;
}

.detail-icon.performance {
    @apply bg-gradient-to-br from-blue-500 to-blue-600;
}

.detail-icon.inventory {
    @apply bg-gradient-to-br from-emerald-500 to-emerald-600;
}

.detail-icon.products {
    @apply bg-gradient-to-br from-purple-500 to-purple-600;
}

.detail-title {
    @apply text-lg font-semibold text-slate-800;
}

.detail-body {
    @apply p-6 space-y-4;
}

.detail-item {
    @apply flex justify-between items-center py-2;
}

.detail-info {
    @apply flex flex-col;
}

.detail-label {
    @apply text-slate-700 font-medium text-sm;
}

.detail-period {
    @apply text-slate-500 text-xs;
}

.detail-value {
    @apply font-semibold text-slate-800;
}

.detail-value.highlight {
    @apply text-blue-600;
}

/* Lista de Productos */
.products-list {
    @apply space-y-3;
}

.product-item {
    @apply flex items-center space-x-3 p-3 rounded-lg bg-slate-50 hover:bg-slate-100 transition-colors;
}

.product-rank {
    @apply w-8 h-8 bg-slate-200 rounded-full flex items-center justify-center;
}

.rank-number {
    @apply text-slate-700 font-bold text-sm;
}

.product-info {
    @apply flex-1;
}

.product-name {
    @apply text-slate-800 font-medium text-sm block;
}

.product-stats {
    @apply text-slate-500 text-xs;
}

/* Sección de Actividad */
.activity-section {
    @apply mt-8;
}

.activity-grid {
    @apply grid grid-cols-1 lg:grid-cols-2 gap-6;
}

.activity-card, .actions-card {
    @apply bg-white rounded-2xl shadow-sm border border-slate-200;
}

.activity-header, .actions-header {
    @apply px-6 py-4 border-b border-slate-200 flex justify-between items-center;
}

.activity-title, .actions-title {
    @apply text-lg font-semibold text-slate-800 flex items-center;
}

.badge-live {
    @apply bg-emerald-100 text-emerald-700 px-2 py-1 rounded-full text-xs font-medium flex items-center space-x-1;
}

.activity-body, .actions-body {
    @apply p-6;
}

.activity-list {
    @apply space-y-4;
}

.activity-item {
    @apply flex items-start space-x-4 p-3 rounded-lg hover:bg-slate-50 transition-colors;
}

.activity-icon-container {
    @apply w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center flex-shrink-0;
}

.activity-icon {
    @apply text-blue-600 text-sm;
}

.activity-content {
    @apply flex-1;
}

.activity-description {
    @apply text-slate-800 text-sm;
}

.activity-meta {
    @apply flex justify-between items-center mt-1;
}

.activity-amount {
    @apply text-slate-600 text-xs font-medium;
}

.activity-time {
    @apply text-slate-500 text-xs;
}

/* Botones de Acción */
.actions-body {
    @apply space-y-3;
}

.action-button {
    @apply flex items-center space-x-4 p-4 rounded-xl border transition-all duration-200 hover:shadow-md hover:transform hover:scale-[1.02];
}

.action-button.primary {
    @apply bg-blue-50 border-blue-200 hover:bg-blue-100;
}

.action-button.secondary {
    @apply bg-emerald-50 border-emerald-200 hover:bg-emerald-100;
}

.action-button.tertiary {
    @apply bg-purple-50 border-purple-200 hover:bg-purple-100;
}

.action-icon {
    @apply w-12 h-12 rounded-lg flex items-center justify-center text-white flex-shrink-0;
}

.action-button.primary .action-icon {
    @apply bg-gradient-to-br from-blue-500 to-blue-600;
}

.action-button.secondary .action-icon {
    @apply bg-gradient-to-br from-emerald-500 to-emerald-600;
}

.action-button.tertiary .action-icon {
    @apply bg-gradient-to-br from-purple-500 to-purple-600;
}

.action-content {
    @apply flex-1;
}

.action-title {
    @apply text-slate-800 font-semibold text-sm block;
}

.action-description {
    @apply text-slate-600 text-xs;
}

.action-arrow {
    @apply text-slate-400;
}

/* Estados Vacíos */
.empty-state {
    @apply flex flex-col items-center justify-center py-8 text-center;
}

.empty-text {
    @apply text-slate-500 text-sm;
}

/* Responsive */
@media (max-width: 768px) {
    .header-content {
        @apply flex-col space-y-4 items-start;
    }
    
    .metrics-grid {
        @apply grid-cols-1;
    }
    
    .detailed-grid {
        @apply grid-cols-1;
    }
    
    .activity-grid {
        @apply grid-cols-1;
    }
}

/* Animaciones */
@keyframes fadeIn {
    from { opacity: 0; transform: translateY(10px); }
    to { opacity: 1; transform: translateY(0); }
}

.metric-card, .detail-card, .activity-card, .actions-card {
    animation: fadeIn 0.5s ease-out;
}

.metric-card:nth-child(1) { animation-delay: 0.1s; }
.metric-card:nth-child(2) { animation-delay: 0.2s; }
.metric-card:nth-child(3) { animation-delay: 0.3s; }
.metric-card:nth-child(4) { animation-delay: 0.4s; }
</style>