<script setup>
import { Head, Link, usePage } from '@inertiajs/vue3';
import { ref, computed, onMounted } from 'vue';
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
const isScrolled = ref(false);

// Computed properties
const filteredProducts = computed(() => {
    let filtered = productos.value;

    // Filtrar por búsqueda
    if (searchQuery.value) {
        filtered = filtered.filter(producto =>
            producto.nombre.toLowerCase().includes(searchQuery.value.toLowerCase()) ||
            producto.descripcion.toLowerCase().includes(searchQuery.value.toLowerCase())
        );
    }

    // Filtrar por categoría
    if (selectedCategory.value !== 'all') {
        filtered = filtered.filter(producto =>
            producto.codCategoriaF == selectedCategory.value
        );
    }

    // Ordenar
    switch (sortBy.value) {
        case 'price_asc':
            filtered = [...filtered].sort((a, b) => a.precio - b.precio);
            break;
        case 'price_desc':
            filtered = [...filtered].sort((a, b) => b.precio - a.precio);
            break;
        case 'name':
        default:
            filtered = [...filtered].sort((a, b) => a.nombre.localeCompare(b.nombre));
            break;
    }

    return filtered;
});

const cartTotal = computed(() => {
    return cart.value.reduce((total, item) => total + (item.precio * item.quantity), 0);
});

const cartItemsCount = computed(() => {
    return cart.value.reduce((total, item) => total + item.quantity, 0);
});

// Métodos
const addToCart = (producto) => {
    const existingItem = cart.value.find(item => item.codProducto === producto.codProducto);
    
    if (existingItem) {
        if (existingItem.quantity < producto.stock) {
            existingItem.quantity++;
            showToast(`${producto.nombre} agregado al carrito`);
        }
    } else {
        if (producto.stock > 0) {
            cart.value.push({
                ...producto,
                quantity: 1
            });
            showToast(`${producto.nombre} agregado al carrito`);
        }
    }
};

const removeFromCart = (productoId) => {
    const index = cart.value.findIndex(item => item.codProducto === productoId);
    if (index !== -1) {
        const removedItem = cart.value[index];
        cart.value.splice(index, 1);
        showToast(`${removedItem.nombre} eliminado del carrito`);
    }
};

const updateQuantity = (productoId, newQuantity) => {
    const item = cart.value.find(item => item.codProducto === productoId);
    if (item && newQuantity > 0 && newQuantity <= item.stock) {
        item.quantity = newQuantity;
    } else if (newQuantity === 0) {
        removeFromCart(productoId);
    }
};

const clearCart = () => {
    if (cart.value.length > 0) {
        cart.value = [];
        showToast('Carrito vaciado');
    }
};

const getCategoryName = (categoryId) => {
    const category = categorias.value.find(cat => cat.codCategoria == categoryId);
    return category ? category.nombre : 'Sin categoría';
};

const showToast = (message) => {
    // Crear elemento de toast
    const toast = document.createElement('div');
    toast.className = 'toast-notification';
    toast.textContent = message;
    document.body.appendChild(toast);
    
    // Mostrar toast
    setTimeout(() => {
        toast.classList.add('show');
    }, 10);
    
    // Ocultar y eliminar después de 3 segundos
    setTimeout(() => {
        toast.classList.remove('show');
        setTimeout(() => {
            document.body.removeChild(toast);
        }, 300);
    }, 3000);
};

// Efectos
onMounted(() => {
    // Animación de entrada
    const cards = document.querySelectorAll('.product-card');
    cards.forEach((card, index) => {
        card.style.animationDelay = `${index * 0.1}s`;
    });
    
    // Detectar scroll para cambiar estilo del header
    window.addEventListener('scroll', () => {
        isScrolled.value = window.scrollY > 50;
    });
});
</script>

<template>
     <plantillamenudir />
    <Head title="Tienda - GYM TEAM ESPARTANOS" />

    <!-- Header -->
    <header class="main-header" :class="{ 'scrolled': isScrolled }">
        <div class="header-container">
            <div class="logo-section">
                <Link href="/" class="logo-link">
                    <div class="logo">
                        <i class="fas fa-dumbbell"></i>
                        <span>GYM TEAM ESPARTANOS</span>
                    </div>
                </Link>
            </div>

            <div class="search-section">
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

            <div class="actions-section">
                <button 
                    @click="showCart = true" 
                    class="cart-button"
                    :class="{ 'has-items': cartItemsCount > 0 }"
                >
                    <i class="fas fa-shopping-cart"></i>
                    <span class="cart-count" v-if="cartItemsCount > 0">
                        {{ cartItemsCount }}
                    </span>
                </button>

                <Link :href="route('login')" class="auth-button">
                    <i class="fas fa-user"></i>
                    <span>Iniciar Sesión</span>
                </Link>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="main-content">

        <!-- Filters Section -->
        <section class="filters-section">
            <div class="filters-container">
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
                            {{ categoria.nombre }}
                        </option>
                    </select>
                </div>

                <div class="filter-group">
                    <label class="filter-label">
                        <i class="fas fa-sort"></i>
                        Ordenar por:
                    </label>
                    <select v-model="sortBy" class="filter-select">
                        <option value="name">Nombre</option>
                        <option value="price_asc">Precio: Menor a Mayor</option>
                        <option value="price_desc">Precio: Mayor a Menor</option>
                    </select>
                </div>

                <div class="results-count">
                    {{ filteredProducts.length }} productos encontrados
                </div>
            </div>
        </section>

        <!-- Products Grid -->
        <section class="products-section">
            <div class="section-header">
                <h2>Nuestros Productos</h2>
                <p>Descubre nuestra selección premium para tu entrenamiento</p>
            </div>
            
            <div class="products-container">
                <div 
                    v-for="producto in filteredProducts" 
                    :key="producto.codProducto"
                    class="product-card"
                >
                    <div class="product-image">
                        <img 
                            :src="`/storage/uploads/${producto.imagenProducto}`" 
                            :alt="producto.nombre"
                            @error="e => e.target.src = '/images/placeholder-product.jpg'"
                        >
                        <div class="product-badge" :class="producto.stock > 0 ? 'in-stock' : 'out-of-stock'">
                            {{ producto.stock > 0 ? 'En Stock' : 'Agotado' }}
                        </div>
                        <div class="product-overlay">
                            <button
                                @click="addToCart(producto)"
                                :disabled="producto.stock === 0"
                                class="quick-add-btn"
                                :class="{ 'disabled': producto.stock === 0 }"
                            >
                                <i class="fas fa-cart-plus"></i>
                                {{ producto.stock > 0 ? 'Agregar al Carrito' : 'Agotado' }}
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
                            <div class="product-stock">
                                <i class="fas fa-box"></i>
                                {{ producto.stock }} disponibles
                            </div>
                        </div>

                        <div class="product-footer">
                            <div class="product-price">
                                {{ producto.precioFormateado }}
                            </div>
                            <button
                                @click="addToCart(producto)"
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
                <button @click="clearCart" class="clear-cart-header-btn" v-if="cart.length > 0">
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
                        :src="`/storage/uploads/${item.imagenProducto}`" 
                        :alt="item.nombre"
                        class="cart-item-image"
                    >
                    
                    <div class="cart-item-details">
                        <h4>{{ item.nombre }}</h4>
                        <div class="cart-item-price">{{ item.precioFormateado }}</div>
                        
                        <div class="quantity-controls">
                            <button 
                                @click="updateQuantity(item.codProducto, item.quantity - 1)"
                                class="quantity-btn"
                            >
                                <i class="fas fa-minus"></i>
                            </button>
                            
                            <span class="quantity">{{ item.quantity }}</span>
                            
                            <button 
                                @click="updateQuantity(item.codProducto, item.quantity + 1)"
                                :disabled="item.quantity >= item.stock"
                                class="quantity-btn"
                            >
                                <i class="fas fa-plus"></i>
                            </button>
                        </div>
                    </div>

                    <button 
                        @click="removeFromCart(item.codProducto)"
                        class="remove-item"
                    >
                        <i class="fas fa-trash"></i>
                    </button>
                </div>
            </div>
        </div>

        <div class="cart-footer" v-if="cart.length > 0">
            <div class="cart-summary">
                <div class="cart-subtotal">
                    <span>Subtotal:</span>
                    <span>Bs {{ cartTotal.toFixed(2) }}</span>
                </div>
                <div class="cart-shipping">
                    <span>Envío:</span>
                    <span>Gratis</span>
                </div>
                <div class="cart-total">
                    <span>Total:</span>
                    <span class="total-amount">Bs {{ cartTotal.toFixed(2) }}</span>
                </div>
            </div>
            
            <div class="cart-actions">
                <Link :href="route('checkout')" class="checkout-btn">
                    <i class="fas fa-credit-card"></i>
                    Proceder al Pago
                </Link>
            </div>
        </div>
    </div>
</template>
<style scoped>
/* Estructura Principal */
.main-content {
    min-height: 100vh;
    background: linear-gradient(135deg, #fff7ed 0%, #fed7aa 100%);
    padding-top: 80px;
}

/* Header */
.main-header {
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    background: white;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
    z-index: 1000;
    transition: all 0.3s ease;
}

.main-header.scrolled {
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(10px);
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.15);
}

.header-container {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 1rem 2rem;
    max-width: 1400px;
    margin: 0 auto;
}

.logo-section {
    flex: 1;
}

.logo-link {
    text-decoration: none;
}

.logo {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    font-weight: 700;
    color: #ea580c;
    font-size: 1.25rem;
}

.logo i {
    font-size: 1.5rem;
}

.search-section {
    flex: 2;
    display: flex;
    justify-content: center;
}

.search-container {
    position: relative;
    width: 100%;
    max-width: 400px;
}

.search-icon {
    position: absolute;
    left: 1rem;
    top: 50%;
    transform: translateY(-50%);
    color: #6b7280;
}

.search-input {
    width: 100%;
    padding: 0.75rem 1rem 0.75rem 2.5rem;
    border: 2px solid #e5e7eb;
    border-radius: 8px;
    font-size: 0.9rem;
    transition: all 0.3s ease;
    background: white;
}

.search-input:focus {
    border-color: #ea580c;
    box-shadow: 0 0 0 3px rgba(234, 88, 12, 0.1);
    outline: none;
}

.actions-section {
    flex: 1;
    display: flex;
    justify-content: flex-end;
    align-items: center;
    gap: 1rem;
}

.cart-button {
    position: relative;
    background: white;
    border: 2px solid #e5e7eb;
    border-radius: 8px;
    padding: 0.6rem 1rem;
    cursor: pointer;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    gap: 0.5rem;
    font-weight: 500;
    color: #374151;
}

.cart-button:hover {
    border-color: #ea580c;
    color: #ea580c;
    transform: translateY(-1px);
}

.cart-button.has-items {
    border-color: #ea580c;
    background: #ea580c;
    color: white;
}

.cart-count {
    position: absolute;
    top: -8px;
    right: -8px;
    background: #dc2626;
    color: white;
    border-radius: 50%;
    width: 20px;
    height: 20px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 0.7rem;
    font-weight: 600;
}

.auth-button {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.6rem 1.2rem;
    background: linear-gradient(135deg, #ea580c, #c2410c);
    color: white;
    text-decoration: none;
    border-radius: 8px;
    font-weight: 600;
    font-size: 0.9rem;
    transition: all 0.3s ease;
    box-shadow: 0 4px 12px rgba(234, 88, 12, 0.3);
}

.auth-button:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 16px rgba(234, 88, 12, 0.4);
    color: white;
}

/* Filtros */
.filters-section {
    background: white;
    border-bottom: 1px solid #e5e7eb;
    padding: 1.5rem 0;
}

.filters-container {
    max-width: 1400px;
    margin: 0 auto;
    padding: 0 2rem;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 2rem;
    flex-wrap: wrap;
}

.filter-group {
    display: flex;
    align-items: center;
    gap: 0.75rem;
}

.filter-label {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    font-weight: 600;
    color: #374151;
    font-size: 0.9rem;
    white-space: nowrap;
}

.filter-select {
    padding: 0.6rem 1rem;
    border: 2px solid #e5e7eb;
    border-radius: 8px;
    background: white;
    font-size: 0.9rem;
    transition: all 0.3s ease;
    min-width: 180px;
}

.filter-select:focus {
    border-color: #ea580c;
    box-shadow: 0 0 0 3px rgba(234, 88, 12, 0.1);
    outline: none;
}

.results-count {
    color: #6b7280;
    font-size: 0.9rem;
    font-weight: 500;
}

/* Sección de Productos */
.products-section {
    max-width: 1400px;
    margin: 0 auto;
    padding: 3rem 2rem;
}

.section-header {
    text-align: center;
    margin-bottom: 3rem;
}

.section-header h2 {
    font-size: 2.5rem;
    font-weight: 700;
    color: #ea580c;
    margin-bottom: 0.5rem;
}

.section-header p {
    font-size: 1.1rem;
    color: #6b7280;
}

.products-container {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
    gap: 2rem;
}

/* Tarjetas de Producto */
.product-card {
    background: white;
    border-radius: 16px;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    border: 1px solid #e5e7eb;
    overflow: hidden;
    transition: all 0.3s ease;
    animation: fadeInUp 0.6s ease-out;
}

.product-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
}

.product-image {
    position: relative;
    height: 200px;
    overflow: hidden;
}

.product-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.3s ease;
}

.product-card:hover .product-image img {
    transform: scale(1.05);
}

.product-badge {
    position: absolute;
    top: 1rem;
    right: 1rem;
    padding: 0.4rem 0.8rem;
    border-radius: 6px;
    font-size: 0.7rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.product-badge.in-stock {
    background: #10b981;
    color: white;
}

.product-badge.out-of-stock {
    background: #dc2626;
    color: white;
}

.product-overlay {
    position: absolute;
    inset: 0;
    background: rgba(0, 0, 0, 0.7);
    display: flex;
    align-items: center;
    justify-content: center;
    opacity: 0;
    transition: opacity 0.3s ease;
}

.product-card:hover .product-overlay {
    opacity: 1;
}

.quick-add-btn {
    padding: 0.75rem 1.5rem;
    background: #ea580c;
    color: white;
    border: none;
    border-radius: 8px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.quick-add-btn:hover:not(.disabled) {
    background: #c2410c;
    transform: translateY(-2px);
}

.quick-add-btn.disabled {
    background: #6b7280;
    cursor: not-allowed;
}

/* Información del Producto */
.product-info {
    padding: 1.5rem;
}

.product-category {
    color: #ea580c;
    font-size: 0.8rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    margin-bottom: 0.5rem;
}

.product-title {
    font-size: 1.2rem;
    font-weight: 700;
    color: #374151;
    margin-bottom: 0.75rem;
    line-height: 1.4;
}

.product-description {
    color: #6b7280;
    font-size: 0.9rem;
    line-height: 1.5;
    margin-bottom: 1rem;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

.product-meta {
    margin-bottom: 1rem;
}

.product-stock {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    color: #6b7280;
    font-size: 0.8rem;
}

.product-footer {
    display: flex;
    align-items: center;
    justify-content: space-between;
}

.product-price {
    font-size: 1.5rem;
    font-weight: 700;
    color: #ea580c;
}

.add-to-cart-btn {
    padding: 0.6rem 1.2rem;
    background: linear-gradient(135deg, #ea580c, #c2410c);
    color: white;
    border: none;
    border-radius: 8px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    gap: 0.5rem;
    box-shadow: 0 4px 12px rgba(234, 88, 12, 0.3);
}

.add-to-cart-btn:hover:not(.disabled) {
    transform: translateY(-2px);
    box-shadow: 0 6px 16px rgba(234, 88, 12, 0.4);
}

.add-to-cart-btn.disabled {
    background: #6b7280;
    cursor: not-allowed;
    box-shadow: none;
}

/* Estado Vacío */
.empty-state {
    text-align: center;
    padding: 4rem 2rem;
    color: #6b7280;
}

.empty-icon {
    font-size: 4rem;
    color: #e5e7eb;
    margin-bottom: 1.5rem;
}

.empty-state h3 {
    font-size: 1.5rem;
    margin-bottom: 0.5rem;
    color: #374151;
}

.empty-state p {
    margin-bottom: 2rem;
}

.reset-filters-btn {
    padding: 0.75rem 1.5rem;
    background: #ea580c;
    color: white;
    border: none;
    border-radius: 8px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
}

.reset-filters-btn:hover {
    background: #c2410c;
    transform: translateY(-2px);
}

/* Carrito */
.cart-overlay {
    position: fixed;
    inset: 0;
    background: rgba(0, 0, 0, 0.5);
    z-index: 1999;
    opacity: 0;
    visibility: hidden;
    transition: all 0.3s ease;
}

.cart-overlay.active {
    opacity: 1;
    visibility: visible;
}

.cart-sidebar {
    position: fixed;
    top: 0;
    right: -400px;
    width: 380px;
    height: 100vh;
    background: white;
    box-shadow: -4px 0 20px rgba(0, 0, 0, 0.15);
    z-index: 2000;
    transition: right 0.3s ease;
    display: flex;
    flex-direction: column;
}

.cart-sidebar.active {
    right: 0;
}

.cart-header {
    padding: 1.5rem;
    border-bottom: 1px solid #e5e7eb;
    display: flex;
    align-items: center;
    justify-content: space-between;
    background: linear-gradient(135deg, #ea580c, #c2410c);
    color: white;
}

.cart-header h3 {
    font-size: 1.2rem;
    font-weight: 700;
}

.cart-header-actions {
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.clear-cart-header-btn {
    background: rgba(255, 255, 255, 0.2);
    color: white;
    border: none;
    padding: 0.4rem 0.8rem;
    border-radius: 6px;
    font-size: 0.8rem;
    cursor: pointer;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    gap: 0.25rem;
}

.clear-cart-header-btn:hover {
    background: rgba(255, 255, 255, 0.3);
}

.close-cart {
    background: none;
    border: none;
    color: white;
    font-size: 1.2rem;
    cursor: pointer;
    padding: 0.25rem;
    border-radius: 4px;
    transition: background 0.3s ease;
}

.close-cart:hover {
    background: rgba(255, 255, 255, 0.2);
}

.cart-content {
    flex: 1;
    overflow-y: auto;
    padding: 1rem;
}

.empty-cart {
    text-align: center;
    padding: 3rem 1rem;
    color: #6b7280;
}

.empty-cart-icon {
    font-size: 3rem;
    color: #e5e7eb;
    margin-bottom: 1rem;
}

.continue-shopping-btn {
    padding: 0.75rem 1.5rem;
    background: #ea580c;
    color: white;
    border: none;
    border-radius: 8px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
    margin-top: 1rem;
}

.continue-shopping-btn:hover {
    background: #c2410c;
    transform: translateY(-2px);
}

/* Items del Carrito */
.cart-items {
    space-y: 1rem;
}

.cart-item {
    display: flex;
    gap: 1rem;
    padding: 1rem;
    background: #f8fafc;
    border-radius: 8px;
    margin-bottom: 1rem;
}

.cart-item-image {
    width: 60px;
    height: 60px;
    object-fit: cover;
    border-radius: 6px;
}

.cart-item-details {
    flex: 1;
}

.cart-item-details h4 {
    font-size: 0.9rem;
    font-weight: 600;
    color: #374151;
    margin-bottom: 0.25rem;
}

.cart-item-price {
    color: #ea580c;
    font-weight: 600;
    font-size: 0.9rem;
    margin-bottom: 0.5rem;
}

.quantity-controls {
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.quantity-btn {
    width: 28px;
    height: 28px;
    border: 1px solid #e5e7eb;
    background: white;
    border-radius: 4px;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: all 0.3s ease;
    font-size: 0.7rem;
}

.quantity-btn:hover:not(:disabled) {
    border-color: #ea580c;
    color: #ea580c;
}

.quantity-btn:disabled {
    opacity: 0.5;
    cursor: not-allowed;
}

.quantity {
    font-weight: 600;
    min-width: 30px;
    text-align: center;
}

.remove-item {
    background: none;
    border: none;
    color: #dc2626;
    cursor: pointer;
    padding: 0.25rem;
    border-radius: 4px;
    transition: background 0.3s ease;
}

.remove-item:hover {
    background: rgba(220, 38, 38, 0.1);
}

/* Footer del Carrito */
.cart-footer {
    padding: 1.5rem;
    border-top: 1px solid #e5e7eb;
    background: #f8fafc;
}

.cart-summary {
    space-y: 0.75rem;
    margin-bottom: 1.5rem;
}

.cart-subtotal, .cart-shipping, .cart-total {
    display: flex;
    justify-content: space-between;
    align-items: center;
    font-size: 0.9rem;
}

.cart-subtotal, .cart-shipping {
    color: #6b7280;
}

.cart-total {
    font-weight: 700;
    color: #374151;
    font-size: 1.1rem;
    padding-top: 0.75rem;
    border-top: 1px solid #e5e7eb;
}

.total-amount {
    color: #ea580c;
    font-size: 1.2rem;
}

.checkout-btn {
    width: 100%;
    padding: 1rem 1.5rem;
    background: linear-gradient(135deg, #ea580c, #c2410c);
    color: white;
    border: none;
    border-radius: 8px;
    font-weight: 600;
    font-size: 1rem;
    cursor: pointer;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0.5rem;
    box-shadow: 0 4px 12px rgba(234, 88, 12, 0.3);
}

.checkout-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 16px rgba(234, 88, 12, 0.4);
}

/* Notificaciones Toast */
.toast-notification {
    position: fixed;
    bottom: 2rem;
    right: 2rem;
    background: #10b981;
    color: white;
    padding: 1rem 1.5rem;
    border-radius: 8px;
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
    z-index: 3000;
    transform: translateY(100px);
    opacity: 0;
    transition: all 0.3s ease;
}

.toast-notification.show {
    transform: translateY(0);
    opacity: 1;
}

/* Animaciones */
@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* Responsive */
@media (max-width: 1024px) {
    .header-container {
        padding: 1rem;
    }
    
    .filters-container {
        padding: 0 1rem;
        gap: 1rem;
    }
    
    .products-section {
        padding: 2rem 1rem;
    }
    
    .products-container {
        grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
        gap: 1.5rem;
    }
}

@media (max-width: 768px) {
    .header-container {
        flex-direction: column;
        gap: 1rem;
        padding: 1rem;
    }
    
    .logo-section, .search-section, .actions-section {
        width: 100%;
        justify-content: center;
    }
    
    .filters-container {
        flex-direction: column;
        align-items: stretch;
        gap: 1rem;
    }
    
    .filter-group {
        justify-content: space-between;
    }
    
    .cart-sidebar {
        width: 100%;
        right: -100%;
    }
    
    .section-header h2 {
        font-size: 2rem;
    }
}

@media (max-width: 480px) {
    .products-container {
        grid-template-columns: 1fr;
    }
    
    .product-footer {
        flex-direction: column;
        gap: 1rem;
        align-items: stretch;
    }
    
    .add-to-cart-btn {
        justify-content: center;
    }
    
    .cart-item {
        flex-direction: column;
        text-align: center;
    }
    
    .cart-item-image {
        align-self: center;
    }
    
    .quantity-controls {
        justify-content: center;
    }
}
</style>