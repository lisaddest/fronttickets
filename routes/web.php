<?php
// Rutas públicas
$router->get('/', 'HomeController@index');
$router->post('/', 'HomeController@store');

// Rutas de autenticación
$router->get('/login', 'AuthController@showLogin');
$router->post('/login', 'AuthController@login');
$router->get('/logout', 'AuthController@logout');

// Rutas de administración
$router->get('/admin', 'AdminController@dashboard');
$router->get('/admin/estadisticas', 'AdminController@statistics');
$router->get('/admin/solicitudes', 'AdminController@tickets');

// Rutas de tickets
$router->post('/admin/tickets/update-status', 'TicketController@updateStatus');
$router->get('/admin/tickets/{id}', 'TicketController@show');
$router->get('/admin/tickets/{id}/edit', 'TicketController@edit');
$router->post('/admin/tickets/{id}/update', 'TicketController@update');
$router->post('/admin/tickets/{id}/delete', 'TicketController@delete');

// Rutas de actividades
$router->get('/admin/activities', 'ActivityController@index');
$router->post('/admin/activities', 'ActivityController@store');
$router->get('/admin/activities/download-excel', 'ActivityController@downloadExcel');

// Rutas de tablets
$router->get('/admin/tablets', 'TabletController@index');
$router->post('/admin/tablets', 'TabletController@store');
$router->get('/admin/tablets/download-word/{id}', 'TabletController@downloadWord');
?>
