<script setup>
import { Head, Link, useForm, router, usePage } from '@inertiajs/vue3';
import { ref, computed, watch, onMounted } from 'vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import plantillamenudir from '@/Layouts/plantillamenudir.vue';
import Swal from 'sweetalert2';

const props = defineProps({
    backups: Array,
    diskSpace: Object,
    systemInfo: Object,
    errors: Object
});

const page = usePage();

// Estados reactivos
const currentPage = ref(1);
const itemsPerPage = 4; // Mostrar solo 4 backups por página

// Formulario para crear backup
const backupForm = useForm({
    type: 'full',
    description: ''
});

// Formulario para restaurar backup
const restoreForm = useForm({
    backup_file: '',
    confirmation: false
});

// Formulario para eliminar backup
const deleteForm = useForm({
    filename: '',
    confirmation: false
});

// Estados reactivos
const showRestoreModal = ref(false);
const showDeleteModal = ref(false);
const selectedBackup = ref(null);

// Estado para el checkbox de confirmación en SweetAlert
const restoreConfirmationChecked = ref(false);

// Computed properties
const validateDescription = computed(() => {
    return !backupForm.description || backupForm.description.length <= 255;
});

const isBackupFormValid = computed(() => {
    return validateDescription.value;
});

// Paginación computada
const paginatedBackups = computed(() => {
    const startIndex = (currentPage.value - 1) * itemsPerPage;
    const endIndex = startIndex + itemsPerPage;
    return props.backups.slice(startIndex, endIndex);
});

const totalPages = computed(() => {
    return Math.ceil(props.backups.length / itemsPerPage);
});

const hasPreviousPage = computed(() => {
    return currentPage.value > 1;
});

const hasNextPage = computed(() => {
    return currentPage.value < totalPages.value;
});

const pageInfo = computed(() => {
    const startItem = (currentPage.value - 1) * itemsPerPage + 1;
    const endItem = Math.min(currentPage.value * itemsPerPage, props.backups.length);
    return `Mostrando ${startItem}-${endItem} de ${props.backups.length} backups`;
});

// Métodos de paginación
const nextPage = () => {
    if (hasNextPage.value) {
        currentPage.value++;
    }
};

const previousPage = () => {
    if (hasPreviousPage.value) {
        currentPage.value--;
    }
};

const goToPage = (page) => {
    if (page >= 1 && page <= totalPages.value) {
        currentPage.value = page;
    }
};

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
            timer: 5000,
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

// Métodos
const createBackup = () => {
    backupForm.post(route('backup.create'), {
        preserveScroll: true,
        onSuccess: () => {
            backupForm.reset();
            // Resetear a la primera página cuando se crea un nuevo backup
            currentPage.value = 1;
            // El mensaje de éxito se mostrará automáticamente por showFlashMessages
            router.reload();
        }
    });
};

// FUNCIÓN PARA RESTAURAR BACKUP
const performRestore = () => {
    if (!selectedBackup.value) return;
    
    restoreForm.backup_file = selectedBackup.value.filename;
    restoreForm.confirmation = true;
    
    restoreForm.post(route('backup.restore'), {
        preserveScroll: true,
        onSuccess: () => {
            restoreForm.reset();
            selectedBackup.value = null;
            // El mensaje de éxito se mostrará automáticamente por showFlashMessages
            // Mostrar un mensaje adicional informando sobre el reinicio
            setTimeout(() => {
                Swal.fire({
                    icon: 'info',
                    title: 'Reinicio del Sistema',
                    text: 'El sistema se reiniciará automáticamente para completar la restauración.',
                    timer: 5000,
                    timerProgressBar: true,
                    showConfirmButton: false
                });
            }, 1000);
        },
        onError: (errors) => {
            console.error('Error al restaurar backup:', errors);
            selectedBackup.value = null;
        }
    });
};

const deleteBackupFile = (filename) => {
    deleteForm.filename = filename;
    deleteForm.confirmation = true;
    
    deleteForm.post(route('backup.delete'), {
        preserveScroll: true,
        onSuccess: () => {
            deleteForm.reset();
            // Ajustar la página actual si es necesario
            if (paginatedBackups.value.length === 0 && currentPage.value > 1) {
                currentPage.value--;
            }
        },
        onError: (errors) => {
            console.error('Error al eliminar backup:', errors);
        }
    });
};

const downloadBackup = (filename) => {
    window.location.href = route('backup.download', { filename });
};

// Función para confirmar eliminación con SweetAlert
const confirmDelete = (backup) => {
    selectedBackup.value = backup;
    
    Swal.fire({
        title: '¿Eliminar Backup?',
        html: `
            <div class="text-left">
                <p class="mb-3">¿Está seguro de que desea eliminar el siguiente backup?</p>
                <div class="bg-gray-50 p-4 rounded-lg border">
                    <div class="flex items-center gap-3 mb-2">
                        <div class="w-10 h-10 bg-yellow-500 rounded-lg flex items-center justify-center">
                            <i class="fas fa-file-archive text-white text-sm"></i>
                        </div>
                        <div>
                            <h4 class="font-semibold text-gray-800">${backup.filename}</h4>
                            <p class="text-sm text-gray-600">Tamaño: ${backup.size}</p>
                        </div>
                    </div>
                    <p class="text-sm text-gray-700 mt-2">Creado: ${backup.created_at}</p>
                </div>
                <div class="mt-4 p-3 bg-red-50 border border-red-200 rounded-lg">
                    <div class="flex items-center gap-2 text-red-700">
                        <i class="fas fa-exclamation-triangle"></i>
                        <span class="font-semibold">Advertencia:</span>
                    </div>
                    <p class="text-red-600 text-sm mt-1">Esta acción no se puede deshacer. El backup será eliminado permanentemente.</p>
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
            deleteBackupFile(backup.filename);
        }
    });
};

// Función para confirmar restauración con SweetAlert - VERSIÓN MEJORADA
const confirmRestore = (backup) => {
    selectedBackup.value = backup;
    // Resetear el estado del checkbox
    restoreConfirmationChecked.value = false;
    
    Swal.fire({
        title: '¿Restaurar Sistema?',
        html: `
            <div class="text-left">
                <p class="mb-3">¿Está seguro de que desea restaurar el sistema desde este backup?</p>
                <div class="bg-gray-50 p-4 rounded-lg border">
                    <div class="flex items-center gap-3 mb-2">
                        <div class="w-10 h-10 bg-blue-500 rounded-lg flex items-center justify-center">
                            <i class="fas fa-undo text-white text-sm"></i>
                        </div>
                        <div>
                            <h4 class="font-semibold text-gray-800">${backup.filename}</h4>
                            <p class="text-sm text-gray-600">Tamaño: ${backup.size}</p>
                        </div>
                    </div>
                    <p class="text-sm text-gray-700 mt-2">Creado: ${backup.created_at}</p>
                </div>
                <div class="mt-4 p-3 bg-red-50 border border-red-200 rounded-lg">
                    <div class="flex items-center gap-2 text-red-700">
                        <i class="fas fa-exclamation-triangle"></i>
                        <span class="font-semibold">ADVERTENCIA CRÍTICA:</span>
                    </div>
                    <p class="text-red-600 text-sm mt-1">
                        <strong>Todos los datos actuales serán reemplazados.</strong><br>
                        La aplicación se reiniciará automáticamente.<br>
                        Esta acción es irreversible y no se puede deshacer.
                    </p>
                </div>
                <div class="mt-3 p-3 bg-orange-50 border border-orange-200 rounded-lg">
                    <div class="flex items-center gap-2 text-orange-700">
                        <i class="fas fa-check-circle"></i>
                        <span class="font-semibold">Confirmación requerida:</span>
                    </div>
                    <p class="text-orange-600 text-sm mt-1">
                        Marque la casilla de confirmación para habilitar el botón de restauración.
                    </p>
                </div>
                <div class="mt-3 p-3 bg-gray-50 border border-gray-200 rounded-lg">
                    <div class="flex items-center gap-2">
                        <input 
                            type="checkbox" 
                            id="restoreConfirmationCheckbox" 
                            class="w-4 h-4 text-gold bg-gray-100 border-gray-300 rounded focus:ring-gold focus:ring-2"
                            onchange="this.dispatchEvent(new CustomEvent('checkbox-change', { detail: this.checked }))"
                        >
                        <label for="restoreConfirmationCheckbox" class="text-sm text-gray-700 font-medium cursor-pointer">
                            Entiendo que esta acción es irreversible y acepto las consecuencias
                        </label>
                    </div>
                </div>
            </div>
        `,
        icon: 'warning',
        iconColor: '#dc2626',
        showCancelButton: true,
        confirmButtonColor: '#dc2626',
        cancelButtonColor: '#6b7280',
        confirmButtonText: 'Confirmar Restauración',
        cancelButtonText: 'Cancelar',
        reverseButtons: true,
        width: '650px',
        customClass: {
            popup: 'sweet-alert-custom',
            title: 'sweet-alert-title',
            htmlContainer: 'sweet-alert-content',
            confirmButton: 'restore-confirm-btn'
        },
        didOpen: () => {
            // Agregar event listener para el checkbox
            const checkbox = document.getElementById('restoreConfirmationCheckbox');
            if (checkbox) {
                checkbox.addEventListener('checkbox-change', (event) => {
                    restoreConfirmationChecked.value = event.detail;
                    updateConfirmButtonState();
                });
            }
            // Inicialmente deshabilitar el botón de confirmación
            updateConfirmButtonState();
        },
        preConfirm: () => {
            if (!restoreConfirmationChecked.value) {
                Swal.showValidationMessage('Debe confirmar que entiende los riesgos');
                return false;
            }
            return true;
        }
    }).then((result) => {
        if (result.isConfirmed) {
            performRestore();
        }
    });
};

// Función para actualizar el estado del botón de confirmación
const updateConfirmButtonState = () => {
    const confirmButton = document.querySelector('.restore-confirm-btn');
    if (confirmButton) {
        if (restoreConfirmationChecked.value) {
            confirmButton.disabled = false;
            confirmButton.style.opacity = '1';
            confirmButton.style.cursor = 'pointer';
        } else {
            confirmButton.disabled = true;
            confirmButton.style.opacity = '0.5';
            confirmButton.style.cursor = 'not-allowed';
        }
    }
};

// Información del sistema
const diskUsagePercentage = computed(() => {
    return props.diskSpace.percentage;
});

const diskUsageColor = computed(() => {
    if (diskUsagePercentage.value < 70) return 'success';
    if (diskUsagePercentage.value < 90) return 'warning';
    return 'error';
});
</script>

<template>
    <plantillamenudir />
    <Head title="Administración de Backups" />
    
    <div class="min-h-screen bg-gray-50">

        <!-- Contenido Principal -->
        <div class="max-w-7xl mx-auto py-6 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 px-4 sm:px-0">
                <!-- Panel de Información -->
                <div class="lg:col-span-1 space-y-6">
                    <!-- Tarjeta de Crear Backup -->
                    <div class="card-create">
                        <div class="card-header-create">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center space-x-2">
                                    <i class="fas fa-plus-circle text-white text-sm"></i>
                                    <h2 class="card-title-create">Crear Backup</h2>
                                </div>
                                <div class="card-badge">
                                    <span class="badge-text">Nuevo</span>
                                </div>
                            </div>
                        </div>

                        <div class="card-body-create">
                            <form @submit.prevent="createBackup" class="form-create">
                                <!-- Tipo de Backup -->
                                <div class="form-group">
                                    <div class="form-label-container">
                                        <div class="form-label-indicator"></div>
                                        <label class="form-label">Tipo de Backup</label>
                                        <span class="required-indicator">*</span>
                                    </div>
                                    
                                    <div class="space-y-2">
                                        <label class="flex items-center space-x-2 cursor-pointer">
                                            <input 
                                                v-model="backupForm.type" 
                                                type="radio" 
                                                value="full" 
                                                class="text-gold focus:ring-gold"
                                            >
                                            <div class="flex items-center space-x-1">
                                                <i class="fas fa-database text-gold text-sm"></i>
                                                <span class="text-sm text-brown-700">Completo (BD + Archivos)</span>
                                            </div>
                                        </label>
                                        
                                        <label class="flex items-center space-x-2 cursor-pointer">
                                            <input 
                                                v-model="backupForm.type" 
                                                type="radio" 
                                                value="database" 
                                                class="text-gold focus:ring-gold"
                                            >
                                            <div class="flex items-center space-x-1">
                                                <i class="fas fa-table text-gold text-sm"></i>
                                                <span class="text-sm text-brown-700">Solo Base de Datos</span>
                                            </div>
                                        </label>
                                        
                                        <label class="flex items-center space-x-2 cursor-pointer">
                                            <input 
                                                v-model="backupForm.type" 
                                                type="radio" 
                                                value="files" 
                                                class="text-gold focus:ring-gold"
                                            >
                                            <div class="flex items-center space-x-1">
                                                <i class="fas fa-folder text-gold text-sm"></i>
                                                <span class="text-sm text-brown-700">Solo Archivos</span>
                                            </div>
                                        </label>
                                    </div>
                                </div>

                                <!-- Descripción -->
                                <div class="form-group">
                                    <div class="form-label-container">
                                        <div class="form-label-indicator"></div>
                                        <label for="description" class="form-label">
                                            Descripción
                                        </label>
                                        <span class="optional-indicator">(Opcional)</span>
                                    </div>
                                    
                                    <div class="input-container">
                                        <div class="input-icon">
                                            <i class="fas fa-comment text-gray-400 text-sm"></i>
                                        </div>
                                        <input
                                            id="description"
                                            v-model="backupForm.description"
                                            type="text"
                                            class="form-input"
                                            :class="{
                                                'input-error': backupForm.description && !validateDescription
                                            }"
                                            placeholder="Ej: Backup mensual, Pre-actualización..."
                                            maxlength="255"
                                        />
                                    </div>
                                    
                                    <div class="form-feedback">
                                        <div v-if="backupForm.description && !validateDescription" class="error-message flex items-center space-x-1">
                                            <i class="fas fa-exclamation-circle text-xs"></i>
                                            <span>Máximo 255 caracteres</span>
                                        </div>
                                        
                                        <p class="help-text">
                                            <i class="fas fa-info-circle mr-1 text-xs"></i>
                                            Describe el propósito de este backup
                                        </p>
                                    </div>
                                </div>

                                <!-- Botón Crear -->
                                <div class="form-actions">
                                    <PrimaryButton 
                                        type="submit"
                                        class="btn-primary"
                                        :class="{
                                            'btn-disabled': !isBackupFormValid || backupForm.processing
                                        }"
                                        :disabled="!isBackupFormValid || backupForm.processing"
                                    >
                                        <i class="fas fa-database text-xs"></i>
                                        <span v-if="backupForm.processing">
                                            <span class="animate-pulse">Creando...</span>
                                        </span>
                                        <span v-else>
                                            Crear Backup
                                        </span>
                                    </PrimaryButton>
                                </div>
                            </form>
                        </div>
                    </div>

                    <!-- Información del Sistema -->
                    <div class="info-panel">
                        <div class="flex items-start space-x-2">
                            <i class="fas fa-info-circle info-icon"></i>
                            <div class="flex-1">
                                <h4 class="info-title">Información del Sistema</h4>
                                <div class="space-y-2 mt-2">
                                    <div class="flex justify-between text-sm">
                                        <span class="text-brown-600">Último Backup:</span>
                                        <span class="font-semibold">{{ systemInfo.last_backup }}</span>
                                    </div>
                                    <div class="flex justify-between text-sm">
                                        <span class="text-brown-600">Total de Backups:</span>
                                        <span class="font-semibold">{{ systemInfo.total_backups }}</span>
                                    </div>
                                    <div class="flex justify-between text-sm">
                                        <span class="text-brown-600">Tamaño Total:</span>
                                        <span class="font-semibold">{{ systemInfo.total_size }}</span>
                                    </div>
                                    <div class="flex justify-between text-sm">
                                        <span class="text-brown-600">Tamaño BD:</span>
                                        <span class="font-semibold">{{ systemInfo.database_size }}</span>
                                    </div>
                                    <div class="flex justify-between text-sm">
                                        <span class="text-brown-600">Versión App:</span>
                                        <span class="font-semibold">{{ systemInfo.app_version }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="lg:col-span-2">
                    <div class="card-create">
                        <div class="card-header-create">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center space-x-2">
                                    <i class="fas fa-history text-white text-sm"></i>
                                    <h2 class="card-title-create">Backups Existentes</h2>
                                </div>
                                <div class="card-badge">
                                    <span class="badge-text">{{ backups.length }} archivos</span>
                                </div>
                            </div>
                        </div>

                        <div class="card-body-create">
                            <!-- Estado vacío -->
                            <div v-if="backups.length === 0" class="empty-state">
                                <div class="empty-icon">
                                    <i class="fas fa-database text-gray-300 text-3xl"></i>
                                </div>
                                <h3 class="empty-title">No hay backups</h3>
                                <p class="empty-message">Crea tu primer backup para empezar</p>
                            </div>

                            <!-- Lista de backups -->
                            <div v-else class="space-y-3">
                                <div 
                                    v-for="backup in paginatedBackups" 
                                    :key="backup.filename"
                                    class="table-row"
                                >
                                    <div class="flex flex-col md:flex-row md:items-center md:justify-between p-4 gap-3">
                                        <!-- Información del backup -->
                                        <div class="flex items-center space-x-3 flex-1">
                                            <div class="icon-container">
                                                <i class="fas fa-file-archive icon-sm"></i>
                                            </div>
                                            <div class="flex-1 min-w-0">
                                                <h3 class="table-cell-title truncate">{{ backup.filename }}</h3>
                                                <p class="table-cell-subtitle">
                                                    Creado: {{ backup.created_at }} • Tamaño: {{ backup.size }}
                                                </p>
                                            </div>
                                        </div>
                                        
                                        <!-- Botones de acción - Ahora al final -->
                                        <div class="flex items-center justify-end space-x-2 md:ml-4">
                                            <button
                                                @click="downloadBackup(backup.filename)"
                                                class="btn-action btn-primary group"
                                                title="Descargar Backup"
                                            >
                                                <i class="fas fa-download text-xs"></i>
                                                <span class="btn-tooltip">Descargar</span>
                                            </button>
                                            
                                            <button
                                                @click="confirmRestore(backup)"
                                                class="btn-action btn-secondary group"
                                                title="Restaurar Backup"
                                            >
                                                <i class="fas fa-undo text-xs"></i>
                                                <span class="btn-tooltip">Restaurar</span>
                                            </button>
                                            
                                            <button
                                                @click="confirmDelete(backup)"
                                                class="btn-action btn-danger group"
                                                title="Eliminar Backup"
                                            >
                                                <i class="fas fa-trash text-xs"></i>
                                                <span class="btn-tooltip">Eliminar</span>
                                            </button>
                                        </div>
                                    </div>
                                </div>

                                <!-- Paginación -->
                                <div v-if="backups.length > itemsPerPage" class="flex items-center justify-between pt-4 border-t border-gray-200 mt-4">
                                    <!-- Información de página -->
                                    <div class="text-sm text-gray-600">
                                        {{ pageInfo }}
                                    </div>
                                    
                                    <!-- Controles de paginación -->
                                    <div class="flex items-center space-x-2">
                                        <!-- Botón anterior -->
                                        <button
                                            @click="previousPage"
                                            :disabled="!hasPreviousPage"
                                            class="pagination-btn pagination-prev"
                                            :class="{
                                                'pagination-disabled': !hasPreviousPage,
                                                'pagination-enabled': hasPreviousPage
                                            }"
                                        >
                                            <i class="fas fa-chevron-left text-xs"></i>
                                            <span class="hidden sm:inline">Anterior</span>
                                        </button>
                                        
                                        <!-- Números de página -->
                                        <div class="flex items-center space-x-1">
                                            <button
                                                v-for="page in totalPages"
                                                :key="page"
                                                @click="goToPage(page)"
                                                class="pagination-page"
                                                :class="{
                                                    'pagination-page-active': page === currentPage,
                                                    'pagination-page-inactive': page !== currentPage
                                                }"
                                            >
                                                {{ page }}
                                            </button>
                                        </div>
                                        
                                        <!-- Botón siguiente -->
                                        <button
                                            @click="nextPage"
                                            :disabled="!hasNextPage"
                                            class="pagination-btn pagination-next"
                                            :class="{
                                                'pagination-disabled': !hasNextPage,
                                                'pagination-enabled': hasNextPage
                                            }"
                                        >
                                            <span class="hidden sm:inline">Siguiente</span>
                                            <i class="fas fa-chevron-right text-xs"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div> 
            </div>
        </div>

        <!-- Indicador de Progreso -->
        <transition
            enter-active-class="transition ease-out duration-300"
            enter-from-class="opacity-0"
            enter-to-class="opacity-100"
        >
            <div v-if="backupForm.processing || restoreForm.processing" class="progress-indicator">
                <div class="progress-spinner"></div>
                <span class="progress-text">Procesando...</span>
            </div>
        </transition>
    </div>
</template>

<style scoped>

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
:global(.restore-confirm-btn:disabled) {
    opacity: 0.5;
    cursor: not-allowed;
}

:global(.restore-confirm-btn:not(:disabled)) {
    opacity: 1;
    cursor: pointer;
}
</style>