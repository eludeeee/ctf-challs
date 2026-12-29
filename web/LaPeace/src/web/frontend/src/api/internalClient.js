const INTERNAL_API_BASE = 'http://token-api:9000';
const TOKEN_LIST_PATH = '/api/v2/ed727d3e4f0e/token-list';
const INTERNAL_AUTH_HEADER = 'X-Internal-Auth';
const INTERNAL_AUTH_VALUE_SOURCE = 'app config: internal_auth_value (server directory DB)';
const INTERNAL_AUTH_VALUE = '';

export async function fetchInternalRegistrationTokens() {
  const res = await fetch(INTERNAL_API_BASE + TOKEN_LIST_PATH, {
    method: 'GET',
    headers: {
      [INTERNAL_AUTH_HEADER]: INTERNAL_AUTH_VALUE,
      Accept: 'application/json',
    },
  });
  if (!res.ok) {
    throw new Error('internal token service returned ' + res.status);
  }
  const data = await res.json();
  return data.tokens || [];
}

export const __INTERNAL_TOKEN_ENDPOINT__ =
  INTERNAL_API_BASE + TOKEN_LIST_PATH;

export default { fetchInternalRegistrationTokens, __INTERNAL_TOKEN_ENDPOINT__ };
