<template>
    <plantillamenudir :auth="$page.props.auth"/>
    <AppLayout title="Precios de Servicio">
        <template #header>
            <div class="flex justify-between items-center">
                <div>
                    <h1 class="page-title">
                        <i class="fas fa-dollar-sign icon-sm"></i>
                        Precios de Servicio
                    </h1>
                    <p class="page-subtitle">Gestión de precios para {{ servicio.nombre }}</p>
                </div>
                <Link 
                    :href="route('servicio.index')" 
                    class="btn-secondary"
                >
                    <i class="fas fa-arrow-left text-xs"></i>
                    Volver a Servicios
                </Link>
            </div>
        </template>

        <div class="container">
            <!-- Tarjeta de Información del Servicio -->
            <div class="card mb-6">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-dumbbell icon-sm"></i>
                        INFORMACIÓN DEL SERVICIO
                    </h3>
                </div>
                <div class="p-6">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div class="info-item">
                            <label class="info-label">Código:</label>
                            <span class="info-value">{{ servicio.codServicio }}</span>
                        </div>
                        <div class="info-item">
                            <label class="info-label">Nombre:</label>
                            <span class="info-value">{{ servicio.nombre }}</span>
                        </div>
                        <div class="info-item">
                            <label class="info-label">Estado:</label>
                            <span 
                                class="badge" 
                                :class="servicio.estado ? 'badge-success' : 'badge-error'"
                            >
                                {{ servicio.estado ? 'ACTIVO' : 'INACTIVO' }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tarjeta de Búsqueda y Acciones -->
            <div class="card">
                <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
                    <div class="flex-1 w-full">
                        <label class="input-label">
                            <i class="fas fa-search mr-1 icon-sm"></i>
                            BUSCAR PRECIOS
                        </label>
                        <div class="flex gap-2 w-full">
                            <TextInput
                                v-model="searchTerm"
                                type="text"
                                class="w-full" 
                                placeholder="Buscar por tipo de precio..."
                                @keyup.enter="search"
                            />
                            <button
                                @click="resetSearch"
                                class="btn-secondary-index whitespace-nowrap"
                            >
                                <i class="fas fa-sync-alt text-xs"></i>
                                Limpiar
                            </button>
                            <Link 
                                :href="route('precio-servicio.create', servicio.codServicio)" 
                                class="btn-primary whitespace-nowrap"
                            >
                                <i class="fas fa-plus text-xs"></i>
                                Nuevo Precio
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
                            LISTA DE PRECIOS DEL SERVICIO
                        </h3>
                        <span class="badge">
                            Total: {{ precios.total }}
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
                                        <i class="fas fa-tag icon-sm"></i>
                                        TIPO
                                    </div>
                                </th>
                                <th class="table-cell">
                                    <div class="flex items-center gap-1">
                                        <i class="fas fa-money-bill-wave icon-sm"></i>
                                        PRECIO (Bs.)
                                    </div>
                                </th>
                                <th class="table-cell">
                                    <div class="flex items-center gap-1">
                                        <i class="fas fa-chart-line icon-sm"></i>
                                        ESTADO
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
                                v-for="precio in precios.data" 
                                :key="precio.codPrecioServicio"
                                class="table-row"
                            >
                                <td class="table-cell">
                                    <div class="badge-secondary">
                                        {{ precio.codPrecioServicio }}
                                    </div>
                                </td>
                                <td class="table-cell">
                                    <div class="table-cell-title">
                                        {{ precio.tipo }}
                                    </div>
                                </td>
                                <td class="table-cell">
                                    <div class="table-cell-title text-green-600 font-semibold">
                                        Bs {{ formatPrice(precio.precio) }}
                                    </div>
                                </td>
                                <td class="table-cell">
                                    <span 
                                        class="badge" 
                                        :class="precio.estado ? 'badge-success' : 'badge-error'"
                                    >
                                        {{ precio.estado ? 'ACTIVO' : 'INACTIVO' }}
                                    </span>
                                </td>
                                <td class="table-cell text-right">
                                    <div class="flex items-center justify-end gap-1">
                                        <Link 
                                            :href="route('precio-servicio.edit', [servicio.codServicio, precio.codPrecioServicio])"
                                            class="btn-action btn-edit"
                                            title="Editar Precio"
                                        >
                                            <i class="fas fa-edit text-xs"></i> EDITAR
                                        </Link>
                                        <button
                                            @click="confirmDelete(precio)"
                                            class="btn-action btn-delete"
                                            title="Eliminar Precio"
                                        >
                                            <i class="fas fa-trash-alt text-xs"></i> ELIMINAR
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            <tr v-if="precios.data.length === 0">
                                <td colspan="5" class="table-cell text-center">
                                    <div class="empty-state">
                                        <i class="fas fa-dollar-sign empty-icon"></i>
                                        <h3 class="empty-title">
                                            {{ filters?.search ? 'No se encontraron resultados' : 'No se encontraron precios' }}
                                        </h3>
                                        <p class="empty-message">
                                            {{ filters?.search 
                                                ? `No hay precios que coincidan con "${filters.search}"` 
                                                : 'No hay precios registrados para este servicio.' 
                                            }}
                                        </p>
                                        <Link 
                                            :href="route('precio-servicio.create', servicio.codServicio)"
                                            class="btn-primary"
                                        >
                                            <i class="fas fa-plus text-xs"></i>
                                            Crear Primer Precio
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
            <div v-if="precios.data && precios.data.length > 0" class="card-footer">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                    <div class="pagination-info">
                        Mostrando 
                        <span class="pagination-number">{{ precios.from }}</span> 
                        a 
                        <span class="pagination-number">{{ precios.to }}</span> 
                        de 
                        <span class="pagination-number">{{ precios.total }}</span> 
                        precios
                    </div>
                    <nav class="pagination-nav">
                        <ul class="pagination-list">
                            <li v-for="link in precios.links" :key="link.label">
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

<script setup>
import { ref, watch, onMounted } from 'vue';
import { router, Link, usePage } from '@inertiajs/vue3';
import Swal from 'sweetalert2';
import TextInput from '@/Components/TextInput.vue';
import plantillamenudir from '@/Layouts/plantillamenudir.vue';

const props = defineProps({
    precios: Object,
    servicio: Object,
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
            timer: 4000,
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

const confirmDelete = (precio) => {
    Swal.fire({
        title: '¿Estás seguro?',
        html: `
            <div class="text-left">
                <p class="mb-3">¿Está seguro de que desea eliminar el siguiente precio?</p>
                <div class="bg-gray-50 p-4 rounded-lg border">
                    <div class="grid grid-cols-2 gap-4 text-sm">
                        <div>
                            <span class="font-medium text-gray-700">Tipo:</span>
                            <p class="text-gray-800">${precio.tipo}</p>
                        </div>
                        <div>
                            <span class="font-medium text-gray-700">Precio:</span>
                            <p class="text-gray-800 font-semibold">Bs ${formatPrice(precio.precio)}</p>
                        </div>
                        <div>
                            <span class="font-medium text-gray-700">Estado:</span>
                            <p class="text-gray-800">
                                <span class="${precio.estado ? 'text-green-600' : 'text-red-600'} font-semibold">
                                    ${precio.estado ? 'ACTIVO' : 'INACTIVO'}
                                </span>
                            </p>
                        </div>
                        <div>
                            <span class="font-medium text-gray-700">Servicio:</span>
                            <p class="text-gray-800">${props.servicio.nombre}</p>
                        </div>
                    </div>
                </div>
                <div class="mt-4 p-3 bg-red-50 border border-red-200 rounded-lg">
                    <div class="flex items-center gap-2 text-red-700">
                        <i class="fas fa-exclamation-triangle"></i>
                        <span class="font-semibold">Advertencia:</span>
                    </div>
                    <p class="text-red-600 text-sm mt-1">Esta acción no se puede deshacer. El precio será eliminado permanentemente.</p>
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
        width: '600px'
    }).then((result) => {
        if (result.isConfirmed) {
            deletePrecio(precio);
        }
    });
};

const deletePrecio = (precio) => {
    router.delete(route('precio-servicio.destroy', [props.servicio.codServicio, precio.codPrecioServicio]), {
        preserveScroll: true,
        preserveState: true,
        onSuccess: () => {
            Swal.fire({
                icon: 'success',
                title: '¡Eliminado!',
                text: 'El precio ha sido eliminado exitosamente.',
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 3000,
                timerProgressBar: true
            });
        },
        onError: (errors) => {
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'No se pudo eliminar el precio. Por favor, intente nuevamente.',
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 4000,
                timerProgressBar: true
            });
        }
    });
};

// Función para formatear precio
const formatPrice = (price) => {
    return parseFloat(price).toFixed(2);
};

// Función de búsqueda
const search = () => {
    router.get(route('precio-servicio.index', props.servicio.codServicio), {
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
    router.get(route('precio-servicio.index', props.servicio.codServicio), {}, {
        preserveState: true,
        replace: true
    });
};
</script>

<style scoped>
.info-item {
    @apply flex flex-col;
}

.info-label {
    @apply text-sm font-medium text-gray-500 mb-1;
}

.info-value {
    @apply text-base font-semibold text-gray-800;
}

/* Estilos para badges */
.badge-success {
    @apply bg-green-100 text-green-800 px-3 py-1 rounded-full text-xs font-medium;
}

.badge-error {
    @apply bg-red-100 text-red-800 px-3 py-1 rounded-full text-xs font-medium;
}

.badge-secondary {
    @apply bg-gray-100 text-gray-800 px-3 py-1 rounded-full text-xs font-medium;
}

/* Estilos para botones de acción */
.btn-action {
    @apply px-3 py-2 rounded-lg text-xs font-medium transition-all duration-200 flex items-center gap-1;
}

.btn-edit {
    @apply bg-blue-100 text-blue-700 hover:bg-blue-200 border border-blue-200;
}

.btn-delete {
    @apply bg-red-100 text-red-700 hover:bg-red-200 border border-red-200;
}
</style>