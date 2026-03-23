<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Services\OperationService;

class OperationController extends BaseController
{
    public function index(): void
    {
        Auth::requireAuth();
        $overview = (new OperationService())->dailyOverview($this->companyId());
        $this->view('operations/index', ['overview' => $overview, 'title' => 'Operação diária']);
    }
}
