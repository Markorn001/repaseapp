import React, { useState } from 'react';
import { AlertTriangle, Trash2, CheckCircle, RefreshCw } from 'lucide-react';
import { API_URL } from '../config';

const Settings = () => {
    const [showResetModal, setShowResetModal] = useState(false);
    const [confirmationWord, setConfirmationWord] = useState('');
    const [loading, setLoading] = useState(false);
    const [successMessage, setSuccessMessage] = useState('');
    const [errorMessage, setErrorMessage] = useState('');

    const handleReset = async () => {
        if (confirmationWord !== 'reset') {
            setErrorMessage('La palabra de confirmación es incorrecta.');
            return;
        }

        setLoading(true);
        setErrorMessage('');

        try {
            const response = await fetch(`${API_URL}/reset_system`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({ confirmation: 'reset' }),
            });

            const result = await response.json();

            if (result.success) {
                setShowResetModal(false);
                setSuccessMessage('El sistema ha sido reseteado correctamente. Todas las transacciones han sido eliminadas.');
                setConfirmationWord('');
                // Opcional: Recargar la página después de un momento
                setTimeout(() => window.location.reload(), 2000);
            } else {
                setErrorMessage(result.message || 'Error al resetear el sistema.');
            }
        } catch (error) {
            console.error('Error:', error);
            setErrorMessage('Error de conexión con el servidor.');
        } finally {
            setLoading(false);
        }
    };

    return (
        <div className="container-fluid">
            <h1 className="h3 mb-4 text-gray-800">Configuración del Sistema</h1>

            {successMessage && (
                <div className="alert alert-success d-flex align-items-center mb-4" role="alert">
                    <CheckCircle className="me-2" size={20} />
                    <div>{successMessage}</div>
                </div>
            )}

            <div className="row">
                <div className="col-lg-8">
                    {/* Tarjeta de Información General */}
                    <div className="card shadow mb-4">
                        <div className="card-header py-3">
                            <h6 className="m-0 font-weight-bold text-primary">Información</h6>
                        </div>
                        <div className="card-body">
                            <p>Bienvenido al panel de configuración. Aquí puedes realizar tareas de mantenimiento del sistema.</p>
                            <p className="text-muted small">Versión del Sistema: 1.0.0</p>
                        </div>
                    </div>

                    {/* Zona de Peligro */}
                    <div className="card shadow mb-4 border-left-danger">
                        <div className="card-header py-3 bg-danger text-white">
                            <h6 className="m-0 font-weight-bold d-flex align-items-center">
                                <AlertTriangle className="me-2" />
                                Zona de Peligro
                            </h6>
                        </div>
                        <div className="card-body">
                            <h5 className="font-weight-bold text-danger">Resetear Sistema</h5>
                            <p className="mb-4">
                                Esta acción eliminará permanentemente todos los datos transaccionales del sistema.
                                Esto incluye:
                            </p>
                            <ul className="mb-4 text-gray-700">
                                <li>❌ <strong>Inventario:</strong> Todas las existencias y movimientos.</li>
                                <li>❌ <strong>Pedidos:</strong> Todas las cotizaciones y órdenes de compra.</li>
                                <li>❌ <strong>Pases de Salida:</strong> Todo el historial de entregas.</li>
                            </ul>
                            <div className="alert alert-warning">
                                <strong>Nota:</strong> Los catálogos de Clientes, Proveedores, Marcas y Usuarios <u>NO</u> serán eliminados.
                            </div>

                            <button
                                className="btn btn-danger btn-lg"
                                onClick={() => setShowResetModal(true)}
                            >
                                <Trash2 className="me-2" size={20} />
                                Resetear Datos Transaccionales
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            {/* Modal de Confirmación */}
            {showResetModal && (
                <div className="modal fade show d-block" style={{ backgroundColor: 'rgba(0,0,0,0.5)' }} tabIndex="-1">
                    <div className="modal-dialog modal-dialog-centered">
                        <div className="modal-content">
                            <div className="modal-header bg-danger text-white">
                                <h5 className="modal-title">
                                    <AlertTriangle className="me-2" />
                                    ¿Estás absolutamente seguro?
                                </h5>
                                <button
                                    type="button"
                                    className="btn-close btn-close-white"
                                    onClick={() => {
                                        setShowResetModal(false);
                                        setErrorMessage('');
                                        setConfirmationWord('');
                                    }}
                                ></button>
                            </div>
                            <div className="modal-body">
                                <p className="text-danger fw-bold">Esta acción NO se puede deshacer.</p>
                                <p>
                                    Estás a punto de borrar todo el <strong>Inventario</strong>, <strong>Pedidos</strong> y <strong>Pases de Salida</strong>.
                                </p>
                                <hr />
                                <div className="mb-3">
                                    <label className="form-label">
                                        Escribe <span className="badge bg-light text-danger border border-danger font-monospace user-select-all">reset</span> para confirmar:
                                    </label>
                                    <input
                                        type="text"
                                        className={`form-control ${errorMessage ? 'is-invalid' : ''}`}
                                        value={confirmationWord}
                                        onChange={(e) => setConfirmationWord(e.target.value)}
                                        placeholder="Escribe 'reset' aquí"
                                        autoFocus
                                    />
                                    {errorMessage && <div className="invalid-feedback">{errorMessage}</div>}
                                </div>
                            </div>
                            <div className="modal-footer">
                                <button
                                    type="button"
                                    className="btn btn-secondary"
                                    onClick={() => {
                                        setShowResetModal(false);
                                        setErrorMessage('');
                                        setConfirmationWord('');
                                    }}
                                    disabled={loading}
                                >
                                    Cancelar
                                </button>
                                <button
                                    type="button"
                                    className="btn btn-danger"
                                    onClick={handleReset}
                                    disabled={loading || confirmationWord !== 'reset'}
                                >
                                    {loading ? (
                                        <>
                                            <span className="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>
                                            Reseteando...
                                        </>
                                    ) : (
                                        <>
                                            <Trash2 size={18} className="me-2" />
                                            Confirmar Reset
                                        </>
                                    )}
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            )}
        </div>
    );
};

export default Settings;
