<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Brand_model extends CI_Model {

    public function __construct() {
        parent::__construct();
        $this->load->database();
    }

    // Obtener todas las marcas
    public function get_all_brands() {
        $this->db->select('id, name, description, status, created_by, created_at, updated_at');
        $this->db->from('brands');
        $this->db->order_by('name', 'ASC');
        $query = $this->db->get();
        return $query->result();
    }

    // Obtener marcas activas
    public function get_active_brands() {
        $this->db->select('id, name, description');
        $this->db->from('brands');
        $this->db->where('status', 'active');
        $this->db->order_by('name', 'ASC');
        $query = $this->db->get();
        return $query->result();
    }

    // Obtener marca por ID
    public function get_brand_by_id($id) {
        $this->db->select('id, name, description, status, created_by, created_at, updated_at');
        $this->db->where('id', $id);
        $query = $this->db->get('brands');
        return $query->row();
    }

    // Crear nueva marca
    public function create_brand($data) {
        $data['created_at'] = date('Y-m-d H:i:s');
        $data['status'] = 'active';
        return $this->db->insert('brands', $data);
    }

    // Actualizar marca
    public function update_brand($id, $data) {
        $data['updated_at'] = date('Y-m-d H:i:s');
        $this->db->where('id', $id);
        return $this->db->update('brands', $data);
    }

    // Eliminar marca
    public function delete_brand($id) {
        $this->db->where('id', $id);
        return $this->db->delete('brands');
    }

    // Cambiar estado de la marca
    public function change_brand_status($id, $status) {
        $this->db->where('id', $id);
        return $this->db->update('brands', ['status' => $status, 'updated_at' => date('Y-m-d H:i:s')]);
    }

    // Buscar marcas
    public function search_brands($search_term) {
        $this->db->select('id, name, description, status, created_by, created_at, updated_at');
        $this->db->like('name', $search_term);
        $this->db->or_like('description', $search_term);
        $this->db->order_by('name', 'ASC');
        $query = $this->db->get('brands');
        return $query->result();
    }

    // Obtener estadísticas de marcas
    public function get_brand_stats() {
        $stats = [
            'total' => $this->db->count_all_results('brands'),
            'active' => $this->db->where('status', 'active')->count_all_results('brands'),
            'inactive' => $this->db->where('status', 'inactive')->count_all_results('brands')
        ];
        
        return $stats;
    }

    // Verificar si el nombre de marca existe
    public function name_exists($name, $exclude_id = null) {
        if ($exclude_id) {
            $this->db->where('id !=', $exclude_id);
        }
        $this->db->where('name', $name);
        return $this->db->count_all_results('brands') > 0;
    }

    // Obtener marca por nombre
    public function get_brand_by_name($name) {
        $this->db->where('name', $name);
        $this->db->where('status', 'active');
        $query = $this->db->get('brands');
        return $query->row();
    }
}



