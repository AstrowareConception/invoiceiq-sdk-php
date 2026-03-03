<?php

declare(strict_types=1);

namespace InvoiceIQ\SDK\Services;

use InvoiceIQ\SDK\InvoiceIQClient;
use InvoiceIQ\SDK\DTO\Invoice;
use InvoiceIQ\SDK\DTO\JobResponse;

class GenerationService
{
    public function __construct(
        private InvoiceIQClient $client
    ) {
    }

    /**
     * Générer une facture Factur-X complète (PDF + XML)
     *
     * @param Invoice|array $invoice Données de la facture
     * @param array $options Options: callbackUrl, referenceId, idempotencyKey
     */
    public function generate(Invoice|array $invoice, array $options = []): JobResponse
    {
        if ($invoice instanceof Invoice) {
            // Pour la génération, l'API attend des champs d'adresse à plat (PartyDetailDto)
            $invoice->seller->flattenAddress();
            $invoice->buyer->flattenAddress();
            $payload = $invoice->toArray();
            
            // Supprimer l'objet 'address' s'il est présent pour éviter les conflits avec les champs à plat
            unset($payload['seller']['address']);
            unset($payload['buyer']['address']);
        } else {
            $payload = $invoice;
        }

        $headers = [];
        if (isset($options['idempotencyKey'])) {
            $headers['Idempotency-Key'] = $options['idempotencyKey'];
        }

        // Ajouter callbackUrl et referenceId au payload si fournis
        if (isset($options['callbackUrl'])) {
            $payload['callbackUrl'] = $options['callbackUrl'];
        }

        if (isset($options['referenceId'])) {
            $payload['referenceId'] = $options['referenceId'];
        }

        $response = $this->client->request('POST', '/api/v1/generations', [
            'json' => $payload,
            'headers' => $headers,
        ]);

        return JobResponse::fromArray($response);
    }

    /**
     * Récupérer le statut d'une génération
     */
    public function get(string $jobId): JobResponse
    {
        $response = $this->client->request('GET', "/api/v1/generations/{$jobId}");
        return JobResponse::fromArray($response);
    }

    /**
     * Lister les générations avec pagination
     */
    public function list(array $params = []): array
    {
        $query = http_build_query($params);
        return $this->client->request('GET', "/api/v1/generations?{$query}");
    }
}
