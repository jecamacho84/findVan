<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\View;
use App\Services\LoggerService;
use App\Services\ValidationService;

abstract class BaseController
{
    protected ValidationService $validator;
    protected LoggerService $logger;

    public function __construct()
    {
        $this->validator = new ValidationService();
        $this->logger = new LoggerService();
    }

    protected function view(string $view, array $data = []): void
    {
        View::render($view, $data);
    }

    protected function companyId(): ?int
    {
        return Auth::user()['role_name'] === 'super_admin' ? null : (Auth::user()['company_id'] ?? null);
    }
}
