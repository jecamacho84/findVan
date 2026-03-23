<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Database;
use App\Core\Request;

class DriverAreaController extends BaseController
{
    public function index(): void
    {
        Auth::requireAuth(['driver']);
        $stmt = Database::connection()->prepare('SELECT t.*, r.name AS route_name, v.plate FROM trips t JOIN routes r ON r.id = t.route_id JOIN vehicles v ON v.id = t.vehicle_id WHERE t.driver_id = :driver_id AND t.operation_date = CURDATE()');
        $stmt->execute(['driver_id' => Auth::user()['driver_id'] ?? 0]);
        $trips = $stmt->fetchAll();
        $this->view('driver_area/index', ['trips' => $trips, 'title' => 'Área do Motorista']);
    }

    public function location(): void
    {
        Auth::requireAuth(['driver']);
        verify_csrf();
        $stmt = Database::connection()->prepare('INSERT INTO vehicle_locations (company_id, vehicle_id, route_id, latitude, longitude, speed, direction, ignition_on, positioned_at, created_at) VALUES (:company_id, :vehicle_id, :route_id, :latitude, :longitude, :speed, :direction, :ignition_on, NOW(), NOW())');
        $stmt->execute([
            'company_id' => Auth::user()['company_id'],
            'vehicle_id' => Request::input('vehicle_id'),
            'route_id' => Request::input('route_id'),
            'latitude' => Request::input('latitude'),
            'longitude' => Request::input('longitude'),
            'speed' => Request::input('speed', 0),
            'direction' => Request::input('direction', 0),
            'ignition_on' => Request::input('ignition_on', 1),
        ]);
        flash('success', 'Localização enviada.');
        redirect('/driver-area');
    }
}
