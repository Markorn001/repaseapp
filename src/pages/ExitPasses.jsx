import React, { useEffect, useState } from 'react';
import { useNavigate } from 'react-router-dom';
import { Plus, Package, TrendingUp, CheckCircle, Truck, Save, Trash2, X, Printer } from 'lucide-react';
import { API_URL } from '../config';

const ExitPasses = () => {
    const navigate = useNavigate();

    // Main Data States
    const [clientsSummary, setClientsSummary] = useState([]);
    const [passes, setPasses] = useState([]);
    const [loading, setLoading] = useState(true);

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
    const [notes, setNotes] = useState('');
    const [formLoading, setFormLoading] = useState(false);
    const [createdPass, setCreatedPass] = useState(null);

    useEffect(() => {
        fetchClientsSummary();
        fetchPasses();
        fetchInventory();
    }, []);

    const fetchPasses = async () => {
        try {
            const response = await fetch(`${API_URL}/get_exit_passes`);
            const data = await response.json();
            setPasses(data);
        } catch (error) {
            console.error('Error fetching exit passes:', error);
        }
    };

    const handleUpdateStatus = async (id, status) => {
        const confirmMsg = status === 'returned'
            ? '¿Estás seguro de marcar como DEVOLUCIÓN? Las piezas regresarán al inventario disponible.'
            : '¿Estás seguro de marcar como ENTREGADO?';

        if (!window.confirm(confirmMsg)) return;

        try {
            const response = await fetch(`${API_URL}/update_exit_pass_status/${id}`, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ status })
            });
            const data = await response.json();
            if (data.success) {
                fetchPasses();
                fetchClientsSummary();
                fetchInventory();
            } else {
                alert('Error al actualizar: ' + data.message);
            }
        } catch (error) {
            console.error('Error updating status:', error);
            alert('Error de conexión');
        }
    };

    const fetchClientsSummary = async () => {
        try {
            const response = await fetch(`${API_URL}/get_clients_inventory_summary`);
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
            const response = await fetch(`${API_URL}/get_inventory?status=in_stock`);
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
        setNotes('');
        setSelectedItems([]);
        setShowCreateModal(true);
    };

    const closeCreateModal = () => {
        setShowCreateModal(false);
        setSelectedClient(null);
        setSelectedItems([]);
    };

    // --- Form Logic ---

    // Filtered inventory for the selected client
    const availableInventory = inventory.filter(item =>
        selectedClient && String(item.client_id) === String(selectedClient.client_id)
    );

    const addItem = (inventoryItem) => {
        if (selectedItems.find(item => item.inventory_id === inventoryItem.id)) {
            alert('Este item ya está agregado');
            return;
        }

        setSelectedItems([...selectedItems, {
            inventory_id: inventoryItem.id,
            item_description: inventoryItem.item_description,
            part_number: inventoryItem.part_number,
            brand: inventoryItem.brand,
            order_number: inventoryItem.order_number,
            quantity_sent: 1,
            available_quantity: inventoryItem.quantity,
            notes: ''
        }]);
    };

    const removeItem = (inventoryId) => {
        setSelectedItems(selectedItems.filter(item => item.inventory_id !== inventoryId));
    };

    const updateItemQuantity = (inventoryId, quantity) => {
        setSelectedItems(selectedItems.map(item =>
            item.inventory_id === inventoryId
                ? { ...item, quantity_sent: parseInt(quantity) || 1 }
                : item
        ));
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
            alert('Agrega al menos un item');
            return;
        }

        setFormLoading(true);

        try {
            const data = {
                client_id: selectedClient.client_id,
                client_name: selectedClient.client_name,
                client_company: selectedClient.client_company,
                delivery_address: deliveryAddress,
                notes,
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
                alert('Error: ' + result.message);
            }
        } catch (error) {
            console.error('Error creating exit pass:', error);
            alert('Error al crear pase de salida');
        } finally {
            setFormLoading(false);
        }
    };

    return (
        <div className="container-fluid">
            <div className="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h1 className="h3 mb-0 text-gray-800">📤 Pases de Salida</h1>
                    <p className="text-muted">Gestiona los envíos de inventario a clientes</p>
                </div>
            </div>

            {/* Resumen por Cliente */}
            <div className="card shadow mb-4">
                <div className="card-header py-3">
                    <h6 className="m-0 font-weight-bold text-primary">
                        <Package size={20} className="me-2" />
                        Inventario por Cliente
                    </h6>
                </div>
                <div className="card-body">
                    <div className="table-responsive">
                        <table className="table table-bordered table-hover">
                            <thead className="table-light">
                                <tr>
                                    <th>Cliente</th>
                                    <th>Empresa</th>
                                    <th className="text-center">Órdenes</th>
                                    <th className="text-center">Partidas Sol.</th>
                                    <th className="text-center">Pzas Sol.</th>
                                    <th className="text-center">Partidas Ent.</th>
                                    <th className="text-center">Pzas Ent.</th>
                                    <th className="text-center">Partidas Disp.</th>
                                    <th className="text-center">Pzas Disp.</th>
                                    <th className="text-center">Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                {loading ? (
                                    <tr>
                                        <td colSpan="7" className="text-center py-4">
                                            <div className="spinner-border text-primary" role="status">
                                                <span className="visually-hidden">Cargando...</span>
                                            </div>
                                        </td>
                                    </tr>
                                ) : clientsSummary.length === 0 ? (
                                    <tr>
                                        <td colSpan="7" className="text-center py-4 text-muted">
                                            No hay inventario registrado para ningún cliente
                                        </td>
                                    </tr>
                                ) : (
                                    clientsSummary.map((client) => (
                                        <tr key={client.client_id}>
                                            <td className="fw-bold">{client.client_name}</td>
                                            <td className="text-muted">{client.client_company || '-'}</td>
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
                                                    title={client.available_items === 0 ? 'No hay items disponibles' : 'Crear pase de salida'}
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

                    {clientsSummary.length > 0 && (
                        <div className="mt-3">
                            <div className="row">
                                <div className="col-md-3">
                                    <div className="card border-left-primary">
                                        <div className="card-body py-2">
                                            <div className="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                                Total Clientes
                                            </div>
                                            <div className="h5 mb-0 font-weight-bold text-gray-800">
                                                {clientsSummary.length}
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div className="col-md-2">
                                    <div className="card border-left-primary">
                                        <div className="card-body py-2">
                                            <div className="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                                Partidas Sol.
                                            </div>
                                            <div className="h5 mb-0 font-weight-bold text-gray-800">
                                                {clientsSummary.reduce((sum, c) => sum + parseInt(c.total_items), 0)}
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div className="col-md-2">
                                    <div className="card border-left-info">
                                        <div className="card-body py-2">
                                            <div className="text-xs font-weight-bold text-info text-uppercase mb-1">
                                                Total Pzas Sol.
                                            </div>
                                            <div className="h5 mb-0 font-weight-bold text-gray-800">
                                                {clientsSummary.reduce((sum, c) => sum + parseFloat(c.total_pieces || 0), 0)}
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div className="col-md-2">
                                    <div className="card border-left-success">
                                        <div className="card-body py-2">
                                            <div className="text-xs font-weight-bold text-success text-uppercase mb-1">
                                                Partidas Ent.
                                            </div>
                                            <div className="h5 mb-0 font-weight-bold text-gray-800">
                                                {clientsSummary.reduce((sum, c) => sum + parseInt(c.delivered_items), 0)}
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div className="col-md-2">
                                    <div className="card border-left-success">
                                        <div className="card-body py-2">
                                            <div className="text-xs font-weight-bold text-success text-uppercase mb-1">
                                                Total Pzas Ent.
                                            </div>
                                            <div className="h5 mb-0 font-weight-bold text-gray-800">
                                                {clientsSummary.reduce((sum, c) => sum + parseFloat(c.delivered_pieces || 0), 0)}
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div className="col-md-2">
                                    <div className="card border-left-warning">
                                        <div className="card-body py-2">
                                            <div className="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                                Partidas Disp.
                                            </div>
                                            <div className="h5 mb-0 font-weight-bold text-gray-800">
                                                {clientsSummary.reduce((sum, c) => sum + parseInt(c.available_items), 0)}
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div className="col-md-2">
                                    <div className="card border-left-warning">
                                        <div className="card-body py-2">
                                            <div className="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                                Total Pzas Disp.
                                            </div>
                                            <div className="h5 mb-0 font-weight-bold text-gray-800">
                                                {clientsSummary.reduce((sum, c) => sum + parseFloat(c.available_pieces || 0), 0)}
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
                <div className="card-header py-3">
                    <h6 className="m-0 font-weight-bold text-primary">
                        <Truck size={20} className="me-2" />
                        Pases de Salida Recientes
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
                                    <th>Partidas</th>
                                    <th>Piezas</th>
                                    <th>Estado</th>
                                    <th>Creado por</th>
                                    <th>Fecha</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                {passes.length === 0 ? (
                                    <tr>
                                        <td colSpan="8" className="text-center py-4 text-muted">
                                            No hay pases de salida registrados
                                        </td>
                                    </tr>
                                ) : (
                                    passes.map((pass) => (
                                        <tr key={pass.id}>
                                            <td className="fw-bold text-primary">{pass.pass_number}</td>
                                            <td>{pass.client_name}</td>
                                            <td className="text-muted">{pass.client_company || '-'}</td>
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
                                                >
                                                    <option value="pending" className="bg-white text-dark">Pendiente</option>
                                                    <option value="delivered" className="bg-white text-dark">Entregado</option>
                                                    <option value="returned" className="bg-white text-dark">Devolución</option>
                                                    <option value="cancelled" className="bg-white text-dark">Cancelado</option>
                                                </select>
                                            </td>
                                            <td className="text-muted small">{pass.created_by_name || '-'}</td>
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
                                    Nuevo Pase de Salida - {selectedClient.client_name}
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
                                            <label className="form-label">Notas Generales</label>
                                            <input
                                                type="text"
                                                className="form-control"
                                                value={notes}
                                                onChange={(e) => setNotes(e.target.value)}
                                                placeholder="Ej. Entregar en recepción..."
                                            />
                                        </div>
                                    </div>

                                    <div className="row">
                                        {/* COLUMNA IZQUIERDA: Inventario Disponible */}
                                        <div className="col-md-6 border-end">
                                            <h6 className="text-success fw-bold mb-3">
                                                <Package size={18} className="me-2" />
                                                Inventario Disponible
                                            </h6>
                                            <div className="table-responsive" style={{ maxHeight: '400px', overflowY: 'auto' }}>
                                                <table className="table table-hover table-sm">
                                                    <thead className="table-light sticky-top">
                                                        <tr>
                                                            <th>Descripción</th>
                                                            <th>Orden</th>
                                                            <th>Disp.</th>
                                                            <th></th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        {availableInventory.length === 0 ? (
                                                            <tr><td colSpan="4" className="text-muted text-center">No hay items disponibles</td></tr>
                                                        ) : (
                                                            availableInventory.map(item => (
                                                                <tr key={item.id}>
                                                                    <td>
                                                                        <div className="fw-bold">{item.item_description}</div>
                                                                        <small className="text-muted">{item.part_number} | {item.brand}</small>
                                                                    </td>
                                                                    <td><span className="badge bg-info">{item.order_number}</span></td>
                                                                    <td className="text-center">{item.quantity}</td>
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
                                                    Selecciona items del inventario para enviarlos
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
                                    Los items seleccionados han sido marcados como <strong>Enviados</strong> y descontados del inventario disponible.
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
