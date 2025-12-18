<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';
import InputError from '@/Components/InputError.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import plantillamenudir from '@/Layouts/plantillamenudir.vue';
import { ref, computed } from 'vue';

const props = defineProps({
    errors: Object,
    categorias: Array
});

const form = useForm({
    codProducto: '',
    nombre: '',
    descripcion: '',
    precio: '',
    stock: '',
    codCategoriaF: '',
    imagenProducto: null
});

// Referencia para el input de archivo
const fileInput = ref(null);

// Validaciones computadas
const validateCodProducto = computed(() => {
    return form.codProducto.trim().length >= 2 && 
           form.codProducto.trim().length <= 50 &&
           /^[A-Za-z0-9\-_]+$/.test(form.codProducto);
});

const validateNombre = computed(() => {
    return form.nombre.trim().length >= 2 && 
           form.nombre.trim().length <= 100;
});

const validateDescripcion = computed(() => {
    return form.descripcion.length <= 255;
});

const validatePrecio = computed(() => {
    const precio = parseFloat(form.precio);
    return !isNaN(precio) && precio >= 0 && precio <= 999999.99;
});

const validateStock = computed(() => {
    const stock = parseInt(form.stock);
    return !isNaN(stock) && stock >= 0;
});

const validateCategoria = computed(() => {
    return form.codCategoriaF !== '';
});

const validateImagen = computed(() => {
    if (!form.imagenProducto) return true; // La imagen es opcional
    const validTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp'];
    const maxSize = 5 * 1024 * 1024; // 5MB
    return validTypes.includes(form.imagenProducto.type) && form.imagenProducto.size <= maxSize;
});

// Validación general del formulario
const isFormValid = computed(() => {
    return validateCodProducto.value && 
           validateNombre.value && 
           validateDescripcion.value && 
           validatePrecio.value && 
           validateStock.value && 
           validateCategoria.value &&
           validateImagen.value;
});

// Manejar selección de archivo
const handleFileSelect = (event) => {
    const file = event.target.files[0];
    if (file) {
        form.imagenProducto = file;
    }
};

// Remover imagen seleccionada
const removeImage = () => {
    form.imagenProducto = null;
    if (fileInput.value) {
        fileInput.value.value = '';
    }
};

// Formatear precio para mostrar
const formatPrecio = (value) => {
    if (!value) return '';
    return parseFloat(value).toFixed(2);
};

const submit = () => {
    form.post(route('producto.store'), {
        preserveScroll: true,
        onSuccess: () => {
            form.reset();
        }
    });
};
</script>

<template>
    <plantillamenudir :auth="$page.props.auth" />
    <AppLayout title="Crear Producto">
        <Head title="Crear Nuevo Producto" />
        
        <template #header>
            <div class="flex justify-between items-center">
                <div class="flex items-center space-x-3">
                    <div class="header-icon bg-blue-500">
                        <i class="fas fa-box text-white text-lg"></i>
                    </div>
                    <div>
                        <h1 class="page-title">Crear Nuevo Producto</h1>
                        <p class="page-subtitle">Agrega un nuevo producto al inventario</p>
                    </div>
                </div>
                
                <Link 
                    :href="route('producto.index')" 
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
                            <h2 class="card-title-create">Información del Producto</h2>
                        </div>
                        <div class="card-badge">
                            <span class="badge-text">Nuevo</span>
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
                    <form @submit.prevent="submit" class="form-create" enctype="multipart/form-data">
                        <!-- Primera fila: Código y Nombre -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <!-- Campo Código Producto -->
                            <div class="form-group">
                                <div class="form-label-container">
                                    <div class="form-label-indicator"></div>
                                    <label for="codProducto" class="form-label">
                                        Código del Producto
                                    </label>
                                    <span class="required-indicator">*</span>
                                </div>
                                
                                <div class="input-container">
                                    <div class="input-icon">
                                        <i class="fas fa-hashtag text-gray-400 text-sm"></i>
                                    </div>
                                    <input
                                        id="codProducto"
                                        v-model="form.codProducto"
                                        type="text"
                                        class="form-input"
                                        :class="{
                                            'input-error': errors.codProducto || (form.codProducto && !validateCodProducto),
                                            'input-success': form.codProducto && validateCodProducto
                                        }"
                                        placeholder="Ej: PROD001, PROT-WHEY..."
                                        required
                                    />
                                </div>
                                
                                <div class="form-feedback">
                                    <InputError v-if="errors.codProducto" :message="errors.codProducto" class="error-message" />
                                    
                                    <div v-if="form.codProducto && !validateCodProducto" class="error-message flex items-center space-x-1">
                                        <i class="fas fa-exclamation-circle text-xs"></i>
                                        <span>Entre 2-50 caracteres, solo letras, números, guiones y guiones bajos</span>
                                    </div>
                                    
                                    <div v-if="form.codProducto && validateCodProducto" class="success-message flex items-center space-x-1">
                                        <i class="fas fa-check-circle text-xs"></i>
                                        <span>Código válido</span>
                                    </div>
                                </div>
                            </div>

                            <!-- Campo Nombre -->
                            <div class="form-group">
                                <div class="form-label-container">
                                    <div class="form-label-indicator"></div>
                                    <label for="nombre" class="form-label">
                                        Nombre del Producto
                                    </label>
                                    <span class="required-indicator">*</span>
                                </div>
                                
                                <div class="input-container">
                                    <div class="input-icon">
                                        <i class="fas fa-box text-gray-400 text-sm"></i>
                                    </div>
                                    <input
                                        id="nombre"
                                        v-model="form.nombre"
                                        type="text"
                                        class="form-input"
                                        :class="{
                                            'input-error': errors.nombre || (form.nombre && !validateNombre),
                                            'input-success': form.nombre && validateNombre
                                        }"
                                        placeholder="Ej: Proteína Whey, Barra Energética..."
                                        required
                                    />
                                </div>
                                
                                <div class="form-feedback">
                                    <InputError v-if="errors.nombre" :message="errors.nombre" class="error-message" />
                                    
                                    <div v-if="form.nombre && !validateNombre" class="error-message flex items-center space-x-1">
                                        <i class="fas fa-exclamation-circle text-xs"></i>
                                        <span>Entre 2-100 caracteres</span>
                                    </div>
                                    
                                    <div v-if="form.nombre && validateNombre" class="success-message flex items-center space-x-1">
                                        <i class="fas fa-check-circle text-xs"></i>
                                        <span>Nombre válido</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Segunda fila: Precio y Stock -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <!-- Campo Precio -->
                            <div class="form-group">
                                <div class="form-label-container">
                                    <div class="form-label-indicator"></div>
                                    <label for="precio" class="form-label">
                                        Precio (Bs.)
                                    </label>
                                    <span class="required-indicator">*</span>
                                </div>
                                
                                <div class="input-container">
                                    <div class="input-icon">
                                        <i class="fas fa-dollar-sign text-gray-400 text-sm"></i>
                                    </div>
                                    <input
                                        id="precio"
                                        v-model="form.precio"
                                        type="number"
                                        step="0.01"
                                        min="0"
                                        max="999999.99"
                                        class="form-input"
                                        :class="{
                                            'input-error': errors.precio || (form.precio && !validatePrecio),
                                            'input-success': form.precio && validatePrecio
                                        }"
                                        placeholder="0.00"
                                        required
                                    />
                                </div>
                                
                                <div class="form-feedback">
                                    <InputError v-if="errors.precio" :message="errors.precio" class="error-message" />
                                    
                                    <div v-if="form.precio && !validatePrecio" class="error-message flex items-center space-x-1">
                                        <i class="fas fa-exclamation-circle text-xs"></i>
                                        <span>Precio debe ser mayor o igual a 0</span>
                                    </div>
                                    
                                    <div v-if="form.precio && validatePrecio" class="success-message flex items-center space-x-1">
                                        <i class="fas fa-check-circle text-xs"></i>
                                        <span>Precio válido: Bs.{{ formatPrecio(form.precio) }}</span>
                                    </div>
                                </div>
                            </div>

                            <!-- Campo Stock -->
                            <div class="form-group">
                                <div class="form-label-container">
                                    <div class="form-label-indicator"></div>
                                    <label for="stock" class="form-label">
                                        Stock Inicial
                                    </label>
                                    <span class="required-indicator">*</span>
                                </div>
                                
                                <div class="input-container">
                                    <div class="input-icon">
                                        <i class="fas fa-boxes text-gray-400 text-sm"></i>
                                    </div>
                                    <input
                                        id="stock"
                                        v-model="form.stock"
                                        type="number"
                                        min="0"
                                        class="form-input"
                                        :class="{
                                            'input-error': errors.stock || (form.stock && !validateStock),
                                            'input-success': form.stock && validateStock
                                        }"
                                        placeholder="0"
                                        required
                                    />
                                </div>
                                
                                <div class="form-feedback">
                                    <InputError v-if="errors.stock" :message="errors.stock" class="error-message" />
                                    
                                    <div v-if="form.stock && !validateStock" class="error-message flex items-center space-x-1">
                                        <i class="fas fa-exclamation-circle text-xs"></i>
                                        <span>Stock debe ser mayor o igual a 0</span>
                                    </div>
                                    
                                    <div v-if="form.stock && validateStock" class="success-message flex items-center space-x-1">
                                        <i class="fas fa-check-circle text-xs"></i>
                                        <span>Stock válido: {{ form.stock }} unidades</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Campo Categoría -->
                        <div class="form-group">
                            <div class="form-label-container">
                                <div class="form-label-indicator"></div>
                                <label for="codCategoriaF" class="form-label">
                                    Categoría
                                </label>
                                <span class="required-indicator">*</span>
                            </div>
                            
                            <div class="input-container">
                                <div class="input-icon">
                                    <i class="fas fa-tag text-gray-400 text-sm"></i>
                                </div>
                                <select
                                    id="codCategoriaF"
                                    v-model="form.codCategoriaF"
                                    class="form-input"
                                    :class="{
                                        'input-error': errors.codCategoriaF || (form.codCategoriaF && !validateCategoria),
                                        'input-success': form.codCategoriaF && validateCategoria
                                    }"
                                    required
                                >
                                    <option value="">Seleccione una categoría</option>
                                    <option 
                                        v-for="categoria in categorias" 
                                        :key="categoria.codCategoria"
                                        :value="categoria.codCategoria"
                                    >
                                        {{ categoria.nombre }}
                                    </option>
                                </select>
                            </div>
                            
                            <div class="form-feedback">
                                <InputError v-if="errors.codCategoriaF" :message="errors.codCategoriaF" class="error-message" />
                                
                                <div v-if="form.codCategoriaF && validateCategoria" class="success-message flex items-center space-x-1">
                                    <i class="fas fa-check-circle text-xs"></i>
                                    <span>Categoría seleccionada</span>
                                </div>
                            </div>
                        </div>

                        <!-- Campo Descripción -->
                        <div class="form-group">
                            <div class="form-label-container">
                                <div class="form-label-indicator"></div>
                                <label for="descripcion" class="form-label">
                                    Descripción
                                </label>
                                <span class="required-indicator">*</span>
                            </div>
                            
                            <div class="textarea-container">
                                <div class="textarea-icon">
                                    <i class="fas fa-align-left text-gray-400 text-sm"></i>
                                </div>
                                <textarea
                                    id="descripcion"
                                    v-model="form.descripcion"
                                    rows="3"
                                    class="form-textarea"
                                    :class="{
                                        'input-error': errors.descripcion || (form.descripcion && !validateDescripcion),
                                        'input-success': form.descripcion && validateDescripcion
                                    }"
                                    placeholder="Describe las características del producto..."
                                    maxlength="255"
                                    required
                                ></textarea>
                            </div>
                            
                            <div class="textarea-footer">
                                <div class="textarea-feedback">
                                    <InputError v-if="errors.descripcion" :message="errors.descripcion" class="error-message" />
                                    
                                    <div v-if="form.descripcion && !validateDescripcion" class="error-message flex items-center space-x-1">
                                        <i class="fas fa-exclamation-circle text-xs"></i>
                                        <span>Máximo 255 caracteres</span>
                                    </div>
                                </div>
                                
                                <div class="character-counter">
                                    <span class="counter-text" :class="{
                                        'counter-normal': form.descripcion.length <= 255,
                                        'counter-error': form.descripcion.length > 255
                                    }">
                                        {{ form.descripcion.length }}/255
                                    </span>
                                </div>
                            </div>
                        </div>

                        <!-- Campo Imagen -->
                        <div class="form-group">
                            <div class="form-label-container">
                                <div class="form-label-indicator"></div>
                                <label for="imagenProducto" class="form-label">
                                    Imagen del Producto
                                </label>
                                <span class="optional-indicator">(Opcional)</span>
                            </div>
                            
                            <div class="file-upload-container">
                                <input
                                    ref="fileInput"
                                    id="imagenProducto"
                                    type="file"
                                    class="hidden"
                                    accept="image/jpeg,image/jpg,image/png,image/gif,image/webp"
                                    @change="handleFileSelect"
                                />
                                
                                <div v-if="!form.imagenProducto" 
                                     class="file-upload-area"
                                     @click="$refs.fileInput.click()">
                                    <div class="file-upload-content">
                                        <i class="fas fa-cloud-upload-alt file-upload-icon"></i>
                                        <p class="file-upload-text">Haz clic para subir una imagen</p>
                                        <p class="file-upload-subtext">JPEG, PNG, GIF, WEBP (Max. 5MB)</p>
                                    </div>
                                </div>
                                
                                <div v-else class="file-preview">
                                    <div class="file-preview-content">
                                        <div class="file-preview-image">
                                            <i class="fas fa-image text-blue-500 text-2xl"></i>
                                        </div>
                                        <div class="file-preview-info">
                                            <p class="file-name">{{ form.imagenProducto.name }}</p>
                                            <p class="file-size">{{ (form.imagenProducto.size / 1024 / 1024).toFixed(2) }} MB</p>
                                        </div>
                                        <button 
                                            type="button" 
                                            @click="removeImage"
                                            class="file-remove-btn"
                                        >
                                            <i class="fas fa-times"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="form-feedback">
                                <div v-if="form.imagenProducto && !validateImagen" class="error-message flex items-center space-x-1">
                                    <i class="fas fa-exclamation-circle text-xs"></i>
                                    <span>Archivo debe ser una imagen (JPEG, PNG, GIF, WEBP) y menor a 5MB</span>
                                </div>
                                
                                <div v-if="form.imagenProducto && validateImagen" class="success-message flex items-center space-x-1">
                                    <i class="fas fa-check-circle text-xs"></i>
                                    <span>Imagen válida</span>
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
                                            <span>El código del producto debe ser único en el sistema</span>
                                        </li>
                                        <li class="flex items-center space-x-1">
                                            <i class="fas fa-check info-check"></i>
                                            <span>El stock inicial puede ser 0 para productos por llegar</span>
                                        </li>
                                        <li class="flex items-center space-x-1">
                                            <i class="fas fa-check info-check"></i>
                                            <span>La imagen es opcional pero recomendada</span>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>

                        <!-- Botones de Acción -->
                        <div class="form-actions">
                            <Link 
                                :href="route('producto.index')" 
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
                                    Crear Producto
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

<style scoped>
/* Estilos específicos para el formulario de producto */
.file-upload-container {
    @apply mt-1;
}

.file-upload-area {
    @apply border-2 border-dashed border-gray-300 rounded-lg p-6 text-center cursor-pointer transition-colors hover:border-blue-400 hover:bg-blue-50;
}

.file-upload-content {
    @apply space-y-2;
}

.file-upload-icon {
    @apply text-3xl text-gray-400 mb-2;
}

.file-upload-text {
    @apply text-sm font-medium text-gray-700;
}

.file-upload-subtext {
    @apply text-xs text-gray-500;
}

.file-preview {
    @apply border border-gray-200 rounded-lg p-4 bg-gray-50;
}

.file-preview-content {
    @apply flex items-center justify-between;
}

.file-preview-image {
    @apply w-12 h-12 bg-white rounded-lg border flex items-center justify-center;
}

.file-preview-info {
    @apply flex-1 ml-4;
}

.file-name {
    @apply text-sm font-medium text-gray-700;
}

.file-size {
    @apply text-xs text-gray-500;
}

.file-remove-btn {
    @apply w-8 h-8 rounded-full bg-red-100 text-red-600 flex items-center justify-center hover:bg-red-200 transition-colors;
}

/* Estilos para campos de precio y stock */
.form-input[type="number"] {
    @apply pr-12;
}
</style>