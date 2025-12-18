<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';
import { ref, onMounted, computed } from 'vue';
import InputError from '@/Components/InputError.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import Checkbox from '@/Components/Checkbox.vue';

defineProps({
    status: String, // Removí canResetPassword de aquí
});

const form = useForm({
    email: '',
    password: '',
    remember: false,
});

const showPassword = ref(false);
const isLoading = ref(false);

// Validaciones en tiempo real
const validateEmail = computed(() => {
    return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(form.email);
});

const validatePassword = computed(() => {
    return form.password.length >= 8;
});

const isFormValid = computed(() => {
    return validateEmail.value && validatePassword.value;
});

const togglePasswordVisibility = () => {
    showPassword.value = !showPassword.value;
};

const submit = () => {
    isLoading.value = true;
    
    form.transform(data => ({
        ...data,
        remember: form.remember ? 'on' : '',
    })).post(route('login'), {
        onFinish: () => {
            form.reset('password');
            isLoading.value = false;
        },
        onError: () => {
            isLoading.value = false;
        }
    });
};

// Efectos visuales
onMounted(() => {
    const container = document.querySelector('.login-container');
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
    <Head title="Iniciar Sesión" />

    <div class="login-wrapper">
        <!-- Contenedor Principal Centrado -->
        <div class="login-center-section">
            <div class="login-container mx-auto w-full max-w-md">

                <!-- Tarjeta de Login -->
                <div class="login-card">
                    <div class="card-header">
                        <div class="flex items-center justify-center">
                            <div class="flex items-center space-x-2">
                                <h2 class="card-title">INICIAR SESIÓN</h2>
                            </div>
                        </div>
                        <p class="card-subtitle">Ingresa a tu cuenta para continuar</p>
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
                            <!-- Campo Email -->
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
                                        autofocus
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

                            <!-- Campo Contraseña -->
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
                                        autocomplete="current-password"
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

                            <!-- SOLO Recordar sesión -->
                            <div class="flex items-center justify-between">
                                <label class="remember-checkbox">
                                    <Checkbox v-model:checked="form.remember" name="remember" />
                                    <span class="checkbox-label">Recordar sesión</span>
                                </label>

                                <!-- Espacio vacío para mantener el layout -->
                                <div class="w-4"></div>
                            </div>

                            <!-- Botón de Login -->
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
                                        Iniciando sesión...
                                    </span>
                                    <span v-else class="button-content">
                                        <i class="fas fa-sign-in-alt mr-2"></i>
                                        INICIAR SESIÓN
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
                                    <h4 class="info-title">Primera vez en GYM TEAM ESPARTANOS?</h4>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Información de Seguridad -->
                <div class="security-info">
                    <div class="flex items-center justify-center space-x-2">
                        <i class="fas fa-shield-alt security-icon"></i>
                        <span class="security-text">Conexión segura y encriptada</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>
<style scoped>
/* Estructura Principal */
.login-wrapper {
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    background: linear-gradient(135deg, #fff7ed 0%, #fed7aa 100%);
    padding: 1rem;
}

.login-center-section {
    width: 100%;
    max-width: 480px;
}

/* Logo Principal */
.main-logo-container {
    width: 100px;
    height: 100px;
    border-radius: 20px;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 12px;
    background: linear-gradient(135deg, #ea580c, #c2410c);
    box-shadow: 0 8px 25px rgba(234, 88, 12, 0.3);
    border: 3px solid white;
}

.main-logo-image {
    width: 100%;
    height: 100%;
    object-fit: contain;
    filter: brightness(0) invert(1);
}

.main-title {
    font-family: 'Inter', 'Arial', sans-serif;
    font-size: 1.5rem;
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

/* Tarjeta de Login */
.login-card {
    background: white;
    border-radius: 16px;
    box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
    border: 1px solid #fed7aa;
    overflow: hidden;
    transition: all 0.3s ease;
    margin-top: 1.5rem;
}

.login-card:hover {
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

/* Sección de restablecimiento de contraseña */
.reset-password-section {
    margin-bottom: 1rem;
}

.reset-password-link {
    display: inline-flex;
    align-items: center;
    color: #ea580c;
    text-decoration: none;
    font-weight: 600;
    font-size: 0.8rem;
    transition: all 0.2s ease;
    padding: 0.5rem 1rem;
    border: 1px solid #fed7aa;
    border-radius: 6px;
    background: white;
}

.reset-password-link:hover {
    color: #c2410c;
    background: #fff7ed;
    border-color: #ea580c;
    text-decoration: none;
    transform: translateY(-1px);
    box-shadow: 0 2px 8px rgba(234, 88, 12, 0.2);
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

/* Checkbox */
.remember-checkbox {
    display: flex;
    align-items: center;
    cursor: pointer;
}

.checkbox-label {
    margin-left: 0.5rem;
    font-size: 0.8rem;
    color: #6b7280;
}

/* Enlace olvidé contraseña */
.forgot-password-link {
    font-size: 0.8rem;
    color: #ea580c;
    text-decoration: none;
    font-weight: 500;
    transition: all 0.2s ease;
}

.forgot-password-link:hover {
    color: #c2410c;
    text-decoration: underline;
}

/* Enlace de registro */
.register-link {
    color: #ea580c;
    text-decoration: none;
    font-weight: 600;
    transition: all 0.2s ease;
    border-bottom: 1px solid transparent;
}

.register-link:hover {
    color: #c2410c;
    text-decoration: none;
    border-bottom-color: #c2410c;
}

/* Botón de enviar */
.submit-container {
    margin-top: 1.25rem;
}

.submit-button {
    width: 100%;
    padding: 0.875rem 1.5rem;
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
    line-height: 1.4;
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

/* Animaciones */
.login-container {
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
@media (max-width: 640px) {
    .login-wrapper {
        padding: 0.75rem;
    }
    
    .login-center-section {
        max-width: 100%;
    }
    
    .card-body {
        padding: 1.5rem;
    }
    
    .card-header {
        padding: 1.25rem 1.5rem;
    }
    
    .main-title {
        font-size: 1.25rem;
    }
    
    .main-logo-container {
        width: 80px;
        height: 80px;
    }
}

@media (max-width: 480px) {
    .login-wrapper {
        padding: 0.5rem;
    }
    
    .card-body {
        padding: 1.25rem;
    }
    .card-header {
        padding: 1rem 1.25rem;
    }
    
    .form-group {
        margin-bottom: 1rem;
    }
    
    .reset-password-link {
        font-size: 0.75rem;
        padding: 0.4rem 0.8rem;
    }
}
</style>