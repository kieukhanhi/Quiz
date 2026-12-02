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
|	https://codeigniter.com/user_guide/general/routing.html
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
$route['default_controller'] = 'dashboard';
$route['404_override'] = '';
$route['translate_uri_dashes'] = FALSE;

$route['quizzes'] = 'quizzes';
$route['quizzes/settime/(:num)/(:num)/(:num)'] = 'quizzes/settime/$1/$2/$3';
$route['check/(:num)'] = 'check/index/$1';
#============= ADMIN ================== 
$route['admin'] = 'admin/dashboard';
$route['admin/quizzes_cate/(keyword|search|filter|sort|page|status).*'] = 'admin/quizzes_cate';
$route['admin/quizzes_exam/(keyword|search|filter|sort|page|status).*'] = 'admin/quizzes_exam';
$route['admin/quizzes_bank/(keyword|search|filter|sort|page|status).*'] = 'admin/quizzes_bank';
#======================================
$route['admin/quizzes_cate/(keyword|search|filter|sort|page|status).*'] = 'admin/quizzes_cate';
$route['admin/passport_quizz/(keyword|search|filter|sort|page|status).*'] = 'admin/passport_quizz';
$route['admin/passport_result/(keyword|search|filter|sort|page|year|time1|time2|feedback).*'] = 'admin/passport_result';
$route['admin/passport_result/export/(keyword|search|filter|sort|page|year|time1|time2|feedback).*'] = 'admin/passport_result/export';
#======================================
$route['admin/evaluations/(keyword|search|filter|sort|page|status).*'] = 'admin/evaluations';
#======================================
$route['admin/attitude/(keyword|search|filter|sort|page|status).*'] = 'admin/attitude';
$route['admin/attitude_criterias/(keyword|search|filter|sort|page|status).*'] = 'admin/attitude_criterias';
$route['admin/attitude_results/(keyword|search|filter|sort|page|status).*'] = 'admin/attitude_results';
#======================================
$route['admin/user/(keyword|search|filter|sort|page|status).*'] = 'admin/user';
#======================================
$route['admin/performances/(keyword|search|filter|sort|page|status).*'] = 'admin/performances';
#======================================
$route['admin/email/(keyword|search|filter|sort|page|status).*'] = 'admin/email';
#======================================
$route['admin/report/(keyword|search|filter|sort|page|status).*'] = 'admin/report';
