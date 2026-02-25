import React, { useState, useEffect } from 'react';
import { TrendingUp, Users, FileText, DollarSign, UserCheck, Package } from 'lucide-react';
import { BarChart, Bar, XAxis, YAxis, CartesianGrid, Tooltip, Legend, ResponsiveContainer } from 'recharts';
import { API_URL } from '../config';

const StatCard = ({ title, value, icon: Icon, trend, color }) => (
    <div className="card p-6">
        <div className="flex justify-between items-start mb-4">
            <div>
                <h3 className="text-sm font-medium mb-1" style={{ color: 'var(--text-muted)' }}>{title}</h3>
                <span className="text-2xl font-bold">{value}</span>
            </div>
            <div className={`p-2 rounded-lg`} style={{ backgroundColor: `${color}20`, color: color }}>
                <Icon size={24} />
            </div>
        </div>
        {trend && (
            <div className="flex items-center gap-2 text-sm">
                <span className="font-medium" style={{ color: 'var(--success)' }}>+{trend}%</span>
                <span style={{ color: 'var(--text-muted)' }}>vs mes anterior</span>
            </div>
        )}
    </div>
);

const Dashboard = () => {
    const [quotations, setQuotations] = useState([]);
    const [inventory, setInventory] = useState([]);
    const [loadingQuotes, setLoadingQuotes] = useState(true);
    const [loadingInventory, setLoadingInventory] = useState(true);

    const [selectedYear, setSelectedYear] = useState(new Date().getFullYear().toString());
    const [selectedMonth, setSelectedMonth] = useState((new Date().getMonth() + 1).toString());

    useEffect(() => {
        const fetchQuotations = async () => {
            try {
                const response = await fetch(`${API_URL}/get_quotations`);
                const data = await response.json();
                setQuotations(data);
            } catch (error) {
                console.error("Error fetching quotations for dashboard:", error);
            } finally {
                setLoadingQuotes(false);
            }
        };

        const fetchInventory = async () => {
            try {
                const response = await fetch(`${API_URL}/get_inventory`);
                const data = await response.json();
                setInventory(data);
            } catch (error) {
                console.error("Error fetching inventory for dashboard:", error);
            } finally {
                setLoadingInventory(false);
            }
        };

        fetchQuotations();
        fetchInventory();
    }, []);

    // Generate years for select (current year and last 5 years)
    const currentYearNum = new Date().getFullYear();
    const availableYears = Array.from({ length: 6 }, (_, i) => currentYearNum - i);
    const months = ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun', 'Jul', 'Ago', 'Sep', 'Oct', 'Nov', 'Dic'];

    // Calculamos qué data mostrar en las tablas basado en los filtros
    const filteredQuotations = quotations.filter(q => {
        const d = new Date(q.quotation_date || q.created_at);
        if (isNaN(d.getTime())) return false;

        let matchYear = true;
        let matchMonth = true;

        if (selectedYear !== 'Todos') {
            matchYear = d.getFullYear().toString() === selectedYear;
        }
        if (selectedMonth !== 'Todos') {
            matchMonth = (d.getMonth() + 1).toString() === selectedMonth;
        }

        return matchYear && matchMonth;
    });

    const filteredInventory = inventory.filter(q => {
        const d = new Date(q.created_at);
        if (isNaN(d.getTime())) return false;

        let matchYear = true;
        let matchMonth = true;

        if (selectedYear !== 'Todos') {
            matchYear = d.getFullYear().toString() === selectedYear;
        }
        if (selectedMonth !== 'Todos') {
            matchMonth = (d.getMonth() + 1).toString() === selectedMonth;
        }

        return matchYear && matchMonth;
    });

    // Calcula estadísticas de cotizaciones por vendedor
    const sellerStats = filteredQuotations.reduce((acc, curr) => {
        const sellerName = curr.created_by_name || 'Desconocido';
        if (!acc[sellerName]) {
            acc[sellerName] = {
                name: sellerName,
                total: 0,
                approved: 0,
                amountUSD: 0,
                amountMXN: 0
            };
        }
        acc[sellerName].total += 1;

        if (curr.status === 'approved' || curr.status === 'sent') {
            if (curr.status === 'approved') {
                acc[sellerName].approved += 1;

                const amount = parseFloat(curr.total) || 0;
                if (curr.currency === 'USD') {
                    acc[sellerName].amountUSD += amount;
                } else if (curr.currency === 'MXN') {
                    acc[sellerName].amountMXN += amount;
                }
            }
        }
        return acc;
    }, {});

    const sellerArray = Object.values(sellerStats).sort((a, b) => b.total - a.total);

    // Calcula estadísticas de pedidos(inventario) por vendedor
    const pedidosStats = filteredInventory.reduce((acc, curr) => {
        const sellerName = curr.created_by_name || 'Desconocido';
        if (!acc[sellerName]) {
            acc[sellerName] = {
                name: sellerName,
                requestedItems: 0,
                deliveredItems: 0
            };
        }

        acc[sellerName].requestedItems += parseInt(curr.quantity) || 0;
        acc[sellerName].deliveredItems += parseInt(curr.quantity_delivered) || 0;

        return acc;
    }, {});

    const pedidosArray = Object.values(pedidosStats).sort((a, b) => b.requestedItems - a.requestedItems);

    // Preparar datos para las gráficas
    const approvedQuotes = quotations.filter(q => q.status === 'approved');

    // 1. Gráfica por Año
    const yearlyDataMap = {};
    approvedQuotes.forEach(q => {
        const date = new Date(q.quotation_date || q.created_at);
        if (isNaN(date.getTime())) return;
        const year = date.getFullYear();
        if (!yearlyDataMap[year]) {
            yearlyDataMap[year] = 0;
        }
        yearlyDataMap[year]++;
    });
    const yearlyData = Object.keys(yearlyDataMap).sort().map(year => ({
        name: year,
        "Cotizaciones": yearlyDataMap[year]
    }));

    // 2. Gráfica por Mes (Independiente del mes seleccionado, usa el año seleccionado)
    const monthlyDataMap = {};
    months.forEach(m => monthlyDataMap[m] = 0);

    approvedQuotes.forEach(q => {
        const date = new Date(q.quotation_date || q.created_at);
        if (isNaN(date.getTime())) return;

        let matchYear = true;
        if (selectedYear !== 'Todos') {
            matchYear = date.getFullYear().toString() === selectedYear;
        }

        // El filtro de MES *no* afecta esta gráfica, porque queremos ver todo el año
        // Sí le debe afectar el filtro de AÑO
        if (matchYear) {
            const monthName = months[date.getMonth()];
            monthlyDataMap[monthName]++;
        }
    });
    const monthlyData = months.map(month => ({
        name: month,
        "Cotizaciones": monthlyDataMap[month]
    }));


    return (
        <div>
            <div className="page-header d-flex justify-content-between align-items-center">
                <div>
                    <h1 className="page-title">Dashboard</h1>
                    <p style={{ color: 'var(--text-muted)' }}>Bienvenido al panel de control</p>
                </div>

                {/* Global Filters */}
                <div className="d-flex gap-2">
                    <select
                        className="form-select form-select-sm"
                        value={selectedYear}
                        onChange={(e) => setSelectedYear(e.target.value)}
                        style={{ minWidth: "120px" }}
                    >
                        <option value="Todos">Todos los años</option>
                        {availableYears.map(y => (
                            <option key={y} value={y}>{y}</option>
                        ))}
                    </select>
                    <select
                        className="form-select form-select-sm"
                        value={selectedMonth}
                        onChange={(e) => setSelectedMonth(e.target.value)}
                        style={{ minWidth: "140px" }}
                    >
                        <option value="Todos">Todos los meses</option>
                        {months.map((m, i) => (
                            <option key={m} value={i + 1}>{m}</option>
                        ))}
                    </select>
                </div>
            </div>

            <div className="grid mb-6" style={{ display: 'grid', gridTemplateColumns: 'repeat(auto-fit, minmax(240px, 1fr))', gap: '1.5rem' }}>
                <StatCard title="Cotizaciones" value="48" icon={FileText} trend="8.2" color="#2563eb" />
                <StatCard title="Ventas Totales" value="$124,500" icon={DollarSign} trend="12.5" color="#10b981" />
                <StatCard title="Nuevos Clientes" value="12" icon={Users} trend="2.4" color="#f59e0b" />
                <StatCard title="Ganancias" value="$45,200" icon={TrendingUp} trend="5.3" color="#8b5cf6" />
            </div>

            <div className="row mb-4">
                {/* Gráfica Anual */}
                <div className="col-lg-6 mb-4 mb-lg-0">
                    <div className="card shadow h-100">
                        <div className="card-header py-3">
                            <h6 className="m-0 font-weight-bold text-primary">
                                Cotizaciones Aprobadas por Año
                            </h6>
                        </div>
                        <div className="card-body">
                            <div style={{ width: '100%', height: 300 }}>
                                {yearlyData.length > 0 ? (
                                    <ResponsiveContainer>
                                        <BarChart data={yearlyData} margin={{ top: 20, right: 30, left: 0, bottom: 5 }}>
                                            <CartesianGrid strokeDasharray="3 3" vertical={false} stroke="#e0e0e0" />
                                            <XAxis dataKey="name" axisLine={false} tickLine={false} />
                                            <YAxis axisLine={false} tickLine={false} />
                                            <Tooltip cursor={{ fill: 'rgba(0,0,0,0.05)' }} contentStyle={{ borderRadius: '8px', border: 'none', boxShadow: '0 4px 6px rgba(0,0,0,0.1)' }} />
                                            <Bar dataKey="Cotizaciones" fill="#2563eb" radius={[4, 4, 0, 0]} barSize={40} />
                                        </BarChart>
                                    </ResponsiveContainer>
                                ) : (
                                    <div className="h-100 d-flex align-items-center justify-content-center text-muted">
                                        {loadingQuotes ? 'Cargando datos...' : 'No hay datos disponibles'}
                                    </div>
                                )}
                            </div>
                        </div>
                    </div>
                </div>

                {/* Gráfica Mensual */}
                <div className="col-lg-6">
                    <div className="card shadow h-100">
                        <div className="card-header py-3">
                            <h6 className="m-0 font-weight-bold text-primary">
                                Cotizaciones Aprobadas del Mes {selectedYear !== 'Todos' ? `(${selectedYear})` : ''}
                            </h6>
                        </div>
                        <div className="card-body">
                            <div style={{ width: '100%', height: 300 }}>
                                {monthlyData.some(d => d.Cotizaciones > 0) ? (
                                    <ResponsiveContainer>
                                        <BarChart data={monthlyData} margin={{ top: 20, right: 30, left: 0, bottom: 5 }}>
                                            <CartesianGrid strokeDasharray="3 3" vertical={false} stroke="#e0e0e0" />
                                            <XAxis dataKey="name" axisLine={false} tickLine={false} />
                                            <YAxis axisLine={false} tickLine={false} />
                                            <Tooltip cursor={{ fill: 'rgba(0,0,0,0.05)' }} contentStyle={{ borderRadius: '8px', border: 'none', boxShadow: '0 4px 6px rgba(0,0,0,0.1)' }} />
                                            <Bar dataKey="Cotizaciones" fill="#10b981" radius={[4, 4, 0, 0]} barSize={30} />
                                        </BarChart>
                                    </ResponsiveContainer>
                                ) : (
                                    <div className="h-100 d-flex align-items-center justify-content-center text-muted">
                                        {loadingQuotes ? 'Cargando datos...' : 'No hay datos en este año'}
                                    </div>
                                )}
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div className="row">
                {/* Tabla Cotizaciones */}
                <div className="col-lg-12 mb-4">
                    <div className="card shadow h-100">
                        <div className="card-header py-3">
                            <h6 className="m-0 font-weight-bold text-primary">
                                <UserCheck size={20} className="me-2" />
                                Desempeño por Vendedor (Cotizaciones)
                            </h6>
                        </div>
                        <div className="card-body">
                            <div className="table-responsive">
                                <table className="table table-bordered table-hover">
                                    <thead className="table-light">
                                        <tr>
                                            <th>Vendedor</th>
                                            <th className="text-center">Cotizaciones Realizadas</th>
                                            <th className="text-center">Cotizaciones Aprobadas</th>
                                            <th className="text-center">Monto (USD)</th>
                                            <th className="text-center">Monto (MXN)</th>
                                            <th className="text-center">Efectividad</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        {loadingQuotes ? (
                                            <tr>
                                                <td colSpan="6" className="text-center py-4 text-muted">
                                                    Cargando información...
                                                </td>
                                            </tr>
                                        ) : sellerArray.length === 0 ? (
                                            <tr>
                                                <td colSpan="6" className="text-center py-4 text-muted">
                                                    No hay cotizaciones registradas
                                                </td>
                                            </tr>
                                        ) : (
                                            sellerArray.map((seller, index) => {
                                                const effectiveness = seller.total > 0
                                                    ? Math.round((seller.approved / seller.total) * 100)
                                                    : 0;

                                                return (
                                                    <tr key={index}>
                                                        <td className="align-middle font-weight-bold">{seller.name}</td>
                                                        <td className="text-center align-middle">
                                                            <span className="badge bg-primary rounded-pill px-3 py-2" style={{ fontSize: '0.9em' }}>
                                                                {seller.total}
                                                            </span>
                                                        </td>
                                                        <td className="text-center align-middle">
                                                            <span className="badge bg-success rounded-pill px-3 py-2" style={{ fontSize: '0.9em' }}>
                                                                {seller.approved}
                                                            </span>
                                                        </td>
                                                        <td className="text-center align-middle font-weight-medium text-success">
                                                            ${seller.amountUSD.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 })}
                                                        </td>
                                                        <td className="text-center align-middle font-weight-medium text-success">
                                                            ${seller.amountMXN.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 })}
                                                        </td>
                                                        <td className="text-center align-middle">
                                                            <div className="d-flex align-items-center justify-content-center">
                                                                <div className="progress w-75 me-2" style={{ height: '8px' }}>
                                                                    <div
                                                                        className="progress-bar bg-info"
                                                                        role="progressbar"
                                                                        style={{ width: `${effectiveness}%` }}
                                                                        aria-valuenow={effectiveness}
                                                                        aria-valuemin="0"
                                                                        aria-valuemax="100"
                                                                    ></div>
                                                                </div>
                                                                <span className="small text-muted">{effectiveness}%</span>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                );
                                            })
                                        )}
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                {/* Tabla Pedidos */}
                <div className="col-lg-12 mb-4">
                    <div className="card shadow h-100">
                        <div className="card-header py-3">
                            <h6 className="m-0 font-weight-bold text-success">
                                <Package size={20} className="me-2" />
                                Desempeño por Vendedor (Pedidos/Piezas)
                            </h6>
                        </div>
                        <div className="card-body">
                            <div className="table-responsive">
                                <table className="table table-bordered table-hover">
                                    <thead className="table-light">
                                        <tr>
                                            <th>Vendedor</th>
                                            <th className="text-center">Piezas Solicitadas</th>
                                            <th className="text-center">Piezas Entregadas</th>
                                            <th className="text-center">Avance de Entrega</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        {loadingInventory ? (
                                            <tr>
                                                <td colSpan="4" className="text-center py-4 text-muted">
                                                    Cargando información...
                                                </td>
                                            </tr>
                                        ) : pedidosArray.length === 0 ? (
                                            <tr>
                                                <td colSpan="4" className="text-center py-4 text-muted">
                                                    No hay pedidos registrados
                                                </td>
                                            </tr>
                                        ) : (
                                            pedidosArray.map((seller, index) => {
                                                const deliveryProgress = seller.requestedItems > 0
                                                    ? Math.round((seller.deliveredItems / seller.requestedItems) * 100)
                                                    : 0;

                                                return (
                                                    <tr key={index}>
                                                        <td className="align-middle font-weight-bold">{seller.name}</td>
                                                        <td className="text-center align-middle">
                                                            <span className="badge bg-warning text-dark rounded-pill px-3 py-2" style={{ fontSize: '0.9em' }}>
                                                                {seller.requestedItems}
                                                            </span>
                                                        </td>
                                                        <td className="text-center align-middle">
                                                            <span className="badge bg-success rounded-pill px-3 py-2" style={{ fontSize: '0.9em' }}>
                                                                {seller.deliveredItems}
                                                            </span>
                                                        </td>
                                                        <td className="text-center align-middle">
                                                            <div className="d-flex align-items-center justify-content-center">
                                                                <div className="progress w-75 me-2" style={{ height: '8px' }}>
                                                                    <div
                                                                        className="progress-bar bg-success"
                                                                        role="progressbar"
                                                                        style={{ width: `${deliveryProgress}%` }}
                                                                        aria-valuenow={deliveryProgress}
                                                                        aria-valuemin="0"
                                                                        aria-valuemax="100"
                                                                    ></div>
                                                                </div>
                                                                <span className="small text-muted">{deliveryProgress}%</span>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                );
                                            })
                                        )}
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    );
};

export default Dashboard;
