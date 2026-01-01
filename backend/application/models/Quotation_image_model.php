<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Quotation_image_model extends CI_Model {

    public function __construct() {
        parent::__construct();
        $this->load->database();
    }

    /**
     * Obtener todas las imágenes de una cotización
     */
    public function get_images_by_quotation($quotation_id) {
        $this->db->select('*');
        $this->db->from('quotation_images');
        $this->db->where('quotation_id', $quotation_id);
        $this->db->order_by('upload_date', 'ASC');
        
        return $this->db->get()->result();
    }

    /**
     * Guardar información de una imagen
     */
    public function save_image($data) {
        log_message('debug', 'Saving image data: ' . json_encode($data));
        $result = $this->db->insert('quotation_images', $data);
        
        if ($result) {
            log_message('debug', 'Image saved successfully for quotation_id: ' . $data['quotation_id']);
        } else {
            log_message('error', 'Failed to save image for quotation_id: ' . $data['quotation_id']);
            log_message('error', 'DB Error: ' . $this->db->_error_message());
            log_message('error', 'Query: ' . $this->db->last_query());
        }
        
        return $result;
    }

    /**
     * Eliminar una imagen
     */
    public function delete_image($id, $user_id = null, &$error_message = null) {
        try {
            // Obtener información de la imagen
            $image = $this->get_image_by_id($id);
            
            if (!$image) {
                $error_message = "Imagen con ID $id no encontrada en la base de datos";
                log_message('error', 'Delete image failed: ' . $error_message);
                return false;
            }

            // Si se especifica user_id, verificar que la imagen pertenezca a una cotización del usuario
            if ($user_id !== null) {
                $this->db->select('q.created_by');
                $this->db->from('quotation_images qi');
                $this->db->join('quotations q', 'qi.quotation_id = q.id');
                $this->db->where('qi.id', $id);
                $this->db->where('q.created_by', $user_id);
                
                $result = $this->db->get()->row();
                if (!$result) {
                    $error_message = "No tienes permisos para eliminar esta imagen (ID: $id)";
                    log_message('error', 'Delete image failed: ' . $error_message);
                    return false;
                }
            }

            // Eliminar archivo físico
            if (file_exists($image->image_path)) {
                if (!unlink($image->image_path)) {
                    $error_message = "No se pudo eliminar el archivo físico: {$image->image_path}";
                    log_message('error', 'Delete image failed: ' . $error_message);
                    return false;
                }
                log_message('debug', 'Physical file deleted: ' . $image->image_path);
            } else {
                log_message('warning', 'Physical file not found (will delete DB record anyway): ' . $image->image_path);
            }

            // Eliminar registro de la base de datos
            $this->db->where('id', $id);
            $result = $this->db->delete('quotation_images');
            
            if (!$result) {
                $db_error = $this->db->error();
                $error_message = "Error de base de datos al eliminar imagen ID $id: " . $db_error['message'];
                log_message('error', 'Delete image failed: ' . $error_message);
                log_message('error', 'DB Error Code: ' . $db_error['code']);
                return false;
            }
            
            log_message('debug', 'Image deleted successfully from database: ID ' . $id);
            return true;
            
        } catch (Exception $e) {
            $error_message = "Excepción al eliminar imagen ID $id: " . $e->getMessage();
            log_message('error', 'Delete image exception: ' . $error_message);
            return false;
        }
    }

    /**
     * Obtener imagen por ID
     */
    public function get_image_by_id($id) {
        $this->db->select('*');
        $this->db->from('quotation_images');
        $this->db->where('id', $id);
        
        return $this->db->get()->row();
    }

    /**
     * Eliminar todas las imágenes de una cotización
     */
    public function delete_images_by_quotation($quotation_id) {
        // Obtener todas las imágenes de la cotización
        $images = $this->get_images_by_quotation($quotation_id);
        
        // Eliminar archivos físicos
        foreach ($images as $image) {
            if (file_exists($image->image_path)) {
                unlink($image->image_path);
            }
        }

        // Eliminar registros de la base de datos
        $this->db->where('quotation_id', $quotation_id);
        return $this->db->delete('quotation_images');
    }

    /**
     * Contar imágenes de una cotización
     */
    public function count_images_by_quotation($quotation_id) {
        $this->db->where('quotation_id', $quotation_id);
        return $this->db->count_all_results('quotation_images');
    }
}
