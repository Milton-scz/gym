<template>
    <plantillamenudir />
    <AppLayout title="Editar Precio de Servicio">
        <Head title="Editar Precio de Servicio" />
        
        <template #header>
            <div class="flex justify-between items-center">
                <div class="flex items-center space-x-3">
                    <div class="header-icon-edit bg-blue-500">
                        <i class="fas fa-dollar-sign text-white text-lg"></i>
                    </div>
                    <div>
                        <h1 class="page-title">Editar Precio de Servicio</h1>
                        <p class="page-subtitle">Actualiza la información del precio</p>
                    </div>
                </div>
                
                <div class="flex items-center space-x-3">
                    <Link 
                        :href="route('precio-servicio.index', servicio.codServicio)" 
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
                            <i class="fas fa-edit text-white text-sm"></i>
                            <h2 class="card-title-edit">EDITAR PRECIO DE SERVICIO</h2>
                        </div>
                        <div class="card-badge-edit">
                            <span class="badge-text-edit">Código: {{ precio.codPrecioServicio }}</span>
                        </div>
                    </div>
                </div>

                <!-- Información del Servicio -->
                <div class="client-info-section">
                    <div class="flex items-center space-x-3 p-4 bg-blue-50 rounded-lg border border-blue-200">
                        <div class="client-avatar">
                            <i class="fas fa-dumbbell text-blue-600 text-lg"></i>
                        </div>
                        <div class="flex-1">
                            <h3 class="client-name">{{ servicio.nombre }}</h3>
                            <div class="client-details">
                                <span class="client-detail-item">
                                    <i class="fas fa-info-circle text-gray-500 text-xs"></i>
                                    {{ servicio.descripcion }}
                                </span>
                                <span class="client-detail-item">
                                    <i class="fas fa-code text-gray-500 text-xs ml-1"></i>
                                    Código Servicio: {{ servicio.codServicio }}
                                </span>
                            </div>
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
                        <!-- Campo Tipo (Solo lectura) -->
                        <div class="form-group">
                            <div class="form-label-container">
                                <div class="form-label-indicator-edit"></div>
                                <label for="tipo" class="form-label">
                                    Tipo de Precio
                                </label>
                            </div>
                            
                            <div class="input-container">
                                <div class="input-icon">
                                    <i class="fas fa-tag text-gray-400 text-sm"></i>
                                </div>
                                <input
                                    id="tipo"
                                    v-model="form.tipo"
                                    type="text"
                                    class="form-input bg-gray-100 cursor-not-allowed"
                                    readonly
                                    disabled
                                />
                            </div>
                            
                            <div class="form-feedback">
                                <p class="help-text text-blue-600">
                                    <i class="fas fa-info-circle mr-1 text-xs"></i>
                                    El tipo de precio no se puede modificar
                                </p>
                            </div>
                        </div>

                        <!-- Campo Precio -->
                        <div class="form-group">
                            <div class="form-label-container">
                                <div class="form-label-indicator-edit"></div>
                                <label for="precio" class="form-label">
                                    Precio (Bs.)
                                </label>
                                <span class="required-indicator">*</span>
                            </div>
                            
                            <div class="input-container">
                                <div class="input-icon">
                                    <i class="fas fa-money-bill-wave text-gray-400 text-sm"></i>
                                </div>
                                <input
                                    id="precio"
                                    v-model="form.precio"
                                    type="text"
                                    @input="handlePrecioInput"
                                    class="form-input pl-12"
                                    :class="{
                                        'input-error': errors.precio || (form.precio && !validatePrecio),
                                        'input-success': form.precio && validatePrecio && hasChanges,
                                        'input-warning': form.precio && validatePrecio && !hasChanges
                                    }"
                                    placeholder="0.00"
                                    required
                                />
                                <div class="absolute left-10 top-1/2 transform -translate-y-1/2">
                                    
                                </div>
                            </div>
                            
                            <div class="form-feedback">
                                <InputError v-if="errors.precio" :message="errors.precio" class="error-message" />
                                
                                <div v-if="form.precio && !validatePrecio" class="error-message flex items-center space-x-1">
                                    <i class="fas fa-exclamation-circle text-xs"></i>
                                    <span>Precio debe ser un número válido entre 0 y 999,999.99</span>
                                </div>
                                
                                <div v-if="form.precio && validatePrecio && hasChanges" class="success-message flex items-center space-x-1">
                                    <i class="fas fa-check-circle text-xs"></i>
                                    <span>Precio válido - Cambios detectados</span>
                                </div>

                                <div v-if="form.precio && validatePrecio && !hasChanges" class="warning-message flex items-center space-x-1">
                                    <i class="fas fa-info-circle text-xs"></i>
                                    <span>Precio válido - Realiza cambios para actualizar</span>
                                </div>

                                <!-- Información de cambio de precio -->
                                <div v-if="form.precio && validatePrecio && form.precio !== precioOriginal.precio" class="info-message flex items-center space-x-1">
                                    <i class="fas fa-exchange-alt text-xs text-blue-500"></i>
                                    <span class="text-blue-600 text-xs">
                                        Precio anterior: Bs. {{ formatPrice(precioOriginal.precio) }} → 
                                        Nuevo: Bs. {{ formatPrice(form.precio) }}
                                        <span :class="parseFloat(form.precio) > parseFloat(precioOriginal.precio) ? 'text-red-600' : 'text-green-600'">
                                            ({{ parseFloat(form.precio) > parseFloat(precioOriginal.precio) ? '+' : '' }}{{ (parseFloat(form.precio) - parseFloat(precioOriginal.precio)).toFixed(2) }})
                                        </span>
                                    </span>
                                </div>
                                
                                <p class="help-text">
                                    <i class="fas fa-info-circle mr-1 text-xs"></i>
                                    Ingresa el precio en bolivianos (Bs.)
                                </p>
                            </div>
                        </div>

                        <!-- Campo Estado -->
                        <div class="form-group">
                            <div class="form-label-container">
                                <div class="form-label-indicator-edit"></div>
                                <label for="estado" class="form-label">
                                    Estado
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
                                                <span class="radio-description">El precio estará disponible para los clientes</span>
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
                                                <span class="radio-description">El precio no estará disponible temporalmente</span>
                                            </div>
                                        </div>
                                    </label>
                                </div>
                                
                                <div class="form-feedback">
                                    <InputError v-if="errors.estado" :message="errors.estado" class="error-message" />
                                    
                                    <div v-if="hasChanges && form.estado !== precioOriginal.estado" class="success-message flex items-center space-x-1">
                                        <i class="fas fa-sync-alt text-xs"></i>
                                        <span>Estado modificado - {{ form.estado ? 'Activo' : 'Inactivo' }}</span>
                                    </div>
                                    
                                    <p class="help-text">
                                        <i class="fas fa-info-circle mr-1 text-xs"></i>
                                        Los precios inactivos no estarán disponibles para los clientes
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
                                            <span>Los cambios se aplican inmediatamente</span>
                                        </li>
                                        <li class="flex items-center space-x-1">
                                            <i class="fas fa-check info-check-edit"></i>
                                            <span>El tipo de precio no se puede modificar</span>
                                        </li>
                                        <li class="flex items-center space-x-1">
                                            <i class="fas fa-check info-check-edit"></i>
                                            <span>Los precios inactivos no estarán visibles</span>
                                        </li>
                                        <li class="flex items-center space-x-1">
                                            <i class="fas fa-check info-check-edit"></i>
                                            <span>Puedes cancelar para mantener los datos actuales</span>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>

                        <!-- Botones de Acción -->
                        <div class="form-actions-edit">
                            <div class="edit-info">
                                <i class="fas fa-history text-xs"></i>
                                <span>Editando precio #{{ precio.codPrecioServicio }}</span>
                                <span class="status-badge" :class="precioOriginal.estado ? 'status-active' : 'status-inactive'">
                                    {{ precioOriginal.estado ? 'ACTIVO' : 'INACTIVO' }}
                                </span>
                                <span class="price-info">
                                    <i class="fas fa-dollar-sign text-xs"></i>
                                    Precio actual: Bs. {{ formatPrice(precioOriginal.precio) }}
                                </span>
                            </div>
                            
                            <div class="action-buttons">
                                <Link 
                                    :href="route('precio-servicio.index', servicio.codServicio)" 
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
                                        Actualizar Precio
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

<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';
import InputError from '@/Components/InputError.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import { ref, computed, onMounted } from 'vue';
import plantillamenudir from '@/Layouts/plantillamenudir.vue';

const props = defineProps({
    precio: Object,
    servicio: Object,
    errors: Object
});

// Guardar los valores originales para comparar cambios
const precioOriginal = ref({
    precio: props.precio.precio,
    estado: props.precio.estado
});

const form = useForm({
    tipo: props.precio.tipo,
    precio: props.precio.precio,
    estado: props.precio.estado
});

// Validaciones en tiempo real
const validatePrecio = computed(() => {
    const precio = parseFloat(form.precio);
    return !isNaN(precio) && precio >= 0 && precio <= 999999.99;
});

// Verificar cambios en el formulario
const hasChanges = computed(() => {
    return form.precio !== precioOriginal.value.precio || 
           form.estado !== precioOriginal.value.estado;
});

const isFormValid = computed(() => {
    return validatePrecio.value && hasChanges.value;
});

// Función para formatear precio
const formatPrice = (price) => {
    return parseFloat(price).toFixed(2);
};

// Función para formatear el precio mientras se escribe
const formatPrecio = (value) => {
    let cleaned = value.replace(/[^\d.]/g, '');
    
    const parts = cleaned.split('.');
    if (parts.length > 2) {
        cleaned = parts[0] + '.' + parts.slice(1).join('');
    }
    
    if (parts.length === 2) {
        cleaned = parts[0] + '.' + parts[1].slice(0, 2);
    }
    
    return cleaned;
};

const handlePrecioInput = (event) => {
    form.precio = formatPrecio(event.target.value);
};

const submit = () => {
    form.put(route('precio-servicio.update', [props.servicio.codServicio, props.precio.codPrecioServicio]), {
        preserveScroll: true,
        onSuccess: () => {
            // Actualizar los valores originales después de guardar
            precioOriginal.value = {
                precio: form.precio,
                estado: form.estado
            };
        }
    });
};

onMounted(() => {
    // Inicializar el formulario con los datos del precio
    form.tipo = props.precio.tipo;
    form.precio = props.precio.precio;
    form.estado = props.precio.estado;
});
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

/* Estilos para radio buttons */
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

/* Estado del precio en el header de edición */
.status-badge {
    @apply px-2 py-1 rounded-full text-xs font-medium ml-2;
}

.status-active {
    @apply bg-green-100 text-green-800;
}

.status-inactive {
    @apply bg-red-100 text-red-800;
}

/* Información de precio en el footer */
.price-info {
    @apply bg-blue-50 text-blue-700 px-2 py-1 rounded text-xs font-medium ml-2;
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

/* Mensaje informativo de cambio de precio */
.info-message {
    @apply mt-1;
}

/* Campo tipo deshabilitado */
.bg-gray-100 {
    background-color: #f3f4f6;
}

.cursor-not-allowed {
    cursor: not-allowed;
}
</style>