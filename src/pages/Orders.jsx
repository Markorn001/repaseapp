import React, { useEffect, useState } from 'react';
import { useNavigate } from 'react-router-dom';
import { Eye, Edit, FileText, Calendar, User, Package, Download, StickyNote, Truck } from 'lucide-react';
import { API_URL, BASE_URL } from '../config';
import ClientLink from '../components/common/ClientLink';
import ReactPaginate from 'react-paginate';

import { generateProfessionalOrderExcel } from '../utils/excelGenerator';

const DELIVERY_STATUS = {
    pending: { label: 'Pendiente', badge: 'bg-warning-subtle text-warning-emphasis' },
    in_process: { label: 'En proceso', badge: 'bg-info-subtle text-info-emphasis' },
    delivered: { label: 'Entregada', badge: 'bg-success-subtle text-success-emphasis' },
};

const Orders = () => {
    const navigate = useNavigate();
    const [orders, setOrders] = useState([]);
    const [loading, setLoading] = useState(true);
    const [filters, setFilters] = useState({
        search: '',
        order_type: '',
        date_from: '',
        date_to: '',
        delivery_status: 'active'
    });

    // Modal "Dar salida": pide el número de orden y la marca como entregada
    const [exitModal, setExitModal] = useState(null); // null = cerrado; { order_number }
    const [savingExit, setSavingExit] = useState(false);

    // Modal state for internal notes
    const [showNoteModal, setShowNoteModal] = useState(false);
    const [noteData, setNoteData] = useState({ id: null, content: '', orderNumber: '' });

    useEffect(() => {
        fetchOrders();
    }, []);

    const fetchOrders = async () => {
        try {
            const params = new URLSearchParams();
            if (filters.search) params.append('search', filters.search);
            if (filters.order_type) params.append('order_type', filters.order_type);
            if (filters.date_from) params.append('date_from', filters.date_from);
            if (filters.date_to) params.append('date_to', filters.date_to);
            if (filters.delivery_status) params.append('delivery_status', filters.delivery_status);

            const response = await fetch(`${API_URL}/get_orders?${params.toString()}`, {
                credentials: 'include',
            });
            const data = await response.json();
            setOrders(data);
        } catch (error) {
            console.error('Error fetching orders:', error);
        } finally {
            setLoading(false);
        }
    };

    const handleFilterChange = (key, value) => {
        setFilters(prev => ({ ...prev, [key]: value }));
    };

    const handleSearch = () => {
        setLoading(true);
        fetchOrders();
    };

    const updateDeliveryStatus = async (orderNumber, status) => {
        const response = await fetch(`${API_URL}/set_order_delivery_status`, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            credentials: 'include',
            body: JSON.stringify({ order_number: orderNumber, status })
        });
        const data = await response.json();
        if (!data.success) throw new Error(data.message || 'Error al actualizar');
        // En la vista de activas, las entregadas desaparecen de la lista
        setOrders(prev => {
            const updated = prev.map(o => o.order_number === orderNumber ? { ...o, delivery_status: status } : o);
            if (filters.delivery_status === 'active' && status === 'delivered') return updated.filter(o => o.order_number !== orderNumber);
            if (!['active', 'all', ''].includes(filters.delivery_status) && filters.delivery_status !== status) return updated.filter(o => o.order_number !== orderNumber);
            return updated;
        });
        return data;
    };

    const handleConfirmExit = async (e) => {
        e.preventDefault();
        const orderNumber = (exitModal?.order_number || '').trim();
        if (!orderNumber) return;
        setSavingExit(true);
        try {
            const data = await updateDeliveryStatus(orderNumber, 'delivered');
            setExitModal(null);
            alert(data.message);
        } catch (error) {
            alert(error.message);
        } finally {
            setSavingExit(false);
        }
    };

    const handleStatusChange = async (order, status) => {
        try {
            await updateDeliveryStatus(order.order_number, status);
        } catch (error) {
            alert(error.message);
        }
    };

    const openNoteModal = (order) => {
        setNoteData({
            id: order.id,
            content: order.internal_notes || '',
            orderNumber: order.order_number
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
                setOrders(prev => prev.map(o => o.id === noteData.id ? { ...o, internal_notes: noteData.content } : o));
                setShowNoteModal(false);
            } else {
                alert('Error al guardar nota: ' + data.message);
            }
        } catch (error) {
            console.error('Error saving note:', error);
            alert('Error de conexión');
        }
    };

    const filteredOrders = orders;

    // Pagination state
    const [currentPage, setCurrentPage] = useState(1);
    const [itemsPerPage] = useState(10);

    // Reset page when filters change
    useEffect(() => {
        setCurrentPage(1);
    }, [filters]);

    // Pagination calculations
    const indexOfLastItem = currentPage * itemsPerPage;
    const indexOfFirstItem = indexOfLastItem - itemsPerPage;
    const currentItems = filteredOrders.slice(indexOfFirstItem, indexOfLastItem);

    const getOrderTypeBadge = (orderType) => {
        if (orderType === 'international') {
            return <span className="badge bg-primary">Internacional</span>;
        } else if (orderType === 'national') {
            return <span className="badge bg-success">Nacional</span>;
        }
        return <span className="badge bg-secondary">N/A</span>;
    };
    const downloadExcel = async (orderId) => {
        try {
            // Obtener los datos completos de la orden
            const response = await fetch(`${API_URL}/get_order/${orderId}`, {
                credentials: 'include',
            });
            const order = await response.json();

            if (order.error) {
                alert('Error al obtener datos de la orden');
                return;
            }

            // Usar la utilidad para generar el Excel con formato profesional
            generateProfessionalOrderExcel(order);
        } catch (error) {
            console.error('Error al generar Excel:', error);
            alert('Error al generar el archivo Excel');
        }
    };



    return (
        <div className="container-fluid">
            <div className="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h1 className="h3 mb-0 text-gray-800">Solicitudes de Compra</h1>
                    <p className="text-muted mb-0">Gestiona las solicitudes de compra (cotizaciones aprobadas)</p>
                </div>
                <button className="btn btn-primary" onClick={() => setExitModal({ order_number: '' })}>
                    <Truck size={18} className="me-2" />
                    Dar salida
                </button>
            </div>

            {/* Filtros */}
            <div className="card shadow-sm mb-4">
                <div className="card-header bg-light">
                    <h5 className="card-title mb-0">
                        <i className="fas fa-filter me-2"></i>
                        Filtros de Búsqueda
                    </h5>
                </div>
                <div className="card-body">
                    <div className="row g-3">
                        <div className="col-md-2">
                            <label className="form-label">Estatus</label>
                            <select
                                className="form-select"
                                value={filters.delivery_status}
                                onChange={(e) => handleFilterChange('delivery_status', e.target.value)}
                            >
                                <option value="active">Activas (pendientes y en proceso)</option>
                                <option value="pending">Pendientes</option>
                                <option value="in_process">En proceso</option>
                                <option value="delivered">Entregadas</option>
                                <option value="all">Todas</option>
                            </select>
                        </div>
                        <div className="col-md-3">
                            <label className="form-label">Búsqueda General</label>
                            <input
                                type="text"
                                className="form-control"
                                placeholder="Numero, cliente, empresa..."
                                value={filters.search}
                                onChange={(e) => handleFilterChange('search', e.target.value)}
                            />
                        </div>
                        <div className="col-md-2">
                            <label className="form-label">Tipo de Orden</label>
                            <select
                                className="form-select"
                                value={filters.order_type}
                                onChange={(e) => handleFilterChange('order_type', e.target.value)}
                            >
                                <option value="">Todos</option>
                                <option value="international">Internacional</option>
                                <option value="national">Nacional</option>
                            </select>
                        </div>
                        <div className="col-md-2">
                            <label className="form-label">Fecha Desde</label>
                            <input
                                type="date"
                                className="form-control"
                                value={filters.date_from}
                                onChange={(e) => handleFilterChange('date_from', e.target.value)}
                            />
                        </div>
                        <div className="col-md-2">
                            <label className="form-label">Fecha Hasta</label>
                            <input
                                type="date"
                                className="form-control"
                                value={filters.date_to}
                                onChange={(e) => handleFilterChange('date_to', e.target.value)}
                            />
                        </div>
                        <div className="col-md-1 d-flex align-items-end">
                            <button className="btn btn-primary w-100" onClick={handleSearch}>
                                <i className="fas fa-search me-2"></i>
                                Buscar
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <div className="card shadow-sm">
                <div className="card-header bg-primary text-white">
                    <h5 className="card-title mb-0">
                        <Package size={20} className="me-2" />
                        Lista de Solicitudes de Compra
                    </h5>
                </div>
                <div className="card-body p-0">
                    <div className="table-responsive">
                        <table className="table table-hover table-striped mb-0 align-middle">
                            <thead className="table-light">
                                <tr>
                                    <th className="py-3 px-4">Número de Orden</th>
                                    <th className="py-3 px-4">Proveedor</th>
                                    <th className="py-3 px-4">Cliente / Empresa</th>
                                    <th className="py-3 px-4">Marca</th>
                                    <th className="py-3 px-4">Tipo</th>
                                    <th className="py-3 px-4">Fecha</th>
                                    <th className="py-3 px-4">Total Cliente</th>
                                    <th className="py-3 px-4">Total Proveedor</th>
                                    <th className="py-3 px-4">Creado por</th>
                                    <th className="py-3 px-4">Estatus</th>
                                    <th className="py-3 px-4 text-center">Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                {loading ? (
                                    <tr>
                                        <td colSpan="11" className="text-center py-5 text-muted">
                                            <div className="spinner-border text-primary me-2" role="status">
                                                <span className="visually-hidden">Loading...</span>
                                            </div>
                                            Cargando...
                                        </td>
                                    </tr>
                                ) : filteredOrders.length === 0 ? (
                                    <tr>
                                        <td colSpan="11" className="text-center py-5 text-muted">
                                            No hay solicitudes de compra registradas aún.
                                        </td>
                                    </tr>
                                ) : (
                                    currentItems.map((order) => (
                                        <tr key={order.id}>
                                            <td className="px-4 fw-bold text-primary">
                                                <Package size={14} className="me-1" />
                                                {order.order_number}
                                            </td>
                                            <td className="px-4">
                                                {order.supplier_name ? (
                                                    <span className="fw-bold text-dark">{order.supplier_name}</span>
                                                ) : (
                                                    <span className="text-muted small italic">Sin asignar</span>
                                                )}
                                            </td>
                                            <td className="px-4">
                                                <div className="fw-bold"><ClientLink clientId={order.client_id}>{order.client_name}</ClientLink></div>
                                                {order.client_company && (
                                                    <div className="text-muted small">
                                                        {order.client_company}
                                                    </div>
                                                )}
                                            </td>
                                            <td className="px-4 small">{order.brand || 'N/A'}</td>
                                            <td className="px-4">{getOrderTypeBadge(order.order_type)}</td>
                                            <td className="px-4 small">
                                                <div className="d-flex align-items-center gap-1">
                                                    <Calendar size={14} />
                                                    {new Date(order.quotation_date).toLocaleDateString()}
                                                </div>
                                            </td>
                                            <td className="px-4 fw-bold text-success">
                                                ${parseFloat(order.total).toFixed(2)} {order.currency}
                                            </td>
                                            <td className="px-4 fw-bold text-danger">
                                                ${parseFloat(order.total_supplier || 0).toFixed(2)} {order.order_currency || order.currency}
                                            </td>
                                            <td className="px-4 small">
                                                <div className="d-flex align-items-center gap-1">
                                                    <User size={14} />
                                                    {order.created_by_name || 'Sistema'}
                                                </div>
                                            </td>
                                            <td className="px-4">
                                                {order.delivery_status === 'delivered' ? (
                                                    <span className={`badge ${DELIVERY_STATUS.delivered.badge}`} title={order.delivered_at ? `Salida: ${order.delivered_at}` : ''}>
                                                        {DELIVERY_STATUS.delivered.label}
                                                    </span>
                                                ) : (
                                                    <select
                                                        className="form-select form-select-sm"
                                                        style={{ minWidth: 120 }}
                                                        value={order.delivery_status || 'pending'}
                                                        onChange={(e) => handleStatusChange(order, e.target.value)}
                                                    >
                                                        <option value="pending">Pendiente</option>
                                                        <option value="in_process">En proceso</option>
                                                    </select>
                                                )}
                                            </td>
                                            <td className="px-4 text-center">
                                                <div className="btn-group btn-group-sm">
                                                    <button
                                                        className="btn btn-outline-info"
                                                        title="Ver Detalle"
                                                        onClick={() => navigate(`/orders/view/${order.id}`)}
                                                    >
                                                        <Eye size={16} />
                                                    </button>
                                                    <button
                                                        className="btn btn-outline-warning"
                                                        title="Editar"
                                                        onClick={() => navigate(`/orders/edit/${order.id}`)}
                                                    >
                                                        <Edit size={16} />
                                                    </button>
                                                    <button
                                                        className={`btn ${order.internal_notes ? 'btn-warning' : 'btn-outline-secondary'}`}
                                                        title={order.internal_notes ? "Ver/Editar Nota Interna" : "Agregar Nota Interna"}
                                                        onClick={() => openNoteModal(order)}
                                                    >
                                                        <StickyNote size={16} />
                                                    </button>

                                                    <button
                                                        className="btn btn-outline-success"
                                                        title={!order.order_supplier_id ? "Asigne un proveedor para descargar" : "Excel Profesional"}
                                                        onClick={() => downloadExcel(order.id)}
                                                        disabled={!order.order_supplier_id}
                                                        style={{ opacity: !order.order_supplier_id ? 0.5 : 1 }}
                                                    >
                                                        <Download size={16} />
                                                    </button>
                                                    {order.delivery_status !== 'delivered' ? (
                                                        <button
                                                            className="btn btn-outline-primary"
                                                            title="Dar salida"
                                                            onClick={() => setExitModal({ order_number: order.order_number })}
                                                        >
                                                            <Truck size={16} />
                                                        </button>
                                                    ) : (
                                                        <button
                                                            className="btn btn-outline-secondary"
                                                            title="Regresar a pendiente"
                                                            onClick={() => handleStatusChange(order, 'pending')}
                                                        >
                                                            ↺
                                                        </button>
                                                    )}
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
                {filteredOrders.length > 0 && (
                    <div className="card-footer d-flex justify-content-between align-items-center">
                        <div className="text-muted small">
                            Mostrando {indexOfFirstItem + 1} a {Math.min(indexOfLastItem, filteredOrders.length)} de {filteredOrders.length} resultados
                        </div>
                        <ReactPaginate
                            previousLabel={'← Anterior'}
                            nextLabel={'Siguiente →'}
                            pageCount={Math.ceil(filteredOrders.length / itemsPerPage)}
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

            {/* Modal Dar salida */}
            {exitModal && (
                <div className="modal fade show d-block" style={{ backgroundColor: 'rgba(0,0,0,0.5)' }} tabIndex="-1">
                    <div className="modal-dialog modal-dialog-centered">
                        <form className="modal-content" onSubmit={handleConfirmExit}>
                            <div className="modal-header">
                                <h5 className="modal-title">
                                    <Truck className="me-2" size={20} />
                                    Dar salida
                                </h5>
                                <button type="button" className="btn-close" onClick={() => setExitModal(null)}></button>
                            </div>
                            <div className="modal-body">
                                <label className="form-label fw-semibold">¿A qué número de orden quieres darle salida?</label>
                                <input
                                    className="form-control"
                                    list="active-order-numbers"
                                    placeholder="Ej. N-0001"
                                    value={exitModal.order_number}
                                    onChange={(e) => setExitModal({ order_number: e.target.value })}
                                    autoFocus
                                    required
                                />
                                <datalist id="active-order-numbers">
                                    {orders.filter(o => o.delivery_status !== 'delivered').map(o => (
                                        <option key={o.id} value={o.order_number}>{o.client_company || o.client_name}</option>
                                    ))}
                                </datalist>
                                <div className="form-text">
                                    La orden se marcará como entregada y dejará de aparecer en la lista de solicitudes de compra activas.
                                    Puedes consultarla con el filtro "Entregadas".
                                </div>
                            </div>
                            <div className="modal-footer">
                                <button type="button" className="btn btn-secondary" onClick={() => setExitModal(null)}>Cancelar</button>
                                <button type="submit" className="btn btn-primary" disabled={savingExit || !exitModal.order_number.trim()}>
                                    {savingExit ? 'Guardando...' : 'Dar salida'}
                                </button>
                            </div>
                        </form>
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
                                    Nota Interna - {noteData.orderNumber}
                                </h5>
                                <button
                                    type="button"
                                    className="btn-close"
                                    onClick={() => setShowNoteModal(false)}
                                ></button>
                            </div>
                            <div className="modal-body">
                                <p className="text-muted small mb-2">
                                    Esta nota es para uso interno y no será visible en la orden de compra impresa.
                                </p>
                                <textarea
                                    className="form-control"
                                    rows="5"
                                    placeholder="Escribe una nota interna para esta orden..."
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
        </div>
    );
};

export default Orders;
