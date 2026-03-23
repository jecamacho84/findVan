<?php
namespace App\Controllers;
use App\Repositories\VehicleRepository;
class VehicleController extends CrudController { protected string $viewPrefix='vehicles'; protected string $routePrefix='/vehicles'; protected array $required=['plate','vehicle_type','brand','model','capacity','status']; protected string $entity='veículo'; public function __construct(){ parent::__construct(); $this->repository=new VehicleRepository(); } }
