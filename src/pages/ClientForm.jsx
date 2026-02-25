import React, { useState, useEffect } from 'react';
import { useNavigate, useParams } from 'react-router-dom';
import { Building, User, MapPin, Mail, Globe, Save, ArrowLeft, MessageSquare, Phone } from 'lucide-react';
import { API_URL } from '../config';
import { useAuth } from '../context/AuthContext';

const ClientForm = ({ readOnly = false }) => {
    const navigate = useNavigate();
    const { id } = useParams();
    const { user } = useAuth();
    const [loading, setLoading] = useState(false);
    const [users, setUsers] = useState([]);
    const [formData, setFormData] = useState({
        nombre: '',
        empresa: '',
        rfc: '',
        contacto: '',
        email: '',
        origen: 'whats app',
        observaciones: '',
        shipping_address_1: '',
        shipping_address_2: '',
        preferred_shipping_address: '1',
        status: 'active',
        assigned_vendedor: '',
        credit_authorized: 0,
        credit_amount: ''
    });

    const isEditRestricted = id && user && user.role !== 'admin' && user.role !== 'supervisor';

    useEffect(() => {
        fetchUsers();
        if (id) {
            fetchClient();
        }


        // DEBUG: Verificar el rol del usuario
        console.log('Usuario actual:', user);
        console.log('Rol del usuario:', user?.role);
        console.log('¿Es admin?', user?.role === 'admin');
        console.log('¿Es supervisor?', user?.role === 'supervisor');
        console.log('¿Es vendedor?', user?.role === 'vendedor');
        console.log('¿Puede asignar vendedor?', user && (user.role === 'admin' || user.role === 'supervisor'));
    }, [id, user]);

    const fetchUsers = async () => {
        try {
            const response = await fetch(`${API_URL}/get_users`, {
                credentials: 'include'  // Enviar cookies de sesión
            });
            const data = await response.json();
            setUsers(data);
        } catch (error) {
            console.error('Error fetching users:', error);
        }
    };

    const fetchClient = async () => {
        try {
            setLoading(true);
            const response = await fetch(`${API_URL}/get_client/${id}`, {
                credentials: 'include'  // Enviar cookies de sesión
            });
            const data = await response.json();

            if (data.error) {
                alert(data.error);
                navigate('/clients');
                return;
            }

            setFormData({
                ...data,
                rfc: data.rfc || '',
                preferred_shipping_address: String(data.preferred_shipping_address),
                assigned_vendedor: data.user_id || '',
                credit_authorized: data.credit_authorized == 1 ? 1 : 0,
                credit_amount: data.credit_amount || ''
            });
        } catch (error) {
            console.error('Error fetching client:', error);
        } finally {
            setLoading(false);
        }
    };

    const handleChange = (e) => {
        if (readOnly) return;
        const { name, value, type, checked } = e.target;
        setFormData(prev => ({
            ...prev,
            [name]: type === 'checkbox' ? (checked ? 1 : 0) : value
        }));
    };

    const handleSubmit = async (e) => {
        e.preventDefault();
        if (readOnly) return;
        setLoading(true);

        try {
            const url = id
                ? `${API_URL}/update_client/${id}`
                : `${API_URL}/create_client`;

            const response = await fetch(url, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                credentials: 'include',  // Enviar cookies de sesión
                body: JSON.stringify(formData)
            });

            const data = await response.json();

            if (data.success) {
                navigate('/clients');
            } else {
                alert('Error: ' + data.message);
            }
        } catch (error) {
            console.error('Error submitting form:', error);
            alert('Error de conexión con el servidor');
        } finally {
            setLoading(false);
        }
    };

    return (
        <div className="container-fluid">
            {/* Header mostly handled by parent, but we can match structure if needed */}
            <div className="row justify-content-center">
                <div className="col-lg-8">
                    <div className="card shadow-sm">
                        <div className="card-header bg-white">
                            <h5 className="card-title mb-0">
                                <User className="me-2" size={20} />
                                {id ? (readOnly ? 'Detalle del Cliente' : 'Editar Cliente') : 'Crear Nuevo Cliente'}
                            </h5>
                        </div>
                        <div className="card-body">
                            <form onSubmit={handleSubmit} id="createClientForm">
                                <div className="row">
                                    <div className="col-md-6">
                                        <div className="form-floating mb-3">
                                            <input
                                                type="text"
                                                className="form-control"
                                                id="nombre"
                                                name="nombre"
                                                value={formData.nombre}
                                                onChange={handleChange}
                                                placeholder="Nombre Completo"
                                                required
                                                readOnly={readOnly || isEditRestricted}
                                            />
                                            <label htmlFor="nombre">
                                                <User className="me-2" size={16} />Nombre Completo *
                                            </label>
                                        </div>
                                    </div>
                                    <div className="col-md-6">
                                        <div className="form-floating mb-3">
                                            <input
                                                type="text"
                                                className="form-control"
                                                id="empresa"
                                                name="empresa"
                                                value={formData.empresa}
                                                onChange={handleChange}
                                                placeholder="Nombre de la Empresa"
                                                readOnly={readOnly}
                                            />
                                            <label htmlFor="empresa">
                                                <Building className="me-2" size={16} />Empresa
                                            </label>
                                        </div>
                                    </div>
                                    <div className="col-md-6">
                                        <div className="form-floating mb-3">
                                            <input
                                                type="text"
                                                className="form-control"
                                                id="rfc"
                                                name="rfc"
                                                value={formData.rfc}
                                                onChange={handleChange}
                                                placeholder="RFC"
                                                readOnly={readOnly}
                                            />
                                            <label htmlFor="rfc">
                                                <Building className="me-2" size={16} />RFC
                                            </label>
                                        </div>
                                    </div>
                                </div>

                                <div className="row">
                                    <div className="col-md-6">
                                        <div className="form-floating mb-3">
                                            <input
                                                type="text"
                                                className="form-control"
                                                id="contacto"
                                                name="contacto"
                                                value={formData.contacto}
                                                onChange={handleChange}
                                                placeholder="Número de Teléfono"
                                                readOnly={readOnly}
                                            />
                                            <label htmlFor="contacto">
                                                <Phone className="me-2" size={16} />Contacto
                                            </label>
                                        </div>
                                    </div>
                                    <div className="col-md-6">
                                        <div className="form-floating mb-3">
                                            <input
                                                type="email"
                                                className="form-control"
                                                id="email"
                                                name="email"
                                                value={formData.email}
                                                onChange={handleChange}
                                                placeholder="Correo Electrónico"
                                                readOnly={readOnly || isEditRestricted}
                                            />
                                            <label htmlFor="email">
                                                <Mail className="me-2" size={16} />Email
                                            </label>
                                        </div>
                                    </div>
                                </div>

                                <div className="row">
                                    <div className="col-md-6">
                                        <div className="form-floating mb-3">
                                            <select
                                                className="form-select"
                                                id="origen"
                                                name="origen"
                                                value={formData.origen}
                                                onChange={handleChange}
                                                disabled={readOnly}
                                            >
                                                <option value="">Seleccionar Origen</option>
                                                <option value="whats app">whats app</option>
                                                <option value="Asignado">Asignado</option>
                                                <option value="E-mail">E-mail</option>
                                                <option value="Llamada oficina">Llamada oficina</option>
                                                <option value="Otro">Otro</option>
                                            </select>
                                            <label htmlFor="origen">
                                                <Globe className="me-2" size={16} />Origen
                                            </label>
                                        </div>
                                    </div>
                                    <div className="col-md-6">
                                        <div className="form-floating mb-3">
                                            <input
                                                type="text"
                                                className="form-control"
                                                id="observaciones"
                                                name="observaciones"
                                                value={formData.observaciones}
                                                onChange={handleChange}
                                                placeholder="Observaciones adicionales"
                                                readOnly={readOnly}
                                            />
                                            <label htmlFor="observaciones">
                                                <MessageSquare className="me-2" size={16} />Observaciones
                                            </label>
                                        </div>
                                    </div>

                                    {id && (
                                        <div className="col-md-6">
                                            <div className="form-floating mb-3">
                                                <select
                                                    className="form-select"
                                                    id="status"
                                                    name="status"
                                                    value={formData.status}
                                                    onChange={handleChange}
                                                    disabled={readOnly}
                                                >
                                                    <option value="active">Activo</option>
                                                    <option value="inactive">Inactivo</option>
                                                </select>
                                                <label htmlFor="status">
                                                    Estado
                                                </label>
                                            </div>
                                        </div>
                                    )}
                                </div>

                                {/* Direcciones de Envío */}
                                <div className="row mb-4">
                                    <div className="col-12">
                                        <h6 className="text-primary border-bottom pb-2">
                                            <MapPin className="me-2" size={16} />Direcciones de Envío
                                        </h6>
                                    </div>
                                    <div className="col-md-6">
                                        <div className="form-floating mb-3">
                                            <textarea
                                                className="form-control"
                                                id="shipping_address_1"
                                                name="shipping_address_1"
                                                placeholder="Dirección de envío 1"
                                                style={{ height: '120px' }}
                                                value={formData.shipping_address_1}
                                                onChange={handleChange}
                                                readOnly={readOnly}
                                            ></textarea>
                                            <label htmlFor="shipping_address_1">
                                                Dirección de Envío 1
                                            </label>
                                        </div>
                                    </div>
                                    <div className="col-md-6">
                                        <div className="form-floating mb-3">
                                            <textarea
                                                className="form-control"
                                                id="shipping_address_2"
                                                name="shipping_address_2"
                                                placeholder="Dirección de envío 2"
                                                style={{ height: '120px' }}
                                                value={formData.shipping_address_2}
                                                onChange={handleChange}
                                                readOnly={readOnly}
                                            ></textarea>
                                            <label htmlFor="shipping_address_2">
                                                Dirección de Envío 2
                                            </label>
                                        </div>
                                    </div>
                                    <div className="col-md-6">
                                        <div className="form-floating mb-3">
                                            <select
                                                className="form-select"
                                                id="preferred_shipping_address"
                                                name="preferred_shipping_address"
                                                value={formData.preferred_shipping_address}
                                                onChange={handleChange}
                                                disabled={readOnly}
                                            >
                                                <option value="1">Dirección 1</option>
                                                <option value="2">Dirección 2</option>
                                            </select>
                                            <label htmlFor="preferred_shipping_address">
                                                Dirección Preferida
                                            </label>
                                            <div className="form-text">
                                                Si se selecciona, la mercancía será enviada a esta dirección.
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                {/* Seller Assignment - Solo para Administradores y Supervisores */}
                                {user && (user.role === 'admin' || user.role === 'supervisor') && (
                                    <div className="row">
                                        <div className="col-md-6">
                                            <div className="form-floating mb-3">
                                                <select
                                                    className="form-select"
                                                    id="assigned_vendedor"
                                                    name="assigned_vendedor"
                                                    value={formData.assigned_vendedor}
                                                    onChange={handleChange}
                                                    disabled={readOnly}
                                                >
                                                    <option value="">Sin asignar (asignar al usuario actual)</option>
                                                    {users.map(user => (
                                                        <option key={user.id} value={user.id}>
                                                            {user.full_name || user.username}
                                                        </option>
                                                    ))}
                                                </select>
                                                <label htmlFor="assigned_vendedor">
                                                    <User className="me-2" size={16} />Asignar a Vendedor
                                                </label>
                                                <div className="form-text">
                                                    Opcional: Selecciona un vendedor específico para este cliente
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                )}

                                {/* Credit Authorization */}
                                <div className="row mb-4">
                                    <div className="col-12">
                                        <h6 className="text-primary border-bottom pb-2">
                                            <i className="fas fa-credit-card me-2"></i>Autorización de Crédito
                                            <small className="text-muted ms-2">(Solo Administradores y Supervisores)</small>
                                        </h6>
                                    </div>
                                    <div className="col-md-6">
                                        <div className="form-check form-switch mb-3 pt-2">
                                            <input
                                                className="form-check-input"
                                                type="checkbox"
                                                id="credit_authorized"
                                                name="credit_authorized"
                                                checked={formData.credit_authorized == 1}
                                                onChange={handleChange}
                                                disabled={readOnly}
                                                value="1"
                                            />
                                            <label className="form-check-label" htmlFor="credit_authorized">
                                                Cliente tiene crédito autorizado
                                            </label>
                                        </div>
                                    </div>
                                    <div className="col-md-6">
                                        <div className="form-floating mb-3">
                                            <input
                                                type="number"
                                                className="form-control"
                                                id="credit_amount"
                                                name="credit_amount"
                                                value={formData.credit_amount}
                                                onChange={handleChange}
                                                placeholder="Monto del crédito"
                                                min="0"
                                                step="0.01"
                                                disabled={readOnly || !formData.credit_authorized}
                                            />
                                            <label htmlFor="credit_amount">
                                                Monto del Crédito Autorizado
                                            </label>
                                            <div className="form-text">
                                                Monto máximo de crédito autorizado para este cliente
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div className="d-flex justify-content-between align-items-center mt-4">
                                    <button
                                        type="button"
                                        onClick={() => navigate('/clients')}
                                        className="btn btn-secondary"
                                    >
                                        <ArrowLeft className="me-2" size={16} />
                                        {readOnly ? 'Volver' : 'Cancelar'}
                                    </button>

                                    {!readOnly && (
                                        <div>
                                            <button
                                                type="reset"
                                                className="btn btn-outline-secondary me-2"
                                                onClick={() => setFormData({
                                                    nombre: '',
                                                    empresa: '',
                                                    rfc: '',
                                                    contacto: '',
                                                    email: '',
                                                    origen: 'whats app',
                                                    observaciones: '',
                                                    shipping_address_1: '',
                                                    shipping_address_2: '',
                                                    preferred_shipping_address: '1',
                                                    status: 'active',
                                                    assigned_vendedor: '',
                                                    credit_authorized: 0,
                                                    credit_amount: ''
                                                })}
                                            >
                                                Restablecer
                                            </button>
                                            <button
                                                type="submit"
                                                disabled={loading}
                                                className="btn btn-primary"
                                            >
                                                <Save className="me-2" size={16} />
                                                {loading ? 'Guardando...' : (id ? 'Actualizar Cliente' : 'Crear Cliente')}
                                            </button>
                                        </div>
                                    )}
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    );
};

export default ClientForm;
