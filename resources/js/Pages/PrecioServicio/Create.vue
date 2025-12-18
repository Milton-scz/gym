<template>
    <plantillamenudir />
    <AppLayout title="Crear Precio de Servicio">
        <Head title="Crear Precio de Servicio" />
        
        <template #header>
            <div class="flex justify-between items-center">
                <div class="flex items-center space-x-3">
                    <div class="header-icon bg-blue-500">
                        <i class="fas fa-dollar-sign text-white text-lg"></i>
                    </div>
                    <div>
                        <h1 class="page-title">Crear Precio de Servicio</h1>
                        <p class="page-subtitle">Registrar nuevo precio para {{ servicio.nombre }}</p>
                    </div>
                </div>
                
                <Link 
                    :href="route('precio-servicio.index', servicio.codServicio)" 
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
                            <i class="fas fa-plus-circle text-white text-sm"></i>
                            <h2 class="card-title-create">Información del Precio</h2>
                        </div>
                        <div class="card-badge">
                            <span class="badge-text">Nuevo</span>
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
                                    <i class="fas fa-code text-gray-500 text-xs"></i>
                                    Código: {{ servicio.codServicio }}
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

                    <!-- Alerta de tipos agotados -->
                    <div v-if="availableTypes.length === 0" class="mb-4">
                        <div class="alert-warning">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center">
                                    <i class="fas fa-exclamation-triangle alert-icon-warning"></i>
                                    <div>
                                        <p class="alert-message font-semibold">Límite de precios alcanzado</p>
                                        <p class="alert-message text-sm mt-1">
                                            Este servicio ya tiene todos los tipos de precio registrados (Diario, Mensual, Trimestral, Anual). 
                                            No se pueden agregar más precios.
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Formulario -->
                    <form @submit.prevent="submit" class="form-create" v-if="availableTypes.length > 0">
                        <!-- Campo Tipo -->
                        <div class="form-group">
                            <div class="form-label-container">
                                <div class="form-label-indicator"></div>
                                <label for="tipo" class="form-label">
                                    Tipo de Precio
                                </label>
                                <span class="required-indicator">*</span>
                            </div>
                            
                            <div class="input-container">
                                <div class="input-icon">
                                    <i class="fas fa-tag text-gray-400 text-sm"></i>
                                </div>
                                <select
                                    id="tipo"
                                    v-model="form.tipo"
                                    class="form-input"
                                    :class="{
                                        'input-error': errors.tipo || (form.tipo && !validateTipo),
                                        'input-success': form.tipo && validateTipo
                                    }"
                                    required
                                >
                                    <option value="">Seleccione un tipo</option>
                                    <option 
                                        v-for="type in availableTypes" 
                                        :key="type.value" 
                                        :value="type.value"
                                        :disabled="type.disabled"
                                    >
                                        {{ type.label }}
                                    </option>
                                </select>
                            </div>
                            
                            <div class="form-feedback">
                                <InputError v-if="errors.tipo" :message="errors.tipo" class="error-message" />
                                
                                <div v-if="form.tipo && !validateTipo" class="error-message flex items-center space-x-1">
                                    <i class="fas fa-exclamation-circle text-xs"></i>
                                    <span>Seleccione un tipo válido</span>
                                </div>
                                
                                <div v-if="form.tipo && validateTipo" class="success-message flex items-center space-x-1">
                                    <i class="fas fa-check-circle text-xs"></i>
                                    <span>Tipo seleccionado válido</span>
                                </div>

                                <!-- Información de tipos existentes -->
                                <div v-if="existingTypes.length > 0" class="info-message mt-2">
                                    <p class="text-sm text-blue-600">
                                        <i class="fas fa-info-circle mr-1"></i>
                                        Tipos ya registrados: 
                                        <span class="font-medium">{{ existingTypes.join(', ') }}</span>
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- Campo Precio -->
                        <div class="form-group">
                            <div class="form-label-container">
                                <div class="form-label-indicator"></div>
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
                                        'input-success': form.precio && validatePrecio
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
                                
                                <div v-if="form.precio && validatePrecio" class="success-message flex items-center space-x-1">
                                    <i class="fas fa-check-circle text-xs"></i>
                                    <span>Precio válido</span>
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
                                <div class="form-label-indicator"></div>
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
                                    
                                    <p class="help-text">
                                        <i class="fas fa-info-circle mr-1 text-xs"></i>
                                        Los precios inactivos no estarán disponibles para los clientes
                                    </p>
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
                                            <span>Solo se puede registrar un precio por cada tipo (Diario, Mensual, Trimestral, Anual)</span>
                                        </li>
                                        <li class="flex items-center space-x-1">
                                            <i class="fas fa-check info-check"></i>
                                            <span>El precio debe ser un valor numérico válido</span>
                                        </li>
                                        <li class="flex items-center space-x-1">
                                            <i class="fas fa-check info-check"></i>
                                            <span>Los precios inactivos no estarán visibles para los clientes</span>
                                        </li>
                                        <li class="flex items-center space-x-1">
                                            <i class="fas fa-check info-check"></i>
                                            <span>Puedes editar los precios existentes si necesitas modificarlos</span>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>

                        <!-- Botones de Acción -->
                        <div class="form-actions">
                            <Link 
                                :href="route('precio-servicio.index', servicio.codServicio)" 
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
                                <i class="fas fa-save text-xs"></i>
                                <span v-if="form.processing">
                                    <span class="animate-pulse">Creando...</span>
                                </span>
                                <span v-else>
                                    Crear Precio
                                </span>
                            </PrimaryButton>
                        </div>
                    </form>

                    <!-- Mensaje cuando no hay tipos disponibles -->
                    <div v-else class="text-center py-8">
                        <div class="empty-state">
                            <i class="fas fa-ban empty-icon text-red-500"></i>
                            <h3 class="empty-title">No se pueden crear más precios</h3>
                            <p class="empty-message">
                                Este servicio ya tiene todos los tipos de precio registrados. 
                                Si necesitas modificar un precio existente, edita el registro correspondiente.
                            </p>
                            <Link 
                                :href="route('precio-servicio.index', servicio.codServicio)"
                                class="btn-primary mt-4"
                            >
                                <i class="fas fa-arrow-left text-xs"></i>
                                Volver a la lista de precios
                            </Link>
                        </div>
                    </div>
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
import { ref, computed, onMounted } from 'vue';
import plantillamenudir from '@/Layouts/plantillamenudir.vue';

const props = defineProps({
    errors: Object,
    servicio: Object,
    existingPrices: {
        type: Array,
        default: () => []
    }
});

const form = useForm({
    tipo: '',
    precio: '',
    estado: true
});

// Tipos disponibles
const allTypes = [
    { value: 'Diario', label: 'Diario' },
    { value: 'Mensual', label: 'Mensual' },
    { value: 'Trimestral', label: 'Trimestral' },
    { value: 'Anual', label: 'Anual' }
];

// Tipos ya existentes (extraídos de los precios existentes)
const existingTypes = computed(() => {
    return props.existingPrices.map(price => price.tipo);
});

// Tipos disponibles para seleccionar (excluyendo los que ya existen)
const availableTypes = computed(() => {
    return allTypes.filter(type => !existingTypes.value.includes(type.value));
});

// Validaciones computadas
const validateTipo = computed(() => {
    return form.tipo && availableTypes.value.some(type => type.value === form.tipo);
});

const validatePrecio = computed(() => {
    const precio = parseFloat(form.precio);
    return !isNaN(precio) && precio >= 0 && precio <= 999999.99;
});

// Validación general del formulario
const isFormValid = computed(() => {
    return validateTipo.value && validatePrecio.value;
});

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
    form.post(route('precio-servicio.store', props.servicio.codServicio), {
        preserveScroll: true,
        onSuccess: () => {
            form.reset();
        }
    });
};

onMounted(() => {
    // Si solo hay un tipo disponible, seleccionarlo automáticamente
    if (availableTypes.value.length === 1) {
        form.tipo = availableTypes.value[0].value;
    }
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

/* Estilos para alerta de advertencia */
.alert-warning {
    @apply bg-yellow-50 border border-yellow-200 rounded-lg p-4;
}

.alert-icon-warning {
    @apply text-yellow-600 text-lg mr-3;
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

/* Estilos para el campo de precio */
.pl-12 {
    padding-left: 3rem;
}

.absolute.left-10 {
    left: 2.5rem;
}
</style>