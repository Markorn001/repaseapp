<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Settings_model extends CI_Model {

    public function __construct() {
        parent::__construct();
        $this->load->database();
    }

    /**
     * Obtener un valor de configuración por su clave.
     * @return string|null El valor almacenado, o null si no existe.
     */
    public function get($key) {
        $this->db->where('setting_key', $key);
        $row = $this->db->get('settings')->row();
        return $row ? $row->setting_value : null;
    }

    /**
     * Guardar (insertar o actualizar) un valor de configuración.
     */
    public function set($key, $value) {
        $existing = $this->get($key);
        if ($existing === null) {
            return $this->db->insert('settings', [
                'setting_key'   => $key,
                'setting_value' => $value
            ]);
        }
        $this->db->where('setting_key', $key);
        return $this->db->update('settings', [
            'setting_value' => $value,
            'updated_at'    => date('Y-m-d H:i:s')
        ]);
    }

    /**
     * Remitente por defecto de los Pases de Salida (Refacciones).
     */
    public function default_exit_pass_sender() {
        return [
            'company'  => 'Refacciones Partes y Servicios para Grúas Industriales',
            'rfc'      => 'RPS120125LT7',
            'address1' => 'Calle San Jerónimo 207 interior 4, Colonia Tlaltenango',
            'address2' => 'Cuernavaca, Morelos, México CP: 62170',
            'phone'    => '777 365 3336',
        ];
    }

    /**
     * Obtener el remitente de Pases de Salida como arreglo asociativo,
     * combinando lo guardado con los valores por defecto.
     */
    public function get_exit_pass_sender() {
        $defaults = $this->default_exit_pass_sender();
        $stored = $this->get('exit_pass_sender');
        if (!$stored) {
            return $defaults;
        }
        $decoded = json_decode($stored, true);
        if (!is_array($decoded)) {
            return $defaults;
        }
        return array_merge($defaults, $decoded);
    }
}
