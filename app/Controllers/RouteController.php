<?php
namespace App\Controllers;
use App\Repositories\RouteRepository;
class RouteController extends CrudController { protected string $viewPrefix='routes'; protected string $routePrefix='/routes'; protected array $required=['name','code','vehicle_id','driver_id','departure_time','expected_arrival_time','status']; protected string $entity='rota'; public function __construct(){ parent::__construct(); $this->repository=new RouteRepository(); } }
