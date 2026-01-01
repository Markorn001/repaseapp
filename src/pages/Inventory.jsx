import React, { useEffect, useState } from 'react';
import { useNavigate } from 'react-router-dom';
import { Search, Package, TrendingUp, AlertCircle, CheckCircle, XCircle } from 'lucide-react';
import { API_URL } from '../config';
import ReactPaginate from 'react-paginate';

const Inventory = () => {
    const navigate = useNavigate();
    const [inventory, setInventory] = useState([]);
    const [clients, setClients] = useState([]);
    const [stats, setStats] = useState(null);
    const [loading, setLoading] = useState(true);
    const [searchTerm, setSearchTerm] = useState('');
    const [statusFilter, setStatusFilter] = useState('');
    const [clientFilter, setClientFilter] = useState('');

    // Pagination state
    const [currentPage, setCurrentPage] = useState(1);
    const [itemsPerPage] = useState(15);

    useEffect(() => {
        fetchInventory();
        fetchStats();
        fetchClients();
    }, [statusFilter]);

    useEffect(() => {
        setCurrentPage(1);
    }, [searchTerm, statusFilter, clientFilter]);

    const fetchInventory = async () => {
        try {
            let url = `${API_URL}/get_inventory`;
            const params = new URLSearchParams();
            if (statusFilter) params.append('status', statusFilter);
            if (params.toString()) url += `?${params.toString()}`;

            const response = await fetch(url);
            const data = await response.json();
            setInventory(data);
        } catch (error) {
            console.error('Error fetching inventory:', error);
        } finally {
            setLoading(false);
        }
    };

    const fetchStats = async () => {
        try {
            const response = await fetch(`${API_URL}/get_inventory_stats`);
            const data = await response.json();
            setStats(data);
        } catch (error) {
            console.error('Error fetching stats:', error);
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
            in_stock: { label: 'En Stock', class: 'bg-success', icon: CheckCircle },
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

        return matchesSearch && matchesClient;
    });

    // Pagination calculations
    const indexOfLastItem = currentPage * itemsPerPage;
    const indexOfFirstItem = indexOfLastItem - itemsPerPage;
    const currentItems = filteredInventory.slice(indexOfFirstItem, indexOfLastItem);
    const pageCount = Math.ceil(filteredInventory.length / itemsPerPage);

    return (
        <div className="container-fluid">
            <div className="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h1 className="h3 mb-0 text-gray-800">📦 Inventario</h1>
                    <p className="text-muted">Gestiona el inventario de piezas aprobadas</p>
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
                                            Total Items
                                        </div>
                                        <div className="h5 mb-0 font-weight-bold text-gray-800">{stats.total}</div>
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
                                            En Stock
                                        </div>
                                        <div className="h5 mb-0 font-weight-bold text-gray-800">{stats.in_stock}</div>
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
                                            Pendientes
                                        </div>
                                        <div className="h5 mb-0 font-weight-bold text-gray-800">{stats.pending}</div>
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
                        <div className="col-md-4 mb-3">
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
                        <div className="col-md-4 mb-3">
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
                        <div className="col-md-4 mb-3">
                            <select
                                className="form-select"
                                value={statusFilter}
                                onChange={(e) => setStatusFilter(e.target.value)}
                            >
                                <option value="">Todos los estados</option>
                                <option value="pending">Pendiente</option>
                                <option value="in_stock">En Stock</option>
                                <option value="reserved">Reservado</option>
                                <option value="sold">Vendido</option>
                                <option value="cancelled">Cancelado</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>

            {/* Inventory Table */}
            <div className="card shadow mb-4">
                <div className="card-header py-3">
                    <h6 className="m-0 font-weight-bold text-primary">Lista de Inventario</h6>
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
                                    <th>Cantidad</th>
                                    <th>Precio Unit.</th>
                                    <th>Total</th>
                                    <th>Cliente</th>
                                    <th>Estado</th>
                                    <th>Fecha</th>
                                </tr>
                            </thead>
                            <tbody>
                                {loading ? (
                                    <tr>
                                        <td colSpan="11" className="text-center py-4">
                                            <div className="spinner-border text-primary" role="status">
                                                <span className="visually-hidden">Cargando...</span>
                                            </div>
                                        </td>
                                    </tr>
                                ) : currentItems.length === 0 ? (
                                    <tr>
                                        <td colSpan="11" className="text-center py-4 text-muted">
                                            No hay items en el inventario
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
                                            <td className="text-center">{item.quantity}</td>
                                            <td className="text-end">
                                                ${parseFloat(item.unit_price || 0).toLocaleString('es-MX', { minimumFractionDigits: 2 })}
                                            </td>
                                            <td className="text-end fw-bold">
                                                ${parseFloat(item.total_price || 0).toLocaleString('es-MX', { minimumFractionDigits: 2 })}
                                            </td>
                                            <td>{item.client_name || '-'}</td>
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
