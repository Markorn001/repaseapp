import React, { useEffect, useState, useMemo } from 'react';
import { useNavigate } from 'react-router-dom';
import { Search, Package, TrendingUp, AlertCircle, CheckCircle, XCircle } from 'lucide-react';
import { API_URL } from '../config';
import ReactPaginate from 'react-paginate';

const Inventory = () => {
    const navigate = useNavigate();
    const [inventory, setInventory] = useState([]);
    const [clients, setClients] = useState([]);
    const [loading, setLoading] = useState(true);
    const [searchTerm, setSearchTerm] = useState('');
    const [statusFilter, setStatusFilter] = useState('');
    const [clientFilter, setClientFilter] = useState('');
    const [showOnlyStock, setShowOnlyStock] = useState(true);

    // Pagination state
    const [currentPage, setCurrentPage] = useState(1);
    const [itemsPerPage] = useState(15);

    useEffect(() => {
        fetchInventory();
        fetchClients();
    }, [statusFilter]);

    useEffect(() => {
        setCurrentPage(1);
    }, [searchTerm, statusFilter, clientFilter, showOnlyStock]);

    const fetchInventory = async () => {
        try {
            let url = `${API_URL}/get_inventory`;
            const params = new URLSearchParams();
            if (statusFilter) params.append('status', statusFilter);
            if (params.toString()) url += `?${params.toString()}`;

            const response = await fetch(url, {
                credentials: 'include', // necesario para que el backend conozca el vendedor actual
            });
            const data = await response.json();
            setInventory(data);
        } catch (error) {
            console.error('Error fetching inventory:', error);
        } finally {
            setLoading(false);
        }
    };

    const fetchClients = async () => {
        try {
            const response = await fetch(`${API_URL}/get_clients`);
            const data = await response.json();
            setClients(data);
        } catch (error) {
            console.error('Error fetching clients:', error);
        }
    };

    const getStatusBadge = (status) => {
        const statusConfig = {
            pending: { label: 'Pendiente', class: 'bg-warning', icon: AlertCircle },
            in_stock: { label: 'Con Saldo', class: 'bg-success', icon: CheckCircle },
            reserved: { label: 'Reservado', class: 'bg-info', icon: Package },
            sold: { label: 'Vendido', class: 'bg-primary', icon: TrendingUp },
            cancelled: { label: 'Cancelado', class: 'bg-danger', icon: XCircle }
        };

        const config = statusConfig[status] || statusConfig.pending;
        const Icon = config.icon;

        return (
            <span className={`badge ${config.class} d-inline-flex align-items-center gap-1`}>
                <Icon size={14} />
                {config.label}
            </span>
        );
    };

    const filteredInventory = inventory.filter(item => {
        // Filtro de búsqueda
        const matchesSearch = !searchTerm ||
            item.item_description.toLowerCase().includes(searchTerm.toLowerCase()) ||
            (item.part_number && item.part_number.toLowerCase().includes(searchTerm.toLowerCase())) ||
            item.order_number.toLowerCase().includes(searchTerm.toLowerCase()) ||
            (item.brand && item.brand.toLowerCase().includes(searchTerm.toLowerCase())) ||
            (item.client_name && item.client_name.toLowerCase().includes(searchTerm.toLowerCase()));

        // Filtro de cliente
        const matchesClient = !clientFilter || item.client_id == clientFilter;

        // Filtro de stock disponible
        const availableQuantity = parseInt(item.quantity) - (parseInt(item.quantity_delivered) || 0);
        const matchesStock = !showOnlyStock || availableQuantity > 0;

        return matchesSearch && matchesClient && matchesStock;
    });

    // Pagination calculations
    const indexOfLastItem = currentPage * itemsPerPage;
    const indexOfFirstItem = indexOfLastItem - itemsPerPage;
    const currentItems = filteredInventory.slice(indexOfFirstItem, indexOfLastItem);
    const pageCount = Math.ceil(filteredInventory.length / itemsPerPage);

    // Calculate dynamic stats based on filtered results
    const stats = useMemo(() => {
        return filteredInventory.reduce((acc, item) => {
            const qty = parseInt(item.quantity) || 0;
            const delivered = parseInt(item.quantity_delivered) || 0;
            const available = Math.max(0, qty - delivered);
            const price = parseFloat(item.unit_price) || 0;

            acc.requested_items += qty;
            acc.delivered_items += delivered;
            acc.pending_items += available;
            acc.total_value += (available * price);

            return acc;
        }, { requested_items: 0, delivered_items: 0, pending_items: 0, total_value: 0 });
    }, [filteredInventory]);

    return (
        <div className="container-fluid">
            <div className="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h1 className="h3 mb-0 text-gray-800">📦 Pedidos</h1>
                    <p className="text-muted">Gestiona los pedidos de piezas aprobadas</p>
                </div>
            </div>

            {/* Stats Cards */}
            {stats && (
                <div className="row mb-4">
                    <div className="col-xl-3 col-md-6 mb-4">
                        <div className="card border-left-primary shadow h-100 py-2">
                            <div className="card-body">
                                <div className="row no-gutters align-items-center">
                                    <div className="col mr-2">
                                        <div className="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                            Items Solicitados
                                        </div>
                                        <div className="h5 mb-0 font-weight-bold text-gray-800">{stats.requested_items}</div>
                                    </div>
                                    <div className="col-auto">
                                        <Package className="text-gray-300" size={32} />
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div className="col-xl-3 col-md-6 mb-4">
                        <div className="card border-left-success shadow h-100 py-2">
                            <div className="card-body">
                                <div className="row no-gutters align-items-center">
                                    <div className="col mr-2">
                                        <div className="text-xs font-weight-bold text-success text-uppercase mb-1">
                                            Items Entregados
                                        </div>
                                        <div className="h5 mb-0 font-weight-bold text-gray-800">{stats.delivered_items}</div>
                                    </div>
                                    <div className="col-auto">
                                        <CheckCircle className="text-gray-300" size={32} />
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div className="col-xl-3 col-md-6 mb-4">
                        <div className="card border-left-warning shadow h-100 py-2">
                            <div className="card-body">
                                <div className="row no-gutters align-items-center">
                                    <div className="col mr-2">
                                        <div className="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                            Items Pendientes
                                        </div>
                                        <div className="h5 mb-0 font-weight-bold text-gray-800">{stats.pending_items}</div>
                                    </div>
                                    <div className="col-auto">
                                        <AlertCircle className="text-gray-300" size={32} />
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div className="col-xl-3 col-md-6 mb-4">
                        <div className="card border-left-info shadow h-100 py-2">
                            <div className="card-body">
                                <div className="row no-gutters align-items-center">
                                    <div className="col mr-2">
                                        <div className="text-xs font-weight-bold text-info text-uppercase mb-1">
                                            Valor Total
                                        </div>
                                        <div className="h5 mb-0 font-weight-bold text-gray-800">
                                            ${parseFloat(stats.total_value || 0).toLocaleString('es-MX', { minimumFractionDigits: 2 })}
                                        </div>
                                    </div>
                                    <div className="col-auto">
                                        <TrendingUp className="text-gray-300" size={32} />
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            )}

            {/* Filters */}
            <div className="card shadow mb-4">
                <div className="card-body">
                    <div className="row">
                        <div className="col-md-3 mb-3">
                            <div className="input-group">
                                <span className="input-group-text">
                                    <Search size={20} />
                                </span>
                                <input
                                    type="text"
                                    className="form-control"
                                    placeholder="Buscar por descripción, parte, orden, cliente..."
                                    value={searchTerm}
                                    onChange={(e) => setSearchTerm(e.target.value)}
                                />
                            </div>
                        </div>
                        <div className="col-md-3 mb-3">
                            <select
                                className="form-select"
                                value={clientFilter}
                                onChange={(e) => setClientFilter(e.target.value)}
                            >
                                <option value="">Todos los clientes</option>
                                {clients.map(client => (
                                    <option key={client.id} value={client.id}>
                                        {client.nombre} {client.empresa ? `- ${client.empresa}` : ''}
                                    </option>
                                ))}
                            </select>
                        </div>
                        <div className="col-md-3 mb-3">
                            <select
                                className="form-select"
                                value={statusFilter}
                                onChange={(e) => setStatusFilter(e.target.value)}
                            >
                                <option value="">Todos los estados</option>
                                <option value="pending">Pendiente</option>
                                <option value="in_stock">Con Saldo</option>
                                <option value="reserved">Reservado</option>
                                <option value="sold">Vendido</option>
                                <option value="cancelled">Cancelado</option>
                            </select>
                        </div>
                        <div className="col-md-3 mb-3">
                            <div className="d-flex align-items-center h-100">
                                <div className="form-check form-switch">
                                    <input
                                        className="form-check-input"
                                        type="checkbox"
                                        role="switch"
                                        id="stockToggle"
                                        checked={showOnlyStock}
                                        onChange={(e) => setShowOnlyStock(e.target.checked)}
                                        style={{ width: '3em', height: '1.5em', cursor: 'pointer' }}
                                    />
                                    <label className="form-check-label ms-2 fw-bold" htmlFor="stockToggle" style={{ cursor: 'pointer' }}>
                                        <CheckCircle size={18} className="me-1 text-success" />
                                        Pedidos Pendientes
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {/* Inventory Table */}
            <div className="card shadow mb-4">
                <div className="card-header py-3">
                    <h6 className="m-0 font-weight-bold text-primary">Lista de Pedidos</h6>
                </div>
                <div className="card-body">
                    <div className="table-responsive">
                        <table className="table table-bordered table-hover">
                            <thead className="table-light">
                                <tr>
                                    <th>ID</th>
                                    <th>Orden</th>
                                    <th>Descripción</th>
                                    <th>No. Parte</th>
                                    <th>Marca</th>
                                    <th>Cantidad Total</th>
                                    <th>Entregadas</th>
                                    <th>Pendiente</th>
                                    <th>Precio Unit.</th>
                                    <th>Total</th>
                                    <th>Cliente</th>
                                    <th>Vendedor</th>
                                    <th>Estado</th>
                                    <th>Fecha</th>
                                </tr>
                            </thead>
                            <tbody>
                                {loading ? (
                                    <tr>
                                        <td colSpan="14" className="text-center py-4">
                                            <div className="spinner-border text-primary" role="status">
                                                <span className="visually-hidden">Cargando...</span>
                                            </div>
                                        </td>
                                    </tr>
                                ) : currentItems.length === 0 ? (
                                    <tr>
                                        <td colSpan="14" className="text-center py-4 text-muted">
                                            No hay items en los pedidos
                                        </td>
                                    </tr>
                                ) : (
                                    currentItems.map((item) => (
                                        <tr key={item.id}>
                                            <td className="fw-bold">#{item.id}</td>
                                            <td>
                                                <span className="badge bg-info">{item.order_number}</span>
                                            </td>
                                            <td>{item.item_description}</td>
                                            <td className="text-muted">{item.part_number || '-'}</td>
                                            <td>{item.brand || '-'}</td>
                                            <td className="text-center fw-bold">{item.quantity}</td>
                                            <td className="text-center text-success fw-bold">
                                                {parseInt(item.quantity_delivered) || 0}
                                            </td>
                                            <td className="text-center text-danger fw-bold">
                                                {parseInt(item.quantity) - (parseInt(item.quantity_delivered) || 0)}
                                            </td>
                                            <td className="text-end">
                                                ${parseFloat(item.unit_price || 0).toLocaleString('es-MX', { minimumFractionDigits: 2 })}
                                            </td>
                                            <td className="text-end fw-bold">
                                                ${((parseInt(item.quantity) - (parseInt(item.quantity_delivered) || 0)) * parseFloat(item.unit_price || 0)).toLocaleString('es-MX', { minimumFractionDigits: 2 })}
                                            </td>
                                            <td>{item.client_name || '-'}</td>
                                            <td>{item.created_by_name || '-'}</td>
                                            <td>{getStatusBadge(item.status)}</td>
                                            <td className="text-muted small">
                                                {new Date(item.created_at).toLocaleDateString('es-MX')}
                                            </td>
                                        </tr>
                                    ))
                                )}
                            </tbody>
                        </table>
                    </div>

                    {/* Pagination */}
                    {pageCount > 1 && (
                        <div className="d-flex justify-content-between align-items-center mt-3">
                            <div className="text-muted">
                                Mostrando {indexOfFirstItem + 1} a {Math.min(indexOfLastItem, filteredInventory.length)} de {filteredInventory.length} items
                            </div>
                            <ReactPaginate
                                previousLabel={'← Anterior'}
                                nextLabel={'Siguiente →'}
                                pageCount={pageCount}
                                onPageChange={({ selected }) => setCurrentPage(selected + 1)}
                                containerClassName={'pagination mb-0'}
                                pageClassName={'page-item'}
                                pageLinkClassName={'page-link'}
                                previousClassName={'page-item'}
                                previousLinkClassName={'page-link'}
                                nextClassName={'page-item'}
                                nextLinkClassName={'page-link'}
                                activeClassName={'active'}
                                disabledClassName={'disabled'}
                                forcePage={currentPage - 1}
                            />
                        </div>
                    )}
                </div>
            </div>
        </div>
    );
};

export default Inventory;
