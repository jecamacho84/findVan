<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Repositories\FinanceRepository;

class FinanceController extends BaseController
{
    public function index(): void
    {
        Auth::requireAuth();
        $items = (new FinanceRepository())->paginate(['company_id' => $this->companyId()]);
        $summary = (new FinanceRepository())->dashboard($this->companyId());
        $this->view('finance/index', ['items' => $items, 'summary' => $summary, 'title' => 'Financeiro']);
    }
}
