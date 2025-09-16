<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */


$routes->get('userDashboard', 'User_dashboard::index');
$routes->get('user_dashboard/viewCourse/(:any)', 'User_dashboard::viewCourse/$1');
$route['courses/enroll/(:num)/(:any)/(:num)'] = 'courses/enrollGet/$1/$2/$3';



$routes-> post ('profile','Upload::profile');
$routes-> get ('profile','Upload::profile');
$routes->get('changePass/changePassword', 'ChangePass::changePassword'); 
$routes->post('changePass/changePassword', 'ChangePass::changePasswordForm'); 
// $routes->post('editProfile', 'Edit::editProfile');
// $routes->get('editProfile', 'Edit::editProfile');
$routes->get('admin', 'Admin::index');
$routes-> get('home','Home::index');
$routes-> get('about','Home::index1');
$routes-> get('demo','demo::index');
$routes->get('adminPage', 'Admin_dashboard::home');
$routes->get('admin_dashboard', 'Admin_dashboard::index');
$routes->get('admin_dashboard/upload_video', 'Admin_dashboard::upload_video');
$routes->post('admin_dashboard/upload_video', 'Admin_dashboard::upload_video');
$routes->get('tutorials', 'Admin_dashboard::manage_videos');
$routes->get('admin_dashboard/delete_video/(:num)', 'Admin_dashboard::delete_video/$1');
$routes->post('admin_dashboard/delete_video/(:num)', 'Admin_dashboard::delete_video/$1');
$routes->get('admin_dashboard/edit_video/(:num)', 'Admin_dashboard::edit_video/$1');
$routes->post('admin_dashboard/update_video/(:num)', 'Admin_dashboard::update_video/$1');
$routes->get('admin/login', 'Admin::login');
$routes->post('admin/auth', 'Admin::auth');
$routes->get('admin/logout', 'Admin::logout');
$routes->get('admin/register', 'Admin::register');
$routes->post('admin/save-admin', 'Admin::saveAdmin');
$routes->get('admin/dashboard', 'Admin::dashboard');

$routes->post('courses/enroll/(:num)/([^/]+)/([\d]+(\.[\d]+)?)', 'Courses::enroll/$1/$2/$3');
$routes->get('/', 'Courses::index');
$routes->get('courses', 'Courses::index');
$routes->post('/courses/enroll', 'Courses::enroll'); 
$routes->get('courses/view/(:num)', 'Courses::viewCourse/$1');

$routes->get('login', 'Login::index');
$routes->post('login/auth', 'Login::auth');
$routes->get('logout', 'Login::logout');
$routes->get('userDashboard', 'UserDashboard::index');
$routes->get('userDashboard/enroll/(:num)', 'UserDashboard::enroll/$1');
$routes->get('userDashboard/course/(:segment)', 'UserDashboard::viewCourse/$1');


$routes->get('contact', 'Contact::index');
$routes->post('contact/store', 'Contact::store');
$routes->get('contact/success', 'Contact::success');

$routes->get('register', 'Register::index');
$routes->post('register/store', 'Register::store');
$routes->get('register/success', 'Register::success');
$routes->get('userDashboard', 'user_dashboard::index');
///////super admin ///
// In app/Config/Routes.php








$routes->group('superadmin', ['namespace' => 'App\Controllers'], function ($routes) {
    $routes->get('/', 'Superadmin::index');

    // Admin management
    $routes->get('editAdmin/(:num)', 'Superadmin::editAdmin/$1');
    $routes->post('editAdmin/(:num)', 'Superadmin::editAdmin/$1');
    $routes->get('removeAdmin/(:num)', 'Superadmin::removeAdmin/$1');

    // Admin's videos
    $routes->get('viewAdminVideos/(:num)', 'Superadmin::viewAdminVideos/$1');

    // Video editing
    $routes->get('editVideo/(:num)', 'Superadmin::editVideo/$1');
    $routes->post('editVideo/(:num)', 'Superadmin::updateVideo/$1');

    // Video delete
    $routes->post('deleteVideo/(:num)', 'Superadmin::deleteVideo/$1');
});

 ?>