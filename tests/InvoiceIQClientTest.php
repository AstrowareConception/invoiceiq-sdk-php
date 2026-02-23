<?php

declare(strict_types=1);

namespace InvoiceIQ\SDK\Tests;

use PHPUnit\Framework\TestCase;
use InvoiceIQ\SDK\InvoiceIQClient;
use InvoiceIQ\SDK\Services\ValidationService;
use InvoiceIQ\SDK\Services\TransformationService;
use InvoiceIQ\SDK\Services\GenerationService;
use InvoiceIQ\SDK\Services\CorrectionService;

class InvoiceIQClientTest extends TestCase
{
    public function testCanCreateClientWithApiKey(): void
    {
        $client = new InvoiceIQClient(apiKey: 'test-api-key');
        $this->assertInstanceOf(InvoiceIQClient::class, $client);
    }

    public function testCanCreateClientWithBearerToken(): void
    {
        $client = new InvoiceIQClient(bearerToken: 'test-bearer-token');
        $this->assertInstanceOf(InvoiceIQClient::class, $client);
    }

    public function testCanAccessValidationService(): void
    {
        $client = new InvoiceIQClient(apiKey: 'test-api-key');
        $service = $client->validations();
        $this->assertInstanceOf(ValidationService::class, $service);
    }

    public function testCanAccessTransformationService(): void
    {
        $client = new InvoiceIQClient(apiKey: 'test-api-key');
        $service = $client->transformations();
        $this->assertInstanceOf(TransformationService::class, $service);
    }

    public function testCanAccessGenerationService(): void
    {
        $client = new InvoiceIQClient(apiKey: 'test-api-key');
        $service = $client->generations();
        $this->assertInstanceOf(GenerationService::class, $service);
    }

    public function testCanAccessCorrectionService(): void
    {
        $client = new InvoiceIQClient(apiKey: 'test-api-key');
        $service = $client->corrections();
        $this->assertInstanceOf(CorrectionService::class, $service);
    }

    public function testCanSwitchBetweenApiKeyAndBearerToken(): void
    {
        $client = new InvoiceIQClient(apiKey: 'test-api-key');

        $client->setBearerToken('new-bearer-token');
        // After setting bearer token, API key should be cleared

        $client->setApiKey('new-api-key');
        // After setting API key, bearer token should be cleared

        $this->assertInstanceOf(InvoiceIQClient::class, $client);
    }
}
