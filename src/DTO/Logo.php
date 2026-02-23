<?php

declare(strict_types=1);

namespace InvoiceIQ\SDK\DTO;

class Logo
{
    public function __construct(
        public string $url,
        public ?int $width = null,
        public string $align = 'left',
    ) {
    }

    public function toArray(): array
    {
        $data = [
            'url' => $this->url,
            'align' => $this->align,
        ];

        if ($this->width !== null) {
            $data['width'] = $this->width;
        }

        return $data;
    }
}
