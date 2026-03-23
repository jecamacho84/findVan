<?php

declare(strict_types=1);

namespace App\Repositories;

class DashboardRepository extends BaseRepository
{
    protected string $table = 'companies';
    protected function hasCompanyScope(): bool { return false; }

    public function summary(?int $companyId, bool $superAdmin): array
    {
        $scope = $superAdmin || $companyId === null ? '' : ' WHERE company_id = :company_id';
        $params = $scope ? ['company_id' => $companyId] : [];
        $map = [
            'companies_active' => ['SELECT COUNT(*) qty FROM companies WHERE status = 1', []],
            'vehicles_active' => ['SELECT COUNT(*) qty FROM vehicles ' . ($scope ? $scope . ' AND status = "active"' : 'WHERE status = "active"'), $params],
            'drivers_active' => ['SELECT COUNT(*) qty FROM drivers ' . ($scope ? $scope . ' AND status = 1' : 'WHERE status = 1'), $params],
            'passengers_active' => ['SELECT COUNT(*) qty FROM passengers ' . ($scope ? $scope . ' AND status = 1' : 'WHERE status = 1'), $params],
            'routes_active' => ['SELECT COUNT(*) qty FROM routes ' . ($scope ? $scope . ' AND status = "active"' : 'WHERE status = "active"'), $params],
            'boardings_today' => ['SELECT COUNT(*) qty FROM boardings b JOIN trips t ON t.id = b.trip_id ' . ($scope ? 'WHERE t.company_id = :company_id AND DATE(b.boarded_at) = CURDATE()' : 'WHERE DATE(b.boarded_at) = CURDATE()'), $params],
            'cancellations_today' => ['SELECT COUNT(*) qty FROM cancellations ' . ($scope ? $scope . ' AND date = CURDATE()' : 'WHERE date = CURDATE()'), $params],
        ];
        $result = [];
        foreach ($map as $key => [$sql, $bind]) {
            $stmt = $this->db->prepare($sql);
            $stmt->execute($bind);
            $result[$key] = (int)($stmt->fetch()['qty'] ?? 0);
        }
        return $result;
    }
}
