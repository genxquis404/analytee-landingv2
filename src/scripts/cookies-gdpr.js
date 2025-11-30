/**
 * Cookie Management Script - GDPR & WCAG Compliant v3.0
 * ÚNICA IMPLEMENTACIÓN CONSOLIDADA
 * Cumple con Artículo 7 GDPR y WCAG 2.1 AA
 * Persistencia indefinida hasta acción explícita del usuario
 * Integración mejorada con analytics y sistema de traducciones
 */

class CookieManagerGDPR {
  constructor() {
    this.consentKey = 'cookieConsent';
    this.analyticsKey = 'cookieAnalytics';
    this.preferencesKey = 'cookiePreferences';
    this.banner = null;
    this.preferences = null;
    this.isVisible = false;
    this.startTime = null;
    this.announcer = null;
    
    this.init();
  }

  init() {
    // Evitar múltiples inicializaciones
    if (window.cookieManager && window.cookieManager.initialized) {
      console.warn('CookieManager ya inicializado. Evitando duplicación.');
      return;
    }

    // Marcar como inicializado
    this.initialized = true;
    
    // Verificar si ya hay consentimiento
    if (this.hasConsent()) {
      this.applyConsent();
      this.notifyAnalytics();
      return;
    }

// Crear banner y esperar a que los estilos se inserten
this.createBanner();

requestAnimationFrame(() => {
    // Montar el banner cuando el DOM ya procesó los estilos
    this.showBanner = () => {
        if (!this.banner) return;

        document.body.appendChild(this.banner);

        requestAnimationFrame(() => {
            this.banner.classList.add("show");
            this.isVisible = true;
            this.startTime = Date.now();
        });
    };

    this.showBanner();
    this.attachEventListeners();
    this.startAccessibilityMonitoring();
});
    
    // Notificar sistema de traducciones
    this.notifyTranslationSystem();
  }

  hasConsent() {
    return localStorage.getItem(this.consentKey) !== null;
  }

  getConsent() {
    return localStorage.getItem(this.consentKey);
  }

  hasAnalyticsConsent() {
    return localStorage.getItem(this.analyticsKey) === 'true';
  }

  createBanner() {
    // Usar banner existente en HTML en lugar de crear dinámicamente
    this.banner = document.getElementById('cookie-banner');
    
    if (!this.banner) {
      console.error('Banner de cookies no encontrado en el HTML');
      this.createFallbackBanner();
      return;
    }

    // Añadir estilos mejorados solo si no existen
    if (!document.getElementById('cookie-banner-styles')) {
      this.addStyles();
    }
  }

  addStyles() {
    const style = document.createElement('style');
    style.id = 'cookie-banner-styles';
    style.textContent = `
      #cookie-banner {
        transform: translateY(100%);
        background: #1a1a1a;
        border-top: 3px solid #004AAD;
        z-index: 9999;
      }
      
      #cookie-banner.show {
        transform: translateY(0);
      }
      
      #cookie-banner.hide {
        transform: translateY(100%);
      }
      
      /* Mejoras de accesibilidad */
      #cookie-banner button {
        min-height: 44px;
        min-width: 120px;
        font-size: 16px;
        font-weight: 600;
        border: 2px solid transparent;
        border-radius: 8px;
        padding: 12px 20px;
        cursor: pointer;
        transition: all 0.2s ease;
        position: relative;
      }
      
      #cookie-banner button:focus,
      #cookie-banner button:focus-visible {
        outline: 3px solid #00C4FF;
        outline-offset: 2px;
        border-color: #00C4FF;
      }
      
      #cookie-banner button:hover {
        transform: translateY(-1px);
      }
      
      /* Alto contraste */
      @media (prefers-contrast: high) {
        #cookie-banner {
          background: #000000;
          border-color: #ffffff;
        }
        
        #cookie-banner button {
          border: 2px solid #ffffff;
        }
      }
      
      /* Modal de preferencias */
      #cookie-preferences-modal {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.7);
        z-index: 10000;
        align-items: center;
        justify-content: center;
      }
      
      #cookie-preferences-modal.show {
        display: flex;
      }
      
      .cookie-modal-content {
        background: white;
        color: #333;
        padding: 2rem;
        border-radius: 0.5rem;
        max-width: 500px;
        width: 90%;
        max-height: 80vh;
        overflow-y: auto;
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3);
      }
      
      .cookie-category {
        margin-bottom: 1.5rem;
        padding-bottom: 1.5rem;
        border-bottom: 1px solid #e5e7eb;
      }
      
      .cookie-category:last-child {
        border-bottom: none;
      }
      
      .cookie-toggle {
        position: relative;
        display: inline-block;
        width: 50px;
        height: 24px;
        background: #e5e7eb;
        border-radius: 12px;
        cursor: pointer;
        transition: background 0.3s;
        border: 2px solid transparent;
      }
      
      .cookie-toggle:focus {
        outline: 2px solid #004AAD;
        outline-offset: 2px;
      }
      
      .cookie-toggle.active {
        background: #004AAD;
      }
      
      .cookie-toggle::after {
        content: '';
        position: absolute;
        top: 2px;
        left: 2px;
        width: 20px;
        height: 20px;
        background: white;
        border-radius: 50%;
        transition: transform 0.3s;
      }
      
      .cookie-toggle.active::after {
        transform: translateX(26px);
      }
      
      /* Anuncios para lectores de pantalla */
      .sr-only {
        position: absolute;
        width: 1px;
        height: 1px;
        padding: 0;
        margin: -1px;
        overflow: hidden;
        clip: rect(0, 0, 0, 0);
        white-space: nowrap;
        border: 0;
      }
    `;
    document.head.appendChild(style);
  }

  showBanner() {
    if (!this.banner) return;
    
    // Forzar reflow para animación suave
    this.banner.offsetHeight;
    
    // Mostrar banner
    this.banner.classList.add('show');
    this.isVisible = true;
    this.startTime = Date.now();
    
    // Anunciar a lectores de pantalla
    this.announceToScreenReaders();
    
    // Enfocar primer botón para accesibilidad
    setTimeout(() => {
      const firstButton = this.banner.querySelector('button');
      if (firstButton) {
        firstButton.focus();
      }
    }, 100);
  }

  hideBanner() {
    if (this.banner && this.isVisible) {
      this.banner.classList.add('hide');
      this.isVisible = false;
      
      setTimeout(() => {
        if (this.banner.parentNode) {
          this.banner.parentNode.removeChild(this.banner);
        }
      }, 300);
    }
  }

  announceToScreenReaders() {
    // Crear elemento de anuncio si no existe
    if (!this.announcer) {
      this.announcer = document.createElement('div');
      this.announcer.setAttribute('aria-live', 'polite');
      this.announcer.setAttribute('aria-atomic', 'true');
      this.announcer.className = 'sr-only';
      document.body.appendChild(this.announcer);
    }
    
    // Anunciar presencia del banner
    this.announcer.textContent = 'Se ha mostrado el banner de consentimiento de cookies. Use las teclas Tab y Shift+Tab para navegar entre las opciones.';
  }

  startAccessibilityMonitoring() {
    // Prevenir cierre accidental con Escape
    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape' && this.isVisible) {
        e.preventDefault();
        // No cerrar con Escape - requerir acción explícita
        this.announceToScreenReaders();
      }
    });

    // Monitorear foco dentro del banner
    this.banner.addEventListener('keydown', (e) => {
      if (e.key === 'Tab') {
        // Asegurar que el foco permanezca dentro del banner
        const focusableElements = this.banner.querySelectorAll(
          'button, [href], input, select, textarea, [tabindex]:not([tabindex="-1"])'
        );
        const firstElement = focusableElements[0];
        const lastElement = focusableElements[focusableElements.length - 1];

        if (e.shiftKey && document.activeElement === firstElement) {
          e.preventDefault();
          lastElement.focus();
        } else if (!e.shiftKey && document.activeElement === lastElement) {
          e.preventDefault();
          firstElement.focus();
        }
      }
    });
  }

  attachEventListeners() {
    // Botón Aceptar
    const acceptBtn = document.getElementById('cookie-accept');
    if (acceptBtn) {
      acceptBtn.addEventListener('click', () => this.acceptAll());
    }

    // Botón Rechazar
    const rejectBtn = document.getElementById('cookie-reject');
    if (rejectBtn) {
      rejectBtn.addEventListener('click', () => this.rejectNonEssential());
    }

    // Botón Preferencias
    const preferencesBtn = document.getElementById('cookie-preferences');
    if (preferencesBtn) {
      preferencesBtn.addEventListener('click', () => this.showPreferences());
    }
  }

  acceptAll() {
    const timeToDecision = Date.now() - this.startTime;
    
    localStorage.setItem(this.consentKey, 'accepted');
    localStorage.setItem(this.analyticsKey, 'true');
    localStorage.setItem(this.preferencesKey, JSON.stringify({
      essential: true,
      analytics: true,
      marketing: true,
      timeToDecision: timeToDecision
    }));
    
    this.hideBanner();
    this.applyConsent();
    this.triggerEvent('cookie-consent-accepted');
    
    // Anunciar decisión
    if (this.announcer) {
      this.announcer.textContent = 'Has aceptado todas las cookies. El banner de consentimiento se ha cerrado.';
    }
  }

  rejectNonEssential() {
    const timeToDecision = Date.now() - this.startTime;
    
    localStorage.setItem(this.consentKey, 'rejected');
    localStorage.setItem(this.analyticsKey, 'false');
    localStorage.setItem(this.preferencesKey, JSON.stringify({
      essential: true,
      analytics: false,
      marketing: false,
      timeToDecision: timeToDecision
    }));
    
    this.hideBanner();
    this.applyConsent();
    this.triggerEvent('cookie-consent-rejected');
    
    // Anunciar decisión
    if (this.announcer) {
      this.announcer.textContent = 'Has rechazado las cookies no esenciales. El banner de consentimiento se ha cerrado.';
    }
  }

  showPreferences() {
    this.createPreferencesModal();
  }

  createPreferencesModal() {
    const modal = document.createElement('div');
    modal.id = 'cookie-preferences-modal';
    modal.setAttribute('role', 'dialog');
    modal.setAttribute('aria-labelledby', 'preferences-title');
    modal.setAttribute('aria-modal', 'true');
    
    const currentPreferences = this.getPreferences();
    
    modal.innerHTML = `
      <div class="cookie-modal-content">
        <h2 id="preferences-title" class="text-2xl font-bold mb-4">Preferencias de Cookies</h2>
        
        <div class="cookie-category">
          <h3 class="font-semibold mb-2">Cookies Esenciales</h3>
          <p class="text-sm text-gray-600 mb-2">Necesarios para que el sitio funcione correctamente. Siempre activas.</p>
          <div class="cookie-toggle active" disabled aria-label="Cookies esenciales siempre activas" tabindex="-1"></div>
        </div>
        
        <div class="cookie-category">
          <h3 class="font-semibold mb-2">Cookies de Análisis</h3>
          <p class="text-sm text-gray-600 mb-2">Nos ayudan a mejorar el sitio analizando su uso de forma anónima.</p>
          <div class="cookie-toggle ${currentPreferences.analytics ? 'active' : ''}" 
               role="switch" 
               aria-checked="${currentPreferences.analytics ? 'true' : 'false'}" 
               tabindex="0" 
               aria-label="Activar cookies de análisis"
               data-category="analytics"></div>
        </div>
        
        <div class="cookie-category">
          <h3 class="font-semibold mb-2">Cookies de Marketing</h3>
          <p class="text-sm text-gray-600 mb-2">Se utilizan para personalizar la publicidad y medir la efectividad de campañas.</p>
          <div class="cookie-toggle ${currentPreferences.marketing ? 'active' : ''}" 
               role="switch" 
               aria-checked="${currentPreferences.marketing ? 'true' : 'false'}" 
               tabindex="0" 
               aria-label="Activar cookies de marketing"
               data-category="marketing"></div>
        </div>
        
        <div class="flex justify-end space-x-4 mt-6">
          <button id="cookie-save-preferences" class="bg-[#004AAD] text-white px-6 py-2 rounded-full hover:bg-[#003885] transition">
            Guardar preferencias
          </button>
          <button id="cookie-close-preferences" class="bg-gray-300 text-gray-700 px-6 py-2 rounded-full hover:bg-gray-400 transition">
            Cerrar
          </button>
        </div>
      </div>
    `;
    
    document.body.appendChild(modal);
    setTimeout(() => modal.classList.add('show'), 100);
    
    // Enfocar primer elemento del modal
    setTimeout(() => {
      const firstFocusable = modal.querySelector('button:not([disabled])');
      if (firstFocusable) {
        firstFocusable.focus();
      }
    }, 150);
    
    // Adjuntar event listeners del modal
    this.attachModalListeners(modal);
  }

  attachModalListeners(modal) {
    // Toggle switches con navegación por teclado
    const toggles = modal.querySelectorAll('.cookie-toggle:not([disabled])');
    toggles.forEach(toggle => {
      toggle.addEventListener('click', () => {
        toggle.classList.toggle('active');
        const isActive = toggle.classList.contains('active');
        toggle.setAttribute('aria-checked', isActive ? 'true' : 'false');
      });
      
      // Soporte de teclado
      toggle.addEventListener('keydown', (e) => {
        if (e.key === 'Enter' || e.key === ' ') {
          e.preventDefault();
          toggle.click();
        }
      });
    });
    
    // Botón Guardar
    const saveBtn = document.getElementById('cookie-save-preferences');
    if (saveBtn) {
      saveBtn.addEventListener('click', () => this.savePreferences(modal));
    }
    
    // Botón Cerrar
    const closeBtn = document.getElementById('cookie-close-preferences');
    if (closeBtn) {
      closeBtn.addEventListener('click', () => this.closePreferencesModal(modal));
    }
    
    // Cerrar al hacer clic fuera
    modal.addEventListener('click', (e) => {
      if (e.target === modal) {
        this.closePreferencesModal(modal);
      }
    });
    
    // Cerrar con Escape
    modal.addEventListener('keydown', (e) => {
      if (e.key === 'Escape') {
        this.closePreferencesModal(modal);
      }
    });
    
    // Atrapar foco dentro del modal
    modal.addEventListener('keydown', (e) => {
      if (e.key === 'Tab') {
        const focusableElements = modal.querySelectorAll(
          'button:not([disabled]), [role="switch"]'
        );
        const firstElement = focusableElements[0];
        const lastElement = focusableElements[focusableElements.length - 1];

        if (e.shiftKey && document.activeElement === firstElement) {
          e.preventDefault();
          lastElement.focus();
        } else if (!e.shiftKey && document.activeElement === lastElement) {
          e.preventDefault();
          firstElement.focus();
        }
      }
    });
  }

  savePreferences(modal) {
    const toggles = modal.querySelectorAll('.cookie-toggle');
    const preferences = {};
    
    toggles.forEach(toggle => {
      const category = toggle.dataset.category;
      if (category) {
        preferences[category] = toggle.classList.contains('active');
      }
    });
    
    // Siempre incluir esenciales
    preferences.essential = true;
    
    localStorage.setItem(this.preferencesKey, JSON.stringify(preferences));
    localStorage.setItem(this.analyticsKey, preferences.analytics ? 'true' : 'false');
    localStorage.setItem(this.consentKey, 'custom');
    
    this.closePreferencesModal(modal);
    this.applyConsent();
    this.triggerEvent('cookie-preferences-saved');
    
    // Anunciar guardado
    if (this.announcer) {
      this.announcer.textContent = 'Tus preferencias de cookies han sido guardadas.';
    }
  }

  closePreferencesModal(modal) {
    modal.classList.remove('show');
    setTimeout(() => {
      if (modal.parentNode) {
        modal.parentNode.removeChild(modal);
      }
      // Devolver foco al banner
      if (this.isVisible) {
        const firstButton = this.banner.querySelector('button');
        if (firstButton) {
          firstButton.focus();
        }
      }
    }, 300);
  }

  getPreferences() {
    const stored = localStorage.getItem(this.preferencesKey);
    if (stored) {
      return JSON.parse(stored);
    }
    
    return {
      essential: true,
      analytics: false,
      marketing: false
    };
  }

  applyConsent() {
    const consent = this.getConsent();
    
    // Cargar scripts de análisis si hay consentimiento
    if (consent === 'accepted' || this.hasAnalyticsConsent()) {
      this.loadAnalytics();
    }
    
    // Cargar scripts de marketing si hay consentimiento
    if (consent === 'accepted') {
      this.loadMarketing();
    }
  }

  loadAnalytics() {
    // Llamar a la función global si existe
    if (typeof loadGoogleAnalytics === 'function') {
      loadGoogleAnalytics();
    }
  }

  loadMarketing() {
    // Implementar carga de scripts de marketing
    console.log('Marketing cookies accepted - loading marketing scripts');
  }

  triggerEvent(eventName) {
    // Evento personalizado para otros scripts
    const event = new CustomEvent(eventName, {
      detail: {
        consent: this.getConsent(),
        preferences: this.getPreferences()
      }
    });
    document.dispatchEvent(event);
  }

  // Métodos públicos
  reset() {
    localStorage.removeItem(this.consentKey);
    localStorage.removeItem(this.analyticsKey);
    localStorage.removeItem(this.preferencesKey);
    location.reload();
  }

  updatePreferences(preferences) {
    localStorage.setItem(this.preferencesKey, JSON.stringify(preferences));
    this.applyConsent();
  }
}

// Inicializar gestor de cookies cuando el DOM esté listo
document.addEventListener('DOMContentLoaded', () => {
  // Patrón de módulo único para evitar múltiples inicializaciones
  if (!window.cookieManager) {
    window.cookieManager = new CookieManagerGDPR();
    console.log('CookieManagerGDPR inicializado correctamente');
  } else {
    console.warn('CookieManager ya existe. Evitando inicialización duplicada.');
  }
});

// Métodos de comunicación con otros módulos
CookieManagerGDPR.prototype.notifyAnalytics = function() {
  // Disparar evento para sistema de analytics
  const event = new CustomEvent('cookie-manager-ready', {
    detail: {
      consent: this.getConsent(),
      preferences: this.getPreferences()
    }
  });
  document.dispatchEvent(event);
};

CookieManagerGDPR.prototype.notifyTranslationSystem = function() {
  // Disparar evento para sistema de traducciones
  const event = new CustomEvent('cookie-banner-loaded', {
    detail: {
      banner: this.banner
    }
  });
  document.dispatchEvent(event);
};

// Método para recrear banner si es eliminado
CookieManagerGDPR.prototype.ensureBannerExists = function() {
  if (!this.banner || !document.getElementById('cookie-banner')) {
    this.createBanner();
    if (!this.hasConsent()) {
      this.showBanner();
    }
  }
};

// Exportar para uso externo
if (typeof module !== 'undefined' && module.exports) {
  module.exports = CookieManagerGDPR;
}