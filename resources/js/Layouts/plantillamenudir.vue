<template>
  <div id="gymNavigation">
    <nav class="top-nav fixed-nav" :class="{ 'nav-scrolled': isScrolled }">
      <div class="nav-container">
        <div class="left-section">
          <button class="menu-toggle" @click="toggleSidebar" aria-label="Alternar menú">
            <div class="hamburger" :class="{ 'hamburger-active': isSidebarOpen }">
              <span></span>
              <span></span>
              <span></span>
            </div>
          </button>
        </div>

        <div class="center-section">
          <div class="brand-section">
            <div class="logo-container">
              <div class="brand-text">
                <h1 class="logo-title">TEAM ESPARTANOS</h1>
              </div>
            </div>
          </div>
        </div>

        <div class="right-section">
          <div class="search-container">
            <div class="search-input-wrapper">
              <i class="fas fa-search search-icon"></i>
              <input 
                type="search" 
                placeholder="Buscar..." 
                v-model="searchQuery" 
                @input="handleSearchInput"
                class="search-input"
                @focus="isSearchFocused = true"
              >
              <button 
                v-if="searchQuery" 
                @click="clearSearch" 
                class="clear-search-btn"
                aria-label="Limpiar búsqueda"
              >
                <i class="fas fa-times"></i>
              </button>
            </div>
          </div>

          <div class="nav-controls">
            <div class="user-profile" @click="toggleUserMenu">
              <div class="user-avatar">
                <div class="user-initial" v-if="userInitial">
                  {{ userInitial }}
                </div>
                <i v-else class="fas fa-user user-icon"></i>
              </div>
              <div class="user-info">
                <span class="user-name">{{ userName }}</span>
                <span class="user-status">{{ userType }}</span>
              </div>
              
              <div class="user-menu" v-if="showUserMenu">
                <div class="menu-item" @click="goToProfile">
                  <i class="fas fa-user-edit"></i>
                  <span>Editar Perfil</span>
                </div>
                <div class="menu-divider"></div>
                <div class="menu-item logout-item" @click="logout">
                  <i class="fas fa-sign-out-alt"></i>
                  <span>Cerrar Sesión</span>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </nav>

    <aside :class="['sidebar', { 'sidebar-open': isSidebarOpen }]">
      <div class="sidebar-header">
        <div class="sidebar-brand">
          <div class="sidebar-logo">
            <img src="/inf513/grupo04cc/proyecto2/public/img/logo.png" alt="logo" class="sidebar-logo-img">
          </div>
          <div class="sidebar-title-section">
            <h2 class="sidebar-title">TEAM ESPARTANOS</h2>
            <p class="sidebar-subtitle">Panel de {{ userType }}</p>
          </div>
        </div>
        <button class="close-sidebar" @click="toggleSidebar" aria-label="Cerrar menú">
          <i class="fas fa-times close-icon"></i>
        </button>
      </div>

      <nav class="sidebar-nav">
        <div class="nav-section">
          <h3 class="section-title">Principal</h3>
          <ul class="sidebar-menu">
            <li class="menu-item">
              <Link :href="route('encargado')" class="menu-link" :class="{ 'active': $page.component === 'Encargado' }">
                <div class="menu-icon-wrapper">
                  <i class="fas fa-home menu-icon"></i>
                </div>
                <span class="menu-text">INICIO</span>
              </Link>
            </li>
          </ul>
        </div>

        <div v-for="item in menuData" :key="item.name" class="nav-section">
          <div class="section-header" @click="toggleModule(item.name)">
            <h3 class="section-title">{{ item.name }}</h3>
            <i class="fas fa-chevron-down chevron-icon" :class="{ 'rotated': openModules[item.name] }"></i>
          </div>
          <ul class="sidebar-menu" v-show="openModules[item.name]">
            <li v-for="option in item.options" :key="option.name" class="menu-item">
              <Link :href="route(option.route)" class="menu-link" :class="{ 'active': isActiveRoute(option.route) }">
                <div class="menu-icon-wrapper">
                  <i :class="['fas', option.icon || 'fa-circle', 'menu-icon']"></i>
                </div>
                <span class="menu-text">{{ option.name }}</span>
              </Link>
            </li>
          </ul>
        </div>

        <div class="nav-section">
          <div class="section-header" @click="toggleModule('configuracion')">
            <h3 class="section-title">Configuración</h3>
            <i class="fas fa-chevron-down chevron-icon" :class="{ 'rotated': openModules.configuracion }"></i>
          </div>
          <ul class="sidebar-menu" v-show="openModules.configuracion">
            <li class="menu-item">
              <div class="theme-controls-sidebar">
                <div class="theme-section">
                  <h4 class="theme-title">Modo de Color</h4>
                  <div class="theme-buttons">
                    <button 
                      class="theme-btn" 
                      :class="{ 'active': !isNightMode }" 
                      @click="setDayMode"
                    >
                      <i class="fas fa-sun sun-icon"></i>
                      <span>Día</span>
                    </button>
                    <button 
                      class="theme-btn" 
                      :class="{ 'active': isNightMode }" 
                      @click="setNightMode"
                    >
                      <i class="fas fa-moon moon-icon"></i>
                      <span>Noche</span>
                    </button>
                  </div>
                </div>

                <div class="style-section">
                  <h4 class="style-title">Estilo de Interfaz</h4>
                  <div class="select-wrapper-sidebar">
                    <i class="fas fa-palette select-icon"></i>
                    <select v-model="selectedStyle" @change="updateStyles" class="styled-select-sidebar">
                      <option value="defecto">Estilo Director</option>
                      <option value="ninos">Estilo Niño</option>
                      <option value="adultos">Estilo Adulto</option>
                    </select>
                  </div>
                </div>
              </div>
            </li>
          </ul>
        </div> 
      </nav>

      <div class="sidebar-footer">
        <div class="logout-section">
          <button class="logout-btn-sidebar-full" @click="logout">
            <i class="fas fa-sign-out-alt"></i>
            <span>Cerrar Sesión</span>
          </button>
        </div>
      </div>
    </aside>

    <div v-if="isSearching" class="search-modal">
      <div :class="['modal-content', isNightMode ? 'dark-modal' : 'light-modal']">
        <div class="modal-header">
          <h2>Resultados de la búsqueda</h2>
          <button @click="closeSearch" class="modal-close" aria-label="Cerrar búsqueda">
            <i class="fas fa-times"></i>
          </button>
        </div>
        
        <div class="modal-body">
          <div v-if="isLoading" class="loading-indicator">
            <i class="fas fa-spinner fa-spin"></i> 
            <span>Buscando...</span>
          </div>
          
          <ul v-else class="results-list">
            <li v-for="(result, index) in searchResults" :key="index" class="result-item">
              <a :href="result.ruta" class="result-link">
                <div class="result-icon">
                  <i :class="['fas', result.icono || 'fa-circle']"></i>
                </div>
                <div class="result-content">
                  <span class="result-title">{{ result.nombre }}</span>
                  <span class="result-description" v-if="result.descripcion">{{ result.descripcion }}</span>
                </div>
              </a>
            </li>
            <li v-if="searchResults.length === 0 && searchQuery.trim()" class="no-results">
              <div class="no-results-content">
                <i class="fas fa-search"></i>
                <span>No se encontraron resultados para "{{ searchQuery }}"</span>
              </div>
            </li>
          </ul>
        </div>
      </div>
    </div>

    <div 
      v-if="isSidebarOpen" 
      class="sidebar-overlay" 
      @click="toggleSidebar"
    ></div>
    <div class="nav-spacer"></div>
    <VisitaFooter />
  </div>
</template>

<script>
import { Link } from '@inertiajs/vue3';
import VisitaFooter from '@/Components/VisitaFooter.vue';

export default {
  components: {
    Link,
    VisitaFooter 
  },
  props: {
    auth: Object,
  },
  data() {
    return {
      selectedStyle: localStorage.getItem("selectedStyle") || "defecto",
      isNightMode: JSON.parse(localStorage.getItem("isNightMode")) || false,
      userName: "Cargando...",
      userInitial: "",
      userType: "Usuario",
      isSidebarOpen: false,
      isScrolled: false,
      showUserMenu: false,
      menuData: [], 
      openModules: {},
      searchQuery: '',
      isSearching: false,
      isLoading: false,
      searchResults: [],
      searchTimeout: null,
      isSearchFocused: false
    };
  },
  mounted() {
    this.setupUserData();
    this.applyStyles();
    this.setupScrollListener();
    this.setupClickOutsideListeners();
    this.loadMenuData();
    
    this.openCurrentModule();
  },
  watch: {
    selectedStyle(newStyle) {
      localStorage.setItem("selectedStyle", newStyle);
      this.applyStyles();
    },
    isNightMode(newMode) {
      localStorage.setItem("isNightMode", JSON.stringify(newMode));
      this.applyStyles();
    },
  },
  methods: {
    handleSearchInput() {
      this.isSearching = !!this.searchQuery.trim();
      
      if (this.searchTimeout) {
        clearTimeout(this.searchTimeout);
      }
      
      if (this.searchQuery.trim()) {
        this.isLoading = true;
        this.searchTimeout = setTimeout(() => {
          this.performSearch();
        }, 500);
      } else {
        this.searchResults = [];
        this.isLoading = false;
      }
    },
    
    async performSearch() {
      try {
        const response = await axios.get(route("search"), {
          params: {
            query: this.searchQuery
          }
        });
        this.searchResults = response.data || [];
      } catch (error) {
        this.searchResults = [];
      } finally {
        this.isLoading = false;
      }
    },
    
    closeSearch() {
      this.isSearching = false;
      this.searchQuery = '';
      this.searchResults = [];
      this.isLoading = false;
    },
    
    clearSearch() {
      this.searchQuery = '';
      this.closeSearch();
    },
    
    async loadMenuData() {
      try {
        const response = await axios.get(route("menu.options"));
        this.menuData = response.data.menuOptions;
      } catch (error) {
        // Silenciar error en producción
      }
    },
    
    isActiveRoute(routeName) {
      const currentRoute = this.$page.component;
      const routeComponent = this.getRouteComponent(routeName);
      return currentRoute.startsWith(routeComponent);
    },
    
    getRouteComponent(routeName) {
      const parts = routeName.split('.');
      if (parts.length > 0) {
        return parts[0].charAt(0).toUpperCase() + parts[0].slice(1);
      }
      return routeName;
    },

    setupUserData() {
      if (this.auth && typeof this.auth === 'object') {
        let userData = null;
        let tipoUsuarioData = null;
        
        if (this.auth.user) {
          userData = this.auth.user;
          tipoUsuarioData = this.auth.user.tipo_usuario || this.auth.user.tipoUsuario;
        } else if (this.auth.name || this.auth.nombre) {
          userData = this.auth;
          tipoUsuarioData = this.auth.tipo_usuario || this.auth.tipoUsuario;
        }
        
        if (userData) {
          this.userName = userData.nombre || userData.name || "Usuario";
          this.userInitial = this.getUserInitial(this.userName);
          
          if (tipoUsuarioData) {
            if (typeof tipoUsuarioData === 'object') {
              this.userType = tipoUsuarioData.nombre || "Usuario";
            } else {
              this.userType = tipoUsuarioData;
            }
          } else {
            this.userType = "Usuario";
          }
          
          localStorage.setItem("userName", this.userName);
          localStorage.setItem("userType", this.userType);
          return;
        }
      }
      
      if (localStorage.getItem("userName")) {
        this.userName = localStorage.getItem("userName");
        this.userInitial = this.getUserInitial(this.userName);
        this.userType = localStorage.getItem("userType") || "Usuario";
        return;
      }
      
      if (window.Laravel && window.Laravel.user) {
        const user = window.Laravel.user;
        this.userName = user.nombre || user.name || "Usuario";
        this.userInitial = this.getUserInitial(this.userName);
        
        if (user.tipo_usuario) {
          this.userType = user.tipo_usuario;
        } else if (user.tipoUsuario && user.tipoUsuario.nombre) {
          this.userType = user.tipoUsuario.nombre;
        } else {
          this.userType = "Usuario";
        }
        
        localStorage.setItem("userName", this.userName);
        localStorage.setItem("userType", this.userType);
        return;
      }
      
      this.userName = "Usuario";
      this.userInitial = "";
      this.userType = "Usuario";
    },

    getUserInitial(name) {
      if (!name || name === "Cargando..." || name === "Usuario") return "";
      return name.charAt(0).toUpperCase();
    },

    toggleSidebar() {
      this.isSidebarOpen = !this.isSidebarOpen;
    },
    
    toggleModule(moduleName) {
      Object.keys(this.openModules).forEach(key => {
        this.openModules[key] = false;
      });
      if (!this.openModules[moduleName]) {
        this.openModules[moduleName] = true;
      }
    },
    
    openCurrentModule() {
      const currentComponent = this.$page.component;
      
      this.menuData.forEach(item => {
        const hasActiveItem = item.options.some(option => {
          const routeComponent = this.getRouteComponent(option.route);
          return currentComponent.startsWith(routeComponent);
        });
        
        if (hasActiveItem) {
          this.openModules[item.name] = true;
        }
      });
    },
    
    applyStyles() {

  const basePath = window.location.pathname;
  

  let projectBasePath = '';
  

  const projectIndex = basePath.indexOf('proyecto2/public/');
  if (projectIndex !== -1) {

    projectBasePath = basePath.substring(0, projectIndex + 'proyecto2/public/'.length);
  } else {

    projectBasePath = '/';
  }

  const styles = {
    defecto: this.isNightMode
      ? `${projectBasePath}css/estiloPagClienteOscuro.css`
      : `${projectBasePath}css/estiloPagClienteClaro.css`,
    ninos: this.isNightMode
      ? `${projectBasePath}css/estiloPagNinoOscuro.css`
      : `${projectBasePath}css/estiloPagNinoClaro.css`,
    adultos: this.isNightMode
      ? `${projectBasePath}css/estiloPagAdultoOscuro.css`
      : `${projectBasePath}css/estiloPagAdultoClaro.css`,
  };
  document.querySelectorAll('link[rel="stylesheet"][data-page-style]').forEach(link => link.remove());


  const linkTag = document.createElement("link");
  linkTag.rel = "stylesheet";
  linkTag.href = styles[this.selectedStyle];
  linkTag.setAttribute("data-page-style", "true");
  document.head.appendChild(linkTag);
  
},
    
    setupScrollListener() {
      window.addEventListener('scroll', this.handleScroll);
    },
    
    handleScroll() {
      this.isScrolled = window.scrollY > 10;
    },
    
    setupClickOutsideListeners() {
      document.addEventListener('click', this.handleClickOutside);
    },
    
    handleClickOutside(event) {
      if (!event.target.closest('.user-profile')) {
        this.showUserMenu = false;
      }
      if (!event.target.closest('.search-container') && !event.target.closest('.search-modal')) {
        this.closeSearch();
      }
    },
    
    toggleUserMenu() {
      this.showUserMenu = !this.showUserMenu;
    },
    
    goToProfile() {
      this.showUserMenu = false;
      window.location.href = route('perfil.edit');
    },
    
    logout() {
      axios.post(route("logout"))
        .then(() => {
          localStorage.removeItem("userName");
          localStorage.removeItem("userInitial");
          localStorage.removeItem("userType");
          window.location.href = route("login");
        })
        .catch(() => {
          // Manejar error silenciosamente
        });
    },
    
    setDayMode() {
      this.isNightMode = false;
      this.applyStyles();
    },
    
    setNightMode() {
      this.isNightMode = true;
      this.applyStyles();
    },
    
    updateStyles() {
      this.applyStyles();
    }
  },
  beforeUnmount() {
    window.removeEventListener('scroll', this.handleScroll);
    document.removeEventListener('click', this.handleClickOutside);
    if (this.searchTimeout) {
      clearTimeout(this.searchTimeout);
    }
  }
};
</script>

<style scoped>
.section-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  cursor: pointer;
  padding: 12px 16px;
  transition: background-color 0.3s ease;
}
.section-header:hover {
  background-color: rgba(255, 255, 255, 0.1);
}
.chevron-icon {
  width: 16px;
  height: 16px;
  transition: transform 0.3s ease;
  color: currentColor;
}
.chevron-icon.rotated {
  transform: rotate(180deg);
}
.section-title {
  margin: 0;
  flex: 1;
}
.sidebar-menu {
  transition: all 0.3s ease;
  overflow: hidden;
}

.search-container {
  margin-right: 20px;
  position: relative;
}

.search-input-wrapper {
  position: relative;
  display: flex;
  align-items: center;
  background: rgba(255, 255, 255, 0.1);
  border-radius: 24px;
  padding: 8px 16px;
  transition: all 0.3s ease;
  border: 1px solid rgba(255, 255, 255, 0.2);
}

.search-input-wrapper:focus-within {
  background: rgba(255, 255, 255, 0.15);
  border-color: rgba(255, 255, 255, 0.4);
  box-shadow: 0 0 0 2px rgba(255, 255, 255, 0.1);
}

.search-icon {
  color: #c26008;
  margin-right: 8px;
  font-size: 14px;
}

.search-input {
  background: transparent;
  border: none;
  color: #c26008;
  font-size: 14px;
  width: 200px;
  outline: none;
}

.search-input::placeholder {
  color: #c26008;
}

.clear-search-btn {
  background: transparent;
  border: none;
  color: rgba(255, 255, 255, 0.7);
  cursor: pointer;
  padding: 4px;
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  transition: all 0.2s ease;
}

.clear-search-btn:hover {
  background: rgba(255, 255, 255, 0.1);
  color: white;
}

/* Estilos para el modal de búsqueda */
.search-modal {
  position: fixed;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  background-color: rgba(0, 0, 0, 0.5);
  display: flex;
  justify-content: center;
  align-items: flex-start;
  z-index: 1000;
  padding-top: 80px;
}

.modal-content {
  width: 90%;
  max-width: 600px;
  max-height: 70vh;
  border-radius: 12px;
  overflow: hidden;
  display: flex;
  flex-direction: column;
  box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
}

.modal-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 1.5rem;
  border-bottom: 1px solid;
}

.modal-header h2 {
  margin: 0;
  font-size: 1.5rem;
  font-weight: 600;
}

.modal-close {
  background: transparent;
  border: none;
  font-size: 1.2rem;
  cursor: pointer;
  padding: 8px;
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  transition: all 0.2s ease;
}

.modal-body {
  padding: 0;
  overflow-y: auto;
  flex-grow: 1;
}

.loading-indicator {
  display: flex;
  align-items: center;
  justify-content: center;
  padding: 2rem;
  gap: 10px;
}

.results-list {
  list-style: none;
  margin: 0;
  padding: 0;
}

.result-item {
  border-bottom: 1px solid;
  transition: background-color 0.2s ease;
}

.result-item:last-child {
  border-bottom: none;
}

.result-link {
  display: flex;
  align-items: center;
  padding: 1rem 1.5rem;
  text-decoration: none;
  transition: background-color 0.2s ease;
}

.result-link:hover {
  background-color: rgba(0, 0, 0, 0.05);
}

.result-icon {
  width: 40px;
  height: 40px;
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  margin-right: 1rem;
  background: rgba(0, 0, 0, 0.1);
}

.result-content {
  display: flex;
  flex-direction: column;
  flex: 1;
}

.result-title {
  font-weight: 600;
  margin-bottom: 4px;
}

.result-description {
  font-size: 0.875rem;
  opacity: 0.7;
}

.no-results {
  padding: 2rem;
  text-align: center;
}

.no-results-content {
  display: flex;
  flex-direction: column;
  align-items: center;
  gap: 10px;
  opacity: 0.7;
}

.no-results-content i {
  font-size: 2rem;
  margin-bottom: 10px;
}

/* Estilos para el tema claro */
.light-modal {
  background-color: #ffffff;
  color: #2d3748;
  border: 1px solid #e2e8f0;
}

.light-modal .modal-header {
  background-color: #f7fafc;
  border-bottom-color: #e2e8f0;
}

.light-modal .result-item {
  border-bottom-color: #e2e8f0;
}

.light-modal .result-link:hover {
  background-color: #f7fafc;
}

.light-modal .result-icon {
  background: #edf2f7;
  color: #4a5568;
}

.light-modal .modal-close {
  color: #4a5568;
}

.light-modal .modal-close:hover {
  background: #edf2f7;
  color: #2d3748;
}

/* Estilos para el tema oscuro */
.dark-modal {
  background-color: #1e2024;
  color: #f7fafc;
  border: 1px solid #191b1e;
}

.dark-modal .modal-header {
  background-color: #1a202c;
  border-bottom-color: #4a5568;
}

.dark-modal .result-item {
  border-bottom-color: #4a5568;
}

.dark-modal .result-link:hover {
  background-color: #2d3748;
}

.dark-modal .result-icon {
  background: #4a5568;
  color: #e2e8f0;
}

.dark-modal .modal-close {
  color: #e2e8f0;
}

.dark-modal .modal-close:hover {
  background: #4a5568;
  color: white;
}

/* Responsive */
@media (max-width: 768px) {
  .search-container {
    margin-right: 10px;
  }
  
  .search-input {
    width: 150px;
  }
  
  .modal-content {
    width: 95%;
    max-height: 80vh;
  }
}

@media (max-width: 576px) {
  .search-input {
    width: 120px;
  }
  
  .search-input-wrapper {
    padding: 6px 12px;
  }
}
</style>