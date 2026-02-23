<?php

declare(strict_types=1);

namespace InvoiceIQ\SDK\Services;

use InvoiceIQ\SDK\InvoiceIQClient;
use InvoiceIQ\SDK\DTO\JobResponse;
use GuzzleHttp\Psr7\Utils;

class CorrectionService
{
    public function __construct(
        private InvoiceIQClient $client
    ) {
    }

    /**
     * Corriger un document Factur-X non conforme
     *
     * @param string $filePath Chemin vers le fichier à corriger
     * @param string $mode Mode de correction ('auto' par défaut)
     * @param array $options Options: callbackUrl, referenceId, idempotencyKey
     */
    public function correct(string $filePath, string $mode = 'auto', array $options = []): JobResponse
    {
        $multipart = [
            [
                'name' => 'file',
                'contents' => Utils::tryFopen($filePath, 'r'),
                'filename' => basename($filePath),
            ],
            [
                'name' => 'mode',
                'contents' => $mode,
            ],
        ];

        if (isset($options['callbackUrl'])) {
            $multipart[] = [
                'name' => 'callbackUrl',
                'contents' => $options['callbackUrl'],
            ];
        }

        if (isset($options['referenceId'])) {
            $multipart[] = [
                'name' => 'referenceId',
                'contents' => $options['referenceId'],
            ];
        }

        $headers = [];
        if (isset($options['idempotencyKey'])) {
            $headers['Idempotency-Key'] = $options['idempotencyKey'];
        }

        $response = $this->client->request('POST', '/api/v1/corrections', [
            'multipart' => $multipart,
            'headers' => $headers,
        ]);

        return JobResponse::fromArray($response);
    }

    /**
     * Récupérer le statut d'une correction
     */
    public function get(string $jobId): JobResponse
    {
        $response = $this->client->request('GET', "/api/v1/corrections/{$jobId}");
        return JobResponse::fromArray($response);
    }
}
