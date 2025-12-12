import { BrowserRouter, Routes, Route } from 'react-router-dom';
import { useEffect } from 'react';
import ChatPage from './pages/ChatPage';
import AuctionListPage from './pages/AuctionListPage';
import AuctionDetailPage from './pages/AuctionDetailPage';
import AdminLoginPage from './pages/AdminLoginPage';
import AdminDashboardPage from './pages/AdminDashboardPage';
import DisabledFeaturePage from './pages/DisabledFeaturePage';
import ForbiddenPage from './pages/ForbiddenPage';
import ProtectedRoute from './components/admin/ProtectedRoute';
import './App.css';

function App() {
  useEffect(() => {
    // Register service worker for push notifications
    if ('serviceWorker' in navigator) {
      navigator.serviceWorker
        .register('/service-worker.js', { scope: '/' })
        .then((registration) => {
          console.log('✅ Service Worker registered:', registration);
        })
        .catch((error) => {
          console.error('❌ Service Worker registration failed:', error);
        });
    }
  }, []);

  return (
    <BrowserRouter>
      <Routes>
        {/* Chat Routes */}
        <Route path="/chat" element={<ChatPage />} />
        
        {/* Auction Routes */}
        <Route path="/auction" element={<AuctionListPage />} />
        <Route path="/auction/:auctionId" element={<AuctionDetailPage />} />
        
        {/* Admin Routes */}
        <Route path="/admin/login" element={<AdminLoginPage />} />
        <Route 
          path="/admin/dashboard" 
          element={
            <ProtectedRoute>
              <AdminDashboardPage />
            </ProtectedRoute>
          } 
        />
        
        {/* Forbidden/Unauthorized Page */}
        <Route path="/forbidden" element={<ForbiddenPage />} />
        
        {/* Disabled Feature Page */}
        <Route path="/feature-disabled" element={<DisabledFeaturePage />} />
        
        {/* Root path is handled by Nginx redirect to /products */}
      </Routes>
    </BrowserRouter>
  );
}

export default App;
