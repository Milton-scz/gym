<template>
    <plantillamenudir />
    <AppLayout title="Crear Evaluación Física">
        <Head title="Crear Evaluación Física" />
        
        <template #header>
            <div class="flex justify-between items-center">
                <div class="flex items-center space-x-3">
                    <div class="header-icon bg-green-500">
                        <i class="fas fa-heartbeat text-white text-lg"></i>
                    </div>
                    <div>
                        <h1 class="page-title">Crear Evaluación Física</h1>
                        <p class="page-subtitle">Registrar nueva evaluación física para {{ cliente.nombre }} {{ cliente.apellidoPaterno }}</p>
                    </div>
                </div>
                
                <Link 
                    :href="route('evaluacion-fisica.index', cliente.codigo)" 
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
                            <h2 class="card-title-create">Información de la Evaluación Física</h2>
                        </div>
                        <div class="card-badge">
                            <span class="badge-text">Nueva</span>
                        </div>
                    </div>
                </div>

                <!-- Información del Cliente -->
                <div class="client-info-section">
                    <div class="flex items-center space-x-3 p-4 bg-green-50 rounded-lg border border-green-200">
                        <div class="client-avatar bg-green-100">
                            <i class="fas fa-user text-green-600 text-lg"></i>
                        </div>
                        <div class="flex-1">
                            <h3 class="client-name">{{ cliente.nombre }} {{ cliente.apellidoPaterno }} {{ cliente.apellidoMaterno }}</h3>
                            <div class="client-details">
                                <span class="client-detail-item">
                                    <i class="fas fa-id-card text-gray-500 text-xs"></i>
                                    CI: {{ cliente.carnetIdentidad }}
                                </span>
                                <span class="client-detail-item">
                                    <i class="fas fa-envelope text-gray-500 text-xs"></i>
                                    {{ cliente.email }}
                                </span>
                                <span class="client-detail-item">
                                    <i class="fas fa-phone text-gray-500 text-xs"></i>
                                    {{ cliente.celular }}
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
                        <!-- Primera fila: Peso y Altura -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <!-- Campo Peso -->
                            <div class="form-group">
                                <div class="form-label-container">
                                    <div class="form-label-indicator"></div>
                                    <label for="peso" class="form-label">
                                        Peso (kg)
                                    </label>
                                    <span class="required-indicator">*</span>
                                </div>
                                
                                <div class="input-container">
                                    <div class="input-icon">
                                        <i class="fas fa-weight text-gray-400 text-sm"></i>
                                    </div>
                                    <input
                                        id="peso"
                                        v-model="form.peso"
                                        type="number"
                                        step="0.01"
                                        min="0"
                                        max="999.99"
                                        class="form-input"
                                        :class="{
                                            'input-error': errors.peso || (form.peso && !validatePeso),
                                            'input-success': form.peso && validatePeso
                                        }"
                                        placeholder="0.00"
                                        required
                                    />
                                    <div class="input-suffix">
                                        kg
                                    </div>
                                </div>
                                
                                <div class="form-feedback">
                                    <InputError v-if="errors.peso" :message="errors.peso" class="error-message" />
                                    
                                    <div v-if="form.peso && !validatePeso" class="error-message flex items-center space-x-1">
                                        <i class="fas fa-exclamation-circle text-xs"></i>
                                        <span>Peso debe estar entre 0 y 999.99 kg</span>
                                    </div>
                                    
                                    <div v-if="form.peso && validatePeso" class="success-message flex items-center space-x-1">
                                        <i class="fas fa-check-circle text-xs"></i>
                                        <span>Peso válido: {{ form.peso }} kg</span>
                                    </div>
                                </div>
                            </div>

                            <!-- Campo Altura -->
                            <div class="form-group">
                                <div class="form-label-container">
                                    <div class="form-label-indicator"></div>
                                    <label for="altura" class="form-label">
                                        Altura (m)
                                    </label>
                                    <span class="required-indicator">*</span>
                                </div>
                                
                                <div class="input-container">
                                    <div class="input-icon">
                                        <i class="fas fa-ruler-vertical text-gray-400 text-sm"></i>
                                    </div>
                                    <input
                                        id="altura"
                                        v-model="form.altura"
                                        type="number"
                                        step="0.01"
                                        min="0"
                                        max="3.00"
                                        class="form-input"
                                        :class="{
                                            'input-error': errors.altura || (form.altura && !validateAltura),
                                            'input-success': form.altura && validateAltura
                                        }"
                                        placeholder="0.00"
                                        required
                                    />
                                    <div class="input-suffix">
                                        m
                                    </div>
                                </div>
                                
                                <div class="form-feedback">
                                    <InputError v-if="errors.altura" :message="errors.altura" class="error-message" />
                                    
                                    <div v-if="form.altura && !validateAltura" class="error-message flex items-center space-x-1">
                                        <i class="fas fa-exclamation-circle text-xs"></i>
                                        <span>Altura debe estar entre 0 y 3.00 m</span>
                                    </div>
                                    
                                    <div v-if="form.altura && validateAltura" class="success-message flex items-center space-x-1">
                                        <i class="fas fa-check-circle text-xs"></i>
                                        <span>Altura válida: {{ form.altura }} m</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Campo Fecha de Evaluación -->
                        <div class="form-group">
                            <div class="form-label-container">
                                <div class="form-label-indicator"></div>
                                <label for="fechaEvaluacion" class="form-label">
                                    Fecha de Evaluación
                                </label>
                                <span class="required-indicator">*</span>
                            </div>
                            
                            <div class="input-container">
                                <div class="input-icon">
                                    <i class="fas fa-calendar text-gray-400 text-sm"></i>
                                </div>
                                <input
                                    id="fechaEvaluacion"
                                    v-model="form.fechaEvaluacion"
                                    type="date"
                                    class="form-input"
                                    :class="{
                                        'input-error': errors.fechaEvaluacion || (form.fechaEvaluacion && !validateFechaEvaluacion),
                                        'input-success': form.fechaEvaluacion && validateFechaEvaluacion
                                    }"
                                    required
                                />
                            </div>
                            
                            <div class="form-feedback">
                                <InputError v-if="errors.fechaEvaluacion" :message="errors.fechaEvaluacion" class="error-message" />
                                
                                <div v-if="form.fechaEvaluacion && validateFechaEvaluacion" class="success-message flex items-center space-x-1">
                                    <i class="fas fa-check-circle text-xs"></i>
                                    <span>Fecha válida</span>
                                </div>
                            </div>
                        </div>

                        <!-- Campo Observaciones -->
                        <div class="form-group">
                            <div class="form-label-container">
                                <div class="form-label-indicator"></div>
                                <label for="observacion" class="form-label">
                                    Observaciones
                                </label>
                                <span class="required-indicator">*</span>
                            </div>
                            
                            <div class="textarea-container">
                                <div class="textarea-icon">
                                    <i class="fas fa-comment text-gray-400 text-sm"></i>
                                </div>
                                <textarea
                                    id="observacion"
                                    v-model="form.observacion"
                                    rows="4"
                                    class="form-textarea"
                                    :class="{
                                        'input-error': errors.observacion || (form.observacion && !validateObservacion),
                                        'input-success': form.observacion && validateObservacion
                                    }"
                                    placeholder="Describa las observaciones de la evaluación física, progreso, recomendaciones..."
                                    maxlength="500"
                                    required
                                ></textarea>
                            </div>
                            
                            <div class="textarea-footer">
                                <div class="textarea-feedback">
                                    <InputError v-if="errors.observacion" :message="errors.observacion" class="error-message" />
                                    
                                    <div v-if="form.observacion && !validateObservacion" class="error-message flex items-center space-x-1">
                                        <i class="fas fa-exclamation-circle text-xs"></i>
                                        <span>Máximo 500 caracteres</span>
                                    </div>
                                </div>
                                
                                <div class="character-counter">
                                    <span class="counter-text" :class="{
                                        'counter-normal': form.observacion.length <= 500,
                                        'counter-error': form.observacion.length > 500
                                    }">
                                        {{ form.observacion.length }}/500
                                    </span>
                                </div>
                            </div>
                        </div>

                        <!-- Campo Foto de Progreso -->
                        <div class="form-group">
                            <div class="form-label-container">
                                <div class="form-label-indicator"></div>
                                <label for="fotoProgreso" class="form-label">
                                    Foto de Progreso
                                </label>
                                <span class="optional-indicator">(Opcional)</span>
                            </div>
                            
                            <div class="file-upload-container">
                                <input
                                    ref="fileInput"
                                    id="fotoProgreso"
                                    type="file"
                                    class="hidden"
                                    accept="image/jpeg,image/jpg,image/png,image/gif,image/webp"
                                    @change="handleFileSelect"
                                />
                                
                                <div v-if="!form.fotoProgreso" 
                                     class="file-upload-area"
                                     @click="$refs.fileInput.click()">
                                    <div class="file-upload-content">
                                        <i class="fas fa-camera file-upload-icon"></i>
                                        <p class="file-upload-text">Haz clic para subir una foto de progreso</p>
                                        <p class="file-upload-subtext">JPEG, PNG, GIF, WEBP (Max. 5MB)</p>
                                    </div>
                                </div>
                                
                                <div v-else class="file-preview">
                                    <div class="file-preview-content">
                                        <div class="file-preview-image">
                                            <img 
                                                v-if="imagePreview" 
                                                :src="imagePreview" 
                                                alt="Vista previa"
                                                class="w-full h-full object-cover rounded"
                                            />
                                            <i v-else class="fas fa-image text-green-500 text-2xl"></i>
                                        </div>
                                        <div class="file-preview-info">
                                            <p class="file-name">{{ form.fotoProgreso.name }}</p>
                                            <p class="file-size">{{ (form.fotoProgreso.size / 1024 / 1024).toFixed(2) }} MB</p>
                                            <p class="file-name-preview text-xs text-gray-500 mt-1">
                                                Se guardará como: {{ generateFileName() }}
                                            </p>
                                        </div>
                                        <button 
                                            type="button" 
                                            @click="removeImage"
                                            class="file-remove-btn"
                                        >
                                            <i class="fas fa-times"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="form-feedback">
                                <div v-if="form.fotoProgreso && !validateImagen" class="error-message flex items-center space-x-1">
                                    <i class="fas fa-exclamation-circle text-xs"></i>
                                    <span>Archivo debe ser una imagen (JPEG, PNG, GIF, WEBP) y menor a 5MB</span>
                                </div>
                                
                                <div v-if="form.fotoProgreso && validateImagen" class="success-message flex items-center space-x-1">
                                    <i class="fas fa-check-circle text-xs"></i>
                                    <span>Imagen válida</span>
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
                                            <span>Registre mediciones precisas para un seguimiento efectivo</span>
                                        </li>
                                        <li class="flex items-center space-x-1">
                                            <i class="fas fa-check info-check"></i>
                                            <span>Incluya observaciones detalladas sobre el progreso y condición física</span>
                                        </li>
                                        <li class="flex items-center space-x-1">
                                            <i class="fas fa-check info-check"></i>
                                            <span>La foto de progreso ayuda en el seguimiento visual del cliente</span>
                                        </li>
                                        <li class="flex items-center space-x-1">
                                            <i class="fas fa-check info-check"></i>
                                            <span>Las imágenes se guardan automáticamente con nombre: Usuario_Fecha_codigo</span>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>

                        <!-- Botones de Acción -->
                        <div class="form-actions">
                            <Link 
                                :href="route('evaluacion-fisica.index', cliente.codigo)" 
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
                                    Crear Evaluación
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
import { ref, computed, watch } from 'vue';

const props = defineProps({
    errors: Object,
    cliente: Object
});

const form = useForm({
    peso: '',
    altura: '',
    observacion: '',
    fechaEvaluacion: new Date().toISOString().split('T')[0], 
    fotoProgreso: null
});

const fileInput = ref(null);
const imagePreview = ref(null);
const nextEvaluationId = ref(1); 
const generateFileName = () => {
    if (!form.fotoProgreso) return '';
    
    const usuario = `${props.cliente.nombre}_${props.cliente.apellidoPaterno}`.replace(/\s+/g, '_');
    const fecha = form.fechaEvaluacion.replace(/-/g, '');
    const extension = form.fotoProgreso.name.split('.').pop().toLowerCase();
    return `${usuario}_${fecha}_EV[ID].${extension}`;
};

// Previsualización de imagen
const handleFileSelect = (event) => {
    const file = event.target.files[0];
    if (file) {
        form.fotoProgreso = file;
        
        // Crear previsualización
        const reader = new FileReader();
        reader.onload = (e) => {
            imagePreview.value = e.target.result;
        };
        reader.readAsDataURL(file);
    }
};

// Remover imagen seleccionada
const removeImage = () => {
    form.fotoProgreso = null;
    imagePreview.value = null;
    if (fileInput.value) {
        fileInput.value.value = '';
    }
};

// Validaciones computadas
const validatePeso = computed(() => {
    const peso = parseFloat(form.peso);
    return !isNaN(peso) && peso >= 0 && peso <= 999.99;
});

const validateAltura = computed(() => {
    const altura = parseFloat(form.altura);
    return !isNaN(altura) && altura >= 0 && altura <= 3.00;
});

const validateObservacion = computed(() => {
    return form.observacion.trim().length > 0 && 
           form.observacion.length <= 500;
});

const validateFechaEvaluacion = computed(() => {
    const fecha = new Date(form.fechaEvaluacion);
    const hoy = new Date();
    hoy.setHours(0, 0, 0, 0);
    return fecha <= hoy;
});

const validateImagen = computed(() => {
    if (!form.fotoProgreso) return true; // La imagen es opcional
    const validTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp'];
    const maxSize = 5 * 1024 * 1024; // 5MB
    return validTypes.includes(form.fotoProgreso.type) && form.fotoProgreso.size <= maxSize;
});

// Validación general del formulario
const isFormValid = computed(() => {
    return validatePeso.value && 
           validateAltura.value && 
           validateObservacion.value && 
           validateFechaEvaluacion.value &&
           validateImagen.value;
});

const submit = () => {
    const evaluationId = Date.now(); 
    
    form.post(route('evaluacion-fisica.store', props.cliente.codigo), {
        preserveScroll: true,
        onSuccess: () => {
            form.reset();
            imagePreview.value = null;
        }
    });
};

watch(() => form.fotoProgreso, (newFile) => {
    if (!newFile) {
        imagePreview.value = null;
    }
});
</script>

<style scoped>
.client-info-section {
    @apply border-b border-gray-200;
}

.client-avatar {
    @apply w-12 h-12 bg-green-100 rounded-full flex items-center justify-center;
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

.input-suffix {
    @apply absolute right-3 top-1/2 transform -translate-y-1/2 text-sm text-gray-500 font-medium;
}

.file-upload-container {
    @apply mt-1;
}

.file-upload-area {
    @apply border-2 border-dashed border-gray-300 rounded-lg p-6 text-center cursor-pointer transition-colors hover:border-green-400 hover:bg-green-50;
}

.file-upload-content {
    @apply space-y-2;
}

.file-upload-icon {
    @apply text-3xl text-gray-400 mb-2;
}

.file-upload-text {
    @apply text-sm font-medium text-gray-700;
}

.file-upload-subtext {
    @apply text-xs text-gray-500;
}

.file-preview {
    @apply border border-gray-200 rounded-lg p-4 bg-gray-50;
}

.file-preview-content {
    @apply flex items-center justify-between;
}

.file-preview-image {
    @apply w-16 h-16 bg-white rounded-lg border flex items-center justify-center overflow-hidden;
}

.file-preview-info {
    @apply flex-1 ml-4;
}

.file-name {
    @apply text-sm font-medium text-gray-700;
}

.file-size {
    @apply text-xs text-gray-500;
}

.file-name-preview {
    @apply text-xs text-green-600 font-medium;
}

.file-remove-btn {
    @apply w-8 h-8 rounded-full bg-red-100 text-red-600 flex items-center justify-center hover:bg-red-200 transition-colors;
}

/* Estilos para campos de peso y altura */
.form-input[type="number"] {
    @apply pr-12;
}
</style>