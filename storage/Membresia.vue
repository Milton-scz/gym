<script setup>
import { Head, Link } from '@inertiajs/vue3';
import { ref, computed } from 'vue';
import plantillamenudir from '@/layouts/plantillamenudir.vue';

const props = defineProps({
    membresias: Array,
    totalMembresias: Number,
    membresiasActivas: Number,
    membresiasExpiradas: Number
});

const filtroEstado = ref('todos');

const membresiasFiltradas = computed(() => {
    if (filtroEstado.value === 'todos') {
        return props.membresias;
    }
    return props.membresias.filter(m => m.estado === filtroEstado.value);
});

const getEstadoClass = (estado) => {
    return estado === 'Activa' ? 'estado-activo' : 'estado-expirado';
};

const getEstadoIcon = (estado) => {
    return estado === 'Activa' ? 'fa-check-circle' : 'fa-times-circle';
};
</script>

<template>
    <Head title="Mis Membresías" />
    <plantillamenudir :auth="$page.props.auth" />

    <main class="main-content">
        <div class="container">
            <!-- Header -->
            <div class="page-header">
                <h1 class="page-title">Mis Membresías</h1>
                <p class="page-subtitle">Gestiona y revisa todas tus membresías activas</p>
            </div>

            <!-- Estadísticas -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon total">
                        <i class="fas fa-id-card"></i>
                    </div>
                    <div class="stat-info">
                        <h3>{{ totalMembresias }}</h3>
                        <p>Total Membresías</p>
                    </div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon active">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <div class="stat-info">
                        <h3>{{ membresiasActivas }}</h3>
                        <p>Membresías Activas</p>
                    </div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon expired">
                        <i class="fas fa-times-circle"></i>
                    </div>
                    <div class="stat-info">
                        <h3>{{ membresiasExpiradas }}</h3>
                        <p>Membresías Expiradas</p>
                    </div>
                </div>
            </div>

            <!-- Filtros -->
            <div class="filters-section">
                <div class="filter-group">
                    <label class="filter-label">
                        <i class="fas fa-filter"></i>
                        Filtrar por estado:
                    </label>
                    <select v-model="filtroEstado" class="filter-select">
                        <option value="todos">Todas las membresías</option>
                        <option value="Activa">Solo activas</option>
                        <option value="Expirada">Solo expiradas</option>
                    </select>
                </div>
                
                <div class="results-count">
                    <span class="count">{{ membresiasFiltradas.length }}</span>
                    <span class="text">membresías encontradas</span>
                </div>
            </div>

            <!-- Lista de Membresías en 2 columnas -->
            <div class="membresias-grid" v-if="membresiasFiltradas.length > 0">
                <div 
                    v-for="membresia in membresiasFiltradas" 
                    :key="membresia.codMembresia"
                    class="membresia-card"
                >
                    <!-- Header de la Card -->
                    <div class="membresia-header">
                        <div class="membresia-title">
                            <h3>{{ membresia.descripcion }}</h3>
                            <span class="membresia-codigo">#{{ membresia.codMembresia }}</span>
                        </div>
                        <div class="membresia-estado" :class="getEstadoClass(membresia.estado)">
                            <i :class="['fas', getEstadoIcon(membresia.estado)]"></i>
                            {{ membresia.estado }}
                        </div>
                    </div>

                    <!-- Información Principal -->
                    <div class="membresia-info">
                        <div class="info-item">
                            <i class="fas fa-calendar"></i>
                            <span class="label">Registro:</span>
                            <span class="value">{{ membresia.fechaRegistro }}</span>
                        </div>
                        <div class="info-item">
                            <i class="fas fa-dollar-sign"></i>
                            <span class="label">Total:</span>
                            <span class="value precio">{{ membresia.costoTotalFormateado }}</span>
                        </div>
                        <div class="info-item">
                            <i class="fas fa-credit-card"></i>
                            <span class="label">Pago:</span>
                            <span class="value">{{ membresia.pago?.metodoPago || 'No especificado' }}</span>
                        </div>
                    </div>

                    <!-- Servicios Incluidos -->
                    <div class="servicios-section" v-if="membresia.servicios.length > 0">
                        <h4 class="section-title">
                            <i class="fas fa-dumbbell"></i>
                            Servicios ({{ membresia.totalServicios }})
                        </h4>
                        <div class="servicios-list">
                            <div 
                                v-for="servicio in membresia.servicios" 
                                :key="servicio.nombre"
                                class="servicio-item"
                            >
                                <div class="servicio-info">
                                    <h5>{{ servicio.nombre }}</h5>
                                    <div class="servicio-details">
                                        <span class="tipo">{{ servicio.tipo }}</span>
                                        <span class="precio">{{ servicio.subTotal }}</span>
                                    </div>
                                    <div class="servicio-fechas">
                                        <span class="fecha">
                                            <i class="fas fa-play"></i>
                                            {{ servicio.fechaInicio }}
                                        </span>
                                        <span class="fecha">
                                            <i class="fas fa-flag"></i>
                                            {{ servicio.fechaFin }}
                                        </span>
                                        <span 
                                            v-if="servicio.diasRestantes > 0"
                                            class="dias-restantes"
                                            :class="servicio.diasRestantes <= 7 ? 'proximo-vencer' : 'normal'"
                                        >
                                            <i class="fas fa-clock"></i>
                                            {{ servicio.diasRestantes }} días
                                        </span>
                                        <span 
                                            v-else
                                            class="dias-restantes expirado"
                                        >
                                            <i class="fas fa-times"></i>
                                            Expirado
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Promociones Incluidas -->
                    <div class="promociones-section" v-if="membresia.promociones.length > 0">
                        <h4 class="section-title">
                            <i class="fas fa-tag"></i>
                            Promociones ({{ membresia.totalPromociones }})
                        </h4>
                        <div class="promociones-list">
                            <div 
                                v-for="promocion in membresia.promociones" 
                                :key="promocion.nombre"
                                class="promocion-item"
                            >
                                <div class="promocion-info">
                                    <h5>{{ promocion.nombre }}</h5>
                                    <p class="promocion-descripcion">{{ promocion.descripcion }}</p>
                                    <div class="promocion-details">
                                        <span class="precio">{{ promocion.subTotal }}</span>
                                    </div>
                                    
                                    <!-- Servicios de la promoción -->
                                    <div class="promocion-servicios" v-if="promocion.servicios.length > 0">
                                        <h6 class="servicios-title">
                                            <i class="fas fa-list"></i>
                                            Servicios incluidos:
                                        </h6>
                                        <div class="servicios-incluidos">
                                            <span 
                                                v-for="servicio in promocion.servicios" 
                                                :key="servicio.nombre"
                                                class="servicio-incluido"
                                            >
                                                {{ servicio.nombre }}
                                            </span>
                                        </div>
                                    </div>

                                    <div class="promocion-fechas">
                                        <span class="fecha">
                                            <i class="fas fa-play"></i>
                                            {{ promocion.fechaInicio }}
                                        </span>
                                        <span class="fecha">
                                            <i class="fas fa-flag"></i>
                                            {{ promocion.fechaFin }}
                                        </span>
                                        <span 
                                            v-if="promocion.diasRestantes > 0"
                                            class="dias-restantes"
                                            :class="promocion.diasRestantes <= 7 ? 'proximo-vencer' : 'normal'"
                                        >
                                            <i class="fas fa-clock"></i>
                                            {{ promocion.diasRestantes }} días
                                        </span>
                                        <span 
                                            v-else
                                            class="dias-restantes expirado"
                                        >
                                            <i class="fas fa-times"></i>
                                            Expirado
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Resumen de Vigencia -->
                    <div class="vigencia-resumen">
                        <div class="vigencia-alert" :class="membresia.estado === 'Activa' ? 'activa' : 'expirada'">
                            <i :class="membresia.estado === 'Activa' ? 'fas fa-check' : 'fas fa-exclamation'"></i>
                            <span>{{ membresia.estado === 'Activa' ? 'Membresía activa' : 'Membresía expirada' }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Estado vacío -->
            <div v-if="membresiasFiltradas.length === 0" class="empty-state">
                <i class="fas fa-id-card empty-icon"></i>
                <h3>No se encontraron membresías</h3>
                <p v-if="filtroEstado !== 'todos'">
                    No tienes membresías con el estado "{{ filtroEstado }}"
                </p>
                <p v-else>
                    No tienes membresías registradas. ¡Adquiere una para empezar!
                </p>
            </div>
        </div>
    </main>
</template>

<style scoped>
.container {
    max-width: 1200px;
    margin: 0 auto;
    margin-bottom: 40px;
    padding: 20px;
}

.page-header {
    text-align: center;
    margin-bottom: 30px;
}

.page-title {
    font-size: 2.5rem;
    color: #2c3e50;
    margin-bottom: 10px;
}

.page-subtitle {
    font-size: 1.1rem;
    color: #7f8c8d;
}

/* Estadísticas */
.stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 20px;
    margin-bottom: 30px;
}

.stat-card {
    background: white;
    padding: 25px;
    border-radius: 12px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    display: flex;
    align-items: center;
    gap: 20px;
    transition: transform 0.3s ease;
}

.stat-card:hover {
    transform: translateY(-5px);
}

.stat-icon {
    width: 60px;
    height: 60px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.5rem;
    color: white;
}

.stat-icon.total {
    background: #3498db;
}

.stat-icon.active {
    background: #27ae60;
}

.stat-icon.expired {
    background: #e74c3c;
}

.stat-info h3 {
    font-size: 2rem;
    margin: 0;
    color: #2c3e50;
}

.stat-info p {
    margin: 5px 0 0 0;
    color: #7f8c8d;
}

/* Filtros */
.filters-section {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 30px;
    padding: 20px;
    background: white;
    border-radius: 12px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}

.filter-group {
    display: flex;
    align-items: center;
    gap: 15px;
}

.filter-label {
    font-weight: 600;
    color: #2c3e50;
}

.filter-select {
    padding: 8px 12px;
    border: 2px solid #e9ecef;
    border-radius: 8px;
    background: white;
    color: #2c3e50;
}

.results-count {
    display: flex;
    align-items: center;
    gap: 8px;
}

.count {
    font-size: 1.5rem;
    font-weight: bold;
    color: #3498db;
}

.text {
    color: #7f8c8d;
}

/* Grid de Membresías - 2 columnas con altura fija */
.membresias-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 25px;
}

.membresia-card {
    background: white;
    border-radius: 12px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    padding: 20px;
    transition: all 0.3s ease;
    border-left: 4px solid #3498db;
    display: flex;
    flex-direction: column;
    min-height: 500px; /* Altura mínima fija */
    height: 100%;
}

.membresia-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 6px 20px rgba(0,0,0,0.15);
}

/* Header de la Card */
.membresia-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    margin-bottom: 15px;
    padding-bottom: 12px;
    border-bottom: 1px solid #f8f9fa;
}

.membresia-title h3 {
    margin: 0 0 4px 0;
    color: #2c3e50;
    font-size: 1.1rem;
    line-height: 1.3;
    font-weight: 600;
}

.membresia-codigo {
    color: #7f8c8d;
    font-size: 0.8rem;
}

.membresia-estado {
    padding: 4px 10px;
    border-radius: 15px;
    font-size: 0.75rem;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 4px;
    white-space: nowrap;
}

.estado-activo {
    background: #d5f4e6;
    color: #27ae60;
}

.estado-expirado {
    background: #fdeaea;
    color: #e74c3c;
}

/* Información Principal */
.membresia-info {
    margin-bottom: 20px;
    display: flex;
    flex-direction: column;
    gap: 8px;
}

.info-item {
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 6px 10px;
    background: #f8f9fa;
    border-radius: 6px;
    font-size: 0.8rem;
}

.info-item i {
    color: #3498db;
    width: 14px;
    font-size: 0.75rem;
}

.label {
    font-weight: 600;
    color: #2c3e50;
    font-size: 0.8rem;
    min-width: 50px;
}

.value {
    color: #7f8c8d;
    font-size: 0.8rem;
}

.value.precio {
    font-weight: bold;
    color: #27ae60;
}

/* Secciones de Servicios y Promociones */
.servicios-section,
.promociones-section {
    margin-bottom: 15px;
    flex: 1;
    min-height: 0;
    overflow: hidden;
}

.section-title {
    display: flex;
    align-items: center;
    gap: 6px;
    color: #2c3e50;
    margin-bottom: 10px;
    padding-bottom: 6px;
    border-bottom: 1px solid #e9ecef;
    font-size: 0.9rem;
    font-weight: 600;
}

.section-title i {
    color: #3498db;
    font-size: 0.8rem;
}

.servicios-list,
.promociones-list {
    display: flex;
    flex-direction: column;
    gap: 10px;
    max-height: 200px;
    overflow-y: auto;
    padding-right: 5px;
}

/* Scroll personalizado */
.servicios-list::-webkit-scrollbar,
.promociones-list::-webkit-scrollbar {
    width: 4px;
}

.servicios-list::-webkit-scrollbar-track,
.promociones-list::-webkit-scrollbar-track {
    background: #f1f1f1;
    border-radius: 2px;
}

.servicios-list::-webkit-scrollbar-thumb,
.promociones-list::-webkit-scrollbar-thumb {
    background: #c1c1c1;
    border-radius: 2px;
}

.servicio-item,
.promocion-item {
    padding: 10px;
    background: #f8f9fa;
    border-radius: 6px;
    border-left: 3px solid #3498db;
}

.servicio-item h5,
.promocion-item h5 {
    margin: 0 0 6px 0;
    color: #2c3e50;
    font-size: 0.85rem;
    font-weight: 600;
}

.promocion-descripcion {
    margin: 0 0 6px 0;
    color: #7f8c8d;
    font-size: 0.75rem;
    line-height: 1.2;
}

.servicio-details,
.promocion-details {
    display: flex;
    gap: 8px;
    margin-bottom: 6px;
    flex-wrap: wrap;
}

.tipo, .precio {
    padding: 2px 6px;
    background: white;
    border-radius: 4px;
    font-size: 0.7rem;
    font-weight: 600;
}

.tipo {
    color: #3498db;
    border: 1px solid #3498db;
}

.precio {
    color: #27ae60;
    border: 1px solid #27ae60;
}

/* Servicios de promoción */
.promocion-servicios {
    margin: 8px 0;
    padding: 6px;
    background: white;
    border-radius: 4px;
    border: 1px solid #e9ecef;
}

.servicios-title {
    display: flex;
    align-items: center;
    gap: 4px;
    margin: 0 0 6px 0;
    color: #2c3e50;
    font-size: 0.75rem;
    font-weight: 600;
}

.servicios-title i {
    color: #3498db;
    font-size: 0.7rem;
}

.servicios-incluidos {
    display: flex;
    flex-direction: column;
    gap: 3px;
}

.servicio-incluido {
    padding: 3px 6px;
    background: #f8f9fa;
    border-radius: 3px;
    font-size: 0.7rem;
    color: #7f8c8d;
    border-left: 2px solid #3498db;
}

.servicio-fechas,
.promocion-fechas {
    display: flex;
    flex-direction: column;
    gap: 4px;
}

.fecha {
    display: flex;
    align-items: center;
    gap: 4px;
    font-size: 0.7rem;
    color: #7f8c8d;
}

.dias-restantes {
    display: flex;
    align-items: center;
    gap: 4px;
    font-size: 0.7rem;
    font-weight: 600;
    padding: 3px 6px;
    border-radius: 4px;
    width: fit-content;
}

.dias-restantes.normal {
    background: #d5f4e6;
    color: #27ae60;
}

.dias-restantes.proximo-vencer {
    background: #fef9e7;
    color: #f39c12;
}

.dias-restantes.expirado {
    background: #fdeaea;
    color: #e74c3c;
}

/* Alertas de Vigencia */
.vigencia-resumen {
    margin-top: auto;
    padding-top: 12px;
    border-top: 1px solid #f8f9fa;
}

.vigencia-alert {
    display: flex;
    align-items: center;
    gap: 6px;
    padding: 8px 10px;
    border-radius: 6px;
    font-weight: 600;
    font-size: 0.8rem;
}

.vigencia-alert.activa {
    background: #d5f4e6;
    color: #27ae60;
}

.vigencia-alert.expirada {
    background: #fdeaea;
    color: #e74c3c;
}

/* Estado Vacío */
.empty-state {
    text-align: center;
    padding: 60px 20px;
    background: white;
    border-radius: 15px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    grid-column: 1 / -1;
}

.empty-icon {
    font-size: 4rem;
    color: #bdc3c7;
    margin-bottom: 20px;
}

.empty-state h3 {
    color: #2c3e50;
    margin-bottom: 10px;
}

.empty-state p {
    color: #7f8c8d;
    margin-bottom: 25px;
}

.primary-button {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 12px 24px;
    background: #3498db;
    color: white;
    text-decoration: none;
    border-radius: 8px;
    font-weight: 600;
    transition: all 0.3s ease;
}

.primary-button:hover {
    background: #2980b9;
    transform: translateY(-2px);
}

/* Responsive */
@media (max-width: 1024px) {
    .membresias-grid {
        grid-template-columns: 1fr;
        gap: 20px;
    }
    
    .membresia-card {
        min-height: 450px;
    }
}

@media (max-width: 768px) {
    .filters-section {
        flex-direction: column;
        gap: 15px;
        align-items: stretch;
    }
    
    .membresia-header {
        flex-direction: column;
        gap: 8px;
    }
    
    .servicios-list,
    .promociones-list {
        max-height: 150px;
    }
    
    .membresia-card {
        padding: 15px;
        min-height: 400px;
    }
}
</style>