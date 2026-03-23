<div class="container py-5">
  <div class="row justify-content-center">
    <div class="col-md-4">
      <div class="card shadow-sm">
        <div class="card-body p-4">
          <h2 class="h4 mb-3">Entrar no FindVan</h2>
          <?php if ($msg = flash('error')): ?><div class="alert alert-danger"><?= e($msg) ?></div><?php endif; ?>
          <form method="post" action="/login">
            <?= csrf_field() ?>
            <div class="mb-3"><label class="form-label">Login ou e-mail</label><input name="login" class="form-control" required></div>
            <div class="mb-3"><label class="form-label">Senha</label><input type="password" name="password" class="form-control" required></div>
            <button class="btn btn-primary w-100">Acessar</button>
          </form>
          <div class="mt-3 small text-muted">Usuário seed: superadmin / senha: password</div>
        </div>
      </div>
    </div>
  </div>
</div>
