<script setup>
import { ref, watch, onMounted } from 'vue';
import { router, Link, usePage } from '@inertiajs/vue3';
import Swal from 'sweetalert2';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import DialogModal from '@/Components/DialogModal.vue';
import TextInput from '@/Components/TextInput.vue';
import plantillamenudir from '@/Layouts/plantillamenudir.vue';

const props = defineProps({
    categorias: Object,
    filters: Object
});

const page = usePage();
const showModal = ref(false);
const selectedCategoria = ref(null);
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
        if (flash.error.includes('productos asociados')) {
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

const confirmDelete = (categoria) => {
    selectedCategoria.value = categoria;
    
    // Usar SweetAlert para confirmación de eliminación
    Swal.fire({
        title: '¿Estás seguro?',
        html: `
            <div class="text-left">
                <p class="mb-3">¿Está seguro de que desea eliminar la siguiente categoría?</p>
                <div class="bg-gray-50 p-4 rounded-lg border">
                    <div class="flex items-center gap-3 mb-2">
                        <div class="w-10 h-10 bg-green-500 rounded-lg flex items-center justify-center">
                            <i class="fas fa-tag text-white text-sm"></i>
                        </div>
                        <div>
                            <h4 class="font-semibold text-gray-800">${categoria.nombre}</h4>
                            <p class="text-sm text-gray-600">Código: #${categoria.codCategoria}</p>
                        </div>
                    </div>
                    <p class="text-sm text-gray-700 mt-2">${categoria.descripcion || 'Sin descripción'}</p>
                </div>
                <div class="mt-4 p-3 bg-red-50 border border-red-200 rounded-lg">
                    <div class="flex items-center gap-2 text-red-700">
                        <i class="fas fa-exclamation-triangle"></i>
                        <span class="font-semibold">Advertencia:</span>
                    </div>
                    <p class="text-red-600 text-sm mt-1">Esta acción no se puede deshacer. La categoría será eliminada permanentemente y no podrá ser recuperada.</p>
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
            deleteCategoria();
        }
    });
};

const deleteCategoria = () => {
    if (selectedCategoria.value) {
        router.delete(route('categoria.destroy', selectedCategoria.value.codCategoria), {
            preserveScroll: true,
            preserveState: true,
            onSuccess: (page) => {
                // Verificar si hay un mensaje de éxito en la respuesta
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
                selectedCategoria.value = null;
            },
            onError: (errors) => {
            }
        });
    }
};
const search = () => {
    router.get(route('categoria.index'), {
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
    router.get(route('categoria.index'), {}, {
        preserveState: true,
        replace: true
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
</script>

<template>
    <plantillamenudir />
    <AppLayout title="Gestión de Categorías">
        <template #header>
            <div class="flex justify-between items-center">
                <div>
                    <h1 class="page-title">
                        <i class="fas fa-tags icon-sm"></i>
                        Gestión de Categorías
                    </h1>
                    <p class="page-subtitle">Administra las categorías de productos</p>
                </div>
            </div>
        </template>

        <div class="container">
            <div class="card">
                <div class="flex flex-col md:flex-row md:items-end justify-between gap-2">
                    <div class="flex-1 w-full">
                        <label class="input-label">
                            <i class="fas fa-search mr-1 icon-sm"></i>
                            BUSCAR CATEGORÍAS
                        </label>
                        <div class="flex gap-2 w-full">
                            <TextInput
                                v-model="searchTerm"
                                type="text"
                                class="w-full" 
                                placeholder="Buscar por nombre o descripción..."
                                @keyup.enter="search"
                            />
                            <button
                                @click="resetSearch"
                                class="btn-secondary-index whitespace-nowrap"
                            >
                                <i class="fas fa-sync-alt text-xs"></i>
                                Limpiar
                            </button>
                            <!-- BOTÓN NUEVA CATEGORÍA -->
                            <Link 
                                :href="route('categoria.create')" 
                                class="btn-primary whitespace-nowrap"
                            >
                                <i class="fas fa-plus-circle text-xs"></i>
                                Nueva Categoría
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
                            LISTA DE CATEGORIAS
                        </h3>
                        <span class="badge">
                            Total: {{ categorias.total }}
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
                                        <i class="fas fa-align-left icon-sm"></i>
                                        DESCRIPCIÓN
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
                                v-for="categoria in categorias.data" 
                                :key="categoria.codCategoria"
                                class="table-row"
                            >
                                <td class="table-cell">
                                    <div class="badge-secondary">
                                        #{{ categoria.codCategoria }}
                                    </div>
                                </td>
                                <td class="table-cell">
                                    <div class="flex items-center gap-2">
                                        <div class="icon-container">
                                            <i class="fas fa-tag text-white text-xs"></i>
                                        </div>
                                        <div>
                                            <div class="table-cell-title">{{ categoria.nombre }}</div>
                                            <div class="table-cell-subtitle">Categoría</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="table-cell">
                                    <div class="table-cell-description">
                                        {{ categoria.descripcion || 'Sin descripción' }}
                                    </div>
                                </td>
                                <td class="table-cell text-right">
                                    <div class="flex items-center justify-end gap-1">
                                        <Link 
                                            :href="route('categoria.edit', categoria.codCategoria)"
                                            class="btn-action btn-edit"
                                            title="Editar Categoría"
                                        >
                                            <i class="fas fa-edit text-xs"></i> EDITAR
                                        </Link>
                                        <button
                                            @click="confirmDelete(categoria)"
                                            class="btn-action btn-delete"
                                            title="Eliminar Categoría"
                                        >
                                            <i class="fas fa-trash-alt text-xs"></i> ELIMINAR
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            <tr v-if="categorias.data.length === 0">
                                <td colspan="4" class="table-cell text-center">
                                    <div class="empty-state">
                                        <i class="fas fa-tags empty-icon"></i>
                                        <h3 class="empty-title">
                                            {{ filters?.search ? 'No se encontraron resultados' : 'No se encontraron categorías' }}
                                        </h3>
                                        <p class="empty-message">
                                            {{ filters?.search 
                                                ? `No hay categorías que coincidan con "${filters.search}"` 
                                                : 'No hay categorías registradas en el sistema.' 
                                            }}
                                        </p>
                                        <Link 
                                            :href="route('categoria.create')"
                                            class="btn-primary"
                                        >
                                            <i class="fas fa-plus-circle text-xs"></i>
                                            Crear Primera Categoría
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
            <div v-if="categorias.data && categorias.data.length > 0" class="card-footer">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                    <div class="pagination-info">
                        Mostrando 
                        <span class="pagination-number">{{ categorias.from }}</span> 
                        a 
                        <span class="pagination-number">{{ categorias.to }}</span> 
                        de 
                        <span class="pagination-number">{{ categorias.total }}</span> 
                        categorías
                    </div>
                    <nav class="pagination-nav">
                        <ul class="pagination-list">
                            <li v-for="link in categorias.links" :key="link.label">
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

.icon-container {
    @apply w-8 h-8 bg-green-500 rounded-lg flex items-center justify-center;
}

.btn-action {
    @apply inline-flex items-center px-3 py-1.5 text-xs font-medium rounded-md transition-colors;
}

.btn-edit {
    @apply bg-blue-100 text-blue-700 hover:bg-blue-200;
}

.btn-delete {
    @apply bg-red-100 text-red-700 hover:bg-red-200;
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