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
        $allowed_origins = [
            'http://localhost:5173', 
            'http://localhost:3000', 
            'http://localhost:5174',
            'https://repase.mx'
        ];
        
        if (in_array($origin, $allowed_origins) || (!empty($origin) && preg_match('/^https?:\/\/([a-z0-9-]+\.)*repase\.mx$/i', $origin))) {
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
        // Verificar rol
        $user_role = $this->session->userdata('role');
        if ($user_role === 'vendedor') {
            $this->output
                ->set_status_header(403)
                ->set_content_type('application/json')
                ->set_output(json_encode(['error' => 'No tienes permisos para eliminar proveedores']));
            return;
        }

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
        $user_id = $this->session->userdata('user_id');
        $user_role = $this->session->userdata('role');

        // Vendedor: solo las compañías que tiene asignadas
        if ($user_role === 'vendedor') {
            $clients = $this->Client_model->get_clients_by_user($user_id);
        } else {
            $clients = $this->Client_model->get_all_clients();
        }

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($clients));
    }

    /** Ficha completa: datos de la compañía, contactos, vendedores y permisos del usuario. */
    public function get_client($id) {
        $user_id = $this->session->userdata('user_id');
        $user_role = $this->session->userdata('role');

        if (!$this->Client_model->can_view($id, $user_id, $user_role)) {
            return $this->_json_out(['error' => 'Cliente no encontrado o sin permisos'], 404);
        }
        $client = $this->Client_model->get_client_by_id($id);
        if (!$client) {
            return $this->_json_out(['error' => 'Cliente no encontrado o sin permisos'], 404);
        }

        // La contraseña del portal nunca viaja en la ficha; se pide aparte
        $client->has_portal_password = !empty($client->portal_password);
        unset($client->portal_password);

        $client->contacts = $this->Client_model->get_contacts($id);
        $client->vendedores = $this->Client_model->get_vendedores($id);
        $client->can_edit = $this->Client_model->can_edit($id, $user_id, $user_role);

        $this->_json_out($client);
    }

    public function get_client_credit($id) {
        $credit_info = $this->Client_model->get_credit_info($id);

        if ($credit_info !== null) {
            $this->_json_out($credit_info);
        } else {
            $this->_json_out(['error' => 'Cliente no encontrado'], 404);
        }
    }

    /** Campos de la compañía que acepta create/update. */
    private function _client_fields($data, $user_role) {
        $fields = [
            'empresa' => trim($data['empresa'] ?? ''),
            'rfc' => $data['rfc'] ?? '',
            'tipo_cliente' => $data['tipo_cliente'] ?? null,
            'metodo_cotizacion' => (($data['metodo_cotizacion'] ?? '') === 'portal') ? 'portal' : 'email',
            'portal_nombre' => $data['portal_nombre'] ?? null,
            'portal_url' => $data['portal_url'] ?? null,
            'portal_usuario' => $data['portal_usuario'] ?? null,
            'origen' => $data['origen'] ?? 'whats app',
            'observaciones' => $data['observaciones'] ?? '',
            'indicaciones' => $data['indicaciones'] ?? '',
            'metodo_facturacion' => $data['metodo_facturacion'] ?? null,
            'shipping_address_1' => $data['shipping_address_1'] ?? '',
            'shipping_address_2' => $data['shipping_address_2'] ?? '',
            'preferred_shipping_address' => $data['preferred_shipping_address'] ?? 1,
        ];
        if (!empty($data['portal_password'])) {
            $fields['portal_password'] = $this->_encrypt_secret($data['portal_password']);
        } elseif (!empty($data['portal_password_clear'])) {
            $fields['portal_password'] = null;
        }
        // Crédito y flete son autorizaciones: solo el administrador las cambia
        if ($user_role === 'admin') {
            $fields['credit_authorized'] = !empty($data['credit_authorized']) ? 1 : 0;
            $fields['credit_amount'] = isset($data['credit_amount']) && $data['credit_amount'] !== '' ? $data['credit_amount'] : 0.00;
            $fields['flete_autorizado'] = !empty($data['flete_autorizado']) ? 1 : 0;
        }
        return $fields;
    }

    public function create_client() {
        $data = json_decode(file_get_contents('php://input'), true);
        if (!$data) {
            return $this->_json_out(['error' => 'Invalid JSON'], 400);
        }

        $nombre = trim($data['nombre'] ?? '');
        if ($nombre === '' || trim($data['empresa'] ?? '') === '') {
            return $this->_json_out(['success' => false, 'message' => 'La empresa y el nombre del contacto principal son requeridos'], 400);
        }

        // Evitar duplicados: si el correo ya existe, el contacto se agrega a la compañía existente
        if (!empty($data['email'])) {
            $dup = $this->db->select('c.empresa')->from('client_contacts cc')->join('clients c', 'c.id = cc.client_id')
                ->where('cc.email', $data['email'])->limit(1)->get()->row();
            if ($dup || $this->Client_model->email_exists($data['email'])) {
                $where = $dup ? " en la compañía {$dup->empresa}" : '';
                return $this->_json_out(['success' => false, 'message' => "El email ya está registrado{$where}. Agrégalo como contacto de esa compañía."], 400);
            }
        }

        $user_id = $this->session->userdata('user_id');
        $user_role = $this->session->userdata('role');

        $client_data = $this->_client_fields($data, $user_role);
        $client_data['nombre'] = $nombre;
        $client_data['contacto'] = $data['contacto'] ?? '';
        $client_data['email'] = $data['email'] ?? '';

        // Vendedores: el vendedor se asigna a sí mismo; admin/supervisor eligen
        if ($user_role === 'vendedor') {
            $vendedores = [$user_id];
        } else {
            $vendedores = !empty($data['vendedores']) && is_array($data['vendedores']) ? $data['vendedores'] : [];
            if (empty($vendedores) && !empty($data['assigned_vendedor'])) $vendedores = [$data['assigned_vendedor']];
            if (empty($vendedores)) $vendedores = [$user_id];
        }
        $client_data['user_id'] = (int) $vendedores[0];

        $client_id = $this->Client_model->create_client($client_data);
        if (!$client_id) {
            return $this->_json_out(['success' => false, 'message' => 'Error al crear'], 500);
        }
        $this->Client_model->set_vendedores($client_id, $vendedores);
        $this->Client_model->save_contact($client_id, [
            'nombre' => $nombre,
            'area' => $data['area'] ?? null,
            'telefono' => $data['contacto'] ?? null,
            'email' => $data['email'] ?? null,
            'is_primary' => 1,
        ]);

        $this->_json_out(['success' => true, 'message' => 'Cliente creado', 'id' => $client_id]);
    }

    public function update_client($id) {
        $data = json_decode(file_get_contents('php://input'), true);
        if (!$data) {
            return $this->_json_out(['error' => 'Invalid JSON'], 400);
        }

        $user_id = $this->session->userdata('user_id');
        $user_role = $this->session->userdata('role');

        if (!$this->Client_model->can_edit($id, $user_id, $user_role)) {
            return $this->_json_out(['success' => false, 'message' => 'Solo el vendedor asignado o un administrador pueden editar este cliente'], 403);
        }
        if (trim($data['empresa'] ?? '') === '') {
            return $this->_json_out(['success' => false, 'message' => 'La empresa es requerida'], 400);
        }

        $client_data = $this->_client_fields($data, $user_role);
        $client_data['status'] = $data['status'] ?? 'active';

        if (!$this->Client_model->update_client($id, $client_data)) {
            return $this->_json_out(['success' => false, 'message' => 'Error al actualizar'], 500);
        }
        // Solo el administrador reasigna vendedores
        if ($user_role === 'admin' && !empty($data['vendedores']) && is_array($data['vendedores'])) {
            $this->Client_model->set_vendedores($id, $data['vendedores']);
        }
        $this->_json_out(['success' => true, 'message' => 'Cliente actualizado']);
    }

    public function delete_client($id) {
        $user_role = $this->session->userdata('role');

        // Los vendedores no pueden eliminar clientes
        if ($user_role === 'vendedor') {
            return $this->_json_out(['error' => 'No tienes permisos para eliminar clientes'], 403);
        }

        if ($this->Client_model->delete_client($id)) {
            $this->_json_out(['success' => true, 'message' => 'Cliente eliminado']);
        } else {
            $this->_json_out(['success' => false, 'message' => 'Error al eliminar o sin permisos'], 500);
        }
    }

    /** Responde 403 y corta si el usuario no puede editar la ficha. */
    private function _require_client_edit($client_id) {
        if (!$this->Client_model->can_edit($client_id, $this->session->userdata('user_id'), $this->session->userdata('role'))) {
            $this->_json_out(['success' => false, 'message' => 'Solo el vendedor asignado o un administrador pueden modificar este cliente'], 403);
            $this->output->_display();
            exit;
        }
    }

    /** Responde 404 y corta si el usuario no puede ver la ficha. */
    private function _require_client_view($client_id) {
        if (!$this->Client_model->can_view($client_id, $this->session->userdata('user_id'), $this->session->userdata('role'))) {
            $this->_json_out(['error' => 'Cliente no encontrado o sin permisos'], 404);
            $this->output->_display();
            exit;
        }
    }

    /** Contraseña del portal del cliente: solo vendedores asignados y administrador. */
    public function get_client_portal_password($id) {
        $this->_require_client_edit($id);
        $client = $this->Client_model->get_client_by_id($id);
        $this->_json_out(['success' => true, 'password' => $client && $client->portal_password ? $this->_decrypt_secret($client->portal_password) : '']);
    }

    // ---- Contactos ----

    public function save_client_contact($client_id) {
        $this->_require_client_edit($client_id);
        $data = json_decode(file_get_contents('php://input'), true);
        if (!$data || trim($data['nombre'] ?? '') === '') {
            return $this->_json_out(['success' => false, 'message' => 'El nombre del contacto es requerido'], 400);
        }
        $data['nombre'] = trim($data['nombre']);
        $contact_id = !empty($data['id']) ? (int) $data['id'] : null;
        $saved = $this->Client_model->save_contact($client_id, $data, $contact_id);
        if (!$saved) {
            return $this->_json_out(['success' => false, 'message' => 'Error al guardar el contacto'], 500);
        }
        $this->_json_out(['success' => true, 'id' => $saved, 'contacts' => $this->Client_model->get_contacts($client_id)]);
    }

    public function delete_client_contact($client_id, $contact_id) {
        $this->_require_client_edit($client_id);
        if (count($this->Client_model->get_contacts($client_id)) <= 1) {
            return $this->_json_out(['success' => false, 'message' => 'La compañía debe tener al menos un contacto'], 400);
        }
        $this->Client_model->delete_contact($client_id, $contact_id);
        $this->_json_out(['success' => true, 'contacts' => $this->Client_model->get_contacts($client_id)]);
    }

    // ---- Equipos ----

    private function _equipment_out($row) {
        $this->load->helper('url');
        $row->foto_url = $row->foto ? rtrim(base_url(), '/') . '/' . $row->foto : null;
        return $row;
    }

    public function get_client_equipment($client_id) {
        $this->_require_client_view($client_id);
        $rows = array_map([$this, '_equipment_out'], $this->Client_model->get_equipment($client_id));
        $this->_json_out($rows);
    }

    /** multipart/form-data: campos del equipo + foto opcional (JPG/PNG, máx. 5 MB). */
    public function save_client_equipment($client_id) {
        $this->_require_client_edit($client_id);
        $id = (int) $this->input->post('id');
        $required = ['tipo_equipo' => 'Tipo de equipo', 'marca' => 'Marca', 'modelo' => 'Modelo', 'numero_serie' => 'Número de serie'];
        $row = [];
        foreach ($required as $key => $label) {
            $row[$key] = trim((string) $this->input->post($key));
            if ($row[$key] === '') {
                return $this->_json_out(['success' => false, 'message' => "{$label} es requerido"], 400);
            }
        }
        $anio = trim((string) $this->input->post('anio'));
        $row['anio'] = $anio === '' ? null : (int) $anio;
        foreach (['capacidad', 'ubicacion', 'notas'] as $key) {
            $row[$key] = trim((string) $this->input->post($key));
        }

        $existing = $id ? $this->Client_model->get_equipment_item($id) : null;
        if ($id && (!$existing || $existing->client_id != $client_id)) {
            return $this->_json_out(['success' => false, 'message' => 'Equipo no encontrado'], 404);
        }

        if (!empty($_FILES['foto']) && $_FILES['foto']['error'] !== UPLOAD_ERR_NO_FILE) {
            if ($_FILES['foto']['error'] !== UPLOAD_ERR_OK) {
                return $this->_json_out(['success' => false, 'message' => 'No se recibió la fotografía'], 400);
            }
            $ext = strtolower(pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION));
            if (!in_array($ext, ['jpg', 'jpeg', 'png'], true)) {
                return $this->_json_out(['success' => false, 'message' => 'La fotografía debe ser JPG o PNG'], 400);
            }
            if ($_FILES['foto']['size'] > 5 * 1024 * 1024) {
                return $this->_json_out(['success' => false, 'message' => 'La fotografía no debe pasar de 5 MB'], 400);
            }
            $dir = FCPATH . 'uploads/equipment/';
            if (!is_dir($dir)) mkdir($dir, 0775, true);
            $fname = 'eq_' . (int) $client_id . '_' . time() . '_' . mt_rand(100, 999) . '.' . $ext;
            if (!move_uploaded_file($_FILES['foto']['tmp_name'], $dir . $fname)) {
                return $this->_json_out(['success' => false, 'message' => 'No se pudo guardar la fotografía'], 500);
            }
            $row['foto'] = 'uploads/equipment/' . $fname;
            if ($existing && $existing->foto && is_file(FCPATH . $existing->foto)) @unlink(FCPATH . $existing->foto);
        }

        if (!$id) $row['created_by'] = $this->session->userdata('user_id');
        $saved = $this->Client_model->save_equipment($client_id, $row, $id ?: null);
        $this->_json_out(['success' => true, 'item' => $this->_equipment_out($this->Client_model->get_equipment_item($saved))]);
    }

    public function delete_client_equipment($client_id, $id) {
        $this->_require_client_edit($client_id);
        $item = $this->Client_model->get_equipment_item($id);
        if (!$item || $item->client_id != $client_id) {
            return $this->_json_out(['success' => false, 'message' => 'Equipo no encontrado'], 404);
        }
        if ($item->foto && is_file(FCPATH . $item->foto)) @unlink(FCPATH . $item->foto);
        $this->Client_model->delete_equipment($client_id, $id);
        $this->_json_out(['success' => true]);
    }

    // ---- Historial ----

    /** Piezas cotizadas, marcas más solicitadas e indicadores del cliente. */
    public function get_client_history($client_id) {
        $this->_require_client_view($client_id);
        $filters = [
            'status' => in_array($this->input->get('status'), ['sent', 'approved'], true) ? $this->input->get('status') : '',
            'search' => trim((string) $this->input->get('search')),
            'brand' => trim((string) $this->input->get('brand')),
            'equipment_id' => (int) $this->input->get('equipment_id'),
        ];
        $brands = $this->Client_model->get_brand_summary($client_id);
        $stats = $this->Client_model->get_history_stats($client_id);
        $this->_json_out([
            'parts' => $this->Client_model->get_quoted_parts($client_id, $filters),
            'brands' => $brands,
            'stats' => [
                'piezas_cotizadas' => (float) $stats->piezas_cotizadas,
                'piezas_aprobadas' => (float) $stats->piezas_aprobadas,
                'marca_top' => !empty($brands) ? $brands[0]->brand : null,
            ],
        ]);
    }

    // ---- Unir clientes duplicados ----

    /** Admin: une el cliente origen dentro del destino (misma compañía registrada dos veces). */
    public function merge_clients() {
        if ($this->session->userdata('role') !== 'admin') {
            return $this->_json_out(['success' => false, 'message' => 'Solo el administrador puede unir clientes'], 403);
        }
        $data = json_decode(file_get_contents('php://input'), true);
        $source = (int) ($data['source_id'] ?? 0);
        $target = (int) ($data['target_id'] ?? 0);
        if (!$source || !$target || $source === $target
            || !$this->Client_model->get_client_by_id($source) || !$this->Client_model->get_client_by_id($target)) {
            return $this->_json_out(['success' => false, 'message' => 'Selecciona dos clientes distintos'], 400);
        }
        if (!$this->Client_model->merge_clients($source, $target)) {
            return $this->_json_out(['success' => false, 'message' => 'Error al unir los clientes'], 500);
        }
        $this->_json_out(['success' => true, 'message' => 'Clientes unidos']);
    }

    // ---- Cifrado de la contraseña del portal ----

    private function _secret_key() {
        return hash('sha256', (string) $this->config->item('portal_secret_key'), true);
    }

    private function _encrypt_secret($plain) {
        $iv = random_bytes(16);
        $cipher = openssl_encrypt($plain, 'aes-256-cbc', $this->_secret_key(), OPENSSL_RAW_DATA, $iv);
        return base64_encode($iv . $cipher);
    }

    private function _decrypt_secret($stored) {
        $raw = base64_decode($stored, true);
        if ($raw === false || strlen($raw) < 17) return '';
        $plain = openssl_decrypt(substr($raw, 16), 'aes-256-cbc', $this->_secret_key(), OPENSSL_RAW_DATA, substr($raw, 0, 16));
        return $plain === false ? '' : $plain;
    }

    // --- QUOTATION ROUTES ---

    public function get_quotations() {
        $user_id = $this->session->userdata('user_id');
        $user_role = $this->session->userdata('role');
        
        $quotations = $this->Quotation_model->get_all_quotations($user_id, $user_role);
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($quotations));
    }

    public function get_quotations_by_part() {
        $user_id = $this->session->userdata('user_id');
        $user_role = $this->session->userdata('role');
        $part_number = $this->input->get('part_number');

        if (empty($part_number)) {
            $this->output
                ->set_content_type('application/json')
                ->set_output(json_encode([]));
            return;
        }

        $quotations = $this->Quotation_model->get_quotations_with_filters(
            '', $part_number, '', '', '', 1, 9999, $user_id, $user_role
        );

        $ids = array_map(function($q) { return (int)$q->id; }, $quotations);

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($ids));
    }

    public function get_quotation($id) {
        // Obtener usuario actual
        $user_id = $this->session->userdata('user_id');
        $user_role = $this->session->userdata('role');

        $quotation = $this->Quotation_model->get_quotation_by_id($id);
        
        if ($quotation) {
            // Regla de negocio:
            // - Rol "vendedor" solo puede ver sus propias cotizaciones
            if ($user_role === 'vendedor' && $user_id && $quotation->created_by != $user_id) {
                $this->output
                    ->set_status_header(403)
                    ->set_content_type('application/json')
                    ->set_output(json_encode(['error' => 'No tienes permiso para ver esta cotización']));
                return;
            }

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
            'show_brand' => (isset($data['show_brand']) && !$data['show_brand']) ? 0 : 1,
            'equipment_data' => $data['equipment_data'] ?? '',
            'equipment_id' => !empty($data['equipment_id']) ? (int) $data['equipment_id'] : null,
            'notes' => $data['notes'] ?? '',
            'status' => 'draft',
            'created_by' => $this->session->userdata('user_id') ?? 1, // Usuario de la sesión actual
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
            'show_brand' => (isset($data['show_brand']) && !$data['show_brand']) ? 0 : 1,
            'equipment_data' => $data['equipment_data'] ?? '',
            'equipment_id' => !empty($data['equipment_id']) ? (int) $data['equipment_id'] : null,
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
        if (isset($data['client_email'])) $quotation_data['client_email'] = $data['client_email'];
        if (isset($data['client_contact'])) $quotation_data['client_contact'] = $data['client_contact'];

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

    public function check_session() {
        // Verificar si hay una sesión activa
        $logged_in = $this->session->userdata('logged_in');
        $user_id = $this->session->userdata('user_id');

        if ($logged_in && $user_id) {
            // Sesión activa, retornar datos del usuario
            $user = [
                'id' => $this->session->userdata('user_id'),
                'username' => $this->session->userdata('username'),
                'full_name' => $this->session->userdata('full_name'),
                'role' => $this->session->userdata('role')
            ];

            $this->output
                ->set_content_type('application/json')
                ->set_output(json_encode([
                    'success' => true,
                    'user' => $user
                ]));
        } else {
            // No hay sesión activa
            $this->output
                ->set_status_header(401)
                ->set_content_type('application/json')
                ->set_output(json_encode([
                    'success' => false,
                    'message' => 'No hay sesión activa'
                ]));
        }
    }

    // --- ORDERS API ---

    public function get_orders() {
        // Obtener parámetros de filtro
        $search = $this->input->get('search');
        $order_type = $this->input->get('order_type');
        $date_from = $this->input->get('date_from');
        $date_to = $this->input->get('date_to');
        // Por defecto solo las activas (pendientes y en proceso); 'all' = todas
        $delivery_status = $this->input->get('delivery_status') ?: 'active';
        if ($delivery_status === 'all') $delivery_status = '';
        
        // Obtener información del usuario actual
        $user_id = $this->session->userdata('user_id');
        $user_role = $this->session->userdata('role');
        
        // Obtener órdenes (cotizaciones aprobadas con order_number)
        $orders = $this->Quotation_model->get_orders_with_filters(
            $search, $order_type, $date_from, $date_to, 1, 999999,
            $user_id, $user_role, null,
            null, null, null, null, null, null, null, $delivery_status
        );
        
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($orders));
    }

    /**
     * Cambia el estatus de entrega de una solicitud de compra, identificada por su número de orden.
     * "Dar salida" = delivered: la solicitud deja de aparecer en la lista activa.
     * POST JSON: { order_number, status: pending|in_process|delivered }
     */
    public function set_order_delivery_status() {
        $data = json_decode(file_get_contents('php://input'), true);
        $order_number = trim((string) ($data['order_number'] ?? ''));
        $status = $data['status'] ?? 'delivered';
        if ($order_number === '' || !in_array($status, ['pending', 'in_process', 'delivered'], true)) {
            return $this->_json_out(['success' => false, 'message' => 'Número de orden o estatus inválido'], 400);
        }

        $user_id = $this->session->userdata('user_id');
        $user_role = $this->session->userdata('role');
        if (!$user_id) {
            return $this->_json_out(['success' => false, 'message' => 'Sin sesión'], 401);
        }

        $this->db->where('order_number', $order_number)->where('status', 'approved');
        if ($user_role === 'vendedor') $this->db->where('created_by', $user_id);
        $order = $this->db->get('quotations')->row();
        if (!$order) {
            return $this->_json_out(['success' => false, 'message' => "No existe la solicitud de compra {$order_number}"], 404);
        }

        $this->db->where('id', $order->id)->update('quotations', [
            'delivery_status' => $status,
            'delivered_at' => $status === 'delivered' ? date('Y-m-d H:i:s') : null,
            'delivered_by' => $status === 'delivered' ? $user_id : null,
        ]);
        $this->_json_out(['success' => true, 'message' => $status === 'delivered' ? "Se dio salida a la orden {$order_number}" : 'Estatus actualizado']);
    }

    public function get_order($id) {
        // Obtener usuario actual
        $user_id = $this->session->userdata('user_id');
        $user_role = $this->session->userdata('role');

        // Obtener la orden (cotización aprobada)
        $order = $this->Quotation_model->get_quotation_by_id($id);
        
        if (!$order || empty($order->order_number)) {
            $this->output
                ->set_status_header(404)
                ->set_content_type('application/json')
                ->set_output(json_encode(['error' => 'Orden no encontrada']));
            return;
        }

        // Regla de negocio:
        // - Rol "vendedor" solo puede ver sus propios pedidos (órdenes creadas por él)
        if ($user_role === 'vendedor' && $user_id && $order->created_by != $user_id) {
            $this->output
                ->set_status_header(403)
                ->set_content_type('application/json')
                ->set_output(json_encode(['error' => 'No tienes permiso para ver esta orden']));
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
        $cost_map[$supplier_cost->quotation_item_id] = [
            'cost' => $supplier_cost->supplier_cost,
            'delivery_time' => isset($supplier_cost->delivery_time) ? $supplier_cost->delivery_time : null
        ];
    }
    
    // Asignar costo de proveedor a cada item
    foreach ($items as $item) {
        if (isset($cost_map[$item->id])) {
            $item->supplier_cost = $cost_map[$item->id]['cost'];
            $item->supplier_delivery_time = $cost_map[$item->id]['delivery_time'];
        } else {
            $item->supplier_cost = null;
            $item->supplier_delivery_time = null;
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
            'order_delivery_date' => $data['delivery_date'] ?? null,
            'sold_to_company' => $data['sold_to_company'] ?? null
        ];
        
        $this->Quotation_model->update_quotation_fields($id, $order_data);
        
        $this->load->model('Order_supplier_item_model');
        
        // Procesar cada item (costo y tiempo de entrega)
        $this->load->model('Inventory_model');
        
        $errors = [];
        
        foreach ($items_data as $item_id => $item_data) {
            // Obtener datos
            // Asegurar que el costo sea un número válido si existe, permitiendo 0
            $supplier_cost = null;
            if (isset($item_data['supplier_cost']) && $item_data['supplier_cost'] !== '' && $item_data['supplier_cost'] !== null) {
                $supplier_cost = floatval($item_data['supplier_cost']);
            }
            
            $delivery_time = isset($item_data['supplier_delivery_time']) ? trim($item_data['supplier_delivery_time']) : null;
            
            $cost_data = [
                'quotation_id' => $id,
                'quotation_item_id' => $item_id,
                'supplier_cost' => $supplier_cost !== null ? $supplier_cost : 0, // Default to 0 if not set but creating/updating
                'delivery_time' => $delivery_time
            ];
            
            // Verificar si ya existe registro para este item en order_supplier_items
            $existing = $this->Order_supplier_item_model->get_by_quotation_item($item_id);
            
            if ($existing) {
                // Actualizar
                if (!$this->Order_supplier_item_model->update($existing->id, $cost_data)) {
                    $errors[] = "Error al actualizar item $item_id";
                }
            } else {
                // Crear nuevo: si hay costo (incluso 0) o tiempo de entrega
                if ($supplier_cost !== null || !empty($delivery_time)) {
                    if (!$this->Order_supplier_item_model->create($cost_data)) {
                        $errors[] = "Error al crear registro para item $item_id";
                    }
                }
            }

            // --- PROPAGACIÓN A INVENTARIO ---
            // Buscar el item original para obtener descripción y no. parte para match en inventario
            $q_item = $this->db->get_where('quotation_items', ['id' => $item_id])->row();
            if ($q_item) {
                $inv_update_data = [
                    'supplier_id' => $data['supplier_id'] ?? null
                ];
                
                if ($supplier_cost !== null) $inv_update_data['supplier_cost'] = $supplier_cost;
                if ($delivery_time !== null) $inv_update_data['delivery_time'] = $delivery_time;

                $this->db->where('quotation_id', $id);
                $this->db->where('item_description', $q_item->description);
                if (!empty($q_item->part_number)) {
                    $this->db->where('part_number', $q_item->part_number);
                }
                $this->db->update('inventory', $inv_update_data);
            }
        }
        
        if (!empty($errors)) {
            $this->output
                ->set_status_header(500)
                ->set_content_type('application/json')
                ->set_output(json_encode(['success' => false, 'message' => 'Errores al guardar items', 'errors' => $errors]));
            return;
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
        
        // Obtener información del usuario actual
        $user_id = $this->session->userdata('user_id');
        $user_role = $this->session->userdata('role');

        $filters = [
            'status' => $this->input->get('status'),
            'search' => $this->input->get('search'),
            'date_from' => $this->input->get('date_from'),
            'date_to' => $this->input->get('date_to')
        ];
        
        $inventory = $this->Inventory_model->get_all_inventory($filters, $user_id, $user_role);
        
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

        // Obtener info de usuario actual
        $user_id = $this->session->userdata('user_id');
        $user_role = $this->session->userdata('role');
        
        $passes = $this->Exit_pass_model->get_all_exit_passes($user_id, $user_role);
        
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($passes));
    }

    /**
     * Obtener pase de salida por ID con sus items
     */
    public function get_exit_pass($id) {
        $this->load->model('Exit_pass_model');

        // Obtener info de usuario actual
        $user_id = $this->session->userdata('user_id');
        $user_role = $this->session->userdata('role');
        
        $pass = $this->Exit_pass_model->get_exit_pass_by_id($id, $user_id, $user_role);
        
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
        $return_reason = $data['return_reason'] ?? null;
        
        if (!$status) {
            $this->output
                ->set_status_header(400)
                ->set_content_type('application/json')
                ->set_output(json_encode(['success' => false, 'message' => 'Estado requerido']));
            return;
        }
        
        try {
            if ($this->Exit_pass_model->update_status($id, $status, $return_reason)) {
                $this->output
                    ->set_content_type('application/json')
                    ->set_output(json_encode(['success' => true, 'message' => 'Estado actualizado']));
            } else {
                throw new Exception('Error al actualizar el estado');
            }
        } catch (Exception $e) {
            $this->output
                ->set_status_header(500) // Or 400 for validation errors, but 500 is ok for now or custom logic
                ->set_content_type('application/json')
                ->set_output(json_encode(['success' => false, 'message' => $e->getMessage()]));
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
        $this->load->model('Client_model');

        // Obtener usuario actual (para rol y nombre de vendedor)
        $user_id = $this->session->userdata('user_id');
        $user_role = $this->session->userdata('role');

        // Filtro adicional por vendedor (para rol vendedor)
        $where_condition = '';
        if ($user_role === 'vendedor' && $user_id) {
            // Solo considerar clientes asignados a este vendedor
            $user_id_int = (int) $user_id;
            $where_condition = " WHERE " . $this->Client_model->assigned_clause('c', $user_id_int) . " ";
        }

        // Obtener todos los clientes con inventario
        $query = $this->db->query("
            SELECT 
                c.id as client_id,
                c.nombre as client_name,
                c.empresa as client_company,
                u.username as vendedor,
                c.shipping_address_1,
                c.shipping_address_2,
                COUNT(DISTINCT i.order_number) as total_orders,
                COUNT(i.id) as total_items,
                SUM(i.quantity) as total_pieces,
                
                -- Piezas entregadas: suma de quantity_sent de pases delivered usando subconsulta
                COALESCE((
                    SELECT SUM(epi.quantity_sent)
                    FROM exit_pass_items epi
                    INNER JOIN exit_passes ep ON ep.id = epi.exit_pass_id
                    INNER JOIN inventory i2 ON i2.id = epi.inventory_id
                    WHERE i2.client_id = c.id AND ep.status = 'delivered'
                ), 0) as delivered_pieces,
                
                -- Items completamente entregados: donde quantity <= suma de entregas
                SUM(CASE 
                    WHEN i.quantity <= COALESCE((
                        SELECT SUM(epi2.quantity_sent) 
                        FROM exit_pass_items epi2 
                        INNER JOIN exit_passes ep2 ON ep2.id = epi2.exit_pass_id 
                        WHERE epi2.inventory_id = i.id AND ep2.status = 'delivered'
                    ), 0) 
                    THEN 1 ELSE 0 
                END) as delivered_items,
                
                -- Piezas enviadas (en cualquier pase excepto cancelled y returned): todas las piezas que están en pases
                COALESCE((
                    SELECT SUM(epi.quantity_sent)
                    FROM exit_pass_items epi
                    INNER JOIN exit_passes ep ON ep.id = epi.exit_pass_id
                    INNER JOIN inventory i2 ON i2.id = epi.inventory_id
                    WHERE i2.client_id = c.id AND ep.status NOT IN ('cancelled', 'returned')
                ), 0) as sent_pieces,
                
                -- Piezas disponibles: total - todas las enviadas (no solo entregadas)
                SUM(i.quantity) - COALESCE((
                    SELECT SUM(epi.quantity_sent)
                    FROM exit_pass_items epi
                    INNER JOIN exit_passes ep ON ep.id = epi.exit_pass_id
                    INNER JOIN inventory i2 ON i2.id = epi.inventory_id
                    WHERE i2.client_id = c.id AND ep.status NOT IN ('cancelled', 'returned')
                ), 0) as available_pieces,
                
                -- Items con piezas disponibles: donde quantity > suma de piezas enviadas
                SUM(CASE 
                    WHEN i.quantity > COALESCE((
                        SELECT SUM(epi2.quantity_sent) 
                        FROM exit_pass_items epi2 
                        INNER JOIN exit_passes ep2 ON ep2.id = epi2.exit_pass_id 
                        WHERE epi2.inventory_id = i.id AND ep2.status NOT IN ('cancelled', 'returned')
                    ), 0) 
                    THEN 1 ELSE 0 
                END) as available_items
                
            FROM clients c
            INNER JOIN inventory i ON i.client_id = c.id
            LEFT JOIN users u ON c.user_id = u.id
            {$where_condition}
            GROUP BY c.id, c.nombre, c.empresa, u.username, c.shipping_address_1, c.shipping_address_2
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

    public function update_internal_note($id) {
        $json = file_get_contents('php://input');
        $data = json_decode($json, true);

        if (!$data) {
            $this->output
                ->set_status_header(400)
                ->set_content_type('application/json')
                ->set_output(json_encode(['error' => 'Invalid JSON']));
            return;
        }

        $note_data = [
            'internal_notes' => $data['internal_notes'] ?? ''
        ];

        // Usamos el modelo para actualizar (puedo reutilizar update_quotation_status o crear uno nuevo si es estricto, 
        // pero update general funciona si paso los datos correctos al modelo). 
        // Sin embargo, Quotation_model->update_quotation espera muchos datos obligatorios a veces.
        // Mejor añadir un método específico en el modelo o usar db->update directo aquí si es simple.
        // Voy a usar db->update directo por simplicidad y eficiencia para este campo único.
        
        $this->db->where('id', $id);
        if ($this->db->update('quotations', $note_data)) {
             $this->output
                ->set_content_type('application/json')
                ->set_output(json_encode(['success' => true, 'message' => 'Nota interna actualizada']));
        } else {
             $this->output
                ->set_status_header(500)
                ->set_content_type('application/json')
                ->set_output(json_encode(['success' => false, 'message' => 'Error al actualizar la nota']));
        }
    }

    /**
     * Obtener el remitente configurado para los Pases de Salida.
     */
    public function get_exit_pass_sender() {
        $this->load->model('Settings_model');
        $sender = $this->Settings_model->get_exit_pass_sender();

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode(['success' => true, 'data' => $sender]));
    }

    /**
     * Guardar el remitente de los Pases de Salida (solo admin).
     */
    public function save_exit_pass_sender() {
        $user_role = $this->session->userdata('role');
        if ($user_role !== 'admin') {
            $this->output
                ->set_status_header(403)
                ->set_content_type('application/json')
                ->set_output(json_encode(['success' => false, 'message' => 'No autorizado']));
            return;
        }

        $this->load->model('Settings_model');
        $data = json_decode($this->input->raw_input_stream, true);

        if (empty($data['company'])) {
            $this->output
                ->set_status_header(400)
                ->set_content_type('application/json')
                ->set_output(json_encode(['success' => false, 'message' => 'El nombre de la empresa es requerido']));
            return;
        }

        // Solo guardar los campos esperados
        $sender = [
            'company'  => trim($data['company']),
            'rfc'      => isset($data['rfc']) ? trim($data['rfc']) : '',
            'address1' => isset($data['address1']) ? trim($data['address1']) : '',
            'address2' => isset($data['address2']) ? trim($data['address2']) : '',
            'phone'    => isset($data['phone']) ? trim($data['phone']) : '',
        ];

        $ok = $this->Settings_model->set('exit_pass_sender', json_encode($sender, JSON_UNESCAPED_UNICODE));

        if ($ok) {
            $this->output
                ->set_content_type('application/json')
                ->set_output(json_encode(['success' => true, 'message' => 'Remitente guardado', 'data' => $sender]));
        } else {
            $this->output
                ->set_status_header(500)
                ->set_content_type('application/json')
                ->set_output(json_encode(['success' => false, 'message' => 'Error al guardar el remitente']));
        }
    }

    // ============================================================
    //  MIS DOCUMENTOS (documentos de la empresa)
    // ============================================================
    private function _company_docs() {
        return [
            'fiscal_certificate' => 'Constancia de situación fiscal',
            'address_proof'      => 'Comprobante de domicilio',
            'bank_statement'     => 'Estado de cuenta bancaria',
        ];
    }

    private function _json_out($data, $status = 200) {
        $this->output->set_status_header($status)
            ->set_content_type('application/json')
            ->set_output(json_encode($data));
    }

    /** Verifica que el rol actual tenga el permiso indicado; si no, responde 403 y corta. */
    private function _require_permission($permission_key) {
        $role = $this->session->userdata('role');
        if (!$role) {
            $this->_json_out(['success' => false, 'message' => 'Sin sesión'], 401);
            exit;
        }
        $this->load->model('Permission_model');
        if (!$this->Permission_model->has_permission($role, $permission_key)) {
            $this->_json_out(['success' => false, 'message' => 'No tienes permiso para esta acción'], 403);
            exit;
        }
    }

    /** GET: devuelve los 3 slots (con archivo/estatus si existe). */
    public function company_documents() {
        $this->_require_permission('mis_documentos');
        $this->load->helper('url');
        $docs = $this->_company_docs();
        $stored = [];
        foreach ($this->db->get('company_documents')->result() as $row) {
            $stored[$row->doc_key] = $row;
        }
        $base = rtrim(base_url(), '/');
        $out = [];
        foreach ($docs as $key => $title) {
            $row = isset($stored[$key]) ? $stored[$key] : null;
            $out[] = [
                'doc_key' => $key,
                'title' => $title,
                'uploaded' => $row ? true : false,
                'file_name' => $row ? $row->file_name : null,
                'file_url' => ($row && $row->file_path) ? ($base . '/' . $row->file_path) : null,
                'mime' => $row ? $row->mime : null,
                'status' => $row ? $row->status : null,
                'uploaded_at' => $row ? $row->uploaded_at : null,
            ];
        }
        $this->_json_out(['success' => true, 'data' => $out]);
    }

    /** POST multipart: sube/reemplaza un documento de la empresa. */
    public function upload_company_document() {
        $this->_require_permission('mis_documentos_edit');
        $docs = $this->_company_docs();
        $doc_key = $this->input->post('doc_key');
        if (!isset($docs[$doc_key])) {
            return $this->_json_out(['success' => false, 'message' => 'Documento inválido'], 400);
        }
        if (empty($_FILES['file']) || $_FILES['file']['error'] !== UPLOAD_ERR_OK) {
            return $this->_json_out(['success' => false, 'message' => 'No se recibió el archivo'], 400);
        }

        $orig = $_FILES['file']['name'];
        $ext = strtolower(pathinfo($orig, PATHINFO_EXTENSION));
        if (!in_array($ext, ['pdf', 'jpg', 'jpeg', 'png'], true)) {
            return $this->_json_out(['success' => false, 'message' => 'Formato no permitido (PDF, JPG, PNG)'], 400);
        }

        $dir = FCPATH . 'uploads/company/';
        if (!is_dir($dir)) mkdir($dir, 0775, true);
        $fname = $doc_key . '_' . time() . '.' . $ext;
        if (!move_uploaded_file($_FILES['file']['tmp_name'], $dir . $fname)) {
            return $this->_json_out(['success' => false, 'message' => 'No se pudo guardar el archivo'], 500);
        }

        $rel = 'uploads/company/' . $fname;
        $existing = $this->db->where('doc_key', $doc_key)->get('company_documents')->row();
        $row = [
            'doc_key' => $doc_key,
            'title' => $docs[$doc_key],
            'file_name' => $orig,
            'file_path' => $rel,
            'mime' => isset($_FILES['file']['type']) ? $_FILES['file']['type'] : '',
            'status' => 'approved',
            'uploaded_by' => $this->session->userdata('user_id'),
            'uploaded_at' => date('Y-m-d H:i:s'),
        ];
        if ($existing) {
            if ($existing->file_path && is_file(FCPATH . $existing->file_path)) @unlink(FCPATH . $existing->file_path);
            $this->db->where('doc_key', $doc_key)->update('company_documents', $row);
        } else {
            $this->db->insert('company_documents', $row);
        }
        $this->_json_out(['success' => true]);
    }

    /** POST: cambia el estatus. */
    public function set_company_document_status() {
        $this->_require_permission('mis_documentos_edit');
        $data = json_decode(file_get_contents('php://input'), true);
        $doc_key = isset($data['doc_key']) ? $data['doc_key'] : '';
        $status = isset($data['status']) ? $data['status'] : '';
        $docs = $this->_company_docs();
        if (!isset($docs[$doc_key]) || !in_array($status, ['pending', 'approved', 'rejected'], true)) {
            return $this->_json_out(['success' => false, 'message' => 'Datos inválidos'], 400);
        }
        $this->db->where('doc_key', $doc_key)->update('company_documents', ['status' => $status]);
        $this->_json_out(['success' => true]);
    }

    /** DELETE: elimina un documento de la empresa. */
    public function delete_company_document($doc_key) {
        $this->_require_permission('mis_documentos_edit');
        $row = $this->db->where('doc_key', $doc_key)->get('company_documents')->row();
        if ($row) {
            if ($row->file_path && is_file(FCPATH . $row->file_path)) @unlink(FCPATH . $row->file_path);
            $this->db->where('doc_key', $doc_key)->delete('company_documents');
        }
        $this->_json_out(['success' => true]);
    }

    // ============================================================
    //  OTROS DOCUMENTOS (varios, en tabla)
    // ============================================================
    /** GET: lista todos los "otros documentos". */
    public function other_documents() {
        $this->_require_permission('mis_documentos');
        $this->load->helper('url');
        $base = rtrim(base_url(), '/');
        $this->db->order_by('id', 'DESC');
        $rows = $this->db->get('other_documents')->result();
        $out = [];
        foreach ($rows as $r) {
            $out[] = [
                'id' => $r->id,
                'title' => $r->title,
                'file_name' => $r->file_name,
                'file_url' => $r->file_path ? ($base . '/' . $r->file_path) : null,
                'mime' => $r->mime,
                'created_at' => $r->created_at,
            ];
        }
        $this->_json_out(['success' => true, 'data' => $out]);
    }

    /** POST multipart: agrega un documento nuevo, o reemplaza uno existente (si viene id). */
    public function upload_other_document() {
        $this->_require_permission('mis_documentos_edit');
        $id = (int) $this->input->post('id');
        $title = trim((string) $this->input->post('title'));

        if (empty($_FILES['file']) || $_FILES['file']['error'] !== UPLOAD_ERR_OK) {
            return $this->_json_out(['success' => false, 'message' => 'No se recibió el archivo'], 400);
        }
        $orig = $_FILES['file']['name'];
        $ext = strtolower(pathinfo($orig, PATHINFO_EXTENSION));
        if (!in_array($ext, ['pdf', 'jpg', 'jpeg', 'png', 'doc', 'docx', 'xls', 'xlsx'], true)) {
            return $this->_json_out(['success' => false, 'message' => 'Formato no permitido'], 400);
        }
        if ($id <= 0 && $title === '') {
            return $this->_json_out(['success' => false, 'message' => 'El nombre del documento es requerido'], 400);
        }

        $dir = FCPATH . 'uploads/other/';
        if (!is_dir($dir)) mkdir($dir, 0775, true);
        $fname = 'other_' . time() . '_' . mt_rand(100, 999) . '.' . $ext;
        if (!move_uploaded_file($_FILES['file']['tmp_name'], $dir . $fname)) {
            return $this->_json_out(['success' => false, 'message' => 'No se pudo guardar el archivo'], 500);
        }
        $rel = 'uploads/other/' . $fname;
        $mime = isset($_FILES['file']['type']) ? $_FILES['file']['type'] : '';

        if ($id > 0) {
            // Reemplazar archivo de un registro existente
            $existing = $this->db->where('id', $id)->get('other_documents')->row();
            if ($existing) {
                if ($existing->file_path && is_file(FCPATH . $existing->file_path)) @unlink(FCPATH . $existing->file_path);
                $upd = ['file_name' => $orig, 'file_path' => $rel, 'mime' => $mime];
                if ($title !== '') $upd['title'] = $title;
                $this->db->where('id', $id)->update('other_documents', $upd);
            }
        } else {
            $this->db->insert('other_documents', [
                'title' => $title,
                'file_name' => $orig,
                'file_path' => $rel,
                'mime' => $mime,
                'uploaded_by' => $this->session->userdata('user_id'),
            ]);
            $id = $this->db->insert_id();
        }
        $this->_json_out(['success' => true, 'id' => $id]);
    }

    /** DELETE: elimina un "otro documento". */
    public function delete_other_document($id) {
        $this->_require_permission('mis_documentos_edit');
        $row = $this->db->where('id', (int) $id)->get('other_documents')->row();
        if ($row) {
            if ($row->file_path && is_file(FCPATH . $row->file_path)) @unlink(FCPATH . $row->file_path);
            $this->db->where('id', (int) $id)->delete('other_documents');
        }
        $this->_json_out(['success' => true]);
    }

}

