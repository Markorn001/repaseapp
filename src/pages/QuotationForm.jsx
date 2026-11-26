import React, { useState, useEffect } from 'react';
import { useNavigate, useParams, useSearchParams } from 'react-router-dom';
import { Save, ArrowLeft, Plus, Trash2, List, Calendar, User, Clock, CreditCard, MapPin, Tag, Image as ImageIcon, FileText, X, FileSpreadsheet, Truck } from 'lucide-react';
import { API_URL, BASE_URL } from '../config';
import ClientLink from '../components/common/ClientLink';
import { generateQuotationInvoiceExcel } from '../utils/excelGenerator';

const TECHNICAL_NOTE_TEXT = "Esta cotización fue realizada en base a la poca información proporcionada por el cliente, se solicitó apoyo técnico a fábrica sin embargo estimado cliente le pedimos que cualquier duda la hagan antes de emitir la orden de compra, ya que no se aceptan cambios ni devoluciones por esta pieza.";

const QuotationForm = ({ readOnly = false }) => {
    const navigate = useNavigate();
    const { id } = useParams();
    const [searchParams] = useSearchParams();
    const [loading, setLoading] = useState(false);
    // Contactos y equipos de la compañía seleccionada
    const [clientContacts, setClientContacts] = useState([]);
    const [clientEquipment, setClientEquipment] = useState([]);
    const [clients, setClients] = useState([]);
    const [brands, setBrands] = useState([]);

    // Image handling
    const [existingImages, setExistingImages] = useState([]);
    const [pendingImages, setPendingImages] = useState([]);
    const [clientCreditInfo, setClientCreditInfo] = useState(null);
    const [clientSearch, setClientSearch] = useState('');
    const [showClientList, setShowClientList] = useState(false);
    const [technicalNoteEnabled, setTechnicalNoteEnabled] = useState(false);

    // Menú para descargar la Solicitud de Factura (Excel) eligiendo empresa emisora
    const [showExcelMenu, setShowExcelMenu] = useState(false);
    const EMISORAS = [
        { key: '1', name: 'Refacciones partes y servicios para grúas industriales S.A de C.V' },
        { key: '2', name: 'Comercializadora RGI S.A de C.V' },
        { key: '3', name: 'Grupo de Soluciones Repase S.A de C.V' },
    ];

    const downloadExcel = async (empresaKey) => {
        const emp = EMISORAS.find(e => e.key === empresaKey);
        setShowExcelMenu(false);
        try {
            const res = await fetch(`${API_URL}/get_quotation/${id}`, { credentials: 'include' });
            const quotation = await res.json();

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
        }
    };

    // Initial state
    const [formData, setFormData] = useState({
        client_id: '',
        client_name: '',
        client_company: '',
        client_email: '',
        client_contact: '',

        quotation_date: new Date().toISOString().split('T')[0],
        validity_days: 15,
        valid_until: '',

        currency: 'MXN',
        exchange_rate: 1.00,
        payment_terms: '',
        delivery_location: 'SUS INSTALACIONES',
        brand: '',
        show_brand: true,
        equipment_data: '',
        equipment_id: '',

        notes: '',
        status: 'draft',
        tax_rate: 16.00,
        discount_rate: 0,

        items: [
            {
                item_number: 1,
                part_number: '',
                description: '',
                quantity: 1,
                unit_price: 0,
                delivery_time: '',
                subtotal: 0
            }
        ]
    });

    // Calculated totals
    const [totals, setTotals] = useState({
        subtotal: 0,
        discountAmount: 0,
        subtotalAfterDiscount: 0,
        taxAmount: 0,
        total: 0
    });

    useEffect(() => {
        fetchClients();
        fetchBrands();
        if (id) {
            fetchQuotation();
        } else {
            calculateValidUntil(new Date().toISOString().split('T')[0], 10);
        }
    }, [id]);

    useEffect(() => {
        calculateTotals();
    }, [formData.items, formData.tax_rate, formData.discount_rate]);

    useEffect(() => {
        calculateValidUntil(formData.quotation_date, formData.validity_days);
    }, [formData.quotation_date, formData.validity_days]);

    // Clean up object URLs to avoid memory leaks
    useEffect(() => {
        return () => {
            pendingImages.forEach(img => URL.revokeObjectURL(img.preview));
        };
    }, [pendingImages]);

    const calculateValidUntil = (startDate, days) => {
        if (!startDate || days === '') return;
        const date = new Date(startDate);
        date.setDate(date.getDate() + parseInt(days));
        setFormData(prev => ({ ...prev, valid_until: date.toISOString().split('T')[0] }));
    };

    const fetchClients = async () => {
        try {
            const response = await fetch(`${API_URL}/get_clients`, {
                credentials: 'include'  // Enviar cookies de sesión para filtrar por rol
            });
            const data = await response.json();
            setClients(data);
        } catch (error) {
            console.error('Error fetching clients:', error);
        }
    };

    const fetchBrands = async () => {
        try {
            const response = await fetch(`${API_URL}/get_brands`, {
                credentials: 'include'
            });
            const data = await response.json();
            setBrands(data);
        } catch (error) {
            console.error('Error fetching brands:', error);
        }
    };

    const fetchClientCredit = async (clientId) => {
        if (!clientId) {
            setClientCreditInfo(null);
            return;
        }

        try {
            const response = await fetch(`${API_URL}/get_client_credit/${clientId}`, {
                credentials: 'include'
            });
            const data = await response.json();
            if (!data.error) {
                setClientCreditInfo(data);
            } else {
                setClientCreditInfo(null);
            }
        } catch (error) {
            console.error('Error fetching client credit:', error);
            setClientCreditInfo(null);
        }
    };

    const fetchClientExtras = async (clientId) => {
        if (!clientId) {
            setClientContacts([]);
            setClientEquipment([]);
            return;
        }
        try {
            const [cRes, eRes] = await Promise.all([
                fetch(`${API_URL}/get_client/${clientId}`, { credentials: 'include' }),
                fetch(`${API_URL}/get_client_equipment/${clientId}`, { credentials: 'include' }),
            ]);
            const c = await cRes.json();
            const e = await eRes.json();
            setClientContacts(Array.isArray(c.contacts) ? c.contacts : []);
            setClientEquipment(Array.isArray(e) ? e : []);
        } catch (error) {
            console.error('Error fetching client contacts/equipment:', error);
        }
    };

    const selectContact = (contactId) => {
        const c = clientContacts.find(x => String(x.id) === contactId);
        if (!c) return;
        setFormData(prev => ({
            ...prev,
            client_name: c.nombre,
            client_email: c.email || '',
            client_contact: c.telefono || ''
        }));
    };

    const selectEquipment = (equipmentId) => {
        const eq = clientEquipment.find(x => String(x.id) === equipmentId);
        setFormData(prev => ({
            ...prev,
            equipment_id: equipmentId,
            equipment_data: eq
                ? [`${eq.tipo_equipo}: ${eq.marca} ${eq.modelo}`, `Serie: ${eq.numero_serie}`, eq.anio ? `Año: ${eq.anio}` : null].filter(Boolean).join(' / ')
                : prev.equipment_data
        }));
    };

    const fetchQuotation = async () => {
        try {
            setLoading(true);
            const response = await fetch(`${API_URL}/get_quotation/${id}`, {
                credentials: 'include'
            });
            const data = await response.json();

            if (data.error) {
                alert(data.error);
                navigate('/quotations');
                return;
            }

            const items = Array.isArray(data.items) ? data.items : [];

            setFormData({
                ...data,
                items: items,
                quotation_date: data.quotation_date,
                validity_days: data.validity_days || 15,
                payment_terms: data.payment_terms || '',
                delivery_location: data.delivery_location || 'SUS INSTALACIONES',
                brand: data.brand || '',
                show_brand: data.show_brand === undefined ? true : (data.show_brand == 1),
                equipment_data: data.equipment_data || '',
                tax_rate: data.tax_rate || 16.00
            });

            if (data.notes && data.notes.includes(TECHNICAL_NOTE_TEXT)) {
                setTechnicalNoteEnabled(true);
            }

            setExistingImages(data.images || []);

            // Fetch credit info if client is selected
            if (data.client_id) {
                fetchClientCredit(data.client_id);
                fetchClientExtras(data.client_id);
            }
        } catch (error) {
            console.error('Error fetching quotation:', error);
        } finally {
            setLoading(false);
        }
    };

    const calculateTotals = () => {
        let subtotal = 0;
        formData.items.forEach(item => {
            const quantity = parseFloat(item.quantity) || 0;
            const unitPrice = parseFloat(item.unit_price) || 0;
            subtotal += quantity * unitPrice;
        });

        const discountRate = parseFloat(formData.discount_rate) || 0;
        const discountAmount = (subtotal * discountRate) / 100;
        const subtotalAfterDiscount = subtotal - discountAmount;

        const taxRate = parseFloat(formData.tax_rate) || 0;
        const taxAmount = (subtotalAfterDiscount * taxRate) / 100;

        const total = subtotalAfterDiscount + taxAmount;

        setTotals({
            subtotal,
            discountAmount,
            subtotalAfterDiscount,
            taxAmount,
            total
        });
    };

    const handleClientSearch = (e) => {
        const value = e.target.value;
        setClientSearch(value);
        setShowClientList(true);

        // If searching and a client was already selected, clear selection if search doesn't match
        if (formData.client_id && formData.client_name !== value) {
            // we don't clear immediately to allow typing, but we might want to 
            // handle selection strictly.
        }
    };

    const selectClient = (selectedClient) => {
        setFormData(prev => ({
            ...prev,
            client_id: selectedClient.id,
            client_name: selectedClient.nombre,
            client_company: selectedClient.empresa || '',
            client_email: selectedClient.email || '',
            client_contact: selectedClient.contacto || ''
        }));
        setClientSearch(`${selectedClient.nombre} ${selectedClient.empresa ? `(${selectedClient.empresa})` : ''}`);
        setShowClientList(false);
        fetchClientCredit(selectedClient.id);
        fetchClientExtras(selectedClient.id);
        setFormData(prev => ({ ...prev, equipment_id: '' }));
    };

    // "Nueva cotización" desde la ficha del cliente: /quotations/create?client_id=X
    useEffect(() => {
        const preset = searchParams.get('client_id');
        if (id || !preset || formData.client_id || clients.length === 0) return;
        const client = clients.find(c => String(c.id) === preset);
        if (client) selectClient(client);
    }, [clients]);

    // Update clientSearch when formData.client_id changes (e.g. during initial fetch)
    useEffect(() => {
        if (formData.client_id && clients.length > 0) {
            const client = clients.find(c => c.id === formData.client_id);
            if (client) {
                setClientSearch(`${client.nombre} ${client.empresa ? `(${client.empresa})` : ''}`);
            }
        }
    }, [formData.client_id, clients]);

    const filteredClients = clients.filter(client => {
        const search = clientSearch.toLowerCase();
        return (
            client.nombre.toLowerCase().includes(search) ||
            (client.empresa && client.empresa.toLowerCase().includes(search))
        );
    });

    const handleChange = (e) => {
        const { name, value } = e.target;
        setFormData(prev => ({ ...prev, [name]: value }));
    };

    const addItem = () => {
        setFormData(prev => ({
            ...prev,
            items: [
                ...prev.items,
                {
                    item_number: prev.items.length + 1,
                    part_number: '',
                    description: '',
                    quantity: 1,
                    unit_price: 0,
                    delivery_time: '',
                    subtotal: 0
                }
            ]
        }));
    };

    const removeItem = (index) => {
        const newItems = formData.items.filter((_, i) => i !== index);
        setFormData(prev => ({ ...prev, items: newItems }));
    };

    const handleItemChange = (index, field, value) => {
        const newItems = [...formData.items];
        newItems[index][field] = value;

        if (field === 'quantity' || field === 'unit_price') {
            const qty = parseFloat(newItems[index].quantity) || 0;
            const price = parseFloat(newItems[index].unit_price) || 0;
            newItems[index].subtotal = qty * price;
        }

        setFormData(prev => ({ ...prev, items: newItems }));
    };

    // Image handling functions
    const handleImageSelect = (e) => {
        if (e.target.files) {
            const files = Array.from(e.target.files);
            const newPendingImages = files.map(file => ({
                file,
                preview: URL.createObjectURL(file)
            }));
            setPendingImages(prev => [...prev, ...newPendingImages]);
        }
    };

    const removePendingImage = (index) => {
        setPendingImages(prev => {
            const newImages = [...prev];
            URL.revokeObjectURL(newImages[index].preview);
            newImages.splice(index, 1);
            return newImages;
        });
    };

    const deleteExistingImage = async (imageId) => {
        if (!window.confirm('¿Estás seguro de que deseas eliminar esta imagen?')) return;

        try {
            const response = await fetch(`${API_URL}/delete_quotation_image/${imageId}`, {
                method: 'DELETE',
                credentials: 'include'
            });
            const data = await response.json();

            if (data.success) {
                setExistingImages(prev => prev.filter(img => img.id !== imageId));
            } else {
                alert('Error al eliminar imagen');
            }
        } catch (error) {
            console.error('Error deleting image:', error);
            alert('Error de conexión');
        }
    };

    const uploadImages = async (quotationId, imagesToUpload) => {
        for (const imgObj of imagesToUpload) {
            const formData = new FormData();
            formData.append('quotation_id', quotationId);
            formData.append('image', imgObj.file);

            try {
                await fetch(`${API_URL}/upload_quotation_image`, {
                    method: 'POST',
                    credentials: 'include',
                    body: formData
                });
            } catch (error) {
                console.error('Error uploading image:', error);
                // Continue with other images even if one fails
            }
        }
    };

    const handleTechnicalNoteToggle = (e) => {
        const isChecked = e.target.checked;
        setTechnicalNoteEnabled(isChecked);

        let currentNotes = formData.notes || '';

        if (isChecked) {
            if (!currentNotes.includes(TECHNICAL_NOTE_TEXT)) {
                // Agregar al final (con salto de línea si ya hay algo)
                const newNotes = currentNotes.trim() ? `${currentNotes.trim()}\n\n${TECHNICAL_NOTE_TEXT}` : TECHNICAL_NOTE_TEXT;
                setFormData(prev => ({ ...prev, notes: newNotes }));
            }
        } else {
            // Remover el texto si está presente
            if (currentNotes.includes(TECHNICAL_NOTE_TEXT)) {
                // Intentar remover con los saltos de línea anteriores si existen
                let newNotes = currentNotes.replace(`\n\n${TECHNICAL_NOTE_TEXT}`, '');
                // Si no funcionó (quizás no había saltos de línea o era el único texto), remover directo
                if (newNotes === currentNotes) {
                    newNotes = currentNotes.replace(TECHNICAL_NOTE_TEXT, '');
                }
                setFormData(prev => ({ ...prev, notes: newNotes.trim() }));
            }
        }
    };

    const handleSubmit = async (e) => {
        e.preventDefault();
        setLoading(true);

        try {
            const url = id
                ? `${API_URL}/update_quotation/${id}`
                : `${API_URL}/create_quotation`;

            const itemsToSend = formData.items.map(item => ({
                ...item,
                quantity: parseFloat(item.quantity) || 0,
                unit_price: parseFloat(item.unit_price) || 0,
                subtotal: (parseFloat(item.quantity) || 0) * (parseFloat(item.unit_price) || 0),
                delivery_time: item.delivery_time || ''
            }));

            if (itemsToSend.length === 0) {
                alert('Debes agregar al menos un item a la cotización');
                setLoading(false);
                return;
            }

            const dataToSend = {
                ...formData,
                items: itemsToSend,
                items_json: JSON.stringify(itemsToSend)
            };

            const response = await fetch(url, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                credentials: 'include',  // Enviar cookies de sesión
                body: JSON.stringify(dataToSend)
            });

            const data = await response.json();

            if (data.success) {
                const quotationId = id || data.id;

                // Upload pending images if any
                if (pendingImages.length > 0 && quotationId) {
                    await uploadImages(quotationId, pendingImages);
                }

                navigate('/quotations');
            } else {
                alert('Error: ' + data.message);
            }
        } catch (error) {
            console.error('Error submitting form:', error);
            alert('Error de conexión con el servidor');
        } finally {
            setLoading(false);
        }
    };

    return (
        <div className="container-fluid mb-5">
            <div className="card shadow-sm border-0">
                <div className="card-header bg-white py-3">
                    <div className="d-flex justify-content-between align-items-center">
                        <h5 className="mb-0 text-primary">
                            {id ? (readOnly ? 'Detalle de Cotización' : 'Editar Cotización') : 'Nueva Cotización'}
                            {id && <span className="text-dark ms-2">#{formData.quotation_number}</span>}
                        </h5>
                        <div>
                            <button
                                type="button"
                                onClick={() => navigate('/quotations')}
                                className="btn btn-outline-secondary btn-sm me-2"
                            >
                                <ArrowLeft className="me-1" size={16} /> Volver
                            </button>
                            {id && (
                                <button
                                    type="button"
                                    onClick={() => window.open(`${BASE_URL}/index.php/Pdf_generator/quotation/${id}`, '_blank')}
                                    className="btn btn-outline-danger btn-sm me-2"
                                >
                                    <FileText className="me-1" size={16} /> Ver PDF
                                </button>
                            )}
                            {id && (
                                <div className="d-inline-block position-relative me-2">
                                    <button
                                        type="button"
                                        onClick={() => setShowExcelMenu(prev => !prev)}
                                        className="btn btn-outline-success btn-sm"
                                    >
                                        <FileSpreadsheet className="me-1" size={16} /> Solicitud de Factura
                                    </button>
                                    {showExcelMenu && (
                                        <>
                                            <div
                                                className="position-fixed top-0 start-0 w-100 h-100"
                                                style={{ zIndex: 1040 }}
                                                onClick={() => setShowExcelMenu(false)}
                                            />
                                            <div
                                                className="position-absolute end-0 mt-1 bg-white border rounded shadow"
                                                style={{ zIndex: 1050, minWidth: '320px' }}
                                            >
                                                <div className="px-3 py-2 small text-muted border-bottom">
                                                    Empresa emisora:
                                                </div>
                                                {EMISORAS.map((emp) => (
                                                    <button
                                                        key={emp.key}
                                                        type="button"
                                                        className="dropdown-item text-wrap py-2 px-3"
                                                        onClick={() => downloadExcel(emp.key)}
                                                    >
                                                        <FileSpreadsheet size={14} className="me-2 text-success" />
                                                        {emp.name}
                                                    </button>
                                                ))}
                                            </div>
                                        </>
                                    )}
                                </div>
                            )}
                            {!readOnly && (
                                <button
                                    type="submit"
                                    form="quotationForm"
                                    disabled={loading}
                                    className="btn btn-primary btn-sm"
                                >
                                    <Save className="me-1" size={16} />
                                    {loading ? 'Guardando...' : 'Guardar Cotización'}
                                </button>
                            )}
                        </div>
                    </div>
                </div>

                <div className="card-body">
                    <form id="quotationForm" onSubmit={handleSubmit}>
                        {/* 1. Client & Dates */}
                        <div className="row mb-4">
                            <div className="col-12">
                                <h6 className="text-primary border-bottom pb-2 mb-3">
                                    <User className="me-2" size={18} /> Información del Cliente
                                </h6>
                            </div>
                            <div className="col-md-6">
                                <div className="position-relative mb-3">
                                    <div className="input-group">
                                    <div className="form-floating">
                                        <input
                                            type="text"
                                            className="form-control"
                                            id="client_search"
                                            placeholder="Buscar Cliente..."
                                            value={clientSearch}
                                            onChange={handleClientSearch}
                                            onFocus={() => setShowClientList(true)}
                                            autoComplete="off"
                                            disabled={readOnly}
                                            required
                                        />
                                        <label htmlFor="client_search">Cliente *</label>
                                    </div>
                                    {formData.client_id && (
                                        <ClientLink
                                            clientId={formData.client_id}
                                            newTab
                                            iconOnly
                                            className="input-group-text px-3"
                                        />
                                    )}
                                    </div>

                                    {showClientList && !readOnly && (
                                        <div
                                            className="list-group position-absolute w-100 shadow-lg"
                                            style={{
                                                zIndex: 1000,
                                                maxHeight: '250px',
                                                overflowY: 'auto',
                                                top: '100%'
                                            }}
                                        >
                                            {filteredClients.length > 0 ? (
                                                filteredClients.map(client => (
                                                    <button
                                                        key={client.id}
                                                        type="button"
                                                        className={`list-group-item list-group-item-action ${formData.client_id === client.id ? 'active' : ''}`}
                                                        onClick={() => selectClient(client)}
                                                    >
                                                        <div className="d-flex justify-content-between align-items-center">
                                                            <span>{client.nombre}</span>
                                                            {client.empresa && (
                                                                <small className={formData.client_id === client.id ? 'text-white' : 'text-muted'}>
                                                                    {client.empresa}
                                                                </small>
                                                            )}
                                                        </div>
                                                    </button>
                                                ))
                                            ) : (
                                                <div className="list-group-item disabled text-center">
                                                    No se encontraron clientes
                                                </div>
                                            )}
                                        </div>
                                    )}
                                    {/* Overlay invisible to click out of dropdown */}
                                    {showClientList && (
                                        <div
                                            style={{ position: 'fixed', top: 0, left: 0, right: 0, bottom: 0, zIndex: 999 }}
                                            onClick={() => setShowClientList(false)}
                                        />
                                    )}
                                </div>
                            </div>
                            <div className="col-md-6">
                                <div className="form-floating mb-3">
                                    <input
                                        type="date"
                                        className="form-control"
                                        id="quotation_date"
                                        name="quotation_date"
                                        value={formData.quotation_date}
                                        onChange={handleChange}
                                        disabled={readOnly}
                                        required
                                    />
                                    <label htmlFor="quotation_date">Fecha de Cotización *</label>
                                </div>
                            </div>
                            {clientContacts.length > 0 && (
                                <div className="col-md-6">
                                    <div className="form-floating mb-3">
                                        <select
                                            className="form-select"
                                            id="client_contact_select"
                                            value={String(clientContacts.find(c => c.nombre === formData.client_name)?.id || '')}
                                            onChange={(e) => selectContact(e.target.value)}
                                            disabled={readOnly}
                                        >
                                            {!clientContacts.some(c => c.nombre === formData.client_name) && <option value="">{formData.client_name || 'Seleccionar'}</option>}
                                            {clientContacts.map(c => (
                                                <option key={c.id} value={String(c.id)}>
                                                    {c.nombre}{c.area ? ` – ${c.area}` : ''}{c.is_primary == 1 ? ' (principal)' : ''}
                                                </option>
                                            ))}
                                        </select>
                                        <label htmlFor="client_contact_select">Contacto que recibe la cotización</label>
                                    </div>
                                </div>
                            )}
                            {clientCreditInfo && (
                                <div className="col-md-6 d-flex align-items-center mb-3">
                                    <span className={`badge fs-6 ${clientCreditInfo.flete_autorizado == 1 ? 'bg-success' : 'bg-secondary'}`}>
                                        <Truck size={16} className="me-2" />
                                        Flete autorizado: {clientCreditInfo.flete_autorizado == 1 ? 'Sí (flete gratis)' : 'No'}
                                    </span>
                                </div>
                            )}
                        </div>

                        {/* Credit Information Display */}
                        {clientCreditInfo && clientCreditInfo.credit_authorized && formData.payment_terms === 'credito' && (
                            <div className="row mb-4">
                                <div className="col-12">
                                    <div className="alert alert-info">
                                        <h6 className="mb-3">
                                            <CreditCard className="me-2" size={18} />
                                            Información de Crédito del Cliente
                                        </h6>
                                        <div className="row">
                                            <div className="col-md-4">
                                                <small className="text-muted d-block">Crédito Autorizado:</small>
                                                <div className="fw-bold fs-5">
                                                    ${parseFloat(clientCreditInfo.credit_amount || 0).toLocaleString('es-MX', {
                                                        minimumFractionDigits: 2,
                                                        maximumFractionDigits: 2
                                                    })} {formData.currency}
                                                </div>
                                            </div>
                                            <div className="col-md-4">
                                                <small className="text-muted d-block">Crédito Utilizado:</small>
                                                <div className="fw-bold fs-5 text-warning">
                                                    ${parseFloat(clientCreditInfo.used_credit || 0).toLocaleString('es-MX', {
                                                        minimumFractionDigits: 2,
                                                        maximumFractionDigits: 2
                                                    })} {formData.currency}
                                                </div>
                                            </div>
                                            <div className="col-md-4">
                                                <small className="text-muted d-block">Crédito Disponible:</small>
                                                <div className={`fw-bold fs-5 ${parseFloat(clientCreditInfo.available_credit || 0) > 0 ? 'text-success' : 'text-danger'}`}>
                                                    ${parseFloat(clientCreditInfo.available_credit || 0).toLocaleString('es-MX', {
                                                        minimumFractionDigits: 2,
                                                        maximumFractionDigits: 2
                                                    })} {formData.currency}
                                                </div>
                                            </div>
                                        </div>
                                        {parseFloat(totals.total) > parseFloat(clientCreditInfo.available_credit || 0) && (
                                            <div className="alert alert-warning mt-3 mb-0">
                                                <i className="fas fa-exclamation-triangle me-2"></i>
                                                <strong>Advertencia:</strong> El total de esta cotización (${parseFloat(totals.total).toLocaleString('es-MX', {
                                                    minimumFractionDigits: 2,
                                                    maximumFractionDigits: 2
                                                })} {formData.currency}) excede el crédito disponible del cliente.
                                            </div>
                                        )}
                                    </div>
                                </div>
                            </div>
                        )}

                        {/* 2. Quotation Configuration */}
                        <div className="row mb-4">
                            <div className="col-12">
                                <h6 className="text-primary border-bottom pb-2 mb-3">
                                    <Clock className="me-2" size={18} /> Configuración de la Cotización
                                </h6>
                            </div>

                            <div className="col-md-3">
                                <div className="form-floating mb-3">
                                    <input
                                        type="number"
                                        className="form-control"
                                        id="validity_days"
                                        name="validity_days"
                                        value={formData.validity_days}
                                        onChange={handleChange}
                                        min="1"
                                        max="365"
                                        disabled={readOnly}
                                        required
                                    />
                                    <label htmlFor="validity_days">Días de Vigencia</label>
                                </div>
                            </div>

                            <div className="col-md-3">
                                <div className="form-floating mb-3">
                                    <select
                                        className="form-select"
                                        id="currency"
                                        name="currency"
                                        value={formData.currency}
                                        onChange={handleChange}
                                        disabled={readOnly}
                                    >
                                        <option value="MXN">MXN - Peso Mexicano</option>
                                        <option value="USD">USD - Dólar Estadounidense</option>
                                        <option value="EUR">EUR - Euro</option>
                                    </select>
                                    <label htmlFor="currency">Moneda</label>
                                </div>
                            </div>

                            <div className="col-md-3">
                                <div className="form-floating mb-3">
                                    <select
                                        className="form-select"
                                        id="payment_terms"
                                        name="payment_terms"
                                        value={formData.payment_terms}
                                        onChange={handleChange}
                                        disabled={readOnly}
                                        required
                                    >
                                        <option value="">Seleccionar</option>
                                        <option value="credito">Crédito</option>
                                        <option value="contado">Contado</option>
                                        <option value="30 dias">30 días</option>
                                        <option value="60 dias">60 días</option>
                                        <option value="50% anticipo 50% aviso contra entrega">50% anticipo, 50% contra entrega</option>
                                        <option value="por cordinar">Por coordinar</option>
                                    </select>
                                    <label htmlFor="payment_terms">Condiciones de Pago *</label>
                                </div>
                            </div>

                            <div className="col-md-3">
                                <div className="form-floating mb-3">
                                    <input
                                        type="text"
                                        className="form-control"
                                        id="delivery_location"
                                        name="delivery_location"
                                        value={formData.delivery_location}
                                        onChange={handleChange}
                                        disabled={readOnly}
                                        required
                                    />
                                    <label htmlFor="delivery_location">Lugar de Entrega</label>
                                </div>
                            </div>

                            <div className="col-md-3">
                                <div className="form-floating mb-3">
                                    <select
                                        className="form-select"
                                        id="brand"
                                        name="brand"
                                        value={formData.brand}
                                        onChange={handleChange}
                                        disabled={readOnly}
                                    >
                                        <option value="">Seleccionar Marca</option>
                                        {brands.map(brand => (
                                            <option key={brand.id} value={brand.name}>
                                                {brand.name}
                                            </option>
                                        ))}
                                    </select>
                                    <label htmlFor="brand">Marca</label>
                                </div>
                                <div className="form-check form-switch mt-1 ms-1">
                                    <input
                                        className="form-check-input"
                                        type="checkbox"
                                        role="switch"
                                        id="show_brand"
                                        checked={!!formData.show_brand}
                                        onChange={(e) => setFormData(prev => ({ ...prev, show_brand: e.target.checked }))}
                                        disabled={readOnly}
                                    />
                                    <label className="form-check-label small" htmlFor="show_brand">
                                        Mostrar marca en la cotización
                                    </label>
                                </div>
                            </div>

                            <div className="col-md-3">
                                <div className="form-floating mb-3">
                                    <input
                                        type="number"
                                        className="form-control"
                                        id="tax_rate"
                                        name="tax_rate"
                                        value={formData.tax_rate}
                                        onChange={handleChange}
                                        step="0.01"
                                        min="0"
                                        max="100"
                                        disabled={readOnly}
                                    />
                                    <label htmlFor="tax_rate">Tasa de Impuesto (%)</label>
                                </div>
                            </div>

                            <div className="col-md-3">
                                <div className="form-floating mb-3">
                                    <input
                                        type="number"
                                        className="form-control"
                                        id="discount_rate"
                                        name="discount_rate"
                                        value={formData.discount_rate}
                                        onChange={handleChange}
                                        step="0.01"
                                        min="0"
                                        max="100"
                                        disabled={readOnly}
                                    />
                                    <label htmlFor="discount_rate">Descuento (%)</label>
                                </div>
                            </div>
                            <div className="col-md-3">
                                <div className="form-floating mb-3">
                                    <input
                                        type="date"
                                        className="form-control"
                                        value={formData.valid_until}
                                        disabled
                                        readOnly
                                    />
                                    <label>Válida Hasta</label>
                                </div>
                            </div>
                        </div>

                        {/* Datos del equipo proporcionado por el cliente */}
                        <div className="row">
                            {clientEquipment.length > 0 && (
                                <div className="col-md-6">
                                    <div className="form-floating mb-3">
                                        <select
                                            className="form-select"
                                            id="equipment_id"
                                            value={formData.equipment_id ? String(formData.equipment_id) : ''}
                                            onChange={(e) => selectEquipment(e.target.value)}
                                            disabled={readOnly}
                                        >
                                            <option value="">Sin equipo registrado</option>
                                            {clientEquipment.map(eq => (
                                                <option key={eq.id} value={String(eq.id)}>
                                                    {eq.marca} {eq.modelo} · Serie {eq.numero_serie}
                                                </option>
                                            ))}
                                        </select>
                                        <label htmlFor="equipment_id">Equipo del cliente</label>
                                    </div>
                                </div>
                            )}
                            <div className="col-12">
                                <div className="form-floating mb-3">
                                    <textarea
                                        className="form-control"
                                        id="equipment_data"
                                        name="equipment_data"
                                        style={{ height: '90px' }}
                                        placeholder="Datos del equipo proporcionado por el cliente"
                                        value={formData.equipment_data}
                                        onChange={handleChange}
                                        disabled={readOnly}
                                    />
                                    <label htmlFor="equipment_data">Datos del equipo proporcionado por el cliente</label>
                                </div>
                            </div>
                        </div>

                        {/* 3. Items Table */}
                        <div className="card border mb-4">
                            <div className="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                                <span className="fw-bold"><List size={18} className="me-2" /> Items de la Cotización</span>
                            </div>
                            <div className="table-responsive">
                                <table className="table table-bordered table-hover mb-0">
                                    <thead className="table-light">
                                        <tr className="text-center small text-uppercase fw-bold">
                                            <th style={{ width: '50px' }}>#</th>
                                            <th style={{ width: '30%' }}>Descripción *</th>
                                            <th style={{ width: '15%' }}>No. Parte</th>
                                            <th style={{ width: '80px' }}>Cant. *</th>
                                            <th style={{ width: '120px' }}>P. Unitario *</th>
                                            <th style={{ width: '120px' }}>Subtotal</th>
                                            <th style={{ width: '120px' }}>Tiempo Entrega</th>
                                            {!readOnly && <th style={{ width: '50px' }}></th>}
                                        </tr>
                                    </thead>
                                    <tbody>
                                        {formData.items.map((item, index) => (
                                            <tr key={index}>
                                                <td className="text-center align-middle bg-light">{index + 1}</td>
                                                <td>
                                                    <textarea
                                                        className="form-control form-control-sm"
                                                        rows="2"
                                                        value={item.description}
                                                        onChange={(e) => handleItemChange(index, 'description', e.target.value)}
                                                        placeholder="Descripción detallada"
                                                        readOnly={readOnly}
                                                        required
                                                    />
                                                </td>
                                                <td>
                                                    <textarea
                                                        className="form-control form-control-sm"
                                                        rows="2"
                                                        value={item.part_number}
                                                        onChange={(e) => handleItemChange(index, 'part_number', e.target.value)}
                                                        placeholder="Código/SKU"
                                                        readOnly={readOnly}
                                                    />
                                                </td>
                                                <td className="align-middle">
                                                    <input
                                                        type="number"
                                                        className="form-control form-control-sm text-center fw-bold"
                                                        value={item.quantity}
                                                        onChange={(e) => handleItemChange(index, 'quantity', e.target.value)}
                                                        min="0"
                                                        step="0.01"
                                                        readOnly={readOnly}
                                                        required
                                                    />
                                                </td>
                                                <td className="align-middle">
                                                    <div className="input-group input-group-sm">
                                                        <span className="input-group-text">$</span>
                                                        <input
                                                            type="number"
                                                            className="form-control text-end fw-bold"
                                                            value={item.unit_price}
                                                            onChange={(e) => handleItemChange(index, 'unit_price', e.target.value)}
                                                            min="0"
                                                            step="0.01"
                                                            readOnly={readOnly}
                                                            required
                                                        />
                                                    </div>
                                                </td>
                                                <td className="text-end align-middle">
                                                    <span className="fw-bold text-primary">
                                                        $ {(parseFloat(item.quantity || 0) * parseFloat(item.unit_price || 0)).toFixed(2)}
                                                    </span>
                                                </td>
                                                <td className="align-middle">
                                                    <input
                                                        type="text"
                                                        className="form-control form-control-sm"
                                                        value={item.delivery_time}
                                                        onChange={(e) => handleItemChange(index, 'delivery_time', e.target.value)}
                                                        placeholder="Ej: 15 días"
                                                        readOnly={readOnly}
                                                    />
                                                </td>
                                                {!readOnly && (
                                                    <td className="text-center align-middle">
                                                        <button
                                                            type="button"
                                                            className="btn btn-outline-danger btn-sm border-0"
                                                            onClick={() => removeItem(index)}
                                                            title="Eliminar partida"
                                                        >
                                                            <Trash2 size={16} />
                                                        </button>
                                                    </td>
                                                )}
                                            </tr>
                                        ))}
                                    </tbody>
                                </table>
                            </div>
                            {!readOnly && (
                                <div className="card-footer bg-white text-center">
                                    <button type="button" className="btn btn-success btn-sm" onClick={addItem}>
                                        <Plus size={16} className="me-1" /> Agregar Item
                                    </button>
                                </div>
                            )}
                        </div>

                        {/* 4. Totals & Notes */}
                        <div className="row mb-5">
                            <div className="col-md-6 offset-md-6">
                                <div className="card shadow-sm">
                                    <div className="card-body">
                                        <div className="row mb-2">
                                            <div className="col-8 text-end text-muted">Subtotal:</div>
                                            <div className="col-4 text-end fw-bold">$ {totals.subtotal.toFixed(2)}</div>
                                        </div>

                                        {totals.discountAmount > 0 && (
                                            <div className="row mb-2 text-success">
                                                <div className="col-8 text-end">
                                                    Descuento ({formData.discount_rate}%):
                                                </div>
                                                <div className="col-4 text-end">
                                                    - $ {totals.discountAmount.toFixed(2)}
                                                </div>
                                            </div>
                                        )}

                                        <div className="row mb-2">
                                            <div className="col-8 text-end text-muted">
                                                IVA ({formData.tax_rate}%):
                                            </div>
                                            <div className="col-4 text-end">
                                                $ {totals.taxAmount.toFixed(2)}
                                            </div>
                                        </div>

                                        <hr />

                                        <div className="row align-items-center">
                                            <div className="col-8 text-end h5 text-primary mb-0">Total:</div>
                                            <div className="col-4 text-end h4 text-primary fw-bold mb-0">
                                                $ {totals.total.toFixed(2)}
                                            </div>
                                            <div className="col-12 text-end text-muted small">
                                                {formData.currency}
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div className="col-12 mt-4">
                                <h6 className="text-primary border-bottom pb-2 mb-3">
                                    <FileText className="me-2" size={18} /> Notas Adicionales
                                </h6>

                                {!readOnly && (
                                    <div className="form-check form-switch mb-3">
                                        <input
                                            className="form-check-input"
                                            type="checkbox"
                                            id="technicalNoteToggle"
                                            checked={technicalNoteEnabled}
                                            onChange={handleTechnicalNoteToggle}
                                            style={{ cursor: 'pointer' }}
                                        />
                                        <label className="form-check-label fw-bold text-dark" htmlFor="technicalNoteToggle" style={{ cursor: 'pointer' }}>
                                            Habilitar Nota Técnica (Información Limitada)
                                        </label>
                                    </div>
                                )}

                                <div className="form-floating">
                                    <textarea
                                        className="form-control"
                                        id="notes"
                                        name="notes"
                                        value={formData.notes}
                                        onChange={handleChange}
                                        placeholder="Comentarios adicionales"
                                        style={{ height: '100px' }}
                                        readOnly={readOnly}
                                    ></textarea>
                                    <label htmlFor="notes">Notas y observaciones</label>
                                </div>
                            </div>

                            <div className="col-12 mt-4">
                                <h6 className="text-primary border-bottom pb-2 mb-3">
                                    <ImageIcon className="me-2" size={18} /> Imágenes de la Cotización
                                </h6>
                                <div className="alert alert-light border">
                                    {!readOnly && (
                                        <div className="d-flex align-items-center mb-3">
                                            <div className="me-3">
                                                <label htmlFor="imageUpload" className="btn btn-outline-primary cursor-pointer">
                                                    <Plus size={16} className="me-2" /> Subir Imágenes
                                                </label>
                                                <input
                                                    type="file"
                                                    id="imageUpload"
                                                    className="d-none"
                                                    multiple
                                                    accept="image/*"
                                                    onChange={handleImageSelect}
                                                    disabled={readOnly}
                                                />
                                            </div>
                                            <div className="text-muted small">
                                                Puedes subir hasta 10 imágenes. Arrastra o selecciona.
                                            </div>
                                        </div>
                                    )}

                                    {/* Image Grid */}
                                    <div className="d-flex flex-wrap gap-3">
                                        {/* Existing Images */}
                                        {existingImages.map((img) => (
                                            <div key={img.id} className="position-relative border rounded p-1" style={{ width: '150px', height: '150px' }}>
                                                <img
                                                    src={`${BASE_URL}/${img.image_path}`}
                                                    alt="Cotización"
                                                    className="w-100 h-100 object-fit-cover rounded"
                                                    onClick={() => window.open(`${BASE_URL}/${img.image_path}`, '_blank')}
                                                    style={{ cursor: 'pointer' }}
                                                />
                                                {!readOnly && (
                                                    <button
                                                        type="button"
                                                        className="position-absolute top-0 end-0 btn btn-sm btn-danger badge rounded-circle p-1 m-1"
                                                        onClick={() => deleteExistingImage(img.id)}
                                                    >
                                                        <X size={12} />
                                                    </button>
                                                )}
                                            </div>
                                        ))}

                                        {/* Pending Images */}
                                        {pendingImages.map((img, index) => (
                                            <div key={index} className="position-relative border rounded p-1 border-primary" style={{ width: '150px', height: '150px' }}>
                                                <img
                                                    src={img.preview}
                                                    alt="Preview"
                                                    className="w-100 h-100 object-fit-cover rounded opacity-75"
                                                />
                                                <button
                                                    type="button"
                                                    className="position-absolute top-0 end-0 btn btn-sm btn-secondary badge rounded-circle p-1 m-1"
                                                    onClick={() => removePendingImage(index)}
                                                >
                                                    <X size={12} />
                                                </button>
                                                <div className="position-absolute bottom-0 start-0 w-100 text-center bg-dark text-white opacity-75 small py-1">
                                                    Pendiente
                                                </div>
                                            </div>
                                        ))}

                                        {existingImages.length === 0 && pendingImages.length === 0 && (
                                            <div className="text-center text-muted p-4 w-100">
                                                No hay imágenes para mostrar.
                                            </div>
                                        )}
                                    </div>
                                </div>
                            </div>
                        </div>

                        {/* Actions */}
                        <div className="d-flex justify-content-between align-items-center mb-5">
                            <button
                                type="button"
                                onClick={() => navigate('/quotations')}
                                className="btn btn-secondary"
                            >
                                <ArrowLeft className="me-2" size={16} /> Volver
                            </button>

                            {!readOnly && (
                                <div>
                                    <button
                                        type="button"
                                        className="btn btn-outline-secondary me-2"
                                        onClick={() => window.location.reload()}
                                    >
                                        Restablecer
                                    </button>
                                    <button
                                        type="submit"
                                        disabled={loading}
                                        className="btn btn-primary"
                                    >
                                        <Save className="me-2" size={16} />
                                        {loading ? 'Guardando...' : (id ? 'Actualizar Cotización' : 'Crear Cotización')}
                                    </button>
                                </div>
                            )}
                        </div>
                    </form>
                </div >
            </div >
        </div >
    );
};

export default QuotationForm;
