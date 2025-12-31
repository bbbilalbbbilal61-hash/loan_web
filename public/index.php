<?php
/**
 * Front Controller
 * Entry point for the application
 */

// Error reporting (set to 0 in production)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Set timezone
date_default_timezone_set('Asia/Karachi');

// Load configuration
require_once __DIR__ . '/../config/database.php';

// Load core classes
require_once __DIR__ . '/../core/Database.php';
require_once __DIR__ . '/../core/Session.php';
require_once __DIR__ . '/../core/Validator.php';
require_once __DIR__ . '/../core/FileUpload.php';
require_once __DIR__ . '/../core/Language.php';
require_once __DIR__ . '/../core/Router.php';
require_once __DIR__ . '/../core/helpers.php';
require_once __DIR__ . '/../core/Mailer.php';
require_once __DIR__ . '/../core/NotificationService.php';

// Start session
Session::start();

// Initialize language (from session or default)
if (!Session::has('language')) {
    $config = require __DIR__ . '/../config/app.php';
    Language::setLanguage($config['lang']);
}

// Initialize router
$router = new Router();

// --------------------------------------------------------
// PUBLIC ROUTES
// --------------------------------------------------------

// Home/Landing page
$router->get('/', 'LandingController', 'index');
$router->get('/home', 'LandingController', 'index');

// Authentication routes
$router->get('/register', 'AuthController', 'register');
$router->post('/register', 'AuthController', 'processRegister');
$router->get('/login', 'AuthController', 'login');
$router->post('/login', 'AuthController', 'processLogin');
$router->get('/logout', 'AuthController', 'logout');

// Language switcher
$router->get('/language/switch', 'LanguageController', 'switch');

// Loan application routes (require authentication)
$router->get('/loan/categories', 'LoanController', 'categories');
$router->get('/loan/plans/(\d+)', 'LoanController', 'plans');
$router->get('/loan/apply/(\d+)/(\d+)', 'LoanController', 'startApplication');
$router->get('/loan/step/(\d+)', 'LoanController', 'showStep');
$router->post('/loan/step/(\d+)', 'LoanController', 'saveStep');
$router->get('/loan/review', 'LoanController', 'reviewApplication');
$router->post('/loan/submit', 'LoanController', 'submitApplication');

// Payment routes (require authentication)
$router->get('/payment/initiate/(\d+)', 'PaymentController', 'initiate');
$router->post('/payment/process', 'PaymentController', 'process');
$router->get('/payment/success', 'PaymentController', 'success');
$router->get('/payment/cancel', 'PaymentController', 'cancel');
$router->post('/payment/callback', 'PaymentController', 'callback');
$router->get('/payment/status', 'PaymentController', 'checkStatus');
$router->get('/payment/history', 'PaymentController', 'history');

// --------------------------------------------------------
// ADMIN ROUTES
// --------------------------------------------------------

// Admin authentication
$router->get('/admin/login', 'admin/AuthController', 'login');
$router->post('/admin/login', 'admin/AuthController', 'processLogin');
$router->get('/admin/logout', 'admin/AuthController', 'logout');

// Admin dashboard
$router->get('/admin', 'admin/DashboardController', 'index');
$router->get('/admin/dashboard', 'admin/DashboardController', 'index');

// Admin content management
$router->get('/admin/content', 'admin/ContentController', 'index');
$router->get('/admin/content/create', 'admin/ContentController', 'create');
$router->post('/admin/content/create', 'admin/ContentController', 'store');
$router->get('/admin/content/edit/(\d+)', 'admin/ContentController', 'edit');
$router->post('/admin/content/edit/(\d+)', 'admin/ContentController', 'update');
$router->post('/admin/content/delete/(\d+)', 'admin/ContentController', 'delete');

// Admin form builder
$router->get('/admin/forms', 'admin/FormBuilderController', 'index');
$router->get('/admin/forms/create', 'admin/FormBuilderController', 'create');
$router->post('/admin/forms/create', 'admin/FormBuilderController', 'store');
$router->get('/admin/forms/edit/(\d+)', 'admin/FormBuilderController', 'edit');
$router->post('/admin/forms/edit/(\d+)', 'admin/FormBuilderController', 'update');
$router->post('/admin/forms/delete/(\d+)', 'admin/FormBuilderController', 'delete');

// Admin loan categories
$router->get('/admin/categories', 'admin/CategoryController', 'index');
$router->get('/admin/categories/create', 'admin/CategoryController', 'create');
$router->post('/admin/categories/create', 'admin/CategoryController', 'store');
$router->get('/admin/categories/edit/(\d+)', 'admin/CategoryController', 'edit');
$router->post('/admin/categories/edit/(\d+)', 'admin/CategoryController', 'update');
$router->post('/admin/categories/delete/(\d+)', 'admin/CategoryController', 'delete');

// Admin loan plans
$router->get('/admin/plans', 'admin/PlanController', 'index');
$router->get('/admin/plans/create', 'admin/PlanController', 'create');
$router->post('/admin/plans/create', 'admin/PlanController', 'store');
$router->get('/admin/plans/edit/(\d+)', 'admin/PlanController', 'edit');
$router->post('/admin/plans/edit/(\d+)', 'admin/PlanController', 'update');
$router->post('/admin/plans/delete/(\d+)', 'admin/PlanController', 'delete');

// Admin application management
$router->get('/admin/applications', 'admin/ApplicationController', 'index');
$router->get('/admin/applications/view/(\d+)', 'admin/ApplicationController', 'view');
$router->post('/admin/applications/status/(\d+)', 'admin/ApplicationController', 'updateStatus');
$router->get('/admin/applications/export/(\d+)', 'admin/ApplicationController', 'exportPDF');

// Admin payments management
$router->get('/admin/payments', 'admin/PaymentsController', 'index');
$router->get('/admin/payments/view/(\d+)', 'admin/PaymentsController', 'view');
$router->post('/admin/payments/status/(\d+)', 'admin/PaymentsController', 'updateStatus');
$router->get('/admin/payments/stats', 'admin/PaymentsController', 'stats');
$router->get('/admin/payments/export', 'admin/PaymentsController', 'export');
$router->post('/admin/payments/delete/(\d+)', 'admin/PaymentsController', 'delete');

// Admin settings
$router->get('/admin/settings', 'admin/SettingsController', 'index');
$router->post('/admin/settings', 'admin/SettingsController', 'update');
$router->post('/admin/settings/test-smtp', 'admin/SettingsController', 'testSmtp');
$router->post('/admin/settings/send-test-email', 'admin/SettingsController', 'sendTestEmail');

// Admin payment settings
$router->get('/admin/settings/payment', 'admin/SettingsController', 'payment');
$router->post('/admin/settings/payment/update', 'admin/SettingsController', 'updatePayment');
$router->post('/admin/settings/payment/test-connection', 'admin/SettingsController', 'testPaymentGateway');

// Admin Hero Slider Management
$router->get('/admin/hero', 'admin/HeroSliderController', 'index');
$router->get('/admin/hero/create', 'admin/HeroSliderController', 'create');
$router->post('/admin/hero/store', 'admin/HeroSliderController', 'store');
$router->get('/admin/hero/edit/(\d+)', 'admin/HeroSliderController', 'edit');
$router->post('/admin/hero/update/(\d+)', 'admin/HeroSliderController', 'update');
$router->post('/admin/hero/delete/(\d+)', 'admin/HeroSliderController', 'delete');
$router->get('/admin/hero/toggle/(\d+)', 'admin/HeroSliderController', 'toggleActive');

// Admin Form Builder - Visual Builder
$router->get('/admin/forms/builder/(\d+)', 'admin/FormBuilderController', 'builder');
$router->get('/admin/forms/preview/(\d+)', 'admin/FormBuilderController', 'preview');
$router->post('/admin/forms/update/(\d+)', 'admin/FormBuilderController', 'updateForm');
$router->get('/admin/forms/data/(\d+)', 'admin/FormBuilderController', 'getFormData');
$router->get('/admin/forms/field/(\d+)', 'admin/FormBuilderController', 'getField');
$router->post('/admin/forms/field/add/(\d+)', 'admin/FormBuilderController', 'addField');
$router->post('/admin/forms/field/update/(\d+)', 'admin/FormBuilderController', 'updateField');
$router->post('/admin/forms/field/delete/(\d+)', 'admin/FormBuilderController', 'deleteField');
$router->post('/admin/forms/fields/reorder', 'admin/FormBuilderController', 'reorderFields');
$router->post('/admin/forms/step/add/(\d+)', 'admin/FormBuilderController', 'addStep');
$router->get('/admin/forms/step/(\d+)', 'admin/FormBuilderController', 'getStep');
$router->post('/admin/forms/step/update/(\d+)', 'admin/FormBuilderController', 'updateStep');
$router->post('/admin/forms/step/delete/(\d+)', 'admin/FormBuilderController', 'deleteStep');
$router->post('/admin/forms/steps/reorder', 'admin/FormBuilderController', 'reorderSteps');
$router->get('/admin/forms/step/(\d+)/fields', 'admin/FormBuilderController', 'getStepFields');
$router->post('/admin/forms/field/duplicate/(\d+)', 'admin/FormBuilderController', 'duplicateField');

// Set 404 handler
$router->setNotFoundHandler(function() {
    http_response_code(404);
    echo '<html><head><title>404 Not Found</title></head><body>';
    echo '<h1>404 - Page Not Found</h1>';
    echo '<p>The page you are looking for does not exist.</p>';
    echo '<a href="' . baseUrl('/') . '">Go to Homepage</a>';
    echo '</body></html>';
});

// Dispatch the router
$router->dispatch();
