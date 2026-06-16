<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'BlogController::index', ['as' => 'home']);
$routes->get('berita', 'BlogController::halBerita', ['as' => 'hal-berita']);
$routes->get('contact', 'BlogController::contact', ['as' => 'contact']);
$routes->get('profil', 'BlogController::profil', ['as' => 'profil']);
$routes->get('putusan', 'BlogController::putusan', ['as' => 'putusan']);
$routes->get('putusan/(:any)', 'BlogController::jenisPerkara/$1', ['as' => 'putusan-perkara']);
$routes->get('search-putusan', 'BlogController::searchPutusan', ['as' => 'search-putusan']);
$routes->get('post/(:any)', 'BlogController::readPost/$1', ['as' => 'read-post']);
$routes->get('category/(:any)', 'BlogController::categoryPosts/$1', ['as' => 'category-posts']);
$routes->get('tag/(:any)', 'BlogController::tagPosts/$1', ['as' => 'tag-posts']);
$routes->get('search', 'BlogController::searchPosts', ['as' => 'search-posts']);


$routes->group('admin', static function ($routes) {

    $routes->group('', ['filter' => 'cifilter:auth'], static function ($routes) {
        $routes->get('home', 'AdminController::index', ['as' => 'admin.home']);
        $routes->get('logout', 'AdminController::logoutHandler', ['as' => 'admin.logout']);
        $routes->get('profile', 'AdminController::profile', ['as' => 'admin.profile']);
        $routes->post('update-personal-details', 'AdminController::updatePersonalDetails', ['as' => 'update-personal-details']);
        $routes->post('update-profile-picture', 'AdminController::updateProfilePicture', ['as' => 'update-profile-picture']);
        $routes->post('change-password', 'AdminController::changePassword', ['as' => 'change-password']);
        $routes->get('settings', 'AdminController::settings', ['as' => 'settings']);
        $routes->post('update-general-settings', 'AdminController::updateGeneralSettings', ['as' => 'update-general-settings']);
        $routes->post('update-blog-logo', 'AdminController::updateBlogLogo', ['as' => 'update-blog-logo']);
        $routes->post('update-favicon-logo', 'AdminController::updateFaviconLogo', ['as' => 'update-favicon-logo']);
        $routes->post('update-social-media', 'AdminController::updateSocialMedia', ['as' => 'update-social-media']);
        $routes->get('categories', 'AdminController::categories', ['as' => 'categories']);
        $routes->post('add-category', 'AdminController::addCategory', ['as' => 'add-category']);
        $routes->get('get-categories', 'AdminController::getCategories', ['as' => 'get-categories']);
        $routes->get('get-category', 'AdminController::getCategory', ['as' => 'get-category']);
        $routes->post('update-category', 'AdminController::updateCategory', ['as' => 'update-category']);
        $routes->get('delete-category', 'AdminController::deleteCategory', ['as' => 'delete-category']);
        $routes->get('reorder-categories', 'AdminController::reorderCategories', ['as' => 'reorder-categories']);
        $routes->get('get-parent-categories', 'AdminController::getParentCategories', ['as' => 'get-parent-categories']);
        $routes->post('add-subcategory', 'AdminController::addSubCategory', ['as' => 'add-subcategory']);
        $routes->get('get-subcategories', 'AdminController::getSubCategories', ['as' => 'get-subcategories']);
        $routes->get('get-subcategory', 'AdminController::getSubCategory', ['as' => 'get-subcategory']);
        $routes->post('update-subcategory', 'AdminController::updateSubCategory', ['as' => 'update-subcategory']);
        $routes->get('delete-subcategory', 'AdminController::deleteSubCategory', ['as' => 'delete-subcategory']);
        $routes->get('reorder-subcategories', 'AdminController::reorderSubCategories', ['as' => 'reorder-subcategories']);
        $routes->get('data-perkara', 'AdminController::dataPerkara', ['as' => 'data-perkara']);
        $routes->get('data-pidana', 'AdminController::dataPidana', ['as' => 'data-pidana']);
        $routes->post('add-perkara', 'AdminController::addPerkara', ['as' => 'add-perkara']);
        $routes->get('get-perkara', 'AdminController::getPerkara', ['as' => 'get-perkara']);
        $routes->get('get-perkaras', 'AdminController::getPerkaras', ['as' => 'get-perkaras']);
        $routes->post('edit-perkara', 'AdminController::editPerkara', ['as' => 'edit-perkara']);
        $routes->get('get-pidana', 'AdminController::getPidana', ['as' => 'get-pidana']);
        $routes->get('dokumen-perkara', 'AdminController::dokumenPerkara', ['as' => 'dokumen-perkara']);
        $routes->get('dokumen-pidana', 'AdminController::dokumenPidana', ['as' => 'dokumen-pidana']);
        $routes->get('delete-perdata', 'AdminController::deletePerdata', ['as' => 'delete-perdata']);
        $routes->get('delete-pidana', 'AdminController::deletePidana', ['as' => 'delete-pidana']);
        $routes->get('get-dokumen-perkara', 'AdminController::getDokumenPerkara', ['as' => 'get-dokumen-perkara']);
        $routes->get('get-dokumen-perkaras', 'AdminController::getDokumenPerkaras', ['as' => 'get-dokumen-perkaras']);
        $routes->post('add-dokumen-perkara', 'AdminController::addDokumenPerkara', ['as' => 'add-dokumen-perkara']);
        $routes->get('get-nama-perkara', 'AdminController::getNamaPerkara', ['as' => 'get-nama-perkara']);
        $routes->post('edit-dokumen-perkara', 'AdminController::editDokumenPerkara', ['as' => 'edit-dokumen-perkara']);
        $routes->post('delete-dokumen', 'AdminController::deleteDokumen', ['as' => 'delete-dokumen']);
        $routes->get('get-dokumen-pidana', 'AdminController::getDokumenPidana', ['as' => 'get-dokumen-pidana']);
        $routes->get('get-nama-pidana', 'AdminController::getNamaPidana', ['as' => 'get-nama-pidana']);
        $routes->post('add-dokumen-pidana', 'AdminController::addDokumenPidana', ['as' => 'add-dokumen-pidana']);
        $routes->post('edit-dokumen-pidana', 'AdminController::editDokumenPidana', ['as' => 'edit-dokumen-pidana']);
        $routes->post('delete-dokumen-pidana', 'AdminController::deleteDokumenPidana', ['as' => 'delete-dokumen-pidana']);
        $routes->get('cetak-pdf-perkara', 'AdminController::cetakPdfPerkara', ['as' => 'cetak-pdf-perkara']);
        $routes->post('laporan-pdf-perdata', 'AdminController::laporanPdfPerdata', ['as' => 'laporan-pdf-perdata']);
        $routes->post('laporan-pdf-pidana', 'AdminController::laporanPdfPidana', ['as' => 'laporan-pdf-pidana']);
        $routes->post('laporan-pdf-perkara', 'AdminController::laporanPdfPerkara', ['as' => 'laporan-pdf-perkara']);
        $routes->post('get-chart-data', 'AdminController::getChartData', ['as' => 'get-chart-data']);

        $routes->group('posts', static function ($routes) {
            $routes->get('new-post', 'AdminController::addPost', ['as' => 'new-post']);
            $routes->post('create-post', 'AdminController::createPost', ['as' => 'create-post']);
            $routes->get('/', 'AdminController::allPosts', ['as' => 'all-posts']);
            $routes->get('get-posts', 'AdminController::getPosts', ['as' => 'get-posts']);
            $routes->get('edit-post/(:any)', 'AdminController::editPost/$1', ['as' => 'edit-post']);
            $routes->post('update-post', 'AdminController::updatePost', ['as' => 'update-post']);
            $routes->get('delete-post', 'AdminController::deletePost', ['as' => 'delete-post']);
        });
    });

    $routes->group('', ['filter' => 'cifilter:guest'], static function ($routes) {
        $routes->get('login', 'AuthController::loginForm', ['as' => 'admin.login.form']);
        $routes->post('login', 'AuthController::loginHandler', ['as' => 'admin.login.handler']);
        $routes->get('forgot-password', 'AuthController::forgotForm', ['as' => 'admin.forgot.form']);
        $routes->post('send-password-reset-link', 'AuthController::sendPasswordResetLink', ['as' => 'send_password_reset_link']);
        $routes->get('password/reset/(:any)', 'AuthController::resetPassword/$1', ['as' => 'admin.reset-password']);
        $routes->post('reset-password-handler/(:any)', 'AuthController::resetPasswordHandler/$1', ['as' => 'reset-password-handler']);
    });
});
