<?php

declare(strict_types=1);

namespace App\Repositories;

class FinanceRepository extends BaseRepository
{
    protected string $table = 'charges';

    public function dashboard(?int $companyId): array
    {
        $sql = 'SELECT 
            SUM(CASE WHEN status = "paid" THEN final_amount ELSE 0 END) AS total_paid,
            SUM(CASE WHEN status IN ("pending","overdue") THEN final_amount ELSE 0 END) AS total_pending,
            SUM(CASE WHEN status = "overdue" THEN 1 ELSE 0 END) AS overdue_count
            FROM charges WHERE 1=1';
        $params = [];
        if ($companyId !== null) {
            $sql .= ' AND company_id = :company_id';
            $params['company_id'] = $companyId;
        }
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetch() ?: [];
    }
}
