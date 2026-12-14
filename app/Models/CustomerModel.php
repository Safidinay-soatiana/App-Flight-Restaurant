<?php

declare(strict_types=1);

class CustomerModel
{
    public function __construct(private PDO $db) {}

    public function countActive(): int
    {
        $stmt = $this->db->query('SELECT COUNT(*) FROM customers WHERE deleted_at IS NULL');
        return (int) $stmt->fetchColumn();
    }

    public function paginateActive(int $limit, int $offset): array
    {
        $stmt = $this->db->prepare(
            'SELECT id, name, phone, email, created_at
             FROM customers
             WHERE deleted_at IS NULL
             ORDER BY id DESC
             LIMIT :limit OFFSET :offset'
        );
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    public function findActiveById(int $id): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT id, name, phone, email, created_at
             FROM customers
             WHERE id = :id AND deleted_at IS NULL'
        );
        $stmt->execute([':id' => $id]);
        $customer = $stmt->fetch();

        return $customer !== false ? $customer : null;
    }

    public function create(array $data): int
    {
        $stmt = $this->db->prepare(
            'INSERT INTO customers (name, phone, email)
             VALUES (:name, :phone, :email)'
        );
        $stmt->execute([
            ':name'  => $data['name'],
            ':phone' => $data['phone'] !== '' ? $data['phone'] : null,
            ':email' => $data['email'] !== '' ? $data['email'] : null,
        ]);

        return (int) $this->db->lastInsertId();
    }

    public function update(int $id, array $data): bool
    {
        $stmt = $this->db->prepare(
            'UPDATE customers
             SET name = :name, phone = :phone, email = :email
             WHERE id = :id AND deleted_at IS NULL'
        );
        $stmt->execute([
            ':id'    => $id,
            ':name'  => $data['name'],
            ':phone' => $data['phone'] !== '' ? $data['phone'] : null,
            ':email' => $data['email'] !== '' ? $data['email'] : null,
        ]);

        return $stmt->rowCount() > 0;
    }

    public function softDelete(int $id): bool
    {
        $stmt = $this->db->prepare(
            'UPDATE customers
             SET deleted_at = CURRENT_TIMESTAMP
             WHERE id = :id AND deleted_at IS NULL'
        );
        $stmt->execute([':id' => $id]);

        return $stmt->rowCount() > 0;
    }
}