import React, { useState, useEffect } from 'react';
import { useNavigate } from 'react-router-dom';
import { AlertTriangle, Trash2, CheckCircle, RefreshCw, Users, Shield, Truck } from 'lucide-react';
import { API_URL } from '../config';
import { useAuth } from '../context/AuthContext';

const Settings = () => {
    const navigate = useNavigate();
    const { user } = useAuth();
    const [showResetModal, setShowResetModal] = useState(false);
    const [confirmationWord, setConfirmationWord] = useState('');
    const [loading, setLoading] = useState(false);
    const [successMessage, setSuccessMessage] = useState('');
    const [errorMessage, setErrorMessage] = useState('');

    // Estado de permisos por rol
    const [permissions, setPermissions] = useState({
        admin: {
            dashboard: true,
            quotations: true,
            orders: true,
            inventory: true,
            exit_passes: true,
            brands: true,
            clients: true,
            suppliers: true,
            mis_documentos: true,
            mis_documentos_edit: true,
            settings: true
        },
        supervisor: {
            dashboard: true,
            quotations: true,
            orders: true,
            inventory: true,
            exit_passes: true,
            brands: true,
            clients: true,
            suppliers: true,
            mis_documentos: true,
            mis_documentos_edit: true,
            settings: false
        },
        vendedor: {
            dashboard: true,
            quotations: true,
            orders: true,
            inventory: true,
            exit_passes: true,
            brands: false,
            clients: true,
            suppliers: false,
            mis_documentos: true,
            mis_documentos_edit: false,
            settings: false
        }
    });

    const [permissionsChanged, setPermissionsChanged] = useState(false);

    // Remitente de Pases de Salida (configuración global)
    const [sender, setSender] = useState({ company: '', rfc: '', address1: '', address2: '', phone: '' });
    const [senderLoading, setSenderLoading] = useState(false);
    const [senderSaving, setSenderSaving] = useState(false);

    useEffect(() => {
        const fetchSender = async () => {
            setSenderLoading(true);
            try {
                const response = await fetch(`${API_URL}/get_exit_pass_sender`, {
                    method: 'GET',
                    credentials: 'include',
                    headers: { 'Content-Type': 'application/json' }
                });
                if (response.ok) {
                    const result = await response.json();
                    if (result.success && result.data) {
                        setSender({
                            company: result.data.company || '',
                            rfc: result.data.rfc || '',
                            address1: result.data.address1 || '',
                            address2: result.data.address2 || '',
                            phone: result.data.phone || ''
                        });
                    }
                }
            } catch (error) {
                console.error('Error al cargar remitente:', error);
            } finally {
                setSenderLoading(false);
            }
        };
        fetchSender();
    }, []);

    const handleSenderChange = (field, value) => {
        setSender(prev => ({ ...prev, [field]: value }));
    };

    const handleSaveSender = async () => {
        if (!sender.company.trim()) {
            setErrorMessage('El nombre de la empresa del remitente es requerido.');
            return;
        }
        setSenderSaving(true);
        setErrorMessage('');
        setSuccessMessage('');
        try {
            const response = await fetch(`${API_URL}/save_exit_pass_sender`, {
                method: 'POST',
                credentials: 'include',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(sender)
            });
            const result = await response.json();
            if (response.ok && result.success) {
                setSuccessMessage('Remitente de pases de salida guardado correctamente. Se aplicará en los próximos PDFs.');
                setTimeout(() => setSuccessMessage(''), 5000);
            } else {
                setErrorMessage(result.message || 'Error al guardar el remitente.');
            }
        } catch (error) {
            console.error('Error saving sender:', error);
            setErrorMessage('Error de conexión con el servidor al guardar el remitente.');
        } finally {
            setSenderSaving(false);
        }
    };

    // Cargar permisos desde la API al montar el componente
    useEffect(() => {
        const fetchPermissions = async () => {
            try {
                const token = localStorage.getItem('token');
                const response = await fetch(`${API_URL}/permissions`, {
                    method: 'GET',
                    credentials: 'include',
                    headers: {
                        'Content-Type': 'application/json'
                    }
                });

                if (response.ok) {
                    const result = await response.json();
                    if (result.success && result.data) {
                        setPermissions(result.data);
                    }
                }
            } catch (error) {
                console.error('Error al cargar permisos:', error);
            }
        };

        fetchPermissions();
    }, []);

    const handlePermissionChange = (role, permission) => {
        setPermissions(prev => ({
            ...prev,
            [role]: {
                ...prev[role],
                [permission]: !prev[role][permission]
            }
        }));
        setPermissionsChanged(true);
    };

    const handleSavePermissions = async () => {
        setLoading(true);
        setErrorMessage('');
        setSuccessMessage('');

        try {
            const token = localStorage.getItem('token');
            const response = await fetch(`${API_URL}/permissions`, {
                method: 'PUT',
                credentials: 'include',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify(permissions)
            });

            const result = await response.json();

            if (response.ok && result.success) {
                setPermissionsChanged(false);
                setSuccessMessage('Permisos guardados correctamente en la base de datos. Los cambios se aplicarán inmediatamente para todos los usuarios.');
                setTimeout(() => setSuccessMessage(''), 5000);

                // Limpiar localStorage antiguo
                localStorage.removeItem('menuPermissions');

                // Disparar evento para que otros componentes se actualicen
                window.dispatchEvent(new Event('permissionsUpdated'));
            } else {
                setErrorMessage(result.message || 'Error al guardar los permisos');
            }
        } catch (error) {
            console.error('Error saving permissions:', error);
            setErrorMessage('Error de conexión con el servidor al guardar los permisos.');
        } finally {
            setLoading(false);
        }
    };

    // Verificar que el usuario sea admin
    useEffect(() => {
        if (user && user.role !== 'admin') {
            alert('No tienes permisos para acceder a esta sección.');
            navigate('/');
        }
    }, [user, navigate]);

    const handleReset = async () => {
        if (confirmationWord !== 'reset') {
            setErrorMessage('La palabra de confirmación es incorrecta.');
            return;
        }

        setLoading(true);
        setErrorMessage('');

        try {
            const response = await fetch(`${API_URL}/reset_system`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({ confirmation: 'reset' }),
            });

            const result = await response.json();

            if (result.success) {
                setShowResetModal(false);
                setSuccessMessage('El sistema ha sido reseteado correctamente. Todas las transacciones han sido eliminadas.');
                setConfirmationWord('');
                // Opcional: Recargar la página después de un momento
                setTimeout(() => window.location.reload(), 2000);
            } else {
                setErrorMessage(result.message || 'Error al resetear el sistema.');
            }
        } catch (error) {
            console.error('Error:', error);
            setErrorMessage('Error de conexión con el servidor.');
        } finally {
            setLoading(false);
        }
    };

    return (
        <div className="container-fluid">
            <h1 className="h3 mb-4 text-gray-800">Configuración del Sistema</h1>

            {successMessage && (
                <div className="alert alert-success d-flex align-items-center mb-4" role="alert">
                    <CheckCircle className="me-2" size={20} />
                    <div>{successMessage}</div>
                </div>
            )}

            <div className="row">
                <div className="col-lg-8">
                    {/* Tarjeta de Información General */}
                    <div className="card shadow mb-4">
                        <div className="card-header py-3">
                            <h6 className="m-0 font-weight-bold text-primary">Información</h6>
                        </div>
                        <div className="card-body">
                            <p>Bienvenido al panel de configuración. Aquí puedes realizar tareas de mantenimiento del sistema.</p>
                            <p className="text-muted small">Versión del Sistema: 1.0.0</p>
                        </div>
                    </div>

                    {/* Gestión de Usuarios */}
                    <div className="card shadow mb-4">
                        <div className="card-header py-3">
                            <h6 className="m-0 font-weight-bold text-primary d-flex align-items-center">
                                <Users className="me-2" size={20} />
                                Gestión de Usuarios
                            </h6>
                        </div>
                        <div className="card-body">
                            <p className="mb-4">
                                Administra los usuarios del sistema. Podrás crear, editar y eliminar cuentas de usuario.
                            </p>
                            <button
                                className="btn btn-primary"
                                onClick={() => navigate('/users')}
                            >
                                <Users className="me-2" size={18} />
                                Ir a Gestión de Usuarios
                            </button>
                        </div>
                    </div>

                    {/* Permisos de Menú por Rol */}
                    <div className="card shadow mb-4">
                        <div className="card-header py-3">
                            <h6 className="m-0 font-weight-bold text-primary d-flex align-items-center">
                                <Shield className="me-2" size={20} />
                                Permisos de Menú por Rol
                            </h6>
                        </div>
                        <div className="card-body">
                            <p className="mb-4 text-muted">
                                Tabla de permisos de acceso al menú según el rol del usuario.
                            </p>

                            <div className="table-responsive">
                                <table className="table table-bordered table-hover">
                                    <thead className="table-light">
                                        <tr>
                                            <th>Sección del Menú</th>
                                            <th className="text-center">
                                                <div className="d-flex flex-column align-items-center">
                                                    <Shield size={18} className="text-danger mb-1" />
                                                    <span>Admin</span>
                                                </div>
                                            </th>
                                            <th className="text-center">
                                                <div className="d-flex flex-column align-items-center">
                                                    <Shield size={18} className="text-warning mb-1" />
                                                    <span>Supervisor</span>
                                                </div>
                                            </th>
                                            <th className="text-center">
                                                <div className="d-flex flex-column align-items-center">
                                                    <Shield size={18} className="text-info mb-1" />
                                                    <span>Vendedor</span>
                                                </div>
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td><strong>Dashboard</strong></td>
                                            <td className="text-center">
                                                <input
                                                    type="checkbox"
                                                    checked={permissions.admin.dashboard}
                                                    onChange={() => handlePermissionChange('admin', 'dashboard')}
                                                    className="form-check-input"
                                                />
                                            </td>
                                            <td className="text-center">
                                                <input
                                                    type="checkbox"
                                                    checked={permissions.supervisor.dashboard}
                                                    onChange={() => handlePermissionChange('supervisor', 'dashboard')}
                                                    className="form-check-input"
                                                />
                                            </td>
                                            <td className="text-center">
                                                <input
                                                    type="checkbox"
                                                    checked={permissions.vendedor.dashboard}
                                                    onChange={() => handlePermissionChange('vendedor', 'dashboard')}
                                                    className="form-check-input"
                                                />
                                            </td>
                                        </tr>
                                        <tr>
                                            <td><strong>Cotizaciones</strong></td>
                                            <td className="text-center">
                                                <input
                                                    type="checkbox"
                                                    checked={permissions.admin.quotations}
                                                    onChange={() => handlePermissionChange('admin', 'quotations')}
                                                    className="form-check-input"
                                                />
                                            </td>
                                            <td className="text-center">
                                                <input
                                                    type="checkbox"
                                                    checked={permissions.supervisor.quotations}
                                                    onChange={() => handlePermissionChange('supervisor', 'quotations')}
                                                    className="form-check-input"
                                                />
                                            </td>
                                            <td className="text-center">
                                                <input
                                                    type="checkbox"
                                                    checked={permissions.vendedor.quotations}
                                                    onChange={() => handlePermissionChange('vendedor', 'quotations')}
                                                    className="form-check-input"
                                                />
                                            </td>
                                        </tr>
                                        <tr>
                                            <td><strong>Solicitudes de Compra</strong></td>
                                            <td className="text-center">
                                                <input
                                                    type="checkbox"
                                                    checked={permissions.admin.orders}
                                                    onChange={() => handlePermissionChange('admin', 'orders')}
                                                    className="form-check-input"
                                                />
                                            </td>
                                            <td className="text-center">
                                                <input
                                                    type="checkbox"
                                                    checked={permissions.supervisor.orders}
                                                    onChange={() => handlePermissionChange('supervisor', 'orders')}
                                                    className="form-check-input"
                                                />
                                            </td>
                                            <td className="text-center">
                                                <input
                                                    type="checkbox"
                                                    checked={permissions.vendedor.orders}
                                                    onChange={() => handlePermissionChange('vendedor', 'orders')}
                                                    className="form-check-input"
                                                />
                                            </td>
                                        </tr>
                                        <tr>
                                            <td><strong>Pedidos</strong></td>
                                            <td className="text-center">
                                                <input
                                                    type="checkbox"
                                                    checked={permissions.admin.inventory}
                                                    onChange={() => handlePermissionChange('admin', 'inventory')}
                                                    className="form-check-input"
                                                />
                                            </td>
                                            <td className="text-center">
                                                <input
                                                    type="checkbox"
                                                    checked={permissions.supervisor.inventory}
                                                    onChange={() => handlePermissionChange('supervisor', 'inventory')}
                                                    className="form-check-input"
                                                />
                                            </td>
                                            <td className="text-center">
                                                <input
                                                    type="checkbox"
                                                    checked={permissions.vendedor.inventory}
                                                    onChange={() => handlePermissionChange('vendedor', 'inventory')}
                                                    className="form-check-input"
                                                />
                                            </td>
                                        </tr>
                                        <tr>
                                            <td><strong>Pases de Salida</strong></td>
                                            <td className="text-center">
                                                <input
                                                    type="checkbox"
                                                    checked={permissions.admin.exit_passes}
                                                    onChange={() => handlePermissionChange('admin', 'exit_passes')}
                                                    className="form-check-input"
                                                />
                                            </td>
                                            <td className="text-center">
                                                <input
                                                    type="checkbox"
                                                    checked={permissions.supervisor.exit_passes}
                                                    onChange={() => handlePermissionChange('supervisor', 'exit_passes')}
                                                    className="form-check-input"
                                                />
                                            </td>
                                            <td className="text-center">
                                                <input
                                                    type="checkbox"
                                                    checked={permissions.vendedor.exit_passes}
                                                    onChange={() => handlePermissionChange('vendedor', 'exit_passes')}
                                                    className="form-check-input"
                                                />
                                            </td>
                                        </tr>
                                        <tr>
                                            <td><strong>Mis Documentos</strong></td>
                                            {['admin', 'supervisor', 'vendedor'].map((role) => (
                                                <td className="text-center" key={role}>
                                                    <input
                                                        type="checkbox"
                                                        checked={!!permissions[role].mis_documentos}
                                                        onChange={() => handlePermissionChange(role, 'mis_documentos')}
                                                        className="form-check-input"
                                                    />
                                                </td>
                                            ))}
                                        </tr>
                                        <tr>
                                            <td className="ps-4">↳ Reemplazar / editar documentos</td>
                                            {['admin', 'supervisor', 'vendedor'].map((role) => (
                                                <td className="text-center" key={role}>
                                                    <input
                                                        type="checkbox"
                                                        checked={!!permissions[role].mis_documentos_edit}
                                                        onChange={() => handlePermissionChange(role, 'mis_documentos_edit')}
                                                        className="form-check-input"
                                                    />
                                                </td>
                                            ))}
                                        </tr>
                                        <tr className="table-active">
                                            <td><strong>Catálogos</strong></td>
                                            <td colSpan="3" className="text-center text-muted"><em>Ver sub-secciones</em></td>
                                        </tr>
                                        <tr>
                                            <td className="ps-4">↳ Marcas</td>
                                            <td className="text-center">
                                                <input
                                                    type="checkbox"
                                                    checked={permissions.admin.brands}
                                                    onChange={() => handlePermissionChange('admin', 'brands')}
                                                    className="form-check-input"
                                                />
                                            </td>
                                            <td className="text-center">
                                                <input
                                                    type="checkbox"
                                                    checked={permissions.supervisor.brands}
                                                    onChange={() => handlePermissionChange('supervisor', 'brands')}
                                                    className="form-check-input"
                                                />
                                            </td>
                                            <td className="text-center">
                                                <input
                                                    type="checkbox"
                                                    checked={permissions.vendedor.brands}
                                                    onChange={() => handlePermissionChange('vendedor', 'brands')}
                                                    className="form-check-input"
                                                />
                                            </td>
                                        </tr>
                                        <tr>
                                            <td className="ps-4">↳ Clientes</td>
                                            <td className="text-center">
                                                <input
                                                    type="checkbox"
                                                    checked={permissions.admin.clients}
                                                    onChange={() => handlePermissionChange('admin', 'clients')}
                                                    className="form-check-input"
                                                />
                                            </td>
                                            <td className="text-center">
                                                <input
                                                    type="checkbox"
                                                    checked={permissions.supervisor.clients}
                                                    onChange={() => handlePermissionChange('supervisor', 'clients')}
                                                    className="form-check-input"
                                                />
                                            </td>
                                            <td className="text-center">
                                                <input
                                                    type="checkbox"
                                                    checked={permissions.vendedor.clients}
                                                    onChange={() => handlePermissionChange('vendedor', 'clients')}
                                                    className="form-check-input"
                                                />
                                            </td>
                                        </tr>
                                        <tr>
                                            <td className="ps-4">↳ Proveedores</td>
                                            <td className="text-center">
                                                <input
                                                    type="checkbox"
                                                    checked={permissions.admin.suppliers}
                                                    onChange={() => handlePermissionChange('admin', 'suppliers')}
                                                    className="form-check-input"
                                                />
                                            </td>
                                            <td className="text-center">
                                                <input
                                                    type="checkbox"
                                                    checked={permissions.supervisor.suppliers}
                                                    onChange={() => handlePermissionChange('supervisor', 'suppliers')}
                                                    className="form-check-input"
                                                />
                                            </td>
                                            <td className="text-center">
                                                <input
                                                    type="checkbox"
                                                    checked={permissions.vendedor.suppliers}
                                                    onChange={() => handlePermissionChange('vendedor', 'suppliers')}
                                                    className="form-check-input"
                                                />
                                            </td>
                                        </tr>
                                        <tr>
                                            <td><strong>Configuración</strong></td>
                                            <td className="text-center">
                                                <input
                                                    type="checkbox"
                                                    checked={permissions.admin.settings}
                                                    onChange={() => handlePermissionChange('admin', 'settings')}
                                                    className="form-check-input"
                                                />
                                            </td>
                                            <td className="text-center">
                                                <input
                                                    type="checkbox"
                                                    checked={permissions.supervisor.settings}
                                                    onChange={() => handlePermissionChange('supervisor', 'settings')}
                                                    className="form-check-input"
                                                />
                                            </td>
                                            <td className="text-center">
                                                <input
                                                    type="checkbox"
                                                    checked={permissions.vendedor.settings}
                                                    onChange={() => handlePermissionChange('vendedor', 'settings')}
                                                    className="form-check-input"
                                                />
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            {permissionsChanged && (
                                <div className="alert alert-warning mt-3">
                                    <strong>⚠️ Hay cambios sin guardar.</strong> Haz clic en "Guardar Cambios" para aplicar los nuevos permisos.
                                </div>
                            )}

                            <div className="d-flex justify-content-between align-items-center mt-3">
                                <div className="alert alert-info mb-0 flex-grow-1 me-3">
                                    <strong>Instrucciones:</strong> Marca o desmarca los checkboxes para configurar los permisos de cada rol. Los cambios se aplicarán al recargar la página.
                                </div>
                                <button
                                    className="btn btn-success btn-lg"
                                    onClick={handleSavePermissions}
                                    disabled={!permissionsChanged}
                                >
                                    <CheckCircle size={20} className="me-2" />
                                    Guardar Cambios
                                </button>
                            </div>
                        </div>
                    </div>

                    {/* Remitente de Pases de Salida */}
                    <div className="card shadow mb-4">
                        <div className="card-header py-3">
                            <h6 className="m-0 font-weight-bold text-primary d-flex align-items-center">
                                <Truck className="me-2" size={20} />
                                Remitente de Pases de Salida
                            </h6>
                        </div>
                        <div className="card-body">
                            <p className="mb-4 text-muted">
                                Estos datos aparecen como <strong>REMITENTE</strong> en el PDF de todos los pases de salida.
                            </p>

                            {senderLoading ? (
                                <div className="text-center py-3 text-muted">
                                    <span className="spinner-border spinner-border-sm me-2" role="status"></span>
                                    Cargando...
                                </div>
                            ) : (
                                <>
                                    <div className="row g-3">
                                        <div className="col-md-8">
                                            <label className="form-label">Empresa <span className="text-danger">*</span></label>
                                            <input
                                                type="text"
                                                className="form-control"
                                                value={sender.company}
                                                onChange={(e) => handleSenderChange('company', e.target.value)}
                                                placeholder="Nombre de la empresa"
                                            />
                                        </div>
                                        <div className="col-md-4">
                                            <label className="form-label">RFC</label>
                                            <input
                                                type="text"
                                                className="form-control"
                                                value={sender.rfc}
                                                onChange={(e) => handleSenderChange('rfc', e.target.value)}
                                                placeholder="RFC"
                                            />
                                        </div>
                                        <div className="col-12">
                                            <label className="form-label">Dirección (línea 1)</label>
                                            <input
                                                type="text"
                                                className="form-control"
                                                value={sender.address1}
                                                onChange={(e) => handleSenderChange('address1', e.target.value)}
                                                placeholder="Calle, número, colonia"
                                            />
                                        </div>
                                        <div className="col-md-8">
                                            <label className="form-label">Dirección (línea 2)</label>
                                            <input
                                                type="text"
                                                className="form-control"
                                                value={sender.address2}
                                                onChange={(e) => handleSenderChange('address2', e.target.value)}
                                                placeholder="Ciudad, estado, país, CP"
                                            />
                                        </div>
                                        <div className="col-md-4">
                                            <label className="form-label">Teléfono</label>
                                            <input
                                                type="text"
                                                className="form-control"
                                                value={sender.phone}
                                                onChange={(e) => handleSenderChange('phone', e.target.value)}
                                                placeholder="Teléfono"
                                            />
                                        </div>
                                    </div>

                                    <div className="d-flex justify-content-end mt-3">
                                        <button
                                            className="btn btn-success"
                                            onClick={handleSaveSender}
                                            disabled={senderSaving}
                                        >
                                            {senderSaving ? (
                                                <>
                                                    <span className="spinner-border spinner-border-sm me-2" role="status"></span>
                                                    Guardando...
                                                </>
                                            ) : (
                                                <>
                                                    <CheckCircle size={18} className="me-2" />
                                                    Guardar Remitente
                                                </>
                                            )}
                                        </button>
                                    </div>
                                </>
                            )}
                        </div>
                    </div>

                    {/* Zona de Peligro */}
                    <div className="card shadow mb-4 border-left-danger">
                        <div className="card-header py-3 bg-danger text-white">
                            <h6 className="m-0 font-weight-bold d-flex align-items-center">
                                <AlertTriangle className="me-2" />
                                Zona de Peligro
                            </h6>
                        </div>
                        <div className="card-body">
                            <h5 className="font-weight-bold text-danger">Resetear Sistema</h5>
                            <p className="mb-4">
                                Esta acción eliminará permanentemente todos los datos transaccionales del sistema.
                                Esto incluye:
                            </p>
                            <ul className="mb-4 text-gray-700">
                                <li>❌ <strong>Pedidos:</strong> Todas las existencias y movimientos.</li>
                                <li>❌ <strong>Solicitudes de Compra:</strong> Todas las cotizaciones y órdenes de compra.</li>
                                <li>❌ <strong>Pases de Salida:</strong> Todo el historial de entregas.</li>
                            </ul>
                            <div className="alert alert-warning">
                                <strong>Nota:</strong> Los catálogos de Clientes, Proveedores, Marcas y Usuarios <u>NO</u> serán eliminados.
                            </div>

                            <button
                                className="btn btn-danger btn-lg"
                                onClick={() => setShowResetModal(true)}
                            >
                                <Trash2 className="me-2" size={20} />
                                Resetear Datos Transaccionales
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            {/* Modal de Confirmación */}
            {showResetModal && (
                <div className="modal fade show d-block" style={{ backgroundColor: 'rgba(0,0,0,0.5)' }} tabIndex="-1">
                    <div className="modal-dialog modal-dialog-centered">
                        <div className="modal-content">
                            <div className="modal-header bg-danger text-white">
                                <h5 className="modal-title">
                                    <AlertTriangle className="me-2" />
                                    ¿Estás absolutamente seguro?
                                </h5>
                                <button
                                    type="button"
                                    className="btn-close btn-close-white"
                                    onClick={() => {
                                        setShowResetModal(false);
                                        setErrorMessage('');
                                        setConfirmationWord('');
                                    }}
                                ></button>
                            </div>
                            <div className="modal-body">
                                <p className="text-danger fw-bold">Esta acción NO se puede deshacer.</p>
                                <p>
                                    Estás a punto de borrar todo el <strong>Pedidos</strong>, <strong>Solicitudes de Compra</strong> y <strong>Pases de Salida</strong>.
                                </p>
                                <hr />
                                <div className="mb-3">
                                    <label className="form-label">
                                        Escribe <span className="badge bg-light text-danger border border-danger font-monospace user-select-all">reset</span> para confirmar:
                                    </label>
                                    <input
                                        type="text"
                                        className={`form-control ${errorMessage ? 'is-invalid' : ''}`}
                                        value={confirmationWord}
                                        onChange={(e) => setConfirmationWord(e.target.value)}
                                        placeholder="Escribe 'reset' aquí"
                                        autoFocus
                                    />
                                    {errorMessage && <div className="invalid-feedback">{errorMessage}</div>}
                                </div>
                            </div>
                            <div className="modal-footer">
                                <button
                                    type="button"
                                    className="btn btn-secondary"
                                    onClick={() => {
                                        setShowResetModal(false);
                                        setErrorMessage('');
                                        setConfirmationWord('');
                                    }}
                                    disabled={loading}
                                >
                                    Cancelar
                                </button>
                                <button
                                    type="button"
                                    className="btn btn-danger"
                                    onClick={handleReset}
                                    disabled={loading || confirmationWord !== 'reset'}
                                >
                                    {loading ? (
                                        <>
                                            <span className="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>
                                            Reseteando...
                                        </>
                                    ) : (
                                        <>
                                            <Trash2 size={18} className="me-2" />
                                            Confirmar Reset
                                        </>
                                    )}
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            )}
        </div>
    );
};

export default Settings;
