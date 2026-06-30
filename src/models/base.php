<?php
class BaseModel {
    protected PDO $db;

    public function __construct() {
        $this->db = Database::connect();
    }

    // Semua model pakai method ini — tidak perlu tulis prepare+execute berulang
    protected function query(string $sql, array $params = []): PDOStatement {
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt;
    }


    public function beginTransaction(){
        return $this->db->beginTransaction();
    }

    public function rollBack(){
        return $this->db->rollBack();
    }

    public function commit(){
        return $this->db->commit();
    }
}