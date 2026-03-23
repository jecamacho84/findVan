<?php
namespace App\Repositories;
class CompanyRepository extends BaseRepository { protected string $table = 'companies'; protected function hasCompanyScope(): bool { return false; } }
