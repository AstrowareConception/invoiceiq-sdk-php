<?php

declare(strict_types=1);

namespace InvoiceIQ\SDK\Builder;

use InvoiceIQ\SDK\DTO\Party;
use InvoiceIQ\SDK\DTO\Address;

class PartyBuilder
{
    private string $name;
    private string $countryCode;
    private ?string $registrationId = null;
    private ?string $vatId = null;
    private ?Address $address = null;
    private ?string $email = null;

    private ?string $addressLine1 = null;
    private ?string $addressLine2 = null;
    private ?string $postCode = null;
    private ?string $city = null;

    public static function create(): self
    {
        return new self();
    }

    public function setName(string $name): self
    {
        $this->name = $name;
        return $this;
    }

    public function setCountryCode(string $countryCode): self
    {
        $this->countryCode = $countryCode;
        return $this;
    }

    public function setRegistrationId(string $registrationId): self
    {
        $this->registrationId = $registrationId;
        return $this;
    }

    public function setVatId(string $vatId): self
    {
        $this->vatId = $vatId;
        return $this;
    }

    public function setAddress(Address $address): self
    {
        $this->address = $address;
        return $this;
    }

    public function setAddressDetails(
        ?string $line1 = null,
        ?string $line2 = null,
        ?string $postCode = null,
        ?string $city = null,
        ?string $countryCode = null
    ): self {
        $this->address = new Address($line1, $line2, $postCode, $city, $countryCode);
        $this->addressLine1 = $line1;
        $this->addressLine2 = $line2;
        $this->postCode = $postCode;
        $this->city = $city;
        return $this;
    }

    public function setEmail(string $email): self
    {
        $this->email = $email;
        return $this;
    }

    public function build(): Party
    {
        if (!isset($this->name) || !isset($this->countryCode)) {
            throw new \InvalidArgumentException('Name and country code are required');
        }

        return new Party(
            name: $this->name,
            countryCode: $this->countryCode,
            registrationId: $this->registrationId,
            vatId: $this->vatId,
            address: $this->address,
            email: $this->email,
            addressLine1: $this->addressLine1,
            addressLine2: $this->addressLine2,
            postCode: $this->postCode,
            city: $this->city,
        );
    }
}
