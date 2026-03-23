<?php

declare(strict_types=1);

namespace App\Services;

use App\Core\Database;

class WhatsAppService
{
    public function send(int $companyId, string $phone, string $template, string $message): void
    {
        $stmt = Database::connection()->prepare('INSERT INTO notifications (company_id, channel, recipient, template_name, message, status, created_at) VALUES (:company_id, :channel, :recipient, :template_name, :message, :status, NOW())');
        $stmt->execute([
            'company_id' => $companyId,
            'channel' => 'whatsapp',
            'recipient' => $phone,
            'template_name' => $template,
            'message' => $message,
            'status' => config('whatsapp.provider') === 'mock' ? 'queued' : 'sent',
        ]);
    }
}
