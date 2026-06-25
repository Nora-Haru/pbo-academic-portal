<?php
class Buku 
{
    private PDO $conn;
    private string $table_name = "buku";

    public function __construct(PDO $db) 
    {
        $this->conn = $db;
    }

    public function create(string $judul, string $penulis, int $tahun): bool 
    {
        $query = "INSERT INTO " . $this->table_name . " SET judul=:judul, penulis=:penulis, tahun=:tahun";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":judul", $judul);
        $stmt->bindParam(":penulis", $penulis);
        $stmt->bindParam(":tahun", $tahun);
        return $stmt->execute();
    }

    public function readAll(): array 
    {
        $query = "SELECT * FROM " . $this->table_name . " ORDER BY id DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById(int $id): ?array 
    {
        $query = "SELECT * FROM " . $this->table_name . " WHERE id = :id LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $id);
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result ?: null;
    }

    public function update(int $id, string $judul, string $penulis, int $tahun): bool 
    {
        $query = "UPDATE " . $this->table_name . " SET judul=:judul, penulis=:penulis, tahun=:tahun WHERE id=:id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":judul", $judul);
        $stmt->bindParam(":penulis", $penulis);
        $stmt->bindParam(":tahun", $tahun);
        $stmt->bindParam(":id", $id);
        return $stmt->execute();
    }

    public function delete(int $id): bool 
    {
        $query = "DELETE FROM " . $this->table_name . " WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $id);
        return $stmt->execute();
    }
}
?>