<?php
$router->get('/login', 'App\Controllers\AuthController@showLoginForm');
$router->post('/login', 'App\Controllers\AuthController@login');
$router->get('/logout', 'App\Controllers\AuthController@logout');
$router->mount('', function() use ($router) {
    $router->before('GET|POST', '/(admin/.*|boards/.*|language/.*|^$)', function() {
        auth_check();
    });
    // $router->get('/', 'App\Controllers\HomeController@index');
    $router->get('/', 'App\Controllers\AuthController@login');

    $router->get('/admin/dashboard', 'App\Controllers\Admin\DashboardController@index');
    $router->get('/boards/{id}', 'App\Controllers\BoardController@show');
    $router->get('/admin/projects', 'App\Controllers\Admin\BoardController@index');
    $router->get('/admin/projects/create', 'App\Controllers\Admin\BoardController@create');
    $router->post('/admin/projects/store', 'App\Controllers\Admin\BoardController@store');
    $router->get('/admin/projects/edit/{id}', 'App\Controllers\Admin\BoardController@edit');
    $router->post('/admin/projects/update/{id}', 'App\Controllers\Admin\BoardController@update');
    $router->post('/admin/projects/delete/{id}', 'App\Controllers\Admin\BoardController@destroy');
    $router->get('/admin/projects/show/{id}', 'App\Controllers\Admin\BoardController@show');
    $router->post('/admin/cards/store', 'App\Controllers\Admin\CardController@store');
    $router->post('/admin/cards/update/{id}', 'App\Controllers\Admin\CardController@update');
    $router->post('/admin/cards/delete/{id}', 'App\Controllers\Admin\CardController@destroy');
    $router->post('/admin/cards/update-order', 'App\Controllers\Admin\CardController@updateCardOrder');
    $router->post('/admin/lists/store', 'App\Controllers\Admin\ListController@store');
    $router->post('/admin/lists/update/{id}', 'App\Controllers\Admin\ListController@update');
    $router->post('/admin/lists/delete/{id}', 'App\Controllers\Admin\ListController@destroy');
    $router->post('/admin/lists/reorder', 'App\Controllers\Admin\ListController@reorder');
    $router->get('/admin/logs/board/{id}', 'App\Controllers\Admin\BoardLogController@index');
    $router->get('/language/{lang}', 'App\Controllers\LanguageController@change');
    $router->get('/admin/users', function() { admin_check(); (new App\Controllers\Admin\UserController)->index(); });
    $router->get('/admin/users/create', function() { admin_check(); (new App\Controllers\Admin\UserController)->create(); });
    $router->post('/admin/users/store', function() { admin_check(); (new App\Controllers\Admin\UserController)->store(); });
    $router->get('/admin/users/edit/{id}', function($id) { admin_check(); (new App\Controllers\Admin\UserController)->edit($id); });
    $router->post('/admin/users/update/{id}', function($id) { admin_check(); (new App\Controllers\Admin\UserController)->update($id); });
    $router->post('/admin/users/delete/{id}', function($id) { admin_check(); (new App\Controllers\Admin\UserController)->destroy($id); });
    $router->post('/admin/logs/clear-all', function() { admin_check(); (new App\Controllers\Admin\ActivityLogController)->clearAll(); });
    $router->get('/admin/users/search', function() { admin_check(); (new App\Controllers\Admin\UserController)->ajaxSearch(); });
    $router->get('/admin/settings', function() { admin_check(); (new App\Controllers\Admin\SettingController)->index(); });
    $router->post('/admin/settings/update', function() { admin_check(); (new App\Controllers\Admin\SettingController)->update(); });
    $router->get('/admin/logs', function() { admin_check(); (new App\Controllers\Admin\ActivityLogController)->index(); });
    $router->post('/admin/logs/delete/{id}', function($id) { admin_check(); (new App\Controllers\Admin\ActivityLogController)->destroy($id); });
    $router->post('/admin/logs/board/{id}/clear', function($id) { admin_check(); (new App\Controllers\Admin\BoardLogController)->clear($id); });
    $router->get('/admin/language', function() { admin_check(); (new App\Controllers\Admin\LanguageController)->index(); });
    $router->post('/admin/language/update', function() { admin_check(); (new App\Controllers\Admin\LanguageController)->update(); });
    $router->get('/admin/language/export', function() { admin_check(); (new App\Controllers\Admin\LanguageController)->export(); });
    $router->post('/admin/language/import', function() { admin_check(); (new App\Controllers\Admin\LanguageController)->import(); });
});
