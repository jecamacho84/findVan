<?php
namespace App\Controllers;
use App\Repositories\PassengerRepository;
class PassengerController extends CrudController { protected string $viewPrefix='passengers'; protected string $routePrefix='/passengers'; protected array $required=['name','cpf','phone','pickup_address','dropoff_address','expected_arrival_time','status']; protected string $entity='passageiro'; public function __construct(){ parent::__construct(); $this->repository=new PassengerRepository(); } }
