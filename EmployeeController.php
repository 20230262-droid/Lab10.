<?php
require_once __DIR__ . '/../models/Employee.php';
require_once __DIR__ . '/../models/Department.php';

class EmployeeController extends Controller {
    private $model;

    public function __construct() {
        $this->model = new Employee();
    }

    /**
     * Danh sách nhân viên
     * URL: index.php?controller=employee
     */
    public function index() {
        $deptModel = new Department();

        $this->view('employees/index', [
            'employees' => $this->model->all(
                $_GET['keyword'] ?? '',
                $_GET['dept_id'] ?? null,
                $_GET['sort'] ?? 'created_at'
            ),
            'departments' => $deptModel->all()
        ]);
    }

    /**
     * Thêm nhân viên
     * URL: index.php?controller=employee&action=create
     */
    public function create() {
        $deptModel = new Department();
        $error = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                $this->model->create([
                    'full_name' => trim($_POST['full_name']),
                    'email'     => trim($_POST['email']),
                    'salary'    => (float)$_POST['salary'],
                    'dept_id'   => (int)$_POST['dept_id']
                ]);

                header('Location: index.php?controller=employee');
                exit;
            } catch (Exception $e) {
                $error = $e->getMessage();
            }
        }

        $this->view('employees/create', [
            'departments' => $deptModel->all(),
            'error' => $error
        ]);
    }
}
