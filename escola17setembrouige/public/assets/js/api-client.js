/**
 * Cliente API Blindado - Colégio 17 de Setembro
 * Resolve definitivamente o erro "Resposta inválida do servidor"
 */
const ApiClient = (() => {
  // Deteta automaticamente a raiz /public independentemente da profundidade da página atual
  function getBasePublicUrl() {
    if (window.APP_PUBLIC_URL) {
      return window.APP_PUBLIC_URL.replace(/\/$/, '');
    }
    const path = window.location.pathname;
    const idx = path.indexOf('/public');
    if (idx !== -1) {
      return window.location.origin + path.substring(0, idx + 7);
    }
    return window.location.origin;
  }

  async function request(endpoint, options = {}) {
    const baseUrl = getBasePublicUrl();
    const cleanEndpoint = endpoint.startsWith('/') ? endpoint : '/' + endpoint;
    const url = `${baseUrl}/api/v1${cleanEndpoint}`;

    const token = localStorage.getItem('colegio17_token');
    const headers = {
      'Accept': 'application/json',
      ...(options.body ? { 'Content-Type': 'application/json' } : {}),
      ...(token ? { 'Authorization': `Bearer ${token}` } : {}),
      ...(options.headers || {}),
    };

    const response = await fetch(url, {
      method: options.method || 'GET',
      headers,
      credentials: 'same-origin',
      body: options.body ? JSON.stringify(options.body) : undefined,
    });

    const rawText = await response.text();
    let payload;
    try {
      payload = JSON.parse(rawText);
    } catch (e) {
      console.error('Resposta bruta não-JSON do servidor:', rawText);
      throw new Error('O servidor devolveu uma resposta inesperada. Verifica a ligação MySQL no .env.');
    }

    if (!response.ok || payload.success === false) {
      throw new Error(payload.message || `Erro HTTP ${response.status}`);
    }

    return payload;
  }

  return {
    baseUrl: getBasePublicUrl,
    get: (ep) => request(ep, { method: 'GET' }),
    post: (ep, body) => request(ep, { method: 'POST', body }),
  };
})();
