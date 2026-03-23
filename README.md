# FindVan

Sistema web multiempresa para gestão de transporte de passageiros com foco em van escolar, fretado, micro-ônibus e ônibus.

## Stack
- PHP 8.3
- MySQL 8
- Docker + Docker Compose
- Nginx
- Bootstrap 5 + HTML/CSS/JS
- Arquitetura MVC com camada de repositórios e serviços
- API REST para monitoramento em tempo real

## Funcionalidades entregues
- Autenticação com hash seguro e proteção CSRF.
- Estrutura multiempresa com isolamento por `company_id`.
- Dashboard administrativo com indicadores operacionais e financeiros.
- CRUD funcional para empresas, usuários, motoristas, veículos, passageiros e rotas.
- Operação diária com viagens e embarques do dia.
- Área do passageiro com cancelamento de embarque.
- Área do motorista com envio de localização.
- Módulo de monitoramento com mapa Leaflet/OpenStreetMap.
- Módulo financeiro com cobranças e resumo de recebimentos.
- Serviços preparados para integração futura com WhatsApp e GPS.
- Logs de auditoria e ações críticas.

## Estrutura
```text
app/
  Config/
  Controllers/
  Core/
  Repositories/
  Services/
  Views/
public/
database/
  migrations/
  seeds/
docker/
scripts/
```

## Subindo com Docker
```bash
cp .env.example .env
./scripts/init.sh
```

Depois acesse: `http://localhost:8080`

## Credenciais seed
- Super Admin: `superadmin` / `password`
- Admin Empresa: `ana` / `password`
- Motorista: `carlos` / `password`
- Passageiro: `pedro` / `password`
- Responsável: `maria` / `password`

## Banco de dados
- `database/migrations/schema.sql`: schema completo com FKs e índices.
- `database/seeds/seed.sql`: massa inicial com empresas, usuários, rotas, viagens, cobranças e localização.

## Módulos previstos para expansão
- Recuperação de senha via e-mail/SMS/WhatsApp.
- WebSocket/SSE para tracking em tempo real em alta frequência.
- Integração com GPS real via webhook/API.
- Exportação PDF/Excel.
- Check-in por QR Code.
- Upload de documentos e contratos.
- PWA/mobile app.

## Notas técnicas
- O roteamento fica em `public/index.php`.
- A autenticação e o controle de acesso ficam em `app/Core/Auth.php`.
- O isolamento multiempresa é aplicado nos repositórios com filtro por `company_id`.
- O serviço `WhatsAppService` registra histórico de mensagens e permite troca futura do provider.
- O monitoramento em mapa usa o endpoint `/api/positions`.

## Comandos úteis
```bash
docker compose up -d --build
docker compose logs -f web
docker compose exec app php -l public/index.php
```
