<script setup>
import { ref, watch, onMounted } from 'vue';
import { router, Link, usePage } from '@inertiajs/vue3';
import Swal from 'sweetalert2';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import DialogModal from '@/Components/DialogModal.vue';
import TextInput from '@/Components/TextInput.vue';
import plantillamenudir from '@/Layouts/plantillamenudir.vue';

const props = defineProps({
    ventas: Object,
    filters: Object
});

const page = usePage();
const showModal = ref(false);
const selectedVenta = ref(null);
const searchTerm = ref(props.filters?.search || '');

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
        // Limpiar el mensaje después de mostrarlo
        page.props.flash.success = null;
    }

    if (flash.error) {
        let icon = 'error';
        let background = '#fef2f2';
        let iconColor = '#ef4444';
        let title = 'Error';
        
        if (flash.error.includes('detalles asociados')) {
            icon = 'warning';
            background = '#fffbeb';
            iconColor = '#f59e0b';
            title = 'No se puede eliminar';
        }

        Swal.fire({
            icon: icon,
            title: title,
            text: flash.error,
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 5000,
            timerProgressBar: true,
            background: background,
            iconColor: iconColor,
            color: icon === 'warning' ? '#92400e' : '#7f1d1d'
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

const confirmDelete = (venta) => {
    selectedVenta.value = venta;
    
    Swal.fire({
        title: '¿Estás seguro?',
        html: `
            <div class="text-left">
                <p class="mb-3">¿Está seguro de que desea eliminar la siguiente venta?</p>
                <div class="bg-gray-50 p-4 rounded-lg border">
                    <div class="flex items-center gap-3 mb-2">
                        <div class="w-10 h-10 bg-green-500 rounded-lg flex items-center justify-center">
                            <i class="fas fa-cash-register text-white text-sm"></i>
                        </div>
                        <div>
                            <h4 class="font-semibold text-gray-800">Venta #${venta.codVenta}</h4>
                            <p class="text-sm text-gray-600">Fecha: ${new Date(venta.fechaVenta).toLocaleDateString()}</p>
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-4 mt-3">
                        <div>
                            <p class="text-sm text-gray-600">Total:</p>
                            <p class="font-semibold text-green-600">Bs. ${parseFloat(venta.total).toFixed(2)}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600">Método de Pago:</p>
                            <p class="font-semibold">${venta.pago?.metodoPago || 'N/A'}</p>
                        </div>
                    </div>
                </div>
                <div class="mt-4 p-3 bg-red-50 border border-red-200 rounded-lg">
                    <div class="flex items-center gap-2 text-red-700">
                        <i class="fas fa-exclamation-triangle"></i>
                        <span class="font-semibold">Advertencia:</span>
                    </div>
                    <p class="text-red-600 text-sm mt-1">Esta acción eliminará todos los detalles de la venta y no se podrá recuperar.</p>
                </div>
            </div>
        `,
        icon: 'warning',
        iconColor: '#ef4444',
        showCancelButton: true,
        confirmButtonColor: '#ef4444',
        cancelButtonColor: '#6b7280',
        confirmButtonText: 'Sí, eliminar',
        cancelButtonText: 'Cancelar',
        reverseButtons: true,
        width: '600px',
        customClass: {
            popup: 'sweet-alert-custom',
            title: 'sweet-alert-title',
            htmlContainer: 'sweet-alert-content'
        }
    }).then((result) => {
        if (result.isConfirmed) {
            deleteVenta();
        }
    });
};

const deleteVenta = () => {
    if (selectedVenta.value) {
        router.delete(route('ventas.destroy', selectedVenta.value.codVenta), {
            preserveScroll: true,
            preserveState: true,
            onSuccess: (page) => {
                if (page.props.flash.success) {
                    Swal.fire({
                        icon: 'success',
                        title: '¡Eliminada!',
                        text: page.props.flash.success,
                        toast: true,
                        position: 'top-end',
                        showConfirmButton: false,
                        timer: 3000,
                        timerProgressBar: true
                    });
                }
                selectedVenta.value = null;
            },
            onError: (errors) => {
                // El error se maneja automáticamente con los flash messages
            }
        });
    }
};

const search = () => {
    router.get(route('ventas.index'), {
        search: searchTerm.value
    }, {
        preserveState: true,
        replace: true,
        preserveScroll: true
    });
};

// Búsqueda en tiempo real con debounce
let searchTimeout = null;
watch(searchTerm, (newValue) => {
    clearTimeout(searchTimeout);
    searchTimeout = setTimeout(() => {
        search();
    }, 500);
});

const resetSearch = () => {
    searchTerm.value = '';
    router.get(route('ventas.index'), {}, {
        preserveState: true,
        replace: true
    });
};

const formatDate = (dateString) => {
    if (!dateString) return 'N/A';
    const date = new Date(dateString);
    
    const adjustedDate = new Date(date.getTime() + (date.getTimezoneOffset() * 60000));
    
    return adjustedDate.toLocaleDateString('es-ES');
};

// Formatear moneda
const formatCurrency = (amount) => {
    return `Bs. ${parseFloat(amount).toFixed(2)}`;
};

// Obtener nombres de usuarios involucrados
const getUsuariosInvolucrados = (venta) => {
    if (!venta.usuarios_involucrados || venta.usuarios_involucrados.length === 0) {
        return 'Sin usuarios asignados';
    }
    
    const nombres = venta.usuarios_involucrados.map(user => 
        `${user.nombre} ${user.apellidoPaterno}`
    );
    return nombres.join(', ');
};
</script>

<template>
    <plantillamenudir :auth="$page.props.auth" />
    <AppLayout title="Gestión de Ventas">
        <template #header>
            <div class="flex justify-between items-center">
                <div>
                    <h1 class="page-title">
                        <i class="fas fa-cash-register icon-sm"></i>
                        Gestión de Ventas
                    </h1>
                    <p class="page-subtitle">Administra las ventas de productos</p>
                </div>
            </div>
        </template>

        <div class="container">
            <div class="card">
                <div class="flex flex-col md:flex-row md:items-end justify-between gap-2">
                    <div class="flex-1 w-full">
                        <label class="input-label">
                            <i class="fas fa-search mr-1 icon-sm"></i>
                            BUSCAR VENTAS
                        </label>
                        <div class="flex gap-2 w-full">
                            <TextInput
                                v-model="searchTerm"
                                type="text"
                                class="w-full" 
                                placeholder="Buscar por código, cliente, método de pago o fecha..."
                                @keyup.enter="search"
                            />
                            <button
                                @click="resetSearch"
                                class="btn-secondary-index whitespace-nowrap"
                            >
                                <i class="fas fa-sync-alt text-xs"></i>
                                Limpiar
                            </button>
                            <!-- BOTÓN NUEVA VENTA -->
                            <Link 
                                :href="route('ventas.create')" 
                                class="btn-primary whitespace-nowrap"
                            >
                                <i class="fas fa-plus-circle text-xs"></i>
                                Nueva Venta
                            </Link>
                        </div>
                        <!-- Indicador de búsqueda activa -->
                        <div v-if="filters?.search" class="mt-2">
                            <span class="text-xs text-blue-600 bg-blue-50 px-2 py-1 rounded">
                                <i class="fas fa-filter mr-1"></i>
                                Filtrado por: "{{ filters.search }}"
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tarjeta de Contenido -->
            <div class="card">
                <!-- Header de la tabla -->
                <div class="card-header">
                    <div class="flex items-center justify-between">
                        <h3 class="card-title">
                            <i class="fas fa-list-alt icon-sm"></i>
                            LISTA DE VENTAS
                        </h3>
                        <span class="badge">
                            Total: {{ ventas.total }}
                        </span>
                    </div>
                </div>

                <!-- Tabla -->
                <div class="table-container">
                    <table class="table">
                        <thead class="table-header">
                            <tr>
                                <th class="table-cell">
                                    <div class="flex items-center gap-1">
                                        <i class="fas fa-hashtag icon-sm"></i>
                                        CÓDIGO
                                    </div>
                                </th>
                                <th class="table-cell">
                                    <div class="flex items-center gap-1">
                                        <i class="fas fa-calendar icon-sm"></i>
                                        FECHA
                                    </div>
                                </th>
                                <th class="table-cell">
                                    <div class="flex items-center gap-1">
                                        <i class="fas fa-users icon-sm"></i>
                                        USUARIOS INVOLUCRADOS
                                    </div>
                                </th>
                                <th class="table-cell">
                                    <div class="flex items-center gap-1">
                                        <i class="fas fa-credit-card icon-sm"></i>
                                        MÉTODO DE PAGO
                                    </div>
                                </th>
                                <th class="table-cell">
                                    <div class="flex items-center gap-1">
                                        <i class="fas fa-money-bill-wave icon-sm"></i>
                                        TOTAL
                                    </div>
                                </th>
                                <th class="table-cell">
                                    <div class="flex items-center gap-1">
                                        <i class="fas fa-boxes icon-sm"></i>
                                        PRODUCTOS
                                    </div>
                                </th>
                                <th class="table-cell text-right">
                                    <div class="flex items-center gap-1 justify-end">
                                        <i class="fas fa-cogs icon-sm"></i>
                                        ACCIONES
                                    </div>
                                </th>
                            </tr>
                        </thead>
                        <tbody class="table-body">
                            <tr 
                                v-for="venta in ventas.data" 
                                :key="venta.codVenta"
                                class="table-row"
                            >
                                <td class="table-cell">
                                    <div class="badge-secondary">
                                        #{{ venta.codVenta }}
                                    </div>
                                </td>
                                <td class="table-cell">
                                    <div class="flex items-center gap-2">
                                        <div class="icon-container bg-blue-500">
                                            <i class="fas fa-calendar text-white text-xs"></i>
                                        </div>
                                        <div>
                                            <div class="table-cell-title">{{ formatDate(venta.fechaVenta) }}</div>
                                            <div class="table-cell-subtitle">Fecha de venta</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="table-cell">
                                    <div class="flex items-center gap-2">
                                        <div class="icon-container bg-purple-500">
                                            <i class="fas fa-users text-white text-xs"></i>
                                        </div>
                                        <div>
                                            <div class="table-cell-title">{{ getUsuariosInvolucrados(venta) }}</div>
                                            <div class="table-cell-subtitle">{{ venta.usuarios_involucrados?.length || 0 }} usuarios</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="table-cell">
                                    <div class="flex items-center gap-2">
                                        <div class="icon-container bg-yellow-500">
                                            <i class="fas fa-credit-card text-white text-xs"></i>
                                        </div>
                                        <div>
                                            <div class="table-cell-title">{{ venta.pago?.metodoPago || 'N/A' }}</div>
                                            <div class="table-cell-subtitle">Método de pago</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="table-cell">
                                    <div class="table-cell-amount">
                                        {{ formatCurrency(venta.total) }}
                                    </div>
                                </td>
                                <td class="table-cell">
                                    <div class="flex items-center gap-2">
                                        <span class="badge-info">
                                            {{ venta.detalles_count || 0 }} productos
                                        </span>
                                    </div>
                                </td>
                                <td class="table-cell text-right">
                                    <div class="flex items-center justify-end gap-1">
                                        <Link 
                                            :href="route('ventas.show', venta.codVenta)"
                                            class="btn-action btn-view"
                                            title="Ver Detalles"
                                        >
                                            <i class="fas fa-eye text-xs"></i> VER
                                        </Link>
                                    </div>
                                </td>
                            </tr>
                            <tr v-if="ventas.data.length === 0">
                                <td colspan="7" class="table-cell text-center">
                                    <div class="empty-state">
                                        <i class="fas fa-cash-register empty-icon"></i>
                                        <h3 class="empty-title">
                                            {{ filters?.search ? 'No se encontraron resultados' : 'No se encontraron ventas' }}
                                        </h3>
                                        <p class="empty-message">
                                            {{ filters?.search 
                                                ? `No hay ventas que coincidan con "${filters.search}"` 
                                                : 'No hay ventas registradas en el sistema.' 
                                            }}
                                        </p>
                                        <Link 
                                            :href="route('ventas.create')"
                                            class="btn-primary"
                                        >
                                            <i class="fas fa-plus-circle text-xs"></i>
                                            Registrar Primera Venta
                                        </Link>
                                        <button 
                                            v-if="filters?.search"
                                            @click="resetSearch"
                                            class="btn-secondary mt-2"
                                        >
                                            <i class="fas fa-sync-alt text-xs"></i>
                                            Limpiar búsqueda
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Paginación -->
            <div v-if="ventas.data && ventas.data.length > 0" class="card-footer">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                    <div class="pagination-info">
                        Mostrando 
                        <span class="pagination-number">{{ ventas.from }}</span> 
                        a 
                        <span class="pagination-number">{{ ventas.to }}</span> 
                        de 
                        <span class="pagination-number">{{ ventas.total }}</span> 
                        ventas
                    </div>
                    <nav class="pagination-nav">
                        <ul class="pagination-list">
                            <li v-for="link in ventas.links" :key="link.label">
                                <Link 
                                    :href="link.url || '#'"
                                    :class="{
                                        'pagination-link-active': link.active,
                                        'pagination-link': !link.active && link.url,
                                        'pagination-link-disabled': !link.url
                                    }"
                                    class="pagination-link"
                                    v-html="link.label"
                                />
                            </li>
                        </ul>
                    </nav>
                </div>
            </div>
        </div>
    </AppLayout>
</template>

<style scoped>
.badge-secondary {
    @apply bg-gray-100 text-gray-800 px-2 py-1 rounded-full text-xs font-medium;
}

.badge-info {
    @apply bg-blue-100 text-blue-800 px-2 py-1 rounded-full text-xs font-medium;
}

.icon-container {
    @apply w-8 h-8 rounded-lg flex items-center justify-center;
}

.btn-action {
    @apply inline-flex items-center px-3 py-1.5 text-xs font-medium rounded-md transition-colors;
}

.btn-view {
    @apply bg-green-100 text-green-700 hover:bg-green-200;
}

.btn-edit {
    @apply bg-blue-100 text-blue-700 hover:bg-blue-200;
}

.btn-delete {
    @apply bg-red-100 text-red-700 hover:bg-red-200;
}

.table-cell-amount {
    @apply font-semibold text-green-600;
}

/* Estilos personalizados para SweetAlert */
:global(.sweet-alert-custom) {
    border-radius: 12px;
    padding: 2rem;
}

:global(.sweet-alert-title) {
    font-size: 1.5rem;
    font-weight: 600;
    color: #1f2937;
}

:global(.sweet-alert-content) {
    font-size: 0.95rem;
    color: #4b5563;
    line-height: 1.6;
}
</style>