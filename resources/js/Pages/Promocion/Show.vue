<script setup>
import { Head, Link, usePage } from '@inertiajs/vue3';
import Swal from 'sweetalert2';
import plantillamenudir from '@/Layouts/plantillamenudir.vue';
import { ref, onMounted, watch } from 'vue';

const props = defineProps({
    promocion: Object
});

const page = usePage();


onMounted(() => {
    showFlashMessages();
});

const showFlashMessages = () => {
    const flash = page.props.flash;
    
    if (flash.success) {
        Swal.fire({
            icon: 'success',
            title: '¡Éxito!',
            text: flash.success,
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 3000,
            timerProgressBar: true,
            background: '#f0f9ff',
            iconColor: '#10b981',
            color: '#065f46'
        });
        page.props.flash.success = null;
    }

    if (flash.error) {
        Swal.fire({
            icon: 'error',
            title: 'Error',
            text: flash.error,
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 5000,
            timerProgressBar: true,
            background: '#fef2f2',
            iconColor: '#ef4444',
            color: '#7f1d1d'
        });
        page.props.flash.error = null;
    }
};


watch(() => page.props.flash, (newFlash) => {
    if (newFlash.success || newFlash.error) {
        showFlashMessages();
    }
}, { deep: true });


const formatCurrency = (amount) => {
    return `Bs. ${parseFloat(amount).toFixed(2)}`;
};


const ahorroTotal = ref(0);
const totalSinDescuento = ref(0);


watch(() => props.promocion, (newPromocion) => {
    if (newPromocion && newPromocion.servicios) {
        totalSinDescuento.value = newPromocion.servicios.reduce((total, servicio) => {
            return total + (servicio.precioPromo / (1 - (newPromocion.porcentajeDescuento / 100)));
        }, 0);
        
        ahorroTotal.value = totalSinDescuento.value - newPromocion.precioTotal;
    }
}, { immediate: true });
</script>

<template>
    <plantillamenudir />
    <AppLayout title="Detalles de Promoción">
        <Head title="Detalles de Promoción" />
        
        <template #header>
            <div class="flex justify-between items-center">
                <div>
                    <h1 class="page-title">
                        <i class="fas fa-tag icon-sm"></i>
                        Detalles de Promoción
                    </h1>
                    <p class="page-subtitle">Información completa de la promoción registrada</p>
                </div>
            </div>
        </template>

        <div class="container">
            <!-- Tarjeta de Información Principal -->
            <div class="card">
                <!-- Header de la tarjeta -->
                <div class="card-header">
                    <div class="flex items-center justify-between">
                        <h3 class="card-title">
                            <i class="fas fa-percentage icon-sm"></i>
                            PROMOCIÓN #{{ promocion.codPromocion }}
                        </h3>
                        <span :class="promocion.activo ? 'badge-success' : 'badge-danger'">
                            {{ promocion.activo ? 'ACTIVA' : 'INACTIVA' }}
                        </span>
                    </div>
                </div>

                <!-- Cuerpo de la tarjeta -->
                <div class="card-body">
                    <!-- Información General -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                        <!-- Información de la Promoción -->
                        <div>
                            <h4 class="section-title">
                                <i class="fas fa-info-circle icon-sm"></i>
                                INFORMACIÓN DE LA PROMOCIÓN
                            </h4>
                            <div class="info-grid">
                                <div class="info-item">
                                    <span class="info-label">Código:</span>
                                    <span class="info-value badge-secondary">#{{ promocion.codPromocion }}</span>
                                </div>
                                <div class="info-item">
                                    <span class="info-label">Nombre:</span>
                                    <span class="info-value font-semibold">{{ promocion.nombre }}</span>
                                </div>
                                <div class="info-item">
                                    <span class="info-label">Duración:</span>
                                    <span class="info-value badge-primary">
                                        {{ promocion.duracionFormateada }}
                                    </span>
                                </div>
                                <div class="info-item">
                                    <span class="info-label">Descuento:</span>
                                    <span class="info-value text-green-600 font-bold">
                                        {{ promocion.descuentoFormateado }}
                                    </span>
                                </div>
                            </div>
                        </div>

                        <!-- Información de Precios -->
                        <div>
                            <h4 class="section-title">
                                <i class="fas fa-dollar-sign icon-sm"></i>
                                INFORMACIÓN DE PRECIOS
                            </h4>
                            <div class="info-grid">
                                <div class="info-item">
                                    <span class="info-label">Precio Original:</span>
                                    <span class="info-value text-gray-500 line-through">
                                        {{ formatCurrency(totalSinDescuento) }}
                                    </span>
                                </div>
                                <div class="info-item">
                                    <span class="info-label">Precio Promocional:</span>
                                    <span class="info-value text-green-600 font-bold text-lg">
                                        {{ formatCurrency(promocion.precioTotal) }}
                                    </span>
                                </div>
                                <div class="info-item">
                                    <span class="info-label">Ahorro Total:</span>
                                    <span class="info-value text-blue-600 font-semibold">
                                        {{ formatCurrency(ahorroTotal) }}
                                    </span>
                                </div>
                                <div class="info-item">
                                    <span class="info-label">Estado:</span>
                                    <span :class="promocion.activo ? 'badge-success' : 'badge-danger'">
                                        {{ promocion.activo ? 'Disponible' : 'No Disponible' }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Descripción -->
                    <div class="mb-6">
                        <h4 class="section-title">
                            <i class="fas fa-align-left icon-sm"></i>
                            DESCRIPCIÓN
                        </h4>
                        <div class="description-box">
                            <p class="text-gray-700 leading-relaxed">{{ promocion.descripcion }}</p>
                        </div>
                    </div>

                    <!-- Servicios Incluidos -->
                    <div>
                        <h4 class="section-title">
                            <i class="fas fa-dumbbell icon-sm"></i>
                            SERVICIOS INCLUIDOS
                            <span class="badge ml-2">{{ promocion.servicios.length }}</span>
                        </h4>

                        <!-- Tabla de Servicios -->
                        <div class="table-container">
                            <table class="table">
                                <thead class="table-header">
                                    <tr>
                                        <th class="table-cell">
                                            <div class="flex items-center gap-1">
                                                <i class="fas fa-dumbbell icon-sm"></i>
                                                SERVICIO
                                            </div>
                                        </th>
                                        <th class="table-cell text-right">
                                            <div class="flex items-center gap-1 justify-end">
                                                <i class="fas fa-money-bill-wave icon-sm"></i>
                                                PRECIO ORIGINAL
                                            </div>
                                        </th>
                                        <th class="table-cell text-right">
                                            <div class="flex items-center gap-1 justify-end">
                                                <i class="fas fa-tag icon-sm"></i>
                                                PRECIO PROMOCIONAL
                                            </div>
                                        </th>
                                        <th class="table-cell text-right">
                                            <div class="flex items-center gap-1 justify-end">
                                                <i class="fas fa-piggy-bank icon-sm"></i>
                                                AHORRO
                                            </div>
                                        </th>
                                    </tr>
                                </thead>
                                <tbody class="table-body">
                                    <tr 
                                        v-for="(servicio, index) in promocion.servicios" 
                                        :key="index"
                                        class="table-row"
                                    >
                                        <td class="table-cell">
                                            <div class="flex items-center gap-3">
                                                <div class="icon-container bg-blue-500">
                                                    <i class="fas fa-dumbbell text-white text-xs"></i>
                                                </div>
                                                <div>
                                                    <div class="table-cell-title">{{ servicio.nombre }}</div>
                                                    <div class="table-cell-subtitle">Código: {{ servicio.codServicio }}</div>
                                                    <div v-if="servicio.descripcion" class="table-cell-description">
                                                        {{ servicio.descripcion }}
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="table-cell text-right">
                                            <div class="table-cell-title text-gray-500 line-through">
                                                {{ formatCurrency(servicio.precioPromo / (1 - (promocion.porcentajeDescuento / 100))) }}
                                            </div>
                                        </td>
                                        <td class="table-cell text-right">
                                            <div class="table-cell-title text-green-600 font-semibold">
                                                {{ formatCurrency(servicio.precioPromo) }}
                                            </div>
                                        </td>
                                        <td class="table-cell text-right">
                                            <div class="table-cell-title text-blue-600">
                                                {{ formatCurrency((servicio.precioPromo / (1 - (promocion.porcentajeDescuento / 100))) - servicio.precioPromo) }}
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                                <tfoot class="table-header">
                                    <tr>
                                        <td class="table-cell text-right">
                                            <div class="table-cell-title font-bold">TOTALES:</div>
                                        </td>
                                        <td class="table-cell text-right">
                                            <div class="table-cell-title text-gray-500 line-through">
                                                {{ formatCurrency(totalSinDescuento) }}
                                            </div>
                                        </td>
                                        <td class="table-cell text-right">
                                            <div class="table-cell-title text-green-600 font-bold text-lg">
                                                {{ formatCurrency(promocion.precioTotal) }}
                                            </div>
                                        </td>
                                        <td class="table-cell text-right">
                                            <div class="table-cell-title text-blue-600 font-semibold">
                                                {{ formatCurrency(ahorroTotal) }}
                                            </div>
                                        </td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>

                    <!-- Resumen Estadístico -->
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mt-6">
                        <div class="stat-card">
                            <div class="stat-icon bg-orange-500">
                                <i class="fas fa-tag text-white text-sm"></i>
                            </div>
                            <div class="stat-content">
                                <div class="stat-number">{{ promocion.descuentoFormateado }}</div>
                                <div class="stat-label">Descuento</div>
                            </div>
                        </div>

                        <div class="stat-card">
                            <div class="stat-icon bg-blue-500">
                                <i class="fas fa-dumbbell text-white text-sm"></i>
                            </div>
                            <div class="stat-content">
                                <div class="stat-number">{{ promocion.servicios.length }}</div>
                                <div class="stat-label">Servicios Incluidos</div>
                            </div>
                        </div>

                        <div class="stat-card">
                            <div class="stat-icon bg-green-500">
                                <i class="fas fa-clock text-white text-sm"></i>
                            </div>
                            <div class="stat-content">
                                <div class="stat-number">{{ promocion.duracionMeses }}</div>
                                <div class="stat-label">Meses de Duración</div>
                            </div>
                        </div>

                        <div class="stat-card">
                            <div class="stat-icon bg-purple-500">
                                <i class="fas fa-piggy-bank text-white text-sm"></i>
                            </div>
                            <div class="stat-content">
                                <div class="stat-number">{{ formatCurrency(ahorroTotal) }}</div>
                                <div class="stat-label">Ahorro Total</div>
                            </div>
                        </div>
                    </div>

                    <!-- Información Adicional -->
                    <div class="info-panel mt-6">
                        <div class="flex items-start space-x-2">
                            <i class="fas fa-info-circle info-icon"></i>
                            <div>
                                <h4 class="info-title">Beneficios de esta Promoción</h4>
                                <ul class="info-list">
                                    <li class="flex items-center space-x-1">
                                        <i class="fas fa-check info-check"></i>
                                        <span>Acceso a todos los servicios incluidos por un período de {{ promocion.duracionFormateada.toLowerCase() }}</span>
                                    </li>
                                    <li class="flex items-center space-x-1">
                                        <i class="fas fa-check info-check"></i>
                                        <span>Ahorro garantizado de {{ promocion.descuentoFormateado }} en comparación con precios individuales</span>
                                    </li>
                                    <li class="flex items-center space-x-1">
                                        <i class="fas fa-check info-check"></i>
                                        <span>Flexibilidad para usar los servicios según necesidades del cliente</span>
                                    </li>
                                    <li class="flex items-center space-x-1">
                                        <i class="fas fa-check info-check"></i>
                                        <span>Perfecta para quienes buscan una experiencia completa en el gimnasio</span>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Footer de la tarjeta -->
                <div class="card-footer">
                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                        <div class="pagination-info">
                            <i class="fas fa-info-circle mr-1"></i>
                            Promoción {{ promocion.activo ? 'disponible' : 'no disponible' }} para clientes
                        </div>
                        <div class="flex items-center gap-1">
                            <Link 
                                :href="route('promocion.index')" 
                                class="btn-action btn-secondary"
                            >
                                <i class="fas fa-arrow-left text-xs"></i>
                                VOLVER A LISTA
                            </Link>
                            <Link 
                                v-if="promocion.activo"
                                :href="route('promocion.edit', promocion.codPromocion)" 
                                class="btn-action btn-edit"
                            >
                                <i class="fas fa-edit text-xs"></i>
                                EDITAR
                            </Link>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>

<style scoped>
.section-title {
    @apply text-lg font-semibold text-gray-900 mb-4 flex items-center;
}

.info-grid {
    @apply space-y-3;
}

.info-item {
    @apply flex justify-between items-center py-2 border-b border-gray-100;
}

.info-label {
    @apply text-sm font-medium text-gray-600;
}

.info-value {
    @apply text-sm text-gray-900;
}

.badge-primary {
    @apply bg-blue-100 text-blue-800 px-2 py-1 rounded-full text-xs font-medium;
}

.badge-success {
    @apply bg-green-100 text-green-800 px-2 py-1 rounded-full text-xs font-medium;
}

.badge-danger {
    @apply bg-red-100 text-red-800 px-2 py-1 rounded-full text-xs font-medium;
}

.badge-secondary {
    @apply bg-gray-100 text-gray-800 px-2 py-1 rounded-full text-xs font-medium;
}

.stat-card {
    @apply bg-gray-50 rounded-lg p-4 flex items-center space-x-4 border border-gray-200;
}

.stat-icon {
    @apply w-10 h-10 rounded-lg flex items-center justify-center;
}

.stat-content {
    @apply flex-1;
}

.stat-number {
    @apply text-xl font-bold text-gray-900;
}

.stat-label {
    @apply text-sm text-gray-600;
}

.info-panel {
    @apply bg-blue-50 border border-blue-200 rounded-lg p-4;
}

.info-icon {
    @apply text-blue-500 mt-1;
}

.info-title {
    @apply text-blue-800 font-semibold mb-2;
}

.info-list {
    @apply space-y-2;
}

.info-check {
    @apply text-green-500 text-xs;
}

.description-box {
    @apply bg-gray-50 border border-gray-200 rounded-lg p-4;
}

.btn-action {
    @apply inline-flex items-center px-4 py-2 text-sm font-medium rounded-md transition-colors;
}

.btn-edit {
    @apply bg-blue-100 text-blue-700 hover:bg-blue-200;
}

.btn-secondary {
    @apply bg-gray-100 text-gray-700 hover:bg-gray-200;
}

.icon-container {
    @apply w-8 h-8 rounded-lg flex items-center justify-center flex-shrink-0;
}

.table-cell-title {
    @apply text-sm font-medium text-gray-900;
}

.table-cell-subtitle {
    @apply text-xs text-gray-500;
}

.table-cell-description {
    @apply text-xs text-gray-600 mt-1;
}
</style>