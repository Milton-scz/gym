<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';
import { ref, onMounted, computed } from 'vue';
import InputError from '@/Components/InputError.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import Checkbox from '@/Components/Checkbox.vue';

defineProps({
    status: String,
});

const form = useForm({
    carnet_identidad: '',
    nombre: '',
    apellido_paterno: '',
    apellido_materno: '',
    celular: '',
    nombre_usuario: '',
    email: '',
    password: '',
    password_confirmation: '',
    terms: false,
});

const showPassword = ref(false);
const showConfirmPassword = ref(false);
const isLoading = ref(false);

// Validaciones en tiempo real
const validateCarnet = computed(() => {
    return /^[0-9]{7,10}$/.test(form.carnet_identidad);
});

const validateNombre = computed(() => {
    return form.nombre.trim().length >= 2 && form.nombre.trim().length <= 50;
});

const validateApellidoPaterno = computed(() => {
    return form.apellido_paterno.trim().length >= 2 && form.apellido_paterno.trim().length <= 50;
});

const validateApellidoMaterno = computed(() => {
    return form.apellido_materno.trim().length >= 2 && form.apellido_materno.trim().length <= 50;
});

const validateCelular = computed(() => {
    return /^[0-9]{8}$/.test(form.celular);
});

const validateUsername = computed(() => {
    return /^[a-zA-Z0-9_]{3,20}$/.test(form.nombre_usuario);
});

const validateEmail = computed(() => {
    return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(form.email);
});

const validatePassword = computed(() => {
    return form.password.length >= 8;
});

const validatePasswordConfirmation = computed(() => {
    return form.password === form.password_confirmation;
});

const isFormValid = computed(() => {
    return validateCarnet.value &&
           validateNombre.value &&
           validateApellidoPaterno.value &&
           validateApellidoMaterno.value &&
           validateCelular.value &&
           validateUsername.value &&
           validateEmail.value &&
           validatePassword.value &&
           validatePasswordConfirmation.value &&
           form.terms;
});

const togglePasswordVisibility = () => {
    showPassword.value = !showPassword.value;
};

const toggleConfirmPasswordVisibility = () => {
    showConfirmPassword.value = !showConfirmPassword.value;
};

const submit = () => {
    isLoading.value = true;

    form.post(route('register'), {
        onFinish: () => {
            form.reset('password', 'password_confirmation');
            isLoading.value = false;
        },
        onSuccess: () => {
        },
        onError: () => {
            isLoading.value = false;
        }
    });
};

// Efectos visuales
onMounted(() => {
    const container = document.querySelector('.register-container');
    if (container) {
        container.style.opacity = '0';
        container.style.transform = 'translateY(20px)';

        setTimeout(() => {
            container.style.transition = 'all 0.6s ease-out';
            container.style.opacity = '1';
            container.style.transform = 'translateY(0)';
        }, 100);
    }
});
</script>

<template>
    <Head title="Registrar Cuenta" />

    <div class="register-wrapper">
        <!-- Contenedor Principal Centrado -->
        <div class="register-center-section">
            <div class="register-container mx-auto w-full max-w-md">

                <!-- Tarjeta de Registro -->
                <div class="register-card">
                    <div class="card-header">
                        <div class="flex items-center justify-center">
                            <div class="flex items-center space-x-2">
                                <h2 class="card-title">REGISTRAR CUENTA</h2>
                            </div>
                        </div>
                        <p class="card-subtitle">Completa tus datos para crear una cuenta</p>
                    </div>

                    <div class="card-body">
                        <!-- Mensaje de Estado -->
                        <transition
                            enter-active-class="transition ease-out duration-300"
                            enter-from-class="opacity-0 translate-y-2"
                            enter-to-class="opacity-100 translate-y-0"
                            leave-active-class="transition ease-in duration-200"
                            leave-from-class="opacity-100 translate-y-0"
                            leave-to-class="opacity-0 translate-y-2"
                        >
                            <div v-if="status" class="status-message">
                                <div class="flex items-center">
                                    <i class="fas fa-check-circle status-icon"></i>
                                    <p class="status-text">{{ status }}</p>
                                </div>
                            </div>
                        </transition>

                        <form @submit.prevent="submit" class="space-y-4">
                            <!-- Información Personal -->
                            <div class="section-title">
                                <i class="fas fa-user section-icon"></i>
                                <h3>Información Personal</h3>
                            </div>

                            <!-- Carnet de Identidad -->
                            <div class="form-group">
                                <div class="form-label-container">
                                    <label for="carnet_identidad" class="form-label">
                                        <i class="fas fa-id-card input-icon-left"></i>
                                        Carnet Identidad
                                    </label>
                                    <span class="required-indicator">*</span>
                                </div>

                                <div class="input-container">
                                    <div class="input-icon">
                                        <i class="fas fa-id-card text-gray-400 text-sm"></i>
                                    </div>
                                    <TextInput
                                        id="carnet_identidad"
                                        v-model="form.carnet_identidad"
                                        type="text"
                                        class="form-input"
                                        :class="{
                                            'input-error': form.errors.carnet_identidad || (form.carnet_identidad && !validateCarnet),
                                            'input-success': form.carnet_identidad && validateCarnet
                                        }"
                                        placeholder="1234567"
                                        required
                                        autofocus
                                        maxlength="10"
                                    />
                                </div>

                                <div class="form-feedback">
                                    <InputError v-if="form.errors.carnet_identidad" :message="form.errors.carnet_identidad" class="error-message" />

                                    <div v-if="form.carnet_identidad && !validateCarnet" class="error-message flex items-center space-x-1">
                                        <i class="fas fa-exclamation-circle text-xs"></i>
                                        <span>7-10 dígitos numéricos</span>
                                    </div>

                                    <div v-if="form.carnet_identidad && validateCarnet" class="success-message flex items-center space-x-1">
                                        <i class="fas fa-check-circle text-xs"></i>
                                        <span>Carnet válido</span>
                                    </div>
                                </div>
                            </div>

                            <!-- Celular -->
                            <div class="form-group">
                                <div class="form-label-container">
                                    <label for="celular" class="form-label">
                                        <i class="fas fa-phone input-icon-left"></i>
                                        Celular
                                    </label>
                                    <span class="required-indicator">*</span>
                                </div>

                                <div class="input-container">
                                    <div class="input-icon">
                                        <i class="fas fa-phone text-gray-400 text-sm"></i>
                                    </div>
                                    <TextInput
                                        id="celular"
                                        v-model="form.celular"
                                        type="tel"
                                        class="form-input"
                                        :class="{
                                            'input-error': form.errors.celular || (form.celular && !validateCelular),
                                            'input-success': form.celular && validateCelular
                                        }"
                                        placeholder="71234567"
                                        required
                                        maxlength="8"
                                    />
                                </div>

                                <div class="form-feedback">
                                    <InputError v-if="form.errors.celular" :message="form.errors.celular" class="error-message" />

                                    <div v-if="form.celular && !validateCelular" class="error-message flex items-center space-x-1">
                                        <i class="fas fa-exclamation-circle text-xs"></i>
                                        <span>8 dígitos numéricos</span>
                                    </div>

                                    <div v-if="form.celular && validateCelular" class="success-message flex items-center space-x-1">
                                        <i class="fas fa-check-circle text-xs"></i>
                                        <span>Celular válido</span>
                                    </div>
                                </div>
                            </div>

                            <!-- Nombre -->
                            <div class="form-group">
                                <div class="form-label-container">
                                    <label for="nombre" class="form-label">
                                        <i class="fas fa-user input-icon-left"></i>
                                        Nombre
                                    </label>
                                    <span class="required-indicator">*</span>
                                </div>

                                <div class="input-container">
                                    <div class="input-icon">
                                        <i class="fas fa-user text-gray-400 text-sm"></i>
                                    </div>
                                    <TextInput
                                        id="nombre"
                                        v-model="form.nombre"
                                        type="text"
                                        class="form-input"
                                        :class="{
                                            'input-error': form.errors.nombre || (form.nombre && !validateNombre),
                                            'input-success': form.nombre && validateNombre
                                        }"
                                        placeholder="Juan"
                                        required
                                        maxlength="50"
                                    />
                                </div>

                                <div class="form-feedback">
                                    <InputError v-if="form.errors.nombre" :message="form.errors.nombre" class="error-message" />

                                    <div v-if="form.nombre && !validateNombre" class="error-message flex items-center space-x-1">
                                        <i class="fas fa-exclamation-circle text-xs"></i>
                                        <span>2-50 caracteres</span>
                                    </div>

                                    <div v-if="form.nombre && validateNombre" class="success-message flex items-center space-x-1">
                                        <i class="fas fa-check-circle text-xs"></i>
                                        <span>Nombre válido</span>
                                    </div>
                                </div>
                            </div>

                            <!-- Apellido Paterno -->
                            <div class="form-group">
                                <div class="form-label-container">
                                    <label for="apellido_paterno" class="form-label">
                                        <i class="fas fa-user input-icon-left"></i>
                                        Apellido Paterno
                                    </label>
                                    <span class="required-indicator">*</span>
                                </div>

                                <div class="input-container">
                                    <div class="input-icon">
                                        <i class="fas fa-user text-gray-400 text-sm"></i>
                                    </div>
                                    <TextInput
                                        id="apellido_paterno"
                                        v-model="form.apellido_paterno"
                                        type="text"
                                        class="form-input"
                                        :class="{
                                            'input-error': form.errors.apellido_paterno || (form.apellido_paterno && !validateApellidoPaterno),
                                            'input-success': form.apellido_paterno && validateApellidoPaterno
                                        }"
                                        placeholder="Pérez"
                                        required
                                        maxlength="50"
                                    />
                                </div>

                                <div class="form-feedback">
                                    <InputError v-if="form.errors.apellido_paterno" :message="form.errors.apellido_paterno" class="error-message" />

                                    <div v-if="form.apellido_paterno && !validateApellidoPaterno" class="error-message flex items-center space-x-1">
                                        <i class="fas fa-exclamation-circle text-xs"></i>
                                        <span>2-50 caracteres</span>
                                    </div>

                                    <div v-if="form.apellido_paterno && validateApellidoPaterno" class="success-message flex items-center space-x-1">
                                        <i class="fas fa-check-circle text-xs"></i>
                                        <span>Apellido válido</span>
                                    </div>
                                </div>
                            </div>

                            <!-- Apellido Materno -->
                            <div class="form-group">
                                <div class="form-label-container">
                                    <label for="apellido_materno" class="form-label">
                                        <i class="fas fa-user input-icon-left"></i>
                                        Apellido Materno
                                    </label>
                                    <span class="required-indicator">*</span>
                                </div>

                                <div class="input-container">
                                    <div class="input-icon">
                                        <i class="fas fa-user text-gray-400 text-sm"></i>
                                    </div>
                                    <TextInput
                                        id="apellido_materno"
                                        v-model="form.apellido_materno"
                                        type="text"
                                        class="form-input"
                                        :class="{
                                            'input-error': form.errors.apellido_materno || (form.apellido_materno && !validateApellidoMaterno),
                                            'input-success': form.apellido_materno && validateApellidoMaterno
                                        }"
                                        placeholder="Gómez"
                                        required
                                        maxlength="50"
                                    />
                                </div>

                                <div class="form-feedback">
                                    <InputError v-if="form.errors.apellido_materno" :message="form.errors.apellido_materno" class="error-message" />

                                    <div v-if="form.apellido_materno && !validateApellidoMaterno" class="error-message flex items-center space-x-1">
                                        <i class="fas fa-exclamation-circle text-xs"></i>
                                        <span>2-50 caracteres</span>
                                    </div>

                                    <div v-if="form.apellido_materno && validateApellidoMaterno" class="success-message flex items-center space-x-1">
                                        <i class="fas fa-check-circle text-xs"></i>
                                        <span>Apellido válido</span>
                                    </div>
                                </div>
                            </div>

                            <!-- Información de Cuenta -->
                            <div class="section-title">
                                <i class="fas fa-key section-icon"></i>
                                <h3>Información de Cuenta</h3>
                            </div>

                            <!-- Nombre de Usuario -->
                            <div class="form-group">
                                <div class="form-label-container">
                                    <label for="nombre_usuario" class="form-label">
                                        <i class="fas fa-at input-icon-left"></i>
                                        Nombre de Usuario
                                    </label>
                                    <span class="required-indicator">*</span>
                                </div>

                                <div class="input-container">
                                    <div class="input-icon">
                                        <i class="fas fa-at text-gray-400 text-sm"></i>
                                    </div>
                                    <TextInput
                                        id="nombre_usuario"
                                        v-model="form.nombre_usuario"
                                        type="text"
                                        class="form-input"
                                        :class="{
                                            'input-error': form.errors.nombre_usuario || (form.nombre_usuario && !validateUsername),
                                            'input-success': form.nombre_usuario && validateUsername
                                        }"
                                        placeholder="juanperez"
                                        required
                                        maxlength="20"
                                    />
                                </div>

                                <div class="form-feedback">
                                    <InputError v-if="form.errors.nombre_usuario" :message="form.errors.nombre_usuario" class="error-message" />

                                    <div v-if="form.nombre_usuario && !validateUsername" class="error-message flex items-center space-x-1">
                                        <i class="fas fa-exclamation-circle text-xs"></i>
                                        <span>3-20 caracteres (letras, números, _)</span>
                                    </div>

                                    <div v-if="form.nombre_usuario && validateUsername" class="success-message flex items-center space-x-1">
                                        <i class="fas fa-check-circle text-xs"></i>
                                        <span>Usuario válido</span>
                                    </div>
                                </div>
                            </div>

                            <!-- Email -->
                            <div class="form-group">
                                <div class="form-label-container">
                                    <label for="email" class="form-label">
                                        <i class="fas fa-envelope input-icon-left"></i>
                                        Correo Electrónico
                                    </label>
                                    <span class="required-indicator">*</span>
                                </div>

                                <div class="input-container">
                                    <div class="input-icon">
                                        <i class="fas fa-envelope text-gray-400 text-sm"></i>
                                    </div>
                                    <TextInput
                                        id="email"
                                        v-model="form.email"
                                        type="email"
                                        class="form-input"
                                        :class="{
                                            'input-error': form.errors.email || (form.email && !validateEmail),
                                            'input-success': form.email && validateEmail
                                        }"
                                        placeholder="tu@ejemplo.com"
                                        required
                                        autocomplete="email"
                                    />
                                </div>

                                <div class="form-feedback">
                                    <InputError v-if="form.errors.email" :message="form.errors.email" class="error-message" />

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

                            <!-- Contraseña -->
                            <div class="form-group">
                                <div class="form-label-container">
                                    <label for="password" class="form-label">
                                        <i class="fas fa-lock input-icon-left"></i>
                                        Contraseña
                                    </label>
                                    <span class="required-indicator">*</span>
                                </div>

                                <div class="input-container">
                                    <div class="input-icon">
                                        <i class="fas fa-lock text-gray-400 text-sm"></i>
                                    </div>
                                    <TextInput
                                        id="password"
                                        v-model="form.password"
                                        :type="showPassword ? 'text' : 'password'"
                                        class="form-input pr-10"
                                        :class="{
                                            'input-error': form.errors.password || (form.password && !validatePassword),
                                            'input-success': form.password && validatePassword
                                        }"
                                        placeholder="••••••••"
                                        required
                                        autocomplete="new-password"
                                    />
                                    <button
                                        type="button"
                                        class="password-toggle"
                                        @click="togglePasswordVisibility"
                                    >
                                        <i :class="showPassword ? 'fas fa-eye-slash' : 'fas fa-eye'"></i>
                                    </button>
                                </div>

                                <div class="form-feedback">
                                    <InputError v-if="form.errors.password" :message="form.errors.password" class="error-message" />

                                    <div v-if="form.password && !validatePassword" class="error-message flex items-center space-x-1">
                                        <i class="fas fa-exclamation-circle text-xs"></i>
                                        <span>Mínimo 8 caracteres</span>
                                    </div>

                                    <div v-if="form.password && validatePassword" class="success-message flex items-center space-x-1">
                                        <i class="fas fa-check-circle text-xs"></i>
                                        <span>Contraseña válida</span>
                                    </div>
                                </div>
                            </div>

                            <!-- Confirmar Contraseña -->
                            <div class="form-group">
                                <div class="form-label-container">
                                    <label for="password_confirmation" class="form-label">
                                        <i class="fas fa-lock input-icon-left"></i>
                                        Confirmar Contraseña
                                    </label>
                                    <span class="required-indicator">*</span>
                                </div>

                                <div class="input-container">
                                    <div class="input-icon">
                                        <i class="fas fa-lock text-gray-400 text-sm"></i>
                                    </div>
                                    <TextInput
                                        id="password_confirmation"
                                        v-model="form.password_confirmation"
                                        :type="showConfirmPassword ? 'text' : 'password'"
                                        class="form-input pr-10"
                                        :class="{
                                            'input-error': form.errors.password_confirmation || (form.password_confirmation && !validatePasswordConfirmation),
                                            'input-success': form.password_confirmation && validatePasswordConfirmation
                                        }"
                                        placeholder="••••••••"
                                        required
                                        autocomplete="new-password"
                                    />
                                    <button
                                        type="button"
                                        class="password-toggle"
                                        @click="toggleConfirmPasswordVisibility"
                                    >
                                        <i :class="showConfirmPassword ? 'fas fa-eye-slash' : 'fas fa-eye'"></i>
                                    </button>
                                </div>

                                <div class="form-feedback">
                                    <InputError v-if="form.errors.password_confirmation" :message="form.errors.password_confirmation" class="error-message" />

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

                            <!-- Términos y Condiciones -->
                            <div class="form-group">
                                <label class="terms-checkbox">
                                    <Checkbox v-model:checked="form.terms" name="terms" />
                                    <span class="checkbox-label">
                                        Acepto los
                                        <a href="#" class="terms-link">términos y condiciones</a>
                                        y la
                                        <a href="#" class="terms-link">política de privacidad</a>
                                    </span>
                                </label>
                                <InputError v-if="form.errors.terms" :message="form.errors.terms" class="error-message mt-2" />
                            </div>

                            <!-- Botón de Registro Centrado -->
                            <div class="submit-container">
                                <PrimaryButton
                                    class="submit-button"
                                    :class="{
                                        'btn-disabled': !isFormValid || form.processing,
                                        'loading': isLoading
                                    }"
                                    :disabled="!isFormValid || form.processing"
                                >
                                    <span v-if="isLoading" class="button-loading">
                                        <i class="fas fa-spinner fa-spin mr-2"></i>
                                        Creando cuenta...
                                    </span>
                                    <span v-else class="button-content">
                                        <i class="fas fa-user-plus mr-2"></i>
                                        REGISTRAR CUENTA
                                    </span>
                                </PrimaryButton>
                            </div>

                            <!-- Errores Generales -->
                            <transition
                                enter-active-class="transition ease-out duration-300"
                                enter-from-class="opacity-0 translate-y-2"
                                enter-to-class="opacity-100 translate-y-0"
                            >
                                <div v-if="form.hasErrors" class="validation-errors">
                                    <div class="flex items-start space-x-2">
                                        <i class="fas fa-exclamation-triangle validation-icon"></i>
                                        <div class="flex-1">
                                            <h3 class="validation-title">Errores en el formulario</h3>
                                            <p class="validation-text">Por favor, corrige los errores antes de continuar.</p>
                                        </div>
                                    </div>
                                </div>
                            </transition>
                        </form>
                    </div>

                    <!-- Footer de la Tarjeta -->
                    <div class="card-footer">
                        <div class="info-panel">
                            <div class="flex items-start space-x-2">
                                <i class="fas fa-info-circle info-icon"></i>
                                <div>
                                    <h4 class="info-title">¿Ya tienes una cuenta?</h4>
                                    <p class="info-text">
                                        <Link :href="route('sesion.login')" class="login-link">Inicia sesión aquí</Link> para acceder a tu cuenta.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Información de Seguridad -->
                <div class="security-info">
                    <div class="flex items-center justify-center space-x-2">
                        <i class="fas fa-shield-alt security-icon"></i>
                        <span class="security-text">Tus datos están protegidos y encriptados</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Indicador de carga -->
        <transition
            enter-active-class="transition ease-out duration-300"
            enter-from-class="opacity-0"
            enter-to-class="opacity-100"
        >
            <div v-if="isLoading" class="progress-indicator">
                <div class="progress-spinner"></div>
                <span class="progress-text">Procesando...</span>
            </div>
        </transition>
    </div>
</template>

<style scoped>
.register-wrapper {
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    background: linear-gradient(135deg, #fff7ed 0%, #fed7aa 100%);
    padding: 1rem;
}

.register-center-section {
    width: 100%;
    max-width: 500px;
}

.register-container {
    max-width: 100%;
}

/* Logo Principal */
.main-logo-container {
    width: 80px;
    height: 80px;
    border-radius: 16px;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 10px;
    background: linear-gradient(135deg, #ea580c, #c2410c);
    box-shadow: 0 8px 25px rgba(234, 88, 12, 0.3);
    border: 2px solid white;
}

.main-logo-image {
    width: 100%;
    height: 100%;
    object-fit: contain;
    filter: brightness(0) invert(1);
}

.main-title {
    font-family: 'Inter', 'Arial', sans-serif;
    font-size: 1.4rem;
    font-weight: 800;
    color: #ea580c;
    text-transform: uppercase;
    letter-spacing: 1px;
    margin-bottom: 0.5rem;
    text-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
}

.main-subtitle {
    color: #c2410c;
    font-size: 0.9rem;
    font-weight: 500;
    letter-spacing: 0.5px;
}

/* Tarjeta de Registro */
.register-card {
    background: white;
    border-radius: 16px;
    box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
    border: 1px solid #fed7aa;
    overflow: hidden;
    transition: all 0.3s ease;
    margin-top: 1rem;
}

.register-card:hover {
    box-shadow: 0 15px 50px rgba(0, 0, 0, 0.15);
}

.card-header {
    background: linear-gradient(135deg, #ea580c, #c2410c);
    padding: 1.5rem 2rem;
    color: white;
    text-align: center;
}

.card-title {
    font-size: 1.1rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.card-subtitle {
    font-size: 0.8rem;
    opacity: 0.9;
    margin-top: 0.25rem;
}

.card-body {
    padding: 2rem;
}

.card-footer {
    background: #fef7ed;
    padding: 1.25rem 2rem;
    border-top: 1px solid #fed7aa;
}

/* Secciones del formulario */
.section-title {
    display: flex;
    align-items: center;
    margin-bottom: 1rem;
    padding-bottom: 0.5rem;
    border-bottom: 2px solid #fed7aa;
}

.section-icon {
    color: #ea580c;
    margin-right: 0.5rem;
    font-size: 1rem;
}

.section-title h3 {
    font-size: 1rem;
    font-weight: 600;
    color: #374151;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

/* Formularios */
.form-group {
    margin-bottom: 1.25rem;
}

.form-label-container {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 0.5rem;
}

.form-label {
    display: flex;
    align-items: center;
    font-weight: 600;
    color: #374151;
    font-size: 0.8rem;
}

.input-icon-left {
    margin-right: 0.5rem;
    color: #ea580c;
    width: 14px;
}

.required-indicator {
    color: #ef4444;
    font-size: 0.7rem;
}

.input-container {
    position: relative;
    display: flex;
    align-items: center;
}

.input-icon {
    position: absolute;
    left: 0.75rem;
    z-index: 10;
}

.form-input {
    width: 100%;
    padding: 0.75rem 1rem 0.75rem 2.5rem;
    border: 2px solid #e5e7eb;
    border-radius: 8px;
    transition: all 0.3s ease;
    font-size: 0.8rem;
}

.form-input:focus {
    border-color: #ea580c;
    box-shadow: 0 0 0 3px rgba(234, 88, 12, 0.1);
    outline: none;
}

.input-error {
    border-color: #dc2626;
}

.input-error:focus {
    border-color: #dc2626;
    box-shadow: 0 0 0 3px rgba(220, 38, 38, 0.1);
}

.input-success {
    border-color: #10b981;
}

.input-success:focus {
    border-color: #10b981;
    box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.1);
}

/* Botón de mostrar contraseña */
.password-toggle {
    position: absolute;
    right: 0.75rem;
    background: none;
    border: none;
    color: #6b7280;
    cursor: pointer;
    padding: 0.25rem;
    transition: color 0.2s ease;
    font-size: 0.8rem;
}

.password-toggle:hover {
    color: #ea580c;
}

/* Form Feedback */
.form-feedback {
    margin-top: 0.4rem;
}

.help-text {
    font-size: 0.7rem;
    color: #6b7280;
    margin-top: 0.25rem;
}

.error-message {
    color: #dc2626;
    font-size: 0.7rem;
    margin-top: 0.25rem;
}

.success-message {
    color: #10b981;
    font-size: 0.7rem;
    margin-top: 0.25rem;
}

/* Checkbox términos */
.terms-checkbox {
    display: flex;
    align-items: flex-start;
    cursor: pointer;
}

.checkbox-label {
    margin-left: 0.5rem;
    font-size: 0.8rem;
    color: #6b7280;
    line-height: 1.4;
}

.terms-link {
    color: #ea580c;
    text-decoration: none;
    font-weight: 500;
}

.terms-link:hover {
    color: #c2410c;
    text-decoration: underline;
}

/* Botón volver */
.back-button {
    display: flex;
    align-items: center;
    padding: 0.75rem 1.5rem;
    background: #6b7280;
    color: white;
    text-decoration: none;
    border-radius: 8px;
    font-weight: 500;
    font-size: 0.8rem;
    transition: all 0.3s ease;
    border: none;
    cursor: pointer;
}

.back-button:hover {
    background: #4b5563;
    transform: translateY(-1px);
}

/* Botón de enviar */
.submit-container {
    margin-top: 1.5rem;
    display: flex;
    justify-content: center;
}

.submit-button {
    padding: 0.875rem 2rem;
    background: linear-gradient(135deg, #ea580c, #c2410c);
    border: none;
    border-radius: 8px;
    color: white;
    font-weight: 600;
    font-size: 0.8rem;
    transition: all 0.3s ease;
    box-shadow: 0 4px 12px rgba(234, 88, 12, 0.3);
    position: relative;
    overflow: hidden;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    min-width: 200px;
}

.submit-button:hover:not(:disabled) {
    transform: translateY(-2px);
    box-shadow: 0 6px 16px rgba(234, 88, 12, 0.4);
}

.submit-button:active {
    transform: translateY(0);
}

.btn-disabled {
    opacity: 0.6;
    cursor: not-allowed;
    transform: none !important;
    box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1) !important;
}

.button-loading, .button-content {
    display: flex;
    align-items: center;
    justify-content: center;
}

/* Mensajes */
.status-message {
    background: #dcfce7;
    border: 1px solid #bbf7d0;
    color: #166534;
    padding: 0.75rem;
    border-radius: 8px;
    margin-bottom: 1rem;
    font-size: 0.8rem;
}

.status-icon {
    margin-right: 0.5rem;
}

.status-text {
    font-size: 0.8rem;
}

/* Errores de validación */
.validation-errors {
    background: #fef2f2;
    border: 1px solid #fecaca;
    color: #dc2626;
    padding: 0.75rem;
    border-radius: 8px;
    font-size: 0.8rem;
}

.validation-icon {
    margin-top: 0.125rem;
    color: #dc2626;
}

.validation-title {
    font-weight: 600;
    margin-bottom: 0.25rem;
    font-size: 0.8rem;
}

.validation-text {
    font-size: 0.7rem;
}

/* Panel de información */
.info-panel {
    background: #f0f9ff;
    border: 1px solid #bae6fd;
    border-radius: 8px;
    padding: 1rem;
}

.info-icon {
    color: #0ea5e9;
    margin-top: 0.125rem;
    font-size: 0.8rem;
}

.info-title {
    font-weight: 600;
    color: #0369a1;
    font-size: 0.8rem;
    margin-bottom: 0.25rem;
}

.info-text {
    color: #0c4a6e;
    font-size: 0.7rem;
}

.login-link {
    color: #ea580c;
    text-decoration: none;
    font-weight: 500;
}

.login-link:hover {
    color: #c2410c;
    text-decoration: underline;
}

/* Información de seguridad */
.security-info {
    margin-top: 1.5rem;
    text-align: center;
}

.security-icon {
    color: #10b981;
    font-size: 0.8rem;
}

.security-text {
    font-size: 0.7rem;
    color: #6b7280;
}

/* Indicador de progreso */
.progress-indicator {
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(0, 0, 0, 0.5);
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    z-index: 50;
}

.progress-spinner {
    width: 35px;
    height: 35px;
    border: 3px solid rgba(255, 255, 255, 0.3);
    border-radius: 50%;
    border-top-color: white;
    animation: spin 1s ease-in-out infinite;
    margin-bottom: 0.75rem;
}

.progress-text {
    color: white;
    font-size: 0.8rem;
}

@keyframes spin {
    to { transform: rotate(360deg); }
}

/* Animaciones */
.register-container {
    opacity: 0;
    transform: translateY(20px);
    animation: fadeInUp 0.6s ease-out forwards;
}

@keyframes fadeInUp {
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* Responsive */
@media (max-width: 768px) {
    .register-center-section {
        max-width: 100%;
    }

    .card-body {
        padding: 1.5rem;
    }

    .card-header {
        padding: 1.25rem 1.5rem;
    }

    .grid-cols-2 {
        grid-template-columns: 1fr;
    }

    .main-title {
        font-size: 1.25rem;
    }

    .main-logo-container {
        width: 70px;
        height: 70px;
    }
}

@media (max-width: 640px) {
    .register-wrapper {
        padding: 0.75rem;
    }

    .card-body {
        padding: 1.25rem;
    }

    .card-header {
        padding: 1rem 1.25rem;
    }

    .flex-col {
        flex-direction: column;
    }

    .back-button, .submit-button {
        width: 100%;
        justify-content: center;
    }
}

@media (max-width: 480px) {
    .register-wrapper {
        padding: 0.5rem;
    }

    .card-body {
        padding: 1rem;
    }

    .card-header {
        padding: 0.75rem 1rem;
    }

    .form-group {
        margin-bottom: 1rem;
    }
}
</style>
