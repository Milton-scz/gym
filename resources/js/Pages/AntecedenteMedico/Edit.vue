<template>
      <plantillamenudir />
    <AppLayout title="Editar Antecedente Médico">
        <Head title="Editar Antecedente Médico" />
        
        <template #header>
            <div class="flex justify-between items-center">
                <div class="flex items-center space-x-3">
                    <div class="header-icon-edit bg-blue-500">
                        <i class="fas fa-file-medical text-white text-lg"></i>
                    </div>
                    <div>
                        <h1 class="page-title">Editar Antecedente Médico</h1>
                        <p class="page-subtitle">Actualiza la información del antecedente médico</p>
                    </div>
                </div>
                
                <div class="flex items-center space-x-3">
                    <Link 
                        :href="route('antecedente-medico.index', cliente.codigo)" 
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
                            <h2 class="card-title-edit">EDITAR ANTECEDENTE MÉDICO</h2>
                        </div>
                        <div class="card-badge-edit">
                            <span class="badge-text-edit">Código: {{ antecedente.codAntecedente }}</span>
                        </div>
                    </div>
                </div>

                <!-- Información del Cliente -->
                <div class="client-info-section">
                    <div class="flex items-center space-x-3 p-4 bg-blue-50 rounded-lg border border-blue-200">
                        <div class="client-avatar">
                            <i class="fas fa-user text-blue-600 text-lg"></i>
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
                    <form @submit.prevent="submit" class="form-edit">
                        <!-- Campo Enfermedad Base -->
                        <div class="form-group">
                            <div class="form-label-container">
                                <div class="form-label-indicator-edit"></div>
                                <label for="enfermedadBase" class="form-label">
                                    Enfermedad Base
                                </label>
                                <span class="required-indicator">*</span>
                            </div>
                            
                            <div class="input-container">
                                <div class="input-icon">
                                    <i class="fas fa-disease text-gray-400 text-sm"></i>
                                </div>
                                <input
                                    id="enfermedadBase"
                                    v-model="form.enfermedadBase"
                                    type="text"
                                    class="form-input"
                                    :class="{
                                        'input-error': errors.enfermedadBase || (form.enfermedadBase && !validateEnfermedadBase()),
                                        'input-success': form.enfermedadBase && validateEnfermedadBase() && hasChanges,
                                        'input-warning': form.enfermedadBase && validateEnfermedadBase() && !hasChanges
                                    }"
                                    placeholder="Ej: Diabetes, Hipertensión, Asma..."
                                    required
                                />
                            </div>
                            
                            <div class="form-feedback">
                                <InputError v-if="errors.enfermedadBase" :message="errors.enfermedadBase" class="error-message" />
                                
                                <div v-if="form.enfermedadBase && !validateEnfermedadBase()" class="error-message flex items-center space-x-1">
                                    <i class="fas fa-exclamation-circle text-xs"></i>
                                    <span>Máximo 255 caracteres</span>
                                </div>
                                
                                <div v-if="form.enfermedadBase && validateEnfermedadBase() && hasChanges" class="success-message flex items-center space-x-1">
                                    <i class="fas fa-check-circle text-xs"></i>
                                    <span>Enfermedad base válida - Cambios detectados</span>
                                </div>
                            </div>
                        </div>

                        <!-- Campo Operación/Lesión -->
                        <div class="form-group">
                            <div class="form-label-container">
                                <div class="form-label-indicator-edit"></div>
                                <label for="operacionLesion" class="form-label">
                                    Operación o Lesión
                                </label>
                                <span class="required-indicator">*</span>
                            </div>
                            
                            <div class="input-container">
                                <div class="input-icon">
                                    <i class="fas fa-procedures text-gray-400 text-sm"></i>
                                </div>
                                <input
                                    id="operacionLesion"
                                    v-model="form.operacionLesion"
                                    type="text"
                                    class="form-input"
                                    :class="{
                                        'input-error': errors.operacionLesion || (form.operacionLesion && !validateOperacionLesion()),
                                        'input-success': form.operacionLesion && validateOperacionLesion() && hasChanges,
                                        'input-warning': form.operacionLesion && validateOperacionLesion() && !hasChanges
                                    }"
                                    placeholder="Ej: Apendicectomía, Fractura de brazo..."
                                    required
                                />
                            </div>
                            
                            <div class="form-feedback">
                                <InputError v-if="errors.operacionLesion" :message="errors.operacionLesion" class="error-message" />
                                
                                <div v-if="form.operacionLesion && !validateOperacionLesion()" class="error-message flex items-center space-x-1">
                                    <i class="fas fa-exclamation-circle text-xs"></i>
                                    <span>Máximo 255 caracteres</span>
                                </div>
                                
                                <div v-if="form.operacionLesion && validateOperacionLesion() && hasChanges" class="success-message flex items-center space-x-1">
                                    <i class="fas fa-check-circle text-xs"></i>
                                    <span>Operación/lesión válida - Cambios detectados</span>
                                </div>
                            </div>
                        </div>

                        <!-- Campo Fecha de Registro -->
                        <div class="form-group">
                            <div class="form-label-container">
                                <div class="form-label-indicator-edit"></div>
                                <label for="fechaRegistro" class="form-label">
                                    Fecha de Registro
                                </label>
                                <span class="required-indicator">*</span>
                            </div>
                            
                            <div class="input-container">
                                <div class="input-icon">
                                    <i class="fas fa-calendar text-gray-400 text-sm"></i>
                                </div>
                                <input
                                    id="fechaRegistro"
                                    v-model="form.fechaRegistro"
                                    type="date"
                                    class="form-input"
                                    :class="{
                                        'input-error': errors.fechaRegistro || (form.fechaRegistro && !validateFechaRegistro()),
                                        'input-success': form.fechaRegistro && validateFechaRegistro() && hasChanges,
                                        'input-warning': form.fechaRegistro && validateFechaRegistro() && !hasChanges
                                    }"
                                    required
                                />
                            </div>
                            
                            <div class="form-feedback">
                                <InputError v-if="errors.fechaRegistro" :message="errors.fechaRegistro" class="error-message" />
                                
                                <div v-if="form.fechaRegistro && validateFechaRegistro() && hasChanges" class="success-message flex items-center space-x-1">
                                    <i class="fas fa-check-circle text-xs"></i>
                                    <span>Fecha válida - Cambios detectados</span>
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
                                            <span>La fecha debe ser la del diagnóstico o evento médico</span>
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
                                <span>Editando antecedente: {{ antecedente.codAntecedente }}</span>
                            </div>
                            
                            <div class="action-buttons">
                                <Link 
                                    :href="route('antecedente-medico.index', cliente.codigo)" 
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
                                        Actualizar Antecedente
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
import plantillamenudir from '@/Layouts/plantillamenudir.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import { ref, computed, onMounted } from 'vue';

const props = defineProps({
    antecedente: Object,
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
    enfermedadBase: props.antecedente?.enfermedadBase || '',
    operacionLesion: props.antecedente?.operacionLesion || '',
    fechaRegistro: formatDateForInput(props.antecedente?.fechaRegistro) || '',
});

const isProcessing = ref(false);

// Validaciones en tiempo real
const validateEnfermedadBase = () => form.enfermedadBase.trim().length > 0 && form.enfermedadBase.trim().length <= 255;
const validateOperacionLesion = () => form.operacionLesion.trim().length > 0 && form.operacionLesion.trim().length <= 255;
const validateFechaRegistro = () => {
    const fecha = new Date(form.fechaRegistro);
    const hoy = new Date();
    hoy.setHours(0, 0, 0, 0);
    return fecha <= hoy;
};

// Verificar cambios en el formulario
const hasChanges = computed(() => {
    return form.enfermedadBase !== props.antecedente.enfermedadBase || 
           form.operacionLesion !== props.antecedente.operacionLesion ||
           form.fechaRegistro !== formatDateForInput(props.antecedente.fechaRegistro);
});

const isFormValid = () => {
    return validateEnfermedadBase() && 
           validateOperacionLesion() &&
           validateFechaRegistro();
};

const submit = () => {
    const formData = new FormData();
    formData.append('enfermedadBase', form.enfermedadBase);
    formData.append('operacionLesion', form.operacionLesion);
    formData.append('fechaRegistro', form.fechaRegistro);
    formData.append('_method', 'PUT');

    isProcessing.value = true;

    axios.post(route('antecedente-medico.update', [props.cliente.codigo, props.antecedente.codAntecedente]), formData, {
        headers: {
            'Content-Type': 'multipart/form-data'
        }
    })
    .then(response => {
        router.visit(route('antecedente-medico.index', props.cliente.codigo), {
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
    // Inicializar el formulario con los datos del antecedente
    form.enfermedadBase = props.antecedente.enfermedadBase;
    form.operacionLesion = props.antecedente.operacionLesion;
    form.fechaRegistro = formatDateForInput(props.antecedente.fechaRegistro);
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
</style>