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

        return $data;
    }
}
