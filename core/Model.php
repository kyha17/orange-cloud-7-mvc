<?php

class Model {
    protected $db;
    protected $table;
    protected $tableColumns = null;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function insert(array $data) {
        $data = $this->filterDataByTableColumns($data);
        if (empty($data)) {
            return false;
        }

        $fields = implode(', ', array_keys($data));
        $placeholders = ':' . implode(', :', array_keys($data));

        $sql = "INSERT INTO {$this->table} ($fields) VALUES ($placeholders)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute($data);
    }

    public function update(array $data, string $condition = '', array $conditionParams = []) {
        $data = $this->filterDataByTableColumns($data);
        if (empty($data)) {
            return false;
        }

        $setStr = implode(', ', array_map(fn($k) => "$k = :$k", array_keys($data)));
        $sql = "UPDATE {$this->table} SET $setStr";
        if ($condition) {
            $sql .= " WHERE $condition";
        }

        $stmt = $this->db->prepare($sql);
        return $stmt->execute(array_merge($data, $conditionParams));
    }

    public function delete(string $condition = '', array $conditionParams = []) {
        $sql = "DELETE FROM {$this->table}";
        if ($condition) {
            $sql .= " WHERE $condition";
        }

        $stmt = $this->db->prepare($sql);
        return $stmt->execute($conditionParams);
    }

    public function getAll(string $field = '*', string $condition = '', array $params = []) {
        $sql = "SELECT $field FROM {$this->table}";
        if ($condition) {
            $sql .= " WHERE $condition";
        }

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function first(string $field = '*', string $condition = '', array $params = []) {
        $sql = "SELECT $field FROM {$this->table}";
        if ($condition) {
            $sql .= " WHERE $condition";
        }

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function lastInsertId(): string {
        return $this->db->lastInsertId();
    }

    private function filterDataByTableColumns(array $data): array {
        $columns = $this->getTableColumns();
        if (empty($columns)) {
            return $data;
        }

        return array_filter(
            $data,
            fn($value, $key) => in_array($key, $columns, true),
            ARRAY_FILTER_USE_BOTH
        );
    }

    private function getTableColumns(): array {
        if (is_array($this->tableColumns)) {
            return $this->tableColumns;
        }

        $stmt = $this->db->query("SHOW COLUMNS FROM {$this->table}");
        $cols = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $this->tableColumns = array_column($cols, 'Field');

        return $this->tableColumns;
    }
}
