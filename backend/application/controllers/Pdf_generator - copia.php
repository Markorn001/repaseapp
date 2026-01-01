<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pdf_generator extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->helper(['url', 'form']);
        $this->load->library(['form_validation', 'session']);
        $this->load->model(['Quotation_model', 'Client_model', 'User_model']);
        
        // Verificar si está logueado
        if (!$this->session->userdata('logged_in')) {
            redirect('login');
        }
    }

    /**
     * Generar PDF de cotización
     */
    public function quotation($quotation_id) {
        // Obtener datos de la cotización
        $quotation = $this->Quotation_model->get_quotation_by_id($quotation_id);
        
        if (!$quotation) {
            show_404();
        }
        
        // Obtener items de la cotización
        $items = $this->Quotation_model->get_quotation_items($quotation_id);
        
        // Obtener datos del cliente
        $client = $this->Client_model->get_client_by_id($quotation->client_id);
        
        // Validar que el cliente existe
        if (!$client) {
            show_404();
        }
        
        // Asegurar que created_by_name esté definido
        if (!isset($quotation->created_by_name) || empty($quotation->created_by_name)) {
            $quotation->created_by_name = 'Usuario no disponible';
        }
        
        // Obtener datos del asesor (usuario que creó la cotización)
        $advisor = $this->User_model->get_user_by_id($quotation->created_by);
        if (!$advisor) {
            $advisor = (object) [
                'full_name' => 'Asesor no disponible',
                'phone' => '',
                'email' => ''
            ];
        }
        
        // Preparar datos para la vista
        $data = [
            'quotation' => $quotation,
            'client' => $client,
            'items' => $items,
            'advisor' => $advisor,
            'page_title' => 'Cotización PDF - ' . $quotation->quotation_number
        ];
        
        // Cargar la vista del PDF
        $this->load->view('pdf/quotation_template', $data);
    }

    /**
     * Generar PDF de cotización con datos de ejemplo (para testing)
     * Factura de prueba con 20 items de construcción
     */
    public function test() {
        // Generar 20 items de construcción realistas
        $items = [];
        $subtotal = 0;
        
        $construction_items = [
            ['desc' => 'Excavadora Caterpillar 320D', 'part' => 'CAT-320D-001', 'qty' => 1, 'price' => 25000.00, 'time' => '4 semanas'],
            ['desc' => 'Bulldozer Komatsu D65PX-18', 'part' => 'KOM-D65-001', 'qty' => 1, 'price' => 18000.00, 'time' => '6 semanas'],
            ['desc' => 'Grúa Torre Liebherr 132 EC-H', 'part' => 'LIE-132EC-001', 'qty' => 1, 'price' => 35000.00, 'time' => '8 semanas'],
            ['desc' => 'Camión Volteo Mercedes Arocs', 'part' => 'MER-AROCS-001', 'qty' => 2, 'price' => 12000.00, 'time' => '3 semanas'],
            ['desc' => 'Cargador Frontal JCB 457', 'part' => 'JCB-457-001', 'qty' => 1, 'price' => 15000.00, 'time' => '5 semanas'],
            ['desc' => 'Martillo Hidráulico Atlas Copco', 'part' => 'ATL-MH-001', 'qty' => 2, 'price' => 8000.00, 'time' => '2 semanas'],
            ['desc' => 'Vibrador de Concreto Wacker', 'part' => 'WAC-VC-001', 'qty' => 3, 'price' => 1200.00, 'time' => '1 semana'],
            ['desc' => 'Bomba de Concreto Putzmeister', 'part' => 'PUT-BC-001', 'qty' => 1, 'price' => 22000.00, 'time' => '6 semanas'],
            ['desc' => 'Generador Diésel Cummins 150KW', 'part' => 'CUM-GEN-001', 'qty' => 2, 'price' => 18000.00, 'time' => '4 semanas'],
            ['desc' => 'Soldadora Lincoln Electric', 'part' => 'LIN-SOLD-001', 'qty' => 4, 'price' => 2500.00, 'time' => '2 semanas'],
            ['desc' => 'Compresor de Aire Ingersoll Rand', 'part' => 'ING-CA-001', 'qty' => 2, 'price' => 3500.00, 'time' => '3 semanas'],
            ['desc' => 'Cortadora de Concreto Husqvarna', 'part' => 'HUS-CC-001', 'qty' => 1, 'price' => 4500.00, 'time' => '2 semanas'],
            ['desc' => 'Taladro Perforador Hilti TE 3000', 'part' => 'HIL-TE3000-001', 'qty' => 2, 'price' => 2800.00, 'time' => '1 semana'],
            ['desc' => 'Nivel Láser Leica Rugby 640', 'part' => 'LEI-R640-001', 'qty' => 3, 'price' => 1800.00, 'time' => '1 semana'],
            ['desc' => 'Andamio Modular Layher', 'part' => 'LAY-AND-001', 'qty' => 50, 'price' => 45.00, 'time' => '2 semanas'],
            ['desc' => 'Cimbra Metálica Doka', 'part' => 'DOK-CIM-001', 'qty' => 100, 'price' => 25.00, 'time' => '3 semanas'],
            ['desc' => 'Varilla de Acero #3 (12m)', 'part' => 'VAR-3-12M', 'qty' => 200, 'price' => 15.50, 'time' => '1 semana'],
            ['desc' => 'Cemento Portland CEMEX', 'part' => 'CEM-PORT-001', 'qty' => 100, 'price' => 8.50, 'time' => '1 semana'],
            ['desc' => 'Arena de Río (m³)', 'part' => 'ARE-RIO-001', 'qty' => 50, 'price' => 120.00, 'time' => '1 semana'],
            ['desc' => 'Grava 3/4" (m³)', 'part' => 'GRA-34-001', 'qty' => 30, 'price' => 95.00, 'time' => '1 semana']
        ];
        
        foreach ($construction_items as $index => $item) {
            $item_total = $item['qty'] * $item['price'];
            $subtotal += $item_total;
            
            $items[] = (object) [
                'item_number' => $index + 1,
                'description' => $item['desc'],
                'part_number' => $item['part'],
                'quantity' => $item['qty'],
                'unit_price' => $item['price'],
                'subtotal' => $item_total,
                'delivery_time' => $item['time']
            ];
        }
        
        $tax_rate = 16.00;
        $tax_amount = ($subtotal * $tax_rate) / 100;
        $total = $subtotal + $tax_amount;
        
        // Datos de ejemplo
        $data = [
            'quotation' => (object) [
                'id' => 999,
                'quotation_number' => 'G-0001',
                'quotation_date' => date('Y-m-d'),
                'validity_days' => 15,
                'currency' => 'MXN',
                'payment_terms' => '30 dias',
                'delivery_location' => 'OBRA: CONJUNTO HABITACIONAL LAS FLORES',
                'brand' => 'Caterpillar, Komatsu, Liebherr',
                'tax_rate' => $tax_rate,
                'subtotal' => $subtotal,
                'tax_amount' => $tax_amount,
                'total' => $total,
                'notes' => 'Cotización para equipos y materiales de construcción para el proyecto de conjunto habitacional. Todos los equipos incluyen garantía de 1 año. Los materiales están sujetos a disponibilidad en almacén.',
                'status' => 'draft',
                'created_at' => date('Y-m-d H:i:s'),
                'created_by_name' => 'Gonzalo Pérez'
            ],
            'client' => (object) [
                'id' => 1,
                'nombre' => 'Ing. Carlos Mendoza',
                'empresa' => 'CONSTRUCTORA DEL PACÍFICO S.A. DE C.V.',
                'contacto' => 'Ing. Carlos Mendoza',
                'email' => 'carlos.mendoza@constructora.com',
                'telefono' => '(777) 234-5678'
            ],
            'advisor' => (object) [
                'full_name' => 'Gonzalo Pérez',
                'phone' => '+52 777 123-4567',
                'email' => 'gonzalo@repase.mx'
            ],
            'items' => $items,
            'page_title' => 'Cotización PDF - G-0001'
        ];
        
        // Cargar la vista del PDF
        $this->load->view('pdf/quotation_template', $data);
    }
}
