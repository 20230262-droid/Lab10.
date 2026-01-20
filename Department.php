<?php
class Department {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function all() {
        return $this->db->query("SELECT * FROM departments")->fetchAll();
    }

    public function create($name) {
        $stmt = $this->db->prepare("INSERT INTO departments(name) VALUES (?)");
        return $stmt->execute([$name]);
    }

    public function find($id) {
        $stmt = $this->db->prepare("SELECT * FROM departments WHERE id = ?");
        $stmt->execute([(int)$id]);
        return $stmt->fetch();
    }

    public function update($id, $name) {
        $stmt = $this->db->prepare("UPDATE departments SET name=? WHERE id=?");
        return $stmt->execute([$name, (int)$id]);
    }

    public function delete($id) {
        $stmt = $this->db->prepare(
            "SELECT COUNT(*) FROM employees WHERE dept_id=?"
        );
        $stmt->execute([(int)$id]);

        if ($stmt->fetchColumn() > 0) {
            throw new Exception("🌸 Không thể xóa phòng ban khi vẫn còn nhân viên");
        }

        $stmt = $this->db->prepare("DELETE FROM departments WHERE id=?");
        return $stmt->execute([(int)$id]);
    }
}
