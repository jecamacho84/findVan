<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Database;
use App\Core\Response;

class MonitoringController extends BaseController
{
    public function index(): void
    {
        Auth::requireAuth();
        $this->view('monitoring/index', ['title' => 'Monitoramento']);
    }

    public function positions(): void
    {
        Auth::requireAuth();
        $sql = 'SELECT lv.*, v.plate, r.name AS route_name FROM vehicle_locations lv JOIN vehicles v ON v.id = lv.vehicle_id LEFT JOIN routes r ON r.id = lv.route_id WHERE 1=1';
        $params = [];
        if ($this->companyId() !== null) {
            $sql .= ' AND lv.company_id = :company_id';
            $params['company_id'] = $this->companyId();
        }
        $sql .= ' ORDER BY lv.positioned_at DESC LIMIT 20';
        $stmt = Database::connection()->prepare($sql);
        $stmt->execute($params);
        Response::json(['data' => $stmt->fetchAll()]);
    }
}
