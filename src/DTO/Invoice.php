<?php

declare(strict_types=1);

namespace InvoiceIQ\SDK\DTO;

class Invoice
{
    /**
     * @param InvoiceLine[] $lines
     * @param TaxSummary[] $taxes
     */
    public function __construct(
        public string $invoiceNumber,
        public string $issueDate,
        public Party $seller,
        public Party $buyer,
        public array $lines,
        public float $totalTaxExclusiveAmount,
        public float $taxTotalAmount,
        public float $totalTaxInclusiveAmount,
        public array $taxes = [],
        public string $currency = 'EUR',
        public string $typeCode = '380',
        public ?string $dueDate = null,
        public ?string $purchaseOrderReference = null,
        public ?RenderingOptions $rendering = null,
    ) {
    }

    public function toArray(): array
    {
        $data = [
            'invoiceNumber' => $this->invoiceNumber,
            'issueDate' => $this->issueDate,
            'currency' => $this->currency,
            'typeCode' => $this->typeCode,
            'seller' => $this->seller->toArray(),
            'buyer' => $this->buyer->toArray(),
            'lines' => array_map(fn($line) => $line->toArray(), $this->lines),
            'totalTaxExclusiveAmount' => $this->totalTaxExclusiveAmount,
            'taxTotalAmount' => $this->taxTotalAmount,
            'totalTaxInclusiveAmount' => $this->totalTaxInclusiveAmount,
        ];

        if (!empty($this->taxes)) {
            $data['taxes'] = array_map(fn($tax) => $tax->toArray(), $this->taxes);
        }

        if ($this->dueDate !== null) {
            $data['dueDate'] = $this->dueDate;
        }

        if ($this->purchaseOrderReference !== null) {
            $data['purchaseOrderReference'] = $this->purchaseOrderReference;
        }

        if ($this->rendering !== null) {
            $data['rendering'] = $this->rendering->toArray();
        }

        return $data;
    }
}
