<template>
    <plantillamenudir :auth="$page.props.auth"/>
    <AppLayout title="Horarios del Servicio">
        <template #header>
            <div class="flex justify-between items-center">
                <div class="flex items-center gap-4">
                    <!-- Botón Atrás -->
                    <Link 
                        :href="route('servicio.index')" 
                        class="btn-back"
                        title="Volver a Servicios"
                    >
                        <i class="fas fa-arrow-left text-sm"></i>
                    </Link>
                    <div>
                        <h1 class="page-title">
                            <i class="fas fa-calendar-alt icon-sm"></i>
                            Horarios del Servicio
                        </h1>
                        <p class="page-subtitle">Gestión de horarios para {{ servicio.nombre }}</p>
                    </div>
                </div>
                <Link 
                    :href="route('servicio.index')" 
                    class="btn-secondary"
                >
                    <i class="fas fa-list text-xs"></i>
                    Ver Todos los Servicios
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
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                        <div class="info-item">
                            <label class="info-label">Código:</label>
                            <span class="info-value">#{{ servicio.codServicio }}</span>
                        </div>
                        <div class="info-item">
                            <label class="info-label">Nombre:</label>
                            <span class="info-value">{{ servicio.nombre }}</span>
                        </div>
                        <div class="info-item">
                            <label class="info-label">Estado:</label>
                            <span :class="servicio.estado ? 'badge-success' : 'badge-danger'" class="badge">
                                {{ servicio.estado ? 'ACTIVO' : 'INACTIVO' }}
                            </span>
                        </div>
                    </div>
                    <div class="mt-4">
                        <label class="info-label">Descripción:</label>
                        <p class="text-gray-700 mt-1">{{ servicio.descripcion || 'Sin descripción' }}</p>
                    </div>
                </div>
            </div>

            <!-- Tarjeta de Búsqueda y Acciones -->
            <div class="card">
                <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
                    <div class="flex-1 w-full">
                        <label class="input-label">
                            <i class="fas fa-search mr-1 icon-sm"></i>
                            BUSCAR HORARIOS
                        </label>
                        <div class="flex gap-2 w-full">
                            <TextInput
                                v-model="searchTerm"
                                type="text"
                                class="w-full" 
                                placeholder="Buscar por día de la semana..."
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
                                :href="route('calendario.create', servicio.codServicio)" 
                                class="btn-primary whitespace-nowrap"
                            >
                                <i class="fas fa-plus text-xs"></i>
                                Nuevo Horario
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
                            <i class="fas fa-clock icon-sm"></i>
                            HORARIOS DEL SERVICIO
                        </h3>
                        <span class="badge">
                            Total: {{ calendarios.total }}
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
                                        <i class="fas fa-calendar-day icon-sm"></i>
                                        DÍA
                                    </div>
                                </th>
                                <th class="table-cell">
                                    <div class="flex items-center gap-1">
                                        <i class="fas fa-clock icon-sm"></i>
                                        HORARIO
                                    </div>
                                </th>
                                <th class="table-cell">
                                    <div class="flex items-center gap-1">
                                        <i class="fas fa-users icon-sm"></i>
                                        CUPO MÁXIMO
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
                                v-for="calendario in calendarios.data" 
                                :key="calendario.codCalendario"
                                class="table-row"
                            >
                                <td class="table-cell">
                                    <div class="badge-secondary">
                                        {{ calendario.codCalendario }}
                                    </div>
                                </td>
                                <td class="table-cell">
                                    <div class="table-cell-title">
                                        {{ calendario.diaSemana }}
                                    </div>
                                </td>
                                <td class="table-cell">
                                    <div class="table-cell-description">
                                        {{ formatTime(calendario.horaInicio) }} - {{ formatTime(calendario.horaFin) }}
                                    </div>
                                </td>
                                <td class="table-cell">
                                    <div class="flex items-center gap-2">
                                        <i class="fas fa-user-friends text-blue-500 text-sm"></i>
                                        <span class="font-semibold text-gray-700">{{ calendario.cupoMaximo }} personas</span>
                                    </div>
                                </td>
                                <td class="table-cell">
                                    <button
                                        @click="toggleEstado(calendario)"
                                        :class="calendario.estado ? 'badge-success' : 'badge-danger'"
                                        class="badge-status"
                                        :title="calendario.estado ? 'Click para desactivar' : 'Click para activar'"
                                    >
                                        <i class="fas fa-circle text-xs mr-1"></i>
                                        {{ calendario.estado ? 'ACTIVO' : 'INACTIVO' }}
                                    </button>
                                </td>
                                <td class="table-cell text-right">
                                    <div class="flex items-center justify-end gap-1">
                                        <Link 
                                            :href="route('calendario.edit', [servicio.codServicio, calendario.codCalendario])"
                                            class="btn-action btn-edit"
                                            title="Editar Horario"
                                        >
                                            <i class="fas fa-edit text-xs"></i> EDITAR
                                        </Link>
                                        <button
                                            @click="confirmDelete(calendario)"
                                            class="btn-action btn-delete"
                                            title="Eliminar Horario"
                                        >
                                            <i class="fas fa-trash-alt text-xs"></i> ELIMINAR
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            <tr v-if="calendarios.data.length === 0">
                                <td colspan="6" class="table-cell text-center">
                                    <div class="empty-state">
                                        <i class="fas fa-calendar-times empty-icon"></i>
                                        <h3 class="empty-title">
                                            {{ filters?.search ? 'No se encontraron resultados' : 'No se encontraron horarios' }}
                                        </h3>
                                        <p class="empty-message">
                                            {{ filters?.search 
                                                ? `No hay horarios que coincidan con "${filters.search}"` 
                                                : 'No hay horarios registrados para este servicio.' 
                                            }}
                                        </p>
                                        <Link 
                                            :href="route('calendario.create', servicio.codServicio)"
                                            class="btn-primary"
                                        >
                                            <i class="fas fa-plus text-xs"></i>
                                            Crear Primer Horario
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
            <div v-if="calendarios.data && calendarios.data.length > 0" class="card-footer">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                    <div class="pagination-info">
                        Mostrando 
                        <span class="pagination-number">{{ calendarios.from }}</span> 
                        a 
                        <span class="pagination-number">{{ calendarios.to }}</span> 
                        de 
                        <span class="pagination-number">{{ calendarios.total }}</span> 
                        horarios
                    </div>
                    <nav class="pagination-nav">
                        <ul class="pagination-list">
                            <li v-for="link in calendarios.links" :key="link.label">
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
    calendarios: Object,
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

const confirmDelete = (calendario) => {
    Swal.fire({
        title: '¿Estás seguro?',
        html: `
            <div class="text-left">
                <p class="mb-3">¿Está seguro de que desea eliminar el siguiente horario?</p>
                <div class="bg-gray-50 p-4 rounded-lg border">
                    <div class="grid grid-cols-1 gap-3 text-sm">
                        <div>
                            <span class="font-medium text-gray-700">Día:</span>
                            <p class="text-gray-800 font-semibold">${calendario.diaSemana}</p>
                        </div>
                        <div>
                            <span class="font-medium text-gray-700">Horario:</span>
                            <p class="text-gray-800 font-semibold">${formatTime(calendario.horaInicio)} - ${formatTime(calendario.horaFin)}</p>
                        </div>
                        <div>
                            <span class="font-medium text-gray-700">Cupo Máximo:</span>
                            <p class="text-gray-800">${calendario.cupoMaximo} personas</p>
                        </div>
                        <div>
                            <span class="font-medium text-gray-700">Estado:</span>
                            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium ${
                                calendario.estado ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'
                            }">
                                ${calendario.estado ? 'ACTIVO' : 'INACTIVO'}
                            </span>
                        </div>
                    </div>
                </div>
                <div class="mt-4 p-3 bg-red-50 border border-red-200 rounded-lg">
                    <div class="flex items-center gap-2 text-red-700">
                        <i class="fas fa-exclamation-triangle"></i>
                        <span class="font-semibold">Advertencia:</span>
                    </div>
                    <p class="text-red-600 text-sm mt-1">Esta acción no se puede deshacer. El horario será eliminado permanentemente.</p>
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
            deleteCalendario(calendario);
        }
    });
};

const deleteCalendario = (calendario) => {
    router.delete(route('calendario.destroy', [props.servicio.codServicio, calendario.codCalendario]), {
        preserveScroll: true,
        preserveState: true,
        onSuccess: () => {
            Swal.fire({
                icon: 'success',
                title: '¡Eliminado!',
                text: 'El horario ha sido eliminado exitosamente.',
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
                text: 'No se pudo eliminar el horario. Por favor, intente nuevamente.',
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 4000,
                timerProgressBar: true
            });
        }
    });
};

// Función para cambiar estado del horario
const toggleEstado = (calendario) => {
    const nuevoEstado = !calendario.estado;
    
    Swal.fire({
        title: `¿${nuevoEstado ? 'Activar' : 'Desactivar'} horario?`,
        html: `
            <div class="text-left">
                <p class="mb-3">¿Está seguro de que desea ${nuevoEstado ? 'activar' : 'desactivar'} el siguiente horario?</p>
                <div class="bg-gray-50 p-4 rounded-lg border">
                    <div class="grid grid-cols-1 gap-2 text-sm">
                        <div>
                            <span class="font-medium text-gray-700">Día:</span>
                            <p class="text-gray-800 font-semibold">${calendario.diaSemana}</p>
                        </div>
                        <div>
                            <span class="font-medium text-gray-700">Horario:</span>
                            <p class="text-gray-800 font-semibold">${formatTime(calendario.horaInicio)} - ${formatTime(calendario.horaFin)}</p>
                        </div>
                    </div>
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
        reverseButtons: true
    }).then((result) => {
        if (result.isConfirmed) {
            router.patch(route('calendario.updateEstado', [props.servicio.codServicio, calendario.codCalendario]), {
                estado: nuevoEstado
            }, {
                preserveScroll: true,
                preserveState: true,
                onSuccess: () => {
                    Swal.fire({
                        icon: 'success',
                        title: `¡Horario ${nuevoEstado ? 'activado' : 'desactivado'}!`,
                        text: `El horario ha sido ${nuevoEstado ? 'activado' : 'desactivado'} correctamente.`,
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

// Función para formatear hora
const formatTime = (timeString) => {
    const time = new Date(`2000-01-01T${timeString}`);
    return time.toLocaleTimeString('es-ES', {
        hour: '2-digit',
        minute: '2-digit',
        hour12: true
    });
};

// Función de búsqueda
const search = () => {
    router.get(route('calendario.index', props.servicio.codServicio), {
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
    router.get(route('calendario.index', props.servicio.codServicio), {}, {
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

.badge-status {
    @apply inline-flex items-center px-3 py-1 rounded-full text-xs font-medium transition-colors cursor-pointer;
}

.badge-success {
    @apply bg-green-100 text-green-800 hover:bg-green-200;
}

.badge-danger {
    @apply bg-red-100 text-red-800 hover:bg-red-200;
}

/* Estilos para el botón Atrás */
.btn-back {
    @apply inline-flex items-center justify-center w-10 h-10 rounded-lg 
           bg-blue-600 text-white hover:bg-blue-700 
           transition-all duration-200 shadow-md hover:shadow-lg
           focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2;
}

/* Estilos para SweetAlert personalizados */
:global(.sweet-alert-custom) {
    border-radius: 12px;
    padding: 2rem;
}
</style>