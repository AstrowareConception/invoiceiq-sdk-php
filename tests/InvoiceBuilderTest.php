<?php

declare(strict_types=1);

namespace InvoiceIQ\SDK\Tests;

use PHPUnit\Framework\TestCase;
use InvoiceIQ\SDK\Builder\InvoiceBuilder;
use InvoiceIQ\SDK\Builder\PartyBuilder;
use InvoiceIQ\SDK\DTO\InvoiceLine;
use InvoiceIQ\SDK\DTO\RenderingOptions;
use InvoiceIQ\SDK\DTO\Logo;

class InvoiceBuilderTest extends TestCase
{
    public function testCanBuildSimpleInvoice(): void
    {
        $seller = PartyBuilder::create()
            ->setName('Ma Société')
            ->setCountryCode('FR')
            ->setVatId('FR12345678901')
            ->setAddressDetails(
                line1: '10 Rue de la Paix',
                city: 'Paris',
                postCode: '75001',
                countryCode: 'FR'
            )
            ->build();

        $buyer = PartyBuilder::create()
            ->setName('Client SAS')
            ->setCountryCode('FR')
            ->setAddressDetails(
                city: 'Lyon',
                postCode: '69001',
                countryCode: 'FR'
            )
            ->build();

        $line = new InvoiceLine(
            name: 'Prestation Service',
            quantity: 1.0,
            netPrice: 1000.0,
            totalAmount: 1000.0,
            taxRate: 20.0,
        );

        $invoice = InvoiceBuilder::create()
            ->setInvoiceNumber('INV-2024-001')
            ->setIssueDate('2024-02-22')
            ->setSeller($seller)
            ->setBuyer($buyer)
            ->addLine($line)
            ->autoCalculateTotals()
            ->build();

        $this->assertEquals('INV-2024-001', $invoice->invoiceNumber);
        $this->assertEquals(1000.0, $invoice->totalTaxExclusiveAmount);
        $this->assertEquals(200.0, $invoice->taxTotalAmount);
        $this->assertEquals(1200.0, $invoice->totalTaxInclusiveAmount);
        $this->assertCount(1, $invoice->lines);
        $this->assertCount(1, $invoice->taxes);
    }

    public function testAutoCalculateTotalsWithMultipleLines(): void
    {
        $seller = PartyBuilder::create()
            ->setName('Test Seller')
            ->setCountryCode('FR')
            ->build();

        $buyer = PartyBuilder::create()
            ->setName('Test Buyer')
            ->setCountryCode('FR')
            ->build();

        $invoice = InvoiceBuilder::create()
            ->setInvoiceNumber('INV-001')
            ->setIssueDate('2024-01-01')
            ->setSeller($seller)
            ->setBuyer($buyer)
            ->addLine(new InvoiceLine(
                name: 'Product 1',
                quantity: 2.0,
                netPrice: 100.0,
                totalAmount: 200.0,
                taxRate: 20.0,
            ))
            ->addLine(new InvoiceLine(
                name: 'Product 2',
                quantity: 1.0,
                netPrice: 300.0,
                totalAmount: 300.0,
                taxRate: 20.0,
            ))
            ->autoCalculateTotals()
            ->build();

        $this->assertEquals(500.0, $invoice->totalTaxExclusiveAmount);
        $this->assertEquals(100.0, $invoice->taxTotalAmount);
        $this->assertEquals(600.0, $invoice->totalTaxInclusiveAmount);
    }

    public function testThrowsExceptionWhenMissingRequiredFields(): void
    {
        $this->expectException(\InvalidArgumentException::class);

        InvoiceBuilder::create()
            ->setInvoiceNumber('INV-001')
            ->build(); // Missing seller, buyer, lines
    }

    public function testCanConvertToArray(): void
    {
        $seller = PartyBuilder::create()
            ->setName('Seller')
            ->setCountryCode('FR')
            ->build();

        $buyer = PartyBuilder::create()
            ->setName('Buyer')
            ->setCountryCode('FR')
            ->build();

        $invoice = InvoiceBuilder::create()
            ->setInvoiceNumber('INV-001')
            ->setIssueDate('2024-01-01')
            ->setSeller($seller)
            ->setBuyer($buyer)
            ->addLine(new InvoiceLine(
                name: 'Service',
                quantity: 1.0,
                netPrice: 100.0,
                totalAmount: 100.0,
                taxRate: 20.0,
            ))
            ->autoCalculateTotals()
            ->build();

        $array = $invoice->toArray();

        $this->assertIsArray($array);
        $this->assertArrayHasKey('invoiceNumber', $array);
        $this->assertArrayHasKey('seller', $array);
        $this->assertArrayHasKey('buyer', $array);
        $this->assertArrayHasKey('lines', $array);
        $this->assertArrayHasKey('taxes', $array);
    }
}
