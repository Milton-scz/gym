<template>
      <plantillamenudir />
    <AppLayout title="Crear Horario">
        <Head title="Crear Horario" />
        
        <template #header>
            <div class="flex justify-between items-center">
                <div class="flex items-center space-x-3">
                    <div class="header-icon bg-blue-500">
                        <i class="fas fa-calendar-plus text-white text-lg"></i>
                    </div>
                    <div>
                        <h1 class="page-title">Crear Horario</h1>
                        <p class="page-subtitle">Registrar nuevo horario para {{ servicio.nombre }}</p>
                    </div>
                </div>
                
                <Link 
                    :href="route('calendario.index', servicio.codServicio)" 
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
                            <h2 class="card-title-create">Información del Horario</h2>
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
                                    <i class="fas fa-hashtag text-gray-500 text-xs"></i>
                                    Código: #{{ servicio.codServicio }}
                                </span>
                                <span class="client-detail-item">
                                    <i class="fas fa-info-circle text-gray-500 text-xs"></i>
                                    {{ servicio.descripcion || 'Sin descripción' }}
                                </span>
                                <span class="client-detail-item">
                                    <i class="fas fa-circle text-gray-500 text-xs"></i>
                                    <span :class="servicio.estado ? 'text-green-600' : 'text-red-600'">
                                        {{ servicio.estado ? 'ACTIVO' : 'INACTIVO' }}
                                    </span>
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
                    <form @submit.prevent="submit" class="form-create">
                        <!-- Campo Día de la Semana -->
                        <div class="form-group">
                            <div class="form-label-container">
                                <div class="form-label-indicator"></div>
                                <label for="diaSemana" class="form-label">
                                    Día de la Semana
                                </label>
                                <span class="required-indicator">*</span>
                            </div>
                            
                            <div class="input-container">
                                <div class="input-icon">
                                    <i class="fas fa-calendar-day text-gray-400 text-sm"></i>
                                </div>
                                <select
                                    id="diaSemana"
                                    v-model="form.diaSemana"
                                    class="form-input"
                                    :class="{
                                        'input-error': errors.diaSemana,
                                        'input-success': form.diaSemana && !errors.diaSemana
                                    }"
                                    required
                                >
                                    <option value="" disabled selected>Seleccione un día</option>
                                    <option value="Lunes">Lunes</option>
                                    <option value="Martes">Martes</option>
                                    <option value="Miércoles">Miércoles</option>
                                    <option value="Jueves">Jueves</option>
                                    <option value="Viernes">Viernes</option>
                                    <option value="Sábado">Sábado</option>
                                    <option value="Domingo">Domingo</option>
                                </select>
                            </div>
                            
                            <div class="form-feedback">
                                <InputError v-if="errors.diaSemana" :message="errors.diaSemana" class="error-message" />
                                
                                <div v-if="form.diaSemana && !errors.diaSemana" class="success-message flex items-center space-x-1">
                                    <i class="fas fa-check-circle text-xs"></i>
                                    <span>Día seleccionado</span>
                                </div>
                            </div>
                        </div>

                        <!-- Campo Hora de Inicio -->
                        <div class="form-group">
                            <div class="form-label-container">
                                <div class="form-label-indicator"></div>
                                <label for="horaInicio" class="form-label">
                                    Hora de Inicio
                                </label>
                                <span class="required-indicator">*</span>
                            </div>
                            
                            <div class="input-container">
                                <div class="input-icon">
                                    <i class="fas fa-clock text-gray-400 text-sm"></i>
                                </div>
                                <input
                                    id="horaInicio"
                                    v-model="form.horaInicio"
                                    type="time"
                                    class="form-input"
                                    :class="{
                                        'input-error': errors.horaInicio,
                                        'input-success': form.horaInicio && !errors.horaInicio
                                    }"
                                    required
                                />
                            </div>
                            
                            <div class="form-feedback">
                                <InputError v-if="errors.horaInicio" :message="errors.horaInicio" class="error-message" />
                                
                                <div v-if="form.horaInicio && !errors.horaInicio" class="success-message flex items-center space-x-1">
                                    <i class="fas fa-check-circle text-xs"></i>
                                    <span>Hora de inicio válida</span>
                                </div>
                            </div>
                        </div>

                        <!-- Campo Hora de Fin -->
                        <div class="form-group">
                            <div class="form-label-container">
                                <div class="form-label-indicator"></div>
                                <label for="horaFin" class="form-label">
                                    Hora de Fin
                                </label>
                                <span class="required-indicator">*</span>
                            </div>
                            
                            <div class="input-container">
                                <div class="input-icon">
                                    <i class="fas fa-clock text-gray-400 text-sm"></i>
                                </div>
                                <input
                                    id="horaFin"
                                    v-model="form.horaFin"
                                    type="time"
                                    class="form-input"
                                    :class="{
                                        'input-error': errors.horaFin || (form.horaFin && !validateHoraFin),
                                        'input-success': form.horaFin && validateHoraFin
                                    }"
                                    required
                                />
                            </div>
                            
                            <div class="form-feedback">
                                <InputError v-if="errors.horaFin" :message="errors.horaFin" class="error-message" />
                                
                                <div v-if="form.horaFin && !validateHoraFin" class="error-message flex items-center space-x-1">
                                    <i class="fas fa-exclamation-circle text-xs"></i>
                                    <span>La hora de fin debe ser posterior a la hora de inicio</span>
                                </div>
                                
                                <div v-if="form.horaFin && validateHoraFin" class="success-message flex items-center space-x-1">
                                    <i class="fas fa-check-circle text-xs"></i>
                                    <span>Hora de fin válida</span>
                                </div>
                            </div>
                        </div>

                        <!-- Campo Cupo Máximo -->
                        <div class="form-group">
                            <div class="form-label-container">
                                <div class="form-label-indicator"></div>
                                <label for="cupoMaximo" class="form-label">
                                    Cupo Máximo
                                </label>
                                <span class="required-indicator">*</span>
                            </div>
                            
                            <div class="input-container">
                                <div class="input-icon">
                                    <i class="fas fa-users text-gray-400 text-sm"></i>
                                </div>
                                <input
                                    id="cupoMaximo"
                                    v-model="form.cupoMaximo"
                                    type="number"
                                    min="1"
                                    max="100"
                                    class="form-input"
                                    :class="{
                                        'input-error': errors.cupoMaximo || (form.cupoMaximo && !validateCupoMaximo),
                                        'input-success': form.cupoMaximo && validateCupoMaximo
                                    }"
                                    placeholder="Ej: 20"
                                    required
                                />
                            </div>
                            
                            <div class="form-feedback">
                                <InputError v-if="errors.cupoMaximo" :message="errors.cupoMaximo" class="error-message" />
                                
                                <div v-if="form.cupoMaximo && !validateCupoMaximo" class="error-message flex items-center space-x-1">
                                    <i class="fas fa-exclamation-circle text-xs"></i>
                                    <span>El cupo debe ser entre 1 y 100 personas</span>
                                </div>
                                
                                <div v-if="form.cupoMaximo && validateCupoMaximo" class="success-message flex items-center space-x-1">
                                    <i class="fas fa-check-circle text-xs"></i>
                                    <span>Cupo válido</span>
                                </div>
                            </div>
                        </div>

                        <!-- Campo Estado -->
                        <div class="form-group">
                            <div class="form-label-container">
                                <div class="form-label-indicator"></div>
                                <label class="form-label">
                                    Estado del Horario
                                </label>
                            </div>
                            
                            <div class="flex items-center space-x-4 p-3 bg-gray-50 rounded-lg border">
                                <label class="flex items-center space-x-2 cursor-pointer">
                                    <input
                                        v-model="form.estado"
                                        type="radio"
                                        :value="true"
                                        class="radio-input"
                                    />
                                    <span class="radio-label">Activo</span>
                                </label>
                                <label class="flex items-center space-x-2 cursor-pointer">
                                    <input
                                        v-model="form.estado"
                                        type="radio"
                                        :value="false"
                                        class="radio-input"
                                    />
                                    <span class="radio-label">Inactivo</span>
                                </label>
                            </div>
                            
                            <div class="form-feedback">
                                <div class="info-message flex items-center space-x-1">
                                    <i class="fas fa-info-circle text-blue-500 text-xs"></i>
                                    <span>Los horarios inactivos no estarán disponibles para reservas</span>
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
                                            <span>Seleccione el día de la semana en que se impartirá el servicio</span>
                                        </li>
                                        <li class="flex items-center space-x-1">
                                            <i class="fas fa-check info-check"></i>
                                            <span>La hora de fin debe ser posterior a la hora de inicio</span>
                                        </li>
                                        <li class="flex items-center space-x-1">
                                            <i class="fas fa-check info-check"></i>
                                            <span>El cupo máximo define la cantidad máxima de participantes</span>
                                        </li>
                                        <li class="flex items-center space-x-1">
                                            <i class="fas fa-check info-check"></i>
                                            <span>Los horarios inactivos no estarán visibles para los clientes</span>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>

                        <!-- Botones de Acción -->
                        <div class="form-actions">
                            <Link 
                                :href="route('calendario.index', servicio.codServicio)" 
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
                                    Crear Horario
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
    servicio: Object
});

const form = useForm({
    diaSemana: '',
    horaInicio: '',
    horaFin: '',
    cupoMaximo: '',
    estado: true
});

// Validaciones computadas
const validateHoraFin = computed(() => {
    if (!form.horaInicio || !form.horaFin) return false;
    return form.horaFin > form.horaInicio;
});

const validateCupoMaximo = computed(() => {
    const cupo = parseInt(form.cupoMaximo);
    return cupo >= 1 && cupo <= 100;
});

// Validación general del formulario
const isFormValid = computed(() => {
    return form.diaSemana && 
           form.horaInicio && 
           form.horaFin && 
           validateHoraFin.value && 
           validateCupoMaximo.value;
});

const submit = () => {
    form.post(route('calendario.store', props.servicio.codServicio), {
        preserveScroll: true,
        onSuccess: () => {
            form.reset();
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

.radio-input {
    @apply w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 focus:ring-blue-500;
}

.radio-label {
    @apply text-sm font-medium text-gray-700;
}

.info-message {
    @apply text-xs text-blue-600;
}
</style>