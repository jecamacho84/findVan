<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Core\Auth;
use App\Core\Database;
use PDO;

abstract class BaseRepository
{
    protected PDO $db;
    protected string $table;
    protected string $primaryKey = 'id';

    public function __construct()
    {
        $this->db = Database::connection();
    }

    public function paginate(array $filters = []): array
    {
        $search = $filters['search'] ?? '';
        $companyId = $filters['company_id'] ?? null;
        $sql = "SELECT * FROM {$this->table} WHERE 1=1";
        $params = [];
        if ($companyId !== null && $this->hasCompanyScope()) {
            $sql .= ' AND company_id = :company_id';
            $params['company_id'] = $companyId;
        }
        if ($search !== '') {
            $columns = $this->searchableColumns();
            if ($columns !== []) {
                $sql .= ' AND (' . implode(' OR ', array_map(fn($column) => $column . ' LIKE :search', $columns)) . ')';
                $params['search'] = '%' . $search . '%';
            }
        }
        $sql .= ' ORDER BY id DESC LIMIT 50';
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function find(int $id): ?array
    {
        $sql = "SELECT * FROM {$this->table} WHERE {$this->primaryKey} = :id";
        if ($this->hasCompanyScope() && ($companyId = $this->currentCompanyId()) !== null && Auth::user()['role_name'] !== 'super_admin') {
            $sql .= ' AND company_id = :company_id';
        }
        $stmt = $this->db->prepare($sql);
        $params = ['id' => $id];
        if (isset($companyId) && $companyId !== null && Auth::user()['role_name'] !== 'super_admin') {
            $params['company_id'] = $companyId;
        }
        $stmt->execute($params);
        return $stmt->fetch() ?: null;
    }

    public function create(array $data): void
    {
        $keys = array_keys($data);
        $columns = implode(', ', $keys);
        $placeholders = implode(', ', array_map(fn($key) => ':' . $key, $keys));
        $stmt = $this->db->prepare("INSERT INTO {$this->table} ({$columns}) VALUES ({$placeholders})");
        $stmt->execute($data);
    }

    public function update(int $id, array $data): void
    {
        $assignments = implode(', ', array_map(fn($key) => $key . ' = :' . $key, array_keys($data)));
        $data['id'] = $id;
        $stmt = $this->db->prepare("UPDATE {$this->table} SET {$assignments} WHERE {$this->primaryKey} = :id");
        $stmt->execute($data);
    }

    public function delete(int $id): void
    {
        $stmt = $this->db->prepare("DELETE FROM {$this->table} WHERE {$this->primaryKey} = :id");
        $stmt->execute(['id' => $id]);
    }

    protected function currentCompanyId(): ?int
    {
        return Auth::user()['company_id'] ?? null;
    }

    protected function hasCompanyScope(): bool
    {
        return true;
    }

    protected function searchableColumns(): array
    {
        $stmt = $this->db->query("SHOW COLUMNS FROM {$this->table}");
        $fields = array_column($stmt->fetchAll(), 'Field');
        return array_values(array_intersect($fields, ['name', 'legal_name', 'trade_name', 'code', 'email', 'plate', 'cpf']));
    }
}

