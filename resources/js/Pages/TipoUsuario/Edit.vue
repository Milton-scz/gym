<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';
import InputError from '@/Components/InputError.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import { ref, computed, onMounted } from 'vue';
import plantillamenudir from '@/Layouts/plantillamenudir.vue';

const props = defineProps({
    tipoUsuario: Object,
    errors: Object
});

const form = useForm({
    nombre: props.tipoUsuario.nombre,
    descripcion: props.tipoUsuario.descripcion
});

// Validaciones en tiempo real
const validateNombre = computed(() => {
    return form.nombre.trim().length >= 2 && 
           form.nombre.trim().length <= 100 &&
           /^[a-zA-ZáéíóúÁÉÍÓÚñÑ\s0-9\-]+$/.test(form.nombre);
});

const validateDescripcion = computed(() => {
    return !form.descripcion || form.descripcion.length <= 255;
});

const hasChanges = computed(() => {
    return form.nombre !== props.tipoUsuario.nombre || 
           form.descripcion !== props.tipoUsuario.descripcion;
});

const isFormValid = computed(() => {
    return validateNombre.value && validateDescripcion.value && hasChanges.value;
});

const submit = () => {
    form.put(route('tipoUsuario.update', props.tipoUsuario.codTipoUsuario), {
        preserveScroll: true,
        onSuccess: () => {
        }
    });
};

onMounted(() => {
    form.nombre = props.tipoUsuario.nombre;
    form.descripcion = props.tipoUsuario.descripcion;
});
</script>

<template>
    <plantillamenudir :auth="$page.props.auth" />
    <AppLayout title="Editar Tipo de Usuario">
        <Head title="Editar Tipo de Usuario" />
        
        <template #header>
            <div class="flex justify-between items-center">
                <div class="flex items-center space-x-3">
                    <div class="header-icon-edit bg-purple-500">
                        <i class="fas fa-edit text-white text-lg"></i>
                    </div>
                    <div>
                        <h1 class="page-title">Editar Tipo de Usuario</h1>
                        <p class="page-subtitle">Actualiza la información del tipo de usuario</p>
                    </div>
                </div>
                
                <div class="flex items-center space-x-3">
                    <Link 
                        :href="route('tipoUsuario.index')" 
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
                <div class="card-header-edit bg-purple-600">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-2">
                            <i class="fas fa-edit text-white text-sm"></i>
                            <h2 class="card-title-edit">EDITAR TIPO DE USUARIO</h2>
                        </div>
                        <div class="card-badge-edit">
                            <span class="badge-text-edit">Editando: {{ tipoUsuario.nombre }}</span>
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
                                <div class="form-label-indicator-edit bg-purple-500"></div>
                                <label for="nombre" class="form-label">
                                    Nombre del Tipo de Usuario
                                </label>
                                <span class="required-indicator">*</span>
                            </div>
                            
                            <div class="input-container">
                                <div class="input-icon">
                                    <i class="fas fa-user-tag text-gray-400 text-sm"></i>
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
                                    placeholder="Ej: Administrador, Cliente, Instructor..."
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
                                
                                <p class="help-text">
                                    <i class="fas fa-info-circle mr-1 text-xs"></i>
                                    Nombre único y descriptivo para el tipo de usuario
                                </p>
                            </div>
                        </div>

                        <!-- Campo Descripción -->
                        <div class="form-group">
                            <div class="form-label-container">
                                <div class="form-label-indicator-edit bg-purple-500"></div>
                                <label for="descripcion" class="form-label">
                                    Descripción
                                </label>
                                <span class="optional-indicator">(Opcional)</span>
                            </div>
                            
                            <div class="textarea-container">
                                <div class="textarea-icon">
                                    <i class="fas fa-align-left text-gray-400 text-sm"></i>
                                </div>
                                <textarea
                                    id="descripcion"
                                    v-model="form.descripcion"
                                    rows="3"
                                    class="form-textarea"
                                    :class="{
                                        'input-error': errors.descripcion || (form.descripcion && !validateDescripcion),
                                        'input-success': form.descripcion && validateDescripcion && hasChanges,
                                        'input-warning': form.descripcion && validateDescripcion && !hasChanges
                                    }"
                                    placeholder="Describe las funciones y permisos de este tipo de usuario..."
                                    maxlength="255"
                                ></textarea>
                            </div>
                            
                            <!-- Contador de caracteres y mensajes -->
                            <div class="textarea-footer">
                                <div class="textarea-feedback">
                                    <InputError v-if="errors.descripcion" :message="errors.descripcion" class="error-message" />
                                    
                                    <div v-if="form.descripcion && !validateDescripcion" class="error-message flex items-center space-x-1">
                                        <i class="fas fa-exclamation-circle text-xs"></i>
                                        <span>Máximo 255 caracteres</span>
                                    </div>
                                    
                                    <div v-if="form.descripcion && validateDescripcion && hasChanges" class="success-message flex items-center space-x-1">
                                        <i class="fas fa-check-circle text-xs"></i>
                                        <span>Descripción válida - Cambios detectados</span>
                                    </div>
                                </div>
                                
                                <div class="character-counter">
                                    <span class="counter-text" :class="{
                                        'counter-normal': form.descripcion.length <= 255,
                                        'counter-error': form.descripcion.length > 255
                                    }">
                                        {{ form.descripcion.length }}/255
                                    </span>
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
                        <div class="info-panel-edit bg-purple-50 border-purple-200">
                            <div class="flex items-start space-x-2">
                                <i class="fas fa-info-circle info-icon-edit text-purple-600"></i>
                                <div>
                                    <h4 class="info-title-edit text-purple-800">Información Importante</h4>
                                    <ul class="info-list-edit">
                                        <li class="flex items-center space-x-1">
                                            <i class="fas fa-check info-check-edit text-purple-600"></i>
                                            <span class="text-purple-700">Cambios aplicados inmediatamente</span>
                                        </li>
                                        <li class="flex items-center space-x-1">
                                            <i class="fas fa-check info-check-edit text-purple-600"></i>
                                            <span class="text-purple-700">Nombre único en el sistema</span>
                                        </li>
                                        <li class="flex items-center space-x-1">
                                            <i class="fas fa-check info-check-edit text-purple-600"></i>
                                            <span class="text-purple-700">Afecta los permisos de los usuarios asignados</span>
                                        </li>
                                        <li class="flex items-center space-x-1">
                                            <i class="fas fa-check info-check-edit text-purple-600"></i>
                                            <span class="text-purple-700">Puedes cancelar para mantener los datos actuales</span>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>

                        <!-- Botones de Acción -->
                        <div class="form-actions-edit">
                            <div class="edit-info">
                                <i class="fas fa-history text-xs"></i>
                                <span>Editando tipo de usuario #{{ tipoUsuario.codTipoUsuario }}</span>
                            </div>
                            
                            <div class="action-buttons">
                                <Link 
                                    :href="route('tipoUsuario.index')" 
                                    class="btn-secondary"
                                >
                                    <i class="fas fa-times text-xs"></i>
                                    Cancelar
                                </Link>
                                
                                <PrimaryButton 
                                    type="submit"
                                    class="btn-primary-edit bg-purple-600 hover:bg-purple-700 focus:ring-purple-500"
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
                                        Actualizar Tipo de Usuario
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