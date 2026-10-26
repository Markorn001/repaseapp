import React, { useEffect, useRef, useState } from 'react';
import { FileText, Upload, Eye, Trash2, CheckCircle, Clock, XCircle, Plus, Download, RefreshCw } from 'lucide-react';
import { API_URL } from '../config';
import { useAuth } from '../context/AuthContext';
import { fetchMyPermissions, hasPermission } from '../utils/permissions';

const STATUS = {
    approved: { label: 'Aprobado', cls: 'success', icon: CheckCircle },
    pending: { label: 'Pendiente', cls: 'warning', icon: Clock },
    rejected: { label: 'Rechazado', cls: 'danger', icon: XCircle },
};

const DocCard = ({ doc, canEdit, onChange }) => {
    const inputRef = useRef(null);
    const [busy, setBusy] = useState(false);
    const st = doc.status ? STATUS[doc.status] : null;

    const handleFile = async (e) => {
        const file = e.target.files[0];
        if (!file) return;
        setBusy(true);
        const fd = new FormData();
        fd.append('doc_key', doc.doc_key);
        fd.append('file', file);
        try {
            const res = await fetch(`${API_URL}/upload_company_document`, { method: 'POST', credentials: 'include', body: fd });
            const data = await res.json();
            if (data.success) onChange();
            else alert(data.message || 'Error al subir');
        } catch { alert('Error de conexión'); }
        finally { setBusy(false); e.target.value = ''; }
    };

    const remove = async () => {
        if (!window.confirm(`¿Eliminar "${doc.title}"?`)) return;
        const res = await fetch(`${API_URL}/delete_company_document/${doc.doc_key}`, { method: 'DELETE', credentials: 'include' });
        const data = await res.json();
        if (data.success) onChange();
    };

    const setStatus = async (status) => {
        const res = await fetch(`${API_URL}/set_company_document_status`, {
            method: 'POST', credentials: 'include',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ doc_key: doc.doc_key, status }),
        });
        const data = await res.json();
        if (data.success) onChange();
    };

    return (
        <div className="col-md-4 mb-4">
            <div className="card shadow-sm border-0 h-100">
                <div className="card-body d-flex flex-column">
                    <div className="d-flex align-items-center justify-content-center border rounded mb-3"
                        style={{ height: 150, background: '#f8f9fb', overflow: 'hidden' }}>
                        {doc.uploaded ? (
                            doc.mime && doc.mime.startsWith('image/') ? (
                                <img src={doc.file_url} alt={doc.title} style={{ maxHeight: '100%', maxWidth: '100%' }} />
                            ) : (
                                <FileText size={54} className="text-primary" />
                            )
                        ) : (
                            <div className="text-muted text-center">
                                <Upload size={40} className="mb-1" />
                                <div className="small">Sin documento</div>
                            </div>
                        )}
                    </div>

                    {st && (
                        <span className={`badge bg-${st.cls} align-self-start mb-2 d-inline-flex align-items-center gap-1`}>
                            <st.icon size={13} /> {st.label}
                        </span>
                    )}

                    <h6 className="fw-bold">{doc.title}</h6>
                    {doc.uploaded && <div className="small text-muted mb-2 text-truncate">{doc.file_name}</div>}

                    <div className="mt-auto d-flex flex-wrap gap-2">
                        {canEdit && (
                            <>
                                <input ref={inputRef} type="file" accept=".pdf,.jpg,.jpeg,.png" className="d-none" onChange={handleFile} />
                                <button className="btn btn-sm btn-primary" onClick={() => inputRef.current.click()} disabled={busy}>
                                    <Upload size={15} className="me-1" /> {busy ? 'Subiendo...' : (doc.uploaded ? 'Reemplazar' : 'Subir')}
                                </button>
                            </>
                        )}
                        {doc.uploaded && (
                            <a className="btn btn-sm btn-outline-info" href={doc.file_url} target="_blank" rel="noreferrer">
                                <Eye size={15} className="me-1" /> Ver
                            </a>
                        )}
                        {canEdit && doc.uploaded && (
                            <button className="btn btn-sm btn-outline-danger" onClick={remove}><Trash2 size={15} /></button>
                        )}
                    </div>

                    {canEdit && doc.uploaded && (
                        <div className="mt-2">
                            <select className="form-select form-select-sm" value={doc.status} onChange={(e) => setStatus(e.target.value)}>
                                <option value="approved">Aprobado</option>
                                <option value="pending">Pendiente</option>
                                <option value="rejected">Rechazado</option>
                            </select>
                        </div>
                    )}
                    {!canEdit && doc.uploaded && (
                        <div className="small text-muted mt-2">Solo lectura</div>
                    )}
                </div>
            </div>
        </div>
    );
};

const OtherDocuments = ({ canEdit }) => {
    const [rows, setRows] = useState([]);
    const [loading, setLoading] = useState(true);
    const [title, setTitle] = useState('');
    const [file, setFile] = useState(null);
    const [busy, setBusy] = useState(false);
    const replaceRef = useRef(null);
    const [replaceId, setReplaceId] = useState(null);

    const load = async () => {
        setLoading(true);
        try {
            const res = await fetch(`${API_URL}/other_documents`, { credentials: 'include' });
            const data = await res.json();
            if (data.success) setRows(data.data);
        } finally { setLoading(false); }
    };
    useEffect(() => { load(); }, []);

    const add = async (e) => {
        e.preventDefault();
        if (!title.trim() || !file) { alert('Escribe un nombre y elige un archivo'); return; }
        setBusy(true);
        const fd = new FormData();
        fd.append('title', title.trim());
        fd.append('file', file);
        try {
            const res = await fetch(`${API_URL}/upload_other_document`, { method: 'POST', credentials: 'include', body: fd });
            const data = await res.json();
            if (data.success) { setTitle(''); setFile(null); e.target.reset(); load(); }
            else alert(data.message || 'Error al subir');
        } catch { alert('Error de conexión'); }
        finally { setBusy(false); }
    };

    const doReplace = async (e) => {
        const f = e.target.files[0];
        e.target.value = '';
        if (!f || !replaceId) return;
        const fd = new FormData();
        fd.append('id', replaceId);
        fd.append('file', f);
        const res = await fetch(`${API_URL}/upload_other_document`, { method: 'POST', credentials: 'include', body: fd });
        const data = await res.json();
        if (data.success) load(); else alert(data.message || 'Error');
        setReplaceId(null);
    };

    const remove = async (id) => {
        if (!window.confirm('¿Eliminar este documento?')) return;
        const res = await fetch(`${API_URL}/delete_other_document/${id}`, { method: 'DELETE', credentials: 'include' });
        const data = await res.json();
        if (data.success) load();
    };

    return (
        <div className="card shadow-sm border-0 mt-4">
            <div className="card-header bg-white fw-bold d-flex align-items-center">
                <FileText size={18} className="me-2" /> Otros documentos
            </div>
            <div className="card-body">
                {canEdit && (
                    <form className="row g-2 align-items-end mb-3" onSubmit={add}>
                        <div className="col-md-5">
                            <label className="form-label small">Nombre del documento</label>
                            <input className="form-control form-control-sm" value={title} onChange={(e) => setTitle(e.target.value)} placeholder="Ej. Contrato, Poder notarial..." />
                        </div>
                        <div className="col-md-5">
                            <label className="form-label small">Archivo (PDF, imagen, Word, Excel)</label>
                            <input type="file" className="form-control form-control-sm" accept=".pdf,.jpg,.jpeg,.png,.doc,.docx,.xls,.xlsx" onChange={(e) => setFile(e.target.files[0])} />
                        </div>
                        <div className="col-md-2">
                            <button className="btn btn-sm btn-primary w-100" disabled={busy}>
                                <Plus size={15} className="me-1" /> {busy ? 'Subiendo...' : 'Agregar'}
                            </button>
                        </div>
                    </form>
                )}

                <input ref={replaceRef} type="file" className="d-none" accept=".pdf,.jpg,.jpeg,.png,.doc,.docx,.xls,.xlsx" onChange={doReplace} />

                <div className="table-responsive">
                    <table className="table table-hover table-striped align-middle mb-0">
                        <thead className="table-light">
                            <tr>
                                <th className="px-3 py-2">Nombre</th>
                                <th className="px-3 py-2">Archivo</th>
                                <th className="px-3 py-2">Fecha</th>
                                <th className="px-3 py-2 text-center">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            {loading ? (
                                <tr><td colSpan="4" className="text-center py-4 text-muted">Cargando...</td></tr>
                            ) : rows.length === 0 ? (
                                <tr><td colSpan="4" className="text-center py-4 text-muted">Sin documentos.</td></tr>
                            ) : rows.map((r) => (
                                <tr key={r.id}>
                                    <td className="px-3 fw-bold">{r.title}</td>
                                    <td className="px-3 small text-truncate" style={{ maxWidth: 220 }}>{r.file_name}</td>
                                    <td className="px-3 small">{r.created_at ? new Date(r.created_at).toLocaleDateString() : '-'}</td>
                                    <td className="px-3 text-center">
                                        <div className="btn-group btn-group-sm">
                                            <a className="btn btn-outline-info" title="Ver" href={r.file_url} target="_blank" rel="noreferrer"><Eye size={15} /></a>
                                            <a className="btn btn-outline-secondary" title="Descargar" href={r.file_url} download><Download size={15} /></a>
                                            {canEdit && (
                                                <>
                                                    <button className="btn btn-outline-warning" title="Reemplazar" onClick={() => { setReplaceId(r.id); replaceRef.current.click(); }}><RefreshCw size={15} /></button>
                                                    <button className="btn btn-outline-danger" title="Eliminar" onClick={() => remove(r.id)}><Trash2 size={15} /></button>
                                                </>
                                            )}
                                        </div>
                                    </td>
                                </tr>
                            ))}
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    );
};

const MyDocuments = () => {
    const { user } = useAuth();
    const [docs, setDocs] = useState([]);
    const [loading, setLoading] = useState(true);
    const [canEdit, setCanEdit] = useState(false);

    const load = async () => {
        setLoading(true);
        try {
            const res = await fetch(`${API_URL}/company_documents`, { credentials: 'include' });
            const data = await res.json();
            if (data.success) setDocs(data.data);
        } finally { setLoading(false); }
    };

    useEffect(() => {
        (async () => {
            await fetchMyPermissions();
            setCanEdit(hasPermission(user?.role, 'mis_documentos_edit'));
        })();
        load();
        // eslint-disable-next-line
    }, []);

    return (
        <div className="container-fluid">
            <h1 className="h3 mb-1 text-gray-800">Mis Documentos</h1>
            <p className="text-muted">Documentos de la empresa (PDF, JPG o PNG)</p>
            {loading ? (
                <div className="text-muted">Cargando...</div>
            ) : (
                <div className="row mt-2">
                    {docs.map((d) => (
                        <DocCard key={d.doc_key} doc={d} canEdit={canEdit} onChange={load} />
                    ))}
                </div>
            )}

            <OtherDocuments canEdit={canEdit} />
        </div>
    );
};

export default MyDocuments;
