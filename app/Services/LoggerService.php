<?php

declare(strict_types=1);

namespace App\Services;

use App\Core\Database;

class LoggerService
{
    public function log(string $action, string $entity, ?int $entityId = null, array $context = []): void
    {
        $stmt = Database::connection()->prepare('INSERT INTO logs (company_id, user_id, action, entity, entity_id, context, created_at) VALUES (:company_id, :user_id, :action, :entity, :entity_id, :context, NOW())');
        $stmt->execute([
            'company_id' => $_SESSION['user']['company_id'] ?? null,
            'user_id' => $_SESSION['user']['id'] ?? null,
            'action' => $action,
            'entity' => $entity,
            'entity_id' => $entityId,
            'context' => json_encode($context, JSON_UNESCAPED_UNICODE),
        ]);
    }
}
