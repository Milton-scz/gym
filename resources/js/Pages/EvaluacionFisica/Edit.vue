<template>
    <plantillamenudir />
    <AppLayout title="Editar Evaluación Física">
        <Head title="Editar Evaluación Física" />
        
        <template #header>
            <div class="flex justify-between items-center">
                <div class="flex items-center space-x-3">
                    <div class="header-icon-edit bg-green-500">
                        <i class="fas fa-heartbeat text-white text-lg"></i>
                    </div>
                    <div>
                        <h1 class="page-title">Editar Evaluación Física</h1>
                        <p class="page-subtitle">Actualiza la información de la evaluación física</p>
                    </div>
                </div>
                
                <div class="flex items-center space-x-3">
                    <Link 
                        :href="route('evaluacion-fisica.index', cliente.codigo)" 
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
                            <h2 class="card-title-edit">EDITAR EVALUACIÓN FÍSICA</h2>
                        </div>
                        <div class="card-badge-edit">
                            <span class="badge-text-edit">Código: {{ evaluacion.codEvaluacion }}</span>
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
                    <form @submit.prevent="submit" class="form-edit" enctype="multipart/form-data">
                        <!-- Primera fila: Peso y Altura -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <!-- Campo Peso -->
                            <div class="form-group">
                                <div class="form-label-container">
                                    <div class="form-label-indicator-edit"></div>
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
                                            'input-error': errors.peso || (form.peso && !validatePeso()),
                                            'input-success': form.peso && validatePeso() && hasChanges,
                                            'input-warning': form.peso && validatePeso() && !hasChanges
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
                                    
                                    <div v-if="form.peso && !validatePeso()" class="error-message flex items-center space-x-1">
                                        <i class="fas fa-exclamation-circle text-xs"></i>
                                        <span>Peso debe estar entre 0 y 999.99 kg</span>
                                    </div>
                                    
                                    <div v-if="form.peso && validatePeso() && hasChanges" class="success-message flex items-center space-x-1">
                                        <i class="fas fa-check-circle text-xs"></i>
                                        <span>Peso válido: {{ form.peso }} kg - Cambios detectados</span>
                                    </div>
                                </div>
                            </div>

                            <!-- Campo Altura -->
                            <div class="form-group">
                                <div class="form-label-container">
                                    <div class="form-label-indicator-edit"></div>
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
                                            'input-error': errors.altura || (form.altura && !validateAltura()),
                                            'input-success': form.altura && validateAltura() && hasChanges,
                                            'input-warning': form.altura && validateAltura() && !hasChanges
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
                                    
                                    <div v-if="form.altura && !validateAltura()" class="error-message flex items-center space-x-1">
                                        <i class="fas fa-exclamation-circle text-xs"></i>
                                        <span>Altura debe estar entre 0 y 3.00 m</span>
                                    </div>
                                    
                                    <div v-if="form.altura && validateAltura() && hasChanges" class="success-message flex items-center space-x-1">
                                        <i class="fas fa-check-circle text-xs"></i>
                                        <span>Altura válida: {{ form.altura }} m - Cambios detectados</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Campo Fecha de Evaluación -->
                        <div class="form-group">
                            <div class="form-label-container">
                                <div class="form-label-indicator-edit"></div>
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
                                        'input-error': errors.fechaEvaluacion || (form.fechaEvaluacion && !validateFechaEvaluacion()),
                                        'input-success': form.fechaEvaluacion && validateFechaEvaluacion() && hasChanges,
                                        'input-warning': form.fechaEvaluacion && validateFechaEvaluacion() && !hasChanges
                                    }"
                                    required
                                />
                            </div>
                            
                            <div class="form-feedback">
                                <InputError v-if="errors.fechaEvaluacion" :message="errors.fechaEvaluacion" class="error-message" />
                                
                                <div v-if="form.fechaEvaluacion && validateFechaEvaluacion() && hasChanges" class="success-message flex items-center space-x-1">
                                    <i class="fas fa-check-circle text-xs"></i>
                                    <span>Fecha válida - Cambios detectados</span>
                                </div>
                            </div>
                        </div>

                        <!-- Campo Observaciones -->
                        <div class="form-group">
                            <div class="form-label-container">
                                <div class="form-label-indicator-edit"></div>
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
                                        'input-error': errors.observacion || (form.observacion && !validateObservacion()),
                                        'input-success': form.observacion && validateObservacion() && hasChanges,
                                        'input-warning': form.observacion && validateObservacion() && !hasChanges
                                    }"
                                    placeholder="Describa las observaciones de la evaluación física, progreso, recomendaciones..."
                                    maxlength="500"
                                    required
                                ></textarea>
                            </div>
                            
                            <div class="textarea-footer">
                                <div class="textarea-feedback">
                                    <InputError v-if="errors.observacion" :message="errors.observacion" class="error-message" />
                                    
                                    <div v-if="form.observacion && !validateObservacion()" class="error-message flex items-center space-x-1">
                                        <i class="fas fa-exclamation-circle text-xs"></i>
                                        <span>Máximo 500 caracteres</span>
                                    </div>
                                    
                                    <div v-if="form.observacion && validateObservacion() && hasChanges" class="success-message flex items-center space-x-1">
                                        <i class="fas fa-check-circle text-xs"></i>
                                        <span>Observaciones válidas - Cambios detectados</span>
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
                                <div class="form-label-indicator-edit"></div>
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
                                    @change="handleFileChange"
                                />
                                
                                <!-- Mostrar imagen actual si existe -->
                                <div v-if="!form.fotoProgreso && evaluacion.fotoProgreso" class="current-image-section mb-4">
                                    <h4 class="text-sm font-medium text-gray-700 mb-3">
                                        <i class="fas fa-image mr-1 text-green-500"></i>
                                        Foto Actual:
                                    </h4>
                                    <div class="file-preview">
                                        <div class="file-preview-content">
                                            <div class="file-preview-image-large">
                                                <img 
                                                    :src="getImageUrl(evaluacion.fotoProgreso)" 
                                                    alt="Foto actual de progreso"
                                                    class="w-32 h-32 object-cover rounded-lg border-2 border-green-300"
                                                    @error="handleImageError"
                                                />
                                            </div>
                                            <div class="file-preview-info">
                                                <p class="file-name font-medium">Foto actual guardada</p>
                                                <p class="file-name-preview text-sm text-green-600 font-medium mt-1">
                                                    {{ getFileName(evaluacion.fotoProgreso) }}
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Área para subir nueva imagen -->
                                <div v-if="!form.fotoProgreso" 
                                     class="file-upload-area"
                                     @click="$refs.fileInput.click()">
                                    <div class="file-upload-content">
                                        <i class="fas fa-camera file-upload-icon"></i>
                                        <p class="file-upload-text">
                                            {{ evaluacion.fotoProgreso ? 'Haz clic para cambiar la foto' : 'Haz clic para subir una foto de progreso' }}
                                        </p>
                                        <p class="file-upload-subtext">JPEG, PNG, GIF, WEBP (Max. 5MB)</p>
                                    </div>
                                </div>
                                
                                <!-- Mostrar nueva imagen seleccionada -->
                                <div v-if="form.fotoProgreso" class="file-preview">
                                    <div class="file-preview-content">
                                        <div class="file-preview-image-large">
                                            <img 
                                                :src="imagePreview" 
                                                alt="Nueva foto de progreso"
                                                class="w-32 h-32 object-cover rounded-lg border-2 border-blue-300"
                                            />
                                        </div>
                                        <div class="file-preview-info">
                                            <p class="file-name font-medium">{{ form.fotoProgreso.name }}</p>
                                            <p class="file-size text-sm text-gray-600 mt-1">
                                                {{ (form.fotoProgreso.size / 1024 / 1024).toFixed(2) }} MB
                                            </p>
                                            <p class="file-name-preview text-sm text-blue-600 font-medium mt-2">
                                                Se guardará como: {{ generateFileName() }}
                                            </p>
                                        </div>
                                        <div class="flex space-x-2">
                                            <button 
                                                type="button" 
                                                @click="$refs.fileInput.click()"
                                                class="file-change-btn"
                                                title="Cambiar imagen"
                                            >
                                                <i class="fas fa-sync-alt"></i>
                                            </button>
                                            <button 
                                                type="button" 
                                                @click="removeFile"
                                                class="file-remove-btn"
                                                title="Eliminar imagen seleccionada"
                                            >
                                                <i class="fas fa-times"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="form-feedback mt-2">
                                <p class="help-text text-sm text-gray-600" v-if="!form.fotoProgreso && evaluacion.fotoProgreso">
                                    <i class="fas fa-info-circle mr-1"></i>
                                    La foto actual se mantendrá si no seleccionas una nueva
                                </p>
                                <p class="help-text text-sm text-gray-600" v-if="!evaluacion.fotoProgreso && !form.fotoProgreso">
                                    <i class="fas fa-info-circle mr-1"></i>
                                    No hay foto de progreso guardada actualmente
                                </p>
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
                                            <span>La nueva foto reemplazará la anterior</span>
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
                                <span>Editando evaluación: {{ evaluacion.codEvaluacion }}</span>
                            </div>
                            
                            <div class="action-buttons">
                                <Link 
                                    :href="route('evaluacion-fisica.index', cliente.codigo)" 
                                    class="btn-secondary"
                                >
                                    <i class="fas fa-times text-xs"></i>
                                    Cancelar
                                </Link>
                                
                                <PrimaryButton 
                                    type="submit"
                                    class="btn-primary-edit"
                                    :class="{
                                        'btn-disabled': !isFormValid() || isProcessing
                                    }"
                                    :disabled="!isFormValid() || isProcessing"
                                >
                                    <i class="fas fa-save text-xs"></i>
                                    <span v-if="isProcessing">
                                        <span class="animate-pulse">Actualizando...</span>
                                    </span>
                                    <span v-else>
                                        Actualizar Evaluación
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

<script setup>
import { Head, Link, useForm, router } from '@inertiajs/vue3';
import InputError from '@/Components/InputError.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import plantillamenudir from '@/Layouts/plantillamenudir.vue';
import { ref, computed, onMounted } from 'vue';

const props = defineProps({
    evaluacion: Object,
    cliente: Object,
    errors: Object
});

// Función para formatear fecha a YYYY-MM-DD
const formatDateForInput = (dateString) => {
    if (!dateString) return '';
    const date = new Date(dateString);
    return date.toISOString().split('T')[0];
};

const form = useForm({
    peso: props.evaluacion?.peso || '',
    altura: props.evaluacion?.altura || '',
    observacion: props.evaluacion?.observacion || '',
    fechaEvaluacion: formatDateForInput(props.evaluacion?.fechaEvaluacion) || '',
    fotoProgreso: null,
});

// Referencia para el input de archivo
const fileInput = ref(null);
const imagePreview = ref(null);
const isProcessing = ref(false);

// Función para construir la URL correcta de la imagen
const getImageUrl = (imagePath) => {
    if (!imagePath) return '';
    
    // Si la ruta ya es una URL completa, retornarla
    if (imagePath.startsWith('http')) {
        return imagePath;
    }
    
    // Si la ruta ya incluye 'storage/', construir la URL completa
    if (imagePath.includes('storage/')) {
        return `/${imagePath}`;
    }
    
    // Si es solo el nombre del archivo o ruta relativa, construir la ruta completa
    return `/storage/${imagePath}`;
};

// Función para obtener el nombre del archivo
const getFileName = (imagePath) => {
    if (!imagePath) return '';
    return imagePath.split('/').pop();
};

// Generar nombre de archivo para la nueva imagen
const generateFileName = () => {
    if (!form.fotoProgreso) return '';
    
    const usuario = `${props.cliente.nombre}_${props.cliente.apellidoPaterno}`.replace(/\s+/g, '_');
    const fecha = form.fechaEvaluacion.replace(/-/g, '');
    const extension = form.fotoProgreso.name.split('.').pop().toLowerCase();
    return `${usuario}_${fecha}_EV${props.evaluacion.codEvaluacion}.${extension}`;
};

// Manejar errores de carga de imagen
const handleImageError = (event) => {
    console.warn('Error cargando imagen:', event.target.src);
    event.target.style.display = 'none';
    const parent = event.target.parentElement;
    parent.innerHTML = '<i class="fas fa-image text-gray-400 text-3xl"></i>';
};

// Validaciones en tiempo real
const validatePeso = () => {
    const peso = parseFloat(form.peso);
    return !isNaN(peso) && peso >= 0 && peso <= 999.99;
};
const validateAltura = () => {
    const altura = parseFloat(form.altura);
    return !isNaN(altura) && altura >= 0 && altura <= 3.00;
};
const validateObservacion = () => form.observacion.trim().length > 0 && form.observacion.length <= 500;
const validateFechaEvaluacion = () => {
    const fecha = new Date(form.fechaEvaluacion);
    const hoy = new Date();
    hoy.setHours(0, 0, 0, 0);
    return fecha <= hoy;
};

// Verificar cambios en el formulario
const hasChanges = computed(() => {
    return parseFloat(form.peso) !== parseFloat(props.evaluacion.peso) ||
           parseFloat(form.altura) !== parseFloat(props.evaluacion.altura) ||
           form.observacion !== props.evaluacion.observacion ||
           form.fechaEvaluacion !== formatDateForInput(props.evaluacion.fechaEvaluacion) ||
           form.fotoProgreso !== null;
});

const isFormValid = () => {
    return validatePeso() && 
           validateAltura() && 
           validateObservacion() &&
           validateFechaEvaluacion();
};

// Manejar selección de archivo
const handleFileChange = (e) => {
    const file = e.target.files[0];
    if (file) {
        // Validar tipo de archivo
        const validTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp'];
        if (!validTypes.includes(file.type)) {
            alert('Solo se permiten archivos de imagen (JPEG, PNG, GIF, WEBP)');
            e.target.value = '';
            return;
        }
        
        // Validar tamaño máximo (5MB)
        if (file.size > 5 * 1024 * 1024) {
            alert('La imagen no puede ser mayor a 5MB');
            e.target.value = '';
            return;
        }
        
        form.fotoProgreso = file;
        
        // Crear preview de la nueva imagen
        const reader = new FileReader();
        reader.onload = (e) => {
            imagePreview.value = e.target.result;
        };
        reader.readAsDataURL(file);
    }
};

// Remover imagen seleccionada
const removeFile = () => {
    form.fotoProgreso = null;
    imagePreview.value = null;
    if (fileInput.value) {
        fileInput.value.value = '';
    }
};

const submit = () => {
    const formData = new FormData();
    formData.append('peso', form.peso);
    formData.append('altura', form.altura);
    formData.append('observacion', form.observacion);
    formData.append('fechaEvaluacion', form.fechaEvaluacion);
    
    if (form.fotoProgreso) {
        formData.append('fotoProgreso', form.fotoProgreso);
    }
    
    formData.append('_method', 'PUT');

    isProcessing.value = true;

    axios.post(route('evaluacion-fisica.update', [props.cliente.codigo, props.evaluacion.codEvaluacion]), formData, {
        headers: {
            'Content-Type': 'multipart/form-data'
        }
    })
    .then(response => {
        router.visit(route('evaluacion-fisica.index', props.cliente.codigo), {
            preserveScroll: true,
            preserveState: true,
            onSuccess: () => {
                form.reset();
            }
        });
    })
    .catch(error => {
        console.error('Error al actualizar:', error);
        if (error.response && error.response.data.errors) {
            form.setErrors(error.response.data.errors);
        }
    })
    .finally(() => {
        isProcessing.value = false;
    });
};

onMounted(() => {
    // Inicializar el formulario con los datos de la evaluación
    form.peso = props.evaluacion.peso;
    form.altura = props.evaluacion.altura;
    form.observacion = props.evaluacion.observacion;
    form.fechaEvaluacion = formatDateForInput(props.evaluacion.fechaEvaluacion);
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

.file-change-btn {
    @apply w-8 h-8 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center hover:bg-blue-200 transition-colors;
}

.file-remove-btn {
    @apply w-8 h-8 rounded-full bg-red-100 text-red-600 flex items-center justify-center hover:bg-red-200 transition-colors;
}

.file-preview-image-large {
    @apply w-32 h-32 bg-white rounded-lg border flex items-center justify-center overflow-hidden;
}

.file-preview-image-large img {
    @apply w-full h-full object-cover;
}

.current-image-section {
    @apply bg-green-50 p-4 rounded-lg border border-green-200;
}

.file-name-preview {
    @apply text-sm font-medium;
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

.file-preview-info {
    @apply flex-1 ml-4;
}

.file-name {
    @apply text-sm font-medium text-gray-700;
}

.file-size {
    @apply text-xs text-gray-500;
}
</style>