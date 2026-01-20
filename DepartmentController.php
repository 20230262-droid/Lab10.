<?php
require_once __DIR__ . '/../models/Department.php';

class DepartmentController extends Controller {
    private $model;

    public function __construct() {
        $this->model = new Department();
    }

    /**
     * Danh sách phòng ban
     * URL: index.php?controller=department
     */
    public function index() {
        $this->view('departments/index', [
            'departments' => $this->model->all()
        ]);
    }

    /**
     * Thêm phòng ban
     * GET  -> hiển thị form
     * POST -> lưu DB
     *
     * URL: index.php?controller=department&action=create
     */
    public function create() {

        // ====== KHI SUBMIT FORM ======
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $name = trim($_POST['name'] ?? '');

            // Validate
            if ($name === '') {
                $error = 'Tên phòng ban không được để trống';
                $this->view('departments/create', compact('error'));
                return;
            }

            try {
                $this->model->create($name);

                // QUAN TRỌNG: redirect + exit
                header('Location: index.php?controller=department');
                exit;

            } catch (Exception $e) {
                $error = $e->getMessage();
                $this->view('departments/create', compact('error'));
                return;
            }
        }

        // ====== HIỂN THỊ FORM (GET) ======
        $this->view('departments/create');
    }

    /**
     * Xóa phòng ban
     */
    public function delete() {
        try {
            $id = (int)($_GET['id'] ?? 0);
            $this->model->delete($id);
            header('Location: index.php?controller=department');
            exit;
        } catch (Exception $e) {
            $this->view('departments/index', [
                'departments' => $this->model->all(),
                'error' => $e->getMessage()
            ]);
        }
    }
}
