<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$route['default_controller'] = 'welcome';
$route['404_override'] = '';
$route['translate_uri_dashes'] = FALSE;

// API ROUTE
// $route['api/signin'] = 'api/signin/index';
// $route['api/signup'] = 'api/signin/index';
$route['oauth'] = 'OAuth/index';
$route['oauth/callback'] = 'OAuth/callback';
$route['api/oauth/callback'] = 'OAuth/callback';
$route['unsubscribe'] = 'api/unsubscribe/index';
