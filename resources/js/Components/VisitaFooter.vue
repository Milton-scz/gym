<template>
  <footer class="site-footer">
    <div class="footer-container">
      <div class="footer-content">
        <p class="visit-stat">
          <span class="stat-label">Visitas a esta página:</span>
          <span class="visit-counter">{{ formattedVisitaCount }}</span>
        </p>
      </div>
    </div>
  </footer>
</template>

<script>
import { ref, onMounted, computed } from 'vue';
import axios from 'axios';

export default {
  name: 'PageVisitsFooter',
  setup() {
    const visitaCount = ref(0);

    const formattedVisitaCount = computed(() => {
      return new Intl.NumberFormat('es-ES').format(visitaCount.value);
    });

    const fetchVisitCount = async () => {
      try {
        let ruta = window.location.pathname;
        const prefijo = '/inf513/grupo04cc/proyecto2/public';
        
        if (ruta.startsWith(prefijo)) {
          ruta = ruta.replace(prefijo, ''); 
        }

        const response = await axios.get(route('api.visitas'), {
          params: { ruta },
        });

        if (response.data?.visitas !== undefined) {
          visitaCount.value = response.data.visitas;
        }
      } catch (error) {
        console.error('Error al obtener estadísticas de visitas:', error);
      }
    };

    onMounted(() => {
      fetchVisitCount();
    });

    return {
      visitaCount,
      formattedVisitaCount
    };
  },
};
</script>

<style scoped>
.site-footer {
  position: fixed;
  bottom: 0;
  left: 50%;
  transform: translateX(-50%);
  width: 45%;
  min-width: 300px;
  z-index: 100;
  font-family: 'Inter', 'SF Pro Display', -apple-system, BlinkMacSystemFont, sans-serif;
}

.footer-container {
  background: linear-gradient(135deg, var(--primary-brown), #a3631f) !important;
  border-top: 3px solid var(--gold);
  border-top-left-radius: 16px;
  border-top-right-radius: 16px;
  padding: 0.3rem 1.5rem;
  box-shadow: var(--shadow-lg);
}

.footer-content {
  max-width: 1000px;
  margin: 0 auto;
  display: flex;
  justify-content: center;
  align-items: center;
}

.visit-stat {
  display: flex;
  align-items: center;
  gap: 0.8rem;
  margin: 0;
  font-size: 0.85rem;
  color: white !important;
  letter-spacing: 0.2px;
  text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.3);
  font-weight: 600;
}

.stat-label {
  font-weight: 700;
  font-family: 'Inter', sans-serif;
  white-space: nowrap;
   color: white !important;
}

.visit-counter {
  font-weight: 800;
  color: white !important;
  background: rgba(255, 255, 255, 0.15);
  width: 32px;
  height: 32px;
  border-radius: 50%;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  box-shadow: 0 2px 8px rgba(0, 0, 0, 0.3);
  border: 2px solid var(--gold);
  transition: var(--transition);
  font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
  font-size: 0.8rem;
}

.visit-counter:hover {
  transform: translateY(-1px);
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.4);
  background: rgba(255, 255, 255, 0.25);
}

@media (max-width: 768px) {
  .site-footer {
    width: 65%;
  }
  
  .footer-container {
    padding: 0.25rem 1.2rem;
  }
  
  .visit-stat {
    font-size: 0.8rem;
    gap: 0.6rem;
  }
  
  .visit-counter {
    width: 28px;
    height: 28px;
    font-size: 0.75rem;
  }
}

@media (max-width: 480px) {
  .site-footer {
    width: 85%;
    min-width: 280px;
  }
  
  .footer-container {
    padding: 0.2rem 1rem;
    border-top-left-radius: 12px;
    border-top-right-radius: 12px;
  }
  
  .visit-stat {
    font-size: 0.75rem;
    gap: 0.5rem;
    flex-direction: row;
    text-align: center;
  }
  
  .visit-counter {
    width: 26px;
    height: 26px;
    font-size: 0.7rem;
  }
}

/* Para pantallas muy pequeñas */
@media (max-width: 360px) {
  .site-footer {
    width: 95%;
    min-width: 260px;
  }
  
  .visit-stat {
    font-size: 0.7rem;
    gap: 0.4rem;
  }
  
  .stat-label {
    font-size: 0.7rem;
     color: white !important;
  }
  
}
</style>