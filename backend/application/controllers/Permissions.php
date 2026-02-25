<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Controlador de API de Permisos (Sin JWT - Usa Sesiones PHP)
 * 
 * Endpoints para gestionar permisos de usuario basados en roles.
 * Usa sesiones PHP nativas para autenticación.
 */
class Permissions extends CI_Controller {

    public function __construct() {
        // Handle OPTIONS preflight requests BEFORE parent::__construct()
        // This must be done before any output is sent
        if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
            $origin = isset($_SERVER['HTTP_ORIGIN']) ? $_SERVER['HTTP_ORIGIN'] : '';
            $allowed_origins = [
                'http://localhost:5173', 
                'http://localhost:3000', 
                'http://localhost:5174',
                'https://repase.mx'
            ];
            
            if (in_array($origin, $allowed_origins) || (!empty($origin) && strpos($origin, 'repase.mx') !== false)) {
                header('Access-Control-Allow-Origin: ' . $origin);
            } else if (!empty($origin) && (strpos($origin, 'localhost') !== false || strpos($origin, '127.0.0.1') !== false)) {
                header('Access-Control-Allow-Origin: ' . $origin);
            }
            
            header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
            header('Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With');
            header('Access-Control-Allow-Credentials: true');
            header('Access-Control-Max-Age: 86400');
            http_response_code(200);
            exit();
        }
        
        parent::__construct();
        $this->load->model('Permission_model');
        $this->load->library('session');
        
        // Configurar CORS headers for all requests
        $this->set_cors_headers();
    }
    
    /**
     * Set CORS headers
     */
    private function set_cors_headers() {
        $origin = isset($_SERVER['HTTP_ORIGIN']) ? $_SERVER['HTTP_ORIGIN'] : '';
        $allowed_origins = [
            'http://localhost:5173', 
            'http://localhost:3000', 
            'http://localhost:5174',
            'https://repase.mx'
        ];
        
        if (in_array($origin, $allowed_origins) || (!empty($origin) && strpos($origin, 'repase.mx') !== false)) {
            header('Access-Control-Allow-Origin: ' . $origin);
        } else if (!empty($origin)) {
            // For development, allow the origin if it's a localhost variant
            if (strpos($origin, 'localhost') !== false || strpos($origin, '127.0.0.1') !== false) {
                header('Access-Control-Allow-Origin: ' . $origin);
            }
        }
        
        header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
        header('Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With');
        header('Access-Control-Allow-Credentials: true');
        header('Access-Control-Max-Age: 86400'); // Cache preflight for 24 hours
    }

    /**
     * Verificar si el usuario está autenticado
     */
    private function is_authenticated() {
        $logged_in = $this->session->userdata('logged_in');
        $user_id = $this->session->userdata('user_id');
        return $logged_in && !empty($user_id);
    }

    /**
     * Obtener el usuario actual de la sesión
     */
    private function get_current_user() {
        if (!$this->is_authenticated()) {
            return null;
        }
        
        return [
            'id' => $this->session->userdata('user_id'),
            'role' => $this->session->userdata('role') ?? 'vendedor',
            'username' => $this->session->userdata('username') ?? ''
        ];
    }

    /**
     * Verificar autenticación y que el usuario sea admin
     */
    private function verify_admin() {
        $user = $this->get_current_user();
        
        if (!$user) {
            http_response_code(401);
            echo json_encode(['success' => false, 'message' => 'No autorizado - Debes iniciar sesión']);
            exit();
        }

        if ($user['role'] !== 'admin') {
            http_response_code(403);
            echo json_encode(['success' => false, 'message' => 'Solo los administradores pueden gestionar permisos']);
            exit();
        }

        return $user;
    }

    /**
     * Verificar autenticación (cualquier rol)
     */
    private function verify_user() {
        $user = $this->get_current_user();
        
        if (!$user) {
            http_response_code(401);
            echo json_encode(['success' => false, 'message' => 'No autorizado - Debes iniciar sesión']);
            exit();
        }

        return $user;
    }

    /**
     * GET /api/permissions
     * Obtener todos los permisos de todos los roles
     * Solo para admin
     */
    public function index() {
        $this->verify_admin();

        try {
            $permissions = $this->Permission_model->get_all_permissions();

            echo json_encode([
                'success' => true,
                'data' => $permissions
            ]);
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode([
                'success' => false,
                'message' => 'Error al obtener permisos: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * GET /api/permissions/role/{role}
     * Obtener permisos de un rol específico
     * Cualquier usuario autenticado puede ver permisos de su propio rol
     * 
     * @param string $role Rol del usuario
     */
    public function by_role($role = null) {
        $user = $this->verify_user();

        // Solo admin puede ver permisos de otros roles
        if ($user['role'] !== 'admin' && $user['role'] !== $role) {
            http_response_code(403);
            echo json_encode([
                'success' => false,
                'message' => 'No tienes permiso para ver estos permisos'
            ]);
            return;
        }

        if (!$role) {
            http_response_code(400);
            echo json_encode([
                'success' => false,
                'message' => 'Rol no especificado'
            ]);
            return;
        }

        try {
            $permissions = $this->Permission_model->get_permissions_by_role($role);

            echo json_encode([
                'success' => true,
                'data' => $permissions
            ]);
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode([
                'success' => false,
                'message' => 'Error al obtener permisos: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * GET /api/permissions/my
     * Obtener permisos del usuario actual
     */
    public function my_permissions() {
        $user = $this->verify_user();

        try {
            $permissions = $this->Permission_model->get_permissions_by_role($user['role']);

            echo json_encode([
                'success' => true,
                'data' => $permissions,
                'role' => $user['role']
            ]);
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode([
                'success' => false,
                'message' => 'Error al obtener permisos: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * POST /api/permissions/check
     * Verificar si el usuario actual tiene un permiso específico
     * 
     * Body: { "permission": "clients" }
     */
    public function check() {
        $user = $this->verify_user();

        $input = json_decode(file_get_contents('php://input'), true);
        $permission = $input['permission'] ?? null;

        if (!$permission) {
            http_response_code(400);
            echo json_encode([
                'success' => false,
                'message' => 'Permiso no especificado'
            ]);
            return;
        }

        try {
            $has_access = $this->Permission_model->has_permission($user['role'], $permission);

            echo json_encode([
                'success' => true,
                'has_access' => $has_access,
                'permission' => $permission,
                'role' => $user['role']
            ]);
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode([
                'success' => false,
                'message' => 'Error al verificar permiso: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * PUT /api/permissions
     * Actualizar todos los permisos
     * Solo para admin
     * 
     * Body: {
     *   "admin": { "dashboard": true, ... },
     *   "supervisor": { "dashboard": true, ... },
     *   "vendedor": { "dashboard": true, ... }
     * }
     */
    public function update() {
        $this->verify_admin();

        $input = json_decode(file_get_contents('php://input'), true);

        if (!$input || !is_array($input)) {
            http_response_code(400);
            echo json_encode([
                'success' => false,
                'message' => 'Datos de permisos inválidos'
            ]);
            return;
        }

        try {
            $result = $this->Permission_model->update_all_permissions($input);

            if ($result) {
                echo json_encode([
                    'success' => true,
                    'message' => 'Permisos actualizados correctamente'
                ]);
            } else {
                http_response_code(500);
                echo json_encode([
                    'success' => false,
                    'message' => 'Error al actualizar permisos'
                ]);
            }
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode([
                'success' => false,
                'message' => 'Error al actualizar permisos: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * POST /api/permissions/reset
     * Resetear permisos a valores por defecto
     * Solo para admin
     */
    public function reset() {
        $this->verify_admin();

        try {
            $result = $this->Permission_model->reset_to_defaults();

            if ($result) {
                echo json_encode([
                    'success' => true,
                    'message' => 'Permisos reseteados a valores por defecto'
                ]);
            } else {
                http_response_code(500);
                echo json_encode([
                    'success' => false,
                    'message' => 'Error al resetear permisos'
                ]);
            }
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode([
                'success' => false,
                'message' => 'Error al resetear permisos: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * GET /api/permissions/stats
     * Obtener estadísticas de permisos
     * Solo para admin
     */
    public function stats() {
        $this->verify_admin();

        try {
            $stats = $this->Permission_model->get_permission_stats();

            echo json_encode([
                'success' => true,
                'data' => $stats
            ]);
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode([
                'success' => false,
                'message' => 'Error al obtener estadísticas: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * GET /api/permissions/available
     * Obtener lista de permisos disponibles
     */
    public function available() {
        $this->verify_user();

        try {
            $permissions = $this->Permission_model->get_available_permissions();

            echo json_encode([
                'success' => true,
                'data' => $permissions
            ]);
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode([
                'success' => false,
                'message' => 'Error al obtener permisos disponibles: ' . $e->getMessage()
            ]);
        }
    }
}
