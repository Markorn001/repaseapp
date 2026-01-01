<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Exit_pass_model extends CI_Model {

    public function __construct() {
        parent::__construct();
        $this->load->database();
    }

    // Generar número de pase de salida
    private function generate_pass_number() {
        $this->db->select('pass_number');
        $this->db->where('pass_number IS NOT NULL');
        $this->db->like('pass_number', 'PS-', 'after');
        $this->db->order_by('pass_number', 'DESC');
        $this->db->limit(1);
        $query = $this->db->get('exit_passes');
        
        if ($query->num_rows() > 0 && !empty($query->row()->pass_number)) {
            $last_pass = $query->row()->pass_number;
            $parts = explode('-', $last_pass);
            if (count($parts) == 2 && $parts[0] == 'PS') {
                $last_number = intval($parts[1]);
                $next_number = $last_number + 1;
            } else {
                $next_number = 1;
            }
        } else {
            $next_number = 1;
        }
        
        $suffix = str_pad($next_number, 4, '0', STR_PAD_LEFT);
        return 'PS-' . $suffix;
    }

    // Crear pase de salida
    public function create_exit_pass($data) {
        $this->db->trans_start();
        
        try {
            // Generar número de pase
            $pass_number = $this->generate_pass_number();
            
            // Preparar datos del pase
            $pass_data = [
                'pass_number' => $pass_number,
                'client_id' => $data['client_id'],
                'client_name' => $data['client_name'],
                'client_company' => isset($data['client_company']) ? $data['client_company'] : null,
                'delivery_address' => isset($data['delivery_address']) ? $data['delivery_address'] : null,
                'notes' => isset($data['notes']) ? $data['notes'] : null,
                'status' => 'pending',
                'total_items' => count($data['items']),
                'created_by' => isset($data['created_by']) ? $data['created_by'] : null,
                'created_at' => date('Y-m-d H:i:s')
            ];
            
            // Insertar pase
            $this->db->insert('exit_passes', $pass_data);
            $exit_pass_id = $this->db->insert_id();
            
            // Insertar items y actualizar inventario
            foreach ($data['items'] as $item) {
                // Obtener el item de inventario actual para verificar la cantidad
                $this->db->where('id', $item['inventory_id']);
                $inv_item = $this->db->get('inventory')->row();
                
                if (!$inv_item) continue;

                $final_inventory_id = $item['inventory_id'];
                $qty_sent = intval($item['quantity_sent']);
                $total_qty = intval($inv_item->quantity);

                if ($qty_sent < $total_qty) {
                    // SALIDA PARCIAL: Dividir el registro de inventario
                    
                    // 1. Restar la cantidad del registro original
                    $new_total_qty = $total_qty - $qty_sent;
                    $this->db->where('id', $inv_item->id);
                    $this->db->update('inventory', [
                        'quantity' => $new_total_qty,
                        'total_price' => $new_total_qty * $inv_item->unit_price,
                        'updated_at' => date('Y-m-d H:i:s')
                    ]);

                    // 2. Crear un nuevo registro para la parte vendida (sold)
                    $sold_item_data = (array)$inv_item;
                    unset($sold_item_data['id']); // Eliminar ID para que se genere uno nuevo
                    $sold_item_data['quantity'] = $qty_sent;
                    $sold_item_data['total_price'] = $qty_sent * $inv_item->unit_price;
                    $sold_item_data['status'] = 'sold';
                    $sold_item_data['created_at'] = date('Y-m-d H:i:s');
                    $sold_item_data['updated_at'] = date('Y-m-d H:i:s');
                    
                    $this->db->insert('inventory', $sold_item_data);
                    $final_inventory_id = $this->db->insert_id();
                } else {
                    // SALIDA TOTAL: Marcar el registro completo como vendido
                    $this->db->where('id', $item['inventory_id']);
                    $this->db->update('inventory', [
                        'status' => 'sold',
                        'updated_at' => date('Y-m-d H:i:s')
                    ]);
                }

                $item_data = [
                    'exit_pass_id' => $exit_pass_id,
                    'inventory_id' => $final_inventory_id,
                    'item_description' => $item['item_description'],
                    'part_number' => isset($item['part_number']) ? $item['part_number'] : null,
                    'brand' => isset($item['brand']) ? $item['brand'] : null,
                    'quantity_sent' => $qty_sent,
                    'order_number' => isset($item['order_number']) ? $item['order_number'] : null,
                    'notes' => isset($item['notes']) ? $item['notes'] : null,
                    'created_at' => date('Y-m-d H:i:s')
                ];
                
                $this->db->insert('exit_pass_items', $item_data);
            }
            
            $this->db->trans_complete();
            
            if ($this->db->trans_status()) {
                return ['success' => true, 'pass_id' => $exit_pass_id, 'pass_number' => $pass_number];
            } else {
                return ['success' => false, 'message' => 'Error al crear pase de salida'];
            }
            
        } catch (Exception $e) {
            $this->db->trans_rollback();
            log_message('error', 'Error creating exit pass: ' . $e->getMessage());
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }

    // Obtener todos los pases de salida
    public function get_all_exit_passes() {
        $this->db->select('ep.*, u.username as created_by_name, 
                           (SELECT SUM(quantity_sent) FROM exit_pass_items WHERE exit_pass_id = ep.id) as total_pieces');
        $this->db->from('exit_passes ep');
        $this->db->join('users u', 'u.id = ep.created_by', 'left');
        $this->db->order_by('ep.created_at', 'DESC');
        $query = $this->db->get();
        return $query->result();
    }

    // Obtener pase de salida por ID
    public function get_exit_pass_by_id($id) {
        $this->db->select('ep.*, u.username as created_by_name,
                           (SELECT SUM(quantity_sent) FROM exit_pass_items WHERE exit_pass_id = ep.id) as total_pieces');
        $this->db->from('exit_passes ep');
        $this->db->join('users u', 'u.id = ep.created_by', 'left');
        $this->db->where('ep.id', $id);
        $query = $this->db->get();
        return $query->row();
    }

    // Obtener items de un pase de salida
    public function get_exit_pass_items($exit_pass_id) {
        $this->db->where('exit_pass_id', $exit_pass_id);
        $this->db->order_by('id', 'ASC');
        $query = $this->db->get('exit_pass_items');
        return $query->result();
    }

    // Actualizar estado del pase
    public function update_status($id, $status) {
        $this->db->trans_start();

        try {
            $update_data = [
                'status' => $status,
                'updated_at' => date('Y-m-d H:i:s')
            ];
            
            if ($status === 'delivered') {
                $update_data['delivered_at'] = date('Y-m-d H:i:s');
            }
            
            $this->db->where('id', $id);
            $this->db->update('exit_passes', $update_data);

            // Obtener items del pase para actualizar inventario
            $items = $this->get_exit_pass_items($id);

            foreach ($items as $item) {
                $inv_status = 'sold'; // Default para delivered o pending (ya que al crear se marca como sold)
                
                if ($status === 'returned' || $status === 'cancelled') {
                    $inv_status = 'in_stock';
                } elseif ($status === 'pending') {
                    // Si regresa a pendiente, técnicamente las piezas ya se "apartaron" (sold en el sistema actual)
                    // pero para ser consistentes con la creación, las mantenemos como sold
                    $inv_status = 'sold';
                }

                $this->db->where('id', $item->inventory_id);
                $this->db->update('inventory', [
                    'status' => $inv_status,
                    'updated_at' => date('Y-m-d H:i:s')
                ]);
            }

            $this->db->trans_complete();
            return $this->db->trans_status();

        } catch (Exception $e) {
            $this->db->trans_rollback();
            log_message('error', 'Error updating exit pass status: ' . $e->getMessage());
            return false;
        }
    }

    // Eliminar pase de salida
    public function delete_exit_pass($id) {
        $this->db->trans_start();
        
        try {
            // Obtener items para revertir el inventario
            $items = $this->get_exit_pass_items($id);
            
            foreach ($items as $item) {
                // Revertir estado del inventario
                $this->db->where('id', $item->inventory_id);
                $this->db->update('inventory', [
                    'status' => 'in_stock',
                    'updated_at' => date('Y-m-d H:i:s')
                ]);
            }
            
            // Eliminar items del pase
            $this->db->where('exit_pass_id', $id);
            $this->db->delete('exit_pass_items');
            
            // Eliminar pase
            $this->db->where('id', $id);
            $this->db->delete('exit_passes');
            
            $this->db->trans_complete();
            return $this->db->trans_status();
            
        } catch (Exception $e) {
            $this->db->trans_rollback();
            log_message('error', 'Error deleting exit pass: ' . $e->getMessage());
            return false;
        }
    }
}
