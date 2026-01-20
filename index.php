<?php
// Hiển thị lỗi cho DEV (khi nộp có thể tắt)
ini_set('display_errors', 1);
error_reporting(E_ALL);

// Autoload core
require_once __DIR__ . '/../app/core/Database.php';
require_once __DIR__ . '/../app/core/Controller.php';

/**
 * Lấy controller & action từ URL
 * Mặc định: department / index
 */
$controller = isset($_GET['controller']) && $_GET['controller'] !== ''
    ? strtolower($_GET['controller'])
    : 'department';

$action = isset($_GET['action']) && $_GET['action'] !== ''
    ? strtolower($_GET['action'])
    : 'index';

/**
 * Tạo tên controller
 * department → DepartmentController
 * employee   → EmployeeController
 */
$controllerName = ucfirst($controller) . 'Controller';
$controllerPath = __DIR__ . '/../app/controllers/' . $controllerName . '.php';

/**
 * Kiểm tra controller tồn tại
 */
if (!file_exists($controllerPath)) {
    http_response_code(404);
    die('❌ Controller không tồn tại');
}

require_once $controllerPath;

/**
 * Khởi tạo controller
 */
$controllerObject = new $controllerName();

/**
 * Kiểm tra action tồn tại
 */
if (!method_exists($controllerObject, $action)) {
    http_response_code(404);
    die('❌ Action không tồn tại');
}

/**
 * Gọi action
 */
$controllerObject->$action();
