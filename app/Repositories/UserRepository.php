<?php

declare(strict_types=1);

namespace App\Repositories;

class UserRepository extends BaseRepository
{
    protected string $table = 'users';

    public function paginate(array $filters = []): array
    {
        $companyId = $filters['company_id'] ?? null;
        $sql = 'SELECT u.*, r.name AS role_name, c.trade_name AS company_name FROM users u LEFT JOIN roles r ON r.id = u.role_id LEFT JOIN companies c ON c.id = u.company_id WHERE 1=1';
        $params = [];
        if ($companyId !== null) {
            $sql .= ' AND u.company_id = :company_id';
            $params['company_id'] = $companyId;
        }
        $sql .= ' ORDER BY u.id DESC LIMIT 50';
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function findByLogin(string $login): ?array
    {
        $stmt = $this->db->prepare('SELECT u.*, r.name AS role_name, c.trade_name AS company_name FROM users u JOIN roles r ON r.id = u.role_id LEFT JOIN companies c ON c.id = u.company_id WHERE (u.login = :login OR u.email = :login) LIMIT 1');
        $stmt->execute(['login' => $login]);
        return $stmt->fetch() ?: null;
    }
}
