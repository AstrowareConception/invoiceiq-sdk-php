<?php

declare(strict_types=1);

namespace InvoiceIQ\SDK\Services;

use InvoiceIQ\SDK\InvoiceIQClient;
use InvoiceIQ\SDK\DTO\JobResponse;
use GuzzleHttp\Psr7\Utils;

class ValidationService
{
    public function __construct(
        private InvoiceIQClient $client
    ) {
    }

    /**
     * Valider un document PDF ou Factur-X
     *
     * @param string $filePath Chemin vers le fichier PDF à valider
     * @param array $options Options: callbackUrl, referenceId, idempotencyKey
     */
    public function validate(string $filePath, array $options = []): JobResponse
    {
        $multipart = [
            [
                'name' => 'file',
                'contents' => Utils::tryFopen($filePath, 'r'),
                'filename' => basename($filePath),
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

        $response = $this->client->request('POST', '/v1/validations', [
            'multipart' => $multipart,
            'headers' => $headers,
        ]);

        return JobResponse::fromArray($response);
    }

    /**
     * Récupérer le statut d'une validation
     */
    public function get(string $id): JobResponse
    {
        $response = $this->client->request('GET', "/v1/validations/{$id}");
        return JobResponse::fromArray($response);
    }

    /**
     * Récupérer le rapport de validation
     */
    public function getReport(string $id): array
    {
        return $this->client->request('GET', "/v1/validations/{$id}/report");
    }

    /**
     * Lister les validations avec pagination
     */
    public function list(array $params = []): array
    {
        $query = http_build_query($params);
        return $this->client->request('GET', "/v1/validations?{$query}");
    }
}
