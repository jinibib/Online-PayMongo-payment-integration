<?php
// public/index.php
$request = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

// Normalize URL path to remove folder prefix if hosted in subfolder
$scriptName = dirname($_SERVER['SCRIPT_NAME']);
if ($scriptName !== '/' && strpos($request, $scriptName) === 0) {
    $request = substr($request, strlen($scriptName));
    if ($request === '') {
        $request = '/';
    }
}

require_once __DIR__ . '/../config/config.php';

switch ($request) {
    case '/':
    case '':
        require_once __DIR__ . '/../app/controllers/ProductController.php';
        $ctrl = new ProductController($conn);
        $ctrl->index();
        break;
    case '/cart':
        require_once __DIR__ . '/../app/controllers/CartController.php';
        $ctrl = new CartController($conn);
        $ctrl->view($conn);
        break;
    case '/cart/add':
        require_once __DIR__ . '/../app/controllers/CartController.php';
        $ctrl = new CartController($conn);
        $ctrl->add();
        break;
    case '/cart/remove':
        require_once __DIR__ . '/../app/controllers/CartController.php';
        $ctrl = new CartController($conn);
        $ctrl->remove();
        break;
    case '/login':
        require_once __DIR__ . '/../app/controllers/AuthController.php';
        $ctrl = new AuthController($conn);
        $ctrl->login();
        break;
    case '/register':
        require_once __DIR__ . '/../app/controllers/AuthController.php';
        $ctrl = new AuthController($conn);
        $ctrl->register();
        break;
    case '/logout':
        require_once __DIR__ . '/../app/controllers/AuthController.php';
        $ctrl = new AuthController($conn);
        $ctrl->logout();
        break;
    case '/checkout/process':
        require_once __DIR__ . '/../app/controllers/CheckoutController.php';
        $ctrl = new CheckoutController($conn);
        $ctrl->process();
        break;
    default:
        if (preg_match('#^/orders/success/([0-9]+)$#', $request, $m)) {
            require_once __DIR__ . '/../app/controllers/OrderController.php';
            $ctrl = new OrderController($conn);
            $ctrl->success((int)$m[1]);
            break;
        }
        if (preg_match('#^/orders/cancel/([0-9]+)$#', $request, $m)) {
            require_once __DIR__ . '/../app/controllers/OrderController.php';
            $ctrl = new OrderController($conn);
            $ctrl->cancel((int)$m[1]);
            break;
        }
        http_response_code(404);
        echo 'Page not found';
        break;
}
