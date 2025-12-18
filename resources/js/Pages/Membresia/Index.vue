<script setup>
import { ref, watch, onMounted } from 'vue';
import { router, Link, usePage } from '@inertiajs/vue3';
import Swal from 'sweetalert2';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import DialogModal from '@/Components/DialogModal.vue';
import TextInput from '@/Components/TextInput.vue';
import plantillamenudir from '@/Layouts/plantillamenudir.vue';

const props = defineProps({
    membresias: Object,
    filters: Object
});

const page = usePage();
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
    }
};

// Observar cambios en los mensajes flash
watch(() => page.props.flash, (newFlash) => {
    if (newFlash.success || newFlash.error) {
        showFlashMessages();
    }
}, { deep: true });

const search = () => {
    router.get(route('membresias.index'), {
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
    router.get(route('membresias.index'), {}, {
        preserveState: true,
        replace: true
    });
};

// Formatear moneda
const formatCurrency = (amount) => {
    return `Bs. ${parseFloat(amount).toFixed(2)}`;
};

const formatDate = (dateString) => {
    if (!dateString) return 'N/A';
    const date = new Date(dateString);
    
    const adjustedDate = new Date(date.getTime() + (date.getTimezoneOffset() * 60000));
    
    return adjustedDate.toLocaleDateString('es-ES');
};

// Obtener nombres de usuarios
const getUsuarios = (membresia) => {
    if (!membresia.usuarios || membresia.usuarios.length === 0) {
        return 'Sin usuarios asignados';
    }
    
    const nombres = membresia.usuarios.map(user => 
        `${user.nombre} ${user.apellidoPaterno}`
    );
    return nombres.join(', ');
};

// Obtener información de servicios con detalles
const getServiciosDetalles = (membresia) => {
    // Usar snake_case que es como Laravel/Inertia devuelve las relaciones
    if (!membresia.detalle_membresias || membresia.detalle_membresias.length === 0) {
        return [];
    }
    
    return membresia.detalle_membresias.map(detalle => ({
        nombre: detalle.servicio?.nombre || 'Servicio no disponible',
        tipo: detalle.tipo,
        cantidad: detalle.cantidad,
        subTotal: detalle.sub_total,
        fechaInicio: detalle.fecha_inicio,
        fechaFin: detalle.fecha_fin
    }));
};

// Obtener información de promociones
const getPromocionesDetalles = (membresia) => {
    // Usar snake_case que es como Laravel/Inertia devuelve las relaciones
    if (!membresia.detalle_membresia_promos || membresia.detalle_membresia_promos.length === 0) {
        return [];
    }
    
    return membresia.detalle_membresia_promos.map(detalle => ({
        nombre: detalle.promocion?.nombre || 'Promoción no disponible',
        subTotal: detalle.sub_total,
        fechaInicio: detalle.fecha_inicio,
        fechaFin: detalle.fecha_fin,
        porcentajeDescuento: detalle.promocion?.porcentaje_descuento,
        precioTotal: detalle.promocion?.precio_total
    }));
};

// Contar servicios y promociones
const getTotalServicios = (membresia) => {
    return membresia.detalle_membresias?.length || 0;
};

const getTotalPromociones = (membresia) => {
    return membresia.detalle_membresia_promos?.length || 0;
};

// Obtener información del pago
const getInfoPago = (membresia) => {
    if (!membresia.pago) return { estado: 'No registrado', color: 'gray' };
    
    return {
        estado: membresia.pago.pagado ? 'Pagado' : 'Pendiente',
        color: membresia.pago.pagado ? 'green' : 'orange',
        fecha: membresia.pago.fecha_pago,
        metodo: membresia.pago.metodo_pago
    };
};

// Verificar si tiene servicios o promociones
const tieneItems = (membresia) => {
    const servicios = getTotalServicios(membresia) > 0;
    const promociones = getTotalPromociones(membresia) > 0;
    return servicios || promociones;
};
</script>

<template>
    <plantillamenudir :auth="$page.props.auth" />
    <AppLayout title="Gestión de Membresías">
        <template #header>
            <div class="flex justify-between items-center">
                <div>
                    <h1 class="page-title">
                        <i class="fas fa-id-card icon-sm"></i>
                        Gestión de Membresías
                    </h1>
                    <p class="page-subtitle">Administra las membresías del gimnasio</p>
                </div>
            </div>
        </template>

        <div class="container">
            <div class="card">
                <div class="flex flex-col md:flex-row md:items-end justify-between gap-2">
                    <div class="flex-1 w-full">
                        <label class="input-label">
                            <i class="fas fa-search mr-1 icon-sm"></i>
                            BUSCAR MEMBRESÍAS
                        </label>
                        <div class="flex gap-2 w-full">
                            <TextInput
                                v-model="searchTerm"
                                type="text"
                                class="w-full" 
                                placeholder="Buscar por descripción, servicios, promociones o usuarios..."
                                @keyup.enter="search"
                            />
                            <button
                                @click="resetSearch"
                                class="btn-secondary-index whitespace-nowrap"
                            >
                                <i class="fas fa-sync-alt text-xs"></i>
                                Limpiar
                            </button>
                            <!-- BOTÓN NUEVA MEMBRESÍA -->
                            <Link 
                                :href="route('membresias.create')" 
                                class="btn-primary whitespace-nowrap"
                            >
                                <i class="fas fa-plus-circle text-xs"></i>
                                Nueva Membresía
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
                            LISTA DE MEMBRESÍAS
                        </h3>
                        <span class="badge">
                            Total: {{ membresias.total }}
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
                                        <i class="fas fa-file-alt icon-sm"></i>
                                        DESCRIPCIÓN
                                    </div>
                                </th>
                                <th class="table-cell">
                                    <div class="flex items-center gap-1">
                                        <i class="fas fa-money-bill-wave icon-sm"></i>
                                        COSTO TOTAL
                                    </div>
                                </th>
                                <th class="table-cell">
                                    <div class="flex items-center gap-1">
                                        <i class="fas fa-calendar icon-sm"></i>
                                        FECHA REGISTRO
                                    </div>
                                </th>
                                <th class="table-cell">
                                    <div class="flex items-center gap-1">
                                        <i class="fas fa-dumbbell icon-sm"></i>
                                        SERVICIOS / PROMOCIONES
                                    </div>
                                </th>
                                <th class="table-cell">
                                    <div class="flex items-center gap-1">
                                        <i class="fas fa-users icon-sm"></i>
                                        CLIENTE
                                    </div>
                                </th>
                                <th class="table-cell">
                                    <div class="flex items-center gap-1">
                                        <i class="fas fa-credit-card icon-sm"></i>
                                        PAGO
                                    </div>
                                </th>
                                <th class="table-cell text-right">
                                    <div class="flex items-center gap-1 justify-end">
                                        <i class="fas fa-eye icon-sm"></i>
                                        ACCIÓN
                                    </div>
                                </th>
                            </tr>
                        </thead>
                        <tbody class="table-body">
                            <tr 
                                v-for="membresia in membresias.data" 
                                :key="membresia.codMembresia"
                                class="table-row"
                            >
                                <td class="table-cell">
                                    <div class="badge-secondary">
                                        #{{ membresia.codMembresia }}
                                    </div>
                                </td>
                                <td class="table-cell">
                                    <div class="flex items-center gap-2">
                                        <div class="icon-container bg-purple-500">
                                            <i class="fas fa-id-card text-white text-xs"></i>
                                        </div>
                                        <div>
                                            <div class="table-cell-title">{{ membresia.descripcion }}</div>
                                            <div class="table-cell-subtitle">Descripción</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="table-cell">
                                    <div class="table-cell-amount">
                                        {{ formatCurrency(membresia.costoTotal) }}
                                    </div>
                                </td>
                                <td class="table-cell">
                                    <div class="text-sm text-gray-900">
                                        {{ formatDate(membresia.fechaRegistro) }}
                                    </div>
                                    <div class="text-xs text-gray-500">
                                        Registro
                                    </div>
                                </td>
                                <td class="table-cell">
                                    <div class="space-y-1">
                                        <!-- Servicios -->
                                        <div v-if="getTotalServicios(membresia) > 0" 
                                             class="flex items-center gap-1">
                                            <div class="icon-container bg-blue-500 w-6 h-6">
                                                <i class="fas fa-dumbbell text-white text-xs"></i>
                                            </div>
                                            <span class="text-xs font-medium text-blue-700">
                                                {{ getTotalServicios(membresia) }} servicio(s)
                                            </span>
                                        </div>
                                        <!-- Promociones -->
                                        <div v-if="getTotalPromociones(membresia) > 0" 
                                             class="flex items-center gap-1">
                                            <div class="icon-container bg-orange-500 w-6 h-6">
                                                <i class="fas fa-tag text-white text-xs"></i>
                                            </div>
                                            <span class="text-xs font-medium text-orange-700">
                                                {{ getTotalPromociones(membresia) }} promoción(es)
                                            </span>
                                        </div>
                                        <!-- Si no hay items -->
                                        <div v-if="!tieneItems(membresia)" class="text-xs text-gray-500">
                                            Sin servicios ni promociones
                                        </div>
                                    </div>
                                </td>
                                <td class="table-cell">
                                    <div class="flex items-center gap-2">
                                        <div class="icon-container bg-green-500">
                                            <i class="fas fa-user text-white text-xs"></i>
                                        </div>
                                        <div>
                                            <div class="table-cell-title line-clamp-1">{{ getUsuarios(membresia) }}</div>
                                            <div class="table-cell-subtitle">{{ membresia.usuarios_count || 0 }} cliente(s)</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="table-cell">
                                    <div class="space-y-1">
                                        <span 
                                            class="badge" 
                                            :class="{
                                                'bg-green-100 text-green-800': getInfoPago(membresia).color === 'green',
                                                'bg-orange-100 text-orange-800': getInfoPago(membresia).color === 'orange',
                                                'bg-gray-100 text-gray-800': getInfoPago(membresia).color === 'gray'
                                            }"
                                        >
                                            {{ getInfoPago(membresia).estado }}
                                        </span>
                                        <div v-if="getInfoPago(membresia).fecha" class="text-xs text-gray-500">
                                            {{ formatDate(getInfoPago(membresia).fecha) }}
                                        </div>
                                    </div>
                                </td>
                                <td class="table-cell text-right">
                                    <div class="flex items-center justify-end space-x-2">
                                        <Link 
                                            :href="route('membresias.show', membresia.codMembresia)"
                                            class="btn-action btn-view"
                                            title="Ver Detalles"
                                        >
                                            <i class="fas fa-eye text-xs"></i> VER
                                        </Link>
                                        <button
                                            v-if="membresia.pago && !membresia.pago.pagado"
                                            class="btn-action bg-yellow-100 text-yellow-700 hover:bg-yellow-200"
                                            title="Pago Pendiente"
                                        >
                                            <i class="fas fa-exclamation-triangle text-xs"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            <tr v-if="membresias.data.length === 0">
                                <td colspan="8" class="table-cell text-center">
                                    <div class="empty-state">
                                        <i class="fas fa-id-card empty-icon"></i>
                                        <h3 class="empty-title">
                                            {{ filters?.search ? 'No se encontraron resultados' : 'No se encontraron membresías' }}
                                        </h3>
                                        <p class="empty-message">
                                            {{ filters?.search 
                                                ? `No hay membresías que coincidan con "${filters.search}"` 
                                                : 'No hay membresías registradas en el sistema.' 
                                            }}
                                        </p>
                                        <Link 
                                            :href="route('membresias.create')"
                                            class="btn-primary"
                                        >
                                            <i class="fas fa-plus-circle text-xs"></i>
                                            Registrar Primera Membresía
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
            <div v-if="membresias.data && membresias.data.length > 0" class="card-footer">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                    <div class="pagination-info">
                        Mostrando 
                        <span class="pagination-number">{{ membresias.from }}</span> 
                        a 
                        <span class="pagination-number">{{ membresias.to }}</span> 
                        de 
                        <span class="pagination-number">{{ membresias.total }}</span> 
                        membresías
                    </div>
                    <nav class="pagination-nav">
                        <ul class="pagination-list">
                            <li v-for="link in membresias.links" :key="link.label">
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

.badge {
    @apply inline-flex items-center px-2 py-1 rounded-full text-xs font-medium;
}

.icon-container {
    @apply w-8 h-8 rounded-lg flex items-center justify-center flex-shrink-0;
}

.btn-action {
    @apply inline-flex items-center px-3 py-1.5 text-xs font-medium rounded-md transition-colors;
}

.btn-view {
    @apply bg-green-100 text-green-700 hover:bg-green-200;
}

.table-cell-amount {
    @apply font-semibold text-green-600;
}

.line-clamp-1 {
    display: -webkit-box;
    -webkit-line-clamp: 1;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
</style>