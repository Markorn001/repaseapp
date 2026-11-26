import React, { useEffect, useState, useRef } from 'react';
import { useNavigate } from 'react-router-dom';
import { Plus, Eye, Edit, Trash2, FileText, Calendar, User, StickyNote, Search, X, FileSpreadsheet } from 'lucide-react';
import { API_URL, BASE_URL } from '../config';
import ClientLink from '../components/common/ClientLink';
import ReactPaginate from 'react-paginate';
import { generateQuotationInvoiceExcel } from '../utils/excelGenerator';

const Quotations = () => {
    const navigate = useNavigate();
    const [quotations, setQuotations] = useState([]);
    const [loading, setLoading] = useState(true);
    const [filters, setFilters] = useState({
        quotation_number: '',
        client: '',
        date: '',
        total: '',
        agent: '',
        status: ''
    });

    const [partNumberSearch, setPartNumberSearch] = useState('');
    const [partNumberMatchIds, setPartNumberMatchIds] = useState(null);
    const partNumberDebounceRef = useRef(null);

    // Modal state for order type selection
    const [showOrderTypeModal, setShowOrderTypeModal] = useState(false);
    const [pendingApproval, setPendingApproval] = useState(null);

    // Modal state for success message
    const [showSuccessModal, setShowSuccessModal] = useState(false);
    const [successData, setSuccessData] = useState({ orderNumber: '', inventoryCount: 0, items: [] });

    // Modal state for internal notes
    const [showNoteModal, setShowNoteModal] = useState(false);
    const [noteData, setNoteData] = useState({ id: null, content: '', quotationNumber: '' });

    // Modal state for Excel (Solicitud de Factura) - selección de empresa emisora
    const [showExcelModal, setShowExcelModal] = useState(false);
    const [excelQuotation, setExcelQuotation] = useState(null);
    const EMISORAS = [
        { key: '1', name: 'Refacciones partes y servicios para grúas industriales S.A de C.V' },
        { key: '2', name: 'Comercializadora RGI S.A de C.V' },
        { key: '3', name: 'Grupo de Soluciones Repase S.A de C.V' },
    ];

    const openExcelModal = (quotation) => {
        setExcelQuotation(quotation);
        setShowExcelModal(true);
    };

    const handleDownloadExcel = async (empresaKey) => {
        if (!excelQuotation) return;
        const emp = EMISORAS.find(e => e.key === empresaKey);
        try {
            // Datos completos de la cotización (incluye items)
            const res = await fetch(`${API_URL}/get_quotation/${excelQuotation.id}`, { credentials: 'include' });
            const quotation = await res.json();

            // RFC desde la ficha del cliente
            let rfc = 'RFC sin registro en sistema';
            let metodo_facturacion = '';
            if (quotation.client_id) {
                try {
                    const cRes = await fetch(`${API_URL}/get_client/${quotation.client_id}`, { credentials: 'include' });
                    const client = await cRes.json();
                    if (client && client.rfc) rfc = client.rfc;
                    metodo_facturacion = (client && client.metodo_facturacion) || '';
                } catch { /* sin RFC */ }
            }

            await generateQuotationInvoiceExcel({ ...quotation, rfc, metodo_facturacion }, emp ? emp.name : '');
        } catch (error) {
            console.error('Error al generar Excel:', error);
            alert('Error al generar el archivo Excel');
        } finally {
            setShowExcelModal(false);
            setExcelQuotation(null);
        }
    };

    useEffect(() => {
        fetchQuotations();
    }, []);

    useEffect(() => {
        clearTimeout(partNumberDebounceRef.current);
        if (!partNumberSearch.trim()) {
            setPartNumberMatchIds(null);
            return;
        }
        partNumberDebounceRef.current = setTimeout(async () => {
            try {
                const res = await fetch(`${API_URL}/get_quotations_by_part?part_number=${encodeURIComponent(partNumberSearch)}`, { credentials: 'include' });
                const ids = await res.json();
                setPartNumberMatchIds(new Set(ids));
            } catch {
                setPartNumberMatchIds(null);
            }
        }, 400);
        return () => clearTimeout(partNumberDebounceRef.current);
    }, [partNumberSearch]);

    const fetchQuotations = async () => {
        try {
            const response = await fetch(`${API_URL}/get_quotations`, {
                credentials: 'include', // importante para que el backend conozca el usuario/rol
            });
            const data = await response.json();
            setQuotations(data);
        } catch (error) {
            console.error('Error fetching quotations:', error);
        } finally {
            setLoading(false);
        }
    };

    const fetchQuotationItems = async (quotationId) => {
        try {
            const response = await fetch(`${API_URL}/get_quotation/${quotationId}`, {
                credentials: 'include',
            });
            const data = await response.json();
            if (data && data.items) {
                return data.items;
            }
            return [];
        } catch (error) {
            console.error('Error fetching quotation items:', error);
            return [];
        }
    };

    const handleStatusChange = async (id, newStatus) => {
        // Si se está aprobando, mostrar modal para seleccionar tipo de orden
        if (newStatus === 'approved') {
            setPendingApproval(id);
            setShowOrderTypeModal(true);
            return;
        }

        // Para otros estados, proceder normalmente
        try {
            const response = await fetch(`${API_URL}/update_status/${id}`, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                credentials: 'include',
                body: JSON.stringify({ status: newStatus })
            });
            const data = await response.json();
            if (data.success) {
                setQuotations(prev => prev.map(q => q.id === id ? { ...q, status: newStatus } : q));
            } else {
                alert('Error al actualizar estatus');
            }
        } catch (error) {
            console.error('Error updating status:', error);
            alert('Error de conexión');
        }
    };

    const handleApproveWithOrderType = async (orderType, orderPrefix) => {
        if (!pendingApproval) return;

        try {
            // Cargar items antes de aprobar para mostrarlos después
            const items = await fetchQuotationItems(pendingApproval);

            const response = await fetch(`${API_URL}/update_status/${pendingApproval}`, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                credentials: 'include',
                body: JSON.stringify({
                    status: 'approved',
                    order_type: orderType,
                    order_prefix: orderPrefix
                })
            });
            const data = await response.json();
            if (data.success) {
                setQuotations(prev => prev.map(q => q.id === pendingApproval ? { ...q, status: 'approved' } : q));
                setShowOrderTypeModal(false);
                setPendingApproval(null);

                // Mostrar modal de éxito con información
                setSuccessData({
                    orderNumber: data.order_number || '',
                    inventoryCount: data.inventory_created || 0,
                    items: items
                });
                setShowSuccessModal(true);
            } else {
                alert('Error al aprobar cotización: ' + (data.message || 'Error desconocido'));
            }
        } catch (error) {
            console.error('Error approving quotation:', error);
            alert('Error de conexión al aprobar la cotización');
        }
    };

    // Calcular total de piezas que se pasarán a pedidos
    const calculateTotalPieces = (items) => {
        if (!items || items.length === 0) return 0;
        return items.reduce((total, item) => {
            return total + (parseInt(item.quantity) || 0);
        }, 0);
    };

    const handleDelete = async (id) => {
        if (!window.confirm('¿Estás seguro de eliminar esta cotización?')) return;

        try {
            const response = await fetch(`${API_URL}/delete_quotation/${id}`, {
                method: 'DELETE',
                credentials: 'include',
            });
            const data = await response.json();

            if (data.success) {
                fetchQuotations(); // Reload list
            } else {
                alert('Error al eliminar: ' + data.message);
            }
        } catch (error) {
            console.error('Error deleting quotation:', error);
            alert('Error de conexión');
        }
    };

    const handleFilterChange = (key, value) => {
        setFilters(prev => ({ ...prev, [key]: value }));
    };

    const filteredQuotations = quotations.filter(quotation => {
        const matchNumber = (quotation.quotation_number || '').toLowerCase().includes(filters.quotation_number.toLowerCase());
        const clientText = (quotation.client_name + ' ' + (quotation.client_company || '')).toLowerCase();
        const matchClient = clientText.includes(filters.client.toLowerCase());
        const matchDate = filters.date ? (quotation.quotation_date || '').includes(filters.date) : true;
        const matchTotal = filters.total ? (quotation.total || '').toString().includes(filters.total) : true;
        const matchAgent = (quotation.created_by_name || '').toLowerCase().includes(filters.agent.toLowerCase());
        const matchStatus = filters.status ? quotation.status === filters.status : true;
        const matchPartNumber = partNumberMatchIds ? partNumberMatchIds.has(parseInt(quotation.id)) : true;

        return matchNumber && matchClient && matchDate && matchTotal && matchAgent && matchStatus && matchPartNumber;
    });

    const openNoteModal = (quotation) => {
        setNoteData({
            id: quotation.id,
            content: quotation.internal_notes || '',
            quotationNumber: quotation.quotation_number
        });
        setShowNoteModal(true);
    };

    const handleSaveInternalNote = async () => {
        if (!noteData.id) return;

        try {
            const response = await fetch(`${API_URL}/update_internal_note/${noteData.id}`, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                credentials: 'include',
                body: JSON.stringify({ internal_notes: noteData.content })
            });
            const data = await response.json();

            if (data.success) {
                // Update local state without reload
                setQuotations(prev => prev.map(q => q.id === noteData.id ? { ...q, internal_notes: noteData.content } : q));
                setShowNoteModal(false);
            } else {
                alert('Error al guardar nota: ' + data.message);
            }
        } catch (error) {
            console.error('Error saving note:', error);
            alert('Error de conexión');
        }
    };

    // Pagination state
    const [currentPage, setCurrentPage] = useState(1);
    const [itemsPerPage] = useState(10);

    // Reset page when filters change
    useEffect(() => {
        setCurrentPage(1);
    }, [filters, partNumberMatchIds]);

    // Pagination calculations
    const indexOfLastItem = currentPage * itemsPerPage;
    const indexOfFirstItem = indexOfLastItem - itemsPerPage;
    const currentItems = filteredQuotations.slice(indexOfFirstItem, indexOfLastItem);

    const getStatusBadgeClass = (status) => {
        switch (status) {
            case 'approved': return 'bg-success';
            case 'pending': return 'bg-warning text-dark';
            case 'sent': return 'bg-info text-white';
            case 'rejected': return 'bg-danger';
            case 'draft': return 'bg-secondary';
            default: return 'bg-secondary';
        }
    };

    // Calculate status counts and currency totals
    const statusCounts = {
        total: quotations.length,
        draft: quotations.filter(q => q.status === 'draft').length,
        sent: quotations.filter(q => q.status === 'sent').length,
        pending: quotations.filter(q => q.status === 'pending').length,
        approved: quotations.filter(q => q.status === 'approved').length,
        rejected: quotations.filter(q => q.status === 'rejected').length,
    };

    // Calculate totals by currency for each status
    const calculateTotals = (status) => {
        const filtered = status ? quotations.filter(q => q.status === status) : quotations;
        return {
            mxn: filtered
                .filter(q => q.currency === 'MXN')
                .reduce((sum, q) => sum + parseFloat(q.total || 0), 0),
            usd: filtered
                .filter(q => q.currency === 'USD')
                .reduce((sum, q) => sum + parseFloat(q.total || 0), 0)
        };
    };

    const totals = {
        all: calculateTotals(null),
        draft: calculateTotals('draft'),
        sent: calculateTotals('sent'),
        pending: calculateTotals('pending'),
        approved: calculateTotals('approved'),
        rejected: calculateTotals('rejected')
    };

    return (
        <>
            <div className="container-fluid">
                <div className="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h1 className="h3 mb-0 text-gray-800">Cotizaciones</h1>
                        <p className="text-muted mb-0">Gestiona tus cotizaciones</p>
                    </div>
                    <button className="btn btn-primary" onClick={() => navigate('/quotations/create')}>
                        <Plus size={20} className="me-2" />
                        Nueva Cotización
                    </button>
                </div>

                {/* Status Summary Cards */}
                <div className="row mb-4">
                    <div className="col-xl-3 col-md-6 col-sm-6 mb-3">
                        <div className="card border-left-secondary shadow h-100 py-2">
                            <div className="card-body">
                                <div className="row no-gutters align-items-center">
                                    <div className="col mr-2">
                                        <div className="text-xs font-weight-bold text-secondary text-uppercase mb-1">
                                            Borrador
                                        </div>
                                        <div className="h5 mb-0 font-weight-bold text-gray-800">{statusCounts.draft}</div>
                                        <div className="text-xs text-muted mt-1">
                                            <div>MXN: ${totals.draft.mxn.toLocaleString('es-MX', { minimumFractionDigits: 2, maximumFractionDigits: 2 })}</div>
                                            <div>USD: ${totals.draft.usd.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 })}</div>
                                        </div>
                                    </div>
                                    <div className="col-auto">
                                        <Edit size={24} className="text-gray-300" />
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div className="col-xl-3 col-md-6 col-sm-6 mb-3">
                        <div className="card border-left-info shadow h-100 py-2">
                            <div className="card-body">
                                <div className="row no-gutters align-items-center">
                                    <div className="col mr-2">
                                        <div className="text-xs font-weight-bold text-info text-uppercase mb-1">
                                            Enviada
                                        </div>
                                        <div className="h5 mb-0 font-weight-bold text-gray-800">{statusCounts.sent}</div>
                                        <div className="text-xs text-muted mt-1">
                                            <div>MXN: ${totals.sent.mxn.toLocaleString('es-MX', { minimumFractionDigits: 2, maximumFractionDigits: 2 })}</div>
                                            <div>USD: ${totals.sent.usd.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 })}</div>
                                        </div>
                                    </div>
                                    <div className="col-auto">
                                        <FileText size={24} className="text-gray-300" />
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div className="col-xl-3 col-md-6 col-sm-6 mb-3">
                        <div className="card border-left-warning shadow h-100 py-2">
                            <div className="card-body">
                                <div className="row no-gutters align-items-center">
                                    <div className="col mr-2">
                                        <div className="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                            Pendiente
                                        </div>
                                        <div className="h5 mb-0 font-weight-bold text-gray-800">{statusCounts.pending}</div>
                                        <div className="text-xs text-muted mt-1">
                                            <div>MXN: ${totals.pending.mxn.toLocaleString('es-MX', { minimumFractionDigits: 2, maximumFractionDigits: 2 })}</div>
                                            <div>USD: ${totals.pending.usd.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 })}</div>
                                        </div>
                                    </div>
                                    <div className="col-auto">
                                        <Calendar size={24} className="text-gray-300" />
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div className="col-xl-3 col-md-6 col-sm-6 mb-3">
                        <div className="card border-left-success shadow h-100 py-2">
                            <div className="card-body">
                                <div className="row no-gutters align-items-center">
                                    <div className="col mr-2">
                                        <div className="text-xs font-weight-bold text-success text-uppercase mb-1">
                                            Aprobada
                                        </div>
                                        <div className="h5 mb-0 font-weight-bold text-gray-800">{statusCounts.approved}</div>
                                        <div className="text-xs text-muted mt-1">
                                            <div>MXN: ${totals.approved.mxn.toLocaleString('es-MX', { minimumFractionDigits: 2, maximumFractionDigits: 2 })}</div>
                                            <div>USD: ${totals.approved.usd.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 })}</div>
                                        </div>
                                    </div>
                                    <div className="col-auto">
                                        <FileText size={24} className="text-gray-300" />
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div className="card shadow-sm">
                    <div className="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                        <h5 className="card-title mb-0">
                            <span className="me-2">☰</span> Lista de Cotizaciones
                        </h5>
                        <div className="d-flex align-items-center gap-2" style={{ minWidth: '280px' }}>
                            <div className="input-group input-group-sm">
                                <span className="input-group-text bg-white border-0">
                                    <Search size={14} className="text-muted" />
                                </span>
                                <input
                                    type="text"
                                    className="form-control border-0"
                                    placeholder="Buscar por número de parte..."
                                    value={partNumberSearch}
                                    onChange={(e) => setPartNumberSearch(e.target.value)}
                                />
                                {partNumberSearch && (
                                    <button
                                        className="btn btn-white border-0 bg-white"
                                        onClick={() => setPartNumberSearch('')}
                                        title="Limpiar búsqueda"
                                    >
                                        <X size={14} className="text-muted" />
                                    </button>
                                )}
                            </div>
                            {partNumberMatchIds && (
                                <span className="badge bg-warning text-dark text-nowrap">
                                    {partNumberMatchIds.size} resultado{partNumberMatchIds.size !== 1 ? 's' : ''}
                                </span>
                            )}
                        </div>
                    </div>
                    <div className="card-body p-0">
                        <div className="table-responsive">
                            <table className="table table-hover table-striped mb-0 align-middle">
                                <thead className="table-light">
                                    <tr>
                                        <th className="py-3 px-4">Folio</th>
                                        <th className="py-3 px-4">Cliente / Empresa</th>
                                        <th className="py-3 px-4">Fecha</th>
                                        <th className="py-3 px-4">Total</th>
                                        <th className="py-3 px-4">Vendedor</th>
                                        <th className="py-3 px-4">Estado</th>
                                        <th className="py-3 px-4 text-center">Acciones</th>
                                    </tr>
                                    <tr>
                                        <th className="px-4 pb-2">
                                            <input
                                                type="text"
                                                className="form-control form-control-sm"
                                                placeholder="Filtrar..."
                                                value={filters.quotation_number}
                                                onChange={(e) => handleFilterChange('quotation_number', e.target.value)}
                                            />
                                        </th>
                                        <th className="px-4 pb-2">
                                            <input
                                                type="text"
                                                className="form-control form-control-sm"
                                                placeholder="Cliente..."
                                                value={filters.client}
                                                onChange={(e) => handleFilterChange('client', e.target.value)}
                                            />
                                        </th>
                                        <th className="px-4 pb-2">
                                            <input
                                                type="date"
                                                className="form-control form-control-sm"
                                                value={filters.date}
                                                onChange={(e) => handleFilterChange('date', e.target.value)}
                                            />
                                        </th>
                                        <th className="px-4 pb-2">
                                            <input
                                                type="number"
                                                className="form-control form-control-sm"
                                                placeholder="Mín..."
                                                value={filters.total}
                                                onChange={(e) => handleFilterChange('total', e.target.value)}
                                            />
                                        </th>
                                        <th className="px-4 pb-2">
                                            <input
                                                type="text"
                                                className="form-control form-control-sm"
                                                placeholder="Vendedor..."
                                                value={filters.agent}
                                                onChange={(e) => handleFilterChange('agent', e.target.value)}
                                            />
                                        </th>
                                        <th className="px-4 pb-2">
                                            <select
                                                className="form-select form-select-sm"
                                                value={filters.status}
                                                onChange={(e) => handleFilterChange('status', e.target.value)}
                                            >
                                                <option value="">Todos</option>
                                                <option value="draft">Borrador</option>
                                                <option value="sent">Enviada</option>
                                                <option value="pending">Pendiente</option>
                                                <option value="approved">Aprobada</option>
                                                <option value="rejected">Rechazada</option>
                                            </select>
                                        </th>
                                        <th className="px-4 pb-2"></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    {loading ? (
                                        <tr>
                                            <td colSpan="7" className="text-center py-5 text-muted">
                                                <div className="spinner-border text-primary me-2" role="status">
                                                    <span className="visually-hidden">Loading...</span>
                                                </div>
                                                Cargando...
                                            </td>
                                        </tr>
                                    ) : filteredQuotations.length === 0 ? (
                                        <tr>
                                            <td colSpan="7" className="text-center py-5 text-muted">
                                                No hay cotizaciones registradas aún.
                                            </td>
                                        </tr>
                                    ) : (
                                        currentItems.map((quotation) => (
                                            <tr key={quotation.id}>
                                                <td className="px-4 fw-bold text-primary">
                                                    <FileText size={14} className="me-1" />
                                                    {quotation.quotation_number}
                                                </td>
                                                <td className="px-4">
                                                    <div className="fw-bold"><ClientLink clientId={quotation.client_id}>{quotation.client_name}</ClientLink></div>
                                                    {quotation.client_company && (
                                                        <div className="text-muted small">
                                                            {quotation.client_company}
                                                        </div>
                                                    )}
                                                </td>
                                                <td className="px-4 small">
                                                    <div className="d-flex align-items-center gap-1">
                                                        <Calendar size={14} />
                                                        {new Date(quotation.quotation_date).toLocaleDateString()}
                                                    </div>
                                                </td>
                                                <td className="px-4 fw-bold text-success">
                                                    ${parseFloat(quotation.total).toFixed(2)} {quotation.currency}
                                                </td>
                                                <td className="px-4 small">
                                                    <div className="d-flex align-items-center gap-1">
                                                        <User size={14} />
                                                        {quotation.created_by_name || 'Sistema'}
                                                    </div>
                                                </td>
                                                <td className="px-4">
                                                    {quotation.status === 'approved' ? (
                                                        // Si está aprobada, mostrar solo el badge sin permitir cambios
                                                        <div className="d-flex align-items-center justify-content-center">
                                                            <span className={`badge ${getStatusBadgeClass(quotation.status)} px-3 py-2`}>
                                                                <i className="fas fa-check-circle me-1"></i>
                                                                Aprobada
                                                            </span>
                                                            <i
                                                                className="fas fa-lock ms-2 text-muted"
                                                                title="Estado bloqueado - No se puede modificar"
                                                            ></i>
                                                        </div>
                                                    ) : (
                                                        // Si no está aprobada, permitir cambio de estado
                                                        <select
                                                            className={`form-select form-select-sm border-0 text-center fw-bold ${getStatusBadgeClass(quotation.status)}`}
                                                            style={{ width: '130px', cursor: 'pointer' }}
                                                            value={quotation.status}
                                                            onChange={(e) => handleStatusChange(quotation.id, e.target.value)}
                                                            onClick={(e) => e.stopPropagation()}
                                                        >
                                                            <option value="draft" className="bg-white text-dark">Borrador</option>
                                                            <option value="sent" className="bg-white text-dark">Enviada</option>
                                                            <option value="pending" className="bg-white text-dark">Pendiente</option>
                                                            <option value="approved" className="bg-white text-dark">Aprobada</option>
                                                            <option value="rejected" className="bg-white text-dark">Rechazada</option>
                                                        </select>
                                                    )}
                                                </td>
                                                <td className="px-4 text-center">
                                                    <div className="btn-group btn-group-sm">
                                                        <button
                                                            className="btn btn-outline-info"
                                                            title="Ver Detalle"
                                                            onClick={() => navigate(`/quotations/view/${quotation.id}`)}
                                                        >
                                                            <Eye size={16} />
                                                        </button>
                                                        <button
                                                            className={`btn ${quotation.internal_notes ? 'btn-warning' : 'btn-outline-secondary'}`}
                                                            title={quotation.internal_notes ? "Ver/Editar Nota Interna" : "Agregar Nota Interna"}
                                                            onClick={() => openNoteModal(quotation)}
                                                        >
                                                            <StickyNote size={16} />
                                                        </button>
                                                        <button
                                                            className="btn btn-outline-danger"
                                                            title="Ver PDF"
                                                            onClick={() => window.open(`${BASE_URL}/index.php/Pdf_generator/quotation/${quotation.id}`, '_blank')}
                                                        >
                                                            <FileText size={16} />
                                                        </button>
                                                        <button
                                                            className="btn btn-outline-success"
                                                            title="Descargar Solicitud de Factura (Excel)"
                                                            onClick={() => openExcelModal(quotation)}
                                                        >
                                                            <FileSpreadsheet size={16} />
                                                        </button>
                                                        <button
                                                            className="btn btn-outline-warning"
                                                            title={quotation.status === 'approved' ? 'No se puede editar - Cotización aprobada' : 'Editar'}
                                                            onClick={() => navigate(`/quotations/edit/${quotation.id}`)}
                                                            disabled={quotation.status === 'approved'}
                                                            style={{ opacity: quotation.status === 'approved' ? 0.5 : 1 }}
                                                        >
                                                            <Edit size={16} />
                                                        </button>
                                                        <button
                                                            className="btn btn-outline-danger"
                                                            title={quotation.status === 'approved' ? 'No se puede eliminar - Cotización aprobada' : 'Eliminar'}
                                                            onClick={() => handleDelete(quotation.id)}
                                                            disabled={quotation.status === 'approved'}
                                                            style={{ opacity: quotation.status === 'approved' ? 0.5 : 1 }}
                                                        >
                                                            <Trash2 size={16} />
                                                        </button>
                                                    </div>
                                                </td>
                                            </tr>
                                        ))
                                    )}
                                </tbody>
                            </table>
                        </div>
                    </div>
                    {/* Paginación */}
                    {filteredQuotations.length > 0 && (
                        <div className="card-footer d-flex justify-content-between align-items-center">
                            <div className="text-muted small">
                                Mostrando {indexOfFirstItem + 1} a {Math.min(indexOfLastItem, filteredQuotations.length)} de {filteredQuotations.length} resultados
                            </div>
                            <ReactPaginate
                                previousLabel={'← Anterior'}
                                nextLabel={'Siguiente →'}
                                pageCount={Math.ceil(filteredQuotations.length / itemsPerPage)}
                                onPageChange={({ selected }) => setCurrentPage(selected + 1)}
                                forcePage={currentPage - 1}
                                containerClassName={'pagination pagination-sm mb-0'}
                                pageClassName={'page-item'}
                                pageLinkClassName={'page-link'}
                                previousClassName={'page-item'}
                                previousLinkClassName={'page-link'}
                                nextClassName={'page-item'}
                                nextLinkClassName={'page-link'}
                                activeClassName={'active'}
                                disabledClassName={'disabled'}
                                breakLabel={'...'}
                                breakClassName={'page-item'}
                                breakLinkClassName={'page-link'}
                                marginPagesDisplayed={2}
                                pageRangeDisplayed={3}
                            />
                        </div>
                    )}
                </div>
            </div>

            {/* Modal para seleccionar tipo de orden */}
            {showOrderTypeModal && (
                <div className="modal fade show d-block" style={{ backgroundColor: 'rgba(0,0,0,0.5)' }} tabIndex="-1">
                    <div className="modal-dialog modal-dialog-centered">
                        <div className="modal-content">
                            <div className="modal-header bg-primary text-white">
                                <h5 className="modal-title">
                                    <i className="fas fa-check-circle me-2"></i>
                                    Seleccionar Tipo de Orden
                                </h5>
                                <button
                                    type="button"
                                    className="btn-close btn-close-white"
                                    onClick={() => {
                                        setShowOrderTypeModal(false);
                                        setPendingApproval(null);
                                    }}
                                ></button>
                            </div>
                            <div className="modal-body">
                                <p className="mb-3">Selecciona el tipo de orden para esta cotización aprobada:</p>

                                {/* Advertencia */}
                                <div className="alert alert-warning d-flex align-items-center mb-4" role="alert">
                                    <i className="fas fa-exclamation-triangle fa-2x me-3"></i>
                                    <div>
                                        <strong>⚠️ Advertencia Importante:</strong>
                                        <p className="mb-0 mt-1">
                                            Una vez aprobada la cotización, <strong>no podrá cambiar su estado</strong>.
                                            Asegúrate de seleccionar el tipo de orden correcto.
                                        </p>
                                    </div>
                                </div>


                                <div className="row g-3">
                                    <div className="col-md-6">
                                        <div
                                            className="card h-100 border-2 hover-shadow"
                                            style={{ cursor: 'pointer' }}
                                            onClick={() => handleApproveWithOrderType('international', 'OP')}
                                        >
                                            <div className="card-body text-center p-4">
                                                <i className="fas fa-globe-americas fa-3x text-primary mb-3"></i>
                                                <h5 className="card-title">Internacional</h5>
                                                <p className="card-text text-muted mb-0">
                                                    Prefijo: <strong>OP</strong>
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                    <div className="col-md-6">
                                        <div
                                            className="card h-100 border-2 hover-shadow"
                                            style={{ cursor: 'pointer' }}
                                            onClick={() => handleApproveWithOrderType('national', 'OC')}
                                        >
                                            <div className="card-body text-center p-4">
                                                <i className="fas fa-map-marker-alt fa-3x text-success mb-3"></i>
                                                <h5 className="card-title">Nacional</h5>
                                                <p className="card-text text-muted mb-0">
                                                    Prefijo: <strong>OC</strong>
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div className="modal-footer">
                                <button
                                    type="button"
                                    className="btn btn-secondary"
                                    onClick={() => {
                                        setShowOrderTypeModal(false);
                                        setPendingApproval(null);
                                    }}
                                >
                                    <i className="fas fa-times me-2"></i>
                                    Cancelar
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            )}

            {/* Modal de éxito */}
            {showSuccessModal && (
                <div className="modal fade show d-block" style={{ backgroundColor: 'rgba(0,0,0,0.5)' }} tabIndex="-1">
                    <div className="modal-dialog modal-dialog-centered">
                        <div className="modal-content">
                            <div className="modal-header bg-success text-white">
                                <h5 className="modal-title">
                                    <i className="fas fa-check-circle me-2"></i>
                                    ¡Orden Creada Exitosamente!
                                </h5>
                                <button
                                    type="button"
                                    className="btn-close btn-close-white"
                                    onClick={() => setShowSuccessModal(false)}
                                ></button>
                            </div>
                            <div className="modal-body">
                                <div className="text-center py-3 mb-4">
                                    <i className="fas fa-check-circle text-success" style={{ fontSize: '80px' }}></i>
                                    <h4 className="mt-3 mb-0">Orden Generada Correctamente</h4>
                                </div>

                                <div className="alert alert-info mb-4">
                                    <div className="d-flex align-items-center justify-content-center mb-2">
                                        <i className="fas fa-file-alt fa-2x me-3 text-primary"></i>
                                        <div className="text-start">
                                            <small className="text-muted d-block">Número de Orden</small>
                                            <h3 className="mb-0 text-primary">{successData.orderNumber}</h3>
                                        </div>
                                    </div>
                                </div>

                                {successData.inventoryCount > 0 && (
                                    <div className="alert alert-success mb-4">
                                        <div className="d-flex align-items-center justify-content-center">
                                            <i className="fas fa-boxes fa-2x me-3"></i>
                                            <div className="text-start">
                                                <small className="text-muted d-block">Items Enviados a Pedidos</small>
                                                <h4 className="mb-0">{calculateTotalPieces(successData.items)} piezas</h4>
                                            </div>
                                        </div>
                                    </div>
                                )}

                                {/* Mostrar tabla de items que se pasaron a pedidos */}
                                {successData.items && successData.items.length > 0 && (
                                    <div className="card mb-4 border-info">
                                        <div className="card-header bg-info text-white">
                                            <h6 className="mb-0">
                                                <i className="fas fa-boxes me-2"></i>
                                                Items que se pasaron a Pedidos
                                            </h6>
                                        </div>
                                        <div className="card-body p-0">
                                            <div className="table-responsive" style={{ maxHeight: '300px', overflowY: 'auto' }}>
                                                <table className="table table-sm table-hover mb-0">
                                                    <thead className="table-light sticky-top">
                                                        <tr>
                                                            <th className="px-3 py-2">#</th>
                                                            <th className="px-3 py-2">Descripción</th>
                                                            <th className="px-3 py-2 text-center">Cantidad</th>
                                                            <th className="px-3 py-2 text-end">Precio Unit.</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        {successData.items.map((item, index) => (
                                                            <tr key={item.id || index}>
                                                                <td className="px-3 py-2 text-muted">{index + 1}</td>
                                                                <td className="px-3 py-2">
                                                                    <div className="fw-bold">{item.description || 'Sin descripción'}</div>
                                                                    {item.part_number && (
                                                                        <small className="text-muted">Parte: {item.part_number}</small>
                                                                    )}
                                                                </td>
                                                                <td className="px-3 py-2 text-center">
                                                                    <span className="badge bg-primary">{item.quantity || 0}</span>
                                                                </td>
                                                                <td className="px-3 py-2 text-end">
                                                                    ${parseFloat(item.unit_price || 0).toFixed(2)}
                                                                </td>
                                                            </tr>
                                                        ))}
                                                    </tbody>
                                                    <tfoot className="table-light">
                                                        <tr>
                                                            <td colSpan="2" className="px-3 py-2 fw-bold">
                                                                <i className="fas fa-calculator me-2"></i>
                                                                Total de Piezas:
                                                            </td>
                                                            <td className="px-3 py-2 text-center">
                                                                <span className="badge bg-success fs-6">{calculateTotalPieces(successData.items)}</span>
                                                            </td>
                                                            <td className="px-3 py-2"></td>
                                                        </tr>
                                                    </tfoot>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                )}

                                <p className="text-muted text-center mt-3">
                                    Los items han sido registrados en Pedidos con estado "Con Saldo"
                                </p>
                            </div>
                            <div className="modal-footer justify-content-center">
                                <button
                                    type="button"
                                    className="btn btn-success px-4"
                                    onClick={() => setShowSuccessModal(false)}
                                >
                                    <i className="fas fa-check me-2"></i>
                                    Entendido
                                </button>
                                <button
                                    type="button"
                                    className="btn btn-outline-primary px-4"
                                    onClick={() => {
                                        setShowSuccessModal(false);
                                        navigate('/inventory');
                                    }}
                                >
                                    <i className="fas fa-boxes me-2"></i>
                                    Ver Pedidos
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            )}

            {/* Modal selector de empresa emisora para Excel */}
            {showExcelModal && (
                <div className="modal fade show d-block" style={{ backgroundColor: 'rgba(0,0,0,0.5)' }} tabIndex="-1">
                    <div className="modal-dialog modal-dialog-centered">
                        <div className="modal-content">
                            <div className="modal-header bg-success text-white">
                                <h5 className="modal-title">
                                    <FileSpreadsheet className="me-2" size={20} />
                                    Solicitud de Factura{excelQuotation ? ` - ${excelQuotation.quotation_number}` : ''}
                                </h5>
                                <button
                                    type="button"
                                    className="btn-close btn-close-white"
                                    onClick={() => { setShowExcelModal(false); setExcelQuotation(null); }}
                                ></button>
                            </div>
                            <div className="modal-body">
                                <p className="mb-3">Selecciona la empresa emisora para generar el Excel:</p>
                                <div className="d-grid gap-2">
                                    {EMISORAS.map((emp) => (
                                        <button
                                            key={emp.key}
                                            type="button"
                                            className="btn btn-outline-success text-start py-3"
                                            onClick={() => handleDownloadExcel(emp.key)}
                                        >
                                            <FileSpreadsheet size={18} className="me-2" />
                                            {emp.name}
                                        </button>
                                    ))}
                                </div>
                            </div>
                            <div className="modal-footer">
                                <button
                                    type="button"
                                    className="btn btn-secondary"
                                    onClick={() => { setShowExcelModal(false); setExcelQuotation(null); }}
                                >
                                    Cancelar
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            )}

            {/* Modal de Notas Internas */}
            {showNoteModal && (
                <div className="modal fade show d-block" style={{ backgroundColor: 'rgba(0,0,0,0.5)' }} tabIndex="-1">
                    <div className="modal-dialog modal-dialog-centered">
                        <div className="modal-content">
                            <div className="modal-header bg-warning text-dark">
                                <h5 className="modal-title">
                                    <StickyNote className="me-2" size={20} />
                                    Nota Interna - {noteData.quotationNumber}
                                </h5>
                                <button
                                    type="button"
                                    className="btn-close"
                                    onClick={() => setShowNoteModal(false)}
                                ></button>
                            </div>
                            <div className="modal-body">
                                <p className="text-muted small mb-2">
                                    Esta nota es para uso interno y no será visible para el cliente en el PDF.
                                </p>
                                <textarea
                                    className="form-control"
                                    rows="5"
                                    placeholder="Escribe una nota interna..."
                                    value={noteData.content}
                                    onChange={(e) => setNoteData(prev => ({ ...prev, content: e.target.value }))}
                                    autoFocus
                                ></textarea>
                            </div>
                            <div className="modal-footer">
                                <button
                                    type="button"
                                    className="btn btn-secondary"
                                    onClick={() => setShowNoteModal(false)}
                                >
                                    Cancelar
                                </button>
                                <button
                                    type="button"
                                    className="btn btn-primary"
                                    onClick={handleSaveInternalNote}
                                >
                                    Guardar Nota
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            )}
        </>
    );
};

export default Quotations;
