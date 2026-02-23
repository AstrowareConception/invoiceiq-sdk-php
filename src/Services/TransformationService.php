<?php

declare(strict_types=1);

namespace InvoiceIQ\SDK\Services;

use InvoiceIQ\SDK\InvoiceIQClient;
use InvoiceIQ\SDK\DTO\Invoice;
use InvoiceIQ\SDK\DTO\JobResponse;
use GuzzleHttp\Psr7\Utils;

class TransformationService
{
    public function __construct(
        private InvoiceIQClient $client
    ) {
    }

    /**
     * Transformer un PDF simple en Factur-X (BASIC)
     *
     * @param string $filePath Chemin vers le fichier PDF source
     * @param Invoice|array $metadata Métadonnées de la facture
     * @param array $options Options: callbackUrl, referenceId, idempotencyKey
     */
    public function transform(string $filePath, Invoice|array $metadata, array $options = []): JobResponse
    {
        $metadataJson = is_array($metadata) ? $metadata : $metadata->toArray();

        $multipart = [
            [
                'name' => 'file',
                'contents' => Utils::tryFopen($filePath, 'r'),
                'filename' => basename($filePath),
            ],
            [
                'name' => 'metadata',
                'contents' => json_encode($metadataJson),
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

        $response = $this->client->request('POST', '/api/v1/transformations', [
            'multipart' => $multipart,
            'headers' => $headers,
        ]);

        return JobResponse::fromArray($response);
    }

    /**
     * Récupérer le statut d'une transformation
     */
    public function get(string $jobId): JobResponse
    {
        $response = $this->client->request('GET', "/api/v1/transformations/{$jobId}");
        return JobResponse::fromArray($response);
    }

    /**
     * Lister les transformations avec pagination
     */
    public function list(array $params = []): array
    {
        $query = http_build_query($params);
        return $this->client->request('GET', "/api/v1/transformations?{$query}");
    }
}
