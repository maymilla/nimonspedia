import axios from "axios";

// In Docker, all requests go through Nginx on the same origin
// Nginx routes /api/php/* to PHP container and /api/node/* to Node container
const phpApi = axios.create({
  baseURL: "/",
  withCredentials: true,
  headers: {
    "Content-Type": "application/json",
  },
});

const nodeApi = axios.create({
  baseURL: "/api/node",
  withCredentials: true,
  headers: {
    "Content-Type": "application/json",
  },
});

// Add JWT token to Node.js requests ONLY (for Admin APIs)
const addAuthToken = (config: any) => {
  const token = localStorage.getItem("adminToken");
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
    if (error.config.baseURL?.includes("/api/node")) {
      localStorage.removeItem("adminToken");
      if (window.location.pathname.startsWith("/admin")) {
        window.location.href = "/admin/login"; // Redirect to admin login
      }
    } else {
      // PHP session expired - redirect to regular login
      if (!window.location.pathname.includes("/login")) {
        window.location.href = "/login";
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
    login: (email: string, password: string) =>
      phpApi.post("/login", { email, password }),
    register: (data: any) => phpApi.post("/register", data),
    logout: () => phpApi.post("/logout"),
  },

  // Feature Flag APIs (PHP) - check if feature is enabled for user
  features: {
    checkAccess: (featureName: string, userId?: number) =>
      phpApi.get(`/api/features/check`, {
        params: { feature: featureName, user_id: userId },
      }),
  },

  // User APIs (PHP)
  user: {
    getProfile: () => phpApi.get("/api/profile"),
    getBalance: () => phpApi.get("/api/balance"),
    topup: (amount: number) => phpApi.post("/api/topup", { amount }),
    editUsername: (data: any) => phpApi.post("/profile/edit-username", data),
    editPassword: (data: any) => phpApi.post("/profile/edit-password", data),
    editAddress: (data: any) => phpApi.post("/profile/edit-address", data),
    editAvatar: (data: any) => phpApi.post("/profile/edit-avatar", data),
  },

  // Product APIs (PHP)
  products: {
    search: (params?: any) => phpApi.post("/api/products/search", params),
    getById: (id: number) => phpApi.get(`/products/${id}`), // Public page route
  },

  // Store APIs (PHP)
  stores: {
    getById: (id: number) => phpApi.get(`/stores/${id}`), // Public page route
  },

  // Shopping Cart APIs (PHP)
  cart: {
    getAll: () => phpApi.get("/api/shoppingcart"),
    getCount: () => phpApi.get("/api/shoppingcart/count"),
    add: (data: any) => phpApi.post("/api/shoppingcart/add", data),
    update: (id: number, data: any) =>
      phpApi.put(`/api/shoppingcart/${id}`, data),
    remove: (id: number) => phpApi.delete(`/api/shoppingcart/${id}`),
    updateSelection: (id: number, data: any) =>
      phpApi.patch(`/api/shoppingcart/${id}/selection`, data),
    updateAllSelection: (data: any) =>
      phpApi.patch("/api/shoppingcart/selection/all", data),
  },

  // Checkout API (PHP)
  checkout: {
    process: (data: any) => phpApi.post("/checkout", data),
  },

  // Auction APIs (Node.js) - uses PHPSESSID session, NOT JWT
  auctions: {
    getAll: (params?: any) => nodeApi.get("/auctions", { params }),
    getById: (id: number) => nodeApi.get(`/auctions/${id}`),
    getBids: (id: number, params?: any) =>
      nodeApi.get(`/auctions/${id}/bids`, { params }),
    placeBid: (id: number, bidAmount: number) =>
      nodeApi.post(`/auctions/${id}/bid`, { bid_amount: bidAmount }),
    cancel: (id: number) => nodeApi.post(`/auctions/${id}/cancel`),
    end: (id: number) => nodeApi.post(`/auctions/${id}/end`),
  },

  // Order History APIs (PHP - Buyer)
  orderHistory: {
    getAll: () => phpApi.get("/orderhistory"),
    getDetail: (orderId: number) =>
      phpApi.get("/api/orderhistory/detail", { params: { order_id: orderId } }),
    confirmDelivery: (orderId: number) =>
      phpApi.post("/api/orderhistory/confirm", { order_id: orderId }),
  },

  // Order Management APIs (PHP - Seller)
  orderManagement: {
    getAll: () => phpApi.get("/ordermanagement"),
    getDetail: (orderId: number) =>
      phpApi.get("/api/ordermanagement/detail", {
        params: { order_id: orderId },
      }),
    approve: (orderId: number) =>
      phpApi.post("/api/ordermanagement/approve", { order_id: orderId }),
    reject: (orderId: number) =>
      phpApi.post("/api/ordermanagement/reject", { order_id: orderId }),
    setDelivery: (orderId: number, data: any) =>
      phpApi.post("/api/ordermanagement/setdelivery", {
        order_id: orderId,
        ...data,
      }),
  },

  // Seller Product Management APIs (PHP)
  sellerProducts: {
    getAll: () => phpApi.get("/seller/products"),
    create: (data: any) => phpApi.post("/seller/products/create", data),
    update: (id: number, data: any) =>
      phpApi.post(`/seller/products/${id}`, data),
    delete: (id: number) => phpApi.delete(`/seller/products/${id}`),
  },

  // Admin APIs (Node.js) - uses JWT authentication
  admin: {
    // Login returns JWT token
    login: (email: string, password: string) =>
      nodeApi.post("/admin/login", { email, password }),

    // User management (all require JWT)
    getUsers: (params?: any) => nodeApi.get("/admin/users", { params }),
    getUserFlags: (userId: number) =>
      nodeApi.get(`/admin/users/${userId}/features`),
    updateUserFlag: (userId: number, data: any) =>
      nodeApi.put(`/admin/users/${userId}/features`, data),

    // Global flags (require JWT)
    getGlobalFlags: () => nodeApi.get("/admin/features/global"),
    updateGlobalFlag: (data: any) =>
      nodeApi.put("/admin/features/global", data),
  },

  // Push Notification APIs (Node.js) - uses session auth
  push: {
    getVapidPublicKey: () => nodeApi.get("/push/vapid-public-key"),
    subscribe: (data: any) => nodeApi.post("/push/subscribe", data),
    unsubscribe: (data: any) => nodeApi.delete("/push/unsubscribe", { data }),
    getPreferences: () => nodeApi.get("/push/preferences"),
    updatePreferences: (data: any) => nodeApi.put("/push/preferences", data),
  },
};

export default api;
