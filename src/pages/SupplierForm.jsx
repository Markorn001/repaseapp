import React, { useState, useEffect } from 'react';
import { useNavigate, useParams } from 'react-router-dom';
import { Building, User, MapPin, Mail, Globe, Tags, Save, ArrowLeft, X, Plus } from 'lucide-react';
import { API_URL } from '../config';

const SupplierForm = ({ readOnly = false }) => {
    const navigate = useNavigate();
    const { id } = useParams();
    const [loading, setLoading] = useState(false);
    const [formData, setFormData] = useState({
        company_name: '',
        rfc: '',
        contact_name: '',
        phone: '',
        city: '',
        state: '',
        country: '',
        email_1: '',
        email_2: '',
        email_3: '',
        website: '',
        notes: '',
        brands: []
    });

    const [availableBrands, setAvailableBrands] = useState([]);
    const [showBrandModal, setShowBrandModal] = useState(false);
    const [newBrandName, setNewBrandName] = useState('');

    useEffect(() => {
        fetchAvailableBrands();
        if (id) {
            fetchSupplier();
        }
    }, [id]);

    const fetchAvailableBrands = async () => {
        try {
            const response = await fetch(`${API_URL}/get_brands`);
            const data = await response.json();
            setAvailableBrands(data);
        } catch (error) {
            console.error('Error fetching brands:', error);
        }
    };

    const handleCreateBrand = async () => {
        if (!newBrandName.trim()) return;

        try {
            const response = await fetch(`${API_URL}/create_brand`, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ name: newBrandName })
            });
            const data = await response.json();

            if (data.success) {
                // Refresh brands list and add to current selection
                await fetchAvailableBrands();
                setFormData(prev => ({
                    ...prev,
                    brands: [...prev.brands, newBrandName]
                }));
                setShowBrandModal(false);
                setNewBrandName('');
            } else {
                alert('Error al crear marca: ' + data.message);
            }
        } catch (error) {
            console.error('Error creating brand:', error);
        }
    };

    const fetchSupplier = async () => {
        try {
            setLoading(true);
            const response = await fetch(`${API_URL}/get_supplier/${id}`);
            const data = await response.json();

            if (data.error) {
                alert(data.error);
                navigate('/suppliers');
                return;
            }

            // Transform brands string back to array if needed
            let brandsArray = [];
            if (data.brands) {
                brandsArray = typeof data.brands === 'string'
                    ? data.brands.split(',').map(b => b.trim()).filter(b => b)
                    : data.brands;
            }

            setFormData({
                ...data,
                brands: brandsArray
            });
        } catch (error) {
            console.error('Error fetching supplier:', error);
        } finally {
            setLoading(false);
        }
    };

    const [brandInput, setBrandInput] = useState('');

    const handleChange = (e) => {
        if (readOnly) return;
        const { name, value } = e.target;
        setFormData(prev => ({ ...prev, [name]: value }));
    };

    const removeBrand = (brandToRemove) => {
        if (readOnly) return;
        setFormData(prev => ({
            ...prev,
            brands: prev.brands.filter(brand => brand !== brandToRemove)
        }));
    };

    const handleSubmit = async (e) => {
        e.preventDefault();
        if (readOnly) return;

        setLoading(true);

        try {
            const url = id
                ? `${API_URL}/update_supplier/${id}`
                : `${API_URL}/create_supplier`;

            const response = await fetch(url, {
                method: 'POST', // Use POST for both, CI handles logic
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify(formData)
            });

            const data = await response.json();

            if (data.success) {
                navigate('/suppliers');
            } else {
                alert('Error: ' + (data.errors ? data.errors.join(', ') : data.message));
            }
        } catch (error) {
            console.error('Error submitting form:', error);
            alert('Error de conexión con el servidor');
        } finally {
            setLoading(false);
        }
    };

    return (
        <div className="max-w-4xl mx-auto">
            <div className="page-header flex items-center gap-4">
                <button onClick={() => navigate('/suppliers')} className="btn btn-ghost p-2">
                    <ArrowLeft size={24} />
                </button>
                <div>
                    <h1 className="page-title">Nuevo Proveedor</h1>
                    <p style={{ color: 'var(--text-muted)' }}>Agregar un nuevo proveedor al catálogo</p>
                </div>
            </div>

            <form onSubmit={handleSubmit} className="flex flex-col gap-6">

                {/* Company Info */}
                <div className="card p-6">
                    <h2 className="text-lg font-semibold mb-4 flex items-center gap-2 text-primary" style={{ color: 'var(--primary)' }}>
                        <Building size={20} />
                        Información de la Empresa
                    </h2>
                    <div className="grid grid-cols-1 md:grid-cols-2 gap-4" style={{ display: 'grid', gridTemplateColumns: 'repeat(auto-fit, minmax(300px, 1fr))' }}>
                        <div className="form-group">
                            <label className="block text-sm font-medium mb-1">Nombre de la Empresa *</label>
                            <input
                                type="text"
                                name="company_name"
                                value={formData.company_name}
                                onChange={handleChange}
                                required
                                className="input"
                                placeholder="Ej. Acme Corp"
                                readOnly={readOnly}
                            />
                        </div>
                        <div className="form-group">
                            <label className="block text-sm font-medium mb-1">RFC / TAX ID</label>
                            <input
                                type="text"
                                name="rfc"
                                value={formData.rfc}
                                onChange={handleChange}
                                className="input"
                                placeholder="Registro Fiscal"
                            />
                        </div>
                    </div>
                </div>

                {/* Contact Info */}
                <div className="card p-6">
                    <h2 className="text-lg font-semibold mb-4 flex items-center gap-2" style={{ color: 'var(--primary)' }}>
                        <User size={20} />
                        Contacto
                    </h2>
                    <div className="grid gap-4" style={{ display: 'grid', gridTemplateColumns: 'repeat(auto-fit, minmax(300px, 1fr))' }}>
                        <div>
                            <label className="block text-sm font-medium mb-1">Nombre del Contacto</label>
                            <input
                                type="text"
                                name="contact_name"
                                value={formData.contact_name}
                                onChange={handleChange}
                                className="input"
                                placeholder="Persona de contacto"
                            />
                        </div>
                        <div>
                            <label className="block text-sm font-medium mb-1">Teléfono</label>
                            <input
                                type="tel"
                                name="phone"
                                value={formData.phone}
                                onChange={handleChange}
                                className="input"
                                placeholder="+52 ..."
                            />
                        </div>
                    </div>
                </div>

                {/* Address */}
                <div className="card p-6">
                    <h2 className="text-lg font-semibold mb-4 flex items-center gap-2" style={{ color: 'var(--primary)' }}>
                        <MapPin size={20} />
                        Dirección
                    </h2>
                    <div className="grid gap-4" style={{ display: 'grid', gridTemplateColumns: 'repeat(auto-fit, minmax(200px, 1fr))' }}>
                        <div>
                            <label className="block text-sm font-medium mb-1">Ciudad</label>
                            <input
                                type="text"
                                name="city"
                                value={formData.city}
                                onChange={handleChange}
                                className="input"
                            />
                        </div>
                        <div>
                            <label className="block text-sm font-medium mb-1">Estado</label>
                            <input
                                type="text"
                                name="state"
                                value={formData.state}
                                onChange={handleChange}
                                className="input"
                            />
                        </div>
                        <div>
                            <label className="block text-sm font-medium mb-1">País *</label>
                            <input
                                type="text"
                                name="country"
                                value={formData.country}
                                onChange={handleChange}
                                required
                                className="input"
                            />
                        </div>
                    </div>
                </div>

                {/* Digital Contact */}
                <div className="card p-6">
                    <h2 className="text-lg font-semibold mb-4 flex items-center gap-2" style={{ color: 'var(--primary)' }}>
                        <Mail size={20} />
                        Contacto Digital
                    </h2>
                    <div className="grid gap-4 mb-4" style={{ display: 'grid', gridTemplateColumns: 'repeat(auto-fit, minmax(300px, 1fr))' }}>
                        <div>
                            <label className="block text-sm font-medium mb-1">Email Principal</label>
                            <input
                                type="email"
                                name="email_1"
                                value={formData.email_1}
                                onChange={handleChange}
                                className="input"
                            />
                        </div>
                        <div>
                            <label className="block text-sm font-medium mb-1">Email Secundario</label>
                            <input
                                type="email"
                                name="email_2"
                                value={formData.email_2}
                                onChange={handleChange}
                                className="input"
                            />
                        </div>
                        <div>
                            <label className="block text-sm font-medium mb-1">Email Adicional</label>
                            <input
                                type="email"
                                name="email_3"
                                value={formData.email_3}
                                onChange={handleChange}
                                className="input"
                            />
                        </div>
                        <div>
                            <label className="block text-sm font-medium mb-1">Sitio Web</label>
                            <div className="relative">
                                <Globe size={18} className="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400" style={{ top: '50%', transform: 'translateY(-50%)', left: '0.75rem', position: 'absolute', color: 'var(--text-muted)' }} />
                                <input
                                    type="url"
                                    name="website"
                                    value={formData.website}
                                    onChange={handleChange}
                                    className="input"
                                    style={{ paddingLeft: '2.5rem' }}
                                    placeholder="https://..."
                                />
                            </div>
                        </div>
                    </div>
                </div>

                {/* Brands */}
                <div className="card p-6">
                    <h2 className="text-lg font-semibold mb-4 flex items-center gap-2" style={{ color: 'var(--primary)' }}>
                        <Tags size={20} />
                        Marcas
                    </h2>
                    <div className="mb-4">
                        <div className="flex gap-2 mb-2 flex-wrap">
                            {formData.brands.map((brand, index) => (
                                <span key={index} className="inline-flex items-center gap-1 px-3 py-1 rounded-full text-sm font-medium" style={{ backgroundColor: 'var(--primary-light)', color: 'var(--primary)' }}>
                                    {brand}
                                    {!readOnly && (
                                        <button
                                            type="button"
                                            onClick={() => removeBrand(brand)}
                                            className="hover:text-red-500"
                                        >
                                            <X size={14} />
                                        </button>
                                    )}
                                </span>
                            ))}
                        </div>
                        {!readOnly && (
                            <div className="flex gap-2 relative">
                                <select
                                    value={brandInput}
                                    onChange={(e) => {
                                        const selected = e.target.value;
                                        if (selected) {
                                            setBrandInput(selected);
                                            if (!formData.brands.includes(selected)) {
                                                setFormData(prev => ({
                                                    ...prev,
                                                    brands: [...prev.brands, selected]
                                                }));
                                            }
                                            setBrandInput(''); // reset
                                        }
                                    }}
                                    className="input"
                                >
                                    <option value="">Seleccionar marca existente...</option>
                                    {availableBrands
                                        .filter(brand => !formData.brands.includes(brand.name))
                                        .map(brand => (
                                            <option key={brand.id} value={brand.name}>
                                                {brand.name}
                                            </option>
                                        ))}
                                </select>

                                <button
                                    type="button"
                                    onClick={() => setShowBrandModal(true)}
                                    className="btn btn-secondary border border-gray-300"
                                    title="Nueva Marca"
                                >
                                    <Plus size={20} />
                                </button>
                            </div>
                        )}
                    </div>
                </div>

                {/* Simple Modal for Adding Brand */}
                {showBrandModal && (
                    <div className="fixed inset-0 bg-black/50 flex items-center justify-center z-50">
                        <div className="bg-white rounded-lg p-6 w-full max-w-sm shadow-xl">
                            <h3 className="text-lg font-bold mb-4">Agregar Nueva Marca</h3>
                            <div className="mb-4">
                                <label className="block text-sm font-medium mb-1">Nombre de la Marca</label>
                                <input
                                    type="text"
                                    value={newBrandName}
                                    onChange={(e) => setNewBrandName(e.target.value)}
                                    className="input"
                                    placeholder="Ej. Sony"
                                    autoFocus
                                />
                            </div>
                            <div className="flex justify-end gap-2">
                                <button
                                    type="button"
                                    onClick={() => {
                                        setShowBrandModal(false);
                                        setNewBrandName('');
                                    }}
                                    className="btn btn-ghost"
                                >
                                    Cancelar
                                </button>
                                <button
                                    type="button"
                                    onClick={handleCreateBrand}
                                    className="btn btn-primary"
                                    disabled={!newBrandName.trim()}
                                >
                                    Guardar
                                </button>
                            </div>
                        </div>
                    </div>
                )}

                {/* Notes */}
                <div className="card p-6">
                    <label className="block text-sm font-medium mb-1">Notas Adicionales</label>
                    <textarea
                        name="notes"
                        value={formData.notes}
                        onChange={handleChange}
                        className="input min-h-[100px]"
                        rows="4"
                    ></textarea>
                </div>

                {/* Actions */}
                <div className="flex justify-end gap-4">
                    <button
                        type="button"
                        onClick={() => navigate('/suppliers')}
                        className="btn btn-ghost"
                    >
                        {readOnly ? 'Volver' : 'Cancelar'}
                    </button>
                    {!readOnly && (
                        <button
                            type="submit"
                            disabled={loading}
                            className="btn btn-primary"
                        >
                            <Save size={20} />
                            {loading ? 'Guardando...' : (id ? 'Actualizar Proveedor' : 'Guardar Proveedor')}
                        </button>
                    )}
                </div>
            </form>
        </div >
    );
};

export default SupplierForm;
