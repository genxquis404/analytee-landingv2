// tools/psi-fetch.js
// Uso:
// node tools/psi-fetch.js https://analytee.com YOUR_API_KEY

const fs = require('fs');
const path = require('path');
const https = require('https');

const URL = process.argv[2];
const API_KEY = process.argv[3];

if (!URL || !API_KEY) {
  console.error('Uso: node tools/psi-fetch.js https://analytee.com AIzaSyAJh2PUL9qooCVNjLI3CE2L_57p0VUdx78');
  process.exit(1);
}

const REPORTS_DIR = path.join(__dirname, '..', 'reports');
if (!fs.existsSync(REPORTS_DIR)) fs.mkdirSync(REPORTS_DIR, { recursive: true });

function fetchPSI(strategy) {
  return new Promise((resolve, reject) => {
    const api = `https://www.googleapis.com/pagespeedonline/v5/runPagespeed?url=${encodeURIComponent(
      URL
    )}&strategy=${strategy}&key=${API_KEY}`;

    https
      .get(api, res => {
        let data = '';
        res.on('data', chunk => (data += chunk));
        res.on('end', () => {
          try {
            const json = JSON.parse(data);
            resolve(json);
          } catch (err) {
            reject(err);
          }
        });
      })
      .on('error', reject);
  });
}

function summarize(json) {
  const lhr = json.lighthouseResult || {};
  const categories = lhr.categories || {};
  const audits = lhr.audits || {};

  return {
    score: Math.round((categories.performance?.score || 0) * 100),
    accessibility: Math.round((categories.accessibility?.score || 0) * 100),
    best_practices: Math.round((categories['best-practices']?.score || 0) * 100),
    seo: Math.round((categories.seo?.score || 0) * 100),
    metrics: {
      FCP: audits['first-contentful-paint']?.displayValue || null,
      LCP: audits['largest-contentful-paint']?.displayValue || null,
      CLS: audits['cumulative-layout-shift']?.displayValue || null,
      TBT: audits['total-blocking-time']?.displayValue || null,
      INP: audits['experimental-interaction-to-next-paint']?.displayValue || null,
      SpeedIndex: audits['speed-index']?.displayValue || null
    },
    opportunities: Object.values(audits)
      .filter(a => a.details?.type === 'opportunity')
      .map(a => ({
        id: a.id,
        title: a.title,
        score: a.score,
        savingsMs: a.details.overallSavingsMs || 0,
        description: a.description
      }))
  };
}

(async () => {
  console.log(`Auditando URL: ${URL}`);

  const mobile = await fetchPSI('mobile');
  const desktop = await fetchPSI('desktop');

  const raw = { mobile, desktop };
  const summary = {
    url: URL,
    timestamp: new Date().toISOString(),
    mobile: summarize(mobile),
    desktop: summarize(desktop)
  };

  fs.writeFileSync(
    path.join(REPORTS_DIR, 'psi-raw.json'),
    JSON.stringify(raw, null, 2)
  );

  fs.writeFileSync(
    path.join(REPORTS_DIR, 'psi-summary.json'),
    JSON.stringify(summary, null, 2)
  );

  console.log('Generados: /reports/psi-raw.json y psi-summary.json');
})();
