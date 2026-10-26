<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Client_model extends CI_Model {

    public function __construct() {
        parent::__construct();
        $this->load->database();
    }

    // Obtener todos los clientes (solo para administradores)
    public function get_all_clients() {
        $this->db->select('c.id, c.nombre, c.empresa, c.rfc, c.contacto, c.email, c.origen, c.observaciones, c.shipping_address_1, c.shipping_address_2, c.preferred_shipping_address, c.status, c.credit_authorized, c.credit_amount, c.credit_authorized_by, c.credit_authorized_at, c.created_at, c.updated_at, u.username as vendedor, auth.username as credit_authorized_by_name');
        $this->db->from('clients c');
        $this->db->join('users u', 'c.user_id = u.id', 'left');
        $this->db->join('users auth', 'c.credit_authorized_by = auth.id', 'left');
        $this->db->order_by('c.created_at', 'DESC');
        $query = $this->db->get();
        return $query->result();
    }

    // Obtener clientes por vendedor
    public function get_clients_by_user($user_id) {
        $this->db->select('c.id, c.nombre, c.empresa, c.rfc, c.contacto, c.email, c.origen, c.observaciones, c.shipping_address_1, c.shipping_address_2, c.preferred_shipping_address, c.status, c.credit_authorized, c.credit_amount, c.credit_authorized_by, c.credit_authorized_at, c.created_at, c.updated_at, u.username as vendedor');
        $this->db->from('clients c');
        $this->db->join('users u', 'c.user_id = u.id', 'left');
        $this->db->where('c.user_id', $user_id);
        $this->db->order_by('c.created_at', 'DESC');
        $query = $this->db->get();
        return $query->result();
    }

    // Obtener cliente por ID
    public function get_client_by_id($id, $user_id = null) {
        $this->db->where('id', $id);
        
        // Si se proporciona user_id, filtrar por vendedor
        if ($user_id !== null) {
            $this->db->where('user_id', $user_id);
        }
        
        $query = $this->db->get('clients');
        return $query->row();
    }

    // Obtener cliente por nombre
    public function get_client_by_name($nombre) {
        $this->db->like('nombre', $nombre);
        $query = $this->db->get('clients');
        return $query->result();
    }

    // Obtener cliente por empresa
    public function get_client_by_company($empresa) {
        $this->db->like('empresa', $empresa);
        $query = $this->db->get('clients');
        return $query->result();
    }

    // Crear nuevo cliente
    public function create_client($data, $user_id = null) {
        $data['created_at'] = date('Y-m-d H:i:s');
        $data['status'] = 'active';
        
        // Asignar el cliente al vendedor actual
        if ($user_id !== null) {
            $data['user_id'] = $user_id;
        }
        
        return $this->db->insert('clients', $data);
    }

    // Actualizar cliente
    public function update_client($id, $data, $user_id = null) {
        $data['updated_at'] = date('Y-m-d H:i:s');
        
        $this->db->where('id', $id);
        
        // Si se proporciona user_id, verificar que el cliente pertenece al vendedor
        if ($user_id !== null) {
            $this->db->where('user_id', $user_id);
        }
        
        return $this->db->update('clients', $data);
    }

    // Eliminar cliente
    public function delete_client($id, $user_id = null) {
        $this->db->where('id', $id);
        
        // Si se proporciona user_id, verificar que el cliente pertenece al vendedor
        if ($user_id !== null) {
            $this->db->where('user_id', $user_id);
        }
        
        return $this->db->delete('clients');
    }

    // Cambiar estado del cliente
    public function change_client_status($id, $status, $user_id = null) {
        $this->db->where('id', $id);
        
        // Si se proporciona user_id, verificar que el cliente pertenece al vendedor
        if ($user_id !== null) {
            $this->db->where('user_id', $user_id);
        }
        
        return $this->db->update('clients', ['status' => $status, 'updated_at' => date('Y-m-d H:i:s')]);
    }

    // Buscar clientes
    public function search_clients($search_term, $user_id = null) {
        $this->db->like('nombre', $search_term);
        $this->db->or_like('empresa', $search_term);
        $this->db->or_like('email', $search_term);
        $this->db->or_like('contacto', $search_term);
        $this->db->or_like('observaciones', $search_term);
        
        // Si se proporciona user_id, filtrar por vendedor
        if ($user_id !== null) {
            $this->db->where('user_id', $user_id);
        }
        
        $this->db->order_by('created_at', 'DESC');
        $query = $this->db->get('clients');
        return $query->result();
    }

    // Obtener clientes por origen
    public function get_clients_by_origin($origen, $user_id = null) {
        $this->db->where('origen', $origen);
        $this->db->where('status', 'active');
        
        // Si se proporciona user_id, filtrar por vendedor
        if ($user_id !== null) {
            $this->db->where('user_id', $user_id);
        }
        
        $query = $this->db->get('clients');
        return $query->result();
    }

    // Obtener estadísticas de clientes
    public function get_client_stats($user_id = null) {
        // Si se proporciona user_id, filtrar por vendedor
        if ($user_id !== null) {
            $this->db->where('user_id', $user_id);
        }
        
        $stats = [
            'total' => $this->db->count_all_results('clients'),
            'active' => $this->db->where('status', 'active')->count_all_results('clients'),
            'inactive' => $this->db->where('status', 'inactive')->count_all_results('clients'),
            'with_company' => $this->db->where('empresa IS NOT NULL')->where('empresa !=', '')->count_all_results('clients'),
            'with_email' => $this->db->where('email IS NOT NULL')->where('email !=', '')->count_all_results('clients'),
            'whatsapp' => $this->db->where('origen', 'whats app')->count_all_results('clients')
        ];
        
        return $stats;
    }

    // Verificar si el email existe
    public function email_exists($email, $exclude_id = null) {
        if ($exclude_id) {
            $this->db->where('id !=', $exclude_id);
        }
        $this->db->where('email', $email);
        return $this->db->count_all_results('clients') > 0;
    }

    // Actualizar autorización de crédito (solo para administradores y supervisores)
    public function update_credit_authorization($id, $credit_authorized, $credit_amount = null, $authorized_by = null) {
        $data = [
            'credit_authorized' => $credit_authorized,
            'credit_amount' => $credit_amount,
            'credit_authorized_by' => $authorized_by,
            'credit_authorized_at' => $credit_authorized ? date('Y-m-d H:i:s') : null,
            'updated_at' => date('Y-m-d H:i:s')
        ];
        
        $this->db->where('id', $id);
        return $this->db->update('clients', $data);
    }

    // Obtener clientes activos
    public function get_active_clients($user_id = null) {
        $this->db->where('status', 'active');
        
        // Si se proporciona user_id, filtrar por vendedor
        if ($user_id !== null) {
            $this->db->where('user_id', $user_id);
        }
        
        $this->db->order_by('nombre', 'ASC');
        $query = $this->db->get('clients');
        return $query->result();
    }

    // Obtener crédito disponible de un cliente
    public function get_available_credit($client_id) {
        $client = $this->get_client_by_id($client_id);
        
        if (!$client || !$client->credit_authorized || $client->credit_amount <= 0) {
            return 0;
        }

        // Calcular el total de cotizaciones aprobadas
        $this->db->select_sum('total');
        $this->db->where('client_id', $client_id);
        $this->db->where('status', 'approved');
        $this->db->where('payment_terms', 'credito');
        $query = $this->db->get('quotations');
        $result = $query->row();
        
        $used_credit = $result->total ?? 0;
        $available_credit = $client->credit_amount - $used_credit;
        
        return max(0, $available_credit); // No puede ser negativo
    }

    // Obtener información completa de crédito de un cliente
    public function get_credit_info($client_id) {
        $client = $this->get_client_by_id($client_id);
        
        if (!$client) {
            return null;
        }

        $credit_info = [
            'credit_authorized' => $client->credit_authorized ?? false,
            'credit_amount' => $client->credit_amount ?? 0,
            'credit_authorized_by' => $client->credit_authorized_by ?? null,
            'credit_authorized_at' => $client->credit_authorized_at ?? null,
            'used_credit' => 0,
            'available_credit' => 0
        ];

        if ($client->credit_authorized && $client->credit_amount > 0) {
            // Calcular crédito usado
            $this->db->select_sum('total');
            $this->db->where('client_id', $client_id);
            $this->db->where('status', 'approved');
            $this->db->where('payment_terms', 'credito');
            $query = $this->db->get('quotations');
            $result = $query->row();
            
            $credit_info['used_credit'] = $result->total ?? 0;
            $credit_info['available_credit'] = max(0, $client->credit_amount - $credit_info['used_credit']);
        }

        return $credit_info;
    }
}
