<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// Semua route memakai filter CSRF bawaan CI4 (form wajib menyertakan csrf_field()).
$routes->group('', ['filter' => 'csrf'], static function (RouteCollection $routes) {
    $routes->get('/', 'Auth::index');

    // Login
    $routes->get('login', 'Auth::login');
    $routes->post('login', 'Auth::attempt');
    $routes->get('logout', 'Auth::logout');

    // Beranda operator
    $routes->get('scan', 'Operator::index');
    $routes->post('scan', 'Operator::go');

    // Form checksheet hasil scan QR (wajib login)
    $routes->get('c/(:segment)', 'Check::form/$1');
    $routes->post('c/(:segment)', 'Check::submit/$1');
    $routes->get('c/(:segment)/selesai', 'Check::done/$1');

    // Area admin / supervisor
    $routes->group('admin', static function (RouteCollection $routes) {
        $routes->get('/', 'Admin\Dashboard::index');

        // Objek & QR
        $routes->get('assets', 'Admin\Assets::index');
        $routes->get('assets/new', 'Admin\Assets::new');
        $routes->post('assets/create', 'Admin\Assets::create');
        $routes->get('assets/edit/(:num)', 'Admin\Assets::edit/$1');
        $routes->post('assets/update/(:num)', 'Admin\Assets::update/$1');
        $routes->post('assets/delete/(:num)', 'Admin\Assets::delete/$1');
        $routes->get('assets/qr/(:num)', 'Admin\Assets::qr/$1');
        $routes->get('assets/print', 'Admin\Assets::printLabels');
        $routes->get('assets/print/(:num)', 'Admin\Assets::printLabels/$1');

        // Template checksheet
        $routes->get('templates', 'Admin\Templates::index');
        $routes->get('templates/new', 'Admin\Templates::new');
        $routes->post('templates/create', 'Admin\Templates::create');
        $routes->get('templates/edit/(:num)', 'Admin\Templates::edit/$1');
        $routes->post('templates/update/(:num)', 'Admin\Templates::update/$1');
        $routes->post('templates/delete/(:num)', 'Admin\Templates::delete/$1');

        // Riwayat
        $routes->get('submissions', 'Admin\Submissions::index');
        $routes->get('submissions/export', 'Admin\Submissions::export');
        $routes->get('submissions/(:num)', 'Admin\Submissions::show/$1');
        $routes->get('photo/(:num)', 'Admin\Photo::show/$1');

        // Follow-up temuan
        $routes->get('findings', 'Admin\Findings::index');
        $routes->post('findings/close/(:num)', 'Admin\Findings::close/$1');
        $routes->post('findings/reopen/(:num)', 'Admin\Findings::reopen/$1');

        // Audit 5S
        $routes->get('audits', 'Admin\Audits::index');
        $routes->get('audits/new', 'Admin\Audits::new');
        $routes->post('audits/create', 'Admin\Audits::create');

        // Pengguna (admin saja)
        $routes->get('users', 'Admin\Users::index');
        $routes->get('users/new', 'Admin\Users::new');
        $routes->post('users/create', 'Admin\Users::create');
        $routes->get('users/edit/(:num)', 'Admin\Users::edit/$1');
        $routes->post('users/update/(:num)', 'Admin\Users::update/$1');
    });
});
