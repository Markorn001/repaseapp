<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Clients extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->helper(['url', 'form']);
        $this->load->library(['form_validation', 'session']);
        $this->load->model('Client_model');
        
        // Verificar si está logueado
        if (!$this->session->userdata('logged_in')) {
            redirect('login');
        }
    }

    // Función personalizada para validar email único
    public function email_unique_check($email) {
        // Para edición, obtener el ID de la URL
        $exclude_id = $this->uri->segment(3); // Para edición (clients/edit/ID)
        
        if ($this->Client_model->email_exists($email, $exclude_id)) {
            $this->form_validation->set_message('email_unique_check', 'El email ya existe en el sistema');
            return FALSE;
        }
        return TRUE;
    }

    public function index() {
        $user_role = $this->session->userdata('role');
        $user_id = $this->session->userdata('user_id');
        
        // Los administradores pueden ver todos los clientes, los vendedores solo los suyos
        if ($user_role === 'admin') {
            $data['clients'] = $this->Client_model->get_all_clients();
            $data['stats'] = $this->Client_model->get_client_stats();
        } else {
            $data['clients'] = $this->Client_model->get_clients_by_user($user_id);
            $data['stats'] = $this->Client_model->get_client_stats($user_id);
        }
        
        $data['title'] = 'Gestión de Clientes';
        $data['user_role'] = $user_role;
        
        $this->load->view('clients/index', $data);
    }

    public function create() {
        if ($this->input->method() === 'post') {
            $user_id = $this->session->userdata('user_id');
            
            // Validar formulario
            $this->form_validation->set_rules('nombre', 'Nombre', 'required|min_length[3]|max_length[100]');
            $this->form_validation->set_rules('empresa', 'Empresa', 'max_length[150]');
            $this->form_validation->set_rules('contacto', 'Contacto', 'max_length[20]');
            $this->form_validation->set_rules('email', 'Email', 'valid_email|max_length[100]');
            $this->form_validation->set_rules('origen', 'Origen', 'max_length[50]');
            $this->form_validation->set_rules('observaciones', 'Observaciones', 'max_length[500]');
            // Direcciones de envío (opcionales)
            $this->form_validation->set_rules('shipping_address_1', 'Dirección de envío 1', 'max_length[2000]');
            $this->form_validation->set_rules('shipping_address_2', 'Dirección de envío 2', 'max_length[2000]');
            $this->form_validation->set_rules('preferred_shipping_address', 'Dirección de envío preferida', 'in_list[1,2]');
            
            // Validar campos de crédito solo para admin/supervisor
            $user_role = $this->session->userdata('role');
            if ($user_role === 'admin' || $user_role === 'supervisor') {
                $this->form_validation->set_rules('credit_amount', 'Monto de Crédito', 'numeric|greater_than_equal_to[0]');
            }
            
            // Validar email único
            $this->form_validation->set_rules('email', 'Email', 'callback_email_unique_check');
            
            if ($this->form_validation->run() == FALSE) {
                $user_role = $this->session->userdata('role');
                
                // Cargar lista de vendedores para administradores y supervisores
                if ($user_role === 'admin' || $user_role === 'supervisor') {
                    $this->load->model('User_model');
                    $data['vendedores'] = $this->User_model->get_users_by_role('vendedor');
                }
                
                $data['title'] = 'Crear Cliente';
                $this->load->view('clients/create', $data);
            } else {
                $user_role = $this->session->userdata('role');
                $user_id = $this->session->userdata('user_id');
                
                $client_data = [
                    'nombre' => $this->input->post('nombre'),
                    'empresa' => $this->input->post('empresa'),
                    'contacto' => $this->input->post('contacto'),
                    'email' => $this->input->post('email'),
                    'origen' => $this->input->post('origen'),
                    'observaciones' => $this->input->post('observaciones'),
                    'shipping_address_1' => $this->input->post('shipping_address_1') ?: null,
                    'shipping_address_2' => $this->input->post('shipping_address_2') ?: null,
                    'preferred_shipping_address' => $this->input->post('preferred_shipping_address') ?: null
                ];
                
                // Agregar campos de crédito solo para admin/supervisor
                if ($user_role === 'admin' || $user_role === 'supervisor') {
                    $client_data['credit_authorized'] = $this->input->post('credit_authorized') ? 1 : 0;
                    $client_data['credit_amount'] = $this->input->post('credit_amount') ?: null;
                    if ($client_data['credit_authorized']) {
                        $client_data['credit_authorized_by'] = $user_id;
                        $client_data['credit_authorized_at'] = date('Y-m-d H:i:s');
                    }
                }
                
                // Asignar vendedor si es administrador o supervisor y se seleccionó uno
                if (($user_role === 'admin' || $user_role === 'supervisor') && $this->input->post('assigned_vendedor')) {
                    $client_data['user_id'] = $this->input->post('assigned_vendedor');
                } else {
                    // Si no se asigna específicamente, usar el usuario actual
                    $client_data['user_id'] = $user_id;
                }
                
                if ($this->Client_model->create_client($client_data, $user_id)) {
                    $this->session->set_flashdata('success', 'Cliente creado exitosamente');
                    redirect('clients');
                } else {
                    $this->session->set_flashdata('error', 'Error al crear el cliente');
                    redirect('clients/create');
                }
            }
        } else {
            $user_role = $this->session->userdata('role');
            
            // Cargar lista de vendedores para administradores y supervisores
            if ($user_role === 'admin' || $user_role === 'supervisor') {
                $this->load->model('User_model');
                $data['vendedores'] = $this->User_model->get_users_by_role('vendedor');
            }
            
            $data['title'] = 'Crear Cliente';
            $this->load->view('clients/create', $data);
        }
    }

    public function edit($id = null) {
        if (!$id) {
            redirect('clients');
        }
        
        $user_role = $this->session->userdata('role');
        $user_id = $this->session->userdata('user_id');
        
        // Verificar permisos: los vendedores solo pueden editar sus propios clientes
        if ($user_role === 'admin' || $user_role === 'supervisor') {
            $client = $this->Client_model->get_client_by_id($id);
        } else {
            $client = $this->Client_model->get_client_by_id($id, $user_id);
        }
        
        if (!$client) {
            $this->session->set_flashdata('error', 'Cliente no encontrado o no tienes permisos para editarlo');
            redirect('clients');
        }
        
        if ($this->input->method() === 'post') {
            // Validar formulario
            $this->form_validation->set_rules('nombre', 'Nombre', 'required|min_length[3]|max_length[100]');
            $this->form_validation->set_rules('empresa', 'Empresa', 'max_length[150]');
            $this->form_validation->set_rules('contacto', 'Contacto', 'max_length[20]');
            $this->form_validation->set_rules('email', 'Email', 'valid_email|max_length[100]');
            $this->form_validation->set_rules('origen', 'Origen', 'max_length[50]');
            $this->form_validation->set_rules('observaciones', 'Observaciones', 'max_length[500]');
            // Direcciones de envío (opcionales)
            $this->form_validation->set_rules('shipping_address_1', 'Dirección de envío 1', 'max_length[2000]');
            $this->form_validation->set_rules('shipping_address_2', 'Dirección de envío 2', 'max_length[2000]');
            $this->form_validation->set_rules('preferred_shipping_address', 'Dirección de envío preferida', 'in_list[1,2]');
            
            // Validar campos de crédito solo para admin/supervisor
            $user_role = $this->session->userdata('role');
            if ($user_role === 'admin' || $user_role === 'supervisor') {
                $this->form_validation->set_rules('credit_amount', 'Monto de Crédito', 'numeric|greater_than_equal_to[0]');
            }
            
            // Validar email único (excluyendo el cliente actual)
            $this->form_validation->set_rules('email', 'Email', 'callback_email_unique_check');
            
            if ($this->form_validation->run() == FALSE) {
                $user_role = $this->session->userdata('role');
                
                // Cargar lista de vendedores para administradores y supervisores
                if ($user_role === 'admin' || $user_role === 'supervisor') {
                    $this->load->model('User_model');
                    $data['vendedores'] = $this->User_model->get_users_by_role('vendedor');
                }
                
                $data['client'] = $client;
                $data['title'] = 'Editar Cliente';
                $this->load->view('clients/edit', $data);
            } else {
                $user_role = $this->session->userdata('role');
                
                $client_data = [
                    'empresa' => $this->input->post('empresa'),
                    'contacto' => $this->input->post('contacto'),
                    'origen' => $this->input->post('origen'),
                    'observaciones' => $this->input->post('observaciones'),
                    'status' => $this->input->post('status'),
                    'shipping_address_1' => $this->input->post('shipping_address_1') ?: null,
                    'shipping_address_2' => $this->input->post('shipping_address_2') ?: null,
                    'preferred_shipping_address' => $this->input->post('preferred_shipping_address') ?: null
                ];

                // Solo admin/supervisor pueden editar nombre y email una vez guardado
                if ($user_role === 'admin' || $user_role === 'supervisor') {
                    $client_data['nombre'] = $this->input->post('nombre');
                    $client_data['email'] = $this->input->post('email');
                }
                
                // Agregar campos de crédito solo para admin/supervisor
                if ($user_role === 'admin' || $user_role === 'supervisor') {
                    $client_data['credit_authorized'] = $this->input->post('credit_authorized') ? 1 : 0;
                    $client_data['credit_amount'] = $this->input->post('credit_amount') ?: null;
                    if ($client_data['credit_authorized'] && !$client->credit_authorized_by) {
                        // Solo actualizar si no había sido autorizado antes
                        $client_data['credit_authorized_by'] = $user_id;
                        $client_data['credit_authorized_at'] = date('Y-m-d H:i:s');
                    }
                }
                
                // Permitir cambio de vendedor solo para administradores y supervisores
                if (($user_role === 'admin' || $user_role === 'supervisor') && $this->input->post('assigned_vendedor')) {
                    $client_data['user_id'] = $this->input->post('assigned_vendedor');
                }
                
                // Verificar permisos para actualizar
                if ($user_role === 'admin') {
                    $result = $this->Client_model->update_client($id, $client_data);
                } else {
                    $result = $this->Client_model->update_client($id, $client_data, $user_id);
                }
                
                if ($result) {
                    $this->session->set_flashdata('success', 'Cliente actualizado exitosamente');
                    redirect('clients');
                } else {
                    $this->session->set_flashdata('error', 'Error al actualizar el cliente');
                    redirect('clients/edit/' . $id);
                }
            }
        } else {
            $user_role = $this->session->userdata('role');
            
            // Cargar lista de vendedores para administradores y supervisores
            if ($user_role === 'admin' || $user_role === 'supervisor') {
                $this->load->model('User_model');
                $data['vendedores'] = $this->User_model->get_users_by_role('vendedor');
            }
            
            $data['client'] = $client;
            $data['title'] = 'Editar Cliente';
            $this->load->view('clients/edit', $data);
        }
    }

    public function delete($id = null) {
        if (!$id) {
            redirect('clients');
        }
        
        $user_role = $this->session->userdata('role');
        $user_id = $this->session->userdata('user_id');
        
        // Vendedores no pueden eliminar clientes
        if ($user_role === 'vendedor') {
            $this->session->set_flashdata('error', 'No tienes permisos para eliminar clientes');
            redirect('clients');
        }
        
        // Verificar permisos para eliminar
        if ($user_role === 'admin' || $user_role === 'supervisor') {
            $result = $this->Client_model->delete_client($id);
        } else {
            $result = $this->Client_model->delete_client($id, $user_id);
        }
        
        if ($result) {
            $this->session->set_flashdata('success', 'Cliente eliminado exitosamente');
        } else {
            $this->session->set_flashdata('error', 'Error al eliminar el cliente o no tienes permisos');
        }
        
        redirect('clients');
    }

    public function change_status($id = null, $status = null) {
        if (!$id || !$status) {
            redirect('clients');
        }
        
        $user_role = $this->session->userdata('role');
        $user_id = $this->session->userdata('user_id');
        
        // Verificar permisos para cambiar estado
        if ($user_role === 'admin') {
            $result = $this->Client_model->change_client_status($id, $status);
        } else {
            $result = $this->Client_model->change_client_status($id, $status, $user_id);
        }
        
        if ($result) {
            $status_text = ($status == 'active') ? 'activado' : 'desactivado';
            $this->session->set_flashdata('success', "Cliente $status_text exitosamente");
        } else {
            $this->session->set_flashdata('error', 'Error al cambiar el estado del cliente o no tienes permisos');
        }
        
        redirect('clients');
    }

    public function search() {
        $search_term = $this->input->get('q');
        $user_role = $this->session->userdata('role');
        $user_id = $this->session->userdata('user_id');
        
        // Obtener estadísticas siempre (para mostrar en la vista)
        if ($user_role === 'admin') {
            $data['stats'] = $this->Client_model->get_client_stats();
        } else {
            $data['stats'] = $this->Client_model->get_client_stats($user_id);
        }
        
        if ($search_term) {
            // Los administradores pueden buscar en todos los clientes, los vendedores solo en los suyos
            if ($user_role === 'admin') {
                $data['clients'] = $this->Client_model->search_clients($search_term);
            } else {
                $data['clients'] = $this->Client_model->search_clients($search_term, $user_id);
            }
            $data['search_term'] = $search_term;
        } else {
            // Si no hay término de búsqueda, mostrar todos los clientes del usuario
            if ($user_role === 'admin') {
                $data['clients'] = $this->Client_model->get_all_clients();
            } else {
                $data['clients'] = $this->Client_model->get_clients_by_user($user_id);
            }
            $data['search_term'] = '';
        }
        
        $data['title'] = 'Búsqueda de Clientes';
        $data['user_role'] = $user_role;
        
        $this->load->view('clients/search', $data);
    }

    public function view($id = null) {
        if (!$id) {
            redirect('clients');
        }
        
        $user_role = $this->session->userdata('role');
        $user_id = $this->session->userdata('user_id');
        
        // Verificar permisos: los vendedores solo pueden ver sus propios clientes
        if ($user_role === 'admin') {
            $client = $this->Client_model->get_client_by_id($id);
        } else {
            $client = $this->Client_model->get_client_by_id($id, $user_id);
        }
        
        if (!$client) {
            $this->session->set_flashdata('error', 'Cliente no encontrado o no tienes permisos para verlo');
            redirect('clients');
        }
        
        $data['client'] = $client;
        $data['title'] = 'Ver Cliente';
        
        $this->load->view('clients/view', $data);
    }
}
