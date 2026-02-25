<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/*
| -------------------------------------------------------------------------
| URI ROUTING
| -------------------------------------------------------------------------
| This file lets you re-map URI requests to specific controller functions.
|
| Typically there is a one-to-one relationship between a URL string
| and its corresponding controller class/method. The segments in a
| URL normally follow this pattern:
|
|	example.com/class/method/id/
|
| In some instances, however, you may want to remap this relationship
| so that a different class/function is called than the one
| corresponding to the URL.
|
| Please see the user guide for complete details:
|
|	https://codeigniter.com/userguide3/general/routing.html
|
| -------------------------------------------------------------------------
| RESERVED ROUTES
| -------------------------------------------------------------------------
|
| There are three reserved routes:
|
|	$route['default_controller'] = 'welcome';
|
| This route indicates which controller class should be loaded if the
| URI contains no data. In the above example, the "welcome" class
| would be loaded.
|
|	$route['404_override'] = 'errors/page_missing';
|
| This route will tell the Router which controller/method to use if those
| provided in the URL cannot be matched to a valid route.
|
|	$route['translate_uri_dashes'] = FALSE;
|
| This is not exactly a route, but allows you to automatically route
| controller and method names that contain dashes. '-' isn't a valid
| class or method name character, so it requires translation.
| When you set this option to TRUE, it will replace ALL dashes in the
| controller and method URI segments.
|
| Examples:	my-controller/index	-> my_controller/index
|		my-controller/my-method	-> my_controller/my_method
*/
$route['default_controller'] = 'welcome';
$route['404_override'] = '';
$route['translate_uri_dashes'] = TRUE;

// Rutas para PDF Generator
$route['pdf_generator/quotation/(:num)'] = 'pdf_generator/quotation/$1';
$route['pdf_generator/test'] = 'pdf_generator/test';

// Rutas para notas internas de cotizaciones (API)
$route['cotizaciones/(:num)/notes']['GET'] = 'cotizaciones/get_notes/$1';
$route['cotizaciones/(:num)/notes']['POST'] = 'cotizaciones/save_notes/$1';

// =====================================================
// Rutas para API de Permisos
// =====================================================
$route['api/permissions']['OPTIONS'] = 'permissions/index';                // Preflight requests
$route['api/permissions']['GET'] = 'permissions/index';                    // Obtener todos los permisos
$route['api/permissions']['PUT'] = 'permissions/update';                   // Actualizar permisos
$route['api/permissions/my']['OPTIONS'] = 'permissions/my_permissions';
$route['api/permissions/my']['GET'] = 'permissions/my_permissions';        // Obtener permisos del usuario actual
$route['api/permissions/role/(:any)']['OPTIONS'] = 'permissions/by_role/$1';
$route['api/permissions/role/(:any)']['GET'] = 'permissions/by_role/$1';   // Obtener permisos por rol
$route['api/permissions/check']['OPTIONS'] = 'permissions/check';
$route['api/permissions/check']['POST'] = 'permissions/check';             // Verificar permiso específico
$route['api/permissions/reset']['OPTIONS'] = 'permissions/reset';
$route['api/permissions/reset']['POST'] = 'permissions/reset';             // Resetear a valores por defecto
$route['api/permissions/stats']['OPTIONS'] = 'permissions/stats';
$route['api/permissions/stats']['GET'] = 'permissions/stats';              // Estadísticas de permisos
$route['api/permissions/available']['OPTIONS'] = 'permissions/available';
$route['api/permissions/available']['GET'] = 'permissions/available';      // Listar permisos disponibles
