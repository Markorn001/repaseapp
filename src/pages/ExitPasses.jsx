import React, { useEffect, useState } from 'react';
import { Plus, Package, TrendingUp, CheckCircle, Truck, Save, Trash2, Printer, Search } from 'lucide-react';
import { API_URL } from '../config';
import ClientLink from '../components/common/ClientLink';

const ExitPasses = () => {

    // Main Data States
    const [clientsSummary, setClientsSummary] = useState([]);
    const [passes, setPasses] = useState([]);
    const [loading, setLoading] = useState(true);
    const [showPendingOnly, setShowPendingOnly] = useState(true);
    const [clientSearch, setClientSearch] = useState('');

    const handleDownloadPdf = (id) => {
        const baseUrl = API_URL.replace('/api', '');
        window.open(`${baseUrl}/ExitPassPdf/index/${id}`, '_blank');
    };

    // Modal States
    const [showCreateModal, setShowCreateModal] = useState(false);
    const [showSuccessModal, setShowSuccessModal] = useState(false);

    // Form States
    const [selectedClient, setSelectedClient] = useState(null);
    const [inventory, setInventory] = useState([]);
    const [selectedItems, setSelectedItems] = useState([]);
    const [deliveryAddress, setDeliveryAddress] = useState('');
    const [shippingMethod, setShippingMethod] = useState('');
    const [shippingType, setShippingType] = useState('');
    const [notes, setNotes] = useState('');
    const [internalReference, setInternalReference] = useState('');
    const [formLoading, setFormLoading] = useState(false);
    const [createdPass, setCreatedPass] = useState(null);

    // Return Modal State
    const [showReturnModal, setShowReturnModal] = useState(false);
    const [returnPassId, setReturnPassId] = useState(null);
    const [returnReason, setReturnReason] = useState('');

    // Generic Alert Modal State
    const [alertModal, setAlertModal] = useState({ show: false, title: '', message: '', type: 'danger' });

    // Generic Confirm Modal State
    const [confirmModal, setConfirmModal] = useState({ show: false, title: '', message: '', onConfirm: null, type: 'primary' });

    // Filter State
    const [filters, setFilters] = useState({
        pass_number: '',
        client_name: '',
        client_company: '',
        status: 'pending',
        internal_reference: '',
        date: ''
    });

    const handleFilterChange = (key, value) => {
        setFilters(prev => ({
            ...prev,
            [key]: value
        }));
    };

    // Filtered Passes Logic
    const filteredPasses = passes.filter(pass => {
        const matchStatus = filters.status === 'all' || filters.status === '' || pass.status === filters.status;
        const matchPassNumber = !filters.pass_number || (pass.pass_number || '').toLowerCase().includes(filters.pass_number.toLowerCase());
        const matchClient = !filters.client_name || (pass.client_name || '').toLowerCase().includes(filters.client_name.toLowerCase());
        const matchCompany = !filters.client_company || (pass.client_company || '').toLowerCase().includes(filters.client_company.toLowerCase());
        const matchRef = !filters.internal_reference || (pass.internal_reference || '').toLowerCase().includes(filters.internal_reference.toLowerCase());

        let matchDate = true;
        if (filters.date) {
            const filterDate = new Date(filters.date + 'T00:00:00');
            const passDate = new Date(pass.created_at);
            if (filterDate.toLocaleDateString() !== passDate.toLocaleDateString()) {
                matchDate = false;
            }
        }

        return matchStatus && matchPassNumber && matchClient && matchCompany && matchRef && matchDate;
    });

    const filteredClientsSummary = clientsSummary.filter(client => {
        let match = true;

        if (showPendingOnly && Number(client.available_items) === 0 && Number(client.available_pieces) === 0) {
            match = false;
        }

        if (clientSearch) {
            const searchLower = clientSearch.toLowerCase();
            const matchName = (client.client_name || '').toLowerCase().includes(searchLower);
            const matchCompany = (client.client_company || '').toLowerCase().includes(searchLower);
            if (!matchName && !matchCompany) {
                match = false;
            }
        }

        return match;
    });

    useEffect(() => {
        fetchClientsSummary();
        fetchPasses();
        fetchInventory();
    }, []);

    const fetchPasses = async () => {
        try {
            const response = await fetch(`${API_URL}/get_exit_passes`, {
                credentials: 'include', // para que el backend conozca el vendedor actual
            });
            const data = await response.json();
            setPasses(data);
        } catch (error) {
            console.error('Error fetching exit passes:', error);
        }
    };

    const handleUpdateStatus = async (id, status) => {
        if (status === 'returned') {
            setReturnPassId(id);
            setReturnReason('');
            setShowReturnModal(true);
            return;
        }

        let confirmMsg = '¿Estás seguro de cambiar el estatus?';
        let confirmTitle = 'Confirmar Cambio';
        let confirmType = 'primary';

        if (status === 'delivered') {
            confirmMsg = '¿Estás seguro de marcar como ENTREGADO?';
            confirmTitle = 'Confirmar Entrega';
            confirmType = 'success';
        } else if (status === 'cancelled') {
            confirmMsg = '¿Estás seguro de CANCELAR este pase?';
            confirmTitle = 'Confirmar Cancelación';
            confirmType = 'danger';
        }

        setConfirmModal({
            show: true,
            title: confirmTitle,
            message: confirmMsg,
            type: confirmType,
            onConfirm: () => {
                updatePassStatus(id, status);
                setConfirmModal(prev => ({ ...prev, show: false }));
            }
        });
    };

    const updatePassStatus = async (id, status, reason = null) => {
        try {
            const body = { status };
            if (reason) body.return_reason = reason;

            const response = await fetch(`${API_URL}/update_exit_pass_status/${id}`, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                credentials: 'include',
                body: JSON.stringify(body)
            });
            const data = await response.json();
            if (data.success) {
                fetchPasses();
                fetchClientsSummary();
                fetchInventory();
            } else {
                setAlertModal({ show: true, title: 'Error', message: 'Error al actualizar: ' + data.message, type: 'danger' });
            }
        } catch (error) {
            console.error('Error updating status:', error);
            setAlertModal({ show: true, title: 'Error', message: 'Error de conexión', type: 'danger' });
        }
    };

    const handleConfirmReturn = () => {
        if (!returnReason.trim()) {
            setAlertModal({ show: true, title: 'Error', message: 'Debes ingresar un motivo para la devolución.', type: 'warning' });
            return;
        }
        updatePassStatus(returnPassId, 'returned', returnReason);
        setShowReturnModal(false);
    };

    const fetchClientsSummary = async () => {
        try {
            const response = await fetch(`${API_URL}/get_clients_inventory_summary`, {
                credentials: 'include',
            });
            const data = await response.json();
            setClientsSummary(data);
        } catch (error) {
            console.error('Error fetching clients summary:', error);
        } finally {
            setLoading(false);
        }
    };

    const fetchInventory = async () => {
        try {
            // No filtrar por status, obtener todo de pedidos con quantity_delivered
            const response = await fetch(`${API_URL}/get_inventory`, {
                credentials: 'include',
            });
            const data = await response.json();
            setInventory(data);
        } catch (error) {
            console.error('Error fetching inventory:', error);
        }
    };

    // --- Modal Functions ---

    const openCreateModal = (client) => {
        setSelectedClient(client);
        setDeliveryAddress(client.shipping_address_1 || client.shipping_address_2 || '');
        setShippingMethod('');
        setShippingType('');
        setNotes('');
        setInternalReference('');
        setSelectedItems([]);
        setShowCreateModal(true);
    };

    const closeCreateModal = () => {
        setShowCreateModal(false);
        setSelectedClient(null);
        setSelectedItems([]);
    };

    // --- Form Logic ---

    // Filtered inventory for the selected client - only items with available pieces
    const availableInventory = inventory.filter(item => {
        if (!selectedClient || String(item.client_id) !== String(selectedClient.client_id)) {
            return false;
        }
        // Calcular piezas disponibles
        const quantityDelivered = parseInt(item.quantity_delivered) || 0;
        const availablePieces = parseInt(item.quantity) - quantityDelivered;
        return availablePieces > 0;
    });

    const addItem = (inventoryItem) => {
        if (selectedItems.find(item => item.inventory_id === inventoryItem.id)) {
            setAlertModal({ show: true, title: 'Aviso', message: 'Este item ya está agregado', type: 'warning' });
            return;
        }

        // Calcular cantidad disponible real
        const quantityDelivered = parseInt(inventoryItem.quantity_delivered) || 0;
        const availableQuantity = parseInt(inventoryItem.quantity) - quantityDelivered;

        setSelectedItems([...selectedItems, {
            inventory_id: inventoryItem.id,
            item_description: inventoryItem.item_description,
            part_number: inventoryItem.part_number,
            brand: inventoryItem.brand,
            order_number: inventoryItem.order_number,
            quantity_sent: 1,
            available_quantity: availableQuantity,
            notes: ''
        }]);
    };

    const removeItem = (inventoryId) => {
        setSelectedItems(selectedItems.filter(item => item.inventory_id !== inventoryId));
    };

    const updateItemQuantity = (inventoryId, quantity) => {
        const numQuantity = parseInt(quantity) || 1;
        setSelectedItems(selectedItems.map(item => {
            if (item.inventory_id === inventoryId) {
                // Validar que no exceda la cantidad disponible
                const maxQuantity = item.available_quantity || 0;
                const finalQuantity = Math.min(Math.max(1, numQuantity), maxQuantity);
                return { ...item, quantity_sent: finalQuantity };
            }
            return item;
        }));
    };

    const updateItemNotes = (inventoryId, notes) => {
        setSelectedItems(selectedItems.map(item =>
            item.inventory_id === inventoryId
                ? { ...item, notes }
                : item
        ));
    };

    const handleSubmit = async (e) => {
        e.preventDefault();

        if (selectedItems.length === 0) {
            setAlertModal({ show: true, title: 'Aviso', message: 'Agrega al menos un item', type: 'warning' });
            return;
        }

        if (!shippingMethod) {
            setAlertModal({ show: true, title: 'Aviso', message: 'Selecciona una paquetería', type: 'warning' });
            return;
        }

        if (!shippingType) {
            setAlertModal({ show: true, title: 'Aviso', message: 'Selecciona una forma de envío', type: 'warning' });
            return;
        }

        // Validar que las cantidades no excedan las disponibles
        const invalidItems = selectedItems.filter(item => {
            const quantitySent = parseInt(item.quantity_sent) || 0;
            const availableQuantity = item.available_quantity || 0;
            return quantitySent > availableQuantity || quantitySent <= 0;
        });

        if (invalidItems.length > 0) {
            setAlertModal({ show: true, title: 'Error', message: 'Las cantidades de algunos items exceden las pendientes. Por favor, verifica las cantidades.', type: 'danger' });
            return;
        }

        setFormLoading(true);

        try {
            const data = {
                client_id: selectedClient.client_id,
                client_name: selectedClient.client_name,
                client_company: selectedClient.client_company,
                delivery_address: deliveryAddress,
                shipping_method: shippingMethod,
                shipping_type: shippingType,
                notes,
                internal_reference: internalReference,
                items: selectedItems
            };

            const response = await fetch(`${API_URL}/create_exit_pass`, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(data)
            });

            const result = await response.json();

            if (result.success) {
                setCreatedPass(result);
                setShowCreateModal(false);
                setShowSuccessModal(true);
                // Refresh data
                fetchClientsSummary();
                fetchPasses();
                fetchInventory();
            } else {
                setAlertModal({ show: true, title: 'Error', message: 'Error: ' + result.message, type: 'danger' });
            }
        } catch (error) {
            console.error('Error creating exit pass:', error);
            setAlertModal({ show: true, title: 'Error', message: 'Error al crear pase de salida', type: 'danger' });
        } finally {
            setFormLoading(false);
        }
    };

    return (
        <div className="container-fluid">
            <div className="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h1 className="h3 mb-0 text-gray-800">📤 Pases de Salida</h1>
                    <p className="text-muted">Gestiona los envíos de pedidos a clientes</p>
                </div>
            </div>

            {/* Resumen por Cliente */}
            <div className="card shadow mb-4">
                <div className="card-header py-3 d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
                    <h6 className="m-0 font-weight-bold text-primary mb-0 d-flex align-items-center">
                        <Package size={20} className="me-2" />
                        Pedidos por Cliente
                    </h6>
                    <div className="d-flex flex-column flex-sm-row align-items-sm-center gap-3">
                        <div className="input-group input-group-sm bg-white border rounded" style={{ minWidth: '220px' }}>
                            <span className="input-group-text bg-transparent border-0 pe-1 text-muted">
                                <Search size={14} />
                            </span>
                            <input
                                type="text"
                                className="form-control border-0 shadow-none"
                                placeholder="Buscar cliente o empresa..."
                                value={clientSearch}
                                onChange={(e) => setClientSearch(e.target.value)}
                            />
                        </div>
                        <div className="form-check form-switch mb-0">
                            <input
                                className="form-check-input"
                                type="checkbox"
                                id="togglePending"
                                checked={showPendingOnly}
                                onChange={(e) => setShowPendingOnly(e.target.checked)}
                                style={{ cursor: 'pointer' }}
                            />
                            <label className="form-check-label text-muted small ms-1" htmlFor="togglePending" style={{ cursor: 'pointer', whiteSpace: 'nowrap' }}>
                                Mostrar solo pendientes
                            </label>
                        </div>
                    </div>
                </div>
                <div className="card-body">
                    <div className="table-responsive">
                        <table className="table table-bordered table-hover">
                            <thead className="table-light">
                                <tr>
                                    <th>Cliente</th>
                                    <th>Empresa</th>
                                    <th>Vendedor</th>
                                    <th className="text-center">Órdenes</th>
                                    <th className="text-center">Partidas Sol.</th>
                                    <th className="text-center">Pzas Sol.</th>
                                    <th className="text-center">Partidas Ent.</th>
                                    <th className="text-center">Pzas Ent.</th>
                                    <th className="text-center">Partidas Pend.</th>
                                    <th className="text-center">Pzas Pend.</th>
                                    <th className="text-center">Acciones</th>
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
                                ) : filteredClientsSummary.length === 0 ? (
                                    <tr>
                                        <td colSpan="11" className="text-center py-4 text-muted">
                                            No hay pedidos registrados para ningún cliente
                                        </td>
                                    </tr>
                                ) : (
                                    filteredClientsSummary.map((client) => (
                                        <tr key={client.client_id}>
                                            <td className="fw-bold"><ClientLink clientId={client.client_id}>{client.client_name}</ClientLink></td>
                                            <td className="text-muted">{client.client_company || '-'}</td>
                                            <td className="text-muted">{client.vendedor || '-'}</td>
                                            <td className="text-center">
                                                <span className="badge bg-info">
                                                    {client.total_orders}
                                                </span>
                                            </td>
                                            <td className="text-center">
                                                <div className="d-flex align-items-center justify-content-center">
                                                    <Package size={14} className="me-1 text-primary" />
                                                    <span className="fw-bold">{client.total_items}</span>
                                                </div>
                                            </td>
                                            <td className="text-center bg-light">
                                                <span className="fw-bold">{client.total_pieces || 0}</span>
                                            </td>
                                            <td className="text-center">
                                                <div className="d-flex align-items-center justify-content-center">
                                                    <CheckCircle size={14} className="me-1 text-success" />
                                                    <span className="text-success fw-bold">{client.delivered_items}</span>
                                                </div>
                                            </td>
                                            <td className="text-center bg-light">
                                                <span className="text-success fw-bold">{client.delivered_pieces || 0}</span>
                                            </td>
                                            <td className="text-center">
                                                <div className="d-flex align-items-center justify-content-center">
                                                    <TrendingUp size={14} className="me-1 text-warning" />
                                                    <span className={`fw-bold ${client.available_items > 0 ? 'text-warning' : 'text-muted'}`}>
                                                        {client.available_items}
                                                    </span>
                                                </div>
                                            </td>
                                            <td className="text-center bg-light">
                                                <span className={`fw-bold ${client.available_pieces > 0 ? 'text-warning' : 'text-muted'}`}>
                                                    {client.available_pieces || 0}
                                                </span>
                                            </td>
                                            <td className="text-center">
                                                <button
                                                    className="btn btn-sm btn-primary"
                                                    onClick={() => openCreateModal(client)}
                                                    disabled={client.available_items === 0}
                                                    title={client.available_items === 0 ? 'No hay items pendientes' : 'Crear pase de salida'}
                                                >
                                                    <Truck size={16} className="me-1" />
                                                    Crear Pase
                                                </button>
                                            </td>
                                        </tr>
                                    ))
                                )}
                            </tbody>
                        </table>
                    </div>

                    {filteredClientsSummary.length > 0 && (
                        <div className="mt-3">
                            <div className="row">
                                <div className="col-xl-4 col-md-6 mb-3">
                                    <div className="card border-left-primary h-100">
                                        <div className="card-body py-3">
                                            <div className="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                                Total Clientes
                                            </div>
                                            <div className="h5 mb-0 font-weight-bold text-gray-800">
                                                {filteredClientsSummary.length}
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div className="col-xl-4 col-md-6 mb-3">
                                    <div className="card border-left-warning h-100">
                                        <div className="card-body py-3">
                                            <div className="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                                Partidas Pend.
                                            </div>
                                            <div className="h5 mb-0 font-weight-bold text-gray-800">
                                                {filteredClientsSummary.reduce((sum, c) => sum + parseInt(c.available_items), 0)}
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div className="col-xl-4 col-md-6 mb-3">
                                    <div className="card border-left-warning h-100">
                                        <div className="card-body py-3">
                                            <div className="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                                Total Pzas Pend.
                                            </div>
                                            <div className="h5 mb-0 font-weight-bold text-gray-800">
                                                {filteredClientsSummary.reduce((sum, c) => sum + parseFloat(c.available_pieces || 0), 0)}
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    )}
                </div>
            </div>

            {/* Lista de Pases de Salida Recientes */}
            <div className="card shadow mb-4">
                <div className="card-header py-3 d-flex justify-content-between align-items-center">
                    <h6 className="m-0 font-weight-bold text-primary mb-0">
                        <Truck size={20} className="me-2" />
                        Entregas Recientes
                    </h6>
                </div>
                <div className="card-body">
                    <div className="table-responsive">
                        <table className="table table-bordered table-hover">
                            <thead className="table-light">
                                <tr>
                                    <th>No. Pase</th>
                                    <th>Cliente</th>
                                    <th>Empresa</th>
                                    <th>Vendedor</th>
                                    <th>Partidas</th>
                                    <th>Piezas</th>
                                    <th>Estado</th>
                                    <th>Ref. Interna</th>
                                    <th>Fecha</th>
                                    <th>Acciones</th>
                                </tr>
                                <tr>
                                    <th className="px-2 pb-2">
                                        <input
                                            type="text"
                                            className="form-control form-control-sm"
                                            placeholder="Filtrar..."
                                            value={filters.pass_number}
                                            onChange={(e) => handleFilterChange('pass_number', e.target.value)}
                                        />
                                    </th>
                                    <th className="px-2 pb-2">
                                        <input
                                            type="text"
                                            className="form-control form-control-sm"
                                            placeholder="Cliente..."
                                            value={filters.client_name}
                                            onChange={(e) => handleFilterChange('client_name', e.target.value)}
                                        />
                                    </th>
                                    <th className="px-2 pb-2">
                                        <input
                                            type="text"
                                            className="form-control form-control-sm"
                                            placeholder="Empresa..."
                                            value={filters.client_company}
                                            onChange={(e) => handleFilterChange('client_company', e.target.value)}
                                        />
                                    </th>
                                    {/* Filtro de vendedor (solo visual por ahora) */}
                                    <th className="px-2 pb-2"></th>
                                    <th className="px-2 pb-2"></th>
                                    <th className="px-2 pb-2"></th>
                                    <th className="px-2 pb-2">
                                        <select
                                            className="form-select form-select-sm"
                                            value={filters.status}
                                            onChange={(e) => handleFilterChange('status', e.target.value)}
                                        >
                                            <option value="all">Todos</option>
                                            <option value="pending">Pendiente</option>
                                            <option value="delivered">Entregado</option>
                                            <option value="returned">Devolución</option>
                                            <option value="cancelled">Cancelado</option>
                                        </select>
                                    </th>
                                    <th className="px-2 pb-2">
                                        <input
                                            type="text"
                                            className="form-control form-control-sm"
                                            placeholder="Referencia..."
                                            value={filters.internal_reference}
                                            onChange={(e) => handleFilterChange('internal_reference', e.target.value)}
                                        />
                                    </th>
                                    <th className="px-2 pb-2">
                                        <input
                                            type="date"
                                            className="form-control form-control-sm"
                                            value={filters.date}
                                            onChange={(e) => handleFilterChange('date', e.target.value)}
                                        />
                                    </th>
                                    <th className="px-2 pb-2"></th>
                                </tr>
                            </thead>
                            <tbody>
                                {filteredPasses.length === 0 ? (
                                    <tr>
                                        <td colSpan="10" className="text-center py-4 text-muted">
                                            No hay pases de salida para el filtro seleccionado
                                        </td>
                                    </tr>
                                ) : (
                                    filteredPasses.map((pass) => (
                                        <tr key={pass.id}>
                                            <td className="fw-bold text-primary">{pass.pass_number}</td>
                                            <td><ClientLink clientId={pass.client_id}>{pass.client_name}</ClientLink></td>
                                            <td className="text-muted">{pass.client_company || '-'}</td>
                                            {/* Vendedor asignado al cliente (no quien creó el pase) */}
                                            <td className="text-muted">{pass.client_seller_name || '-'}</td>
                                            <td className="text-center">
                                                <span className="badge bg-secondary">{pass.total_items}</span>
                                            </td>
                                            <td className="text-center">
                                                <span className="badge bg-info">{pass.total_pieces || 0}</span>
                                            </td>
                                            <td className="align-middle">
                                                <select
                                                    className={`form-select form-select-sm fw-bold text-center ${pass.status === 'delivered' ? 'bg-success text-white' : pass.status === 'cancelled' ? 'bg-danger text-white' : pass.status === 'returned' ? 'bg-info text-white' : 'bg-warning text-dark'}`}
                                                    value={pass.status}
                                                    onChange={(e) => handleUpdateStatus(pass.id, e.target.value)}
                                                    style={{ minWidth: '120px', cursor: 'pointer' }}
                                                    disabled={pass.status === 'returned'}
                                                >
                                                    <option value="pending" className="bg-white text-dark">Pendiente</option>
                                                    <option value="delivered" className="bg-white text-dark">Entregado</option>
                                                    <option value="returned" className="bg-white text-dark">Devolución</option>
                                                    <option value="cancelled" className="bg-white text-dark">Cancelado</option>
                                                </select>
                                                {pass.status === 'returned' && pass.return_reason && (
                                                    <small className="d-block text-muted mt-1" style={{ fontSize: '0.7em', lineHeight: '1.2' }}>
                                                        Motivo: {pass.return_reason}
                                                    </small>
                                                )}
                                            </td>
                                            <td className="text-muted small">{pass.internal_reference || '-'}</td>
                                            <td className="text-muted small">
                                                {new Date(pass.created_at).toLocaleDateString('es-MX')}
                                            </td>
                                            <td>
                                                <div className="d-flex gap-1">
                                                    <button
                                                        className="btn btn-sm btn-outline-secondary"
                                                        onClick={() => handleDownloadPdf(pass.id)}
                                                        title="Imprimir PDF"
                                                    >
                                                        <Printer size={16} />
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
            </div>


            {/* MODAL DE CREACIÓN */}
            {showCreateModal && selectedClient && (
                <div className="modal fade show d-block" style={{ backgroundColor: 'rgba(0,0,0,0.5)' }} tabIndex="-1">
                    <div className="modal-dialog modal-xl modal-dialog-centered">
                        <div className="modal-content">
                            <div className="modal-header bg-primary text-white">
                                <h5 className="modal-title">
                                    <Truck size={20} className="me-2" />
                                    Nuevo Pase de Salida - <ClientLink clientId={selectedClient.client_id} newTab>{selectedClient.client_name}</ClientLink>
                                </h5>
                                <button type="button" className="btn-close btn-close-white" onClick={closeCreateModal}></button>
                            </div>
                            <div className="modal-body p-4">
                                <form onSubmit={handleSubmit}>
                                    <div className="row mb-4">
                                        <div className="col-md-6">
                                            <div className="d-flex justify-content-between align-items-center mb-2">
                                                <label className="form-label mb-0">Dirección de Entrega</label>
                                                {(selectedClient.shipping_address_1 || selectedClient.shipping_address_2) && (
                                                    <select
                                                        className="form-select form-select-sm w-auto"
                                                        onChange={(e) => setDeliveryAddress(e.target.value)}
                                                        defaultValue={selectedClient.shipping_address_1 === deliveryAddress ? selectedClient.shipping_address_1 : ""}
                                                    >
                                                        <option value="" disabled>-- Cargar dirección --</option>
                                                        {selectedClient.shipping_address_1 && (
                                                            <option value={selectedClient.shipping_address_1}>
                                                                Dirección 1 {selectedClient.shipping_address_1 === deliveryAddress ? '(Actual)' : ''}
                                                            </option>
                                                        )}
                                                        {selectedClient.shipping_address_2 && (
                                                            <option value={selectedClient.shipping_address_2}>
                                                                Dirección 2 {selectedClient.shipping_address_2 === deliveryAddress ? '(Actual)' : ''}
                                                            </option>
                                                        )}
                                                    </select>
                                                )}
                                            </div>
                                            <textarea
                                                className="form-control"
                                                value={deliveryAddress}
                                                onChange={(e) => setDeliveryAddress(e.target.value)}
                                                placeholder="Dirección de entrega completa"
                                                rows="3"
                                            />
                                        </div>
                                        <div className="col-md-6">
                                            <div className="mb-3">
                                                <label className="form-label">Notas Generales</label>
                                                <input
                                                    type="text"
                                                    className="form-control"
                                                    value={notes}
                                                    onChange={(e) => setNotes(e.target.value)}
                                                    placeholder="Ej. Entregar en recepción..."
                                                />
                                            </div>
                                            <div>
                                                <label className="form-label">Referencia Interna</label>
                                                <input
                                                    type="text"
                                                    className="form-control"
                                                    value={internalReference}
                                                    onChange={(e) => setInternalReference(e.target.value)}
                                                    placeholder="REF INTERNA"
                                                />
                                            </div>
                                        </div>
                                    </div>

                                    <div className="row mb-4">
                                        <div className="col-md-6">
                                            <label className="form-label">Paquetería <span className="text-danger">*</span></label>
                                            <select
                                                className="form-select"
                                                value={shippingMethod}
                                                onChange={(e) => setShippingMethod(e.target.value)}
                                                required
                                            >
                                                <option value="">Selecciona una opción...</option>
                                                <option value="PAQUETEXPRESS">PAQUETEXPRESS</option>
                                                <option value="LA QUE VEAN CONVENIENTE">LA QUE VEAN CONVENIENTE</option>
                                                <option value="FEDEX">FEDEX</option>
                                                <option value="DHL">DHL</option>
                                                <option value="ESTAFETA">ESTAFETA</option>
                                                <option value="TRES GUERRAS">TRES GUERRAS</option>
                                                <option value="CASTORES">CASTORES</option>
                                                <option value="ALMEX">ALMEX</option>
                                                <option value="OTRA">OTRA</option>
                                                <option value="EL CLIENTE TIENE CONVENIO CON PAQUETERIA">EL CLIENTE TIENE CONVENIO CON PAQUETERIA</option>
                                            </select>
                                        </div>
                                        <div className="col-md-6">
                                            <label className="form-label">Forma de Envío <span className="text-danger">*</span></label>
                                            <select
                                                className="form-select"
                                                value={shippingType}
                                                onChange={(e) => setShippingType(e.target.value)}
                                                required
                                            >
                                                <option value="">Selecciona una opción...</option>
                                                <option value="PAGADO SERVICIO DOMICILIO">PAGADO SERVICIO DOMICILIO</option>
                                                <option value="PAGADO SERVICIO OCURRE">PAGADO SERVICIO OCURRE</option>
                                                <option value="X COBRAR A DOMICILIO">X COBRAR A DOMICILIO</option>
                                                <option value="CARGADO A LA CUENTA DEL # DEL CLIENTE">CARGADO A LA CUENTA DEL # DEL CLIENTE</option>
                                            </select>
                                        </div>
                                    </div>

                                    <div className="row">
                                        {/* COLUMNA IZQUIERDA: Pedidos Disponible */}
                                        <div className="col-md-6 border-end">
                                            <h6 className="text-success fw-bold mb-3">
                                                <Package size={18} className="me-2" />
                                                Pedidos Pendientes
                                            </h6>
                                            <div className="table-responsive" style={{ maxHeight: '400px', overflowY: 'auto' }}>
                                                <table className="table table-hover table-sm">
                                                    <thead className="table-light sticky-top">
                                                        <tr>
                                                            <th>Descripción</th>
                                                            <th>Orden</th>
                                                            <th>Pend.</th>
                                                            <th></th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        {availableInventory.length === 0 ? (
                                                            <tr><td colSpan="4" className="text-muted text-center">No hay items pendientes</td></tr>
                                                        ) : (
                                                            availableInventory.map(item => (
                                                                <tr key={item.id}>
                                                                    <td>
                                                                        <div className="fw-bold">{item.item_description}</div>
                                                                        <small className="text-muted">{item.part_number} | {item.brand}</small>
                                                                    </td>
                                                                    <td><span className="badge bg-info">{item.order_number}</span></td>
                                                                    <td className="text-center">
                                                                        {(() => {
                                                                            const quantityDelivered = parseInt(item.quantity_delivered) || 0;
                                                                            const availableQuantity = parseInt(item.quantity) - quantityDelivered;
                                                                            return (
                                                                                <span className={`fw-bold ${availableQuantity > 0 ? 'text-success' : 'text-danger'}`}>
                                                                                    {availableQuantity}
                                                                                </span>
                                                                            );
                                                                        })()}
                                                                    </td>
                                                                    <td className="text-end">
                                                                        <button
                                                                            type="button"
                                                                            className="btn btn-sm btn-outline-success"
                                                                            onClick={() => addItem(item)}
                                                                            disabled={selectedItems.find(si => si.inventory_id === item.id)}
                                                                        >
                                                                            <Plus size={16} />
                                                                        </button>
                                                                    </td>
                                                                </tr>
                                                            ))
                                                        )}
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>

                                        {/* COLUMNA DERECHA: Items Seleccionados */}
                                        <div className="col-md-6">
                                            <h6 className="text-primary fw-bold mb-3">
                                                <Truck size={18} className="me-2" />
                                                Items a Enviar ({selectedItems.length})
                                            </h6>
                                            {selectedItems.length === 0 ? (
                                                <div className="alert alert-light text-center border">
                                                    Selecciona items de Pedidos para enviarlos
                                                </div>
                                            ) : (
                                                <div className="table-responsive" style={{ maxHeight: '400px', overflowY: 'auto' }}>
                                                    <table className="table table-sm text-sm">
                                                        <thead className="table-light sticky-top">
                                                            <tr>
                                                                <th>Item</th>
                                                                <th style={{ width: '70px' }}>Cant.</th>
                                                                <th>Notas</th>
                                                                <th></th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            {selectedItems.map(item => (
                                                                <tr key={item.inventory_id} className="align-middle">
                                                                    <td>{item.item_description}</td>
                                                                    <td>
                                                                        <input
                                                                            type="number"
                                                                            className="form-control form-control-sm px-1 py-0"
                                                                            min="1"
                                                                            max={item.available_quantity}
                                                                            value={item.quantity_sent}
                                                                            onChange={(e) => updateItemQuantity(item.inventory_id, e.target.value)}
                                                                        />
                                                                    </td>
                                                                    <td>
                                                                        <input
                                                                            type="text"
                                                                            className="form-control form-control-sm py-0"
                                                                            placeholder="Nota..."
                                                                            value={item.notes}
                                                                            onChange={(e) => updateItemNotes(item.inventory_id, e.target.value)}
                                                                        />
                                                                    </td>
                                                                    <td>
                                                                        <button
                                                                            type="button"
                                                                            className="btn btn-sm text-danger"
                                                                            onClick={() => removeItem(item.inventory_id)}
                                                                        >
                                                                            <Trash2 size={16} />
                                                                        </button>
                                                                    </td>
                                                                </tr>
                                                            ))}
                                                        </tbody>
                                                    </table>
                                                </div>
                                            )}
                                        </div>
                                    </div>

                                    <div className="modal-footer border-0 px-0 pb-0 mt-3">
                                        <button type="button" className="btn btn-secondary" onClick={closeCreateModal}>
                                            Cancelar
                                        </button>
                                        <button type="submit" className="btn btn-primary" disabled={formLoading || selectedItems.length === 0}>
                                            <Save size={18} className="me-2" />
                                            {formLoading ? 'Guardando...' : 'Crear Pase de Salida'}
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            )}

            {/* MODAL DE DEVOLUCIÓN */}
            {showReturnModal && (
                <div className="modal fade show d-block" style={{ backgroundColor: 'rgba(0,0,0,0.5)' }} tabIndex="-1">
                    <div className="modal-dialog modal-dialog-centered">
                        <div className="modal-content">
                            <div className="modal-header bg-warning text-dark">
                                <h5 className="modal-title">
                                    <TrendingUp size={20} className="me-2" />
                                    Confirmar Devolución
                                </h5>
                                <button type="button" className="btn-close" onClick={() => setShowReturnModal(false)}></button>
                            </div>
                            <div className="modal-body p-4">
                                <div className="alert alert-warning">
                                    <strong><span role="img" aria-label="warning">⚠️</span> Advertencia:</strong> Las piezas regresarán a pedidos pendientes y <u>NO PODRÁS</u> cambiar el estatus nuevamente.
                                </div>
                                <div className="mb-3">
                                    <label className="form-label fw-bold">Motivo de la devolución:</label>
                                    <textarea
                                        className="form-control"
                                        rows="3"
                                        value={returnReason}
                                        onChange={(e) => setReturnReason(e.target.value)}
                                        placeholder="Describe por qué se devuelven las piezas..."
                                    ></textarea>
                                </div>
                            </div>
                            <div className="modal-footer">
                                <button type="button" className="btn btn-secondary" onClick={() => setShowReturnModal(false)}>
                                    Cancelar
                                </button>
                                <button type="button" className="btn btn-primary" onClick={handleConfirmReturn}>
                                    Confirmar Devolución
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            )}

            {/* MODAL GENÉRICO DE AVISO/ALERTA */}
            {alertModal.show && (
                <div className="modal fade show d-block" style={{ backgroundColor: 'rgba(0,0,0,0.5)', zIndex: 1060 }} tabIndex="-1">
                    <div className="modal-dialog modal-dialog-centered modal-sm">
                        <div className="modal-content">
                            <div className={`modal-header bg-${alertModal.type} text-white`}>
                                <h5 className="modal-title h6">{alertModal.title}</h5>
                                <button type="button" className="btn-close btn-close-white" onClick={() => setAlertModal({ ...alertModal, show: false })}></button>
                            </div>
                            <div className="modal-body">
                                <p className="mb-0">{alertModal.message}</p>
                            </div>
                            <div className="modal-footer p-2">
                                <button type="button" className={`btn btn-sm btn-${alertModal.type}`} onClick={() => setAlertModal({ ...alertModal, show: false })}>
                                    Entendido
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            )}

            {/* MODAL GENÉRICO DE CONFIRMACIÓN */}
            {confirmModal.show && (
                <div className="modal fade show d-block" style={{ backgroundColor: 'rgba(0,0,0,0.5)', zIndex: 1060 }} tabIndex="-1">
                    <div className="modal-dialog modal-dialog-centered">
                        <div className="modal-content">
                            <div className={`modal-header bg-${confirmModal.type} text-white`}>
                                <h5 className="modal-title">{confirmModal.title}</h5>
                                <button type="button" className="btn-close btn-close-white" onClick={() => setConfirmModal({ ...confirmModal, show: false })}></button>
                            </div>
                            <div className="modal-body">
                                <p className="mb-0 lead fs-6">{confirmModal.message}</p>
                            </div>
                            <div className="modal-footer">
                                <button type="button" className="btn btn-secondary" onClick={() => setConfirmModal({ ...confirmModal, show: false })}>
                                    Cancelar
                                </button>
                                <button type="button" className={`btn btn-${confirmModal.type}`} onClick={confirmModal.onConfirm}>
                                    Confirmar
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            )}

            {/* MODAL DE ÉXITO */}
            {showSuccessModal && createdPass && (
                <div className="modal fade show d-block" style={{ backgroundColor: 'rgba(0,0,0,0.5)' }} tabIndex="-1">
                    <div className="modal-dialog modal-dialog-centered">
                        <div className="modal-content">
                            <div className="modal-header bg-success text-white">
                                <h5 className="modal-title">
                                    <CheckCircle size={20} className="me-2" />
                                    ¡Pase de Salida Creado!
                                </h5>
                                <button
                                    type="button"
                                    className="btn-close btn-close-white"
                                    onClick={() => setShowSuccessModal(false)}
                                ></button>
                            </div>
                            <div className="modal-body text-center py-5">
                                <div className="mb-4">
                                    <Truck className="text-success" size={80} />
                                </div>

                                <h4 className="mb-4">Documento Generado Exitosamente</h4>

                                <div className="alert alert-info mb-4">
                                    <div className="d-flex align-items-center justify-content-center mb-2">
                                        <div className="text-start">
                                            <small className="text-muted d-block">Número de Pase</small>
                                            <h3 className="mb-0 text-primary">{createdPass.pass_number}</h3>
                                        </div>
                                    </div>
                                </div>

                                <p className="text-muted">
                                    Los items seleccionados han sido marcados como <strong>Enviados</strong> y descontados de los pedidos pendientes.
                                </p>
                            </div>
                            <div className="modal-footer justify-content-center gap-2">
                                <button
                                    type="button"
                                    className="btn btn-outline-success px-4"
                                    onClick={() => handleDownloadPdf(createdPass.pass_id || createdPass.id)}
                                >
                                    <Printer size={18} className="me-2" />
                                    Descargar PDF
                                </button>
                                <button
                                    type="button"
                                    className="btn btn-success px-4"
                                    onClick={() => setShowSuccessModal(false)}
                                >
                                    <CheckCircle size={18} className="me-2" />
                                    Entendido
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            )}
        </div>
    );
};

export default ExitPasses;
