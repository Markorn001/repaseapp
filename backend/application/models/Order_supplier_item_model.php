<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Order_supplier_item_model extends CI_Model {

    public function __construct() {
        parent::__construct();
        $this->load->database();
        $this->table = 'order_supplier_items';
    }

    /**
     * Obtener costo de proveedor por item de cotización
     */
    public function get_by_quotation_item($quotation_item_id) {
        $this->db->where('quotation_item_id', $quotation_item_id);
        $query = $this->db->get($this->table);
        return $query->row();
    }

    /**
     * Obtener todos los costos de proveedor de una orden
     */
    public function get_by_quotation_id($quotation_id) {
        $this->db->where('quotation_id', $quotation_id);
        $query = $this->db->get($this->table);
        return $query->result();
    }

    /**
     * Crear nuevo costo de proveedor para un item
     */
    public function create($data) {
        $data['created_at'] = date('Y-m-d H:i:s');
        return $this->db->insert($this->table, $data);
    }

    /**
     * Actualizar costo de proveedor
     */
    public function update($id, $data) {
        $data['updated_at'] = date('Y-m-d H:i:s');
        $this->db->where('id', $id);
        return $this->db->update($this->table, $data);
    }

    /**
     * Eliminar asignación de proveedor
     */
    public function delete($id) {
        $this->db->where('id', $id);
        return $this->db->delete($this->table);
    }

    /**
     * Eliminar todas las asignaciones de una orden
     */
    public function delete_by_quotation_id($quotation_id) {
        $this->db->where('quotation_id', $quotation_id);
        return $this->db->delete($this->table);
    }

    /**
     * Eliminar asignación por item
     */
    public function delete_by_quotation_item($quotation_item_id) {
        $this->db->where('quotation_item_id', $quotation_item_id);
        return $this->db->delete($this->table);
    }
}

