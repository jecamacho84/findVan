<?php

declare(strict_types=1);

namespace App\Services;

use App\Core\Database;

class OperationService
{
    public function dailyOverview(?int $companyId): array
    {
        $db = Database::connection();
        $params = [];
        $conditions = ['t.operation_date = CURDATE()'];
        if ($companyId !== null) {
            $conditions[] = 't.company_id = :company_id';
            $params = ['company_id' => $companyId];
        }
        $where = ' WHERE ' . implode(' AND ', $conditions);
        $trips = $db->prepare('SELECT t.*, r.name AS route_name, v.plate, d.name AS driver_name FROM trips t JOIN routes r ON r.id = t.route_id JOIN vehicles v ON v.id = t.vehicle_id JOIN drivers d ON d.id = t.driver_id' . $where . ' ORDER BY t.start_time');
        $trips->execute($params);

        $boardingsWhere = $companyId !== null ? ' WHERE t.company_id = :company_id AND DATE(b.boarded_at) = CURDATE()' : ' WHERE DATE(b.boarded_at) = CURDATE()';
        $boardings = $db->prepare('SELECT COUNT(*) qty FROM boardings b JOIN trips t ON t.id = b.trip_id' . $boardingsWhere);
        $boardings->execute($params);

        return [
            'trips' => $trips->fetchAll(),
            'boardings' => (int)($boardings->fetch()['qty'] ?? 0),
        ];
    }
}
