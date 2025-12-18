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
    auth: Object
});

// CORRECCIÓN: Usar el usuario autenticado correctamente
// En Laravel + Inertia, el usuario autenticado viene en $page.props.auth.user
const user = props.auth?.user;

// CORRECCIÓN: Obtener el código del usuario de diferentes formas posibles
const userCode = computed(() => {
    // Intentar diferentes propiedades donde podría estar el código
    return user?.codigo || user?.id || user?.code || user?.user_id;
});

const form = useForm({
    fechaCompra: new Date().toISOString().split('T')[0],
    codUsuarioF: userCode.value, // Usar el valor computado
    productos: []
});

// Estados para el modal de productos
const showModalProductos = ref(false);
const searchProducto = ref('');
const productosFiltrados = ref([]);

// CORRECCIÓN: Validaciones corregidas
const validateFechaCompra = computed(() => {
    return !!form.fechaCompra;
});

const validateUsuario = computed(() => {
    // CORRECCIÓN: Validación más robusta
    const hasUser = userCode.value != null && userCode.value !== '';
    console.log('🔍 Validación usuario:', { 
        userCode: userCode.value, 
        hasUser,
        user: user 
    });
    return hasUser;
});

const validateProductos = computed(() => {
    return form.productos.length > 0;
});

const isFormValid = computed(() => {
    const isValid = validateFechaCompra.value && validateUsuario.value && validateProductos.value;
    
    console.log('=== VALIDACIONES ===');
    console.log('Fecha:', form.fechaCompra, '->', validateFechaCompra.value);
    console.log('Usuario código:', userCode.value, '->', validateUsuario.value);
    console.log('Usuario objeto:', user);
    console.log('Productos:', form.productos.length, '->', validateProductos.value);
    console.log('TOTAL VÁLIDO:', isValid);
    console.log('====================');
    
    return isValid;
});

// Calcular total
const totalCompra = computed(() => {
    return form.productos.reduce((total, producto) => {
        return total + (producto.cantidad * producto.precio);
    }, 0);
});

// Inicializar productos filtrados
onMounted(() => {
    productosFiltrados.value = props.productos;
    
    // CORRECCIÓN: Asegurar que el usuario se asigne correctamente al montar
    if (userCode.value && !form.codUsuarioF) {
        form.codUsuarioF = userCode.value;
    }
    
    // Debug inicial del usuario
    console.log('🔍 DEBUG INICIAL:');
    console.log('Usuario auth:', user);
    console.log('Código usuario computado:', userCode.value);
    console.log('Form codUsuarioF:', form.codUsuarioF);
    console.log('Todas las props auth:', props.auth);
});

// Resto del código se mantiene igual...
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

// Abrir modal de productos
const abrirModalProductos = () => {
    productosFiltrados.value = props.productos;
    searchProducto.value = '';
    showModalProductos.value = true;
};

// Cerrar modal
const cerrarModalProductos = () => {
    showModalProductos.value = false;
    searchProducto.value = '';
};

// Seleccionar producto del modal
const seleccionarProducto = (producto) => {
    const productoExistente = form.productos.find(p => p.codProducto === producto.codProducto);
    
    if (!productoExistente) {
        form.productos.push({
            codProducto: producto.codProducto,
            nombre: producto.nombre,
            descripcion: producto.descripcion,
            imagen: producto.imagen,
            precio: producto.precio,
            cantidad: 1,
            subTotal: producto.precio
        });
    } else {
        productoExistente.cantidad += 1;
        actualizarSubtotal(productoExistente);
    }
    
    searchProducto.value = '';
};

// Remover producto de la lista
const removerProducto = (index) => {
    form.productos.splice(index, 1);
};

// Actualizar subtotal cuando cambia cantidad
const actualizarSubtotal = (producto) => {
    producto.subTotal = producto.cantidad * producto.precio;
};

// Incrementar cantidad
const incrementarCantidad = (producto) => {
    producto.cantidad += 1;
    actualizarSubtotal(producto);
};

// Decrementar cantidad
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
    // CORRECCIÓN: Asegurar que el usuario esté asignado antes de enviar
    if (!form.codUsuarioF && userCode.value) {
        form.codUsuarioF = userCode.value;
    }
    
    console.log('🚀 ENVIANDO FORMULARIO:', {
        fechaCompra: form.fechaCompra,
        codUsuarioF: form.codUsuarioF,
        productos: form.productos,
        userCode: userCode.value
    });
    
    form.post(route('compras.store'), {
        preserveScroll: true,
        onSuccess: () => {
            form.reset();
            form.productos = [];
            form.fechaCompra = new Date().toISOString().split('T')[0];
            form.codUsuarioF = userCode.value;
        }
    });
};

// Debug cuando cambian los valores
watch([() => form.fechaCompra, () => form.codUsuarioF, () => form.productos], () => {
    console.log('🔄 CAMBIOS DETECTADOS - Validación actual:', isFormValid.value);
});
</script>
<template>
    <plantillamenudir :auth="$page.props.auth"/>
    <AppLayout title="Registrar Compra">
        <Head title="Registrar Nueva Compra" />
        
        <template #header>
            <div class="flex justify-between items-center">
                <div class="flex items-center space-x-3">
                    <div class="header-icon bg-blue-500">
                        <i class="fas fa-shopping-cart text-white text-lg"></i>
                    </div>
                    <div>
                        <h1 class="page-title">Registrar Nueva Compra</h1>
                        <p class="page-subtitle">Registra una nueva compra de productos</p>
                    </div>
                </div>
                
                <Link 
                    :href="route('compras.index')" 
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
                <div class="card-header-create bg-blue-600">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-2">
                            <i class="fas fa-shopping-cart text-white text-sm"></i>
                            <h2 class="card-title-create">Información de la Compra</h2>
                        </div>
                        <div class="card-badge">
                            <span class="badge-text">Nueva Compra</span>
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
                        <!-- Primera fila: Fecha y Información del Usuario -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <!-- Campo Fecha -->
                            <div class="form-group">
                                <div class="form-label-container">
                                    <div class="form-label-indicator"></div>
                                    <label for="fechaCompra" class="form-label">
                                        Fecha de Compra
                                    </label>
                                    <span class="required-indicator">*</span>
                                </div>
                                
                                <div class="input-container">
                                    <div class="input-icon">
                                        <i class="fas fa-calendar text-gray-400 text-sm"></i>
                                    </div>
                                    <input
                                        id="fechaCompra"
                                        v-model="form.fechaCompra"
                                        type="date"
                                        class="form-input"
                                        :class="{
                                            'input-error': errors.fechaCompra,
                                            'input-success': form.fechaCompra && validateFechaCompra && !errors.fechaCompra
                                        }"
                                        required
                                    />
                                </div>
                                
                                <div class="form-feedback">
                                    <InputError v-if="errors.fechaCompra" :message="errors.fechaCompra" class="error-message" />
                                    
                                    <div v-if="form.fechaCompra && validateFechaCompra && !errors.fechaCompra" class="success-message flex items-center space-x-1">
                                        <i class="fas fa-check-circle text-xs"></i>
                                        <span>Fecha válida</span>
                                    </div>
                                </div>
                            </div>

                            <!-- Información del Usuario Logueado -->
                            <div class="form-group">
                                <div class="form-label-container">
                                    <div class="form-label-indicator"></div>
                                    <label class="form-label">
                                        Usuario Responsable
                                    </label>
                                    <span class="required-indicator">*</span>
                                </div>
                                
                                <div class="user-info-card">
                                    <div class="flex items-center space-x-3 p-3 bg-green-50 border border-green-200 rounded-lg">
                                        <div class="user-avatar bg-green-500">
                                            <i class="fas fa-user text-white text-sm"></i>
                                        </div>
                                        <div class="flex-1">
                                            <div class="text-sm font-semibold text-green-800">
                                                {{ auth?.user?.nombre }} {{ auth?.user?.apellidoPaterno }}
                                            </div>
                                            <div class="text-xs text-green-600">
                                                {{ auth?.user?.email }}
                                            </div>
                                            <div class="text-xs text-green-500 mt-1">
                                                <i class="fas fa-check-circle mr-1"></i>
                                                Encargado registrando la compra
                                            </div>
                                        </div>
                                        <div class="text-green-600">
                                            <i class="fas fa-lock text-sm"></i>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="form-feedback">
                                    <div class="success-message flex items-center space-x-1">
                                        <i class="fas fa-check-circle text-xs"></i>
                                        <span>Usuario autenticado correctamente</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Sección de Productos -->
                        <div class="form-group">
                            <div class="form-label-container">
                                <div class="form-label-indicator"></div>
                                <label class="form-label">
                                    Productos de la Compra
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
                                                            class="w-6 h-6 rounded-full bg-gray-200 flex items-center justify-center hover:bg-gray-300 transition-colors"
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
                                                <td colspan="3" class="px-4 py-3 text-right text-sm font-medium text-gray-900">
                                                    TOTAL GENERAL:
                                                </td>
                                                <td class="px-4 py-3 text-right text-lg font-bold text-green-600">
                                                    {{ formatCurrency(totalCompra) }}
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
                                <p class="text-sm text-gray-400 mt-1">Haz clic en "Buscar Productos" para agregar productos a la compra</p>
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
                                :href="route('compras.index')" 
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
                                    <span class="animate-pulse">Registrando...</span>
                                </span>
                                <span v-else>
                                    Registrar Compra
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
                                    title="Cerrar y volver al formulario"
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
                                            Descripción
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
                                                <div class="text-sm font-medium text-gray-900">
                                                    {{ producto.nombre }}
                                                    <div v-if="form.productos.find(p => p.codProducto === producto.codProducto)" 
                                                         class="text-xs text-green-600 font-normal">
                                                        ✓ Ya seleccionado
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-4 py-3 text-sm text-gray-500">
                                            {{ producto.descripcion || 'Sin descripción' }}
                                        </td>
                                        <td class="px-4 py-3 text-right text-sm font-semibold text-green-600">
                                            {{ formatCurrency(producto.precio) }}
                                        </td>
                                        <td class="px-4 py-3 text-center">
                                            <button
                                                @click="seleccionarProducto(producto)"
                                                class="btn-primary text-xs py-2 px-4 transition-colors"
                                                :class="{
                                                    'bg-green-600 hover:bg-green-700': form.productos.find(p => p.codProducto === producto.codProducto)
                                                }"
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
                    <div class="bg-gray-50 px-6 py-4 border-t">
                        <div class="flex justify-between items-center">
                            <span class="text-sm text-gray-500">
                                {{ productosFiltrados.length }} productos encontrados
                                <span v-if="searchProducto" class="text-blue-600">
                                    para "{{ searchProducto }}"
                                </span>
                            </span>
                            <div class="flex space-x-2">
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
            </div>
            <transition
                enter-active-class="transition ease-out duration-300"
                enter-from-class="opacity-0"
                enter-to-class="opacity-100"
            >
                <div v-if="form.processing" class="progress-indicator">
                    <div class="progress-spinner"></div>
                    <span class="progress-text">Procesando compra...</span>
                </div>
            </transition>
        </div>
    </AppLayout>
</template>

<style scoped>
.user-info-card {
    @apply w-full;
}

.user-avatar {
    @apply w-10 h-10 rounded-full flex items-center justify-center flex-shrink-0;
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

.min-w-0 {
    min-width: 0;
}
.overflow-x-auto {
    overflow-x: auto;
}

.table-fixed {
    table-layout: fixed;
}

.w-32 {
    width: 8rem;
}

.w-20 {
    width: 5rem;
}
</style>