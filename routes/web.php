<?php
// routes/web.php

// Home
$router->get('/', 'HomeController@index');
$router->get('/home', 'HomeController@index');

// Stores
$router->get('/stores', 'HomeController@stores');
$router->get('/store/{slug}', 'HomeController@storeDetail');

// Offers
$router->get('/offers', 'OfferController@index');
$router->get('/flash-deals', 'OfferController@flashDeals');
$router->get('/offer/{id}', 'OfferController@detail');

// Categories
$router->get('/categories', 'HomeController@categories');
$router->get('/category/{slug}', 'HomeController@categoryDetail');

// Product specific routes - must come before generic routes
$router->get('/products', 'ProductController@index');
$router->get('/products/featured', 'ProductController@featured');
$router->get('/products/trending', 'ProductController@trending');
$router->get('/products/bestsellers', 'ProductController@bestsellers');
$router->get('/products/search', 'ProductController@search');

// Product detail route
$router->get('/product/{slug}', 'ProductController@detail');

// Category products route - THIS IS THE KEY ONE
$router->get('/products/category/{slug}', 'ProductController@category');

// Store products route
$router->get('/store/{slug}/products', 'ProductController@store');

// Redirect
$router->get('/redirect', 'HomeController@handleRedirect');

// Authentication
$router->get('/login', 'AuthController@showLogin');
$router->post('/login', 'AuthController@login');
$router->get('/register', 'AuthController@showRegister');
$router->post('/register', 'AuthController@register');
$router->get('/logout', 'AuthController@logout');

// User Dashboard
$router->get('/user/dashboard', 'UserController@dashboard');
$router->get('/user/transactions', 'UserController@transactions');
$router->get('/user/profile', 'UserController@profile');
$router->post('/user/profile', 'UserController@updateProfile');
$router->get('/user/withdrawal', 'UserController@withdrawal');
$router->post('/user/withdrawal', 'UserController@submitWithdrawal');
$router->get('/user/referral', 'UserController@referral');
$router->get('/user/click-history', 'UserController@clickHistory');

// Admin Authentication
$router->get('/admin/login', 'Controllers\Admin\AuthController@showLogin');
$router->post('/admin/login', 'Controllers\Admin\AuthController@login');
$router->get('/admin/logout', 'Controllers\Admin\AuthController@logout');

// Admin Dashboard
$router->get('/admin/dashboard', 'Controllers\Admin\DashboardController@index');
$router->get('/admin/users', 'Controllers\Admin\DashboardController@users');
$router->get('/admin/stores', 'Controllers\Admin\DashboardController@stores');
$router->get('/admin/offers', 'Controllers\Admin\DashboardController@offers');
$router->get('/admin/categories', 'Controllers\Admin\DashboardController@categories');
$router->get('/admin/transactions', 'Controllers\Admin\DashboardController@transactions');
$router->get('/admin/withdrawals', 'Controllers\Admin\DashboardController@withdrawals');
$router->get('/admin/settings', 'Controllers\Admin\DashboardController@settings');

// Admin Store Management
$router->get('/admin/store/create', 'Controllers\Admin\StoreController@create');
$router->post('/admin/store/create', 'Controllers\Admin\StoreController@create');
$router->get('/admin/store/edit/{id}', 'Controllers\Admin\StoreController@edit');
$router->post('/admin/store/edit/{id}', 'Controllers\Admin\StoreController@edit');
$router->post('/admin/store/delete/{id}', 'Controllers\Admin\StoreController@delete');
$router->get('/admin/store/banner/delete/{id}', 'Controllers\Admin\StoreController@deleteBanner');

// Admin Offer Management
$router->get('/admin/offer/create', 'Controllers\Admin\OfferController@create');
$router->post('/admin/offer/create', 'Controllers\Admin\OfferController@create');
$router->get('/admin/offer/edit/{id}', 'Controllers\Admin\OfferController@edit');
$router->post('/admin/offer/edit/{id}', 'Controllers\Admin\OfferController@edit');
$router->post('/admin/offer/delete/{id}', 'Controllers\Admin\OfferController@delete');

// Admin Category Management
$router->get('/admin/category/create', 'Controllers\Admin\CategoryController@create');
$router->post('/admin/category/create', 'Controllers\Admin\CategoryController@create');
$router->get('/admin/category/edit/{id}', 'Controllers\Admin\CategoryController@edit');
$router->post('/admin/category/edit/{id}', 'Controllers\Admin\CategoryController@edit');
$router->post('/admin/category/delete/{id}', 'Controllers\Admin\CategoryController@delete');

// Admin Product Routes
$router->get('/admin/products', 'Controllers\Admin\ProductController@index');
$router->get('/admin/product/create', 'Controllers\Admin\ProductController@create');
$router->post('/admin/product/create', 'Controllers\Admin\ProductController@create');
$router->get('/admin/product/edit/{id}', 'Controllers\Admin\ProductController@edit');
$router->post('/admin/product/edit/{id}', 'Controllers\Admin\ProductController@edit');
$router->post('/admin/product/delete/{id}', 'Controllers\Admin\ProductController@delete');
$router->get('/admin/product/image/delete/{id}', 'Controllers\Admin\ProductController@deleteImage');

// Admin User Management
$router->get('/admin/user/edit/{id}', 'Controllers\Admin\UserController@edit');
$router->post('/admin/user/edit/{id}', 'Controllers\Admin\UserController@edit');
$router->post('/admin/user/delete/{id}', 'Controllers\Admin\UserController@delete');
$router->post('/admin/user/status/{id}', 'Controllers\Admin\UserController@updateStatus');

// Admin Transaction Management
$router->post('/admin/transaction/status/{id}', 'Controllers\Admin\TransactionController@updateStatus');
$router->post('/admin/transaction/delete/{id}', 'Admin\TransactionController@delete');

// Admin Withdrawal Management
$router->post('/admin/withdrawal/status/{id}', 'Controllers\Admin\WithdrawalController@updateStatus');
$router->post('/admin/withdrawal/delete/{id}', 'Controllers\Admin\WithdrawalController@delete');

?>