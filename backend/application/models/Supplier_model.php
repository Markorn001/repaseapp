<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Supplier_model extends CI_Model {

    public function __construct() {
        parent::__construct();
        $this->load->database();
    }

    // Obtener todos los proveedores
    public function get_all_suppliers() {
        $this->db->select('id, company_name, contact_name, 
                            COALESCE(email_1, email) as email_1, 
                            email_2, email_3, 
                            phone, toll_free, fax, 
                            address, city, state, zip_code, country, 
                            website, rfc, 
                            brands, 
                            notes, status, created_by, created_at, updated_at');
        $this->db->from('suppliers');
        $this->db->order_by('created_at', 'DESC');
        $query = $this->db->get();
        return $query->result();
    }

    // Obtener proveedor por ID
    public function get_supplier_by_id($id) {
        $this->db->select('id, company_name, contact_name, 
                            COALESCE(email_1, email) as email_1, 
                            email_2, email_3, 
                            phone, toll_free, fax, 
                            address, city, state, zip_code, country, 
                            website, rfc, 
                            brands, 
                            notes, status, created_by, created_at, updated_at');
        $this->db->where('id', $id);
        $query = $this->db->get('suppliers');
        return $query->row();
    }

    // Crear nuevo proveedor
    public function create_supplier($data) {
        $data['created_at'] = date('Y-m-d H:i:s');
        $data['status'] = 'active';
        return $this->db->insert('suppliers', $data);
    }

    // Actualizar proveedor
    public function update_supplier($id, $data) {
        $data['updated_at'] = date('Y-m-d H:i:s');
        $this->db->where('id', $id);
        return $this->db->update('suppliers', $data);
    }

    // Eliminar proveedor
    public function delete_supplier($id) {
        $this->db->where('id', $id);
        return $this->db->delete('suppliers');
    }

    // Cambiar estado del proveedor
    public function change_supplier_status($id, $status) {
        $this->db->where('id', $id);
        return $this->db->update('suppliers', ['status' => $status, 'updated_at' => date('Y-m-d H:i:s')]);
    }

    // Buscar proveedores
    public function search_suppliers($search_term) {
        $this->db->select('id, company_name, contact_name, 
                            COALESCE(email_1, email) as email_1, 
                            email_2, email_3, 
                            phone, toll_free, fax, 
                            address, city, state, zip_code, country, 
                            website, rfc, 
                            brands, 
                            notes, status, created_by, created_at, updated_at');
        $this->db->like('company_name', $search_term);
        $this->db->or_like('contact_name', $search_term);
        $this->db->or_like('email_1', $search_term);
        $this->db->or_like('email_2', $search_term);
        $this->db->or_like('email_3', $search_term);
        $this->db->or_like('email', $search_term);
        $this->db->or_like('phone', $search_term);
        $this->db->or_like('rfc', $search_term);
        $this->db->or_like('country', $search_term);
        $this->db->or_like('brands', $search_term);
        $this->db->or_like('notes', $search_term);
        $this->db->order_by('created_at', 'DESC');
        $query = $this->db->get('suppliers');
        return $query->result();
    }

    // Obtener estadísticas de proveedores
    public function get_supplier_stats() {
        $stats = [
            'total' => $this->db->count_all_results('suppliers'),
            'active' => $this->db->where('status', 'active')->count_all_results('suppliers'),
            'inactive' => $this->db->where('status', 'inactive')->count_all_results('suppliers'),
            'with_email' => $this->db->where('email_1 IS NOT NULL')->where('email_1 !=', '')->count_all_results('suppliers'),
            'with_website' => $this->db->where('website IS NOT NULL')->where('website !=', '')->count_all_results('suppliers')
        ];
        
        return $stats;
    }

    // Verificar si el email existe
    public function email_exists($email, $exclude_id = null) {
        if ($exclude_id) {
            $this->db->where('id !=', $exclude_id);
        }
        $this->db->group_start();
        $this->db->where('email_1', $email);
        $this->db->or_where('email_2', $email);
        $this->db->or_where('email_3', $email);
        $this->db->group_end();
        return $this->db->count_all_results('suppliers') > 0;
    }

    // Obtener proveedores activos
    public function get_active_suppliers() {
        $this->db->select('id, company_name, contact_name, 
                            COALESCE(email_1, email) as email_1, 
                            email_2, email_3, 
                            phone, toll_free, fax, 
                            address, city, state, zip_code, country, 
                            website, rfc, 
                            brands, 
                            notes, status, created_by, created_at, updated_at');
        $this->db->where('status', 'active');
        $this->db->order_by('company_name', 'ASC');
        $query = $this->db->get('suppliers');
        return $query->result();
    }

    // Obtener proveedores por país
    public function get_suppliers_by_country($country) {
        $this->db->select('id, company_name, contact_name, 
                            COALESCE(email_1, email) as email_1, 
                            email_2, email_3, 
                            phone, toll_free, fax, 
                            address, city, state, zip_code, country, 
                            website, rfc, 
                            brands, 
                            notes, status, created_by, created_at, updated_at');
        $this->db->where('country', $country);
        $this->db->where('status', 'active');
        $this->db->order_by('company_name', 'ASC');
        $query = $this->db->get('suppliers');
        return $query->result();
    }
}

