<div class="d-flex justify-content-between mb-3">
  <form class="d-flex" method="get">
    <input class="form-control me-2" name="search" placeholder="Buscar">
  </form>
  <a href="<?= '/' . basename(dirname(__FILE__)) ?>/create" class="btn btn-primary">Novo cadastro</a>
</div>
<div class="card shadow-sm">
  <div class="table-responsive">
    <table class="table table-hover mb-0">
      <thead><tr><th>ID</th><th>Dados</th></tr></thead>
      <tbody>
      <?php foreach ($items as $item): ?>
        <tr>
          <td><?= e($item['id']) ?></td>
          <td><pre class="mb-0 small"><?php print_r($item); ?></pre></td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
