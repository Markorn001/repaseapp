<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Modelo de Permisos
 * 
 * Gestiona los permisos de acceso al menú por rol de usuario.
 * Los permisos se almacenan en la tabla role_permissions en la base de datos.
 */
class Permission_model extends CI_Model {

    private $table = 'role_permissions';

    public function __construct() {
        parent::__construct();
        $this->load->database();
    }

    /**
     * Obtener todos los permisos de un rol específico
     * 
     * @param string $role Rol del usuario (admin, supervisor, vendedor)
     * @return array Permisos del rol en formato clave => valor booleano
     */
    public function get_permissions_by_role($role) {
        $query = $this->db->select('permission_key, has_access')
                          ->from($this->table)
                          ->where('role', $role)
                          ->get();

        $permissions = [];
        
        if ($query->num_rows() > 0) {
            foreach ($query->result() as $row) {
                $permissions[$row->permission_key] = (bool) $row->has_access;
            }
        }

        return $permissions;
    }

    /**
     * Obtener todos los permisos de todos los roles
     * 
     * @return array Permisos agrupados por rol
     */
    public function get_all_permissions() {
        $query = $this->db->select('role, permission_key, has_access')
                          ->from($this->table)
                          ->order_by("FIELD(role, 'admin', 'supervisor', 'vendedor')", '', FALSE)
                          ->order_by('permission_key', 'ASC')
                          ->get();

        $permissions = [
            'admin' => [],
            'supervisor' => [],
            'vendedor' => []
        ];

        if ($query->num_rows() > 0) {
            foreach ($query->result() as $row) {
                $permissions[$row->role][$row->permission_key] = (bool) $row->has_access;
            }
        }

        return $permissions;
    }

    /**
     * Verificar si un rol tiene acceso a un permiso específico
     * 
     * @param string $role Rol del usuario
     * @param string $permission_key Clave del permiso
     * @return bool true si tiene acceso, false si no
     */
    public function has_permission($role, $permission_key) {
        $query = $this->db->select('has_access')
                          ->from($this->table)
                          ->where('role', $role)
                          ->where('permission_key', $permission_key)
                          ->get();

        if ($query->num_rows() > 0) {
            return (bool) $query->row()->has_access;
        }

        // Por defecto, denegar acceso si no existe el permiso
        return false;
    }

    /**
     * Actualizar un permiso específico
     * 
     * @param string $role Rol del usuario
     * @param string $permission_key Clave del permiso
     * @param bool $has_access true para permitir, false para denegar
     * @return bool true si se actualizó correctamente
     */
    public function update_permission($role, $permission_key, $has_access) {
        $data = [
            'has_access' => $has_access ? 1 : 0,
            'updated_at' => date('Y-m-d H:i:s')
        ];

        // Intentar actualizar primero
        $this->db->where('role', $role)
                 ->where('permission_key', $permission_key)
                 ->update($this->table, $data);

        // Si no existe, insertar
        if ($this->db->affected_rows() === 0) {
            $data['role'] = $role;
            $data['permission_key'] = $permission_key;
            $data['created_at'] = date('Y-m-d H:i:s');
            return $this->db->insert($this->table, $data);
        }

        return true;
    }

    /**
     * Actualizar múltiples permisos de todos los roles
     * 
     * @param array $permissions Array de permisos agrupados por rol
     * @return bool true si se actualizaron correctamente
     */
    public function update_all_permissions($permissions) {
        $this->db->trans_start(); // Iniciar transacción

        foreach ($permissions as $role => $role_permissions) {
            foreach ($role_permissions as $permission_key => $has_access) {
                $this->update_permission($role, $permission_key, $has_access);
            }
        }

        $this->db->trans_complete(); // Completar transacción

        return $this->db->trans_status();
    }

    /**
     * Resetear permisos a los valores por defecto
     * 
     * @return bool true si se resetearon correctamente
     */
    public function reset_to_defaults() {
        $this->db->trans_start();

        // Borrar todos los permisos existentes
        $this->db->truncate($this->table);

        // Permisos por defecto
        $default_permissions = [
            // Admin - acceso completo
            ['role' => 'admin', 'permission_key' => 'dashboard', 'has_access' => 1],
            ['role' => 'admin', 'permission_key' => 'quotations', 'has_access' => 1],
            ['role' => 'admin', 'permission_key' => 'orders', 'has_access' => 1],
            ['role' => 'admin', 'permission_key' => 'inventory', 'has_access' => 1],
            ['role' => 'admin', 'permission_key' => 'exit_passes', 'has_access' => 1],
            ['role' => 'admin', 'permission_key' => 'brands', 'has_access' => 1],
            ['role' => 'admin', 'permission_key' => 'clients', 'has_access' => 1],
            ['role' => 'admin', 'permission_key' => 'suppliers', 'has_access' => 1],
            ['role' => 'admin', 'permission_key' => 'mis_documentos', 'has_access' => 1],
            ['role' => 'admin', 'permission_key' => 'mis_documentos_edit', 'has_access' => 1],
            ['role' => 'admin', 'permission_key' => 'settings', 'has_access' => 1],

            // Supervisor - casi todo excepto settings
            ['role' => 'supervisor', 'permission_key' => 'dashboard', 'has_access' => 1],
            ['role' => 'supervisor', 'permission_key' => 'quotations', 'has_access' => 1],
            ['role' => 'supervisor', 'permission_key' => 'orders', 'has_access' => 1],
            ['role' => 'supervisor', 'permission_key' => 'inventory', 'has_access' => 1],
            ['role' => 'supervisor', 'permission_key' => 'exit_passes', 'has_access' => 1],
            ['role' => 'supervisor', 'permission_key' => 'brands', 'has_access' => 1],
            ['role' => 'supervisor', 'permission_key' => 'clients', 'has_access' => 1],
            ['role' => 'supervisor', 'permission_key' => 'suppliers', 'has_access' => 1],
            ['role' => 'supervisor', 'permission_key' => 'mis_documentos', 'has_access' => 1],
            ['role' => 'supervisor', 'permission_key' => 'mis_documentos_edit', 'has_access' => 1],
            ['role' => 'supervisor', 'permission_key' => 'settings', 'has_access' => 0],

            // Vendedor - limitado
            ['role' => 'vendedor', 'permission_key' => 'dashboard', 'has_access' => 1],
            ['role' => 'vendedor', 'permission_key' => 'quotations', 'has_access' => 1],
            ['role' => 'vendedor', 'permission_key' => 'orders', 'has_access' => 1],
            ['role' => 'vendedor', 'permission_key' => 'inventory', 'has_access' => 1],
            ['role' => 'vendedor', 'permission_key' => 'exit_passes', 'has_access' => 1],
            ['role' => 'vendedor', 'permission_key' => 'brands', 'has_access' => 0],
            ['role' => 'vendedor', 'permission_key' => 'clients', 'has_access' => 1],
            ['role' => 'vendedor', 'permission_key' => 'suppliers', 'has_access' => 0],
            ['role' => 'vendedor', 'permission_key' => 'mis_documentos', 'has_access' => 1],
            ['role' => 'vendedor', 'permission_key' => 'mis_documentos_edit', 'has_access' => 0],
            ['role' => 'vendedor', 'permission_key' => 'settings', 'has_access' => 0],
        ];

        $this->db->insert_batch($this->table, $default_permissions);

        $this->db->trans_complete();

        return $this->db->trans_status();
    }

    /**
     * Obtener la lista de todos los permisos disponibles
     * 
     * @return array Lista de claves de permisos únicos
     */
    public function get_available_permissions() {
        $query = $this->db->select('DISTINCT permission_key')
                          ->from($this->table)
                          ->order_by('permission_key', 'ASC')
                          ->get();

        $permissions = [];
        if ($query->num_rows() > 0) {
            foreach ($query->result() as $row) {
                $permissions[] = $row->permission_key;
            }
        }

        return $permissions;
    }

    /**
     * Obtener estadísticas de permisos
     * 
     * @return array Estadísticas de permisos por rol
     */
    public function get_permission_stats() {
        $query = $this->db->select('
                role,
                COUNT(*) as total_permissions,
                SUM(has_access) as granted_permissions,
                (COUNT(*) - SUM(has_access)) as denied_permissions
            ')
            ->from($this->table)
            ->group_by('role')
            ->order_by("FIELD(role, 'admin', 'supervisor', 'vendedor')", '', FALSE)
            ->get();

        return $query->result_array();
    }
}
