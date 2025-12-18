<template>
    <plantillamenudir />
    <AppLayout title="Gestión de Promociones">
        <template #header>
            <div class="flex justify-between items-center">
                <div>
                    <h1 class="page-title">
                        <i class="fas fa-tags icon-sm"></i>
                        Gestión de Promociones
                    </h1>
                    <p class="page-subtitle">Administra las promociones y ofertas especiales del gimnasio</p>
                </div>
                <!-- Quité el botón que causaba error -->
            </div>
        </template>

        <div class="container">
            <!-- Tarjeta de Búsqueda y Acciones -->
            <div class="card">
                <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
                    <div class="flex-1 w-full">
                        <label class="input-label">
                            <i class="fas fa-search mr-1 icon-sm"></i>
                            BUSCAR PROMOCIONES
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
                            <Link 
                                :href="route('promocion.create')" 
                                class="btn-primary whitespace-nowrap"
                            >
                                <i class="fas fa-plus text-xs"></i>
                                Nueva Promoción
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
                            LISTA DE PROMOCIONES
                        </h3>
                        <span class="badge">
                            Total: {{ promociones.total }}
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
                                        NOMBRE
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
                                        <i class="fas fa-clock icon-sm"></i>
                                        DURACIÓN
                                    </div>
                                </th>
                                <th class="table-cell">
                                    <div class="flex items-center gap-1">
                                        <i class="fas fa-dollar-sign icon-sm"></i>
                                        PRECIO TOTAL
                                    </div>
                                </th>
                                <th class="table-cell">
                                    <div class="flex items-center gap-1">
                                        <i class="fas fa-cube icon-sm"></i>
                                        SERVICIOS
                                    </div>
                                </th>
                                <th class="table-cell">
                                    <div class="flex items-center gap-1">
                                        <i class="fas fa-toggle-on icon-sm"></i>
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
                                v-for="promocion in promociones.data" 
                                :key="promocion.codPromocion"
                                class="table-row"
                            >
                                <td class="table-cell">
                                    <div class="badge-secondary">
                                        {{ promocion.codPromocion }}
                                    </div>
                                </td>
                                <td class="table-cell">
                                    <div class="table-cell-title">
                                        {{ promocion.nombre }}
                                    </div>
                                    <div class="table-cell-description text-xs text-gray-500 mt-1">
                                        {{ promocion.descripcion }}
                                    </div>
                                    <!-- Información de fechas -->
                                    <div v-if="promocion.fechaInicio && promocion.fechaFin" class="mt-2">
                                        <div class="text-xs text-gray-500">
                                            <i class="fas fa-calendar-alt mr-1"></i>
                                            {{ promocion.rangoFechas }}
                                        </div>
                                        <div v-if="promocion.diasRestantes !== null" class="text-xs mt-1" 
                                             :class="promocion.diasRestantes <= 7 ? 'text-red-600 font-semibold' : 
                                                     promocion.diasRestantes <= 30 ? 'text-orange-500' : 'text-green-600'">
                                            <i class="fas fa-clock mr-1"></i>
                                            {{ getDiasRestantesText(promocion.diasRestantes) }}
                                        </div>
                                    </div>
                                </td>
                                <td class="table-cell">
                                    <div class="flex items-center gap-2">
                                        <span class="badge-success font-semibold">
                                            {{ promocion.descuentoFormateado }}
                                        </span>
                                    </div>
                                </td>
                                <td class="table-cell">
                                    <div class="table-cell-date">
                                        {{ promocion.duracionFormateada }}
                                    </div>
                                </td>
                                <td class="table-cell">
                                    <div class="space-y-1">
                                        <div class="text-sm line-through text-gray-400">
                                            {{ promocion.precioSinDescuentoFormateado }}
                                        </div>
                                        <div class="text-lg font-bold text-green-600">
                                            {{ promocion.precioConDescuentoFormateado }}
                                        </div>
                                        <div class="text-xs text-blue-600 font-semibold">
                                            Ahorra: {{ promocion.ahorroTotalFormateado }}
                                        </div>
                                    </div>
                                </td>
                                <td class="table-cell">
                                    <div class="space-y-1">
                                        <div class="text-sm font-semibold text-gray-800">
                                            {{ promocion.cantidadServicios }} servicios
                                        </div>
                                        <div class="text-xs text-gray-500 max-w-xs truncate">
                                            <span v-for="(servicio, index) in promocion.servicios" :key="servicio.codServicio">
                                                {{ servicio.nombre }}<span v-if="index < promocion.servicios.length - 1">, </span>
                                            </span>
                                        </div>
                                    </div>
                                </td>
                                <td class="table-cell">
                                    <div class="flex flex-col gap-2">
                                        <span 
                                            :class="getEstadoBadgeClass(promocion)"
                                            class="cursor-pointer inline-flex items-center justify-center"
                                            @click="toggleStatus(promocion)"
                                        >
                                            <i :class="getEstadoIcon(promocion)" class="mr-1"></i>
                                            {{ getEstadoText(promocion) }}
                                        </span>
                                        <!-- Indicador de estado de vigencia -->
                                        <!-- <div v-if="promocion.estaExpirada" class="text-xs text-red-600 font-semibold">
                                            <i class="fas fa-exclamation-triangle mr-1"></i>
                                            Expirada
                                        </div>
                                        <div v-else-if="promocion.esFutura" class="text-xs text-blue-600">
                                            <i class="fas fa-clock mr-1"></i>
                                            Futura
                                        </div>
                                        <div v-else-if="promocion.estaVigente" class="text-xs text-green-600">
                                            <i class="fas fa-play-circle mr-1"></i>
                                            Vigente
                                        </div> -->
                                    </div>
                                </td>
                                <td class="table-cell text-right">
                                    <div class="flex items-center justify-end gap-1">
                                        <Link 
                                            :href="route('promocion.show', promocion.codPromocion)"
                                            class="btn-action btn-edit"
                                            title="Ver Detalles"
                                        >
                                            <i class="fas fa-eye text-xs"></i> VER
                                        </Link>
                                        <Link 
                                            :href="route('promocion.edit', promocion.codPromocion)"
                                            class="btn-action btn-edit"
                                            :class="{ 'opacity-50 cursor-not-allowed': promocion.estaExpirada }"
                                            :title="promocion.estaExpirada ? 'No se puede editar promoción expirada' : 'Editar Promoción'"
                                            :disabled="promocion.estaExpirada"
                                        >
                                            <i class="fas fa-edit text-xs"></i> EDITAR
                                        </Link>
                                        <button
                                            @click="confirmDelete(promocion)"
                                            class="btn-action btn-delete"
                                            title="Eliminar Promoción"
                                        >
                                            <i class="fas fa-trash-alt text-xs"></i> ELIMINAR
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            <tr v-if="promociones.data.length === 0">
                                <td colspan="8" class="table-cell text-center">
                                    <div class="empty-state">
                                        <i class="fas fa-tags empty-icon"></i>
                                        <h3 class="empty-title">
                                            {{ filters?.search ? 'No se encontraron resultados' : 'No se encontraron promociones' }}
                                        </h3>
                                        <p class="empty-message">
                                            {{ filters?.search 
                                                ? `No hay promociones que coincidan con "${filters.search}"` 
                                                : 'No hay promociones registradas en el sistema.' 
                                            }}
                                        </p>
                                        <Link 
                                            :href="route('promocion.create')"
                                            class="btn-primary"
                                        >
                                            <i class="fas fa-plus text-xs"></i>
                                            Crear Primera Promoción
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
            <div v-if="promociones.data && promociones.data.length > 0" class="card-footer">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                    <div class="pagination-info">
                        Mostrando 
                        <span class="pagination-number">{{ promociones.from }}</span> 
                        a 
                        <span class="pagination-number">{{ promociones.to }}</span> 
                        de 
                        <span class="pagination-number">{{ promociones.total }}</span> 
                        promociones
                    </div>
                    <nav class="pagination-nav">
                        <ul class="pagination-list">
                            <li v-for="link in promociones.links" :key="link.label">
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
    promociones: Object,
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
        // No limpiar el flash aquí, se hace automáticamente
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
        // No limpiar el flash aquí, se hace automáticamente
    }
};

// Observar cambios en los mensajes flash
watch(() => page.props.flash, (newFlash) => {
    if (newFlash.success || newFlash.error) {
        showFlashMessages();
    }
}, { deep: true });

// Funciones auxiliares para estado
const getEstadoBadgeClass = (promocion) => {
    if (promocion.estaExpirada) return 'badge-danger';
    if (!promocion.activo) return 'badge-secondary';
    return 'badge-success';
};

const getEstadoIcon = (promocion) => {
    if (promocion.estaExpirada) return 'fas fa-ban';
    if (!promocion.activo) return 'fas fa-pause-circle';
    return 'fas fa-check-circle';
};

const getEstadoText = (promocion) => {
    if (promocion.estaExpirada) return 'EXPIRADA';
    if (!promocion.activo) return 'INACTIVA';
    return 'ACTIVA';
};

const getDiasRestantesText = (dias) => {
    if (dias === 0) return 'Hoy finaliza';
    if (dias === 1) return '1 día restante';
    if (dias < 0) return 'Expirada';
    return `${dias} días restantes`;
};

const toggleStatus = (promocion) => {
    // No permitir cambiar estado si está expirada
    if (promocion.estaExpirada) {
        Swal.fire({
            icon: 'warning',
            title: 'Acción no permitida',
            text: 'No se puede cambiar el estado de una promoción expirada.',
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 3000,
            timerProgressBar: true
        });
        return;
    }

    const action = promocion.activo ? 'desactivar' : 'activar';
    const actionText = promocion.activo ? 'desactivar' : 'activar';
    
    Swal.fire({
        title: `¿Estás seguro?`,
        html: `
            <div class="text-left">
                <p class="mb-3">¿Está seguro de que desea ${actionText} la promoción <strong>"${promocion.nombre}"</strong>?</p>
                <div class="bg-gray-50 p-4 rounded-lg border">
                    <div class="grid grid-cols-1 gap-2 text-sm">
                        <div>
                            <span class="font-medium text-gray-700">Descuento:</span>
                            <p class="text-gray-800">${promocion.descuentoFormateado}</p>
                        </div>
                        <div>
                            <span class="font-medium text-gray-700">Duración:</span>
                            <p class="text-gray-800">${promocion.duracionFormateada}</p>
                        </div>
                        <div>
                            <span class="font-medium text-gray-700">Servicios incluidos:</span>
                            <p class="text-gray-800">${promocion.cantidadServicios} servicios</p>
                        </div>
                        <div v-if="${promocion.fechaInicio && promocion.fechaFin}">
                            <span class="font-medium text-gray-700">Vigencia:</span>
                            <p class="text-gray-800">${promocion.rangoFechas}</p>
                        </div>
                    </div>
                </div>
            </div>
        `,
        icon: 'question',
        iconColor: '#3b82f6',
        showCancelButton: true,
        confirmButtonColor: '#3b82f6',
        cancelButtonColor: '#6b7280',
        confirmButtonText: `Sí, ${actionText}`,
        cancelButtonText: 'Cancelar',
        reverseButtons: true,
        width: '500px'
    }).then((result) => {
        if (result.isConfirmed) {
            router.post(route('promocion.toggle-status', promocion.codPromocion), {}, {
                preserveScroll: true,
                preserveState: true,
                onSuccess: () => {
                    Swal.fire({
                        icon: 'success',
                        title: `¡${actionText === 'activar' ? 'Activada' : 'Desactivada'}!`,
                        text: `La promoción ha sido ${actionText === 'activar' ? 'activada' : 'desactivada'} exitosamente.`,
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
                        text: errors?.message || `No se pudo ${actionText} la promoción. Por favor, intente nuevamente.`,
                        toast: true,
                        position: 'top-end',
                        showConfirmButton: false,
                        timer: 4000,
                        timerProgressBar: true
                    });
                }
            });
        }
    });
};

const confirmDelete = (promocion) => {
    Swal.fire({
        title: '¿Estás seguro?',
        html: `
            <div class="text-left">
                <p class="mb-3">¿Está seguro de que desea eliminar la promoción <strong>"${promocion.nombre}"</strong>?</p>
                <div class="bg-gray-50 p-4 rounded-lg border">
                    <div class="grid grid-cols-1 gap-2 text-sm">
                        <div>
                            <span class="font-medium text-gray-700">Descuento:</span>
                            <p class="text-gray-800">${promocion.descuentoFormateado}</p>
                        </div>
                        <div>
                            <span class="font-medium text-gray-700">Duración:</span>
                            <p class="text-gray-800">${promocion.duracionFormateada}</p>
                        </div>
                        <div>
                            <span class="font-medium text-gray-700">Precio Total:</span>
                            <p class="text-gray-800">${promocion.precioConDescuentoFormateado}</p>
                        </div>
                        <div>
                            <span class="font-medium text-gray-700">Servicios incluidos:</span>
                            <p class="text-gray-800">${promocion.cantidadServicios} servicios</p>
                        </div>
                        <div v-if="${promocion.fechaInicio && promocion.fechaFin}">
                            <span class="font-medium text-gray-700">Vigencia:</span>
                            <p class="text-gray-800">${promocion.rangoFechas}</p>
                        </div>
                    </div>
                </div>
                <div class="mt-4 p-3 bg-red-50 border border-red-200 rounded-lg">
                    <div class="flex items-center gap-2 text-red-700">
                        <i class="fas fa-exclamation-triangle"></i>
                        <span class="font-semibold">Advertencia:</span>
                    </div>
                    <p class="text-red-600 text-sm mt-1">Esta acción no se puede deshacer. La promoción y todas sus relaciones serán eliminadas permanentemente.</p>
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
            deletePromocion(promocion);
        }
    });
};

const deletePromocion = (promocion) => {
    router.delete(route('promocion.destroy', promocion.codPromocion), {
        preserveScroll: true,
        preserveState: true,
        onSuccess: () => {
            Swal.fire({
                icon: 'success',
                title: '¡Eliminada!',
                text: 'La promoción ha sido eliminada exitosamente.',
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
                text: errors?.message || 'No se pudo eliminar la promoción. Por favor, intente nuevamente.',
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 4000,
                timerProgressBar: true
            });
        }
    });
};

// Función de búsqueda
const search = () => {
    router.get(route('promocion.index'), {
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
    router.get(route('promocion.index'), {}, {
        preserveState: true,
        replace: true
    });
};
</script>

<style scoped>
.table-cell-date {
    @apply text-sm text-gray-600 font-medium;
}

/* Estilos para SweetAlert personalizados */
:deep(.swal2-popup) {
    border-radius: 12px;
    padding: 2rem;
}
</style>