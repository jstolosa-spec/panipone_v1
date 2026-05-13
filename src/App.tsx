/**
 * @license
 * SPDX-License-Identifier: Apache-2.0
 */

import React from "react";
import { BrowserRouter, Routes, Route, Navigate } from "react-router-dom";
import { AuthProvider, useAuth } from "./hooks/useAuth";
import Layout from "./components/Layout";
import Dashboard from "./pages/Dashboard";
import Residents from "./pages/Residents";
import Marketplace from "./pages/Marketplace";
import Attendance from "./pages/Attendance";
import Documents from "./pages/Documents";
import Blotter from "./pages/Blotter";
import Login from "./pages/Login";

function ProtectedRoute({ children, roles }: { children: React.ReactNode; roles?: string[] }) {
  const { user, isLoading } = useAuth();
  
  if (isLoading) return <div className="h-screen w-screen flex items-center justify-center">Loading...</div>;
  if (!user) return <Navigate to="/login" />;
  if (roles && !roles.includes(user.role)) return <Navigate to="/dashboard" />;
  
  return <>{children}</>;
}

export default function App() {
  return (
    <AuthProvider>
      <BrowserRouter>
        <Routes>
          <Route path="/login" element={<Login />} />
          
          <Route path="/" element={
            <ProtectedRoute>
              <Layout />
            </ProtectedRoute>
          }>
            <Route index element={<Navigate to="/dashboard" />} />
            <Route path="dashboard" element={<Dashboard />} />
            <Route path="residents" element={<Residents />} />
            <Route path="marketplace" element={<Marketplace />} />
            <Route path="attendance" element={<Attendance />} />
            <Route path="documents" element={<Documents />} />
            <Route path="blotter" element={<Blotter />} />
          </Route>
        </Routes>
      </BrowserRouter>
    </AuthProvider>
  );
}

