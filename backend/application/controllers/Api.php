<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Api extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Supplier_model');
        $this->load->model('Brand_model');
        $this->load->model('Client_model');
        $this->load->model('Quotation_model');
        $this->load->model('User_model');
        $this->load->library('session');
        
        // CORS Headers - Allow specific origin when using credentials
        $origin = isset($_SERVER['HTTP_ORIGIN']) ? $_SERVER['HTTP_ORIGIN'] : '';
        $allowed_origins = ['http://localhost:5173', 'http://localhost:3000', 'http://localhost:5174'];
        
        if (in_array($origin, $allowed_origins)) {
            header('Access-Control-Allow-Origin: ' . $origin);
            header('Access-Control-Allow-Credentials: true');
        }
        
        header("Access-Control-Allow-Headers: X-API-KEY, Origin, X-Requested-With, Content-Type, Accept, Access-Control-Request-Method");
        header("Access-Control-Allow-Methods: GET, POST, OPTIONS, PUT, DELETE");
        
        if ($this->input->method() === 'options') {
            exit;
        }
    }

    public function create_supplier() {
        // Get JSON input
        $json = file_get_contents('php://input');
        $data = json_decode($json, true);

        if (!$data) {
            $this->output
                ->set_status_header(400)
                ->set_content_type('application/json')
                ->set_output(json_encode(['error' => 'Invalid JSON']));
            return;
        }

        // Validate (Manual validation since Form_validation library works best with $_POST)
        $errors = [];
        if (empty($data['company_name'])) $errors[] = 'El nombre de la empresa es requerido';
        if (empty($data['country'])) $errors[] = 'El país es requerido';

        if (!empty($errors)) {
            $this->output
                ->set_status_header(400)
                ->set_content_type('application/json')
                ->set_output(json_encode(['success' => false, 'errors' => $errors]));
            return;
        }

        // Prepare data for model
        // Join brands array to string if it exists
        $brands_string = '';
        if (isset($data['brands']) && is_array($data['brands'])) {
            $brands_string = implode(', ', $data['brands']);
        }

        $supplier_data = [
            'company_name' => $data['company_name'] ?? '',
            'contact_name' => $data['contact_name'] ?? '',
            'email_1' => $data['email_1'] ?? '',
            'email_2' => $data['email_2'] ?? '',
            'email_3' => $data['email_3'] ?? '',
            'phone' => $data['phone'] ?? '',
            'city' => $data['city'] ?? '',
            'state' => $data['state'] ?? '',
            'country' => $data['country'] ?? '',
            'website' => $data['website'] ?? '',
            'rfc' => $data['rfc'] ?? '',
            'brands' => $brands_string,
            'notes' => $data['notes'] ?? '',
            'created_by' => 1 // Default to admin/1 since we don't have session in API yet
        ];

        if ($this->Supplier_model->create_supplier($supplier_data)) {
            $this->output
                ->set_content_type('application/json')
                ->set_output(json_encode(['success' => true, 'message' => 'Proveedor creado exitosamente']));
        } else {
            $this->output
                ->set_status_header(500)
                ->set_content_type('application/json')
                ->set_output(json_encode(['success' => false, 'message' => 'Error al crear el proveedor en la base de datos']));
        }
    }
    
    public function get_suppliers() {
        $suppliers = $this->Supplier_model->get_all_suppliers();
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($suppliers));
    }

    public function get_supplier($id) {
        $supplier = $this->Supplier_model->get_supplier_by_id($id);
        
        if ($supplier) {
            $this->output
                ->set_content_type('application/json')
                ->set_output(json_encode($supplier));
        } else {
            $this->output
                ->set_status_header(404)
                ->set_content_type('application/json')
                ->set_output(json_encode(['error' => 'Proveedor no encontrado']));
        }
    }

    public function update_supplier($id) {
        // Get JSON input
        $json = file_get_contents('php://input');
        $data = json_decode($json, true);

        if (!$data) {
            $this->output
                ->set_status_header(400)
                ->set_content_type('application/json')
                ->set_output(json_encode(['error' => 'Invalid JSON']));
            return;
        }

        // Validate
        $errors = [];
        if (empty($data['company_name'])) $errors[] = 'El nombre de la empresa es requerido';
        if (empty($data['country'])) $errors[] = 'El país es requerido';

        if (!empty($errors)) {
            $this->output
                ->set_status_header(400)
                ->set_content_type('application/json')
                ->set_output(json_encode(['success' => false, 'errors' => $errors]));
            return;
        }

        // Prepare data
        $brands_string = '';
        if (isset($data['brands']) && is_array($data['brands'])) {
            $brands_string = implode(', ', $data['brands']);
        }

        $supplier_data = [
            'company_name' => $data['company_name'] ?? '',
            'contact_name' => $data['contact_name'] ?? '',
            'email_1' => $data['email_1'] ?? '',
            'email_2' => $data['email_2'] ?? '',
            'email_3' => $data['email_3'] ?? '',
            'phone' => $data['phone'] ?? '',
            'city' => $data['city'] ?? '',
            'state' => $data['state'] ?? '',
            'country' => $data['country'] ?? '',
            'website' => $data['website'] ?? '',
            'rfc' => $data['rfc'] ?? '',
            'brands' => $brands_string,
            'notes' => $data['notes'] ?? ''
        ];

        if ($this->Supplier_model->update_supplier($id, $supplier_data)) {
            $this->output
                ->set_content_type('application/json')
                ->set_output(json_encode(['success' => true, 'message' => 'Proveedor actualizado exitosamente']));
        } else {
            $this->output
                ->set_status_header(500)
                ->set_content_type('application/json')
                ->set_output(json_encode(['success' => false, 'message' => 'Error al actualizar el proveedor']));
        }
    }

    public function delete_supplier($id) {
        if ($this->Supplier_model->delete_supplier($id)) {
            $this->output
                ->set_content_type('application/json')
                ->set_output(json_encode(['success' => true, 'message' => 'Proveedor eliminado exitosamente']));
        } else {
            $this->output
                ->set_status_header(500)
                ->set_content_type('application/json')
                ->set_output(json_encode(['success' => false, 'message' => 'Error al eliminar el proveedor']));
        }
    }

    // --- BRANDS ROUTES ---

    public function get_brands() {
        $brands = $this->Brand_model->get_all_brands();
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($brands));
    }

    public function get_brand($id) {
        $brand = $this->Brand_model->get_brand_by_id($id);
        
        if ($brand) {
            $this->output
                ->set_content_type('application/json')
                ->set_output(json_encode($brand));
        } else {
            $this->output
                ->set_status_header(404)
                ->set_content_type('application/json')
                ->set_output(json_encode(['error' => 'Marca no encontrada']));
        }
    }

    public function create_brand() {
        $json = file_get_contents('php://input');
        $data = json_decode($json, true);

        if (!$data) {
            $this->output
                ->set_status_header(400)
                ->set_content_type('application/json')
                ->set_output(json_encode(['error' => 'Invalid JSON']));
            return;
        }

        if (empty($data['name'])) {
            $this->output
                ->set_status_header(400)
                ->set_content_type('application/json')
                ->set_output(json_encode(['success' => false, 'message' => 'El nombre es requerido']));
            return;
        }

        if ($this->Brand_model->name_exists($data['name'])) {
            $this->output
                ->set_status_header(400)
                ->set_content_type('application/json')
                ->set_output(json_encode(['success' => false, 'message' => 'La marca ya existe']));
            return;
        }

        $brand_data = [
            'name' => $data['name'],
            'description' => $data['description'] ?? '',
        ];

        if ($this->Brand_model->create_brand($brand_data)) {
            $this->output
                ->set_content_type('application/json')
                ->set_output(json_encode(['success' => true, 'message' => 'Marca creada']));
        } else {
            $this->output
                ->set_status_header(500)
                ->set_content_type('application/json')
                ->set_output(json_encode(['success' => false, 'message' => 'Error al crear']));
        }
    }

    public function update_brand($id) {
        $json = file_get_contents('php://input');
        $data = json_decode($json, true);

        if (!$data) {
            $this->output
                ->set_status_header(400)
                ->set_content_type('application/json')
                ->set_output(json_encode(['error' => 'Invalid JSON']));
            return;
        }

        if (empty($data['name'])) {
            $this->output
                ->set_status_header(400)
                ->set_content_type('application/json')
                ->set_output(json_encode(['success' => false, 'message' => 'El nombre es requerido']));
            return;
        }

         if ($this->Brand_model->name_exists($data['name'], $id)) {
            $this->output
                ->set_status_header(400)
                ->set_content_type('application/json')
                ->set_output(json_encode(['success' => false, 'message' => 'La marca ya existe']));
            return;
        }

        $brand_data = [
            'name' => $data['name'],
            'description' => $data['description'] ?? '',
            'status' => $data['status'] ?? 'active'
        ];

        if ($this->Brand_model->update_brand($id, $brand_data)) {
            $this->output
                ->set_content_type('application/json')
                ->set_output(json_encode(['success' => true, 'message' => 'Marca actualizada']));
        } else {
            $this->output
                ->set_status_header(500)
                ->set_content_type('application/json')
                ->set_output(json_encode(['success' => false, 'message' => 'Error al actualizar']));
        }
    }

    public function delete_brand($id) {
        if ($this->Brand_model->delete_brand($id)) {
            $this->output
                ->set_content_type('application/json')
                ->set_output(json_encode(['success' => true, 'message' => 'Marca eliminada']));
        } else {
            $this->output
                ->set_status_header(500)
                ->set_content_type('application/json')
                ->set_output(json_encode(['success' => false, 'message' => 'Error al eliminar']));
        }
    }

    // --- CLIENTS ROUTES ---

    public function get_clients() {
        $clients = $this->Client_model->get_all_clients();
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($clients));
    }

    public function get_client($id) {
        $client = $this->Client_model->get_client_by_id($id);
        
        if ($client) {
            $this->output
                ->set_content_type('application/json')
                ->set_output(json_encode($client));
        } else {
            $this->output
                ->set_status_header(404)
                ->set_content_type('application/json')
                ->set_output(json_encode(['error' => 'Cliente no encontrado']));
        }
    }

    public function get_client_credit($id) {
        $credit_info = $this->Client_model->get_credit_info($id);
        
        if ($credit_info !== null) {
            $this->output
                ->set_content_type('application/json')
                ->set_output(json_encode($credit_info));
        } else {
            $this->output
                ->set_status_header(404)
                ->set_content_type('application/json')
                ->set_output(json_encode(['error' => 'Cliente no encontrado']));
        }
    }

    public function create_client() {
        $json = file_get_contents('php://input');
        $data = json_decode($json, true);

        if (!$data) {
            $this->output
                ->set_status_header(400)
                ->set_content_type('application/json')
                ->set_output(json_encode(['error' => 'Invalid JSON']));
            return;
        }

        if (empty($data['nombre'])) {
            $this->output
                ->set_status_header(400)
                ->set_content_type('application/json')
                ->set_output(json_encode(['success' => false, 'message' => 'El nombre es requerido']));
            return;
        }

        $client_data = [
            'nombre' => $data['nombre'],
            'empresa' => $data['empresa'] ?? '',
            'contacto' => $data['contacto'] ?? '',
            'email' => $data['email'] ?? '',
            'origen' => $data['origen'] ?? 'Web',
            'observaciones' => $data['observaciones'] ?? '',
            'shipping_address_1' => $data['shipping_address_1'] ?? '',
            'shipping_address_2' => $data['shipping_address_2'] ?? '',
            'preferred_shipping_address' => $data['preferred_shipping_address'] ?? 1,
            'credit_authorized' => isset($data['credit_authorized']) ? $data['credit_authorized'] : 0,
            'credit_amount' => isset($data['credit_amount']) ? $data['credit_amount'] : 0.00
        ];
        
        // Use assigned_vendedor if present, otherwise default to 1
        $client_data['user_id'] = isset($data['assigned_vendedor']) && !empty($data['assigned_vendedor']) ? $data['assigned_vendedor'] : 1;


        if ($this->Client_model->create_client($client_data)) {
            $this->output
                ->set_content_type('application/json')
                ->set_output(json_encode(['success' => true, 'message' => 'Cliente creado']));
        } else {
            $this->output
                ->set_status_header(500)
                ->set_content_type('application/json')
                ->set_output(json_encode(['success' => false, 'message' => 'Error al crear']));
        }
    }

    public function update_client($id) {
        $json = file_get_contents('php://input');
        $data = json_decode($json, true);

        if (!$data) {
            $this->output
                ->set_status_header(400)
                ->set_content_type('application/json')
                ->set_output(json_encode(['error' => 'Invalid JSON']));
            return;
        }

        if (empty($data['nombre'])) {
            $this->output
                ->set_status_header(400)
                ->set_content_type('application/json')
                ->set_output(json_encode(['success' => false, 'message' => 'El nombre es requerido']));
            return;
        }

        $client_data = [
            'nombre' => $data['nombre'],
            'empresa' => $data['empresa'] ?? '',
            'contacto' => $data['contacto'] ?? '',
            'email' => $data['email'] ?? '',
            'origen' => $data['origen'] ?? 'Web',
            'observaciones' => $data['observaciones'] ?? '',
            'shipping_address_1' => $data['shipping_address_1'] ?? '',
            'shipping_address_2' => $data['shipping_address_2'] ?? '',
            'preferred_shipping_address' => $data['preferred_shipping_address'] ?? 1,
            'status' => $data['status'] ?? 'active',
            'credit_authorized' => isset($data['credit_authorized']) ? $data['credit_authorized'] : 0,
            'credit_amount' => isset($data['credit_amount']) ? $data['credit_amount'] : 0.00
        ];
        
        if (isset($data['assigned_vendedor']) && !empty($data['assigned_vendedor'])) {
            $client_data['user_id'] = $data['assigned_vendedor'];
        }

        if ($this->Client_model->update_client($id, $client_data)) {
            $this->output
                ->set_content_type('application/json')
                ->set_output(json_encode(['success' => true, 'message' => 'Cliente actualizado']));
        } else {
            $this->output
                ->set_status_header(500)
                ->set_content_type('application/json')
                ->set_output(json_encode(['success' => false, 'message' => 'Error al actualizar']));
        }
    }

    public function delete_client($id) {
        if ($this->Client_model->delete_client($id)) {
            $this->output
                ->set_content_type('application/json')
                ->set_output(json_encode(['success' => true, 'message' => 'Cliente eliminado']));
        } else {
            $this->output
                ->set_status_header(500)
                ->set_content_type('application/json')
                ->set_output(json_encode(['success' => false, 'message' => 'Error al eliminar']));
        }
    }

    // --- QUOTATION ROUTES ---

    public function get_quotations() {
        $quotations = $this->Quotation_model->get_all_quotations();
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($quotations));
    }

    public function get_quotation($id) {
        $quotation = $this->Quotation_model->get_quotation_by_id($id);
        
        if ($quotation) {
            // Also fetch items
            $items = $this->Quotation_model->get_quotation_items($id);
            $quotation->items = $items;
            
            // Fetch images
            $images = $this->Quotation_model->get_quotation_images($id);
            $quotation->images = $images;
            
            $this->output
                ->set_content_type('application/json')
                ->set_output(json_encode($quotation));
        } else {
            $this->output
                ->set_status_header(404)
                ->set_content_type('application/json')
                ->set_output(json_encode(['error' => 'Cotización no encontrada']));
        }
    }

    public function create_quotation() {
        $json = file_get_contents('php://input');
        $data = json_decode($json, true);

        if (!$data) {
            $this->output
                ->set_status_header(400)
                ->set_content_type('application/json')
                ->set_output(json_encode(['error' => 'Invalid JSON']));
            return;
        }

        // Basic validation
        if (empty($data['client_id'])) {
             $this->output
                ->set_status_header(400)
                ->set_content_type('application/json')
                ->set_output(json_encode(['success' => false, 'message' => 'El cliente es requerido']));
            return;
        }

        // Prepare data for model
        $quotation_data = [
            'client_id' => $data['client_id'],
            'client_name' => $data['client_name'] ?? '',
            'client_company' => $data['client_company'] ?? '',
            'client_email' => $data['client_email'] ?? '',
            'client_contact' => $data['client_contact'] ?? '',
            'currency' => $data['currency'] ?? 'MXN',
            'exchange_rate' => $data['exchange_rate'] ?? 1.00,
            'quotation_date' => $data['quotation_date'] ?? date('Y-m-d'),
            'valid_until' => $data['valid_until'] ?? date('Y-m-d', strtotime('+15 days')),
            'validity_days' => $data['validity_days'] ?? 15,
            'payment_terms' => $data['payment_terms'] ?? 'credito',
            'delivery_location' => $data['delivery_location'] ?? 'SUS INSTALACIONES',
            'brand' => $data['brand'] ?? '',
            'notes' => $data['notes'] ?? '',
            'status' => 'draft',
            'created_by' => isset($data['user_id']) ? $data['user_id'] : 1, // Default user
            'items' => $data['items'] ?? [],
            'tax_rate' => $data['tax_rate'] ?? 0.16,
            'discount_rate' => $data['discount_rate'] ?? 0
        ];

        // If items JSON string needs decoding (sometimes happens with form-data)
        if (isset($quotation_data['items']) && is_string($quotation_data['items'])) {
            $quotation_data['items'] = json_decode($quotation_data['items'], true);
        }

        $id = $this->Quotation_model->create_quotation($quotation_data);

        if ($id) {
            $this->output
                ->set_content_type('application/json')
                ->set_output(json_encode(['success' => true, 'message' => 'Cotización creada', 'id' => $id]));
        } else {
             $this->output
                ->set_status_header(500)
                ->set_content_type('application/json')
                ->set_output(json_encode(['success' => false, 'message' => 'Error al crear la cotización']));
        }
    }

    public function update_quotation($id) {
        $json = file_get_contents('php://input');
        $data = json_decode($json, true);
        
        if (!$data) {
             $this->output
                ->set_status_header(400)
                ->set_content_type('application/json')
                ->set_output(json_encode(['error' => 'Invalid JSON']));
            return;
        }

        $quotation_data = [
            'currency' => $data['currency'] ?? 'MXN',
            'exchange_rate' => $data['exchange_rate'] ?? 1.00,
            'quotation_date' => $data['quotation_date'] ?? date('Y-m-d'),
            'valid_until' => $data['valid_until'] ?? date('Y-m-d', strtotime('+30 days')),
            'validity_days' => $data['validity_days'] ?? 15,
            'payment_terms' => $data['payment_terms'] ?? 'credito',
            'delivery_location' => $data['delivery_location'] ?? 'SUS INSTALACIONES',
            'brand' => $data['brand'] ?? '',
            'notes' => $data['notes'] ?? '',
            'status' => $data['status'] ?? 'draft',
            'items' => $data['items'] ?? [],
            'tax_rate' => $data['tax_rate'] ?? 0.16,
            'discount_rate' => $data['discount_rate'] ?? 0
        ];
        
        // Also allow updating client info if needed
        if (isset($data['client_id'])) $quotation_data['client_id'] = $data['client_id'];
        if (isset($data['client_name'])) $quotation_data['client_name'] = $data['client_name'];
        if (isset($data['client_company'])) $quotation_data['client_company'] = $data['client_company'];

        if ($this->Quotation_model->update_quotation($id, $quotation_data)) {
            $this->output
                ->set_content_type('application/json')
                ->set_output(json_encode(['success' => true, 'message' => 'Cotización actualizada']));
        } else {
             $this->output
                ->set_status_header(500)
                ->set_content_type('application/json')
                ->set_output(json_encode(['success' => false, 'message' => 'Error al actualizar']));
        }
    }

    public function delete_quotation($id) {
        if ($this->Quotation_model->delete_quotation($id)) {
            $this->output
                ->set_content_type('application/json')
                ->set_output(json_encode(['success' => true, 'message' => 'Cotización eliminada']));
        } else {
             $this->output
                ->set_status_header(500)
                ->set_content_type('application/json')
                ->set_output(json_encode(['success' => false, 'message' => 'Error al eliminar']));
        }
    }

    public function upload_quotation_image() {
        $quotation_id = $this->input->post('quotation_id');
        
        if (!is_dir('./uploads/cotizaciones/')) {
            mkdir('./uploads/cotizaciones/', 0777, true);
        }

        $config['upload_path']   = './uploads/cotizaciones/';
        $config['allowed_types'] = 'gif|jpg|png|jpeg';
        $config['max_size']      = 5120; // 5MB
        $config['encrypt_name']  = TRUE;

        $this->load->library('upload', $config);

        if (!$this->upload->do_upload('image')) {
             $this->output
                ->set_status_header(400)
                ->set_content_type('application/json')
                ->set_output(json_encode(['success' => false, 'message' => $this->upload->display_errors('', '')]));
        } else {
            $upload_data = $this->upload->data();
            
            if ($quotation_id) {
                $db_data = [
                    'quotation_id' => $quotation_id,
                    'image_name' => $upload_data['orig_name'],
                    'image_path' => 'uploads/cotizaciones/' . $upload_data['file_name'],
                    'image_size' => $upload_data['file_size'],
                    'image_type' => $upload_data['file_type'],
                    'upload_date' => date('Y-m-d H:i:s')
                ];
                $id = $this->Quotation_model->add_image($db_data);
                $db_data['id'] = $id;

                $this->output
                    ->set_content_type('application/json')
                    ->set_output(json_encode(['success' => true, 'message' => 'Imagen subida', 'image' => $db_data]));
            } else {
                 $this->output
                    ->set_content_type('application/json')
                    ->set_output(json_encode(['success' => true, 'message' => 'Imagen subida', 'path' => 'uploads/cotizaciones/' . $upload_data['file_name']]));
            }
        }
    }

    public function delete_quotation_image($id) {
         $image = $this->Quotation_model->get_image($id);
         if ($image) {
             if (file_exists('./' . $image->image_path)) {
                 unlink('./' . $image->image_path);
             }
             $this->Quotation_model->delete_image($id);
             $this->output
                ->set_content_type('application/json')
                ->set_output(json_encode(['success' => true, 'message' => 'Imagen eliminada']));
         } else {
             $this->output->set_status_header(404)->set_output(json_encode(['error' => 'Imagen no encontrada']));
         }
    }

    public function update_status($id) {
        $json = file_get_contents('php://input');
        $data = json_decode($json, true);
        $status = $data['status'] ?? null;
        
        // Si se está aprobando, obtener tipo de orden y prefijo
        $order_type = null;
        $order_prefix = null;
        if ($status === 'approved') {
            $order_type = $data['order_type'] ?? null;
            $order_prefix = $data['order_prefix'] ?? null;
            
            if (!$order_type || !$order_prefix) {
                $this->output
                    ->set_status_header(400)
                    ->set_content_type('application/json')
                    ->set_output(json_encode(['success' => false, 'message' => 'Debe seleccionar el tipo de orden']));
                return;
            }
        }
        
        // Cambiar el estado y generar número de orden si es aprobada
        $result = $this->Quotation_model->change_quotation_status($id, $status, $order_type, $order_prefix);
        
        if ($result && (is_array($result) ? $result['success'] : $result)) {
            $message = 'Estatus actualizado';
            $response = ['success' => true];
            
            // Si se aprobó y se generó número de orden, agregarlo al mensaje
            if ($status === 'approved' && $order_type && $order_prefix) {
                if (is_array($result) && isset($result['order_number'])) {
                    $order_number = $result['order_number'];
                    $inventory_count = $result['inventory_created'] ?? 0;
                    
                    $message = "Orden creada: {$order_number}";
                    if ($inventory_count > 0) {
                        $message .= " - {$inventory_count} items enviados a inventario";
                    }
                    
                    $response['order_number'] = $order_number;
                    $response['inventory_created'] = $inventory_count;
                } else {
                    $updated_quotation = $this->Quotation_model->get_quotation_by_id($id);
                    if ($updated_quotation && !empty($updated_quotation->order_number)) {
                        $message .= ' - Número de Orden: ' . $updated_quotation->order_number;
                        $response['order_number'] = $updated_quotation->order_number;
                    }
                }
            }
            
            $response['message'] = $message;
            
            $this->output
                ->set_content_type('application/json')
                ->set_output(json_encode($response));
        } else {
             $this->output
                ->set_status_header(500)
                ->set_content_type('application/json')
                ->set_output(json_encode(['success' => false, 'message' => 'Error al actualizar estatus']));
        }
    }

    // --- USERS API ---

    public function get_users() {
        $users = $this->User_model->get_all_users();
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($users));
    }

    public function get_user($id) {
        $user = $this->User_model->get_user_by_id($id);
        if ($user) {
            $this->output
                ->set_content_type('application/json')
                ->set_output(json_encode($user));
        } else {
            $this->output->set_status_header(404)->set_output(json_encode(['error' => 'Usuario no encontrado']));
        }
    }

    public function create_user() {
        $json = file_get_contents('php://input');
        $data = json_decode($json, true);

        if (!$data || empty($data['username']) || empty($data['password'])) {
             $this->output
                ->set_status_header(400)
                ->set_content_type('application/json')
                ->set_output(json_encode(['error' => 'Datos incompletos']));
             return;
        }

        if ($this->User_model->username_exists($data['username'])) {
             $this->output
                ->set_status_header(409)
                ->set_content_type('application/json')
                ->set_output(json_encode(['error' => 'El nombre de usuario ya existe']));
             return;
        }

        if ($this->User_model->create_user($data)) {
            $this->output
                ->set_content_type('application/json')
                ->set_output(json_encode(['success' => true]));
        } else {
            $this->output
                ->set_status_header(500)
                ->set_content_type('application/json')
                ->set_output(json_encode(['error' => 'Error al crear usuario']));
        }
    }

    public function update_user($id) {
        $json = file_get_contents('php://input');
        $data = json_decode($json, true);

        if ($this->User_model->update_user($id, $data)) {
            $this->output
                ->set_content_type('application/json')
                ->set_output(json_encode(['success' => true]));
        } else {
             $this->output
                ->set_status_header(500)
                ->set_content_type('application/json')
                ->set_output(json_encode(['error' => 'Error al actualizar usuario']));
        }
    }

    public function delete_user($id) {
        if ($this->User_model->delete_user($id)) {
            $this->output
                ->set_content_type('application/json')
                ->set_output(json_encode(['success' => true]));
        } else {
             $this->output
                ->set_status_header(500)
                ->set_content_type('application/json')
                ->set_output(json_encode(['error' => 'Error al eliminar usuario']));
        }
    }

    public function login() {
        $json = file_get_contents('php://input');
        $data = json_decode($json, true);

        if (!$data || empty($data['username']) || empty($data['password'])) {
            $this->output
                ->set_status_header(400)
                ->set_content_type('application/json')
                ->set_output(json_encode(['success' => false, 'error' => 'Datos incompletos']));
            return;
        }

        // Verificar credenciales
        $user = $this->User_model->verify_login($data['username'], $data['password']);

        if ($user) {
            // Crear sesión
            $session_data = [
                'user_id' => $user->id,
                'username' => $user->username,
                'full_name' => $user->full_name,
                'role' => $user->role,
                'logged_in' => true
            ];
            $this->session->set_userdata($session_data);

            // Retornar éxito con datos del usuario (sin password)
            unset($user->password);
            $this->output
                ->set_content_type('application/json')
                ->set_output(json_encode([
                    'success' => true,
                    'message' => 'Login exitoso',
                    'user' => $user
                ]));
        } else {
            $this->output
                ->set_status_header(401)
                ->set_content_type('application/json')
                ->set_output(json_encode([
                    'success' => false,
                    'error' => 'Credenciales incorrectas'
                ]));
        }
    }

    public function logout() {
        // Destruir sesión
        $this->session->sess_destroy();
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode(['success' => true, 'message' => 'Sesión cerrada exitosamente']));
    }

    // --- ORDERS API ---

    public function get_orders() {
        // Obtener parámetros de filtro
        $search = $this->input->get('search');
        $order_type = $this->input->get('order_type');
        $date_from = $this->input->get('date_from');
        $date_to = $this->input->get('date_to');
        
        // Obtener información del usuario actual
        $user_id = $this->session->userdata('user_id');
        $user_role = $this->session->userdata('role');
        
        // Obtener órdenes (cotizaciones aprobadas con order_number)
        $orders = $this->Quotation_model->get_orders_with_filters(
            $search, $order_type, $date_from, $date_to, 1, 999999,
            $user_id, $user_role, null,
            null, null, null, null, null, null, null
        );
        
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($orders));
    }

    public function get_order($id) {
        // Obtener la orden (cotización aprobada)
        $order = $this->Quotation_model->get_quotation_by_id($id);
        
        if (!$order || empty($order->order_number)) {
            $this->output
                ->set_status_header(404)
                ->set_content_type('application/json')
                ->set_output(json_encode(['error' => 'Orden no encontrada']));
            return;
        }
        
        // Obtener items de la orden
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
            $this->load->model('Supplier_model');
            $supplier = $this->Supplier_model->get_supplier_by_id($order->order_supplier_id);
            if ($supplier) {
                $order->supplier_name = $supplier->company_name;
                $order->supplier_contact = $supplier->contact_name;
                $order->supplier_email = $supplier->email_1;
                $order->supplier_phone = $supplier->phone;
                $order->supplier_country = $supplier->country;
            }
        }
        
        $order->items = $items;
        
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($order));
    }

    public function update_order($id) {
        $json = file_get_contents('php://input');
        $data = json_decode($json, true);
        
        // Obtener la orden (cotización aprobada)
        $order = $this->Quotation_model->get_quotation_by_id($id);
        
        if (!$order || empty($order->order_number)) {
            $this->output
                ->set_status_header(404)
                ->set_content_type('application/json')
                ->set_output(json_encode(['success' => false, 'message' => 'Orden no encontrada']));
            return;
        }
        
        // Validar que vengan items
        $items_data = $data['items'] ?? null;
        if (empty($items_data) || !is_array($items_data)) {
            $this->output
                ->set_status_header(400)
                ->set_content_type('application/json')
                ->set_output(json_encode(['success' => false, 'message' => 'Debe proporcionar información de los items']));
            return;
        }
        
        // Actualizar información general de la orden
        $order_data = [
            'order_supplier_id' => $data['supplier_id'] ?? null,
            'order_currency' => $data['currency'] ?? 'MXN',
            'order_apply_iva' => isset($data['apply_iva']) && $data['apply_iva'] ? 1 : 0,
            'order_delivery_date' => $data['delivery_date'] ?? null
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
        
        
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode(['success' => true, 'message' => 'Orden actualizada correctamente']));
    }

    public function download_order_excel($id) {
        // Este método redirige al método excel del controlador Orders
        // pero sin verificar sesión ya que el API ya maneja su propia autenticación
        
        // Verificar que la orden existe
        $order = $this->Quotation_model->get_quotation_by_id($id);
        
        if (!$order || empty($order->order_number)) {
            $this->output
                ->set_status_header(404)
                ->set_content_type('application/json')
                ->set_output(json_encode(['error' => 'Orden no encontrada']));
            return;
        }
        
        // Redirigir directamente al método excel del controlador Orders
        // Necesitamos incluir el archivo y llamar al método
        require_once APPPATH . 'controllers/Orders.php';
        $orders_controller = new Orders(true); // true = skip session check
        $orders_controller->excel($id);
    }

    // ==================== INVENTORY ENDPOINTS ====================

    /**
     * Obtener todo el inventario con filtros
     */
    public function get_inventory() {
        $this->load->model('Inventory_model');
        
        $filters = [
            'status' => $this->input->get('status'),
            'search' => $this->input->get('search'),
            'date_from' => $this->input->get('date_from'),
            'date_to' => $this->input->get('date_to')
        ];
        
        $inventory = $this->Inventory_model->get_all_inventory($filters);
        
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($inventory));
    }

    /**
     * Obtener item de inventario por ID
     */
    public function get_inventory_item($id) {
        $this->load->model('Inventory_model');
        
        $item = $this->Inventory_model->get_inventory_by_id($id);
        
        if ($item) {
            $this->output
                ->set_content_type('application/json')
                ->set_output(json_encode($item));
        } else {
            $this->output
                ->set_status_header(404)
                ->set_content_type('application/json')
                ->set_output(json_encode(['error' => 'Item no encontrado']));
        }
    }

    /**
     * Obtener inventario por número de orden
     */
    public function get_inventory_by_order($order_number) {
        $this->load->model('Inventory_model');
        
        $items = $this->Inventory_model->get_inventory_by_order($order_number);
        
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($items));
    }

    /**
     * Actualizar item de inventario
     */
    public function update_inventory_item($id) {
        $this->load->model('Inventory_model');
        
        $data = json_decode($this->input->raw_input_stream, true);
        
        if ($this->Inventory_model->update_inventory($id, $data)) {
            $this->output
                ->set_content_type('application/json')
                ->set_output(json_encode(['success' => true, 'message' => 'Item actualizado correctamente']));
        } else {
            $this->output
                ->set_status_header(500)
                ->set_content_type('application/json')
                ->set_output(json_encode(['success' => false, 'message' => 'Error al actualizar item']));
        }
    }

    /**
     * Actualizar estado de items por orden
     */
    public function update_inventory_status() {
        $this->load->model('Inventory_model');
        
        $data = json_decode($this->input->raw_input_stream, true);
        $order_number = $data['order_number'] ?? null;
        $status = $data['status'] ?? null;
        
        if (!$order_number || !$status) {
            $this->output
                ->set_status_header(400)
                ->set_content_type('application/json')
                ->set_output(json_encode(['success' => false, 'message' => 'Faltan parámetros requeridos']));
            return;
        }
        
        if ($this->Inventory_model->update_status_by_order($order_number, $status)) {
            $this->output
                ->set_content_type('application/json')
                ->set_output(json_encode(['success' => true, 'message' => 'Estado actualizado correctamente']));
        } else {
            $this->output
                ->set_status_header(500)
                ->set_content_type('application/json')
                ->set_output(json_encode(['success' => false, 'message' => 'Error al actualizar estado']));
        }
    }

    /**
     * Eliminar item de inventario
     */
    public function delete_inventory_item($id) {
        $this->load->model('Inventory_model');
        
        if ($this->Inventory_model->delete_inventory($id)) {
            $this->output
                ->set_content_type('application/json')
                ->set_output(json_encode(['success' => true, 'message' => 'Item eliminado correctamente']));
        } else {
            $this->output
                ->set_status_header(500)
                ->set_content_type('application/json')
                ->set_output(json_encode(['success' => false, 'message' => 'Error al eliminar item']));
        }
    }

    /**
     * Obtener estadísticas de inventario
     */
    public function get_inventory_stats() {
        $this->load->model('Inventory_model');
        
        $stats = $this->Inventory_model->get_inventory_stats();
        
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($stats));
    }

    // ==================== EXIT PASS ENDPOINTS ====================

    /**
     * Crear pase de salida
     */
    public function create_exit_pass() {
        $this->load->model('Exit_pass_model');
        
        $data = json_decode($this->input->raw_input_stream, true);
        
        if (empty($data['client_id']) || empty($data['items'])) {
            $this->output
                ->set_status_header(400)
                ->set_content_type('application/json')
                ->set_output(json_encode(['success' => false, 'message' => 'Faltan datos requeridos']));
            return;
        }
        
        $result = $this->Exit_pass_model->create_exit_pass($data);
        
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($result));
    }

    /**
     * Obtener todos los pases de salida
     */
    public function get_exit_passes() {
        $this->load->model('Exit_pass_model');
        
        $passes = $this->Exit_pass_model->get_all_exit_passes();
        
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($passes));
    }

    /**
     * Obtener pase de salida por ID con sus items
     */
    public function get_exit_pass($id) {
        $this->load->model('Exit_pass_model');
        
        $pass = $this->Exit_pass_model->get_exit_pass_by_id($id);
        
        if ($pass) {
            $pass->items = $this->Exit_pass_model->get_exit_pass_items($id);
            
            $this->output
                ->set_content_type('application/json')
                ->set_output(json_encode($pass));
        } else {
            $this->output
                ->set_status_header(404)
                ->set_content_type('application/json')
                ->set_output(json_encode(['error' => 'Pase de salida no encontrado']));
        }
    }

    /**
     * Actualizar estado del pase de salida
     */
    public function update_exit_pass_status($id) {
        $this->load->model('Exit_pass_model');
        
        $data = json_decode($this->input->raw_input_stream, true);
        $status = $data['status'] ?? null;
        
        if (!$status) {
            $this->output
                ->set_status_header(400)
                ->set_content_type('application/json')
                ->set_output(json_encode(['success' => false, 'message' => 'Estado requerido']));
            return;
        }
        
        if ($this->Exit_pass_model->update_status($id, $status)) {
            $this->output
                ->set_content_type('application/json')
                ->set_output(json_encode(['success' => true, 'message' => 'Estado actualizado']));
        } else {
            $this->output
                ->set_status_header(500)
                ->set_content_type('application/json')
                ->set_output(json_encode(['success' => false, 'message' => 'Error al actualizar']));
        }
    }

    /**
     * Eliminar pase de salida
     */
    public function delete_exit_pass($id) {
        $this->load->model('Exit_pass_model');
        
        if ($this->Exit_pass_model->delete_exit_pass($id)) {
            $this->output
                ->set_content_type('application/json')
                ->set_output(json_encode(['success' => true, 'message' => 'Pase eliminado']));
        } else {
            $this->output
                ->set_status_header(500)
                ->set_content_type('application/json')
                ->set_output(json_encode(['success' => false, 'message' => 'Error al eliminar']));
        }
    }

    /**
     * Obtener resumen de inventario por cliente para pases de salida
     */
    public function get_clients_inventory_summary() {
        $this->load->model('Inventory_model');
        
        // Obtener todos los clientes con inventario
        $query = $this->db->query("
            SELECT 
                c.id as client_id,
                c.nombre as client_name,
                c.empresa as client_company,
                c.shipping_address_1,
                c.shipping_address_2,
                COUNT(DISTINCT i.order_number) as total_orders,
                COUNT(i.id) as total_items,
                SUM(i.quantity) as total_pieces,
                SUM(CASE WHEN i.status = 'in_stock' THEN 1 ELSE 0 END) as available_items,
                SUM(CASE WHEN i.status = 'in_stock' THEN i.quantity ELSE 0 END) as available_pieces,
                SUM(CASE WHEN i.status = 'sold' THEN 1 ELSE 0 END) as delivered_items,
                SUM(CASE WHEN i.status = 'sold' THEN i.quantity ELSE 0 END) as delivered_pieces
            FROM clients c
            INNER JOIN inventory i ON i.client_id = c.id
            GROUP BY c.id, c.nombre, c.empresa, c.shipping_address_1, c.shipping_address_2
            ORDER BY c.nombre ASC
        ");
        
        $summary = $query->result();
        
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($summary));
    }
    /**
     * Reseteo del sistema (Zona de Peligro)
     * Limpia Inventario, Cotizaciones/Pedidos y Pases de Salida
     */
    public function reset_system() {
        // Verificar método
        if ($this->input->server('REQUEST_METHOD') !== 'POST') {
            $this->output->set_status_header(405);
            echo json_encode(['success' => false, 'message' => 'Method Not Allowed']);
            return;
        }

        // Verificar la palabra clave de seguridad
        $data = json_decode(file_get_contents('php://input'), true);
        if (!isset($data['confirmation']) || $data['confirmation'] !== 'reset') {
            echo json_encode(['success' => false, 'message' => 'Palabra de confirmación incorrecta']);
            return;
        }

        // Iniciar transacción
        $this->db->trans_start();

        // DESACTIVAR VERIFICACIÓN DE CLAVES FORÁNEAS
        $this->db->query('SET FOREIGN_KEY_CHECKS = 0');

        // 1. Limpiar Pases de Salida
        $this->db->empty_table('exit_pass_items'); 
        $this->db->empty_table('exit_passes');
        $this->db->query("ALTER TABLE exit_pass_items AUTO_INCREMENT = 1");
        $this->db->query("ALTER TABLE exit_passes AUTO_INCREMENT = 1");

        // 2. Limpiar Inventario
        $this->db->empty_table('inventory');
        $this->db->query("ALTER TABLE inventory AUTO_INCREMENT = 1");

        // 3. Limpiar Cotizaciones/Pedidos y sus Imágenes
        $this->db->empty_table('quotation_items');
        // Intentar limpiar imágenes si la tabla existe
        if ($this->db->table_exists('quotation_images')) {
            $this->db->empty_table('quotation_images');
            $this->db->query("ALTER TABLE quotation_images AUTO_INCREMENT = 1");
        }
        $this->db->empty_table('quotations');
        
        $this->db->query("ALTER TABLE quotation_items AUTO_INCREMENT = 1");
        $this->db->query("ALTER TABLE quotations AUTO_INCREMENT = 1");

        // 4. Resetear contadores de cotizaciones de TODOS los usuarios
        $this->db->update('users', ['quotation_counter' => 0]);

        // REACTIVAR VERIFICACIÓN DE CLAVES FORÁNEAS
        $this->db->query('SET FOREIGN_KEY_CHECKS = 1');

        $this->db->trans_complete();

        if ($this->db->trans_status() === FALSE) {
            // Si falla, forzar reactivación por seguridad
            $this->db->query('SET FOREIGN_KEY_CHECKS = 1');
            echo json_encode(['success' => false, 'message' => 'Error al resetear el sistema (DB Error)']);
        } else {
            echo json_encode(['success' => true, 'message' => 'Sistema reseteado exitosamente']);
        }
    }

}

