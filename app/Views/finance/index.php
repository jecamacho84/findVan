<div class="row g-3 mb-4">
  <div class="col-md-4"><div class="card"><div class="card-body"><small class="text-muted">Total recebido</small><div class="h3">R$ <?= number_format((float)($summary['total_paid'] ?? 0),2,',','.') ?></div></div></div></div>
  <div class="col-md-4"><div class="card"><div class="card-body"><small class="text-muted">Total pendente</small><div class="h3">R$ <?= number_format((float)($summary['total_pending'] ?? 0),2,',','.') ?></div></div></div></div>
  <div class="col-md-4"><div class="card"><div class="card-body"><small class="text-muted">Inadimplentes</small><div class="h3"><?= e((string)($summary['overdue_count'] ?? 0)) ?></div></div></div></div>
</div>
<div class="card"><div class="table-responsive"><table class="table table-striped"><thead><tr><th>ID</th><th>Referência</th><th>Valor final</th><th>Status</th></tr></thead><tbody><?php foreach ($items as $item): ?><tr><td><?= e($item['id']) ?></td><td><?= e($item['reference']) ?></td><td>R$ <?= number_format((float)$item['final_amount'],2,',','.') ?></td><td><?= e($item['status']) ?></td></tr><?php endforeach; ?></tbody></table></div></div>
