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
    productos: Array,
    metodosPago: Array,
    auth: Object,
    venta: Object
});

// Debug mejorado
console.log('Venta recibida:', props.venta);
console.log('Detalles de venta:', props.venta.detalles);
props.venta.detalles?.forEach((detalle, index) => {
    console.log(`Detalle ${index}:`, {
        codProducto: detalle.codProducto,
        cantidad: detalle.cantidad,
        subTotal: detalle.subTotal,
        producto: detalle.producto,
        producto_precio: detalle.producto?.precio
    });
});

// Función mejorada para parsear números
const safeParseFloat = (value) => {
    if (value === null || value === undefined || value === '') return 0;
    
    if (typeof value === 'number') return value;
    
    if (typeof value === 'string') {
        const cleaned = value.toString().replace(/[^\d.-]/g, '');
        const parsed = parseFloat(cleaned);
        return isNaN(parsed) ? 0 : parsed;
    }
    
    return 0;
};

// Función para obtener los datos iniciales de productos CORREGIDA
const getInitialProductos = () => {
    if (!props.venta.detalles || props.venta.detalles.length === 0) return [];
    
    return props.venta.detalles.map(detalle => {
        // El precio debe venir del producto, no del detalle
        const precioProducto = safeParseFloat(detalle.producto?.precio || 0);
        const cantidad = safeParseFloat(detalle.cantidad || 0);
        const subTotalExistente = safeParseFloat(detalle.subTotal || 0);
        
        // Calcular el subtotal basado en precio del producto y cantidad
        const subTotalCalculado = precioProducto * cantidad;
        
        // Usar el subtotal existente si es mayor a 0, sino calcularlo
        const subTotal = subTotalExistente > 0 ? subTotalExistente : subTotalCalculado;
        
        const productoData = {
            codProducto: detalle.codProducto,
            nombre: detalle.producto?.nombre || 'Producto no encontrado',
            descripcion: detalle.producto?.descripcion || '',
            imagen: detalle.producto?.imagenProducto || '',
            precio: precioProducto, // Precio del producto, no del detalle
            stock: safeParseFloat(detalle.producto?.stock || 0) + cantidad, // Stock actual + cantidad vendida
            cantidad: cantidad,
            subTotal: subTotal
        };
        
        console.log('Producto procesado:', productoData);
        return productoData;
    });
};

// Inicializar el formulario
const form = useForm({
    fechaVenta: props.venta.fechaVenta ? new Date(props.venta.fechaVenta).toISOString().split('T')[0] : new Date().toISOString().split('T')[0],
    codPagoF: props.venta.pago?.metodoPago || props.venta.codPagoF || '',
    codClienteF: props.venta.usuarios_involucrados?.find(u => u.codTipoUsuarioF === 1)?.codigo || '',
    productos: getInitialProductos(),
    total: safeParseFloat(props.venta.total)
});

console.log('Formulario inicializado:', form.productos);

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
        const cantidad = safeParseFloat(producto.cantidad);
        const precio = safeParseFloat(producto.precio);
        const subtotal = cantidad * precio;
        
        // Actualizar el subtotal del producto
        producto.subTotal = subtotal;
        
        return total + subtotal;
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
    const stock = safeParseFloat(producto.stock);
    console.log('Seleccionando producto:', producto, 'Stock:', stock);
    
    if (stock <= 0) {
        alert('Este producto no tiene stock disponible');
        return;
    }

    const productoExistente = form.productos.find(p => p.codProducto === producto.codProducto);
    
    if (!productoExistente) {
        const nuevoProducto = {
            codProducto: producto.codProducto,
            nombre: producto.nombre,
            descripcion: producto.descripcion,
            imagen: producto.imagen,
            precio: safeParseFloat(producto.precio),
            stock: stock,
            cantidad: 1,
            subTotal: safeParseFloat(producto.precio)
        };
        console.log('Agregando nuevo producto:', nuevoProducto);
        form.productos.push(nuevoProducto);
    } else {
        console.log('Producto existente:', productoExistente);
        if (productoExistente.cantidad >= stock) {
            alert(`No hay suficiente stock. Stock disponible: ${stock}`);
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

// Funciones para productos
const removerProducto = (index) => {
    console.log('Eliminando producto en índice:', index);
    form.productos.splice(index, 1);
};

const actualizarSubtotal = (producto) => {
    const cantidad = safeParseFloat(producto.cantidad);
    const precio = safeParseFloat(producto.precio);
    producto.subTotal = cantidad * precio;
    console.log('Actualizando subtotal:', { cantidad, precio, subTotal: producto.subTotal });
};

const incrementarCantidad = (producto) => {
    const stock = safeParseFloat(producto.stock);
    console.log('Incrementando cantidad:', producto, 'Stock:', stock);
    
    if (producto.cantidad >= stock) {
        alert(`No hay suficiente stock. Stock disponible: ${stock}`);
        return;
    }
    producto.cantidad += 1;
    actualizarSubtotal(producto);
};

const decrementarCantidad = (producto) => {
    console.log('Decrementando cantidad:', producto);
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
    const safeAmount = safeParseFloat(amount);
    return `Bs. ${safeAmount.toFixed(2)}`;
};

const submit = () => {
    console.log('Enviando formulario:', {
        ...form.data(),
        productos: form.productos.map(p => ({
            codProducto: p.codProducto,
            cantidad: safeParseFloat(p.cantidad),
            precio: safeParseFloat(p.precio),
            subTotal: safeParseFloat(p.subTotal)
        }))
    });
    
    form.put(route('ventas.update', props.venta.codVenta), {
        preserveScroll: true,
        onSuccess: () => {
            // No resetear el formulario en edición
        }
    });
};

// Watcher para debug
watch(() => form.productos, (newProductos) => {
    console.log('Productos actualizados:', newProductos.map(p => ({
        nombre: p.nombre,
        cantidad: p.cantidad,
        precio: p.precio,
        subTotal: p.subTotal
    })));
}, { deep: true });

watch(totalVenta, (newTotal) => {
    console.log('Total actualizado:', newTotal);
});

// Inicializar productos filtrados
onMounted(() => {
    productosFiltrados.value = props.productos;
    clientesFiltrados.value = props.usuarios;
});
</script>

<template>
    <plantillamenudir :auth="$page.props.auth" />
    <AppLayout title="Editar Venta">
        <Head title="Editar Venta" />
        
        <template #header>
            <div class="flex justify-between items-center">
                <div class="flex items-center space-x-3">
                    <div class="header-icon bg-yellow-500">
                        <i class="fas fa-edit text-white text-lg"></i>
                    </div>
                    <div>
                        <h1 class="page-title">Editar Venta #{{ venta.codVenta }}</h1>
                        <p class="page-subtitle">Modificar información de la venta existente</p>
                    </div>
                </div>
                
                <Link 
                    :href="route('ventas.show', venta.codVenta)" 
                    class="btn-secondary"
                >
                    <i class="fas fa-arrow-left text-xs"></i>
                    Volver a Detalles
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
                <div class="card-header-create bg-yellow-600">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-2">
                            <i class="fas fa-edit text-white text-sm"></i>
                            <h2 class="card-title-create">Editar Venta #{{ venta.codVenta }}</h2>
                        </div>
                        <div class="card-badge">
                            <span class="badge-text">Editando</span>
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

                    <!-- Información de la Venta Original -->
                    <div class="mb-6 p-4 bg-blue-50 border border-blue-200 rounded-lg">
                        <div class="flex items-center space-x-2 mb-2">
                            <i class="fas fa-info-circle text-blue-500"></i>
                            <h4 class="text-sm font-semibold text-blue-800">Información Original</h4>
                        </div>
                        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 text-sm">
                            <div>
                                <span class="text-blue-600 font-medium">Fecha:</span>
                                <span class="ml-2">{{ new Date(venta.fechaVenta).toLocaleDateString('es-ES') }}</span>
                            </div>
                            <div>
                                <span class="text-blue-600 font-medium">Método Pago:</span>
                                <span class="ml-2">{{ venta.pago?.metodoPago }}</span>
                            </div>
                            <div>
                                <span class="text-blue-600 font-medium">Total Original:</span>
                                <span class="ml-2">{{ formatCurrency(venta.total) }}</span>
                            </div>
                            <div>
                                <span class="text-blue-600 font-medium">Productos:</span>
                                <span class="ml-2">{{ venta.detalles?.length || 0 }}</span>
                            </div>
                        </div>
                    </div>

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

                            <!-- Lista de Productos Seleccionados -->
                            <div v-if="form.productos.length > 0" class="border rounded-lg overflow-hidden">
                                <table class="min-w-full divide-y divide-gray-200">
                                    <thead class="bg-gray-50">
                                        <tr>
                                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                                Producto
                                            </th>
                                            <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">
                                                Cantidad
                                            </th>
                                            <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                                                Precio Unit.
                                            </th>
                                            <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                                                Subtotal
                                            </th>
                                            <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">
                                                Acciones
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody class="bg-white divide-y divide-gray-200">
                                        <tr v-for="(producto, index) in form.productos" :key="index">
                                            <td class="px-4 py-3">
                                                <div class="flex items-center space-x-3">
                                                    <div class="flex-shrink-0">
                                                        <img 
                                                            v-if="getImageUrl(producto.imagen)" 
                                                            :src="getImageUrl(producto.imagen)" 
                                                            :alt="producto.nombre"
                                                            class="h-10 w-10 rounded-lg object-cover"
                                                            @error="(e) => e.target.style.display = 'none'"
                                                        />
                                                        <div v-else class="h-10 w-10 bg-gray-200 rounded-lg flex items-center justify-center">
                                                            <i class="fas fa-box text-gray-400"></i>
                                                        </div>
                                                    </div>
                                                    <div>
                                                        <div class="text-sm font-medium text-gray-900">
                                                            {{ producto.nombre }}
                                                        </div>
                                                        <div class="text-xs text-gray-500">
                                                            Stock: {{ producto.stock }}
                                                        </div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="px-4 py-3 whitespace-nowrap text-center">
                                                <div class="flex items-center justify-center space-x-2">
                                                    <button
                                                        type="button"
                                                        @click="decrementarCantidad(producto)"
                                                        class="w-6 h-6 rounded-full bg-gray-200 flex items-center justify-center hover:bg-gray-300 transition-colors"
                                                        :disabled="producto.cantidad <= 1"
                                                        :class="{ 'opacity-50 cursor-not-allowed': producto.cantidad <= 1 }"
                                                    >
                                                        <i class="fas fa-minus text-xs"></i>
                                                    </button>
                                                    <span class="text-sm font-medium w-8 text-center">
                                                        {{ producto.cantidad }}
                                                    </span>
                                                    <button
                                                        type="button"
                                                        @click="incrementarCantidad(producto)"
                                                        class="w-6 h-6 rounded-full bg-gray-200 flex items-center justify-center hover:bg-gray-300 transition-colors"
                                                        :disabled="producto.cantidad >= producto.stock"
                                                        :class="{ 'opacity-50 cursor-not-allowed': producto.cantidad >= producto.stock }"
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
                                                    class="text-red-600 hover:text-red-800 transition-colors"
                                                    title="Eliminar producto"
                                                >
                                                    <i class="fas fa-trash text-xs"></i>
                                                </button>
                                            </td>
                                        </tr>
                                    </tbody>
                                    <tfoot class="bg-gray-50">
                                        <tr>
                                            <td colspan="3" class="px-4 py-3 text-right text-sm font-medium">
                                                TOTAL GENERAL:
                                            </td>
                                            <td colspan="2" class="px-4 py-3 text-right text-sm font-semibold text-green-600">
                                                {{ formatCurrency(totalVenta) }}
                                            </td>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>

                            <div v-else class="text-center py-8 border-2 border-dashed border-gray-300 rounded-lg">
                                <i class="fas fa-boxes text-gray-400 text-4xl mb-3"></i>
                                <p class="text-gray-500">No hay productos agregados</p>
                                <p class="text-sm text-gray-400">Haz clic en "Buscar Productos" para agregar productos a la venta</p>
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
                                :href="route('ventas.show', venta.codVenta)" 
                                class="btn-secondary"
                            >
                                <i class="fas fa-times text-xs"></i>
                                Cancelar
                            </Link>
                            
                            <PrimaryButton 
                                type="submit"
                                class="btn-primary bg-yellow-600 hover:bg-yellow-700"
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
                                    Actualizar Venta - {{ formatCurrency(totalVenta) }}
                                </span>
                            </PrimaryButton>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Los modales se mantienen igual pero con las funciones seguras -->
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
                                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Stock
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
                                                    <div class="text-xs text-gray-500">
                                                        {{ producto.descripcion || 'Sin descripción' }}
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-4 py-3 text-sm" :class="safeParseFloat(producto.stock) <= 0 ? 'text-red-600 font-semibold' : 'text-gray-500'">
                                            {{ producto.stock }}
                                            <span v-if="safeParseFloat(producto.stock) <= 0" class="text-xs">(Sin stock)</span>
                                        </td>
                                        <td class="px-4 py-3 text-right text-sm font-semibold text-green-600">
                                            {{ formatCurrency(producto.precio) }}
                                        </td>
                                        <td class="px-4 py-3 text-center">
                                            <button
                                                @click="seleccionarProducto(producto)"
                                                class="btn-primary text-xs py-2 px-4 transition-colors"
                                                :class="{
                                                    'bg-green-600 hover:bg-green-700': form.productos.find(p => p.codProducto === producto.codProducto),
                                                    'bg-gray-400 cursor-not-allowed': safeParseFloat(producto.stock) <= 0
                                                }"
                                                :disabled="safeParseFloat(producto.stock) <= 0"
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
            
        </div>
    </AppLayout>
</template>