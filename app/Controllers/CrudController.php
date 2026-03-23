<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Request;

abstract class CrudController extends BaseController
{
    protected string $viewPrefix;
    protected string $routePrefix;
    protected object $repository;
    protected array $required = [];
    protected string $entity = 'registro';

    public function index(): void
    {
        Auth::requireAuth();
        $items = $this->repository->paginate(['company_id' => $this->companyId(), 'search' => (string) Request::input('search', '')]);
        $this->view($this->viewPrefix . '/index', ['items' => $items, 'title' => ucfirst($this->entity)]);
    }

    public function create(): void
    {
        Auth::requireAuth();
        $this->view($this->viewPrefix . '/form', ['item' => null, 'title' => 'Novo ' . ucfirst($this->entity)]);
    }

    public function store(): void
    {
        Auth::requireAuth();
        verify_csrf();
        $data = $this->payload();
        $this->validator->validateRequired($data, $this->required);
        $this->repository->create($data);
        $this->logger->log('create', $this->entity, null, $data);
        flash('success', ucfirst($this->entity) . ' cadastrado com sucesso.');
        redirect($this->routePrefix);
    }

    protected function payload(): array
    {
        $data = Request::all();
        unset($data['_csrf']);
        if (array_key_exists('company_id', $data) === false && $this->companyId() !== null) {
            $data['company_id'] = $this->companyId();
        }
        return $data;
    }
}
