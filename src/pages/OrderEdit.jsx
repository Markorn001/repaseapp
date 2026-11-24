import React, { useEffect, useState } from 'react';
import { useNavigate, useParams } from 'react-router-dom';
import { ArrowLeft, Save, Package } from 'lucide-react';
import { API_URL } from '../config';
import ClientLink from '../components/common/ClientLink';

const OrderEdit = () => {
    const navigate = useNavigate();
    const { id } = useParams();
    const [loading, setLoading] = useState(true);
    const [saving, setSaving] = useState(false);
    const [order, setOrder] = useState(null);
    const [suppliers, setSuppliers] = useState([]);
    const [formData, setFormData] = useState({
        supplier_id: '',
        currency: 'MXN',
        apply_iva: false,
        delivery_date: '',
        sold_to_company: ''
    });
    const [items, setItems] = useState([]);

    useEffect(() => {
        fetchOrder();
        fetchSuppliers();
    }, [id]);

    const fetchOrder = async () => {
        try {
            const response = await fetch(`${API_URL}/get_order/${id}`);
            const data = await response.json();

            if (data.error) {
                alert(data.error);
                navigate('/orders');
                return;
            }

            setOrder(data);
            setFormData({
                supplier_id: data.order_supplier_id || '',
                currency: data.order_currency || 'MXN',
                apply_iva: data.order_apply_iva == 1,
                delivery_date: data.order_delivery_date || '',
                sold_to_company: data.sold_to_company || ''
            });
            setItems(data.items || []);
        } catch (error) {
            console.error('Error fetching order:', error);
            alert('Error al cargar la orden');
        } finally {
            setLoading(false);
        }
    };

    const fetchSuppliers = async () => {
        try {
            const response = await fetch(`${API_URL}/get_suppliers`);
            const data = await response.json();
            setSuppliers(data);
        } catch (error) {
            console.error('Error fetching suppliers:', error);
        }
    };

    const handleChange = (e) => {
        const { name, value, type, checked } = e.target;
        setFormData(prev => ({
            ...prev,
            [name]: type === 'checkbox' ? checked : value
        }));
    };

    const handleItemCostChange = (itemId, cost) => {
        setItems(prev => prev.map(item =>
            item.id === itemId ? { ...item, supplier_cost: cost } : item
        ));
    };

    const handleItemDeliveryTimeChange = (itemId, time) => {
        setItems(prev => prev.map(item =>
            item.id === itemId ? { ...item, supplier_delivery_time: time } : item
        ));
    };

    const handleSubmit = async (e) => {
        e.preventDefault();
        setSaving(true);

        try {
            // Preparar datos de items
            const itemsData = {};
            items.forEach(item => {
                itemsData[item.id] = {
                    supplier_cost: item.supplier_cost || 0,
                    supplier_delivery_time: item.supplier_delivery_time !== undefined ? item.supplier_delivery_time : (item.delivery_time || '')
                };
            });

            const response = await fetch(`${API_URL}/update_order/${id}`, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({
                    ...formData,
                    items: itemsData
                })
            });

            const data = await response.json();

            if (data.success) {
                alert(data.message || 'Orden actualizada correctamente');
                navigate('/orders');
            } else {
                alert(data.message || 'Error al actualizar la orden');
            }
        } catch (error) {
            console.error('Error updating order:', error);
            alert('Error de conexión');
        } finally {
            setSaving(false);
        }
    };

    // Calcular totales
    const calculateTotals = () => {
        const subtotal = items.reduce((sum, item) => {
            const cost = parseFloat(item.supplier_cost) || 0;
            const quantity = parseFloat(item.quantity) || 1;
            return sum + (cost * quantity);
        }, 0);

        let iva = 0;
        if (order?.order_type === 'national' && formData.apply_iva) {
            iva = subtotal * 0.16;
        }

        const total = subtotal + iva;

        return { subtotal, iva, total };
    };

    const totals = order ? calculateTotals() : { subtotal: 0, iva: 0, total: 0 };

    if (loading) {
        return (
            <div className="container-fluid">
                <div className="text-center py-5">
                    <div className="spinner-border text-primary" role="status">
                        <span className="visually-hidden">Cargando...</span>
                    </div>
                </div>
            </div>
        );
    }

    if (!order) {
        return (
            <div className="container-fluid">
                <div className="alert alert-danger">Orden no encontrada</div>
            </div>
        );
    }

    return (
        <div className="container-fluid">
            <div className="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h1 className="h3 mb-0 text-gray-800">
                        <Package size={24} className="me-2" />
                        Editar Solicitud de Compra: {order.order_number}
                    </h1>
                    <p className="text-muted mb-0">Cotización: {order.quotation_number}</p>
                </div>
                <button className="btn btn-secondary" onClick={() => navigate('/orders')}>
                    <ArrowLeft size={20} className="me-2" />
                    Volver
                </button>
            </div>

            <form onSubmit={handleSubmit}>
                {/* Información del Cliente */}
                <div className="card shadow-sm mb-4">
                    <div className="card-header bg-info text-white">
                        <h5 className="card-title mb-0">Información del Cliente</h5>
                    </div>
                    <div className="card-body">
                        <div className="row">
                            <div className="col-md-6">
                                <p><strong>Cliente:</strong> <ClientLink clientId={order.client_id} newTab>{order.client_name}</ClientLink></p>
                                {order.client_company && <p><strong>Empresa:</strong> {order.client_company}</p>}
                            </div>
                            <div className="col-md-6">
                                <p><strong>Total Oferta al Cliente:</strong> ${parseFloat(order.total).toFixed(2)} {order.currency}</p>
                                <p><strong>Marca/Modelo:</strong> {order.brand || 'N/A'}</p>
                            </div>
                        </div>
                        <div className="row mt-3">
                            <div className="col-md-12">
                                <label className="form-label"><strong>El cliente compró a:</strong></label>
                                <select
                                    className="form-select"
                                    name="sold_to_company"
                                    value={formData.sold_to_company || ''}
                                    onChange={handleChange}
                                >
                                    <option value="">Seleccionar empresa...</option>
                                    <option value="Refacciones partes y servicios para gruas industriales sa de cv">
                                        Refacciones partes y servicios para gruas industriales sa de cv
                                    </option>
                                    <option value="Comercializadora Rgi sa de cv">
                                        Comercializadora Rgi sa de cv
                                    </option>
                                    <option value="Grupo de Soluciones Repase Sa de Cv">
                                        Grupo de Soluciones Repase Sa de Cv
                                    </option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>

                {/* Información del Proveedor */}
                <div className="card shadow-sm mb-4">
                    <div className="card-header bg-warning">
                        <h5 className="card-title mb-0">Información del Proveedor</h5>
                    </div>
                    <div className="card-body">
                        <div className="row g-3">
                            <div className="col-md-6">
                                <label className="form-label">Proveedor</label>
                                <select
                                    className="form-select"
                                    name="supplier_id"
                                    value={formData.supplier_id}
                                    onChange={handleChange}
                                >
                                    <option value="">Seleccionar proveedor...</option>
                                    {suppliers.map(supplier => (
                                        <option key={supplier.id} value={supplier.id}>
                                            {supplier.company_name}
                                        </option>
                                    ))}
                                </select>
                            </div>
                            <div className="col-md-3">
                                <label className="form-label">Moneda</label>
                                <select
                                    className="form-select"
                                    name="currency"
                                    value={formData.currency}
                                    onChange={handleChange}
                                >
                                    <option value="MXN">MXN</option>
                                    <option value="USD">USD</option>
                                    <option value="EUR">EUR</option>
                                </select>
                            </div>
                            <div className="col-md-3">
                                <label className="form-label">Fecha de Entrega</label>
                                <input
                                    type="date"
                                    className="form-control"
                                    name="delivery_date"
                                    value={formData.delivery_date}
                                    onChange={handleChange}
                                />
                            </div>
                            {order.order_type === 'national' && (
                                <div className="col-md-12">
                                    <div className="form-check">
                                        <input
                                            className="form-check-input"
                                            type="checkbox"
                                            id="apply_iva"
                                            name="apply_iva"
                                            checked={formData.apply_iva}
                                            onChange={handleChange}
                                        />
                                        <label className="form-check-label" htmlFor="apply_iva">
                                            Aplicar IVA (16%)
                                        </label>
                                    </div>
                                </div>
                            )}
                        </div>
                    </div>
                </div>

                {/* Items */}
                <div className="card shadow-sm mb-4">
                    <div className="card-header bg-primary text-white">
                        <h5 className="card-title mb-0">Items de la Orden</h5>
                    </div>
                    <div className="card-body p-0">
                        <div className="table-responsive">
                            <table className="table table-hover mb-0">
                                <thead className="table-light">
                                    <tr>
                                        <th className="px-3">#</th>
                                        <th className="px-3">Descripción</th>
                                        <th className="px-3">No. Parte</th>
                                        <th className="px-3">Cant.</th>
                                        <th className="px-3">Precio Unit. Cliente</th>
                                        <th className="px-3 bg-warning text-dark">Costo Unit. Proveedor</th>
                                        <th className="px-3 bg-warning text-dark">Costo Total Proveedor</th>
                                        <th className="px-3">Tiempo Entrega</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    {items.map((item, index) => (
                                        <tr key={item.id}>
                                            <td className="px-3">{index + 1}</td>
                                            <td className="px-3">{item.description}</td>
                                            <td className="px-3">{item.part_number || 'N/A'}</td>
                                            <td className="px-3">{item.quantity}</td>
                                            <td className="px-3">${parseFloat(item.unit_price).toFixed(2)}</td>
                                            <td className="px-3 bg-warning bg-opacity-10">
                                                <input
                                                    type="number"
                                                    className="form-control form-control-sm"
                                                    step="0.01"
                                                    value={item.supplier_cost || ''}
                                                    onChange={(e) => handleItemCostChange(item.id, e.target.value)}
                                                    placeholder="0.00"
                                                />
                                            </td>
                                            <td className="px-3 bg-warning bg-opacity-10 fw-bold">
                                                ${((parseFloat(item.supplier_cost) || 0) * (parseFloat(item.quantity) || 0)).toFixed(2)}
                                            </td>
                                            <td className="px-3">
                                                <input
                                                    type="text"
                                                    className="form-control form-control-sm"
                                                    value={item.supplier_delivery_time !== undefined ? item.supplier_delivery_time : (item.delivery_time || '')}
                                                    onChange={(e) => handleItemDeliveryTimeChange(item.id, e.target.value)}
                                                    placeholder="Tiempo entrega"
                                                />
                                            </td>
                                        </tr>
                                    ))}
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                {/* Totales */}
                <div className="card shadow-sm mb-4">
                    <div className="card-body">
                        <div className="row">
                            <div className="col-md-6 offset-md-6">
                                <table className="table table-borderless mb-0">
                                    <tbody>
                                        <tr>
                                            <td className="text-end"><strong>Subtotal:</strong></td>
                                            <td className="text-end">${totals.subtotal.toFixed(2)}</td>
                                        </tr>
                                        {order.order_type === 'national' && formData.apply_iva && (
                                            <tr>
                                                <td className="text-end"><strong>IVA (16%):</strong></td>
                                                <td className="text-end">${totals.iva.toFixed(2)}</td>
                                            </tr>
                                        )}
                                        <tr className="border-top">
                                            <td className="text-end"><h5 className="mb-0">Total:</h5></td>
                                            <td className="text-end"><h5 className="mb-0 text-primary">${totals.total.toFixed(2)} {formData.currency}</h5></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                {/* Botones */}
                <div className="d-flex justify-content-end gap-2 mb-4">
                    <button type="button" className="btn btn-secondary" onClick={() => navigate('/orders')}>
                        Cancelar
                    </button>
                    <button type="submit" className="btn btn-primary" disabled={saving}>
                        {saving ? (
                            <>
                                <span className="spinner-border spinner-border-sm me-2" role="status"></span>
                                Guardando...
                            </>
                        ) : (
                            <>
                                <Save size={20} className="me-2" />
                                Guardar Cambios
                            </>
                        )}
                    </button>
                </div>
            </form>
        </div>
    );
};

export default OrderEdit;
