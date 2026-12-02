<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$route['default_controller'] = 'welcome';
$route['404_override'] = '';
$route['translate_uri_dashes'] = FALSE;

$route['login'] = 'auth/login';
$route['auth/login'] = 'auth/login';
$route['auth/proses_login'] = 'auth/proses_login';
$route['logout'] = 'auth/logout';
$route['auth/logout'] = 'auth/logout';
$route['admin'] = 'admin/index';