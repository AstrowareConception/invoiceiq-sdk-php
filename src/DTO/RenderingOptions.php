<?php

declare(strict_types=1);

namespace InvoiceIQ\SDK\DTO;

class RenderingOptions
{
    public function __construct(
        public ?string $template = 'classic-01',
        public ?string $font = 'Helvetica',
        public ?string $primaryColor = null,
        public ?string $accentColor = null,
        public ?Logo $logo = null,
        public ?Footer $footer = null,
        public ?string $notes = null,
        public string $locale = 'fr-FR',
    ) {
    }

    public function toArray(): array
    {
        $data = [
            'locale' => $this->locale,
        ];

        if ($this->template !== null) {
            $data['template'] = $this->template;
        }

        if ($this->font !== null) {
            $data['font'] = $this->font;
        }

        if ($this->primaryColor !== null) {
            $data['primaryColor'] = $this->primaryColor;
        }

        if ($this->accentColor !== null) {
            $data['accentColor'] = $this->accentColor;
        }

        if ($this->logo !== null) {
            $data['logo'] = $this->logo->toArray();
        }

        if ($this->footer !== null) {
            $data['footer'] = $this->footer->toArray();
        }

        if ($this->notes !== null) {
            $data['notes'] = $this->notes;
        }

        return $data;
    }
}
