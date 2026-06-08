<?php
defined('BASEPATH') OR exit('No direct script access allowed');

 
$route['404_override'] = '';
$route['translate_uri_dashes'] = FALSE;

$route['dashboard'] = 'dashboard/index';

$route['blogs']                = 'blog/index';
$route['blogs/list_ajax']      = 'blog/list_ajax';
$route['blogs/store']          = 'blog/store';
$route['blogs/edit/(:num)']    = 'blog/edit/$1';
$route['blogs/update/(:num)']  = 'blog/update/$1';
$route['blogs/delete/(:num)']  = 'blog/delete/$1';



$route['auth/login']         = 'Auth/login';
$route['auth/login_post']    = 'Auth/login_post';
$route['auth/register']      = 'Auth/register';
$route['auth/register_post'] = 'Auth/register_post';
$route['auth/logout']        = 'Auth/logout';
$route['default_controller'] = 'Auth/login';