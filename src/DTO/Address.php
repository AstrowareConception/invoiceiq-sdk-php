<?php

declare(strict_types=1);

namespace InvoiceIQ\SDK\DTO;

class Address
{
    public function __construct(
        public ?string $line1 = null,
        public ?string $line2 = null,
        public ?string $postCode = null,
        public ?string $city = null,
        public ?string $countryCode = null,
    ) {
    }

    public function toArray(): array
    {
        $data = [];

        if ($this->line1 !== null) {
            $data['line1'] = $this->line1;
        }

        if ($this->line2 !== null) {
            $data['line2'] = $this->line2;
        }

        if ($this->postCode !== null) {
            $data['postCode'] = $this->postCode;
        }

        if ($this->city !== null) {
            $data['city'] = $this->city;
        }

        if ($this->countryCode !== null) {
            $data['countryCode'] = $this->countryCode;
        }

        return $data;
    }
}
