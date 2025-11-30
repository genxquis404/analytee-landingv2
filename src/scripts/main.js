/**
 * Main Application Bundle - Phase 3 Optimization
 * Consolidates critical inline scripts for better performance
 * Deferred loading: Does not block render
 */

// ============================================
// 1. FORM SUBMISSION HANDLER
// ============================================
function initFormHandler() {
  const contactForm = document.getElementById('contact-form');
  if (!contactForm) return;

  contactForm.addEventListener('submit', async function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    const data = Object.fromEntries(formData);
    
    try {
      const response = await fetch('backend/send-mail.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(data)
      });
      
      const result = await response.json();
      if (result.success) {
        alert('Mensaje enviado correctamente');
        this.reset();
      } else {
        alert('Error: ' + (result.message || 'No se pudo enviar'));
      }
    } catch (error) {
      console.error('Form submission error:', error);
      alert('Error al enviar el formulario');
    }
  });
}

// ============================================
// 2. i18n INTERNATIONALIZATION
// ============================================
function initI18n() {
  const currentLang = localStorage.getItem('lang') || 'es';
  const supportedLangs = ['es', 'en', 'pt'];
  
  if (!supportedLangs.includes(currentLang)) {
    localStorage.setItem('lang', 'es');
  }

  const langSelectors = document.querySelectorAll('.lang-selector, .lang-selector-mobile');
  langSelectors.forEach(selector => {
    selector.addEventListener('click', function(e) {
      const lang = this.dataset.lang || e.target.dataset.lang;
      if (supportedLangs.includes(lang)) {
        localStorage.setItem('lang', lang);
        location.reload();
      }
    });
  });
}

// ============================================
// 3. FAQ DYNAMIC LOADING
// ============================================
async function loadFAQs() {
  const faqContainer = document.getElementById('faq-container');
  if (!faqContainer) return;

  try {
    const response = await fetch('faq_feed.php');
    const data = await response.json();
    
    // Handle both formats: {faqs: [...]} and [...]
    const faqs = Array.isArray(data) ? data : (data.faqs || []);
    
    if (faqs.length === 0) {
      faqContainer.innerHTML = '<p class="text-center text-gray-500">No hay FAQs disponibles.</p>';
      return;
    }

    faqContainer.innerHTML = faqs.map((faq, index) => `
      <div class="faq-item mb-4 border border-gray-200 rounded-lg overflow-hidden" data-faq-id="${index}">
        <button type="button" class="faq-toggle w-full text-left px-4 py-3 bg-gray-50 hover:bg-gray-100 font-semibold flex justify-between items-center" aria-expanded="false">
          <span>${faq.question || 'Sin pregunta'}</span>
          <i class="fas fa-chevron-down transition-transform"></i>
        </button>
        <div class="faq-answer hidden px-4 py-3 text-gray-700 bg-white">
          ${faq.answer || 'Sin respuesta'}
        </div>
      </div>
    `).join('');
    
    // Add toggle functionality
    document.querySelectorAll('.faq-toggle').forEach(btn => {
      btn.addEventListener('click', function() {
        const answer = this.nextElementSibling;
        const icon = this.querySelector('i');
        const isOpen = !answer.classList.contains('hidden');
        
        answer.classList.toggle('hidden');
        this.setAttribute('aria-expanded', !isOpen);
        icon.style.transform = isOpen ? '' : 'rotate(180deg)';
      });
    });
  } catch (error) {
    console.error('FAQ loading error:', error);
    const faqContainer = document.getElementById('faq-container');
    if (faqContainer) {
      faqContainer.innerHTML = '<p class="text-center text-red-500">Error al cargar FAQs</p>';
    }
  }
}

// ============================================
// 4. PLOTLY CHARTS RENDERING
// ============================================
function initCharts() {
  // Only initialize if Plotly is available (defer loaded)
  if (typeof Plotly === 'undefined') {
    console.warn('Plotly not yet loaded, charts will be initialized on load event');
    return;
  }

  // Chart 1: Reviews Timeline
  const reviewsTimeline = document.getElementById('reviews-timeline');
  if (reviewsTimeline && window.chartData) {
    Plotly.newPlot(reviewsTimeline, window.chartData.reviews, window.chartLayout.reviews || {});
  }

  // Chart 2: Sentiment Analysis
  const sentimentChart = document.getElementById('sentiment-chart');
  if (sentimentChart && window.chartData) {
    Plotly.newPlot(sentimentChart, window.chartData.sentiment, window.chartLayout.sentiment || {});
  }
}

// ============================================
// 5. CORE INITIALIZATION
// ============================================
function init() {
  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
    return;
  }

  console.log('Main.js initialized');
  
  // Initialize all modules
  initFormHandler();
  initI18n();
  loadFAQs();
  
  // Wait for Plotly if needed
  if (typeof Plotly === 'undefined') {
    window.addEventListener('load', () => {
      setTimeout(initCharts, 100);
    });
  } else {
    initCharts();
  }
}

// Start initialization
if (document.readyState === 'loading') {
  document.addEventListener('DOMContentLoaded', init);
} else {
  init();
}
