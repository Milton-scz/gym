<script setup>
import { Head, Link, usePage } from '@inertiajs/vue3';
import Swal from 'sweetalert2';
import plantillamenudir from '@/Layouts/plantillamenudir.vue';
import { ref, onMounted, watch } from 'vue';

const props = defineProps({
    venta: Object
});

const page = usePage();


onMounted(() => {
    showFlashMessages();
});

// Función para mostrar mensajes flash con SweetAlert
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

// Observar cambios en los mensajes flash
watch(() => page.props.flash, (newFlash) => {
    if (newFlash.success || newFlash.error) {
        showFlashMessages();
    }
}, { deep: true });

// Formatear fecha
const formatDate = (dateString) => {
    return new Date(dateString).toLocaleDateString('es-ES', {
        year: 'numeric',
        month: 'long',
        day: 'numeric'
    });
};

// Formatear moneda
const formatCurrency = (amount) => {
    return `Bs. ${parseFloat(amount).toFixed(2)}`;
};

// Función para obtener la URL correcta de la imagen
const getImageUrl = (imagePath) => {
    if (!imagePath) return null;
    
    if (imagePath.startsWith('http')) {
        return imagePath;
    }
    
    if (imagePath.startsWith('storage/')) {
        return `/${imagePath}`;
    }
    
    return `/storage/uploads/${imagePath}`;
};

// Obtener cliente de la venta
const cliente = ref(null);
const encargado = ref(null);

// Separar cliente y encargado
if (props.venta.usuarios_involucrados) {
    cliente.value = props.venta.usuarios_involucrados.find(user => 
        user.codTipoUsuarioF === 1 // Cliente
    );
    encargado.value = props.venta.usuarios_involucrados.find(user => 
        user.codTipoUsuarioF === 3 // Encargado
    );
}
</script>

<template>
    <plantillamenudir />
    <AppLayout title="Detalles de Venta">
        <Head title="Detalles de Venta" />
        
        <template #header>
            <div class="flex justify-between items-center">
                <div>
                    <h1 class="page-title">
                        <i class="fas fa-cash-register icon-sm"></i>
                        Detalles de Venta
                    </h1>
                    <p class="page-subtitle">Información completa de la venta registrada</p>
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
                            <i class="fas fa-receipt icon-sm"></i>
                            VENTA #{{ venta.codVenta }}
                        </h3>
                        <span class="badge">
                            Completada
                        </span>
                    </div>
                </div>

                <!-- Cuerpo de la tarjeta -->
                <div class="card-body">
                    <!-- Información General -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                        <!-- Información de la Venta -->
                        <div>
                            <h4 class="section-title">
                                <i class="fas fa-info-circle icon-sm"></i>
                                INFORMACIÓN DE LA VENTA
                            </h4>
                            <div class="info-grid">
                                <div class="info-item">
                                    <span class="info-label">Código:</span>
                                    <span class="info-value badge-secondary">#{{ venta.codVenta }}</span>
                                </div>
                                <div class="info-item">
                                    <span class="info-label">Fecha:</span>
                                    <span class="info-value">{{ formatDate(venta.fechaVenta) }}</span>
                                </div>
                                <div class="info-item">
                                    <span class="info-label">Método de Pago:</span>
                                    <span class="info-value badge-primary">
                                        {{ venta.pago?.metodoPago }}
                                    </span>
                                </div>
                                <div class="info-item">
                                    <span class="info-label">Total:</span>
                                    <span class="info-value text-green-600 font-bold">
                                        {{ formatCurrency(venta.total) }}
                                    </span>
                                </div>
                            </div>
                        </div>

                        <!-- Información del Pago -->
                        <div>
                            <h4 class="section-title">
                                <i class="fas fa-credit-card icon-sm"></i>
                                INFORMACIÓN DEL PAGO
                            </h4>
                            <div class="info-grid">
                                <div class="info-item">
                                    <span class="info-label">Monto Pagado:</span>
                                    <span class="info-value text-green-600 font-bold">
                                        {{ formatCurrency(venta.pago?.monto) }}
                                    </span>
                                </div>
                                <div class="info-item">
                                    <span class="info-label">Fecha de Pago:</span>
                                    <span class="info-value">{{ formatDate(venta.pago?.fechaPago) }}</span>
                                </div>
                                <div class="info-item">
                                    <span class="info-label">Concepto:</span>
                                    <span class="info-value">{{ venta.pago?.concepto }}</span>
                                </div>
                                <div class="info-item">
                                    <span class="info-label">Estado:</span>
                                    <span class="info-value badge-success">
                                        {{ venta.pago?.pagado ? 'Pagado' : 'Pendiente' }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Información de Usuarios Involucrados -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                        <!-- Información del Cliente -->
                        <div v-if="cliente">
                            <h4 class="section-title">
                                <i class="fas fa-user icon-sm"></i>
                                CLIENTE
                            </h4>
                            <div class="info-grid">
                                <div class="info-item">
                                    <span class="info-label">Nombre:</span>
                                    <span class="info-value">
                                        {{ cliente.nombre }} {{ cliente.apellidoPaterno }} {{ cliente.apellidoMaterno }}
                                    </span>
                                </div>
                                <div class="info-item">
                                    <span class="info-label">Email:</span>
                                    <span class="info-value">{{ cliente.email }}</span>
                                </div>
                                <div class="info-item">
                                    <span class="info-label">Código:</span>
                                    <span class="info-value badge-secondary">{{ cliente.codigo }}</span>
                                </div>
                            </div>
                        </div>

                        <!-- Información del Encargado -->
                        <div v-if="encargado">
                            <h4 class="section-title">
                                <i class="fas fa-user-tie icon-sm"></i>
                                ENCARGADO
                            </h4>
                            <div class="info-grid">
                                <div class="info-item">
                                    <span class="info-label">Nombre:</span>
                                    <span class="info-value">
                                        {{ encargado.nombre }} {{ encargado.apellidoPaterno }} {{ encargado.apellidoMaterno }}
                                    </span>
                                </div>
                                <div class="info-item">
                                    <span class="info-label">Email:</span>
                                    <span class="info-value">{{ encargado.email }}</span>
                                </div>
                                <div class="info-item">
                                    <span class="info-label">Código:</span>
                                    <span class="info-value badge-secondary">{{ encargado.codigo }}</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Detalles de Productos Vendidos -->
                    <div>
                        <h4 class="section-title">
                            <i class="fas fa-boxes icon-sm"></i>
                            PRODUCTOS VENDIDOS
                            <span class="badge ml-2">{{ venta.detalles.length }}</span>
                        </h4>

                        <!-- Tabla de Productos -->
                        <div class="table-container">
                            <table class="table">
                                <thead class="table-header">
                                    <tr>
                                        <th class="table-cell">
                                            <div class="flex items-center gap-1">
                                                <i class="fas fa-box icon-sm"></i>
                                                PRODUCTO
                                            </div>
                                        </th>
                                        <th class="table-cell text-center">
                                            <div class="flex items-center gap-1 justify-center">
                                                <i class="fas fa-hashtag icon-sm"></i>
                                                CANTIDAD
                                            </div>
                                        </th>
                                        <th class="table-cell text-right">
                                            <div class="flex items-center gap-1 justify-end">
                                                <i class="fas fa-money-bill-wave icon-sm"></i>
                                                PRECIO UNIT.
                                            </div>
                                        </th>
                                        <th class="table-cell text-right">
                                            <div class="flex items-center gap-1 justify-end">
                                                <i class="fas fa-calculator icon-sm"></i>
                                                SUBTOTAL
                                            </div>
                                        </th>
                                    </tr>
                                </thead>
                                <tbody class="table-body">
                                    <tr 
                                        v-for="(detalle, index) in venta.detalles" 
                                        :key="index"
                                        class="table-row"
                                    >
                                        <td class="table-cell">
                                            <div class="flex items-center gap-3">
                                                <div class="icon-container bg-blue-500">
                                                    <img 
                                                        v-if="getImageUrl(detalle.producto?.imagenProducto)" 
                                                        :src="getImageUrl(detalle.producto?.imagenProducto)" 
                                                        :alt="detalle.producto?.nombre"
                                                        class="w-8 h-8 rounded-lg object-cover"
                                                        @error="(e) => e.target.style.display = 'none'"
                                                    />
                                                    <i v-else class="fas fa-box text-white text-xs"></i>
                                                </div>
                                                <div>
                                                    <div class="table-cell-title">{{ detalle.producto?.nombre }}</div>
                                                    <div class="table-cell-subtitle">Código: {{ detalle.producto?.codProducto }}</div>
                                                    <div v-if="detalle.producto?.descripcion" class="table-cell-description">
                                                        {{ detalle.producto?.descripcion }}
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="table-cell text-center">
                                            <span class="badge-secondary">
                                                {{ detalle.cantidad }} und
                                            </span>
                                        </td>
                                        <td class="table-cell text-right">
                                            <div class="table-cell-title">{{ formatCurrency(detalle.precio) }}</div>
                                        </td>
                                        <td class="table-cell text-right">
                                            <div class="table-cell-title text-green-600">
                                                {{ formatCurrency(detalle.subTotal) }}
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                                <tfoot class="table-header">
                                    <tr>
                                        <td colspan="2" class="table-cell text-right">
                                            <div class="table-cell-title">TOTAL GENERAL:</div>
                                        </td>
                                        <td colspan="2" class="table-cell text-right">
                                            <div class="table-cell-title text-green-600 text-lg">
                                                {{ formatCurrency(venta.total) }}
                                            </div>
                                        </td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>

                    <!-- Resumen Estadístico -->
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mt-6">
                        <div class="stat-card">
                            <div class="stat-icon bg-blue-500">
                                <i class="fas fa-boxes text-white text-sm"></i>
                            </div>
                            <div class="stat-content">
                                <div class="stat-number">{{ venta.detalles.length }}</div>
                                <div class="stat-label">Total Productos</div>
                            </div>
                        </div>

                        <div class="stat-card">
                            <div class="stat-icon bg-green-500">
                                <i class="fas fa-cubes text-white text-sm"></i>
                            </div>
                            <div class="stat-content">
                                <div class="stat-number">
                                    {{ venta.detalles.reduce((total, detalle) => total + detalle.cantidad, 0) }}
                                </div>
                                <div class="stat-label">Unidades Vendidas</div>
                            </div>
                        </div>

                        <div class="stat-card">
                            <div class="stat-icon bg-purple-500">
                                <i class="fas fa-money-bill-wave text-white text-sm"></i>
                            </div>
                            <div class="stat-content">
                                <div class="stat-number">{{ formatCurrency(venta.total) }}</div>
                                <div class="stat-label">Ingreso Total</div>
                            </div>
                        </div>
                    </div>

                    <!-- Información Adicional -->
                    <div class="info-panel mt-6">
                        <div class="flex items-start space-x-2">
                            <i class="fas fa-info-circle info-icon"></i>
                            <div>
                                <h4 class="info-title">Información del Sistema</h4>
                                <ul class="info-list">
                                    <li class="flex items-center space-x-1">
                                        <i class="fas fa-check info-check"></i>
                                        <span>Esta venta ha sido registrada en el sistema de contabilidad</span>
                                    </li>
                                    <li class="flex items-center space-x-1">
                                        <i class="fas fa-check info-check"></i>
                                        <span>El stock de los productos ha sido actualizado automáticamente</span>
                                    </li>
                                    <li class="flex items-center space-x-1">
                                        <i class="fas fa-check info-check"></i>
                                        <span>El pago ha sido procesado correctamente</span>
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
                            <i class="fas fa-clock mr-1"></i>
                            Registrado el {{ formatDate(venta.fechaVenta) }}
                        </div>
                        <div class="flex items-center gap-1">
                            <Link 
                                :href="route('ventas.index')" 
                                class="btn-action btn-secondary"
                            >
                                <i class="fas fa-arrow-left text-xs"></i>
                                VOLVER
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

.btn-action {
    @apply inline-flex items-center px-4 py-2 text-sm font-medium rounded-md transition-colors;
}

.btn-edit {
    @apply bg-blue-100 text-blue-700 hover:bg-blue-200;
}

.btn-secondary {
    @apply bg-gray-100 text-gray-700 hover:bg-gray-200;
}
</style>