<?php

declare(strict_types=1);

namespace InvoiceIQ\SDK\DTO;

class PaymentMeans
{
    public function __construct(
        public string $typeCode = '30',
        public ?string $accountIBAN = null,
        public ?string $accountBIC = null,
        public ?string $accountName = null,
    ) {
    }

    public function toArray(): array
    {
        $data = [
            'typeCode' => $this->typeCode,
        ];

        if ($this->accountIBAN !== null) {
            $data['accountIBAN'] = $this->accountIBAN;
        }

        if ($this->accountBIC !== null) {
            $data['accountBIC'] = $this->accountBIC;
        }

        if ($this->accountName !== null) {
            $data['accountName'] = $this->accountName;
        }

        return $data;
    }
}
