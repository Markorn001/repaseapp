import React, { useCallback, useEffect, useMemo, useState } from 'react';
import { useNavigate, useParams } from 'react-router-dom';
import {
    ClipboardList, Building2, Plus, Pencil, Info, Settings2, Users, Truck, MapPin, Phone, Mail, ExternalLink,
    Eye, EyeOff, Lock, AlertTriangle, Search, Trash2, Package, CheckCircle2, Tag, Clock, UploadCloud, Merge, ArrowLeft, X
} from 'lucide-react';
import ReactPaginate from 'react-paginate';
import { API_URL } from '../config';
import { useAuth } from '../context/AuthContext';
import { AREAS_CONTACTO, TIPOS_EQUIPO } from '../utils/clientOptions';
import './ClientProfile.css';

const TABS = [
    { key: 'resumen', label: 'Resumen' },
    { key: 'contactos', label: 'Contactos' },
    { key: 'equipos', label: 'Equipos' },
    { key: 'direcciones', label: 'Direcciones' },
    { key: 'historial', label: 'Historial' },
];

const money = (n) => `$${parseFloat(n || 0).toLocaleString('es-MX', { minimumFractionDigits: 2, maximumFractionDigits: 2 })}`;
const qty = (n) => parseFloat(n || 0).toLocaleString('es-MX', { maximumFractionDigits: 2 });
const fmtDate = (d) => {
    if (!d) return '-';
    const [y, m, day] = d.slice(0, 10).split('-');
    return `${day}/${m}/${y}`;
};
const initials = (name) => (name || '?').split(/\s+/).filter(Boolean).slice(0, 2).map(w => w[0].toUpperCase()).join('');
const equiposLabel = (n) => `${n} ${n === 1 ? 'equipo' : 'equipos'}`;
const portalHref = (url) => (/^https?:\/\//i.test(url) ? url : `https://${url}`);

const SectionTitle = ({ icon, children, right }) => (
    <div className="d-flex justify-content-between align-items-center mb-3">
        <h6 className="cp-section-title"><span className="cp-ico">{React.createElement(icon, { size: 16 })}</span>{children}</h6>
        {right}
    </div>
);

const Modal = ({ title, onClose, children, footer, size = '' }) => (
    <div className="modal fade show d-block" style={{ backgroundColor: 'rgba(0,0,0,0.5)' }} tabIndex="-1">
        <div className={`modal-dialog modal-dialog-centered ${size}`}>
            <div className="modal-content">
                <div className="modal-header">
                    <h5 className="modal-title">{title}</h5>
                    <button type="button" className="btn-close" onClick={onClose}></button>
                </div>
                <div className="modal-body">{children}</div>
                {footer && <div className="modal-footer">{footer}</div>}
            </div>
        </div>
    </div>
);

const EquipmentPhoto = ({ item, small }) => (
    item.foto_url
        ? <img src={item.foto_url} alt={`${item.marca} ${item.modelo}`} className={small ? 'cp-eq-photo-sm' : 'cp-eq-photo'} />
        : <div className={`${small ? 'cp-eq-photo-sm' : 'cp-eq-photo'} cp-eq-placeholder`}><Truck size={small ? 22 : 36} /></div>
);

// ======================================================================
// Resumen
// ======================================================================
const ResumenTab = ({ client, equipment, onTab, onAddContact }) => {
    const [password, setPassword] = useState(null);
    const [showPassword, setShowPassword] = useState(false);

    const revealPassword = async () => {
        if (showPassword) { setShowPassword(false); return; }
        if (password === null) {
            const res = await fetch(`${API_URL}/get_client_portal_password/${client.id}`, { credentials: 'include' });
            const data = await res.json();
            if (!data.success) { alert(data.message || 'Sin permiso'); return; }
            setPassword(data.password);
        }
        setShowPassword(true);
    };

    const indicaciones = (client.indicaciones || '').split('\n').map(s => s.trim()).filter(Boolean);
    const isPortal = client.metodo_cotizacion === 'portal';
    const mainAddress = client.preferred_shipping_address == 2 ? client.shipping_address_2 : client.shipping_address_1;
    const creditOn = client.credit_authorized == 1;
    const fleteOn = client.flete_autorizado == 1;

    return (
        <>
            <div className="row g-3">
                <div className="col-lg-5">
                    <div className="card shadow-sm h-100"><div className="card-body">
                        <SectionTitle icon={Info}>Información general</SectionTitle>
                        <div className="cp-info-row"><span className="cp-label">Razón social</span><span>{client.empresa || '-'}</span></div>
                        <div className="cp-info-row"><span className="cp-label">RFC</span><span>{client.rfc || '-'}</span></div>
                        <div className="cp-info-row"><span className="cp-label">Vendedor asignado</span>
                            <span>{client.vendedores.length ? client.vendedores.map(v => v.full_name || v.username).join(', ') : '-'}</span></div>
                        <div className="cp-info-row"><span className="cp-label">Tipo de cliente</span><span>{client.tipo_cliente || '-'}</span></div>
                        <div className="cp-info-row"><span className="cp-label">Origen del cliente</span><span>{client.origen || '-'}</span></div>
                        <div className="cp-info-row"><span className="cp-label">Método de facturación</span>
                            <span style={{ whiteSpace: 'pre-line' }}>{client.metodo_facturacion || '-'}</span></div>
                        {indicaciones.length > 0 && (
                            <div className="cp-note mt-3">
                                <div className="fw-semibold mb-1" style={{ color: '#b8860b' }}>Indicaciones de la compañía</div>
                                <ul className="mb-0 ps-3">{indicaciones.map((t, i) => <li key={i}>{t}</li>)}</ul>
                            </div>
                        )}
                    </div></div>
                </div>

                <div className="col-lg-7">
                    <div className="card shadow-sm h-100"><div className="card-body">
                        <SectionTitle icon={Settings2}>Configuración comercial</SectionTitle>
                        <div className="row g-3">
                            <div className="col-md-6 border-end">
                                <div className="d-flex align-items-center gap-2 mb-2"><span className="cp-step">A</span><span className="fw-semibold">Método de cotización</span></div>
                                <div className="small text-muted mb-2">Método seleccionado{' '}
                                    <span className="badge bg-warning-subtle text-warning-emphasis">{isPortal ? 'Portal del cliente' : 'E-mail'}</span>
                                </div>
                                {isPortal ? (
                                    <>
                                        <div className="small mb-1"><span className="text-muted">Portal:</span> {client.portal_nombre || '-'}</div>
                                        <div className="small mb-1 text-break"><span className="text-muted">URL:</span> {client.portal_url || '-'}</div>
                                        <div className="small mb-1"><span className="text-muted">Usuario:</span> {client.portal_usuario || '-'}</div>
                                        <div className="small mb-2 d-flex align-items-center gap-2">
                                            <span className="text-muted">Contraseña:</span>
                                            {client.has_portal_password ? (
                                                <>
                                                    <span className="font-monospace">{showPassword ? password : '••••••••••'}</span>
                                                    {client.can_edit && (
                                                        <button className="btn btn-link btn-sm p-0" onClick={revealPassword} title={showPassword ? 'Ocultar' : 'Mostrar'}>
                                                            {showPassword ? <EyeOff size={16} /> : <Eye size={16} />}
                                                        </button>
                                                    )}
                                                    <span className="text-muted d-inline-flex align-items-center gap-1"><Lock size={12} />Protegida</span>
                                                </>
                                            ) : <span>-</span>}
                                        </div>
                                        <div className="d-flex gap-2 flex-wrap">
                                            {client.portal_url && (
                                                <a className="btn btn-primary btn-sm" href={portalHref(client.portal_url)} target="_blank" rel="noopener noreferrer">
                                                    <ExternalLink size={14} className="me-1" />Abrir portal
                                                </a>
                                            )}
                                        </div>
                                        <div className="small text-muted mt-2 d-flex align-items-center gap-1"><Lock size={12} />Visible solo para usuarios autorizados</div>
                                    </>
                                ) : (
                                    <div className="small">Las cotizaciones se envían por correo{client.email ? <> a <strong>{client.email}</strong></> : ''}.</div>
                                )}
                            </div>
                            <div className="col-md-6">
                                <div className="d-flex align-items-center gap-2 mb-2"><span className="cp-step">B</span><span className="fw-semibold">Crédito y flete</span></div>
                                <span className={`badge ${creditOn ? 'bg-success-subtle text-success-emphasis' : 'bg-secondary-subtle text-secondary-emphasis'} mb-2`}>
                                    {creditOn ? 'Crédito activo' : 'Sin crédito'}
                                </span>
                                {creditOn && (
                                    <div className="small d-flex justify-content-between mb-2"><span className="text-muted">Línea autorizada:</span><strong>{money(client.credit_amount)}</strong></div>
                                )}
                                <div className="small d-flex justify-content-between align-items-center mb-2">
                                    <span className="text-muted">Flete autorizado:</span>
                                    <span className={`badge ${fleteOn ? 'bg-success' : 'bg-secondary'}`}>{fleteOn ? 'Sí – flete gratis' : 'No'}</span>
                                </div>
                                {creditOn && (
                                    <div className="small p-2 rounded d-flex gap-2" style={{ background: '#fff8e6', color: '#8a6100' }}>
                                        <AlertTriangle size={16} className="flex-shrink-0" />Pedidos mayores a la línea requieren anticipo
                                    </div>
                                )}
                            </div>
                        </div>
                    </div></div>
                </div>

                <div className="col-lg-6">
                    <div className="card shadow-sm h-100"><div className="card-body">
                        <SectionTitle icon={Users} right={client.can_edit && (
                            <button className="btn btn-outline-primary btn-sm" onClick={onAddContact}><Plus size={14} className="me-1" />Agregar contacto</button>
                        )}>Contactos</SectionTitle>
                        {client.contacts.slice(0, 3).map(c => (
                            <div key={c.id} className="d-flex align-items-center gap-2 py-2 border-bottom flex-wrap">
                                <span className="cp-avatar">{initials(c.nombre)}</span>
                                <span className="fw-semibold">{c.nombre}</span>
                                {c.area && <span className="badge bg-warning-subtle text-warning-emphasis">{c.area}</span>}
                                {c.is_primary == 1 && <span className="badge bg-success-subtle text-success-emphasis">Contacto principal</span>}
                                <span className="ms-auto small text-muted d-flex gap-3 flex-wrap">
                                    {c.telefono && <span><Phone size={12} className="me-1" />{c.telefono}</span>}
                                    {c.email && <span><Mail size={12} className="me-1" />{c.email}</span>}
                                </span>
                            </div>
                        ))}
                        {client.contacts.length > 3 && (
                            <button className="btn btn-link btn-sm px-0 mt-2" onClick={() => onTab('contactos')}>Ver los {client.contacts.length} contactos</button>
                        )}
                    </div></div>
                </div>

                <div className="col-lg-6">
                    <div className="card shadow-sm h-100"><div className="card-body">
                        <SectionTitle icon={Truck} right={<span className="badge bg-light text-dark border">{equiposLabel(equipment.length)}</span>}>Equipos registrados</SectionTitle>
                        {equipment.length === 0 && <div className="text-muted small">Sin equipos registrados.</div>}
                        {equipment.slice(0, 2).map(e => (
                            <div key={e.id} className="d-flex align-items-center gap-3 py-2">
                                <EquipmentPhoto item={e} small />
                                <div>
                                    <div className="fw-semibold">{e.marca} {e.modelo}</div>
                                    <div className="small text-muted">Serie {e.numero_serie}{e.anio ? ` · ${e.anio}` : ''}</div>
                                </div>
                            </div>
                        ))}
                        <div className="text-end"><button className="btn btn-outline-primary btn-sm" onClick={() => onTab('equipos')}>Ver equipos</button></div>
                    </div></div>
                </div>

                <div className="col-12">
                    <div className="card shadow-sm"><div className="card-body">
                        <SectionTitle icon={MapPin} right={<button className="btn btn-outline-primary btn-sm" onClick={() => onTab('direcciones')}>Ver direcciones</button>}>
                            Dirección de entrega principal
                        </SectionTitle>
                        <div className="small" style={{ whiteSpace: 'pre-line' }}>{mainAddress || <span className="text-muted">Sin dirección registrada.</span>}</div>
                    </div></div>
                </div>
            </div>
        </>
    );
};

// ======================================================================
// Contactos
// ======================================================================
const EMPTY_CONTACT = { id: null, nombre: '', area: '', telefono: '', email: '', is_primary: 0 };

const ContactModal = ({ clientId, contact, onClose, onSaved }) => {
    const [form, setForm] = useState(contact || EMPTY_CONTACT);
    const [saving, setSaving] = useState(false);
    const set = (k, v) => setForm(prev => ({ ...prev, [k]: v }));

    const save = async (e) => {
        e.preventDefault();
        setSaving(true);
        try {
            const res = await fetch(`${API_URL}/save_client_contact/${clientId}`, {
                method: 'POST', credentials: 'include', headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(form)
            });
            const data = await res.json();
            if (data.success) onSaved(data.contacts);
            else alert(data.message);
        } catch {
            alert('Error de conexión');
        } finally {
            setSaving(false);
        }
    };

    return (
        <Modal title={form.id ? 'Editar contacto' : 'Agregar contacto'} onClose={onClose}>
            <form onSubmit={save}>
                <div className="mb-3">
                    <label className="form-label">Nombre *</label>
                    <input className="form-control" value={form.nombre} onChange={e => set('nombre', e.target.value)} required autoFocus />
                </div>
                <div className="mb-3">
                    <label className="form-label">Área</label>
                    <select className="form-select" value={form.area || ''} onChange={e => set('area', e.target.value)}>
                        <option value="">Sin especificar</option>
                        {AREAS_CONTACTO.map(a => <option key={a} value={a}>{a}</option>)}
                    </select>
                </div>
                <div className="row">
                    <div className="col-md-6 mb-3">
                        <label className="form-label">Teléfono</label>
                        <input className="form-control" value={form.telefono || ''} onChange={e => set('telefono', e.target.value)} />
                    </div>
                    <div className="col-md-6 mb-3">
                        <label className="form-label">Email</label>
                        <input type="email" className="form-control" value={form.email || ''} onChange={e => set('email', e.target.value)} />
                    </div>
                </div>
                <div className="form-check mb-3">
                    <input className="form-check-input" type="checkbox" id="is_primary" checked={form.is_primary == 1} onChange={e => set('is_primary', e.target.checked ? 1 : 0)} />
                    <label className="form-check-label" htmlFor="is_primary">Contacto principal (aparece en cotizaciones y pases de salida)</label>
                </div>
                <div className="d-flex justify-content-end gap-2">
                    <button type="button" className="btn btn-secondary" onClick={onClose}>Cancelar</button>
                    <button type="submit" className="btn btn-primary" disabled={saving}>{saving ? 'Guardando...' : 'Guardar'}</button>
                </div>
            </form>
        </Modal>
    );
};

const ContactosTab = ({ client, onEdit, onContactsChange }) => {
    const remove = async (c) => {
        if (!window.confirm(`¿Eliminar el contacto ${c.nombre}?`)) return;
        const res = await fetch(`${API_URL}/delete_client_contact/${client.id}/${c.id}`, { method: 'POST', credentials: 'include' });
        const data = await res.json();
        if (data.success) onContactsChange(data.contacts);
        else alert(data.message);
    };

    return (
        <div className="card shadow-sm"><div className="card-body">
            <SectionTitle icon={Users} right={client.can_edit && (
                <button className="btn btn-primary btn-sm" onClick={() => onEdit(null)}><Plus size={14} className="me-1" />Agregar contacto</button>
            )}>Contactos de {client.empresa}</SectionTitle>
            <div className="table-responsive">
                <table className="table align-middle mb-0">
                    <thead className="table-light"><tr><th>Nombre</th><th>Área</th><th>Teléfono</th><th>Email</th><th></th></tr></thead>
                    <tbody>
                        {client.contacts.map(c => (
                            <tr key={c.id}>
                                <td>
                                    <div className="d-flex align-items-center gap-2">
                                        <span className="cp-avatar">{initials(c.nombre)}</span>
                                        <span className="fw-semibold">{c.nombre}</span>
                                        {c.is_primary == 1 && <span className="badge bg-success-subtle text-success-emphasis">Principal</span>}
                                    </div>
                                </td>
                                <td>{c.area || '-'}</td>
                                <td>{c.telefono || '-'}</td>
                                <td>{c.email || '-'}</td>
                                <td className="text-end text-nowrap">
                                    {client.can_edit && (
                                        <>
                                            <button className="btn btn-outline-warning btn-sm me-1" title="Editar" onClick={() => onEdit(c)}><Pencil size={14} /></button>
                                            <button className="btn btn-outline-danger btn-sm" title="Eliminar" onClick={() => remove(c)} disabled={client.contacts.length <= 1}><Trash2 size={14} /></button>
                                        </>
                                    )}
                                </td>
                            </tr>
                        ))}
                    </tbody>
                </table>
            </div>
        </div></div>
    );
};

// ======================================================================
// Equipos
// ======================================================================
const EMPTY_EQUIPMENT = { id: null, tipo_equipo: '', marca: '', modelo: '', numero_serie: '', anio: '', capacidad: '', ubicacion: '', notas: '' };

const EquiposTab = ({ client, equipment, onChange }) => {
    const [search, setSearch] = useState('');
    const [tipo, setTipo] = useState('');
    const [form, setForm] = useState(null);
    const [file, setFile] = useState(null);
    const [saving, setSaving] = useState(false);
    const set = (k, v) => setForm(prev => ({ ...prev, [k]: v }));

    const tipos = useMemo(() => [...new Set([...TIPOS_EQUIPO, ...equipment.map(e => e.tipo_equipo)])], [equipment]);
    const filtered = equipment.filter(e => {
        const q = search.toLowerCase();
        const matches = !q || [e.marca, e.modelo, e.numero_serie].some(v => (v || '').toLowerCase().includes(q));
        return matches && (!tipo || e.tipo_equipo === tipo);
    });

    const openForm = (item) => {
        setFile(null);
        setForm(item ? { ...EMPTY_EQUIPMENT, ...item, anio: item.anio || '' } : { ...EMPTY_EQUIPMENT });
    };

    const save = async (e) => {
        e.preventDefault();
        if (file && file.size > 5 * 1024 * 1024) { alert('La fotografía no debe pasar de 5 MB'); return; }
        setSaving(true);
        const body = new FormData();
        Object.keys(EMPTY_EQUIPMENT).forEach(k => body.append(k, form[k] ?? ''));
        if (file) body.append('foto', file);
        try {
            const res = await fetch(`${API_URL}/save_client_equipment/${client.id}`, { method: 'POST', credentials: 'include', body });
            const data = await res.json();
            if (!data.success) { alert(data.message); return; }
            onChange(form.id ? equipment.map(x => (x.id === data.item.id ? data.item : x)) : [data.item, ...equipment]);
            setForm(null);
        } catch {
            alert('Error de conexión');
        } finally {
            setSaving(false);
        }
    };

    const remove = async (item) => {
        if (!window.confirm(`¿Eliminar el equipo ${item.marca} ${item.modelo} (serie ${item.numero_serie})?`)) return;
        const res = await fetch(`${API_URL}/delete_client_equipment/${client.id}/${item.id}`, { method: 'POST', credentials: 'include' });
        const data = await res.json();
        if (data.success) onChange(equipment.filter(x => x.id !== item.id));
        else alert(data.message);
    };

    return (
        <div className="row g-3">
            <div className={form ? 'col-lg-7' : 'col-12'}>
                <div className="card shadow-sm h-100"><div className="card-body">
                    <SectionTitle icon={Truck} right={client.can_edit && (
                        <button className="btn btn-primary btn-sm" onClick={() => openForm(null)}><Plus size={14} className="me-1" />Agregar equipo</button>
                    )}>Equipos registrados <span className="badge bg-light text-dark border ms-1">{equiposLabel(equipment.length)}</span></SectionTitle>

                    <div className="d-flex gap-2 mb-3 flex-wrap">
                        <div className="input-group" style={{ maxWidth: 360 }}>
                            <span className="input-group-text bg-white"><Search size={16} /></span>
                            <input className="form-control" placeholder="Buscar marca, modelo o número de serie" value={search} onChange={e => setSearch(e.target.value)} />
                        </div>
                        <select className="form-select" style={{ maxWidth: 220 }} value={tipo} onChange={e => setTipo(e.target.value)}>
                            <option value="">Tipo de equipo: Todos</option>
                            {tipos.map(t => <option key={t} value={t}>{t}</option>)}
                        </select>
                    </div>

                    {filtered.length === 0 && <div className="text-muted text-center py-4">No hay equipos{equipment.length ? ' con ese filtro' : ' registrados'}.</div>}
                    {filtered.map(e => (
                        <div key={e.id} className="border rounded p-3 mb-2 d-flex gap-3 align-items-center flex-wrap">
                            <EquipmentPhoto item={e} />
                            <div className="flex-grow-1" style={{ minWidth: 0, flexBasis: 200 }}>
                                <div className="fw-semibold fs-6">{e.marca} {e.modelo}</div>
                                <div className="text-muted small mb-1">{e.tipo_equipo}</div>
                                <div className="small">
                                    Serie: {e.numero_serie}
                                    {e.anio && <> <span className="text-muted mx-1">|</span> Año: {e.anio}</>}
                                    {e.capacidad && <> <span className="text-muted mx-1">|</span> Capacidad: {e.capacidad}</>}
                                </div>
                                {e.ubicacion && <span className="badge bg-light text-dark border mt-2"><MapPin size={12} className="me-1" />{e.ubicacion}</span>}
                                {e.notas && <div className="small text-muted mt-1">{e.notas}</div>}
                            </div>
                            {client.can_edit && (
                                <div className="d-flex flex-column gap-2 ms-auto">
                                    <button className="btn btn-outline-warning btn-sm" onClick={() => openForm(e)}><Pencil size={14} className="me-1" />Ver / Editar</button>
                                    <button className="btn btn-outline-danger btn-sm" onClick={() => remove(e)}><Trash2 size={14} className="me-1" />Eliminar</button>
                                </div>
                            )}
                        </div>
                    ))}
                </div></div>
            </div>

            {form && (
                <div className="col-lg-5">
                    <div className="card shadow-sm"><div className="card-body">
                        <div className="d-flex justify-content-between align-items-center mb-3">
                            <h6 className="cp-section-title mb-0"><span className="cp-ico"><Settings2 size={16} /></span>{form.id ? 'Editar equipo' : 'Agregar equipo'}</h6>
                            <button className="btn btn-sm btn-light" onClick={() => setForm(null)}><X size={16} /></button>
                        </div>
                        <form onSubmit={save}>
                            <div className="mb-2">
                                <label className="form-label small mb-1">Tipo de equipo <span className="text-danger">*</span></label>
                                <select className="form-select" value={form.tipo_equipo} onChange={e => set('tipo_equipo', e.target.value)} required>
                                    <option value="">Seleccionar</option>
                                    {tipos.map(t => <option key={t} value={t}>{t}</option>)}
                                </select>
                            </div>
                            <div className="row g-2 mb-2">
                                <div className="col-6"><label className="form-label small mb-1">Marca <span className="text-danger">*</span></label>
                                    <input className="form-control" value={form.marca} onChange={e => set('marca', e.target.value)} required /></div>
                                <div className="col-6"><label className="form-label small mb-1">Modelo <span className="text-danger">*</span></label>
                                    <input className="form-control" value={form.modelo} onChange={e => set('modelo', e.target.value)} required /></div>
                                <div className="col-6"><label className="form-label small mb-1">Número de serie <span className="text-danger">*</span></label>
                                    <input className="form-control" value={form.numero_serie} onChange={e => set('numero_serie', e.target.value)} required /></div>
                                <div className="col-6"><label className="form-label small mb-1">Año</label>
                                    <input type="number" className="form-control" min="1950" max="2100" value={form.anio} onChange={e => set('anio', e.target.value)} /></div>
                            </div>
                            <div className="mb-2"><label className="form-label small mb-1">Capacidad</label>
                                <input className="form-control" placeholder="45 t" value={form.capacidad || ''} onChange={e => set('capacidad', e.target.value)} /></div>
                            <div className="mb-2"><label className="form-label small mb-1">Ubicación del equipo</label>
                                <input className="form-control" value={form.ubicacion || ''} onChange={e => set('ubicacion', e.target.value)} /></div>
                            <div className="mb-2"><label className="form-label small mb-1">Notas del equipo</label>
                                <textarea className="form-control" rows="2" placeholder="Información adicional, configuración o características importantes" value={form.notas || ''} onChange={e => set('notas', e.target.value)} /></div>
                            <label className="border rounded p-3 mb-3 d-flex align-items-center justify-content-center gap-2 cp-clickable" style={{ borderStyle: 'dashed', background: '#fafbfc' }}>
                                <UploadCloud size={22} />
                                <span className="small">
                                    <strong>{file ? file.name : (form.foto_url ? 'Cambiar fotografía' : 'Agregar fotografía')}</strong><br />
                                    <span className="text-muted">JPG, PNG (máx. 5 MB)</span>
                                </span>
                                <input type="file" accept="image/png,image/jpeg" hidden onChange={e => setFile(e.target.files[0] || null)} />
                            </label>
                            <div className="d-flex justify-content-between align-items-center">
                                <small className="text-muted"><span className="text-danger">*</span> Campos obligatorios</small>
                                <div className="d-flex gap-2">
                                    <button type="button" className="btn btn-outline-secondary" onClick={() => setForm(null)}>Cancelar</button>
                                    <button type="submit" className="btn btn-primary" disabled={saving}>{saving ? 'Guardando...' : 'Guardar equipo'}</button>
                                </div>
                            </div>
                        </form>
                    </div></div>
                </div>
            )}
        </div>
    );
};

// ======================================================================
// Direcciones
// ======================================================================
const DireccionesTab = ({ client, onEdit }) => (
    <div className="row g-3">
        {[1, 2].map(n => {
            const address = client[`shipping_address_${n}`];
            const isMain = String(client.preferred_shipping_address || '1') === String(n);
            return (
                <div className="col-md-6" key={n}>
                    <div className={`card shadow-sm h-100 ${isMain ? 'border-warning' : ''}`}><div className="card-body">
                        <SectionTitle icon={MapPin} right={isMain && <span className="badge bg-warning text-dark">Entrega principal</span>}>Dirección {n}</SectionTitle>
                        <div className="small" style={{ whiteSpace: 'pre-line' }}>{address || <span className="text-muted">Sin dirección registrada.</span>}</div>
                    </div></div>
                </div>
            );
        })}
        {client.can_edit && (
            <div className="col-12 text-end"><button className="btn btn-outline-primary btn-sm" onClick={onEdit}><Pencil size={14} className="me-1" />Editar direcciones</button></div>
        )}
    </div>
);

// ======================================================================
// Historial
// ======================================================================
const STATUS_LABEL = { sent: 'Cotización emitida', approved: 'Cotización aprobada' };

const HistorialTab = ({ client, equipment }) => {
    const navigate = useNavigate();
    const [data, setData] = useState({ parts: [], brands: [], stats: {} });
    const [loading, setLoading] = useState(true);
    const [filters, setFilters] = useState({ search: '', status: '', brand: '', equipment_id: '' });
    const [applied, setApplied] = useState(filters);
    const [page, setPage] = useState(0);
    const [perPage, setPerPage] = useState(10);

    useEffect(() => {
        const params = new URLSearchParams(Object.entries(applied).filter(([, v]) => v));
        fetch(`${API_URL}/get_client_history/${client.id}?${params}`, { credentials: 'include' })
            .then(r => r.json())
            .then(d => { setData(d); setPage(0); })
            .catch(() => setData({ parts: [], brands: [], stats: {} }))
            .finally(() => setLoading(false));
    }, [client.id, applied]);

    const set = (k, v) => setFilters(prev => ({ ...prev, [k]: v }));
    const maxBrand = Math.max(1, ...data.brands.map(b => parseInt(b.veces_cotizada, 10)));
    const rows = data.parts.slice(page * perPage, (page + 1) * perPage);

    return (
        <div className="row g-3">
            <div className="col-xl-8">
                <div className="row g-3 mb-3">
                    <div className="col-md-4"><div className="card shadow-sm"><div className="card-body cp-kpi">
                        <span className="cp-kpi-ico"><Package size={22} /></span>
                        <div><div className="small text-muted">Piezas cotizadas</div><div className="fs-3 fw-bold">{qty(data.stats.piezas_cotizadas)}</div></div>
                    </div></div></div>
                    <div className="col-md-4"><div className="card shadow-sm"><div className="card-body cp-kpi">
                        <span className="cp-kpi-ico" style={{ background: '#e8f7ee', color: '#198754' }}><CheckCircle2 size={22} /></span>
                        <div><div className="small text-muted">Piezas aprobadas</div><div className="fs-3 fw-bold">{qty(data.stats.piezas_aprobadas)}</div></div>
                    </div></div></div>
                    <div className="col-md-4"><div className="card shadow-sm"><div className="card-body cp-kpi">
                        <span className="cp-kpi-ico"><Tag size={22} /></span>
                        <div className="text-truncate"><div className="small text-muted">Marca más solicitada</div><div className="fs-5 fw-bold text-truncate">{data.stats.marca_top || '-'}</div></div>
                    </div></div></div>
                </div>

                <div className="card shadow-sm"><div className="card-body">
                    <form className="d-flex gap-2 flex-wrap mb-3" onSubmit={e => { e.preventDefault(); setLoading(true); setApplied({ ...filters }); }}>
                        <div className="input-group" style={{ maxWidth: 300 }}>
                            <span className="input-group-text bg-white"><Search size={16} /></span>
                            <input className="form-control" placeholder="Buscar número de parte o descripción" value={filters.search} onChange={e => set('search', e.target.value)} />
                        </div>
                        <select className="form-select" style={{ maxWidth: 220 }} value={filters.status} onChange={e => set('status', e.target.value)}>
                            <option value="">Estatus: Todas las piezas</option>
                            <option value="sent">Solamente emitidas</option>
                            <option value="approved">Solamente aprobadas</option>
                        </select>
                        <select className="form-select" style={{ maxWidth: 180 }} value={filters.brand} onChange={e => set('brand', e.target.value)}>
                            <option value="">Marca: Todas</option>
                            {data.brands.map(b => <option key={b.brand} value={b.brand}>{b.brand}</option>)}
                        </select>
                        {equipment.length > 0 && (
                            <select className="form-select" style={{ maxWidth: 220 }} value={filters.equipment_id} onChange={e => set('equipment_id', e.target.value)}>
                                <option value="">Equipo: Todos</option>
                                {equipment.map(eq => <option key={eq.id} value={eq.id}>{eq.marca} {eq.modelo} · {eq.numero_serie}</option>)}
                            </select>
                        )}
                        <button type="submit" className="btn btn-primary"><Search size={16} className="me-1" />Filtrar</button>
                    </form>

                    <div className="table-responsive">
                        <table className="table table-hover align-middle mb-0">
                            <thead className="table-light">
                                <tr><th>Fecha</th><th>Número de parte</th><th>Descripción</th><th>Marca</th><th>Cantidad</th><th>Estatus</th></tr>
                            </thead>
                            <tbody>
                                {loading ? (
                                    <tr><td colSpan="6" className="text-center py-4 text-muted">Cargando...</td></tr>
                                ) : rows.length === 0 ? (
                                    <tr><td colSpan="6" className="text-center py-4 text-muted">No hay piezas cotizadas{Object.values(applied).some(Boolean) ? ' con estos filtros' : ''}.</td></tr>
                                ) : rows.map(p => (
                                    <tr key={p.id} className="cp-clickable" title={`Abrir cotización ${p.quotation_number}`} onClick={() => navigate(`/quotations/view/${p.quotation_id}`)}>
                                        <td>{fmtDate(p.quotation_date)}</td>
                                        <td className="fw-semibold">{p.part_number || '-'}</td>
                                        <td>{p.description}</td>
                                        <td>{p.brand || '-'}</td>
                                        <td>{qty(p.quantity)}</td>
                                        <td>
                                            <span className={`badge rounded-pill ${p.status === 'approved' ? 'bg-success-subtle text-success-emphasis' : 'bg-warning-subtle text-warning-emphasis'}`}>
                                                {p.status === 'approved' ? <CheckCircle2 size={12} className="me-1" /> : <Clock size={12} className="me-1" />}
                                                {STATUS_LABEL[p.status]}
                                            </span>
                                        </td>
                                    </tr>
                                ))}
                            </tbody>
                        </table>
                    </div>

                    <div className="d-flex justify-content-between align-items-center mt-3 flex-wrap gap-2">
                        <small className="text-muted">Mostrando {rows.length} de {data.parts.length} piezas</small>
                        <div className="d-flex align-items-center gap-2">
                            <small className="text-muted">Filas por página:</small>
                            <select className="form-select form-select-sm" style={{ width: 80 }} value={perPage} onChange={e => { setPerPage(parseInt(e.target.value, 10)); setPage(0); }}>
                                {[10, 25, 50].map(n => <option key={n} value={n}>{n}</option>)}
                            </select>
                            {data.parts.length > perPage && (
                                <ReactPaginate
                                    previousLabel="‹" nextLabel="›" pageCount={Math.ceil(data.parts.length / perPage)}
                                    onPageChange={({ selected }) => setPage(selected)} forcePage={page}
                                    containerClassName="pagination pagination-sm mb-0" pageClassName="page-item" pageLinkClassName="page-link"
                                    previousClassName="page-item" previousLinkClassName="page-link" nextClassName="page-item" nextLinkClassName="page-link"
                                    activeClassName="active" disabledClassName="disabled" breakLabel="..." breakClassName="page-item" breakLinkClassName="page-link"
                                    marginPagesDisplayed={1} pageRangeDisplayed={3}
                                />
                            )}
                        </div>
                    </div>
                    <div className="small text-muted mt-2">Haz clic en una pieza para abrir la cotización de origen.</div>
                </div></div>
            </div>

            <div className="col-xl-4">
                <div className="card shadow-sm"><div className="card-body">
                    <SectionTitle icon={ClipboardList}>Marcas más solicitadas</SectionTitle>
                    {data.brands.length === 0 && <div className="text-muted small">Aún no hay cotizaciones emitidas.</div>}
                    {data.brands.map(b => (
                        <div key={b.brand} className="mb-3">
                            <div className="d-flex align-items-center gap-2">
                                <span className="small text-truncate" style={{ width: 90 }} title={b.brand}>{b.brand}</span>
                                <div className="cp-bar-track"><div className="cp-bar-fill" style={{ width: `${(parseInt(b.veces_cotizada, 10) / maxBrand) * 100}%` }} /></div>
                                <span className="small fw-semibold" style={{ width: 24, textAlign: 'right' }}>{b.veces_cotizada}</span>
                            </div>
                            <div className="small text-muted" style={{ marginLeft: 98 }}>
                                {qty(b.piezas_aprobadas)} piezas aprobadas · última {fmtDate(b.ultima_solicitud)}
                            </div>
                        </div>
                    ))}
                    {data.brands.length > 0 && <div className="small text-muted border-top pt-2">Barra = veces cotizada. Una marca muy cotizada con pocas piezas aprobadas se pregunta pero no se compra.</div>}
                </div></div>
            </div>
        </div>
    );
};

// ======================================================================
// Unir clientes (admin)
// ======================================================================
const MergeModal = ({ client, onClose, onMerged }) => {
    const [clients, setClients] = useState([]);
    const [search, setSearch] = useState(client.empresa || '');
    const [sourceId, setSourceId] = useState('');
    const [saving, setSaving] = useState(false);

    useEffect(() => {
        fetch(`${API_URL}/get_clients`, { credentials: 'include' }).then(r => r.json()).then(setClients).catch(() => setClients([]));
    }, []);

    const q = search.toLowerCase();
    const options = clients.filter(c => c.id !== client.id && (!q || `${c.empresa} ${c.nombre}`.toLowerCase().includes(q))).slice(0, 50);
    const source = clients.find(c => c.id === sourceId);

    const merge = async () => {
        if (!source || !window.confirm(`Se moverán contactos, equipos, cotizaciones, inventario y pases de salida de "${source.empresa || source.nombre}" (#${source.id}) a esta ficha, y ese registro se eliminará. ¿Continuar?`)) return;
        setSaving(true);
        const res = await fetch(`${API_URL}/merge_clients`, {
            method: 'POST', credentials: 'include', headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ source_id: source.id, target_id: client.id })
        });
        const data = await res.json();
        setSaving(false);
        if (data.success) onMerged();
        else alert(data.message);
    };

    return (
        <Modal title="Unir con otro registro de la misma compañía" onClose={onClose} size="modal-lg" footer={
            <>
                <button className="btn btn-secondary" onClick={onClose}>Cancelar</button>
                <button className="btn btn-primary" disabled={!source || saving} onClick={merge}>{saving ? 'Uniendo...' : 'Unir a esta ficha'}</button>
            </>
        }>
            <p className="small text-muted">Elige el registro duplicado. Sus contactos y su historial pasarán a <strong>{client.empresa}</strong> (#{client.id}).</p>
            <input className="form-control mb-2" placeholder="Buscar empresa o contacto" value={search} onChange={e => setSearch(e.target.value)} />
            <div className="list-group" style={{ maxHeight: 320, overflowY: 'auto' }}>
                {options.map(c => (
                    <button key={c.id} type="button" className={`list-group-item list-group-item-action ${sourceId === c.id ? 'active' : ''}`} onClick={() => setSourceId(c.id)}>
                        <div className="fw-semibold">#{c.id} · {c.empresa || '(sin empresa)'}</div>
                        <small>{c.nombre}{c.email ? ` · ${c.email}` : ''}{c.vendedores ? ` · ${c.vendedores}` : ''}</small>
                    </button>
                ))}
                {options.length === 0 && <div className="text-muted small p-2">Sin resultados.</div>}
            </div>
        </Modal>
    );
};

// ======================================================================
// Ficha
// ======================================================================
const ClientProfile = () => {
    const { id } = useParams();
    const navigate = useNavigate();
    const { user } = useAuth();
    const [client, setClient] = useState(null);
    const [equipment, setEquipment] = useState([]);
    const [tab, setTab] = useState('resumen');
    const [contactModal, setContactModal] = useState(undefined); // undefined = cerrado, null = nuevo
    const [showMerge, setShowMerge] = useState(false);

    const load = useCallback(() => Promise.all([
        fetch(`${API_URL}/get_client/${id}`, { credentials: 'include' }).then(r => r.json()),
        fetch(`${API_URL}/get_client_equipment/${id}`, { credentials: 'include' }).then(r => r.json()),
    ]).then(([c, e]) => {
        if (c.error) { alert(c.error); navigate('/clients'); return; }
        setClient(c);
        setEquipment(Array.isArray(e) ? e : []);
    }).catch(error => console.error('Error loading client:', error)), [id, navigate]);

    useEffect(() => { load(); }, [load]);

    if (!client) {
        return <div className="text-center py-5 text-muted"><div className="spinner-border text-primary me-2" />Cargando ficha...</div>;
    }

    const setContacts = (contacts) => {
        setClient(prev => ({ ...prev, contacts }));
        setContactModal(undefined);
        load(); // el contacto principal actualiza nombre/email de la compañía
    };

    return (
        <div className="container-fluid client-profile">
            <div className="d-flex justify-content-between align-items-start mb-3 flex-wrap gap-2">
                <div className="d-flex gap-2 align-items-start">
                    <ClipboardList size={28} className="mt-1" />
                    <div>
                        <h1 className="h3 mb-0">Ficha del Cliente</h1>
                        <p className="text-muted mb-0">Consulta y gestión de la información del cliente</p>
                    </div>
                </div>
                <div className="d-flex gap-2">
                    <button className="btn btn-outline-secondary" onClick={() => navigate('/clients')}><ArrowLeft size={16} className="me-1" />Clientes</button>
                    <button className="btn btn-primary" onClick={() => navigate(`/quotations/create?client_id=${client.id}`)}><Plus size={18} className="me-1" />Nueva cotización</button>
                </div>
            </div>

            <div className="card shadow-sm mb-3"><div className="card-body d-flex align-items-center gap-3 flex-wrap">
                <div className="cp-header-icon"><Building2 size={30} /></div>
                <div className="flex-grow-1">
                    <div className="small text-muted text-uppercase" style={{ fontSize: '0.7rem' }}>Empresa</div>
                    <div className="fs-5 fw-semibold text-uppercase">{client.empresa || client.nombre}</div>
                    <span className={`badge ${client.status === 'active' ? 'bg-success-subtle text-success-emphasis' : 'bg-danger-subtle text-danger-emphasis'}`}>
                        {client.status === 'active' ? 'Activo' : 'Inactivo'}
                    </span>
                    {client.tipo_cliente && <span className="badge bg-light text-dark border ms-2">{client.tipo_cliente}</span>}
                </div>
                <div className="d-flex gap-2">
                    {user?.role === 'admin' && (
                        <button className="btn btn-outline-secondary" onClick={() => setShowMerge(true)} title="Unir con un registro duplicado de la misma compañía">
                            <Merge size={16} className="me-1" />Unir duplicado
                        </button>
                    )}
                    {client.can_edit ? (
                        <button className="btn btn-outline-primary" onClick={() => navigate(`/clients/edit/${client.id}`)}><Pencil size={16} className="me-1" />Editar</button>
                    ) : (
                        <span className="small text-muted align-self-center"><Lock size={14} className="me-1" />Solo lectura</span>
                    )}
                </div>
            </div></div>

            <div className="card shadow-sm mb-3">
                <div className="cp-tabs px-2">
                    {TABS.map(t => (
                        <button key={t.key} className={`cp-tab ${tab === t.key ? 'active' : ''}`} onClick={() => setTab(t.key)}>{t.label}</button>
                    ))}
                </div>
            </div>

            {tab === 'resumen' && <ResumenTab client={client} equipment={equipment} onTab={setTab} onAddContact={() => setContactModal(null)} />}
            {tab === 'contactos' && <ContactosTab client={client} onEdit={setContactModal} onContactsChange={setContacts} />}
            {tab === 'equipos' && <EquiposTab client={client} equipment={equipment} onChange={setEquipment} />}
            {tab === 'direcciones' && <DireccionesTab client={client} onEdit={() => navigate(`/clients/edit/${client.id}`)} />}
            {tab === 'historial' && <HistorialTab client={client} equipment={equipment} />}

            {contactModal !== undefined && (
                <ContactModal clientId={client.id} contact={contactModal} onClose={() => setContactModal(undefined)} onSaved={setContacts} />
            )}
            {showMerge && <MergeModal client={client} onClose={() => setShowMerge(false)} onMerged={() => { setShowMerge(false); load(); }} />}
        </div>
    );
};

export default ClientProfile;
