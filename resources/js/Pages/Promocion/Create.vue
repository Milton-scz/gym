<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';
import InputError from '@/Components/InputError.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import plantillamenudir from '@/Layouts/plantillamenudir.vue';
import { ref, computed, watch, onMounted } from 'vue';

const props = defineProps({
    errors: Object,
    servicios: Array,
    duraciones: Array,
    descuentos: Array,
    fechaInicioDefault: String
});

const form = useForm({
    nombre: '',
    descripcion: '',
    duracionMeses: '',
    porcentajeDescuento: '',
    servicios: [],
    precioTotal: 0,
    fechaInicio: props.fechaInicioDefault || new Date().toISOString().split('T')[0],
    fechaFin: ''
});

// Estados para los modales
const showModalServicios = ref(false);
const searchServicio = ref('');
const serviciosFiltrados = ref([]);

// Validaciones
const validateNombre = computed(() => {
    return form.nombre && form.nombre.length > 0;
});

const validateDescripcion = computed(() => {
    return form.descripcion && form.descripcion.length > 0;
});

const validateDuracion = computed(() => {
    return form.duracionMeses && form.duracionMeses !== '';
});

const validateDescuento = computed(() => {
    return form.porcentajeDescuento && form.porcentajeDescuento !== '';
});

const validateServicios = computed(() => {
    return form.servicios.length > 0;
});

const validateFechas = computed(() => {
    return form.fechaInicio && form.fechaFin;
});

const isFormValid = computed(() => {
    return validateNombre.value && 
           validateDescripcion.value && 
           validateDuracion.value && 
           validateDescuento.value && 
           validateServicios.value &&
           validateFechas.value;
});

// Calcular precios con descuento
const preciosConDescuento = computed(() => {
    if (!form.porcentajeDescuento) return [];
    
    const factorDescuento = 1 - (form.porcentajeDescuento / 100);
    return form.servicios.map(servicio => ({
        ...servicio,
        precioPromo: servicio.precioMensual * factorDescuento
    }));
});

// Calcular total
const totalPromocion = computed(() => {
    if (!form.porcentajeDescuento) return 0;
    
    const factorDescuento = 1 - (form.porcentajeDescuento / 100);
    const total = form.servicios.reduce((total, servicio) => {
        return total + (servicio.precioMensual * factorDescuento);
    }, 0);
    
    form.precioTotal = total;
    return total;
});

// Calcular total sin descuento (para comparación)
const totalSinDescuento = computed(() => {
    return form.servicios.reduce((total, servicio) => {
        return total + servicio.precioMensual;
    }, 0);
});

// Calcular ahorro total
const ahorroTotal = computed(() => {
    return totalSinDescuento.value - totalPromocion.value;
});

// Función para calcular fecha fin automáticamente - CORREGIDA
const calcularFechaFin = () => {
    if (form.fechaInicio && form.duracionMeses) {
        const fechaInicio = new Date(form.fechaInicio);
        const fechaFin = new Date(fechaInicio);
        
        // Sumar exactamente la cantidad de meses
        fechaFin.setMonth(fechaFin.getMonth() + parseInt(form.duracionMeses));
        
        form.fechaFin = fechaFin.toISOString().split('T')[0];
    } else {
        form.fechaFin = '';
    }
};

// Watch para calcular fecha fin automáticamente
watch([() => form.fechaInicio, () => form.duracionMeses], () => {
    calcularFechaFin();
});

// Filtrar servicios
watch(searchServicio, (newSearch) => {
    if (!newSearch) {
        serviciosFiltrados.value = props.servicios;
    } else {
        serviciosFiltrados.value = props.servicios.filter(servicio =>
            servicio.nombre.toLowerCase().includes(newSearch.toLowerCase()) ||
            servicio.descripcion?.toLowerCase().includes(newSearch.toLowerCase())
        );
    }
});

// Inicializar al montar el componente
onMounted(() => {
    serviciosFiltrados.value = props.servicios;
    calcularFechaFin(); // Calcular fecha fin inicial si hay valores
});

// Modal de Servicios
const abrirModalServicios = () => {
    serviciosFiltrados.value = props.servicios;
    searchServicio.value = '';
    showModalServicios.value = true;
};

const cerrarModalServicios = () => {
    showModalServicios.value = false;
    searchServicio.value = '';
};

const seleccionarServicio = (servicio) => {
    // Verificar si el servicio ya está seleccionado
    const servicioExistente = form.servicios.find(s => s.codServicio === servicio.codServicio);
    
    if (!servicioExistente) {
        form.servicios.push({
            codServicio: servicio.codServicio,
            nombre: servicio.nombre,
            descripcion: servicio.descripcion,
            precioMensual: servicio.precioMensual,
            precioMensualFormateado: servicio.precioMensualFormateado
        });
    }
    
    searchServicio.value = '';
};

// Funciones para servicios
const removerServicio = (index) => {
    form.servicios.splice(index, 1);
};

// Formatear moneda
const formatCurrency = (amount) => {
    return `Bs. ${parseFloat(amount).toFixed(2)}`;
};

// Formatear porcentaje
const formatPercentage = (percentage) => {
    return `${percentage}%`;
};

// Formatear fecha - CORREGIDA para mostrar exactamente lo que está en el formulario
const formatDate = (dateString) => {
    if (!dateString) return '-';
    // Usar directamente el string de fecha sin conversiones que puedan cambiar el día
    const [year, month, day] = dateString.split('-');
    return `${day}/${month}/${year}`;
};

// Obtener la fecha actual en formato YYYY-MM-DD para el mínimo del datepicker
const getTodayDate = () => {
    return new Date().toISOString().split('T')[0];
};

const submit = () => {
    form.post(route('promocion.store'), {
        preserveScroll: true,
        onSuccess: () => {
            form.reset();
            form.servicios = [];
            form.precioTotal = 0;
            form.fechaInicio = props.fechaInicioDefault || new Date().toISOString().split('T')[0];
            form.fechaFin = '';
        }
    });
};
</script>

<template>
    <plantillamenudir />
    <AppLayout title="Crear Promoción">
        <Head title="Crear Nueva Promoción" />
        
        <template #header>
            <div class="flex justify-between items-center">
                <div class="flex items-center space-x-3">
                    <div class="header-icon bg-orange-500">
                        <i class="fas fa-tag text-white text-lg"></i>
                    </div>
                    <div>
                        <h1 class="page-title">Crear Nueva Promoción</h1>
                        <p class="page-subtitle">Crea una nueva promoción con servicios en descuento</p>
                    </div>
                </div>
                
                <Link 
                    :href="route('promocion.index')" 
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
                <div class="card-header-create bg-orange-600">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-2">
                            <i class="fas fa-tag text-white text-sm"></i>
                            <h2 class="card-title-create">Información de la Promoción</h2>
                        </div>
                        <div class="card-badge">
                            <span class="badge-text">Nueva Promoción</span>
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
                        <!-- Primera fila: Nombre y Duración -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <!-- Campo Nombre -->
                            <div class="form-group">
                                <div class="form-label-container">
                                    <div class="form-label-indicator"></div>
                                    <label for="nombre" class="form-label">
                                        Nombre de la Promoción
                                    </label>
                                    <span class="required-indicator">*</span>
                                </div>
                                
                                <div class="input-container">
                                    <div class="input-icon">
                                        <i class="fas fa-tag text-gray-400 text-sm"></i>
                                    </div>
                                    <input
                                        id="nombre"
                                        v-model="form.nombre"
                                        type="text"
                                        class="form-input"
                                        :class="{
                                            'input-error': errors.nombre,
                                            'input-success': form.nombre && validateNombre && !errors.nombre
                                        }"
                                        placeholder="Ej: Promoción Premium, Oferta Especial..."
                                        required
                                    />
                                </div>
                                
                                <div class="form-feedback">
                                    <InputError v-if="errors.nombre" :message="errors.nombre" class="error-message" />
                                    
                                    <div v-if="form.nombre && validateNombre && !errors.nombre" class="success-message flex items-center space-x-1">
                                        <i class="fas fa-check-circle text-xs"></i>
                                        <span>Nombre válido</span>
                                    </div>
                                </div>
                            </div>

                            <!-- Campo Duración -->
                            <div class="form-group">
                                <div class="form-label-container">
                                    <div class="form-label-indicator"></div>
                                    <label for="duracionMeses" class="form-label">
                                        Duración (meses)
                                    </label>
                                    <span class="required-indicator">*</span>
                                </div>
                                
                                <div class="input-container">
                                    <div class="input-icon">
                                        <i class="fas fa-clock text-gray-400 text-sm"></i>
                                    </div>
                                    <select
                                        id="duracionMeses"
                                        v-model="form.duracionMeses"
                                        class="form-input"
                                        :class="{
                                            'input-error': errors.duracionMeses,
                                            'input-success': form.duracionMeses && validateDuracion && !errors.duracionMeses
                                        }"
                                        required
                                    >
                                        <option value="">Seleccione duración</option>
                                        <option 
                                            v-for="duracion in duraciones" 
                                            :key="duracion.value" 
                                            :value="duracion.value"
                                        >
                                            {{ duracion.label }}
                                        </option>
                                    </select>
                                </div>
                                
                                <div class="form-feedback">
                                    <InputError v-if="errors.duracionMeses" :message="errors.duracionMeses" class="error-message" />
                                    
                                    <div v-if="form.duracionMeses && validateDuracion && !errors.duracionMeses" class="success-message flex items-center space-x-1">
                                        <i class="fas fa-check-circle text-xs"></i>
                                        <span>Duración seleccionada</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Segunda fila: Fechas -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <!-- Campo Fecha Inicio -->
                            <div class="form-group">
                                <div class="form-label-container">
                                    <div class="form-label-indicator"></div>
                                    <label for="fechaInicio" class="form-label">
                                        Fecha de Inicio
                                    </label>
                                    <span class="required-indicator">*</span>
                                </div>
                                
                                <div class="input-container">
                                    <div class="input-icon">
                                        <i class="fas fa-calendar-alt text-gray-400 text-sm"></i>
                                    </div>
                                    <input
                                        id="fechaInicio"
                                        v-model="form.fechaInicio"
                                        type="date"
                                        :min="getTodayDate()"
                                        class="form-input"
                                        :class="{
                                            'input-error': errors.fechaInicio,
                                            'input-success': form.fechaInicio && !errors.fechaInicio
                                        }"
                                        required
                                    />
                                </div>
                                
                                <div class="form-feedback">
                                    <InputError v-if="errors.fechaInicio" :message="errors.fechaInicio" class="error-message" />
                                    
                                    <div v-if="form.fechaInicio && !errors.fechaInicio" class="success-message flex items-center space-x-1">
                                        <i class="fas fa-check-circle text-xs"></i>
                                        <span>Fecha de inicio válida</span>
                                    </div>
                                </div>
                            </div>

                            <!-- Campo Fecha Fin (calculada automáticamente) -->
                            <div class="form-group">
                                <div class="form-label-container">
                                    <div class="form-label-indicator"></div>
                                    <label for="fechaFin" class="form-label">
                                        Fecha de Fin (automática)
                                    </label>
                                    <span class="required-indicator">*</span>
                                </div>
                                
                                <div class="input-container">
                                    <div class="input-icon">
                                        <i class="fas fa-calendar-check text-gray-400 text-sm"></i>
                                    </div>
                                    <input
                                        id="fechaFin"
                                        v-model="form.fechaFin"
                                        type="date"
                                        class="form-input bg-gray-50"
                                        :class="{
                                            'input-error': errors.fechaFin,
                                            'input-success': form.fechaFin && !errors.fechaFin
                                        }"
                                        readonly
                                        required
                                    />
                                </div>
                                
                                <div class="form-feedback">
                                    <InputError v-if="errors.fechaFin" :message="errors.fechaFin" class="error-message" />
                                    
                                    <div v-if="form.fechaFin && !errors.fechaFin" class="success-message flex items-center space-x-1">
                                        <i class="fas fa-calculator text-xs"></i>
                                        <span>Calculada automáticamente</span>
                                    </div>
                                    
                                    <div v-else-if="!form.fechaFin && form.fechaInicio && form.duracionMeses" class="info-message flex items-center space-x-1">
                                        <i class="fas fa-info-circle text-xs"></i>
                                        <span>Seleccione duración para calcular fecha fin</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Información de Fechas Calculadas - CORREGIDA -->
                        <div v-if="form.fechaInicio && form.fechaFin" class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-4">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center space-x-3">
                                    <i class="fas fa-info-circle text-blue-500"></i>
                                    <div>
                                        <h4 class="text-sm font-medium text-blue-800">Período de Vigencia Calculado</h4>
                                        <p class="text-sm text-blue-700 font-semibold">
                                            Desde: {{ formatDate(form.fechaInicio) }} 
                                            → Hasta: {{ formatDate(form.fechaFin) }}
                                        </p>
                                        <p class="text-xs text-blue-600 mt-1">
                                            <i class="fas fa-calendar-check"></i>
                                            Duración: {{ form.duracionMeses }} mes{{ form.duracionMeses != 1 ? 'es' : '' }} exactos
                                        </p>
                                        <p class="text-xs text-blue-500 mt-1">
                                            <i class="fas fa-lightbulb"></i>
                                            La fecha fin se calcula sumando {{ form.duracionMeses }} mes{{ form.duracionMeses != 1 ? 'es' : '' }} a la fecha de inicio
                                        </p>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <span class="text-xs bg-blue-100 text-blue-800 px-2 py-1 rounded-full font-medium">
                                        {{ form.duracionMeses }} mes{{ form.duracionMeses != 1 ? 'es' : '' }}
                                    </span>
                                </div>
                            </div>
                        </div>

                        <!-- Tercera fila: Descripción y Descuento -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <!-- Campo Descripción -->
                            <div class="form-group">
                                <div class="form-label-container">
                                    <div class="form-label-indicator"></div>
                                    <label for="descripcion" class="form-label">
                                        Descripción
                                    </label>
                                    <span class="required-indicator">*</span>
                                </div>
                                
                                <div class="input-container">
                                    <div class="input-icon">
                                        <i class="fas fa-align-left text-gray-400 text-sm"></i>
                                    </div>
                                    <textarea
                                        id="descripcion"
                                        v-model="form.descripcion"
                                        rows="3"
                                        class="form-input resize-none"
                                        :class="{
                                            'input-error': errors.descripcion,
                                            'input-success': form.descripcion && validateDescripcion && !errors.descripcion
                                        }"
                                        placeholder="Describe los beneficios de esta promoción..."
                                        required
                                    ></textarea>
                                </div>
                                
                                <div class="form-feedback">
                                    <InputError v-if="errors.descripcion" :message="errors.descripcion" class="error-message" />
                                    
                                    <div v-if="form.descripcion && validateDescripcion && !errors.descripcion" class="success-message flex items-center space-x-1">
                                        <i class="fas fa-check-circle text-xs"></i>
                                        <span>Descripción válida</span>
                                    </div>
                                </div>
                            </div>

                            <!-- Campo Descuento -->
                            <div class="form-group">
                                <div class="form-label-container">
                                    <div class="form-label-indicator"></div>
                                    <label for="porcentajeDescuento" class="form-label">
                                        Porcentaje de Descuento
                                    </label>
                                    <span class="required-indicator">*</span>
                                </div>
                                
                                <div class="input-container">
                                    <div class="input-icon">
                                        <i class="fas fa-percentage text-gray-400 text-sm"></i>
                                    </div>
                                    <select
                                        id="porcentajeDescuento"
                                        v-model="form.porcentajeDescuento"
                                        class="form-input"
                                        :class="{
                                            'input-error': errors.porcentajeDescuento,
                                            'input-success': form.porcentajeDescuento && validateDescuento && !errors.porcentajeDescuento
                                        }"
                                        required
                                    >
                                        <option value="">Seleccione descuento</option>
                                        <option 
                                            v-for="descuento in descuentos" 
                                            :key="descuento.value" 
                                            :value="descuento.value"
                                        >
                                            {{ descuento.label }}
                                        </option>
                                    </select>
                                </div>
                                
                                <div class="form-feedback">
                                    <InputError v-if="errors.porcentajeDescuento" :message="errors.porcentajeDescuento" class="error-message" />
                                    
                                    <div v-if="form.porcentajeDescuento && validateDescuento && !errors.porcentajeDescuento" class="success-message flex items-center space-x-1">
                                        <i class="fas fa-check-circle text-xs"></i>
                                        <span>Descuento seleccionado</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Sección de Servicios -->
                        <div class="form-group">
                            <div class="form-label-container">
                                <div class="form-label-indicator"></div>
                                <label class="form-label">
                                    Servicios de la Promoción
                                </label>
                                <span class="required-indicator">*</span>
                            </div>

                            <!-- Botón para buscar servicios -->
                            <div class="mb-4">
                                <button
                                    type="button"
                                    @click="abrirModalServicios"
                                    class="btn-primary"
                                >
                                    <i class="fas fa-search text-xs"></i>
                                    Buscar Servicios
                                </button>
                                <span class="ml-3 text-sm text-gray-600">
                                    {{ form.servicios.length }} servicio{{ form.servicios.length !== 1 ? 's' : '' }} seleccionado{{ form.servicios.length !== 1 ? 's' : '' }}
                                </span>
                            </div>

                            <!-- Lista de Servicios Seleccionados -->
                            <div v-if="form.servicios.length > 0" class="border border-gray-200 rounded-lg overflow-hidden bg-white shadow-sm">
                                <div class="overflow-x-auto">
                                    <table class="w-full min-w-full divide-y divide-gray-200">
                                        <thead class="bg-gray-50">
                                            <tr>
                                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider whitespace-nowrap">
                                                    Servicio
                                                </th>
                                                <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider whitespace-nowrap w-40">
                                                    Precio Original
                                                </th>
                                                <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider whitespace-nowrap w-40">
                                                    Precio con Descuento
                                                </th>
                                                <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider whitespace-nowrap w-20">
                                                    Acciones
                                                </th>
                                            </tr>
                                        </thead>
                                        <tbody class="bg-white divide-y divide-gray-200">
                                            <tr 
                                                v-for="(servicio, index) in form.servicios" 
                                                :key="servicio.codServicio" 
                                                class="hover:bg-gray-50 transition-colors"
                                            >
                                                <td class="px-4 py-3">
                                                    <div class="flex items-center space-x-3 min-w-0">
                                                        <div class="flex-shrink-0">
                                                            <div class="h-10 w-10 bg-blue-500 rounded-lg flex items-center justify-center">
                                                                <i class="fas fa-dumbbell text-white text-sm"></i>
                                                            </div>
                                                        </div>
                                                        <div class="min-w-0 flex-1">
                                                            <div class="text-sm font-medium text-gray-900 truncate">
                                                                {{ servicio.nombre }}
                                                            </div>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td class="px-4 py-3 whitespace-nowrap text-right text-sm font-medium text-gray-900">
                                                    {{ servicio.precioMensualFormateado }}
                                                </td>
                                                <td class="px-4 py-3 whitespace-nowrap text-right text-sm font-semibold text-green-600">
                                                    <template v-if="form.porcentajeDescuento">
                                                        {{ formatCurrency(servicio.precioMensual * (1 - (form.porcentajeDescuento / 100))) }}
                                                    </template>
                                                    <template v-else>
                                                        <span class="text-gray-400">-</span>
                                                    </template>
                                                </td>
                                                <td class="px-4 py-3 whitespace-nowrap text-center">
                                                    <button
                                                        type="button"
                                                        @click="removerServicio(index)"
                                                        class="text-red-600 hover:text-red-800 transition-colors p-1 rounded"
                                                        title="Eliminar servicio"
                                                    >
                                                        <i class="fas fa-trash text-xs"></i>
                                                    </button>
                                                </td>
                                            </tr>
                                        </tbody>
                                        <tfoot class="bg-gray-50 border-t-2 border-gray-200">
                                            <tr>
                                                <td colspan="2" class="px-4 py-3 text-right text-sm font-medium text-gray-900">
                                                    TOTAL SIN DESCUENTO:
                                                </td>
                                                <td class="px-4 py-3 text-right text-sm font-medium text-gray-900">
                                                    {{ formatCurrency(totalSinDescuento) }}
                                                </td>
                                                <td></td>
                                            </tr>
                                            <tr>
                                                <td colspan="2" class="px-4 py-3 text-right text-lg font-bold text-gray-900">
                                                    TOTAL PROMOCIÓN:
                                                </td>
                                                <td class="px-4 py-3 text-right text-lg font-bold text-green-600">
                                                    {{ formatCurrency(totalPromocion) }}
                                                </td>
                                                <td></td>
                                            </tr>
                                        </tfoot>
                                    </table>
                                </div>
                            </div>

                            <div v-else class="text-center py-8 border-2 border-dashed border-gray-300 rounded-lg bg-gray-50">
                                <i class="fas fa-dumbbell text-gray-400 text-4xl mb-3"></i>
                                <p class="text-gray-500 font-medium">No hay servicios agregados</p>
                                <p class="text-sm text-gray-400 mt-1">Haz clic en "Buscar Servicios" para agregar servicios a la promoción</p>
                            </div>

                            <div class="form-feedback mt-2">
                                <InputError v-if="errors.servicios" :message="errors.servicios" class="error-message" />
                                
                                <div v-if="form.servicios.length === 0" class="error-message flex items-center space-x-1">
                                    <i class="fas fa-exclamation-circle text-xs"></i>
                                    <span>Debe agregar al menos un servicio</span>
                                </div>
                                
                                <div v-else-if="form.servicios.length > 0 && !errors.servicios" class="success-message flex items-center space-x-1">
                                    <i class="fas fa-check-circle text-xs"></i>
                                    <span>Servicios seleccionados correctamente</span>
                                </div>
                            </div>
                        </div>

                        <!-- Botones de Acción -->
                        <div class="form-actions">
                            <Link 
                                :href="route('promocion.index')" 
                                class="btn-secondary"
                            >
                                <i class="fas fa-times text-xs"></i>
                                Cancelar
                            </Link>
                            
                            <PrimaryButton 
                                type="submit"
                                class="btn-primary bg-orange-600 hover:bg-orange-700"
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
                                    Crear Promoción
                                </span>
                            </PrimaryButton>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Modal de Servicios -->
            <div v-if="showModalServicios" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4">
                <div class="bg-white rounded-lg shadow-xl w-full max-w-5xl max-h-[90vh] overflow-hidden">
                    <!-- Header del Modal -->
                    <div class="bg-blue-600 px-6 py-4">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center space-x-2">
                                <i class="fas fa-search text-white"></i>
                                <h3 class="text-lg font-semibold text-white">Buscar y Seleccionar Servicios</h3>
                            </div>
                            <div class="flex items-center space-x-4">
                                <span class="text-white text-sm bg-blue-500 px-2 py-1 rounded">
                                    {{ form.servicios.length }} seleccionado{{ form.servicios.length !== 1 ? 's' : '' }}
                                </span>
                                <button 
                                    @click="cerrarModalServicios" 
                                    class="text-white hover:text-gray-200 transition-colors"
                                >
                                    <i class="fas fa-times text-lg"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Cuerpo del Modal -->
                    <div class="p-6">
                        <!-- Barra de búsqueda -->
                        <div class="mb-4">
                            <div class="flex items-center space-x-2">
                                <TextInput
                                    v-model="searchServicio"
                                    type="text"
                                    class="w-full"
                                    placeholder="Buscar servicios por nombre o descripción..."
                                    autofocus
                                />
                                <button
                                    @click="searchServicio = ''"
                                    class="btn-secondary whitespace-nowrap"
                                >
                                    <i class="fas fa-times text-xs"></i>
                                    Limpiar
                                </button>
                            </div>
                        </div>

                        <!-- Lista de Servicios -->
                        <div class="border rounded-lg overflow-hidden max-h-96 overflow-y-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50 sticky top-0">
                                    <tr>
                                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Servicio
                                        </th>
                                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Precio Mensual
                                        </th>
                                        <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Acción
                                        </th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    <tr 
                                        v-for="servicio in serviciosFiltrados" 
                                        :key="servicio.codServicio"
                                        class="hover:bg-gray-50 transition-colors"
                                    >
                                        <td class="px-4 py-3">
                                            <div class="flex items-center space-x-3">
                                                <div class="flex-shrink-0">
                                                    <div class="h-12 w-12 bg-blue-500 rounded-lg flex items-center justify-center">
                                                        <i class="fas fa-dumbbell text-white"></i>
                                                    </div>
                                                </div>
                                                <div>
                                                    <div class="text-sm font-medium text-gray-900">
                                                        {{ servicio.nombre }}
                                                        <div v-if="form.servicios.find(s => s.codServicio === servicio.codServicio)" 
                                                             class="text-xs text-green-600 font-normal">
                                                            ✓ Ya seleccionado
                                                        </div>
                                                    </div>
                                                    <div class="text-xs text-gray-500">
                                                        {{ servicio.descripcion }}
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-4 py-3 text-right text-sm font-semibold text-green-600">
                                            {{ servicio.precioMensualFormateado }}
                                        </td>
                                        <td class="px-4 py-3 text-center">
                                            <button
                                                @click="seleccionarServicio(servicio)"
                                                class="btn-primary text-xs py-2 px-4 transition-colors"
                                                :class="{
                                                    'bg-green-600 hover:bg-green-700': form.servicios.find(s => s.codServicio === servicio.codServicio),
                                                    'bg-gray-400 cursor-not-allowed': form.servicios.find(s => s.codServicio === servicio.codServicio)
                                                }"
                                                :disabled="form.servicios.find(s => s.codServicio === servicio.codServicio)"
                                            >
                                                <i class="fas fa-plus text-xs mr-1"></i>
                                                {{ form.servicios.find(s => s.codServicio === servicio.codServicio) ? 'Ya Agregado' : 'Seleccionar' }}
                                            </button>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>

                            <!-- Estado vacío -->
                            <div v-if="serviciosFiltrados.length === 0" class="text-center py-8">
                                <i class="fas fa-search text-gray-400 text-3xl mb-2"></i>
                                <p class="text-gray-500">No se encontraron servicios</p>
                                <p class="text-sm text-gray-400">Intenta con otros términos de búsqueda</p>
                            </div>
                        </div>
                    </div>

                    <!-- Footer del Modal -->
                    <div class="bg-gray-50 px-6 py-4 border-t">
                        <div class="flex justify-between items-center">
                            <span class="text-sm text-gray-500">
                                {{ serviciosFiltrados.length }} servicios encontrados
                                <span v-if="searchServicio" class="text-blue-600">
                                    para "{{ searchServicio }}"
                                </span>
                            </span>
                            <button
                                @click="cerrarModalServicios"
                                class="btn-primary"
                            >
                                <i class="fas fa-check text-xs mr-1"></i>
                                Finalizar Selección
                            </button>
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
                    <span class="progress-text">Creando promoción...</span>
                </div>
            </transition>
        </div>
    </AppLayout>
</template>

<style scoped>
/* Estilos para mejorar la tabla */
.min-w-0 {
    min-width: 0;
}

.overflow-x-auto {
    overflow-x: auto;
}

.w-40 {
    width: 10rem;
}

.w-20 {
    width: 5rem;
}

.disabled\:opacity-50:disabled {
    opacity: 0.5;
}

.disabled\:cursor-not-allowed:disabled {
    cursor: not-allowed;
}

/* Estilo para campo de fecha readonly */
.bg-gray-50 {
    background-color: #f9fafb;
}
</style>