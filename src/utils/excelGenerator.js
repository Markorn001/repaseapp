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
