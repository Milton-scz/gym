<template>
    <plantillamenudir />
    <AppLayout title="Reporte de Membresías">
        <template #header>
            <div class="flex justify-between items-center">
                <div>
                    <h1 class="page-title">
                        <i class="fas fa-id-card icon-sm"></i>
                        Reporte de Membresías
                    </h1>
                    <p class="page-subtitle">Análisis mensual de membresías e ingresos del gimnasio</p>
                </div>
            </div>
        </template>

        <div class="container">
            <!-- Tarjeta de Filtros -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-filter icon-sm"></i>
                        FILTROS DE REPORTE
                    </h3>
                </div>
                <div class="p-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Filtro por Año -->
                        <div>
                            <label class="input-label">
                                <i class="fas fa-calendar-alt mr-1 icon-sm"></i>
                                AÑO
                            </label>
                            <select 
                                v-model="filters.year"
                                @change="applyFilters"
                                class="input-field"
                            >
                                <option value="all">Todos los años</option>
                                <option 
                                    v-for="year in years" 
                                    :key="year" 
                                    :value="year"
                                >
                                    {{ year }}
                                </option>
                            </select>
                        </div>

                        <!-- Filtro por Mes -->
                        <div>
                            <label class="input-label">
                                <i class="fas fa-calendar mr-1 icon-sm"></i>
                                MES
                            </label>
                            <select 
                                v-model="filters.month"
                                @change="applyFilters"
                                class="input-field"
                            >
                                <option value="all">Todos los meses</option>
                                <option value="1">Enero</option>
                                <option value="2">Febrero</option>
                                <option value="3">Marzo</option>
                                <option value="4">Abril</option>
                                <option value="5">Mayo</option>
                                <option value="6">Junio</option>
                                <option value="7">Julio</option>
                                <option value="8">Agosto</option>
                                <option value="9">Septiembre</option>
                                <option value="10">Octubre</option>
                                <option value="11">Noviembre</option>
                                <option value="12">Diciembre</option>
                            </select>
                        </div>
                    </div>

                    <!-- Botones de acción -->
                    <div class="flex justify-end gap-3 mt-6">
                        <button
                            @click="resetFilters"
                            class="btn-secondary-index"
                        >
                            <i class="fas fa-sync-alt text-xs"></i>
                            Limpiar Filtros
                        </button>
                    </div>
                </div>
            </div>

            <!-- Tarjeta de Estadísticas Generales -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                <!-- Total Membresías -->
                <div class="stat-card bg-blue-50 border-blue-200">
                    <div class="stat-icon bg-blue-100 text-blue-600">
                        <i class="fas fa-id-card"></i>
                    </div>
                    <div class="stat-content">
                        <h3 class="stat-value">{{ estadisticas.total_membresias }}</h3>
                        <p class="stat-label">Total Membresías</p>
                    </div>
                </div>

                <!-- Ingresos Totales -->
                <div class="stat-card bg-green-50 border-green-200">
                    <div class="stat-icon bg-green-100 text-green-600">
                        <i class="fas fa-money-bill-wave"></i>
                    </div>
                    <div class="stat-content">
                        <h3 class="stat-value">Bs. {{ formatCurrency(estadisticas.ingresos_totales) }}</h3>
                        <p class="stat-label">Ingresos Totales</p>
                    </div>
                </div>

                <!-- Mes Más Membresías -->
                <div class="stat-card bg-orange-50 border-orange-200">
                    <div class="stat-icon bg-orange-100 text-orange-600">
                        <i class="fas fa-trophy"></i>
                    </div>
                    <div class="stat-content">
                        <h3 class="stat-value">{{ estadisticas.mes_mas_membresias?.mes || 'N/A' }}</h3>
                        <p class="stat-label">Mes Más Membresías</p>
                        <p class="stat-sublabel" v-if="estadisticas.mes_mas_membresias">
                            {{ estadisticas.mes_mas_membresias.total_membresias }} membresías
                        </p>
                    </div>
                </div>
            </div>

            <!-- Tarjeta de Membresías Mensuales/Diarias -->
            <div class="card mb-6">
                <div class="card-header">
                    <div class="flex items-center justify-between">
                        <h3 class="card-title">
                            <i class="fas fa-table icon-sm"></i>
                            {{ filters.month !== 'all' ? 'MEMBRESÍAS DIARIAS' : 'MEMBRESÍAS MENSUALES' }}
                        </h3>
                        <span class="badge">
                            {{ filters.month !== 'all' ? membresiasDiarias.length : membresiasMensuales.length }} registros
                        </span>
                    </div>
                </div>

                <div class="table-container">
                    <table class="table">
                        <thead class="table-header">
                            <tr>
                                <th class="table-cell">
                                    <div class="flex items-center gap-1">
                                        <i class="fas fa-calendar icon-sm"></i>
                                        {{ filters.month !== 'all' ? 'FECHA' : 'MES' }}
                                    </div>
                                </th>
                                <th class="table-cell">
                                    <div class="flex items-center gap-1">
                                        <i class="fas fa-id-card icon-sm"></i>
                                        TOTAL MEMBRESÍAS
                                    </div>
                                </th>
                                <th class="table-cell">
                                    <div class="flex items-center gap-1">
                                        <i class="fas fa-money-bill-wave icon-sm"></i>
                                        INGRESOS TOTALES
                                    </div>
                                </th>
                            </tr>
                        </thead>
                        <tbody class="table-body">
                            <template v-if="filters.month !== 'all'">
                                <!-- Vista Diaria -->
                                <tr 
                                    v-for="membresia in membresiasDiarias" 
                                    :key="membresia.fechaRegistro"
                                    class="table-row hover:bg-blue-50 transition-colors"
                                >
                                    <td class="table-cell">
                                        <div class="font-semibold text-gray-800">
                                            {{ formatDate(membresia.fechaRegistro) }}
                                        </div>
                                        <div class="text-xs text-gray-500 mt-1">
                                            {{ formatDay(membresia.fechaRegistro) }}
                                        </div>
                                    </td>
                                    <td class="table-cell">
                                        <div class="flex items-center gap-2">
                                            <span class="badge-primary font-semibold">
                                                {{ membresia.total_membresias }}
                                            </span>
                                            <span class="text-xs text-gray-500">
                                                membresías
                                            </span>
                                        </div>
                                    </td>
                                    <td class="table-cell">
                                        <div class="text-lg font-bold text-green-600">
                                            Bs. {{ formatCurrency(membresia.ingresos_totales) }}
                                        </div>
                                    </td>
                                </tr>
                            </template>
                            <template v-else>
                                <!-- Vista Mensual -->
                                <tr 
                                    v-for="membresia in membresiasMensuales" 
                                    :key="membresia.mes"
                                    class="table-row hover:bg-blue-50 transition-colors"
                                >
                                    <td class="table-cell">
                                        <div class="font-semibold text-gray-800">
                                            {{ membresia.nombre_mes }}
                                        </div>
                                        <div class="text-xs text-gray-500 mt-1">
                                            Año {{ membresia.año }}
                                        </div>
                                    </td>
                                    <td class="table-cell">
                                        <div class="flex items-center gap-2">
                                            <span class="badge-primary font-semibold">
                                                {{ membresia.total_membresias }}
                                            </span>
                                            <span class="text-xs text-gray-500">
                                                membresías
                                            </span>
                                        </div>
                                    </td>
                                    <td class="table-cell">
                                        <div class="text-lg font-bold text-green-600">
                                            Bs. {{ formatCurrency(membresia.ingresos_totales) }}
                                        </div>
                                    </td>
                                </tr>
                            </template>
                            
                            <!-- Estado vacío -->
                            <tr v-if="(filters.month !== 'all' ? membresiasDiarias.length : membresiasMensuales.length) === 0">
                                <td colspan="3" class="table-cell text-center">
                                    <div class="empty-state">
                                        <i class="fas fa-id-card empty-icon"></i>
                                        <h3 class="empty-title">
                                            No se encontraron datos
                                        </h3>
                                        <p class="empty-message">
                                            No hay membresías registradas para los filtros seleccionados.
                                        </p>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </AppLayout>
</template>

<script setup>
import { ref } from 'vue';
import { router } from '@inertiajs/vue3';
import plantillamenudir from '@/Layouts/plantillamenudir.vue';

const props = defineProps({
    membresiasMensuales: Array,
    membresiasDiarias: Array,
    estadisticas: Object,
    filters: Object,
    years: Array
});

// Reactividad para los filtros
const filters = ref({
    year: props.filters?.year || new Date().getFullYear().toString(),
    month: props.filters?.month || 'all'
});

// Aplicar filtros
const applyFilters = () => {
    console.log('Aplicando filtros:', filters.value);
    router.get(route('reportes.membresias'), filters.value, {
        preserveState: true,
        preserveScroll: true,
        replace: true
    });
};

// Resetear filtros
const resetFilters = () => {
    filters.value = {
        year: new Date().getFullYear().toString(),
        month: 'all'
    };
    applyFilters();
};

// Formatear moneda
const formatCurrency = (amount) => {
    if (!amount) return '0.00';
    return parseFloat(amount).toFixed(2).replace(/\d(?=(\d{3})+\.)/g, '$&,');
};

// Formatear fecha
const formatDate = (dateString) => {
    const date = new Date(dateString);
    return date.toLocaleDateString('es-ES', {
        day: '2-digit',
        month: '2-digit',
        year: 'numeric'
    });
};

// Formatear día
const formatDay = (dateString) => {
    const date = new Date(dateString);
    return date.toLocaleDateString('es-ES', {
        weekday: 'long'
    });
};
</script>

<style scoped>
.stat-card {
    @apply border rounded-lg p-6 flex items-center gap-4 transition-all duration-300 hover:shadow-md;
}

.stat-icon {
    @apply w-12 h-12 rounded-full flex items-center justify-center text-lg;
}

.stat-content {
    @apply flex-1;
}

.stat-value {
    @apply text-2xl font-bold text-gray-800 mb-1;
}

.stat-label {
    @apply text-sm text-gray-600 font-medium;
}

.stat-sublabel {
    @apply text-xs text-gray-500 mt-1;
}

.empty-state {
    @apply py-12 text-center;
}

.empty-icon {
    @apply text-6xl text-gray-300 mb-4;
}

.empty-title {
    @apply text-xl font-semibold text-gray-500 mb-2;
}

.empty-message {
    @apply text-gray-400 max-w-sm mx-auto;
}

.badge-primary {
    @apply bg-blue-100 text-blue-800 px-2 py-1 rounded-full text-xs font-semibold;
}
</style>