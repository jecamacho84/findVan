<?php
namespace App\Controllers;
use App\Core\Auth; use App\Repositories\CompanyRepository;
class CompanyController extends CrudController { protected string $viewPrefix='companies'; protected string $routePrefix='/companies'; protected array $required=['legal_name','trade_name','cnpj','email']; protected string $entity='empresa'; public function __construct(){ parent::__construct(); $this->repository=new CompanyRepository(); } public function index(): void { Auth::requireAuth(['super_admin']); parent::index(); } public function create(): void { Auth::requireAuth(['super_admin']); parent::create(); } public function store(): void { Auth::requireAuth(['super_admin']); parent::store(); } }
