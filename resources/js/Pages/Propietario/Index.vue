<script setup>
import { ref, watch, onMounted } from 'vue';
import { router, Link, usePage } from '@inertiajs/vue3';
import Swal from 'sweetalert2';
import TextInput from '@/Components/TextInput.vue';
import plantillamenudir from '@/Layouts/plantillamenudir.vue';

const props = defineProps({
    propietarios: Object,
    filters: Object
});

const page = usePage();
const showModal = ref(false);
const selectedPropietario = ref(null);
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

    if (flash.warning) {
        Swal.fire({
            icon: 'warning',
            title: 'Advertencia',
            text: flash.warning,
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 4000,
            timerProgressBar: true,
            background: '#fffbeb',
            iconColor: '#f59e0b',
            color: '#92400e'
        });
        page.props.flash.warning = null;
    }

    if (flash.info) {
        Swal.fire({
            icon: 'info',
            title: 'Información',
            text: flash.info,
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 3000,
            timerProgressBar: true,
            background: '#f0f9ff',
            iconColor: '#3b82f6',
            color: '#1e40af'
        });
        page.props.flash.info = null;
    }
};

// Observar cambios en los mensajes flash
watch(() => page.props.flash, (newFlash) => {
    if (newFlash.success || newFlash.error || newFlash.warning || newFlash.info) {
        showFlashMessages();
    }
}, { deep: true });

const confirmDelete = (propietario) => {
    selectedPropietario.value = propietario;
    
    // Usar SweetAlert para confirmación de eliminación
    Swal.fire({
        title: '¿Estás seguro?',
        html: `
            <div class="text-left">
                <p class="mb-3">¿Está seguro de que desea eliminar el siguiente propietario?</p>
                <div class="bg-gray-50 p-4 rounded-lg border">
                    <div class="flex items-center gap-3 mb-2">
                        <div class="w-10 h-10 bg-blue-500 rounded-lg flex items-center justify-center">
                            <i class="fas fa-user-shield text-white text-sm"></i>
                        </div>
                        <div>
                            <h4 class="font-semibold text-gray-800">${propietario.nombre} ${propietario.apellidoPaterno} ${propietario.apellidoMaterno}</h4>
                            <p class="text-sm text-gray-600">CI: ${propietario.carnetIdentidad}</p>
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-2 mt-2 text-sm">
                        <div>
                            <span class="font-medium text-gray-700">Email:</span>
                            <p class="text-blue-600">${propietario.email}</p>
                        </div>
                        <div>
                            <span class="font-medium text-gray-700">Celular:</span>
                            <p class="text-gray-700">${propietario.celular}</p>
                        </div>
                        <div>
                            <span class="font-medium text-gray-700">Cargo:</span>
                            <p class="text-gray-700">${propietario.cargo || 'Propietario'}</p>
                        </div>
                        <div>
                            <span class="font-medium text-gray-700">Estado:</span>
                            <span class="${propietario.activo ? 'text-green-600' : 'text-red-600'} font-medium">
                                ${propietario.activo ? 'Activo' : 'Inactivo'}
                            </span>
                        </div>
                    </div>
                </div>
                <div class="mt-4 p-3 bg-red-50 border border-red-200 rounded-lg">
                    <div class="flex items-center gap-2 text-red-700">
                        <i class="fas fa-exclamation-triangle"></i>
                        <span class="font-semibold">Advertencia:</span>
                    </div>
                    <p class="text-red-600 text-sm mt-1">Esta acción no se puede deshacer. El propietario será eliminado permanentemente.</p>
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
            deletePropietario();
        }
    });
};

const deletePropietario = () => {
    if (selectedPropietario.value) {
        router.delete(route('propietario.destroy', selectedPropietario.value.codigo), {
            preserveScroll: true,
            preserveState: true,
            onSuccess: () => {
                // Mostrar mensaje de éxito con SweetAlert
                Swal.fire({
                    icon: 'success',
                    title: '¡Eliminado!',
                    text: 'El propietario ha sido eliminado exitosamente.',
                    toast: true,
                    position: 'top-end',
                    showConfirmButton: false,
                    timer: 3000,
                    timerProgressBar: true
                });
                selectedPropietario.value = null;
            },
            onError: (errors) => {
                // Mostrar mensaje de error con SweetAlert
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'No se pudo eliminar el propietario. Por favor, intente nuevamente.',
                    toast: true,
                    position: 'top-end',
                    showConfirmButton: false,
                    timer: 4000,
                    timerProgressBar: true
                });
            }
        });
    }
};

// Función para cambiar estado del propietario
const toggleStatus = (propietario) => {
    const action = propietario.activo ? 'desactivar' : 'activar';
    
    Swal.fire({
        title: `¿${action.charAt(0).toUpperCase() + action.slice(1)} propietario?`,
        html: `
            <div class="text-left">
                <p class="mb-3">¿Está seguro de que desea ${action} al siguiente propietario?</p>
                <div class="bg-gray-50 p-4 rounded-lg border">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 ${propietario.activo ? 'bg-yellow-500' : 'bg-green-500'} rounded-lg flex items-center justify-center">
                            <i class="fas fa-user-shield text-white text-sm"></i>
                        </div>
                        <div>
                            <h4 class="font-semibold text-gray-800">${propietario.nombre} ${propietario.apellidoPaterno}</h4>
                            <p class="text-sm text-gray-600">CI: ${propietario.carnetIdentidad}</p>
                        </div>
                    </div>
                    <div class="mt-3 p-3 ${propietario.activo ? 'bg-yellow-50 border-yellow-200' : 'bg-green-50 border-green-200'} rounded-lg">
                        <p class="text-sm ${propietario.activo ? 'text-yellow-700' : 'text-green-700'}">
                            <i class="fas fa-info-circle mr-1"></i>
                            ${propietario.activo 
                                ? 'El propietario no podrá acceder al sistema mientras esté desactivado.' 
                                : 'El propietario podrá acceder al sistema nuevamente.'
                            }
                        </p>
                    </div>
                </div>
            </div>
        `,
        icon: propietario.activo ? 'warning' : 'success',
        showCancelButton: true,
        confirmButtonColor: propietario.activo ? '#f59e0b' : '#10b981',
        cancelButtonColor: '#6b7280',
        confirmButtonText: propietario.activo ? 'Sí, desactivar' : 'Sí, activar',
        cancelButtonText: 'Cancelar',
        reverseButtons: true
    }).then((result) => {
        if (result.isConfirmed) {
            router.post(route('propietario.toggle-status', propietario.codigo), {}, {
                preserveScroll: true,
                preserveState: true,
                onSuccess: () => {
                    Swal.fire({
                        icon: 'success',
                        title: '¡Éxito!',
                        text: `Propietario ${action}do exitosamente.`,
                        toast: true,
                        position: 'top-end',
                        showConfirmButton: false,
                        timer: 3000,
                        timerProgressBar: true
                    });
                }
            });
        }
    });
};

// Función de búsqueda mejorada
const search = () => {
    router.get(route('propietario.index'), {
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
    router.get(route('propietario.index'), {}, {
        preserveState: true,
        replace: true
    });
};
</script>

<template>
    <plantillamenudir :auth="$page.props.auth"/>
    <AppLayout title="Gestión de Propietarios">
        <template #header>
            <div class="flex justify-between items-center">
                <div>
                    <h1 class="page-title">
                        <i class="fas fa-user-shield icon-sm"></i>
                        Gestión de Propietarios
                    </h1>
                    <p class="page-subtitle">Administra los propietarios del sistema</p>
                </div>
            </div>
        </template>

        <div class="container">
            <div class="card">
                <div class="flex flex-col md:flex-row md:items-end justify-between gap-2">
                    <div class="flex-1 w-full">
                        <label class="input-label">
                            <i class="fas fa-search mr-1 icon-sm"></i>
                            BUSCAR PROPIETARIOS
                        </label>
                        <div class="flex gap-2 w-full">
                            <TextInput
                                v-model="searchTerm"
                                type="text"
                                class="w-full" 
                                placeholder="Buscar por nombre, apellido, CI, email, cargo..."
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
                                :href="route('propietario.create')" 
                                class="btn-primary whitespace-nowrap"
                            >
                                <i class="fas fa-user-plus text-xs"></i>
                                Nuevo Propietario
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
                            LISTA DE PROPIETARIOS
                        </h3>
                        <span class="badge">
                            Total: {{ propietarios.total }}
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
                                        <i class="fas fa-user-shield icon-sm"></i>
                                        PROPIETARIO
                                    </div>
                                </th>
                                <th class="table-cell">
                                    <div class="flex items-center gap-1">
                                        <i class="fas fa-id-card icon-sm"></i>
                                        CARNET IDENTIDAD
                                    </div>
                                </th>
                                <th class="table-cell">
                                    <div class="flex items-center gap-1">
                                        <i class="fas fa-envelope icon-sm"></i>
                                        EMAIL
                                    </div>
                                </th>
                                <th class="table-cell">
                                    <div class="flex items-center gap-1">
                                        <i class="fas fa-phone icon-sm"></i>
                                        CELULAR
                                    </div>
                                </th>
                                <th class="table-cell text-center">
                                    <div class="flex items-center gap-1 justify-center">
                                        <i class="fas fa-circle icon-sm"></i>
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
                                v-for="propietario in propietarios.data" 
                                :key="propietario.codigo"
                                class="table-row"
                            >
                                <td class="table-cell">
                                    <div class="flex items-center gap-2">
                                        <div class="icon-container bg-blue-500">
                                            <i class="fas fa-user-shield text-white text-xs"></i>
                                        </div>
                                        <div>
                                            <div class="table-cell-title">
                                                {{ propietario.nombre }} {{ propietario.apellidoPaterno }} {{ propietario.apellidoMaterno }}
                                            </div>
                                            <div class="table-cell-subtitle">Propietario</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="table-cell">
                                    <div class="table-cell-description">
                                        {{ propietario.carnetIdentidad }}
                                    </div>
                                </td>
                                <td class="table-cell">
                                    <div class="table-cell-email">
                                        {{ propietario.email }}
                                    </div>
                                </td>
                                <td class="table-cell">
                                    <div class="table-cell-phone">
                                        {{ propietario.celular }}
                                    </div>
                                </td>
                                <td class="table-cell text-center">
                                    <button
                                        @click="toggleStatus(propietario)"
                                        :class="{
                                            'badge-success': propietario.activo,
                                            'badge-danger': !propietario.activo
                                        }"
                                        class="cursor-pointer transition-all hover:scale-105"
                                        :title="propietario.activo ? 'Click para desactivar' : 'Click para activar'"
                                    >
                                        {{ propietario.activo ? 'Activo' : 'Inactivo' }}
                                    </button>
                                </td>
                                <td class="table-cell text-right">
                                    <div class="flex items-center justify-end gap-1">
                                        <Link 
                                            :href="route('propietario.edit', propietario.codigo)"
                                            class="btn-action btn-edit"
                                            title="Editar Propietario"
                                        >
                                            <i class="fas fa-edit text-xs"></i> EDITAR
                                        </Link>
                                        <button
                                            @click="confirmDelete(propietario)"
                                            class="btn-action btn-delete"
                                            title="Eliminar Propietario"
                                        >
                                            <i class="fas fa-trash-alt text-xs"></i> ELIMINAR
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            <tr v-if="propietarios.data.length === 0">
                                <td colspan="8" class="table-cell text-center">
                                    <div class="empty-state">
                                        <i class="fas fa-user-shield empty-icon"></i>
                                        <h3 class="empty-title">
                                            {{ filters?.search ? 'No se encontraron resultados' : 'No se encontraron propietarios' }}
                                        </h3>
                                        <p class="empty-message">
                                            {{ filters?.search 
                                                ? `No hay propietarios que coincidan con "${filters.search}"` 
                                                : 'No hay propietarios registrados en el sistema.' 
                                            }}
                                        </p>
                                        <Link 
                                            :href="route('propietario.create')"
                                            class="btn-primary"
                                        >
                                            <i class="fas fa-user-plus text-xs"></i>
                                            Crear Primer Propietario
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
            <div v-if="propietarios.data && propietarios.data.length > 0" class="card-footer">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                    <div class="pagination-info">
                        Mostrando 
                        <span class="pagination-number">{{ propietarios.from }}</span> 
                        a 
                        <span class="pagination-number">{{ propietarios.to }}</span> 
                        de 
                        <span class="pagination-number">{{ propietarios.total }}</span> 
                        propietarios
                    </div>
                    <nav class="pagination-nav">
                        <ul class="pagination-list">
                            <li v-for="link in propietarios.links" :key="link.label">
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
.badge-success {
    @apply bg-green-100 text-green-800 px-3 py-1 rounded-full text-xs font-medium;
}

.badge-danger {
    @apply bg-red-100 text-red-800 px-3 py-1 rounded-full text-xs font-medium;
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

/* Efectos hover para botones de estado */
.cursor-pointer:hover {
    transform: scale(1.05);
    transition: transform 0.2s ease;
}

.icon-container {
    @apply w-8 h-8 rounded-lg flex items-center justify-center;
}
</style>