import { Navigate } from "react-router-dom";
import type { ReactNode } from "react";

interface ProtectedRouteProps {
  children: ReactNode;
}

export default function ProtectedRoute({ children }: ProtectedRouteProps) {
  const adminToken = localStorage.getItem("adminToken");

  if (!adminToken) {
    // Redirect to forbidden page if no token
    return <Navigate to="/forbidden" replace />;
  }

  // Optionally verify token format (basic check)
  try {
    // Check if token has 3 parts (header.payload.signature)
    const parts = adminToken.split(".");
    if (parts.length !== 3) {
      localStorage.removeItem("adminToken");
      return <Navigate to="/forbidden" replace />;
    }
  } catch (error) {
    localStorage.removeItem("adminToken");
    return <Navigate to="/forbidden" replace />;
  }

  return <>{children}</>;
}
