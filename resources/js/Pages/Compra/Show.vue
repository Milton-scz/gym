<script setup>
import { Head, Link, usePage } from '@inertiajs/vue3';
import Swal from 'sweetalert2';
import plantillamenudir from '@/Layouts/plantillamenudir.vue';
import { ref, onMounted, watch } from 'vue';

const props = defineProps({
    compra: Object
});

const page = usePage();

// Mostrar alertas cuando el componente se monta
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

// Formatear moneda - CORREGIDO para manejar valores nulos/undefined
const formatCurrency = (amount) => {
    const value = parseFloat(amount);
    return `Bs. ${isNaN(value) ? '0.00' : value.toFixed(2)}`;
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

// Debug: Verificar la estructura de los datos
onMounted(() => {
    console.log('Datos de la compra:', props.compra);
    console.log('Detalles de la compra:', props.compra.detalles);
    if (props.compra.detalles && props.compra.detalles.length > 0) {
        console.log('Primer detalle:', props.compra.detalles[0]);
        console.log('Campos disponibles en el detalle:', Object.keys(props.compra.detalles[0]));
    }
});
</script>

<template>
    <plantillamenudir />
    <AppLayout title="Detalles de Compra">
        <Head title="Detalles de Compra" />
        
        <template #header>
            <div class="flex justify-between items-center">
                <div>
                    <h1 class="page-title">
                        <i class="fas fa-shopping-cart icon-sm"></i>
                        Detalles de Compra
                    </h1>
                    <p class="page-subtitle">Información completa de la compra registrada</p>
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
                            COMPRA #{{ compra.codCompra }}
                        </h3>
                        <span class="badge">
                            Registrada
                        </span>
                    </div>
                </div>

                <!-- Cuerpo de la tarjeta -->
                <div class="card-body">
                    <!-- Información General -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                        <!-- Información de la Compra -->
                        <div>
                            <h4 class="section-title">
                                <i class="fas fa-info-circle icon-sm"></i>
                                INFORMACIÓN DE LA COMPRA
                            </h4>
                            <div class="info-grid">
                                <div class="info-item">
                                    <span class="info-label">Código:</span>
                                    <span class="info-value badge-secondary">#{{ compra.codCompra }}</span>
                                </div>
                                <div class="info-item">
                                    <span class="info-label">Fecha:</span>
                                    <span class="info-value">{{ formatDate(compra.fechaCompra) }}</span>
                                </div>
                                <div class="info-item">
                                    <span class="info-label">Total:</span>
                                    <span class="info-value text-green-600 font-bold">
                                        {{ formatCurrency(compra.totalCompra || compra.total) }}
                                    </span>
                                </div>
                            </div>
                        </div>

                        <!-- Información del Usuario -->
                        <div>
                            <h4 class="section-title">
                                <i class="fas fa-user icon-sm"></i>
                                USUARIO RESPONSABLE
                            </h4>
                            <div class="info-grid">
                                <div class="info-item">
                                    <span class="info-label">Nombre:</span>
                                    <span class="info-value">
                                        {{ compra.usuario?.nombre }} {{ compra.usuario?.apellidoPaterno }} {{ compra.usuario?.apellidoMaterno }}
                                    </span>
                                </div>
                                <div class="info-item">
                                    <span class="info-label">Email:</span>
                                    <span class="info-value">{{ compra.usuario?.email }}</span>
                                </div>
                                <div class="info-item">
                                    <span class="info-label">Código:</span>
                                    <span class="info-value badge-secondary">{{ compra.usuario?.codigo }}</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Detalles de Productos -->
                    <div>
                        <h4 class="section-title">
                            <i class="fas fa-boxes icon-sm"></i>
                            PRODUCTOS COMPRADOS
                            <span class="badge ml-2">{{ compra.detalles?.length || 0 }}</span>
                        </h4>

                        <!-- Tabla de Productos -->
                        <div class="table-container" v-if="compra.detalles && compra.detalles.length > 0">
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
                                        v-for="(detalle, index) in compra.detalles" 
                                        :key="index"
                                        class="table-row"
                                    >
                                        <td class="table-cell">
                                            <div class="flex items-center gap-3">
                                                <div class="icon-container bg-blue-500">
                                                    <img 
                                                        v-if="getImageUrl(detalle.producto?.imagen)" 
                                                        :src="getImageUrl(detalle.producto?.imagen)" 
                                                        :alt="detalle.producto?.nombre"
                                                        class="w-8 h-8 rounded-lg object-cover"
                                                        @error="(e) => e.target.style.display = 'none'"
                                                    />
                                                    <i v-else class="fas fa-box text-white text-xs"></i>
                                                </div>
                                                <div>
                                                    <div class="table-cell-title">{{ detalle.producto?.nombre || 'Producto no disponible' }}</div>
                                                    <div class="table-cell-subtitle">Código: {{ detalle.producto?.codProducto || 'N/A' }}</div>
                                                    <div v-if="detalle.producto?.descripcion" class="table-cell-description">
                                                        {{ detalle.producto.descripcion }}
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="table-cell text-center">
                                            <span class="badge-secondary">
                                                {{ detalle.cantidad || 0 }} und
                                            </span>
                                        </td>
                                        <td class="table-cell text-right">
                                            <div class="table-cell-title">
                                                <!-- CORRECCIÓN PRINCIPAL: Usar precioUnitario en lugar de precio -->
                                                {{ formatCurrency(detalle.precio) }}
                                            </div>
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
                                                {{ formatCurrency(compra.totalCompra || compra.total) }}
                                            </div>
                                        </td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>

                        <!-- Estado vacío -->
                        <div v-else class="text-center py-8 border-2 border-dashed border-gray-300 rounded-lg">
                            <i class="fas fa-boxes text-gray-400 text-4xl mb-3"></i>
                            <p class="text-gray-500">No hay productos en esta compra</p>
                            <p class="text-sm text-gray-400">No se encontraron detalles de productos para esta compra</p>
                        </div>
                    </div>

                    <!-- Resumen Estadístico -->
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mt-6" v-if="compra.detalles && compra.detalles.length > 0">
                        <div class="stat-card">
                            <div class="stat-icon bg-blue-500">
                                <i class="fas fa-boxes text-white text-sm"></i>
                            </div>
                            <div class="stat-content">
                                <div class="stat-number">{{ compra.detalles.length }}</div>
                                <div class="stat-label">Total Productos</div>
                            </div>
                        </div>

                        <div class="stat-card">
                            <div class="stat-icon bg-green-500">
                                <i class="fas fa-cubes text-white text-sm"></i>
                            </div>
                            <div class="stat-content">
                                <div class="stat-number">
                                    {{ compra.detalles.reduce((total, detalle) => total + (detalle.cantidad || 0), 0) }}
                                </div>
                                <div class="stat-label">Unidades Totales</div>
                            </div>
                        </div>

                        <div class="stat-card">
                            <div class="stat-icon bg-purple-500">
                                <i class="fas fa-money-bill-wave text-white text-sm"></i>
                            </div>
                            <div class="stat-content">
                                <div class="stat-number">{{ formatCurrency(compra.totalCompra || compra.total) }}</div>
                                <div class="stat-label">Inversión Total</div>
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
                                        <span>Esta compra ha sido registrada en el sistema de inventario</span>
                                    </li>
                                    <li class="flex items-center space-x-1">
                                        <i class="fas fa-check info-check"></i>
                                        <span>El stock de los productos ha sido actualizado automáticamente</span>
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
                            Registrado el {{ formatDate(compra.fechaCompra) }}
                        </div>
                        <div class="flex items-center gap-1">
                            <Link 
                                :href="route('compras.index')" 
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
</style>