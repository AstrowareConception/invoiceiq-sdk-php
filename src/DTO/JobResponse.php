<?php

declare(strict_types=1);

namespace InvoiceIQ\SDK\DTO;

class JobResponse
{
    public function __construct(
        public string $id,
        public string $status,
        public ?string $downloadUrl = null,
        public ?string $reportDownloadUrl = null,
        public ?array $report = null,
        public ?string $error = null,
    ) {
    }

    public static function fromArray(array $data): self
    {
        return new self(
            id: $data['id'] ?? $data['jobId'] ?? '',
            status: $data['status'] ?? 'unknown',
            downloadUrl: $data['downloadUrl'] ?? null,
            reportDownloadUrl: $data['reportDownloadUrl'] ?? null,
            report: $data['report'] ?? null,
            error: $data['error'] ?? null,
        );
    }

    public function isCompleted(): bool
    {
        return strtolower($this->status) === 'completed';
    }

    public function isFailed(): bool
    {
        return strtolower($this->status) === 'failed';
    }

    public function isPending(): bool
    {
        return in_array(strtolower($this->status), ['pending', 'processing', 'queued']);
    }
}
