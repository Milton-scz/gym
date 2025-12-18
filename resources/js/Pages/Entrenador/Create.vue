<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';
import InputError from '@/Components/InputError.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import plantillamenudir from '@/Layouts/plantillamenudir.vue';
import { ref, computed, watch } from 'vue';

const props = defineProps({
    errors: Object
});

const form = useForm({
    nombre: '',
    apellidoPaterno: '',
    apellidoMaterno: '',
    carnetIdentidad: '',
    celular: '',
    especialidad: '',
    name: '', // Campo para nombre de usuario
    email: '',
    password: '',
    password_confirmation: '',
    activo: true
});

// Validaciones computadas
const validateNombre = computed(() => {
    return form.nombre.trim().length >= 2 && 
           form.nombre.trim().length <= 50 &&
           /^[a-zA-ZáéíóúÁÉÍÓÚñÑ\s]+$/.test(form.nombre);
});

const validateApellidoPaterno = computed(() => {
    return form.apellidoPaterno.trim().length >= 2 && 
           form.apellidoPaterno.trim().length <= 50 &&
           /^[a-zA-ZáéíóúÁÉÍÓÚñÑ\s]+$/.test(form.apellidoPaterno);
});

const validateApellidoMaterno = computed(() => {
    return form.apellidoMaterno.trim().length >= 2 && 
           form.apellidoMaterno.trim().length <= 50 &&
           /^[a-zA-ZáéíóúÁÉÍÓÚñÑ\s]+$/.test(form.apellidoMaterno);
});

const validateCarnetIdentidad = computed(() => {
    return form.carnetIdentidad.length >= 5 && 
           form.carnetIdentidad.length <= 15 &&
           /^[0-9a-zA-Z]+$/.test(form.carnetIdentidad);
});

const validateCelular = computed(() => {
    return !form.celular || (form.celular.length >= 8 && 
           form.celular.length <= 15 &&
           /^[0-9+\-\s]+$/.test(form.celular));
});

const validateEspecialidad = computed(() => {
    return form.especialidad.trim().length >= 2 && 
           form.especialidad.trim().length <= 100 &&
           /^[a-zA-ZáéíóúÁÉÍÓÚñÑ\s\-]+$/.test(form.especialidad);
});

// Validación para el nombre de usuario
const validateUsername = computed(() => {
    return form.name.trim().length >= 3 && 
           form.name.trim().length <= 50 &&
           /^[a-zA-Z0-9_.-]+$/.test(form.name);
});

const validateEmail = computed(() => {
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return emailRegex.test(form.email);
});

const validatePassword = computed(() => {
    return form.password.length >= 8;
});

const validatePasswordConfirmation = computed(() => {
    return form.password === form.password_confirmation;
});

const isFormValid = computed(() => {
    return validateNombre.value && 
           validateApellidoPaterno.value && 
           validateApellidoMaterno.value &&
           validateCarnetIdentidad.value &&
           validateEspecialidad.value &&
           validateUsername.value && // Incluir validación de username
           validateEmail.value &&
           validatePassword.value &&
           validatePasswordConfirmation.value;
});

const submit = () => {
    form.post(route('entrenadores.store'), {
        preserveScroll: true,
        onSuccess: () => {
            form.reset();
        }
    });
};

// Generar nombre de usuario automáticamente cuando se llenen nombre y apellido
watch([() => form.nombre, () => form.apellidoPaterno], ([nombre, apellidoPaterno]) => {
    if (nombre && apellidoPaterno && !form.name) {
        const username = nombre.toLowerCase().charAt(0) + 
                        apellidoPaterno.toLowerCase().replace(/\s/g, '');
        form.name = username;
    }
});

// Función para generar username manualmente
const generateUsername = () => {
    if (form.nombre && form.apellidoPaterno) {
        const username = form.nombre.toLowerCase().charAt(0) + 
                        form.apellidoPaterno.toLowerCase().replace(/\s/g, '');
        form.name = username;
    }
};
</script>

<template>
    <plantillamenudir />
    <AppLayout title="Registrar Entrenador">
        <Head title="Registrar Nuevo Entrenador" />
        
        <template #header>
            <div class="flex justify-between items-center">
                <div class="flex items-center space-x-3">
                    <div class="header-icon">
                        <i class="fas fa-user-plus text-white text-lg"></i>
                    </div>
                    <div>
                        <h1 class="page-title">Registrar Nuevo Entrenador</h1>
                        <p class="page-subtitle">Agrega un nuevo entrenador al sistema</p>
                    </div>
                </div>
                
                <Link 
                    :href="route('entrenadores.index')" 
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
                <div class="card-header-create">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-2">
                            <i class="fas fa-user-plus text-white text-sm"></i>
                            <h2 class="card-title-create">Información del Entrenador</h2>
                        </div>
                        <div class="card-badge">
                            <span class="badge-text">Nuevo Registro</span>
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
                        <!-- Sección de Información Personal -->
                        <div class="form-section">
                            
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                <!-- Campo Nombre -->
                                <div class="form-group">
                                    <div class="form-label-container">
                                        <div class="form-label-indicator"></div>
                                        <label for="nombre" class="form-label">
                                            Nombre
                                        </label>
                                        <span class="required-indicator">*</span>
                                    </div>
                                    
                                    <div class="input-container">
                                        <div class="input-icon">
                                            <i class="fas fa-user text-gray-400 text-sm"></i>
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
                                            placeholder="Ej: Juan"
                                            required
                                        />
                                    </div>
                                    
                                    <div class="form-feedback">
                                        <InputError v-if="errors.nombre" :message="errors.nombre" class="error-message" />
                                        
                                        <div v-if="form.nombre && !validateNombre" class="error-message flex items-center space-x-1">
                                            <i class="fas fa-exclamation-circle text-xs"></i>
                                            <span>Entre 2-50 caracteres, solo letras</span>
                                        </div>
                                        
                                        <div v-if="form.nombre && validateNombre" class="success-message flex items-center space-x-1">
                                            <i class="fas fa-check-circle text-xs"></i>
                                            <span>Nombre válido</span>
                                        </div>
                                    </div>
                                </div>

                                <!-- Campo Apellido Paterno -->
                                <div class="form-group">
                                    <div class="form-label-container">
                                        <div class="form-label-indicator"></div>
                                        <label for="apellidoPaterno" class="form-label">
                                            Apellido Paterno
                                        </label>
                                        <span class="required-indicator">*</span>
                                    </div>
                                    
                                    <div class="input-container">
                                        <div class="input-icon">
                                            <i class="fas fa-user text-gray-400 text-sm"></i>
                                        </div>
                                        <input
                                            id="apellidoPaterno"
                                            v-model="form.apellidoPaterno"
                                            type="text"
                                            class="form-input"
                                            :class="{
                                                'input-error': errors.apellidoPaterno || (form.apellidoPaterno && !validateApellidoPaterno),
                                                'input-success': form.apellidoPaterno && validateApellidoPaterno
                                            }"
                                            placeholder="Ej: Pérez"
                                            required
                                        />
                                    </div>
                                    
                                    <div class="form-feedback">
                                        <InputError v-if="errors.apellidoPaterno" :message="errors.apellidoPaterno" class="error-message" />
                                        
                                        <div v-if="form.apellidoPaterno && !validateApellidoPaterno" class="error-message flex items-center space-x-1">
                                            <i class="fas fa-exclamation-circle text-xs"></i>
                                            <span>Entre 2-50 caracteres, solo letras</span>
                                        </div>
                                    </div>
                                </div>

                                <!-- Campo Apellido Materno -->
                                <div class="form-group">
                                    <div class="form-label-container">
                                        <div class="form-label-indicator"></div>
                                        <label for="apellidoMaterno" class="form-label">
                                            Apellido Materno
                                        </label>
                                        <span class="required-indicator">*</span>
                                    </div>
                                    
                                    <div class="input-container">
                                        <div class="input-icon">
                                            <i class="fas fa-user text-gray-400 text-sm"></i>
                                        </div>
                                        <input
                                            id="apellidoMaterno"
                                            v-model="form.apellidoMaterno"
                                            type="text"
                                            class="form-input"
                                            :class="{
                                                'input-error': errors.apellidoMaterno || (form.apellidoMaterno && !validateApellidoMaterno),
                                                'input-success': form.apellidoMaterno && validateApellidoMaterno
                                            }"
                                            placeholder="Ej: González"
                                            required
                                        />
                                    </div>
                                    
                                    <div class="form-feedback">
                                        <InputError v-if="errors.apellidoMaterno" :message="errors.apellidoMaterno" class="error-message" />
                                        
                                        <div v-if="form.apellidoMaterno && !validateApellidoMaterno" class="error-message flex items-center space-x-1">
                                            <i class="fas fa-exclamation-circle text-xs"></i>
                                            <span>Entre 2-50 caracteres, solo letras</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Sección de Información de Contacto -->
                        <div class="form-section">
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <!-- Campo Carnet de Identidad -->
                                <div class="form-group">
                                    <div class="form-label-container">
                                        <div class="form-label-indicator"></div>
                                        <label for="carnetIdentidad" class="form-label">
                                            Carnet de Identidad
                                        </label>
                                        <span class="required-indicator">*</span>
                                    </div>
                                    
                                    <div class="input-container">
                                        <div class="input-icon">
                                            <i class="fas fa-id-card text-gray-400 text-sm"></i>
                                        </div>
                                        <input
                                            id="carnetIdentidad"
                                            v-model="form.carnetIdentidad"
                                            type="text"
                                            class="form-input"
                                            :class="{
                                                'input-error': errors.carnetIdentidad || (form.carnetIdentidad && !validateCarnetIdentidad),
                                                'input-success': form.carnetIdentidad && validateCarnetIdentidad
                                            }"
                                            placeholder="Ej: 1234567LP"
                                            required
                                        />
                                    </div>
                                    
                                    <div class="form-feedback">
                                        <InputError v-if="errors.carnetIdentidad" :message="errors.carnetIdentidad" class="error-message" />
                                        
                                        <div v-if="form.carnetIdentidad && !validateCarnetIdentidad" class="error-message flex items-center space-x-1">
                                            <i class="fas fa-exclamation-circle text-xs"></i>
                                            <span>Entre 5-15 caracteres, solo números y letras</span>
                                        </div>
                                        
                                        <div v-if="form.carnetIdentidad && validateCarnetIdentidad" class="success-message flex items-center space-x-1">
                                            <i class="fas fa-check-circle text-xs"></i>
                                            <span>CI válido</span>
                                        </div>
                                    </div>
                                </div>

                                <!-- Campo Celular -->
                                <div class="form-group">
                                    <div class="form-label-container">
                                        <div class="form-label-indicator"></div>
                                        <label for="celular" class="form-label">
                                            Celular
                                        </label>
                                        <span class="optional-indicator">(Opcional)</span>
                                    </div>
                                    
                                    <div class="input-container">
                                        <div class="input-icon">
                                            <i class="fas fa-phone text-gray-400 text-sm"></i>
                                        </div>
                                        <input
                                            id="celular"
                                            v-model="form.celular"
                                            type="text"
                                            class="form-input"
                                            :class="{
                                                'input-error': errors.celular || (form.celular && !validateCelular),
                                                'input-success': form.celular && validateCelular
                                            }"
                                            placeholder="Ej: 78765432"
                                        />
                                    </div>
                                    
                                    <div class="form-feedback">
                                        <InputError v-if="errors.celular" :message="errors.celular" class="error-message" />
                                        
                                        <div v-if="form.celular && !validateCelular" class="error-message flex items-center space-x-1">
                                            <i class="fas fa-exclamation-circle text-xs"></i>
                                            <span>Entre 8-15 caracteres, solo números</span>
                                        </div>
                                        
                                        <p class="help-text">
                                            <i class="fas fa-info-circle mr-1 text-xs"></i>
                                            Número para contacto directo
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Sección de Información Profesional -->
                        <div class="form-section">
                            
                            <div class="grid grid-cols-1 gap-4">
                                <!-- Campo Especialidad -->
                                <div class="form-group">
                                    <div class="form-label-container">
                                        <div class="form-label-indicator"></div>
                                        <label for="especialidad" class="form-label">
                                            Especialidad
                                        </label>
                                        <span class="required-indicator">*</span>
                                    </div>
                                    
                                    <div class="input-container">
                                        <div class="input-icon">
                                            <i class="fas fa-dumbbell text-gray-400 text-sm"></i>
                                        </div>
                                        <input
                                            id="especialidad"
                                            v-model="form.especialidad"
                                            type="text"
                                            class="form-input"
                                            :class="{
                                                'input-error': errors.especialidad || (form.especialidad && !validateEspecialidad),
                                                'input-success': form.especialidad && validateEspecialidad
                                            }"
                                            placeholder="Ej: Culturismo, CrossFit, Yoga..."
                                            required
                                        />
                                    </div>
                                    
                                    <div class="form-feedback">
                                        <InputError v-if="errors.especialidad" :message="errors.especialidad" class="error-message" />
                                        
                                        <div v-if="form.especialidad && !validateEspecialidad" class="error-message flex items-center space-x-1">
                                            <i class="fas fa-exclamation-circle text-xs"></i>
                                            <span>Entre 2-100 caracteres</span>
                                        </div>
                                        
                                        <div v-if="form.especialidad && validateEspecialidad" class="success-message flex items-center space-x-1">
                                            <i class="fas fa-check-circle text-xs"></i>
                                            <span>Especialidad válida</span>
                                        </div>
                                        
                                        <p class="help-text">
                                            <i class="fas fa-lightbulb mr-1 text-xs"></i>
                                            Área de especialización del entrenador
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Sección de Cuenta de Usuario -->
                        <div class="form-section">
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <!-- Campo Nombre de Usuario -->
                                <div class="form-group">
                                    <div class="form-label-container">
                                        <div class="form-label-indicator"></div>
                                        <label for="name" class="form-label">
                                            Nombre de Usuario
                                        </label>
                                        <span class="required-indicator">*</span>
                                    </div>
                                    
                                    <div class="input-container">
                                        <div class="input-icon">
                                            <i class="fas fa-at text-gray-400 text-sm"></i>
                                        </div>
                                        <input
                                            id="name"
                                            v-model="form.name"
                                            type="text"
                                            class="form-input"
                                            :class="{
                                                'input-error': errors.name || (form.name && !validateUsername),
                                                'input-success': form.name && validateUsername
                                            }"
                                            placeholder="Ej: jperez"
                                            required
                                        />
                                        <button
                                            type="button"
                                            @click="generateUsername"
                                            class="generate-username-btn"
                                            title="Generar nombre de usuario automáticamente"
                                        >
                                            <i class="fas fa-magic text-xs"></i>
                                        </button>
                                    </div>
                                    
                                    <div class="form-feedback">
                                        <InputError v-if="errors.name" :message="errors.name" class="error-message" />
                                        
                                        <div v-if="form.name && !validateUsername" class="error-message flex items-center space-x-1">
                                            <i class="fas fa-exclamation-circle text-xs"></i>
                                            <span>Entre 3-50 caracteres, solo letras, números, puntos y guiones</span>
                                        </div>
                                        
                                        <div v-if="form.name && validateUsername" class="success-message flex items-center space-x-1">
                                            <i class="fas fa-check-circle text-xs"></i>
                                            <span>Nombre de usuario válido</span>
                                        </div>
                                        
                                        <p class="help-text">
                                            <i class="fas fa-info-circle mr-1 text-xs"></i>
                                            Nombre único para acceder al sistema
                                        </p>
                                    </div>
                                </div>

                                <!-- Campo Email -->
                                <div class="form-group">
                                    <div class="form-label-container">
                                        <div class="form-label-indicator"></div>
                                        <label for="email" class="form-label">
                                            Correo Electrónico
                                        </label>
                                        <span class="required-indicator">*</span>
                                    </div>
                                    
                                    <div class="input-container">
                                        <div class="input-icon">
                                            <i class="fas fa-envelope text-gray-400 text-sm"></i>
                                        </div>
                                        <input
                                            id="email"
                                            v-model="form.email"
                                            type="email"
                                            class="form-input"
                                            :class="{
                                                'input-error': errors.email || (form.email && !validateEmail),
                                                'input-success': form.email && validateEmail
                                            }"
                                            placeholder="Ej: entrenador@gym.com"
                                            required
                                        />
                                    </div>
                                    
                                    <div class="form-feedback">
                                        <InputError v-if="errors.email" :message="errors.email" class="error-message" />
                                        
                                        <div v-if="form.email && !validateEmail" class="error-message flex items-center space-x-1">
                                            <i class="fas fa-exclamation-circle text-xs"></i>
                                            <span>Formato de email inválido</span>
                                        </div>
                                        
                                        <div v-if="form.email && validateEmail" class="success-message flex items-center space-x-1">
                                            <i class="fas fa-check-circle text-xs"></i>
                                            <span>Email válido</span>
                                        </div>
                                        
                                        <p class="help-text">
                                            <i class="fas fa-info-circle mr-1 text-xs"></i>
                                            Para acceso al sistema y notificaciones
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-4">
                                <!-- Campo Estado -->
                                <div class="form-group">
                                    <div class="form-label-container">
                                        <div class="form-label-indicator"></div>
                                        <label class="form-label">
                                            Estado del Entrenador
                                        </label>
                                    </div>
                                    
                                    <div class="radio-group">
                                        <label class="radio-label">
                                            <input
                                                v-model="form.activo"
                                                type="radio"
                                                :value="true"
                                                class="radio-input"
                                            />
                                            <span class="radio-custom"></span>
                                            <span class="radio-text">
                                                <i class="fas fa-check-circle text-green-500 mr-1"></i>
                                                Activo
                                            </span>
                                        </label>
                                        
                                        <label class="radio-label">
                                            <input
                                                v-model="form.activo"
                                                type="radio"
                                                :value="false"
                                                class="radio-input"
                                            />
                                            <span class="radio-custom"></span>
                                            <span class="radio-text">
                                                <i class="fas fa-times-circle text-red-500 mr-1"></i>
                                                Inactivo
                                            </span>
                                        </label>
                                    </div>
                                    
                                    <p class="help-text">
                                        <i class="fas fa-info-circle mr-1 text-xs"></i>
                                        Los entrenadores inactivos no pueden acceder al sistema
                                    </p>
                                </div>

                                <!-- Espacio vacío para mantener el layout -->
                                <div></div>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-4">
                                <!-- Campo Contraseña -->
                                <div class="form-group">
                                    <div class="form-label-container">
                                        <div class="form-label-indicator"></div>
                                        <label for="password" class="form-label">
                                            Contraseña
                                        </label>
                                        <span class="required-indicator">*</span>
                                    </div>
                                    
                                    <div class="input-container">
                                        <div class="input-icon">
                                            <i class="fas fa-lock text-gray-400 text-sm"></i>
                                        </div>
                                        <input
                                            id="password"
                                            v-model="form.password"
                                            type="password"
                                            class="form-input"
                                            :class="{
                                                'input-error': errors.password || (form.password && !validatePassword),
                                                'input-success': form.password && validatePassword
                                            }"
                                            placeholder="Mínimo 8 caracteres"
                                            required
                                        />
                                    </div>
                                    
                                    <div class="form-feedback">
                                        <InputError v-if="errors.password" :message="errors.password" class="error-message" />
                                        
                                        <div v-if="form.password && !validatePassword" class="error-message flex items-center space-x-1">
                                            <i class="fas fa-exclamation-circle text-xs"></i>
                                            <span>Mínimo 8 caracteres</span>
                                        </div>
                                        
                                        <div v-if="form.password && validatePassword" class="success-message flex items-center space-x-1">
                                            <i class="fas fa-check-circle text-xs"></i>
                                            <span>Contraseña segura</span>
                                        </div>
                                    </div>
                                </div>

                                <!-- Campo Confirmar Contraseña -->
                                <div class="form-group">
                                    <div class="form-label-container">
                                        <div class="form-label-indicator"></div>
                                        <label for="password_confirmation" class="form-label">
                                            Confirmar Contraseña
                                        </label>
                                        <span class="required-indicator">*</span>
                                    </div>
                                    
                                    <div class="input-container">
                                        <div class="input-icon">
                                            <i class="fas fa-lock text-gray-400 text-sm"></i>
                                        </div>
                                        <input
                                            id="password_confirmation"
                                            v-model="form.password_confirmation"
                                            type="password"
                                            class="form-input"
                                            :class="{
                                                'input-error': errors.password_confirmation || (form.password_confirmation && !validatePasswordConfirmation),
                                                'input-success': form.password_confirmation && validatePasswordConfirmation
                                            }"
                                            placeholder="Repite la contraseña"
                                            required
                                        />
                                    </div>
                                    
                                    <div class="form-feedback">
                                        <InputError v-if="errors.password_confirmation" :message="errors.password_confirmation" class="error-message" />
                                        
                                        <div v-if="form.password_confirmation && !validatePasswordConfirmation" class="error-message flex items-center space-x-1">
                                            <i class="fas fa-exclamation-circle text-xs"></i>
                                            <span>Las contraseñas no coinciden</span>
                                        </div>
                                        
                                        <div v-if="form.password_confirmation && validatePasswordConfirmation" class="success-message flex items-center space-x-1">
                                            <i class="fas fa-check-circle text-xs"></i>
                                            <span>Contraseñas coinciden</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Información Adicional -->
                        <div class="info-panel">
                            <div class="flex items-start space-x-2">
                                <i class="fas fa-info-circle info-icon"></i>
                                <div>
                                    <h4 class="info-title">Información Importante</h4>
                                    <ul class="info-list">
                                        <li class="flex items-center space-x-1">
                                            <i class="fas fa-check info-check"></i>
                                            <span>El entrenador recibirá credenciales de acceso</span>
                                        </li>
                                        <li class="flex items-center space-x-1">
                                            <i class="fas fa-check info-check"></i>
                                            <span>Podrá gestionar clases y horarios</span>
                                        </li>
                                        <li class="flex items-center space-x-1">
                                            <i class="fas fa-check info-check"></i>
                                            <span>Datos editables en cualquier momento</span>
                                        </li>
                                        <li class="flex items-center space-x-1">
                                            <i class="fas fa-check info-check"></i>
                                            <span>Nombre de usuario y email únicos en el sistema</span>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>

                        <!-- Botones de Acción -->
                        <div class="form-actions">
                            <Link 
                                :href="route('entrenadores.index')" 
                                class="btn-secondary"
                            >
                                <i class="fas fa-times text-xs"></i>
                                Cancelar
                            </Link>
                            
                            <PrimaryButton 
                                type="submit"
                                class="btn-primary"
                                :class="{
                                    'btn-disabled': !isFormValid || form.processing
                                }"
                                :disabled="!isFormValid || form.processing"
                            >
                                <i class="fas fa-user-plus text-xs"></i>
                                <span v-if="form.processing">
                                    <span class="animate-pulse">Registrando...</span>
                                </span>
                                <span v-else>
                                    Registrar Entrenador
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
                    <span class="progress-text">Procesando registro...</span>
                </div>
            </transition>
        </div>
    </AppLayout>
</template>

<style scoped>
.radio-group {
    @apply flex space-x-4 mt-2;
}

.radio-label {
    @apply flex items-center space-x-2 cursor-pointer;
}

.radio-input {
    @apply sr-only;
}

.radio-custom {
    @apply w-4 h-4 border-2 border-gray-300 rounded-full flex items-center justify-center;
}

.radio-input:checked + .radio-custom {
    @apply border-blue-500;
}

.radio-input:checked + .radio-custom::after {
    content: '';
    @apply w-2 h-2 bg-blue-500 rounded-full;
}

.radio-text {
    @apply text-sm font-medium text-gray-700;
}

</style>