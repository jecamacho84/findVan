<aside class="sidebar bg-dark text-white p-3">
  <h4 class="mb-4">FindVan</h4>
  <nav class="nav flex-column gap-1">
    <a class="nav-link text-white" href="/dashboard">Dashboard</a>
    <a class="nav-link text-white" href="/companies">Empresas</a>
    <a class="nav-link text-white" href="/users">Usuários</a>
    <a class="nav-link text-white" href="/drivers">Motoristas</a>
    <a class="nav-link text-white" href="/vehicles">Veículos</a>
    <a class="nav-link text-white" href="/passengers">Passageiros</a>
    <a class="nav-link text-white" href="/routes">Rotas</a>
    <a class="nav-link text-white" href="/operations">Operação diária</a>
    <a class="nav-link text-white" href="/monitoring">Monitoramento</a>
    <a class="nav-link text-white" href="/finance">Financeiro</a>
    <a class="nav-link text-white" href="/passenger-area">Área do Passageiro</a>
    <a class="nav-link text-white" href="/driver-area">Área do Motorista</a>
    <form method="post" action="/logout" class="mt-3"><?= csrf_field() ?><button class="btn btn-outline-light btn-sm w-100">Sair</button></form>
  </nav>
</aside>
