<script setup>
import { ref, watch, onMounted } from 'vue';
import { router, Link, usePage } from '@inertiajs/vue3';
import Swal from 'sweetalert2';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import DialogModal from '@/Components/DialogModal.vue';
import TextInput from '@/Components/TextInput.vue';
import plantillamenudir from '@/Layouts/plantillamenudir.vue';

const props = defineProps({
    servicios: Object,
    filters: Object
});

const page = usePage();
const showModal = ref(false);
const selectedServicio = ref(null);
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
        // Determinar el tipo de error para mostrar diferentes estilos
        let icon = 'error';
        let background = '#fef2f2';
        let iconColor = '#ef4444';
        let title = 'Error';
        
        // Detectar mensajes específicos para personalizar la alerta
        if (flash.error.includes('clientes asociados')) {
            icon = 'warning';
            background = '#fffbeb';
            iconColor = '#f59e0b';
            title = 'No se puede eliminar';
        } else if (flash.error.includes('registros relacionados')) {
            icon = 'info';
            background = '#eff6ff';
            iconColor = '#3b82f6';
            title = 'Relaciones detectadas';
        }

        Swal.fire({
            icon: icon,
            title: title,
            text: flash.error,
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 5000, // Más tiempo para mensajes importantes
            timerProgressBar: true,
            background: background,
            iconColor: iconColor,
            color: icon === 'warning' ? '#92400e' : 
                   icon === 'info' ? '#1e40af' : '#7f1d1d'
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

const confirmDelete = (servicio) => {
    selectedServicio.value = servicio;
    
    // Usar SweetAlert para confirmación de eliminación
    Swal.fire({
        title: '¿Estás seguro?',
        html: `
            <div class="text-left">
                <p class="mb-3">¿Está seguro de que desea eliminar el siguiente servicio?</p>
                <div class="bg-gray-50 p-4 rounded-lg border">
                    <div class="flex items-center gap-3 mb-2">
                        <div class="w-10 h-10 bg-blue-500 rounded-lg flex items-center justify-center">
                            <i class="fas fa-dumbbell text-white text-sm"></i>
                        </div>
                        <div>
                            <h4 class="font-semibold text-gray-800">${servicio.nombre}</h4>
                            <p class="text-sm text-gray-600">Código: #${servicio.codServicio}</p>
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-4 mt-3">
                        <div>
                            <span class="text-xs text-gray-500">Precio:</span>
                            <p class="text-sm font-semibold text-green-600">Bs. ${parseFloat(servicio.precio).toFixed(2)}</p>
                        </div>
                        <div>
                            <span class="text-xs text-gray-500">Estado:</span>
                            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium ${
                                servicio.estado ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'
                            }">
                                <i class="fas fa-circle text-xs mr-1 ${
                                    servicio.estado ? 'text-green-500' : 'text-red-500'
                                }"></i>
                                ${servicio.estado ? 'Activo' : 'Inactivo'}
                            </span>
                        </div>
                    </div>
                    <p class="text-sm text-gray-700 mt-2">${servicio.descripcion || 'Sin descripción'}</p>
                </div>
                <div class="mt-4 p-3 bg-red-50 border border-red-200 rounded-lg">
                    <div class="flex items-center gap-2 text-red-700">
                        <i class="fas fa-exclamation-triangle"></i>
                        <span class="font-semibold">Advertencia:</span>
                    </div>
                    <p class="text-red-600 text-sm mt-1">Esta acción no se puede deshacer. El servicio será eliminado permanentemente y no podrá ser recuperado.</p>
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
            deleteServicio();
        }
    });
};

const deleteServicio = () => {
    if (selectedServicio.value) {
        router.delete(route('servicio.destroy', selectedServicio.value.codServicio), {
            preserveScroll: true,
            preserveState: true,
            onSuccess: (page) => {
                // Verificar si hay un mensaje de éxito en la respuesta
                if (page.props.flash.success) {
                    Swal.fire({
                        icon: 'success',
                        title: '¡Eliminado!',
                        text: page.props.flash.success,
                        toast: true,
                        position: 'top-end',
                        showConfirmButton: false,
                        timer: 3000,
                        timerProgressBar: true
                    });
                }
                selectedServicio.value = null;
            },
            onError: (errors) => {
            }
        });
    }
};

const search = () => {
    router.get(route('servicio.index'), {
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
    router.get(route('servicio.index'), {}, {
        preserveState: true,
        replace: true
    });
};

// Función para cambiar estado del servicio
const toggleEstado = (servicio) => {
    const nuevoEstado = !servicio.estado;
    const actionText = nuevoEstado ? 'activar' : 'desactivar';
    
    Swal.fire({
        title: `¿${nuevoEstado ? 'Activar' : 'Desactivar'} servicio?`,
        html: `
            <div class="text-left">
                <p class="mb-3">¿Está seguro de que desea ${actionText} el siguiente servicio?</p>
                <div class="bg-gray-50 p-4 rounded-lg border">
                    <div class="flex items-center gap-3 mb-2">
                        <div class="w-10 h-10 bg-blue-500 rounded-lg flex items-center justify-center">
                            <i class="fas fa-dumbbell text-white text-sm"></i>
                        </div>
                        <div>
                            <h4 class="font-semibold text-gray-800">${servicio.nombre}</h4>
                            <p class="text-sm text-gray-600">Código: #${servicio.codServicio}</p>
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-4 mt-3">
                        <div>
                            <span class="text-xs text-gray-500">Precio:</span>
                            <p class="text-sm font-semibold text-green-600">Bs. ${parseFloat(servicio.precio).toFixed(2)}</p>
                        </div>
                        <div>
                            <span class="text-xs text-gray-500">Estado actual:</span>
                            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium ${
                                servicio.estado ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'
                            }">
                                ${servicio.estado ? 'Activo' : 'Inactivo'}
                            </span>
                        </div>
                    </div>
                </div>
                <div class="mt-4 p-3 ${
                    nuevoEstado ? 'bg-green-50 border-green-200' : 'bg-yellow-50 border-yellow-200'
                } rounded-lg border">
                    <div class="flex items-center gap-2 ${
                        nuevoEstado ? 'text-green-700' : 'text-yellow-700'
                    }">
                        <i class="fas fa-info-circle"></i>
                        <span class="font-semibold">Información:</span>
                    </div>
                    <p class="${
                        nuevoEstado ? 'text-green-600' : 'text-yellow-600'
                    } text-sm mt-1">
                        ${nuevoEstado 
                            ? 'El servicio estará disponible para los clientes.' 
                            : 'El servicio no estará disponible temporalmente.'
                        }
                    </p>
                </div>
            </div>
        `,
        icon: nuevoEstado ? 'success' : 'warning',
        iconColor: nuevoEstado ? '#10b981' : '#f59e0b',
        showCancelButton: true,
        confirmButtonColor: nuevoEstado ? '#10b981' : '#f59e0b',
        cancelButtonColor: '#6b7280',
        confirmButtonText: nuevoEstado ? 'Sí, activar' : 'Sí, desactivar',
        cancelButtonText: 'Cancelar',
        reverseButtons: true,
        width: '600px'
    }).then((result) => {
        if (result.isConfirmed) {
            router.patch(route('servicio.updateEstado', servicio.codServicio), {
                estado: nuevoEstado
            }, {
                preserveScroll: true,
                preserveState: true,
                onSuccess: () => {
                    Swal.fire({
                        icon: 'success',
                        title: `¡Servicio ${nuevoEstado ? 'activado' : 'desactivado'}!`,
                        text: `El servicio ha sido ${nuevoEstado ? 'activado' : 'desactivado'} correctamente.`,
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

// Función para mostrar confirmación antes de acciones importantes
const confirmAction = (action, title, message, confirmText = 'Confirmar') => {
    return Swal.fire({
        title: title,
        text: message,
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#3b82f6',
        cancelButtonColor: '#6b7280',
        confirmButtonText: confirmText,
        cancelButtonText: 'Cancelar',
        reverseButtons: true
    });
};

// Función para formatear precio
const formatPrecio = (precio) => {
    return parseFloat(precio).toFixed(2);
};
</script>

<template>
    <plantillamenudir />
    <AppLayout title="Gestión de Servicios">
        <template #header>
            <div class="flex justify-between items-center">
                <div>
                    <h1 class="page-title">
                        <i class="fas fa-dumbbell icon-sm"></i>
                        Gestión de Servicios
                    </h1>
                    <p class="page-subtitle">Administra los servicios del gimnasio</p>
                </div>
            </div>
        </template>

        <div class="container">
            <div class="card">
                <div class="flex flex-col md:flex-row md:items-end justify-between gap-2">
                    <div class="flex-1 w-full">
                        <label class="input-label">
                            <i class="fas fa-search mr-1 icon-sm"></i>
                            BUSCAR SERVICIOS
                        </label>
                        <div class="flex gap-2 w-full">
                            <TextInput
                                v-model="searchTerm"
                                type="text"
                                class="w-full" 
                                placeholder="Buscar por nombre, descripción"
                                @keyup.enter="search"
                            />
                            <button
                                @click="resetSearch"
                                class="btn-secondary-index whitespace-nowrap"
                            >
                                <i class="fas fa-sync-alt text-xs"></i>
                                Limpiar
                            </button>
                            <!-- BOTÓN NUEVO SERVICIO -->
                            <Link 
                                :href="route('servicio.create')" 
                                class="btn-primary whitespace-nowrap"
                            >
                                <i class="fas fa-plus-circle text-xs"></i>
                                Nuevo Servicio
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
                            <i class="fas fa-list icon-sm"></i>
                            LISTA DE SERVICIOS
                        </h3>
                        <div class="flex items-center gap-4">
                            <span class="badge">
                                Total: {{ servicios.total }}
                            </span>
                            <div class="text-sm text-gray-600">
                                <i class="fas fa-dollar-sign text-green-500 mr-1"></i>
                                Precios en Bs.
                            </div>
                        </div>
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
                                        <i class="fas fa-dumbbell icon-sm"></i>
                                        NOMBRE
                                    </div>
                                </th>
                                <th class="table-cell">
                                    <div class="flex items-center gap-1">
                                        <i class="fas fa-align-left icon-sm"></i>
                                        DESCRIPCIÓN
                                    </div>
                                </th>
                                <th class="table-cell">
                                    <div class="flex items-center gap-1">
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
                                v-for="servicio in servicios.data" 
                                :key="servicio.codServicio"
                                class="table-row"
                            >
                                <td class="table-cell">
                                    <div class="badge-secondary">
                                        #{{ servicio.codServicio }}
                                    </div>
                                </td>
                                <td class="table-cell">
                                    <div class="flex items-center gap-2">
                                        <div class="icon-container bg-blue-500">
                                            <i class="fas fa-dumbbell text-white text-xs"></i>
                                        </div>
                                        <div>
                                            <div class="table-cell-title">{{ servicio.nombre }}</div>
                                            <div class="table-cell-subtitle">Servicio</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="table-cell">
                                    <div class="table-cell-description">
                                        {{ servicio.descripcion || 'Sin descripción' }}
                                    </div>
                                </td>
                                <td class="table-cell">
                                    <button
                                        @click="toggleEstado(servicio)"
                                        :class="{
                                            'badge-success': servicio.estado,
                                            'badge-danger': !servicio.estado
                                        }"
                                        class="badge-status"
                                        :title="servicio.estado ? 'Click para desactivar' : 'Click para activar'"
                                    >
                                        <i class="fas fa-circle text-xs mr-1"></i>
                                        {{ servicio.estado ? 'ACTIVO' : 'INACTIVO' }}
                                    </button>
                                </td>
                                <td class="table-cell text-right">
                                    <div class="flex items-center justify-end gap-1">
                                        <Link 
                                            :href="route('servicio.edit', servicio.codServicio)"
                                            class="btn-action btn-edit"
                                            title="Editar Servicio"
                                        >
                                            <i class="fas fa-edit text-xs"></i> EDITAR
                                        </Link>
                                        <button
                                            @click="confirmDelete(servicio)"
                                            class="btn-action btn-delete"
                                            title="Eliminar Servicio"
                                        >
                                            <i class="fas fa-trash-alt text-xs"></i> ELIMINAR
                                        </button>
                                        <Link 
                                            :href="route('precio-servicio.index', servicio.codServicio)" 
                                            class="btn-action btn-edit"
                                            title="Ver precios"
                                        >
                                            <i class="fas fa-dollar-sign text-xs"></i>
                                            Ver Precios
                                        </Link>
                                        <Link 
    :href="route('calendario.index', servicio.codServicio)"
    class="btn-action bg-blue-100 text-blue-700 hover:bg-blue-200"
    title="Ver Calendario del Servicio"
>
    <i class="fas fa-calendar-alt text-xs"></i>
    VER CALENDARIO
</Link>
                                    </div>
                                </td>
                            </tr>
                            <tr v-if="servicios.data.length === 0">
                                <td colspan="6" class="table-cell text-center">
                                    <div class="empty-state">
                                        <i class="fas fa-dumbbell empty-icon"></i>
                                        <h3 class="empty-title">
                                            {{ filters?.search ? 'No se encontraron resultados' : 'No se encontraron servicios' }}
                                        </h3>
                                        <p class="empty-message">
                                            {{ filters?.search 
                                                ? `No hay servicios que coincidan con "${filters.search}"` 
                                                : 'No hay servicios registrados en el sistema.' 
                                            }}
                                        </p>
                                        <Link 
                                            :href="route('servicio.create')"
                                            class="btn-primary"
                                        >
                                            <i class="fas fa-plus-circle text-xs"></i>
                                            Crear Primer Servicio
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
            <div v-if="servicios.data && servicios.data.length > 0" class="card-footer">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                    <div class="pagination-info">
                        Mostrando 
                        <span class="pagination-number">{{ servicios.from }}</span> 
                        a 
                        <span class="pagination-number">{{ servicios.to }}</span> 
                        de 
                        <span class="pagination-number">{{ servicios.total }}</span> 
                        servicios
                    </div>
                    <nav class="pagination-nav">
                        <ul class="pagination-list">
                            <li v-for="link in servicios.links" :key="link.label">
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

.badge-status {
    @apply inline-flex items-center px-3 py-1 rounded-full text-xs font-medium transition-colors cursor-pointer;
}

.badge-success {
    @apply bg-green-100 text-green-800 hover:bg-green-200;
}

.badge-danger {
    @apply bg-red-100 text-red-800 hover:bg-red-200;
}

.icon-container {
    @apply w-8 h-8 rounded-lg flex items-center justify-center;
}

.btn-action {
    @apply inline-flex items-center px-3 py-1.5 text-xs font-medium rounded-md transition-colors;
}

.btn-edit {
      @apply bg-red-100 text-red-700 hover:bg-red-200;
}

.btn-delete {
    @apply bg-red-100 text-red-700 hover:bg-red-200;
}

/* Estilos para el precio */
.price-container {
    @apply flex items-center gap-1 bg-green-50 px-3 py-2 rounded-lg border border-green-200;
}

.price-currency {
    @apply text-xs text-green-600 font-medium;
}

.price-amount {
    @apply text-sm font-bold text-green-700;
}

.price-indicator {
    @apply w-6 h-6 rounded-full flex items-center justify-center bg-white border;
}

.price-low {
    @apply border-green-200;
}

.price-medium {
    @apply border-yellow-200;
}

.price-high {
    @apply border-red-200;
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