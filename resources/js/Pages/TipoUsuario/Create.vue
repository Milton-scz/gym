<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';
import InputError from '@/Components/InputError.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import plantillamenudir from '@/Layouts/plantillamenudir.vue';
import { ref, computed } from 'vue';

const props = defineProps({
    errors: Object
});

const form = useForm({
    nombre: '',
    descripcion: ''
});

const validateNombre = computed(() => {
    return form.nombre.trim().length >= 2 && 
           form.nombre.trim().length <= 100 &&
           /^[a-zA-ZáéíóúÁÉÍÓÚñÑ\s0-9\-]+$/.test(form.nombre);
});

const validateDescripcion = computed(() => {
    return !form.descripcion || form.descripcion.length <= 255;
});

const isFormValid = computed(() => {
    return validateNombre.value && validateDescripcion.value;
});

const submit = () => {
    form.post(route('tipoUsuario.store'), {
        preserveScroll: true,
        onSuccess: () => {
            form.reset();
        }
    });
};
</script>

<template>
    <plantillamenudir :auth="$page.props.auth" />
    <AppLayout title="Crear Tipo de Usuario">
        <Head title="Crear Nuevo Tipo de Usuario" />
        
        <template #header>
            <div class="flex justify-between items-center">
                <div class="flex items-center space-x-3">
                    <div class="header-icon bg-purple-500">
                        <i class="fas fa-user-tag text-white text-lg"></i>
                    </div>
                    <div>
                        <h1 class="page-title">Crear Nuevo Tipo de Usuario</h1>
                        <p class="page-subtitle">Agrega un nuevo tipo de usuario para el sistema</p>
                    </div>
                </div>
                
                <Link 
                    :href="route('tipoUsuario.index')" 
                    class="btn-secondary"
                >
                    <i class="fas fa-arrow-left text-xs"></i>
                    Volver
                </Link>
            </div>
        </template>

        <div class="container-create">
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

            <div class="card-create">
                <div class="card-header-create bg-purple-600">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-2">
                            <i class="fas fa-plus-circle text-white text-sm"></i>
                            <h2 class="card-title-create">Información del Tipo de Usuario</h2>
                        </div>
                        <div class="card-badge">
                            <span class="badge-text">Nuevo</span>
                        </div>
                    </div>
                </div>

                <!-- Cuerpo del Formulario -->
                <div class="card-body-create">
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
                    <form @submit.prevent="submit" class="form-create">
                        <!-- Campo Nombre -->
                        <div class="form-group">
                            <div class="form-label-container">
                                <div class="form-label-indicator bg-purple-500"></div>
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
                                        'input-success': form.nombre && validateNombre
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
                                
                                <div v-if="form.nombre && validateNombre" class="success-message flex items-center space-x-1">
                                    <i class="fas fa-check-circle text-xs"></i>
                                    <span>Nombre válido</span>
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
                                <div class="form-label-indicator bg-purple-500"></div>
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
                                        'input-success': form.descripcion && validateDescripcion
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
                                    
                                    <p class="help-text">
                                        <i class="fas fa-lightbulb mr-1 text-xs"></i>
                                        Descripción opcional para identificar el tipo de usuario
                                    </p>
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

                        <!-- Información Adicional -->
                        <div class="info-panel bg-purple-50 border-purple-200">
                            <div class="flex items-start space-x-2">
                                <i class="fas fa-info-circle info-icon text-purple-600"></i>
                                <div>
                                    <h4 class="info-title text-purple-800">Información Importante</h4>
                                    <ul class="info-list">
                                        <li class="flex items-center space-x-1">
                                            <i class="fas fa-check info-check text-purple-600"></i>
                                            <span class="text-purple-700">Define los permisos y acceso del usuario</span>
                                        </li>
                                        <li class="flex items-center space-x-1">
                                            <i class="fas fa-check info-check text-purple-600"></i>
                                            <span class="text-purple-700">Editable en cualquier momento</span>
                                        </li>
                                        <li class="flex items-center space-x-1">
                                            <i class="fas fa-check info-check text-purple-600"></i>
                                            <span class="text-purple-700">Nombre único en el sistema</span>
                                        </li>
                                        <li class="flex items-center space-x-1">
                                            <i class="fas fa-check info-check text-purple-600"></i>
                                            <span class="text-purple-700">Afecta los permisos de los usuarios asignados</span>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>

                        <!-- Botones de Acción -->
                        <div class="form-actions">
                            <Link 
                                :href="route('tipoUsuario.index')" 
                                class="btn-secondary"
                            >
                                <i class="fas fa-times text-xs"></i>
                                Cancelar
                            </Link>
                            
                            <PrimaryButton 
                                type="submit"
                                class="btn-primary bg-purple-600 hover:bg-purple-700 focus:ring-purple-500"
                                :class="{
                                    'btn-disabled': !isFormValid || form.processing
                                }"
                                :disabled="!isFormValid || form.processing"
                            >
                                <i class="fas fa-save text-xs"></i>
                                <span v-if="form.processing">
                                    <span class="animate-pulse">Creando...</span>
                                </span>
                                <span v-else>
                                    Crear Tipo de Usuario
                                </span>
                            </PrimaryButton>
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
                <div v-if="form.processing" class="progress-indicator">
                    <div class="progress-spinner"></div>
                    <span class="progress-text">Procesando...</span>
                </div>
            </transition>
        </div>
    </AppLayout>
</template>