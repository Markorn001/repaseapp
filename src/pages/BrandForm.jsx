import React, { useState, useEffect } from 'react';
import { useNavigate, useParams } from 'react-router-dom';
import { Tag, Save, ArrowLeft, AlignLeft, CheckCircle } from 'lucide-react';
import { API_URL } from '../config';

const BrandForm = () => {
    const navigate = useNavigate();
    const { id } = useParams();
    const [loading, setLoading] = useState(false);
    const [formData, setFormData] = useState({
        name: '',
        description: '',
        status: 'active'
    });

    useEffect(() => {
        if (id) {
            fetchBrand();
        }
    }, [id]);

    const fetchBrand = async () => {
        try {
            setLoading(true);
            const response = await fetch(`${API_URL}/get_brand/${id}`);
            const data = await response.json();

            if (data.error) {
                alert(data.error);
                navigate('/brands');
                return;
            }

            setFormData(data);
        } catch (error) {
            console.error('Error fetching brand:', error);
        } finally {
            setLoading(false);
        }
    };

    const handleChange = (e) => {
        const { name, value } = e.target;
        setFormData(prev => ({ ...prev, [name]: value }));
    };

    const handleSubmit = async (e) => {
        e.preventDefault();
        setLoading(true);

        try {
            const url = id
                ? `${API_URL}/update_brand/${id}`
                : `${API_URL}/create_brand`;

            const response = await fetch(url, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify(formData)
            });

            const data = await response.json();

            if (data.success) {
                navigate('/brands');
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
        <div className="max-w-4xl mx-auto">
            <div className="page-header flex items-center gap-4">
                <button onClick={() => navigate('/brands')} className="btn btn-ghost p-2">
                    <ArrowLeft size={24} />
                </button>
                <div>
                    <h1 className="page-title">{id ? 'Editar Marca' : 'Nueva Marca'}</h1>
                    <p style={{ color: 'var(--text-muted)' }}>{id ? 'Actualizar información de la marca' : 'Registrar una nueva marca en el catálogo'}</p>
                </div>
            </div>

            <form onSubmit={handleSubmit} className="flex flex-col gap-6">

                <div className="card p-6">
                    <h2 className="text-lg font-semibold mb-4 flex items-center gap-2" style={{ color: 'var(--primary)' }}>
                        <Tag size={20} />
                        Información de la Marca
                    </h2>
                    <div className="grid gap-4">
                        <div className="form-group">
                            <label className="block text-sm font-medium mb-1">Nombre de la Marca *</label>
                            <input
                                type="text"
                                name="name"
                                value={formData.name}
                                onChange={handleChange}
                                required
                                className="input"
                                placeholder="Ej. Hewlett Packard"
                            />
                        </div>
                        <div className="form-group">
                            <label className="block text-sm font-medium mb-1">Descripción</label>
                            <textarea
                                name="description"
                                value={formData.description}
                                onChange={handleChange}
                                className="input min-h-[100px]"
                                rows="3"
                                placeholder="Descripción opcional..."
                            ></textarea>
                        </div>

                        {id && (
                            <div className="form-group">
                                <label className="block text-sm font-medium mb-1">Estado</label>
                                <select
                                    name="status"
                                    value={formData.status}
                                    onChange={handleChange}
                                    className="input"
                                >
                                    <option value="active">Activo</option>
                                    <option value="inactive">Inactivo</option>
                                </select>
                            </div>
                        )}
                    </div>
                </div>

                <div className="flex justify-end gap-4">
                    <button
                        type="button"
                        onClick={() => navigate('/brands')}
                        className="btn btn-ghost"
                    >
                        Cancelar
                    </button>
                    <button
                        type="submit"
                        disabled={loading}
                        className="btn btn-primary"
                    >
                        <Save size={20} />
                        {loading ? 'Guardando...' : (id ? 'Actualizar Marca' : 'Guardar Marca')}
                    </button>
                </div>
            </form>
        </div>
    );
};

export default BrandForm;
