<template>
    <plantillamenudir />
    <AppLayout title="Editar Perfil">
        <Head title="Editar Perfil" />
        
        <template #header>
            <div class="flex justify-between items-center">
                <div class="flex items-center space-x-3">
                    <div class="header-icon bg-blue-500">
                        <i class="fas fa-user-edit text-white text-lg"></i>
                    </div>
                    <div>
                        <h1 class="page-title">Editar Perfil</h1>
                        <p class="page-subtitle">Actualiza tu información personal y configuración de cuenta</p>
                    </div>
                </div>
                
                <Link 
                    :href="route('dashboard')" 
                    class="btn-secondary"
                >
                    <i class="fas fa-arrow-left text-xs"></i>
                    Volver al Dashboard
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
                            <i class="fas fa-user-circle text-white text-sm"></i>
                            <h2 class="card-title-create">Información Personal</h2>
                        </div>
                        <div class="card-badge">
                            <span class="badge-text">{{ usuario.tipo_usuario }}</span>
                        </div>
                    </div>
                </div>

                <!-- Información del Usuario -->
                <div class="client-info-section">
                    <div class="flex items-center space-x-4 p-4 bg-blue-50 rounded-lg border border-blue-200">
                        <div class="relative">
                            <img 
                                :src="usuario.profile_photo_url" 
                                :alt="usuario.nombre"
                                class="w-16 h-16 rounded-full border-2 border-blue-200"
                            />
                            <div class="absolute -bottom-1 -right-1 w-6 h-6 bg-green-500 rounded-full border-2 border-white flex items-center justify-center">
                                <i class="fas fa-check text-white text-xs"></i>
                            </div>
                        </div>
                        <div class="flex-1">
                            <h3 class="client-name">{{ usuario.nombre }} {{ usuario.apellidoPaterno }} {{ usuario.apellidoMaterno }}</h3>
                            <div class="client-details">
                                <span class="client-detail-item">
                                    <i class="fas fa-id-card text-gray-500 text-xs"></i>
                                    CI: {{ usuario.carnetIdentidad }}
                                </span>
                                <span class="client-detail-item">
                                    <i class="fas fa-envelope text-gray-500 text-xs"></i>
                                    {{ usuario.email }}
                                </span>
                                <span class="client-detail-item">
                                    <i class="fas fa-phone text-gray-500 text-xs"></i>
                                    {{ usuario.celular }}
                                </span>
                                <span class="client-detail-item">
                                    <i class="fas fa-shield-alt text-gray-500 text-xs"></i>
                                    {{ usuario.tipo_usuario }}
                                </span>
                            </div>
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
                    <form @submit.prevent="submit" class="form-create" enctype="multipart/form-data">
                        <!-- Sección: Información Básica -->
                        <div class="section-divider">
                            <div class="flex items-center space-x-2">
                                <i class="fas fa-user text-blue-500 text-sm"></i>
                                <h3 class="section-title">Información Básica</h3>
                            </div>
                        </div>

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
                                        'input-error': errors.name || (form.name && !validateName),
                                        'input-success': form.name && validateName
                                    }"
                                    placeholder="Ingrese su nombre de usuario"
                                    required
                                />
                            </div>
                            
                            <div class="form-feedback">
                                <InputError v-if="errors.name" :message="errors.name" class="error-message" />
                                
                                <div v-if="form.name && !validateName" class="error-message flex items-center space-x-1">
                                    <i class="fas fa-exclamation-circle text-xs"></i>
                                    <span>Máximo 30 caracteres y debe ser único</span>
                                </div>
                                
                                <div v-if="form.name && validateName" class="success-message flex items-center space-x-1">
                                    <i class="fas fa-check-circle text-xs"></i>
                                    <span>Nombre de usuario válido</span>
                                </div>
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
                                    placeholder="ejemplo@correo.com"
                                    required
                                />
                            </div>
                            
                            <div class="form-feedback">
                                <InputError v-if="errors.email" :message="errors.email" class="error-message" />
                                
                                <div v-if="form.email && validateEmail" class="success-message flex items-center space-x-1">
                                    <i class="fas fa-check-circle text-xs"></i>
                                    <span>Formato de email válido</span>
                                </div>
                            </div>
                        </div>

                        <!-- Campo Celular -->
                        <div class="form-group">
                            <div class="form-label-container">
                                <div class="form-label-indicator"></div>
                                <label for="celular" class="form-label">
                                    Número de Celular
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
                                    type="number"
                                    class="form-input"
                                    :class="{
                                        'input-error': errors.celular || (form.celular && !validateCelular),
                                        'input-success': form.celular && validateCelular
                                    }"
                                    placeholder="7 u 8 dígitos"
                                    required
                                />
                            </div>
                            
                            <div class="form-feedback">
                                <InputError v-if="errors.celular" :message="errors.celular" class="error-message" />
                                
                                <div v-if="form.celular && !validateCelular" class="error-message flex items-center space-x-1">
                                    <i class="fas fa-exclamation-circle text-xs"></i>
                                    <span>Debe tener 7 u 8 dígitos</span>
                                </div>
                                
                                <div v-if="form.celular && validateCelular" class="success-message flex items-center space-x-1">
                                    <i class="fas fa-check-circle text-xs"></i>
                                    <span>Número válido</span>
                                </div>
                            </div>
                        </div>

                        <!-- Sección: Seguridad -->
                        <div class="section-divider mt-6">
                            <div class="flex items-center space-x-2">
                                <i class="fas fa-shield-alt text-green-500 text-sm"></i>
                                <h3 class="section-title">Seguridad</h3>
                            </div>
                        </div>

                        <!-- Campo Contraseña -->
                        <div class="form-group">
                            <div class="form-label-container">
                                <div class="form-label-indicator"></div>
                                <label for="password" class="form-label">
                                    Nueva Contraseña
                                </label>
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
                                    placeholder="Dejar en blanco para no cambiar"
                                />
                            </div>
                            
                            <div class="form-feedback">
                                <InputError v-if="errors.password" :message="errors.password" class="error-message" />
                                
                                <div v-if="form.password && !validatePassword" class="error-message flex items-center space-x-1">
                                    <i class="fas fa-exclamation-circle text-xs"></i>
                                    <span>La contraseña debe tener al menos 8 caracteres</span>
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
                                        'input-error': form.password && form.password !== form.password_confirmation,
                                        'input-success': form.password && form.password === form.password_confirmation
                                    }"
                                    placeholder="Repita la nueva contraseña"
                                />
                            </div>
                            
                            <div class="form-feedback">
                                <div v-if="form.password && form.password !== form.password_confirmation" class="error-message flex items-center space-x-1">
                                    <i class="fas fa-exclamation-circle text-xs"></i>
                                    <span>Las contraseñas no coinciden</span>
                                </div>
                                
                                <div v-if="form.password && form.password === form.password_confirmation" class="success-message flex items-center space-x-1">
                                    <i class="fas fa-check-circle text-xs"></i>
                                    <span>Las contraseñas coinciden</span>
                                </div>
                            </div>
                        </div>

<!--                    
                        <div class="section-divider mt-6">
                            <div class="flex items-center space-x-2">
                                <i class="fas fa-camera text-purple-500 text-sm"></i>
                                <h3 class="section-title">Foto de Perfil</h3>
                            </div>
                        </div>

                       
                        <div class="form-group">
                            <div class="form-label-container">
                                <div class="form-label-indicator"></div>
                                <label for="foto" class="form-label">
                                    Foto de Perfil
                                </label>
                            </div>
                            
                            <div class="flex items-center space-x-4">
                                <div class="relative">
                                    <img 
                                        :src="usuario.profile_photo_url" 
                                        :alt="usuario.nombre"
                                        class="w-20 h-20 rounded-full border-2 border-gray-300"
                                    />
                                </div>
                                <div class="flex-1">
                                    <div class="input-container">
                                        <input
                                            id="foto"
                                            type="file"
                                            @change="handleFileChange"
                                            class="form-input file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100"
                                            accept="image/jpeg,image/png,image/jpg,image/gif"
                                        />
                                    </div>
                                    <div class="form-feedback">
                                        <div class="text-xs text-gray-500 mt-1">
                                            Formatos permitidos: JPEG, PNG, JPG, GIF. Máximo 2MB.
                                        </div>
                                        <InputError v-if="errors.foto" :message="errors.foto" class="error-message" />
                                    </div>
                                </div>
                            </div>
                        </div> -->

                        <!-- Información Adicional -->
                        <div class="info-panel">
                            <div class="flex items-start space-x-2">
                                <i class="fas fa-info-circle info-icon"></i>
                                <div>
                                    <h4 class="info-title">Información Importante</h4>
                                    <ul class="info-list">
                                        <li class="flex items-center space-x-1">
                                            <i class="fas fa-check info-check"></i>
                                            <span>El nombre de usuario debe ser único en el sistema</span>
                                        </li>
                                        <li class="flex items-center space-x-1">
                                            <i class="fas fa-check info-check"></i>
                                            <span>El correo electrónico se utilizará para notificaciones</span>
                                        </li>
                                        <li class="flex items-center space-x-1">
                                            <i class="fas fa-check info-check"></i>
                                            <span>La contraseña es opcional, solo cámbiela si es necesario</span>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>

                        <!-- Botones de Acción -->
                        <div class="form-actions">
                            <button 
                                type="button"
                                @click="resetForm"
                                class="btn-secondary"
                            >
                                <i class="fas fa-undo text-xs"></i>
                                Restablecer
                            </button>
                            
                            <PrimaryButton 
                                type="submit"
                                class="btn-primary"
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
                                    Actualizar Perfil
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

<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';
import InputError from '@/Components/InputError.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import plantillamenudir from '@/Layouts/plantillamenudir.vue';
import { ref, computed } from 'vue';

const props = defineProps({
    errors: Object,
    usuario: Object
});

const form = useForm({
    name: props.usuario.name,
    email: props.usuario.email,
    celular: props.usuario.celular,
    password: '',
    password_confirmation: '',
    foto: null
});

// Validaciones computadas
const validateName = computed(() => {
    return form.name.trim().length > 0 && 
           form.name.trim().length <= 30;
});

const validateEmail = computed(() => {
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return emailRegex.test(form.email);
});

const validateCelular = computed(() => {
    const celularStr = form.celular?.toString() || '';
    return celularStr.length >= 7 && celularStr.length <= 8;
});

const validatePassword = computed(() => {
    if (!form.password) return true; // Opcional
    return form.password.length >= 8;
});

// Validación general del formulario
const isFormValid = computed(() => {
    return validateName.value && 
           validateEmail.value && 
           validateCelular.value &&
           (form.password ? validatePassword.value && form.password === form.password_confirmation : true);
});

const handleFileChange = (event) => {
    const file = event.target.files[0];
    if (file) {
        form.foto = file;
    }
};

const resetForm = () => {
    form.name = props.usuario.name;
    form.email = props.usuario.email;
    form.celular = props.usuario.celular;
    form.password = '';
    form.password_confirmation = '';
    form.foto = null;
    form.clearErrors();
};

const submit = () => {
    // CORRECCIÓN: Usar form.put() en lugar de form.post()
    form.put(route('perfil.update'), {
        preserveScroll: true,
        onSuccess: () => {
            if (form.password) {
                form.password = '';
                form.password_confirmation = '';
            }
        }
    });
};
</script>

<style scoped>
.client-info-section {
    @apply border-b border-gray-200;
}

.client-avatar {
    @apply w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center;
}

.client-name {
    @apply text-lg font-semibold text-gray-800;
}

.client-details {
    @apply flex flex-wrap gap-3 mt-1;
}

.client-detail-item {
    @apply flex items-center space-x-1 text-sm text-gray-600;
}

.section-divider {
    @apply border-b border-gray-200 pb-3 mb-4;
}

.section-title {
    @apply text-lg font-semibold text-gray-700;
}
</style>