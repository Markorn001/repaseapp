import React, { useEffect, useState } from 'react';
import { useNavigate } from 'react-router-dom';
import { Plus, Search, Eye, Edit, Trash2, Mail, User, Building, FileSpreadsheet, Phone, Truck, Users } from 'lucide-react';
import { API_URL } from '../config';
import ReactPaginate from 'react-paginate';
import { generateClientsExcel } from '../utils/excelGenerator';
import { useAuth } from '../context/AuthContext';

const Clients = () => {
    const navigate = useNavigate();
    const { user } = useAuth();
    const isAdmin = user?.role === 'admin';
    // Solo admin y vendedores asignados editan (el vendedor solo ve sus clientes asignados)
    const canEdit = isAdmin || user?.role === 'vendedor';
    const [clients, setClients] = useState([]);
    const [loading, setLoading] = useState(true);
    const [searchTerm, setSearchTerm] = useState('');

    // Pagination state
    const [currentPage, setCurrentPage] = useState(1);
    const [itemsPerPage] = useState(10);

    useEffect(() => {
        fetchClients();
    }, []);

    // Reset page when search changes
    useEffect(() => {
        setCurrentPage(1);
    }, [searchTerm]);

    const fetchClients = async () => {
        try {
            const response = await fetch(`${API_URL}/get_clients`, {
                credentials: 'include'  // Enviar cookies de sesión
            });
            const data = await response.json();
            setClients(data);
        } catch (error) {
            console.error('Error fetching clients:', error);
        } finally {
            setLoading(false);
        }
    };

    const handleDelete = async (id) => {
        if (!window.confirm('¿Estás seguro de eliminar este cliente?')) return;

        try {
            const response = await fetch(`${API_URL}/delete_client/${id}`, {
                method: 'DELETE',
                credentials: 'include'  // Enviar cookies de sesión
            });
            const data = await response.json();

            if (data.success) {
                fetchClients(); // Reload list
            } else {
                alert('Error al eliminar: ' + data.message);
            }
        } catch (error) {
            console.error('Error deleting client:', error);
            alert('Error de conexión');
        }
    };

    const filteredClients = clients.filter(client => {
        const q = searchTerm.toLowerCase();
        return [client.nombre, client.empresa, client.email, client.tipo_cliente, client.vendedores, client.rfc]
            .some(v => (v || '').toLowerCase().includes(q));
    });

    // Pagination calculations
    const indexOfLastItem = currentPage * itemsPerPage;
    const indexOfFirstItem = indexOfLastItem - itemsPerPage;
    const currentItems = filteredClients.slice(indexOfFirstItem, indexOfLastItem);

    return (
        <div className="container-fluid">
            <div className="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h1 className="h3 mb-0 text-gray-800">Clientes</h1>
                    <p className="text-muted mb-0">Gestiona tu cartera de clientes</p>
                </div>
                <div className="d-flex gap-2">
                    {isAdmin && (
                        <button
                            className="btn btn-outline-success"
                            onClick={() => generateClientsExcel(filteredClients)}
                            disabled={filteredClients.length === 0}
                            title="Descargar la lista de clientes en Excel"
                        >
                            <FileSpreadsheet size={20} className="me-2" />
                            Descargar Excel
                        </button>
                    )}
                    <button className="btn btn-primary" onClick={() => navigate('/clients/create')}>
                        <Plus size={20} className="me-2" />
                        Nuevo Cliente
                    </button>
                </div>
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
                            placeholder="Buscar clientes..."
                            value={searchTerm}
                            onChange={(e) => setSearchTerm(e.target.value)}
                        />
                    </div>
                </div>
            </div>

            <div className="card shadow-sm">
                <div className="card-header bg-primary text-white">
                    <h5 className="card-title mb-0">
                        <span className="me-2">☰</span> Lista de Clientes
                    </h5>
                </div>
                <div className="card-body p-0">
                    <div className="table-responsive">
                        <table className="table table-hover table-striped mb-0 align-middle">
                            <thead className="table-light">
                                <tr>
                                    <th className="py-3 px-4">ID</th>
                                    <th className="py-3 px-4">Empresa / Contacto principal</th>
                                    <th className="py-3 px-4">Tipo</th>
                                    <th className="py-3 px-4">Teléfono / Email</th>
                                    <th className="py-3 px-4">Vendedores</th>
                                    <th className="py-3 px-4">Condiciones</th>
                                    <th className="py-3 px-4">Estado</th>
                                    <th className="py-3 px-4 text-center">Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                {loading ? (
                                    <tr>
                                        <td colSpan="8" className="text-center py-5 text-muted">
                                            <div className="spinner-border text-primary me-2" role="status">
                                                <span className="visually-hidden">Loading...</span>
                                            </div>
                                            Cargando...
                                        </td>
                                    </tr>
                                ) : filteredClients.length === 0 ? (
                                    <tr>
                                        <td colSpan="8" className="text-center py-5 text-muted">
                                            No hay clientes registrados aún.
                                        </td>
                                    </tr>
                                ) : (
                                    currentItems.map((client) => (
                                        <tr key={client.id}>
                                            <td className="px-4 fw-bold">#{client.id}</td>
                                            <td className="px-4" role="button" onClick={() => navigate(`/clients/view/${client.id}`)}>
                                                <div className="fw-bold d-flex align-items-center gap-1">
                                                    <Building size={14} /> {client.empresa || client.nombre}
                                                </div>
                                                <div className="text-muted small d-flex align-items-center gap-1">
                                                    <User size={12} /> {client.nombre}
                                                    {client.total_contactos > 1 && <span className="badge bg-light text-dark border ms-1">+{client.total_contactos - 1} contactos</span>}
                                                </div>
                                            </td>
                                            <td className="px-4 small">{client.tipo_cliente || <span className="text-muted">-</span>}</td>
                                            <td className="px-4 small">
                                                {client.contacto && <div className="d-flex align-items-center gap-1"><Phone size={12} /> {client.contacto}</div>}
                                                {client.email && (
                                                    <div className="d-flex align-items-center gap-1 text-primary">
                                                        <Mail size={12} /> {client.email}
                                                    </div>
                                                )}
                                            </td>
                                            <td className="px-4 small">
                                                {client.vendedores ? (
                                                    <div className="d-flex align-items-center gap-1 text-secondary">
                                                        <Users size={14} className="flex-shrink-0" /> {client.vendedores}
                                                    </div>
                                                ) : (
                                                    <span className="text-muted">-</span>
                                                )}
                                            </td>
                                            <td className="px-4 small">
                                                {client.credit_authorized == 1 && <span className="badge bg-success-subtle text-success-emphasis me-1">Crédito</span>}
                                                {client.flete_autorizado == 1 && <span className="badge bg-info-subtle text-info-emphasis"><Truck size={11} className="me-1" />Flete</span>}
                                                {client.credit_authorized != 1 && client.flete_autorizado != 1 && <span className="text-muted">-</span>}
                                            </td>
                                            <td className="px-4">
                                                <span className={`badge rounded-pill ${client.status === 'active' ? 'bg-success' : 'bg-danger'}`}>
                                                    {client.status === 'active' ? 'Activo' : 'Inactivo'}
                                                </span>
                                            </td>
                                            <td className="px-4 text-center">
                                                <div className="btn-group btn-group-sm">
                                                    <button
                                                        className="btn btn-outline-info"
                                                        title="Ver ficha"
                                                        onClick={() => navigate(`/clients/view/${client.id}`)}
                                                    >
                                                        <Eye size={16} />
                                                    </button>
                                                    {canEdit && (
                                                        <button
                                                            className="btn btn-outline-warning"
                                                            title="Editar"
                                                            onClick={() => navigate(`/clients/edit/${client.id}`)}
                                                        >
                                                            <Edit size={16} />
                                                        </button>
                                                    )}
                                                    {user?.role !== 'vendedor' && (
                                                        <button
                                                            className="btn btn-outline-danger"
                                                            title="Eliminar"
                                                            onClick={() => handleDelete(client.id)}
                                                        >
                                                            <Trash2 size={16} />
                                                        </button>
                                                    )}
                                                </div>
                                            </td>
                                        </tr>
                                    ))
                                )}
                            </tbody>
                        </table>
                    </div>

                    {/* Pagination */}
                    {filteredClients.length > 0 && (
                        <div className="card-footer d-flex justify-content-between align-items-center">
                            <div className="text-muted small">
                                Mostrando {indexOfFirstItem + 1} a {Math.min(indexOfLastItem, filteredClients.length)} de {filteredClients.length} resultados
                            </div>
                            <ReactPaginate
                                previousLabel={'← Anterior'}
                                nextLabel={'Siguiente →'}
                                pageCount={Math.ceil(filteredClients.length / itemsPerPage)}
                                onPageChange={({ selected }) => setCurrentPage(selected + 1)}
                                forcePage={currentPage - 1}
                                containerClassName={'pagination pagination-sm mb-0'}
                                pageClassName={'page-item'}
                                pageLinkClassName={'page-link'}
                                previousClassName={'page-item'}
                                previousLinkClassName={'page-link'}
                                nextClassName={'page-item'}
                                nextLinkClassName={'page-link'}
                                activeClassName={'active'}
                                disabledClassName={'disabled'}
                                breakLabel={'...'}
                                breakClassName={'page-item'}
                                breakLinkClassName={'page-link'}
                                marginPagesDisplayed={2}
                                pageRangeDisplayed={3}
                            />
                        </div>
                    )}
                </div>
            </div>
        </div>
    );
};

export default Clients;
