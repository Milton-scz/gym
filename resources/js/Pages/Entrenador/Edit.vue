<script setup>
import { Head, Link, useForm, router } from '@inertiajs/vue3';
import InputError from '@/Components/InputError.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import { ref, computed, onMounted, watch } from 'vue';
import plantillamenudir from '@/Layouts/plantillamenudir.vue';

const props = defineProps({
    entrenador: Object,
    errors: Object
});

const form = useForm({
    nombre: props.entrenador?.nombre || '',
    apellidoPaterno: props.entrenador?.apellidoPaterno || '',
    apellidoMaterno: props.entrenador?.apellidoMaterno || '',
    name: props.entrenador?.name || '',
    carnetIdentidad: props.entrenador?.carnetIdentidad || '',
    celular: props.entrenador?.celular || '',
    especialidad: props.entrenador?.especialidad || '',
    email: props.entrenador?.email || '',
    password: '',
    password_confirmation: '',
});

const isProcessing = ref(false);

// Estado original para comparar cambios
const originalData = ref({});

// Validaciones en tiempo real
const validateNombre = () => form.nombre.trim().length >= 1 && form.nombre.trim().length <= 50;
const validateApellidoPaterno = () => form.apellidoPaterno.trim().length >= 1 && form.apellidoPaterno.trim().length <= 50;
const validateApellidoMaterno = () => form.apellidoMaterno.trim().length >= 1 && form.apellidoMaterno.trim().length <= 50;
const validateName = () => {
    if (!form.name.trim()) return false;
    const name = form.name.trim();
    return name.length >= 3 && name.length <= 50;
};
const validateCarnetIdentidad = () => {
    const ci = form.carnetIdentidad.toString();
    return ci.length >= 1 && ci.length <= 15;
};
const validateCelular = () => {
    const celular = form.celular.toString();
    return celular.length >= 7 && celular.length <= 15 && /^\d+$/.test(celular);
};
const validateEspecialidad = () => form.especialidad.trim().length >= 1 && form.especialidad.trim().length <= 100;
const validateEmail = () => {
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return emailRegex.test(form.email);
};
const validatePassword = () => !form.password || form.password.length >= 8;
const validatePasswordConfirmation = () => {
    // Solo validar si se ingresó una contraseña
    if (!form.password) return true;
    return form.password === form.password_confirmation;
};

// Verificar cambios en el formulario
const hasChanges = computed(() => {
    const hasMainChanges = 
        form.nombre !== originalData.value.nombre || 
        form.apellidoPaterno !== originalData.value.apellidoPaterno ||
        form.apellidoMaterno !== originalData.value.apellidoMaterno ||
        form.name !== originalData.value.name ||
        form.carnetIdentidad.toString() !== originalData.value.carnetIdentidad.toString() ||
        form.celular.toString() !== originalData.value.celular.toString() ||
        form.especialidad !== originalData.value.especialidad ||
        form.email !== originalData.value.email;

    return hasMainChanges;
});

const isFormValid = () => {
    const baseValidations = validateNombre() && 
           validateApellidoPaterno() &&
           validateApellidoMaterno() &&
           validateName() &&
           validateCarnetIdentidad() &&
           validateCelular() &&
           validateEspecialidad() &&
           validateEmail();
    
    // Validaciones de contraseña solo si se está cambiando
    if (form.password) {
        return baseValidations && validatePassword() && validatePasswordConfirmation();
    }
    
    return baseValidations;
};

const submit = () => {
    isProcessing.value = true;
    form.put(route('entrenadores.update', props.entrenador.codigo), {
        preserveScroll: true,
        onSuccess: () => {
            isProcessing.value = false;
        },
        onError: () => {
            isProcessing.value = false;
        },
        onFinish: () => {
            isProcessing.value = false;
        }
    });
};

onMounted(() => {
    // Guardar datos originales para comparación
    originalData.value = {
        nombre: props.entrenador.nombre,
        apellidoPaterno: props.entrenador.apellidoPaterno,
        apellidoMaterno: props.entrenador.apellidoMaterno,
        name: props.entrenador.name,
        carnetIdentidad: props.entrenador.carnetIdentidad,
        celular: props.entrenador.celular,
        especialidad: props.entrenador.especialidad,
        email: props.entrenador.email
    };

    // Inicializar el formulario con los datos del entrenador
    form.nombre = props.entrenador.nombre;
    form.apellidoPaterno = props.entrenador.apellidoPaterno;
    form.apellidoMaterno = props.entrenador.apellidoMaterno;
    form.name = props.entrenador.name;
    form.carnetIdentidad = props.entrenador.carnetIdentidad;
    form.celular = props.entrenador.celular;
    form.especialidad = props.entrenador.especialidad;
    form.email = props.entrenador.email;
});
</script>

<template>
    <plantillamenudir />
    <AppLayout title="Editar Entrenador">
        <Head title="Editar Entrenador" />
        
        <template #header>
            <div class="flex justify-between items-center">
                <div class="flex items-center space-x-3">
                    <div class="header-icon-edit bg-blue-500">
                        <i class="fas fa-user-edit text-white text-lg"></i>
                    </div>
                    <div>
                        <h1 class="page-title">Editar Entrenador</h1>
                        <p class="page-subtitle">Actualiza la información del entrenador</p>
                    </div>
                </div>
                
                <div class="flex items-center space-x-3">
                    <Link 
                        :href="route('entrenadores.index')" 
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
                <div class="card-header-edit">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-2">
                            <i class="fas fa-user-edit text-white text-sm"></i>
                            <h2 class="card-title-edit">EDITAR ENTRENADOR</h2>
                        </div>
                        <div class="card-badge-edit">
                            <span class="badge-text-edit">Código: {{ entrenador.codigo }}</span>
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
                        <!-- Primera fila: Nombres y Apellidos -->
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <!-- Campo Nombre -->
                            <div class="form-group">
                                <div class="form-label-container">
                                    <div class="form-label-indicator-edit"></div>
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
                                            'input-error': errors.nombre || (form.nombre && !validateNombre()),
                                            'input-success': form.nombre && validateNombre() && hasChanges,
                                            'input-warning': form.nombre && validateNombre() && !hasChanges
                                        }"
                                        placeholder="Ej: Juan, María..."
                                        required
                                    />
                                </div>
                                
                                <div class="form-feedback">
                                    <InputError v-if="errors.nombre" :message="errors.nombre" class="error-message" />
                                    
                                    <div v-if="form.nombre && !validateNombre()" class="error-message flex items-center space-x-1">
                                        <i class="fas fa-exclamation-circle text-xs"></i>
                                        <span>Máximo 50 caracteres</span>
                                    </div>
                                    
                                    <div v-if="form.nombre && validateNombre() && hasChanges" class="success-message flex items-center space-x-1">
                                        <i class="fas fa-check-circle text-xs"></i>
                                        <span>Nombre válido - Cambios detectados</span>
                                    </div>
                                </div>
                            </div>

                            <!-- Campo Apellido Paterno -->
                            <div class="form-group">
                                <div class="form-label-container">
                                    <div class="form-label-indicator-edit"></div>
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
                                            'input-error': errors.apellidoPaterno || (form.apellidoPaterno && !validateApellidoPaterno()),
                                            'input-success': form.apellidoPaterno && validateApellidoPaterno() && hasChanges,
                                            'input-warning': form.apellidoPaterno && validateApellidoPaterno() && !hasChanges
                                        }"
                                        placeholder="Ej: García, López..."
                                        required
                                    />
                                </div>
                                
                                <div class="form-feedback">
                                    <InputError v-if="errors.apellidoPaterno" :message="errors.apellidoPaterno" class="error-message" />
                                    
                                    <div v-if="form.apellidoPaterno && !validateApellidoPaterno()" class="error-message flex items-center space-x-1">
                                        <i class="fas fa-exclamation-circle text-xs"></i>
                                        <span>Máximo 50 caracteres</span>
                                    </div>
                                    
                                    <div v-if="form.apellidoPaterno && validateApellidoPaterno() && hasChanges" class="success-message flex items-center space-x-1">
                                        <i class="fas fa-check-circle text-xs"></i>
                                        <span>Apellido válido - Cambios detectados</span>
                                    </div>
                                </div>
                            </div>

                            <!-- Campo Apellido Materno -->
                            <div class="form-group">
                                <div class="form-label-container">
                                    <div class="form-label-indicator-edit"></div>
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
                                            'input-error': errors.apellidoMaterno || (form.apellidoMaterno && !validateApellidoMaterno()),
                                            'input-success': form.apellidoMaterno && validateApellidoMaterno() && hasChanges,
                                            'input-warning': form.apellidoMaterno && validateApellidoMaterno() && !hasChanges
                                        }"
                                        placeholder="Ej: Martínez, Rodríguez..."
                                        required
                                    />
                                </div>
                                
                                <div class="form-feedback">
                                    <InputError v-if="errors.apellidoMaterno" :message="errors.apellidoMaterno" class="error-message" />
                                    
                                    <div v-if="form.apellidoMaterno && !validateApellidoMaterno()" class="error-message flex items-center space-x-1">
                                        <i class="fas fa-exclamation-circle text-xs"></i>
                                        <span>Máximo 50 caracteres</span>
                                    </div>
                                    
                                    <div v-if="form.apellidoMaterno && validateApellidoMaterno() && hasChanges" class="success-message flex items-center space-x-1">
                                        <i class="fas fa-check-circle text-xs"></i>
                                        <span>Apellido válido - Cambios detectados</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Segunda fila: Username y Documentos -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <!-- Campo Name (Username) -->
                            <div class="form-group">
                                <div class="form-label-container">
                                    <div class="form-label-indicator-edit"></div>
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
                                            'input-error': errors.name || (form.name && !validateName()),
                                            'input-success': form.name && validateName() && hasChanges,
                                            'input-warning': form.name && validateName() && !hasChanges
                                        }"
                                        placeholder="Ej: juan.garcia, maria.lopez..."
                                        required
                                    />
                                </div>
                                
                                <div class="form-feedback">
                                    <InputError v-if="errors.name" :message="errors.name" class="error-message" />
                                    
                                    <div v-if="form.name && !validateName()" class="error-message flex items-center space-x-1">
                                        <i class="fas fa-exclamation-circle text-xs"></i>
                                        <span>Entre 3-50 caracteres</span>
                                    </div>
                                    
                                    <div v-if="form.name && validateName() && hasChanges" class="success-message flex items-center space-x-1">
                                        <i class="fas fa-check-circle text-xs"></i>
                                        <span>Nombre de usuario válido - Cambios detectados</span>
                                    </div>
                                </div>
                            </div>

                            <!-- Campo Carnet de Identidad -->
                            <div class="form-group">
                                <div class="form-label-container">
                                    <div class="form-label-indicator-edit"></div>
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
                                            'input-error': errors.carnetIdentidad || (form.carnetIdentidad && !validateCarnetIdentidad()),
                                            'input-success': form.carnetIdentidad && validateCarnetIdentidad() && hasChanges,
                                            'input-warning': form.carnetIdentidad && validateCarnetIdentidad() && !hasChanges
                                        }"
                                        placeholder="Ej: 12345678"
                                        required
                                    />
                                </div>
                                
                                <div class="form-feedback">
                                    <InputError v-if="errors.carnetIdentidad" :message="errors.carnetIdentidad" class="error-message" />
                                    
                                    <div v-if="form.carnetIdentidad && !validateCarnetIdentidad()" class="error-message flex items-center space-x-1">
                                        <i class="fas fa-exclamation-circle text-xs"></i>
                                        <span>Máximo 15 caracteres</span>
                                    </div>
                                    
                                    <div v-if="form.carnetIdentidad && validateCarnetIdentidad() && hasChanges" class="success-message flex items-center space-x-1">
                                        <i class="fas fa-check-circle text-xs"></i>
                                        <span>CI válido - Cambios detectados</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Tercera fila: Especialidad y Contacto -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <!-- Campo Especialidad -->
                            <div class="form-group">
                                <div class="form-label-container">
                                    <div class="form-label-indicator-edit"></div>
                                    <label for="especialidad" class="form-label">
                                        Especialidad
                                    </label>
                                    <span class="required-indicator">*</span>
                                </div>
                                
                                <div class="input-container">
                                    <div class="input-icon">
                                        <i class="fas fa-graduation-cap text-gray-400 text-sm"></i>
                                    </div>
                                    <input
                                        id="especialidad"
                                        v-model="form.especialidad"
                                        type="text"
                                        class="form-input"
                                        :class="{
                                            'input-error': errors.especialidad || (form.especialidad && !validateEspecialidad()),
                                            'input-success': form.especialidad && validateEspecialidad() && hasChanges,
                                            'input-warning': form.especialidad && validateEspecialidad() && !hasChanges
                                        }"
                                        placeholder="Ej: Musculación, Crossfit, Yoga..."
                                        required
                                    />
                                </div>
                                
                                <div class="form-feedback">
                                    <InputError v-if="errors.especialidad" :message="errors.especialidad" class="error-message" />
                                    
                                    <div v-if="form.especialidad && !validateEspecialidad()" class="error-message flex items-center space-x-1">
                                        <i class="fas fa-exclamation-circle text-xs"></i>
                                        <span>Máximo 100 caracteres</span>
                                    </div>
                                    
                                    <div v-if="form.especialidad && validateEspecialidad() && hasChanges" class="success-message flex items-center space-x-1">
                                        <i class="fas fa-check-circle text-xs"></i>
                                        <span>Especialidad válida - Cambios detectados</span>
                                    </div>
                                </div>
                            </div>

                            <!-- Campo Celular -->
                            <div class="form-group">
                                <div class="form-label-container">
                                    <div class="form-label-indicator-edit"></div>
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
                                        class="form-input"
                                        :class="{
                                            'input-error': errors.celular || (form.celular && !validateCelular()),
                                            'input-success': form.celular && validateCelular() && hasChanges,
                                            'input-warning': form.celular && validateCelular() && !hasChanges
                                        }"
                                        placeholder="Ej: 71234567"
                                        required
                                    />
                                </div>
                                
                                <div class="form-feedback">
                                    <InputError v-if="errors.celular" :message="errors.celular" class="error-message" />
                                    
                                    <div v-if="form.celular && !validateCelular()" class="error-message flex items-center space-x-1">
                                        <i class="fas fa-exclamation-circle text-xs"></i>
                                        <span>Entre 7-15 dígitos numéricos</span>
                                    </div>
                                    
                                    <div v-if="form.celular && validateCelular() && hasChanges" class="success-message flex items-center space-x-1">
                                        <i class="fas fa-check-circle text-xs"></i>
                                        <span>Celular válido - Cambios detectados</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Cuarta fila: Email y Contraseñas -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <!-- Campo Email -->
                            <div class="form-group">
                                <div class="form-label-container">
                                    <div class="form-label-indicator-edit"></div>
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
                                            'input-error': errors.email || (form.email && !validateEmail()),
                                            'input-success': form.email && validateEmail() && hasChanges,
                                            'input-warning': form.email && validateEmail() && !hasChanges
                                        }"
                                        placeholder="Ej: entrenador@ejemplo.com"
                                        required
                                    />
                                </div>
                                
                                <div class="form-feedback">
                                    <InputError v-if="errors.email" :message="errors.email" class="error-message" />
                                    
                                    <div v-if="form.email && !validateEmail()" class="error-message flex items-center space-x-1">
                                        <i class="fas fa-exclamation-circle text-xs"></i>
                                        <span>Formato de email inválido</span>
                                    </div>
                                    
                                    <div v-if="form.email && validateEmail() && hasChanges" class="success-message flex items-center space-x-1">
                                        <i class="fas fa-check-circle text-xs"></i>
                                        <span>Email válido - Cambios detectados</span>
                                    </div>
                                </div>
                            </div>

                            <!-- Campo Contraseña -->
                            <div class="form-group">
                                <div class="form-label-container">
                                    <div class="form-label-indicator-edit"></div>
                                    <label for="password" class="form-label">
                                        Nueva Contraseña
                                    </label>
                                    <span class="optional-indicator">(Opcional)</span>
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
                                            'input-error': errors.password || (form.password && !validatePassword()),
                                            'input-success': form.password && validatePassword()
                                        }"
                                        placeholder="Solo si deseas cambiar la contraseña"
                                    />
                                </div>
                                
                                <div class="form-feedback">
                                    <InputError v-if="errors.password" :message="errors.password" class="error-message" />
                                    
                                    <div v-if="form.password && !validatePassword()" class="error-message flex items-center space-x-1">
                                        <i class="fas fa-exclamation-circle text-xs"></i>
                                        <span>Mínimo 8 caracteres</span>
                                    </div>
                                    
                                    <div v-if="form.password && validatePassword()" class="success-message flex items-center space-x-1">
                                        <i class="fas fa-check-circle text-xs"></i>
                                        <span>Contraseña segura</span>
                                    </div>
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
                                            <span>Los cambios se aplican inmediatamente</span>
                                        </li>
                                        <li class="flex items-center space-x-1">
                                            <i class="fas fa-check info-check-edit"></i>
                                            <span>La contraseña solo se actualiza si se ingresa una nueva</span>
                                        </li>
                                        <li class="flex items-center space-x-1">
                                            <i class="fas fa-check info-check-edit"></i>
                                            <span>No es necesario completar los campos de contraseña si no quieres cambiarla</span>
                                        </li>
                                        <li class="flex items-center space-x-1">
                                            <i class="fas fa-check info-check-edit"></i>
                                            <span>El nombre de usuario debe ser único en el sistema</span>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>

                        <!-- Botones de Acción -->
                        <div class="form-actions-edit">
                            <div class="edit-info">
                                <i class="fas fa-history text-xs"></i>
                                <span>Editando entrenador: {{ entrenador.codigo }} - {{ entrenador.nombre }} {{ entrenador.apellidoPaterno }}</span>
                            </div>
                            
                            <div class="action-buttons">
                                <Link 
                                    :href="route('entrenadores.index')" 
                                    class="btn-secondary"
                                >
                                    <i class="fas fa-times text-xs"></i>
                                    Cancelar
                                </Link>
                                
                                <PrimaryButton 
                                    type="submit"
                                    class="btn-primary-edit"
                                    :class="{
                                        'btn-disabled': !isFormValid() || isProcessing || !hasChanges
                                    }"
                                    :disabled="!isFormValid() || isProcessing || !hasChanges"
                                >
                                    <i class="fas fa-save text-xs"></i>
                                    <span v-if="isProcessing">
                                        <span class="animate-pulse">Actualizando...</span>
                                    </span>
                                    <span v-else>
                                        Actualizar Entrenador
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
                <div v-if="isProcessing" class="progress-indicator-edit">
                    <div class="progress-spinner"></div>
                    <span class="progress-text">Guardando cambios...</span>
                </div>
            </transition>
        </div>
    </AppLayout>
</template>