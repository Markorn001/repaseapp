import React, { useEffect, useState } from 'react';
import { useNavigate } from 'react-router-dom';
import { Eye, Edit, FileText, Calendar, User, Package, Download, StickyNote } from 'lucide-react';
import { API_URL, BASE_URL } from '../config';
import ReactPaginate from 'react-paginate';

import { generateProfessionalOrderExcel } from '../utils/excelGenerator';

const Orders = () => {
    const navigate = useNavigate();
    const [orders, setOrders] = useState([]);
    const [loading, setLoading] = useState(true);
    const [filters, setFilters] = useState({
        search: '',
        order_type: '',
        date_from: '',
        date_to: ''
    });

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
        fetchOrders();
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
                        <div className="col-md-3 d-flex align-items-end">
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
                                    <th className="py-3 px-4 text-center">Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                {loading ? (
                                    <tr>
                                        <td colSpan="9" className="text-center py-5 text-muted">
                                            <div className="spinner-border text-primary me-2" role="status">
                                                <span className="visually-hidden">Loading...</span>
                                            </div>
                                            Cargando...
                                        </td>
                                    </tr>
                                ) : filteredOrders.length === 0 ? (
                                    <tr>
                                        <td colSpan="9" className="text-center py-5 text-muted">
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
                                                <div className="fw-bold">{order.client_name}</div>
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
