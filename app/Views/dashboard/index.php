<div class="row g-3 mb-4">
  <?php foreach ([
    'Empresas ativas' => $summary['companies_active'] ?? 0,
    'Veículos ativos' => $summary['vehicles_active'] ?? 0,
    'Motoristas ativos' => $summary['drivers_active'] ?? 0,
    'Passageiros ativos' => $summary['passengers_active'] ?? 0,
    'Rotas ativas' => $summary['routes_active'] ?? 0,
    'Embarques hoje' => $summary['boardings_today'] ?? 0,
    'Cancelamentos hoje' => $summary['cancellations_today'] ?? 0,
    'Recebido' => 'R$ ' . number_format((float)($finance['total_paid'] ?? 0),2,',','.'),
  ] as $label => $value): ?>
  <div class="col-md-3"><div class="card shadow-sm"><div class="card-body"><div class="text-muted small"><?= e($label) ?></div><div class="display-6"><?= e((string)$value) ?></div></div></div></div>
  <?php endforeach; ?>
</div>
<div class="card shadow-sm"><div class="card-body"><h2 class="h5">Visão geral</h2><p>Dashboard preparado para multiempresa, operação diária, financeiro, monitoramento e futuras integrações com GPS/WhatsApp.</p></div></div>
