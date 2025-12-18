<script setup>
import { Head, Link, router, useForm, usePage } from '@inertiajs/vue3';
import { ref, computed, onMounted, watch} from 'vue';
import plantillamenudir from '@/Layouts/plantillamenudir.vue';
import axios from 'axios';
const props = defineProps({
    metodosPago: Array,
    fechaActual: String,
    auth: Object,
    // AGREGAR ESTAS NUEVAS PROPS PARA EL QR
    qrImage: String,
    transactionId: String,
    message: String,
    metodo_pago: String,
    success: Boolean
});

const carrito = ref([]);
const metodoPagoSeleccionado = ref('QR');
const isLoading = ref(false);
const isLoadingQR = ref(false);
const errorMessage = ref('');
const qrData = ref({
    qrImage: null,
    transactionId: null,
    message: '',
    metodoPago: ''
});

// Datos del cliente para el pago
const clienteData = ref({
    tcRazonSocial: props.auth?.user ? `${props.auth.user.nombre} ${props.auth.user.apellidoPaterno} ${props.auth.user.apellidoMaterno}`.trim() : '',
    tcCiNit: props.auth?.user?.carnetIdentidad?.toString() || '',
    tnTelefono: props.auth?.user?.celular?.toString() || '',
    tcCorreo: props.auth?.user?.email || ''
});

// Usar useForm para manejar el envío de datos (maneja automáticamente CSRF)
const pagoForm = useForm({
    // Datos del pago
    productos: [],
    medio_pago: 'qr',
    tnMonto: 0,
    concepto: '',

    // Datos del cliente
    tcRazonSocial: '',
    tcCiNit: '',
    tnTelefono: '',
    tcCorreo: '',

    // Detalles adicionales
    taPedidoDetalle: []
});

// Función para cargar datos del perfil del usuario
const cargarDatosPerfil = () => {
    if (props.auth?.user) {
        clienteData.value.tcRazonSocial = nombreCompleto.value;
        clienteData.value.tcCiNit = props.auth.user.carnetIdentidad?.toString() || '';
        clienteData.value.tnTelefono = props.auth.user.celular?.toString() || '';
        clienteData.value.tcCorreo = props.auth.user.email || '';

        // También actualizar el formulario
        pagoForm.tcRazonSocial = clienteData.value.tcRazonSocial;
        pagoForm.tcCiNit = clienteData.value.tcCiNit;
        pagoForm.tnTelefono = clienteData.value.tnTelefono;
        pagoForm.tcCorreo = clienteData.value.tcCorreo;

        mostrarError('Datos del perfil cargados correctamente');
    } else {
        mostrarError('No se encontraron datos del usuario');
    }
};

const cargarCarrito = () => {
    try {
        const carritoData = sessionStorage.getItem('carrito_compra');
        if (carritoData) {
            const parsedData = JSON.parse(carritoData);
            const tiempoTranscurrido = Date.now() - parsedData.timestamp;
            if (tiempoTranscurrido < 10 * 60 * 1000) {
                carrito.value = parsedData.productos;

                // Actualizar el monto total en el formulario
                const total = carrito.value.reduce((sum, item) => sum + (item.precio * item.quantity), 0);
                pagoForm.tnMonto = total;
                pagoForm.concepto = `Compra de ${carrito.value.length} producto(s) - Tienda Online`;
            } else {
                sessionStorage.removeItem('carrito_compra');
                mostrarError('El carrito ha expirado. Por favor, agrega los productos nuevamente.');
            }
        }
    } catch (error) {
        console.error('Error al cargar carrito:', error);
    }
};

const mostrarError = (mensaje) => {
    errorMessage.value = mensaje;
    setTimeout(() => {
        errorMessage.value = '';
    }, 5000);
};

const subtotal = computed(() =>
    carrito.value.reduce((total, item) => total + (item.precio * item.quantity), 0)
);

const total = computed(() => subtotal.value);

const subtotalFormateado = computed(() =>
    'Bs ' + subtotal.value.toFixed(2)
);

const totalFormateado = computed(() =>
    'Bs ' + total.value.toFixed(2)
);

const handleImageError = (event) => {
    event.target.src = '/images/placeholder-product.jpg';
};

// Función para limpiar completamente el carrito
const limpiarCarrito = () => {
    sessionStorage.removeItem('carrito_compra');
    localStorage.removeItem('tienda_cart');
    carrito.value = [];
};

// Función para generar QR
const generarPagoDigital = async () => {
    if (isLoadingQR.value || carrito.value.length === 0) return;

    // Validar datos del cliente para pagos digitales
    if (!clienteData.value.tcRazonSocial || !clienteData.value.tcCiNit || !clienteData.value.tnTelefono) {
        mostrarError('Por favor complete todos los datos del cliente para generar el pago');
        return;
    }

    isLoadingQR.value = true;
    errorMessage.value = '';

    try {
        // Preparar datos del formulario
        pagoForm.productos = carrito.value.map(item => ({
            codProducto: item.codProducto,
            nombre: item.nombre,
            cantidad: item.quantity,
            precio: item.precio
        }));

        pagoForm.medio_pago = 'qr'; // Solo QR
        pagoForm.tnMonto = total.value;
        pagoForm.concepto = `Compra de ${carrito.value.length} producto(s) - Total: Bs ${total.value.toFixed(2)}`;

        // Datos del cliente
        pagoForm.tcRazonSocial = clienteData.value.tcRazonSocial;
        pagoForm.tcCiNit = clienteData.value.tcCiNit;
        pagoForm.tnTelefono = clienteData.value.tnTelefono;
        pagoForm.tcCorreo = clienteData.value.tcCorreo || 'cliente@tienda.com';

        // Preparar detalles del pedido
        pagoForm.taPedidoDetalle = [
            {
                "descripcion": pagoForm.concepto,
                "precioUnitario": parseFloat(pagoForm.tnMonto),
                "cantidad": 1,
                "unidadMedida": "unidad"
            }
        ];

        console.log('📦 Enviando datos al servidor:', pagoForm);

        // Usar useForm.post() que redirigirá a la misma vista con los datos del QR
        pagoForm.post(route('consumirServicio2'), {
            preserveScroll: true,
            onSuccess: (page) => {
                console.log('✅ Página recibida de Inertia:', page);
                const idTransaction = page.props.transactionId;
console.log('🔍 ID de Transacción recibido:', idTransaction);
                consultarTransaccion(idTransaction );
            },
            onError: (errors) => {
                console.error('❌ Errores del formulario:', errors);
                if (errors.message) {
                    mostrarError(errors.message);
                } else {
                    mostrarError('Error al generar el código de pago');
                }
            },
            onFinish: () => {
                isLoadingQR.value = false;
            }
        });

    } catch (error) {
        console.error('❌ Error completo al generar pago digital:', error);
        mostrarError(error.message || 'Error inesperado al conectar con el servicio de pagos');
        isLoadingQR.value = false;
    }
};
 // METODO PARA CONSULTAR TRANSACCION CADA 10 SEGUNDOS
function consultarTransaccion(nroTransaccion) {
  const intervalID = setInterval(async () => {
    try {
      const response = await axios.get(route('pagos.consultar'), {
        params: { nroTransaccion },
      });
console.log('🔄 Respuesta de consulta de transacción:', response.data.data?.values?.paymentStatus);
      if (response.data.data?.values?.paymentStatus == "2" || response.data.data?.values?.paymentStatus == 5) {
        clearInterval(intervalID);
        alert('✅ Su pedido fue pagado con éxito!');
        showModal.value = false;
      }
    } catch (error) {
      console.error('Error al consultar la transacción:', error);
    }
  }, 10000);
}

// Formulario para procesar la compra final
const compraForm = useForm({
    productos: [],
    metodoPago: '',
    total: 0,
    transactionId: null,
    clientCode: null
});

// Función para procesar la compra final
const procesarCompraFinal = () => {
    if (isLoading.value || carrito.value.length === 0) return;

    isLoading.value = true;
    errorMessage.value = '';

    // Preparar datos de la compra
    compraForm.productos = carrito.value.map(item => ({
        codProducto: item.codProducto,
        cantidad: item.quantity,
        precio: item.precio
    }));

    compraForm.metodoPago = metodoPagoSeleccionado.value;
    compraForm.total = total.value;

    // Incluir datos del pago digital si aplica
    if (metodoPagoSeleccionado.value === 'QR') {
        compraForm.transactionId = qrData.value.transactionId;
    }

    // Limpiar el carrito ANTES de enviar la solicitud
    limpiarCarrito();

    // Usar useForm para enviar la compra
    compraForm.post(route('tienda.procesar-compra'), {
        preserveScroll: true,
        onSuccess: () => {
            router.visit(route('cliente'));
        },
        onError: (errors) => {
            if (errors.message) {
                mostrarError(errors.message);
            } else if (errors.productos) {
                mostrarError('Error en los productos: ' + errors.productos[0]);
            } else if (errors.metodoPago) {
                mostrarError('Error en método de pago: ' + errors.metodoPago[0]);
            } else if (errors.total) {
                mostrarError('Error en el total: ' + errors.total[0]);
            } else {
                mostrarError('Error al procesar la compra. Por favor, intenta nuevamente.');
            }
        },
        onFinish: () => {
            isLoading.value = false;
        }
    });
};


const accionBotonPrincipal = computed(() => {
    if (metodoPagoSeleccionado.value === 'EFECTIVO') {
        return 'procesarCompraFinal';
    }

    // Si es QR, y el QR ya se recibió del servidor (props.success = true), la acción es finalizar.
    if (metodoPagoSeleccionado.value === 'QR' && qrData.value.qrImage) {
        return 'procesarCompraFinal';
    }

    // Si es QR, y el QR AÚN NO se ha generado.
    if (metodoPagoSeleccionado.value === 'QR' && !qrData.value.qrImage) {
        return 'generarPagoDigital';
    }

    return 'procesarCompraFinal';
});

const textoBotonPrincipal = computed(() => {
    if (accionBotonPrincipal.value === 'generarPagoDigital') {
        return 'Generar QR de Pago';
    }
    if (accionBotonPrincipal.value === 'procesarCompraFinal' && metodoPagoSeleccionado.value === 'QR') {
        return 'Finalizar Compra y Guardar Pedido';
    }
    return 'Confirmar Compra';
});


// Función para formatear el nombre completo
const nombreCompleto = computed(() => {
    if (!props.auth?.user) return '';
    const { nombre, apellidoPaterno, apellidoMaterno } = props.auth.user;
    return `${nombre || ''} ${apellidoPaterno || ''} ${apellidoMaterno || ''}`.trim();
});

// Computed para mostrar el texto del botón según el método seleccionado
const textoBotonPago = computed(() => {
    if (metodoPagoSeleccionado.value === 'QR') {
        return 'Generar QR de Pago';
    }
    return 'Confirmar Compra';
});

// Computed para mostrar el título del QR
const tituloQR = computed(() => {
    return 'Pago con QR';
});

onMounted(() => {
    cargarCarrito();

    // VERIFICAR SI HAY QR EN LAS PROPS (CUANDO SE REDIRIGE DESDE EL CONTROLADOR)
    if (props.qrImage && props.success) {
        qrData.value = {
            qrImage: props.qrImage,
            transactionId: props.transactionId,
            message: props.message,
            metodoPago: props.metodo_pago
        };
        console.log('✅ QR recibido desde el controlador:', qrData.value);
    }

    // Cargar datos del usuario automáticamente
    if (props.auth?.user) {
        cargarDatosPerfil();
    }
});

// Watcher para detectar cuando llegan las props del QR
watch(() => props.qrImage, (newQrImage) => {
    if (newQrImage && props.success) {
        qrData.value = {
            qrImage: newQrImage,
            transactionId: props.transactionId,
            message: props.message,
            metodoPago: props.metodo_pago
        };
        console.log('🔄 QR detectado en props:', qrData.value);
    }
});

// Watcher para sincronizar datos del cliente con el formulario
watch(clienteData, (newVal) => {
    pagoForm.tcRazonSocial = newVal.tcRazonSocial;
    pagoForm.tcCiNit = newVal.tcCiNit;
    pagoForm.tnTelefono = newVal.tnTelefono;
    pagoForm.tcCorreo = newVal.tcCorreo;
}, { deep: true });
</script>

<template>
    <Head title="Detalle de Compra">
        <meta name="csrf-token" :content="$page.props.csrf_token">
    </Head>
    <plantillamenudir :auth="$page.props.auth" />

    <main class="main-content">
        <div class="container">
            <div class="page-header">
                <h1 class="page-title">Detalle de Compra</h1>
                <p class="page-subtitle">Revisa y confirma tu compra</p>
                <div class="fecha-compra">
                    <i class="fas fa-calendar"></i>
                    Fecha: {{ fechaActual }}
                </div>

                <!-- Información del usuario logueado -->
                <div v-if="auth?.user" class="user-info-badge">
                    <i class="fas fa-user"></i>
                    Comprador: {{ nombreCompleto }}
                    <span v-if="auth.user.email">| {{ auth.user.email }}</span>
                </div>
            </div>

            <!-- Mostrar errores del formulario -->
            <div v-if="Object.keys(pagoForm.errors).length > 0" class="error-message">
                <i class="fas fa-exclamation-triangle"></i>
                <div>
                    <strong>Errores de validación:</strong>
                    <ul>
                        <li v-for="(error, field) in pagoForm.errors" :key="field">{{ error }}</li>
                    </ul>
                </div>
            </div>

            <div v-if="errorMessage" class="error-message">
                <i class="fas fa-exclamation-triangle"></i>
                {{ errorMessage }}
            </div>

            <div class="checkout-layout">
                <!-- COLUMNA IZQUIERDA: Formulario completo de pago digital -->
                <div class="left-column">
                    <div class="payment-form-section">
                        <!-- Selección de método de pago -->
                        <div class="payment-method-section">
                            <h3 class="section-title">
                                <i class="fas fa-credit-card"></i>
                                Método de Pago
                            </h3>
                            <div class="payment-options">
                                <label
                                    v-for="metodo in metodosPago"
                                    :key="metodo.value"
                                    class="payment-option"
                                >
                                    <input
                                        type="radio"
                                        v-model="metodoPagoSeleccionado"
                                        :value="metodo.value"
                                        class="payment-radio"
                                        :disabled="pagoForm.processing"
                                    >
                                    <span class="payment-label">
                                        <i
                                            :class="metodo.value === 'QR' ? 'fas fa-qrcode' : 'fas fa-money-bill-wave'"
                                            class="payment-icon"
                                        ></i>
                                        {{ metodo.label }}
                                    </span>
                                </label>
                            </div>
                        </div>

                        <!-- Formulario de datos del cliente para pago QR -->
                        <div v-if="metodoPagoSeleccionado === 'QR'" class="customer-data-section">
                            <h3 class="section-title">
                                <i class="fas fa-user-circle"></i>
                                Datos para el Pago QR
                            </h3>
                            <div class="customer-form">
                                <div class="form-row">
                                    <div class="form-group">
                                        <label for="tcRazonSocial">
                                            Nombre Completo *
                                            <span class="field-source" v-if="auth?.user">
                                                <i class="fas fa-check-circle"></i>
                                                Desde tu perfil
                                            </span>
                                        </label>
                                        <input
                                            type="text"
                                            id="tcRazonSocial"
                                            v-model="clienteData.tcRazonSocial"
                                            placeholder="Ingrese su nombre completo"
                                            required
                                            :disabled="pagoForm.processing"
                                        >
                                    </div>
                                    <div class="form-group">
                                        <label for="tcCiNit">
                                            CI/NIT *
                                            <span class="field-source" v-if="auth?.user?.carnetIdentidad">
                                                <i class="fas fa-check-circle"></i>
                                                Desde tu perfil
                                            </span>
                                        </label>
                                        <input
                                            type="text"
                                            id="tcCiNit"
                                            v-model="clienteData.tcCiNit"
                                            placeholder="Ingrese su CI o NIT"
                                            required
                                            :disabled="pagoForm.processing"
                                        >
                                    </div>
                                </div>
                                <div class="form-row">
                                    <div class="form-group">
                                        <label for="tnTelefono">
                                            Teléfono *
                                            <span class="field-source" v-if="auth?.user?.celular">
                                                <i class="fas fa-check-circle"></i>
                                                Desde tu perfil
                                            </span>
                                        </label>
                                        <input
                                            type="tel"
                                            id="tnTelefono"
                                            v-model="clienteData.tnTelefono"
                                            placeholder="Ej: 75540850"
                                            required
                                            :disabled="pagoForm.processing"
                                        >
                                    </div>
                                    <div class="form-group">
                                        <label for="tcCorreo">
                                            Correo Electrónico
                                            <span class="field-source" v-if="auth?.user?.email">
                                                <i class="fas fa-check-circle"></i>
                                                Desde tu perfil
                                            </span>
                                        </label>
                                        <input
                                            type="email"
                                            id="tcCorreo"
                                            v-model="clienteData.tcCorreo"
                                            placeholder="cliente@ejemplo.com"
                                            :disabled="pagoForm.processing"
                                        >
                                    </div>
                                </div>

                                <!-- Botón para usar datos del perfil -->
                                <div class="profile-actions" v-if="auth?.user">
                                    <button
                                        type="button"
                                        @click="cargarDatosPerfil"
                                        class="use-profile-data-btn"
                                        :disabled="pagoForm.processing"
                                    >
                                        <i class="fas fa-sync-alt"></i>
                                        Recargar datos de mi perfil
                                    </button>
                                </div>
                            </div>

                            <div class="actions-section">
                                <button
                                    @click="accionBotonPrincipal === 'generarPagoDigital' ? generarPagoDigital() : procesarCompraFinal()"
                                    :disabled="compraForm.processing || carrito.length === 0 || pagoForm.processing"
                                    class="confirm-button"
                                    :class="{
                                        'loading': compraForm.processing || pagoForm.processing,
                                        'disabled': carrito.length === 0
                                    }"
                                >
                                    <span v-if="!compraForm.processing && !pagoForm.processing">
                                        <i class="fas fa-check"></i>
                                        {{ textoBotonPrincipal }}
                                    </span>
                                    <span v-else>
                                        <i class="fas fa-spinner fa-spin"></i>
                                        {{ accionBotonPrincipal === 'generarPagoDigital' ? 'Generando QR...' : 'Procesando...' }}
                                    </span>
                                </button>
                            </div>

                            <!-- Sección del QR (se muestra dentro del formulario cuando está disponible) -->
                            <div v-if="qrData.qrImage" class="qr-display-section">
                                <h3 class="section-title">
                                    <i class="fas fa-qrcode"></i>
                                    {{ tituloQR }}
                                </h3>
                                <div class="qr-container">
                                    <img :src="qrData.qrImage" :alt="tituloQR" class="qr-image">
                                    <p class="qr-instructions">
                                        Escanee el código QR con su aplicación de banca móvil para realizar el pago
                                    </p>
                                    <div class="transaction-info">
                                        <p><strong>ID de Transacción:</strong> {{ qrData.transactionId }}</p>
                                        <p><strong>Total a Pagar:</strong> {{ totalFormateado }}</p>
                                        <p><strong>Cliente:</strong> {{ clienteData.tcRazonSocial }}</p>
                                        <p><strong>Método:</strong> QR Code</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Mensaje para pago en efectivo -->
                        <div v-if="metodoPagoSeleccionado === 'EFECTIVO'" class="efectivo-section">
                            <h3 class="section-title">
                                <i class="fas fa-money-bill-wave"></i>
                                Pago en Efectivo
                            </h3>
                            <div class="efectivo-info">
                                <p><i class="fas fa-info-circle"></i> Deberá realizar el pago en efectivo al momento de recibir su pedido.</p>
                                <p><i class="fas fa-clock"></i> Su pedido será preparado una vez confirme la compra.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- COLUMNA DERECHA: Productos, Resumen y Botones de acción -->
                <div class="right-column">
                    <!-- Productos en el Carrito -->
                    <div class="checkout-section">
                        <h2 class="section-title">Productos en el Carrito</h2>

                        <div v-if="carrito.length === 0" class="empty-cart">
                            <i class="fas fa-shopping-cart empty-icon"></i>
                            <h3>No hay productos en el carrito</h3>
                            <p>Agrega productos al carrito para continuar con la compra</p>
                            <Link :href="route('cliente')" class="back-shopping-btn">
                                <i class="fas fa-arrow-left"></i>
                                Volver a la Tienda
                            </Link>
                        </div>

                        <div v-else class="product-list">
                            <div
                                v-for="item in carrito"
                                :key="item.codProducto"
                                class="checkout-product"
                            >
                                <div class="product-image2">
                                    <img
                                        :src="item.imagenProducto"
                                        :alt="item.nombre"
                                        @error="handleImageError"
                                    >
                                </div>
                                <div class="product-details">
                                    <h3 class="product-name">{{ item.nombre }}</h3>
                                    <div class="product-info-grid">
                                        <div class="product-price">Precio: {{ item.precioFormateado }}</div>
                                        <div class="product-quantity">Cantidad: {{ item.quantity }}</div>
                                        <div class="product-stock" :class="{ 'low-stock': item.stock < 10 }">
                                            Stock: {{ item.stock }} disponibles
                                        </div>
                                    </div>
                                </div>
                                <div class="product-subtotal">
                                    <div class="subtotal-label">Subtotal:</div>
                                    <div class="subtotal-amount">
                                        Bs {{ (item.precio * item.quantity).toFixed(2) }}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Resumen de Compra con botones -->
                    <div class="summary-actions-section">
                        <div class="summary-section">
                            <h3 class="summary-title">Resumen de Compra</h3>
                            <div class="summary-total">
                                <span>Total a Pagar:</span>
                                <span class="total-amount">{{ totalFormateado }}</span>
                            </div>
                        </div>

                        <!-- Botones de acción en la columna derecha -->
                        <div class="actions-section">
                            <button
                                @click="confirmarCompra"
                                :disabled="compraForm.processing || carrito.length === 0"
                                class="confirm-button"
                                :class="{ 'loading': compraForm.processing, 'disabled': carrito.length === 0 }"
                            >
                                <span v-if="!compraForm.processing">
                                    <i class="fas fa-check"></i>
                                    Confirmar Compra
                                </span>
                                <span v-else>
                                    <i class="fas fa-spinner fa-spin"></i>
                                    Procesando...
                                </span>
                            </button>

                            <Link
                                :href="route('cliente')"
                                class="back-button"
                                :disabled="pagoForm.processing"
                            >
                                <i class="fas fa-arrow-left"></i>
                                Seguir Comprando
                            </Link>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
</template>
