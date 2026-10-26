import React, { useState, useEffect, useMemo } from 'react';
import { NavLink } from 'react-router-dom';
import { LayoutDashboard, Users, ShoppingCart, FileText, Package, Package2, Truck, Settings, Tag, ChevronDown, ChevronUp, BookOpen, FolderArchive } from 'lucide-react';
import { useAuth } from '../../context/AuthContext';
import { hasPermission, fetchMyPermissions } from '../../utils/permissions';
import { BASE_URL } from '../../config';

const Sidebar = () => {
    const { user } = useAuth();
    const [catalogOpen, setCatalogOpen] = useState(false);
    const [permissionsVersion, setPermissionsVersion] = useState(0);

    const navItems = [
        { icon: LayoutDashboard, label: 'Dashboard', path: '/', permission: 'dashboard' },
        { icon: FileText, label: 'Cotizaciones', path: '/quotations', permission: 'quotations' },
        { icon: ShoppingCart, label: 'Solicitudes de Compra', path: '/orders', permission: 'orders' },
        { icon: Package2, label: 'Pedidos', path: '/inventory', permission: 'inventory' },
        { icon: Truck, label: 'Pases de Salida', path: '/exit-passes', permission: 'exit_passes' },
    ];

    // Configuración se mostrará en el footer, no aquí

    const allCatalogItems = [
        { icon: Tag, label: 'Marcas', path: '/brands', permission: 'brands' },
        { icon: Users, label: 'Clientes', path: '/clients', permission: 'clients' },
        { icon: Package, label: 'Proveedores', path: '/suppliers', permission: 'suppliers' },
    ];

    // Filtrar catálogos según el rol del usuario y permisos (se recalcula cuando cambian los permisos)
    const catalogItems = useMemo(() => {
        const filtered = allCatalogItems.filter(item =>
            user?.role && hasPermission(user.role, item.permission)
        );

        // DEBUG: Ver qué catálogos se están filtrando
        console.log('=== DEBUG CATÁLOGOS ===');
        console.log('Rol del usuario:', user?.role);
        console.log('Todos los catálogos:', allCatalogItems.map(i => i.permission));
        console.log('Catálogos visibles:', filtered.map(i => i.permission));
        allCatalogItems.forEach(item => {
            console.log(`- ${item.label} (${item.permission}):`, hasPermission(user?.role, item.permission));
        });
        console.log('=======================');

        return filtered;
    }, [user?.role, permissionsVersion]);

    // Filtrar navItems según permisos (se recalcula cuando cambian los permisos)
    const visibleNavItems = useMemo(() =>
        navItems.filter(item =>
            user?.role && hasPermission(user.role, item.permission)
        ),
        [user?.role, permissionsVersion]
    );

    // Cargar permisos desde la API al montar el componente
    useEffect(() => {
        const loadPermissions = async () => {
            if (user?.role) {
                await fetchMyPermissions(true); // force refresh
                setPermissionsVersion(prev => prev + 1);
            }
        };

        loadPermissions();
    }, [user?.role]);

    // Detectar cambios en permisos para actualizar el menú automáticamente
    useEffect(() => {
        const handlePermissionsUpdate = async () => {
            console.log('Permisos actualizados, recargando menú...');
            await fetchMyPermissions(true); // force refresh
            setPermissionsVersion(prev => prev + 1);
        };

        // Escuchar evento de actualización de permisos
        window.addEventListener('permissionsUpdated', handlePermissionsUpdate);

        return () => {
            window.removeEventListener('permissionsUpdated', handlePermissionsUpdate);
        };
    }, []);

    return (
        <aside className="sidebar">
            <div className="logo-container">
                <img
                    src={`${BASE_URL}/assets/images/logos/logorepase.png`}
                    alt="Logo Repase"
                    className="sidebar-logo"
                />
            </div>

            <nav className="nav-menu">
                {visibleNavItems.map((item) => (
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

                {/* Catálogos - Menú Colapsable */}
                <div>
                    <button
                        className="nav-item"
                        onClick={() => setCatalogOpen(!catalogOpen)}
                        style={{ width: '100%', border: 'none', background: 'none', cursor: 'pointer' }}
                    >
                        <BookOpen size={20} />
                        <span>Catálogos</span>
                        {catalogOpen ? <ChevronUp size={16} /> : <ChevronDown size={16} />}
                    </button>

                    {catalogOpen && (
                        <div style={{ paddingLeft: '20px' }}>
                            {catalogItems.map((item) => (
                                <NavLink
                                    key={item.path}
                                    to={item.path}
                                    className={({ isActive }) =>
                                        `nav-item ${isActive ? 'active' : ''}`
                                    }
                                    style={{ fontSize: '0.9rem' }}
                                >
                                    <item.icon size={18} />
                                    <span>{item.label}</span>
                                </NavLink>
                            ))}
                        </div>
                    )}
                </div>

                {/* Mis Documentos (documentos de la empresa) */}
                {user?.role && hasPermission(user.role, 'mis_documentos') && (
                    <NavLink
                        to="/mis-documentos"
                        className={({ isActive }) => `nav-item ${isActive ? 'active' : ''}`}
                    >
                        <FolderArchive size={20} />
                        <span>Mis Documentos</span>
                    </NavLink>
                )}
            </nav>

            <div className="sidebar-footer">
                {/* Solo mostrar Configuración si el usuario tiene permiso */}
                {user?.role && hasPermission(user.role, 'settings') && (
                    <NavLink
                        to="/settings"
                        className={({ isActive }) =>
                            `nav-item ${isActive ? 'active' : ''}`
                        }
                    >
                        <Settings size={20} />
                        <span>Configuración</span>
                    </NavLink>
                )}
            </div>
        </aside>
    );
};

export default Sidebar;
