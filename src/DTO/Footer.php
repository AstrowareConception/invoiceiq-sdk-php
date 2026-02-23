<?php

declare(strict_types=1);

namespace InvoiceIQ\SDK\DTO;

class Footer
{
    public function __construct(
        public ?string $extraText = null,
        public bool $showPageNumbers = true,
    ) {
    }

    public function toArray(): array
    {
        $data = [
            'showPageNumbers' => $this->showPageNumbers,
        ];

        if ($this->extraText !== null) {
            $data['extraText'] = $this->extraText;
        }

        return $data;
    }
}
