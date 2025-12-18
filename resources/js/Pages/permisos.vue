<template>
  <div class="min-h-screen bg-gray-50 py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <!-- Header -->
      <div class="mb-8">
        <div class="flex items-center justify-between">
          <div>
            <h1 class="text-3xl font-bold text-gray-900 flex items-center">
              <i class="fas fa-shield-alt text-blue-600 mr-3"></i>
              Gestión de Permisos del Sistema
            </h1>
            <p class="text-gray-600 mt-2">Administra menús, opciones y permisos de usuario</p>
          </div>
          <div class="flex items-center space-x-3">
            <span class="bg-blue-100 text-blue-800 px-3 py-1 rounded-full text-sm font-medium">
              {{ getNivelActual }}
            </span>
          </div>
        </div>
      </div>

      <!-- Breadcrumb -->
      <div class="mb-6">
        <nav class="flex space-x-2 text-sm">
          <button 
            @click="resetNavegacion" 
            class="text-blue-600 hover:text-blue-800 font-medium"
            :class="{ 'text-gray-500': menuSeleccionado }"
          >
            Menús
          </button>
          <span v-if="menuSeleccionado" class="text-gray-400">/</span>
          <button 
            v-if="menuSeleccionado" 
            @click="cerrarOpciones"
            class="text-blue-600 hover:text-blue-800 font-medium"
            :class="{ 'text-gray-500': opcionSeleccionada }"
          >
            {{ menuSeleccionado.nombre }}
          </button>
          <span v-if="opcionSeleccionada" class="text-gray-400">/</span>
          <button 
            v-if="opcionSeleccionada" 
            @click="cerrarPermisos"
            class="text-blue-600 hover:text-blue-800 font-medium"
            :class="{ 'text-gray-500': permisoSeleccionado }"
          >
            {{ opcionSeleccionada.nombre }}
          </button>
          <span v-if="permisoSeleccionado" class="text-gray-400">/</span>
          <span v-if="permisoSeleccionado" class="text-gray-600">
            {{ permisoSeleccionado.accion }}
          </span>
        </nav>
      </div>

      <!-- Main Content -->
      <div class="grid grid-cols-1 lg:grid-cols-4 gap-6">
        <!-- Sidebar - Menús en 2 columnas -->
        <div class="lg:col-span-1" v-if="!menuSeleccionado">
          <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <div class="flex items-center justify-between mb-6">
              <h2 class="text-xl font-semibold text-gray-800">Menús del Sistema</h2>
              <button 
                @click="abrirModalMenu()" 
                class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition-colors duration-200 flex items-center space-x-2"
              >
                <i class="fas fa-plus"></i>
                <span>Nuevo</span>
              </button>
            </div>
            
            <div class="grid grid-cols-1 gap-3">
              <div 
                v-for="menu in menus" 
                :key="menu.codMenu"
                class="p-4 border border-gray-200 rounded-lg hover:border-blue-300 hover:bg-blue-50 transition-colors duration-200 cursor-pointer group"
                @click="verOpciones(menu.codMenu)"
              >
                <div class="flex items-center justify-between">
                  <div class="flex items-center space-x-3">
                    <i :class="`${menu.icono || 'fas fa-folder'} text-blue-500 text-lg`"></i>
                    <div>
                      <h3 class="font-medium text-gray-900 group-hover:text-blue-700">{{ menu.nombre }}</h3>
                      <p class="text-sm text-gray-500">{{ menu.opciones_count }} opciones</p>
                    </div>
                  </div>
                  <div class="flex space-x-1">
                    <button 
                      @click.stop="abrirModalMenu(menu)"
                      class="p-2 text-yellow-600 hover:bg-yellow-50 rounded-lg transition-colors duration-200"
                      title="Editar menú"
                    >
                      <i class="fas fa-edit text-sm"></i>
                    </button>
                    <button 
                      @click.stop="eliminarMenu(menu.codMenu)"
                      class="p-2 text-red-600 hover:bg-red-50 rounded-lg transition-colors duration-200"
                      title="Eliminar menú"
                    >
                      <i class="fas fa-trash text-sm"></i>
                    </button>
                  </div>
                </div>
              </div>
              
              <div v-if="menus.length === 0" class="text-center py-8 text-gray-500 col-span-2">
                <i class="fas fa-inbox text-4xl mb-3"></i>
                <p>No hay menús configurados</p>
              </div>
            </div>
          </div>
        </div>

        <!-- Main Panel -->
        <div class="lg:col-span-3">
          <!-- Opciones Panel en 2 columnas -->
          <div v-if="menuSeleccionado && !opcionSeleccionada" class="bg-white rounded-xl shadow-sm border border-gray-200">
            <div class="p-6 border-b border-gray-200">
              <div class="flex items-center justify-between">
                <div>
                  <h2 class="text-xl font-semibold text-gray-800 flex items-center">
                    <i :class="`${menuSeleccionado.icono || 'fas fa-folder'} text-blue-500 mr-3`"></i>
                    {{ menuSeleccionado.nombre }}
                  </h2>
                  <p class="text-gray-600 mt-1">Opciones de menú y sus permisos</p>
                </div>
                <div class="flex space-x-3">
                  <button 
                    @click="abrirModalOpcion()" 
                    class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition-colors duration-200 flex items-center space-x-2"
                  >
                    <i class="fas fa-plus"></i>
                    <span>Nueva Opción</span>
                  </button>
                  <button 
                    @click="cerrarOpciones" 
                    class="bg-gray-500 text-white px-4 py-2 rounded-lg hover:bg-gray-600 transition-colors duration-200 flex items-center space-x-2"
                  >
                    <i class="fas fa-arrow-left"></i>
                    <span>Volver</span>
                  </button>
                </div>
              </div>
            </div>

            <div class="p-6">
              <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div 
                  v-for="opcion in opciones" 
                  :key="opcion.codOpcion"
                  class="border border-gray-200 rounded-lg p-4 hover:border-blue-300 hover:shadow-md transition-all duration-200"
                >
                  <div class="flex items-start justify-between mb-3">
                    <div class="flex items-center space-x-3">
                      <i :class="`${opcion.icono || 'fas fa-link'} text-green-500 text-lg`"></i>
                      <div>
                        <h3 class="font-semibold text-gray-900">{{ opcion.nombre }}</h3>
                        <p class="text-sm text-gray-500">{{ opcion.ruta }}</p>
                      </div>
                    </div>
                    <div class="flex space-x-1">
                      <button 
                        @click="abrirModalOpcion(opcion)"
                        class="p-2 text-yellow-600 hover:bg-yellow-50 rounded-lg transition-colors duration-200"
                        title="Editar opción"
                      >
                        <i class="fas fa-edit text-sm"></i>
                      </button>
                      <button 
                        @click="eliminarOpcion(opcion.codOpcion)"
                        class="p-2 text-red-600 hover:bg-red-50 rounded-lg transition-colors duration-200"
                        title="Eliminar opción"
                      >
                        <i class="fas fa-trash text-sm"></i>
                      </button>
                    </div>
                  </div>
                  
                  <div class="flex items-center justify-between">
                    <button 
                      @click="verPermisos(opcion.codOpcion)"
                      class="text-blue-600 hover:text-blue-800 text-sm font-medium flex items-center space-x-1"
                    >
                      <i class="fas fa-shield-alt"></i>
                      <span>Gestionar Permisos</span>
                    </button>
                    <span class="bg-gray-100 text-gray-700 px-2 py-1 rounded text-xs">
                      {{ opcion.permisos_count }} permisos
                    </span>
                  </div>
                </div>
              </div>

              <div v-if="opciones.length === 0" class="text-center py-12 text-gray-500">
                <i class="fas fa-list-alt text-4xl mb-3"></i>
                <p class="text-lg font-medium">No hay opciones configuradas</p>
                <p class="text-sm">Agrega opciones para organizar los permisos del sistema</p>
              </div>
            </div>
          </div>

          <!-- Permisos Panel -->
          <div v-if="opcionSeleccionada && !permisoSeleccionado" class="bg-white rounded-xl shadow-sm border border-gray-200">
            <div class="p-6 border-b border-gray-200">
              <div class="flex items-center justify-between">
                <div>
                  <h2 class="text-xl font-semibold text-gray-800 flex items-center">
                    <i :class="`${opcionSeleccionada.icono || 'fas fa-link'} text-green-500 mr-3`"></i>
                    {{ opcionSeleccionada.nombre }}
                  </h2>
                  <p class="text-gray-600 mt-1">Permisos y acciones disponibles</p>
                </div>
                <div class="flex space-x-3">
                  <button 
                    @click="abrirModalPermiso()" 
                    class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition-colors duration-200 flex items-center space-x-2"
                  >
                    <i class="fas fa-plus"></i>
                    <span>Nuevo Permiso</span>
                  </button>
                  <button 
                    @click="cerrarPermisos" 
                    class="bg-gray-500 text-white px-4 py-2 rounded-lg hover:bg-gray-600 transition-colors duration-200 flex items-center space-x-2"
                  >
                    <i class="fas fa-arrow-left"></i>
                    <span>Volver</span>
                  </button>
                </div>
              </div>
            </div>

            <div class="p-6">
              <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div 
                  v-for="permiso in permisos" 
                  :key="permiso.codPermiso"
                  class="border border-gray-200 rounded-lg p-4 hover:border-purple-300 hover:shadow-md transition-all duration-200"
                >
                  <div class="flex items-center justify-between mb-3">
                    <div class="flex items-center space-x-3">
                      <i class="fas fa-shield-alt text-purple-500 text-lg"></i>
                      <div>
                        <h3 class="font-semibold text-gray-900">{{ permiso.accion }}</h3>
                        <p class="text-sm text-gray-500">Acción de permiso</p>
                      </div>
                    </div>
                    <div class="flex space-x-1">
                      <button 
                        @click="eliminarPermiso(permiso.codPermiso)"
                        class="p-2 text-red-600 hover:bg-red-50 rounded-lg transition-colors duration-200"
                        title="Eliminar permiso"
                      >
                        <i class="fas fa-trash text-sm"></i>
                      </button>
                    </div>
                  </div>
                  
                  <div class="flex items-center justify-between">
                    <button 
                      @click="verTiposUsuario(permiso.codPermiso)"
                      class="text-purple-600 hover:text-purple-800 text-sm font-medium flex items-center space-x-1"
                    >
                      <i class="fas fa-users"></i>
                      <span>Gestionar Tipos de Usuario</span>
                    </button>
                    <span class="bg-purple-100 text-purple-700 px-2 py-1 rounded text-xs">
                      {{ permiso.tipo_usuarios_count }} tipos
                    </span>
                  </div>
                </div>
              </div>

              <div v-if="permisos.length === 0" class="text-center py-12 text-gray-500">
                <i class="fas fa-shield-alt text-4xl mb-3"></i>
                <p class="text-lg font-medium">No hay permisos configurados</p>
                <p class="text-sm">Agrega permisos para controlar el acceso a esta opción</p>
              </div>
            </div>
          </div>

          <!-- Tipos de Usuario Panel en 3 columnas -->
          <div v-if="permisoSeleccionado" class="bg-white rounded-xl shadow-sm border border-gray-200">
            <div class="p-6 border-b border-gray-200">
              <div class="flex items-center justify-between">
                <div>
                  <h2 class="text-xl font-semibold text-gray-800 flex items-center">
                    <i class="fas fa-users text-purple-500 mr-3"></i>
                    Permiso: {{ permisoSeleccionado.accion }}
                  </h2>
                  <p class="text-gray-600 mt-1">Tipos de usuario con acceso a este permiso</p>
                </div>
                <div class="flex space-x-3">
                  <button 
                    @click="abrirModalTipoUsuario()" 
                    class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition-colors duration-200 flex items-center space-x-2"
                  >
                    <i class="fas fa-plus"></i>
                    <span>Agregar Tipo</span>
                  </button>
                  <button 
                    @click="cerrarTiposUsuario" 
                    class="bg-gray-500 text-white px-4 py-2 rounded-lg hover:bg-gray-600 transition-colors duration-200 flex items-center space-x-2"
                  >
                    <i class="fas fa-arrow-left"></i>
                    <span>Volver</span>
                  </button>
                </div>
              </div>
            </div>

            <div class="p-6">
              <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                <div 
                  v-for="tipo in tiposUsuario" 
                  :key="tipo.codTipoUsuario"
                  class="border border-gray-200 rounded-lg p-4 hover:border-red-300 hover:shadow-md transition-all duration-200"
                >
                  <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-3">
                      <i class="fas fa-user-tag text-red-500 text-lg"></i>
                      <div>
                        <h3 class="font-semibold text-gray-900">{{ tipo.nombre }}</h3>
                        <p class="text-sm text-gray-500">Tipo de usuario</p>
                      </div>
                    </div>
                    <button 
                      @click="quitarTipoUsuario(tipo.codTipoUsuario)"
                      class="p-2 text-red-600 hover:bg-red-50 rounded-lg transition-colors duration-200"
                      title="Quitar tipo de usuario"
                    >
                      <i class="fas fa-times text-sm"></i>
                    </button>
                  </div>
                </div>
              </div>

              <div v-if="tiposUsuario.length === 0" class="text-center py-12 text-gray-500">
                <i class="fas fa-user-slash text-4xl mb-3"></i>
                <p class="text-lg font-medium">No hay tipos de usuario asignados</p>
                <p class="text-sm">Agrega tipos de usuario para otorgar este permiso</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Modal para Menú -->
    <div v-if="modalMenu" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center p-4 z-50">
      <div class="bg-white rounded-xl shadow-2xl max-w-md w-full">
        <div class="p-6 border-b border-gray-200">
          <h3 class="text-xl font-semibold text-gray-800">
            {{ menuEditando ? 'Editar Menú' : 'Nuevo Menú' }}
          </h3>
        </div>
        <div class="p-6">
          <form @submit.prevent="guardarMenu">
            <div class="space-y-4">
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Nombre</label>
                <input 
                  v-model="formMenu.nombre"
                  type="text" 
                  class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                  placeholder="Nombre del menú"
                  required
                >
              </div>
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Ícono</label>
                <input 
                  v-model="formMenu.icono"
                  type="text" 
                  class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                  placeholder="fas fa-home"
                >
                <p class="text-xs text-gray-500 mt-1">Usa clases de FontAwesome (opcional)</p>
              </div>
            </div>
            <div class="flex justify-end space-x-3 mt-6">
              <button type="button" @click="cerrarModal" class="px-4 py-2 text-gray-600 hover:text-gray-800">
                Cancelar
              </button>
              <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition-colors duration-200">
                {{ menuEditando ? 'Actualizar' : 'Crear' }}
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>

    <!-- Modal para Opción -->
    <div v-if="modalOpcion" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center p-4 z-50">
      <div class="bg-white rounded-xl shadow-2xl max-w-md w-full">
        <div class="p-6 border-b border-gray-200">
          <h3 class="text-xl font-semibold text-gray-800">
            {{ opcionEditando ? 'Editar Opción' : 'Nueva Opción' }}
          </h3>
        </div>
        <div class="p-6">
          <form @submit.prevent="guardarOpcion">
            <div class="space-y-4">
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Nombre</label>
                <input 
                  v-model="formOpcion.nombre"
                  type="text" 
                  class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                  placeholder="Nombre de la opción"
                  required
                >
              </div>
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Ruta</label>
                <input 
                  v-model="formOpcion.ruta"
                  type="text" 
                  class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                  placeholder="/ruta"
                  required
                >
              </div>
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Ícono</label>
                <input 
                  v-model="formOpcion.icono"
                  type="text" 
                  class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                  placeholder="fas fa-link"
                >
              </div>
            </div>
            <div class="flex justify-end space-x-3 mt-6">
              <button type="button" @click="cerrarModal" class="px-4 py-2 text-gray-600 hover:text-gray-800">
                Cancelar
              </button>
              <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition-colors duration-200">
                {{ opcionEditando ? 'Actualizar' : 'Crear' }}
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>

    <!-- Modal para Permiso -->
    <div v-if="modalPermiso" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center p-4 z-50">
      <div class="bg-white rounded-xl shadow-2xl max-w-md w-full">
        <div class="p-6 border-b border-gray-200">
          <h3 class="text-xl font-semibold text-gray-800">Nuevo Permiso</h3>
        </div>
        <div class="p-6">
          <form @submit.prevent="guardarPermiso">
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">Acción</label>
              <input 
                v-model="formPermiso.accion"
                type="text" 
                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                placeholder="Nombre de la acción"
                required
              >
              <p class="text-xs text-gray-500 mt-1">Ej: crear, editar, eliminar, ver</p>
            </div>
            <div class="flex justify-end space-x-3 mt-6">
              <button type="button" @click="cerrarModal" class="px-4 py-2 text-gray-600 hover:text-gray-800">
                Cancelar
              </button>
              <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition-colors duration-200">
                Crear
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>

    <!-- Modal para Tipo de Usuario -->
    <div v-if="modalTipoUsuario" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center p-4 z-50">
      <div class="bg-white rounded-xl shadow-2xl max-w-md w-full">
        <div class="p-6 border-b border-gray-200">
          <h3 class="text-xl font-semibold text-gray-800">Agregar Tipo de Usuario</h3>
        </div>
        <div class="p-6">
          <form @submit.prevent="guardarTipoUsuario">
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">Tipo de Usuario</label>
              <select 
                v-model="formTipoUsuario.codTipoUsuarioF"
                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                required
              >
                <option value="">Selecciona un tipo de usuario</option>
                <option 
                  v-for="tipo in tiposUsuarioDisponibles" 
                  :key="tipo.codTipoUsuario"
                  :value="tipo.codTipoUsuario"
                >
                  {{ tipo.nombre }}
                </option>
              </select>
            </div>
            <div class="flex justify-end space-x-3 mt-6">
              <button type="button" @click="cerrarModal" class="px-4 py-2 text-gray-600 hover:text-gray-800">
                Cancelar
              </button>
              <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition-colors duration-200">
                Agregar
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import axios from "axios";

export default {
  data() {
    return {
      menus: [],
      opciones: [],
      permisos: [],
      tiposUsuario: [],
      tiposUsuarioDisponibles: [],
      menuSeleccionado: null,
      opcionSeleccionada: null,
      permisoSeleccionado: null,
      
      // Estados de modales
      modalMenu: false,
      modalOpcion: false,
      modalPermiso: false,
      modalTipoUsuario: false,
      
      // Datos para edición
      menuEditando: null,
      opcionEditando: null,
      
      // Formularios
      formMenu: {
        nombre: '',
        icono: ''
      },
      formOpcion: {
        nombre: '',
        ruta: '',
        icono: ''
      },
      formPermiso: {
        accion: ''
      },
      formTipoUsuario: {
        codTipoUsuarioF: ''
      }
    };
  },

  computed: {
    getNivelActual() {
      if (this.permisoSeleccionado) return 'Tipos de Usuario';
      if (this.opcionSeleccionada) return 'Permisos';
      if (this.menuSeleccionado) return 'Opciones';
      return 'Menús';
    }
  },

  methods: {
    // Navegación
    resetNavegacion() {
      this.menuSeleccionado = null;
      this.opcionSeleccionada = null;
      this.permisoSeleccionado = null;
      this.opciones = [];
      this.permisos = [];
      this.tiposUsuario = [];
    },

    // Modales
    abrirModalMenu(menu = null) {
      this.menuEditando = menu;
      this.formMenu = {
        nombre: menu?.nombre || '',
        icono: menu?.icono || ''
      };
      this.modalMenu = true;
    },

    abrirModalOpcion(opcion = null) {
      this.opcionEditando = opcion;
      this.formOpcion = {
        nombre: opcion?.nombre || '',
        ruta: opcion?.ruta || '',
        icono: opcion?.icono || ''
      };
      this.modalOpcion = true;
    },

    abrirModalPermiso() {
      this.formPermiso.accion = '';
      this.modalPermiso = true;
    },

    async abrirModalTipoUsuario() {
      try {
        const response = await axios.get(route('tiposUsuario.listarTodos'));
        this.tiposUsuarioDisponibles = response.data;
        this.formTipoUsuario.codTipoUsuarioF = '';
        this.modalTipoUsuario = true;
      } catch (error) {
        console.error('Error cargando tipos de usuario:', error);
        alert('Error al cargar los tipos de usuario');
      }
    },

    cerrarModal() {
      this.modalMenu = false;
      this.modalOpcion = false;
      this.modalPermiso = false;
      this.modalTipoUsuario = false;
      this.menuEditando = null;
      this.opcionEditando = null;
    },

    // CRUD Menús
    async cargarMenus() {
      try {
        const response = await axios.get(route('menus.listar'));
        this.menus = response.data;
      } catch (error) {
        console.error('Error cargando menús:', error);
        alert('Error al cargar los menús');
      }
    },

    async guardarMenu() {
      try {
        if (this.menuEditando) {
          await axios.put(route('menus.actualizar', { codMenu: this.menuEditando.codMenu }), this.formMenu);
        } else {
          await axios.post(route('menus.crear'), this.formMenu);
        }
        await this.cargarMenus();
        this.cerrarModal();
        alert('Menú guardado correctamente');
      } catch (error) {
        console.error('Error guardando menú:', error);
        alert('Error al guardar el menú');
      }
    },

    async eliminarMenu(codMenu) {
      if (confirm('¿Estás seguro de eliminar este menú? Se eliminarán todas sus opciones y permisos.')) {
        try {
          await axios.delete(route('menus.eliminar', { codMenu }));
          await this.cargarMenus();
          alert('Menú eliminado correctamente');
        } catch (error) {
          console.error('Error eliminando menú:', error);
          alert('Error al eliminar el menú');
        }
      }
    },

    async verOpciones(codMenu) {
      try {
        const response = await axios.get(route('opciones.listar', { codMenu }));
        this.opciones = response.data;
        this.menuSeleccionado = this.menus.find((m) => m.codMenu === codMenu);
      } catch (error) {
        console.error('Error cargando opciones:', error);
        alert('Error al cargar las opciones');
      }
    },

    // CRUD Opciones
    cerrarOpciones() {
      this.menuSeleccionado = null;
      this.opciones = [];
    },

    async guardarOpcion() {
      try {
        if (this.opcionEditando) {
          await axios.put(route('opciones.actualizar', { codOpcion: this.opcionEditando.codOpcion }), this.formOpcion);
        } else {
          await axios.post(route('opciones.crear'), {
            ...this.formOpcion,
            codMenuF: this.menuSeleccionado.codMenu,
          });
        }
        await this.verOpciones(this.menuSeleccionado.codMenu);
        this.cerrarModal();
        alert('Opción guardada correctamente');
      } catch (error) {
        console.error('Error guardando opción:', error);
        alert('Error al guardar la opción');
      }
    },

    async eliminarOpcion(codOpcion) {
      if (confirm('¿Estás seguro de eliminar esta opción? Se eliminarán todos sus permisos.')) {
        try {
          await axios.delete(route('opciones.eliminar', { codOpcion }));
          await this.verOpciones(this.menuSeleccionado.codMenu);
          alert('Opción eliminada correctamente');
        } catch (error) {
          console.error('Error eliminando opción:', error);
          alert('Error al eliminar la opción');
        }
      }
    },

    async verPermisos(codOpcion) {
      try {
        const response = await axios.get(route('permisos.listar', { codOpcion }));
        this.permisos = response.data;
        this.opcionSeleccionada = this.opciones.find((o) => o.codOpcion === codOpcion);
      } catch (error) {
        console.error('Error cargando permisos:', error);
        alert('Error al cargar los permisos');
      }
    },

    // CRUD Permisos
    cerrarPermisos() {
      this.opcionSeleccionada = null;
      this.permisos = [];
    },

    async guardarPermiso() {
      try {
        await axios.post(route('permisos.crear'), {
          accion: this.formPermiso.accion,
          codOpcionF: this.opcionSeleccionada.codOpcion,
        });
        await this.verPermisos(this.opcionSeleccionada.codOpcion);
        this.cerrarModal();
        alert('Permiso creado correctamente');
      } catch (error) {
        console.error('Error guardando permiso:', error);
        alert('Error al crear el permiso');
      }
    },

    async eliminarPermiso(codPermiso) {
      if (confirm('¿Estás seguro de eliminar este permiso?')) {
        try {
          await axios.delete(route('permisos.eliminar', { codPermiso }));
          await this.verPermisos(this.opcionSeleccionada.codOpcion);
          alert('Permiso eliminado correctamente');
        } catch (error) {
          console.error('Error eliminando permiso:', error);
          alert('Error al eliminar el permiso');
        }
      }
    },

    async verTiposUsuario(codPermiso) {
      try {
        const response = await axios.get(route('tiposUsuario.listar', { codPermiso }));
        this.tiposUsuario = response.data;
        this.permisoSeleccionado = this.permisos.find((p) => p.codPermiso === codPermiso);
      } catch (error) {
        console.error('Error cargando tipos de usuario:', error);
        alert('Error al cargar los tipos de usuario');
      }
    },

    // CRUD Tipos de Usuario
    cerrarTiposUsuario() {
      this.permisoSeleccionado = null;
      this.tiposUsuario = [];
    },

    async guardarTipoUsuario() {
      try {
        await axios.post(route('tiposUsuario.agregar', { 
          codPermiso: this.permisoSeleccionado.codPermiso 
        }), { 
          codTipoUsuarioF: parseInt(this.formTipoUsuario.codTipoUsuarioF) 
        });
        await this.verTiposUsuario(this.permisoSeleccionado.codPermiso);
        this.cerrarModal();
        alert('Tipo de usuario agregado correctamente');
      } catch (error) {
        console.error('Error agregando tipo de usuario:', error);
        if (error.response?.status === 409) {
          alert('Este tipo de usuario ya tiene asignado este permiso.');
        } else {
          alert('Error al agregar el tipo de usuario');
        }
      }
    },

    async quitarTipoUsuario(codTipoUsuario) {
      if (confirm('¿Estás seguro de quitar este tipo de usuario?')) {
        try {
          await axios.delete(route('tiposUsuario.quitar', { 
            codPermiso: this.permisoSeleccionado.codPermiso, 
            codTipoUsuario: codTipoUsuario 
          }));
          await this.verTiposUsuario(this.permisoSeleccionado.codPermiso);
          alert('Tipo de usuario quitado correctamente');
        } catch (error) {
          console.error('Error quitando tipo de usuario:', error);
          alert('Error al quitar el tipo de usuario');
        }
      }
    }
  },

  mounted() {
    this.cargarMenus();
  },
};
</script>

<style scoped>
.fixed {
  position: fixed;
}
.inset-0 {
  top: 0;
  right: 0;
  bottom: 0;
  left: 0;
}
.z-50 {
  z-index: 50;
}
</style>