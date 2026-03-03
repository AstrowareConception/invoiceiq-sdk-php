<?php

declare(strict_types=1);

namespace InvoiceIQ\SDK\Builder;

use InvoiceIQ\SDK\DTO\Invoice;
use InvoiceIQ\SDK\DTO\Party;
use InvoiceIQ\SDK\DTO\InvoiceLine;
use InvoiceIQ\SDK\DTO\TaxSummary;
use InvoiceIQ\SDK\DTO\RenderingOptions;

/**
 * Builder pour créer des factures facilement avec une API fluide
 */
class InvoiceBuilder
{
    private string $invoiceNumber;
    private string $issueDate;
    private ?string $dueDate = null;
    private string $currency = 'EUR';
    private string $typeCode = '380';
    private ?Party $seller = null;
    private ?Party $buyer = null;
    private array $lines = [];
    private array $taxes = [];
    private array $taxSummaries = [];
    private ?string $purchaseOrderReference = null;
    private ?string $templateId = null;
    private ?string $notes = null;
    private ?PaymentMeans $paymentMeans = null;
    private ?RenderingOptions $rendering = null;

    public function __construct()
    {
    }

    public static function create(): self
    {
        return new self();
    }

    public function setInvoiceNumber(string $invoiceNumber): self
    {
        $this->invoiceNumber = $invoiceNumber;
        return $this;
    }

    public function setIssueDate(string $issueDate): self
    {
        $this->issueDate = $issueDate;
        return $this;
    }

    public function setDueDate(string $dueDate): self
    {
        $this->dueDate = $dueDate;
        return $this;
    }

    public function setCurrency(string $currency): self
    {
        $this->currency = $currency;
        return $this;
    }

    public function setTypeCode(string $typeCode): self
    {
        $this->typeCode = $typeCode;
        return $this;
    }

    public function setSeller(Party $seller): self
    {
        $this->seller = $seller;
        return $this;
    }

    public function setBuyer(Party $buyer): self
    {
        $this->buyer = $buyer;
        return $this;
    }

    public function addLine(InvoiceLine $line): self
    {
        $this->lines[] = $line;
        return $this;
    }

    public function addLines(array $lines): self
    {
        foreach ($lines as $line) {
            $this->addLine($line);
        }
        return $this;
    }

    public function addTax(TaxSummary $tax): self
    {
        $this->taxes[] = $tax;
        return $this;
    }

    public function addTaxes(array $taxes): self
    {
        foreach ($taxes as $tax) {
            $this->addTax($tax);
        }
        return $this;
    }

    public function addTaxSummary(TaxSummary $taxSummary): self
    {
        $this->taxSummaries[] = $taxSummary;
        return $this;
    }

    public function addTaxSummaries(array $taxSummaries): self
    {
        foreach ($taxSummaries as $taxSummary) {
            $this->addTaxSummary($taxSummary);
        }
        return $this;
    }

    public function setPurchaseOrderReference(string $reference): self
    {
        $this->purchaseOrderReference = $reference;
        return $this;
    }

    public function setTemplateId(string $templateId): self
    {
        $this->templateId = $templateId;
        return $this;
    }

    public function setNotes(string $notes): self
    {
        $this->notes = $notes;
        return $this;
    }

    public function setPaymentMeans(PaymentMeans $paymentMeans): self
    {
        $this->paymentMeans = $paymentMeans;
        return $this;
    }

    public function setRendering(RenderingOptions $rendering): self
    {
        $this->rendering = $rendering;
        return $this;
    }

    /**
     * Calculer automatiquement les totaux à partir des lignes
     */
    public function autoCalculateTotals(): self
    {
        // Calculer les totaux HT, TVA et TTC depuis les lignes
        $totalHT = 0;
        $totalTVA = 0;
        $taxesByRate = [];

        foreach ($this->lines as $line) {
            $totalHT += $line->totalAmount;
            $lineVAT = $line->totalAmount * ($line->taxRate / 100);
            $totalTVA += $lineVAT;

            // Regrouper par taux de TVA
            $rateKey = $line->taxRate . '_' . $line->taxCategoryCode;
            if (!isset($taxesByRate[$rateKey])) {
                $taxesByRate[$rateKey] = [
                    'taxRate' => $line->taxRate,
                    'basisAmount' => 0,
                    'taxAmount' => 0,
                    'taxCategoryCode' => $line->taxCategoryCode,
                    'taxExemptionReason' => $line->taxExemptionReason,
                ];
            }
            $taxesByRate[$rateKey]['basisAmount'] += $line->totalAmount;
            $taxesByRate[$rateKey]['taxAmount'] += $lineVAT;
        }

        // Créer les TaxSummary automatiquement
        $this->taxes = [];
        foreach ($taxesByRate as $taxData) {
            $this->taxes[] = new TaxSummary(
                taxRate: $taxData['taxRate'],
                basisAmount: $taxData['basisAmount'],
                taxAmount: $taxData['taxAmount'],
                taxCategoryCode: $taxData['taxCategoryCode'],
                taxExemptionReason: $taxData['taxExemptionReason'],
            );
        }

        return $this;
    }

    /**
     * Construire l'objet Invoice final
     */
    public function build(): Invoice
    {
        if (!isset($this->invoiceNumber) || !isset($this->issueDate)) {
            throw new \InvalidArgumentException('Invoice number and issue date are required');
        }

        if ($this->seller === null || $this->buyer === null) {
            throw new \InvalidArgumentException('Seller and buyer are required');
        }

        if (empty($this->lines)) {
            throw new \InvalidArgumentException('At least one invoice line is required');
        }

        // Calculer les totaux
        $totalHT = array_sum(array_map(fn($line) => $line->totalAmount, $this->lines));
        $totalTVA = array_sum(array_map(fn($tax) => $tax->taxAmount, $this->taxes));
        $totalTTC = $totalHT + $totalTVA;

        return new Invoice(
            invoiceNumber: $this->invoiceNumber,
            issueDate: $this->issueDate,
            seller: $this->seller,
            buyer: $this->buyer,
            lines: $this->lines,
            totalTaxExclusiveAmount: $totalHT,
            taxTotalAmount: $totalTVA,
            totalTaxInclusiveAmount: $totalTTC,
            taxes: $this->taxes,
            taxSummaries: $this->taxSummaries,
            currency: $this->currency,
            typeCode: $this->typeCode,
            dueDate: $this->dueDate,
            purchaseOrderReference: $this->purchaseOrderReference,
            templateId: $this->templateId,
            notes: $this->notes,
            paymentMeans: $this->paymentMeans,
            rendering: $this->rendering,
        );
    }
}
