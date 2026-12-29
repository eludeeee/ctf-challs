const j = async (r) => {
  const text = await r.text();
  let body = null;
  try { body = text ? JSON.parse(text) : null; } catch { body = null; }
  if (!r.ok) throw Object.assign(new Error((body && body.error) || r.statusText), { status: r.status, body });
  return body;
};

export const api = {
  servers: () => fetch('/api/servers').then(j),
  searchServers: (q) => fetch('/api/servers/search?q=' + encodeURIComponent(q)).then(j),
  voters: () => fetch('/api/voters').then(j),
  news: () => fetch('/api/news').then(j),
  stats: () => fetch('/api/stats').then(j),
  vote: (server_id) => fetch('/api/vote', {
    method: 'POST', headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({ server_id }),
  }).then(j),
  register: (payload) => fetch('/api/register', {
    method: 'POST', headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify(payload),
  }).then(j),
  login: (payload) => fetch('/api/login', {
    method: 'POST', headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify(payload),
  }).then(j),
  logout: () => fetch('/api/logout', { method: 'POST' }).then(j),
  me: () => fetch('/api/me').then(j),
  dashboard: () => fetch('/api/dashboard').then(j),
  whitelist: () => fetch('/api/whitelist').then(j),
  whitelistAdd: (mc_username) => fetch('/api/whitelist', {
    method: 'POST', headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({ mc_username }),
  }).then(j),
};
