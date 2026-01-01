import React from 'react';
import { TrendingUp, Users, FileText, DollarSign } from 'lucide-react';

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
    return (
        <div>
            <div className="page-header">
                <h1 className="page-title">Dashboard</h1>
                <p style={{ color: 'var(--text-muted)' }}>Bienvenido al panel de control</p>
            </div>

            <div className="grid" style={{ display: 'grid', gridTemplateColumns: 'repeat(auto-fit, minmax(240px, 1fr))', gap: '1.5rem' }}>
                <StatCard title="Ventas Totales" value="$124,500" icon={DollarSign} trend="12.5" color="#10b981" />
                <StatCard title="Cotizaciones" value="48" icon={FileText} trend="8.2" color="#2563eb" />
                <StatCard title="Nuevos Clientes" value="12" icon={Users} trend="2.4" color="#f59e0b" />
                <StatCard title="Ganancias" value="$45,200" icon={TrendingUp} trend="5.3" color="#8b5cf6" />
            </div>
        </div>
    );
};

export default Dashboard;
