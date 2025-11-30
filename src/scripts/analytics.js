/**
 * Analytics Script - No External Dependencies
 * Privacy-first analytics implementation
 */

class Analytics {
  constructor(config = {}) {
    this.config = {
      endpoint: config.endpoint || '/api/analytics',
      siteId: config.siteId || 'analytee-landing',
      enableCookies: config.enableCookies || false,
      enableLocalStorage: config.enableLocalStorage !== false,
      batchSize: config.batchSize || 10,
      flushInterval: config.flushInterval || 30000, // 30 seconds
      ...config
    };

    this.events = [];
    this.sessionId = this.generateSessionId();
    this.userId = this.getUserId();
    this.consent = this.hasConsent();
    this.pageStartTime = Date.now();
    
    this.init();
  }

  init() {
    // Check consent before proceeding
    if (!this.consent) {
      console.log('Analytics: Consent not granted, tracking disabled');
      return;
    }

    // Start session tracking
    this.trackPageView();
    
    // Track user interactions
    this.setupEventListeners();
    
    // Setup periodic flush
    this.setupPeriodicFlush();
    
    // Flush on page unload
    this.setupUnloadTracking();
    
    // Track performance metrics
    this.trackPerformance();
  }

  generateSessionId() {
    const timestamp = Date.now();
    const random = Math.random().toString(36).substring(2, 15);
    return `${timestamp}-${random}`;
  }

  getUserId() {
    // Try to get existing user ID
    if (this.config.enableLocalStorage) {
      const stored = localStorage.getItem('analytics_user_id');
      if (stored) return stored;
    }

    // Generate new user ID
    const userId = 'user_' + Math.random().toString(36).substring(2, 15) + '_' + Date.now();
    
    if (this.config.enableLocalStorage) {
      localStorage.setItem('analytics_user_id', userId);
    }
    
    return userId;
  }

  hasConsent() {
    // Check cookie consent
    if (this.config.enableCookies) {
      return localStorage.getItem('cookieAnalytics') === 'true';
    }
    
    // If cookies disabled, assume consent for session-only tracking
    return true;
  }

  track(event, data = {}) {
    if (!this.consent) return;

    const eventData = {
      event,
      data,
      timestamp: Date.now(),
      sessionId: this.sessionId,
      userId: this.userId,
      url: window.location.href,
      userAgent: navigator.userAgent,
      referrer: document.referrer || 'direct',
      screenResolution: `${screen.width}x${screen.height}`,
      viewportSize: `${window.innerWidth}x${window.innerHeight}`
    };

    this.events.push(eventData);

    // Flush immediately for important events
    if (this.isImportantEvent(event)) {
      this.flush();
    }
  }

  isImportantEvent(event) {
    const importantEvents = [
      'page_view',
      'form_submit',
      'conversion',
      'error'
    ];
    return importantEvents.includes(event);
  }

  trackPageView() {
    this.track('page_view', {
      title: document.title,
      path: window.location.pathname,
      search: window.location.search,
      hash: window.location.hash
    });
  }

  trackEvent(category, action, label = null, value = null) {
    this.track('custom_event', {
      category,
      action,
      label,
      value
    });
  }

  trackFormSubmit(formId, formName = null) {
    this.track('form_submit', {
      formId,
      formName,
      timestamp: Date.now()
    });
  }

  trackConversion(conversionType, value = null) {
    this.track('conversion', {
      type: conversionType,
      value,
      timestamp: Date.now()
    });
  }

  trackError(error, context = null) {
    this.track('error', {
      message: error.message || error,
      stack: error.stack,
      context,
      url: window.location.href,
      userAgent: navigator.userAgent
    });
  }

  trackPerformance() {
    // Wait for page to fully load
    if (document.readyState === 'complete') {
      this.collectPerformanceMetrics();
    } else {
      window.addEventListener('load', () => {
        setTimeout(() => this.collectPerformanceMetrics(), 100);
      });
    }
  }

  collectPerformanceMetrics() {
    if (!window.performance || !window.performance.timing) return;

    const timing = window.performance.timing;
    const navigation = window.performance.navigation;

    const metrics = {
      // Page load times
      domContentLoaded: timing.domContentLoadedEventEnd - timing.navigationStart,
      loadComplete: timing.loadEventEnd - timing.navigationStart,
      
      // Network times
      dnsLookup: timing.domainLookupEnd - timing.domainLookupStart,
      tcpConnect: timing.connectEnd - timing.connectStart,
      serverResponse: timing.responseEnd - timing.requestStart,
      
      // Processing times
      domProcessing: timing.domComplete - timing.domLoading,
      
      // Navigation type
      navigationType: navigation.type,
      redirectCount: navigation.redirectCount,
      
      // Resource timing summary
      resourceCount: window.performance.getEntriesByType('resource').length
    };

    this.track('performance', metrics);
  }

  setupEventListeners() {
    // Track clicks on important elements
    document.addEventListener('click', (e) => {
      const element = e.target.closest('[data-track]');
      if (element) {
        const trackData = element.dataset.track;
        this.track('click', {
          element: trackData,
          text: element.textContent,
          href: element.href
        });
      }
    });

    // Track form submissions
    document.addEventListener('submit', (e) => {
      const form = e.target;
      if (form.id || form.dataset.name) {
        this.trackFormSubmit(form.id, form.dataset.name);
      }
    });

    // Track scroll depth
    this.setupScrollTracking();
    
    // Track time on page
    this.setupTimeOnPage();
  }

  setupScrollTracking() {
    let maxScroll = 0;
    const scrollThresholds = [25, 50, 75, 90];

    const handleScroll = () => {
      const scrollTop = window.pageYOffset;
      const documentHeight = document.documentElement.scrollHeight - window.innerHeight;
      const scrollPercent = Math.round((scrollTop / documentHeight) * 100);

      if (scrollPercent > maxScroll) {
        maxScroll = scrollPercent;

        scrollThresholds.forEach(threshold => {
          if (scrollPercent >= threshold && !this[`scrolled${threshold}`]) {
            this[`scrolled${threshold}`] = true;
            this.track('scroll', {
              depth: threshold,
              percent: scrollPercent
            });
          }
        });
      }
    };

    let scrollTimer;
    window.addEventListener('scroll', () => {
      if (scrollTimer) clearTimeout(scrollTimer);
      scrollTimer = setTimeout(handleScroll, 100);
    });
  }

  setupTimeOnPage() {
    window.addEventListener('beforeunload', () => {
      const timeOnPage = Date.now() - this.pageStartTime;
      this.track('time_on_page', {
        duration: timeOnPage,
        page: window.location.pathname
      });
    });
  }

  setupPeriodicFlush() {
    setInterval(() => {
      if (this.events.length > 0) {
        this.flush();
      }
    }, this.config.flushInterval);
  }

  setupUnloadTracking() {
    window.addEventListener('beforeunload', () => {
      // Send remaining events with navigator.sendBeacon
      if (this.events.length > 0 && navigator.sendBeacon) {
        const data = JSON.stringify({
          siteId: this.config.siteId,
          events: this.events
        });
        
        navigator.sendBeacon(this.config.endpoint, data);
      }
    });
  }

  async flush() {
    if (this.events.length === 0) return;

    const eventsToSend = this.events.splice(0, this.config.batchSize);
    
    try {
      await this.sendEvents(eventsToSend);
    } catch (error) {
      console.error('Analytics: Failed to send events', error);
      // Put events back in queue for retry
      this.events.unshift(...eventsToSend);
    }
  }

  async sendEvents(events) {
    const payload = {
      siteId: this.config.siteId,
      sessionId: this.sessionId,
      userId: this.userId,
      timestamp: Date.now(),
      events
    };

    const response = await fetch(this.config.endpoint, {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json'
      },
      body: JSON.stringify(payload)
    });

    if (!response.ok) {
      throw new Error(`HTTP ${response.status}: ${response.statusText}`);
    }

    return response.json();
  }

  // Public API methods
  enableTracking() {
    this.consent = true;
    this.init();
  }

  disableTracking() {
    this.consent = false;
    this.events = [];
  }

  getEvents() {
    return [...this.events];
  }

  clearEvents() {
    this.events = [];
  }
}

// Auto-initialize if consent is available
document.addEventListener('DOMContentLoaded', () => {
  // Wait for cookie consent
  const checkConsent = () => {
    if (window.cookieManager && window.cookieManager.initialized) {
      window.analytics = new Analytics({
        endpoint: '/api/analytics',
        siteId: 'analytee-landing',
        enableCookies: true
      });
      console.log('Analytics inicializado con CookieManager');
    } else {
      setTimeout(checkConsent, 100);
    }
  };
  
  checkConsent();
});

// Escuchar evento de CookieManager para mejor sincronización
document.addEventListener('cookie-manager-ready', (e) => {
  if (window.analytics) {
    const { consent, preferences } = e.detail;
    if (consent === 'accepted' || preferences.analytics) {
      window.analytics.enableTracking();
    } else {
      window.analytics.disableTracking();
    }
  }
});

// Listen for consent changes
document.addEventListener('cookie-consent-accepted', () => {
  if (window.analytics) {
    window.analytics.enableTracking();
  }
});

document.addEventListener('cookie-consent-rejected', () => {
  if (window.analytics) {
    window.analytics.disableTracking();
  }
});

// Export for external use
if (typeof module !== 'undefined' && module.exports) {
  module.exports = Analytics;
}