import React, { useEffect, useState } from 'react';
import { useNavigate, useParams } from 'react-router-dom';
import { ArrowLeft, Edit, FileText, Package, Download } from 'lucide-react';
import { API_URL, BASE_URL } from '../config';
import ClientLink from '../components/common/ClientLink';

import { generateProfessionalOrderExcel } from '../utils/excelGenerator';

const OrderView = () => {
    const navigate = useNavigate();
    const { id } = useParams();
    const [loading, setLoading] = useState(true);
    const [order, setOrder] = useState(null);

    useEffect(() => {
        fetchOrder();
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
        } catch (error) {
            console.error('Error fetching order:', error);
            alert('Error al cargar la orden');
        } finally {
            setLoading(false);
        }
    };

    // Calcular totales
    const calculateTotals = () => {
        if (!order || !order.items) return { subtotal: 0, iva: 0, total: 0 };

        const subtotal = order.items.reduce((sum, item) => {
            const cost = parseFloat(item.supplier_cost) || 0;
            return sum + cost;
        }, 0);

        let iva = 0;
        if (order.order_type === 'national' && order.order_apply_iva == 1) {
            iva = subtotal * 0.16;
        }

        const total = subtotal + iva;

        return { subtotal, iva, total };
    };

    // Función para descargar Excel con formato profesional
    const downloadExcel = () => {
        generateProfessionalOrderExcel(order);
    };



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

    const totals = calculateTotals();

    return (
        <div className="container-fluid">
            <div className="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h1 className="h3 mb-0 text-gray-800">
                        <Package size={24} className="me-2" />
                        Solicitud de Compra: {order.order_number}
                    </h1>
                    <p className="text-muted mb-0">Cotización: {order.quotation_number}</p>
                </div>
                <div className="d-flex gap-2">
                    <button className="btn btn-warning" onClick={() => navigate(`/orders/edit/${id}`)}>
                        <Edit size={20} className="me-2" />
                        Editar
                    </button>

                    <button
                        className="btn btn-success"
                        onClick={downloadExcel}
                        disabled={!order.order_supplier_id}
                        title={!order.order_supplier_id ? "Asigne un proveedor para descargar el Excel" : "Excel Profesional"}
                    >
                        <Download size={20} className="me-2" />
                        Excel Profesional
                    </button>

                    <button className="btn btn-secondary" onClick={() => navigate('/orders')}>
                        <ArrowLeft size={20} className="me-2" />
                        Volver
                    </button>
                </div>
            </div>

            {/* Información del Cliente */}
            <div className="card shadow-sm mb-4">
                <div className="card-header bg-info text-white">
                    <h5 className="card-title mb-0">Información del Cliente</h5>
                </div>
                <div className="card-body">
                    <div className="row">
                        <div className="col-md-6">
                            <p className="mb-2"><strong>Cliente:</strong> <ClientLink clientId={order.client_id}>{order.client_name}</ClientLink></p>
                            {order.client_company && <p className="mb-2"><strong>Empresa:</strong> {order.client_company}</p>}
                            {order.client_email && <p className="mb-2"><strong>Email:</strong> {order.client_email}</p>}
                            {order.sold_to_company && <p className="mb-2"><strong>El cliente compró a:</strong> {order.sold_to_company}</p>}
                        </div>
                        <div className="col-md-6">
                            <p className="mb-2"><strong>Total Oferta al Cliente:</strong> ${parseFloat(order.total).toFixed(2)} {order.currency}</p>
                            <p className="mb-2"><strong>Marca/Modelo:</strong> {order.brand || 'N/A'}</p>
                            <p className="mb-2"><strong>Condiciones de Pago:</strong> {order.payment_terms || 'N/A'}</p>
                            <p className="mb-2"><strong>Tipo de Orden:</strong>
                                {order.order_type === 'international' ? (
                                    <span className="badge bg-primary ms-2">Internacional</span>
                                ) : (
                                    <span className="badge bg-success ms-2">Nacional</span>
                                )}
                            </p>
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
                    {order.supplier_name ? (
                        <div className="row">
                            <div className="col-md-6">
                                <p className="mb-2"><strong>Compañía:</strong> {order.supplier_name}</p>
                                {order.supplier_contact && <p className="mb-2"><strong>Contacto:</strong> {order.supplier_contact}</p>}
                                {order.supplier_email && <p className="mb-2"><strong>Email:</strong> {order.supplier_email}</p>}
                            </div>
                            <div className="col-md-6">
                                {order.supplier_phone && <p className="mb-2"><strong>Teléfono:</strong> {order.supplier_phone}</p>}
                                {order.supplier_country && <p className="mb-2"><strong>País:</strong> {order.supplier_country}</p>}
                                <p className="mb-2"><strong>Moneda:</strong> {order.order_currency || 'MXN'}</p>
                                {order.order_delivery_date && (
                                    <p className="mb-2"><strong>Fecha de Entrega:</strong> {new Date(order.order_delivery_date).toLocaleDateString()}</p>
                                )}
                                {order.order_type === 'national' && (
                                    <div className="mb-2">
                                        <strong>Aplicar IVA:</strong>
                                        <div className="form-check form-switch d-inline-block ms-2">
                                            <input
                                                className="form-check-input"
                                                type="checkbox"
                                                checked={order.order_apply_iva == 1}
                                                disabled
                                                readOnly
                                            />
                                            <label className="form-check-label ms-1">
                                                {order.order_apply_iva == 1 ? 'La solicitud aplica IVA' : 'La solicitud no aplica IVA'}
                                            </label>
                                        </div>
                                    </div>
                                )}
                            </div>
                        </div>
                    ) : (
                        <p className="text-muted mb-0">No se ha asignado proveedor</p>
                    )}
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
                                    <th className="px-3">Cantidad</th>
                                    <th className="px-3">Precio Unit. Cliente</th>
                                    <th className="px-3">Subtotal Cliente</th>
                                    <th className="px-3 bg-warning bg-opacity-10">Costo Total Proveedor</th>
                                    <th className="px-3">Tiempo Entrega</th>
                                </tr>
                            </thead>
                            <tbody>
                                {order.items && order.items.map((item, index) => (
                                    <tr key={item.id}>
                                        <td className="px-3">{index + 1}</td>
                                        <td className="px-3">{item.description}</td>
                                        <td className="px-3">{item.part_number || 'N/A'}</td>
                                        <td className="px-3">{item.quantity}</td>
                                        <td className="px-3">${parseFloat(item.unit_price).toFixed(2)}</td>
                                        <td className="px-3">${parseFloat(item.subtotal).toFixed(2)}</td>
                                        <td className="px-3 bg-warning bg-opacity-10">
                                            {item.supplier_cost ? (
                                                <strong>${parseFloat(item.supplier_cost).toFixed(2)}</strong>
                                            ) : (
                                                <span className="text-muted">No asignado</span>
                                            )}
                                        </td>
                                        <td className="px-3">{item.supplier_delivery_time || item.delivery_time || 'ENTREGA INMEDIATA'}</td>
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
                        <div className="col-md-6">
                            <h5 className="mb-3">Totales Cliente</h5>
                            <table className="table table-borderless table-sm">
                                <tbody>
                                    <tr>
                                        <td><strong>Subtotal:</strong></td>
                                        <td className="text-end">${parseFloat(order.subtotal).toFixed(2)}</td>
                                    </tr>
                                    <tr>
                                        <td><strong>IVA ({order.tax_rate}%):</strong></td>
                                        <td className="text-end">${parseFloat(order.tax_amount).toFixed(2)}</td>
                                    </tr>
                                    <tr className="border-top">
                                        <td><h6 className="mb-0">Total:</h6></td>
                                        <td className="text-end"><h6 className="mb-0 text-success">${parseFloat(order.total).toFixed(2)} {order.currency}</h6></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <div className="col-md-6">
                            <h5 className="mb-3">Totales Proveedor</h5>
                            <table className="table table-borderless table-sm">
                                <tbody>
                                    <tr>
                                        <td><strong>Subtotal:</strong></td>
                                        <td className="text-end">${totals.subtotal.toFixed(2)}</td>
                                    </tr>
                                    {order.order_type === 'national' && order.order_apply_iva == 1 && (
                                        <tr>
                                            <td><strong>IVA (16%):</strong></td>
                                            <td className="text-end">${totals.iva.toFixed(2)}</td>
                                        </tr>
                                    )}
                                    <tr className="border-top">
                                        <td><h6 className="mb-0">Total:</h6></td>
                                        <td className="text-end"><h6 className="mb-0 text-primary">${totals.total.toFixed(2)} {order.order_currency || 'MXN'}</h6></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    );
};

export default OrderView;
