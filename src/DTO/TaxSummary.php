<?php

declare(strict_types=1);

namespace InvoiceIQ\SDK\DTO;

class TaxSummary
{
    public function __construct(
        public float $taxRate,
        public float $basisAmount,
        public float $taxAmount,
        public string $taxCategoryCode = 'S',
        public ?string $taxExemptionReason = null,
    ) {
    }

    public function toArray(): array
    {
        $data = [
            'taxRate' => $this->taxRate,
            'basisAmount' => $this->basisAmount,
            'taxAmount' => $this->taxAmount,
            'taxCategoryCode' => $this->taxCategoryCode,
        ];

        if ($this->taxExemptionReason !== null) {
            $data['taxExemptionReason'] = $this->taxExemptionReason;
        }

        return $data;
    }
}
