<?php

declare(strict_types=1);

namespace InvoiceIQ\SDK\DTO;

class Party
{
    public function __construct(
        public string $name,
        public string $countryCode,
        public ?string $registrationId = null,
        public ?string $vatId = null,
        public ?Address $address = null,
        public ?string $email = null,
        public ?string $addressLine1 = null,
        public ?string $addressLine2 = null,
        public ?string $postCode = null,
        public ?string $city = null,
    ) {
    }

    public function toArray(): array
    {
        $data = [
            'name' => $this->name,
            'countryCode' => $this->countryCode,
        ];

        if ($this->registrationId !== null) {
            $data['registrationId'] = $this->registrationId;
        }

        if ($this->vatId !== null) {
            $data['vatId'] = $this->vatId;
        }

        if ($this->address !== null) {
            $data['address'] = $this->address->toArray();
        }

        if ($this->email !== null) {
            $data['email'] = $this->email;
        }

        if ($this->addressLine1 !== null) {
            $data['addressLine1'] = $this->addressLine1;
        }

        if ($this->addressLine2 !== null) {
            $data['addressLine2'] = $this->addressLine2;
        }

        if ($this->postCode !== null) {
            $data['postCode'] = $this->postCode;
        }

        if ($this->city !== null) {
            $data['city'] = $this->city;
        }

        return $data;
    }

    /**
     * Helper to convert an address object to flat fields for Generation API
     */
    public function flattenAddress(): self
    {
        if ($this->address !== null) {
            $this->addressLine1 = $this->addressLine1 ?? $this->address->line1;
            $this->addressLine2 = $this->addressLine2 ?? $this->address->line2;
            $this->postCode = $this->postCode ?? $this->address->postCode;
            $this->city = $this->city ?? $this->address->city;
            // Note: countryCode is already at root
        }
        return $this;
    }
}
