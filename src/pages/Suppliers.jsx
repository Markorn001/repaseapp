import React, { useEffect, useState } from 'react';
import { useNavigate } from 'react-router-dom';
import { Plus, Search, Eye, Edit, Trash2, Mail, Phone } from 'lucide-react';
import { API_URL } from '../config';
import ReactPaginate from 'react-paginate';

const Suppliers = () => {
    const navigate = useNavigate();
    const [suppliers, setSuppliers] = useState([]);
    const [loading, setLoading] = useState(true);
    const [searchTerm, setSearchTerm] = useState('');

    // Pagination state
    const [currentPage, setCurrentPage] = useState(1);
    const [itemsPerPage] = useState(10);

    useEffect(() => {
        fetchSuppliers();
    }, []);

    // Reset page when search changes
    useEffect(() => {
        setCurrentPage(1);
    }, [searchTerm]);

    const fetchSuppliers = async () => {
        try {
            const response = await fetch(`${API_URL}/get_suppliers`);
            const data = await response.json();
            setSuppliers(data);
        } catch (error) {
            console.error('Error fetching suppliers:', error);
        } finally {
            setLoading(false);
        }
    };

    const handleDelete = async (id) => {
        if (!window.confirm('¿Estás seguro de eliminar este proveedor?')) return;

        try {
            const response = await fetch(`${API_URL}/delete_supplier/${id}`, {
                method: 'DELETE'
            });
            const data = await response.json();

            if (data.success) {
                fetchSuppliers(); // Reload list
            } else {
                alert('Error al eliminar: ' + data.message);
            }
        } catch (error) {
            console.error('Error deleting supplier:', error);
            alert('Error de conexión');
        }
    };

    const filteredSuppliers = suppliers.filter(supplier =>
        supplier.company_name.toLowerCase().includes(searchTerm.toLowerCase()) ||
        (supplier.contact_name && supplier.contact_name.toLowerCase().includes(searchTerm.toLowerCase()))
    );

    // Pagination calculations
    const indexOfLastItem = currentPage * itemsPerPage;
    const indexOfFirstItem = indexOfLastItem - itemsPerPage;
    const currentItems = filteredSuppliers.slice(indexOfFirstItem, indexOfLastItem);

    return (
        <div>
            <div className="flex justify-content-between items-center page-header">
                <div>
                    <h1 className="page-title">Proveedores</h1>
                    <p style={{ color: 'var(--text-muted)' }}>Gestiona tus proveedores</p>
                </div>
                <button className="btn btn-primary" onClick={() => navigate('/suppliers/create')}>
                    <Plus size={20} />
                    Nuevo Proveedor
                </button>
            </div>

            <div className="card p-4 mb-6">
                <div className="flex gap-4">
                    <div className="flex-1 relative">
                        <Search size={20} style={{ top: '50%', transform: 'translateY(-50%)', left: '0.75rem', position: 'absolute', color: 'var(--text-muted)' }} />
                        <input
                            type="text"
                            placeholder="Buscar proveedores..."
                            className="input"
                            style={{ paddingLeft: '2.5rem' }}
                            value={searchTerm}
                            onChange={(e) => setSearchTerm(e.target.value)}
                        />
                    </div>
                    <button className="btn btn-ghost">Filtros</button>
                </div>
            </div>

            {/* Card Container matching the image style */}
            <div className="card overflow-hidden border-0 shadow-lg">
                {/* Yellow Header Strip */}
                <div style={{ backgroundColor: 'var(--primary)', padding: '0.75rem 1.5rem', borderTopLeftRadius: 'var(--radius-lg)', borderTopRightRadius: 'var(--radius-lg)' }}>
                    <h2 className="font-bold text-lg" style={{ color: 'var(--text-on-primary)' }}>
                        <span className="mr-2">☰</span> Lista de Proveedores
                    </h2>
                </div>

                <div className="overflow-x-auto">
                    <table style={{ width: '100%', borderCollapse: 'collapse', textAlign: 'left' }}>
                        <thead style={{ backgroundColor: 'var(--primary-dark)', color: 'white' }}>
                            <tr>
                                <th className="p-4 font-medium text-sm">ID</th>
                                <th className="p-4 font-medium text-sm">Empresa</th>
                                <th className="p-4 font-medium text-sm">Contacto</th>
                                <th className="p-4 font-medium text-sm">Marcas</th>
                                <th className="p-4 font-medium text-sm">Email</th>
                                <th className="p-4 font-medium text-sm">Teléfono</th>
                                <th className="p-4 font-medium text-sm">Ubicación</th>
                                <th className="p-4 font-medium text-sm text-center">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            {loading ? (
                                <tr>
                                    <td className="p-4" colSpan="8" style={{ textAlign: 'center', color: 'var(--text-muted)' }}>
                                        Cargando...
                                    </td>
                                </tr>
                            ) : filteredSuppliers.length === 0 ? (
                                <tr>
                                    <td className="p-4" colSpan="8" style={{ textAlign: 'center', color: 'var(--text-muted)' }}>
                                        No hay proveedores registrados aún.
                                    </td>
                                </tr>
                            ) : (
                                currentItems.map((supplier, index) => (
                                    <tr key={supplier.id} style={{ borderBottom: '1px solid var(--border)', backgroundColor: index % 2 === 0 ? 'white' : '#f8f9fa' }}>
                                        <td className="p-4 font-bold">#{supplier.id}</td>
                                        <td className="p-4">
                                            <div className="font-bold">{supplier.company_name}</div>
                                            {supplier.rfc && <div className="text-xs text-gray-500">RFC: {supplier.rfc}</div>}
                                        </td>
                                        <td className="p-4">{supplier.contact_name || '-'}</td>
                                        <td className="p-4 text-sm">
                                            {supplier.brands ? (
                                                <div className="flex flex-wrap gap-1">
                                                    {supplier.brands.split(',').map((brand, idx) => (
                                                        <span
                                                            key={idx}
                                                            className="badge bg-primary text-white px-2 py-1 rounded"
                                                            style={{ fontSize: '0.75rem', display: 'inline-block', marginRight: '4px', marginBottom: '4px' }}
                                                        >
                                                            {brand.trim()}
                                                        </span>
                                                    ))}
                                                </div>
                                            ) : (
                                                <span className="text-gray-400">-</span>
                                            )}
                                        </td>
                                        <td className="p-4 text-sm">
                                            {supplier.email_1 && <div className="flex items-center gap-1 text-blue-600"><Mail size={14} /> {supplier.email_1}</div>}
                                            {supplier.email_2 && <div className="flex items-center gap-1 text-blue-600"><Mail size={14} /> {supplier.email_2}</div>}
                                        </td>
                                        <td className="p-4 text-sm text-blue-600">
                                            {supplier.phone && <div className="flex items-center gap-1"><Phone size={14} /> {supplier.phone}</div>}
                                        </td>
                                        <td className="p-4 text-sm">
                                            <div>{supplier.city}</div>
                                            <div className="flex items-center gap-1 mt-1 text-gray-500">
                                                {supplier.state} {supplier.country && <span>{supplier.country}</span>}
                                            </div>
                                        </td>
                                        <td className="p-4">
                                            <div className="flex gap-2 justify-center">
                                                <button
                                                    className="p-2 rounded border hover:shadow-sm"
                                                    style={{ borderColor: '#0dcaf0', color: '#0dcaf0' }}
                                                    title="Ver Detalle"
                                                    onClick={() => navigate(`/suppliers/view/${supplier.id}`)}
                                                >
                                                    <Eye size={16} />
                                                </button>
                                                <button
                                                    className="p-2 rounded border hover:shadow-sm"
                                                    style={{ borderColor: '#ffc107', color: '#ffc107' }}
                                                    title="Editar"
                                                    onClick={() => navigate(`/suppliers/edit/${supplier.id}`)}
                                                >
                                                    <Edit size={16} />
                                                </button>
                                                <button
                                                    className="p-2 rounded border hover:shadow-sm"
                                                    style={{ borderColor: '#dc3545', color: '#dc3545' }}
                                                    title="Eliminar"
                                                    onClick={() => handleDelete(supplier.id)}
                                                >
                                                    <Trash2 size={16} />
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                ))
                            )}
                        </tbody>
                    </table>
                </div>

                {/* Pagination */}
                {filteredSuppliers.length > 0 && (
                    <div className="card-footer d-flex justify-content-between align-items-center p-3">
                        <div className="text-muted small">
                            Mostrando {indexOfFirstItem + 1} a {Math.min(indexOfLastItem, filteredSuppliers.length)} de {filteredSuppliers.length} resultados
                        </div>
                        <ReactPaginate
                            previousLabel={'← Anterior'}
                            nextLabel={'Siguiente →'}
                            pageCount={Math.ceil(filteredSuppliers.length / itemsPerPage)}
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
            </div >
        </div >
    );
};

export default Suppliers;
