<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Home::index');
$routes->get('events', 'EventController::index');
$routes->get('events/(:segment)', 'EventController::show/$1');
$routes->get('organizers/(:num)', 'OrganizerPublicController::show/$1');
$routes->get('organizers/(:num)/avatar', 'OrganizerPublicController::avatar/$1');

$routes->get('login', 'AuthController::login');
$routes->post('auth/login', 'AuthController::processLogin');
$routes->get('register', 'AuthController::register');
$routes->post('auth/register', 'AuthController::processRegister');
$routes->post('logout', 'AuthController::logout');

$routes->group('', ['filter' => 'auth'], static function ($routes) {
    $routes->get('profile/avatar/(:segment)', 'ProfileController::avatar/$1');
    $routes->get('profile', 'ProfileController::index');
    $routes->post('profile', 'ProfileController::update');
    $routes->post('profile/password', 'ProfileController::updatePassword');
    $routes->get('support', 'SupportController::index');
    $routes->post('support', 'SupportController::create');
    $routes->get('support/(:num)', 'SupportController::conversation/$1');
    $routes->post('support/(:num)/messages', 'SupportController::send/$1');
    $routes->post('support/(:num)/status', 'SupportController::updateStatus/$1');
});

$routes->group('customer', ['filter' => 'auth'], static function ($routes) {
    $routes->get('dashboard', 'CustomerController::dashboard');
    $routes->get('bookings', 'CustomerController::bookings');
    $routes->get('bookings/(:segment)', 'CustomerController::booking/$1');
    $routes->get('tickets', 'CustomerController::tickets');
    $routes->get('tickets/(:segment)', 'CustomerController::ticket/$1');
    $routes->get('tickets/(:segment)/qr', 'CustomerController::ticketQr/$1');
    $routes->post('bookings', 'BookingController::store');
    $routes->get('payments/(:segment)/demo', 'PaymentController::demo/$1');
    $routes->post('payments/(:segment)/demo', 'PaymentController::processDemo/$1');
    $routes->get('payments/(:segment)/qris', 'PaymentController::qrisQr/$1');
    $routes->get('payments/(:segment)/receipt-pdf', 'PaymentController::receiptPdf/$1');
    $routes->get('payments/(:segment)/receipt', 'PaymentController::receipt/$1');
});

$routes->group('organizer', ['filter' => 'role:organizer'], static function ($routes) {
    $routes->get('dashboard', 'OrganizerController::dashboard');
    $routes->get('events', 'OrganizerController::events');
    $routes->post('events', 'OrganizerController::storeEvent');
    $routes->get('events/create', 'OrganizerController::createEvent');
    $routes->get('bookings', 'OrganizerController::bookings');
    $routes->get('attendees', 'OrganizerController::attendees');
    $routes->get('tickets', 'OrganizerController::ticketCategories');
    $routes->get('reports/bookings/export', 'OrganizerController::exportBookings');
    $routes->get('reports/attendees/export', 'OrganizerController::exportAttendees');
    $routes->get('reports/tickets/export', 'OrganizerController::exportTickets');
});

$routes->group('officer', ['filter' => 'role:officer'], static function ($routes) {
    $routes->get('dashboard', 'OfficerController::dashboard');
    $routes->get('check-in', 'OfficerController::checkIn');
    $routes->post('validate', 'OfficerController::validateTicket');
    $routes->get('reports/check-ins/export', 'OfficerController::exportCheckIns');
});

$routes->group('admin', ['filter' => 'role:admin'], static function ($routes) {
    $routes->get('dashboard', 'AdminController::dashboard');
    $routes->get('users', 'AdminController::users');
    $routes->post('users/(:num)/status', 'AdminController::updateUserStatus/$1');
    $routes->get('events', 'AdminController::events');
    $routes->post('events/(:num)/status', 'AdminController::updateEventStatus/$1');
    $routes->get('reports', 'AdminController::reports');
    $routes->get('reports/export', 'AdminController::exportReports');
});
