<script setup>
import { Head, Link, usePage } from '@inertiajs/vue3';
import { ref, computed, onMounted, watch } from 'vue';
import plantillamenudir from '@/Layouts/plantillamenudir.vue';

const { props } = usePage();
const productos = ref(props.productos || []);
const categorias = ref(props.categorias || []);

// Estados reactivos
const searchQuery = ref('');
const selectedCategory = ref('all');
const sortBy = ref('name');
const cart = ref([]);
const showCart = ref(false);

// URLs
const placeholderImage = '/images/placeholder-product.jpg';

// Computed properties optimizadas
const filteredProducts = computed(() => {
    let filtered = productos.value;

    if (searchQuery.value) {
        const query = searchQuery.value.toLowerCase();
        filtered = filtered.filter(p => 
            p.nombre.toLowerCase().includes(query) ||
            p.descripcion.toLowerCase().includes(query)
        );
    }

    if (selectedCategory.value !== 'all') {
        filtered = filtered.filter(p => p.codCategoriaF == selectedCategory.value);
    }

    // Ordenamiento optimizado
    const sortMethods = {
        price_asc: (a, b) => a.precio - b.precio,
        price_desc: (a, b) => b.precio - a.precio,
        name: (a, b) => a.nombre.localeCompare(b.nombre)
    };

    return [...filtered].sort(sortMethods[sortBy.value] || sortMethods.name);
});

const cartTotal = computed(() => 
    cart.value.reduce((total, item) => total + (item.precio * item.quantity), 0)
);

const cartItemsCount = computed(() => 
    cart.value.reduce((total, item) => total + item.quantity, 0)
);

// AGREGAR: Función para limpiar el carrito
const limpiarCarrito = () => {
    cart.value = [];
    localStorage.removeItem('tienda_cart');
    sessionStorage.removeItem('carrito_compra');
    console.log('Carrito limpiado después de compra exitosa');
};

// Métodos optimizados
const cartActions = {
    add: (producto) => {
        const existing = cart.value.find(item => item.codProducto === producto.codProducto);
        
        if (existing) {
            if (existing.quantity < producto.stock) {
                existing.quantity++;
                showToast(`${producto.nombre} agregado al carrito`);
            } else {
                showToast('Stock insuficiente', 'error');
            }
        } else if (producto.stock > 0) {
            cart.value.push({ ...producto, quantity: 1 });
            showToast(`${producto.nombre} agregado al carrito`);
        } else {
            showToast('Producto agotado', 'error');
        }
    },

    remove: (productoId) => {
        const index = cart.value.findIndex(item => item.codProducto === productoId);
        if (index !== -1) {
            const removed = cart.value.splice(index, 1)[0];
            showToast(`${removed.nombre} eliminado del carrito`);
        }
    },

    update: (productoId, newQuantity) => {
        const item = cart.value.find(item => item.codProducto === productoId);
        if (!item) return;

        if (newQuantity > 0 && newQuantity <= item.stock) {
            item.quantity = newQuantity;
        } else if (newQuantity === 0) {
            cartActions.remove(productoId);
        } else {
            showToast('Stock insuficiente', 'error');
        }
    },

    clear: () => {
        if (cart.value.length > 0) {
            cart.value = [];
            showToast('Carrito vaciado');
        }
    }
};

const getCategoryName = (categoryId) => 
    categorias.value.find(cat => cat.codCategoria == categoryId)?.nombre || 'Sin categoría';

const handleImageError = (event) => {
    event.target.src = placeholderImage;
};

const irADetalleCompra = () => {
    if (cart.value.length === 0) {
        showToast('El carrito está vacío', 'error');
        return;
    }
    
    const carritoData = {
        productos: cart.value,
        timestamp: Date.now()
    };
    sessionStorage.setItem('carrito_compra', JSON.stringify(carritoData));
    
    // Usa la nueva ruta
    window.location.href = route('tienda.detalle-compra');
};

const showToast = (message, type = 'success') => {
    const toast = document.createElement('div');
    toast.className = `toast-notification ${type}`;
    toast.textContent = message;
    document.body.appendChild(toast);
    
    setTimeout(() => toast.classList.add('show'), 10);
    setTimeout(() => {
        toast.classList.remove('show');
        setTimeout(() => toast.remove(), 300);
    }, 3000);
};

// Efectos
onMounted(() => {
    const cards = document.querySelectorAll('.product-card');
    cards.forEach((card, index) => {
        card.style.animationDelay = `${index * 0.1}s`;
    });

    try {
        const savedCart = localStorage.getItem('tienda_cart');
        if (savedCart) cart.value = JSON.parse(savedCart);
    } catch (e) {
        console.error('Error loading cart:', e);
        cart.value = [];
    }

    if (props.flash && props.flash.success) {
        if (props.flash.success.includes('Compra realizada') || 
            props.flash.success.includes('exitosa') || 
            props.flash.success.includes('éxito')) {
            
            limpiarCarrito();
            
            showToast(props.flash.success, 'success');
        }
    }

    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.get('compra_exitosa') === 'true') {
        limpiarCarrito();
        showToast('¡Compra realizada exitosamente!', 'success');
    }
});

// Persistencia del carrito
watch(cart, (newCart) => {
    localStorage.setItem('tienda_cart', JSON.stringify(newCart));
}, { deep: true });
</script>

<template>
    <Head title="Tienda" />
    <plantillamenudir :auth="$page.props.auth" />

    <main class="main-content">

        <div v-if="props.flash && props.flash.success" class="flash-message success">
            <i class="fas fa-check-circle"></i>
            {{ props.flash.success }}
        </div>

        <div v-if="props.flash && props.flash.error" class="flash-message error">
            <i class="fas fa-exclamation-triangle"></i>
            {{ props.flash.error }}
        </div>

        <!-- Filters Section unificada -->
        <section class="filters-section">
            <div class="filters-container">
                <!-- Buscador -->
                <div class="search-group">
                    <div class="search-container">
                        <i class="fas fa-search search-icon"></i>
                        <input
                            v-model="searchQuery"
                            type="text"
                            placeholder="Buscar productos..."
                            class="search-input"
                        >
                    </div>
                </div>

                <!-- Filtros -->
                <div class="filter-group">
                    <label class="filter-label">
                        <i class="fas fa-filter"></i>
                        Categoría:
                    </label>
                    <select v-model="selectedCategory" class="filter-select">
                        <option value="all">Todas las categorías</option>
                        <option 
                            v-for="categoria in categorias" 
                            :key="categoria.codCategoria"
                            :value="categoria.codCategoria"
                        >
                            {{ categoria.nombre }} ({{ categoria.productos_count }})
                        </option>
                    </select>
                </div>

                <div class="filter-group">
                    <label class="filter-label">
                        <i class="fas fa-sort"></i>
                        Ordenar por:
                    </label>
                    <select v-model="sortBy" class="filter-select">
                        <option value="name">Nombre A-Z</option>
                        <option value="price_asc">Precio: Menor a Mayor</option>
                        <option value="price_desc">Precio: Mayor a Menor</option>
                    </select>
                </div>

                <!-- Carrito y resultados -->
                <div class="actions-group">
                    <button 
                        @click="showCart = true" 
                        class="cart-button"
                        :class="{ 'has-items': cartItemsCount > 0 }"
                    >
                        <i class="fas fa-shopping-cart"></i>
                        <span class="cart-text">Carrito</span>
                        <span class="cart-count" v-if="cartItemsCount > 0">
                            {{ cartItemsCount }}
                        </span>
                    </button>

                    <div class="results-count">
                        <span class="count">{{ filteredProducts.length }}</span>
                        <span class="text">productos</span>
                    </div>
                </div>
            </div>
        </section>

        <!-- Products Grid -->
        <section class="products-section">
            <div class="products-container">
                <div 
                    v-for="producto in filteredProducts" 
                    :key="producto.codProducto"
                    class="product-card"
                >
                    <div class="product-image">
                        <img 
                            :src="producto.imagenProducto" 
                            :alt="producto.nombre"
                            @error="handleImageError"
                            loading="lazy"
                        >
                        <div class="product-badge" :class="producto.stock > 0 ? 'in-stock' : 'out-of-stock'">
                            {{ producto.stock > 0 ? 'En Stock' : 'Agotado' }}
                        </div>
                        <div class="product-overlay">
                            <button
                                @click="cartActions.add(producto)"
                                :disabled="producto.stock === 0"
                                class="quick-add-btn"
                                :class="{ 'disabled': producto.stock === 0 }"
                            >
                                <i class="fas fa-cart-plus"></i>
                                {{ producto.stock > 0 ? 'Agregar' : 'Agotado' }}
                            </button>
                        </div>
                    </div>

                    <div class="product-info">
                        <div class="product-category">
                            {{ getCategoryName(producto.codCategoriaF) }}
                        </div>
                        <h3 class="product-title">{{ producto.nombre }}</h3>
                        <p class="product-description">{{ producto.descripcion }}</p>
                        
                        <div class="product-meta">
                            <div class="product-stock" :class="{ 'low-stock': producto.stock < 10 && producto.stock > 0 }">
                                <i class="fas fa-box"></i>
                                {{ producto.stock }} disponibles
                            </div>
                        </div>

                        <div class="product-footer">
                            <div class="product-price">
                                {{ producto.precioFormateado }}
                            </div>
                            <button
                                @click="cartActions.add(producto)"
                                :disabled="producto.stock === 0"
                                class="add-to-cart-btn"
                                :class="{ 'disabled': producto.stock === 0 }"
                            >
                                <i class="fas fa-cart-plus"></i>
                                {{ producto.stock > 0 ? 'Agregar' : 'Agotado' }}
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Empty State -->
            <div v-if="filteredProducts.length === 0" class="empty-state">
                <i class="fas fa-search empty-icon"></i>
                <h3>No se encontraron productos</h3>
                <p>Intenta con otros términos de búsqueda o categorías</p>
                <button @click="searchQuery = ''; selectedCategory = 'all'" class="reset-filters-btn">
                    <i class="fas fa-refresh"></i>
                    Restablecer filtros
                </button>
            </div>
        </section>
    </main>

    <!-- Cart Sidebar -->
    <div class="cart-overlay" :class="{ 'active': showCart }" @click="showCart = false"></div>
    
    <div class="cart-sidebar" :class="{ 'active': showCart }">
        <div class="cart-header">
            <h3>Tu Carrito</h3>
            <div class="cart-header-actions">
                <button @click="cartActions.clear()" class="clear-cart-header-btn" v-if="cart.length > 0">
                    <i class="fas fa-trash"></i>
                    Vaciar
                </button>
                <button @click="showCart = false" class="close-cart">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        </div>

        <div class="cart-content">
            <div v-if="cart.length === 0" class="empty-cart">
                <i class="fas fa-shopping-cart empty-cart-icon"></i>
                <p>Tu carrito está vacío</p>
                <button @click="showCart = false" class="continue-shopping-btn">
                    Continuar Comprando
                </button>
            </div>

            <div v-else class="cart-items">
                <div 
                    v-for="item in cart" 
                    :key="item.codProducto"
                    class="cart-item"
                >
                    <img 
                        :src="item.imagenProducto" 
                        :alt="item.nombre"
                        class="cart-item-image"
                        @error="handleImageError"
                    >
                    
                    <div class="cart-item-details">
                        <h4>{{ item.nombre }}</h4>
                        <div class="cart-item-price">{{ item.precioFormateado }}</div>
                        
                        <div class="quantity-controls">
                            <button 
                                @click="cartActions.update(item.codProducto, item.quantity - 1)"
                                class="quantity-btn"
                            >
                                <i class="fas fa-minus"></i>
                            </button>
                            
                            <span class="quantity">{{ item.quantity }}</span>
                            
                            <button 
                                @click="cartActions.update(item.codProducto, item.quantity + 1)"
                                :disabled="item.quantity >= item.stock"
                                class="quantity-btn"
                            >
                                <i class="fas fa-plus"></i>
                            </button>
                        </div>
                    </div>

                    <button 
                        @click="cartActions.remove(item.codProducto)"
                        class="remove-item"
                    >
                        <i class="fas fa-trash"></i>
                    </button>
                </div>
            </div>
        </div>

        <div class="cart-footer" v-if="cart.length > 0">
            <div class="cart-summary">
                <div class="cart-total">
                    <span>Total:</span>
                    <span class="total-amount">Bs {{ cartTotal.toFixed(2) }}</span>
                </div>
            </div>
            
            <div class="cart-actions">
                <button 
                    @click="irADetalleCompra"
                    class="checkout-btn"
                >
                    <i class="fas fa-shopping-bag"></i>
                    Ir a comprar
                </button>
            </div>
        </div>
    </div>
</template>

