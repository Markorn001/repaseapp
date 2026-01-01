<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Brands extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->helper(['url', 'form']);
        $this->load->library(['form_validation', 'session']);
        $this->load->model('Brand_model');
        
        // Verificar si está logueado
        if (!$this->session->userdata('logged_in')) {
            redirect('login');
        }
    }

    public function index() {
        $data['brands'] = $this->Brand_model->get_all_brands();
        $data['stats'] = $this->Brand_model->get_brand_stats();
        $data['title'] = 'Gestión de Marcas';
        
        $this->load->view('brands/index', $data);
    }

    public function create() {
        if ($this->input->method() === 'post') {
            // Validar formulario
            $this->form_validation->set_rules('name', 'Nombre de la Marca', 'required|min_length[2]|max_length[100]|is_unique[brands.name]');
            $this->form_validation->set_rules('description', 'Descripción', 'max_length[500]');
            
            if ($this->form_validation->run() == FALSE) {
                $data['title'] = 'Crear Marca';
                $this->load->view('brands/create', $data);
            } else {
                $brand_data = [
                    'name' => $this->input->post('name'),
                    'description' => $this->input->post('description'),
                    'created_by' => $this->session->userdata('user_id')
                ];
                
                if ($this->Brand_model->create_brand($brand_data)) {
                    $this->session->set_flashdata('success', 'Marca creada exitosamente');
                    redirect('brands');
                } else {
                    $this->session->set_flashdata('error', 'Error al crear la marca');
                    redirect('brands/create');
                }
            }
        } else {
            $data['title'] = 'Crear Marca';
            $this->load->view('brands/create', $data);
        }
    }

    public function edit($id = null) {
        if (!$id) {
            redirect('brands');
        }
        
        $brand = $this->Brand_model->get_brand_by_id($id);
        
        if (!$brand) {
            $this->session->set_flashdata('error', 'Marca no encontrada');
            redirect('brands');
        }
        
        if ($this->input->method() === 'post') {
            // Validar formulario
            $this->form_validation->set_rules('name', 'Nombre de la Marca', 'required|min_length[2]|max_length[100]');
            $this->form_validation->set_rules('description', 'Descripción', 'max_length[500]');
            
            // Verificar unicidad excluyendo el ID actual
            if ($this->Brand_model->name_exists($this->input->post('name'), $id)) {
                $this->form_validation->set_rules('name', 'Nombre de la Marca', 'is_unique[brands.name]');
            }
            
            if ($this->form_validation->run() == FALSE) {
                $data['brand'] = $brand;
                $data['title'] = 'Editar Marca';
                $this->load->view('brands/edit', $data);
            } else {
                $brand_data = [
                    'name' => $this->input->post('name'),
                    'description' => $this->input->post('description'),
                    'status' => $this->input->post('status')
                ];
                
                if ($this->Brand_model->update_brand($id, $brand_data)) {
                    $this->session->set_flashdata('success', 'Marca actualizada exitosamente');
                    redirect('brands');
                } else {
                    $this->session->set_flashdata('error', 'Error al actualizar la marca');
                    redirect('brands/edit/' . $id);
                }
            }
        } else {
            $data['brand'] = $brand;
            $data['title'] = 'Editar Marca';
            $this->load->view('brands/edit', $data);
        }
    }

    public function delete($id = null) {
        if (!$id) {
            redirect('brands');
        }
        
        if ($this->Brand_model->delete_brand($id)) {
            $this->session->set_flashdata('success', 'Marca eliminada exitosamente');
        } else {
            $this->session->set_flashdata('error', 'Error al eliminar la marca');
        }
        
        redirect('brands');
    }

    public function change_status($id = null, $status = null) {
        if (!$id || !$status) {
            redirect('brands');
        }
        
        if ($this->Brand_model->change_brand_status($id, $status)) {
            $status_text = ($status == 'active') ? 'activada' : 'desactivada';
            $this->session->set_flashdata('success', "Marca $status_text exitosamente");
        } else {
            $this->session->set_flashdata('error', 'Error al cambiar el estado de la marca');
        }
        
        redirect('brands');
    }

    public function search() {
        $search_term = $this->input->get('q');
        
        // Obtener estadísticas siempre
        $data['stats'] = $this->Brand_model->get_brand_stats();
        
        if ($search_term) {
            $data['brands'] = $this->Brand_model->search_brands($search_term);
            $data['search_term'] = $search_term;
        } else {
            $data['brands'] = $this->Brand_model->get_all_brands();
            $data['search_term'] = '';
        }
        
        $data['title'] = 'Búsqueda de Marcas';
        
        $this->load->view('brands/search', $data);
    }

    public function view($id = null) {
        if (!$id) {
            redirect('brands');
        }
        
        $brand = $this->Brand_model->get_brand_by_id($id);
        
        if (!$brand) {
            $this->session->set_flashdata('error', 'Marca no encontrada');
            redirect('brands');
        }
        
        $data['brand'] = $brand;
        $data['title'] = 'Ver Marca';
        
        $this->load->view('brands/view', $data);
    }

    // Método AJAX para crear marca desde el formulario de proveedores
    public function create_ajax() {
        if (!$this->input->is_ajax_request()) {
            $this->output->set_status_header(400);
            echo json_encode(['success' => false, 'message' => 'Solicitud inválida']);
            return;
        }

        if ($this->input->method() !== 'post') {
            $this->output->set_status_header(405);
            echo json_encode(['success' => false, 'message' => 'Método no permitido']);
            return;
        }

        // Validar formulario
        $this->form_validation->set_rules('name', 'Nombre de la Marca', 'required|min_length[2]|max_length[100]|is_unique[brands.name]');
        $this->form_validation->set_rules('description', 'Descripción', 'max_length[500]');
        
        if ($this->form_validation->run() == FALSE) {
            $errors = $this->form_validation->error_array();
            $this->output->set_status_header(400);
            echo json_encode([
                'success' => false,
                'message' => 'Error de validación',
                'errors' => $errors
            ]);
            return;
        }

        $brand_data = [
            'name' => $this->input->post('name'),
            'description' => $this->input->post('description'),
            'created_by' => $this->session->userdata('user_id')
        ];
        
        if ($this->Brand_model->create_brand($brand_data)) {
            // Obtener la marca recién creada
            $new_brand = $this->Brand_model->get_brand_by_name($brand_data['name']);
            
            $this->output->set_content_type('application/json');
            echo json_encode([
                'success' => true,
                'message' => 'Marca creada exitosamente',
                'brand' => [
                    'id' => $new_brand->id,
                    'name' => $new_brand->name,
                    'description' => $new_brand->description
                ]
            ]);
        } else {
            $this->output->set_status_header(500);
            echo json_encode([
                'success' => false,
                'message' => 'Error al crear la marca'
            ]);
        }
    }
}

