<?php

require_once __DIR__ . "/Database.php";

class BaseModel
{
    protected $pdo;
    protected $table;
    protected $primaryKey;

    public function __construct()
    {
        $database = new Database();

        $this->pdo = $database->connect();
    }

    public function getAll()
    {
        $sql = "SELECT * FROM {$this->table}";

        $stmt = $this->pdo->query($sql);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById($id)
    {
        $sql = "SELECT * FROM {$this->table}
                WHERE {$this->primaryKey} = :id";

        $stmt = $this->pdo->prepare($sql);

        $stmt->execute([
            "id" => $id
        ]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function insert($data)
    {
        $columns = implode(", ", array_keys($data));

        $placeholders = ":" . implode(", :", array_keys($data));

        $sql = "INSERT INTO {$this->table}
                ($columns)
                VALUES ($placeholders)";

        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute($data);
    }

    public function update($id, $data)
    {
        $set = "";

        foreach ($data as $column => $value) {
            $set .= "$column = :$column, ";
        }
// rtrim: xóa kí tự , ở cuối chuỗi
        $set = rtrim($set, ", ");

        $sql = "UPDATE {$this->table}
                SET $set
                WHERE {$this->primaryKey} = :id";

        $stmt = $this->pdo->prepare($sql);

        $data["id"] = $id;

        return $stmt->execute($data);
    }

    public function delete($id)
    {
        $sql = "DELETE FROM {$this->table}
                WHERE {$this->primaryKey} = :id";

        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            "id" => $id
        ]);
    }

    // Lấy kết nối database để sử dụng transaction(giao dịch)
    public function getPDO()
    {
        return $this->pdo;
    }
}

