<template>
    <plantillamenudir />
    <AppLayout title="Evaluaciones Físicas">
        <template #header>
            <div class="flex justify-between items-center">
                <div>
                    <h1 class="page-title">
                        <i class="fas fa-heartbeat icon-sm"></i>
                        Evaluaciones Físicas
                    </h1>
                    <p class="page-subtitle">Gestión de evaluaciones físicas de {{ cliente.nombre }} {{ cliente.apellidoPaterno }}</p>
                </div>
                <Link 
                    :href="route('cliente.index')" 
                    class="btn-secondary"
                >
                    <i class="fas fa-arrow-left text-xs"></i>
                    Volver a Clientes
                </Link>
            </div>
        </template>

        <div class="container">

            <div class="mb-6 flex justify-start">
                <Link 
                    :href="route('cliente.index')" 
                    class="btn-secondary inline-flex items-center gap-2 px-4 py-2 text-sm"
                >
                    <i class="fas fa-arrow-left text-xs"></i>
                    Volver Atrás
                </Link>
            </div>

            <!-- Tarjeta de Información del Cliente -->
            <div class="card mb-6">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-user icon-sm"></i>
                        INFORMACIÓN DEL CLIENTE
                    </h3>
                </div>
                <div class="p-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                        <div class="info-item">
                            <label class="info-label">Código:</label>
                            <span class="info-value">{{ cliente.codigo }}</span>
                        </div>
                        <div class="info-item">
                            <label class="info-label">Nombre Completo:</label>
                            <span class="info-value">{{ cliente.nombre }} {{ cliente.apellidoPaterno }} {{ cliente.apellidoMaterno }}</span>
                        </div>
                        <div class="info-item">
                            <label class="info-label">CI:</label>
                            <span class="info-value">{{ cliente.carnetIdentidad }}</span>
                        </div>
                        <div class="info-item">
                            <label class="info-label">Email:</label>
                            <span class="info-value">{{ cliente.email }}</span>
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
                            BUSCAR EVALUACIONES
                        </label>
                        <div class="flex gap-2 w-full">
                            <TextInput
                                v-model="searchTerm"
                                type="text"
                                class="w-full" 
                                placeholder="Buscar por observaciones..."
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
                                :href="route('evaluacion-fisica.create', cliente.codigo)" 
                                class="btn-primary whitespace-nowrap"
                            >
                                <i class="fas fa-plus text-xs"></i>
                                Nueva Evaluación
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
                            HISTORIAL DE EVALUACIONES FÍSICAS
                        </h3>
                        <span class="badge">
                            Total: {{ evaluaciones.total }}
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
                                        <i class="fas fa-weight icon-sm"></i>
                                        PESO (kg)
                                    </div>
                                </th>
                                <th class="table-cell">
                                    <div class="flex items-center gap-1">
                                        <i class="fas fa-ruler-vertical icon-sm"></i>
                                        ALTURA (m)
                                    </div>
                                </th>
                                <th class="table-cell">
                                    <div class="flex items-center gap-1">
                                        <i class="fas fa-comment icon-sm"></i>
                                        OBSERVACIONES
                                    </div>
                                </th>
                                <th class="table-cell">
                                    <div class="flex items-center gap-1">
                                        <i class="fas fa-calendar icon-sm"></i>
                                        FECHA EVALUACIÓN
                                    </div>
                                </th>
                                <th class="table-cell">
                                    <div class="flex items-center gap-1">
                                        <i class="fas fa-image icon-sm"></i>
                                        FOTO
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
                                v-for="evaluacion in evaluaciones.data" 
                                :key="evaluacion.codEvaluacion"
                                class="table-row"
                            >
                                <td class="table-cell">
                                    <div class="badge-secondary">
                                        {{ evaluacion.codEvaluacion }}
                                    </div>
                                </td>
                                <td class="table-cell">
                                    <div class="table-cell-title">
                                        {{ evaluacion.peso }} kg
                                    </div>
                                </td>
                                <td class="table-cell">
                                    <div class="table-cell-title">
                                        {{ evaluacion.altura }} m
                                    </div>
                                </td>
                                <td class="table-cell">
                                    <div class="table-cell-description truncate max-w-xs">
                                        {{ evaluacion.observacion }}
                                    </div>
                                </td>
                                <td class="table-cell">
                                    <div class="table-cell-date">
                                        {{ formatDate(evaluacion.fechaEvaluacion) }}
                                    </div>
                                </td>
                                <td class="table-cell">
                                    <div v-if="evaluacion.fotoProgreso" class="flex justify-center">
                                        <img 
                                            :src="getImageUrl(evaluacion.fotoProgreso)" 
                                            alt="Foto de progreso"
                                            class="w-12 h-12 object-cover rounded-lg border cursor-pointer hover:scale-110 transition-transform duration-200"
                                            @click="showImage(evaluacion.fotoProgreso)"
                                            @error="handleImageError"
                                        />
                                    </div>
                                    <div v-else class="text-center">
                                        <span class="text-gray-400 text-sm">
                                            <i class="fas fa-camera-slash"></i>
                                            Sin foto
                                        </span>
                                    </div>
                                </td>
                                <td class="table-cell text-right">
                                    <div class="flex items-center justify-end gap-1">
                                        <Link 
                                            :href="route('evaluacion-fisica.edit', [cliente.codigo, evaluacion.codEvaluacion])"
                                            class="btn-action btn-edit"
                                            title="Editar Evaluación"
                                        >
                                            <i class="fas fa-edit text-xs"></i> EDITAR
                                        </Link>
                                        <button
                                            @click="confirmDelete(evaluacion)"
                                            class="btn-action btn-delete"
                                            title="Eliminar Evaluación"
                                        >
                                            <i class="fas fa-trash-alt text-xs"></i> ELIMINAR
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            <tr v-if="evaluaciones.data.length === 0">
                                <td colspan="7" class="table-cell text-center">
                                    <div class="empty-state">
                                        <i class="fas fa-heartbeat empty-icon"></i>
                                        <h3 class="empty-title">
                                            {{ filters?.search ? 'No se encontraron resultados' : 'No se encontraron evaluaciones físicas' }}
                                        </h3>
                                        <p class="empty-message">
                                            {{ filters?.search 
                                                ? `No hay evaluaciones que coincidan con "${filters.search}"` 
                                                : 'No hay evaluaciones físicas registradas para este cliente.' 
                                            }}
                                        </p>
                                        <Link 
                                            :href="route('evaluacion-fisica.create', cliente.codigo)"
                                            class="btn-primary"
                                        >
                                            <i class="fas fa-plus text-xs"></i>
                                            Crear Primera Evaluación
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
            <div v-if="evaluaciones.data && evaluaciones.data.length > 0" class="card-footer">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                    <div class="pagination-info">
                        Mostrando 
                        <span class="pagination-number">{{ evaluaciones.from }}</span> 
                        a 
                        <span class="pagination-number">{{ evaluaciones.to }}</span> 
                        de 
                        <span class="pagination-number">{{ evaluaciones.total }}</span> 
                        evaluaciones
                    </div>
                    <nav class="pagination-nav">
                        <ul class="pagination-list">
                            <li v-for="link in evaluaciones.links" :key="link.label">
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
    evaluaciones: Object,
    cliente: Object,
    filters: Object
});

const page = usePage();
const searchTerm = ref(props.filters?.search || '');

onMounted(() => {
    showFlashMessages();
});


const getImageUrl = (imagePath) => {
    if (!imagePath) return '';
    console.log('Ruta de imagen recibida:', imagePath);
    if (imagePath.startsWith('http')) {
        return imagePath;
    }
    if (imagePath.includes('storage/')) {
        return `/${imagePath}`;
    }
    return `/inf513/grupo04cc/proyecto2/public/storage/${imagePath}`;
};

const handleImageError = (event) => {
    console.warn('Error cargando imagen:', event.target.src);
    event.target.onerror = null;
    event.target.style.display = 'none';
    const parent = event.target.parentElement;
    parent.innerHTML = '<i class="fas fa-image text-gray-400 text-xl"></i>';
};

const showImage = (imagePath) => {
    const imageUrl = getImageUrl(imagePath);
    
    Swal.fire({
        title: 'Foto de Progreso',
        html: `
            <div class="text-center">
                <img src="${imageUrl}" 
                     alt="Foto de progreso" 
                     class="max-w-full max-h-96 mx-auto rounded-lg shadow-lg"
                     onerror="this.style.display='none'; this.parentElement.innerHTML='<p class=\\'text-red-500\\'><i class=\\'fas fa-exclamation-triangle\\'></i> Error cargando imagen</p>'">
            </div>
        `,
        showCloseButton: true,
        showConfirmButton: false,
        width: 'auto',
        padding: '2rem',
        background: '#f8fafc',
        customClass: {
            popup: 'rounded-2xl shadow-2xl'
        }
    });
};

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

const confirmDelete = (evaluacion) => {
    Swal.fire({
        title: '¿Estás seguro?',
        html: `
            <div class="text-left">
                <p class="mb-3">¿Está seguro de que desea eliminar la siguiente evaluación física?</p>
                <div class="bg-gray-50 p-4 rounded-lg border">
                    <div class="grid grid-cols-2 gap-4 text-sm">
                        <div>
                            <span class="font-medium text-gray-700">Peso:</span>
                            <p class="text-gray-800">${evaluacion.peso} kg</p>
                        </div>
                        <div>
                            <span class="font-medium text-gray-700">Altura:</span>
                            <p class="text-gray-800">${evaluacion.altura} m</p>
                        </div>
                        <div class="col-span-2">
                            <span class="font-medium text-gray-700">Observaciones:</span>
                            <p class="text-gray-800">${evaluacion.observacion}</p>
                        </div>
                        <div>
                            <span class="font-medium text-gray-700">Fecha Evaluación:</span>
                            <p class="text-gray-800">${formatDate(evaluacion.fechaEvaluacion)}</p>
                        </div>
                        <div>
                            <span class="font-medium text-gray-700">Foto:</span>
                            <p class="text-gray-800">${evaluacion.fotoProgreso ? 'Sí' : 'No'}</p>
                        </div>
                    </div>
                </div>
                <div class="mt-4 p-3 bg-red-50 border border-red-200 rounded-lg">
                    <div class="flex items-center gap-2 text-red-700">
                        <i class="fas fa-exclamation-triangle"></i>
                        <span class="font-semibold">Advertencia:</span>
                    </div>
                    <p class="text-red-600 text-sm mt-1">Esta acción no se puede deshacer. La evaluación física será eliminada permanentemente.</p>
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
            deleteEvaluacion(evaluacion);
        }
    });
};

const deleteEvaluacion = (evaluacion) => {
    router.delete(route('evaluacion-fisica.destroy', [props.cliente.codigo, evaluacion.codEvaluacion]), {
        preserveScroll: true,
        preserveState: true,
        onSuccess: () => {
            Swal.fire({
                icon: 'success',
                title: '¡Eliminado!',
                text: 'La evaluación física ha sido eliminada exitosamente.',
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
                text: 'No se pudo eliminar la evaluación física. Por favor, intente nuevamente.',
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 4000,
                timerProgressBar: true
            });
        }
    });
};

const formatDate = (dateString) => {
    if (!dateString) return 'N/A';
    const date = new Date(dateString);
    
    const adjustedDate = new Date(date.getTime() + (date.getTimezoneOffset() * 60000));
    
    return adjustedDate.toLocaleDateString('es-ES');
};

// Función de búsqueda
const search = () => {
    router.get(route('evaluacion-fisica.index', props.cliente.codigo), {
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
    router.get(route('evaluacion-fisica.index', props.cliente.codigo), {}, {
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

.table-cell-date {
    @apply text-sm text-gray-600 font-medium;
}

/* Estilos para las imágenes */
.table-cell img {
    @apply transition-all duration-200;
}

.table-cell img:hover {
    @apply shadow-md;
}
</style>