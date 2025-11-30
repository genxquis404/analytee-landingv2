/**
 * Lazy Cookie Manager Loader - Phase 3 Optimization
 * Defers cookie GDPR initialization to requestIdleCallback
 * Prevents blocking LCP and FCP
 */

function lazyLoadCookieManager() {
  // Detect if requestIdleCallback is available (most modern browsers)
  if ('requestIdleCallback' in window) {
    requestIdleCallback(() => {
      const script = document.createElement('script');
      script.src = 'src/scripts/cookies-gdpr.js';
      script.setAttribute('data-lazy-loaded', 'true');
      document.body.appendChild(script);
      console.log('[Phase 3] Cookie manager loaded via requestIdleCallback');
    }, { timeout: 5000 }); // Timeout after 5s
  } else {
    // Fallback: use setTimeout for browsers without requestIdleCallback
    setTimeout(() => {
      const script = document.createElement('script');
      script.src = 'src/scripts/cookies-gdpr.js';
      script.setAttribute('data-lazy-loaded', 'true');
      document.body.appendChild(script);
      console.log('[Phase 3] Cookie manager loaded via setTimeout fallback');
    }, 3000); // 3s after initial load
  }
}

// Initialize on DOMContentLoaded to ensure document is ready
document.addEventListener('DOMContentLoaded', lazyLoadCookieManager);
