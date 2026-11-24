import React from 'react';
import { BrowserRouter, Routes, Route, Navigate } from 'react-router-dom';
import { AuthProvider } from './context/AuthContext';
import ProtectedRoute from './components/ProtectedRoute';
import Layout from './components/layout/Layout';
import Dashboard from './pages/Dashboard';
import MyDocuments from './pages/MyDocuments';
import Suppliers from './pages/Suppliers';
import SupplierForm from './pages/SupplierForm';
import Brands from './pages/Brands';
import BrandForm from './pages/BrandForm';
import Clients from './pages/Clients';
import ClientForm from './pages/ClientForm';
import ClientProfile from './pages/ClientProfile';
import Quotations from './pages/Quotations';
import QuotationForm from './pages/QuotationForm';
import Orders from './pages/Orders';
import OrderEdit from './pages/OrderEdit';
import OrderView from './pages/OrderView';
import Inventory from './pages/Inventory';
import ExitPasses from './pages/ExitPasses';
import Settings from './pages/Settings';
import Users from './pages/Users';
import UserForm from './pages/UserForm';
import Login from './pages/Login';

// Placeholder pages for routes not yet implemented
const Placeholder = ({ title }) => (
  <div>
    <h1 className="page-title">{title}</h1>
    <div className="card p-6 text-muted text-center">
      Módulo en construcción
    </div>
  </div>
);

function App() {
  return (
    <BrowserRouter basename={import.meta.env.DEV ? '' : '/opera360'}>
      <AuthProvider>
        <Routes>
          <Route path="/login" element={<Login />} />
          <Route path="/" element={
            <ProtectedRoute>
              <Layout />
            </ProtectedRoute>
          }>
            <Route index element={<Dashboard />} />
            <Route path="suppliers" element={<Suppliers />} />
            <Route path="suppliers/create" element={<SupplierForm />} />
            <Route path="suppliers/edit/:id" element={<SupplierForm />} />
            <Route path="suppliers/view/:id" element={<SupplierForm readOnly={true} />} />

            <Route path="brands" element={<Brands />} />
            <Route path="brands/create" element={<BrandForm />} />
            <Route path="brands/edit/:id" element={<BrandForm />} />

            <Route path="clients" element={<Clients />} />
            <Route path="clients/create" element={<ClientForm />} />
            <Route path="clients/edit/:id" element={<ClientForm />} />
            <Route path="clients/view/:id" element={<ClientProfile />} />
            <Route path="quotations" element={<Quotations />} />
            <Route path="quotations/create" element={<QuotationForm />} />
            <Route path="quotations/edit/:id" element={<QuotationForm />} />
            <Route path="quotations/view/:id" element={<QuotationForm readOnly={true} />} />

            <Route path="orders" element={<Orders />} />
            <Route path="orders/edit/:id" element={<OrderEdit />} />
            <Route path="orders/view/:id" element={<OrderView />} />

            <Route path="inventory" element={<Inventory />} />

            <Route path="exit-passes" element={<ExitPasses />} />

            <Route path="mis-documentos" element={<MyDocuments />} />

            <Route path="settings" element={<Settings />} />

            <Route path="users" element={<Users />} />
            <Route path="users/create" element={<UserForm />} />
            <Route path="users/edit/:id" element={<UserForm />} />
            <Route path="*" element={<Navigate to="/" replace />} />
          </Route>
        </Routes>
      </AuthProvider>
    </BrowserRouter>
  );
}

export default App;
