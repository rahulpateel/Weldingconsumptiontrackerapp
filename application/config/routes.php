<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$route['default_controller'] = 'auth';
$route['404_override'] = '';
$route['translate_uri_dashes'] = FALSE;

$route['login'] = 'auth/login';
$route['logout'] = 'auth/logout';
$route['dashboard'] = 'dashboard/index';

// Masters
$route['masters/(:any)'] = 'masters/$1';

// Welding
$route['welding'] = 'welding/index';
$route['welding/(:any)'] = 'welding/$1';

// Reports
$route['reports'] = 'reports/index';
$route['reports/(:any)'] = 'reports/$1';
