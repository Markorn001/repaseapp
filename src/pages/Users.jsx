import React, { useEffect, useState } from 'react';
import { useNavigate } from 'react-router-dom';
import { Plus, Search, Edit, Trash2, User, Shield, Phone, Mail, Calendar, FileText } from 'lucide-react';
import { API_URL } from '../config';

const Users = () => {
    const navigate = useNavigate();
    const [users, setUsers] = useState([]);
    const [loading, setLoading] = useState(true);
    const [searchTerm, setSearchTerm] = useState('');

    useEffect(() => {
        fetchUsers();
    }, []);

    const fetchUsers = async () => {
        try {
            const response = await fetch(`${API_URL}/get_users`);
            const data = await response.json();
            setUsers(Array.isArray(data) ? data : []);
        } catch (error) {
            console.error('Error fetching users:', error);
            setUsers([]);
        } finally {
            setLoading(false);
        }
    };

    const handleDelete = async (id) => {
        if (!window.confirm('¿Estás seguro de eliminar este usuario?')) return;

        try {
            const response = await fetch(`${API_URL}/delete_user/${id}`, {
                method: 'DELETE'
            });
            const data = await response.json();

            if (data.success) {
                fetchUsers();
            } else {
                alert('Error al eliminar: ' + (data.error || 'Error desconocido'));
            }
        } catch (error) {
            console.error('Error deleting user:', error);
            alert('Error de conexión');
        }
    };

    const filteredUsers = users.filter(user =>
        user.username?.toLowerCase().includes(searchTerm.toLowerCase()) ||
        user.full_name?.toLowerCase().includes(searchTerm.toLowerCase()) ||
        user.email?.toLowerCase().includes(searchTerm.toLowerCase())
    );

    return (
        <div className="container-fluid">
            <div className="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h1 className="h3 mb-0 text-gray-800">Usuarios</h1>
                    <p className="text-muted mb-0">Gestión de acceso y roles</p>
                </div>
                <button className="btn btn-primary" onClick={() => navigate('/users/create')}>
                    <Plus size={20} className="me-2" />
                    Nuevo Usuario
                </button>
            </div>

            <div className="card shadow-sm mb-4">
                <div className="card-body">
                    <div className="input-group">
                        <span className="input-group-text bg-light border-end-0">
                            <Search size={18} className="text-muted" />
                        </span>
                        <input
                            type="text"
                            className="form-control border-start-0"
                            placeholder="Buscar usuario..."
                            value={searchTerm}
                            onChange={(e) => setSearchTerm(e.target.value)}
                        />
                    </div>
                </div>
            </div>

            <div className="card shadow-sm">
                <div className="table-responsive">
                    <table className="table table-hover table-striped mb-0 align-middle">
                        <thead className="table-light">
                            <tr>
                                <th className="py-3 px-4">Usuario</th>
                                <th className="py-3 px-4">Contacto</th>
                                <th className="py-3 px-4">Rol</th>
                                <th className="py-3 px-4">Cotizaciones</th>
                                <th className="py-3 px-4">Registro</th>
                                <th className="py-3 px-4">Estado</th>
                                <th className="py-3 px-4 text-center">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            {loading ? (
                                <tr><td colSpan="7" className="text-center py-5">Cargando...</td></tr>
                            ) : filteredUsers.length === 0 ? (
                                <tr><td colSpan="7" className="text-center py-5">No hay usuarios encontrados.</td></tr>
                            ) : (
                                filteredUsers.map(user => (
                                    <tr key={user.id}>
                                        <td className="px-4">
                                            <div className="d-flex align-items-center gap-2">
                                                <div className="bg-light rounded-circle p-2">
                                                    <User size={20} className="text-primary" />
                                                </div>
                                                <div>
                                                    <div className="fw-bold">{user.username}</div>
                                                    <div className="small text-muted">{user.full_name}</div>
                                                </div>
                                            </div>
                                        </td>
                                        <td className="px-4">
                                            <div className="small">
                                                <div className="d-flex align-items-center gap-1 mb-1">
                                                    <Mail size={14} className="text-muted" />
                                                    {user.email}
                                                </div>
                                                {user.phone && (
                                                    <div className="d-flex align-items-center gap-1">
                                                        <Phone size={14} className="text-muted" />
                                                        {user.phone}
                                                    </div>
                                                )}
                                            </div>
                                        </td>
                                        <td className="px-4">
                                            <span className={`badge rounded-pill ${user.role === 'admin' ? 'bg-primary' : 'bg-info'}`}>
                                                <Shield size={12} className="me-1" />
                                                {user.role}
                                            </span>
                                        </td>
                                        <td className="px-4">
                                            <div className="d-flex align-items-center gap-1">
                                                <FileText size={14} className="text-muted" />
                                                {user.quotation_counter}
                                            </div>
                                        </td>
                                        <td className="px-4">
                                            <div className="d-flex align-items-center gap-1 text-muted small">
                                                <Calendar size={14} />
                                                {new Date(user.created_at).toLocaleDateString()}
                                            </div>
                                        </td>
                                        <td className="px-4">
                                            <span className={`badge rounded-pill ${user.status === 'active' ? 'bg-success' : 'bg-secondary'}`}>
                                                {user.status === 'active' ? 'Activo' : 'Inactivo'}
                                            </span>
                                        </td>
                                        <td className="px-4 text-center">
                                            <button
                                                className="btn btn-outline-warning btn-sm me-2"
                                                onClick={() => navigate(`/users/edit/${user.id}`)}
                                                title="Editar"
                                            >
                                                <Edit size={16} />
                                            </button>
                                            <button
                                                className="btn btn-outline-danger btn-sm"
                                                onClick={() => handleDelete(user.id)}
                                                title="Eliminar"
                                            >
                                                <Trash2 size={16} />
                                            </button>
                                        </td>
                                    </tr>
                                )))}
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    );
};

export default Users;
