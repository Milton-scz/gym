<script setup>
import { Head, Link, useForm, router } from '@inertiajs/vue3';
import InputError from '@/Components/InputError.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import { ref, computed, onMounted } from 'vue';
import plantillamenudir from '@/Layouts/plantillamenudir.vue';

const props = defineProps({
    producto: Object,
    categorias: Array,
    errors: Object
});

const form = useForm({
    nombre: props.producto?.nombre || '',
    descripcion: props.producto?.descripcion || '',
    precio: props.producto?.precio || '',
    stock: props.producto?.stock || '',
    codCategoriaF: props.producto?.codCategoriaF || '',
    imagenProducto: null, 
});

// Referencia para el input de archivo
const fileInput = ref(null);
const imagePreview = ref(props.producto.imagenProducto ? `/storage/uploads/${props.producto.imagenProducto}` : null);
const isProcessing = ref(false);

// Validaciones en tiempo real
const validateNombre = () => form.nombre.trim().length >= 2 && form.nombre.trim().length <= 100;
const validateDescripcion = () => form.descripcion.length <= 255;
const validatePrecio = () => {
    const precio = parseFloat(form.precio);
    return !isNaN(precio) && precio >= 0 && precio <= 999999.99;
};
const validateStock = () => {
    const stock = parseInt(form.stock);
    return !isNaN(stock) && stock >= 0;
};
const validateCategoria = () => form.codCategoriaF !== '';

// Verificar cambios en el formulario
const hasChanges = computed(() => {
    return form.nombre !== props.producto.nombre || 
           form.descripcion !== props.producto.descripcion ||
           parseFloat(form.precio) !== parseFloat(props.producto.precio) ||
           parseInt(form.stock) !== parseInt(props.producto.stock) ||
           form.codCategoriaF !== props.producto.codCategoriaF ||
           form.imagenProducto !== null;
});

const isFormValid = () => {
    return validateNombre() && 
           validateDescripcion() &&
           validatePrecio() &&
           validateStock() &&
           validateCategoria();
};

// Manejar selección de archivo
const handleFileChange = (e) => {
    const file = e.target.files[0];
    if (file) {
        // Validar tipo de archivo
        const validTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp'];
        if (!validTypes.includes(file.type)) {
            alert('Solo se permiten archivos de imagen (JPEG, PNG, GIF, WEBP)');
            e.target.value = '';
            return;
        }
        
        // Validar tamaño máximo (5MB)
        if (file.size > 5 * 1024 * 1024) {
            alert('La imagen no puede ser mayor a 5MB');
            e.target.value = '';
            return;
        }
        
        form.imagenProducto = file;
        
        // Crear preview de la nueva imagen
        const reader = new FileReader();
        reader.onload = (e) => {
            imagePreview.value = e.target.result;
        };
        reader.readAsDataURL(file);
    }
};

// Remover imagen seleccionada
const removeFile = () => {
    form.imagenProducto = null;
    imagePreview.value = props.producto.imagenProducto ? `/storage/uploads/${props.producto.imagenProducto}` : null;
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
    const formData = new FormData();
    formData.append('nombre', form.nombre);
    formData.append('descripcion', form.descripcion);
    formData.append('precio', form.precio);
    formData.append('stock', form.stock);
    formData.append('codCategoriaF', form.codCategoriaF);
    
    if (form.imagenProducto) {
        formData.append('imagenProducto', form.imagenProducto);
    }
    
    formData.append('_method', 'PUT');

    isProcessing.value = true;

    axios.post(route('producto.update', props.producto.codProducto), formData, {
        headers: {
            'Content-Type': 'multipart/form-data'
        }
    })
    .then(response => {
        router.visit(route('producto.index'), {
            preserveScroll: true,
            preserveState: true,
            onSuccess: () => {
                form.reset();
            }
        });
    })
    .catch(error => {
        console.error('Error al actualizar:', error);
        // Manejar errores de validación si es necesario
        if (error.response && error.response.data.errors) {
            form.setErrors(error.response.data.errors);
        }
    })
    .finally(() => {
        isProcessing.value = false;
    });
};

onMounted(() => {
    // Inicializar el formulario con los datos del producto
    form.nombre = props.producto.nombre;
    form.descripcion = props.producto.descripcion;
    form.precio = props.producto.precio;
    form.stock = props.producto.stock;
    form.codCategoriaF = props.producto.codCategoriaF;
});
</script>

<template>
    <plantillamenudir :auth="$page.props.auth" />
    <AppLayout title="Editar Producto">
        <Head title="Editar Producto" />
        
        <template #header>
            <div class="flex justify-between items-center">
                <div class="flex items-center space-x-3">
                    <div class="header-icon-edit bg-blue-500">
                        <i class="fas fa-edit text-white text-lg"></i>
                    </div>
                    <div>
                        <h1 class="page-title">Editar Producto</h1>
                        <p class="page-subtitle">Actualiza la información del producto</p>
                    </div>
                </div>
                
                <div class="flex items-center space-x-3">
                    <Link 
                        :href="route('producto.index')" 
                        class="btn-secondary"
                    >
                        <i class="fas fa-arrow-left text-xs"></i>
                        Volver
                    </Link>
                </div>
            </div>
        </template>

        <div class="container-edit">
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

            <!-- Tarjeta Principal de Edición -->
            <div class="card-edit">
                <!-- Header de la Tarjeta -->
                <div class="card-header-edit">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-2">
                            <i class="fas fa-edit text-white text-sm"></i>
                            <h2 class="card-title-edit">EDITAR PRODUCTO</h2>
                        </div>
                        <div class="card-badge-edit">
                            <span class="badge-text-edit">Código: {{ producto.codProducto }}</span>
                        </div>
                    </div>
                </div>

                <!-- Cuerpo del Formulario -->
                <div class="card-body-edit">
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
                    <form @submit.prevent="submit" class="form-edit" enctype="multipart/form-data">
                        <!-- Primera fila: Nombre y Categoría -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <!-- Campo Nombre -->
                            <div class="form-group">
                                <div class="form-label-container">
                                    <div class="form-label-indicator-edit"></div>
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
                                            'input-error': errors.nombre || (form.nombre && !validateNombre()),
                                            'input-success': form.nombre && validateNombre() && hasChanges,
                                            'input-warning': form.nombre && validateNombre() && !hasChanges
                                        }"
                                        placeholder="Ej: Proteína Whey Gold Standard..."
                                        required
                                    />
                                </div>
                                
                                <div class="form-feedback">
                                    <InputError v-if="errors.nombre" :message="errors.nombre" class="error-message" />
                                    
                                    <div v-if="form.nombre && !validateNombre()" class="error-message flex items-center space-x-1">
                                        <i class="fas fa-exclamation-circle text-xs"></i>
                                        <span>Entre 2-100 caracteres</span>
                                    </div>
                                    
                                    <div v-if="form.nombre && validateNombre() && hasChanges" class="success-message flex items-center space-x-1">
                                        <i class="fas fa-check-circle text-xs"></i>
                                        <span>Nombre válido - Cambios detectados</span>
                                    </div>
                                </div>
                            </div>

                            <!-- Campo Categoría -->
                            <div class="form-group">
                                <div class="form-label-container">
                                    <div class="form-label-indicator-edit"></div>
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
                                            'input-error': errors.codCategoriaF,
                                            'input-success': form.codCategoriaF && hasChanges,
                                            'input-warning': form.codCategoriaF && !hasChanges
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
                                </div>
                            </div>
                        </div>

                        <!-- Segunda fila: Precio y Stock -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <!-- Campo Precio -->
                            <div class="form-group">
                                <div class="form-label-container">
                                    <div class="form-label-indicator-edit"></div>
                                    <label for="precio" class="form-label">
                                        Precio ($)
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
                                            'input-error': errors.precio || (form.precio && !validatePrecio()),
                                            'input-success': form.precio && validatePrecio() && hasChanges,
                                            'input-warning': form.precio && validatePrecio() && !hasChanges
                                        }"
                                        placeholder="0.00"
                                        required
                                    />
                                </div>
                                
                                <div class="form-feedback">
                                    <InputError v-if="errors.precio" :message="errors.precio" class="error-message" />
                                    
                                    <div v-if="form.precio && !validatePrecio()" class="error-message flex items-center space-x-1">
                                        <i class="fas fa-exclamation-circle text-xs"></i>
                                        <span>Precio debe ser mayor o igual a 0</span>
                                    </div>
                                    
                                    <div v-if="form.precio && validatePrecio() && hasChanges" class="success-message flex items-center space-x-1">
                                        <i class="fas fa-check-circle text-xs"></i>
                                        <span>Precio válido: ${{ formatPrecio(form.precio) }}</span>
                                    </div>
                                </div>
                            </div>

                            <!-- Campo Stock -->
                            <div class="form-group">
                                <div class="form-label-container">
                                    <div class="form-label-indicator-edit"></div>
                                    <label for="stock" class="form-label">
                                        Stock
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
                                            'input-error': errors.stock || (form.stock && !validateStock()),
                                            'input-success': form.stock && validateStock() && hasChanges,
                                            'input-warning': form.stock && validateStock() && !hasChanges
                                        }"
                                        placeholder="0"
                                        required
                                    />
                                </div>
                                
                                <div class="form-feedback">
                                    <InputError v-if="errors.stock" :message="errors.stock" class="error-message" />
                                    
                                    <div v-if="form.stock && !validateStock()" class="error-message flex items-center space-x-1">
                                        <i class="fas fa-exclamation-circle text-xs"></i>
                                        <span>Stock debe ser mayor o igual a 0</span>
                                    </div>
                                    
                                    <div v-if="form.stock && validateStock() && hasChanges" class="success-message flex items-center space-x-1">
                                        <i class="fas fa-check-circle text-xs"></i>
                                        <span>Stock válido: {{ form.stock }} unidades</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Campo Descripción -->
                        <div class="form-group">
                            <div class="form-label-container">
                                <div class="form-label-indicator-edit"></div>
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
                                        'input-error': errors.descripcion || (form.descripcion && !validateDescripcion()),
                                        'input-success': form.descripcion && validateDescripcion() && hasChanges,
                                        'input-warning': form.descripcion && validateDescripcion() && !hasChanges
                                    }"
                                    placeholder="Describe las características del producto..."
                                    maxlength="255"
                                    required
                                ></textarea>
                            </div>
                            
                            <div class="textarea-footer">
                                <div class="textarea-feedback">
                                    <InputError v-if="errors.descripcion" :message="errors.descripcion" class="error-message" />
                                    
                                    <div v-if="form.descripcion && !validateDescripcion()" class="error-message flex items-center space-x-1">
                                        <i class="fas fa-exclamation-circle text-xs"></i>
                                        <span>Máximo 255 caracteres</span>
                                    </div>
                                    
                                    <div v-if="form.descripcion && validateDescripcion() && hasChanges" class="success-message flex items-center space-x-1">
                                        <i class="fas fa-check-circle text-xs"></i>
                                        <span>Descripción válida - Cambios detectados</span>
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
                                <div class="form-label-indicator-edit"></div>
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
                                    @change="handleFileChange"
                                />
                                
                                <div v-if="!imagePreview" 
                                     class="file-upload-area"
                                     @click="$refs.fileInput.click()">
                                    <div class="file-upload-content">
                                        <i class="fas fa-cloud-upload-alt file-upload-icon"></i>
                                        <p class="file-upload-text">Haz clic para cambiar la imagen</p>
                                        <p class="file-upload-subtext">JPEG, PNG, GIF, WEBP (Max. 5MB)</p>
                                    </div>
                                </div>
                                
                                <div v-else class="file-preview">
                                    <div class="file-preview-content">
                                        <div class="file-preview-image">
                                            <img v-if="imagePreview && imagePreview.startsWith('/storage')" 
                                                 :src="imagePreview" 
                                                 alt="Imagen actual del producto"
                                                 class="w-12 h-12 object-cover rounded-lg">
                                            <img v-else 
                                                 :src="imagePreview" 
                                                 alt="Nueva imagen del producto"
                                                 class="w-12 h-12 object-cover rounded-lg">
                                        </div>
                                        <div class="file-preview-info">
                                            <p class="file-name" v-if="form.imagenProducto">
                                                {{ form.imagenProducto.name }}
                                            </p>
                                            <p class="file-name" v-else>
                                                Imagen actual del producto
                                            </p>
                                            <p class="file-size" v-if="form.imagenProducto">
                                                {{ (form.imagenProducto.size / 1024 / 1024).toFixed(2) }} MB
                                            </p>
                                        </div>
                                        <div class="flex space-x-2">
                                            <button 
                                                type="button" 
                                                @click="$refs.fileInput.click()"
                                                class="file-change-btn"
                                            >
                                                <i class="fas fa-sync-alt"></i>
                                            </button>
                                            <button 
                                                type="button" 
                                                @click="removeFile"
                                                class="file-remove-btn"
                                            >
                                                <i class="fas fa-times"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="form-feedback">
                                <p class="help-text" v-if="!form.imagenProducto">
                                    <i class="fas fa-info-circle mr-1 text-xs"></i>
                                    La imagen actual se mantendrá si no seleccionas una nueva
                                </p>
                            </div>
                        </div>

                        <!-- Indicador de Cambios -->
                        <transition
                            enter-active-class="transition ease-out duration-300"
                            enter-from-class="opacity-0 translate-y-2"
                            enter-to-class="opacity-100 translate-y-0"
                        >
                            <div v-if="hasChanges" class="changes-indicator">
                                <div class="flex items-center space-x-2">
                                    <i class="fas fa-sync-alt changes-icon"></i>
                                    <div>
                                        <h4 class="changes-title">Cambios Detectados</h4>
                                        <p class="changes-message">Se han detectado modificaciones. Puedes guardar los cambios.</p>
                                    </div>
                                </div>
                            </div>
                        </transition>

                        <!-- Información Adicional -->
                        <div class="info-panel-edit">
                            <div class="flex items-start space-x-2">
                                <i class="fas fa-info-circle info-icon-edit"></i>
                                <div>
                                    <h4 class="info-title-edit">Información Importante</h4>
                                    <ul class="info-list-edit">
                                        <li class="flex items-center space-x-1">
                                            <i class="fas fa-check info-check-edit"></i>
                                            <span>Los cambios se aplican inmediatamente</span>
                                        </li>
                                        <li class="flex items-center space-x-1">
                                            <i class="fas fa-check info-check-edit"></i>
                                            <span>La nueva imagen reemplazará la anterior</span>
                                        </li>
                                        <li class="flex items-center space-x-1">
                                            <i class="fas fa-check info-check-edit"></i>
                                            <span>Puedes cancelar para mantener los datos actuales</span>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>

                        <!-- Botones de Acción -->
                        <div class="form-actions-edit">
                            <div class="edit-info">
                                <i class="fas fa-history text-xs"></i>
                                <span>Editando producto: {{ producto.codProducto }}</span>
                            </div>
                            
                            <div class="action-buttons">
                                <Link 
                                    :href="route('producto.index')" 
                                    class="btn-secondary"
                                >
                                    <i class="fas fa-times text-xs"></i>
                                    Cancelar
                                </Link>
                                
                                <PrimaryButton 
                                    type="submit"
                                    class="btn-primary-edit"
                                    :class="{
                                        'btn-disabled': !isFormValid() || isProcessing
                                    }"
                                    :disabled="!isFormValid() || isProcessing"
                                >
                                    <i class="fas fa-save text-xs"></i>
                                    <span v-if="isProcessing">
                                        <span class="animate-pulse">Actualizando...</span>
                                    </span>
                                    <span v-else>
                                        Actualizar Producto
                                    </span>
                                </PrimaryButton>
                            </div>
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
                <div v-if="isProcessing" class="progress-indicator-edit">
                    <div class="progress-spinner"></div>
                    <span class="progress-text">Guardando cambios...</span>
                </div>
            </transition>
        </div>
    </AppLayout>
</template>

<style scoped>
/* Estilos específicos para el formulario de edición de producto */
.file-change-btn {
    @apply w-8 h-8 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center hover:bg-blue-200 transition-colors;
}

.file-remove-btn {
    @apply w-8 h-8 rounded-full bg-red-100 text-red-600 flex items-center justify-center hover:bg-red-200 transition-colors;
}

.file-preview-image img {
    @apply border border-gray-200;
}
</style>