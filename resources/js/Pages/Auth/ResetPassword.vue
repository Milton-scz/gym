<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';
import { ref, onMounted, computed, watch } from 'vue';
import InputError from '@/Components/InputError.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import Checkbox from '@/Components/Checkbox.vue';

defineProps({
    canResetPassword: Boolean,
    status: String,
});

const form = useForm({
    email: '',
    password: '',
    remember: false,
});

const showPassword = ref(false);
const isLoading = ref(false);
const lockoutTime = ref(null);
const attemptsLeft = ref(5);

// Validaciones en tiempo real
const validateEmail = computed(() => {
    return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(form.email);
});

const validatePassword = computed(() => {
    return form.password.length >= 8;
});

const isFormValid = computed(() => {
    return validateEmail.value && validatePassword.value && !isLocked.value;
});

const isLocked = computed(() => {
    return lockoutTime.value !== null;
});

const togglePasswordVisibility = () => {
    showPassword.value = !showPassword.value;
};

// Contador regresivo para el bloqueo
const updateLockoutTimer = () => {
    if (lockoutTime.value) {
        const now = Math.floor(Date.now() / 1000);
        const remaining = lockoutTime.value - now;
        
        if (remaining <= 0) {
            lockoutTime.value = null;
        } else {
            setTimeout(updateLockoutTimer, 1000);
        }
    }
};

const submit = () => {
    if (isLocked.value) return;
    
    isLoading.value = true;
    
    form.transform(data => ({
        ...data,
        remember: form.remember ? 'on' : '',
    })).post(route('login'), {
        onFinish: () => {
            form.reset('password');
            isLoading.value = false;
        },
        onError: (errors) => {
            isLoading.value = false;
            
            // Detectar si es un error de bloqueo
            if (errors.email && errors.email.includes('bloqueada temporalmente')) {
                const match = errors.email.match(/(\d+) minutos/);
                if (match) {
                    const minutes = parseInt(match[1]);
                    lockoutTime.value = Math.floor(Date.now() / 1000) + (minutes * 60);
                    updateLockoutTimer();
                }
            }
            
            // Actualizar intentos restantes
            if (errors.email && errors.email.includes('intentos')) {
                const match = errors.email.match(/Te quedan (\d+) intentos/);
                if (match) {
                    attemptsLeft.value = parseInt(match[1]);
                }
            }
        }
    });
};

// Formatear tiempo restante
const formattedLockoutTime = computed(() => {
    if (!lockoutTime.value) return '';
    
    const now = Math.floor(Date.now() / 1000);
    const remaining = lockoutTime.value - now;
    
    if (remaining <= 0) return '';
    
    const minutes = Math.floor(remaining / 60);
    const seconds = remaining % 60;
    
    return `${minutes}:${seconds.toString().padStart(2, '0')}`;
});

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
                        <!-- Alerta de Bloqueo -->
                        <transition
                            enter-active-class="transition ease-out duration-300"
                            enter-from-class="opacity-0 translate-y-2"
                            enter-to-class="opacity-100 translate-y-0"
                        >
                            <div v-if="isLocked" class="lockout-alert">
                                <div class="flex items-start space-x-2">
                                    <i class="fas fa-lock lockout-icon"></i>
                                    <div class="flex-1">
                                        <h4 class="lockout-title">Cuenta Temporalmente Bloqueada</h4>
                                        <p class="lockout-message">
                                            Demasiados intentos fallidos. Por seguridad, tu cuenta ha sido bloqueada temporalmente.
                                        </p>
                                        <div class="lockout-timer">
                                            <i class="fas fa-clock timer-icon"></i>
                                            <span class="timer-text">Tiempo restante: {{ formattedLockoutTime }}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </transition>

                        <!-- Alerta de Intentos Restantes -->
                        <transition
                            enter-active-class="transition ease-out duration-300"
                            enter-from-class="opacity-0 translate-y-2"
                            enter-to-class="opacity-100 translate-y-0"
                        >
                            <div v-if="attemptsLeft < 5 && attemptsLeft > 0 && !isLocked" class="attempts-alert">
                                <div class="flex items-start space-x-2">
                                    <i class="fas fa-exclamation-triangle attempts-icon"></i>
                                    <div class="flex-1">
                                        <h4 class="attempts-title">Advertencia de Seguridad</h4>
                                        <p class="attempts-message">
                                            Te quedan <strong>{{ attemptsLeft }}</strong> intento{{ attemptsLeft !== 1 ? 's' : '' }} antes de que tu cuenta sea bloqueada temporalmente.
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </transition>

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
                                            'input-success': form.email && validateEmail,
                                            'input-disabled': isLocked
                                        }"
                                        placeholder="tu@ejemplo.com"
                                        required
                                        autofocus
                                        autocomplete="email"
                                        :disabled="isLocked"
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
                                            'input-success': form.password && validatePassword,
                                            'input-disabled': isLocked
                                        }"
                                        placeholder="••••••••"
                                        required
                                        autocomplete="current-password"
                                        :disabled="isLocked"
                                    />
                                    <button
                                        type="button"
                                        class="password-toggle"
                                        @click="togglePasswordVisibility"
                                        :disabled="isLocked"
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

                            <!-- Recordar y Olvidé Contraseña -->
                            <div class="flex items-center justify-between">
                                <label class="remember-checkbox">
                                    <Checkbox v-model:checked="form.remember" name="remember" :disabled="isLocked" />
                                    <span class="checkbox-label">Recordar sesión</span>
                                </label>

                                <Link 
                                    v-if="canResetPassword" 
                                    :href="route('password.request')" 
                                    class="forgot-password-link"
                                    :class="{ 'link-disabled': isLocked }"
                                >
                                    ¿Olvidaste tu contraseña?
                                </Link>
                            </div>

                            <!-- Botón de Login -->
                            <div class="submit-container">
                                <PrimaryButton 
                                    class="submit-button"
                                    :class="{
                                        'btn-disabled': !isFormValid || form.processing,
                                        'btn-lockout': isLocked,
                                        'loading': isLoading
                                    }"
                                    :disabled="!isFormValid || form.processing || isLocked"
                                >
                                    <span v-if="isLocked" class="button-lockout">
                                        <i class="fas fa-lock mr-2"></i>
                                        CUENTA BLOQUEADA
                                    </span>
                                    <span v-else-if="isLoading" class="button-loading">
                                        <i class="fas fa-spinner fa-spin mr-2"></i>
                                        Iniciando sesión...
                                    </span>
                                    <span v-else class="button-content">
                                        <i class="fas fa-sign-in-alt mr-2"></i>
                                        INICIAR SESIÓN
                                    </span>
                                </PrimaryButton>
                            </div>
                        </form>
                    </div>

                    <!-- Footer de la Tarjeta -->
                    <div class="card-footer">
                        <div class="info-panel">
                            <div class="flex items-start space-x-2">
                                <i class="fas fa-info-circle info-icon"></i>
                                <div>
                                    <h4 class="info-title">Primera vez en GYM TEAM ESPARTANOS?</h4>
                                    <p class="info-text">
                                        <Link 
                                            :href="route('sesion.register')" 
                                            class="register-link"
                                        >
                                            Crea una cuenta aquí
                                        </Link>
                                        o contacta al administrador del sistema.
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
                        <span class="security-text">Conexión segura y encriptada</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<style scoped>
/* Estilos para las alertas de seguridad */
.lockout-alert {
    background: #fef2f2;
    border: 1px solid #fecaca;
    border-radius: 8px;
    padding: 1rem;
    margin-bottom: 1rem;
}

.lockout-icon {
    color: #dc2626;
    margin-top: 0.125rem;
    font-size: 0.8rem;
}

.lockout-title {
    font-weight: 600;
    color: #dc2626;
    font-size: 0.8rem;
    margin-bottom: 0.25rem;
}

.lockout-message {
    color: #991b1b;
    font-size: 0.7rem;
    margin-bottom: 0.5rem;
}

.lockout-timer {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    background: #fecaca;
    padding: 0.5rem;
    border-radius: 4px;
}

.timer-icon {
    color: #dc2626;
    font-size: 0.7rem;
}

.timer-text {
    color: #991b1b;
    font-size: 0.7rem;
    font-weight: 600;
}

.attempts-alert {
    background: #fffbeb;
    border: 1px solid #fcd34d;
    border-radius: 8px;
    padding: 1rem;
    margin-bottom: 1rem;
}

.attempts-icon {
    color: #d97706;
    margin-top: 0.125rem;
    font-size: 0.8rem;
}

.attempts-title {
    font-weight: 600;
    color: #92400e;
    font-size: 0.8rem;
    margin-bottom: 0.25rem;
}

.attempts-message {
    color: #92400e;
    font-size: 0.7rem;
}

/* Estilos para campos deshabilitados */
.input-disabled {
    background-color: #f9fafb;
    border-color: #d1d5db;
    color: #6b7280;
    cursor: not-allowed;
}

.btn-lockout {
    background: #6b7280 !important;
    cursor: not-allowed;
}

.link-disabled {
    color: #9ca3af;
    pointer-events: none;
    cursor: not-allowed;
}

.button-lockout {
    display: flex;
    align-items: center;
    justify-content: center;
}
</style>