<?php
defined('BASEPATH') or exit('No direct script access allowed');


$route['sitemap.xml'] = 'sitemap';

$route['default_controller'] = 'welcome';
$route['(:any)'] = 'welcome/$1';
$route['404_override'] = '';
$route['translate_uri_dashes'] = true;
$route['privacy-policy'] = 'welcome/privacy_policy';