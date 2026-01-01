<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pdf_generator extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->helper(['url', 'form']);
        $this->load->library(['form_validation', 'session']);
        $this->load->model(['Quotation_model', 'Client_model', 'User_model', 'Quotation_image_model']);
        
        // Verificar si está logueado
        // if (!$this->session->userdata('logged_in')) {
        //     redirect('login');
        // }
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
        
        // Obtener imágenes de la cotización
        $images = $this->Quotation_image_model->get_images_by_quotation($quotation_id);
        
        // Preparar datos para la vista
        $data = [
            'quotation' => $quotation,
            'client' => $client,
            'items' => $items,
            'advisor' => $advisor,
            'images' => $images,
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
            ['desc' => 'Excavadora Caterpillar 320D', 'part' => 'CAT-320D-001', 'qty' => 1, 'price' => 25000.00, 'time' => '4 semanas'],
            ['desc' => 'Excavadora Caterpillar 320D', 'part' => 'CAT-320D-001', 'qty' => 1, 'price' => 25000.00, 'time' => '4 semanas'],
            ['desc' => 'Excavadora Caterpillar 320D', 'part' => 'CAT-320D-001', 'qty' => 1, 'price' => 25000.00, 'time' => '4 semanas'],
            ['desc' => 'Excavadora Caterpillar 320D', 'part' => 'CAT-320D-001', 'qty' => 1, 'price' => 25000.00, 'time' => '4 semanas'],
            ['desc' => 'Excavadora Caterpillar 320D', 'part' => 'CAT-320D-001', 'qty' => 1, 'price' => 25000.00, 'time' => '4 semanas'],
            ['desc' => 'Excavadora Caterpillar 320D', 'part' => 'CAT-320D-001', 'qty' => 1, 'price' => 25000.00, 'time' => '4 semanas'],
            ['desc' => 'Excavadora Caterpillar 320D', 'part' => 'CAT-320D-001', 'qty' => 1, 'price' => 25000.00, 'time' => '4 semanas'],
            ['desc' => 'Excavadora Caterpillar 320D', 'part' => 'CAT-320D-001', 'qty' => 1, 'price' => 25000.00, 'time' => '4 semanas'],
            ['desc' => 'Excavadora Caterpillar 320D', 'part' => 'CAT-320D-001', 'qty' => 1, 'price' => 25000.00, 'time' => '4 semanas'],
            ['desc' => 'Excavadora Caterpillar 320D', 'part' => 'CAT-320D-001', 'qty' => 1, 'price' => 25000.00, 'time' => '4 semanas'],
            ['desc' => 'Excavadora Caterpillar 320D', 'part' => 'CAT-320D-001', 'qty' => 1, 'price' => 25000.00, 'time' => '4 semanas'],
            ['desc' => 'Excavadora Caterpillar 320D', 'part' => 'CAT-320D-001', 'qty' => 1, 'price' => 25000.00, 'time' => '4 semanas'],
            ['desc' => 'Excavadora Caterpillar 320D', 'part' => 'CAT-320D-001', 'qty' => 1, 'price' => 25000.00, 'time' => '4 semanas'],
            ['desc' => 'Excavadora Caterpillar 320D', 'part' => 'CAT-320D-001', 'qty' => 1, 'price' => 25000.00, 'time' => '4 semanas'],
            ['desc' => 'Excavadora Caterpillar 320D', 'part' => 'CAT-320D-001', 'qty' => 1, 'price' => 25000.00, 'time' => '4 semanas'],
            ['desc' => 'Excavadora Caterpillar 320D', 'part' => 'CAT-320D-001', 'qty' => 1, 'price' => 25000.00, 'time' => '4 semanas'],
            
            
          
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
