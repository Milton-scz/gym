<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';
import InputError from '@/Components/InputError.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import plantillamenudir from '@/Layouts/plantillamenudir.vue';
import { ref, computed, watch } from 'vue';

const props = defineProps({
    errors: Object,
    usuarios: Array,
    productos: Array,
    metodosPago: Array,
    auth: Object
});

const form = useForm({
    fechaVenta: new Date().toISOString().split('T')[0],
    codPagoF: '',
    codClienteF: '',
    productos: [],
    total: 0
});

// Estados para los modales
const showModalProductos = ref(false);
const showModalClientes = ref(false);
const searchProducto = ref('');
const searchCliente = ref('');
const productosFiltrados = ref([]);
const clientesFiltrados = ref([]);

// Validaciones
const validateFechaVenta = computed(() => {
    return form.fechaVenta && form.fechaVenta.length > 0;
});

const validateMetodoPago = computed(() => {
    return form.codPagoF && form.codPagoF.length > 0;
});

const validateCliente = computed(() => {
    return form.codClienteF && form.codClienteF !== '';
});

const validateProductos = computed(() => {
    return form.productos.length > 0;
});

const isFormValid = computed(() => {
    return validateFechaVenta.value && 
           validateMetodoPago.value && 
           validateCliente.value && 
           validateProductos.value;
});

// Calcular total
const totalVenta = computed(() => {
    const total = form.productos.reduce((total, producto) => {
        return total + (producto.cantidad * producto.precio);
    }, 0);
    form.total = total;
    return total;
});

// Filtrar productos
watch(searchProducto, (newSearch) => {
    if (!newSearch) {
        productosFiltrados.value = props.productos;
    } else {
        productosFiltrados.value = props.productos.filter(producto =>
            producto.nombre.toLowerCase().includes(newSearch.toLowerCase()) ||
            producto.descripcion?.toLowerCase().includes(newSearch.toLowerCase())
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

// Modal de Productos
const abrirModalProductos = () => {
    productosFiltrados.value = props.productos;
    searchProducto.value = '';
    showModalProductos.value = true;
};

const cerrarModalProductos = () => {
    showModalProductos.value = false;
    searchProducto.value = '';
};

const seleccionarProducto = (producto) => {
    if (producto.stock <= 0) {
        alert('Este producto no tiene stock disponible');
        return;
    }

    const productoExistente = form.productos.find(p => p.codProducto === producto.codProducto);
    
    if (!productoExistente) {
        form.productos.push({
            codProducto: producto.codProducto,
            nombre: producto.nombre,
            descripcion: producto.descripcion,
            imagen: producto.imagen,
            precio: producto.precio,
            stock: producto.stock,
            cantidad: 1,
            subTotal: producto.precio
        });
    } else {
        if (productoExistente.cantidad >= producto.stock) {
            alert(`No hay suficiente stock. Stock disponible: ${producto.stock}`);
            return;
        }
        productoExistente.cantidad += 1;
        actualizarSubtotal(productoExistente);
    }
    
    searchProducto.value = '';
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

// Obtener información del encargado de forma segura
const encargadoActual = computed(() => {
    return props.auth?.user || { nombre: 'Usuario', apellidoPaterno: 'Actual', email: 'usuario@ejemplo.com' };
});

// Funciones para productos
const removerProducto = (index) => {
    form.productos.splice(index, 1);
};

const actualizarSubtotal = (producto) => {
    producto.subTotal = producto.cantidad * producto.precio;
};

const incrementarCantidad = (producto) => {
    if (producto.cantidad >= producto.stock) {
        alert(`No hay suficiente stock. Stock disponible: ${producto.stock}`);
        return;
    }
    producto.cantidad += 1;
    actualizarSubtotal(producto);
};

const decrementarCantidad = (producto) => {
    if (producto.cantidad > 1) {
        producto.cantidad -= 1;
        actualizarSubtotal(producto);
    }
};

// Función para obtener la URL correcta de la imagen
const getImageUrl = (imagePath) => {
    if (!imagePath) return null;
    
    if (imagePath.startsWith('http')) {
        return imagePath;
    }
    
    if (imagePath.startsWith('storage/')) {
        return `/${imagePath}`;
    }
    
    return `/storage/uploads/${imagePath}`;
};

// Formatear moneda
const formatCurrency = (amount) => {
    return `Bs. ${parseFloat(amount).toFixed(2)}`;
};

const submit = () => {
    form.post(route('ventas.store'), {
        preserveScroll: true,
        onSuccess: () => {
            form.reset();
            form.productos = [];
            form.codClienteF = '';
            form.fechaVenta = new Date().toISOString().split('T')[0];
            form.codPagoF = '';
            form.total = 0;
        }
    });
};
</script>

<template>
   <plantillamenudir :auth="$page.props.auth" />
    <AppLayout title="Registrar Venta">
        <Head title="Registrar Nueva Venta" />
        
        <template #header>
            <div class="flex justify-between items-center">
                <div class="flex items-center space-x-3">
                    <div class="header-icon bg-green-500">
                        <i class="fas fa-cash-register text-white text-lg"></i>
                    </div>
                    <div>
                        <h1 class="page-title">Registrar Nueva Venta</h1>
                        <p class="page-subtitle">Registra una nueva venta de productos</p>
                    </div>
                </div>
                
                <Link 
                    :href="route('ventas.index')" 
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
                <div class="card-header-create bg-green-600">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-2">
                            <i class="fas fa-cash-register text-white text-sm"></i>
                            <h2 class="card-title-create">Información de la Venta</h2>
                        </div>
                        <div class="card-badge">
                            <span class="badge-text">Nueva Venta</span>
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
                        <!-- Primera fila: Fecha y Método de Pago -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <!-- Campo Fecha -->
                            <div class="form-group">
                                <div class="form-label-container">
                                    <div class="form-label-indicator"></div>
                                    <label for="fechaVenta" class="form-label">
                                        Fecha de Venta
                                    </label>
                                    <span class="required-indicator">*</span>
                                </div>
                                
                                <div class="input-container">
                                    <div class="input-icon">
                                        <i class="fas fa-calendar text-gray-400 text-sm"></i>
                                    </div>
                                    <input
                                        id="fechaVenta"
                                        v-model="form.fechaVenta"
                                        type="date"
                                        class="form-input"
                                        :class="{
                                            'input-error': errors.fechaVenta,
                                            'input-success': form.fechaVenta && validateFechaVenta && !errors.fechaVenta
                                        }"
                                        required
                                    />
                                </div>
                                
                                <div class="form-feedback">
                                    <InputError v-if="errors.fechaVenta" :message="errors.fechaVenta" class="error-message" />
                                    
                                    <div v-if="form.fechaVenta && validateFechaVenta && !errors.fechaVenta" class="success-message flex items-center space-x-1">
                                        <i class="fas fa-check-circle text-xs"></i>
                                        <span>Fecha válida</span>
                                    </div>
                                </div>
                            </div>

                            <!-- Campo Método de Pago -->
                            <div class="form-group">
                                <div class="form-label-container">
                                    <div class="form-label-indicator"></div>
                                    <label for="codPagoF" class="form-label">
                                        Método de Pago
                                    </label>
                                    <span class="required-indicator">*</span>
                                </div>
                                
                                <div class="input-container">
                                    <div class="input-icon">
                                        <i class="fas fa-credit-card text-gray-400 text-sm"></i>
                                    </div>
                                    <select
                                        id="codPagoF"
                                        v-model="form.codPagoF"
                                        class="form-input"
                                        :class="{
                                            'input-error': errors.codPagoF,
                                            'input-success': form.codPagoF && validateMetodoPago && !errors.codPagoF
                                        }"
                                        required
                                    >
                                        <option value="">Seleccione método de pago</option>
                                        <option value="EFECTIVO">EFECTIVO</option>
                                        <option value="QR">QR</option>
                                    </select>
                                </div>
                                
                                <div class="form-feedback">
                                    <InputError v-if="errors.codPagoF" :message="errors.codPagoF" class="error-message" />
                                    
                                    <div v-if="form.codPagoF && validateMetodoPago && !errors.codPagoF" class="success-message flex items-center space-x-1">
                                        <i class="fas fa-check-circle text-xs"></i>
                                        <span>Método de pago seleccionado</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Sección de Usuarios Involucrados -->
                        <div class="form-group">

                            <!-- Selección de Cliente -->
                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Seleccionar Cliente
                                </label>
                                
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
                                    class="btn-primary bg-purple-600 hover:bg-purple-700 w-full"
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

                        <!-- Sección de Productos -->
                        <div class="form-group">
                            <div class="form-label-container">
                                <div class="form-label-indicator"></div>
                                <label class="form-label">
                                    Productos de la Venta
                                </label>
                                <span class="required-indicator">*</span>
                            </div>

                            <!-- Botón para buscar productos -->
                            <div class="mb-4">
                                <button
                                    type="button"
                                    @click="abrirModalProductos"
                                    class="btn-primary"
                                >
                                    <i class="fas fa-search text-xs"></i>
                                    Buscar Productos
                                </button>
                                <span class="ml-3 text-sm text-gray-600">
                                    {{ form.productos.length }} producto{{ form.productos.length !== 1 ? 's' : '' }} seleccionado{{ form.productos.length !== 1 ? 's' : '' }}
                                </span>
                            </div>

                            <!-- Lista de Productos Seleccionados - TABLA MEJORADA -->
                            <div v-if="form.productos.length > 0" class="border border-gray-200 rounded-lg overflow-hidden bg-white shadow-sm">
                                <div class="overflow-x-auto">
                                    <table class="w-full min-w-full divide-y divide-gray-200">
                                        <thead class="bg-gray-50">
                                            <tr>
                                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider whitespace-nowrap">
                                                    Producto
                                                </th>
                                                <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider whitespace-nowrap w-32">
                                                    Cantidad
                                                </th>
                                                <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider whitespace-nowrap w-32">
                                                    Precio Unit.
                                                </th>
                                                <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider whitespace-nowrap w-32">
                                                    Subtotal
                                                </th>
                                                <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider whitespace-nowrap w-20">
                                                    Acciones
                                                </th>
                                            </tr>
                                        </thead>
                                        <tbody class="bg-white divide-y divide-gray-200">
                                            <tr v-for="(producto, index) in form.productos" :key="index" class="hover:bg-gray-50 transition-colors">
                                                <td class="px-4 py-3">
                                                    <div class="flex items-center space-x-3 min-w-0">
                                                        <div class="flex-shrink-0">
                                                            <img 
                                                                v-if="getImageUrl(producto.imagen)" 
                                                                :src="getImageUrl(producto.imagen)" 
                                                                :alt="producto.nombre"
                                                                class="h-10 w-10 rounded-lg object-cover"
                                                                @error="(e) => e.target.style.display = 'none'"
                                                            />
                                                            <div v-else class="h-10 w-10 bg-gray-200 rounded-lg flex items-center justify-center">
                                                                <i class="fas fa-box text-gray-400 text-sm"></i>
                                                            </div>
                                                        </div>
                                                        <div class="min-w-0 flex-1">
                                                            <div class="text-sm font-medium text-gray-900 truncate">
                                                                {{ producto.nombre }}
                                                            </div>
                                                            <!-- SE ELIMINÓ LA DESCRIPCIÓN DEL PRODUCTO -->
                                                        </div>
                                                    </div>
                                                </td>
                                                <td class="px-4 py-3 whitespace-nowrap">
                                                    <div class="flex items-center justify-center space-x-2">
                                                        <button
                                                            type="button"
                                                            @click="decrementarCantidad(producto)"
                                                            class="w-6 h-6 rounded-full bg-gray-200 flex items-center justify-center hover:bg-gray-300 transition-colors disabled:opacity-50 disabled:cursor-not-allowed"
                                                            :disabled="producto.cantidad <= 1"
                                                        >
                                                            <i class="fas fa-minus text-xs"></i>
                                                        </button>
                                                        <span class="text-sm font-medium w-8 text-center">
                                                            {{ producto.cantidad }}
                                                        </span>
                                                        <button
                                                            type="button"
                                                            @click="incrementarCantidad(producto)"
                                                            class="w-6 h-6 rounded-full bg-gray-200 flex items-center justify-center hover:bg-gray-300 transition-colors disabled:opacity-50 disabled:cursor-not-allowed"
                                                            :disabled="producto.cantidad >= producto.stock"
                                                        >
                                                            <i class="fas fa-plus text-xs"></i>
                                                        </button>
                                                    </div>
                                                </td>
                                                <td class="px-4 py-3 whitespace-nowrap text-right text-sm font-medium text-gray-900">
                                                    {{ formatCurrency(producto.precio) }}
                                                </td>
                                                <td class="px-4 py-3 whitespace-nowrap text-right text-sm font-semibold text-green-600">
                                                    {{ formatCurrency(producto.subTotal) }}
                                                </td>
                                                <td class="px-4 py-3 whitespace-nowrap text-center">
                                                    <button
                                                        type="button"
                                                        @click="removerProducto(index)"
                                                        class="text-red-600 hover:text-red-800 transition-colors p-1 rounded"
                                                        title="Eliminar producto"
                                                    >
                                                        <i class="fas fa-trash text-xs"></i>
                                                    </button>
                                                </td>
                                            </tr>
                                        </tbody>
                                        <tfoot class="bg-gray-50 border-t-2 border-gray-200">
                                            <tr>
                                                <td colspan="4" class="px-4 py-3 text-right text-sm font-medium text-gray-900">
                                                    TOTAL GENERAL:
                                                </td>
                                                <td class="px-4 py-3 text-right text-lg font-bold text-green-600">
                                                    {{ formatCurrency(totalVenta) }}
                                                </td>
                                                <td></td>
                                            </tr>
                                        </tfoot>
                                    </table>
                                </div>
                            </div>

                            <div v-else class="text-center py-8 border-2 border-dashed border-gray-300 rounded-lg bg-gray-50">
                                <i class="fas fa-boxes text-gray-400 text-4xl mb-3"></i>
                                <p class="text-gray-500 font-medium">No hay productos agregados</p>
                                <p class="text-sm text-gray-400 mt-1">Haz clic en "Buscar Productos" para agregar productos a la venta</p>
                            </div>

                            <div class="form-feedback mt-2">
                                <InputError v-if="errors.productos" :message="errors.productos" class="error-message" />
                                
                                <div v-if="form.productos.length === 0" class="error-message flex items-center space-x-1">
                                    <i class="fas fa-exclamation-circle text-xs"></i>
                                    <span>Debe agregar al menos un producto</span>
                                </div>
                                
                                <div v-else-if="form.productos.length > 0 && !errors.productos" class="success-message flex items-center space-x-1">
                                    <i class="fas fa-check-circle text-xs"></i>
                                    <span>Productos seleccionados correctamente</span>
                                </div>
                            </div>
                        </div>

                        <!-- Botones de Acción -->
                        <div class="form-actions">
                            <Link 
                                :href="route('ventas.index')" 
                                class="btn-secondary"
                            >
                                <i class="fas fa-times text-xs"></i>
                                Cancelar
                            </Link>
                            
                            <PrimaryButton 
                                type="submit"
                                class="btn-primary bg-green-600 hover:bg-green-700"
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
                                    Registrar Venta
                                </span>
                            </PrimaryButton>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Modal de Productos -->
            <div v-if="showModalProductos" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4">
                <div class="bg-white rounded-lg shadow-xl w-full max-w-5xl max-h-[90vh] overflow-hidden">
                    <!-- Header del Modal -->
                    <div class="bg-blue-600 px-6 py-4">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center space-x-2">
                                <i class="fas fa-search text-white"></i>
                                <h3 class="text-lg font-semibold text-white">Buscar y Seleccionar Productos</h3>
                            </div>
                            <div class="flex items-center space-x-4">
                                <span class="text-white text-sm bg-blue-500 px-2 py-1 rounded">
                                    {{ form.productos.length }} seleccionado{{ form.productos.length !== 1 ? 's' : '' }}
                                </span>
                                <button 
                                    @click="cerrarModalProductos" 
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
                                    v-model="searchProducto"
                                    type="text"
                                    class="w-full"
                                    placeholder="Buscar productos por nombre o descripción..."
                                    autofocus
                                />
                                <button
                                    @click="searchProducto = ''"
                                    class="btn-secondary whitespace-nowrap"
                                >
                                    <i class="fas fa-times text-xs"></i>
                                    Limpiar
                                </button>
                            </div>
                        </div>

                        <!-- Lista de Productos -->
                        <div class="border rounded-lg overflow-hidden max-h-96 overflow-y-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50 sticky top-0">
                                    <tr>
                                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Producto
                                        </th>
                                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Precio
                                        </th>
                                        <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Acción
                                        </th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    <tr 
                                        v-for="producto in productosFiltrados" 
                                        :key="producto.codProducto"
                                        class="hover:bg-gray-50 transition-colors"
                                        :class="{ 'bg-yellow-50': producto.stock <= 0 }"
                                    >
                                        <td class="px-4 py-3">
                                            <div class="flex items-center space-x-3">
                                                <div class="flex-shrink-0">
                                                    <img 
                                                        v-if="getImageUrl(producto.imagen)" 
                                                        :src="getImageUrl(producto.imagen)" 
                                                        :alt="producto.nombre"
                                                        class="h-12 w-12 rounded-lg object-cover"
                                                        @error="(e) => e.target.style.display = 'none'"
                                                    />
                                                    <div v-else class="h-12 w-12 bg-gray-200 rounded-lg flex items-center justify-center">
                                                        <i class="fas fa-box text-gray-400"></i>
                                                    </div>
                                                </div>
                                                <div>
                                                    <div class="text-sm font-medium text-gray-900">
                                                        {{ producto.nombre }}
                                                        <div v-if="form.productos.find(p => p.codProducto === producto.codProducto)" 
                                                             class="text-xs text-green-600 font-normal">
                                                            ✓ Ya seleccionado
                                                        </div>
                                                    </div>
                                                    <!-- SE ELIMINÓ LA DESCRIPCIÓN DEL PRODUCTO -->
                                                </div>
                                            </div>
                                        </td>
                                        <!-- <td class="px-4 py-3 text-sm text-center" :class="producto.stock <= 0 ? 'text-red-600 font-semibold' : 'text-gray-500'">
                                            {{ producto.stock }}
                                            <span v-if="producto.stock <= 0" class="text-xs block">(Sin stock)</span>
                                        </td> -->
                                        <td class="px-4 py-3 text-right text-sm font-semibold text-green-600">
                                            {{ formatCurrency(producto.precio) }}
                                        </td>
                                        <td class="px-4 py-3 text-center">
                                            <button
                                                @click="seleccionarProducto(producto)"
                                                class="btn-primary text-xs py-2 px-4 transition-colors"
                                                :class="{
                                                    'bg-green-600 hover:bg-green-700': form.productos.find(p => p.codProducto === producto.codProducto),
                                                    'bg-gray-400 cursor-not-allowed': producto.stock <= 0
                                                }"
                                                :disabled="producto.stock <= 0"
                                            >
                                                <i class="fas fa-plus text-xs mr-1"></i>
                                                {{ form.productos.find(p => p.codProducto === producto.codProducto) ? 'Agregar Otro' : 'Seleccionar' }}
                                            </button>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>

                            <!-- Estado vacío -->
                            <div v-if="productosFiltrados.length === 0" class="text-center py-8">
                                <i class="fas fa-search text-gray-400 text-3xl mb-2"></i>
                                <p class="text-gray-500">No se encontraron productos</p>
                                <p class="text-sm text-gray-400">Intenta con otros términos de búsqueda</p>
                            </div>
                        </div>
                    </div>

                    <!-- Footer del Modal -->
                    <div class="bg-gray-50 px-6 py-4 border-t">
                        <div class="flex justify-between items-center">
                            <span class="text-sm text-gray-500">
                                {{ productosFiltrados.length }} productos encontrados
                                <span v-if="searchProducto" class="text-blue-600">
                                    para "{{ searchProducto }}"
                                </span>
                            </span>
                            <button
                                @click="cerrarModalProductos"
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
                    <div class="bg-purple-600 px-6 py-4">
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
                                <span v-if="searchCliente" class="text-purple-600">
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
                    <span class="progress-text">Procesando venta...</span>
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

.w-32 {
    width: 8rem;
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
</style>