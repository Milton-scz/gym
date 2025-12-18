<script setup>
import { ref, watch, onMounted } from 'vue';
import { router, Link, usePage } from '@inertiajs/vue3';
import Swal from 'sweetalert2';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import DialogModal from '@/Components/DialogModal.vue';
import TextInput from '@/Components/TextInput.vue';
import plantillamenudir from '@/Layouts/plantillamenudir.vue';

const props = defineProps({
    entrenadores: Object,
    filters: Object
});

const page = usePage();
const showModal = ref(false);
const selectedEntrenador = ref(null);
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
        
        if (flash.error.includes('asociado') || flash.error.includes('relacionado')) {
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

const confirmDelete = (entrenador) => {
    selectedEntrenador.value = entrenador;
    
    Swal.fire({
        title: '¿Estás seguro?',
        html: `
            <div class="text-left">
                <p class="mb-3">¿Está seguro de que desea eliminar al siguiente entrenador?</p>
                <div class="bg-gray-50 p-4 rounded-lg border">
                    <div class="flex items-center gap-3 mb-2">
                        <div class="w-10 h-10 bg-blue-500 rounded-lg flex items-center justify-center">
                            <i class="fas fa-user text-white text-sm"></i>
                        </div>
                        <div>
                            <h4 class="font-semibold text-gray-800">${entrenador.nombre} ${entrenador.apellidoPaterno} ${entrenador.apellidoMaterno}</h4>
                            <p class="text-sm text-gray-600">CI: ${entrenador.carnetIdentidad}</p>
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-2 text-sm text-gray-700 mt-2">
                        <div><span class="font-medium">Especialidad:</span> ${entrenador.especialidad || 'No especificada'}</div>
                        <div><span class="font-medium">Celular:</span> ${entrenador.celular || 'No registrado'}</div>
                        <div><span class="font-medium">Email:</span> ${entrenador.email || 'No registrado'}</div>
                        <div><span class="font-medium">Estado:</span> ${entrenador.activo ? 'Activo' : 'Inactivo'}</div>
                    </div>
                </div>
                <div class="mt-4 p-3 bg-red-50 border border-red-200 rounded-lg">
                    <div class="flex items-center gap-2 text-red-700">
                        <i class="fas fa-exclamation-triangle"></i>
                        <span class="font-semibold">Advertencia:</span>
                    </div>
                    <p class="text-red-600 text-sm mt-1">Esta acción no se puede deshacer. El entrenador será eliminado permanentemente y no podrá ser recuperado.</p>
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
            deleteEntrenador();
        }
    });
};

const deleteEntrenador = () => {
    if (selectedEntrenador.value) {
        router.delete(route('entrenadores.destroy', selectedEntrenador.value.codigo), {
            preserveScroll: true,
            preserveState: true,
            onSuccess: (page) => {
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
                selectedEntrenador.value = null;
            },
            onError: (errors) => {
                // El error se maneja automáticamente con los flash messages
            }
        });
    }
};

const search = () => {
    router.get(route('entrenadores.index'), {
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
    router.get(route('entrenadores.index'), {}, {
        preserveState: true,
        replace: true
    });
};

// Función para cambiar estado activo/inactivo
const toggleStatus = (entrenador) => {
    const newStatus = !entrenador.activo;
    const action = newStatus ? 'activar' : 'desactivar';
    
    Swal.fire({
        title: `¿${newStatus ? 'Activar' : 'Desactivar'} entrenador?`,
        html: `
            <div class="text-left">
                <p class="mb-3">¿Está seguro de que desea ${action} al siguiente entrenador?</p>
                <div class="bg-gray-50 p-4 rounded-lg border">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 ${newStatus ? 'bg-green-500' : 'bg-yellow-500'} rounded-lg flex items-center justify-center">
                            <i class="fas fa-user text-white text-sm"></i>
                        </div>
                        <div>
                            <h4 class="font-semibold text-gray-800">${entrenador.nombre} ${entrenador.apellidoPaterno}</h4>
                            <p class="text-sm text-gray-600">CI: ${entrenador.carnetIdentidad}</p>
                        </div>
                    </div>
                </div>
                <div class="mt-3 p-3 ${newStatus ? 'bg-green-50 border-green-200' : 'bg-yellow-50 border-yellow-200'} rounded-lg">
                    <p class="${newStatus ? 'text-green-700' : 'text-yellow-700'} text-sm">
                        <i class="fas fa-info-circle mr-1"></i>
                        ${newStatus 
                            ? 'El entrenador podrá acceder al sistema y ser asignado a actividades.' 
                            : 'El entrenador no podrá acceder al sistema ni ser asignado a actividades.'
                        }
                    </p>
                </div>
            </div>
        `,
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: newStatus ? '#10b981' : '#f59e0b',
        cancelButtonColor: '#6b7280',
        confirmButtonText: newStatus ? 'Sí, activar' : 'Sí, desactivar',
        cancelButtonText: 'Cancelar',
        reverseButtons: true
    }).then((result) => {
        if (result.isConfirmed) {
            router.patch(route('entrenadores.update-status', entrenador.codigo), {
                activo: newStatus
            }, {
                preserveScroll: true,
                preserveState: true,
                onSuccess: () => {
                    Swal.fire({
                        icon: 'success',
                        title: `¡${newStatus ? 'Activado' : 'Desactivado'}!`,
                        text: `El entrenador ha sido ${newStatus ? 'activado' : 'desactivado'} correctamente.`,
                        toast: true,
                        position: 'top-end',
                        showConfirmButton: false,
                        timer: 3000
                    });
                }
            });
        }
    });
};
</script>

<template>
    <plantillamenudir />
    <AppLayout title="Gestión de Entrenadores">
        <template #header>
            <div class="flex justify-between items-center">
                <div>
                    <h1 class="page-title">
                        <i class="fas fa-users icon-sm"></i>
                        Gestión de Entrenadores
                    </h1>
                    <p class="page-subtitle">Administra los entrenadores del sistema</p>
                </div>
            </div>
        </template>

        <div class="container">
            <div class="card">
                <div class="flex flex-col md:flex-row md:items-end justify-between gap-2">
                    <div class="flex-1 w-full">
                        <label class="input-label">
                            <i class="fas fa-search mr-1 icon-sm"></i>
                            BUSCAR ENTRENADORES
                        </label>
                        <div class="flex gap-2 w-full">
                            <TextInput
                                v-model="searchTerm"
                                type="text"
                                class="w-full" 
                                placeholder="Buscar por nombre, apellido, CI o especialidad..."
                                @keyup.enter="search"
                            />
                            <button
                                @click="resetSearch"
                                class="btn-secondary-index whitespace-nowrap"
                            >
                                <i class="fas fa-sync-alt text-xs"></i>
                                Limpiar
                            </button>
                            <!-- BOTÓN NUEVO ENTRENADOR -->
                            <Link 
                                :href="route('entrenadores.create')" 
                                class="btn-primary whitespace-nowrap"
                            >
                                <i class="fas fa-user-plus text-xs"></i>
                                Nuevo Entrenador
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
                            LISTA DE ENTRENADORES
                        </h3>
                        <span class="badge">
                            Total: {{ entrenadores.total }}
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
                                        CODIGO
                                    </div>
                                </th>
                                <th class="table-cell">
                                    <div class="flex items-center gap-1">
                                        <i class="fas fa-user icon-sm"></i>
                                        ENTRENADOR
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
                                        <i class="fas fa-phone icon-sm"></i>
                                        CELULAR
                                    </div>
                                </th>
                                <th class="table-cell">
                                    <div class="flex items-center gap-1">
                                        <i class="fas fa-graduation-cap icon-sm"></i>
                                        ESPECIALIDAD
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
                                v-for="entrenador in entrenadores.data" 
                                :key="entrenador.codigo"
                                class="table-row"
                            >
                                <td class="table-cell">
                                    <div class="badge-secondary">
                                        #{{ entrenador.codigo }}
                                    </div>
                                </td>
                                <td class="table-cell">
                                    <div class="flex items-center gap-2">
                                        <div class="icon-container">
                                            <i class="fas fa-user text-white text-xs"></i>
                                        </div>
                                        <div>
                                            <div class="table-cell-title">
                                                {{ entrenador.nombre }} {{ entrenador.apellidoPaterno }} {{ entrenador.apellidoMaterno }}
                                            </div>
                                            <div class="table-cell-subtitle">{{ entrenador.email }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="table-cell">
                                    <div class="font-mono">
                                        {{ entrenador.carnetIdentidad }}
                                    </div>
                                </td>
                                <td class="table-cell">
                                    <div class="flex items-center gap-1">
                                        {{ entrenador.celular || 'No registrado' }}
                                    </div>
                                </td>
                                <td class="table-cell">
                                    <div class="badge-specialty">
                                        {{ entrenador.especialidad || 'General' }}
                                    </div>
                                </td>
                                <td class="table-cell">
                                    <button
                                        @click="toggleStatus(entrenador)"
                                        :class="entrenador.activo ? 'badge-active' : 'badge-inactive'"
                                        class="badge-status"
                                    >
                                        <i :class="entrenador.activo ? 'fas fa-check-circle' : 'fas fa-times-circle'" class="mr-1"></i>
                                        {{ entrenador.activo ? 'Activo' : 'Inactivo' }}
                                    </button>
                                </td>
                                <td class="table-cell text-right">
                                    <div class="flex items-center justify-end gap-1">
                                        <Link 
                                            :href="route('entrenadores.edit', entrenador.codigo)"
                                            class="btn-action btn-edit"
                                            title="Editar Entrenador"
                                        >
                                            <i class="fas fa-edit text-xs"></i> EDITAR
                                        </Link>
                                        <button
                                            @click="confirmDelete(entrenador)"
                                            class="btn-action btn-delete"
                                            title="Eliminar Entrenador"
                                        >
                                            <i class="fas fa-trash-alt text-xs"></i> ELIMINAR
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            <tr v-if="entrenadores.data.length === 0">
                                <td colspan="7" class="table-cell text-center">
                                    <div class="empty-state">
                                        <i class="fas fa-users empty-icon"></i>
                                        <h3 class="empty-title">
                                            {{ filters?.search ? 'No se encontraron resultados' : 'No se encontraron entrenadores' }}
                                        </h3>
                                        <p class="empty-message">
                                            {{ filters?.search 
                                                ? `No hay entrenadores que coincidan con "${filters.search}"` 
                                                : 'No hay entrenadores registrados en el sistema.' 
                                            }}
                                        </p>
                                        <Link 
                                            :href="route('entrenadores.create')"
                                            class="btn-primary"
                                        >
                                            <i class="fas fa-user-plus text-xs"></i>
                                            Registrar Primer Entrenador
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
            <div v-if="entrenadores.data && entrenadores.data.length > 0" class="card-footer">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                    <div class="pagination-info">
                        Mostrando 
                        <span class="pagination-number">{{ entrenadores.from }}</span> 
                        a 
                        <span class="pagination-number">{{ entrenadores.to }}</span> 
                        de 
                        <span class="pagination-number">{{ entrenadores.total }}</span> 
                        entrenadores
                    </div>
                    <nav class="pagination-nav">
                        <ul class="pagination-list">
                            <li v-for="link in entrenadores.links" :key="link.label">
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