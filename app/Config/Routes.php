<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// =============================================
// FRONTEND ROUTES
// =============================================
$routes->get('/', 'Home::index');
$routes->get('panduan', 'Home::guide');

// Auth
$routes->get('auth/login', 'Auth::login');
$routes->post('auth/login', 'Auth::attemptLogin');
$routes->get('auth/register', 'Auth::register');
$routes->post('auth/register', 'Auth::attemptRegister');
$routes->get('auth/logout', 'Auth::logout');

// Products
$routes->get('produk', 'Product::index');
$routes->get('produk/(:segment)', 'Product::detail/$1');

// Cart
$routes->post('cart/add', 'Cart::add');
$routes->get('cart', 'Cart::index');
$routes->post('cart/update', 'Cart::update');
$routes->get('cart/remove/(:segment)', 'Cart::remove/$1');

// Checkout (protected by auth filter)
$routes->get('checkout', 'Checkout::index');
$routes->post('checkout/process', 'Checkout::process');
$routes->get('checkout/success/(:num)', 'Checkout::success/$1');
$routes->post('checkout/shipping-cost', 'Checkout::getShippingCost'); // AJAX ongkir

// Orders (protected by auth filter)
$routes->get('orders', 'Order::index');
$routes->get('orders/(:num)', 'Order::detail/$1');
$routes->get('orders/upload/(:num)', 'Order::uploadReceipt/$1');
$routes->post('orders/upload/(:num)', 'Order::processUploadReceipt/$1');
$routes->get('orders/complete/(:num)', 'Order::complete/$1'); // customer konfirmasi terima
$routes->get('orders/cancel/(:num)', 'Order::cancel/$1');

// Profile (protected by auth filter)
$routes->get('profile', 'Profile::index');
$routes->post('profile/update', 'Profile::update');
$routes->post('profile/update-password', 'Profile::updatePassword');
$routes->post('profile/save-location', 'Profile::saveLocation');

// Testimonial
$routes->get('testimoni', 'Testimonial::index');
$routes->get('testimoni/submit/(:num)', 'Testimonial::submit/$1');
$routes->post('testimoni/store', 'Testimonial::store');

// Contact
$routes->get('kontak', 'Contact::index');
$routes->post('kontak/send', 'Contact::send');

// Wishlist
$routes->get('wishlist', 'Wishlist::index');
$routes->post('wishlist/toggle', 'Wishlist::toggle');

// Reviews
$routes->get('reviews/create/(:num)', 'Review::create/$1');
$routes->post('reviews/store', 'Review::store');

// Notifications
$routes->get('notifications/fetch', 'NotificationController::fetch');
$routes->post('notifications/read-all', 'NotificationController::readAll');

// =============================================
// ADMIN ROUTES (protected by admin filter)
// =============================================
$routes->group('admin', function ($routes) {
    // Dashboard
    $routes->get('/', 'Admin\Dashboard::index');
    $routes->get('dashboard', 'Admin\Dashboard::index');

    // Categories
    $routes->get('categories', 'Admin\Category::index');
    $routes->get('categories/create', 'Admin\Category::create');
    $routes->post('categories/store', 'Admin\Category::store');
    $routes->get('categories/edit/(:num)', 'Admin\Category::edit/$1');
    $routes->post('categories/update/(:num)', 'Admin\Category::update/$1');
    $routes->get('categories/delete/(:num)', 'Admin\Category::delete/$1');

    // Products
    $routes->get('products', 'Admin\Product::index');
    $routes->get('products/create', 'Admin\Product::create');
    $routes->post('products/store', 'Admin\Product::store');
    $routes->get('products/edit/(:num)', 'Admin\Product::edit/$1');
    $routes->post('products/update/(:num)', 'Admin\Product::update/$1');
    $routes->get('products/delete/(:num)', 'Admin\Product::delete/$1');
    $routes->get('products/delete-image/(:num)', 'Admin\Product::deleteImage/$1');

    // Orders
    $routes->get('orders', 'Admin\Order::index');
    $routes->get('orders/(:num)', 'Admin\Order::detail/$1');
    $routes->post('orders/update-status/(:num)', 'Admin\Order::updateStatus/$1');
    $routes->post('orders/approve-payment/(:num)', 'Admin\Order::approvePayment/$1');  // approve bayar
    $routes->post('orders/reject-payment/(:num)', 'Admin\Order::rejectPayment/$1');    // reject bayar
    $routes->post('orders/ship/(:num)', 'Admin\Order::shipOrder/$1');                  // input resi + kirim

    // Customers
    $routes->get('customers', 'Admin\Customer::index');

    // Testimonials
    $routes->get('testimonials', 'Admin\Testimonial::index');
    $routes->get('testimonials/approve/(:num)', 'Admin\Testimonial::approve/$1');
    $routes->get('testimonials/reject/(:num)', 'Admin\Testimonial::reject/$1');
    $routes->get('testimonials/delete/(:num)', 'Admin\Testimonial::delete/$1');

    // Reports
    $routes->get('reports', 'Admin\Report::index');

    // Messages (Pesan Masuk)
    $routes->get('messages', 'Admin\Message::index');
    $routes->get('messages/(:num)', 'Admin\Message::detail/$1');
    $routes->get('messages/unread/(:num)', 'Admin\Message::markUnread/$1');
    $routes->get('messages/delete/(:num)', 'Admin\Message::delete/$1');
});
