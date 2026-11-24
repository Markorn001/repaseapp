<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Client_model extends CI_Model {

    // Catálogo de tipos de cliente
    const TIPOS_CLIENTE = [
        'Revendedor', 'Constructora', 'Terminal portuaria', 'Comercializadora', 'Renta de equipos',
        'Empresa pesquera', 'Fábrica', 'Minera', 'Empresa de servicio y mantenimiento', 'Otro'
    ];

    public function __construct() {
        parent::__construct();
        $this->load->database();
    }

    /**
     * Condición SQL: el cliente (alias $alias) está asignado al vendedor $user_id,
     * ya sea como vendedor principal (clients.user_id) o en client_users.
     */
    public function assigned_clause($alias, $user_id) {
        $uid = (int) $user_id;
        return "({$alias}.user_id = {$uid} OR {$alias}.id IN (SELECT cu.client_id FROM client_users cu WHERE cu.user_id = {$uid}))";
    }

    private function _list_select() {
        $this->db->select("c.id, c.nombre, c.empresa, c.rfc, c.tipo_cliente, c.metodo_cotizacion, c.contacto, c.email, c.origen, c.observaciones, c.indicaciones, c.shipping_address_1, c.shipping_address_2, c.preferred_shipping_address, c.status, c.credit_authorized, c.credit_amount, c.flete_autorizado, c.credit_authorized_by, c.credit_authorized_at, c.created_at, c.updated_at, c.user_id, u.username as vendedor,
            (SELECT GROUP_CONCAT(COALESCE(NULLIF(uu.full_name, ''), uu.username) ORDER BY uu.username SEPARATOR ', ')
               FROM client_users cu JOIN users uu ON uu.id = cu.user_id WHERE cu.client_id = c.id) as vendedores,
            (SELECT COUNT(*) FROM client_contacts cc WHERE cc.client_id = c.id) as total_contactos,
            (SELECT COUNT(*) FROM client_equipment ce WHERE ce.client_id = c.id) as total_equipos", false);
        $this->db->from('clients c');
        $this->db->join('users u', 'c.user_id = u.id', 'left');
    }

    // Obtener todos los clientes (admin / supervisor)
    public function get_all_clients() {
        $this->_list_select();
        $this->db->select('auth.username as credit_authorized_by_name');
        $this->db->join('users auth', 'c.credit_authorized_by = auth.id', 'left');
        $this->db->order_by('c.created_at', 'DESC');
        return $this->db->get()->result();
    }

    // Obtener clientes asignados a un vendedor
    public function get_clients_by_user($user_id) {
        $this->_list_select();
        $this->db->where($this->assigned_clause('c', $user_id), null, false);
        $this->db->order_by('c.created_at', 'DESC');
        return $this->db->get()->result();
    }

    // Obtener cliente por ID (si se da user_id, solo si está asignado a ese vendedor)
    public function get_client_by_id($id, $user_id = null) {
        $this->db->from('clients c');
        $this->db->where('c.id', $id);
        if ($user_id !== null) {
            $this->db->where($this->assigned_clause('c', $user_id), null, false);
        }
        return $this->db->get()->row();
    }

    public function is_assigned($client_id, $user_id) {
        return $this->get_client_by_id($client_id, $user_id) !== null;
    }

    /** Solo el administrador y los vendedores asignados pueden editar la ficha. */
    public function can_edit($client_id, $user_id, $role) {
        if ($role === 'admin') return true;
        if (!$user_id) return false;
        return $this->is_assigned($client_id, $user_id);
    }

    /** Puede ver la ficha: admin/supervisor siempre; vendedor si está asignado. */
    public function can_view($client_id, $user_id, $role) {
        if ($role === 'admin' || $role === 'supervisor') return true;
        return $this->can_edit($client_id, $user_id, $role);
    }

    // Obtener cliente por nombre
    public function get_client_by_name($nombre) {
        $this->db->like('nombre', $nombre);
        return $this->db->get('clients')->result();
    }

    // Obtener cliente por empresa
    public function get_client_by_company($empresa) {
        $this->db->like('empresa', $empresa);
        return $this->db->get('clients')->result();
    }

    // Crear nuevo cliente; devuelve el id o false
    public function create_client($data, $user_id = null) {
        $data['created_at'] = date('Y-m-d H:i:s');
        $data['status'] = 'active';
        if ($user_id !== null) {
            $data['user_id'] = $user_id;
        }
        if (!$this->db->insert('clients', $data)) return false;
        return $this->db->insert_id();
    }

    // Actualizar cliente
    // (si se da user_id, solo si el cliente está asignado a ese vendedor)
    public function update_client($id, $data, $user_id = null) {
        if ($user_id !== null && !$this->is_assigned($id, $user_id)) return false;
        $data['updated_at'] = date('Y-m-d H:i:s');
        $this->db->where('id', $id);
        return $this->db->update('clients', $data);
    }

    // Eliminar cliente (y sus datos propios)
    public function delete_client($id, $user_id = null) {
        if ($user_id !== null && !$this->is_assigned($id, $user_id)) return false;
        $this->db->trans_start();
        $this->db->where('client_id', $id)->delete('client_contacts');
        $this->db->where('client_id', $id)->delete('client_users');
        $this->db->where('client_id', $id)->delete('client_equipment');
        $this->db->where('id', $id)->delete('clients');
        $this->db->trans_complete();
        return $this->db->trans_status();
    }

    // Cambiar estado del cliente
    public function change_client_status($id, $status, $user_id = null) {
        $this->db->where('id', $id);
        if ($user_id !== null) {
            $this->db->where($this->assigned_clause('clients', $user_id), null, false);
        }
        return $this->db->update('clients', ['status' => $status, 'updated_at' => date('Y-m-d H:i:s')]);
    }

    // Buscar clientes
    public function search_clients($search_term, $user_id = null) {
        $this->db->from('clients c');
        $this->db->group_start();
        $this->db->like('c.nombre', $search_term);
        $this->db->or_like('c.empresa', $search_term);
        $this->db->or_like('c.email', $search_term);
        $this->db->or_like('c.contacto', $search_term);
        $this->db->or_like('c.observaciones', $search_term);
        $this->db->group_end();
        if ($user_id !== null) {
            $this->db->where($this->assigned_clause('c', $user_id), null, false);
        }
        $this->db->order_by('c.created_at', 'DESC');
        return $this->db->get()->result();
    }

    // Obtener estadísticas de clientes
    public function get_client_stats($user_id = null) {
        $base = function () use ($user_id) {
            $this->db->from('clients c');
            if ($user_id !== null) {
                $this->db->where($this->assigned_clause('c', $user_id), null, false);
            }
        };
        $count = function ($extra = null) use ($base) {
            $base();
            if ($extra) $extra();
            return $this->db->count_all_results();
        };
        return [
            'total' => $count(),
            'active' => $count(function () { $this->db->where('c.status', 'active'); }),
            'inactive' => $count(function () { $this->db->where('c.status', 'inactive'); }),
            'with_company' => $count(function () { $this->db->where('c.empresa IS NOT NULL')->where('c.empresa !=', ''); }),
            'with_email' => $count(function () { $this->db->where('c.email IS NOT NULL')->where('c.email !=', ''); }),
            'whatsapp' => $count(function () { $this->db->where('c.origen', 'whats app'); }),
        ];
    }

    // Verificar si el email existe
    public function email_exists($email, $exclude_id = null) {
        if ($exclude_id) {
            $this->db->where('id !=', $exclude_id);
        }
        $this->db->where('email', $email);
        return $this->db->count_all_results('clients') > 0;
    }

    // Obtener clientes activos
    public function get_active_clients($user_id = null) {
        $this->db->from('clients c');
        $this->db->where('c.status', 'active');
        if ($user_id !== null) {
            $this->db->where($this->assigned_clause('c', $user_id), null, false);
        }
        $this->db->order_by('c.nombre', 'ASC');
        return $this->db->get()->result();
    }

    // ==================== VENDEDORES ====================

    public function get_vendedores($client_id) {
        return $this->db->select('u.id, u.username, u.full_name')
            ->from('client_users cu')
            ->join('users u', 'u.id = cu.user_id')
            ->where('cu.client_id', $client_id)
            ->order_by('u.username', 'ASC')
            ->get()->result();
    }

    /** Reemplaza los vendedores asignados. El primero queda como vendedor principal. */
    public function set_vendedores($client_id, array $user_ids) {
        $user_ids = array_values(array_unique(array_filter(array_map('intval', $user_ids))));
        if (empty($user_ids)) return false;
        $this->db->trans_start();
        $this->db->where('client_id', $client_id)->delete('client_users');
        foreach ($user_ids as $uid) {
            $this->db->insert('client_users', ['client_id' => $client_id, 'user_id' => $uid]);
        }
        $this->db->where('id', $client_id)->update('clients', ['user_id' => $user_ids[0]]);
        $this->db->trans_complete();
        return $this->db->trans_status();
    }

    // ==================== CONTACTOS ====================

    public function get_contacts($client_id) {
        return $this->db->where('client_id', $client_id)
            ->order_by('is_primary', 'DESC')->order_by('nombre', 'ASC')
            ->get('client_contacts')->result();
    }

    public function get_contact($id) {
        return $this->db->where('id', $id)->get('client_contacts')->row();
    }

    /** Crea o actualiza un contacto; devuelve su id. */
    public function save_contact($client_id, $data, $contact_id = null) {
        $row = [
            'nombre' => $data['nombre'],
            'area' => $data['area'] ?? null,
            'telefono' => $data['telefono'] ?? null,
            'email' => $data['email'] ?? null,
            'is_primary' => !empty($data['is_primary']) ? 1 : 0,
        ];
        $this->db->trans_start();
        // Si es el primero de la compañía, será el principal
        if (!$contact_id && $this->db->where('client_id', $client_id)->count_all_results('client_contacts') === 0) {
            $row['is_primary'] = 1;
        }
        if ($row['is_primary']) {
            $this->db->where('client_id', $client_id)->update('client_contacts', ['is_primary' => 0]);
        }
        if ($contact_id) {
            $this->db->where('id', $contact_id)->where('client_id', $client_id)->update('client_contacts', $row);
        } else {
            $row['client_id'] = $client_id;
            $this->db->insert('client_contacts', $row);
            $contact_id = $this->db->insert_id();
        }
        $this->sync_primary_contact($client_id);
        $this->db->trans_complete();
        return $this->db->trans_status() ? $contact_id : false;
    }

    public function delete_contact($client_id, $contact_id) {
        $this->db->trans_start();
        $this->db->where('id', $contact_id)->where('client_id', $client_id)->delete('client_contacts');
        // Si se borró el principal, el siguiente pasa a serlo
        $has_primary = $this->db->where('client_id', $client_id)->where('is_primary', 1)->count_all_results('client_contacts');
        if (!$has_primary) {
            $next = $this->db->where('client_id', $client_id)->order_by('id', 'ASC')->limit(1)->get('client_contacts')->row();
            if ($next) $this->db->where('id', $next->id)->update('client_contacts', ['is_primary' => 1]);
        }
        $this->sync_primary_contact($client_id);
        $this->db->trans_complete();
        return $this->db->trans_status();
    }

    /**
     * Copia el contacto principal a clients.nombre / contacto / email, que es lo que
     * usan cotizaciones, pases de salida y PDFs.
     */
    public function sync_primary_contact($client_id) {
        $p = $this->db->where('client_id', $client_id)->where('is_primary', 1)->get('client_contacts')->row();
        if (!$p) return;
        $this->db->where('id', $client_id)->update('clients', [
            'nombre' => $p->nombre,
            'contacto' => (string) $p->telefono,
            'email' => (string) $p->email,
        ]);
    }

    // ==================== EQUIPOS ====================

    public function get_equipment($client_id) {
        return $this->db->where('client_id', $client_id)->order_by('created_at', 'DESC')->get('client_equipment')->result();
    }

    public function get_equipment_item($id) {
        return $this->db->where('id', $id)->get('client_equipment')->row();
    }

    public function save_equipment($client_id, $data, $id = null) {
        $data['client_id'] = $client_id;
        if ($id) {
            $this->db->where('id', $id)->where('client_id', $client_id)->update('client_equipment', $data);
            return $id;
        }
        $this->db->insert('client_equipment', $data);
        return $this->db->insert_id();
    }

    public function delete_equipment($client_id, $id) {
        return $this->db->where('id', $id)->where('client_id', $client_id)->delete('client_equipment');
    }

    // ==================== HISTORIAL ====================

    /**
     * Piezas de las cotizaciones emitidas al cliente (no se cuentan borradores).
     * $filters: status (sent|approved), search, brand, equipment_id
     */
    public function get_quoted_parts($client_id, $filters = []) {
        $this->db->select('qi.id, qi.quotation_id, qi.part_number, qi.description, qi.quantity, q.quotation_number, q.quotation_date, q.brand, q.status, q.equipment_id,
            ce.marca as equipo_marca, ce.modelo as equipo_modelo, ce.numero_serie as equipo_serie');
        $this->db->from('quotation_items qi');
        $this->db->join('quotations q', 'q.id = qi.quotation_id');
        $this->db->join('client_equipment ce', 'ce.id = q.equipment_id', 'left');
        $this->db->where('q.client_id', $client_id);
        $this->db->where_in('q.status', ['sent', 'approved']);
        if (!empty($filters['status'])) $this->db->where('q.status', $filters['status']);
        if (!empty($filters['brand'])) $this->db->where('q.brand', $filters['brand']);
        if (!empty($filters['equipment_id'])) $this->db->where('q.equipment_id', (int) $filters['equipment_id']);
        if (!empty($filters['search'])) {
            $this->db->group_start();
            $this->db->like('qi.part_number', $filters['search']);
            $this->db->or_like('qi.description', $filters['search']);
            $this->db->group_end();
        }
        $this->db->order_by('q.quotation_date', 'DESC')->order_by('qi.item_number', 'ASC');
        return $this->db->get()->result();
    }

    /** Resumen por marca: veces cotizada, piezas aprobadas y última solicitud. */
    public function get_brand_summary($client_id) {
        $sql = "SELECT q.brand,
                       COUNT(DISTINCT q.id) AS veces_cotizada,
                       COALESCE(SUM(CASE WHEN q.status = 'approved' THEN qi.quantity ELSE 0 END), 0) AS piezas_aprobadas,
                       MAX(q.quotation_date) AS ultima_solicitud
                FROM quotations q
                LEFT JOIN quotation_items qi ON qi.quotation_id = q.id
                WHERE q.client_id = ? AND q.status IN ('sent','approved') AND q.brand IS NOT NULL AND q.brand <> ''
                GROUP BY q.brand
                ORDER BY veces_cotizada DESC, piezas_aprobadas DESC";
        return $this->db->query($sql, [$client_id])->result();
    }

    public function get_history_stats($client_id) {
        $sql = "SELECT COALESCE(SUM(qi.quantity), 0) AS piezas_cotizadas,
                       COALESCE(SUM(CASE WHEN q.status = 'approved' THEN qi.quantity ELSE 0 END), 0) AS piezas_aprobadas
                FROM quotation_items qi JOIN quotations q ON q.id = qi.quotation_id
                WHERE q.client_id = ? AND q.status IN ('sent','approved')";
        return $this->db->query($sql, [$client_id])->row();
    }

    // ==================== UNIR CLIENTES ====================

    /**
     * Une $source_id dentro de $target_id: mueve contactos, vendedores, equipos,
     * cotizaciones, inventario y pases de salida, y elimina el registro origen.
     */
    public function merge_clients($source_id, $target_id) {
        $this->db->trans_start();
        $this->db->where('client_id', $source_id)->update('client_contacts', ['client_id' => $target_id, 'is_primary' => 0]);
        $this->db->query('INSERT IGNORE INTO client_users (client_id, user_id) SELECT ?, user_id FROM client_users WHERE client_id = ?', [$target_id, $source_id]);
        $this->db->where('client_id', $source_id)->delete('client_users');
        $this->db->where('client_id', $source_id)->update('client_equipment', ['client_id' => $target_id]);
        $this->db->where('client_id', $source_id)->update('quotations', ['client_id' => $target_id]);
        $this->db->where('client_id', $source_id)->update('inventory', ['client_id' => $target_id]);
        $this->db->where('client_id', $source_id)->update('exit_passes', ['client_id' => $target_id]);
        $this->db->where('id', $source_id)->delete('clients');
        $this->db->trans_complete();
        return $this->db->trans_status();
    }

    // ==================== CRÉDITO ====================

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

    // Obtener crédito disponible de un cliente
    public function get_available_credit($client_id) {
        $info = $this->get_credit_info($client_id);
        return $info ? $info['available_credit'] : 0;
    }

    // Obtener información completa de crédito (y flete) de un cliente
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
            'flete_autorizado' => (int) ($client->flete_autorizado ?? 0),
            'used_credit' => 0,
            'available_credit' => 0
        ];

        if ($client->credit_authorized && $client->credit_amount > 0) {
            $this->db->select_sum('total');
            $this->db->where('client_id', $client_id);
            $this->db->where('status', 'approved');
            $this->db->where('payment_terms', 'credito');
            $result = $this->db->get('quotations')->row();

            $credit_info['used_credit'] = $result->total ?? 0;
            $credit_info['available_credit'] = max(0, $client->credit_amount - $credit_info['used_credit']);
        }

        return $credit_info;
    }
}
