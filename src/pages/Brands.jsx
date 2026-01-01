import React, { useEffect, useState } from 'react';
import { useNavigate } from 'react-router-dom';
import { Plus, Search, Eye, Edit, Trash2, Tag } from 'lucide-react';
import { API_URL } from '../config';
import ReactPaginate from 'react-paginate';

const Brands = () => {
    const navigate = useNavigate();
    const [brands, setBrands] = useState([]);
    const [loading, setLoading] = useState(true);
    const [searchTerm, setSearchTerm] = useState('');

    // Pagination state
    const [currentPage, setCurrentPage] = useState(1);
    const [itemsPerPage] = useState(10);

    useEffect(() => {
        fetchBrands();
    }, []);

    // Reset page when search changes
    useEffect(() => {
        setCurrentPage(1);
    }, [searchTerm]);

    const fetchBrands = async () => {
        try {
            const response = await fetch(`${API_URL}/get_brands`);
            const data = await response.json();
            setBrands(data);
        } catch (error) {
            console.error('Error fetching brands:', error);
        } finally {
            setLoading(false);
        }
    };

    const handleDelete = async (id) => {
        if (!window.confirm('¿Estás seguro de eliminar esta marca?')) return;

        try {
            const response = await fetch(`${API_URL}/delete_brand/${id}`, {
                method: 'DELETE'
            });
            const data = await response.json();

            if (data.success) {
                fetchBrands(); // Reload list
            } else {
                alert('Error al eliminar: ' + data.message);
            }
        } catch (error) {
            console.error('Error deleting brand:', error);
            alert('Error de conexión');
        }
    };

    const filteredBrands = brands.filter(brand =>
        brand.name.toLowerCase().includes(searchTerm.toLowerCase())
    );

    // Pagination calculations
    const indexOfLastItem = currentPage * itemsPerPage;
    const indexOfFirstItem = indexOfLastItem - itemsPerPage;
    const currentItems = filteredBrands.slice(indexOfFirstItem, indexOfLastItem);

    return (
        <div>
            <div className="flex justify-between items-center page-header">
                <div>
                    <h1 className="page-title">Marcas</h1>
                    <p style={{ color: 'var(--text-muted)' }}>Gestiona las marcas del catálogo</p>
                </div>
                <button className="btn btn-primary" onClick={() => navigate('/brands/create')}>
                    <Plus size={20} />
                    Nueva Marca
                </button>
            </div>

            <div className="card p-4 mb-6">
                <div className="flex gap-4">
                    <div className="flex-1 relative">
                        <Search size={20} style={{ top: '50%', transform: 'translateY(-50%)', left: '0.75rem', position: 'absolute', color: 'var(--text-muted)' }} />
                        <input
                            type="text"
                            placeholder="Buscar marcas..."
                            className="input"
                            style={{ paddingLeft: '2.5rem' }}
                            value={searchTerm}
                            onChange={(e) => setSearchTerm(e.target.value)}
                        />
                    </div>
                </div>
            </div>

            {/* Card Container matching the image style */}
            <div className="card overflow-hidden border-0 shadow-lg">
                {/* Yellow Header Strip */}
                <div style={{ backgroundColor: 'var(--primary)', padding: '0.75rem 1.5rem', borderTopLeftRadius: 'var(--radius-lg)', borderTopRightRadius: 'var(--radius-lg)' }}>
                    <h2 className="font-bold text-lg" style={{ color: 'var(--text-on-primary)' }}>
                        <span className="mr-2">☰</span> Lista de Marcas
                    </h2>
                </div>

                <div className="overflow-x-auto">
                    <table style={{ width: '100%', borderCollapse: 'collapse', textAlign: 'left' }}>
                        <thead style={{ backgroundColor: 'var(--primary-dark)', color: 'white' }}>
                            <tr>
                                <th className="p-4 font-medium text-sm">ID</th>
                                <th className="p-4 font-medium text-sm">Nombre</th>
                                <th className="p-4 font-medium text-sm">Descripción</th>
                                <th className="p-4 font-medium text-sm">Estado</th>
                                <th className="p-4 font-medium text-sm text-center">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            {loading ? (
                                <tr>
                                    <td className="p-4" colSpan="5" style={{ textAlign: 'center', color: 'var(--text-muted)' }}>
                                        Cargando...
                                    </td>
                                </tr>
                            ) : filteredBrands.length === 0 ? (
                                <tr>
                                    <td className="p-4" colSpan="5" style={{ textAlign: 'center', color: 'var(--text-muted)' }}>
                                        No hay marcas registradas aún.
                                    </td>
                                </tr>
                            ) : (
                                currentItems.map((brand, index) => (
                                    <tr key={brand.id} style={{ borderBottom: '1px solid var(--border)', backgroundColor: index % 2 === 0 ? 'white' : '#f8f9fa' }}>
                                        <td className="p-4 font-bold">#{brand.id}</td>
                                        <td className="p-4">
                                            <div className="font-bold flex items-center gap-2">
                                                <Tag size={16} className="text-gray-400" />
                                                {brand.name}
                                            </div>
                                        </td>
                                        <td className="p-4 text-sm text-gray-500">{brand.description || '-'}</td>
                                        <td className="p-4">
                                            <span className={`px-2 py-1 rounded-full text-xs font-medium ${brand.status === 'active' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'}`}>
                                                {brand.status === 'active' ? 'Activo' : 'Inactivo'}
                                            </span>
                                        </td>
                                        <td className="p-4">
                                            <div className="flex gap-2 justify-center">
                                                <button
                                                    className="p-2 rounded border hover:shadow-sm"
                                                    style={{ borderColor: '#ffc107', color: '#ffc107' }}
                                                    title="Editar"
                                                    onClick={() => navigate(`/brands/edit/${brand.id}`)}
                                                >
                                                    <Edit size={16} />
                                                </button>
                                                <button
                                                    className="p-2 rounded border hover:shadow-sm"
                                                    style={{ borderColor: '#dc3545', color: '#dc3545' }}
                                                    title="Eliminar"
                                                    onClick={() => handleDelete(brand.id)}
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
                {filteredBrands.length > 0 && (
                    <div className="card-footer d-flex justify-content-between align-items-center p-3">
                        <div className="text-muted small">
                            Mostrando {indexOfFirstItem + 1} a {Math.min(indexOfLastItem, filteredBrands.length)} de {filteredBrands.length} resultados
                        </div>
                        <ReactPaginate
                            previousLabel={'← Anterior'}
                            nextLabel={'Siguiente →'}
                            pageCount={Math.ceil(filteredBrands.length / itemsPerPage)}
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
    );
};

export default Brands;
