<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';
import InputError from '@/Components/InputError.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import plantillamenudir from '@/Layouts/plantillamenudir.vue';
import { ref, computed, watch, onMounted } from 'vue';

const props = defineProps({
    errors: Object,
    usuarios: Array,
    servicios: Array,
    promociones: Array,
    auth: Object
});

const form = useForm({
    descripcion: '',
    costoTotal: 0,
    servicios: [],
    promociones: [],
    codClienteF: ''
});

// Estados para los modales
const showModalServicios = ref(false);
const showModalPromociones = ref(false);
const showModalClientes = ref(false);
const searchServicio = ref('');
const searchPromocion = ref('');
const searchCliente = ref('');
const serviciosFiltrados = ref([]);
const promocionesFiltradas = ref([]);
const clientesFiltrados = ref([]);

// Estados para precios de servicios
const preciosServicio = ref({});
const servicioSeleccionadoParaPrecios = ref(null);

// Cargar precios de servicios al montar el componente
onMounted(() => {
    // Inicializar servicios con sus precios
    props.servicios.forEach(servicio => {
        preciosServicio.value[servicio.codServicio] = servicio.precios || [];
    });
});

// Validaciones
const validateDescripcion = computed(() => {
    return form.descripcion && form.descripcion.length > 0;
});

const validateCliente = computed(() => {
    return form.codClienteF && form.codClienteF !== '';
});

const validateServiciosOPromociones = computed(() => {
    return form.servicios.length > 0 || form.promociones.length > 0;
});

const isFormValid = computed(() => {
    return validateDescripcion.value && 
           validateCliente.value && 
           validateServiciosOPromociones.value;
});

// Calcular costo total automáticamente
const costoTotal = computed(() => {
    let totalServiciosConDescuento = 0;

    form.servicios.forEach(servicio => {
        let precioBase = parseFloat(servicio.subTotal || 0);
        let precioUnitarioBase = parseFloat(servicio.precio || 0);

        const promocionAplicada = form.promociones.find(promocion => 
            promocion.servicios.some(ps => ps.codServicio === servicio.codServicio)
        );

        if (promocionAplicada) {
            const descuentoPorcentaje = parseFloat(promocionAplicada.porcentajeDescuento || 0) / 100; // Ej: 5 / 100 = 0.05

            const precioUnitarioConDescuento = precioUnitarioBase * (1 - descuentoPorcentaje);

            const subTotalConDescuento = precioUnitarioConDescuento * servicio.cantidad;
            
            totalServiciosConDescuento += subTotalConDescuento;
      
        } else {
            totalServiciosConDescuento += precioBase;
        }
    });

    const totalPromocionesAdicionales = 0; 

    const total = totalServiciosConDescuento + totalPromocionesAdicionales;
    
    form.costoTotal = parseFloat(total.toFixed(2));
    return form.costoTotal;
});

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

// Filtrar promociones
watch(searchPromocion, (newSearch) => {
    if (!newSearch) {
        promocionesFiltradas.value = props.promociones;
    } else {
        promocionesFiltradas.value = props.promociones.filter(promocion =>
            promocion.nombre.toLowerCase().includes(newSearch.toLowerCase()) ||
            promocion.descripcion?.toLowerCase().includes(newSearch.toLowerCase())
        );
    }
});

// Filtrar clientes
watch(searchCliente, (newSearch) => {
    if (!newSearch) {
        clientesFiltrados.value = props.usuarios;
    } else {
        clientesFiltrados.value = props.usuarios.filter(cliente =>
            cliente.nombre.toLowerCase().includes(newSearch.toLowerCase()) ||
            cliente.apellidoPaterno.toLowerCase().includes(newSearch.toLowerCase()) ||
            cliente.email.toLowerCase().includes(newSearch.toLowerCase())
        );
    }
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
    servicioSeleccionadoParaPrecios.value = null;
};

const seleccionarServicio = (servicio) => {
    const servicioExistente = form.servicios.find(s => s.codServicio === servicio.codServicio);
    
    if (!servicioExistente) {
        // Mostrar modal de selección de tipo de precio
        servicioSeleccionadoParaPrecios.value = servicio;
    }
};

const confirmarSeleccionServicio = (precioSeleccionado) => {
    if (servicioSeleccionadoParaPrecios.value && precioSeleccionado) {
        const servicio = servicioSeleccionadoParaPrecios.value;
        
        form.servicios.push({
            codServicio: servicio.codServicio,
            codPrecioServicio: precioSeleccionado.codPrecioServicio,
            nombre: servicio.nombre,
            descripcion: servicio.descripcion,
            tipo: precioSeleccionado.tipo,
            precio: precioSeleccionado.precio,
            cantidad: 1,
            subTotal: precioSeleccionado.precio,
            fechaInicio: new Date().toISOString().split('T')[0] // Fecha actual
        });
        
        servicioSeleccionadoParaPrecios.value = null;
        searchServicio.value = '';
    }
};

// Modal de Promociones
const abrirModalPromociones = () => {
    promocionesFiltradas.value = props.promociones;
    searchPromocion.value = '';
    showModalPromociones.value = true;
};

const cerrarModalPromociones = () => {
    showModalPromociones.value = false;
    searchPromocion.value = '';
};

const seleccionarPromocion = (promocion) => {
    const promocionExistente = form.promociones.find(p => p.codPromocion === promocion.codPromocion);
    
    if (!promocionExistente) {
        form.promociones.push({
            codPromocion: promocion.codPromocion,
            nombre: promocion.nombre,
            descripcion: promocion.descripcion,
            duracionMeses: promocion.duracionMeses,
            porcentajeDescuento: promocion.porcentajeDescuento,
            precioTotal: promocion.precioTotal,
            subTotal: promocion.precioTotal,
            fechaInicio: new Date().toISOString().split('T')[0], // Fecha actual
            servicios: promocion.servicios
        });
    }
    
    searchPromocion.value = '';
};

// Modal de Clientes
const abrirModalClientes = () => {
    clientesFiltrados.value = props.usuarios;
    searchCliente.value = '';
    showModalClientes.value = true;
};

const cerrarModalClientes = () => {
    showModalClientes.value = false;
    searchCliente.value = '';
};

const seleccionarCliente = (cliente) => {
    form.codClienteF = cliente.codigo;
    cerrarModalClientes();
};

const removerCliente = () => {
    form.codClienteF = '';
};

// Obtener información del cliente seleccionado
const clienteSeleccionado = computed(() => {
    if (!form.codClienteF) return null;
    return props.usuarios.find(usuario => usuario.codigo === form.codClienteF);
});

// Funciones para servicios
const removerServicio = (index) => {
    form.servicios.splice(index, 1);
};

// Funciones para promociones
const removerPromocion = (index) => {
    form.promociones.splice(index, 1);
};

// Calcular subtotal cuando cambia tipo o cantidad
const calcularSubtotal = (servicio) => {
    let multiplicador = 1;
    
    switch (servicio.tipo) {
        case 'Diario':
            multiplicador = servicio.cantidad;
            break;
        case 'Mensual':
            multiplicador = servicio.cantidad;
            break;
        case 'Trimestral':
            multiplicador = servicio.cantidad * 3;
            break;
        case 'Anual':
            multiplicador = servicio.cantidad * 12;
            break;
    }
    
    servicio.subTotal = parseFloat(servicio.precio) * multiplicador;
};

// Calcular fecha fin para servicios
const calcularFechaFinServicio = (servicio) => {
    const fechaInicio = new Date(servicio.fechaInicio);
    let fechaFin = new Date(fechaInicio);
    
    switch (servicio.tipo) {
        case 'Diario':
            fechaFin.setDate(fechaFin.getDate() + servicio.cantidad);
            break;
        case 'Mensual':
            fechaFin.setMonth(fechaFin.getMonth() + servicio.cantidad);
            break;
        case 'Trimestral':
            fechaFin.setMonth(fechaFin.getMonth() + (servicio.cantidad * 3));
            break;
        case 'Anual':
            fechaFin.setFullYear(fechaFin.getFullYear() + servicio.cantidad);
            break;
    }
    
    return fechaFin.toISOString().split('T')[0];
};

// Calcular fecha fin para promociones (siempre 1 mes)
const calcularFechaFinPromocion = (promocion) => {
    const fechaInicio = new Date(promocion.fechaInicio);
    const fechaFin = new Date(fechaInicio);
    fechaFin.setMonth(fechaFin.getMonth() + 1);
    return fechaFin.toISOString().split('T')[0];
};

// Actualizar subtotal cuando cambia el tipo
const cambiarTipo = (servicio, nuevoTipo) => {
    servicio.tipo = nuevoTipo;
    calcularSubtotal(servicio);
};

// Actualizar subtotal cuando cambia la cantidad
const cambiarCantidad = (servicio, nuevaCantidad) => {
    servicio.cantidad = parseInt(nuevaCantidad) || 1;
    calcularSubtotal(servicio);
};

// Actualizar fecha inicio para servicios
const cambiarFechaInicioServicio = (servicio, nuevaFecha) => {
    servicio.fechaInicio = nuevaFecha;
};

// Actualizar fecha inicio para promociones
const cambiarFechaInicioPromocion = (promocion, nuevaFecha) => {
    promocion.fechaInicio = nuevaFecha;
};

// Incrementar cantidad
const incrementarCantidad = (servicio) => {
    servicio.cantidad += 1;
    calcularSubtotal(servicio);
};

// Decrementar cantidad
const decrementarCantidad = (servicio) => {
    if (servicio.cantidad > 1) {
        servicio.cantidad -= 1;
        calcularSubtotal(servicio);
    }
};

// Formatear moneda
const formatCurrency = (amount) => {
    return `Bs. ${parseFloat(amount).toFixed(2)}`;
};

// Obtener etiqueta para la cantidad según el tipo
const getCantidadLabel = (tipo) => {
    switch (tipo) {
        case 'Diario': return 'días';
        case 'Mensual': return 'meses';
        case 'Trimestral': return 'trimestres';
        case 'Anual': return 'años';
        default: return 'unidades';
    }
};

const submit = () => {
    // Preparar los datos para enviar al controlador
    const formData = {
        descripcion: form.descripcion,
        costoTotal: form.costoTotal,
        servicios: form.servicios,
        promociones: form.promociones,
        codClienteF: form.codClienteF
    };
    
    form.post(route('membresias.store'), {
        data: formData,
        preserveScroll: true,
        onSuccess: () => {
            form.reset();
            form.servicios = [];
            form.promociones = [];
            form.codClienteF = '';
            form.descripcion = '';
            form.costoTotal = 0;
        }
    });
};
</script>

<template>
   <plantillamenudir :auth="$page.props.auth" />
    <AppLayout title="Registrar Membresía">
        <Head title="Registrar Nueva Membresía" />
        
        <template #header>
            <div class="flex justify-between items-center">
                <div class="flex items-center space-x-3">
                    <div class="header-icon bg-purple-500">
                        <i class="fas fa-id-card text-white text-lg"></i>
                    </div>
                    <div>
                        <h1 class="page-title">Registrar Nueva Membresía</h1>
                        <p class="page-subtitle">Crea una nueva membresía con servicios y promociones para un cliente</p>
                    </div>
                </div>
                
                <Link 
                    :href="route('membresias.index')" 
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
                <div class="card-header-create bg-purple-600">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-2">
                            <i class="fas fa-id-card text-white text-sm"></i>
                            <h2 class="card-title-create">Información de la Membresía</h2>
                        </div>
                        <div class="card-badge">
                            <span class="badge-text">Nueva Membresía</span>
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
                        <!-- Campo Descripción -->
                        <div class="form-group">
                            <div class="form-label-container">
                                <div class="form-label-indicator"></div>
                                <label for="descripcion" class="form-label">
                                    Descripción de la Membresía
                                </label>
                                <span class="required-indicator">*</span>
                            </div>
                            
                            <div class="input-container">
                                <div class="input-icon">
                                    <i class="fas fa-file-alt text-gray-400 text-sm"></i>
                                </div>
                                <input
                                    id="descripcion"
                                    v-model="form.descripcion"
                                    type="text"
                                    class="form-input"
                                    :class="{
                                        'input-error': errors.descripcion,
                                        'input-success': form.descripcion && validateDescripcion && !errors.descripcion
                                    }"
                                    placeholder="Ej: Membresía Premium, Membresía Básica, etc."
                                    required
                                />
                            </div>
                            
                            <div class="form-feedback">
                                <InputError v-if="errors.descripcion" :message="errors.descripcion" class="error-message" />
                                
                                <div v-if="form.descripcion && validateDescripcion && !errors.descripcion" class="success-message flex items-center space-x-1">
                                    <i class="fas fa-check-circle text-xs"></i>
                                    <span>Descripción válida</span>
                                </div>
                            </div>
                        </div>

                        <!-- Sección de Cliente -->
                        <div class="form-group">
                            <div class="form-label-container">
                                <div class="form-label-indicator"></div>
                                <label class="form-label">
                                    Cliente Asignado
                                </label>
                                <span class="required-indicator">*</span>
                            </div>

                            <!-- Selección de Cliente -->
                            <div class="mb-4">
                                <div v-if="clienteSeleccionado" class="border rounded-lg p-4 bg-white">
                                    <div class="flex items-center justify-between">
                                        <div class="flex items-center space-x-3">
                                            <div class="w-10 h-10 bg-green-500 rounded-full flex items-center justify-center">
                                                <i class="fas fa-user text-white text-sm"></i>
                                            </div>
                                            <div>
                                                <div class="text-sm font-medium text-gray-900">
                                                    Cliente: {{ clienteSeleccionado.nombre }} {{ clienteSeleccionado.apellidoPaterno }}
                                                </div>
                                                <div class="text-xs text-gray-500">
                                                    {{ clienteSeleccionado.email }}
                                                </div>
                                            </div>
                                        </div>
                                        <button
                                            type="button"
                                            @click="removerCliente"
                                            class="text-red-600 hover:text-red-800 transition-colors"
                                            title="Cambiar cliente"
                                        >
                                            <i class="fas fa-times text-sm"></i>
                                        </button>
                                    </div>
                                </div>

                                <button
                                    v-else
                                    type="button"
                                    @click="abrirModalClientes"
                                    class="btn-primary bg-green-600 hover:bg-green-700 w-full"
                                >
                                    <i class="fas fa-search text-xs"></i>
                                    Buscar Cliente
                                </button>
                            </div>

                            <div class="form-feedback">
                                <InputError v-if="errors.codClienteF" :message="errors.codClienteF" class="error-message" />
                                
                                <div v-if="!form.codClienteF" class="error-message flex items-center space-x-1">
                                    <i class="fas fa-exclamation-circle text-xs"></i>
                                    <span>Debe seleccionar un cliente</span>
                                </div>
                                
                                <div v-else-if="form.codClienteF && !errors.codClienteF" class="success-message flex items-center space-x-1">
                                    <i class="fas fa-check-circle text-xs"></i>
                                    <span>Cliente seleccionado correctamente</span>
                                </div>
                            </div>
                        </div>

                        <!-- Sección de Servicios y Promociones -->
                        <div class="form-group">
                            <div class="form-label-container">
                                <div class="form-label-indicator"></div>
                                <label class="form-label">
                                    Servicios y Promociones
                                </label>
                                <span class="required-indicator">*</span>
                            </div>

                            <!-- Botones para buscar servicios y promociones -->
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                                <button
                                    type="button"
                                    @click="abrirModalServicios"
                                    class="btn-primary bg-blue-600 hover:bg-blue-700"
                                >
                                    <i class="fas fa-dumbbell text-xs"></i>
                                    Buscar Servicios
                                </button>
                                
                                <button
                                    type="button"
                                    @click="abrirModalPromociones"
                                    class="btn-primary bg-orange-600 hover:bg-orange-700"
                                >
                                    <i class="fas fa-tag text-xs"></i>
                                    Buscar Promociones
                                </button>
                            </div>

                            <!-- Contadores -->
                            <div class="flex space-x-4 mb-4 text-sm">
                                <span class="text-blue-600 font-medium">
                                    {{ form.servicios.length }} servicio{{ form.servicios.length !== 1 ? 's' : '' }}
                                </span>
                                <span class="text-orange-600 font-medium">
                                    {{ form.promociones.length }} promoción{{ form.promociones.length !== 1 ? 'es' : '' }}
                                </span>
                            </div>

                            <!-- Lista de Servicios Seleccionados -->
                            <div v-if="form.servicios.length > 0" class="space-y-4 mb-6">
                                <h3 class="text-lg font-semibold text-gray-900 border-b pb-2">Servicios</h3>
                                <div 
                                    v-for="(servicio, index) in form.servicios" 
                                    :key="index" 
                                    class="border border-gray-200 rounded-lg bg-white shadow-sm p-4"
                                >
                                    <div class="flex items-start justify-between">
                                        <!-- Información del servicio -->
                                        <div class="flex items-start space-x-3 flex-1">
                                            <div class="flex-shrink-0">
                                                <div class="h-12 w-12 bg-blue-500 rounded-lg flex items-center justify-center">
                                                    <i class="fas fa-dumbbell text-white"></i>
                                                </div>
                                            </div>
                                            <div class="flex-1 min-w-0">
                                                <div class="text-sm font-medium text-gray-900">
                                                    {{ servicio.nombre }}
                                                </div>
                                                <div class="text-xs text-gray-500 mt-1">
                                                    {{ servicio.descripcion }}
                                                </div>
                                                
                                                <!-- Configuración del servicio -->
                                                <div class="mt-3 grid grid-cols-1 md:grid-cols-4 gap-3">
                                                    <!-- Tipo -->
                                                    <div>
                                                        <label class="block text-xs font-medium text-gray-700 mb-1">
                                                            Tipo de Duración
                                                        </label>
                                                        <select
                                                            v-model="servicio.tipo"
                                                            disabled
                                                            class="w-full form-input py-2 px-3 text-sm bg-gray-100 cursor-not-allowed"
                                                        >
                                                            <option value="Diario">Diario</option>
                                                            <option value="Mensual">Mensual</option>
                                                            <option value="Trimestral">Trimestral</option>
                                                            <option value="Anual">Anual</option>
                                                        </select>
                                                    </div>
                                                    
                                                    <!-- Cantidad -->
                                                    <div>
                                                        <label class="block text-xs font-medium text-gray-700 mb-1">
                                                            Cantidad ({{ getCantidadLabel(servicio.tipo) }})
                                                        </label>
                                                        <div class="flex items-center space-x-2">
                                                            <button
                                                                type="button"
                                                                @click="decrementarCantidad(servicio)"
                                                                class="w-8 h-8 rounded-full bg-gray-200 flex items-center justify-center hover:bg-gray-300 transition-colors disabled:opacity-50 disabled:cursor-not-allowed"
                                                                :disabled="servicio.cantidad <= 1"
                                                            >
                                                                <i class="fas fa-minus text-xs"></i>
                                                            </button>
                                                            <input
                                                                type="number"
                                                                v-model.number="servicio.cantidad"
                                                                @change="cambiarCantidad(servicio, $event.target.value)"
                                                                min="1"
                                                                class="w-16 text-center text-sm font-medium border border-gray-300 rounded py-1"
                                                            />
                                                            <button
                                                                type="button"
                                                                @click="incrementarCantidad(servicio)"
                                                                class="w-8 h-8 rounded-full bg-gray-200 flex items-center justify-center hover:bg-gray-300 transition-colors"
                                                            >
                                                                <i class="fas fa-plus text-xs"></i>
                                                            </button>
                                                        </div>
                                                    </div>

                                                    <!-- Fechas -->
                                                    <div>
                                                        <label class="block text-xs font-medium text-gray-700 mb-1">
                                                            Fecha Inicio
                                                        </label>
                                                        <input
                                                            type="date"
                                                            v-model="servicio.fechaInicio"
                                                            @change="cambiarFechaInicioServicio(servicio, $event.target.value)"
                                                            class="w-full form-input py-2 px-3 text-sm"
                                                        />
                                                    </div>

                                                    <div>
                                                        <label class="block text-xs font-medium text-gray-700 mb-1">
                                                            Fecha Fin (Automática)
                                                        </label>
                                                        <input
                                                            type="date"
                                                            :value="calcularFechaFinServicio(servicio)"
                                                            class="w-full form-input py-2 px-3 text-sm bg-gray-100"
                                                            readonly
                                                        />
                                                    </div>
                                                </div>

                                                <!-- Precio y Subtotal -->
                                                <div class="mt-3 grid grid-cols-2 gap-4">
                                                    <div class="flex justify-between items-center">
                                                        <span class="text-xs text-gray-600">Precio Unitario:</span>
                                                        <span class="text-sm font-medium text-gray-900">
                                                            {{ formatCurrency(servicio.precio) }}
                                                        </span>
                                                    </div>
                                                    <div class="flex justify-between items-center border-l pl-4">
                                                        <span class="text-xs font-semibold text-gray-700">Subtotal:</span>
                                                        <span class="text-sm font-bold text-green-600">
                                                            {{ formatCurrency(servicio.subTotal) }}
                                                        </span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <!-- Botón eliminar -->
                                        <button
                                            type="button"
                                            @click="removerServicio(index)"
                                            class="text-red-600 hover:text-red-800 transition-colors p-2 rounded ml-4"
                                            title="Eliminar servicio"
                                        >
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <!-- Lista de Promociones Seleccionadas -->
                            <div v-if="form.promociones.length > 0" class="space-y-4 mb-6">
                                <h3 class="text-lg font-semibold text-gray-900 border-b pb-2">Promociones</h3>
                                <div 
                                    v-for="(promocion, index) in form.promociones" 
                                    :key="index" 
                                    class="border border-gray-200 rounded-lg bg-white shadow-sm p-4"
                                >
                                    <div class="flex items-start justify-between">
                                        <!-- Información de la promoción -->
                                        <div class="flex items-start space-x-3 flex-1">
                                            <div class="flex-shrink-0">
                                                <div class="h-12 w-12 bg-orange-500 rounded-lg flex items-center justify-center">
                                                    <i class="fas fa-tag text-white"></i>
                                                </div>
                                            </div>
                                            <div class="flex-1 min-w-0">
                                                <div class="text-sm font-medium text-gray-900">
                                                    {{ promocion.nombre }}
                                                    <span class="ml-2 text-xs bg-orange-100 text-orange-800 px-2 py-1 rounded-full">
                                                        {{ promocion.porcentajeDescuento }}% OFF
                                                    </span>
                                                </div>
                                                <div class="text-xs text-gray-500 mt-1">
                                                    {{ promocion.descripcion }}
                                                </div>
                                                
                                                <!-- Servicios incluidos en la promoción -->
                                                <div class="mt-2">
                                                    <div class="text-xs text-gray-600 mb-1">Servicios incluidos:</div>
                                                    <div class="flex flex-wrap gap-1">
                                                        <span 
                                                            v-for="servicio in promocion.servicios" 
                                                            :key="servicio.codServicio"
                                                            class="text-xs bg-gray-100 text-gray-700 px-2 py-1 rounded"
                                                        >
                                                            {{ servicio.nombre }}
                                                        </span>
                                                    </div>
                                                </div>
                                                
                                                <!-- Configuración de la promoción -->
                                                <div class="mt-3 grid grid-cols-1 md:grid-cols-3 gap-3">
                                                    <!-- Fechas -->
                                                    <div>
                                                        <label class="block text-xs font-medium text-gray-700 mb-1">
                                                            Fecha Inicio
                                                        </label>
                                                        <input
                                                            type="date"
                                                            v-model="promocion.fechaInicio"
                                                            @change="cambiarFechaInicioPromocion(promocion, $event.target.value)"
                                                            class="w-full form-input py-2 px-3 text-sm"
                                                        />
                                                    </div>

                                                    <div>
                                                        <label class="block text-xs font-medium text-gray-700 mb-1">
                                                            Fecha Fin (Automática)
                                                        </label>
                                                        <input
                                                            type="date"
                                                            :value="calcularFechaFinPromocion(promocion)"
                                                            class="w-full form-input py-2 px-3 text-sm bg-gray-100"
                                                            readonly
                                                        />
                                                    </div>

                                                    <!-- Precio -->
                                                    <div class="flex justify-between items-center border rounded-lg p-3 bg-gray-50">
                                                        <span class="text-xs font-semibold text-gray-700">Subtotal:</span>
                                                        <span class="text-sm font-bold text-green-600">
                                                            {{ formatCurrency(promocion.subTotal) }}
                                                        </span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <!-- Botón eliminar -->
                                        <button
                                            type="button"
                                            @click="removerPromocion(index)"
                                            class="text-red-600 hover:text-red-800 transition-colors p-2 rounded ml-4"
                                            title="Eliminar promoción"
                                        >
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <!-- Estado vacío -->
                            <div v-if="form.servicios.length === 0 && form.promociones.length === 0" 
                                 class="text-center py-8 border-2 border-dashed border-gray-300 rounded-lg bg-gray-50">
                                <i class="fas fa-dumbbell text-gray-400 text-4xl mb-3"></i>
                                <p class="text-gray-500 font-medium">No hay servicios o promociones agregados</p>
                                <p class="text-sm text-gray-400 mt-1">Haz clic en los botones de arriba para agregar servicios o promociones</p>
                            </div>

                            <!-- Total General -->
                            <div v-if="form.servicios.length > 0 || form.promociones.length > 0" 
                                 class="bg-gray-50 border border-gray-200 rounded-lg p-4 mt-4">
                                <div class="flex justify-between items-center">
                                    <span class="text-lg font-semibold text-gray-900">TOTAL GENERAL:</span>
                                    <span class="text-xl font-bold text-green-600">
                                        {{ formatCurrency(costoTotal) }}
                                    </span>
                                </div>
                            </div>

                            <div class="form-feedback mt-2">
                                <InputError v-if="errors.servicios" :message="errors.servicios" class="error-message" />
                                <InputError v-if="errors.promociones" :message="errors.promociones" class="error-message" />
                                
                                <div v-if="form.servicios.length === 0 && form.promociones.length === 0" class="error-message flex items-center space-x-1">
                                    <i class="fas fa-exclamation-circle text-xs"></i>
                                    <span>Debe agregar al menos un servicio o promoción</span>
                                </div>
                                
                                <div v-else-if="(form.servicios.length > 0 || form.promociones.length > 0) && !errors.servicios && !errors.promociones" 
                                     class="success-message flex items-center space-x-1">
                                    <i class="fas fa-check-circle text-xs"></i>
                                    <span>Servicios y promociones seleccionados correctamente</span>
                                </div>
                            </div>
                        </div>

                        <!-- Botones de Acción -->
                        <div class="form-actions">
                            <Link 
                                :href="route('membresias.index')" 
                                class="btn-secondary"
                            >
                                <i class="fas fa-times text-xs"></i>
                                Cancelar
                            </Link>
                            
                            <PrimaryButton 
                                type="submit"
                                class="btn-primary bg-purple-600 hover:bg-purple-700"
                                :class="{
                                    'btn-disabled': !isFormValid || form.processing
                                }"
                                :disabled="!isFormValid || form.processing"
                            >
                                <i class="fas fa-save text-xs"></i>
                                <span v-if="form.processing">
                                    <span class="animate-pulse">Registrando...</span>
                                </span>
                                <span v-else>
                                    Registrar Membresía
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
                                <i class="fas fa-dumbbell text-white"></i>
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
                                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Precios Disponibles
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
                                        <td class="px-4 py-3">
                                            <div class="flex flex-wrap gap-1">
                                                <span 
                                                    v-for="precio in servicio.precios" 
                                                    :key="precio.codPrecioServicio"
                                                    class="text-xs bg-blue-100 text-blue-800 px-2 py-1 rounded"
                                                >
                                                    {{ precio.tipo }}: {{ precio.precioFormateado }}
                                                </span>
                                            </div>
                                        </td>
                                        <td class="px-4 py-3 text-center">
                                            <button
                                                @click="seleccionarServicio(servicio)"
                                                class="btn-primary text-xs py-2 px-4 transition-colors"
                                                :class="{
                                                    'bg-green-600 hover:bg-green-700': form.servicios.find(s => s.codServicio === servicio.codServicio)
                                                }"
                                                :disabled="form.servicios.find(s => s.codServicio === servicio.codServicio)"
                                            >
                                                <i class="fas fa-plus text-xs mr-1"></i>
                                                {{ form.servicios.find(s => s.codServicio === servicio.codServicio) ? 'Agregado' : 'Seleccionar' }}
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

            <!-- Modal de Selección de Tipo de Precio -->
            <div v-if="servicioSeleccionadoParaPrecios" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4">
                <div class="bg-white rounded-lg shadow-xl w-full max-w-md">
                    <div class="bg-blue-600 px-6 py-4">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center space-x-2">
                                <i class="fas fa-money-bill-wave text-white"></i>
                                <h3 class="text-lg font-semibold text-white">Seleccionar Tipo de Precio</h3>
                            </div>
                            <button 
                                @click="servicioSeleccionadoParaPrecios = null" 
                                class="text-white hover:text-gray-200 transition-colors"
                            >
                                <i class="fas fa-times text-lg"></i>
                            </button>
                        </div>
                    </div>

                    <div class="p-6">
                        <div class="mb-4">
                            <h4 class="text-sm font-medium text-gray-900 mb-2">
                                {{ servicioSeleccionadoParaPrecios.nombre }}
                            </h4>
                            <p class="text-xs text-gray-500">
                                {{ servicioSeleccionadoParaPrecios.descripcion }}
                            </p>
                        </div>

                        <div class="space-y-2">
                            <div 
                                v-for="precio in servicioSeleccionadoParaPrecios.precios" 
                                :key="precio.codPrecioServicio"
                                class="border border-gray-200 rounded-lg p-3 hover:bg-blue-50 cursor-pointer transition-colors"
                                @click="confirmarSeleccionServicio(precio)"
                            >
                                <div class="flex justify-between items-center">
                                    <span class="text-sm font-medium text-gray-900">
                                        {{ precio.tipo }}
                                    </span>
                                    <span class="text-sm font-semibold text-green-600">
                                        {{ precio.precioFormateado }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Modal de Promociones -->
            <div v-if="showModalPromociones" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4">
                <div class="bg-white rounded-lg shadow-xl w-full max-w-5xl max-h-[90vh] overflow-hidden">
                    <!-- Header del Modal -->
                    <div class="bg-orange-600 px-6 py-4">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center space-x-2">
                                <i class="fas fa-tag text-white"></i>
                                <h3 class="text-lg font-semibold text-white">Buscar y Seleccionar Promociones</h3>
                            </div>
                            <div class="flex items-center space-x-4">
                                <span class="text-white text-sm bg-orange-500 px-2 py-1 rounded">
                                    {{ form.promociones.length }} seleccionada{{ form.promociones.length !== 1 ? 's' : '' }}
                                </span>
                                <button 
                                    @click="cerrarModalPromociones" 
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
                                    v-model="searchPromocion"
                                    type="text"
                                    class="w-full"
                                    placeholder="Buscar promociones por nombre o descripción..."
                                    autofocus
                                />
                                <button
                                    @click="searchPromocion = ''"
                                    class="btn-secondary whitespace-nowrap"
                                >
                                    <i class="fas fa-times text-xs"></i>
                                    Limpiar
                                </button>
                            </div>
                        </div>

                        <!-- Lista de Promociones -->
                        <div class="border rounded-lg overflow-hidden max-h-96 overflow-y-auto">
                            <div class="divide-y divide-gray-200">
                                <div 
                                    v-for="promocion in promocionesFiltradas" 
                                    :key="promocion.codPromocion"
                                    class="p-4 hover:bg-orange-50 transition-colors"
                                >
                                    <div class="flex items-start justify-between">
                                        <div class="flex items-start space-x-3 flex-1">
                                            <div class="flex-shrink-0">
                                                <div class="h-12 w-12 bg-orange-500 rounded-lg flex items-center justify-center">
                                                    <i class="fas fa-tag text-white"></i>
                                                </div>
                                            </div>
                                            <div class="flex-1">
                                                <div class="flex items-center space-x-2 mb-1">
                                                    <h4 class="text-sm font-medium text-gray-900">
                                                        {{ promocion.nombre }}
                                                    </h4>
                                                    <span class="text-xs bg-orange-100 text-orange-800 px-2 py-1 rounded-full">
                                                        {{ promocion.porcentajeDescuento }}% OFF
                                                    </span>
                                                    <span v-if="form.promociones.find(p => p.codPromocion === promocion.codPromocion)" 
                                                          class="text-xs text-green-600 font-normal">
                                                        ✓ Ya seleccionada
                                                    </span>
                                                </div>
                                                <p class="text-xs text-gray-500 mb-2">
                                                    {{ promocion.descripcion }}
                                                </p>
                                                <div class="text-xs text-gray-600 mb-2">
                                                    Duración: {{ promocion.duracionMeses }} mes{{ promocion.duracionMeses !== 1 ? 'es' : '' }}
                                                </div>
                                                <div class="text-sm font-semibold text-green-600 mb-2">
                                                    {{ promocion.precioTotalFormateado }}
                                                </div>
                                                <div class="text-xs text-gray-600">
                                                    Servicios incluidos:
                                                    <div class="flex flex-wrap gap-1 mt-1">
                                                        <span 
                                                            v-for="servicio in promocion.servicios" 
                                                            :key="servicio.codServicio"
                                                            class="bg-gray-100 text-gray-700 px-2 py-1 rounded"
                                                        >
                                                            {{ servicio.nombre }}
                                                        </span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <button
                                            @click="seleccionarPromocion(promocion)"
                                            class="btn-primary bg-orange-600 hover:bg-orange-700 text-xs py-2 px-4 transition-colors ml-4"
                                            :class="{
                                                'bg-green-600 hover:bg-green-700': form.promociones.find(p => p.codPromocion === promocion.codPromocion)
                                            }"
                                            :disabled="form.promociones.find(p => p.codPromocion === promocion.codPromocion)"
                                        >
                                            <i class="fas fa-plus text-xs mr-1"></i>
                                            {{ form.promociones.find(p => p.codPromocion === promocion.codPromocion) ? 'Agregada' : 'Seleccionar' }}
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <!-- Estado vacío -->
                            <div v-if="promocionesFiltradas.length === 0" class="text-center py-8">
                                <i class="fas fa-search text-gray-400 text-3xl mb-2"></i>
                                <p class="text-gray-500">No se encontraron promociones</p>
                                <p class="text-sm text-gray-400">Intenta con otros términos de búsqueda</p>
                            </div>
                        </div>
                    </div>

                    <!-- Footer del Modal -->
                    <div class="bg-gray-50 px-6 py-4 border-t">
                        <div class="flex justify-between items-center">
                            <span class="text-sm text-gray-500">
                                {{ promocionesFiltradas.length }} promociones encontradas
                                <span v-if="searchPromocion" class="text-orange-600">
                                    para "{{ searchPromocion }}"
                                </span>
                            </span>
                            <button
                                @click="cerrarModalPromociones"
                                class="btn-primary"
                            >
                                <i class="fas fa-check text-xs mr-1"></i>
                                Finalizar Selección
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Modal de Clientes -->
            <div v-if="showModalClientes" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4">
                <div class="bg-white rounded-lg shadow-xl w-full max-w-4xl max-h-[90vh] overflow-hidden">
                    <!-- Header del Modal -->
                    <div class="bg-green-600 px-6 py-4">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center space-x-2">
                                <i class="fas fa-users text-white"></i>
                                <h3 class="text-lg font-semibold text-white">Seleccionar Cliente</h3>
                            </div>
                            <button 
                                @click="cerrarModalClientes" 
                                class="text-white hover:text-gray-200 transition-colors"
                                >
                                <i class="fas fa-times text-lg"></i>
                            </button>
                        </div>
                    </div>

                    <!-- Cuerpo del Modal -->
                    <div class="p-6">
                        <!-- Barra de búsqueda -->
                        <div class="mb-4">
                            <div class="flex items-center space-x-2">
                                <TextInput
                                    v-model="searchCliente"
                                    type="text"
                                    class="w-full"
                                    placeholder="Buscar clientes por nombre, apellido o email..."
                                    autofocus
                                />
                                <button
                                    @click="searchCliente = ''"
                                    class="btn-secondary whitespace-nowrap"
                                >
                                    <i class="fas fa-times text-xs"></i>
                                    Limpiar
                                </button>
                            </div>
                        </div>

                        <!-- Lista de Clientes -->
                        <div class="border rounded-lg overflow-hidden max-h-96 overflow-y-auto">
                            <div class="divide-y divide-gray-200">
                                <div 
                                    v-for="cliente in clientesFiltrados" 
                                    :key="cliente.codigo"
                                    class="p-4 hover:bg-gray-50 transition-colors flex items-center justify-between cursor-pointer"
                                    @click="seleccionarCliente(cliente)"
                                >
                                    <div class="flex items-center space-x-3">
                                        <div class="w-10 h-10 bg-green-500 rounded-full flex items-center justify-center">
                                            <i class="fas fa-user text-white text-sm"></i>
                                        </div>
                                        <div>
                                            <div class="text-sm font-medium text-gray-900">
                                                {{ cliente.nombre }} {{ cliente.apellidoPaterno }} {{ cliente.apellidoMaterno }}
                                            </div>
                                            <div class="text-xs text-gray-500">
                                                {{ cliente.email }}
                                            </div>
                                        </div>
                                    </div>
                                    <button
                                        @click="seleccionarCliente(cliente)"
                                        class="btn-primary text-xs py-2 px-4 transition-colors"
                                    >
                                        <i class="fas fa-check text-xs mr-1"></i>
                                        Seleccionar
                                    </button>
                                </div>
                            </div>

                            <!-- Estado vacío -->
                            <div v-if="clientesFiltrados.length === 0" class="text-center py-8">
                                <i class="fas fa-search text-gray-400 text-3xl mb-2"></i>
                                <p class="text-gray-500">No se encontraron clientes</p>
                                <p class="text-sm text-gray-400">Intenta con otros términos de búsqueda</p>
                            </div>
                        </div>
                    </div>

                    <!-- Footer del Modal -->
                    <div class="bg-gray-50 px-6 py-4 border-t">
                        <div class="flex justify-between items-center">
                            <span class="text-sm text-gray-500">
                                {{ clientesFiltrados.length }} clientes encontrados
                                <span v-if="searchCliente" class="text-green-600">
                                    para "{{ searchCliente }}"
                                </span>
                            </span>
                            <button
                                @click="cerrarModalClientes"
                                class="btn-secondary"
                            >
                                <i class="fas fa-times text-xs mr-1"></i>
                                Cancelar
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
                    <span class="progress-text">Procesando membresía...</span>
                </div>
            </transition>
        </div>
    </AppLayout>
</template>

<style scoped>
/* Estilos para mejorar la disposición */
.disabled\:opacity-50:disabled {
    opacity: 0.5;
}

.disabled\:cursor-not-allowed:disabled {
    cursor: not-allowed;
}

/* Estilos para el select más grande */
.w-full.form-input.py-2.px-3 {
    padding-top: 0.5rem;
    padding-bottom: 0.5rem;
    padding-left: 0.75rem;
    padding-right: 0.75rem;
}
</style>