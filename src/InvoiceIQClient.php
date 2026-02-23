<?php

declare(strict_types=1);

namespace InvoiceIQ\SDK;

use GuzzleHttp\Client;
use GuzzleHttp\Exception\GuzzleException;
use InvoiceIQ\SDK\Services\ValidationService;
use InvoiceIQ\SDK\Services\TransformationService;
use InvoiceIQ\SDK\Services\GenerationService;
use InvoiceIQ\SDK\Services\CorrectionService;
use InvoiceIQ\SDK\Exceptions\InvoiceIQException;

class InvoiceIQClient
{
    private Client $httpClient;
    private string $baseUrl;
    private ?string $apiKey;
    private ?string $bearerToken;

    public function __construct(
        string $baseUrl = 'https://api.invoiceiq.fr',
        ?string $apiKey = null,
        ?string $bearerToken = null,
        array $httpOptions = []
    ) {
        $this->baseUrl = rtrim($baseUrl, '/');
        $this->apiKey = $apiKey;
        $this->bearerToken = $bearerToken;

        $defaultOptions = [
            'base_uri' => $this->baseUrl,
            'timeout' => 30,
            'http_errors' => false,
        ];

        $this->httpClient = new Client(array_merge($defaultOptions, $httpOptions));
    }

    /**
     * Service de validation de documents Factur-X
     */
    public function validations(): ValidationService
    {
        return new ValidationService($this);
    }

    /**
     * Service de transformation PDF vers Factur-X
     */
    public function transformations(): TransformationService
    {
        return new TransformationService($this);
    }

    /**
     * Service de génération complète de factures Factur-X
     */
    public function generations(): GenerationService
    {
        return new GenerationService($this);
    }

    /**
     * Service de correction de factures Factur-X
     */
    public function corrections(): CorrectionService
    {
        return new CorrectionService($this);
    }

    /**
     * Effectue une requête HTTP
     *
     * @throws InvoiceIQException
     */
    public function request(string $method, string $uri, array $options = []): array
    {
        // Ajouter les headers d'authentification
        $headers = $options['headers'] ?? [];

        if ($this->apiKey) {
            $headers['X-API-KEY'] = $this->apiKey;
        } elseif ($this->bearerToken) {
            $headers['Authorization'] = "Bearer {$this->bearerToken}";
        }

        $options['headers'] = $headers;

        try {
            $response = $this->httpClient->request($method, $uri, $options);
            $statusCode = $response->getStatusCode();
            $body = (string) $response->getBody();
            $data = json_decode($body, true);

            if ($statusCode >= 400) {
                throw InvoiceIQException::fromResponse($statusCode, $data ?? ['message' => $body]);
            }

            return $data ?? [];
        } catch (GuzzleException $e) {
            throw new InvoiceIQException('HTTP request failed: ' . $e->getMessage(), 0, $e);
        }
    }

    /**
     * Configure une clé API
     */
    public function setApiKey(string $apiKey): self
    {
        $this->apiKey = $apiKey;
        $this->bearerToken = null;
        return $this;
    }

    /**
     * Configure un token Bearer (JWT)
     */
    public function setBearerToken(string $bearerToken): self
    {
        $this->bearerToken = $bearerToken;
        $this->apiKey = null;
        return $this;
    }

    public function getHttpClient(): Client
    {
        return $this->httpClient;
    }
}
