import React from 'react';
import { NavLink, useNavigate } from 'react-router-dom';
import { LayoutDashboard, Users, ShoppingCart, FileText, Package, Package2, Truck, Settings, LogOut, Tag } from 'lucide-react';
import { API_URL } from '../../config';

const Sidebar = () => {
    const navigate = useNavigate();

    const navItems = [
        { icon: LayoutDashboard, label: 'Dashboard', path: '/' },
        { icon: Package, label: 'Proveedores', path: '/suppliers' },
        { icon: Tag, label: 'Marcas', path: '/brands' },
        { icon: Users, label: 'Clientes', path: '/clients' },
        { icon: FileText, label: 'Cotizaciones', path: '/quotations' },
        { icon: ShoppingCart, label: 'Pedidos', path: '/orders' },
        { icon: Package2, label: 'Inventario', path: '/inventory' },
        { icon: Truck, label: 'Pases de Salida', path: '/exit-passes' },
        { icon: Settings, label: 'Configuración', path: '/settings' },
        { icon: Users, label: 'Usuarios', path: '/users' },
    ];

    const handleLogout = async () => {
        if (!window.confirm('¿Estás seguro de cerrar sesión?')) return;

        try {
            const response = await fetch(`${API_URL}/logout`, {
                method: 'POST',
                credentials: 'include'
            });

            const data = await response.json();

            if (data.success) {
                // Limpiar localStorage si se usa
                localStorage.clear();
                sessionStorage.clear();

                // Redirigir al login de React
                navigate('/login');
            }
        } catch (error) {
            console.error('Error al cerrar sesión:', error);
            alert('Error al cerrar sesión');
        }
    };

    return (
        <aside className="sidebar">
            <div className="logo-container">
                <h1 className="logo">Cotizador</h1>
            </div>

            <nav className="nav-menu">
                {navItems.map((item) => (
                    <NavLink
                        key={item.path}
                        to={item.path}
                        className={({ isActive }) =>
                            `nav-item ${isActive ? 'active' : ''}`
                        }
                    >
                        <item.icon size={20} />
                        <span>{item.label}</span>
                    </NavLink>
                ))}
            </nav>

            <div className="sidebar-footer">
                <button className="nav-item" onClick={handleLogout}>
                    <LogOut size={20} />
                    <span>Cerrar Sesión</span>
                </button>
            </div>
        </aside>
    );
};

export default Sidebar;
