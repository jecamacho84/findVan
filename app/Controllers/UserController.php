<?php
namespace App\Controllers;
use App\Repositories\UserRepository;
class UserController extends CrudController { protected string $viewPrefix='users'; protected string $routePrefix='/users'; protected array $required=['name','email','login','password','role_id']; protected string $entity='usuário'; public function __construct(){ parent::__construct(); $this->repository=new UserRepository(); } protected function payload(): array { $data=parent::payload(); $data['password']=password_hash((string)$data['password'], PASSWORD_DEFAULT); $data['status']=$data['status'] ?? 1; return $data; } }
