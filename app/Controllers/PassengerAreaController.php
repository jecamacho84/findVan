<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Database;
use App\Core\Request;
use App\Services\WhatsAppService;

class PassengerAreaController extends BaseController
{
    public function index(): void
    {
        Auth::requireAuth(['passenger','guardian']);
        $userId = Auth::user()['id'];
        $stmt = Database::connection()->prepare('SELECT p.*, r.name AS route_name, v.plate, c.trade_name AS company_name FROM passengers p LEFT JOIN routes r ON r.id = p.route_id LEFT JOIN vehicles v ON v.id = p.vehicle_id LEFT JOIN companies c ON c.id = p.company_id WHERE p.user_id = :user_id LIMIT 1');
        $stmt->execute(['user_id' => $userId]);
        $passenger = $stmt->fetch();
        $historyStmt = Database::connection()->prepare('SELECT * FROM cancellations WHERE cancelled_by_user_id = :user_id ORDER BY id DESC LIMIT 10');
        $historyStmt->execute(['user_id' => $userId]);
        $history = $historyStmt->fetchAll();
        $this->view('passenger_area/index', compact('passenger', 'history') + ['title' => 'Área do Passageiro']);
    }

    public function cancel(): void
    {
        Auth::requireAuth(['passenger','guardian']);
        verify_csrf();
        $date = (string) Request::input('date');
        $reason = (string) Request::input('reason');
        $stmt = Database::connection()->prepare('INSERT INTO cancellations (company_id, passenger_id, route_id, vehicle_id, date, reason, cancelled_by_user_id, cancelled_at, status) SELECT company_id, id, route_id, vehicle_id, :date, :reason, user_id, NOW(), "cancelled" FROM passengers WHERE user_id = :user_id LIMIT 1');
        $stmt->execute(['date' => $date, 'reason' => $reason, 'user_id' => Auth::user()['id']]);
        (new WhatsAppService())->send((int) Auth::user()['company_id'], Auth::user()['phone'] ?? '', 'cancelamento', 'Cancelamento registrado para ' . $date);
        flash('success', 'Cancelamento registrado.');
        redirect('/passenger-area');
    }
}
