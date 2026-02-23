<?php

declare(strict_types=1);

namespace InvoiceIQ\SDK\Exceptions;

use Exception;
use Throwable;

class InvoiceIQException extends Exception
{
    private array $responseData;

    public function __construct(string $message = '', int $code = 0, ?Throwable $previous = null, array $responseData = [])
    {
        parent::__construct($message, $code, $previous);
        $this->responseData = $responseData;
    }

    public static function fromResponse(int $statusCode, array $data): self
    {
        $message = $data['message'] ?? $data['error'] ?? 'Unknown error';

        return match ($statusCode) {
            400 => new BadRequestException($message, $statusCode, null, $data),
            401 => new UnauthorizedException($message, $statusCode, null, $data),
            402 => new InsufficientCreditsException($message, $statusCode, null, $data),
            403 => new ForbiddenException($message, $statusCode, null, $data),
            404 => new NotFoundException($message, $statusCode, null, $data),
            429 => new RateLimitException($message, $statusCode, null, $data),
            default => new self($message, $statusCode, null, $data),
        };
    }

    public function getResponseData(): array
    {
        return $this->responseData;
    }
}
