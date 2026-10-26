<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pdf_generator extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->helper(['url', 'form']);
        $this->load->library(['form_validation', 'session']);
        $this->load->model(['Quotation_model', 'Client_model', 'User_model', 'Quotation_image_model']);
    }

    /**
     * Generar PDF de cotización
     */
    public function quotation($quotation_id) {
        // Verificar sesión
        $logged_in = $this->session->userdata('logged_in');
        $user_id = $this->session->userdata('user_id');
        $user_role = $this->session->userdata('role');

        if (!$logged_in) {
            // Si no hay sesión, redirigir a login del backend
            redirect('login');
            return;
        }

        // Obtener datos de la cotización
        $quotation = $this->Quotation_model->get_quotation_by_id($quotation_id);
        
        if (!$quotation) {
            show_404();
        }

        // Regla de negocio:
        // - Rol "vendedor" solo puede ver sus propias cotizaciones
        if ($user_role === 'vendedor' && $user_id && $quotation->created_by != $user_id) {
            show_404();
        }
        
        // Obtener items de la cotización
        $items = $this->Quotation_model->get_quotation_items($quotation_id);
        
        // Obtener datos del cliente
        $client = $this->Client_model->get_client_by_id($quotation->client_id);
        
        // Validar que el cliente existe
        if (!$client) {
            show_404();
        }
        
        // Asegurar que created_by_name esté definido
        if (!isset($quotation->created_by_name) || empty($quotation->created_by_name)) {
            $quotation->created_by_name = 'Usuario no disponible';
        }
        
        // Obtener datos del asesor (usuario que creó la cotización)
        $advisor = $this->User_model->get_user_by_id($quotation->created_by);
        if (!$advisor) {
            $advisor = (object) [
                'full_name' => 'Asesor no disponible',
                'phone' => '',
                'email' => ''
            ];
        }
        
        // Obtener imágenes de la cotización
        $images = $this->Quotation_image_model->get_images_by_quotation($quotation_id);
        
        // Preparar datos para la vista
        $data = [
            'quotation' => $quotation,
            'client' => $client,
            'items' => $items,
            'advisor' => $advisor,
            'images' => $images,
            'page_title' => 'Cotización PDF - ' . $quotation->quotation_number
        ];
        
        // Cargar la vista del PDF
        $this->load->view('pdf/quotation_template', $data);
    }

    /**
     * Generar PDF de cotización con datos de ejemplo (para testing)
     * Factura de prueba con 20 items de construcción
     */
    public function test() {
        // Generar 20 items de construcción realistas
        $items = [];
        $subtotal = 0;
        
        $construction_items = [];
        for ($i = 1; $i <= 15; $i++) {
            $construction_items[] = ['desc' => 'Articulo de Prueba ' . $i, 'part' => 'ART-00' . $i, 'qty' => 1, 'price' => 25000.00, 'time' => '4 semanas'];
        }
        
        foreach ($construction_items as $index => $item) {
            $item_total = $item['qty'] * $item['price'];
            $subtotal += $item_total;
            
            $items[] = (object) [
                'item_number' => $index + 1,
                'description' => $item['desc'],
                'part_number' => $item['part'],
                'quantity' => $item['qty'],
                'unit_price' => $item['price'],
                'subtotal' => $item_total,
                'delivery_time' => $item['time']
            ];
        }
        
        $tax_rate = 16.00;
        $tax_amount = ($subtotal * $tax_rate) / 100;
        $total = $subtotal + $tax_amount;
        
        // Datos de ejemplo
        $data = [
            'quotation' => (object) [
                'id' => 999,
                'quotation_number' => 'G-0001',
                'quotation_date' => date('Y-m-d'),
                'validity_days' => 15,
                'currency' => 'MXN',
                'payment_terms' => '30 dias',
                'delivery_location' => 'OBRA: CONJUNTO HABITACIONAL LAS FLORES',
                'brand' => 'Caterpillar, Komatsu, Liebherr',
                'tax_rate' => $tax_rate,
                'subtotal' => $subtotal,
                'tax_amount' => $tax_amount,
                'total' => $total,
                'notes' => 'Cotización para equipos y materiales de construcción para el proyecto de conjunto habitacional. Todos los equipos incluyen garantía de 1 año. Los materiales están sujetos a disponibilidad en almacén.',
                'status' => 'draft',
                'created_at' => date('Y-m-d H:i:s'),
                'created_by_name' => 'Gonzalo Pérez'
            ],
            'client' => (object) [
                'id' => 1,
                'nombre' => 'Ing. Carlos Mendoza',
                'empresa' => 'CONSTRUCTORA DEL PACÍFICO S.A. DE C.V.',
                'contacto' => 'Ing. Carlos Mendoza',
                'email' => 'carlos.mendoza@constructora.com',
                'telefono' => '(777) 234-5678'
            ],
            'advisor' => (object) [
                'full_name' => 'Gonzalo Pérez',
                'phone' => '+52 777 123-4567',
                'email' => 'gonzalo@repase.mx'
            ],
            'items' => $items,
            'page_title' => 'Cotización PDF - G-0001'
        ];
        
        // Cargar la vista del PDF
        $this->load->view('pdf/quotation_template', $data);
    }

    /**
     * Generar Excel "SOLICITUD DE FACTURA" de una cotización (formato Sistema Opera)
     * Se descarga bajo demanda desde la columna Acciones del listado de cotizaciones.
     */
    public function quotation_excel($quotation_id) {
        // Verificar sesión
        $logged_in = $this->session->userdata('logged_in');
        $user_id = $this->session->userdata('user_id');
        $user_role = $this->session->userdata('role');

        if (!$logged_in) {
            redirect('login');
            return;
        }

        // Obtener datos de la cotización
        $quotation = $this->Quotation_model->get_quotation_by_id($quotation_id);
        if (!$quotation) {
            show_404();
        }

        // Regla de negocio: el vendedor solo puede ver sus propias cotizaciones
        if ($user_role === 'vendedor' && $user_id && $quotation->created_by != $user_id) {
            show_404();
        }

        $items = $this->Quotation_model->get_quotation_items($quotation_id);

        // Datos del cliente (para obtener el RFC registrado)
        $client = $this->Client_model->get_client_by_id($quotation->client_id);
        $rfc = ($client && !empty($client->rfc)) ? $client->rfc : 'RFC sin registro en sistema';

        // Empresa emisora seleccionada desde el front (?empresa=1|2|3)
        $empresas = [
            '1' => 'Refacciones partes y servicios para grúas industriales S.A de C.V',
            '2' => 'Comercializadora RGI S.A de C.V',
            '3' => 'Grupo de Soluciones Repase S.A de C.V',
        ];
        $empresa_key = (string) $this->input->get('empresa');
        $empresa_emisora = isset($empresas[$empresa_key]) ? $empresas[$empresa_key] : $empresas['2'];

        // Generar el Excel como HTML con formato (.xls) SIN PhpSpreadsheet.
        // Esto evita cargar vendor/autoload.php y funciona en cualquier versión de PHP (incl. 7.3).
        $esc = function ($v) { return htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8'); };
        $num = function ($n) { return number_format((float) $n, 2, '.', ''); }; // crudo: Excel lo formatea

        // Estilos en línea (Excel interpreta CSS básico)
        $sLabel  = 'background-color:#E7E6E6;font-weight:bold;border:1px solid #BFBFBF;';
        $sCell   = 'border:1px solid #BFBFBF;';
        $sYellow = 'background-color:#FFC000;font-weight:bold;border:1px solid #BFBFBF;';
        $sGreen  = 'background-color:#70AD47;color:#FFFFFF;font-weight:bold;text-align:center;border:1px solid #BFBFBF;';
        $sNum    = 'border:1px solid #BFBFBF;text-align:right;mso-number-format:"\#\,\#\#0\.00";';

        $fecha  = $quotation->quotation_date ? date('d/n/Y', strtotime($quotation->quotation_date)) : '';
        $asesor = isset($quotation->created_by_name) ? $quotation->created_by_name : '';
        $cliente_empresa = isset($quotation->client_company) ? $quotation->client_company : '';
        $cliente_nombre  = isset($quotation->client_name) ? $quotation->client_name : '';

        $html  = '<html xmlns:o="urn:schemas-microsoft-com:office:office" xmlns:x="urn:schemas-microsoft-com:office:excel" xmlns="http://www.w3.org/TR/REC-html40">';
        $html .= '<head><meta http-equiv="Content-Type" content="text/html; charset=UTF-8"></head><body>';
        $html .= '<table border="0" cellspacing="0" cellpadding="4" style="border-collapse:collapse;font-family:Calibri,Arial,sans-serif;font-size:10pt;">';
        $html .= '<colgroup>'
            . '<col style="width:120px"><col style="width:320px"><col style="width:130px"><col style="width:90px"><col style="width:70px"><col style="width:160px"><col style="width:120px">'
            . '</colgroup>';

        // Título
        $html .= '<tr><td colspan="7" style="background-color:#1F4E78;color:#FFFFFF;font-weight:bold;font-size:16pt;text-align:center;height:30px;">SOLICITUD DE FACTURA</td></tr>';
        $html .= '<tr><td colspan="7"></td></tr>';

        // Emisor
        $html .= '<tr>'
            . '<td style="' . $sLabel . '">EMPRESA</td>'
            . '<td colspan="3" style="' . $sCell . '">' . $esc($empresa_emisora) . '</td>'
            . '<td style="' . $sLabel . '">Fecha:</td>'
            . '<td colspan="2" style="' . $sCell . '">' . $esc($fecha) . '</td>'
            . '</tr>';
        $html .= '<tr>'
            . '<td></td><td colspan="3"></td>'
            . '<td style="' . $sLabel . '">Asesor:</td>'
            . '<td colspan="2" style="' . $sCell . '">' . $esc($asesor) . '</td>'
            . '</tr>';
        $html .= '<tr><td colspan="7"></td></tr>';

        // Información del cliente
        $html .= '<tr><td colspan="7" style="background-color:#D9E1F2;font-weight:bold;font-size:12pt;">INFORMACIÓN DEL CLIENTE</td></tr>';
        $html .= '<tr>'
            . '<td style="' . $sLabel . '">EMPRESA</td>'
            . '<td colspan="3" style="' . $sCell . '">' . $esc($cliente_empresa) . '</td>'
            . '<td style="' . $sLabel . '">CLIENTE</td>'
            . '<td colspan="2" style="' . $sCell . '">' . $esc($cliente_nombre) . '</td>'
            . '</tr>';
        $html .= '<tr>'
            . '<td style="' . $sLabel . '">RFC</td>'
            . '<td colspan="6" style="' . $sCell . '">' . $esc($rfc) . '</td>'
            . '</tr>';

        // Campos para facturación (amarillos, en blanco para captura manual)
        foreach (['CONDICIONES DE PAGO', 'USO DEL CFDI', 'FORMA DE PAGO', 'COMENTARIOS PARA LA FACTURA', 'MONEDA PARA LA FACTURA'] as $campo) {
            $html .= '<tr>'
                . '<td colspan="2" style="' . $sYellow . '">' . $campo . '</td>'
                . '<td colspan="5" style="' . $sCell . '"></td>'
                . '</tr>';
        }
        $html .= '<tr><td colspan="7"></td></tr>';

        // Encabezado de la tabla de items
        $html .= '<tr>'
            . '<td style="' . $sGreen . '">Item</td>'
            . '<td style="' . $sGreen . '">Descripción</td>'
            . '<td style="' . $sGreen . '">No. Parte</td>'
            . '<td style="' . $sYellow . 'text-align:center;">Clave SAT</td>'
            . '<td style="' . $sGreen . '">Qty</td>'
            . '<td style="' . $sGreen . '">Precio Unit. Proveedor</td>'
            . '<td style="' . $sGreen . '">Precio Total</td>'
            . '</tr>';

        // Filas de items
        $subtotal = 0;
        foreach ($items as $item) {
            $qty  = isset($item->quantity) ? (float) $item->quantity : 0;
            $unit = isset($item->unit_price) ? (float) $item->unit_price : 0;
            $lineTotal = isset($item->subtotal) ? (float) $item->subtotal : ($qty * $unit);
            $subtotal += $lineTotal;

            $html .= '<tr>'
                . '<td style="' . $sCell . 'text-align:center;">' . $esc(isset($item->item_number) ? $item->item_number : '') . '</td>'
                . '<td style="' . $sCell . '">' . $esc(isset($item->description) ? $item->description : '') . '</td>'
                . '<td style="' . $sCell . '">' . $esc(isset($item->part_number) ? $item->part_number : '') . '</td>'
                . '<td style="' . $sCell . '"></td>'
                . '<td style="' . $sCell . 'text-align:center;">' . $esc(rtrim(rtrim(number_format($qty, 2, '.', ''), '0'), '.')) . '</td>'
                . '<td style="' . $sNum . '">' . $num($unit) . '</td>'
                . '<td style="' . $sNum . '">' . $num($lineTotal) . '</td>'
                . '</tr>';
        }

        // Totales
        $html .= '<tr>'
            . '<td colspan="5"></td>'
            . '<td style="' . $sCell . 'font-weight:bold;text-align:right;">Subtotal:</td>'
            . '<td style="' . $sNum . 'font-weight:bold;">' . $num($subtotal) . '</td>'
            . '</tr>';
        $html .= '<tr>'
            . '<td colspan="5"></td>'
            . '<td style="' . $sCell . 'font-weight:bold;text-align:right;">TOTAL:</td>'
            . '<td style="' . $sNum . 'font-weight:bold;">' . $num($subtotal) . '</td>'
            . '</tr>';

        $html .= '</table></body></html>';

        // Descargar como Excel (.xls) — Excel abre este HTML con formato directamente
        $filename = 'Solicitud_Factura_' . preg_replace('/[^A-Za-z0-9_\-]/', '', $quotation->quotation_number) . '.xls';
        if (ob_get_length()) {
            ob_end_clean();
        }
        header('Content-Type: application/vnd.ms-excel; charset=UTF-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Cache-Control: no-cache, no-store, must-revalidate');
        header('Pragma: no-cache');
        header('Expires: 0');
        echo $html;
        exit;
    }
}
