<?php

declare(strict_types=1);

namespace InvoiceIQ\SDK\DTO;

class InvoiceLine
{
    public function __construct(
        public string $name,
        public float $quantity,
        public float $netPrice,
        public float $totalAmount,
        public ?string $id = null,
        public ?string $description = null,
        public string $unitCode = 'C62',
        public float $taxRate = 20.0,
        public string $taxCategoryCode = 'S',
        public ?string $taxExemptionReason = null,
    ) {
    }

    public function toArray(): array
    {
        $data = [
            'name' => $this->name,
            'quantity' => $this->quantity,
            'netPrice' => $this->netPrice,
            'totalAmount' => $this->totalAmount,
            'unitCode' => $this->unitCode,
            'taxRate' => $this->taxRate,
            'taxCategoryCode' => $this->taxCategoryCode,
        ];

        if ($this->id !== null) {
            $data['id'] = $this->id;
        }

        if ($this->description !== null) {
            $data['description'] = $this->description;
        }

        if ($this->taxExemptionReason !== null) {
            $data['taxExemptionReason'] = $this->taxExemptionReason;
        }

        return $data;
    }
}
