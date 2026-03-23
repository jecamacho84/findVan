<div class="d-flex justify-content-between align-items-center mb-4">
  <div>
    <h1 class="h3 mb-0"><?= e($title ?? '') ?></h1>
    <small class="text-muted">Operação multiempresa de transporte de passageiros</small>
  </div>
  <div class="text-end">
    <strong><?= e($_SESSION['user']['name'] ?? 'Visitante') ?></strong><br>
    <small><?= e($_SESSION['user']['company_name'] ?? 'Super Administração') ?></small>
  </div>
</div>
