<?php

use CodeIgniter\Router\RouteCollection;

$routes->setAutoRoute(true);

/**
 * @var RouteCollection $routes
 */
$routes->addRedirect('/', 'home');

$routes->get('login', 'Auth::login');

$routes->get('categories-tabel', 'Categories::index', ['filter' => 'isLoggedIn']);
$routes->get('users-tabel', 'Users::index', ['filter' => 'isLoggedIn']);
$routes->get('message-tabel', 'Message::index', ['filter' => 'isLoggedIn']);
$routes->get('about-tabel', 'About::index', ['filter' => 'isLoggedIn']);
$routes->get('news-tabel', 'News::index', ['filter' => 'isLoggedIn']);
$routes->post('news/create', 'News::create');
$routes->post('news/update', 'News::update');
$routes->get('news/(:num)', 'News::show/$1');
// $routes->get('projects/category/(:num)', 'Projects::getByCategory/$1');
$routes->get('projects/getWithout7', 'Projects::getWithout7');
$routes->get('projects-tabel', 'Projects::index', ['filter' => 'isLoggedIn']);
$routes->get('chatbot-tabel', 'Chatbot::index', ['filter' => 'isLoggedIn']);
$routes->get('pricing-tabel', 'Pricing::index', ['filter' => 'isLoggedIn']);
$routes->get('logo-tabel', 'Logo::index', ['filter' => 'isLoggedIn']);


// $routes->resource('top_logo', ['controller' => 'TopLogo']);
$routes->get('top_logo-tabel', 'TopLogo::index', ['filter' => 'isLoggedIn']);

$routes->get('service_logo-tabel', 'ServiceLogo::index', ['filter' => 'isLoggedIn']);

$routes->get('business_logo-tabel', 'BusinessLogo::index', ['filter' => 'isLoggedIn']);

$routes->get('framework_logo-tabel', 'FrameworkLogo::index', ['filter' => 'isLoggedIn']);

$routes->get('features-tabel', 'Features::index', ['filter' => 'isLoggedIn']);
$routes->get('slideshow-tabel', 'Slideshow::index', ['filter' => 'isLoggedIn']);
$routes->get('testimoni-tabel', 'Testimoni::index', ['filter' => 'isLoggedIn']);
$routes->get('service-tabel', 'Service::index', ['filter' => 'isLoggedIn']);
$routes->post('service/create', 'Service::create');
$routes->post('service/update', 'Service::update');
$routes->get('service/(:num)', 'Service::show/$1');

$routes->get('profile', 'Profile::index', ['filter' => 'isLoggedIn']);
$routes->get('chatbot-test', 'Chatbot::chatbotTest');
$routes->post('chatbot-ask-non-api', 'Chatbot::askNonAPI');

$routes->group('message', ['namespace' => 'App\Controllers'], function ($routes) {
    $routes->get('read', 'Message::readMessage');
    $routes->match(['post', 'options'], '/', 'Message::insertMessage');
});

$routes->group('news', ['namespace' => 'App\Controllers'], function ($routes) {
    $routes->get('/', 'News::readNews');
});

$routes->group('service', ['namespace' => 'App\Controllers'], function ($routes) {
    $routes->get('/', 'Service::readService');
});

$routes->group('projects', ['namespace' => 'App\Controllers'], function ($routes) {
    $routes->get('/', 'Projects::readProjects');
});

$routes->get('/projects/category/(:num)', 'Projects::getProjectsByCategory/$1');


$routes->group('categories', ['namespace' => 'App\Controllers'], function ($routes) {
    $routes->get('/', 'Categories::readCategories');
});

$routes->group('pricing', ['namespace' => 'App\Controllers'], function ($routes) {
    $routes->get('/', 'Pricing::readPricing');
});

$routes->group('logo', ['namespace' => 'App\Controllers'], function ($routes) {
    $routes->get('/', 'Logo::readLogo');
});

// $routes->group('top_logo', ['namespace' => 'App\Controllers'], function ($routes) {
//     $routes->get('/', 'TopLogo::readTopLogo');
// });

// $routes->resource('top_logo', ['controller' => 'TopLogo']);
$routes->get('top_logo/new', 'TopLogo::new');
$routes->post('top_logo/create', 'TopLogo::create');
$routes->get('top_logo/edit/(:num)', 'TopLogo::edit/$1');
$routes->post('top_logo/update/(:num)', 'TopLogo::update/$1');
$routes->post('top_logo/delete/(:num)', 'TopLogo::delete/$1');

$routes->get('service_logo/new', 'ServiceLogo::new');
$routes->post('service_logo/create', 'ServiceLogo::create');
$routes->get('service_logo/edit/(:num)', 'ServiceLogo::edit/$1');
$routes->post('service_logo/update/(:num)', 'ServiceLogo::update/$1');
$routes->post('service_logo/delete/(:num)', 'ServiceLogo::delete/$1');

$routes->get('business_logo/new', 'BusinessLogo::new');
$routes->post('business_logo/create', 'BusinessLogo::create');
$routes->get('business_logo/edit/(:num)', 'BusinessLogo::edit/$1');
$routes->post('business_logo/update/(:num)', 'BusinessLogo::update/$1');
$routes->post('business_logo/delete/(:num)', 'BusinessLogo::delete/$1');

$routes->get('framework_logo/new', 'FrameworkLogo::new');
$routes->post('framework_logo/create', 'FrameworkLogo::create');
$routes->get('framework_logo/edit/(:num)', 'FrameworkLogo::edit/$1');
$routes->post('framework_logo/update/(:num)', 'FrameworkLogo::update/$1');
$routes->post('framework_logo/delete/(:num)', 'FrameworkLogo::delete/$1');

// API
$routes->get('api/top_logo', 'TopLogo::readTopLogo');

$routes->get('api/service_logo', 'ServiceLogo::readServiceLogo');

$routes->get('api/business_logo', 'BusinessLogo::readBusinessLogo');

$routes->get('api/framework_logo', 'FrameworkLogo::readFrameworkLogo');


$routes->group('slideshow', ['namespace' => 'App\Controllers'], function ($routes) {
    $routes->get('/', 'Slideshow::readSlideshow');
});

$routes->group('testimoni', ['namespace' => 'App\Controllers'], function ($routes) {
    $routes->get('/', 'Testimoni::readTestimoni');
});

$routes->group('about', ['namespace' => 'App\Controllers'], function ($routes) {
    $routes->get('/', 'About::readAbout');
});

$routes->group('chatbot', ['namespace' => 'App\Controllers'], function ($routes) {
    $routes->post('ask', 'Chatbot::ask');
    $routes->get('read', 'Chatbot::readKeyword');
});



// $routes->group('/', ['namespace' => 'App\Controllers\Auth'], function ($routes) {
//     $routes->match(['post', 'options'], 'loginJWT', 'Auth::loginJWT');
// });

// $routes->group('users', ['namespace' => 'App\Controllers', 'filter' => 'auth'], function ($routes) {
//     $routes->get('/', 'Users::readUsers');
//     $routes->get('(:num)', 'Users::getUsers/$1');
//     $routes->match(['post', 'options'], 'insert', 'Users::insertUsers');
//     $routes->match(['put', 'options'], 'update/(:num)', 'Users::updateUsers/$1'); 
//     $routes->match(['delete', 'options'], 'delete/(:num)', 'Users::deleteUsers/$1');
// });

// $routes->group('categories', ['namespace' => 'App\Controllers', 'filter' => 'auth'], function ($routes) {
//     $routes->get('/', 'Categories::readCategories');
//     $routes->get('(:num)', 'Categories::getCategories/$1');
//     $routes->match(['post', 'options'], 'insert', 'Categories::insertCategories');
//     $routes->match(['put', 'options'], 'update/(:num)', 'Categories::updateCategories/$1'); 
//     $routes->match(['delete', 'options'], 'delete/(:num)', 'Categories::deleteCategories/$1');
// });

// $routes->group('projects', ['namespace' => 'App\Controllers', 'filter' => 'auth'], function ($routes) {
//     $routes->get('/', 'Projects::readProjects');
//     $routes->get('(:num)', 'Projects::getProjects/$1');
//     $routes->match(['post', 'options'], 'insert', 'Projects::insertProjects');
//     $routes->match(['put', 'options'], 'update/(:num)', 'Projects::updateProjects/$1'); 
//     $routes->match(['delete', 'options'], 'delete/(:num)', 'Projects::deleteProjects/$1');
// });

// $routes->group('news', ['namespace' => 'App\Controllers', 'filter' => 'auth'], function ($routes) {
//     $routes->get('/', 'News::readNews');
//     $routes->get('(:num)', 'News::getNews/$1');
//     $routes->match(['post', 'options'], 'insert', 'News::insertNews');
//     $routes->match(['put', 'options'], 'update/(:num)', 'News::updateNews/$1'); 
//     $routes->match(['delete', 'options'], 'delete/(:num)', 'News::deleteNews/$1');
// });

// $routes->group('message', ['namespace' => 'App\Controllers', 'filter' => 'auth'], function ($routes) {
//     $routes->get('/', 'Message::readMessage');
//     $routes->get('(:num)', 'Message::getMessage/$1');
//     $routes->match(['post', 'options'], 'insert', 'Message::insertMessage');
//     $routes->match(['delete', 'options'], 'delete/(:num)', 'Message::deleteMessage/$1');
//     $routes->match(['put', 'options'], 'update/(:num)', 'Message::updateMessage/$1'); 
// });