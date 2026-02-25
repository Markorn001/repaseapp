import React from 'react';
import { LogOut, User } from 'lucide-react';
import { useAuth } from '../../context/AuthContext';
import './Navbar.css';

const Navbar = () => {
    const { user, logout } = useAuth();

    const handleLogout = async () => {
        if (!window.confirm('¿Estás seguro de cerrar sesión?')) return;

        try {
            await logout();
        } catch (error) {
            console.error('Error al cerrar sesión:', error);
            alert('Error al cerrar sesión');
        }
    };

    const getRoleBadgeClass = (role) => {
        switch (role) {
            case 'admin':
                return 'badge-admin';
            case 'supervisor':
                return 'badge-supervisor';
            case 'vendedor':
                return 'badge-vendedor';
            default:
                return 'badge-default';
        }
    };

    const getRoleLabel = (role) => {
        switch (role) {
            case 'admin':
                return 'Administrador';
            case 'supervisor':
                return 'Supervisor';
            case 'vendedor':
                return 'Vendedor';
            default:
                return role;
        }
    };

    return (
        <nav className="navbar">
            <div className="navbar-content">
                <div className="navbar-title">
                    <h2>Opera360</h2>
                    <span className="navbar-subtitle">Sistema de Gestión Operativa</span>
                </div>

                <div className="navbar-user">
                    <div className="user-info">
                        <div className="user-avatar">
                            <User size={20} />
                        </div>
                        <div className="user-details">
                            <span className="user-name">{user?.full_name || user?.username}</span>
                            <span className={`user-role ${getRoleBadgeClass(user?.role)}`}>
                                {getRoleLabel(user?.role)}
                            </span>
                        </div>
                    </div>

                    <button className="logout-btn" onClick={handleLogout} title="Cerrar Sesión">
                        <LogOut size={20} />
                        <span>Cerrar Sesión</span>
                    </button>
                </div>
            </div>
        </nav>
    );
};

export default Navbar;
