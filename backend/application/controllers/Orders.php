<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Orders extends CI_Controller {

    private $skip_session_check = false;

    public function __construct($skip_session_check = false) {
        parent::__construct();
        $this->skip_session_check = $skip_session_check;
        $this->load->helper(['url', 'form']);
        $this->load->library(['form_validation', 'session']);
        $this->load->model(['Quotation_model', 'Client_model', 'Brand_model', 'Supplier_model']);
        
        // Verificar si está logueado (solo si no se salta la verificación)
        if (!$this->skip_session_check && !$this->session->userdata('logged_in')) {
            redirect('login');
        }
    }

    public function index() {
        // Parámetros de búsqueda y paginación
        $search = $this->input->get('search');
        $order_type_filter = $this->input->get('order_type'); // 'international' o 'national'
        $date_from = $this->input->get('date_from');
        $date_to = $this->input->get('date_to');
        $vendedor_filter = $this->input->get('vendedor');
        
        // Filtros por columna
        $filter_numero = $this->input->get('filter_numero');
        $filter_cliente = $this->input->get('filter_cliente');
        $filter_empresa = $this->input->get('filter_empresa');
        $filter_marca = $this->input->get('filter_marca');
        $filter_fecha = $this->input->get('filter_fecha');
        $filter_total = $this->input->get('filter_total');
        $filter_creado = $this->input->get('filter_creado');
        
        $page = $this->input->get('page') ? $this->input->get('page') : 1;
        $per_page = 20; // Elementos por página
        
        // Obtener información del usuario actual
        $user_id = $this->session->userdata('user_id');
        $user_role = $this->session->userdata('role');
        
        // Obtener lista de vendedores para el filtro (solo para supervisores y administradores)
        $data['vendedores'] = [];
        if ($user_role === 'supervisor' || $user_role === 'admin') {
            $this->load->model('User_model');
            $data['vendedores'] = $this->User_model->get_users_by_role('vendedor');
        }
        
        // Obtener solicitudes de compra (cotizaciones aprobadas con order_number)
        $data['orders'] = $this->Quotation_model->get_orders_with_filters(
            $search, $order_type_filter, $date_from, $date_to, $page, $per_page, 
            $user_id, $user_role, $vendedor_filter,
            $filter_numero, $filter_cliente, $filter_empresa, $filter_marca, 
            $filter_fecha, $filter_total, $filter_creado
        );
        
        $data['total_orders'] = $this->Quotation_model->count_orders_with_filters(
            $search, $order_type_filter, $date_from, $date_to, 
            $user_id, $user_role, $vendedor_filter,
            $filter_numero, $filter_cliente, $filter_empresa, $filter_marca, 
            $filter_fecha, $filter_total, $filter_creado
        );
        $data['total_pages'] = ceil($data['total_orders'] / $per_page);
        $data['current_page'] = $page;
        $data['per_page'] = $per_page;
        
        // Parámetros de búsqueda para mantener en la paginación
        $data['search_params'] = [
            'search' => $search,
            'order_type' => $order_type_filter,
            'date_from' => $date_from,
            'date_to' => $date_to,
            'vendedor' => $vendedor_filter,
            'filter_numero' => $filter_numero,
            'filter_cliente' => $filter_cliente,
            'filter_empresa' => $filter_empresa,
            'filter_marca' => $filter_marca,
            'filter_fecha' => $filter_fecha,
            'filter_total' => $filter_total,
            'filter_creado' => $filter_creado
        ];
        
        $data['title'] = 'Gestión de Solicitudes de Compra';
        
        $this->load->view('orders/index', $data);
    }

    public function view($id) {
        // Obtener la orden (cotización aprobada)
        $order = $this->Quotation_model->get_quotation_by_id($id);
        
        if (!$order) {
            $this->session->set_flashdata('error', 'Solicitud de compra no encontrada');
            redirect('orders');
        }
        
        // Verificar que tenga order_number (sea una orden de compra)
        if (empty($order->order_number)) {
            $this->session->set_flashdata('error', 'Esta cotización no tiene una solicitud de compra asociada');
            redirect('orders');
        }
        
        // Obtener items de la orden con costos de proveedor
        $items = $this->Quotation_model->get_quotation_items($id);
        
        // Obtener costos de proveedor por item
        $this->load->model('Order_supplier_item_model');
        $supplier_costs = $this->Order_supplier_item_model->get_by_quotation_id($id);
        
        // Crear un mapa de costos por item
        $cost_map = [];
        foreach ($supplier_costs as $supplier_cost) {
            $cost_map[$supplier_cost->quotation_item_id] = $supplier_cost->supplier_cost;
        }
        
        // Asignar costo de proveedor a cada item
        foreach ($items as $item) {
            if (isset($cost_map[$item->id])) {
                $item->supplier_cost = $cost_map[$item->id];
            } else {
                $item->supplier_cost = null;
            }
        }
        
        // Obtener información del proveedor general si existe
        if ($order->order_supplier_id) {
            $supplier = $this->Supplier_model->get_supplier_by_id($order->order_supplier_id);
            if ($supplier) {
                $order->supplier_name = $supplier->company_name;
                $order->supplier_contact = $supplier->contact_name;
                $order->supplier_email = $supplier->email_1;
                $order->supplier_phone = $supplier->phone;
                $order->supplier_country = $supplier->country;
            }
        }
        
        $data['order'] = $order;
        $data['items'] = $items;
        $data['title'] = 'Ver Solicitud de Compra: ' . $order->order_number;
        
        $this->load->view('orders/view', $data);
    }

    public function edit($id) {
        // Obtener la orden (cotización aprobada)
        $order = $this->Quotation_model->get_quotation_by_id($id);
        
        if (!$order) {
            $this->session->set_flashdata('error', 'Solicitud de compra no encontrada');
            redirect('orders');
        }
        
        // Verificar que tenga order_number (sea una orden de compra)
        if (empty($order->order_number)) {
            $this->session->set_flashdata('error', 'Esta cotización no tiene una solicitud de compra asociada');
            redirect('orders');
        }
        
        // Obtener items de la orden con costos de proveedor
        $items = $this->Quotation_model->get_quotation_items($id);
        
        // Obtener costos de proveedor por item
        $this->load->model('Order_supplier_item_model');
        foreach ($items as $item) {
            $supplier_cost_info = $this->Order_supplier_item_model->get_by_quotation_item($item->id);
            if ($supplier_cost_info) {
                $item->supplier_cost = $supplier_cost_info->supplier_cost;
            } else {
                $item->supplier_cost = null;
            }
        }
        
        // Obtener proveedores activos
        $data['order'] = $order;
        $data['items'] = $items;
        $data['suppliers'] = $this->Supplier_model->get_active_suppliers();
        $data['title'] = 'Editar Solicitud de Compra: ' . $order->order_number;
        
        $this->load->view('orders/edit', $data);
    }

    public function update($id) {
        // Obtener la orden (cotización aprobada)
        $order = $this->Quotation_model->get_quotation_by_id($id);
        
        if (!$order || empty($order->order_number)) {
            $this->session->set_flashdata('error', 'Solicitud de compra no encontrada');
            redirect('orders');
        }
        
        // Validar que vengan items
        $items_data = $this->input->post('items');
        if (empty($items_data) || !is_array($items_data)) {
            $this->session->set_flashdata('error', 'Debe proporcionar información de los items');
            redirect('orders/edit/' . $id);
        }
        
        // Actualizar información general de la orden
        $order_data = [
            'order_supplier_id' => $this->input->post('supplier_id') ?: null,
            'order_currency' => $this->input->post('currency') ?: 'MXN',
            'order_apply_iva' => $this->input->post('apply_iva') ? 1 : 0,
            'order_delivery_date' => $this->input->post('delivery_date') ?: null
        ];
        
        $this->Quotation_model->update_quotation_fields($id, $order_data);
        
        $this->load->model('Order_supplier_item_model');
        
        // Procesar cada item (solo costo por item)
        foreach ($items_data as $item_id => $item_data) {
            // Solo procesar si tiene costo
            $supplier_cost = isset($item_data['supplier_cost']) && !empty($item_data['supplier_cost']) ? floatval($item_data['supplier_cost']) : null;
            
            if ($supplier_cost === null || $supplier_cost == 0) {
                // Si no tiene costo, eliminar el registro si existe
                $existing = $this->Order_supplier_item_model->get_by_quotation_item($item_id);
                if ($existing) {
                    $this->Order_supplier_item_model->delete($existing->id);
                }
                continue;
            }
            
            $cost_data = [
                'quotation_id' => $id,
                'quotation_item_id' => $item_id,
                'supplier_cost' => $supplier_cost
            ];
            
            // Verificar si ya existe registro para este item
            $existing = $this->Order_supplier_item_model->get_by_quotation_item($item_id);
            
            if ($existing) {
                // Actualizar
                $this->Order_supplier_item_model->update($existing->id, $cost_data);
            } else {
                // Crear nuevo
                $this->Order_supplier_item_model->create($cost_data);
            }
        }
        
        $this->session->set_flashdata('success', 'Solicitud de compra actualizada correctamente');
        redirect('orders');
    }

    public function excel($id) {
        // Cargar autoload de Composer para PhpSpreadsheet
        require_once FCPATH . 'vendor/autoload.php';
        
        // Obtener la solicitud de compra (cotización aprobada)
        $order = $this->Quotation_model->get_quotation_by_id($id);
        
        if (!$order || empty($order->order_number)) {
            $this->session->set_flashdata('error', 'Solicitud de compra no encontrada');
            redirect('orders');
        }
        
        // Obtener items de la solicitud
        $items = $this->Quotation_model->get_quotation_items($id);
        
        // Obtener costos de proveedor por item
        $this->load->model('Order_supplier_item_model');
        $supplier_costs = $this->Order_supplier_item_model->get_by_quotation_id($id);
        
        // Crear un mapa de costos por item
        $cost_map = [];
        foreach ($supplier_costs as $supplier_cost) {
            $cost_map[$supplier_cost->quotation_item_id] = $supplier_cost->supplier_cost;
        }
        
        // Obtener información del proveedor general si existe
        $supplier = null;
        if ($order->order_supplier_id) {
            $supplier = $this->Supplier_model->get_supplier_by_id($order->order_supplier_id);
        }
        
        // Obtener información del usuario creador (asesor)
        $this->load->model('User_model');
        $asesor = $this->User_model->get_user_by_id($order->created_by);
        $asesor_name = $asesor ? $asesor->username : '';
        
        // Calcular totales
        $subtotal_supplier = 0;
        foreach ($items as $item) {
            $unit_cost = isset($cost_map[$item->id]) ? floatval($cost_map[$item->id]) : 0;
            $subtotal_supplier += ($unit_cost * $item->quantity);
        }
        
        // Si es internacional, IVA es 0
        $iva_rate = 0;
        $iva_amount = 0;
        if ($order->order_type == 'national' && isset($order->order_apply_iva) && $order->order_apply_iva == 1) {
            $iva_rate = 16;
            $iva_amount = ($subtotal_supplier * $iva_rate) / 100;
        }
        $total_supplier = $subtotal_supplier + $iva_amount;
        
        try {
            // Crear nuevo Spreadsheet
            $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
            $sheet = $spreadsheet->getActiveSheet();
            $sheet->setTitle('Solicitud');
            
            // Estilos según la imagen: Cyan, Amarillo, Magenta
            $cyanStyle = [
                'font' => ['bold' => true, 'size' => 10, 'color' => ['rgb' => '000000']],
                'fill' => [
                    'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                    'startColor' => ['rgb' => 'E0F7FA'] // Cyan claro
                ]
            ];
            
            $cyanValueStyle = [
                'font' => ['size' => 10],
                'fill' => [
                    'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                    'startColor' => ['rgb' => 'E0F7FA'] // Cyan claro
                ]
            ];
            
            $yellowStyle = [
                'font' => ['bold' => true, 'size' => 10, 'color' => ['rgb' => '000000']],
                'fill' => [
                    'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                    'startColor' => ['rgb' => 'FFF59D'] // Amarillo claro
                ]
            ];
            
            $magentaStyle = [
                'font' => ['bold' => true, 'size' => 12, 'color' => ['rgb' => 'C2185B']], // Magenta oscuro
            ];
            
            $magentaTotalStyle = [
                'font' => ['bold' => true, 'size' => 14, 'color' => ['rgb' => 'C2185B']], // Magenta oscuro
                'numberFormat' => ['formatCode' => '$#,##0.00']
            ];
            
            $headerStyle = [
                'font' => ['bold' => true, 'size' => 10, 'color' => ['rgb' => '000000']],
                'fill' => [
                    'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                    'startColor' => ['rgb' => 'E0F7FA'] // Cyan para encabezados
                ],
                'alignment' => ['horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER, 'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER, 'wrapText' => true],
                'borders' => [
                    'allBorders' => ['borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN, 'color' => ['rgb' => 'CCCCCC']]
                ]
            ];
            
            $yellowHeaderStyle = [
                'font' => ['bold' => true, 'size' => 10, 'color' => ['rgb' => '000000']],
                'fill' => [
                    'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                    'startColor' => ['rgb' => 'FFF59D'] // Amarillo para precio unitario
                ],
                'alignment' => ['horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER, 'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER, 'wrapText' => true],
                'borders' => [
                    'allBorders' => ['borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN, 'color' => ['rgb' => 'CCCCCC']]
                ]
            ];
            
            $borderedStyle = [
                'borders' => [
                    'allBorders' => ['borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN, 'color' => ['rgb' => 'E0E0E0']]
                ],
                'alignment' => ['vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER, 'wrapText' => true]
            ];
            
            $currencyStyle = [
                'numberFormat' => ['formatCode' => '$#,##0.00'],
                'borders' => [
                    'allBorders' => ['borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN, 'color' => ['rgb' => 'E0E0E0']]
                ],
                'alignment' => ['horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT, 'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER]
            ];
            
            $titleStyle = [
                'font' => ['bold' => true, 'size' => 14, 'color' => ['rgb' => '000000']],
                'alignment' => ['horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER, 'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER]
            ];
            
            $row = 1;
            
            // Logo a la izquierda (A-C) y encabezado a la derecha (E-G)
            $logoPath = FCPATH . 'assets/images/logos/logorepase.png';
            if (file_exists($logoPath)) {
                try {
                    $drawing = new \PhpOffice\PhpSpreadsheet\Worksheet\Drawing();
                    $drawing->setName('Logo REPASE');
                    $drawing->setDescription('Logo de GRUPO REPASE');
                    $drawing->setPath($logoPath);
                    $drawing->setHeight(72); // Altura en píxeles
                    $drawing->setCoordinates('A' . $row);
                    $drawing->setOffsetX(5);
                    $drawing->setOffsetY(5);
                    $drawing->setWorksheet($sheet);
                    
                    // Ajustar altura de la fila para el logo
                    $sheet->getRowDimension($row)->setRowHeight(72);
                } catch (Exception $e) {
                    // Si falla la carga del logo, usar texto alternativo
                    $sheet->setCellValue('A' . $row, 'GRUPO REPASE');
                    $sheet->getStyle('A' . $row)->getFont()->setBold(true)->setSize(14);
                    $sheet->getStyle('A' . $row)->getFont()->getColor()->setRGB('FF6600');
                }
            } else {
                // Si no existe el logo, usar texto alternativo
                $sheet->setCellValue('A' . $row, 'GRUPO REPASE');
                $sheet->getStyle('A' . $row)->getFont()->setBold(true)->setSize(14);
                $sheet->getStyle('A' . $row)->getFont()->getColor()->setRGB('FF6600');
            }
            
            // Encabezado a la derecha - Alineado verticalmente con el logo
            $e2_row = $row; // Guardar referencia para E2
            $sheet->setCellValue('E' . $row, 'Fecha:');
            $sheet->setCellValue('F' . $row, date('d/m/Y', strtotime($order->quotation_date)));
            $sheet->getStyle('E' . $row)->getFont()->setBold(true);
            $sheet->getStyle('E' . $row . ':F' . $row)->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_TOP);
            // Ajustar texto en E2
            $sheet->getStyle('E' . $e2_row)->getAlignment()->setWrapText(true);
            $sheet->getRowDimension($e2_row)->setRowHeight(-1); // Auto-ajustar altura
            $row++;
            
            $e3_row = $row; // Guardar referencia para E3
            $sheet->setCellValue('E' . $row, 'Pais de Compra:');
            $sheet->setCellValue('F' . $row, $supplier && $supplier->country ? strtoupper($supplier->country) : '');
            $sheet->getStyle('E' . $row)->getFont()->setBold(true);
            $sheet->getStyle('E' . $row . ':F' . $row)->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_TOP);
            // Ajustar texto en E3
            $sheet->getStyle('E' . $e3_row)->getAlignment()->setWrapText(true);
            $sheet->getRowDimension($e3_row)->setRowHeight(-1); // Auto-ajustar altura
            $row++;
            
            $sheet->setCellValue('E' . $row, 'Forma de pago del cliente:');
            $sheet->setCellValue('F' . $row, strtoupper($order->payment_terms ?: ''));
            $sheet->getStyle('E' . $row)->getFont()->setBold(true);
            $sheet->getStyle('E' . $row . ':F' . $row)->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_TOP);
            $row++;
            $row++; // Espacio
            
            // Título principal
            $sheet->setCellValue('A' . $row, 'SOLICITUD DE ORDEN DE COMPRA');
            $sheet->mergeCells('A' . $row . ':G' . $row);
            $sheet->getStyle('A' . $row)->applyFromArray($titleStyle);
            $sheet->getRowDimension($row)->setRowHeight(25);
            $row++;
            $row++; // Espacio
            
            // Información del cliente (Cyan) - Todo en una sección con fondo cyan
            $startClientRow = $row;
            $sheet->setCellValue('A' . $row, 'El cliente depositó o depositará en REFACCIONES PARTES Y SERVICIOS PARA GRUAS');
            $sheet->mergeCells('A' . $row . ':G' . $row);
            $sheet->getStyle('A' . $row)->applyFromArray($cyanStyle);
            $row++;
            
            $a8_row = $row; // Guardar referencia para A8
            $sheet->setCellValue('A' . $row, 'Cliente, empresa y contacto email:');
            $sheet->setCellValue('B' . $row, ($order->client_company ? $order->client_company . ' / ' : '') . $order->client_name);
            $sheet->mergeCells('B' . $row . ':G' . $row);
            $sheet->getStyle('A' . $row)->applyFromArray($cyanStyle);
            $sheet->getStyle('B' . $row)->applyFromArray($cyanValueStyle);
            // Ajustar texto en A8
            $sheet->getStyle('A' . $a8_row)->getAlignment()->setWrapText(true);
            $sheet->getRowDimension($a8_row)->setRowHeight(-1); // Auto-ajustar altura
            $row++;
            
            $a9_row = $row; // Guardar referencia para A9
            $sheet->setCellValue('A' . $row, 'Total de tu oferta al cliente:');
            $sheet->setCellValue('B' . $row, '$ ' . number_format($order->total, 2) . ' ' . ($order->currency ?: 'MXN'));
            $sheet->mergeCells('B' . $row . ':G' . $row);
            $sheet->getStyle('A' . $row)->applyFromArray($cyanStyle);
            $sheet->getStyle('B' . $row)->applyFromArray($cyanValueStyle);
            // Ajustar texto en A9
            $sheet->getStyle('A' . $a9_row)->getAlignment()->setWrapText(true);
            $sheet->getRowDimension($a9_row)->setRowHeight(-1); // Auto-ajustar altura
            $row++;
            
            $a10_row = $row; // Guardar referencia para A10
            $sheet->setCellValue('A' . $row, 'Informacion en donde seran colocadas estas piezas / Marca Modelo y Serie:');
            $sheet->setCellValue('B' . $row, $order->brand ?: '');
            $sheet->mergeCells('B' . $row . ':G' . $row);
            $sheet->getStyle('A' . $row)->applyFromArray($cyanStyle);
            $sheet->getStyle('B' . $row)->applyFromArray($cyanValueStyle);
            // Ajustar texto en A10
            $sheet->getStyle('A' . $a10_row)->getAlignment()->setWrapText(true);
            $sheet->getRowDimension($a10_row)->setRowHeight(-1); // Auto-ajustar altura
            $row++;
            
            $sheet->setCellValue('A' . $row, 'Asesor de compra:');
            $sheet->setCellValue('B' . $row, strtoupper($asesor_name));
            $sheet->mergeCells('B' . $row . ':G' . $row);
            $sheet->getStyle('A' . $row)->applyFromArray($cyanStyle);
            $sheet->getStyle('B' . $row)->applyFromArray($cyanValueStyle);
            $endClientRow = $row;
            // Aplicar fondo cyan a toda la sección
            for ($r = $startClientRow; $r <= $endClientRow; $r++) {
                $sheet->getStyle('A' . $r . ':G' . $r)->getFill()
                    ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
                    ->getStartColor()->setRGB('E0F7FA');
            }
            $row++;
            $row++; // Espacio
            
            // Información del proveedor (Amarillo) - Todo en una sección con fondo amarillo
            $startSupplierRow = $row;
            $sheet->setCellValue('A' . $row, 'Proveedor (Compañía, E-mail y Telefono)');
            $sheet->mergeCells('A' . $row . ':G' . $row);
            $sheet->getStyle('A' . $row)->applyFromArray($yellowStyle);
            $sheet->getRowDimension($row)->setRowHeight(20);
            $row++;
            
            if ($supplier) {
                $supplier_info = [];
                if ($supplier->company_name) $supplier_info[] = $supplier->company_name;
                if ($supplier->contact_name) $supplier_info[] = $supplier->contact_name;
                $sheet->setCellValue('A' . $row, 'Company/Contact:');
                $sheet->setCellValue('B' . $row, implode(' ', $supplier_info));
                $sheet->mergeCells('B' . $row . ':G' . $row);
                $sheet->getStyle('A' . $row)->getFont()->setBold(true);
                $row++;
                
                if ($supplier->email_1) {
                    $sheet->setCellValue('A' . $row, 'Email:');
                    $sheet->setCellValue('B' . $row, $supplier->email_1);
                    $sheet->mergeCells('B' . $row . ':G' . $row);
                    $sheet->getStyle('A' . $row)->getFont()->setBold(true);
                    $row++;
                }
                
                $address_parts = [];
                if ($supplier->address) $address_parts[] = $supplier->address;
                if ($supplier->city) $address_parts[] = $supplier->city;
                if ($supplier->state) $address_parts[] = $supplier->state;
                if ($supplier->zip_code) $address_parts[] = $supplier->zip_code;
                if (!empty($address_parts)) {
                    $sheet->setCellValue('A' . $row, 'Address:');
                    $sheet->setCellValue('B' . $row, implode(', ', $address_parts));
                    $sheet->mergeCells('B' . $row . ':G' . $row);
                    $sheet->getStyle('A' . $row)->getFont()->setBold(true);
                    $row++;
                }
                if ($supplier->toll_free) {
                    $sheet->setCellValue('A' . $row, 'Toll-Free:');
                    $sheet->setCellValue('B' . $row, $supplier->toll_free);
                    $sheet->mergeCells('B' . $row . ':G' . $row);
                    $sheet->getStyle('A' . $row)->getFont()->setBold(true);
                    $row++;
                }
                if ($supplier->phone) {
                    $sheet->setCellValue('A' . $row, 'Phone:');
                    $sheet->setCellValue('B' . $row, $supplier->phone);
                    $sheet->mergeCells('B' . $row . ':G' . $row);
                    $sheet->getStyle('A' . $row)->getFont()->setBold(true);
                    $row++;
                }
                if ($supplier->fax) {
                    $sheet->setCellValue('A' . $row, 'Fax:');
                    $sheet->setCellValue('B' . $row, $supplier->fax);
                    $sheet->mergeCells('B' . $row . ':G' . $row);
                    $sheet->getStyle('A' . $row)->getFont()->setBold(true);
                    $row++;
                }
            } else {
                $sheet->setCellValue('A' . $row, 'Company/Contact:');
                $sheet->setCellValue('B' . $row, 'No asignado');
                $sheet->mergeCells('B' . $row . ':G' . $row);
                $sheet->getStyle('A' . $row)->getFont()->setBold(true);
                $row++;
            }
            $endSupplierRow = $row - 1;
            // Aplicar fondo amarillo a toda la sección
            for ($r = $startSupplierRow; $r <= $endSupplierRow; $r++) {
                $sheet->getStyle('A' . $r . ':G' . $r)->getFill()
                    ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
                    ->getStartColor()->setRGB('FFF59D');
            }
            $row++; // Espacio
            
            // Encabezado de tabla (Cyan para todos excepto "Precio unitario del proveeedor" que es Amarillo)
            $sheet->setCellValue('A' . $row, 'Item');
            $sheet->setCellValue('B' . $row, 'Descripción');
            $sheet->setCellValue('C' . $row, 'No. Parte');
            $sheet->setCellValue('D' . $row, 'T.E.');
            $sheet->setCellValue('E' . $row, 'Qty');
            $sheet->setCellValue('F' . $row, 'Precio unitario del proveeedor');
            $sheet->setCellValue('G' . $row, 'Precio total');
            
            // Aplicar cyan a todos los encabezados excepto F
            $sheet->getStyle('A' . $row . ':E' . $row)->applyFromArray($headerStyle);
            $sheet->getStyle('G' . $row)->applyFromArray($headerStyle);
            // Aplicar amarillo a "Precio unitario del proveeedor"
            $sheet->getStyle('F' . $row)->applyFromArray($yellowHeaderStyle);
            $sheet->getRowDimension($row)->setRowHeight(22);
            $row++;
            
            // Items
            foreach ($items as $item) {
                $unit_cost_supplier = isset($cost_map[$item->id]) ? floatval($cost_map[$item->id]) : 0;
                $line_total_supplier = $unit_cost_supplier * $item->quantity;
                
                $sheet->setCellValue('A' . $row, $item->item_number);
                $sheet->setCellValue('B' . $row, $item->description);
                $sheet->setCellValue('C' . $row, $item->part_number ?: '');
                $sheet->setCellValue('D' . $row, $item->delivery_time ?: 'STOCK');
                $sheet->setCellValue('E' . $row, $item->quantity);
                $sheet->setCellValue('F' . $row, $unit_cost_supplier);
                $sheet->setCellValue('G' . $row, $line_total_supplier);
                
                // Aplicar estilos alternados para mejor legibilidad
                $rowStyle = $borderedStyle;
                if ($row % 2 == 0) {
                    $rowStyle['fill'] = [
                        'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                        'startColor' => ['rgb' => 'FAFAFA']
                    ];
                }
                
                $sheet->getStyle('A' . $row . ':E' . $row)->applyFromArray($rowStyle);
                $sheet->getStyle('A' . $row)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
                $sheet->getStyle('D' . $row)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
                $sheet->getStyle('E' . $row)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
                $sheet->getStyle('F' . $row)->applyFromArray($currencyStyle);
                $sheet->getStyle('G' . $row)->applyFromArray($currencyStyle);
                $sheet->getRowDimension($row)->setRowHeight(20);
                $row++;
            }
            
            $row++; // Espacio
            
            // Totales (Magenta) - Alineados a la derecha como en el PDF
            // Subtotal (alineado a la derecha)
            $sheet->setCellValue('G' . $row, $subtotal_supplier);
            $sheet->getStyle('G' . $row)->applyFromArray(array_merge($currencyStyle, [
                'font' => ['size' => 12]
            ]));
            $row++;
            
            // IVA (Magenta)
            $sheet->setCellValue('A' . $row, 'IVA (si es internacional favor de poner un 0):');
            $sheet->setCellValue('B' . $row, $iva_rate . '.00%');
            $sheet->mergeCells('A' . $row . ':F' . $row);
            $sheet->getStyle('A' . $row)->applyFromArray($magentaStyle);
            $sheet->getStyle('B' . $row)->applyFromArray($magentaStyle);
            $row++;
            
            // Impuestos (Magenta)
            $sheet->setCellValue('A' . $row, 'Impuestos:');
            $sheet->setCellValue('B' . $row, '$ ' . number_format($iva_amount, 2));
            $sheet->mergeCells('A' . $row . ':F' . $row);
            $sheet->getStyle('A' . $row)->applyFromArray($magentaStyle);
            $sheet->getStyle('B' . $row)->applyFromArray($magentaStyle);
            $row++;
            
            // Total final (Magenta, más grande) - Alineado a la derecha
            $sheet->setCellValue('F' . $row, $total_supplier);
            $sheet->setCellValue('G' . $row, $order->order_currency ?: 'MXN');
            $sheet->getStyle('F' . $row)->applyFromArray($magentaTotalStyle);
            $sheet->getStyle('G' . $row)->getFont()->setSize(12)->setBold(true);
            $sheet->getStyle('G' . $row)->getFont()->getColor()->setRGB('C2185B');
            $sheet->getRowDimension($row)->setRowHeight(25);
            $row++;
            $row++; // Espacio
            
            // Fecha de entrega (Amarillo) - Con fondo amarillo
            $delivery_date = '';
            if (isset($order->order_delivery_date) && $order->order_delivery_date) {
                $delivery_date = strtoupper(date('d/m/Y', strtotime($order->order_delivery_date)));
            } else {
                // Fallback: usar delivery_time del primer item si no hay fecha de entrega guardada
                if (!empty($items)) {
                    $first_item = $items[0];
                    if (isset($first_item->delivery_time) && $first_item->delivery_time) {
                        $delivery_date = strtoupper($first_item->delivery_time);
                    }
                }
            }
            
            $startDeliveryRow = $row;
            $sheet->setCellValue('A' . $row, 'Fecha de entrega:');
            $sheet->setCellValue('B' . $row, $delivery_date ?: '');
            $sheet->mergeCells('B' . $row . ':G' . $row);
            $sheet->getStyle('A' . $row)->applyFromArray($yellowStyle);
            $sheet->getStyle('B' . $row)->getFont()->setBold(true)->getColor()->setRGB('C2185B');
            // Aplicar fondo amarillo a toda la fila
            $sheet->getStyle('A' . $row . ':G' . $row)->getFill()
                ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
                ->getStartColor()->setRGB('FFF59D');
            
            // Ajustar altura de filas específicas con texto largo
            if (isset($a8_row)) {
                $sheet->getRowDimension($a8_row)->setRowHeight(-1); // Auto-ajustar
            }
            if (isset($a9_row)) {
                $sheet->getRowDimension($a9_row)->setRowHeight(-1); // Auto-ajustar
            }
            if (isset($a10_row)) {
                $sheet->getRowDimension($a10_row)->setRowHeight(-1); // Auto-ajustar
            }
            if (isset($e2_row)) {
                $sheet->getRowDimension($e2_row)->setRowHeight(-1); // Auto-ajustar
            }
            if (isset($e3_row)) {
                $sheet->getRowDimension($e3_row)->setRowHeight(-1); // Auto-ajustar
            }
            
            // Calcular anchos óptimos para cada columna basado en el contenido real
            $columns = ['A', 'B', 'C', 'D', 'E', 'F', 'G'];
            $highestRow = $sheet->getHighestRow();
            
            // Límites mínimos y máximos razonables por columna
            // Aumentar ancho mínimo de A y E para texto largo
            $minWidths = [
                'A' => 30, // Aumentado para texto largo
                'B' => 25,
                'C' => 15,
                'D' => 10,
                'E' => 20, // Aumentado para texto largo
                'F' => 28,
                'G' => 18
            ];
            
            $maxWidths = [
                'A' => 50, // Aumentado para texto largo
                'B' => 60,
                'C' => 30,
                'D' => 15,
                'E' => 35, // Aumentado para texto largo
                'F' => 35,
                'G' => 25
            ];
            
            foreach ($columns as $col) {
                $maxWidth = 0;
                
                // Recorrer todas las filas para encontrar el contenido más ancho
                for ($r = 1; $r <= $highestRow; $r++) {
                    $cell = $sheet->getCell($col . $r);
                    $cellValue = $cell->getValue();
                    
                    if ($cellValue !== null && $cellValue !== '') {
                        // Obtener el valor formateado (para números con formato)
                        $calculatedValue = $cell->getCalculatedValue();
                        
                        // Calcular ancho basado en el contenido
                        $textLength = mb_strlen((string)$calculatedValue);
                        
                        // Ajustar según el tipo de contenido
                        if (is_numeric($calculatedValue)) {
                            // Números con formato de moneda pueden ser más largos
                            $calculatedStr = (string)$calculatedValue;
                            if (strpos($calculatedStr, '$') !== false || 
                                strpos($calculatedStr, ',') !== false) {
                                $width = $textLength * 1.2;
                            } else {
                                $width = $textLength * 1.1;
                            }
                        } else {
                            // Texto: ajustar según longitud
                            if ($textLength > 50) {
                                $width = $textLength * 1.15; // Textos largos
                            } else {
                                $width = $textLength * 1.3; // Textos normales
                            }
                        }
                        
                        // Agregar padding adicional
                        $width += 2;
                        
                        if ($width > $maxWidth) {
                            $maxWidth = $width;
                        }
                    }
                }
                
                $finalWidth = $maxWidth;
                if (isset($minWidths[$col]) && $finalWidth < $minWidths[$col]) {
                    $finalWidth = $minWidths[$col];
                }
                if (isset($maxWidths[$col]) && $finalWidth > $maxWidths[$col]) {
                    $finalWidth = $maxWidths[$col];
                }
                
                $sheet->getColumnDimension($col)->setWidth($finalWidth);
            }
            
            // Configurar impresión para que quepa en una sola hoja
            $sheet->getPageSetup()->setOrientation(\PhpOffice\PhpSpreadsheet\Worksheet\PageSetup::ORIENTATION_PORTRAIT);
            $sheet->getPageSetup()->setPaperSize(\PhpOffice\PhpSpreadsheet\Worksheet\PageSetup::PAPERSIZE_A4);
            $sheet->getPageSetup()->setFitToWidth(1);
            $sheet->getPageSetup()->setFitToHeight(0);
            
            // Configurar márgenes
            $sheet->getPageMargins()->setTop(0.75);
            $sheet->getPageMargins()->setRight(0.75);
            $sheet->getPageMargins()->setBottom(0.75);
            $sheet->getPageMargins()->setLeft(0.75);
            $sheet->getPageMargins()->setHeader(0.5);
            $sheet->getPageMargins()->setFooter(0.5);
            
            // Establecer área de impresión (opcional, se ajusta automáticamente)
            // $sheet->getPageSetup()->setPrintArea('A1:G' . $highestRow);
            
            // Configurar encabezado y pie de página
            $sheet->getHeaderFooter()->setOddHeader('&C&B&16' . $order->order_number);
            $sheet->getHeaderFooter()->setOddFooter('&C&P de &N');
            
            // Configurar vista de impresión
            $sheet->getSheetView()->setView(\PhpOffice\PhpSpreadsheet\Worksheet\SheetView::SHEETVIEW_NORMAL);
            
            // Configurar headers para descarga
            $filename = 'solicitud_' . $order->order_number . '_' . date('Y-m-d_H-i-s') . '.xls';
            header('Content-Type: application/vnd.ms-excel');
            header('Content-Disposition: attachment; filename="' . $filename . '"');
            header('Cache-Control: no-cache, no-store, must-revalidate');
            header('Pragma: no-cache');
            header('Expires: 0');
            
            // Escribir archivo en formato Excel5 (.xls)
            $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xls($spreadsheet);
            $writer->save('php://output');
            exit;
            
        } catch (Exception $e) {
            $this->session->set_flashdata('error', 'Error al generar el archivo Excel: ' . $e->getMessage());
            redirect('orders/view/' . $id);
        }
    }

    public function pdf($id) {
        // Obtener la solicitud de compra (cotización aprobada)
        $order = $this->Quotation_model->get_quotation_by_id($id);
        
        if (!$order || empty($order->order_number)) {
            $this->session->set_flashdata('error', 'Solicitud de compra no encontrada');
            redirect('orders');
        }
        
        // Obtener items de la solicitud
        $items = $this->Quotation_model->get_quotation_items($id);
        
        // Obtener costos de proveedor por item
        $this->load->model('Order_supplier_item_model');
        $supplier_costs = $this->Order_supplier_item_model->get_by_quotation_id($id);
        
        // Crear un mapa de costos por item
        $cost_map = [];
        foreach ($supplier_costs as $supplier_cost) {
            $cost_map[$supplier_cost->quotation_item_id] = $supplier_cost->supplier_cost;
        }
        
        // Obtener información del proveedor general si existe
        $supplier = null;
        if ($order->order_supplier_id) {
            $supplier = $this->Supplier_model->get_supplier_by_id($order->order_supplier_id);
        }
        
        // Obtener información del usuario creador (asesor)
        $this->load->model('User_model');
        $asesor = $this->User_model->get_user_by_id($order->created_by);
        $asesor_name = $asesor ? $asesor->username : '';
        
        // Calcular totales
        $subtotal_supplier = 0;
        foreach ($items as $item) {
            $unit_cost = isset($cost_map[$item->id]) ? floatval($cost_map[$item->id]) : 0;
            $subtotal_supplier += ($unit_cost * $item->quantity);
        }
        
        // Si es internacional, IVA es 0
        $iva_rate = 0;
        $iva_amount = 0;
        if ($order->order_type == 'national' && isset($order->order_apply_iva) && $order->order_apply_iva == 1) {
            $iva_rate = 16;
            $iva_amount = ($subtotal_supplier * $iva_rate) / 100;
        }
        $total_supplier = $subtotal_supplier + $iva_amount;
        
        // Preparar datos para la vista
        $data = [
            'order' => $order,
            'items' => $items,
            'supplier' => $supplier,
            'asesor_name' => $asesor_name,
            'cost_map' => $cost_map,
            'subtotal_supplier' => $subtotal_supplier,
            'iva_rate' => $iva_rate,
            'iva_amount' => $iva_amount,
            'total_supplier' => $total_supplier,
            'page_title' => 'Solicitud de Compra PDF - ' . $order->order_number
        ];
        
        // Cargar la vista del PDF
        $this->load->view('orders/pdf_template', $data);
    }
}

