import axios from 'axios';

// In Docker, all requests go through Nginx on the same origin
// Nginx routes /api/php/* to PHP container and /api/node/* to Node container
const phpApi = axios.create({
  baseURL: '/api/php',
  withCredentials: true,
  headers: {
    'Content-Type': 'application/json',
  },
});

const nodeApi = axios.create({
  baseURL: '/api/node',
  withCredentials: true,
  headers: {
    'Content-Type': 'application/json',
  },
});

// Add JWT token to Node.js requests ONLY (for Admin APIs)
const addAuthToken = (config: any) => {
  const token = localStorage.getItem('auth_token');
  if (token) {
    config.headers.Authorization = `Bearer ${token}`;
  }
  return config;
};

// PHP uses session cookies (PHPSESSID) - NO JWT needed
// Node.js uses JWT for ADMIN routes only
nodeApi.interceptors.request.use(addAuthToken);

// Handle 401 errors
const handle401 = (error: any) => {
  if (error.response?.status === 401) {
    // Only clear token if it's from Node.js (admin)
    if (error.config.baseURL?.includes('/api/node')) {
      localStorage.removeItem('auth_token');
      if (window.location.pathname.startsWith('/admin')) {
        window.location.href = '/admin'; // Redirect to admin login
      }
    } else {
      // PHP session expired - redirect to regular login
      if (!window.location.pathname.includes('/login')) {
        window.location.href = '/login';
      }
    }
  }
  return Promise.reject(error);
};

phpApi.interceptors.response.use((response) => response, handle401);
nodeApi.interceptors.response.use((response) => response, handle401);

// Unified API object
const api = {
  // Auth APIs (PHP) - for BUYER/SELLER only
  auth: {
    login: (email: string, password: string) => phpApi.post('/auth/login', { email, password }),
    register: (data: any) => phpApi.post('/auth/register', data),
    logout: () => phpApi.post('/auth/logout'),
  },

  // User APIs (PHP)
  user: {
    getProfile: () => phpApi.get('/user/profile'),
    updateProfile: (data: any) => phpApi.put('/user/profile', data),
    topup: (amount: number) => phpApi.post('/user/topup', { amount }),
  },

  // Product APIs (PHP)
  products: {
    getAll: (params?: any) => phpApi.get('/products', { params }),
    getById: (id: number) => phpApi.get(`/products/${id}`),
    create: (data: any) => phpApi.post('/products', data),
    update: (id: number, data: any) => phpApi.put(`/products/${id}`, data),
    delete: (id: number) => phpApi.delete(`/products/${id}`),
  },

  // Store APIs (PHP)
  stores: {
    getById: (id: number) => phpApi.get(`/stores/${id}`),
  },

  // Auction APIs (Node.js) - uses PHPSESSID session, NOT JWT
  auctions: {
    getAll: (params?: any) => nodeApi.get('/auctions', { params }),
    getById: (id: number) => nodeApi.get(`/auctions/${id}`),
    getBids: (id: number, params?: any) => nodeApi.get(`/auctions/${id}/bids`, { params }),
    placeBid: (id: number, bidAmount: number) => nodeApi.post(`/auctions/${id}/bid`, { bid_amount: bidAmount }),
    cancel: (id: number) => nodeApi.post(`/auctions/${id}/cancel`),
    end: (id: number) => nodeApi.post(`/auctions/${id}/end`),
  },

  // Order APIs (PHP)
  orders: {
    getAll: (params?: any) => phpApi.get('/orders', { params }),
    getById: (id: number) => phpApi.get(`/orders/${id}`),
    updateShipping: (id: number, shippingDate: string) => phpApi.put(`/orders/${id}/shipping`, { shipping_date: shippingDate }),
    updateStatus: (id: number, status: string) => phpApi.put(`/orders/${id}/status`, { status }),
  },

  // Admin APIs (Node.js) - uses JWT authentication
  admin: {
    // Login returns JWT token
    login: (email: string, password: string) => nodeApi.post('/admin/login', { email, password }),
    
    // User management (all require JWT)
    getUsers: (params?: any) => nodeApi.get('/admin/users', { params }),
    getUserFlags: (userId: number) => nodeApi.get(`/admin/users/${userId}/flags`),
    updateUserFlag: (userId: number, data: any) => nodeApi.put(`/admin/users/${userId}/flags`, data),
    
    // Global flags (require JWT)
    getGlobalFlags: () => nodeApi.get('/admin/global-flags'),
    updateGlobalFlag: (data: any) => nodeApi.put('/admin/global-flags', data),
  },
};

export default api;
