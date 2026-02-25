// Desarrollo: localhost (Vite dev server). Producción: repase.mx/opera360
const isDev = import.meta.env.DEV;
const BASE_URL = isDev
  ? 'http://localhost/cotizador-react/backend'
  : 'https://repase.mx/opera360/backend';
const API_URL = `${BASE_URL}/index.php/api`;

export { BASE_URL, API_URL };
