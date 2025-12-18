<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';
import InputError from '@/Components/InputError.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import { ref, computed, onMounted } from 'vue';
import plantillamenudir from '@/Layouts/plantillamenudir.vue';

const props = defineProps({
    servicio: Object,
    errors: Object
});

const form = useForm({
    nombre: props.servicio.nombre,
    descripcion: props.servicio.descripcion,
    estado: props.servicio.estado
});

// Validaciones en tiempo real
const validateNombre = computed(() => {
    return form.nombre.trim().length >= 2 && 
           form.nombre.trim().length <= 100 &&
           /^[a-zA-ZáéíóúÁÉÍÓÚñÑ\s0-9\-]+$/.test(form.nombre);
});

const validateDescripcion = computed(() => {
    return form.descripcion.trim().length >= 10 && 
           form.descripcion.trim().length <= 500;
});

const hasChanges = computed(() => {
    return form.nombre !== props.servicio.nombre || 
           form.descripcion !== props.servicio.descripcion ||
           form.estado !== props.servicio.estado;
});

const isFormValid = computed(() => {
    return validateNombre.value && validateDescripcion.value && hasChanges.value;
});

const submit = () => {
    form.put(route('servicio.update', props.servicio.codServicio), {
        preserveScroll: true,
        onSuccess: () => {
        }
    });
};

onMounted(() => {
    form.nombre = props.servicio.nombre;
    form.descripcion = props.servicio.descripcion;
    form.estado = props.servicio.estado;
});
</script>

<template>
     <plantillamenudir :auth="$page.props.auth"/>
    <AppLayout title="Editar Servicio">
        <Head title="Editar Servicio" />
        
        <template #header>
            <div class="flex justify-between items-center">
                <div class="flex items-center space-x-3">
                    <div class="header-icon-edit bg-blue-500">
                        <i class="fas fa-edit text-white text-lg"></i>
                    </div>
                    <div>
                        <h1 class="page-title">Editar Servicio</h1>
                        <p class="page-subtitle">Actualiza la información del servicio</p>
                    </div>
                </div>
                
                <div class="flex items-center space-x-3">
                    <Link 
                        :href="route('servicio.index')" 
                        class="btn-secondary"
                    >
                        <i class="fas fa-arrow-left text-xs"></i>
                        Volver
                    </Link>
                </div>
            </div>
        </template>

        <div class="container-edit">
            <!-- Alertas -->
            <transition
                enter-active-class="transition ease-out duration-300"
                enter-from-class="opacity-0 translate-y-2"
                enter-to-class="opacity-100 translate-y-0"
                leave-active-class="transition ease-in duration-200"
                leave-from-class="opacity-100 translate-y-0"
                leave-to-class="opacity-0 translate-y-2"
            >
                <div v-if="$page.props.flash.success" class="mb-4">
                    <div class="alert-success">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center">
                                <i class="fas fa-check-circle alert-icon-success"></i>
                                <p class="alert-message">{{ $page.props.flash.success }}</p>
                            </div>
                            <button @click="$page.props.flash.success = null" class="alert-close">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </transition>

            <transition
                enter-active-class="transition ease-out duration-300"
                enter-from-class="opacity-0 translate-y-2"
                enter-to-class="opacity-100 translate-y-0"
                leave-active-class="transition ease-in duration-200"
                leave-from-class="opacity-100 translate-y-0"
                leave-to-class="opacity-0 translate-y-2"
            >
                <div v-if="$page.props.flash.error" class="mb-4">
                    <div class="alert-error">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center">
                                <i class="fas fa-exclamation-triangle alert-icon-error"></i>
                                <p class="alert-message">{{ $page.props.flash.error }}</p>
                            </div>
                            <button @click="$page.props.flash.error = null" class="alert-close">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </transition>

            <!-- Tarjeta Principal de Edición -->
            <div class="card-edit">
                <!-- Header de la Tarjeta -->
                <div class="card-header-edit bg-blue-500">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-2">
                            <i class="fas fa-edit text-white text-sm"></i>
                            <h2 class="card-title-edit">FORMULARIO DE EDICIÓN</h2>
                        </div>
                        <div class="card-badge-edit">
                            <span class="badge-text-edit">Editando: {{ servicio.nombre }}</span>
                        </div>
                    </div>
                </div>

                <!-- Cuerpo del Formulario -->
                <div class="card-body-edit">
                    <!-- Errores de Validación -->
                    <transition
                        enter-active-class="transition ease-out duration-300"
                        enter-from-class="opacity-0 translate-y-2"
                        enter-to-class="opacity-100 translate-y-0"
                    >
                        <div v-if="Object.keys(errors).length > 0" class="mb-4">
                            <div class="validation-errors">
                                <div class="flex items-start space-x-2">
                                    <i class="fas fa-exclamation-triangle validation-icon"></i>
                                    <div class="flex-1">
                                        <h3 class="validation-title">Errores de Validación</h3>
                                        <ul class="validation-list">
                                            <li v-for="(error, field) in errors" :key="field" class="flex items-center">
                                                <i class="fas fa-circle validation-dot"></i>
                                                {{ error }}
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </transition>

                    <!-- Formulario -->
                    <form @submit.prevent="submit" class="form-edit">
                        <!-- Campo Nombre -->
                        <div class="form-group">
                            <div class="form-label-container">
                                <div class="form-label-indicator-edit"></div>
                                <label for="nombre" class="form-label">
                                    Nombre del Servicio
                                </label>
                                <span class="required-indicator">*</span>
                            </div>
                            
                            <div class="input-container">
                                <div class="input-icon">
                                    <i class="fas fa-dumbbell text-gray-400 text-sm"></i>
                                </div>
                                <input
                                    id="nombre"
                                    v-model="form.nombre"
                                    type="text"
                                    class="form-input"
                                    :class="{
                                        'input-error': errors.nombre || (form.nombre && !validateNombre),
                                        'input-success': form.nombre && validateNombre && hasChanges,
                                        'input-warning': form.nombre && validateNombre && !hasChanges
                                    }"
                                    placeholder="Ej: Entrenamiento Personalizado, Clase de Yoga..."
                                    required
                                />
                            </div>
                            
                            <!-- Mensajes de ayuda y error -->
                            <div class="form-feedback">
                                <InputError v-if="errors.nombre" :message="errors.nombre" class="error-message" />
                                
                                <div v-if="form.nombre && !validateNombre" class="error-message flex items-center space-x-1">
                                    <i class="fas fa-exclamation-circle text-xs"></i>
                                    <span>Entre 2-100 caracteres, solo letras, números y guiones</span>
                                </div>
                                
                                <div v-if="form.nombre && validateNombre && hasChanges" class="success-message flex items-center space-x-1">
                                    <i class="fas fa-check-circle text-xs"></i>
                                    <span>Nombre válido - Cambios detectados</span>
                                </div>
                                
                                <div v-if="form.nombre && validateNombre && !hasChanges" class="warning-message flex items-center space-x-1">
                                    <i class="fas fa-info-circle text-xs"></i>
                                    <span>Nombre válido - Realiza cambios para actualizar</span>
                                </div>
                            </div>
                        </div>

                        <!-- Campo Descripción -->
                        <div class="form-group">
                            <div class="form-label-container">
                                <div class="form-label-indicator-edit"></div>
                                <label for="descripcion" class="form-label">
                                    Descripción del Servicio
                                </label>
                                <span class="required-indicator">*</span>
                            </div>
                            
                            <div class="textarea-container">
                                <div class="textarea-icon">
                                    <i class="fas fa-align-left text-gray-400 text-sm"></i>
                                </div>
                                <textarea
                                    id="descripcion"
                                    v-model="form.descripcion"
                                    rows="4"
                                    class="form-textarea"
                                    :class="{
                                        'input-error': errors.descripcion || (form.descripcion && !validateDescripcion),
                                        'input-success': form.descripcion && validateDescripcion && hasChanges,
                                        'input-warning': form.descripcion && validateDescripcion && !hasChanges
                                    }"
                                    placeholder="Describe detalladamente el servicio, incluyendo beneficios, horarios, requisitos..."
                                    required
                                    maxlength="500"
                                ></textarea>
                            </div>
                            
                            <!-- Contador de caracteres y mensajes -->
                            <div class="textarea-footer">
                                <div class="textarea-feedback">
                                    <InputError v-if="errors.descripcion" :message="errors.descripcion" class="error-message" />
                                    
                                    <div v-if="form.descripcion && !validateDescripcion" class="error-message flex items-center space-x-1">
                                        <i class="fas fa-exclamation-circle text-xs"></i>
                                        <span>Entre 10-500 caracteres (actual: {{ form.descripcion.length }})</span>
                                    </div>
                                    
                                    <div v-if="form.descripcion && validateDescripcion && hasChanges" class="success-message flex items-center space-x-1">
                                        <i class="fas fa-check-circle text-xs"></i>
                                        <span>Descripción válida - Cambios detectados</span>
                                    </div>

                                    <div v-if="form.descripcion && validateDescripcion && !hasChanges" class="warning-message flex items-center space-x-1">
                                        <i class="fas fa-info-circle text-xs"></i>
                                        <span>Descripción válida - Realiza cambios para actualizar</span>
                                    </div>
                                </div>
                                
                                <div class="character-counter">
                                    <span class="counter-text" :class="{
                                        'counter-normal': form.descripcion.length <= 500 && form.descripcion.length >= 10,
                                        'counter-warning': form.descripcion.length > 0 && form.descripcion.length < 10,
                                        'counter-error': form.descripcion.length > 500
                                    }">
                                        {{ form.descripcion.length }}/500
                                    </span>
                                </div>
                            </div>
                        </div>

                        <!-- Campo Estado -->
                        <div class="form-group">
                            <div class="form-label-container">
                                <div class="form-label-indicator-edit"></div>
                                <label for="estado" class="form-label">
                                    Estado del Servicio
                                </label>
                                <span class="required-indicator">*</span>
                            </div>
                            
                            <div class="radio-group">
                                <div class="radio-options">
                                    <label class="radio-option" :class="{ 'radio-option-selected': form.estado }">
                                        <input
                                            type="radio"
                                            v-model="form.estado"
                                            :value="true"
                                            class="radio-input"
                                        />
                                        <div class="radio-content">
                                            <div class="radio-icon bg-green-100">
                                                <i class="fas fa-check text-green-600 text-xs"></i>
                                            </div>
                                            <div class="radio-text">
                                                <span class="radio-title">Activo</span>
                                                <span class="radio-description">El servicio estará disponible para los clientes</span>
                                            </div>
                                        </div>
                                    </label>
                                    
                                    <label class="radio-option" :class="{ 'radio-option-selected': !form.estado }">
                                        <input
                                            type="radio"
                                            v-model="form.estado"
                                            :value="false"
                                            class="radio-input"
                                        />
                                        <div class="radio-content">
                                            <div class="radio-icon bg-red-100">
                                                <i class="fas fa-times text-red-600 text-xs"></i>
                                            </div>
                                            <div class="radio-text">
                                                <span class="radio-title">Inactivo</span>
                                                <span class="radio-description">El servicio no estará disponible temporalmente</span>
                                            </div>
                                        </div>
                                    </label>
                                </div>
                                
                                <div class="form-feedback">
                                    <InputError v-if="errors.estado" :message="errors.estado" class="error-message" />
                                    
                                    <div v-if="hasChanges && form.estado !== servicio.estado" class="success-message flex items-center space-x-1">
                                        <i class="fas fa-sync-alt text-xs"></i>
                                        <span>Estado modificado - {{ form.estado ? 'Activo' : 'Inactivo' }}</span>
                                    </div>
                                    
                                    <p class="help-text">
                                        <i class="fas fa-info-circle mr-1 text-xs"></i>
                                        Los servicios inactivos no estarán disponibles para los clientes
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- Indicador de Cambios -->
                        <transition
                            enter-active-class="transition ease-out duration-300"
                            enter-from-class="opacity-0 translate-y-2"
                            enter-to-class="opacity-100 translate-y-0"
                        >
                            <div v-if="hasChanges" class="changes-indicator">
                                <div class="flex items-center space-x-2">
                                    <i class="fas fa-sync-alt changes-icon"></i>
                                    <div>
                                        <h4 class="changes-title">Cambios Detectados</h4>
                                        <p class="changes-message">Se han detectado modificaciones. Puedes guardar los cambios.</p>
                                    </div>
                                </div>
                            </div>
                        </transition>

                        <!-- Información Adicional -->
                        <div class="info-panel-edit">
                            <div class="flex items-start space-x-2">
                                <i class="fas fa-info-circle info-icon-edit"></i>
                                <div>
                                    <h4 class="info-title-edit">Información Importante</h4>
                                    <ul class="info-list-edit">
                                        <li class="flex items-center space-x-1">
                                            <i class="fas fa-check info-check-edit"></i>
                                            <span>Cambios aplicados inmediatamente</span>
                                        </li>
                                        <li class="flex items-center space-x-1">
                                            <i class="fas fa-check info-check-edit"></i>
                                            <span>Nombre único en el sistema</span>
                                        </li>
                                        <li class="flex items-center space-x-1">
                                            <i class="fas fa-check info-check-edit"></i>
                                            <span>Los servicios inactivos no estarán visibles</span>
                                        </li>
                                        <li class="flex items-center space-x-1">
                                            <i class="fas fa-check info-check-edit"></i>
                                            <span>Puedes cancelar para deshacer cambios</span>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>

                        <!-- Botones de Acción -->
                        <div class="form-actions-edit">
                            <div class="edit-info">
                                <i class="fas fa-history text-xs"></i>
                                <span>Editando servicio #{{ servicio.codServicio }}</span>
                                <span class="status-badge" :class="servicio.estado ? 'status-active' : 'status-inactive'">
                                    {{ servicio.estado ? 'ACTIVO' : 'INACTIVO' }}
                                </span>
                            </div>
                            
                            <div class="action-buttons">
                                <Link 
                                    :href="route('servicio.index')" 
                                    class="btn-secondary"
                                >
                                    <i class="fas fa-times text-xs"></i>
                                    Cancelar
                                </Link>
                                
                                <PrimaryButton 
                                    type="submit"
                                    class="btn-primary-edit"
                                    :class="{
                                        'btn-disabled': !isFormValid || form.processing
                                    }"
                                    :disabled="!isFormValid || form.processing"
                                >
                                    <i class="fas fa-save text-xs"></i>
                                    <span v-if="form.processing">
                                        <span class="animate-pulse">Actualizando...</span>
                                    </span>
                                    <span v-else>
                                        Actualizar Servicio
                                    </span>
                                </PrimaryButton>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Indicador de Progreso -->
            <transition
                enter-active-class="transition ease-out duration-300"
                enter-from-class="opacity-0"
                enter-to-class="opacity-100"
            >
                <div v-if="form.processing" class="progress-indicator-edit">
                    <div class="progress-spinner"></div>
                    <span class="progress-text">Guardando cambios...</span>
                </div>
            </transition>
        </div>
    </AppLayout>
</template>

<style scoped>
/* Estilos específicos para los radio buttons */
.radio-group {
    @apply space-y-2;
}

.radio-options {
    @apply grid grid-cols-1 md:grid-cols-2 gap-3;
}

.radio-option {
    @apply border-2 border-gray-200 rounded-lg p-4 cursor-pointer transition-all duration-200;
}

.radio-option:hover {
    @apply border-blue-300 bg-blue-50;
}

.radio-option-selected {
    @apply border-blue-500 bg-blue-50 ring-2 ring-blue-200;
}

.radio-input {
    @apply sr-only;
}

.radio-content {
    @apply flex items-start space-x-3;
}

.radio-icon {
    @apply w-8 h-8 rounded-full flex items-center justify-center flex-shrink-0 mt-1;
}

.radio-text {
    @apply flex-1;
}

.radio-title {
    @apply block font-semibold text-gray-800 text-sm;
}

.radio-description {
    @apply block text-xs text-gray-600 mt-1;
}

/* Contador de caracteres con colores */
.counter-warning {
    @apply text-orange-600 font-medium;
}

.counter-error {
    @apply text-red-600 font-bold;
}

/* Estado del servicio en el header de edición */
.status-badge {
    @apply px-2 py-1 rounded-full text-xs font-medium ml-2;
}

.status-active {
    @apply bg-green-100 text-green-800;
}

.status-inactive {
    @apply bg-red-100 text-red-800;
}

/* Estilos para el campo de precio */
.input-container {
    @apply relative;
}

.pl-12 {
    padding-left: 3rem;
}

.absolute.left-10 {
    left: 2.5rem;
}

</style>