import { BrowserRouter, Routes, Route, Navigate } from 'react-router-dom';
import ChatPage from './pages/ChatPage';
import AuctionListPage from './pages/AuctionListPage';
import AuctionDetailPage from './pages/AuctionDetailPage';
import AdminLoginPage from './pages/AdminLoginPage';
import AdminDashboardPage from './pages/AdminDashboardPage';
import DisabledFeaturePage from './pages/DisabledFeaturePage';
import './App.css';

function App() {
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
        <Route path="/admin/dashboard" element={<AdminDashboardPage />} />
        
        {/* Disabled Feature Page */}
        <Route path="/feature-disabled" element={<DisabledFeaturePage />} />
        
        {/* Default redirect */}
        <Route path="/" element={<Navigate to="/products" replace />} />
      </Routes>
    </BrowserRouter>
  );
}

export default App;
