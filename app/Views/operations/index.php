<div class="row g-3 mb-4">
  <div class="col-md-4"><div class="card"><div class="card-body"><div class="text-muted">Embarques confirmados hoje</div><div class="display-6"><?= e((string)$overview['boardings']) ?></div></div></div></div>
</div>
<div class="card"><div class="card-body"><h2 class="h5">Rotas do dia</h2><div class="table-responsive"><table class="table"><thead><tr><th>Rota</th><th>Veículo</th><th>Motorista</th><th>Status</th></tr></thead><tbody><?php foreach ($overview['trips'] as $trip): ?><tr><td><?= e($trip['route_name']) ?></td><td><?= e($trip['plate']) ?></td><td><?= e($trip['driver_name']) ?></td><td><?= e($trip['status']) ?></td></tr><?php endforeach; ?></tbody></table></div></div></div>
