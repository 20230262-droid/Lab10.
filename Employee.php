<?php
class Employee {
    private $db;

    // Whitelist sort theo đề
    private $sortWhitelist = ['salary', 'created_at'];

    public function __construct() {
        $this->db = Database::getInstance();
    }

    /**
     * Danh sách nhân viên
     * - Search theo full_name
     * - Filter theo dept_id
     * - Sort theo whitelist
     */
    public function all($keyword = '', $deptId = null, $sort = 'created_at') {

        // Whitelist sort
        if (!in_array($sort, $this->sortWhitelist)) {
            $sort = 'created_at';
        }

        // SQL + JOIN + alias ĐÚNG với view
        $sql = "
            SELECT
                e.*,
                d.name AS department_name
            FROM employees e
            LEFT JOIN departments d ON e.dept_id = d.id
            WHERE e.full_name LIKE :kw
        ";

        $params = [
            ':kw' => '%' . $keyword . '%'
        ];

        // Filter theo phòng ban
        if (!empty($deptId)) {
            $sql .= " AND e.dept_id = :dept_id";
            $params[':dept_id'] = (int)$deptId;
        }

        // Sort
        $sql .= " ORDER BY e.$sort DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Thêm nhân viên
     */
    public function create($data) {

        // Validate salary
        if ($data['salary'] < 0) {
            throw new Exception("Lương phải ≥ 0");
        }

        // Validate email
        if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            throw new Exception("Email không hợp lệ");
        }

        $stmt = $this->db->prepare(
            "INSERT INTO employees (full_name, email, salary, dept_id)
             VALUES (?, ?, ?, ?)"
        );

        return $stmt->execute([
            trim($data['full_name']),
            trim($data['email']),
            $data['salary'],
            (int)$data['dept_id']
        ]);
    }
}
