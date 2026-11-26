// Utilidad para generar Excel con formato profesional usando ExcelJS
import ExcelJS from 'exceljs';

export const generateProfessionalOrderExcel = async (order) => {
    if (!order || !order.items) return;

    // Calcular totales
    const subtotal = order.items.reduce((sum, item) => {
        const cost = parseFloat(item.supplier_cost) || 0;
        const quantity = parseFloat(item.quantity) || 1;
        return sum + (cost * quantity);
    }, 0);

    let iva = 0;
    if (order.order_type === 'national' && order.order_apply_iva == 1) {
        iva = subtotal * 0.16;
    }
    const total = subtotal + iva;

    // Crear workbook y worksheet
    const workbook = new ExcelJS.Workbook();
    const worksheet = workbook.addWorksheet('Solicitud de Compra');

    // Configurar anchos de columna
    worksheet.columns = [
        { width: 18 },   // A - Item
        { width: 45 },  // B - Descripción
        { width: 18 },  // C - No. Parte
        { width: 12 },  // D - T.E.
        { width: 15 },   // E - Qty
        { width: 22 },  // F - Precio unitario
        { width: 18 }   // G - Precio total
    ];

    let currentRow = 1;

    // Título principal (merge A1:G1)
    worksheet.mergeCells(`A${currentRow}:G${currentRow}`);
    const titleCell = worksheet.getCell(`A${currentRow}`);
    titleCell.value = 'SOLICITUD DE ORDEN DE COMPRA';
    titleCell.font = { bold: true, size: 16, color: { argb: 'FFFFFFFF' } };
    titleCell.fill = { type: 'pattern', pattern: 'solid', fgColor: { argb: 'FF1F4E78' } };
    titleCell.alignment = { horizontal: 'center', vertical: 'middle' };
    titleCell.border = {
        top: { style: 'thin' },
        bottom: { style: 'thin' },
        left: { style: 'thin' },
        right: { style: 'thin' }
    };
    currentRow += 2;

    // Información general
    const setLabelCell = (cell, value) => {
        cell.value = value;
        cell.font = { bold: true, size: 10 };
        cell.fill = { type: 'pattern', pattern: 'solid', fgColor: { argb: 'FFE7E6E6' } };
        cell.alignment = { horizontal: 'left', vertical: 'middle' };
        cell.border = {
            top: { style: 'thin', color: { argb: 'FFD0D0D0' } },
            bottom: { style: 'thin', color: { argb: 'FFD0D0D0' } },
            left: { style: 'thin', color: { argb: 'FFD0D0D0' } },
            right: { style: 'thin', color: { argb: 'FFD0D0D0' } }
        };
    };

    const setValueCell = (cell, value) => {
        cell.value = value;
        cell.font = { size: 10 };
        cell.alignment = { horizontal: 'left', vertical: 'middle' };
        cell.border = {
            top: { style: 'thin', color: { argb: 'FFD0D0D0' } },
            bottom: { style: 'thin', color: { argb: 'FFD0D0D0' } },
            left: { style: 'thin', color: { argb: 'FFD0D0D0' } },
            right: { style: 'thin', color: { argb: 'FFD0D0D0' } }
        };
    };

    setLabelCell(worksheet.getCell(`A${currentRow}`), 'Número de Orden:');
    setValueCell(worksheet.getCell(`B${currentRow}`), order.order_number);
    setLabelCell(worksheet.getCell(`E${currentRow}`), 'Fecha:');
    setValueCell(worksheet.getCell(`F${currentRow}`), new Date(order.quotation_date).toLocaleDateString());
    currentRow++;

    setLabelCell(worksheet.getCell(`A${currentRow}`), 'Tipo de Orden:');
    setValueCell(worksheet.getCell(`B${currentRow}`), order.order_type === 'international' ? 'Internacional' : 'Nacional');
    setLabelCell(worksheet.getCell(`E${currentRow}`), 'País de Compra:');
    setValueCell(worksheet.getCell(`F${currentRow}`), order.supplier_country || 'N/A');
    currentRow++;

    if (order.sold_to_company) {
        setLabelCell(worksheet.getCell(`A${currentRow}`), 'El cliente compró a:');
        worksheet.mergeCells(`B${currentRow}:D${currentRow}`);
        setValueCell(worksheet.getCell(`B${currentRow}`), order.sold_to_company);
    }

    setLabelCell(worksheet.getCell(`E${currentRow}`), 'Asesor:');
    setValueCell(worksheet.getCell(`F${currentRow}`), order.created_by_name || 'N/A');

    currentRow += 2;

    // Sección Cliente
    worksheet.mergeCells(`A${currentRow}:G${currentRow}`);
    const clientHeaderCell = worksheet.getCell(`A${currentRow}`);
    clientHeaderCell.value = 'INFORMACIÓN DEL CLIENTE';
    clientHeaderCell.font = { bold: true, size: 12, color: { argb: 'FFFFFFFF' } };
    clientHeaderCell.fill = { type: 'pattern', pattern: 'solid', fgColor: { argb: 'FF4472C4' } };
    clientHeaderCell.alignment = { horizontal: 'left', vertical: 'middle' };
    clientHeaderCell.border = {
        top: { style: 'thin' },
        bottom: { style: 'thin' },
        left: { style: 'thin' },
        right: { style: 'thin' }
    };
    currentRow++;

    setLabelCell(worksheet.getCell(`A${currentRow}`), 'Cliente:');
    worksheet.mergeCells(`B${currentRow}:D${currentRow}`);
    setValueCell(worksheet.getCell(`B${currentRow}`), order.client_name);
    setLabelCell(worksheet.getCell(`E${currentRow}`), 'Empresa:');
    worksheet.mergeCells(`F${currentRow}:G${currentRow}`);
    setValueCell(worksheet.getCell(`F${currentRow}`), order.client_company || 'N/A');
    currentRow++;

    setLabelCell(worksheet.getCell(`A${currentRow}`), 'Total Oferta:');
    const totalOfertaCell = worksheet.getCell(`B${currentRow}`);
    totalOfertaCell.value = parseFloat(order.total);
    totalOfertaCell.numFmt = '$#,##0.00';
    totalOfertaCell.font = { size: 10 };
    totalOfertaCell.alignment = { horizontal: 'left', vertical: 'middle' };
    totalOfertaCell.border = {
        top: { style: 'thin', color: { argb: 'FFD0D0D0' } },
        bottom: { style: 'thin', color: { argb: 'FFD0D0D0' } },
        left: { style: 'thin', color: { argb: 'FFD0D0D0' } },
        right: { style: 'thin', color: { argb: 'FFD0D0D0' } }
    };
    setValueCell(worksheet.getCell(`C${currentRow}`), order.currency);
    setLabelCell(worksheet.getCell(`E${currentRow}`), 'Condiciones Pago:');
    worksheet.mergeCells(`F${currentRow}:G${currentRow}`);
    setValueCell(worksheet.getCell(`F${currentRow}`), order.payment_terms || 'N/A');
    currentRow++;

    setLabelCell(worksheet.getCell(`A${currentRow}`), 'Marca/Modelo:');
    worksheet.mergeCells(`B${currentRow}:G${currentRow}`);
    setValueCell(worksheet.getCell(`B${currentRow}`), order.brand || 'N/A');
    currentRow++;

    if (order.order_delivery_date) {
        setLabelCell(worksheet.getCell(`A${currentRow}`), 'Fecha Entrega:');
        worksheet.mergeCells(`B${currentRow}:C${currentRow}`);
        setValueCell(worksheet.getCell(`B${currentRow}`), new Date(order.order_delivery_date).toLocaleDateString());
    }

    currentRow += 2;

    // Sección Proveedor
    worksheet.mergeCells(`A${currentRow}:G${currentRow}`);
    const supplierHeaderCell = worksheet.getCell(`A${currentRow}`);
    supplierHeaderCell.value = 'INFORMACIÓN DEL PROVEEDOR';
    supplierHeaderCell.font = { bold: true, size: 12, color: { argb: 'FFFFFFFF' } };
    supplierHeaderCell.fill = { type: 'pattern', pattern: 'solid', fgColor: { argb: 'FF4472C4' } };
    supplierHeaderCell.alignment = { horizontal: 'left', vertical: 'middle' };
    supplierHeaderCell.border = {
        top: { style: 'thin' },
        bottom: { style: 'thin' },
        left: { style: 'thin' },
        right: { style: 'thin' }
    };
    currentRow++;

    if (order.supplier_name) {
        setLabelCell(worksheet.getCell(`A${currentRow}`), 'Compañía:');
        worksheet.mergeCells(`B${currentRow}:D${currentRow}`);
        setValueCell(worksheet.getCell(`B${currentRow}`), order.supplier_name);
        setLabelCell(worksheet.getCell(`E${currentRow}`), 'Contacto:');
        worksheet.mergeCells(`F${currentRow}:G${currentRow}`);
        setValueCell(worksheet.getCell(`F${currentRow}`), order.supplier_contact || 'N/A');
        currentRow++;

        setLabelCell(worksheet.getCell(`A${currentRow}`), 'Email:');
        worksheet.mergeCells(`B${currentRow}:D${currentRow}`);
        setValueCell(worksheet.getCell(`B${currentRow}`), order.supplier_email || 'N/A');
        setLabelCell(worksheet.getCell(`E${currentRow}`), 'Teléfono:');
        worksheet.mergeCells(`F${currentRow}:G${currentRow}`);
        setValueCell(worksheet.getCell(`F${currentRow}`), order.supplier_phone || 'N/A');
        currentRow++;

        setLabelCell(worksheet.getCell(`A${currentRow}`), 'Moneda:');
        setValueCell(worksheet.getCell(`B${currentRow}`), order.order_currency || 'MXN');
        if (order.order_delivery_date) {
            // Fecha de entrega movida a sección cliente
        }
        currentRow++;
    } else {
        worksheet.mergeCells(`A${currentRow}:G${currentRow}`);
        setValueCell(worksheet.getCell(`A${currentRow}`), 'No asignado');
        currentRow++;
    }
    currentRow++;

    // Tabla de Items - Encabezados
    const tableHeaders = ['Item', 'Descripción', 'No. Parte', 'T.E.', 'Qty', 'Precio Unit. Proveedor', 'Precio Total'];
    tableHeaders.forEach((header, index) => {
        const cell = worksheet.getCell(currentRow, index + 1);
        cell.value = header;
        cell.font = { bold: true, size: 11, color: { argb: 'FFFFFFFF' } };
        cell.fill = { type: 'pattern', pattern: 'solid', fgColor: { argb: 'FF70AD47' } };
        cell.alignment = { horizontal: 'center', vertical: 'middle', wrapText: true };
        cell.border = {
            top: { style: 'medium' },
            bottom: { style: 'medium' },
            left: { style: 'thin' },
            right: { style: 'thin' }
        };
    });
    currentRow++;

    // Items
    order.items.forEach((item, index) => {
        const unitCost = parseFloat(item.supplier_cost) || 0;
        const quantity = parseFloat(item.quantity) || 1;
        const totalLineCost = unitCost * quantity;
        const isAlt = index % 2 === 1;

        const row = worksheet.getRow(currentRow);
        row.getCell(1).value = index + 1;
        row.getCell(2).value = item.description;
        row.getCell(3).value = item.part_number || '';
        row.getCell(4).value = item.supplier_delivery_time || item.delivery_time || 'ENTREGA INMEDIATA';
        row.getCell(5).value = quantity;
        row.getCell(6).value = unitCost;
        row.getCell(6).numFmt = '$#,##0.00';
        row.getCell(7).value = totalLineCost;
        row.getCell(7).numFmt = '$#,##0.00';

        row.eachCell((cell, colNumber) => {
            cell.font = { size: 10 };
            cell.alignment = {
                horizontal: colNumber === 1 || colNumber === 4 || colNumber === 5 ? 'center' : colNumber >= 6 ? 'right' : 'left',
                vertical: 'middle'
            };
            if (isAlt) {
                cell.fill = { type: 'pattern', pattern: 'solid', fgColor: { argb: 'FFF2F2F2' } };
            }
            cell.border = {
                top: { style: 'thin', color: { argb: 'FFD0D0D0' } },
                bottom: { style: 'thin', color: { argb: 'FFD0D0D0' } },
                left: { style: 'thin', color: { argb: 'FFD0D0D0' } },
                right: { style: 'thin', color: { argb: 'FFD0D0D0' } }
            };
        });

        currentRow++;
    });

    currentRow++;

    // Totales
    const setTotalLabelCell = (cell, value) => {
        cell.value = value;
        cell.font = { bold: true, size: 11, color: { argb: 'FFFFFFFF' } };
        cell.fill = { type: 'pattern', pattern: 'solid', fgColor: { argb: 'FFC00000' } };
        cell.alignment = { horizontal: 'right', vertical: 'middle' };
        cell.border = {
            top: { style: 'medium' },
            bottom: { style: 'medium' },
            left: { style: 'thin' },
            right: { style: 'thin' }
        };
    };

    const setTotalValueCell = (cell, value) => {
        cell.value = value;
        cell.font = { bold: true, size: 12, color: { argb: 'FFC00000' } };
        cell.numFmt = '$#,##0.00';
        cell.alignment = { horizontal: 'right', vertical: 'middle' };
        cell.border = {
            top: { style: 'medium' },
            bottom: { style: 'medium' },
            left: { style: 'thin' },
            right: { style: 'medium' }
        };
    };

    setTotalLabelCell(worksheet.getCell(`F${currentRow}`), 'Subtotal:');
    setTotalValueCell(worksheet.getCell(`G${currentRow}`), subtotal);
    currentRow++;

    if (order.order_type === 'national' && order.order_apply_iva == 1) {
        setTotalLabelCell(worksheet.getCell(`F${currentRow}`), 'IVA (16%):');
        setTotalValueCell(worksheet.getCell(`G${currentRow}`), iva);
        currentRow++;
    }

    setTotalLabelCell(worksheet.getCell(`F${currentRow}`), 'TOTAL:');
    const totalCell = worksheet.getCell(`G${currentRow}`);
    totalCell.value = total;
    totalCell.font = { bold: true, size: 14, color: { argb: 'FFC00000' } };
    totalCell.numFmt = '$#,##0.00';
    totalCell.alignment = { horizontal: 'right', vertical: 'middle' };
    totalCell.border = {
        top: { style: 'medium' },
        bottom: { style: 'medium' },
        left: { style: 'thin' },
        right: { style: 'medium' }
    };

    // Descargar archivo
    const buffer = await workbook.xlsx.writeBuffer();
    const blob = new Blob([buffer], { type: 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet' });
    const url = window.URL.createObjectURL(blob);
    const link = document.createElement('a');
    link.href = url;
    link.download = `Solicitud_${order.order_number}_${new Date().toISOString().split('T')[0]}.xlsx`;
    link.click();
    window.URL.revokeObjectURL(url);
};

/**
 * Genera el Excel "SOLICITUD DE FACTURA" de una cotización (formato Sistema Opera).
 * Se construye en el navegador con ExcelJS (igual que el Excel de Solicitudes de Compra),
 * por lo que no depende del backend ni de la versión de PHP del servidor.
 *
 * @param {Object} quotation  Cotización con items, datos de cliente y rfc.
 * @param {string} empresaEmisora  Nombre de la empresa que factura (seleccionada).
 */
export const generateQuotationInvoiceExcel = async (quotation, empresaEmisora) => {
    if (!quotation) return;
    const items = quotation.items || [];

    const NAVY = 'FF1F4E78';
    const workbook = new ExcelJS.Workbook();
    const worksheet = workbook.addWorksheet('PROFORMA - SOLICITUD DE FACTURA');

    worksheet.columns = [
        { width: 26 }, // A - etiquetas / Item
        { width: 34 }, // B - Descripción / valores
        { width: 16 }, // C - No. Parte
        { width: 13 }, // D - Clave SAT
        { width: 10 }, // E - Qty
        { width: 20 }, // F - Precio Unitario
        { width: 16 }  // G - Precio Total
    ];

    const thin = { style: 'thin', color: { argb: 'FFBFBFBF' } };
    const borderAll = { top: thin, bottom: thin, left: thin, right: thin };
    const solid = (argb) => ({ type: 'pattern', pattern: 'solid', fgColor: { argb } });
    const center = { horizontal: 'center', vertical: 'middle' };

    const setLabel = (cell, value) => {
        cell.value = value;
        cell.font = { bold: true, size: 10 };
        cell.fill = solid('FFE7E6E6');
        cell.alignment = { horizontal: 'left', vertical: 'middle' };
        cell.border = borderAll;
    };
    const setValue = (cell, value) => {
        cell.value = value;
        cell.font = { size: 10 };
        cell.alignment = { horizontal: 'left', vertical: 'middle', wrapText: true };
        cell.border = borderAll;
    };

    let r = 1;

    // Título
    worksheet.mergeCells(`A${r}:G${r}`);
    const title = worksheet.getCell(`A${r}`);
    title.value = 'PROFORMA - SOLICITUD DE FACTURA';
    title.font = { bold: true, size: 16, color: { argb: 'FFFFFFFF' } };
    title.fill = solid(NAVY);
    title.alignment = center;
    worksheet.getRow(r).height = 26;
    r += 2;

    // Emisor
    const fecha = quotation.quotation_date ? new Date(quotation.quotation_date).toLocaleDateString('es-MX') : '';
    setLabel(worksheet.getCell(`A${r}`), 'EMPRESA');
    worksheet.mergeCells(`B${r}:D${r}`);
    setValue(worksheet.getCell(`B${r}`), empresaEmisora || '');
    setLabel(worksheet.getCell(`E${r}`), 'Fecha:');
    worksheet.mergeCells(`F${r}:G${r}`);
    setValue(worksheet.getCell(`F${r}`), fecha);
    r++;
    setLabel(worksheet.getCell(`E${r}`), 'Asesor:');
    worksheet.mergeCells(`F${r}:G${r}`);
    setValue(worksheet.getCell(`F${r}`), quotation.created_by_name || '');
    r += 2;

    // Información del cliente
    worksheet.mergeCells(`A${r}:G${r}`);
    const clientHeader = worksheet.getCell(`A${r}`);
    clientHeader.value = 'INFORMACIÓN DEL CLIENTE';
    clientHeader.font = { bold: true, size: 12 };
    clientHeader.fill = solid('FFD9E1F2');
    clientHeader.alignment = { horizontal: 'left', vertical: 'middle' };
    r++;

    setLabel(worksheet.getCell(`A${r}`), 'EMPRESA');
    worksheet.mergeCells(`B${r}:D${r}`);
    setValue(worksheet.getCell(`B${r}`), quotation.client_company || '');
    setLabel(worksheet.getCell(`E${r}`), 'CLIENTE');
    worksheet.mergeCells(`F${r}:G${r}`);
    setValue(worksheet.getCell(`F${r}`), quotation.client_name || '');
    r++;

    setLabel(worksheet.getCell(`A${r}`), 'RFC');
    worksheet.mergeCells(`B${r}:G${r}`);
    setValue(worksheet.getCell(`B${r}`), quotation.rfc || 'RFC sin registro en sistema');
    r++;

    // Método de facturación (texto libre de la ficha del cliente: FDP, uso del CFDI, claves SAT…)
    setLabel(worksheet.getCell(`A${r}`), 'MÉTODO DE FACTURACIÓN');
    worksheet.getCell(`A${r}`).alignment = { horizontal: 'left', vertical: 'middle', wrapText: true };
    worksheet.mergeCells(`B${r}:G${r}`);
    const metodoFact = (quotation.metodo_facturacion || '').trim();
    setValue(worksheet.getCell(`B${r}`), metodoFact);
    worksheet.getRow(r).height = Math.max(28, metodoFact.split('\n').length * 15);
    r++;

    // Campos a capturar por el vendedor (etiqueta azul + nota de ayuda a la derecha)
    const fields = [
        ['FORMA DE PAGO DEL CLIENTE', 'En caso de que sea a crédito, menciona a cuántos días es el crédito (15 o 30 días).'],
        ['EL CLIENTE DEPOSITÓ ALGÚN IMPORTE', 'En caso de que la respuesta sea sí, indica de cuánto y en qué moneda.'],
        ['COMENTARIOS PARA EL PDF DE LA FACTURA', 'Recuerda que aquí va la orden de Repase y la orden del cliente.'],
        ['MONEDA', 'En la que se va a emitir la factura.']
    ];
    fields.forEach(([label, note]) => {
        const lc = worksheet.getCell(`A${r}`);
        lc.value = label;
        lc.font = { bold: true, size: 10, color: { argb: 'FFFFFFFF' } };
        lc.fill = solid(NAVY);
        lc.alignment = { horizontal: 'left', vertical: 'middle', wrapText: true };
        lc.border = borderAll;
        worksheet.mergeCells(`B${r}:C${r}`);
        worksheet.getCell(`B${r}`).border = borderAll;
        worksheet.mergeCells(`D${r}:G${r}`);
        const nc = worksheet.getCell(`D${r}`);
        nc.value = note;
        nc.font = { italic: true, size: 9, color: { argb: 'FF666666' } };
        nc.alignment = { horizontal: 'left', vertical: 'middle', wrapText: true };
        worksheet.getRow(r).height = 28;
        r++;
    });
    r++;

    // Banda: COMENTARIOS PARA EL VENDEDOR
    worksheet.mergeCells(`A${r}:G${r}`);
    const vb = worksheet.getCell(`A${r}`);
    vb.value = 'COMENTARIOS PARA EL VENDEDOR';
    vb.font = { bold: true, size: 14, color: { argb: 'FFFF0000' } };
    vb.fill = solid('FFFFFF00');
    vb.alignment = center;
    worksheet.getRow(r).height = 22;
    r++;

    // Instrucciones para el vendedor
    const instrucciones = [
        {
            richText: [
                { text: 'La información que pongas en este Excel es la que va a salir en la factura.  ' },
                { text: 'CUIDADO CON EL NÚMERO DE PARTE, LA DESCRIPCIÓN Y LAS CANTIDADES.', font: { bold: true } }
            ]
        },
        'En caso de que no coloques la Clave SAT, se timbrará con la clave "22101700" - Componente de equipo pesado, o el cotizador pondrá otra clave que considere adecuada.',
        'Si quieres buscar la clave de un producto, aquí la puedes encontrar (copy-paste): http://pys.sat.gob.mx/PyS/catPyS.aspx'
    ];
    instrucciones.forEach((txt) => {
        worksheet.mergeCells(`A${r}:G${r}`);
        const c = worksheet.getCell(`A${r}`);
        c.value = txt;
        c.font = { size: 9, color: { argb: 'FF333333' } };
        c.alignment = { horizontal: 'left', vertical: 'middle', wrapText: true };
        worksheet.getRow(r).height = 26;
        r++;
    });
    r++;

    // Encabezado de la tabla de items
    const headerRow = r;
    const headers = ['Item', 'Descripción', 'No. Parte', 'Clave SAT', 'Qty', 'PRECIO UNITARIO AL CLIENTE', 'PRECIO TOTAL'];
    headers.forEach((h, i) => {
        const cell = worksheet.getCell(headerRow, i + 1);
        const isSat = i === 3;
        cell.value = h;
        cell.font = { bold: true, size: 11, color: { argb: isSat ? 'FF000000' : 'FFFFFFFF' } };
        cell.fill = solid(isSat ? 'FFFFC000' : NAVY);
        cell.alignment = { horizontal: 'center', vertical: 'middle', wrapText: true };
        cell.border = borderAll;
    });
    worksheet.getRow(headerRow).height = 28;
    r++;

    // Items
    let subtotal = 0;
    items.forEach((item, index) => {
        const qty = parseFloat(item.quantity) || 0;
        const unit = parseFloat(item.unit_price) || 0;
        const lineTotal = item.subtotal != null ? parseFloat(item.subtotal) : qty * unit;
        subtotal += lineTotal;

        const cells = [
            { v: item.item_number != null ? item.item_number : index + 1, align: 'center' },
            { v: item.description || '', align: 'left' },
            { v: item.part_number || '', align: 'left' },
            { v: '', align: 'center' },
            { v: qty, align: 'center' },
            { v: unit, align: 'right', num: true },
            { v: lineTotal, align: 'right', num: true }
        ];
        cells.forEach((c, i) => {
            const cell = worksheet.getCell(r, i + 1);
            cell.value = c.v;
            cell.font = { size: 10 };
            if (c.num) cell.numFmt = '#,##0.00';
            cell.alignment = { horizontal: c.align, vertical: 'middle', wrapText: i === 1 };
            cell.border = borderAll;
        });
        r++;
    });

    // Totales
    const setTotalLabel = (cell, value) => {
        cell.value = value;
        cell.font = { bold: true, size: 11 };
        cell.alignment = { horizontal: 'right', vertical: 'middle' };
        cell.border = borderAll;
    };
    const setTotalValue = (cell, value) => {
        cell.value = value;
        cell.font = { bold: true, size: 11 };
        cell.numFmt = '#,##0.00';
        cell.alignment = { horizontal: 'right', vertical: 'middle' };
        cell.border = borderAll;
    };
    setTotalLabel(worksheet.getCell(`F${r}`), 'Subtotal:');
    setTotalValue(worksheet.getCell(`G${r}`), subtotal);
    r++;
    setTotalLabel(worksheet.getCell(`F${r}`), 'TOTAL:');
    setTotalValue(worksheet.getCell(`G${r}`), subtotal);

    // Descargar
    const buffer = await workbook.xlsx.writeBuffer();
    const blob = new Blob([buffer], { type: 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet' });
    const url = window.URL.createObjectURL(blob);
    const link = document.createElement('a');
    link.href = url;
    const folio = (quotation.quotation_number || 'cotizacion').replace(/[^A-Za-z0-9_-]/g, '');
    link.download = `Proforma_Solicitud_Factura_${folio}.xlsx`;
    link.click();
    window.URL.revokeObjectURL(url);
};

/**
 * Genera un Excel con la lista de clientes (se construye en el navegador con ExcelJS).
 * @param {Array} clients  Arreglo de clientes a exportar.
 */
export const generateClientsExcel = async (clients) => {
    const rows = clients || [];

    const workbook = new ExcelJS.Workbook();
    const worksheet = workbook.addWorksheet('Clientes');

    const columns = [
        { header: 'ID', key: 'id', width: 8 },
        { header: 'Nombre', key: 'nombre', width: 30 },
        { header: 'Empresa', key: 'empresa', width: 32 },
        { header: 'RFC', key: 'rfc', width: 16 },
        { header: 'Contacto / Teléfono', key: 'contacto', width: 20 },
        { header: 'Email', key: 'email', width: 30 },
        { header: 'Asesor', key: 'vendedor', width: 22 },
        { header: 'Origen', key: 'origen', width: 16 },
        { header: 'Estado', key: 'status', width: 12 },
        { header: 'Observaciones', key: 'observaciones', width: 40 },
        { header: 'Fecha de Registro', key: 'created_at', width: 18 }
    ];
    worksheet.columns = columns.map(c => ({ width: c.width }));

    const thin = { style: 'thin', color: { argb: 'FFD0D0D0' } };
    const borderAll = { top: thin, bottom: thin, left: thin, right: thin };

    // Título
    const lastCol = columns.length;
    worksheet.mergeCells(1, 1, 1, lastCol);
    const title = worksheet.getCell('A1');
    title.value = 'LISTA DE CLIENTES';
    title.font = { bold: true, size: 16, color: { argb: 'FFFFFFFF' } };
    title.fill = { type: 'pattern', pattern: 'solid', fgColor: { argb: 'FF1F4E78' } };
    title.alignment = { horizontal: 'center', vertical: 'middle' };
    worksheet.getRow(1).height = 26;

    // Encabezados de columna
    const headerRowIdx = 2;
    columns.forEach((col, i) => {
        const cell = worksheet.getCell(headerRowIdx, i + 1);
        cell.value = col.header;
        cell.font = { bold: true, size: 11, color: { argb: 'FFFFFFFF' } };
        cell.fill = { type: 'pattern', pattern: 'solid', fgColor: { argb: 'FF4472C4' } };
        cell.alignment = { horizontal: 'center', vertical: 'middle', wrapText: true };
        cell.border = borderAll;
    });

    // Filas de datos
    let r = headerRowIdx + 1;
    rows.forEach((client, index) => {
        const values = [
            client.id != null ? client.id : '',
            client.nombre || '',
            client.empresa || '',
            client.rfc || '',
            client.contacto || '',
            client.email || '',
            client.vendedor || '',
            client.origen || '',
            client.status === 'active' ? 'Activo' : (client.status === 'inactive' ? 'Inactivo' : (client.status || '')),
            client.observaciones || '',
            client.created_at ? new Date(client.created_at).toLocaleDateString('es-MX') : ''
        ];
        const obsIdx = 9; // índice de "Observaciones" (para wrapText)
        const isAlt = index % 2 === 1;
        values.forEach((v, i) => {
            const cell = worksheet.getCell(r, i + 1);
            cell.value = v;
            cell.font = { size: 10 };
            cell.alignment = { horizontal: i === 0 ? 'center' : 'left', vertical: 'middle', wrapText: i === obsIdx };
            if (isAlt) cell.fill = { type: 'pattern', pattern: 'solid', fgColor: { argb: 'FFF2F2F2' } };
            cell.border = borderAll;
        });
        r++;
    });

    // Filtros automáticos en la fila de encabezados
    worksheet.autoFilter = {
        from: { row: headerRowIdx, column: 1 },
        to: { row: headerRowIdx, column: lastCol }
    };

    // Descargar
    const buffer = await workbook.xlsx.writeBuffer();
    const blob = new Blob([buffer], { type: 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet' });
    const url = window.URL.createObjectURL(blob);
    const link = document.createElement('a');
    link.href = url;
    link.download = `Clientes_${new Date().toISOString().split('T')[0]}.xlsx`;
    link.click();
    window.URL.revokeObjectURL(url);
};
