import React, { createContext, useState, useContext, useEffect } from 'react';
import { useNavigate } from 'react-router-dom';
import { API_URL } from '../config';

const AuthContext = createContext();

export const useAuth = () => {
    const context = useContext(AuthContext);
    if (!context) {
        throw new Error('useAuth debe ser usado dentro de un AuthProvider');
    }
    return context;
};

export const AuthProvider = ({ children }) => {
    const [user, setUser] = useState(null);
    const [loading, setLoading] = useState(true);
    const navigate = useNavigate();

    // Verificar sesión al cargar
    useEffect(() => {
        checkSession();
    }, []);

    const checkSession = async () => {
        try {
            // Verificar si hay usuario en localStorage
            const storedUser = localStorage.getItem('user');

            if (storedUser) {
                // Verificar que la sesión siga activa en el backend
                const response = await fetch(`${API_URL}/check-session`, {
                    method: 'GET',
                    credentials: 'include'
                });

                if (response.ok) {
                    const data = await response.json();
                    if (data.success && data.user) {
                        setUser(JSON.parse(storedUser));
                    } else {
                        // Sesión expirada
                        logout(false);
                    }
                } else {
                    // Error al verificar sesión, asumir sesión expirada
                    logout(false);
                }
            }
        } catch (error) {
            console.error('Error al verificar sesión:', error);
            // En caso de error, limpiar sesión local
            logout(false);
        } finally {
            setLoading(false);
        }
    };

    const login = (userData) => {
        setUser(userData);
        localStorage.setItem('user', JSON.stringify(userData));
    };

    const logout = async (callApi = true) => {
        if (callApi) {
            try {
                await fetch(`${API_URL}/logout`, {
                    method: 'POST',
                    credentials: 'include'
                });
            } catch (error) {
                console.error('Error al cerrar sesión:', error);
            }
        }

        setUser(null);
        localStorage.removeItem('user');
        sessionStorage.clear();
        navigate('/login');
    };

    const value = {
        user,
        loading,
        login,
        logout,
        isAuthenticated: !!user
    };

    return (
        <AuthContext.Provider value={value}>
            {children}
        </AuthContext.Provider>
    );
};
