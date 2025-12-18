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
    name: '',
    carnetIdentidad: '',
    celular: '',
    email: '',
    password: '',
    password_confirmation: '',
    activo: true
});

// Estados para mostrar/ocultar contraseñas
const showPassword = ref(false);
const showPasswordConfirmation = ref(false);

// Generar automáticamente el name basado en nombre y apellido (solo si no hay cambios manuales)
let nameManuallyChanged = ref(false);

watch([() => form.nombre, () => form.apellidoPaterno], ([nombre, apellidoPaterno]) => {
    if (nombre && apellidoPaterno && !nameManuallyChanged.value) {
        // Generar name en formato: nombre.apellido (ej: juan.garcia)
        const nameBase = `${nombre.toLowerCase()}.${apellidoPaterno.toLowerCase()}`;
        const cleanName = nameBase
            .normalize("NFD")
            .replace(/[\u0300-\u036f]/g, "") // Remover acentos
            .replace(/[^a-z0-9.]/g, ""); // Remover caracteres especiales excepto punto
        
        if (form.name !== cleanName) {
            form.name = cleanName;
        }
    }
});

// Marcar cuando el usuario modifica manualmente el campo name
watch(() => form.name, (newValue, oldValue) => {
    if (oldValue !== newValue && !nameManuallyChanged.value) {
        nameManuallyChanged.value = true;
    }
});

// Validaciones computadas
const validateNombre = computed(() => {
    return form.nombre.trim().length >= 2 && 
           form.nombre.trim().length <= 50;
});

const validateApellidoPaterno = computed(() => {
    return form.apellidoPaterno.trim().length >= 2 && 
           form.apellidoPaterno.trim().length <= 50;
});

const validateApellidoMaterno = computed(() => {
    return form.apellidoMaterno.trim().length >= 2 && 
           form.apellidoMaterno.trim().length <= 50;
});

const validateName = computed(() => {
    return form.name.trim().length >= 3 && 
           form.name.trim().length <= 100 &&
           /^[a-z0-9.]+$/.test(form.name);
});

const validateCarnetIdentidad = computed(() => {
    const ci = form.carnetIdentidad.toString();
    return ci.length >= 5 && ci.length <= 15 && /^\d+$/.test(ci);
});

const validateCelular = computed(() => {
    const celular = form.celular.toString();
    return celular.length >= 7 && celular.length <= 15 && /^\d+$/.test(celular);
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

// Validación general del formulario
const isFormValid = computed(() => {
    return validateNombre.value && 
           validateApellidoPaterno.value && 
           validateApellidoMaterno.value && 
           validateName.value &&
           validateCarnetIdentidad.value && 
           validateCelular.value && 
           validateEmail.value &&
           validatePassword.value && 
           validatePasswordConfirmation.value;
});

// Función para alternar visibilidad de contraseña
const togglePasswordVisibility = () => {
    showPassword.value = !showPassword.value;
};

// Función para alternar visibilidad de confirmación de contraseña
const togglePasswordConfirmationVisibility = () => {
    showPasswordConfirmation.value = !showPasswordConfirmation.value;
};

const submit = () => {
    // Convertir los campos a números antes de enviar
    const formData = {
        ...form.data(),
        carnetIdentidad: parseInt(form.carnetIdentidad) || 0,
        celular: parseInt(form.celular) || 0
    };
    
    form.transform((data) => ({
        ...data,
        carnetIdentidad: parseInt(data.carnetIdentidad) || 0,
        celular: parseInt(data.celular) || 0
    })).post(route('cliente.store'), {
        preserveScroll: true,
        onSuccess: () => {
            // Resetear el estado de cambio manual del nombre
            nameManuallyChanged.value = false;
        }
    });
};
</script>

<template>
    <plantillamenudir />
    <AppLayout title="Registrar Cliente">
        <Head title="Registrar Cliente" />
        
        <template #header>
            <div class="flex justify-between items-center">
                <div class="flex items-center space-x-3">
                    <div class="header-icon-create">
                        <i class="fas fa-user-plus text-white text-lg"></i>
                    </div>
                    <div>
                        <h1 class="page-title">Registrar Cliente</h1>
                        <p class="page-subtitle">Agrega un nuevo cliente al sistema</p>
                    </div>
                </div>
                
                <div class="flex items-center space-x-3">
                    <Link 
                        :href="route('cliente.index')" 
                        class="btn-secondary"
                    >
                        <i class="fas fa-arrow-left text-xs"></i>
                        Volver
                    </Link>
                </div>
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

            <!-- Tarjeta Principal de Registro -->
            <div class="card-create">
                <!-- Header de la Tarjeta -->
                <div class="card-header-create">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-2">
                            <i class="fas fa-user-plus text-white text-sm"></i>
                            <h2 class="card-title-create">FORMULARIO DE REGISTRO DE CLIENTE</h2>
                        </div>
                        <div class="card-badge-create">
                            <span class="badge-text-create">Nuevo Cliente</span>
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
                        <!-- Primera fila: Nombres y Apellidos -->
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <!-- Campo Nombre -->
                            <div class="form-group">
                                <div class="form-label-container">
                                    <div class="form-label-indicator-create"></div>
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
                                        placeholder="Ej: Juan, María..."
                                        required
                                    />
                                </div>
                                
                                <div class="form-feedback">
                                    <InputError v-if="errors.nombre" :message="errors.nombre" class="error-message" />
                                    
                                    <div v-if="form.nombre && !validateNombre" class="error-message flex items-center space-x-1">
                                        <i class="fas fa-exclamation-circle text-xs"></i>
                                        <span>Entre 2-50 caracteres</span>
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
                                    <div class="form-label-indicator-create"></div>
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
                                        placeholder="Ej: García, López..."
                                        required
                                    />
                                </div>
                                
                                <div class="form-feedback">
                                    <InputError v-if="errors.apellidoPaterno" :message="errors.apellidoPaterno" class="error-message" />
                                    
                                    <div v-if="form.apellidoPaterno && !validateApellidoPaterno" class="error-message flex items-center space-x-1">
                                        <i class="fas fa-exclamation-circle text-xs"></i>
                                        <span>Entre 2-50 caracteres</span>
                                    </div>
                                    
                                    <div v-if="form.apellidoPaterno && validateApellidoPaterno" class="success-message flex items-center space-x-1">
                                        <i class="fas fa-check-circle text-xs"></i>
                                        <span>Apellido válido</span>
                                    </div>
                                </div>
                            </div>

                            <!-- Campo Apellido Materno -->
                            <div class="form-group">
                                <div class="form-label-container">
                                    <div class="form-label-indicator-create"></div>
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
                                        placeholder="Ej: Martínez, Rodríguez..."
                                        required
                                    />
                                </div>
                                
                                <div class="form-feedback">
                                    <InputError v-if="errors.apellidoMaterno" :message="errors.apellidoMaterno" class="error-message" />
                                    
                                    <div v-if="form.apellidoMaterno && !validateApellidoMaterno" class="error-message flex items-center space-x-1">
                                        <i class="fas fa-exclamation-circle text-xs"></i>
                                        <span>Entre 2-50 caracteres</span>
                                    </div>
                                    
                                    <div v-if="form.apellidoMaterno && validateApellidoMaterno" class="success-message flex items-center space-x-1">
                                        <i class="fas fa-check-circle text-xs"></i>
                                        <span>Apellido válido</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Segunda fila: Username y Documentos -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <!-- Campo Name (Username) -->
                            <div class="form-group">
                                <div class="form-label-container">
                                    <div class="form-label-indicator-create"></div>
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
                                            'input-error': errors.name || (form.name && !validateName),
                                            'input-success': form.name && validateName
                                        }"
                                        placeholder="Ej: juan.garcia, maria.lopez..."
                                        required
                                    />
                                </div>
                                
                                <div class="form-feedback">
                                    <InputError v-if="errors.name" :message="errors.name" class="error-message" />
                                    
                                    <div v-if="form.name && !validateName" class="error-message flex items-center space-x-1">
                                        <i class="fas fa-exclamation-circle text-xs"></i>
                                        <span>Entre 3-100 caracteres, solo letras minúsculas, números y puntos</span>
                                    </div>
                                    
                                    <div v-if="form.name && validateName" class="success-message flex items-center space-x-1">
                                        <i class="fas fa-check-circle text-xs"></i>
                                        <span>Nombre de usuario válido</span>
                                    </div>
                                    <p class="text-xs text-gray-500 mt-1">
                                        Se genera automáticamente, pero puedes editarlo.
                                    </p>
                                </div>
                            </div>

                            <!-- Campo Carnet de Identidad -->
                            <div class="form-group">
                                <div class="form-label-container">
                                    <div class="form-label-indicator-create"></div>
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
                                        inputmode="numeric"
                                        pattern="[0-9]*"
                                        class="form-input"
                                        :class="{
                                            'input-error': errors.carnetIdentidad || (form.carnetIdentidad && !validateCarnetIdentidad),
                                            'input-success': form.carnetIdentidad && validateCarnetIdentidad
                                        }"
                                        placeholder="Ej: 12345678"
                                        maxlength="15"
                                        required
                                    />
                                </div>
                                
                                <div class="form-feedback">
                                    <InputError v-if="errors.carnetIdentidad" :message="errors.carnetIdentidad" class="error-message" />
                                    
                                    <div v-if="form.carnetIdentidad && !validateCarnetIdentidad" class="error-message flex items-center space-x-1">
                                        <i class="fas fa-exclamation-circle text-xs"></i>
                                        <span>Entre 5-15 dígitos numéricos</span>
                                    </div>
                                    
                                    <div v-if="form.carnetIdentidad && validateCarnetIdentidad" class="success-message flex items-center space-x-1">
                                        <i class="fas fa-check-circle text-xs"></i>
                                        <span>CI válido</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Tercera fila: Contacto -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <!-- Campo Email -->
                            <div class="form-group">
                                <div class="form-label-container">
                                    <div class="form-label-indicator-create"></div>
                                    <label for="email" class="form-label">
                                        Email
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
                                        placeholder="Ej: usuario@ejemplo.com"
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
                                </div>
                            </div>

                            <!-- Campo Celular -->
                            <div class="form-group">
                                <div class="form-label-container">
                                    <div class="form-label-indicator-create"></div>
                                    <label for="celular" class="form-label">
                                        Celular
                                    </label>
                                    <span class="required-indicator">*</span>
                                </div>
                                
                                <div class="input-container">
                                    <div class="input-icon">
                                        <i class="fas fa-phone text-gray-400 text-sm"></i>
                                    </div>
                                    <input
                                        id="celular"
                                        v-model="form.celular"
                                        type="text"
                                        inputmode="numeric"
                                        pattern="[0-9]*"
                                        class="form-input"
                                        :class="{
                                            'input-error': errors.celular || (form.celular && !validateCelular),
                                            'input-success': form.celular && validateCelular
                                        }"
                                        placeholder="Ej: 71234567"
                                        maxlength="15"
                                        required
                                    />
                                </div>
                                
                                <div class="form-feedback">
                                    <InputError v-if="errors.celular" :message="errors.celular" class="error-message" />
                                    
                                    <div v-if="form.celular && !validateCelular" class="error-message flex items-center space-x-1">
                                        <i class="fas fa-exclamation-circle text-xs"></i>
                                        <span>Entre 7-15 dígitos numéricos</span>
                                    </div>
                                    
                                    <div v-if="form.celular && validateCelular" class="success-message flex items-center space-x-1">
                                        <i class="fas fa-check-circle text-xs"></i>
                                        <span>Celular válido</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Cuarta fila: Contraseñas -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <!-- Campo Contraseña -->
                            <div class="form-group">
                                <div class="form-label-container">
                                    <div class="form-label-indicator-create"></div>
                                    <label for="password" class="form-label">
                                        Contraseña
                                    </label>
                                    <span class="required-indicator">*</span>
                                </div>
                                
                                <div class="input-container relative">
                                    <div class="input-icon">
                                        <i class="fas fa-lock text-gray-400 text-sm"></i>
                                    </div>
                                    <input
                                        id="password"
                                        v-model="form.password"
                                        :type="showPassword ? 'text' : 'password'"
                                        class="form-input pr-10"
                                        :class="{
                                            'input-error': errors.password || (form.password && !validatePassword),
                                            'input-success': form.password && validatePassword
                                        }"
                                        placeholder="Mínimo 8 caracteres"
                                        required
                                    />
                                    <button
                                        type="button"
                                        @click="togglePasswordVisibility"
                                        class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-400 hover:text-gray-600 transition-colors duration-200"
                                        :title="showPassword ? 'Ocultar contraseña' : 'Mostrar contraseña'"
                                    >
                                        <i :class="showPassword ? 'fas fa-eye-slash' : 'fas fa-eye'"></i>
                                    </button>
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
                                    <div class="form-label-indicator-create"></div>
                                    <label for="password_confirmation" class="form-label">
                                        Confirmar Contraseña
                                    </label>
                                    <span class="required-indicator">*</span>
                                </div>
                                
                                <div class="input-container relative">
                                    <div class="input-icon">
                                        <i class="fas fa-lock text-gray-400 text-sm"></i>
                                    </div>
                                    <input
                                        id="password_confirmation"
                                        v-model="form.password_confirmation"
                                        :type="showPasswordConfirmation ? 'text' : 'password'"
                                        class="form-input pr-10"
                                        :class="{
                                            'input-error': errors.password_confirmation || (form.password_confirmation && !validatePasswordConfirmation),
                                            'input-success': form.password_confirmation && validatePasswordConfirmation
                                        }"
                                        placeholder="Repita la contraseña"
                                        required
                                    />
                                    <button
                                        type="button"
                                        @click="togglePasswordConfirmationVisibility"
                                        class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-400 hover:text-gray-600 transition-colors duration-200"
                                        :title="showPasswordConfirmation ? 'Ocultar contraseña' : 'Mostrar contraseña'"
                                    >
                                        <i :class="showPasswordConfirmation ? 'fas fa-eye-slash' : 'fas fa-eye'"></i>
                                    </button>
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

                        <!-- Información Adicional -->
                        <div class="info-panel">
                            <div class="flex items-start space-x-2">
                                <i class="fas fa-info-circle info-icon"></i>
                                <div>
                                    <h4 class="info-title">Información Importante</h4>
                                    <ul class="info-list">
                                        <li class="flex items-center space-x-1">
                                            <i class="fas fa-check info-check"></i>
                                            <span>El carnet de identidad, email y nombre de usuario deben ser únicos</span>
                                        </li>
                                        <li class="flex items-center space-x-1">
                                            <i class="fas fa-check info-check"></i>
                                            <span>La contraseña debe tener al menos 8 caracteres</span>
                                        </li>
                                        <li class="flex items-center space-x-1">
                                            <i class="fas fa-check info-check"></i>
                                            <span>El cliente será registrado como activo por defecto</span>
                                        </li>
                                        <li class="flex items-center space-x-1">
                                            <i class="fas fa-check info-check"></i>
                                            <span>El celular es obligatorio para contacto</span>
                                        </li>
                                        <li class="flex items-center space-x-1">
                                            <i class="fas fa-check info-check"></i>
                                            <span>El cliente podrá acceder al sistema con sus credenciales</span>
                                        </li>
                                        <li class="flex items-center space-x-1">
                                            <i class="fas fa-check info-check"></i>
                                            <span>El carnet de identidad y celular deben tener máximo 15 dígitos</span>
                                        </li>
                                        <li class="flex items-center space-x-1">
                                            <i class="fas fa-eye info-check"></i>
                                            <span>Haz clic en el icono del ojo para mostrar/ocultar la contraseña</span>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>

                        <!-- Botones de Acción -->
                        <div class="form-actions">
                            <Link 
                                :href="route('cliente.index')" 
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
                                    Registrar Cliente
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
                <div v-if="form.processing" class="progress-indicator-create">
                    <div class="progress-spinner"></div>
                    <span class="progress-text">Registrando...</span>
                </div>
            </transition>
        </div>
    </AppLayout>
</template>

<style scoped>
/* Estilos para los botones de mostrar/ocultar contraseña */
.input-container.relative .absolute {
    z-index: 10;
}

/* Asegurar que el input tenga suficiente padding para el icono */
.form-input.pr-10 {
    padding-right: 2.5rem;
}

/* Estilos para el icono del ojo */
.fa-eye, .fa-eye-slash {
    font-size: 0.875rem;
    transition: color 0.2s ease;
}

/* Efecto hover en el botón del ojo */
button:hover .fa-eye,
button:hover .fa-eye-slash {
    color: #4b5563;
}

/* Responsive */
@media (max-width: 768px) {
    .form-input.pr-10 {
        padding-right: 2.2rem;
    }
    
    .input-container.relative .absolute {
        right: 0.75rem;
    }
}
</style>