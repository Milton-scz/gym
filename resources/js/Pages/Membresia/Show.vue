<script setup>
import { Head, Link, usePage } from '@inertiajs/vue3';
import Swal from 'sweetalert2';
import plantillamenudir from '@/Layouts/plantillamenudir.vue';
import { ref, onMounted, watch, computed } from 'vue';

const props = defineProps({
    membresia: Object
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

// Formatear moneda
const formatCurrency = (amount) => {
    return `Bs. ${parseFloat(amount).toFixed(2)}`;
};

// Formatear fecha corregido
const formatDate = (dateString) => {
    if (!dateString) return 'N/A';
    try {
        const date = new Date(dateString);
        const localDate = new Date(date.getTime() - (date.getTimezoneOffset() * 60000));
        return localDate.toLocaleDateString('es-ES', {
            year: 'numeric',
            month: '2-digit',
            day: '2-digit'
        });
    } catch (error) {
        if (typeof dateString === 'string') {
            const [year, month, day] = dateString.split('T')[0].split('-');
            if (year && month && day) {
                return `${day.padStart(2, '0')}/${month.padStart(2, '0')}/${year}`;
            }
        }
        return 'Fecha inválida';
    }
};

// Computed properties para los detalles
const serviciosDetalles = computed(() => {
    if (!props.membresia.detalle_membresias || props.membresia.detalle_membresias.length === 0) {
        return [];
    }
    
    return props.membresia.detalle_membresias.map(detalle => ({
        nombre: detalle.servicio?.nombre || 'Servicio no disponible',
        tipo: detalle.tipo,
        cantidad: detalle.cantidad,
        subTotal: detalle.sub_total,
        fechaInicio: detalle.fecha_inicio,
        fechaFin: detalle.fecha_fin,
        codServicio: detalle.servicio?.codServicio
    }));
});

const promocionesDetalles = computed(() => {
    if (!props.membresia.detalle_membresia_promos || props.membresia.detalle_membresia_promos.length === 0) {
        return [];
    }
    
    return props.membresia.detalle_membresia_promos.map(detalle => ({
        nombre: detalle.promocion?.nombre || 'Promoción no disponible',
        subTotal: detalle.sub_total,
        fechaInicio: detalle.fecha_inicio,
        fechaFin: detalle.fecha_fin,
        porcentajeDescuento: detalle.promocion?.porcentaje_descuento,
        precioTotal: detalle.promocion?.precio_total,
        codPromocion: detalle.promocion?.codPromocion
    }));
});

// Información del pago
const infoPago = computed(() => {
    if (!props.membresia.pago) return { estado: 'No registrado', color: 'gray', badgeClass: 'badge-secondary' };
    
    const pagado = props.membresia.pago.pagado;
    return {
        estado: pagado ? 'Pagado' : 'Pendiente',
        color: pagado ? 'green' : 'orange',
        badgeClass: pagado ? 'badge-success' : 'badge-warning',
        fecha: props.membresia.pago.fecha_pago,
        metodo: props.membresia.pago.metodo_pago,
        monto: props.membresia.pago.monto
    };
});

// Información del cliente
const clienteInfo = computed(() => {
    if (!props.membresia.usuarios || props.membresia.usuarios.length === 0) {
        return null;
    }
    
    const cliente = props.membresia.usuarios[0]; // Asumiendo un solo cliente por membresía
    return {
        nombre: `${cliente.nombre} ${cliente.apellidoPaterno} ${cliente.apellidoMaterno || ''}`.trim(),
        email: cliente.email,
        codigo: cliente.codigo
    };
});

// Totales
const totalServicios = computed(() => serviciosDetalles.value.reduce((sum, servicio) => sum + parseFloat(servicio.subTotal), 0));
const totalPromociones = computed(() => promocionesDetalles.value.reduce((sum, promocion) => sum + parseFloat(promocion.subTotal), 0));
const totalItems = computed(() => serviciosDetalles.value.length + promocionesDetalles.value.length);
</script>

<template>
    <plantillamenudir />
    <AppLayout title="Detalles de Membresía">
        <Head title="Detalles de Membresía" />
        
        <template #header>
            <div class="flex justify-between items-center">
                <div>
                    <h1 class="page-title">
                        <i class="fas fa-id-card icon-sm"></i>
                        Detalles de Membresía
                    </h1>
                    <p class="page-subtitle">Información completa de la membresía registrada</p>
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
                            <i class="fas fa-id-card-alt icon-sm"></i>
                            MEMBRESÍA #{{ membresia.codMembresia }}
                        </h3>
                        <span :class="infoPago.badgeClass">
                            {{ infoPago.estado }}
                        </span>
                    </div>
                </div>

                <!-- Cuerpo de la tarjeta -->
                <div class="card-body">
                    <!-- Información General -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                        <!-- Información de la Membresía -->
                        <div>
                            <h4 class="section-title">
                                <i class="fas fa-info-circle icon-sm"></i>
                                INFORMACIÓN DE LA MEMBRESÍA
                            </h4>
                            <div class="info-grid">
                                <div class="info-item">
                                    <span class="info-label">Código:</span>
                                    <span class="info-value badge-secondary">#{{ membresia.codMembresia }}</span>
                                </div>
                                <div class="info-item">
                                    <span class="info-label">Descripción:</span>
                                    <span class="info-value font-semibold">{{ membresia.descripcion }}</span>
                                </div>
                                <div class="info-item">
                                    <span class="info-label">Fecha Registro:</span>
                                    <span class="info-value badge-primary">
                                        {{ formatDate(membresia.fechaRegistro) }}
                                    </span>
                                </div>
                                <div class="info-item">
                                    <span class="info-label">Total Items:</span>
                                    <span class="info-value text-blue-600 font-bold">
                                        {{ totalItems }}
                                    </span>
                                </div>
                            </div>
                        </div>

                        <!-- Información de Precios y Pago -->
                        <div>
                            <h4 class="section-title">
                                <i class="fas fa-dollar-sign icon-sm"></i>
                                INFORMACIÓN FINANCIERA
                            </h4>
                            <div class="info-grid">
                                <div class="info-item">
                                    <span class="info-label">Total Servicios:</span>
                                    <span class="info-value">
                                        {{ formatCurrency(totalServicios) }}
                                    </span>
                                </div>
                                <div class="info-item">
                                    <span class="info-label">Total Promociones:</span>
                                    <span class="info-value">
                                        {{ formatCurrency(totalPromociones) }}
                                    </span>
                                </div>
                                <div class="info-item">
                                    <span class="info-label">Costo Total:</span>
                                    <span class="info-value text-green-600 font-bold text-lg">
                                        {{ formatCurrency(membresia.costoTotal) }}
                                    </span>
                                </div>
                                <div class="info-item">
                                    <span class="info-label">Estado Pago:</span>
                                    <span :class="infoPago.badgeClass">
                                        {{ infoPago.estado }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Información del Cliente -->
                    <div class="mb-6" v-if="clienteInfo">
                        <h4 class="section-title">
                            <i class="fas fa-user icon-sm"></i>
                            INFORMACIÓN DEL CLIENTE
                        </h4>
                        <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                <div>
                                    <span class="info-label">Nombre:</span>
                                    <span class="info-value font-semibold block">{{ clienteInfo.nombre }}</span>
                                </div>
                                <div>
                                    <span class="info-label">Email:</span>
                                    <span class="info-value block">{{ clienteInfo.email }}</span>
                                </div>
                                <div>
                                    <span class="info-label">Código:</span>
                                    <span class="info-value badge-secondary">{{ clienteInfo.codigo }}</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Información del Pago -->
                    <div class="mb-6" v-if="infoPago.fecha">
                        <h4 class="section-title">
                            <i class="fas fa-credit-card icon-sm"></i>
                            INFORMACIÓN DEL PAGO
                        </h4>
                        <div class="bg-green-50 border border-green-200 rounded-lg p-4">
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                <div>
                                    <span class="info-label">Método:</span>
                                    <span class="info-value font-semibold block">{{ infoPago.metodo }}</span>
                                </div>
                                <div>
                                    <span class="info-label">Fecha Pago:</span>
                                    <span class="info-value block">{{ formatDate(infoPago.fecha) }}</span>
                                </div>
                                <div>
                                    <span class="info-label">Monto:</span>
                                    <span class="info-value text-green-600 font-bold block">{{ formatCurrency(infoPago.monto) }}</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Servicios Incluidos -->
                    <div v-if="serviciosDetalles.length > 0" class="mb-6">
                        <h4 class="section-title">
                            <i class="fas fa-dumbbell icon-sm"></i>
                            SERVICIOS INCLUIDOS
                            <span class="badge ml-2">{{ serviciosDetalles.length }}</span>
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
                                        <th class="table-cell">
                                            <div class="flex items-center gap-1">
                                                <i class="fas fa-calendar icon-sm"></i>
                                                TIPO
                                            </div>
                                        </th>
                                        <th class="table-cell">
                                            <div class="flex items-center gap-1">
                                                <i class="fas fa-hashtag icon-sm"></i>
                                                CANTIDAD
                                            </div>
                                        </th>
                                        <th class="table-cell">
                                            <div class="flex items-center gap-1">
                                                <i class="fas fa-calendar-alt icon-sm"></i>
                                                FECHA INICIO
                                            </div>
                                        </th>
                                        <th class="table-cell">
                                            <div class="flex items-center gap-1">
                                                <i class="fas fa-calendar-times icon-sm"></i>
                                                FECHA FIN
                                            </div>
                                        </th>
                                        <th class="table-cell text-right">
                                            <div class="flex items-center gap-1 justify-end">
                                                <i class="fas fa-money-bill-wave icon-sm"></i>
                                                SUBTOTAL
                                            </div>
                                        </th>
                                    </tr>
                                </thead>
                                <tbody class="table-body">
                                    <tr 
                                        v-for="(servicio, index) in serviciosDetalles" 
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
                                                </div>
                                            </div>
                                        </td>
                                        <td class="table-cell">
                                            <span class="badge-primary">{{ servicio.tipo }}</span>
                                        </td>
                                        <td class="table-cell">
                                            <span class="font-semibold">{{ servicio.cantidad }}</span>
                                        </td>
                                        <td class="table-cell">
                                            <div class="text-sm text-gray-900">{{ formatDate(servicio.fechaInicio) }}</div>
                                        </td>
                                        <td class="table-cell">
                                            <div class="text-sm text-gray-900">{{ formatDate(servicio.fechaFin) }}</div>
                                        </td>
                                        <td class="table-cell text-right">
                                            <div class="table-cell-title text-green-600 font-semibold">
                                                {{ formatCurrency(servicio.subTotal) }}
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                                <tfoot class="table-header">
                                    <tr>
                                        <td colspan="5" class="table-cell text-right">
                                            <div class="table-cell-title font-bold">TOTAL SERVICIOS:</div>
                                        </td>
                                        <td class="table-cell text-right">
                                            <div class="table-cell-title text-green-600 font-bold text-lg">
                                                {{ formatCurrency(totalServicios) }}
                                            </div>
                                        </td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>

                    <!-- Promociones Incluidas -->
                    <div v-if="promocionesDetalles.length > 0">
                        <h4 class="section-title">
                            <i class="fas fa-tag icon-sm"></i>
                            PROMOCIONES INCLUIDAS
                            <span class="badge ml-2">{{ promocionesDetalles.length }}</span>
                        </h4>

                        <!-- Tabla de Promociones -->
                        <div class="table-container">
                            <table class="table">
                                <thead class="table-header">
                                    <tr>
                                        <th class="table-cell">
                                            <div class="flex items-center gap-1">
                                                <i class="fas fa-tag icon-sm"></i>
                                                PROMOCIÓN
                                            </div>
                                        </th>
                                        <th class="table-cell">
                                            <div class="flex items-center gap-1">
                                                <i class="fas fa-percentage icon-sm"></i>
                                                DESCUENTO
                                            </div>
                                        </th>
                                        <th class="table-cell">
                                            <div class="flex items-center gap-1">
                                                <i class="fas fa-calendar-alt icon-sm"></i>
                                                FECHA INICIO
                                            </div>
                                        </th>
                                        <th class="table-cell">
                                            <div class="flex items-center gap-1">
                                                <i class="fas fa-calendar-times icon-sm"></i>
                                                FECHA FIN
                                            </div>
                                        </th>
                                        <th class="table-cell text-right">
                                            <div class="flex items-center gap-1 justify-end">
                                                <i class="fas fa-money-bill-wave icon-sm"></i>
                                                SUBTOTAL
                                            </div>
                                        </th>
                                    </tr>
                                </thead>
                                <tbody class="table-body">
                                    <tr 
                                        v-for="(promocion, index) in promocionesDetalles" 
                                        :key="index"
                                        class="table-row"
                                    >
                                        <td class="table-cell">
                                            <div class="flex items-center gap-3">
                                                <div class="icon-container bg-orange-500">
                                                    <i class="fas fa-tag text-white text-xs"></i>
                                                </div>
                                                <div>
                                                    <div class="table-cell-title">{{ promocion.nombre }}</div>
                                                    <div class="table-cell-subtitle">Código: {{ promocion.codPromocion }}</div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="table-cell">
                                            <span class="badge-primary">{{ promocion.porcentajeDescuento }}%</span>
                                        </td>
                                        <td class="table-cell">
                                            <div class="text-sm text-gray-900">{{ formatDate(promocion.fechaInicio) }}</div>
                                        </td>
                                        <td class="table-cell">
                                            <div class="text-sm text-gray-900">{{ formatDate(promocion.fechaFin) }}</div>
                                        </td>
                                        <td class="table-cell text-right">
                                            <div class="table-cell-title text-green-600 font-semibold">
                                                {{ formatCurrency(promocion.subTotal) }}
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                                <tfoot class="table-header">
                                    <tr>
                                        <td colspan="4" class="table-cell text-right">
                                            <div class="table-cell-title font-bold">TOTAL PROMOCIONES:</div>
                                        </td>
                                        <td class="table-cell text-right">
                                            <div class="table-cell-title text-green-600 font-bold text-lg">
                                                {{ formatCurrency(totalPromociones) }}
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
                            <div class="stat-icon bg-blue-500">
                                <i class="fas fa-dumbbell text-white text-sm"></i>
                            </div>
                            <div class="stat-content">
                                <div class="stat-number">{{ serviciosDetalles.length }}</div>
                                <div class="stat-label">Servicios</div>
                            </div>
                        </div>

                        <div class="stat-card">
                            <div class="stat-icon bg-orange-500">
                                <i class="fas fa-tag text-white text-sm"></i>
                            </div>
                            <div class="stat-content">
                                <div class="stat-number">{{ promocionesDetalles.length }}</div>
                                <div class="stat-label">Promociones</div>
                            </div>
                        </div>

                        <div class="stat-card">
                            <div class="stat-icon bg-green-500">
                                <i class="fas fa-money-bill-wave text-white text-sm"></i>
                            </div>
                            <div class="stat-content">
                                <div class="stat-number">{{ formatCurrency(membresia.costoTotal) }}</div>
                                <div class="stat-label">Total Invertido</div>
                            </div>
                        </div>

                        <div class="stat-card">
                            <div class="stat-icon bg-purple-500">
                                <i class="fas fa-calendar-check text-white text-sm"></i>
                            </div>
                            <div class="stat-content">
                                <div class="stat-number">{{ formatDate(membresia.fechaRegistro) }}</div>
                                <div class="stat-label">Fecha Registro</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Footer de la tarjeta -->
                <div class="card-footer">
                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                        <div class="pagination-info">
                            <i class="fas fa-info-circle mr-1"></i>
                            Membresía registrada el {{ formatDate(membresia.fechaRegistro) }}
                        </div>
                        <div class="flex items-center gap-1">
                            <Link 
                                :href="route('membresias.index')" 
                                class="btn-action btn-secondary"
                            >
                                <i class="fas fa-arrow-left text-xs"></i>
                                VOLVER A LISTA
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

.badge-warning {
    @apply bg-orange-100 text-orange-800 px-2 py-1 rounded-full text-xs font-medium;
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