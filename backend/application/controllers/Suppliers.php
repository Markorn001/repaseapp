<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Suppliers extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->helper(['url', 'form']);
        $this->load->library(['form_validation', 'session']);
        $this->load->model('Supplier_model');
        $this->load->model('Brand_model');
        
        // Verificar si está logueado
        if (!$this->session->userdata('logged_in')) {
            redirect('login');
        }
    }

    public function index() {
        $data['suppliers'] = $this->Supplier_model->get_all_suppliers();
        $data['stats'] = $this->Supplier_model->get_supplier_stats();
        $data['title'] = 'Gestión de Proveedores';
        
        $this->load->view('suppliers/index', $data);
    }

    public function create() {
        if ($this->input->method() === 'post') {
            // Validar formulario
            $this->form_validation->set_rules('company_name', 'Nombre de Empresa', 'required|min_length[3]|max_length[200]');
            $this->form_validation->set_rules('contact_name', 'Nombre de Contacto', 'max_length[150]');
            $this->form_validation->set_rules('email_1', 'Email Principal', 'valid_email|max_length[100]');
            $this->form_validation->set_rules('email_2', 'Email Secundario', 'valid_email|max_length[100]');
            $this->form_validation->set_rules('email_3', 'Email Adicional', 'valid_email|max_length[100]');
            $this->form_validation->set_rules('phone', 'Teléfono', 'max_length[20]');
            $this->form_validation->set_rules('city', 'Ciudad', 'max_length[100]');
            $this->form_validation->set_rules('state', 'Estado', 'max_length[100]');
            $this->form_validation->set_rules('country', 'País', 'required|max_length[100]');
            $this->form_validation->set_rules('website', 'Página Web', 'valid_url|max_length[255]');
            $this->form_validation->set_rules('rfc', 'RFC', 'max_length[20]');
            $this->form_validation->set_rules('notes', 'Notas', 'max_length[2000]');
            
            if ($this->form_validation->run() == FALSE) {
                $data['title'] = 'Crear Proveedor';
                $data['brands'] = $this->Brand_model->get_active_brands();
                $this->load->view('suppliers/create', $data);
            } else {
                // Procesar marcas (viene como string separado por comas)
                $brands_string = $this->input->post('brands') ?: '';
                
                $supplier_data = [
                    'company_name' => $this->input->post('company_name'),
                    'contact_name' => $this->input->post('contact_name'),
                    'email_1' => $this->input->post('email_1'),
                    'email_2' => $this->input->post('email_2'),
                    'email_3' => $this->input->post('email_3'),
                    'phone' => $this->input->post('phone'),
                    'city' => $this->input->post('city'),
                    'state' => $this->input->post('state'),
                    'country' => $this->input->post('country'),
                    'website' => $this->input->post('website'),
                    'rfc' => $this->input->post('rfc'),
                    'brands' => $brands_string,
                    'notes' => $this->input->post('notes'),
                    'created_by' => $this->session->userdata('user_id')
                ];
                
                if ($this->Supplier_model->create_supplier($supplier_data)) {
                    $this->session->set_flashdata('success', 'Proveedor creado exitosamente');
                    redirect('suppliers');
                } else {
                    $this->session->set_flashdata('error', 'Error al crear el proveedor');
                    redirect('suppliers/create');
                }
            }
        } else {
            $data['title'] = 'Crear Proveedor';
            $data['brands'] = $this->Brand_model->get_active_brands();
            $this->load->view('suppliers/create', $data);
        }
    }

    public function edit($id = null) {
        if (!$id) {
            redirect('suppliers');
        }
        
        $supplier = $this->Supplier_model->get_supplier_by_id($id);
        
        if (!$supplier) {
            $this->session->set_flashdata('error', 'Proveedor no encontrado');
            redirect('suppliers');
        }
        
        if ($this->input->method() === 'post') {
            // Validar formulario
            $this->form_validation->set_rules('company_name', 'Nombre de Empresa', 'required|min_length[3]|max_length[200]');
            $this->form_validation->set_rules('contact_name', 'Nombre de Contacto', 'max_length[150]');
            $this->form_validation->set_rules('email_1', 'Email Principal', 'valid_email|max_length[100]');
            $this->form_validation->set_rules('email_2', 'Email Secundario', 'valid_email|max_length[100]');
            $this->form_validation->set_rules('email_3', 'Email Adicional', 'valid_email|max_length[100]');
            $this->form_validation->set_rules('phone', 'Teléfono', 'max_length[20]');
            $this->form_validation->set_rules('city', 'Ciudad', 'max_length[100]');
            $this->form_validation->set_rules('state', 'Estado', 'max_length[100]');
            $this->form_validation->set_rules('country', 'País', 'required|max_length[100]');
            $this->form_validation->set_rules('website', 'Página Web', 'valid_url|max_length[255]');
            $this->form_validation->set_rules('rfc', 'RFC', 'max_length[20]');
            $this->form_validation->set_rules('notes', 'Notas', 'max_length[2000]');
            
            if ($this->form_validation->run() == FALSE) {
                $data['supplier'] = $supplier;
                $data['title'] = 'Editar Proveedor';
                $data['brands'] = $this->Brand_model->get_active_brands();
                $this->load->view('suppliers/edit', $data);
            } else {
                // Procesar marcas (viene como string separado por comas)
                $brands_string = $this->input->post('brands') ?: '';
                
                $supplier_data = [
                    'company_name' => $this->input->post('company_name'),
                    'contact_name' => $this->input->post('contact_name'),
                    'email_1' => $this->input->post('email_1'),
                    'email_2' => $this->input->post('email_2'),
                    'email_3' => $this->input->post('email_3'),
                    'phone' => $this->input->post('phone'),
                    'city' => $this->input->post('city'),
                    'state' => $this->input->post('state'),
                    'country' => $this->input->post('country'),
                    'website' => $this->input->post('website'),
                    'rfc' => $this->input->post('rfc'),
                    'status' => $this->input->post('status'),
                    'brands' => $brands_string,
                    'notes' => $this->input->post('notes')
                ];
                
                if ($this->Supplier_model->update_supplier($id, $supplier_data)) {
                    $this->session->set_flashdata('success', 'Proveedor actualizado exitosamente');
                    redirect('suppliers');
                } else {
                    $this->session->set_flashdata('error', 'Error al actualizar el proveedor');
                    redirect('suppliers/edit/' . $id);
                }
            }
        } else {
            $data['supplier'] = $supplier;
            $data['title'] = 'Editar Proveedor';
            $data['brands'] = $this->Brand_model->get_active_brands();
            $this->load->view('suppliers/edit', $data);
        }
    }

    public function delete($id = null) {
        if (!$id) {
            redirect('suppliers');
        }
        
        if ($this->Supplier_model->delete_supplier($id)) {
            $this->session->set_flashdata('success', 'Proveedor eliminado exitosamente');
        } else {
            $this->session->set_flashdata('error', 'Error al eliminar el proveedor');
        }
        
        redirect('suppliers');
    }

    public function change_status($id = null, $status = null) {
        if (!$id || !$status) {
            redirect('suppliers');
        }
        
        if ($this->Supplier_model->change_supplier_status($id, $status)) {
            $status_text = ($status == 'active') ? 'activado' : 'desactivado';
            $this->session->set_flashdata('success', "Proveedor $status_text exitosamente");
        } else {
            $this->session->set_flashdata('error', 'Error al cambiar el estado del proveedor');
        }
        
        redirect('suppliers');
    }

    public function search() {
        $search_term = $this->input->get('q');
        
        // Obtener estadísticas siempre
        $data['stats'] = $this->Supplier_model->get_supplier_stats();
        
        if ($search_term) {
            $data['suppliers'] = $this->Supplier_model->search_suppliers($search_term);
            $data['search_term'] = $search_term;
        } else {
            $data['suppliers'] = $this->Supplier_model->get_all_suppliers();
            $data['search_term'] = '';
        }
        
        $data['title'] = 'Búsqueda de Proveedores';
        
        $this->load->view('suppliers/search', $data);
    }

    public function view($id = null) {
        if (!$id) {
            redirect('suppliers');
        }
        
        $supplier = $this->Supplier_model->get_supplier_by_id($id);
        
        if (!$supplier) {
            $this->session->set_flashdata('error', 'Proveedor no encontrado');
            redirect('suppliers');
        }
        
        $data['supplier'] = $supplier;
        $data['title'] = 'Ver Proveedor';
        
        $this->load->view('suppliers/view', $data);
    }
}

