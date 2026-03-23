<?php
namespace App\Controllers;
use App\Repositories\DriverRepository;
class DriverController extends CrudController { protected string $viewPrefix='drivers'; protected string $routePrefix='/drivers'; protected array $required=['name','cpf','phone','cnh_number']; protected string $entity='motorista'; public function __construct(){ parent::__construct(); $this->repository=new DriverRepository(); } }
