# Sistema de Crédito Autorizado para Clientes

## Resumen
Este documento describe la implementación del sistema de crédito autorizado para clientes en el sistema de cotizaciones.

## Cambios Realizados en el Backend

### 1. Modelo de Clientes (Client_model.php)
Se agregaron dos métodos nuevos:

#### `get_available_credit($client_id)`
- Calcula el crédito disponible de un cliente
- Resta el total de cotizaciones aprobadas con condición de pago "Crédito"
- Retorna 0 si el cliente no tiene crédito autorizado

#### `get_credit_info($client_id)`
- Retorna información completa del crédito del cliente:
  - `credit_authorized`: Si tiene crédito autorizado (boolean)
  - `credit_amount`: Monto total autorizado
  - `credit_authorized_by`: ID del usuario que autorizó
  - `credit_authorized_at`: Fecha de autorización
  - `used_credit`: Crédito ya utilizado
  - `available_credit`: Crédito disponible

### 2. API Controller (Api.php)
Se agregó el endpoint:

#### `GET /api/get_client_credit/{id}`
- Retorna la información de crédito de un cliente
- Usa el método `get_credit_info()` del modelo

## Cambios Pendientes en el Frontend

### 1. QuotationForm.jsx

Agregar estado para información de crédito:
```javascript
const [clientCreditInfo, setClientCreditInfo] = useState(null);
```

Agregar función para obtener crédito del cliente:
```javascript
const fetchClientCredit = async (clientId) => {
    if (!clientId) {
        setClientCreditInfo(null);
        return;
    }
    
    try {
        const response = await fetch(`${API_URL}/get_client_credit/${clientId}`);
        const data = await response.json();
        setClientCreditInfo(data);
    } catch (error) {
        console.error('Error fetching client credit:', error);
        setClientCreditInfo(null);
    }
};
```

Llamar a `fetchClientCredit` cuando cambie el cliente:
```javascript
const handleClientChange = (e) => {
    const clientId = e.target.value;
    setFormData(prev => ({ ...prev, client_id: clientId }));
    fetchClientCredit(clientId);
};
```

Agregar componente visual para mostrar el crédito (después del selector de cliente):
```jsx
{clientCreditInfo && clientCreditInfo.credit_authorized && formData.payment_terms === 'credito' && (
    <div className="alert alert-info mt-3">
        <h6 className="mb-2">
            <i className="fas fa-credit-card me-2"></i>
            Información de Crédito
        </h6>
        <div className="row">
            <div className="col-md-4">
                <small className="text-muted">Crédito Autorizado:</small>
                <div className="fw-bold">
                    ${parseFloat(clientCreditInfo.credit_amount).toLocaleString('es-MX', {
                        minimumFractionDigits: 2,
                        maximumFractionDigits: 2
                    })} {formData.currency}
                </div>
            </div>
            <div className="col-md-4">
                <small className="text-muted">Crédito Utilizado:</small>
                <div className="fw-bold text-warning">
                    ${parseFloat(clientCreditInfo.used_credit).toLocaleString('es-MX', {
                        minimumFractionDigits: 2,
                        maximumFractionDigits: 2
                    })} {formData.currency}
                </div>
            </div>
            <div className="col-md-4">
                <small className="text-muted">Crédito Disponible:</small>
                <div className={`fw-bold ${clientCreditInfo.available_credit > 0 ? 'text-success' : 'text-danger'}`}>
                    ${parseFloat(clientCreditInfo.available_credit).toLocaleString('es-MX', {
                        minimumFractionDigits: 2,
                        maximumFractionDigits: 2
                    })} {formData.currency}
                </div>
            </div>
        </div>
        {parseFloat(totals.total) > parseFloat(clientCreditInfo.available_credit) && (
            <div className="alert alert-warning mt-2 mb-0">
                <i className="fas fa-exclamation-triangle me-2"></i>
                <strong>Advertencia:</strong> El total de esta cotización excede el crédito disponible del cliente.
            </div>
        )}
    </div>
)}
```

### 2. Validación al Aprobar Cotización

En el método que actualiza el estado de la cotización, agregar validación:

```javascript
const handleStatusChange = async (quotationId, newStatus) => {
    // Si se está aprobando una cotización con pago a crédito
    if (newStatus === 'approved' && formData.payment_terms === 'credito') {
        // Verificar que el cliente tenga crédito suficiente
        if (clientCreditInfo && parseFloat(totals.total) > parseFloat(clientCreditInfo.available_credit)) {
            const confirm = window.confirm(
                'El total de esta cotización excede el crédito disponible del cliente. ¿Desea continuar de todas formas?'
            );
            if (!confirm) return;
        }
    }
    
    // Continuar con la actualización del estado...
};
```

## Flujo de Trabajo

1. **Al crear/editar cotización:**
   - Usuario selecciona un cliente
   - Sistema obtiene información de crédito del cliente
   - Si el cliente tiene crédito autorizado Y la condición de pago es "Crédito":
     - Mostrar tarjeta con información de crédito
     - Mostrar crédito autorizado, utilizado y disponible
     - Si el total excede el crédito disponible, mostrar advertencia

2. **Al aprobar cotización:**
   - Sistema verifica si la condición de pago es "Crédito"
   - Si es crédito, el monto se resta automáticamente del crédito disponible
   - El cálculo se hace en tiempo real mediante la consulta SQL en `get_credit_info()`

## Campos de Base de Datos Requeridos

La tabla `clients` debe tener:
- `credit_authorized` (BOOLEAN/TINYINT)
- `credit_amount` (DECIMAL(10,2))
- `credit_authorized_by` (INT) - ID del usuario que autorizó
- `credit_authorized_at` (DATETIME)

La tabla `quotations` debe tener:
- `payment_condition` o `payment_terms` (VARCHAR) - debe contener "Crédito" para cotizaciones a crédito
- `status` (VARCHAR) - debe ser "approved" para cotizaciones aprobadas
- `client_id` (INT) - relación con la tabla clients
- `total` (DECIMAL(10,2)) - monto total de la cotización

## Notas Importantes

1. El crédito se calcula dinámicamente, no se almacena el "crédito usado" en la base de datos
2. Solo las cotizaciones con estado "approved" y condición de pago "Crédito" se cuentan
3. El crédito disponible nunca puede ser negativo (se usa `max(0, ...)`)
4. Los administradores pueden autorizar/modificar el crédito de los clientes desde el formulario de cliente
