import React, { useState, useEffect } from 'react';
import { useNavigate, useParams } from 'react-router-dom';
import { Save, ArrowLeft, User, Lock, Mail, Phone, Shield } from 'lucide-react';
import { API_URL } from '../config';

const UserForm = () => {
    const navigate = useNavigate();
    const { id } = useParams();
    const [loading, setLoading] = useState(false);
    const [formData, setFormData] = useState({
        username: '',
        password: '',
        email: '',
        full_name: '',
        phone: '',
        role: 'vendedor',
        status: 'active'
    });

    useEffect(() => {
        if (id) {
            fetchUser();
        }
    }, [id]);

    const fetchUser = async () => {
        try {
            const response = await fetch(`${API_URL}/get_user/${id}`);
            const data = await response.json();
            if (data.error) {
                alert(data.error);
                navigate('/users');
                return;
            }
            // Ensure password is not populated, user must enter new one to change
            setFormData({
                ...data,
                password: ''
            });
        } catch (error) {
            console.error('Error fetching user:', error);
        }
    };

    const handleChange = (e) => {
        const { name, value } = e.target;
        setFormData(prev => ({
            ...prev,
            [name]: value
        }));
    };

    const handleSubmit = async (e) => {
        e.preventDefault();
        setLoading(true);

        const url = id
            ? `${API_URL}/update_user/${id}`
            : `${API_URL}/create_user`;

        // Prepare data. Remove password if empty and editing
        const dataToSend = { ...formData };
        if (id && !dataToSend.password) {
            delete dataToSend.password;
        }

        try {
            const response = await fetch(url, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify(dataToSend)
            });

            const result = await response.json();

            if (result.success) {
                alert('Usuario guardado exitosamente');
                navigate('/users');
            } else {
                alert('Error: ' + (result.error || 'Error desconocido'));
            }
        } catch (error) {
            console.error('Error saving user:', error);
            alert('Error de conexión');
        } finally {
            setLoading(false);
        }
    };

    return (
        <div className="container-fluid">
            <div className="d-flex justify-content-between align-items-center mb-4">
                <button className="btn btn-outline-secondary" onClick={() => navigate('/users')}>
                    <ArrowLeft size={20} className="me-2" />
                    Volver
                </button>
                <h1 className="h3 mb-0 text-gray-800">{id ? 'Editar Usuario' : 'Nuevo Usuario'}</h1>
                <div style={{ width: 100 }}></div> {/* Spacer */}
            </div>

            <div className="card shadow-sm">
                <div className="card-body">
                    <form onSubmit={handleSubmit}>
                        <div className="row g-3">
                            <div className="col-md-6">
                                <label className="form-label">Nombre de Usuario *</label>
                                <div className="input-group">
                                    <span className="input-group-text"><User size={18} /></span>
                                    <input
                                        type="text"
                                        className="form-control"
                                        name="username"
                                        value={formData.username}
                                        onChange={handleChange}
                                        required
                                        placeholder="Ej. juanperez"
                                    />
                                </div>
                            </div>

                            <div className="col-md-6">
                                <label className="form-label">Contraseña {id && '(Dejar en blanco para mantener actual)'}</label>
                                <div className="input-group">
                                    <span className="input-group-text"><Lock size={18} /></span>
                                    <input
                                        type="password"
                                        className="form-control"
                                        name="password"
                                        value={formData.password}
                                        onChange={handleChange}
                                        required={!id}
                                        placeholder={id ? "******" : "Contraseña segura"}
                                    />
                                </div>
                            </div>

                            <div className="col-md-6">
                                <label className="form-label">Nombre Completo</label>
                                <div className="input-group">
                                    <span className="input-group-text"><User size={18} /></span>
                                    <input
                                        type="text"
                                        className="form-control"
                                        name="full_name"
                                        value={formData.full_name}
                                        onChange={handleChange}
                                        placeholder="Juan Pérez"
                                    />
                                </div>
                            </div>

                            <div className="col-md-6">
                                <label className="form-label">Email</label>
                                <div className="input-group">
                                    <span className="input-group-text"><Mail size={18} /></span>
                                    <input
                                        type="email"
                                        className="form-control"
                                        name="email"
                                        value={formData.email}
                                        onChange={handleChange}
                                        placeholder="juan@empresa.com"
                                    />
                                </div>
                            </div>

                            <div className="col-md-6">
                                <label className="form-label">Teléfono</label>
                                <div className="input-group">
                                    <span className="input-group-text"><Phone size={18} /></span>
                                    <input
                                        type="text"
                                        className="form-control"
                                        name="phone"
                                        value={formData.phone}
                                        onChange={handleChange}
                                        placeholder="55 1234 5678"
                                    />
                                </div>
                            </div>

                            <div className="col-md-3">
                                <label className="form-label">Rol</label>
                                <div className="input-group">
                                    <span className="input-group-text"><Shield size={18} /></span>
                                    <select
                                        className="form-select"
                                        name="role"
                                        value={formData.role}
                                        onChange={handleChange}
                                    >
                                        <option value="vendedor">Vendedor</option>
                                        <option value="admin">Administrador</option>
                                        <option value="supervisor">Supervisor</option>
                                    </select>
                                </div>
                            </div>

                            <div className="col-md-3">
                                <label className="form-label">Estado</label>
                                <select
                                    className="form-select"
                                    name="status"
                                    value={formData.status}
                                    onChange={handleChange}
                                >
                                    <option value="active">Activo</option>
                                    <option value="inactive">Inactivo</option>
                                </select>
                            </div>
                        </div>

                        <div className="mt-4 d-flex justify-content-end">
                            <button type="button" className="btn btn-secondary me-2" onClick={() => navigate('/users')}>
                                Cancelar
                            </button>
                            <button type="submit" className="btn btn-primary" disabled={loading}>
                                <Save size={18} className="me-2" />
                                {loading ? 'Guardando...' : 'Guardar Usuario'}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    );
};

export default UserForm;
