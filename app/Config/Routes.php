<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');
$routes->get('politica-cookies', 'Home::cookiesPolicy');
$routes->get('politica-privacidad', 'Home::privacyPolicy');
$routes->get('aviso-legal', 'Home::legalNotice');
$routes->get('admin', 'Admin::index', ['filter' => 'auth']);
$routes->post('admin/tour/complete', 'Admin::completeTour', ['filter' => 'auth']);
$routes->get('admin/profile', 'Admin::profile', ['filter' => 'auth']);
$routes->post('admin/profile/save', 'Admin::saveProfile', ['filter' => 'auth']);
$routes->post('admin/profile/delete', 'Admin::deleteAccount', ['filter' => 'auth']);
$routes->get('admin/dashboard', 'Admin::dashboard', ['filter' => 'auth:superadmin']);
$routes->get('admin/users', 'Admin::users', ['filter' => 'auth:superadmin']);
$routes->post('admin/users/save', 'Admin::saveUser', ['filter' => 'auth:superadmin']);
$routes->post('admin/users/toggle', 'Admin::toggleUserBlock', ['filter' => 'auth:superadmin']);
$routes->get('admin/analytics', 'Admin::analytics', ['filter' => 'auth:superadmin']);
$routes->get('admin/methodology', 'AdminMethodology::index', ['filter' => 'auth:superadmin']);
$routes->post('admin/methodology/save', 'AdminMethodology::save', ['filter' => 'auth:superadmin']);
$routes->post('admin/methodology/toggle', 'AdminMethodology::toggleActive', ['filter' => 'auth:superadmin']);
$routes->post('admin/methodology/reorder', 'AdminMethodology::reorder', ['filter' => 'auth:superadmin']);
$routes->post('admin/methodology/delete', 'AdminMethodology::delete', ['filter' => 'auth:superadmin']);
$routes->get('admin/settings', 'AdminSettings::index', ['filter' => 'auth:superadmin']);
$routes->post('admin/settings/save', 'AdminSettings::save', ['filter' => 'auth:superadmin']);
$routes->get('admin/cms', 'AdminCms::index', ['filter' => 'auth:superadmin']);
$routes->post('admin/cms/save', 'AdminCms::save', ['filter' => 'auth:superadmin']);
$routes->post('admin/cms/toggle', 'AdminCms::toggle', ['filter' => 'auth:superadmin']);
$routes->post('admin/cms/reorder', 'AdminCms::reorder', ['filter' => 'auth:superadmin']);
$routes->post('admin/cms/upload', 'AdminCms::upload', ['filter' => 'auth:superadmin']);
$routes->get('logout', 'Api\Auth::logout');

$routes->group('api', ['namespace' => 'App\Controllers\Api'], static function (RouteCollection $routes): void {
    $routes->post('generate', 'Generate::index');
    $routes->get('history', 'History::index');
    $routes->post('history', 'History::action');
    $routes->post('analytics/track', 'Analytics::track');
    $routes->post('consent', 'Consent::save');
    $routes->post('auth/login', 'Auth::login');
    $routes->post('auth/register', 'Auth::register');
    $routes->post('auth/logout', 'Auth::logout');
});
