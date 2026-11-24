import React from 'react';
import { Link } from 'react-router-dom';
import { Eye } from 'lucide-react';

/**
 * Nombre del cliente como enlace a su ficha + icono de ojo.
 * - En listados navega en la misma pestaña (Ctrl/Cmd+clic abre otra pestaña).
 * - newTab: abre la ficha en otra pestaña (útil en formularios para no perder lo capturado).
 * Si no hay clientId solo muestra el texto.
 */
const ClientLink = ({ clientId, children, className = '', newTab = false, iconOnly = false }) => {
    if (!clientId) return children ? <span className={className}>{children}</span> : null;

    const linkProps = {
        to: `/clients/view/${clientId}`,
        title: 'Ver ficha del cliente',
        onClick: (e) => e.stopPropagation(),
        ...(newTab ? { target: '_blank', rel: 'noopener noreferrer' } : {}),
    };

    if (iconOnly) {
        return (
            <Link {...linkProps} className={`client-link-icon ${className}`} aria-label="Ver ficha del cliente">
                <Eye size={16} />
            </Link>
        );
    }

    return (
        <Link {...linkProps} className={`client-link ${className}`}>
            <span className="client-link-text">{children}</span>
            <Eye size={14} className="client-link-eye" />
        </Link>
    );
};

export default ClientLink;
