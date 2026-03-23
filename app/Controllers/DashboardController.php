<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Repositories\DashboardRepository;
use App\Repositories\FinanceRepository;

class DashboardController extends BaseController
{
    public function index(): void
    {
        Auth::requireAuth();
        $companyId = $this->companyId();
        $summary = (new DashboardRepository())->summary($companyId, Auth::user()['role_name'] === 'super_admin');
        $finance = (new FinanceRepository())->dashboard($companyId);
        $this->view('dashboard/index', compact('summary', 'finance') + ['title' => 'Dashboard']);
    }
}
