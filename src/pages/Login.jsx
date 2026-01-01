import React, { useState } from 'react';
import { useNavigate } from 'react-router-dom';
import { API_URL, BASE_URL } from '../config';
import './Login.css';

const Login = () => {
    const navigate = useNavigate();
    const [formData, setFormData] = useState({
        username: '',
        password: ''
    });
    const [error, setError] = useState('');
    const [loading, setLoading] = useState(false);

    const handleChange = (e) => {
        setFormData({
            ...formData,
            [e.target.name]: e.target.value
        });
    };

    const handleSubmit = async (e) => {
        e.preventDefault();

        if (!formData.username.trim() || !formData.password.trim()) {
            setError('Por favor, completa todos los campos');
            return;
        }

        setLoading(true);
        setError('');

        try {
            const response = await fetch(`${API_URL}/login`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                credentials: 'include',
                body: JSON.stringify(formData)
            });

            const data = await response.json();

            if (data.success) {
                // Guardar datos de sesión si es necesario
                if (data.user) {
                    localStorage.setItem('user', JSON.stringify(data.user));
                }
                // Redirigir al dashboard
                navigate('/');
            } else {
                setError(data.error || 'Credenciales incorrectas');
            }
        } catch (error) {
            console.error('Error al iniciar sesión:', error);
            setError('Error de conexión. Por favor, intenta nuevamente.');
        } finally {
            setLoading(false);
        }
    };

    return (
        <div className="login-page">
            {/* Fondo extraordinario */}
            <div className="extraordinary-background">
                {/* Elementos de construcción flotantes */}
                <div className="construction-elements">
                    {/* Grúas en el fondo */}
                    <div className="background-crane">
                        <div className="crane-tower-bg">
                            <div className="crane-boom-bg"></div>
                        </div>
                    </div>

                    {/* Excavadoras en el fondo */}
                    <div className="background-excavator">
                        <div className="excavator-body-bg">
                            <div className="excavator-arm-bg"></div>
                        </div>
                    </div>

                    {/* Edificios en construcción */}
                    <div className="background-building">
                        <div className="building-structure">
                            <div className="building-floors-bg">
                                {[...Array(8)].map((_, i) => (
                                    <div key={i} className="floor-bg"></div>
                                ))}
                            </div>
                        </div>
                    </div>

                    {/* Partículas de construcción */}
                    <div className="construction-particles">
                        {[...Array(9)].map((_, i) => (
                            <div key={i} className="particle"></div>
                        ))}
                    </div>

                    {/* Efectos de luz */}
                    <div className="light-effects">
                        {[...Array(4)].map((_, i) => (
                            <div key={i} className="light-beam"></div>
                        ))}
                    </div>

                    {/* Olas de energía */}
                    <div className="energy-waves"></div>
                </div>
            </div>

            <div className="login-container">
                <div className="login-card">
                    <div className="login-header">
                        <div className="logo-container mb-3">
                            <div className="logo-particles">
                                {[...Array(6)].map((_, i) => (
                                    <div key={i} className="logo-particle"></div>
                                ))}
                            </div>
                            <img
                                src={`${BASE_URL}/assets/images/logos/logorepase.png`}
                                alt="Logo Cotizador"
                                className="login-logo"
                            />
                        </div>
                        <h2><i className="fas fa-user-lock me-2"></i>Login Repase</h2>
                        <p>Sistema de Cotizador</p>
                    </div>

                    <div className="login-body">
                        {error && (
                            <div className="alert alert-danger alert-dismissible fade show" role="alert">
                                <i className="fas fa-exclamation-triangle me-2"></i>
                                {error}
                                <button
                                    type="button"
                                    className="btn-close"
                                    onClick={() => setError('')}
                                ></button>
                            </div>
                        )}

                        <form onSubmit={handleSubmit} id="loginForm">
                            <div className="form-floating mb-3">
                                <input
                                    type="text"
                                    className="form-control"
                                    id="username"
                                    name="username"
                                    placeholder="Usuario"
                                    value={formData.username}
                                    onChange={handleChange}
                                    required
                                />
                                <label htmlFor="username">
                                    <i className="fas fa-user me-2"></i>Usuario
                                </label>
                            </div>

                            <div className="form-floating mb-4">
                                <input
                                    type="password"
                                    className="form-control"
                                    id="password"
                                    name="password"
                                    placeholder="Contraseña"
                                    value={formData.password}
                                    onChange={handleChange}
                                    required
                                />
                                <label htmlFor="password">
                                    <i className="fas fa-lock me-2"></i>Contraseña
                                </label>
                            </div>

                            <button type="submit" className="btn btn-login" disabled={loading}>
                                <i className="fas fa-sign-in-alt me-2"></i>
                                {loading ? 'Iniciando...' : 'Iniciar Sesión'}
                            </button>
                        </form>

                        <div className="forgot-password">
                            <a href="#"><i className="fas fa-question-circle me-1"></i>¿Olvidaste tu contraseña?</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    );
};

export default Login;
