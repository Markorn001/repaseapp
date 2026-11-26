import React, { useState, useEffect } from 'react';
import { useNavigate, useParams } from 'react-router-dom';
import { Building, User, MapPin, Mail, Globe, Save, ArrowLeft, MessageSquare, Phone, Send, Lock, Truck, CreditCard, Users } from 'lucide-react';
import { API_URL } from '../config';
import { useAuth } from '../context/AuthContext';
import { TIPOS_CLIENTE, AREAS_CONTACTO } from '../utils/clientOptions';

const EMPTY_FORM = {
    empresa: '',
    rfc: '',
    tipo_cliente: '',
    origen: 'whats app',
    observaciones: '',
    indicaciones: '',
    metodo_facturacion: '',
    status: 'active',
    // Contacto principal (solo al crear; después se administra en la ficha)
    nombre: '',
    area: '',
    contacto: '',
    email: '',
    // Configuración comercial
    metodo_cotizacion: 'email',
    portal_nombre: '',
    portal_url: '',
    portal_usuario: '',
    portal_password: '',
    credit_authorized: 0,
    credit_amount: '',
    flete_autorizado: 0,
    // Direcciones
    shipping_address_1: '',
    shipping_address_2: '',
    preferred_shipping_address: '1',
    vendedores: [],
};

const ClientForm = () => {
    const navigate = useNavigate();
    const { id } = useParams();
    const { user } = useAuth();
    const [loading, setLoading] = useState(false);
    const [users, setUsers] = useState([]);
    const [hasPortalPassword, setHasPortalPassword] = useState(false);
    const [formData, setFormData] = useState(EMPTY_FORM);

    const isAdmin = user?.role === 'admin';
    const canChooseVendedores = id ? isAdmin : (user && user.role !== 'vendedor');

    useEffect(() => {
        if (canChooseVendedores) fetchUsers();
        if (id) fetchClient();
    }, [id, canChooseVendedores]);

    const fetchUsers = async () => {
        try {
            const response = await fetch(`${API_URL}/get_users`, { credentials: 'include' });
            const data = await response.json();
            setUsers(Array.isArray(data) ? data.filter(u => u.status !== 'inactive') : []);
        } catch (error) {
            console.error('Error fetching users:', error);
        }
    };

    const fetchClient = async () => {
        try {
            setLoading(true);
            const response = await fetch(`${API_URL}/get_client/${id}`, { credentials: 'include' });
            const data = await response.json();

            if (data.error) {
                alert(data.error);
                navigate('/clients');
                return;
            }
            if (!data.can_edit) {
                alert('Solo el vendedor asignado o un administrador pueden editar este cliente.');
                navigate(`/clients/view/${id}`);
                return;
            }

            setHasPortalPassword(!!data.has_portal_password);
            setFormData({
                ...EMPTY_FORM,
                empresa: data.empresa || '',
                rfc: data.rfc || '',
                tipo_cliente: data.tipo_cliente || '',
                origen: data.origen || '',
                observaciones: data.observaciones || '',
                indicaciones: data.indicaciones || '',
                metodo_facturacion: data.metodo_facturacion || '',
                status: data.status || 'active',
                metodo_cotizacion: data.metodo_cotizacion || 'email',
                portal_nombre: data.portal_nombre || '',
                portal_url: data.portal_url || '',
                portal_usuario: data.portal_usuario || '',
                credit_authorized: data.credit_authorized == 1 ? 1 : 0,
                credit_amount: data.credit_amount || '',
                flete_autorizado: data.flete_autorizado == 1 ? 1 : 0,
                shipping_address_1: data.shipping_address_1 || '',
                shipping_address_2: data.shipping_address_2 || '',
                preferred_shipping_address: String(data.preferred_shipping_address || '1'),
                vendedores: (data.vendedores || []).map(v => String(v.id)),
            });
        } catch (error) {
            console.error('Error fetching client:', error);
        } finally {
            setLoading(false);
        }
    };

    const handleChange = (e) => {
        const { name, value, type, checked } = e.target;
        setFormData(prev => ({
            ...prev,
            [name]: type === 'checkbox' ? (checked ? 1 : 0) : value
        }));
    };

    const toggleVendedor = (userId) => {
        setFormData(prev => ({
            ...prev,
            vendedores: prev.vendedores.includes(userId)
                ? prev.vendedores.filter(v => v !== userId)
                : [...prev.vendedores, userId]
        }));
    };

    const handleSubmit = async (e) => {
        e.preventDefault();
        if (id && isAdmin && formData.vendedores.length === 0) {
            alert('Asigna al menos un vendedor.');
            return;
        }
        setLoading(true);

        try {
            const url = id ? `${API_URL}/update_client/${id}` : `${API_URL}/create_client`;
            const response = await fetch(url, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                credentials: 'include',
                body: JSON.stringify(formData)
            });
            const data = await response.json();

            if (data.success) {
                navigate(`/clients/view/${id || data.id}`);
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

    const sectionTitle = (Icon, text, note) => (
        <div className="col-12">
            <h6 className="text-primary border-bottom pb-2 mt-2">
                <Icon className="me-2" size={16} />{text}
                {note && <small className="text-muted ms-2">{note}</small>}
            </h6>
        </div>
    );

    return (
        <div className="container-fluid">
            <div className="row justify-content-center">
                <div className="col-lg-9">
                    <div className="card shadow-sm">
                        <div className="card-header bg-white">
                            <h5 className="card-title mb-0">
                                <Building className="me-2" size={20} />
                                {id ? 'Editar Cliente' : 'Nuevo Cliente'}
                            </h5>
                        </div>
                        <div className="card-body">
                            <form onSubmit={handleSubmit}>
                                {/* Información general */}
                                <div className="row">
                                    {sectionTitle(Building, 'Información general')}
                                    <div className="col-md-6">
                                        <div className="form-floating mb-3">
                                            <input type="text" className="form-control" id="empresa" name="empresa" value={formData.empresa} onChange={handleChange} placeholder="Empresa" required />
                                            <label htmlFor="empresa">Empresa (razón social) *</label>
                                        </div>
                                    </div>
                                    <div className="col-md-3">
                                        <div className="form-floating mb-3">
                                            <input type="text" className="form-control" id="rfc" name="rfc" value={formData.rfc} onChange={handleChange} placeholder="RFC" />
                                            <label htmlFor="rfc">RFC</label>
                                        </div>
                                    </div>
                                    <div className="col-md-3">
                                        <div className="form-floating mb-3">
                                            <select className="form-select" id="tipo_cliente" name="tipo_cliente" value={formData.tipo_cliente} onChange={handleChange}>
                                                <option value="">Seleccionar</option>
                                                {TIPOS_CLIENTE.map(t => <option key={t} value={t}>{t}</option>)}
                                            </select>
                                            <label htmlFor="tipo_cliente">Tipo de cliente</label>
                                        </div>
                                    </div>
                                    <div className="col-md-4">
                                        <div className="form-floating mb-3">
                                            <select className="form-select" id="origen" name="origen" value={formData.origen} onChange={handleChange}>
                                                <option value="">Seleccionar origen</option>
                                                <option value="whats app">whats app</option>
                                                <option value="Asignado">Asignado</option>
                                                <option value="E-mail">E-mail</option>
                                                <option value="Llamada oficina">Llamada oficina</option>
                                                <option value="Referencia">Referencia</option>
                                                <option value="Sitio Web">Sitio Web</option>
                                                <option value="Otro">Otro</option>
                                            </select>
                                            <label htmlFor="origen"><Globe className="me-2" size={16} />Origen del cliente</label>
                                        </div>
                                    </div>
                                    {id && (
                                        <div className="col-md-4">
                                            <div className="form-floating mb-3">
                                                <select className="form-select" id="status" name="status" value={formData.status} onChange={handleChange}>
                                                    <option value="active">Activo</option>
                                                    <option value="inactive">Inactivo</option>
                                                </select>
                                                <label htmlFor="status">Estado</label>
                                            </div>
                                        </div>
                                    )}
                                    <div className={id ? 'col-md-4' : 'col-md-8'}>
                                        <div className="form-floating mb-3">
                                            <input type="text" className="form-control" id="observaciones" name="observaciones" value={formData.observaciones} onChange={handleChange} placeholder="Observaciones" />
                                            <label htmlFor="observaciones"><MessageSquare className="me-2" size={16} />Observaciones internas</label>
                                        </div>
                                    </div>
                                    <div className="col-12">
                                        <div className="form-floating mb-3">
                                            <textarea className="form-control" id="indicaciones" name="indicaciones" style={{ height: '90px' }} value={formData.indicaciones} onChange={handleChange} placeholder="Indicaciones" />
                                            <label htmlFor="indicaciones">Indicaciones de la compañía (una por línea; ej. "Requiere siempre 2 facturas impresas")</label>
                                        </div>
                                    </div>
                                    <div className="col-12">
                                        <div className="form-floating mb-3">
                                            <textarea className="form-control" id="metodo_facturacion" name="metodo_facturacion" style={{ height: '90px' }} value={formData.metodo_facturacion} onChange={handleChange} placeholder="Método de facturación" />
                                            <label htmlFor="metodo_facturacion">Método de facturación (FDP, uso del CFDI, clave SAT especial requerida por el cliente…)</label>
                                        </div>
                                    </div>
                                </div>

                                {/* Contacto principal: solo al crear */}
                                {!id && (
                                    <div className="row">
                                        {sectionTitle(User, 'Contacto principal', '(después puedes agregar más contactos en la ficha)')}
                                        <div className="col-md-6">
                                            <div className="form-floating mb-3">
                                                <input type="text" className="form-control" id="nombre" name="nombre" value={formData.nombre} onChange={handleChange} placeholder="Nombre" required />
                                                <label htmlFor="nombre"><User className="me-2" size={16} />Nombre completo *</label>
                                            </div>
                                        </div>
                                        <div className="col-md-6">
                                            <div className="form-floating mb-3">
                                                <select className="form-select" id="area" name="area" value={formData.area} onChange={handleChange}>
                                                    <option value="">Sin especificar</option>
                                                    {AREAS_CONTACTO.map(a => <option key={a} value={a}>{a}</option>)}
                                                </select>
                                                <label htmlFor="area">Área</label>
                                            </div>
                                        </div>
                                        <div className="col-md-6">
                                            <div className="form-floating mb-3">
                                                <input type="text" className="form-control" id="contacto" name="contacto" value={formData.contacto} onChange={handleChange} placeholder="Teléfono" />
                                                <label htmlFor="contacto"><Phone className="me-2" size={16} />Teléfono</label>
                                            </div>
                                        </div>
                                        <div className="col-md-6">
                                            <div className="form-floating mb-3">
                                                <input type="email" className="form-control" id="email" name="email" value={formData.email} onChange={handleChange} placeholder="Email" />
                                                <label htmlFor="email"><Mail className="me-2" size={16} />Email</label>
                                            </div>
                                        </div>
                                    </div>
                                )}

                                {/* Configuración comercial */}
                                <div className="row">
                                    {sectionTitle(Send, 'Método de cotización')}
                                    <div className="col-12 mb-3">
                                        <div className="btn-group" role="group">
                                            <input type="radio" className="btn-check" name="metodo_cotizacion" id="metodo_email" value="email" checked={formData.metodo_cotizacion === 'email'} onChange={handleChange} />
                                            <label className="btn btn-outline-dark" htmlFor="metodo_email"><Mail size={16} className="me-2" />Opción 1: E-mail</label>
                                            <input type="radio" className="btn-check" name="metodo_cotizacion" id="metodo_portal" value="portal" checked={formData.metodo_cotizacion === 'portal'} onChange={handleChange} />
                                            <label className="btn btn-outline-dark" htmlFor="metodo_portal"><Globe size={16} className="me-2" />Opción 2: Portal del cliente</label>
                                        </div>
                                    </div>
                                    {formData.metodo_cotizacion === 'portal' && (
                                        <>
                                            <div className="col-md-6">
                                                <div className="form-floating mb-3">
                                                    <input type="text" className="form-control" id="portal_nombre" name="portal_nombre" value={formData.portal_nombre} onChange={handleChange} placeholder="Portal" />
                                                    <label htmlFor="portal_nombre">Nombre del portal</label>
                                                </div>
                                            </div>
                                            <div className="col-md-6">
                                                <div className="form-floating mb-3">
                                                    <input type="text" className="form-control" id="portal_url" name="portal_url" value={formData.portal_url} onChange={handleChange} placeholder="URL" />
                                                    <label htmlFor="portal_url">URL</label>
                                                </div>
                                            </div>
                                            <div className="col-md-6">
                                                <div className="form-floating mb-3">
                                                    <input type="text" className="form-control" id="portal_usuario" name="portal_usuario" value={formData.portal_usuario} onChange={handleChange} placeholder="Usuario" autoComplete="off" />
                                                    <label htmlFor="portal_usuario">Usuario</label>
                                                </div>
                                            </div>
                                            <div className="col-md-6">
                                                <div className="form-floating mb-1">
                                                    <input type="password" className="form-control" id="portal_password" name="portal_password" value={formData.portal_password} onChange={handleChange} placeholder="Contraseña" autoComplete="new-password" />
                                                    <label htmlFor="portal_password"><Lock className="me-2" size={16} />Contraseña</label>
                                                </div>
                                                <div className="form-text mb-3">
                                                    {hasPortalPassword ? 'Ya hay una contraseña guardada; escribe una nueva solo si quieres cambiarla.' : 'Se guarda cifrada y solo la ven los vendedores asignados y el administrador.'}
                                                </div>
                                            </div>
                                        </>
                                    )}
                                </div>

                                {/* Crédito y flete: solo admin */}
                                <div className="row">
                                    {sectionTitle(CreditCard, 'Crédito y flete', isAdmin ? null : '(solo el administrador puede modificarlos)')}
                                    <div className="col-md-4">
                                        <div className="form-check form-switch mb-3 pt-2">
                                            <input className="form-check-input" type="checkbox" id="credit_authorized" name="credit_authorized" checked={formData.credit_authorized == 1} onChange={handleChange} disabled={!isAdmin} />
                                            <label className="form-check-label" htmlFor="credit_authorized">Crédito autorizado</label>
                                        </div>
                                    </div>
                                    <div className="col-md-4">
                                        <div className="form-floating mb-3">
                                            <input type="number" className="form-control" id="credit_amount" name="credit_amount" value={formData.credit_amount} onChange={handleChange} placeholder="Monto" min="0" step="0.01" disabled={!isAdmin || !formData.credit_authorized} />
                                            <label htmlFor="credit_amount">Línea de crédito autorizada</label>
                                        </div>
                                    </div>
                                    <div className="col-md-4">
                                        <div className="form-check form-switch mb-3 pt-2">
                                            <input className="form-check-input" type="checkbox" id="flete_autorizado" name="flete_autorizado" checked={formData.flete_autorizado == 1} onChange={handleChange} disabled={!isAdmin} />
                                            <label className="form-check-label" htmlFor="flete_autorizado"><Truck size={16} className="me-1" />Flete autorizado (flete gratis)</label>
                                        </div>
                                    </div>
                                </div>

                                {/* Direcciones */}
                                <div className="row">
                                    {sectionTitle(MapPin, 'Direcciones de envío')}
                                    <div className="col-md-6">
                                        <div className="form-floating mb-3">
                                            <textarea className="form-control" id="shipping_address_1" name="shipping_address_1" placeholder="Dirección 1" style={{ height: '110px' }} value={formData.shipping_address_1} onChange={handleChange} />
                                            <label htmlFor="shipping_address_1">Dirección de envío 1</label>
                                        </div>
                                    </div>
                                    <div className="col-md-6">
                                        <div className="form-floating mb-3">
                                            <textarea className="form-control" id="shipping_address_2" name="shipping_address_2" placeholder="Dirección 2" style={{ height: '110px' }} value={formData.shipping_address_2} onChange={handleChange} />
                                            <label htmlFor="shipping_address_2">Dirección de envío 2</label>
                                        </div>
                                    </div>
                                    <div className="col-md-6">
                                        <div className="form-floating mb-3">
                                            <select className="form-select" id="preferred_shipping_address" name="preferred_shipping_address" value={formData.preferred_shipping_address} onChange={handleChange}>
                                                <option value="1">Dirección 1</option>
                                                <option value="2">Dirección 2</option>
                                            </select>
                                            <label htmlFor="preferred_shipping_address">Dirección de entrega principal</label>
                                        </div>
                                    </div>
                                </div>

                                {/* Vendedores asignados */}
                                {canChooseVendedores && (
                                    <div className="row">
                                        {sectionTitle(Users, 'Vendedores asignados', '(pueden ver y editar este cliente)')}
                                        <div className="col-12 mb-3 d-flex flex-wrap gap-2">
                                            {users.map(u => {
                                                const uid = String(u.id);
                                                const checked = formData.vendedores.includes(uid);
                                                return (
                                                    <React.Fragment key={u.id}>
                                                        <input type="checkbox" className="btn-check" id={`vend_${uid}`} checked={checked} onChange={() => toggleVendedor(uid)} />
                                                        <label className={`btn btn-sm ${checked ? 'btn-dark' : 'btn-outline-secondary'}`} htmlFor={`vend_${uid}`}>
                                                            {u.full_name || u.username}
                                                        </label>
                                                    </React.Fragment>
                                                );
                                            })}
                                            {!id && formData.vendedores.length === 0 && (
                                                <div className="form-text w-100">Si no eliges ninguno, el cliente queda asignado a ti.</div>
                                            )}
                                        </div>
                                    </div>
                                )}

                                <div className="d-flex justify-content-between align-items-center mt-4">
                                    <button type="button" onClick={() => navigate(id ? `/clients/view/${id}` : '/clients')} className="btn btn-secondary">
                                        <ArrowLeft className="me-2" size={16} />Cancelar
                                    </button>
                                    <button type="submit" disabled={loading} className="btn btn-primary">
                                        <Save className="me-2" size={16} />
                                        {loading ? 'Guardando...' : (id ? 'Guardar cambios' : 'Crear cliente')}
                                    </button>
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
